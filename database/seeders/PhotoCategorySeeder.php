<?php

namespace Database\Seeders;

use App\Models\PhotoCategory;
use Illuminate\Database\Seeder;

class PhotoCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'グルメ', '旅館', '景色', 'その他',
        ];

        foreach ($names as $name) {
            PhotoCategory::firstOrCreate(['name' => $name]);
        }
    }
}
