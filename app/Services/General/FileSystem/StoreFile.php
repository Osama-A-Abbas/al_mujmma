<?php

namespace App\Services\General\FileSystem;
use Illuminate\Support\Str;

class StoreFile
{
    public function execute($file, string $directory): string
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename);
    }
}
