<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->get();
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        // For simplicity, we can just use a modal in index or a separate page
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_main' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_main'] = $request->has('is_main');
        $validated['is_active'] = $request->has('is_active');

        if ($validated['is_main']) {
            Branch::query()->update(['is_main' => false]);
        }

        Branch::create($validated);
        return redirect()->route('admin.branches.index')->with('success', 'Cabang baru berhasil ditambahkan.');
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_main' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_main'] = $request->has('is_main');
        $validated['is_active'] = $request->has('is_active');

        if ($validated['is_main']) {
            Branch::query()->update(['is_main' => false]);
        }

        $branch->update($validated);
        return redirect()->route('admin.branches.index')->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        if ($branch->is_main) {
            return redirect()->route('admin.branches.index')->with('error', 'Cabang utama tidak dapat dihapus.');
        }

        $branch->delete();
        return redirect()->route('admin.branches.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
