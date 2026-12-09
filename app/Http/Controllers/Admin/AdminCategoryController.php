<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    /**
     * List departments with update counts.
     */
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('updates')->orderBy('name')->get(),
        ]);
    }

    /**
     * Add a department.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_ur' => ['required', 'string', 'max:100'],
        ]);

        Category::create($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('status', 'Department added.');
    }

    /**
     * Rename a department.
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_ur' => ['required', 'string', 'max:100'],
        ]);

        $category->update($data);

        return back()->with('status', 'Department saved.');
    }

    /**
     * Delete an empty department.
     */
    public function destroy(Category $category)
    {
        if ($category->updates()->exists()) {
            return back()->withErrors(['category' => 'Move or delete its updates first.']);
        }

        $category->delete();

        return back()->with('status', 'Department deleted.');
    }
}
