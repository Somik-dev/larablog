<?php

namespace App\Http\Controllers\Admin;

use App\Models\Terms;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminTermsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


// Show create/edit form
    public function index()
    {
        $terms = Terms::latest()->first();
        return view('admin.pages.terms', compact('terms'));
    }

    // Store a new policy
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $terms = new Terms($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $terms->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $terms->save();

        return response()->json(['message' => 'Terms Policy created successfully.']);
    }

    // Update existing policy
    public function update(Request $request, Terms $terms)
    {
        $data = $this->validateData($request);

        $terms->fill($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $terms->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $terms->save();

        return response()->json(['message' => 'Terms Policy updated successfully.']);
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
