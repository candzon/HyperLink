<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Departments;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;

class AddDepartmentController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'asc');
        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'asc';
        }
        $departments = Departments::with('creator')->orderBy('name', $sort)->paginate(10)->withQueryString();
        return view('Master.addDepartment', compact('departments', 'sort'));
    }

    public function create()
    {
        return view('Master.addDepartment');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|unique:departments',
            'icon' => 'required',
            'created_by' => 'nullable|string|max:50',
        ]);

        try {
            //Mengecek apakah department sudah ada
            $existingDepartment = Departments::where('name', $request->name)->first();
            if ($existingDepartment) {
                // Jika department sudah ada, kembalikan error
                return redirect()->back()->with('error', 'Department sudah ada!.');
            }

            // Generate slug from name
            $slug = Str::slug($request->name);

            //Buat instance baru dari model Departments dan simpan ke database
            Departments::create([
                'name' => $request->name,
                'slug' => $slug,
                'icon' => $request->icon,
                'created_by' => $request->created_by ?? session('user_id'), // Menggunakan ID user yang sedang login jika tidak ada
            ]);

            // var_dump($request->all());die();

            // Jika berhasil, redirect dengan pesan sukses
            return redirect()->route('adddepartment')->with('success', 'Department berhasil ditambahkan.');
        } catch (\Exception $e) {
            // Jika terjadi kesalahan, redirect dengan pesan error
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan department: ' . $e->getMessage());
        }
    }
}
