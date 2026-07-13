<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CertificateController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.certificates.index', [
            'certificates' => Certificate::query()->orderBy('sort_order')->orderByDesc('issued_at')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.certificates.create', ['certificate' => new Certificate()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Certificate::create($this->validatedData($request));

        return redirect()->route('admin.certificates.index')->with('status', 'Certificate added.');
    }

    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate): RedirectResponse
    {
        $certificate->update($this->validatedData($request, $certificate));

        return redirect()->route('admin.certificates.index')->with('status', 'Certificate updated.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return redirect()->route('admin.certificates.index')->with('status', 'Certificate deleted.');
    }

    private function validatedData(Request $request, ?Certificate $certificate = null): array
    {
        $slug = $request->filled('slug') ? Str::slug($request->input('slug')) : Str::slug($request->input('title'));

        $data = $request->merge(['slug' => $slug])->validate([
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('certificates', 'slug')->ignore($certificate)],
            'issued_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1500'],
            'credential_url' => ['nullable', 'url', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['image_url'] = $this->imageUrl($request, 'image', $certificate?->image_url, 'certificates');
        unset($data['image']);

        return $data;
    }
}
