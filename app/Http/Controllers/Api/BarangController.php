<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barang\StoreBarangRequest;
use App\Http\Requests\Barang\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\BarangBundle;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Barang::with(['kategori', 'bundles']);

        // Filter pencarian nama / sku / barcode
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter produk tersembunyi
        if ($request->boolean('exclude_hidden', false)) {
            $query->visible();
        } elseif ($request->has('is_hidden')) {
            $query->where('is_hidden', $request->boolean('is_hidden'));
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'nama_barang');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Opsi pagination untuk Flutter
        if ($request->boolean('all', false)) {
            $barangs = $query->get();
            return $this->successResponse($barangs, 'Daftar semua produk berhasil diambil.');
        }

        $perPage = (int) $request->get('per_page', 15);
        $barangs = $query->paginate($perPage);

        return $this->successResponse($barangs, 'Daftar produk berhasil diambil.');
    }

    public function store(StoreBarangRequest $request): JsonResponse
    {
        $data = $request->validated();
        $bundles = $data['bundles'] ?? null;

        // Handle upload gambar — simpan path relatif ke DB
        // accessor gambar_full_url di model yang konversi ke full URL
        if ($request->hasFile('gambar')) {
            $data['gambar_url'] = $request->file('gambar')->store('barangs', 'public');
        }

        unset($data['gambar'], $data['bundles']);

        $barang = DB::transaction(function () use ($data, $bundles) {
            $barang = Barang::create($data);

            if (is_array($bundles)) {
                $this->syncBundles($barang, $bundles);
            }

            return $barang;
        });

        $barang->load(['kategori', 'bundles']);

        return $this->successResponse($barang, 'Produk berhasil ditambahkan.', 201);
    }

    public function show(int $id): JsonResponse
    {
        $barang = Barang::with(['kategori', 'bundles'])->find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        return $this->successResponse($barang, 'Detail produk berhasil diambil.');
    }

    public function update(UpdateBarangRequest $request, int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $data = $request->validated();
        $hasBundles = $request->boolean('sync_bundles') || array_key_exists('bundles', $data);
        $bundles = $data['bundles'] ?? [];

        // Ganti gambar jika ada file baru
        if ($request->hasFile('gambar')) {
            $barang->hapusGambar(); // hapus file lama dari storage
            $data['gambar_url'] = $request->file('gambar')->store('barangs', 'public');
        }

        unset($data['gambar'], $data['bundles']);

        DB::transaction(function () use ($barang, $data, $hasBundles, $bundles) {
            $barang->update($data);

            if ($hasBundles) {
                $this->syncBundles($barang, $bundles ?? []);
            }
        });

        $barang->load(['kategori', 'bundles']);

        return $this->successResponse($barang, 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id): JsonResponse
    {
        $barang = Barang::withCount(['detailPenjualans', 'detailBelanjas'])->find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        if ($barang->detail_penjualans_count > 0 || $barang->detail_belanjas_count > 0) {
            return $this->errorResponse(
                'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi penjualan/pembelian.',
                422
            );
        }

        $barang->hapusGambar(); // hapus file gambar dari storage
        $barang->delete();

        return $this->successResponse(null, 'Produk berhasil dihapus.');
    }

    /**
     * Hapus hanya gambar produk tanpa menghapus produk itu sendiri.
     * DELETE /api/barang/{id}/gambar
     */
    public function destroyGambar(int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        if (empty($barang->gambar_url)) {
            return $this->errorResponse('Produk ini belum memiliki gambar.', 422);
        }

        $barang->hapusGambar();
        $barang->update(['gambar_url' => null]);

        return $this->successResponse(null, 'Gambar produk berhasil dihapus.');
    }

    /**
     * Toggle status hidden/tampil produk.
     * PATCH /api/barang/{id}/toggle-hidden
     */
    public function toggleHidden(int $id): JsonResponse
    {
        $barang = Barang::with(['kategori', 'bundles'])->find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $barang->update(['is_hidden' => !$barang->is_hidden]);
        $barang->load(['kategori', 'bundles']);

        $statusText = $barang->is_hidden ? 'disembunyikan' : 'ditampilkan kembali';
        return $this->successResponse($barang, "Produk berhasil {$statusText}.");
    }

    /**
     * Endpoint khusus cek produk dengan stok menipis
     */
    public function stokMenipis(Request $request): JsonResponse
    {
        $threshold = (int) $request->get('threshold', 10);
        $barangs = Barang::with(['kategori', 'bundles'])
            ->stokMenipis($threshold)
            ->orderBy('stok', 'asc')
            ->get();

        return $this->successResponse([
            'threshold' => $threshold,
            'total_items' => $barangs->count(),
            'items' => $barangs,
        ], 'Daftar stok barang menipis berhasil diambil.');
    }

    /**
     * Daftar aturan bundling untuk produk tertentu.
     * GET /api/barang/{id}/bundles
     */
    public function getBundles(int $id): JsonResponse
    {
        $barang = Barang::with('bundles')->find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        return $this->successResponse([
            'barang_id' => $barang->id,
            'nama_barang' => $barang->nama_barang,
            'harga_ecer' => $barang->harga_jual,
            'bundles' => $barang->bundles,
        ], 'Daftar bundle produk berhasil diambil.');
    }

    /**
     * Tambah atau perbarui aturan bundling produk berdasarkan qty.
     * POST /api/barang/{id}/bundles
     */
    public function storeBundle(Request $request, int $id): JsonResponse
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'qty' => ['required', 'integer', 'min:2'],
            'harga_bundle' => ['required', 'numeric', 'min:0'],
            'nama_bundle' => ['nullable', 'string', 'max:100'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'qty.required' => 'Jumlah minimal/paket bundle wajib diisi.',
            'qty.min' => 'Jumlah bundle minimal 2 pcs.',
            'harga_bundle.required' => 'Harga bundle wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422, $validator->errors());
        }

        $validated = $validator->validated();

        $bundle = BarangBundle::updateOrCreate(
            ['barang_id' => $barang->id, 'qty' => $validated['qty']],
            [
                'harga_bundle' => $validated['harga_bundle'],
                'nama_bundle' => $validated['nama_bundle'] ?? null,
                'aktif' => $validated['aktif'] ?? true,
            ]
        );

        return $this->successResponse($bundle, 'Aturan bundle produk berhasil disimpan.', 201);
    }

    /**
     * Perbarui aturan bundling produk tertentu.
     * PUT /api/barang/{id}/bundles/{bundleId}
     */
    public function updateBundle(Request $request, int $id, int $bundleId): JsonResponse
    {
        $bundle = BarangBundle::where('barang_id', $id)->find($bundleId);

        if (!$bundle) {
            return $this->errorResponse('Aturan bundle tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'qty' => ['sometimes', 'required', 'integer', 'min:2'],
            'harga_bundle' => ['sometimes', 'required', 'numeric', 'min:0'],
            'nama_bundle' => ['nullable', 'string', 'max:100'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422, $validator->errors());
        }

        $validated = $validator->validated();

        if (isset($validated['qty']) && $validated['qty'] !== $bundle->qty) {
            $duplicate = BarangBundle::where('barang_id', $id)
                ->where('qty', $validated['qty'])
                ->where('id', '!=', $bundle->id)
                ->exists();

            if ($duplicate) {
                return $this->errorResponse("Bundle untuk jumlah {$validated['qty']} sudah ada pada produk ini.", 422);
            }
        }

        $bundle->update($validated);

        return $this->successResponse($bundle, 'Aturan bundle produk berhasil diperbarui.');
    }

    /**
     * Hapus aturan bundling produk.
     * DELETE /api/barang/{id}/bundles/{bundleId}
     */
    public function destroyBundle(int $id, int $bundleId): JsonResponse
    {
        $bundle = BarangBundle::where('barang_id', $id)->find($bundleId);

        if (!$bundle) {
            return $this->errorResponse('Aturan bundle tidak ditemukan.', 404);
        }

        $bundle->delete();

        return $this->successResponse(null, 'Aturan bundle produk berhasil dihapus.');
    }

    /**
     * Cek / simulasi perhitungan harga bundling produk (single item atau keranjang).
     * POST /api/barang/cek-harga dan POST /api/public/cek-harga
     */
    public function cekHarga(Request $request): JsonResponse
    {
        if ($request->has('items')) {
            $validator = Validator::make($request->all(), [
                'items' => ['required', 'array', 'min:1'],
                'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
                'items.*.jumlah' => ['required', 'integer', 'min:1'],
            ], [
                'items.required' => 'Daftar barang wajib diisi.',
                'items.*.barang_id.exists' => 'Produk tidak ditemukan.',
                'items.*.jumlah.min' => 'Jumlah minimal 1.',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 422, $validator->errors());
            }

            $items = $validator->validated()['items'];
            $barangIds = collect($items)->pluck('barang_id')->unique()->values();
            $barangs = Barang::with('activeBundles')->whereIn('id', $barangIds)->get()->keyBy('id');

            $hasilItems = [];
            $totalQty = 0;
            $totalNormal = 0.0;
            $totalBayar = 0.0;
            $jumlahItemBundling = 0;

            foreach ($items as $item) {
                $barang = $barangs->get($item['barang_id']);
                $kalkulasi = $barang->hitungHarga((int) $item['jumlah']);
                $kalkulasi['bundles_tersedia'] = $barang->activeBundles->values();

                $totalQty += $kalkulasi['jumlah'];
                $totalNormal += $kalkulasi['harga_normal'];
                $totalBayar += $kalkulasi['total_harga'];
                if ($kalkulasi['is_bundle_applied']) {
                    $jumlahItemBundling++;
                }
                $hasilItems[] = $kalkulasi;
            }

            return $this->successResponse([
                'items' => $hasilItems,
                'ringkasan' => [
                    'total_qty' => $totalQty,
                    'total_normal' => $totalNormal,
                    'total_bayar' => $totalBayar,
                    'total_hemat' => max(0.0, $totalNormal - $totalBayar),
                    'jumlah_item_bundling' => $jumlahItemBundling,
                ],
            ], 'Simulasi perhitungan harga bundling berhasil.');
        }

        $validator = Validator::make($request->all(), [
            'barang_id' => ['required', 'integer', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'barang_id.required' => 'ID produk wajib diisi.',
            'barang_id.exists' => 'Produk tidak ditemukan.',
            'jumlah.required' => 'Jumlah pembelian wajib diisi.',
            'jumlah.min' => 'Jumlah pembelian minimal 1.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422, $validator->errors());
        }

        $validated = $validator->validated();
        $barang = Barang::with('activeBundles')->find($validated['barang_id']);
        $kalkulasi = $barang->hitungHarga((int) $validated['jumlah']);
        $kalkulasi['bundles_tersedia'] = $barang->activeBundles->values();

        return $this->successResponse($kalkulasi, 'Perhitungan harga produk berhasil.');
    }

    private function syncBundles(Barang $barang, array $bundles): void
    {
        $barang->bundles()->delete();

        foreach ($bundles as $bundle) {
            BarangBundle::create([
                'barang_id' => $barang->id,
                'qty' => $bundle['qty'],
                'harga_bundle' => $bundle['harga_bundle'],
                'nama_bundle' => $bundle['nama_bundle'] ?? null,
                'aktif' => $bundle['aktif'] ?? true,
            ]);
        }
    }
}
