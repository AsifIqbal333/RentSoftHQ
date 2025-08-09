<?php

namespace Database\Seeders;

use App\Enums\PropertyStatus;
use App\Models\Property;
use App\Models\Lease;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Property::whereStatus(PropertyStatus::VACANET->value)->take(70)->get() as $property) {
            Lease::factory()->create([
                'property_id' => $property->id,
                'amount' => $property->rent,
            ]);

            $property->update(['status' => PropertyStatus::OCCUPIED->value]);
        }
    }
}
