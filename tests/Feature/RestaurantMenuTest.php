<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RestaurantMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_local_photographs_and_links_to_the_menu_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rasa rumah')
            ->assertSee(asset('images/food/hero-meal.jpg'))
            ->assertSee('class="nav-link active"', false)
            ->assertSee('>Beranda</a>', false)
            ->assertSee(route('menus.public.index'))
            ->assertSee(route('profile'))
            ->assertDontSee('home-table')
            ->assertDontSee(asset('images/food/nasi-goreng.jpg'))
            ->assertDontSee('images.unsplash.com');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Masakan Nusantara')
            ->assertSee(asset('images/food/ayam-bakar.jpg'))
            ->assertSee(asset('images/food/dessert.jpg'))
            ->assertSee(route('home'))
            ->assertSee(route('menus.public.index'));

        $this->get(route('story'))
            ->assertRedirect(route('profile'));

        $this->get(route('menus.public.index'))
            ->assertOk()
            ->assertSee('Daftar Menu')
            ->assertSee(asset('images/food/hero-meal.jpg'))
            ->assertSee('class="nav-link active"', false)
            ->assertSee('>Menu</a>', false);
    }

    public function test_public_menu_can_be_filtered_searched_and_viewed(): void
    {
        $food = Menu::create([
            'nama_menu' => 'Nasi Goreng',
            'kategori' => 'Makanan',
            'harga' => 25000,
            'deskripsi' => 'Nasi goreng spesial',
        ]);
        Menu::create([
            'nama_menu' => 'Es Teh Lemon',
            'kategori' => 'Minuman',
            'harga' => 12000,
            'deskripsi' => 'Teh lemon segar',
        ]);

        $this->get(route('menus.public.index'))
            ->assertOk()
            ->assertSee('Nasi Goreng')
            ->assertSee('Es Teh Lemon')
            ->assertSee(asset('images/food/nasi-goreng.jpg'))
            ->assertSee('vendor/bootstrap/css/bootstrap.min.css')
            ->assertSee('vendor/bootstrap/js/bootstrap.bundle.min.js')
            ->assertDontSee('cdn.jsdelivr.net');

        $this->get(route('menus.public.index', ['kategori' => 'Minuman', 'q' => 'Lemon']))
            ->assertOk()
            ->assertSee('Es Teh Lemon')
            ->assertDontSee('Nasi Goreng');

        $this->get(route('menus.public.show', $food))
            ->assertOk()
            ->assertSee('Nasi goreng spesial')
            ->assertSee(asset('images/food/nasi-goreng.jpg'));
    }

    public function test_admin_authentication_and_protected_pages(): void
    {
        $this->get(route('admin.menus.index'))
            ->assertRedirect(route('login'));

        $this->createAdmin();

        $this->post(route('login.store'), [
            'username' => 'admin',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.menus.index'));

        $this->get(route('login'))
            ->assertRedirect(route('admin.menus.index'));

        $this->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee('vendor/jquery/jquery-3.7.1.min.js')
            ->assertSee('vendor/datatables/js/dataTables.min.js')
            ->assertSee('vendor/datatables/js/dataTables.bootstrap5.min.js')
            ->assertDontSee('cdn.datatables.net')
            ->assertDontSee('code.jquery.com');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get(route('admin.menus.index'))->assertRedirect(route('login'));
    }

    public function test_admin_menu_detail_and_edit_views_use_local_fallback_photos(): void
    {
        $this->actingAs($this->createAdmin());
        $menu = Menu::create([
            'nama_menu' => 'Es Teh Lemon',
            'kategori' => 'Minuman',
            'harga' => 12000,
        ]);
        $photoUrl = asset('images/food/es-teh-lemon.jpg');

        $this->get(route('admin.menus.show', $menu))
            ->assertOk()
            ->assertSee($photoUrl);

        $this->get(route('admin.menus.edit', $menu))
            ->assertOk()
            ->assertSee($photoUrl);
    }

    public function test_database_seeder_creates_a_working_admin_and_menu_examples(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertTrue(Hash::check('password', $admin->password));
        $this->assertDatabaseCount('menus', 7);
        $this->assertSame(0, Menu::whereNotNull('gambar')->count());

        $catalog = $this->get(route('menus.public.index'))->assertOk();
        foreach ([
            'nasi-goreng.jpg',
            'ayam-bakar.jpg',
            'mie-goreng-jawa.jpg',
            'es-teh-lemon.jpg',
            'kopi-susu.jpg',
            'puding-cokelat.jpg',
            'pisang-goreng.jpg',
        ] as $photo) {
            $catalog->assertSee(asset('images/food/'.$photo));
        }

        $this->post(route('login.store'), [
            'username' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.menus.index'));
    }

    public function test_database_seeder_does_not_overwrite_existing_data(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('custom-password'),
        ]);
        Menu::create([
            'nama_menu' => 'Nasi Goreng Kampung',
            'kategori' => 'Dessert',
            'harga' => 99000,
            'deskripsi' => 'Data produksi yang sudah ada.',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertTrue(Hash::check('custom-password', $admin->password));
        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Nasi Goreng Kampung',
            'kategori' => 'Dessert',
            'harga' => 99000,
            'deskripsi' => 'Data produksi yang sudah ada.',
        ]);
        $this->assertDatabaseCount('menus', 7);
    }

    public function test_invalid_credentials_and_empty_menu_form_show_errors(): void
    {
        $this->createAdmin();

        $this->from(route('login'))
            ->post(route('login.store'), ['username' => 'admin', 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->actingAs(User::where('username', 'admin')->firstOrFail());

        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), [])
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors(['nama_menu', 'kategori', 'harga']);
    }

    public function test_menu_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->createAdmin());

        $this->post(route('admin.menus.store'), [
            'nama_menu' => 'Soto Ayam',
            'kategori' => 'Makanan',
            'harga' => '32000',
            'deskripsi' => 'Soto hangat dengan ayam.',
        ])->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $menu = Menu::where('nama_menu', 'Soto Ayam')->firstOrFail();
        $this->assertDatabaseHas('menus', ['id_menu' => $menu->id_menu, 'harga' => 32000]);

        $this->put(route('admin.menus.update', $menu), [
            'nama_menu' => 'Soto Ayam Spesial',
            'kategori' => 'Makanan',
            'harga' => '35000',
            'deskripsi' => 'Porsi spesial.',
        ])->assertRedirect(route('admin.menus.edit', $menu))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('menus', ['id_menu' => $menu->id_menu, 'nama_menu' => 'Soto Ayam Spesial']);

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('menus', ['id_menu' => $menu->id_menu]);
    }

    public function test_image_upload_replacement_and_deletion_cleanup(): void
    {
        Storage::fake('public');
        $this->actingAs($this->createAdmin());

        $this->post(route('admin.menus.store'), [
            'nama_menu' => 'Puding Cokelat',
            'kategori' => 'Dessert',
            'harga' => '16000',
            'gambar' => UploadedFile::fake()->image('puding.jpg'),
        ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('nama_menu', 'Puding Cokelat')->firstOrFail();
        $oldImage = $menu->gambar;
        Storage::disk('public')->assertExists($oldImage);
        $this->get(route('menus.public.index'))->assertSee(asset('storage/'.$oldImage));
        $this->assertFileExists(public_path('storage/'.$oldImage));

        $this->put(route('admin.menus.update', $menu), [
            'nama_menu' => 'Puding Cokelat',
            'kategori' => 'Dessert',
            'harga' => '17000',
            'gambar' => UploadedFile::fake()->image('puding-baru.png'),
        ])->assertRedirect(route('admin.menus.edit', $menu));

        $menu->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($menu->gambar);
        $this->assertFileDoesNotExist(public_path('storage/'.$oldImage));

        $newImage = $menu->gambar;
        $this->delete(route('admin.menus.destroy', $menu));
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_image_must_be_jpg_or_png_and_no_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $this->actingAs($this->createAdmin());

        $payload = [
            'nama_menu' => 'Menu Upload',
            'kategori' => 'Makanan',
            'harga' => '10000',
            'gambar' => UploadedFile::fake()->image('terlalu-besar.jpg')->size(2049),
        ];

        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), $payload)
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors('gambar');

        $payload['gambar'] = UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain');
        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), $payload)
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_admin_can_download_a_pdf_report(): void
    {
        $this->actingAs($this->createAdmin());
        Menu::create([
            'nama_menu' => 'Kopi Susu',
            'kategori' => 'Minuman',
            'harga' => 18000,
        ]);

        $this->get(route('admin.menus.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('laporan-menu-restoran.pdf');
    }

    public function test_negative_price_and_invalid_category_are_rejected(): void
    {
        $this->actingAs($this->createAdmin());

        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), [
                'nama_menu' => 'Menu Tidak Valid',
                'kategori' => 'Lainnya',
                'harga' => '-100',
            ])
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors(['kategori', 'harga']);

        $this->assertDatabaseCount('menus', 0);
    }

    private function createAdmin(): User
    {
        return User::create([
            'username' => 'admin',
            'password' => 'secret123',
        ]);
    }
}
