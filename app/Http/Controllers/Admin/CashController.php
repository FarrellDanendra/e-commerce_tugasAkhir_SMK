<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cash; // Pastikan model Cash sudah dibuat
use Illuminate\Support\Facades\Storage;

class CashController extends Controller
{
    public function index()
    {
        $cashes = Cash::all();
        return view('admin.cash.index', compact('cashes'));
    }

    public function create()
    {
        return view('admin.cash.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name_method' => 'required|string',
        'nomor_rek' => 'required|string',
        'atas_nama' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data = $request->only('name_method', 'nomor_rek', 'atas_nama');

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('public/images');
        $data['image'] = str_replace('public/', 'storage/', $path);
    }

    Cash::create($data);

    return redirect()->route('admin.cash.index')->with('success', 'Cash data added successfully.');
}

    public function edit(Cash $cash)
    {
        return view('admin.cash.edit', compact('cash'));
    }

    public function update(Request $request, Cash $cash)
    {
        $request->validate([
            'name_method' => 'required',
            'nomor_rek' => 'required',
            'atas_nama' => 'required',
            'image' => 'image|nullable',
        ]);

        $cash->update($request->all());

        return redirect()->route('admin.cash.index')->with('success', 'Cash updated successfully');
    }

    public function destroy(Cash $cash)
    {
        $cash->delete();
        return redirect()->route('admin.cash.index')->with('success', 'Cash deleted successfully');
    }
}