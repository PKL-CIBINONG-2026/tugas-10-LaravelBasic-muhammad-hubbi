<?php

use App\Enum\UserRole;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('reader dashboard renders overview and editorial article sections', function () {
    $reader = User::factory()->create([
        'name' => 'Hubbi Rahman',
        'role' => UserRole::READER->value,
    ]);
    $author = User::factory()->create(['role' => UserRole::EDITOR->value]);
    $category = Category::factory()->create(['name' => 'Design']);

    $posts = Post::factory()->count(5)->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($reader)
        ->get(route('reader.dashboard'))
        ->assertOk()
        ->assertSee('Readspace')
        ->assertSee('Good day, Hubbi')
        ->assertSee('Latest articles')
        ->assertSee('More recent articles')
        ->assertSee($posts->first()->title)
        ->assertDontSee('bg-gradient-to-br');
});

test('reader can search posts on explore posts page', function () {
    $reader = User::factory()->create(['role' => UserRole::READER->value]);
    $author = User::factory()->create(['role' => UserRole::EDITOR->value]);
    $category = Category::factory()->create();

    $matchingPost = Post::factory()->create([
        'title' => 'Editorial Typography Guide',
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);
    $otherPost = Post::factory()->create([
        'title' => 'Database Indexing Notes',
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($reader)
        ->get(route('reader.posts.index', ['search' => 'Typography']))
        ->assertOk()
        ->assertSee($matchingPost->title)
        ->assertDontSee($otherPost->title);

    $this->actingAs($reader)
        ->get(route('reader.posts.index', ['search' => 'NonexistentTopic']))
        ->assertOk()
        ->assertSee('No posts found');
});

test('reader reading an article records read history and manages only own comments', function () {
    $reader = User::factory()->create(['role' => UserRole::READER->value]);
    $otherReader = User::factory()->create(['role' => UserRole::READER->value]);
    $author = User::factory()->create(['role' => UserRole::EDITOR->value]);
    $category = Category::factory()->create();

    $post = Post::factory()->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);

    $otherComment = Comment::create([
        'user_id' => $otherReader->id,
        'post_id' => $post->id,
        'content' => 'Another reader comment',
    ]);

    $this->actingAs($reader)
        ->get(route('reader.posts.show', $post))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee($otherComment->content);

    expect($reader->readPosts()->where('post_id', $post->id)->exists())->toBeTrue();

    $this->actingAs($reader)
        ->post(route('reader.comments.store', $post), [
            'content' => 'Thoughtful reader feedback',
        ])
        ->assertRedirect();

    $ownComment = Comment::where('user_id', $reader->id)->firstOrFail();

    $this->actingAs($reader)
        ->put(route('reader.comments.update', $ownComment), [
            'content' => 'Updated reader feedback',
        ])
        ->assertRedirect();

    expect($ownComment->fresh()->content)->toBe('Updated reader feedback');

    $this->actingAs($reader)
        ->put(route('reader.comments.update', $otherComment), [
            'content' => 'Unauthorized edit',
        ])
        ->assertForbidden();

    $this->actingAs($reader)
        ->delete(route('reader.comments.destroy', $otherComment))
        ->assertForbidden();

    $this->actingAs($reader)
        ->get(route('reader.comments.index'))
        ->assertOk()
        ->assertSee('Updated reader feedback')
        ->assertSee($post->title);

    $this->actingAs($reader)
        ->delete(route('reader.comments.destroy', $ownComment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $ownComment->id]);
});

test('reader can view and update profile information', function () {
    $reader = User::factory()->create([
        'name' => 'Initial Reader',
        'email' => 'initial@example.com',
        'role' => UserRole::READER->value,
    ]);

    $this->actingAs($reader)
        ->get(route('reader.profile'))
        ->assertOk()
        ->assertSee('Initial Reader')
        ->assertSee('Reader');

    $this->actingAs($reader)
        ->put(route('reader.profile.update'), [
            'name' => 'Updated Reader',
            'email' => 'updated@example.com',
        ])
        ->assertRedirect();

    expect($reader->fresh()->name)->toBe('Updated Reader')
        ->and($reader->fresh()->email)->toBe('updated@example.com');
});
