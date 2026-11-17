<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\UserQueryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class UserQuery extends Model
{
    use HasFactory, Notifiable;

    protected static function newFactory()
    {
        return UserQueryFactory::new();
    }

    public function status()
    {
        return $this->belongsTo(UserQueryStatus::class, 'status_id');
    }
}
