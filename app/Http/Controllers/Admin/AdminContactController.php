<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class AdminContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show create/edit form
    public function index()
    {
        $contact = Contact::all();
        return view('admin.pages.contact', compact('contact'));
    }

public function destroy($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()->route('admin.pages.contact')->with('success', 'Contact message deleted successfully!');
}


public function sendEmail(Request $request)
{
    $request->validate([
        'contact_id' => 'required|exists:contacts,id',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    $contact = Contact::findOrFail($request->contact_id);

    Mail::raw($request->message, function ($mail) use ($request, $contact) {
        $mail->to($contact->email)
             ->subject($request->subject);
    });

    return redirect()->route('admin.pages.contact')->with('success', 'Email sent successfully!');
}


}

