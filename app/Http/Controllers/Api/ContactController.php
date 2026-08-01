<?php

namespace App\Http\Controllers\Api;
use App\Models\Contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ContactResource;
use Illuminate\Support\Facades\Validator;
class ContactController extends Controller
{
    public function index(){
        $contact = Contact::get();
        if($contact){
            return ContactResource::collection($contact);

    }
    else {
        return response()->json(['message' => 'No record avialable'],200);
    }
}
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|max:255',
        'number' => 'required|string',
        'message' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $contact = Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'number' => $request->number,
        'message' => $request->message,
    ]);

    return redirect('/contact')->with('success', 'Contact Created Successfully');
}

    public function show(Contact $contact){
        return new ContactResource($contact);
        
    }
   
public function list()
{
    $contacts = Contact::orderBy('created_at', 'desc')->get();
    return view('contact-list', compact('contacts'));
}

}
