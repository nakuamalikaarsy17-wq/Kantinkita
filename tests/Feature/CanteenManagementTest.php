<?php

namespace Tests\Feature;

use App\Models\Canteen;
use App\Models\Menu;
use App\Models\User;
use Database\Seeders\CanteenSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanteenManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_canteen_and_assign_a_menu_to_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.canteens.index'))
            ->assertOk()
            ->assertSee('Eko Kantin');

        $this->get(route('admin.canteens.create'))->assertOk();
        $this->get(route('admin.menus.create'))->assertOk()->assertSee('Toko Kantin');

        $this->post(route('admin.canteens.store'), [
                'nama_kantin' => 'Kantin Baru',
                'lokasi' => 'Gedung C',
                'deskripsi' => 'Menu baru untuk mahasiswa.',
            ])
            ->assertRedirect(route('admin.canteens.index'));

        $canteen = Canteen::where('nama_kantin', 'Kantin Baru')->firstOrFail();

        $this->post(route('admin.menus.store'), [
            'canteen_id' => $canteen->id,
            'nama_menu' => 'Mie Kantin Baru',
            'kategori' => 'Makanan',
            'harga' => 12000,
            'stok' => 10,
            'deskripsi' => 'Mie dengan sayuran segar.',
        ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('nama_menu', 'Mie Kantin Baru')->firstOrFail();
        $this->get(route('admin.canteens.edit', $canteen))->assertOk();
        $this->get(route('admin.menus.edit', $menu))->assertOk()->assertSee('Kantin Baru');

        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Mie Kantin Baru',
            'canteen_id' => $canteen->id,
        ]);
    }

    public function test_admin_cannot_delete_a_canteen_that_still_has_menus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $canteen = Canteen::create(['nama_kantin' => 'Kantin Berisi']);
        $this->createMenu($canteen, 'Menu Tersimpan');

        $this->actingAs($admin)
            ->delete(route('admin.canteens.destroy', $canteen))
            ->assertRedirect(route('admin.canteens.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('canteens', ['id' => $canteen->id]);
    }

    public function test_student_catalog_only_shows_menus_from_the_selected_canteen(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $eko = Canteen::where('nama_kantin', 'Eko Kantin')->firstOrFail();
        $buSari = Canteen::create(['nama_kantin' => 'Kantin Bu Sari']);
        $this->createMenu($eko, 'Nasi Eko');
        $this->createMenu($buSari, 'Siomay Bu Sari');

        $this->actingAs($student)
            ->get(route('mahasiswa.katalog.index', ['kantin' => $eko->id]))
            ->assertOk()
            ->assertSee('Nasi Eko')
            ->assertDontSee('Siomay Bu Sari')
            ->assertSee('Eko Kantin');
    }

    public function test_cart_rejects_menus_from_a_second_canteen(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $eko = Canteen::where('nama_kantin', 'Eko Kantin')->firstOrFail();
        $buSari = Canteen::create(['nama_kantin' => 'Kantin Bu Sari']);
        $ekoMenu = $this->createMenu($eko, 'Nasi Eko');
        $buSariMenu = $this->createMenu($buSari, 'Siomay Bu Sari');

        $this->actingAs($student)
            ->from(route('mahasiswa.katalog.index'))
            ->post(route('mahasiswa.cart.add', $ekoMenu))
            ->assertRedirect(route('mahasiswa.katalog.index'));

        $this->get(route('mahasiswa.cart.index'))
            ->assertOk()
            ->assertSee('Eko Kantin');

        $this->from(route('mahasiswa.katalog.index'))
            ->post(route('mahasiswa.cart.add', $buSariMenu))
            ->assertRedirect(route('mahasiswa.katalog.index'))
            ->assertSessionHas('error')
            ->assertSessionHas('cart', function ($cart) use ($ekoMenu) {
                return array_keys($cart) === [$ekoMenu->id];
            });
    }

    public function test_sample_canteens_have_separate_menus_and_can_be_seeded_repeatedly(): void
    {
        $this->seed(CanteenSeeder::class);
        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);

        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Nasi Goreng Spesial',
            'canteen_id' => Canteen::where('nama_kantin', 'Eko Kantin')->value('id'),
        ]);
        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Siomay Komplit',
            'canteen_id' => Canteen::where('nama_kantin', 'Kantin Bu Sari')->value('id'),
        ]);
        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Soto Ayam Sejahtera',
            'canteen_id' => Canteen::where('nama_kantin', 'Kantin Sejahtera')->value('id'),
        ]);
        $this->assertSame(12, Menu::count());
    }

    private function createMenu(Canteen $canteen, string $name): Menu
    {
        return Menu::create([
            'canteen_id' => $canteen->id,
            'nama_menu' => $name,
            'kategori' => 'Makanan',
            'harga' => 10000,
            'stok' => 10,
        ]);
    }
}
