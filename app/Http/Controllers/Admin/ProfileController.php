<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use HandlesImageUploads;

    public function edit(): View
    {
        return view('admin.profile.edit', ['profile' => Profile::main()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::main();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'headline' => ['required', 'string', 'max:220'],
            'tagline' => ['nullable', 'string', 'max:300'],
            'story' => ['nullable', 'string', 'max:3000'],
            'approach' => ['nullable', 'string', 'max:2000'],
            'email' => ['nullable', 'email', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'availability' => ['nullable', 'string', 'max:180'],
            'avatar_url' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:4096'],
            'social_links' => ['nullable', 'string', 'max:1200'],
            'experience' => ['nullable', 'string', 'max:3000'],
            'tech_stack' => ['nullable', 'string', 'max:800'],
        ]);

        $data['social_links'] = $this->pairs($data['social_links'] ?? '');
        $data['experience'] = $this->experience($data['experience'] ?? '');
        $data['tech_stack'] = collect(explode(',', (string) ($data['tech_stack'] ?? '')))->map(fn ($item) => trim($item))->filter()->values()->all();
        $data['avatar_url'] = $this->imageUrl($request, 'avatar', $profile->avatar_url, 'profile');
        unset($data['avatar']);

        $profile->update($data);

        return redirect()->route('admin.profile.edit')->with('status', 'Profile updated.');
    }

    private function pairs(string $lines): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $lines))
            ->map(fn ($line) => array_map('trim', explode('|', $line, 2)))
            ->filter(fn ($pair) => count($pair) === 2 && $pair[0] && $pair[1])
            ->mapWithKeys(fn ($pair) => [$pair[0] => $pair[1]])
            ->all();
    }

    private function experience(string $lines): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $lines))
            ->map(fn ($line) => array_map('trim', explode('|', $line, 4)))
            ->filter(fn ($item) => count($item) === 4)
            ->map(fn ($item) => ['period' => $item[0], 'role' => $item[1], 'place' => $item[2], 'summary' => $item[3]])
            ->values()
            ->all();
    }
}
