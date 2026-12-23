<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AWC Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#25282A] flex items-center justify-center px-4">
<div class="w-full max-w-md bg-white rounded-lg shadow-xl p-8">
    <div class="mb-6">
        <span class="text-2xl font-bold text-[#25282A]">AWC <span class="text-[#E46A2A]">Admin</span></span>
        <p class="text-sm text-gray-500 mt-1">Sign in to manage frontend CMS, products & APIs</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded bg-red-50 border border-red-200 p-3 text-xs text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', 'admin@awc.com') }}" required
                   class="w-full rounded border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:border-[#E46A2A]">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:border-[#E46A2A]">
        </div>
        <div class="flex items-center justify-between text-xs text-gray-600">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-gray-300">
                <span>Remember me</span>
            </label>
            <span class="text-gray-400">Default: admin@awc.com / password</span>
        </div>
        <button type="submit"
                class="w-full bg-[#E46A2A] hover:bg-[#C95720] text-white font-semibold py-2.5 rounded text-sm transition">
            Sign In
        </button>
    </form>
</div>
</body>
</html>

