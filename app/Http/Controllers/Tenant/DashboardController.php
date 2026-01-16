<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik keluhan tenant
        $totalComplaints = Complaint::where('tenant_id', $user->id)->count();
        $pendingComplaints = Complaint::where('tenant_id', $user->id)
            ->where('status', 'pending')
            ->count();
        $inProgressComplaints = Complaint::where('tenant_id', $user->id)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->count();
        $completedComplaints = Complaint::where('tenant_id', $user->id)
            ->where('status', 'completed')
            ->count();
        
        // Keluhan terbaru (5 terakhir)
        $recentComplaints = Complaint::where('tenant_id', $user->id)
            ->with(['technician', 'category'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('tenant.dashboard', compact(
            'totalComplaints',
            'pendingComplaints',
            'inProgressComplaints',
            'completedComplaints',
            'recentComplaints'
        ));
    }
}