<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Technician;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::with(['tenant', 'technician'])
            ->whereIn('role', ['tenant', 'technician'])
            ->latest()
            ->paginate(10);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Buat user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);
            
            // Jika role tenant, buat data tenant
            if ($request->role === 'tenant') {
                Tenant::create([
                    'user_id' => $user->id,
                    'unit_number' => $request->unit_number,
                    'phone' => $request->phone,
                ]);
            }
            
            // Jika role technician, buat data technician
            if ($request->role === 'technician') {
                Technician::create([
                    'user_id' => $user->id,
                    'specialization' => $request->specialization,
                    'is_available' => $request->is_available ?? true,
                ]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil dibuat. Kredensial login telah disiapkan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal membuat user: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load(['tenant', 'technician']);
        
        // Jika technician, ambil riwayat tugas
        if ($user->role === 'technician') {
            $complaints = $user->assignedComplaints()
                ->with(['tenant', 'category'])
                ->latest()
                ->paginate(10);
            
            return view('admin.users.show', compact('user', 'complaints'));
        }
        
        // Jika tenant, ambil riwayat keluhan
        if ($user->role === 'tenant') {
            $complaints = $user->complaints()
                ->with(['technician', 'category'])
                ->latest()
                ->paginate(10);
            
            return view('admin.users.show', compact('user', 'complaints'));
        }
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $user->load(['tenant', 'technician']);
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        DB::beginTransaction();
        
        try {
            // Update user data
            $userData = [
                'name' => $request->name ?? $user->name,
                'email' => $request->email ?? $user->email,
            ];
            
            // Update password jika diisi
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            
            $user->update($userData);
            
            // Update data tenant jika role tenant
            if ($user->role === 'tenant' && $user->tenant) {
                $user->tenant->update([
                    'unit_number' => $request->unit_number ?? $user->tenant->unit_number,
                    'phone' => $request->phone ?? $user->tenant->phone,
                ]);
            }
            
            // Update data technician jika role technician
            if ($user->role === 'technician' && $user->technician) {
                $user->technician->update([
                    'specialization' => $request->specialization ?? $user->technician->specialization,
                    'is_available' => $request->is_available ?? $user->technician->is_available,
                ]);
            }
            
            DB::commit();
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Data user berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        try {
            // Cek apakah user memiliki complaint yang masih aktif
            if ($user->role === 'technician') {
                $activeComplaints = $user->assignedComplaints()
                    ->whereIn('status', ['assigned', 'in_progress'])
                    ->count();
                
                if ($activeComplaints > 0) {
                    return redirect()
                        ->back()
                        ->with('error', 'Tidak dapat menghapus teknisi yang masih memiliki tugas aktif.');
                }
            }
            
            $user->delete();
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil dihapus.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}