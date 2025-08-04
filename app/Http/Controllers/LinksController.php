<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Links;
use App\Models\Departments;
use App\Http\Controllers\Controller;

class LinksController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Links::with('department');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('url', 'like', '%' . $search . '%')
                  ->orWhereHas('department', function ($q2) use ($search) {
                      $q2->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $links = $query->paginate(10)->withQueryString();
        $departments = Departments::all();

        // Tampilkan semua link (tidak spesifik ke satu departemen)
        return view('Main.links', [
            'links' => $links,
            'departments' => $departments,
            'department' => null,
            'search' => $search,
        ]);
    }

    public function showByDepartment($slug, Request $request)
    {
        $search = $request->input('search');
        $department = Departments::where('slug', $slug)->firstOrFail();
        $departments = Departments::all();

        $query = $department->links();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('url', 'like', '%' . $search . '%');
            });
        }

        $links = $query->paginate(10)->withQueryString();

        // Tampilkan hanya link milik departemen tertentu dengan filter pencarian
        return view('Main.links', [
            'links' => $links,
            'departments' => $departments,
            'department' => $department,
            'search' => $search,
        ]);
    }
}
