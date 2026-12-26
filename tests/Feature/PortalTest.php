<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\ExchangeProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portal_pages_load_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Menghubungkan Kampus dengan Jejaring Global');
        $this->get('/profil')->assertOk()->assertSee('Visi');
        $this->get('/mou')->assertOk()->assertSee('Universiti Teknologi Malaysia');
        $this->get('/pertukaran')->assertOk()->assertSee('ASEAN Student Mobility');
        $this->get('/berita')->assertOk()->assertSee('Berita Terkini');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Resmi');
        $this->get('/program-studi')->assertOk()->assertSee('Teknik Informatika');
        $this->get('/fasilitas')->assertOk()->assertSee('International Lounge');
    }

    public function test_mou_catalog_supports_filters_and_unique_slug_detail(): void
    {
        $response = $this->get('/mou?type=MoU&country=Malaysia&status=aktif');
        $response->assertOk()
            ->assertSee('Universiti Teknologi Malaysia')
            ->assertDontSee('Nagaoka University of Technology');

        $agreement = Agreement::query()->where('slug', 'mou-universiti-teknologi-malaysia')->firstOrFail();

        $this->get('/mou/'.$agreement->slug)
            ->assertOk()
            ->assertSee($agreement->document_number)
            ->assertSee('ASEAN Student Mobility');
    }

    public function test_exchange_catalog_filters_and_detail_show_related_mou(): void
    {
        $this->get('/pertukaran?direction=inbound&status=dibuka')
            ->assertOk()
            ->assertSee('Nanyang Polytechnic')
            ->assertDontSee('ASEAN Student Mobility');

        $program = ExchangeProgram::query()->where('slug', 'asean-student-mobility-utm-2027')->firstOrFail();

        $this->get('/pertukaran/'.$program->slug)
            ->assertOk()
            ->assertSee('KUI/MOU/INT/2025/001');
    }

    public function test_guest_is_redirected_to_login_and_can_authenticate(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'admin@kui.ac.id',
            'password' => 'AdminKUI2026!',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Dashboard Overview');
    }

    public function test_editor_can_crud_agreements_with_auto_unique_slug(): void
    {
        $editor = User::query()->where('email', 'editor@kui.ac.id')->firstOrFail();

        $this->actingAs($editor)->post('/admin/agreements', [
            'document_number' => 'KUI/MOU/INT/2026/099',
            'title' => 'Kerja Sama Riset Energi Hijau',
            'partner_name' => 'University of Groningen',
            'country' => 'Belanda',
            'scope' => 'internasional',
            'document_type' => 'MoU',
            'focus_area' => 'Riset Bersama',
            'start_date' => '2026-10-01',
            'end_date' => '2029-09-30',
            'status' => 'aktif',
            'summary' => 'Kolaborasi penelitian bersama dan pertukaran peneliti.',
        ])->assertRedirect('/admin/agreements');

        $created = Agreement::query()->where('document_number', 'KUI/MOU/INT/2026/099')->firstOrFail();
        $this->assertSame('kerja-sama-riset-energi-hijau', $created->slug);

        // Pastikan judul sama tetap menghasilkan slug unik
        $this->actingAs($editor)->post('/admin/agreements', [
            'document_number' => 'KUI/MOU/INT/2026/100',
            'title' => 'Kerja Sama Riset Energi Hijau',
            'partner_name' => 'Delft University of Technology',
            'country' => 'Belanda',
            'scope' => 'internasional',
            'document_type' => 'MoA',
            'focus_area' => 'Riset Bersama',
            'start_date' => '2026-11-01',
            'end_date' => '2029-10-31',
            'status' => 'aktif',
            'summary' => 'Perjanjian turunan riset energi berkelanjutan.',
        ])->assertRedirect('/admin/agreements');

        $second = Agreement::query()->where('document_number', 'KUI/MOU/INT/2026/100')->firstOrFail();
        $this->assertSame('kerja-sama-riset-energi-hijau-2', $second->slug);

        $this->actingAs($editor)->delete('/admin/agreements/'.$second->id)
            ->assertRedirect('/admin/agreements');
        $this->assertDatabaseMissing('agreements', ['id' => $second->id]);
    }

    public function test_server_side_validation_rejects_invalid_agreement_payload(): void
    {
        $admin = User::query()->where('email', 'admin@kui.ac.id')->firstOrFail();

        $this->actingAs($admin)->post('/admin/agreements', [
            'document_number' => '',
            'title' => '',
            'partner_name' => 'Mitra Uji',
            'country' => 'Jepang',
            'scope' => 'internasional',
            'document_type' => 'MoU',
            'focus_area' => 'Riset',
            'start_date' => '2027-05-01',
            'end_date' => '2026-01-01',
            'status' => 'aktif',
            'summary' => 'Ringkasan',
        ])->assertSessionHasErrors(['document_number', 'title', 'end_date']);
    }

    public function test_editor_is_forbidden_from_user_management_and_admin_only_modules(): void
    {
        $editor = User::query()->where('email', 'editor@kui.ac.id')->firstOrFail();

        // Bukti wajib: editor ditolak (403) pada manajemen pengguna
        $this->actingAs($editor)->get('/admin/users')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/users/create')->assertStatus(403);
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Hacker',
            'email' => 'hack@kui.ac.id',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(403);

        // Modul admin-only lainnya juga wajib 403
        $this->actingAs($editor)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/study-programs')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/facilities')->assertStatus(403);
    }

    public function test_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $admin = User::query()->where('email', 'admin@kui.ac.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('editor@kui.ac.id');

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor2@kui.ac.id',
            'role' => 'editor',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', ['email' => 'editor2@kui.ac.id', 'role' => 'editor']);

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)
            ->assertRedirect('/admin/users')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
