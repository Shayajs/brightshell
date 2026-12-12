<?php

namespace Tests\Feature\Portals;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_vitrine_redirects_contact_and_cv_to_their_hosts(): void
    {
        $this->assertSame('contact.brightshell.test', parse_url((string) route('contact'), PHP_URL_HOST));
        $this->assertSame('cv.brightshell.test', parse_url((string) route('cv'), PHP_URL_HOST));

        $this->getOnHost('brightshell.test', '/contact')
            ->assertStatus(301)
            ->assertRedirect('https://contact.brightshell.test');

        $this->getOnHost('brightshell.test', '/contact?type=project')
            ->assertStatus(301)
            ->assertRedirect('https://contact.brightshell.test?type=project');

        $this->getOnHost('brightshell.test', '/cv')
            ->assertStatus(301)
            ->assertRedirect('https://cv.brightshell.test');

        $this->getOnHost('brightshell.test', '/cv.html')
            ->assertStatus(301)
            ->assertRedirect('https://cv.brightshell.test');

        $this->getOnHost('www.brightshell.test', '/contact')
            ->assertStatus(301)
            ->assertRedirect('https://contact.brightshell.test');

        $this->getOnHost('www.brightshell.test', '/cv')
            ->assertStatus(301)
            ->assertRedirect('https://cv.brightshell.test');
    }

    public function test_vitrine_stays_on_the_apex_and_www_only(): void
    {
        $this->getOnHost('brightshell.test', '/homesite')->assertOk();
        $this->getOnHost('www.brightshell.test', '/homesite')->assertOk();

        $this->getOnHost('contact.brightshell.test', '/homesite')->assertNotFound();
        $this->getOnHost('cv.brightshell.test', '/homesite')->assertNotFound();
        $this->getOnHost('admin.brightshell.test', '/homesite')->assertNotFound();

        $this->getOnHost('contact.brightshell.test', '/')->assertOk();
        $this->getOnHost('cv.brightshell.test', '/')->assertOk();

        $this->getOnHost('apps.brightshell.test', '/')
            ->assertRedirect('https://brightshell.test/');
        $this->getOnHost('apps.brightshell.test', '/homesite')
            ->assertRedirect('https://brightshell.test/');
    }

    public function test_guest_on_cours_sees_the_door(): void
    {
        $this->getOnHost('cours.brightshell.test', '/')
            ->assertOk()
            ->assertSee('Les cours, les matières et les quiz de vos élèves', false)
            ->assertSee('Connexion', false)
            ->assertDontSee('Parcours', false);
    }

    public function test_student_on_cours_sees_the_dashboard(): void
    {
        $user = User::factory()->create();
        $role = Role::query()->where('slug', 'student')->firstOrFail();
        $user->roles()->attach($role);

        $this->actingAs($user)
            ->getOnHost('cours.brightshell.test', '/')
            ->assertOk()
            ->assertSee('Parcours', false)
            ->assertDontSee('Connectez-vous pour ouvrir votre espace', false);
    }

    public function test_visio_home_stays_a_door(): void
    {
        $this->getOnHost('visio.brightshell.test', '/')
            ->assertOk()
            ->assertSee('ouvrez le lien d’invitation reçu par e-mail', false);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->getOnHost('visio.brightshell.test', '/')
            ->assertOk()
            ->assertSee('ouvrez le lien d’invitation reçu par e-mail', false)
            ->assertSee('Mes invitations', false);
    }
}
