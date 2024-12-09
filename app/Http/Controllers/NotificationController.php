<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Notifications marked as read.');
    }

    public function clearAll(Request $request)
    {
        // Delete all read notifications for the authenticated user
        auth()->user()->readNotifications->each(function ($notification) {
            $notification->delete();
        });

        // Redirect back with a success message
        return redirect()->back()->with('status', 'All past notifications cleared.');
    }
}

