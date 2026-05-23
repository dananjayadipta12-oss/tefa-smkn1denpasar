<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->get();
        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048'
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('departments', 'public');
        }

        Department::create([
            'name' => $request->name,
            'description' => $request->description,
            'logo' => $logoPath
        ]);

        return redirect()->route('admin.departments.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048'
        ]);

        $logoPath = $department->logo;
        if ($request->hasFile('logo')) {
            if ($department->logo) {
                Storage::disk('public')->delete($department->logo);
            }
            $logoPath = $request->file('logo')->store('departments', 'public');
        }

        $department->update([
            'name' => $request->name,
            'description' => $request->description,
            'logo' => $logoPath
        ]);

        return redirect()->route('admin.departments.index')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Department $department)
    {
        if ($department->logo) {
            Storage::disk('public')->delete($department->logo);
        }
        $department->delete();
        return redirect()->route('admin.departments.index')->with('success', 'Jurusan berhasil dihapus!');
    }
}