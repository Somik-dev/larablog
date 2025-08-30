<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Terms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TermsController extends Controller
{
    // Show all blog posts
    public function index()
    {
        $content = Terms::first();

        return view('pages.privacy', compact('content'));
    }

}
