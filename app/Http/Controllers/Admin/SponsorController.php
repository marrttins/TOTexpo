<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SponsorController extends Controller
{
    public function index()
    {
        $sponsors = Sponsor::orderBy('sort_order')->get();
        return view('admin.sponsors.index', compact('sponsors'));
    }

    public function create()
    {
        return view('admin.sponsors.form', ['sponsor' => new Sponsor()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', 'in:headline,platinum,gold,partner,media'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['logo_path'] = $this->handleUpload($request);
        Sponsor::create($data);

        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor added successfully.');
    }

    public function edit(Sponsor $sponsor)
    {
        return view('admin.sponsors.form', compact('sponsor'));
    }

    public function update(Request $request, Sponsor $sponsor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['required', 'in:headline,platinum,gold,partner,media'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? $sponsor->sort_order ?? 0;
        if ($uploaded = $this->handleUpload($request)) {
            $data['logo_path'] = $uploaded;
        }

        $sponsor->update($data);
        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor updated successfully.');
    }

    public function destroy(Sponsor $sponsor)
    {
        if ($sponsor->logo_path && str_starts_with($sponsor->logo_path, 'uploads/sponsors/')) {
            $path = public_path($sponsor->logo_path);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $sponsor->delete();
        return redirect()->route('admin.sponsors.index')->with('success', 'Sponsor removed.');
    }

    private function handleUpload(Request $request): ?string
    {
        if (! $request->hasFile('logo') || ! $request->file('logo')->isValid()) {
            return null;
        }
        $dir = public_path('uploads/sponsors');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file = $request->file('logo');
        $name = 'sponsor-' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'png');
        $file->move($dir, $name);
        return 'uploads/sponsors/' . $name;
    }
}
