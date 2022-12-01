<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Language::create([
            'name' => 'Español',
            'state_id' => 1

        ]);

        Language::create([
            'name' => 'Ingles',
            'state_id' => 1

        ]);
    }
}
