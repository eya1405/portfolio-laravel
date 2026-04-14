<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:categories,name'
        ]);
        // Génération automatique du slug
        $data['slug'] = Str::slug($request->name);
        Category::create($data);
        return redirect()->route('admin.category.index');
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            // unique sauf pour l'enregistrement actuel (,$category->id)
            'name' => 'required|unique:categories,name,'.$category->id
        ]);
        $data['slug'] = Str::slug($request->name);
        $category->update($data);
        return redirect()->route('admin.category.index');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // Les produits liés sont supprimés (cascadeOnDelete)
        return redirect()->route('admin.category.index');
    }
}