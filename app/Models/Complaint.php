<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'tenant_id',
        'technician_id',
        'category_id',
        'title',
        'description',
        'location',
        'photo_before',
        'photo_after',
        'status',
    ];

    // Relasi ke User (tenant)
    public function tenant() {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    // Relasi ke User (technician)
    public function technician() {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Relasi ke Category
    public function category() {
        return $this->belongsTo(Category::class);
    }
}