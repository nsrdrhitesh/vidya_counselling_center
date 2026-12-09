<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteScript extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['targets' => 'array', 'enabled' => 'boolean'];
    }
}
