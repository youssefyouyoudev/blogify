<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class NormalizeInput
{
    private const SENSITIVE_KEYS = ['password', 'password_confirmation', 'current_password'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe()) {
            $request->merge($this->normalize($request->all()));
        }

        return $next($request);
    }

    private function normalize(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($value instanceof UploadedFile) {
                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->normalize($value);
                continue;
            }

            if (is_string($value) && ! in_array($key, self::SENSITIVE_KEYS, true)) {
                $data[$key] = trim($value);
            }
        }

        return $data;
    }
}
