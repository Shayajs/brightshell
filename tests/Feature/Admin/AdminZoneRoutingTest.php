<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminZoneRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_zone_urls_use_their_prefix(): void
    {
        $this->assertStringEndsWith('/clients/membres', parse_url(route('admin.members.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/cours', parse_url(route('admin.student-courses.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/cours/matieres', parse_url(route('admin.student-subjects.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/projets', parse_url(route('admin.projects.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/equipe', parse_url(route('admin.collaborators.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/finance', parse_url(route('admin.invoices.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/finance/declarations', parse_url(route('admin.declarations.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/vitrine/realisations', parse_url(route('admin.realisations.index'), PHP_URL_PATH));
        $this->assertStringEndsWith('/systeme/sante', parse_url(route('admin.system-health'), PHP_URL_PATH));
        $this->assertStringEndsWith('/agenda', parse_url(route('agenda.manage'), PHP_URL_PATH));
        $this->assertSame('admin.brightshell.test', parse_url(route('admin.dashboard'), PHP_URL_HOST));
        $this->assertSame('agenda.brightshell.test', parse_url(route('agenda.index'), PHP_URL_HOST));
    }

    public function test_old_admin_paths_redirect_into_their_zone(): void
    {
        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/members')
            ->assertRedirect('/clients/membres');

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/student-courses/student/4')
            ->assertRedirect('/cours/student/4');

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/projects')
            ->assertRedirect('/projets');
    }

    public function test_admin_hall_lists_the_nine_spaces(): void
    {
        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/')
            ->assertOk()
            ->assertSee('Vitrine')
            ->assertSee('Cours')
            ->assertSee('Clients')
            ->assertSee('Projets')
            ->assertSee('Agenda')
            ->assertSee('Équipe')
            ->assertSee('Finance')
            ->assertSee('Prospection')
            ->assertSee('Système');
    }

    public function test_public_agenda_stays_the_booking_page_for_an_admin(): void
    {
        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->getOnHost('agenda.brightshell.test', '/')
            ->assertOk()
            ->assertSee('Prendre rendez-vous')
            ->assertDontSee('Agenda — Gestion');

        $this->actingAs($admin)
            ->getOnHost('admin.brightshell.test', '/agenda')
            ->assertOk()
            ->assertSee('Agenda — Gestion');
    }
}
