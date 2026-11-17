<?php

namespace App\Traits;

use App\Support\NotificationLinkResolver;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

trait HandlesNotificationApi
{
    public function unread()
    {
        $data = $this->user()->unreadNotifications()->paginate(15)->through(
            fn (DatabaseNotification $notification) => $this->transformNotificationForApi($notification)
        );

        return $this->render('unused', compact('data'));
    }

    protected function resolveNotificationShow(?DatabaseNotification $notification): RedirectResponse|JsonResponse
    {
        if ($notification && $notification->read_at === null) {
            $notification->markAsRead();
        }

        $payload = is_array($notification?->data) ? $notification->data : [];

        $renderType = request()->attributes->get('render_type');
        if ($renderType === 'json') {
            return response()->json([
                'success' => true,
                'message' => '',
                'data' => NotificationLinkResolver::forApi($payload),
            ]);
        }

        $url = NotificationLinkResolver::url($payload);
        if ($url) {
            return $this->respond('url:'.$url, '');
        }

        return $this->respond('back', '');
    }

    /**
     * @return array<string, mixed>
     */
    protected function transformNotificationForApi(DatabaseNotification $notification): array
    {
        $array = $notification->toArray();
        $array['created_date_time'] = $notification->created_at?->format('jS F Y, h:i A');

        if (isset($array['data']) && is_array($array['data'])) {
            $array['data'] = NotificationLinkResolver::forApi($array['data']);
        }

        return $array;
    }

    public function unreadCount(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '',
            'data' => ['count' => $this->user()->unreadNotifications()->count()],
        ]);
    }

    /**
     * @return Model&Authenticatable
     */
    abstract protected function user();
}
