<?php

namespace App\Models\Blog;

use App\Models\Model;
use Database\Factories\Blog\BlogViewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BlogView extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return BlogViewFactory::new();
    }

    protected $guarded = [];
}
