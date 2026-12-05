<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesAdminInputs
{
    /**
     * Convert newline-separated textarea text into a clean list of non-empty strings.
     *
     * @return list<string>
     */
    protected function linesToArray(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }

    /**
     * Store an uploaded image in public/uploads/{folder} or return the fallback text path.
     */
    protected function resolveImagePath(Request $request, string $fileField, string $textField, string $folder, ?string $existing = null): ?string
    {
        if ($request->hasFile($fileField)) {
            $file = $request->file($fileField);
            $dir = public_path('uploads/'.$folder);

            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $filename = Str::random(16).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return 'uploads/'.$folder.'/'.$filename;
        }

        $typed = trim((string) $request->input($textField, ''));

        return $typed !== '' ? $typed : $existing;
    }

    protected function uniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
