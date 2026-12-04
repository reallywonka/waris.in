<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_item_detail_page(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'faculty' => 'Fasilkom',
            'batch' => '2022',
        ]);

        $item = Item::create([
            'user_id' => $user->id,
            'title' => 'Buku Kalkulus Purcel Edisi 9',
            'category' => 'Buku & Modul',
            'condition' => 'Bekas Layak Pakai',
            'condition_note' => 'Ada coretan stabilo di bab 3',
            'description' => 'Buku wajib kalkulus 1 & 2 semester kemarin.',
            'mode' => 'harga_pas',
            'price' => 45000,
            'contact_info' => '08123456789',
            'meetup_location' => 'Perpustakaan Pusat Lt 1',
            'time_handover' => 'Senin - Kamis jam 16:00',
            'status' => 'available',
        ]);

        $response = $this->get(route('items.show', $item));

        $response->assertStatus(200);
        $response->assertSee('Buku Kalkulus Purcel Edisi 9');
        $response->assertSee('Rp 45.000');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Perpustakaan Pusat Lt 1');
        $response->assertSee('Ada coretan stabilo di bab 3');
    }

    public function test_owner_sees_management_options_on_item_detail(): void
    {
        $owner = User::factory()->create(['name' => 'Owner Mahasiswa']);
        $item = Item::create([
            'user_id' => $owner->id,
            'title' => 'Kalkulator Casio fx-991EX',
            'category' => 'Elektronik',
            'condition' => 'Seperti Baru',
            'description' => 'Masih mulus baru dipakai 1 semester.',
            'mode' => 'gratis',
            'contact_info' => '0812999999',
            'status' => 'available',
        ]);

        $response = $this->actingAs($owner)->get(route('items.show', $item));

        $response->assertStatus(200);
        $response->assertSee('Barang Milik Kamu');
        $response->assertSee('Kelola Barang Saya');
        $response->assertSee('Hapus Barang');
    }

    public function test_non_owner_sees_claim_modal_and_cta_button(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik']);
        $buyer = User::factory()->create(['name' => 'Pembeli']);
        $item = Item::create([
            'user_id' => $owner->id,
            'title' => 'Jas Lab Farmasi Ukuran L',
            'category' => 'Alat Praktikum',
            'condition' => 'Bekas Layak Pakai',
            'description' => 'Dipakai saat praktikum biologi farmasi.',
            'mode' => 'harga_pas',
            'price' => 35000,
            'contact_info' => '08123456789',
            'status' => 'available',
        ]);

        $response = $this->actingAs($buyer)->get(route('items.show', $item));

        $response->assertStatus(200);
        $response->assertSee('Ajukan Pembelian Harga Pas');
        $response->assertSee('Ajukan Beli Harga Pas');
        $response->assertSee(route('claims.store', $item));
        $response->assertDontSee('style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"', false);
    }

    public function test_authenticated_user_sees_navigation_and_dashboard_my_items(): void
    {
        $user = User::factory()->create([
            'name' => 'Arsha Student',
            'study_program' => 'Farmasi',
            'semester' => 5,
        ]);

        $item = Item::create([
            'user_id' => $user->id,
            'title' => 'Mikroskop Mini Mahasiswa',
            'category' => 'Alat Praktikum',
            'condition' => 'Seperti Baru',
            'description' => 'Barang praktikum pribadi.',
            'mode' => 'harga_pas',
            'price' => 50000,
            'contact_info' => '0811223344',
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Barang Saya');
        $response->assertSee('Pengajuan Masuk');
        $response->assertSee('Pengajuan Saya');
        $response->assertSee('Barang yang Sedang Kamu Tawarkan / Jual');
        $response->assertSee('Mikroskop Mini Mahasiswa');
    }

    public function test_owner_can_delete_available_and_locked_items_with_stored_images(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        Storage::disk('public')->put('items/foto-tes.jpg', 'dummy-image');

        $item = Item::create([
            'user_id' => $owner->id,
            'title' => 'Kalkulator Siap Hapus',
            'category' => 'Elektronik & Gadget Belajar',
            'condition' => 'Seperti Baru',
            'description' => 'Dipakai satu semester.',
            'mode' => 'harga_pas',
            'price' => 50000,
            'contact_info' => '08123456789',
            'status' => 'locked',
        ]);

        $item->images()->create([
            'image_path' => 'items/foto-tes.jpg',
            'is_primary' => true,
        ]);

        // Non-pemilik ditolak (403)
        $this->actingAs($otherUser)
            ->delete(route('items.destroy', $item))
            ->assertForbidden();

        // Pemilik bisa menghapus meskipun berstatus locked
        $this->actingAs($owner)
            ->delete(route('items.destroy', $item))
            ->assertRedirect(route('items.my'));

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing('items/foto-tes.jpg');
    }

    public function test_owner_cannot_edit_locked_item(): void
    {
        $owner = User::factory()->create();

        $item = Item::create([
            'user_id' => $owner->id,
            'title' => 'Kamera Terkunci',
            'category' => 'Elektronik & Gadget Belajar',
            'condition' => 'Seperti Baru',
            'description' => 'Sudah disepakati COD.',
            'mode' => 'harga_pas',
            'price' => 250000,
            'contact_info' => '08123456789',
            'status' => 'locked',
        ]);

        $this->actingAs($owner)
            ->get(route('items.edit', $item))
            ->assertRedirect(route('items.my'))
            ->assertSessionHas('error');

        $this->actingAs($owner)
            ->put(route('items.update', $item), [
                'title' => 'Judul Diubah Paksa',
                'category' => 'Elektronik & Gadget Belajar',
                'condition' => 'Seperti Baru',
                'description' => 'Sudah disepakati COD.',
                'mode' => 'harga_pas',
                'price' => 500000,
                'contact_info' => '08123456789',
            ])
            ->assertRedirect(route('items.my'))
            ->assertSessionHas('error');

        $this->assertSame('Kamera Terkunci', $item->fresh()->title);
    }

    public function test_catalog_faculty_count_only_counts_active_students_with_items(): void
    {
        User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'faculty' => 'Direktorat Kemahasiswaan',
        ]);

        User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'active',
            'faculty' => 'Farmasi',
        ]);

        $suspendedOwner = User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'suspended',
            'faculty' => 'Teknik Mesin',
        ]);

        Item::create([
            'user_id' => $suspendedOwner->id,
            'title' => 'Barang Akun Ditangguhkan',
            'category' => 'Lainnya',
            'condition' => 'Bekas Layak Pakai',
            'description' => 'Tidak boleh terhitung.',
            'mode' => 'gratis',
            'contact_info' => '08120000000',
            'status' => 'available',
        ]);

        // Belum ada barang dari mahasiswa aktif -> Fakultas = 0
        $this->get(route('items.index'))->assertViewHas('fakultasCount', 0);

        $activeOwner = User::factory()->create([
            'role' => 'mahasiswa',
            'status' => 'active',
            'faculty' => 'Fasilkom',
        ]);

        Item::create([
            'user_id' => $activeOwner->id,
            'title' => 'Buku Struktur Data',
            'category' => 'Buku & Modul',
            'condition' => 'Seperti Baru',
            'description' => 'Barang aktif dari Fasilkom.',
            'mode' => 'gratis',
            'contact_info' => '08121111111',
            'status' => 'available',
        ]);

        // Hanya Fasilkom (1) yang punya listing aktif
        $this->get(route('items.index'))->assertViewHas('fakultasCount', 1);
    }
}
