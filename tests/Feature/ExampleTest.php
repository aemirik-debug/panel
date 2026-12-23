<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_central_domain_opens_the_administrator_login(): void
    {
        $this->get(config('app.url'))->assertRedirectToRoute('filament.admin.auth.login');
    }
}
