<?php

use App\Enum\FileUploadStatus;
use App\Events\ImportProgressUpdated;
use App\Jobs\Imports\ProcessCsvImport;
use App\Models\Category;
use App\Models\Import;
use App\Models\Post;
use App\Models\User;
use App\Service\Imports\CategoryCsvImporter;
use App\Service\Imports\PostCsvImporter;
use Illuminate\Broadcasting\BroadcastManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function uploadCsv(string $type, string $csv, User $user): Import
{
    Storage::fake('local');
    $file = UploadedFile::fake()->createWithContent('import.csv', $csv);
    $path = $file->store('imports', 'local');

    return $user->imports()->create(['type' => $type, 'file_path' => $path, 'status' => FileUploadStatus::Pending]);
}

test('authenticated user can submit csv and queue import after commit', function () {
    Queue::fake();
    Storage::fake('local');
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('imports.store'), [
        'type' => 'categories',
        'file' => UploadedFile::fake()->createWithContent('categories.csv', "name,slug,description\nTech,tech,Technology\n"),
    ])->assertRedirect(route('imports.index'));

    expect($user->imports()->count())->toBe(1);
    Queue::assertPushed(ProcessCsvImport::class);
});

test('csv job imports categories and records errors with source row numbers', function () {
    Event::fake([ImportProgressUpdated::class]);
    $user = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\nTech,tech,Technology\nBad,,No slug\nDuplicate,tech,Again\n", $user);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    expect(Category::where('slug', 'tech')->count())->toBe(1)
        ->and($import->fresh()->status)->toBe(FileUploadStatus::CompletedWithErrors)
        ->and($import->fresh()->total_rows)->toBe(3)
        ->and($import->fresh()->successful_rows)->toBe(1)
        ->and($import->fresh()->failed_rows)->toBe(2);
    $this->assertDatabaseHas('import_errors', ['import_id' => $import->id, 'row_number' => 3]);
    $this->assertDatabaseHas('import_errors', ['import_id' => $import->id, 'row_number' => 4]);
    Event::assertDispatched(ImportProgressUpdated::class, fn (ImportProgressUpdated $event): bool => $event->importId === $import->id
        && $event->percentage === 100
        && $event->status === FileUploadStatus::CompletedWithErrors->value
        && $event->failedRows === 2
    );
});

test('import progress event broadcasts over the owners private channel', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\n", $owner);
    $event = new ImportProgressUpdated($import->id, 6, 10, 2, 60, 'processing');

    expect($event->broadcastWith())->toBe([
        'import_id' => $import->id,
        'processed_rows' => 6,
        'total_rows' => 10,
        'successful_rows' => 0,
        'failed_rows' => 2,
        'percentage' => 60,
        'status' => 'processing',
    ])->and($event->broadcastOn()[0]->name)->toBe('private-imports.'.$import->id);

    $channels = app(BroadcastManager::class)->getChannels();
    $authorize = $channels['imports.{importId}'];
    expect($authorize($owner, $import->id))->toBeTrue()
        ->and($authorize($otherUser, $import->id))->toBeFalse();
});

test('post csv resolves category by slug and assigns authenticated owner', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['slug' => 'programming']);
    $import = uploadCsv('posts', "content,title,category_slug,slug\nLearning Queue,Queue intro,programming,queue-intro\n", $owner);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    $post = Post::where('slug', 'queue-intro')->firstOrFail();
    expect($post->user_id)->toBe($owner->id)
        ->and($post->user_id)->not->toBe($otherUser->id)
        ->and($post->category_id)->toBe($category->id)
        ->and($import->fresh()->status)->toBe(FileUploadStatus::Completed);
});

test('invalid headers and empty csv fail import without creating records', function (string $csv) {
    $user = User::factory()->create();
    $import = uploadCsv('categories', $csv, $user);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    expect($import->fresh()->status)->toBe(FileUploadStatus::Failed)
        ->and(Category::count())->toBe(0)
        ->and($import->fresh()->error_message)->not->toBeEmpty();
})->with([
    'missing header' => "name,slug\nTech,tech\n",
    'duplicate header' => "name,slug,slug\nTech,tech,tech\n",
    'unexpected header' => "name,slug,description,extra\nTech,tech,Description,x\n",
    'empty file' => '',
]);

test('malformed row column counts are reported without blocking valid rows', function () {
    $user = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\nValid,valid,Description\nExtra,extra,Description,unexpected\n", $user);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    expect(Category::where('slug', 'valid')->count())->toBe(1)
        ->and($import->fresh()->total_rows)->toBe(2)
        ->and($import->fresh()->successful_rows)->toBe(1)
        ->and($import->fresh()->failed_rows)->toBe(1);
    $this->assertDatabaseHas('import_errors', ['import_id' => $import->id, 'row_number' => 3]);
});

test('import endpoints require authentication and users cannot inspect another users import', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\n", $owner);

    $this->get(route('imports.index'))->assertRedirect(route('login'));
    $this->actingAs($other)->get(route('imports.show', $import))->assertNotFound();
    $this->actingAs($other)->get(route('imports.status', $import))->assertNotFound();
    $this->actingAs($owner)->get(route('imports.status', $import))->assertOk()
        ->assertJsonPath('import_id', $import->id)
        ->assertJsonPath('percentage', 0);
});

test('duplicate post slugs and missing category slugs are row errors', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['slug' => 'database']);
    $import = uploadCsv('posts', "title,slug,category_slug,content\nOne,shared,database,Body\nTwo,shared,database,Body\nThree,missing,no-category,Body\n", $user);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    expect(Post::count())->toBe(1)
        ->and($import->fresh()->status)->toBe(FileUploadStatus::CompletedWithErrors)
        ->and($import->fresh()->failed_rows)->toBe(2)
        ->and($category->posts()->count())->toBe(1);
});

test('retry skips rows already committed in previous batch', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['slug' => 'retry-category']);
    $rows = [];
    for ($index = 0; $index < 500; $index++) {
        $rows[] = "Title {$index},retry-{$index},retry-category,Content {$index}";
    }
    $csv = "title,slug,category_slug,content\n".implode("\n", $rows)."\n";
    $import = uploadCsv('posts', $csv, $user);
    $job = new ProcessCsvImport($import->id);
    $categoryImporter = app(CategoryCsvImporter::class);
    $postImporter = app(PostCsvImporter::class);

    $job->handle($categoryImporter, $postImporter);
    $job->handle($categoryImporter, $postImporter);

    expect(Post::count())->toBe(500)
        ->and($import->fresh()->processed_rows)->toBe(500)
        ->and($import->fresh()->successful_rows)->toBe(500)
        ->and($import->fresh()->status)->toBe(FileUploadStatus::Completed)
        ->and($category->posts()->count())->toBe(500);
});

test('broadcasting auth endpoint authorizes import owner and rejects others', function () {
    config()->set('broadcasting.default', 'reverb');
    config()->set('broadcasting.connections.reverb.key', 'test-key');
    config()->set('broadcasting.connections.reverb.secret', 'test-secret');
    app(BroadcastManager::class)->forgetDrivers();
    require base_path('routes/channels.php');

    $owner = User::factory()->create();
    $other = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\n", $owner);

    $this->postJson('/broadcasting/auth', [
        'socket_id' => '1234.5678',
        'channel_name' => 'private-imports.'.$import->id,
    ])->assertUnauthorized();

    $this->actingAs($other)->postJson('/broadcasting/auth', [
        'socket_id' => '1234.5678',
        'channel_name' => 'private-imports.'.$import->id,
    ])->assertForbidden();

    $this->actingAs($owner)->postJson('/broadcasting/auth', [
        'socket_id' => '1234.5678',
        'channel_name' => 'private-imports.'.$import->id,
    ])->assertOk()->assertJsonStructure(['auth']);
});

test('imports index and show pages initialize echo listeners after dom ready', function () {
    $owner = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\n", $owner);

    $this->actingAs($owner)->get(route('imports.index'))
        ->assertOk()
        ->assertSee('data-import-id="'.$import->id.'"', false)
        ->assertSee('data-import-status="pending"', false)
        ->assertSee('data-processed-rows="0"', false)
        ->assertSee("document.addEventListener('DOMContentLoaded'", false);

    $this->actingAs($owner)->get(route('imports.show', $import))
        ->assertOk()
        ->assertSee('data-import-id="'.$import->id.'"', false)
        ->assertSee("document.addEventListener('DOMContentLoaded'", false);

    $this->get('/up')->assertOk();
});

test('csv job broadcasts total rows as soon as row count is known', function () {
    Event::fake([ImportProgressUpdated::class]);
    $user = User::factory()->create();
    $import = uploadCsv('categories', "name,slug,description\nTech,tech,Technology\n", $user);

    (new ProcessCsvImport($import->id))->handle(app(CategoryCsvImporter::class), app(PostCsvImporter::class));

    Event::assertDispatched(ImportProgressUpdated::class, fn (ImportProgressUpdated $event): bool => $event->importId === $import->id
        && $event->totalRows === 1
        && $event->processedRows === 0
        && $event->status === FileUploadStatus::Processing->value
    );
});
