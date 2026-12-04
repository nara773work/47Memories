<?php

namespace Tests\Feature\UseCases\Trip;

use App\Models\Prefecture;
use App\UseCases\Trip\SaveTripMediaAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaveTripMediaActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_photo_and_memorabilia_files_and_records_are_saved(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'end_date' => '2025-10-03',
            'title' => '大阪旅行',
            'diary' => '楽しかった',
        ]);

        $photos = [
            [
                'file' => UploadedFile::fake()->create('osaka.jpg', 100, 'image/jpeg'),
                'caption' => '大阪城',
            ],
        ];

        $memorabilia = [
            [
                'file' => UploadedFile::fake()->create('ticket.jpg', 100, 'image/jpeg'),
                'caption' => '入場券',
            ],
        ];

        $action = new SaveTripMediaAction();
        $action($trip, $photos, $memorabilia);

        $photo = $trip->photos()->firstOrFail();
        $this->assertSame('大阪城', $photo->caption);
        $this->assertSame(0, $photo->sort);
        Storage::disk('public')->assertExists($photo->path);

        $item = $trip->memorabilia()->firstOrFail();
        $this->assertSame('入場券', $item->caption);
        $this->assertSame(0, $item->sort);
        Storage::disk('public')->assertExists($item->path);
    }

    public function test_new_media_sort_numbers_continue_after_existing_media(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '大阪旅行',
        ]);

        $trip->photos()->create([
            'path' => 'trips/1/photos/old.jpg',
            'caption' => '既存写真',
            'sort' => 4,
        ]);

        $action = new SaveTripMediaAction();

        $action($trip, [
            [
                'file' => UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg'),
                'caption' => '追加写真',
            ],
        ]);

        $newPhoto = $trip->photos()
            ->where('caption', '追加写真')
            ->firstOrFail();

        $this->assertSame(5, $newPhoto->sort);
        Storage::disk('public')->assertExists($newPhoto->path);
    }

    public function test_action_accepts_empty_media_lists(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '大阪旅行',
        ]);

        $action = new SaveTripMediaAction();

        $action($trip, [], []);

        $this->assertCount(0, $trip->photos);
        $this->assertCount(0, $trip->memorabilia);
    }
}