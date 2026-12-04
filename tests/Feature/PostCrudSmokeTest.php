<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCrudSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_workflow_and_public_pages(): void
    {
        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->get(route('home'))->assertOk()->assertDontSee('Haldus');

        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get(route('admin.posts.create'))->assertOk();
        $this->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), ['title' => 'Vigane postitus'])
            ->assertRedirect(route('admin.posts.create'))
            ->assertSessionHasErrors('body');
        $this->get(route('admin.posts.create'))->assertSee('Vigane postitus');

        $body = str_repeat('Näidistekst ', 30).'SISU-LÕPP';
        $this->post(route('admin.posts.store'), ['title' => 'Uus näidis', 'body' => $body])
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status', 'Postitus lisatud');

        $post = Post::sole();
        $this->assertSame($user->id, $post->user_id);
        $this->get(route('admin.posts.index'))->assertOk()->assertSee('Postitus lisatud')->assertSee($post->title);
        $this->get(route('admin.posts.show', $post))->assertOk()->assertSee($body);
        $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee($body);
        $this->get(route('home'))->assertOk()->assertSee(route('posts.show', $post))->assertDontSee('SISU-LÕPP');
        $this->get(route('posts.show', $post))->assertOk()->assertSee($body);
        $this->put(route('admin.posts.update', $post), ['title' => 'Muudetud näidis', 'body' => $body])
            ->assertRedirect(route('admin.posts.index'));
        $this->assertSame('Muudetud näidis', $post->refresh()->title);
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        $this->get(route('posts.show', $post))->assertNotFound();
    }

    public function test_both_lists_paginate_newest_first(): void
    {
        $user = User::factory()->create();
        $oldest = Post::factory()->for($user)->create(['title' => 'Vanim eripostitus']);
        Post::factory(20)->for($user)->create();
        foreach (['home', 'admin.posts.index'] as $name) {
            $this->actingAs($user)->get(route($name))->assertOk()->assertDontSee($oldest->title);
            $this->get(route($name, ['page' => 2]))->assertOk()->assertSee($oldest->title);
        }
    }
}
