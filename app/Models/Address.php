<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
  public $timestamps = false;

  protected $fillable = [
    'street',
    'city',
    'province',
    'country',
    'postal_code'
  ];

  public function contact(): BelongsTo
  {
    return $this->belongsTo(Address::class, 'contact_id', 'id');
  }
}
