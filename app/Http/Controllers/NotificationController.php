<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = collect();
        $isAdmin = false;

        if (Auth::check()) {
            $user = Auth::user();
            $isAdmin = ($user->role ?? null) === 'admin' || ($user->is_admin ?? false);
        }

        if (Schema::hasTable('user_notifications')) {
            $query = DB::table('user_notifications as un')
                ->leftJoin('users as u', 'u.id', '=', 'un.user_id')
                ->leftJoin('recipes as r', 'r.id', '=', 'un.recipe_id')
                ->select(
                    'un.id',
                    'un.user_id',
                    'un.recipe_id',
                    'un.type',
                    'un.title',
                    'un.message',
                    'un.read_at',
                    'un.created_at',
                    'un.updated_at',
                    'u.name as user_name',
                    'r.title as recipe_title',
                    'r.slug as recipe_slug'
                )
                ->orderByDesc('un.created_at');

            if (! $isAdmin) {
                $query->where('un.user_id', Auth::id());
            }

            $notifications = $query->paginate(15);
        }

        $view = $isAdmin ? 'notifications.index' : 'notifications.user';

        return view($view, compact('notifications'));
    }

    public function markAsRead($notification)
    {
        if (Schema::hasTable('user_notifications')) {
            $query = DB::table('user_notifications')->where('id', $notification);

            if (Auth::check()) {
                $user = Auth::user();
                $isAdmin = ($user->role ?? null) === 'admin' || ($user->is_admin ?? false);
                if (! $isAdmin) {
                    $query->where('user_id', Auth::id());
                }
            }

            $query->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead()
    {
        if (Schema::hasTable('user_notifications')) {
            $query = DB::table('user_notifications')->whereNull('read_at');

            if (Auth::check()) {
                $user = Auth::user();
                $isAdmin = ($user->role ?? null) === 'admin' || ($user->is_admin ?? false);
                if (! $isAdmin) {
                    $query->where('user_id', Auth::id());
                }
            }

            $query->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
} 