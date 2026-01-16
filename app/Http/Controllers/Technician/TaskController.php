<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    /**
     * Display a listing of technician's tasks.
     */
    public function index(Request $request)
    {
        $query = Complaint::where('technician_id', Auth::id())
            ->with(['tenant.tenant', 'category']);
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $tasks = $query->latest()->paginate(10);
        
        return view('technician.tasks.index', compact('tasks'));
    }

    /**
     * Display the specified task.
     */
    public function show(Complaint $complaint)
    {
        // Pastikan task ini milik teknisi yang login
        if ($complaint->technician_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        $complaint->load(['tenant.tenant', 'category']);
        
        return view('technician.tasks.show', compact('complaint'));
    }

    /**
     * Start working on task (change status to in_progress).
     */
    public function start(Complaint $complaint)
    {
        // Pastikan task ini milik teknisi yang login
        if ($complaint->technician_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        try {
            // Hanya bisa start jika status assigned
            if ($complaint->status !== 'assigned') {
                return redirect()
                    ->back()
                    ->with('error', 'Task ini tidak dapat dimulai.');
            }
            
            $complaint->update([
                'status' => 'in_progress',
            ]);
            
            return redirect()
                ->back()
                ->with('success', 'Task berhasil dimulai. Jangan lupa upload foto setelah selesai.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal memulai task: ' . $e->getMessage());
        }
    }

    /**
     * Complete task (upload photo_after and change status to completed).
     */
    public function complete(Request $request, Complaint $complaint)
    {
        // Pastikan task ini milik teknisi yang login
        if ($complaint->technician_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
        
        // Validasi upload foto
        $request->validate([
            'photo_after' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ], [
            'photo_after.required' => 'Foto bukti perbaikan wajib diunggah.',
            'photo_after.image' => 'File harus berupa gambar.',
            'photo_after.mimes' => 'Format foto harus jpeg, png, atau jpg.',
            'photo_after.max' => 'Ukuran foto maksimal 2MB.',
        ]);
        
        try {
            // Hanya bisa complete jika status in_progress
            if ($complaint->status !== 'in_progress') {
                return redirect()
                    ->back()
                    ->with('error', 'Task ini belum dimulai atau sudah selesai.');
            }
            
            // Upload foto setelah
            $photoAfterPath = null;
            if ($request->hasFile('photo_after')) {
                $photoAfterPath = $request->file('photo_after')->store('complaints/after', 'public');
            }
            
            $complaint->update([
                'photo_after' => $photoAfterPath,
                'status' => 'completed',
            ]);
            
            return redirect()
                ->route('technician.tasks.show', $complaint)
                ->with('success', 'Task berhasil diselesaikan!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menyelesaikan task: ' . $e->getMessage());
        }
    }

    /**
     * View completed tasks history.
     */
    public function history()
    {
        $completedTasks = Complaint::where('technician_id', Auth::id())
            ->where('status', 'completed')
            ->with(['tenant.tenant', 'category'])
            ->latest('updated_at')
            ->paginate(15);
        
        return view('technician.tasks.history', compact('completedTasks'));
    }

    /**
     * Toggle technician availability.
     */
    public function toggleAvailability()
    {
        try {
            $user = Auth::user();
            
            // Pastikan relasi technician ada
            if (!$user->technician) {
                if (request()->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Profil teknisi tidak ditemukan.'], 404);
                }
                return redirect()->back()->with('error', 'Profil teknisi tidak ditemukan.');
            }
    
            $technician = $user->technician;
            
            // Update status
            $technician->update([
                'is_available' => !$technician->is_available,
            ]);
            
            $statusText = $technician->is_available ? 'tersedia' : 'tidak tersedia';
            
            // PERBAIKAN UTAMA: Cek jika request JSON (dari fetch)
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'is_available' => $technician->is_available,
                    'message' => "Status berhasil diubah menjadi {$statusText}"
                ]);
            }
    
            // Fallback untuk request biasa (non-AJAX)
            return redirect()->back()->with('success', "Status ketersediaan diubah menjadi: {$statusText}");
                
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }
}