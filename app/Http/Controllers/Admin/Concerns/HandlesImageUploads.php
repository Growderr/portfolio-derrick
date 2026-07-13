<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;

trait HandlesImageUploads
{
    protected function imageUrl(Request $request, string $field, ?string $current = null, string $directory = 'portfolio'): ?string
    {
        if ($request->hasFile($field)) {
            return '/storage/'.$request->file($field)->store($directory, 'public');
        }

        $urlField = $field.'_url';

        if ($request->filled($urlField)) {
            return $request->string($urlField)->toString();
        }

        return $current;
    }
}
