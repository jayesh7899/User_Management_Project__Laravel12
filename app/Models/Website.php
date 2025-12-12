<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    //
    protected $fillable = [
        'user_id',
        'project_title',
        'department',
        'used_languages',
        'description',
        'status',
        
    ];
}
