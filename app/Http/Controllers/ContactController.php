<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminMail;
use App\Mail\ContactUserMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function preview(Request $request){

        $validated = $request->validate([
            'name'=> 'required|string|max:255',
            'email'=> 'required|string|max:255',
            'subject'=> 'required|string|max:255',
            'message'=> 'required|string',
        ]);

        session()->put('contactData', $validated);
        return view('frontEnd.pages.contact_preview');
    }

        public function edit(){
            $data = session()->get('contactData');
            return view('frontEnd.pages.contact', compact('data'));
        }

    public function confirm(Request $request){
        // dd($request->all());
        $data = session()->get('contactData');
        // dd($data);
        if (!$data) {
        return redirect()->route('contact')->with('error', 'No Data Find. Please message again');
        }
        $contact = Contact::create([
            'name'=> $data['name'],
            'email'=> $data['email'],
            'subject'=> $data['subject'],
            'message'=> $data['message'],
        ]);

        // session()->put('contactInfo', $validated);
        // session()->get('contactInfo');
        // session()->forget('contactInfo');
        // session()->all();



    //    dd($contact);
       Mail::to($contact->email)->send(new ContactUserMail($contact));

       Mail::to('no-reply@example.com')->send(new ContactAdminMail($contact));
       
       session()->forget('contactData');
        //   dd(session()->all());


       return redirect()->route('contact')->with('success', 'Your Message send Successfully');
    }
}
