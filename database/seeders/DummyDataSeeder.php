<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // foreach (range(1, 7) as $index) {
        //     DB::table('tr_requests')->insert([
        //         'ms_report_catalog_id' => 15,
        //         'ms_object_pelaporan_id' => 13,
        //         'no_ticket' => 'UMX-' . $faker->numberBetween(2730641385, 3730641385),
        //         'subject' => $faker->name,
        //         'description' => Str::random(30),
        //         'no_telephone' => $faker->numberBetween(2730641385, 3730641385),
        //         'status' => $faker->numberBetween(1, 4),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }
    }
}
