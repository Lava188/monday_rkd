<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'company',
        'size',
        'role',
        'message',
        'source',
        'status',
        'contacted_at',
        'notes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'contacted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the human-readable status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new' => 'Mới',
            'contacted' => 'Đã liên hệ',
            'closed' => 'Đã đóng',
            'spam' => 'Spam',
            default => 'Không xác định',
        };
    }

    /**
     * Get the human-readable size label
     */
    public function getSizeLabelAttribute(): string
    {
        return match($this->size) {
            '1-20' => '1 - 20 người',
            '21-50' => '21 - 50 người',
            '51-200' => '51 - 200 người',
            '201-500' => '201 - 500 người',
            '500+' => 'Trên 500 người',
            default => $this->size,
        };
    }

    /**
     * Get the human-readable role label
     */
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'ceo' => 'CEO / Founder',
            'manager' => 'Quản lý',
            'pmo' => 'PMO / Operations',
            'it' => 'IT / Technical',
            'hr' => 'HR',
            'other' => 'Khác',
            default => $this->role,
        };
    }
}
