<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactCreateRequest;
use App\Models\Address;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ContactController extends Controller
{
  public function index(Request $request)
  {
    $data['contacts'] = Contact::where('user_id', $request->user()->id)->paginate(10)->withQueryString();

    if ($data['contacts']->isEmpty() && $data['contacts']->currentPage() > 1) {
      return redirect()->route('contact.index', ['page' => $data['contacts']->lastPage()]);
    }

    return Inertia::render('Contact', $data);
  }





  public function store(ContactCreateRequest $request)
  {
    $data = $request->validated();
    
    if ($data['email'] && Contact::where('email', $data['email'])->exists()) {
      return back()->withErrors(['form' => 'Email is already use']);
    }

    $contact = new Contact($data);
    $contact->user_id = $request->user()->id;
    $contact->save();

    Inertia::flash('toast', ['type' => 'success', 'message' => 'New contact added']);
    return back();
  }





  public function update(int $contactId, ContactCreateRequest $request)
  {
    $data = $request->validated();
    
    if ($data['email'])
    {
      $duplicateEmail = Contact::where('email', $data['email'])
                                ->where('id', '!=', $contactId)
                                ->where('user_id', $request->user()->id)
                                ->exists();
      
      if ($duplicateEmail) {
        return back()->withErrors(['form' => 'Email is already use']);
      }
    }

    Contact::where('id', $contactId)->update($data);

    Inertia::flash('toast', ['type' => 'success', 'message' => 'Contact updated']);
    return back();
  }





  public function delete(int $contactId)
  {
    Address::where('contact_id', $contactId)->delete();
    Contact::where('id', $contactId)->delete();
    Inertia::flash('toast', ['type' => 'success', 'message' => 'Contact deleted']);
    return back();
  }
}
