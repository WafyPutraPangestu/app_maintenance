<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik tugas teknisi
        $totalTasks = Complaint::where('technician_id', $user->id)->count();
        $assignedTasks = Complaint::where('technician_id', $user->id)
            ->where('status', 'assigned')
            ->count();
        $inProgressTasks = Complaint::where('technician_id', $user->id)
            ->where('status', 'in_progress')
            ->count();
        $completedTasks = Complaint::where('technician_id', $user->id)
            ->where('status', 'completed')
            ->count();
        
        // Tugas yang sedang dikerjakan
        $activeTasks = Complaint::where('technician_id', $user->id)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->with(['tenant.tenant', 'category'])
            ->latest()
            ->get();
        
        // Tugas selesai terbaru (5 terakhir)
        $recentCompletedTasks = Complaint::where('technician_id', $user->id)
            ->where('status', 'completed')
            ->with(['tenant.tenant', 'category'])
            ->latest('updated_at')
            ->take(5)
            ->get();
        
        return view('technician.dashboard', compact(
            'totalTasks',
            'assignedTasks',
            'inProgressTasks',
            'completedTasks',
            'activeTasks',
            'recentCompletedTasks'
        ));
    }
}