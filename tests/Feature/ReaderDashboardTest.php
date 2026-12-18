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
        ->assertSee('Beranda')
        ->assertSee('Jelajahi Tulisan')
        ->assertSee('Komentar Saya')
        ->assertSee('Profil')
        ->assertSee('Halo, Hubbi')
        ->assertSee('Tulisan terbaru')
        ->assertSee('Tulisan lainnya')
        ->assertSee('Lanjutkan membaca')
        ->assertSee($posts->first()->title)
        ->assertDontSee('Readspace')
        ->assertDontSee('reader-nav-toggle')
        ->assertDontSee('#5038F5')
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
        ->assertSee('Tulisan tidak ditemukan');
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

test('editors and admins can comment but cannot delete another users comment', function () {
    $author = User::factory()->create(['role' => UserRole::EDITOR->value]);
    $category = Category::factory()->create();
    $post = Post::factory()->create([
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);
    $otherReader = User::factory()->create(['role' => UserRole::READER->value]);
    $otherComment = Comment::create([
        'user_id' => $otherReader->id,
        'post_id' => $post->id,
        'content' => 'Reader-owned comment',
    ]);

    $editor = User::factory()->create(['role' => UserRole::EDITOR->value]);
    $this->actingAs($editor)
        ->get(route('reader.posts.show', $post))
        ->assertOk()
        ->assertSee('Tulis komentar');

    $this->actingAs($editor)
        ->post(route('reader.comments.store', $post), ['content' => 'Editor comment'])
        ->assertRedirect();

    $editorComment = Comment::where('user_id', $editor->id)->firstOrFail();
    $this->actingAs($editor)
        ->delete(route('reader.comments.destroy', $otherComment))
        ->assertForbidden();

    $this->actingAs($editor)
        ->delete(route('reader.comments.destroy', $editorComment))
        ->assertRedirect();

    $admin = User::factory()->create(['role' => UserRole::ADMIN->value]);
    $this->actingAs($admin)
        ->get(route('reader.posts.show', $post))
        ->assertOk()
        ->assertSee('Tulis komentar')
        ->assertSee('Hapus komentar');

    $this->actingAs($admin)
        ->post(route('reader.comments.store', $post), ['content' => 'Admin comment'])
        ->assertRedirect();

    $adminComment = Comment::where('user_id', $admin->id)->firstOrFail();
    $this->actingAs($admin)
        ->delete(route('reader.comments.destroy', $otherComment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $otherComment->id]);

    $this->actingAs($admin)
        ->delete(route('reader.comments.destroy', $adminComment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $adminComment->id]);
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

test('editors and admins see unified sidebar with profile link and can update their profile', function () {
    $editor = User::factory()->create([
        'name' => 'Editor Satu',
        'email' => 'editor@example.com',
        'role' => UserRole::EDITOR->value,
    ]);
    $admin = User::factory()->create([
        'name' => 'Admin Satu',
        'email' => 'admin@example.com',
        'role' => UserRole::ADMIN->value,
    ]);

    $this->get(route('profile.edit'))->assertRedirect(route('login'));

    $this->actingAs($editor)
        ->get(route('posts.index'))
        ->assertOk()
        ->assertSee('Tulisan')
        ->assertSee('Import CSV')
        ->assertSee('Profil')
        ->assertDontSee('Kategori');

    $this->actingAs($editor)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Editor Satu')
        ->assertSee(route('profile.update'));

    $this->actingAs($editor)
        ->put(route('profile.update'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@example.com',
        ])
        ->assertRedirect();

    expect($editor->fresh()->name)->toBe('Editor Baru')
        ->and($editor->fresh()->email)->toBe('editor.baru@example.com');

    $this->actingAs($admin)
        ->get(route('categories.index'))
        ->assertOk()
        ->assertSee('Tulisan')
        ->assertSee('Kategori')
        ->assertSee('Import CSV')
        ->assertSee('Profil');

    $this->actingAs($admin)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Admin Satu');

    $this->actingAs($admin)
        ->put(route('profile.update'), [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@example.com',
        ])
        ->assertRedirect();

    expect($admin->fresh()->name)->toBe('Admin Baru')
        ->and($admin->fresh()->email)->toBe('admin.baru@example.com');
});
