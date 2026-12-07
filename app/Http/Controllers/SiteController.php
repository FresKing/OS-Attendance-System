<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::withCount('employees')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.sites.index', compact('sites'));
    }

    public function create()
    {
        return view('admin.sites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:sites,name'],
            'address' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        Site::create($validated);

        return redirect()
            ->route('admin.sites.index')
            ->with('success', 'Site baru berhasil ditambahkan.');
    }

    public function edit(Site $site)
    {
        return view('admin.sites.edit', compact('site'));
    }

    public function update(Request $request, Site $site)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('sites', 'name')->ignore($site->id)],
            'address' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $site->update($validated);

        return redirect()
            ->route('admin.sites.index')
            ->with('success', 'Data site berhasil diperbarui.');
    }

    public function destroy(Site $site)
    {
        if ($site->employees()->exists()) {
            return redirect()
                ->route('admin.sites.index')
                ->with('error', 'Site tidak dapat dihapus karena masih memiliki karyawan terdaftar.');
        }

        $site->delete();

        return redirect()
            ->route('admin.sites.index')
            ->with('success', 'Site berhasil dihapus.');
    }
}
