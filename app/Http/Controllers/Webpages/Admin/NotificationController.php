<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Auth\Admin;
use App\Traits\HandlesNotificationApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    use HandlesNotificationApi;

    public function index()
    {
        $data = $this->user()->notifications()->paginate(15)->through(fn ($n) => [
            'id' => $n->id,
            'data' => $n->data,
            'read_at' => $n->read_at,
            'created_date_time' => Helper::customDateTime($n->created_at),
        ]);

        $this->seo(title: 'Notifications — Admin');

        $this->breadcrumbs([['title' => 'Notifications']]);

        return $this->render('webpages/admin/notification/index', compact('data'));
    }

    public function show($id)
    {
        $notification = $this->user()->notifications()->where('id', $id)->first();

        return $this->resolveNotificationShow($notification);
    }

    public function markAllRead(): RedirectResponse|JsonResponse
    {
        $this->user()->unreadNotifications->markAsRead();

        return $this->respond('admin.notification.index', 'All notifications marked as read');
    }

    protected function user()
    {
        /** @var Admin $user */
        $user = Auth::guard('admin')->user();

        return $user;
    }
}
