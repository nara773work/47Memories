<?php

namespace Tests\Feature\UseCases\Trip;

use App\Models\Prefecture;
use App\UseCases\Trip\DeleteTripMediaAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeleteTripMediaActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_trip_and_its_media_files_are_deleted(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '削除する旅行',
        ]);

        $photoPath = "trips/{$trip->id}/photos/photo.jpg";
        $memorabiliaPath = "trips/{$trip->id}/memorabilia/ticket.jpg";

        Storage::disk('public')->put($photoPath, 'photo content');
        Storage::disk('public')->put($memorabiliaPath, 'ticket content');

        $trip->photos()->create([
            'path' => $photoPath,
            'caption' => '旅行の写真',
            'sort' => 0,
        ]);

        $trip->memorabilia()->create([
            'path' => $memorabiliaPath,
            'caption' => 'チケット',
            'sort' => 0,
        ]);

        $action = new DeleteTripMediaAction();
        $action($trip);

        $this->assertDatabaseMissing('trips', [
            'id' => $trip->id,
        ]);

        $this->assertDatabaseMissing('photos', [
            'trip_id' => $trip->id,
        ]);

        $this->assertDatabaseMissing('memorabilias', [
            'trip_id' => $trip->id,
        ]);

        Storage::disk('public')->assertMissing($photoPath);
        Storage::disk('public')->assertMissing($memorabiliaPath);
    }

    public function test_trip_without_media_can_be_deleted(): void
    {
        Storage::fake('public');

        $prefecture = Prefecture::create(['name' => '大阪府']);

        $trip = $prefecture->trips()->create([
            'start_date' => '2025-10-01',
            'title' => '画像なしの旅行',
        ]);

        $action = new DeleteTripMediaAction();

        $action($trip);

        $this->assertDatabaseMissing('trips', [
            'id' => $trip->id,
        ]);
    }
}