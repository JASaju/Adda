<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteTitle extends Model
{
    protected $fillable = ['slug', 'locale', 'value'];
}
