<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:promos,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('promos', 'public');
        }

        Promo::create($data);
        return redirect()->route('admin.promos.index')->with('success', 'Promo created!');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('banner')) {
            if ($promo->banner)
                Storage::disk('public')->delete($promo->banner);
            $data['banner'] = $request->file('banner')->store('promos', 'public');
        }

        $promo->update($data);
        return redirect()->route('admin.promos.index')->with('success', 'Promo updated!');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->banner)
            Storage::disk('public')->delete($promo->banner);
        $promo->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Promo deleted!');
    }
}
