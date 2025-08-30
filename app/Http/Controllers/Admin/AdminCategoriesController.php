<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class AdminCategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show all categories
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        return view('admin.categories.create');
    }



public function store(Request $request)
{
    $request->validate([
        'title'         => 'required|string|max:255',
        'slug'          => 'required|string|max:255',
        'meta_title'    => 'nullable|string|max:255',
        'meta_desc'    => 'nullable|string|',
        'meta_keywords' => 'nullable|array|max:255',
    ]);

    $category = new Category();
    $category->title         = $request->title;
    $category->meta_title    = $request->meta_title;
    $category->meta_desc    = $request->meta_desc;


              if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
                   $category->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
                 }


    // Generate and ensure unique slug
    $slug = Str::slug($request->slug);
    $slugExists = Category::where('slug', $slug)->exists();

    if ($slugExists) {
        $uniqueSuffix = '-' . uniqid(); // you can also use rand() or a custom counter
        $category->slug = $slug . $uniqueSuffix;
    } else {
        $category->slug = $slug;
    }

    $category->save();

    return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
}


 public function show($id)
{
    $category = Category::findOrFail($id);

    return response()->json([
        'id' => $category->id,
        'title' => $category->title,
        'meta_title' => $category->meta_title,
        'meta_desc' => $category->meta_desc,
        'meta_keywords' => $category->meta_keywords,
        'created_at' => $category->created_at,
    ]);
}



 public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'meta_title' => 'nullable|string|max:255',
        'meta_desc' => 'nullable|string|max:500',
        'meta_keywords' => 'nullable|array',
    ]);

    $category = Category::findOrFail($id);
    $category->title = $request->title;
    $category->meta_title = $request->meta_title;
    $category->meta_desc = $request->meta_desc;

    if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
        $category->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
    }

    $category->save();

    return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
}


    // Delete category (from modal)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
