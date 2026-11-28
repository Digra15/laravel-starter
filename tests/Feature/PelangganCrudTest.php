<?php

// Tes ini satu satunya penjaga CRUD Pelanggan. Kalau ada yang rusak di alur tambah, edit, atau hapus, tes ini yang teriak duluan.
// Jalanin dengan: php artisan test --filter=PelangganCrudTest

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganCrudTest extends TestCase
{
    use RefreshDatabase;

    // Helper kecil: bikin user lalu login, biar tiap tes tidak ulang ulang nulis baris yang sama.
    private function login(): User
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        return $user;
    }

    public function test_halaman_daftar_pelanggan_bisa_dibuka_setelah_login(): void
    {
        $this->login();

        $response = $this->get(route('pelanggan.index'));

        $response->assertOk();
    }

    public function test_pelanggan_bisa_ditambah_lewat_form(): void
    {
        $this->login();

        $response = $this->post(route('pelanggan.store'), [
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_hp' => '081234567890',
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseHas('pelanggans', ['nama' => 'Budi Santoso']);
    }

    public function test_validasi_menolak_data_kosong(): void
    {
        $this->login();

        $response = $this->post(route('pelanggan.store'), [
            'nama' => '',
            'no_hp' => '',
            'status' => 'aktif',
        ]);

        $response->assertSessionHasErrors(['nama', 'no_hp']);
    }

    public function test_pelanggan_bisa_diedit_dan_dihapus(): void
    {
        $this->login();

        $pelanggan = Pelanggan::create([
            'nama' => 'Siti Aminah',
            'alamat' => 'Jl. Sudirman No. 5',
            'no_hp' => '081987654321',
            'status' => 'aktif',
        ]);

        $this->put(route('pelanggan.update', $pelanggan), [
            'nama' => 'Siti Aminah',
            'alamat' => 'Jl. Sudirman No. 5',
            'no_hp' => '081987654321',
            'status' => 'nonaktif',
        ])->assertRedirect(route('pelanggan.index'));

        $this->assertEquals('nonaktif', $pelanggan->fresh()->status);

        $this->delete(route('pelanggan.destroy', $pelanggan))
            ->assertRedirect(route('pelanggan.index'));

        // Soft delete: baris masih ada di database, cuma kolom deleted_at terisi.
        $this->assertSoftDeleted('pelanggans', ['id' => $pelanggan->id]);
    }
}
