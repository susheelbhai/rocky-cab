<?php

namespace App\Models\Common;

use App\Models\Model;
use Database\Factories\Common\StateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class State extends Model
{
    /** @use HasFactory<StateFactory> */
    use HasFactory;

    protected static function newFactory()
    {
        return StateFactory::new();
    }

    public $timestamps = false;
}
