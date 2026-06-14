<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'customer_name', 'table_number',
        'total_price', 'temperature', 'size', 'sugar',
        'status', 'payment_status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp. ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending'    => '<span class="badge badge-warning">Menunggu</span>',
            'processing' => '<span class="badge badge-info">Diproses</span>',
            'ready'      => '<span class="badge badge-success">Siap</span>',
            'done'       => '<span class="badge badge-secondary">Selesai</span>',
            default      => '<span class="badge badge-light">' . $this->status . '</span>',
        };
    }
}
