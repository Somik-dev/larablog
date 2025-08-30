<?php

namespace App\Http\Controllers\Admin;

use App\Models\about;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminAboutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show create/edit form
    public function index()
    {
        $about = About::latest()->first();
        return view('admin.pages.about', compact('about'));
    }

    // Store a new about
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $about = new About($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $about->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $about->save();

        return response()->json(['message' => 'about about created successfully.']);
    }

    // Update existing about
    public function update(Request $request, About $about)
    {
        $data = $this->validateData($request);

        $about->fill($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $about->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $about->save();

        return response()->json(['message' => 'about about updated successfully.']);
    }

    // Validation method
    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_desc' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|array',
        ]);
    }
}

