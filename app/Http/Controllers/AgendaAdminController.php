<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AgendaCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaAdminController extends Controller
{
    public function index()
    {
        // Check if user is authenticated from BOTH guards
        $user = null;
        
        if (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        // Check if user has admin/super_admin/petugas role
        // Use helper methods if available, or check role directly
        $isAuthorized = false;
        
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            $isAuthorized = true;
        } elseif (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            $isAuthorized = true;
        } elseif (in_array($user->role, ['admin', 'super_admin', 'superadmin', 'petugas'])) {
            $isAuthorized = true;
        }
        
        if (!$isAuthorized) {
            abort(403, 'Unauthorized access. Admin privileges required. Your role: ' . ($user->role ?? 'unknown'));
        }

        $agendas = Agenda::with(['category', 'creator', 'updater', 'petugasCreator', 'petugasUpdater'])
            ->orderBy('date', 'desc')
            ->get();
        
        $categories = AgendaCategory::all();

        return view('admin.agenda.index', compact('agendas', 'categories'));
    }

    public function userIndex()
    {
        // Check if user is authenticated from BOTH guards
        $user = null;
        
        if (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        $agendas = Agenda::with('category')
            ->orderBy('date', 'desc')
            ->get();
        
        $categories = AgendaCategory::all();

        return view('user.agenda.index', compact('agendas', 'categories'));
    }
}
