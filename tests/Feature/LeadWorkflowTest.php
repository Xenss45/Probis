<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use App\Notifications\NewLeadNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LeadWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_introduces_the_program_and_links_to_the_interest_form(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kenali Program Studi')
            ->assertSee('Mengenal bidang Teknik Informatika')
            ->assertSee('Aplikasi dan perangkat lunak')
            ->assertSee('Halaman ini menyajikan informasi awal')
            ->assertSee('Minta informasi PMB')
            ->assertSee('/daftar')
            ->assertSee('Bagaimana alurnya?')
            ->assertSee('Kontak ditinjau')
            ->assertSee('Pertanyaan yang sering diajukan')
            ->assertSee('Apakah formulir minat ini merupakan pendaftaran mahasiswa?')
            ->assertDontSee('prototipe')
            ->assertDontSee('data contoh')
            ->assertDontSee('kanal resmi')
            ->assertDontSee('Mulai dari bertanya')
            ->assertSee('bukan merupakan pendaftaran mahasiswa');
    }

    public function test_database_seeder_can_be_run_more_than_once(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('leads', 20);
        $this->assertDatabaseCount('lead_status_logs', 42);
    }

    public function test_public_form_stores_a_normalized_lead_and_notifies_admin(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $secondAdmin = User::factory()->create(['role' => 'admin']);

        $this->followingRedirects()
            ->post(route('leads.store'), $this->validLeadData())
            ->assertOk()
            ->assertSee('<dialog class="success-dialog"', false)
            ->assertSee('Data minat berhasil dikirim')
            ->assertSee('Data minatmu sudah masuk')
            ->assertDontSee('NOTIFIKASI SISTEM / PMB')
            ->assertDontSee('BASIS DATA');

        $this->assertDatabaseHas('leads', [
            'name' => 'Nadia Putri',
            'phone' => '081234567890',
            'phone_normalized' => '081234567890',
            'email' => 'nadia@example.test',
            'status' => Lead::STATUS_BARU,
        ]);
        $this->assertDatabaseHas('lead_status_logs', [
            'from_status' => null,
            'to_status' => Lead::STATUS_BARU,
        ]);
        Notification::assertSentTo($admin, NewLeadNotification::class);
        Notification::assertSentTo($secondAdmin, NewLeadNotification::class);
    }

    public function test_public_form_marks_a_lead_duplicate_by_normalized_phone_or_email(): void
    {
        Notification::fake();
        $this->createLead([
            'phone' => '081234567890',
            'phone_normalized' => '081234567890',
        ]);

        $this->followingRedirects()->post(route('leads.store'), $this->validLeadData([
            'phone' => '+62 812-3456-7890',
            'email' => 'nadia.lain@example.test',
        ]))
            ->assertOk()
            ->assertSee('Kontak ini sudah tercatat sebelumnya.');

        $this->assertDatabaseHas('leads', [
            'email' => 'nadia.lain@example.test',
            'phone_normalized' => '081234567890',
            'status' => Lead::STATUS_DUPLIKAT,
        ]);

        $this->createLead([
            'name' => 'Email sudah ada',
            'email' => 'email-duplicate@example.test',
            'phone' => '081200000010',
            'phone_normalized' => '081200000010',
        ]);

        $this->followingRedirects()->post(route('leads.store'), $this->validLeadData([
            'phone' => '081200000011',
            'email' => 'email-duplicate@example.test',
        ]))
            ->assertOk()
            ->assertSee('Data minat sudah tercatat')
            ->assertSee('Staf akan meninjau data agar tidak terjadi kontak ganda.');

        $this->assertDatabaseHas('leads', [
            'phone_normalized' => '081200000011',
            'status' => Lead::STATUS_DUPLIKAT,
        ]);
    }

    public function test_only_admin_can_change_lead_status(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $lead = $this->createLead();

        $this->actingAs($viewer)
            ->post(route('admin.leads.valid', $lead))
            ->assertForbidden();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => Lead::STATUS_BARU,
        ]);
        $this->assertDatabaseCount('lead_status_logs', 0);
    }

    public function test_admin_contact_action_records_the_response_time_in_minutes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->travelTo(Carbon::parse('2026-12-06 12:00:00'));

        $lead = $this->createLead([
            'status' => Lead::STATUS_VALID,
            'validated_at' => now()->subMinutes(24),
        ]);
        DB::table('leads')
            ->where('id', $lead->id)
            ->update(['created_at' => now()->subMinutes(24)->subSeconds(30)]);

        $this->actingAs($admin)
            ->post(route('admin.leads.contact', $lead), ['note' => 'Sudah dihubungi, meminta informasi biaya.'])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => Lead::STATUS_SUDAH_DIHUBUNGI,
            'contacted_by' => $admin->id,
            'response_minutes' => 24,
            'note' => 'Sudah dihubungi, meminta informasi biaya.',
        ]);
        $this->assertDatabaseHas('lead_status_logs', [
            'lead_id' => $lead->id,
            'user_id' => $admin->id,
            'from_status' => Lead::STATUS_VALID,
            'to_status' => Lead::STATUS_SUDAH_DIHUBUNGI,
        ]);
    }

    public function test_viewer_can_see_recap_but_not_the_lead_list(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $this->createLead(['phone' => '081212345678', 'phone_normalized' => '081212345678']);

        $this->actingAs($viewer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('081212345678');
        $this->actingAs($viewer)->get(route('admin.leads.index'))->assertForbidden();
    }

    public function test_recap_calculates_average_median_and_contact_coverage(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $this->createLead([
            'name' => 'Kontak cepat',
            'status' => Lead::STATUS_SUDAH_DIHUBUNGI,
            'contacted_at' => now(),
            'response_minutes' => 10,
        ]);
        $this->createLead([
            'name' => 'Kontak lambat',
            'email' => 'lambat@example.test',
            'phone' => '081200000002',
            'phone_normalized' => '081200000002',
            'status' => Lead::STATUS_SUDAH_DIHUBUNGI,
            'contacted_at' => now(),
            'response_minutes' => 20,
        ]);
        $this->createLead([
            'name' => 'Belum dihubungi',
            'email' => 'belum@example.test',
            'phone' => '081200000003',
            'phone_normalized' => '081200000003',
            'status' => Lead::STATUS_VALID,
        ]);
        $this->createLead([
            'name' => 'Lead baru',
            'email' => 'baru@example.test',
            'phone' => '081200000004',
            'phone_normalized' => '081200000004',
        ]);

        $this->actingAs($viewer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('15,0')
            ->assertSee('50,0')
            ->assertSee('K-02 · Isian form tercatat')
            ->assertSee('/ 4')
            ->assertSee('2 dari 4 lead layak memiliki waktu kontak.');
    }

    public function test_duplicate_lead_can_be_archived_by_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lead = $this->createLead(['status' => Lead::STATUS_DUPLIKAT]);

        $this->actingAs($admin)
            ->post(route('admin.leads.archive', $lead))
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => Lead::STATUS_DIARSIPKAN,
        ]);
        $this->assertDatabaseHas('lead_status_logs', [
            'lead_id' => $lead->id,
            'from_status' => Lead::STATUS_DUPLIKAT,
            'to_status' => Lead::STATUS_DIARSIPKAN,
        ]);
    }

    public function test_viewer_can_download_the_recap_csv(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)
            ->get(route('reports.csv'))
            ->assertOk()
            ->assertDownload('rekap-sim-leads-pmb.csv');
    }

    private function validLeadData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nadia Putri',
            'phone' => '+62 812-3456-7890',
            'email' => 'nadia@example.test',
            'prodi' => 'Teknik Informatika',
            'source' => 'Instagram',
        ], $overrides);
    }

    private function createLead(array $overrides = []): Lead
    {
        return Lead::create(array_merge([
            'name' => 'Data Contoh',
            'phone' => '081200000001',
            'phone_normalized' => '081200000001',
            'email' => 'contoh@example.test',
            'prodi' => 'Teknik Informatika',
            'source' => 'Instagram',
            'status' => Lead::STATUS_BARU,
        ], $overrides));
    }
}
