<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TheAlonsModel extends Model
{

     use HasFactory;

    protected $table = 'the_alons_models';

    protected $fillable = [
        'title',
        'description',
        'note',
        'status'
    ];
}
