<?php

namespace Database\Seeders;

use App\Models\StatusLesson;
use Illuminate\Database\Seeder;

class StatusLessonTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        StatusLesson::create([
            'name' => 'Aprobado'
        ]);

        StatusLesson::create([
            'name' => 'Sin realizar'
        ]);

        StatusLesson::create([
            'name' => 'Sin revisar'
        ]);

        StatusLesson::create([
            'name' => 'Rechazado'
        ]);
    }
}
