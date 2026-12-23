<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Store an uploaded file under public/uploads/{directory} and return its public path.
     */
    protected function uploadFile(Request $request, string $inputName, string $directory): ?string
    {
        if (! $request->hasFile($inputName)) {
            return null;
        }

        $file = $request->file($inputName);
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . Str::random(6) . '_' . $baseName . ($extension ? '.' . $extension : '');
        $file->move(public_path('uploads/' . $directory), $filename);

        return '/uploads/' . $directory . '/' . $filename;
    }
}
