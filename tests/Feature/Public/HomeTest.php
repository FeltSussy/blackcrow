<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_home_page(): void
    {
        $response = $this->get(route('home.index'));

        $response->assertStatus(200);
    }
}
