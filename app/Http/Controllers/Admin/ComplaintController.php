<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignTechnicianRequest;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of complaints.
     */
    public function index(Request $request)
    {
        $query = Complaint::with(['tenant', 'technician', 'category']);
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Search berdasarkan ticket_code atau title
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('ticket_code', 'like', '%' . $request->search . '%')
                  ->orWhere('title', 'like', '%' . $request->search . '%');
            });
        }
        
        $complaints = $query->latest()->paginate(15);
        
        return view('admin.complaints.index', compact('complaints'));
    }

    /**
     * Display the specified complaint.
     */
    public function show(Complaint $complaint)
    {
        $complaint->load(['tenant.tenant', 'technician.technician', 'category']);
        
        // Ambil daftar teknisi yang tersedia untuk assignment
        $availableTechnicians = User::where('role', 'technician')
            ->whereHas('technician', function($query) {
                $query->where('is_available', true);
            })
            ->with('technician')
            ->get();
        
        return view('admin.complaints.show', compact('complaint', 'availableTechnicians'));
    }

    /**
     * Assign technician to complaint.
     */
    public function assignTechnician(AssignTechnicianRequest $request, Complaint $complaint)
    {
        try {
            // Cek apakah complaint masih pending
            if ($complaint->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Complaint ini sudah ditugaskan atau sudah diproses.');
            }
            
            $complaint->update([
                'technician_id' => $request->technician_id,
                'status' => 'assigned',
            ]);
            
            return redirect()
                ->back()
                ->with('success', 'Teknisi berhasil ditugaskan.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menugaskan teknisi: ' . $e->getMessage());
        }
    }

    /**
     * Reject complaint.
     */
    public function reject(Request $request, Complaint $complaint)
    {
        try {
            // Cek apakah complaint masih pending
            if ($complaint->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Complaint ini sudah diproses.');
            }
            
            $complaint->update([
                'status' => 'rejected',
            ]);
            
            return redirect()
                ->back()
                ->with('success', 'Complaint berhasil ditolak.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak complaint: ' . $e->getMessage());
        }
    }

    /**
     * Generate monthly report.
     */
    public function report(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;
        
        $complaints = Complaint::with(['tenant.tenant', 'technician.technician', 'category'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();
        
        // Statistik
        $totalComplaints = $complaints->count();
        $completedComplaints = $complaints->where('status', 'completed')->count();
        $rejectedComplaints = $complaints->where('status', 'rejected')->count();
        $pendingComplaints = $complaints->whereIn('status', ['pending', 'assigned', 'in_progress'])->count();
        
        // Group by category
        $complaintsByCategory = $complaints->groupBy('category.name');
        
        // Group by technician
        $complaintsByTechnician = $complaints->where('technician_id', '!=', null)
            ->groupBy('technician.user.name');
        
        return view('admin.complaints.report', compact(
            'complaints',
            'month',
            'year',
            'totalComplaints',
            'completedComplaints',
            'rejectedComplaints',
            'pendingComplaints',
            'complaintsByCategory',
            'complaintsByTechnician'
        ));
    }
}