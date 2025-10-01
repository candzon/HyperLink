<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Links;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = Links::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('url', 'like', '%' . $search . '%');
        }

        $links = $query->paginate(10); // Adjust per page as needed

        $department = null; // For dashboard, no specific department

        return view('Main.dashboard', compact('links', 'department', 'search'));
    }
}
