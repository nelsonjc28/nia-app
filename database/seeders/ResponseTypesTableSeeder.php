<?php

namespace Database\Seeders;

use App\Models\ResponseType;
use Illuminate\Database\Seeder;

class ResponseTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ResponseType::create([
            'name' => 'A'
        ]);

        ResponseType::create([
            'name' => 'B'
        ]);

        ResponseType::create([
            'name' => 'C'
        ]);

        ResponseType::create([
            'name' => 'D'
        ]);
    }
}
