<?php

namespace App\Http\Controllers\Blog\User;

use App\Http\Controllers\Controller;
use App\Models\Blog\Blog;
use App\Models\Blog\BlogComment;
use App\Models\Blog\BlogView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $data = Blog::whereIsActive(1)->with('media')->orderBy('sort_order')->latest('id')->paginate(12)->withQueryString();

        $bannerImage = file_exists(public_path('images/blogs-banner.jpg'))
            ? asset('images/blogs-banner.jpg')
            : null;

        $subtitle = config('app.blog_subtitle', 'Read our latest articles, insights, and updates.');
        $paginationType = config('versionSwitcher.pagination.user.blog', 'infinite');
        $blogSections = config('versionSwitcher.blog', []);

        $this->seo(
            title: 'Blog',
            description: 'Read our latest articles, insights, and updates.',
        );

        return $this->paginateOrRender('blog/user/index', compact('data', 'bannerImage', 'subtitle', 'paginationType', 'blogSections'));
    }

    public function show(Request $request, $slug)
    {
        $data = Blog::whereSlug($slug)->whereIsActive(1)->firstOrFail();
        $comments = BlogComment::whereBlogId($data['id'])->with('user')->latest('id')->get();

        // Record one unique view per IP per blog (deduplicated — only the first visit counts)
        BlogView::firstOrCreate(
            [
                'blog_id' => $data['id'],
                'ip_address' => $request->ip(),
            ]
        );

        $related_blogs = Blog::whereIsActive(1)
            ->where('id', '!=', $data['id'])
            ->with('media')
            ->inRandomOrder()
            ->limit(3)
            ->get();
        $data['related_blogs'] = $related_blogs;

        $this->seo(
            title: $data['title'],
            description: strip_tags($data['short_description'] ?? ''),
        );

        $blogDetailSections = config('versionSwitcher.blog_detail', []);

        return $this->render('blog/user/detail', compact('data', 'comments', 'blogDetailSections'));
    }

    public function postComment(Request $request, $id): RedirectResponse|JsonResponse
    {
        $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $user = Auth::guard('web')->user();

        if (! $user) {
            return $this->respondWithErrors(['comment' => ['You must be logged in to post a comment.']]);
        }

        $comment = new BlogComment;
        $comment->blog_id = $id;
        $comment->user_id = $user->id;
        $comment->message = $request['comment'];
        $comment->save();

        return $this->respond('back', 'Comment has been submitted successfully');
    }
}
