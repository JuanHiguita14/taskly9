<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        try {
            $notification = Auth::user()->notifications()->findOrFail($id);
            $notification->markAsRead();

            return response()->json([
                'success' => true,
                'message' => 'Notificación marcada como leída'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar la notificación'
            ], 500);
        }
    }

    public function markAllAsRead()
    {
        try {
            Auth::user()->unreadNotifications->markAsRead();

            return response()->json([
                'success' => true,
                'message' => 'Todas las notificaciones marcadas como leídas'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar las notificaciones'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $notification = Auth::user()->notifications()->findOrFail($id);
            $notification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Notificación eliminada'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la notificación'
            ], 500);
        }
    }

    public function getUnread()
    {
        $unreadCount = Auth::user()->unreadNotifications()->count();
        
        return response()->json([
            'count' => $unreadCount,
            'notifications' => Auth::user()->unreadNotifications()->take(5)->get()
        ]);
    }

    public function settings()
    {
        return view('notifications.settings');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'dark_mode' => 'boolean',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'task_reminders' => 'boolean',
            'project_deadlines' => 'boolean',
            'exam_reminders' => 'boolean',
            'reminder_frequency' => 'integer|in:15,30,60,120,1440'
        ]);

        $user = Auth::user();
        $user->update([
            'dark_mode' => $request->dark_mode ?? false,
            'email_notifications' => $request->email_notifications ?? false,
            'push_notifications' => $request->push_notifications ?? false,
            'task_reminders' => $request->task_reminders ?? false,
            'project_deadlines' => $request->project_deadlines ?? false,
            'exam_reminders' => $request->exam_reminders ?? false,
            'reminder_frequency' => $request->reminder_frequency ?? 60,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Configuración de notificaciones actualizada'
        ]);
    }
} 