<?php

namespace App\Http\Controllers;

use App\Models\Terms;
use App\Models\Privacy;
use Illuminate\Http\Request;

class PrivacyController extends Controller
{
    /**
     * Display the privacy policy content.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch the first record from the Privacy model (assuming there's only one)
        $content = Privacy::first();

        return view('pages.privacy', compact('content'));
    }

}

