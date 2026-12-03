<?php

namespace App\Http\Controllers\Storefront;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicStorageController
{
    public function __invoke(string $path): BinaryFileResponse
    {
        $path = ltrim(str_replace(['\\', "\0"], '/', $path), '/');
        if ($path === '' || str_contains($path, '..')) {
            abort(404);
        }

        foreach ([storage_path('app/public/'.$path), storage_path('app/'.$path)] as $file) {
            if (is_file($file)) {
                return response()->file($file, [
                    'Cache-Control' => 'public, max-age=31536000',
                ]);
            }
        }

        abort(404);
    }
}
