<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk dashboard admin
        $totalTenants = User::where('role', 'tenant')->count();
        $totalTechnicians = User::where('role', 'technician')->count();
        $totalComplaints = Complaint::count();
        
        $pendingComplaints = Complaint::where('status', 'pending')->count();
        $assignedComplaints = Complaint::where('status', 'assigned')->count();
        $inProgressComplaints = Complaint::where('status', 'in_progress')->count();
        $completedComplaints = Complaint::where('status', 'completed')->count();
        $rejectedComplaints = Complaint::where('status', 'rejected')->count();
        
        // Complaint terbaru (5 terakhir)
        $recentComplaints = Complaint::with(['tenant', 'technician', 'category'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalTenants',
            'totalTechnicians',
            'totalComplaints',
            'pendingComplaints',
            'assignedComplaints',
            'inProgressComplaints',
            'completedComplaints',
            'rejectedComplaints',
            'recentComplaints'
        ));
    }
}