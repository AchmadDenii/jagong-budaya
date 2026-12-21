<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function testHomepageCanBeAccessedByGuests(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('public.home');
    }
}
