<?php

namespace App\Http\Controllers\Admin;

use App\Models\Privacy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminPrivacyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show create/edit form
    public function index()
    {
        $policy = Privacy::latest()->first();
        return view('admin.pages.privacy', compact('policy'));
    }

    // Store a new policy
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $policy = new Privacy($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $policy->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $policy->save();

        return response()->json(['message' => 'Privacy Policy created successfully.']);
    }

    // Update existing policy
    public function update(Request $request, Privacy $privacy)
    {
        $data = $this->validateData($request);

        $privacy->fill($data);
        if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
            $privacy->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
        }
        $privacy->save();

        return response()->json(['message' => 'Privacy Policy updated successfully.']);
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

