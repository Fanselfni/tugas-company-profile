<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\CompanyProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard_crud_report_or_logout(): void
    {
        foreach (['admin.dashboard', 'admin.berita.index', 'admin.berita.pdf'] as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }
        $this->post(route('admin.berita.store'), [])->assertRedirect(route('login'));
        $this->post(route('admin.logout'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_log_in_to_or_access_admin(): void
    {
        $user = User::factory()->create();
        $this->from(route('login'))->post(route('admin.login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_command_hashes_password_and_admin_can_login_and_logout(): void
    {
        $email = 'penguji@example.com';
        $password = 'Kata-sandi-pengujian-2026';
        $this->artisan('admin:create', ['email' => $email])
            ->expectsQuestion('Nama admin', 'Penguji')
            ->expectsQuestion('Kata sandi (minimal 12 karakter, maksimal 72 byte)', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->assertSuccessful();
        $admin = User::where('email', $email)->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertNotSame($password, $admin->password);
        $this->assertTrue(Hash::check($password, $admin->password));

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->from(route('login'))->post(route('admin.login'), ['email' => $email, 'password' => 'salah'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->post(route('admin.login'), ['email' => $email, 'password' => $password])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Berita')->assertSee('Penguji');
        $this->post(route('admin.logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_database_seeder_creates_admin_without_touching_existing_content_or_password(): void
    {
        $email = 'seed-admin@example.com';
        $password = 'Kata-sandi-seeder-2026';
        config([
            'seeding.sample_data' => false,
            'seeding.admin_email' => $email,
            'seeding.admin_password' => $password,
        ]);
        Berita::create(['title' => 'Berita lama']);

        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class])->assertSuccessful();
        $admin = User::where('email', $email)->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->assertDatabaseCount('beritas', 1);
        $this->assertDatabaseHas('beritas', ['title' => 'Berita lama']);
        $this->assertDatabaseCount('company_profiles', 0);

        config(['seeding.admin_password' => 'Kata-sandi-berbeda-2026']);
        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class])->assertSuccessful();
        $this->assertDatabaseCount('users', 1);
        $this->assertSame($admin->password, $admin->fresh()->password);
    }

    public function test_article_validates_updates_and_removes_uploaded_images_and_exports_pdf(): void
    {
        $this->actingAs($this->admin());
        Storage::fake('public');
        $payload = ['title' => 'Berita Pengujian', 'description' => 'Isi berita untuk pengujian.', 'author' => 'Tim Redaksi', 'published_at' => '2026-12-01', 'source' => 'https://example.com/sumber'];
        $this->get(route('admin.berita.create'))->assertOk()->assertSee('Tambah Berita');
        $this->post(route('admin.berita.store'), ['image' => UploadedFile::fake()->create('bukan-gambar.pdf')])
            ->assertSessionHasErrors(['title', 'description', 'published_at', 'image']);
        $this->post(route('admin.berita.store'), $payload + ['image' => UploadedFile::fake()->image('awal.jpg')])
            ->assertRedirect(route('admin.berita.index'));
        $berita = Berita::firstOrFail();
        $oldPath = $berita->image;
        Storage::disk('public')->assertExists($oldPath);
        $this->get(route('admin.berita.edit', $berita))->assertOk()->assertSee($payload['title']);
        $this->get(route('berita.index'))->assertOk()->assertSee($payload['title']);
        $this->get(route('berita.show', $berita))->assertOk()->assertSee('storage/'.$oldPath);

        $updated = array_replace($payload, ['title' => 'Berita Sudah Diubah']);
        $this->put(route('admin.berita.update', $berita), $updated)->assertRedirect(route('admin.berita.index'));
        $this->assertSame($oldPath, $berita->refresh()->image);
        $this->put(route('admin.berita.update', $berita), $updated + ['image' => UploadedFile::fake()->image('baru.png')])
            ->assertRedirect(route('admin.berita.index'));
        $newPath = $berita->refresh()->image;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath)->assertExists($newPath);
        $this->get(route('berita.show', $berita))->assertOk()->assertSee($updated['title']);

        $pdf = $this->get(route('admin.berita.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->delete(route('admin.berita.destroy', $berita))->assertRedirect(route('admin.berita.index'));
        Storage::disk('public')->assertMissing($newPath);
        $this->get(route('berita.show', $berita))->assertNotFound();
    }

    public function test_admin_only_manages_articles_and_old_admin_routes_are_gone(): void
    {
        $this->actingAs($this->admin());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Berita')
            ->assertDontSee('Profil Perusahaan')->assertDontSee('Layanan')->assertDontSee('Galeri');

        foreach (['profil', 'layanan', 'galeri'] as $menu) {
            $url = '/admin/'.$menu;
            $this->get($url)->assertNotFound();
            $this->get($url.'/create')->assertNotFound();
            $this->post($url)->assertNotFound();
            $this->get($url.'/1/edit')->assertNotFound();
            $this->put($url.'/1')->assertNotFound();
            $this->delete($url.'/1')->assertNotFound();
        }
    }

    public function test_company_profile_still_appears_on_the_public_site(): void
    {
        CompanyProfile::create([
            'title' => 'CoreVision Publik',
            'description' => 'Profil perusahaan tetap tersedia.',
            'email' => 'kantor@example.com',
            'address' => 'Jakarta',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('CoreVision Publik');
        $this->get(route('about'))->assertOk()->assertSee('Profil perusahaan tetap tersedia.');
        $this->get(route('contact'))->assertOk()->assertSee('kantor@example.com');
    }

    public function test_services_and_gallery_are_not_public_pages(): void
    {
        $this->get('/layanan')->assertNotFound();
        $this->get('/galeri')->assertNotFound();
        $this->get(route('home'))->assertOk()->assertDontSee('href="'.url('/layanan').'"', false)
            ->assertDontSee('href="'.url('/galeri').'"', false);
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }
}
