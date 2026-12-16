<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HewanManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_ten_pet_records_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('hewans', 10);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame(config('admin.username'), $admin->username);
        $this->assertTrue(Hash::check(config('admin.password'), $admin->password));

        Hewan::where('nama_hewan', 'Milo')->update(['gambar' => 'hewan/user-upload.jpg']);
        Hewan::where('nama_hewan', 'Luna')->update(['gambar' => null]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('hewans', 10);
        $this->assertDatabaseHas('hewans', [
            'nama_hewan' => 'Milo',
            'gambar' => 'hewan/user-upload.jpg',
        ]);
        $this->assertDatabaseHas('hewans', [
            'nama_hewan' => 'Luna',
            'gambar' => 'images/pets/luna-turkish-angora.jpg',
        ]);
    }

    public function test_admin_table_renders_local_photos_for_seeded_animals(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@example.com')->firstOrFail());

        $photoPaths = [
            'images/pets/milo-persia.jpg',
            'images/pets/oki-lovebird.jpg',
            'images/pets/bobby-beagle.png',
            'images/pets/wana-arwana.jpg',
            'images/pets/luna-turkish-angora.jpg',
            'images/pets/kiko-holland-lop.jpg',
            'images/pets/coco-syrian-hamster.jpg',
            'images/pets/nala-red-eared-slider.jpg',
            'images/pets/rio-betta.jpg',
            'images/pets/cici-budgerigar.jpg',
        ];

        $response = $this->get(route('admin.hewans.index'));

        $response->assertOk();
        foreach ($photoPaths as $photoPath) {
            if (str_starts_with($photoPath, 'http://') || str_starts_with($photoPath, 'https://')) {
                $response->assertSee(htmlspecialchars($photoPath, ENT_QUOTES, 'UTF-8'), false);
            } elseif (str_starts_with($photoPath, 'images/pets/')) {
                $this->assertFileExists(public_path($photoPath));
                $response->assertSee(asset($photoPath), false);
            } else {
                $this->assertFileExists(storage_path('app/public/'.$photoPath));
                $response->assertSee(asset('storage/'.$photoPath), false);
            }
        }
    }

    public function test_public_homepage_shows_pet_records_without_login(): void
    {
        Hewan::create([
            'nama_hewan' => 'Milo',
            'jenis' => 'Mamalia',
            'usia' => 3,
            'pemilik' => 'Nadia',
            'ras_spesies' => 'Kucing Persia',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Milo')
            ->assertSee('Kucing Persia');
    }

    public function test_admin_routes_require_login_and_valid_credentials_open_the_panel(): void
    {
        $this->get(route('admin.hewans.index'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'username' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.hewans.index'));

        $this->get(route('admin.hewans.index'))->assertOk();
        $this->get(route('login'))->assertRedirect(route('admin.hewans.index'));
    }

    public function test_admin_can_create_update_delete_and_export_pet_records(): void
    {
        Storage::fake('public');
        $this->actingAs(User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]));

        $this->post(route('admin.hewans.store'), [
            'nama_hewan' => 'Milo',
            'jenis' => 'Mamalia',
            'usia' => 3,
            'pemilik' => 'Nadia',
            'ras_spesies' => 'Kucing Persia',
            'gambar' => UploadedFile::fake()->image('milo.jpg'),
        ])->assertRedirect(route('admin.hewans.index'));

        $hewan = Hewan::firstOrFail();
        $this->assertDatabaseHas('hewans', ['nama_hewan' => 'Milo', 'pemilik' => 'Nadia']);
        Storage::disk('public')->assertExists($hewan->gambar);

        $this->put(route('admin.hewans.update', $hewan), [
            'nama_hewan' => 'Milo Baru',
            'jenis' => 'Mamalia',
            'usia' => 4,
            'pemilik' => 'Nadia',
            'ras_spesies' => 'Kucing Persia',
        ])->assertRedirect(route('admin.hewans.index'));
        $this->assertDatabaseHas('hewans', ['id' => $hewan->id, 'nama_hewan' => 'Milo Baru', 'usia' => 4]);

        $this->get(route('admin.hewans.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->delete(route('admin.hewans.destroy', $hewan))
            ->assertRedirect(route('admin.hewans.index'));
        $this->assertDatabaseMissing('hewans', ['id' => $hewan->id]);
    }

    public function test_pet_form_validates_required_fields_and_image(): void
    {
        $this->actingAs(User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]));

        $this->post(route('admin.hewans.store'), [
            'nama_hewan' => 'Milo',
            'jenis' => 'Mamalia',
            'usia' => -1,
        ])->assertSessionHasErrors(['usia', 'pemilik', 'ras_spesies', 'gambar']);
    }
}
