<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['pending', 'lunas', 'selesai'];

    protected $fillable = [
        'user_id',
        'customer_id',
        'shoe_id',
        'quantity',
        'total_price',
        'status',
        'order_date',
    ];

    protected $casts = [
        'order_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function shoe()
    {
        return $this->belongsTo(Shoe::class);
    }

    // Nomor order, contoh: ORD-00012
    public function getNumberAttribute(): string
    {
        return 'ORD-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    // Warna badge Bootstrap per status
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'lunas'   => 'info',
            'selesai' => 'success',
            default   => 'warning',
        };
    }
}
