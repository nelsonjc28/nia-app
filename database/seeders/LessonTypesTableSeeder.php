<?php

namespace Database\Seeders;

use App\Models\LessonType;
use Illuminate\Database\Seeder;

class LessonTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        LessonType::create([
            'name' => 'Video'
        ]);

        LessonType::create([
            'name' => 'Imagen'
        ]);

        LessonType::create([
            'name' => 'Archivo comprimido (.zip)'
        ]);

        LessonType::create([
            'name' => 'Pdf'
        ]);

        LessonType::create([
            'name' => 'Actividades'
        ]);

        LessonType::create([
            'name' => 'Lectura'
        ]);
    }
}
