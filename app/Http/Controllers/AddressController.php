<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressCreateRequest;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class AddressController extends Controller
{
  public function index(int $contactId)
  {
    return Address::where('contact_id', $contactId)->get();
  }





  public function store(int $contactId, AddressCreateRequest $request)
  {
    $data = $request->validated();
    
    $address = new Address($data);
    $address->contact_id = $contactId;
    $address->save();

    Inertia::flash('toast', ['type' => 'success', 'message' => 'New address added']);
    return back();
  }





  public function update(int $contactId, int $addressId, AddressCreateRequest $request)
  {
    $data = $request->validated();
    Address::where('id', $addressId)->update($data);

    Inertia::flash('toast', ['type' => 'success', 'message' => 'Address updated']);
    return back();
  }





  public function delete(int $contactId, int $addressId)
  {
    Address::where('id', $addressId)->delete();
    Inertia::flash('toast', ['type' => 'success', 'message' => 'Address deleted']);
    return back();
  }
}
