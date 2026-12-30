<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Models\User;
use App\Models\UserToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
            'company' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $email = strtolower($data['email']);
        $existing = User::where('email', $email)->first();

        if ($existing && $existing->email_verified_at) {
            return response()->json([
                'status' => 'error',
                'message' => 'An account with this email already exists.',
                'errors' => ['email' => ['The email has already been taken.']],
            ], 422);
        }

        if ($existing) {
            $existing->update([
                'name' => $data['name'],
                'password' => $data['password'],
                'company' => $data['company'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
            $user = $existing;
        } else {
            $user = User::create([
                'name' => $data['name'],
                'email' => $email,
                'password' => $data['password'],
                'company' => $data['company'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
        }

        $code = $this->sendEmailOtp($user);

        $response = [
            'status' => 'success',
            'requires_verification' => true,
            'email' => $user->email,
            'message' => 'A 6-digit verification OTP has been sent to your email.',
        ];

        if (app()->environment('local')) {
            $response['dev_otp'] = $code;
        }

        return response()->json($response, 201);
    }

    public function verifyRegistrationOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'otp' => ['required', 'string', 'max:10'],
        ]);

        $email = strtolower($data['email']);

        $record = OtpCode::where('email', $email)
            ->where('code', $data['otp'])
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired verification OTP.',
            ], 422);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User account not found.',
            ], 404);
        }

        $record->update(['used_at' => now()]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $token = $this->issueToken($user, 'web');

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUser($user),
            'token' => $token,
        ]);
    }

    public function resendRegistrationOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $user = User::where('email', strtolower($data['email']))->first();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User account not found.',
            ], 404);
        }

        $code = $this->sendEmailOtp($user);

        $response = [
            'status' => 'success',
            'message' => 'A new verification OTP has been sent to your email.',
        ];

        if (app()->environment('local')) {
            $response['dev_otp'] = $code;
        }

        return response()->json($response);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower($data['email']))->first();

        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid email or password.',
            ], 401);
        }

        if (! $user->email_verified_at && ! $user->is_admin) {
            $code = $this->sendEmailOtp($user);
            $payload = [
                'status' => 'error',
                'requires_verification' => true,
                'email' => $user->email,
                'message' => 'Please verify your email address using the OTP sent to your inbox.',
            ];
            if (app()->environment('local')) {
                $payload['dev_otp'] = $code;
            }

            return response()->json($payload, 403);
        }

        $token = $this->issueToken($user, 'web');

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUser($user),
            'token' => $token,
        ]);
    }

    private function sendEmailOtp(User $user): string
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'email' => strtolower($user->email),
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        Log::info("Email verification OTP for {$user->email}: {$code}");

        if (config('mail.mailers.smtp.username')) {
            try {
                $body = "Hello {$user->name},\n\n"
                    . "Your AWC email verification code is: {$code}\n\n"
                    . "This code expires in 10 minutes.\n\n"
                    . "If you did not request this, you can safely ignore this email.";

                Mail::raw($body, function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('AWC Account Verification OTP');
                });
            } catch (\Throwable $e) {
                Log::warning('Registration OTP email failed: ' . $e->getMessage());
            }
        }

        return $code;
    }

    public function requestOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'min:6', 'max:50'],
        ]);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'phone' => $data['phone'],
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        Log::info("OTP for {$data['phone']}: {$code}");

        $response = [
            'status' => 'success',
            'message' => 'OTP sent to your mobile number.',
        ];

        if (app()->environment('local')) {
            $response['dev_otp'] = $code;
        }

        return response()->json($response);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'otp' => ['required', 'string', 'max:10'],
        ]);

        $record = OtpCode::where('phone', $data['phone'])
            ->where('code', $data['otp'])
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired OTP.',
            ], 422);
        }

        $record->update(['used_at' => now()]);

        $user = User::where('phone', $data['phone'])->first();

        if (! $user) {
            $sanitizedPhone = preg_replace('/[^0-9]/', '', $data['phone']) ?: Str::random(8);
            $user = User::create([
                'name' => 'Customer ' . substr($sanitizedPhone, -4),
                'email' => null,
                'phone' => $data['phone'],
            ]);
        }

        $token = $this->issueToken($user, 'otp');

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUser($user),
            'token' => $token,
        ]);
    }

    public function googleRedirect(): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect');
        $frontendUrl = rtrim(config('services.frontend.url'), '/');

        if (! $clientId || ! config('services.google.client_secret')) {
            return redirect()->away("{$frontendUrl}/auth/google/callback?error=google_not_configured");
        }

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away("https://accounts.google.com/o/oauth2/v2/auth?{$query}");
    }

    public function googleCallback(Request $request): RedirectResponse
    {
        $frontendUrl = rtrim(config('services.frontend.url'), '/');
        $code = $request->query('code');

        if (! $code) {
            return redirect()->away("{$frontendUrl}/auth/google/callback?error=google_cancelled");
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
        ]);

        if (! $tokenResponse->ok() || ! ($accessToken = $tokenResponse->json('access_token'))) {
            return redirect()->away("{$frontendUrl}/auth/google/callback?error=google_token_failed");
        }

        $profileResponse = Http::withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $profileResponse->ok()) {
            return redirect()->away("{$frontendUrl}/auth/google/callback?error=google_profile_failed");
        }

        $googleUser = $profileResponse->json();
        $email = strtolower((string) ($googleUser['email'] ?? ''));
        $googleId = (string) ($googleUser['sub'] ?? '');

        if (! $email || ! $googleId) {
            return redirect()->away("{$frontendUrl}/auth/google/callback?error=google_email_missing");
        }

        $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

        if ($user) {
            $user->update([
                'google_id' => $user->google_id ?: $googleId,
                'avatar' => $googleUser['picture'] ?? $user->avatar,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser['name'] ?? explode('@', $email)[0],
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $googleUser['picture'] ?? null,
                'email_verified_at' => now(),
            ]);
        }

        $plainToken = $this->issueToken($user, 'google');

        return redirect()->away("{$frontendUrl}/auth/google/callback?token=" . urlencode($plainToken));
    }

    public function me(Request $request): JsonResponse
    {
        $tokenRecord = $this->resolveToken($request);

        if (! $tokenRecord) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUser($tokenRecord->user),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $tokenRecord = $this->resolveToken($request);

        if (! $tokenRecord) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tax_id' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $tokenRecord->user->update($data);

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUser($tokenRecord->user->fresh()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $tokenRecord = $this->resolveToken($request);

        if ($tokenRecord) {
            $tokenRecord->delete();
        }

        return response()->json(['status' => 'success']);
    }

    private function issueToken(User $user, string $name = 'web'): string
    {
        $plainText = Str::random(64);

        UserToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainText),
            'name' => $name,
            'expires_at' => now()->addDays(30),
        ]);

        return $plainText;
    }

    private function resolveToken(Request $request): ?UserToken
    {
        $bearer = $request->bearerToken();
        if (! $bearer) {
            return null;
        }

        $record = UserToken::with('user')
            ->where('token', hash('sha256', $bearer))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        if ($record) {
            $record->update(['last_used_at' => now()]);
        }

        return $record;
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email ?? '',
            'company' => $user->company ?? '',
            'phone' => $user->phone ?? '',
            'taxId' => $user->tax_id ?? '',
            'address' => $user->address ?? '',
            'addressLine2' => $user->address_line2 ?? '',
            'city' => $user->city ?? '',
            'state' => $user->state ?? '',
            'postalCode' => $user->postal_code ?? '',
            'country' => $user->country ?? '',
            'avatar' => $user->avatar,
        ];
    }
}

