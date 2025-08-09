<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = Property::factory(50)->create(['owner_id' => 2]);

        foreach ($properties as $property) {
            $property->images()->create(['url' => 'assets/android-chrome-192x192.png']);
        }
    }
}
