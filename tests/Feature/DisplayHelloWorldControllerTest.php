<?php

namespace Tests\Feature;

use Tests\TestCase;

class DisplayHelloWorldControllerTest extends TestCase
{
    public function test_helloworld_page_renders_the_collection_hero(): void
    {
        $response = $this->get(route('helloworld'));

        $response->assertStatus(200);
        $response->assertSee('THE PRIVY');
        $response->assertSee('OF THE SUBLIME');
    }
}
