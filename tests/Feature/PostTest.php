<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_listing_page_loads(): void
    {
        $this->get('/all')->assertStatus(200);
    }

    public function test_a_post_can_be_created(): void
    {
        $response = $this->post('/save', [
            'title' => 'My First Post',
            'content' => 'Some content here.',
            'is_active' => 'Yes',
        ]);

        $response->assertRedirect('/all');
        $this->assertDatabaseHas('posts', ['title' => 'My First Post']);
    }

    public function test_a_post_requires_a_title(): void
    {
        $this->post('/save', [
            'title' => '',
            'content' => 'No title provided.',
            'is_active' => 'Yes',
        ])->assertSessionHasErrors('title');
    }
}
