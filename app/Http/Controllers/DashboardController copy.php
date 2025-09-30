<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departments;
use App\Models\Links;

class DashboardController extends Controller
{
    public function index()
    {
        $backgroundGradients = [
            'linear-gradient(135deg, #3b82f6, #1d4ed8)',
            'linear-gradient(135deg, #10b981, #047857)',
            'linear-gradient(135deg, #8b5cf6, #6d28d9)',
            'linear-gradient(135deg, #ef4444, #dc2626)',
            'linear-gradient(135deg, #f97316, #ea580c)',
            'linear-gradient(135deg, #06b6d4, #0891b2)',
            'linear-gradient(135deg, #ec4899, #db2777)',
            'linear-gradient(135deg, #059669, #047857)',
            'linear-gradient(135deg, #64748b, #475569)',
            'linear-gradient(135deg, #7c3aed, #5b21b6)',
            'linear-gradient(135deg, #6b7280, #4b5563)',
            'linear-gradient(135deg, #f59e0b, #d97706)',
            'linear-gradient(135deg, #f43f5e, #e11d48)',
            'linear-gradient(135deg, #84cc16, #65a30d)',
            'linear-gradient(135deg, #6366f1, #4338ca)',
            'linear-gradient(135deg, #14b8a6, #0d9488)',
            'linear-gradient(135deg, #22c55e, #16a34a)',
            'linear-gradient(135deg, #0ea5e9, #0284c7)',
        ];

        $departments = Departments::all();
        $links = Links::all();

        // Assign background gradient to each department
        foreach ($departments as $index => $department) {
            $department->bg_gradient = $backgroundGradients[$index % count($backgroundGradients)];
             $department->link_count = Links::where('department_id', $department->id)->count();
        }

        return view('Main.dashboard', compact('departments'));
    }
}
