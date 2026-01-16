<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    /**
     * Display a listing of tenant's complaints.
     */
    public function index(Request $request)
    {
        $query = Complaint::where('tenant_id', Auth::id())
            ->with(['technician', 'category']);
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $complaints = $query->latest()->paginate(10);
        
        return view('tenant.complaints.index', compact('complaints'));
    }

    /**
     * Show the form for creating a new complaint.
     */
    public function create()
    {
        $categories = Category::all();
        
        return view('tenant.complaints.create', compact('categories'));
    }

    /**
     * Store a newly created complaint in storage.
     */
    public function store(StoreComplaintRequest $request)
    {
        try {
            // Generate ticket code (format: TKT-YYYYMMDD-XXXX)
            $date = now()->format('Ymd');
            $lastTicket = Complaint::whereDate('created_at', now())
                ->latest('id')
                ->first();
            
            $sequence = $lastTicket ? intval(substr($lastTicket->ticket_code, -4)) + 1 : 1;
            $ticketCode = 'TKT-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
            
            // Upload foto sebelum
            $photoBeforePath = null;
            if ($request->hasFile('photo_before')) {
                $photoBeforePath = $request->file('photo_before')->store('complaints/before', 'public');
            }
            
            // Buat complaint
            $complaint = Complaint::create([
                'ticket_code' => $ticketCode,
                'tenant_id' => Auth::id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'location' => $request->location,
                'photo_before' => $photoBeforePath,
                'status' => 'pending',
            ]);
            
            return redirect()
                ->route('tenant.complaints.show', $complaint)
                ->with('success', 'Keluhan berhasil dilaporkan dengan kode tiket: ' . $ticketCode);
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal melaporkan keluhan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified complaint.
     */
    public function show(Complaint $complaint)
    {
        // Pastikan complaint milik tenant yang login
        if ($complaint->tenant_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        $complaint->load(['technician.technician', 'category']);
        
        return view('tenant.complaints.show', compact('complaint'));
    }

    /**
     * Cancel complaint (only if status is pending).
     */
    public function cancel(Complaint $complaint)
    {
        // Pastikan complaint milik tenant yang login
        if ($complaint->tenant_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        try {
            // Hanya bisa cancel jika status masih pending
            if ($complaint->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Keluhan yang sudah diproses tidak dapat dibatalkan.');
            }
            
            // Hapus foto
            if ($complaint->photo_before) {
                Storage::disk('public')->delete($complaint->photo_before);
            }
            
            $complaint->delete();
            
            return redirect()
                ->route('tenant.complaints.index')
                ->with('success', 'Keluhan berhasil dibatalkan.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal membatalkan keluhan: ' . $e->getMessage());
        }
    }
}