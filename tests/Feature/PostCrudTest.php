<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated users can create update and delete posts', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);

    $this->get(route('categories.show', $category))->assertOk()->assertSee($category->name);

    $this->post(route('posts.store'), [
        'title' => 'Tulisan Awal',
        'category_id' => $category->id,
        'content' => 'Isi tulisan awal.',
    ])->assertRedirect(route('posts.index'));

    $post = Post::firstOrFail();
    expect($post->user_id)->toBe($user->id)
        ->and($post->slug)->toBe('tulisan-awal');

    $this->get(route('posts.show', $post))->assertOk()->assertSee($post->title);

    $this->get(route('posts.edit', $post))->assertOk();

    $this->put(route('posts.update', $post), [
        'title' => 'Tulisan Diperbarui',
        'category_id' => $category->id,
        'content' => 'Isi tulisan diperbarui.',
    ])->assertRedirect(route('posts.index'));

    expect($post->fresh()->title)->toBe('Tulisan Diperbarui')
        ->and($post->fresh()->slug)->toBe('tulisan-diperbarui');

    $this->delete(route('posts.destroy', $post))
        ->assertRedirect(route('posts.index'));

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});

test('post forms and category forms use the application layout', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('posts.create'))->assertOk()->assertSee('name="category_id"', false);
    $this->get(route('categories.create'))->assertOk()->assertSee('Panel Konten');

    $category = Category::factory()->create();
    $this->get(route('categories.edit', $category))->assertOk()->assertSee('Panel Konten');
});
