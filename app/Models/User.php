<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token', 'withdrawal_pin'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'pin_updated_at' => 'datetime',
            'password' => 'hashed',
            'withdrawal_pin' => 'hashed',
            'kyc_verified' => 'boolean',
        ];
    }

    public function isStaff(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function notices()
    {
        return $this->hasMany(UserNotice::class)->latest();
    }

    /** Dana yang sedang diajukan untuk penarikan (belum diproses). */
    public function getHeldAttribute(): int
    {
        return (int) Withdrawal::where('user_id', $this->id)->where('status', 'pending')->sum('amount');
    }

    public function getAvailableAttribute(): int
    {
        return max(0, $this->balance - $this->held);
    }

    public function getTotalEarnedAttribute(): int
    {
        return (int) Transaction::where('user_id', $this->id)->where('type', 'task')->where('status', 'success')->sum('amount');
    }

    public function getTierAttribute($value): string
    {
        return $value ?: 'Bronze';
    }

    public function getMemberCodeAttribute(): string
    {
        return 'KT-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $i = strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
        return $i ?: 'U';
    }

    public function getCreditScoreAttribute(): int
    {
        $ok = TaskClaim::where('user_id', $this->id)->where('status', 'approved')->count();
        $bad = TaskClaim::where('user_id', $this->id)->where('status', 'rejected')->count();
        return max(0, min(100, 80 + $ok * 2 - $bad * 5));
    }

    public function getMaskedAccountAttribute(): string
    {
        $n = $this->bank_account_number;
        return $n ? '**** ' . substr($n, -4) : '-';
    }
}
