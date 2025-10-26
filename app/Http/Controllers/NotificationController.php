<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Lista todas las notificaciones del usuario
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications;

        return response()->json([
            'status' => 'success',
            'data'   => $notifications,
        ]);
    }

    // Lista solo las no leídas
    public function unread(Request $request)
    {
        $notifications = $request->user()->unreadNotifications;

        return response()->json([
            'status' => 'success',
            'data'   => $notifications,
        ]);
    }

    // Marca una notificación como leída
    public function markAsRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json([
            'status'  => 'success',
            'message' => 'Notificación marcada como leída.',
        ]);
    }

    // Marcar todas como leídas
    public function markAllAsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'status'  => 'success',
            'message' => 'Todas las notificaciones marcadas como leídas.',
        ]);
    }
}
