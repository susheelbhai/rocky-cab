<?php

namespace App\Http\Controllers\Dashboard\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $this->seo(title: 'Dashboard');

        return $this->render('dashboard/user/index', [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'profile_pic' => $user->profile_pic,
                'created_date' => $user->created_date,
            ],
            'quickLinks' => $this->buildQuickLinks(),
        ]);
    }

    /**
     * @return array<int, array{title: string, description: string, route: string, icon: string}>
     */
    private function buildQuickLinks(): array
    {
        return [
            ['title' => 'My Profile', 'description' => 'View and update your personal details', 'route' => 'profile.show', 'icon' => 'user'],
            ['title' => 'Settings', 'description' => 'Manage your account preferences', 'route' => 'profile.edit', 'icon' => 'settings'],
        ];
    }
}
