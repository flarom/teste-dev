<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteString extends Model
{
    protected $table = 'strings';

    protected $fillable = [
        'key',
        'value',
        'locale'
    ];
}
