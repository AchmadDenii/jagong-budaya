<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function testHomepageRedirectsToLogin(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
