<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public $table = 'contacts';

    public $fillable = [
        'person_name',
        'type',
        'value'
    ];

    protected $casts = [
        'person_name' => 'string',
        'type' => 'string',
        'value' => 'string',
    ];

    public static array $rules = [
        'person_name' => 'required|string|max:255',
        'type' => 'required|string|max:20',
        'value' => 'required|string|max:255',
    ];


}
