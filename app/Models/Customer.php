<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'avatar',
        'total_orders',
        'total_spent'
    ];

    protected $casts = [
        'total_spent' => 'decimal:2',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $initials = strtoupper(substr($this->name, 0, 1));
        $colors = ['4CAF50', '2196F3', 'FF9800', 'E91E63', '9C27B0'];
        $colorIndex = ord($initials) % count($colors);
        return "https://ui-avatars.com/api/?name={$this->name}&background={$colors[$colorIndex]}&color=fff&size=40";
    }
}
