<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    // Show the contact form
    public function index()
    {
        // Generate math CAPTCHA question
        $a = rand(1, 10);
        $b = rand(1, 10);
        session(['math_sum' => $a + $b]);

        return view('pages.contact', compact('a', 'b'));
    }

    // Store form data and send email
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts',
            'subject' => 'required|string',
            'message' => 'required|string',
            'captcha_answer' => 'required|numeric',
        ]);

        // Check CAPTCHA
        if ((int)$request->captcha_answer !== session('math_sum')) {
            return back()
                ->withInput()
                ->withErrors(['captcha_answer' => 'Incorrect answer to the math question.']);
        }

        // Clear CAPTCHA session
        session()->forget('math_sum');

        // Store contact info
        $contact = Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        // Queue email to admin
        Mail::to(getSiteSettings()->email)->queue(new ContactFormMail($validated));

        return redirect()->route('contact.index')->with('success', 'Your message has been submitted to admin.');
    }
}
