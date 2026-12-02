<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_the_student_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('user.dashboard'));
    }

    public function test_admin_area_requires_login(): void
    {
        $this->get('/faslink/admin')->assertRedirect(route('login'));
    }
}
