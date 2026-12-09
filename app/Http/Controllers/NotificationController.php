<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->with('game')
            ->orderByDesc('created_at')
            ->paginate(20);

        $unreadCount = Auth::user()->notifications()->where('read', false)->count();
        $totalCount = Auth::user()->notifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'totalCount'));
    }

    public function markAsRead($id, Request $request)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->update(['read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        $redirectUrl = $request->header('referer', route('notifications.index'));

        return redirect()->to($redirectUrl)->with('status', 'Notificação marcada como lida!');
    }

    public function markAllAsRead(Request $request)
    {
        Auth::user()->notifications()->where('read', false)->update(['read' => true]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        $redirectUrl = $request->header('referer', route('notifications.index'));

        return redirect()->to($redirectUrl)->with('status', 'Todas as notificações foram marcadas como lidas.');
    }

    public function destroy($id, Request $request)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        $redirectUrl = $request->header('referer', route('notifications.index'));

        return redirect()->to($redirectUrl)->with('status', 'Notificação removida.');
    }

    public function destroyAll(Request $request)
    {
        $deleted = Auth::user()->notifications()->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'deleted' => $deleted]);
        }

        return redirect()
            ->route('notifications.index')
            ->with('status', $deleted > 0
                ? "Todas as {$deleted} notificações foram removidas."
                : 'Nenhuma notificação para remover.');
    }

    public function destroyRead(Request $request)
    {
        $deleted = Auth::user()->notifications()->where('read', true)->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'deleted' => $deleted]);
        }

        return redirect()
            ->route('notifications.index')
            ->with('status', $deleted > 0
                ? "{$deleted} notificação(ões) lida(s) removida(s)."
                : 'Nenhuma notificação lida para remover.');
    }
}
