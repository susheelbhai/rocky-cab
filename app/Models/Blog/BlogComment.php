<?php

namespace App\Models\Blog;

use App\Models\Auth\User;
use App\Models\Model;
use Database\Factories\Blog\BlogCommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BlogComment extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return BlogCommentFactory::new();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
