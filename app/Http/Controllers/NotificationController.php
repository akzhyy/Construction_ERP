<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function unread()
    {
        $list = auth()->user()->unreadNotifications()
            ->latest()->limit(10)->get()
            ->map(function ($n) {
                return [
                    'id'      => $n->id,
                    'title'   => $n->data['title']   ?? 'Notification',
                    'message' => $n->data['message'] ?? '',
                    'url'     => $n->data['url']     ?? '#',
                    'icon'    => $n->data['icon']    ?? 'bi-bell',
                    'color'   => $n->data['color']   ?? 'info',
                    'time'    => $n->created_at->diffForHumans(),
                ];
            });

        return response()->json([
            'count' => auth()->user()->unreadNotifications()->count(),
            'items' => $list,
        ]);
    }

    public function markRead($id)
    {
        $n = auth()->user()->notifications()->find($id);
        if ($n) $n->markAsRead();
        return response()->json(['ok' => true]);
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }
}