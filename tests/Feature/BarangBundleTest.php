<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\BarangBundle;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangBundleTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;
    protected User $kasir;
    protected Kategori $kategori;
    protected Barang $mie;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pemilik = User::factory()->create([
            'name' => 'Pemilik Toko',
            'email' => 'pemilik@bundle.test',
            'password' => bcrypt('password123'),
            'role' => 'pemilik',
        ]);

        $this->kasir = User::factory()->create([
            'name' => 'Kasir Toko',
            'email' => 'kasir@bundle.test',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Makanan Instan',
        ]);

        $this->mie = Barang::create([
            'kode_sku' => 'MIE-001',
            'barcode' => '899111222333',
            'nama_barang' => 'Mie Instan Goreng',
            'kategori_id' => $this->kategori->id,
            'harga_beli' => 2500,
            'harga_jual' => 3000,
            'stok' => 50,
            'satuan' => 'pcs',
        ]);

        BarangBundle::create([
            'barang_id' => $this->mie->id,
            'qty' => 5,
            'harga_bundle' => 14000,
            'nama_bundle' => 'Paket 5 Mie',
            'aktif' => true,
        ]);
    }

    public function test_cek_harga_bundling_single_item(): void
    {
        // Beli 3 (ecer): 3 * 3000 = 9000
        $resEcer = $this->postJson('/api/public/cek-harga', [
            'barang_id' => $this->mie->id,
            'jumlah' => 3,
        ]);

        $resEcer->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.total_harga', 9000)
            ->assertJsonPath('data.harga_normal', 9000)
            ->assertJsonPath('data.total_hemat', 0)
            ->assertJsonPath('data.is_bundle_applied', false);

        // Beli 5 (1 bundle): 14000 (hemat 1000)
        $resBundle = $this->postJson('/api/public/cek-harga', [
            'barang_id' => $this->mie->id,
            'jumlah' => 5,
        ]);

        $resBundle->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.total_harga', 14000)
            ->assertJsonPath('data.harga_normal', 15000)
            ->assertJsonPath('data.total_hemat', 1000)
            ->assertJsonPath('data.harga_satuan_efektif', 2800)
            ->assertJsonPath('data.is_bundle_applied', true)
            ->assertJsonPath('data.rincian_bundle.0.jumlah_bundle', 1)
            ->assertJsonPath('data.sisa_ecer.jumlah', 0);

        // Beli 7 (1 bundle + 2 ecer): 14000 + 6000 = 20000
        $resCampur = $this->postJson('/api/public/cek-harga', [
            'barang_id' => $this->mie->id,
            'jumlah' => 7,
        ]);

        $resCampur->assertStatus(200)
            ->assertJsonPath('data.total_harga', 20000)
            ->assertJsonPath('data.harga_normal', 21000)
            ->assertJsonPath('data.total_hemat', 1000)
            ->assertJsonPath('data.rincian_bundle.0.jumlah_bundle', 1)
            ->assertJsonPath('data.sisa_ecer.jumlah', 2)
            ->assertJsonPath('data.sisa_ecer.subtotal', 6000);
    }

    public function test_cek_harga_bundling_multi_tier_dan_keranjang(): void
    {
        // Tambah tier kedua: beli 10 = 27000
        BarangBundle::create([
            'barang_id' => $this->mie->id,
            'qty' => 10,
            'harga_bundle' => 27000,
            'nama_bundle' => 'Paket 10 Mie',
            'aktif' => true,
        ]);

        // Simulasi keranjang via endpoint terautentikasi kasir
        // Beli 12 mie = 1x paket 10 (27000) + 2x ecer (6000) = 33000 (normal 36000, hemat 3000)
        $res = $this->actingAs($this->kasir, 'sanctum')->postJson('/api/barang/cek-harga', [
            'items' => [
                [
                    'barang_id' => $this->mie->id,
                    'jumlah' => 12,
                ],
            ],
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.items.0.total_harga', 33000)
            ->assertJsonPath('data.ringkasan.total_normal', 36000)
            ->assertJsonPath('data.ringkasan.total_bayar', 33000)
            ->assertJsonPath('data.ringkasan.total_hemat', 3000);
    }

    public function test_pemilik_bisa_kelola_bundle_dan_kasir_ditolak(): void
    {
        // Kasir tidak boleh menambah bundle
        $this->actingAs($this->kasir, 'sanctum')
            ->postJson("/api/barang/{$this->mie->id}/bundles", [
                'qty' => 10,
                'harga_bundle' => 27000,
            ])
            ->assertStatus(403);

        // Pemilik bisa menambah bundle
        $createRes = $this->actingAs($this->pemilik, 'sanctum')
            ->postJson("/api/barang/{$this->mie->id}/bundles", [
                'qty' => 10,
                'harga_bundle' => 27000,
                'nama_bundle' => 'Paket 10 Pcs',
            ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.qty', 10)
            ->assertJsonPath('data.harga_bundle', 27000);

        $bundleId = $createRes->json('data.id');

        // Kasir bisa melihat daftar bundle
        $this->actingAs($this->kasir, 'sanctum')
            ->getJson("/api/barang/{$this->mie->id}/bundles")
            ->assertStatus(200)
            ->assertJsonCount(2, 'data.bundles');

        // Pemilik bisa update bundle
        $this->actingAs($this->pemilik, 'sanctum')
            ->putJson("/api/barang/{$this->mie->id}/bundles/{$bundleId}", [
                'harga_bundle' => 26500,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.harga_bundle', 26500);

        // Pemilik bisa hapus bundle
        $this->actingAs($this->pemilik, 'sanctum')
            ->deleteJson("/api/barang/{$this->mie->id}/bundles/{$bundleId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('barang_bundles', ['id' => $bundleId]);
    }

    public function test_create_barang_dengan_bundles_langsung(): void
    {
        $res = $this->actingAs($this->pemilik, 'sanctum')->postJson('/api/barang', [
            'kode_sku' => 'KOPI-001',
            'nama_barang' => 'Kopi Sachet',
            'kategori_id' => $this->kategori->id,
            'harga_beli' => 1200,
            'harga_jual' => 1500,
            'stok' => 100,
            'satuan' => 'pcs',
            'bundles' => [
                ['qty' => 10, 'harga_bundle' => 13500, 'nama_bundle' => '1 Renteng'],
            ],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.bundles.0.qty', 10)
            ->assertJsonPath('data.bundles.0.harga_bundle', 13500);
    }

    public function test_penjualan_pos_otomatis_pakai_harga_bundle(): void
    {
        $res = $this->actingAs($this->kasir, 'sanctum')->postJson('/api/penjualan', [
            'metode_pembayaran' => 'tunai',
            'jumlah_bayar' => 20000,
            'items' => [
                [
                    'barang_id' => $this->mie->id,
                    'jumlah' => 5,
                ],
            ],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.total_belanja', 14000)
            ->assertJsonPath('data.kembalian', 6000)
            ->assertJsonPath('data.details.0.subtotal', 14000)
            ->assertJsonPath('data.details.0.harga_jual_satuan', 2800);

        $this->mie->refresh();
        $this->assertEquals(45, $this->mie->stok);
    }

    public function test_pesanan_online_otomatis_pakai_harga_bundle(): void
    {
        $res = $this->postJson('/api/public/pesanan', [
            'nama_pemesan' => 'Budi',
            'items' => [
                [
                    'barang_id' => $this->mie->id,
                    'jumlah' => 5,
                ],
            ],
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.pesanan.total_harga', 14000)
            ->assertJsonPath('data.pesanan.details.0.subtotal', 14000)
            ->assertJsonPath('data.pesanan.details.0.harga_satuan', 2800);
    }
}

