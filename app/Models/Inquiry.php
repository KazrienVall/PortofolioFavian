<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'reference_code',
        'name',
        'email',
        'minecraft_ign',
        'subject',
        'message',
        'ip_address',
    ];
}
