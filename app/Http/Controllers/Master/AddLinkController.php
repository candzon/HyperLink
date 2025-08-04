<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Links;
use App\Models\Departments;
use App\Exports\LinksExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

use function Laravel\Prompts\select;

class AddLinkController extends Controller
{
    public function index(Request $request)
    {
        // Logic to display the list of links with search, sorting, and pagination
        $search = $request->input('search');
        $sort = $request->input('sort');
        if (!in_array($sort, ['department', '-department', 'name', '-name'])) {
            $sort = null;
        }

        $query = Links::with('department');

        //search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('links.name', 'like', '%' . $search . '%')
                  ->orWhere('links.url', 'like', '%' . $search . '%')
                  ->orWhereHas('department', function ($q2) use ($search) {
                      $q2->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        //sorting by department and links name - default=asc
        if ($sort === 'department') {
            $query->join('departments', 'links.department_id', '=', 'departments.id')
                  ->orderBy('departments.name', 'desc')
                  ->select('links.*');
        } elseif ($sort === '-department') {
            $query->join('departments', 'links.department_id', '=', 'departments.id')
                  ->orderBy('departments.name', 'asc')
                  ->select('links.*');
        } elseif ($sort === 'name') {
            $query->orderBy('links.name', 'asc');
        } elseif ($sort === '-name') {
            $query->orderBy('links.name', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        //pagination
        $links = $query->paginate(10)->withQueryString();
        $departments = Departments::all();
        return view('Master.addLink', compact('links', 'departments', 'search', 'sort'));
    }

    public function create()
    {
        // Logic to show the form for creating a new link
        return view('Master.addLink');
    }

    public function store(Request $request)
    {
        // Logic to store the new link in the database
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            // 'created_by' => 'nullable|string|max:50', // Tidak perlu karena akan diisi otomatis
        ]);

        try {
            // Check if link name already exists in the same department
            $existingLinkByName = Links::where('name', $request->name)
                                      ->where('department_id', $request->department_id)
                                      ->first();

            if ($existingLinkByName) {
                return redirect()->back()->with('error', 'Link dengan nama "' . $request->name . '" sudah ada di departemen ini!');
            }

            // Check if URL already exists in the same department
            $existingLinkByUrl = Links::where('url', $request->url)
                                     ->where('department_id', $request->department_id)
                                     ->first();

            if ($existingLinkByUrl) {
                return redirect()->back()->with('error', 'URL "' . $request->url . '" sudah ada di departemen ini!');
            }            // Buat instance baru dari model Links dan simpan ke database
            Links::create([
                'department_id' => $request->department_id, // Pastikan department_id valid
                'name' => $request->name,
                'url' => $request->url,
                'created_by' => $request->created_by ?? session('user_id'),
            ]);
            return redirect()->route('addlink')->with('success', 'Link berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function update(Request $request, $id)
    {
        // Logic to update the existing link
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        try {
            $link = Links::findOrFail($id);

            // Check if another link with the same name exists in the same department
            $existingLinkByName = Links::where('name', $request->name)
                                      ->where('department_id', $request->department_id)
                                      ->where('id', '!=', $id)
                                      ->first();
            if ($existingLinkByName) {
                return redirect()->back()->with('error', 'Link dengan nama "' . $request->name . '" sudah ada di departemen ini!');
            }

            // Check if another link with the same URL exists in the same department
            $existingLinkByUrl = Links::where('url', $request->url)
                                     ->where('department_id', $request->department_id)
                                     ->where('id', '!=', $id)
                                     ->first();
            if ($existingLinkByUrl) {
                return redirect()->back()->with('error', 'URL "' . $request->url . '" sudah ada di departemen ini!');
            }

            // Update the link
            $link->update([
                'department_id' => $request->department_id, // Pastikan department_id valid
                'name' => $request->name,
                'url' => $request->url,
                'updated_by' => session('user_id'),
                'updated_at' => now(), // Update timestamp

            ]);

            //menyimpan perubahan ke database
            $link->save();

            return redirect()->route('addlink')->with('success', 'Link berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui link: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // Logic to delete the link
        try {
            $link = Links::findOrFail($id);
            $link->delete();
            return redirect()->route('addlink')->with('success', 'Link berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus link: ' . $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(new LinksExport, 'HyperLinks-' . date('Y-m-d') . '.xlsx');
    }
}
