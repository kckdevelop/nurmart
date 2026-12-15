<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_sku',
        'barcode',
        'nama_barang',
        'kategori_id',
        'harga_beli',
        'harga_jual',
        'stok',
        'satuan',
        'gambar_url',
        'is_hidden',
    ];

    protected $appends = ['gambar_full_url'];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'float',
            'harga_jual' => 'float',
            'stok' => 'integer',
            'is_hidden' => 'boolean',
        ];
    }

    /**
     * Accessor: selalu kembalikan full URL gambar produk.
     * Mendukung path relatif storage (barangs/xxx.jpg) maupun URL eksternal.
     */
    public function getGambarFullUrlAttribute(): ?string
    {
        if (empty($this->gambar_url)) {
            return null;
        }

        // Jika sudah berupa URL lengkap (http/https), kembalikan langsung
        if (str_starts_with($this->gambar_url, 'http')) {
            return $this->gambar_url;
        }

        // Path relatif di storage public → konversi ke full URL dinamis sesuai host & port request
        return asset(Storage::url($this->gambar_url));
    }

    /**
     * Hapus file gambar dari storage (jika tersimpan lokal).
     */
    public function hapusGambar(): void
    {
        if (empty($this->gambar_url) || str_starts_with($this->gambar_url, 'http')) {
            // Abaikan jika gambar_url adalah URL eksternal atau kosong
            // Hanya hapus jika path relatif storage
            if (!empty($this->gambar_url) && !str_starts_with($this->gambar_url, url('/'))) {
                return;
            }

            // Ekstrak path dari full URL
            $relativePath = str_replace(url('/storage') . '/', '', $this->gambar_url);
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
            return;
        }

        // Path relatif langsung
        if (Storage::disk('public')->exists($this->gambar_url)) {
            Storage::disk('public')->delete($this->gambar_url);
        }
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailBelanjas(): HasMany
    {
        return $this->hasMany(DetailBelanja::class, 'barang_id');
    }

    public function detailPenjualans(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'barang_id');
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'barang_id');
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(BarangBundle::class, 'barang_id')->orderBy('qty', 'asc');
    }

    public function activeBundles(): HasMany
    {
        return $this->hasMany(BarangBundle::class, 'barang_id')
            ->where('aktif', true)
            ->orderBy('qty', 'desc');
    }

    /**
     * Hitung total harga pembelian berdasarkan jumlah dan aturan bundling aktif.
     * Contoh: harga_jual 3000, bundle qty 5 = 14000.
     * Beli 5 -> 14000, beli 7 -> 14000 + (2 * 3000) = 20000.
     */
    public function hitungHarga(int $jumlah): array
    {
        $hargaEcer = (float) $this->harga_jual;
        $hargaNormal = $jumlah * $hargaEcer;

        $bundles = $this->relationLoaded('activeBundles')
            ? $this->activeBundles->sortByDesc('qty')->values()
            : $this->activeBundles()->get();

        $sisa = $jumlah;
        $totalHarga = 0.0;
        $rincianBundle = [];

        foreach ($bundles as $bundle) {
            if ($bundle->qty <= 0 || $sisa < $bundle->qty) {
                continue;
            }

            // Hanya terapkan bundle jika memang lebih murah atau sama dengan harga ecer
            $hargaNormalBundle = $bundle->qty * $hargaEcer;
            if ((float) $bundle->harga_bundle >= $hargaNormalBundle) {
                continue;
            }

            $jumlahBundle = intdiv($sisa, $bundle->qty);
            if ($jumlahBundle > 0) {
                $subtotalBundle = $jumlahBundle * (float) $bundle->harga_bundle;
                $totalHarga += $subtotalBundle;
                $sisa -= ($jumlahBundle * $bundle->qty);

                $rincianBundle[] = [
                    'bundle_id' => $bundle->id,
                    'nama_bundle' => $bundle->nama_bundle ?: "Paket {$bundle->qty} {$this->satuan}",
                    'qty_per_bundle' => $bundle->qty,
                    'jumlah_bundle' => $jumlahBundle,
                    'harga_bundle' => (float) $bundle->harga_bundle,
                    'subtotal' => $subtotalBundle,
                ];
            }
        }

        $subtotalEcer = $sisa * $hargaEcer;
        $totalHarga += $subtotalEcer;

        $rekapParts = array_map(
            fn (array $b) => "{$b['jumlah_bundle']}x {$b['nama_bundle']}",
            $rincianBundle
        );
        if ($sisa > 0 && count($rincianBundle) > 0) {
            $rekapParts[] = "{$sisa} {$this->satuan} ecer";
        }
        $rekapTeks = count($rincianBundle) > 0 ? implode(' + ', $rekapParts) : '';

        return [
            'barang_id' => $this->id,
            'nama_barang' => $this->nama_barang,
            'satuan' => $this->satuan,
            'jumlah' => $jumlah,
            'harga_ecer' => $hargaEcer,
            'harga_normal' => $hargaNormal,
            'total_harga' => $totalHarga,
            'harga_satuan_efektif' => $jumlah > 0 ? round($totalHarga / $jumlah, 2) : $hargaEcer,
            'total_hemat' => max(0.0, $hargaNormal - $totalHarga),
            'is_bundle_applied' => count($rincianBundle) > 0,
            'rekap_teks' => $rekapTeks,
            'rincian_bundle' => $rincianBundle,
            'sisa_ecer' => [
                'jumlah' => $sisa,
                'harga_satuan' => $hargaEcer,
                'subtotal' => $subtotalEcer,
            ],
        ];
    }

    /**
     * Scope for searching by keyword (sku, barcode, or name)
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (empty($keyword)) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('nama_barang', 'like', "%{$keyword}%")
              ->orWhere('kode_sku', 'like', "%{$keyword}%")
              ->orWhere('barcode', 'like', "%{$keyword}%");
        });
    }

    /**
     * Scope for low stock products
     */
    public function scopeStokMenipis(Builder $query, int $threshold = 10): Builder
    {
        return $query->where('stok', '<=', $threshold);
    }

    /**
     * Scope for visible (non-hidden) products
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_hidden', false);
    }
}
