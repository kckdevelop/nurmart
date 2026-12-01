<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangBundle extends Model
{
    use HasFactory;

    protected $table = 'barang_bundles';

    protected $fillable = [
        'barang_id',
        'qty',
        'harga_bundle',
        'nama_bundle',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_bundle' => 'float',
            'aktif' => 'boolean',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}

