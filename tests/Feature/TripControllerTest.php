<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Memorabilia;
use App\Models\Photo;
use App\Models\Prefecture;
use App\Models\Trip;
use Tests\TestCase;

class TripControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_prefecture_trips_are_listed_newest_first(): void
    {
        $prefecture = Prefecture::create(['name' => '大阪府']);

        $olderTrip = $prefecture->trips()->create([
            'start_date' => '2025-04-01',
            'title' => '前の旅行',
        ]);

        $newerTrip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '新しい旅行',
        ]);

        $this->get(route('trips.index', $prefecture))
            ->assertOk()
            ->assertSeeInOrder([
                $newerTrip->title,
                $olderTrip->title,
            ]);
    }

    public function test_trip_can_be_created_with_photos_and_memorabilia(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $this->post(route('trips.store', $prefecture), [
            'start_date' => '2025-10-01',
            'end_date' => '2025-10-03',
            'title' => '大阪旅行',
            'diary' => '楽しかった',
            'photos' => [
                [
                    'file' => UploadedFile::fake()->image('osaka.jpg'),
                    'caption' => '大阪城',
                ],
            ],
            'memorabilia' => [
                [
                    'file' => UploadedFile::fake()->image('ticket.jpg'),
                    'caption' => '入場券',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $trip = Trip::where('title', '大阪旅行')->firstOrFail();

        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'prefecture_id' => $prefecture->id,
        ]);

        $photo = $trip->photos()->firstOrFail();
        $this->assertSame('大阪城', $photo->caption);
        Storage::disk('public')->assertExists($photo->path);

        $memorabilia = $trip->memorabilia()->firstOrFail();
        $this->assertSame('入場券', $memorabilia->caption);
        Storage::disk('public')->assertExists($memorabilia->path);
    }

    public function test_trip_can_be_updated_and_new_media_is_added(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '変更前',
        ]);

        Storage::disk('public')->put('trips/1/photos/old.jpg', 'old file');

        $oldPhoto = $trip->photos()->create([
            'path' => 'trips/1/photos/old.jpg',
            'caption' => '前からある写真',
            'sort' => 0,
        ]);

        $this->put(route('trips.update', $trip), [
            'start_date' => '2025-10-02',
            'title' => '変更後',
            'photos' => [
                [
                    'file' => UploadedFile::fake()->image('new.jpg'),
                    'caption' => '追加した写真',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'title' => '変更後',
        ]);

        $this->assertDatabaseHas('photos', [
            'id' => $oldPhoto->id,
            'caption' => '前からある写真',
        ]);

        $this->assertDatabaseHas('photos', [
            'trip_id' => $trip->id,
            'caption' => '追加した写真',
        ]);

        Storage::disk('public')->assertExists('trips/1/photos/old.jpg');
    }

    public function test_deleting_trip_removes_media_files_and_records(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '削除する旅行',
        ]);

        Storage::disk('public')->put('trips/1/photos/photo.jpg', 'photo');
        Storage::disk('public')->put('trips/1/memorabilia/ticket.jpg', 'ticket');

        $trip->photos()->create([
            'path' => 'trips/1/photos/photo.jpg',
            'caption' => '写真',
            'sort' => 0,
        ]);

        $trip->memorabilia()->create([
            'path' => 'trips/1/memorabilia/ticket.jpg',
            'caption' => 'チケット',
            'sort' => 0,
        ]);

        $this->delete(route('trips.destroy', $trip))
            ->assertRedirect(route('trips.index', $prefecture));

        $this->assertDatabaseMissing('trips', ['id' => $trip->id]);
        $this->assertDatabaseMissing('photos', ['trip_id' => $trip->id]);
        $this->assertDatabaseMissing('memorabilia', ['trip_id' => $trip->id]);

        Storage::disk('public')->assertMissing('trips/1/photos/photo.jpg');
        Storage::disk('public')->assertMissing('trips/1/memorabilia/ticket.jpg');
    }
}