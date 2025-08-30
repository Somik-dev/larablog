<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
   protected $guarded = []; // Allow mass assignment for all fields
    public $timestamps = false; // যদি `created_at` বা `updated_at` না থাকে
}
