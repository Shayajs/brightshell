<?php

namespace Tests\Feature\Portals;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursHostRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_host_redirects_to_cours_and_keeps_the_path(): void
    {
        $this->getOnHost('courses.brightshell.test', '/')
            ->assertStatus(301)
            ->assertRedirect('https://cours.brightshell.test/');

        $this->getOnHost('courses.brightshell.test', '/matieres')
            ->assertStatus(301)
            ->assertRedirect('https://cours.brightshell.test/matieres');
    }

    public function test_student_portal_is_served_on_cours(): void
    {
        $this->assertSame('cours.brightshell.test', parse_url(route('portals.courses'), PHP_URL_HOST));
    }
}
