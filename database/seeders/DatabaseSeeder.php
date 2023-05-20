<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            /*GenderSeeder::class,
            RoleSeeder::class,
            StateSeeder::class,
            LanguagesSeeder::class, 
            LessonTypesTableSeeder::class,
            ActivityTypesTableSeeder::class,
            ResponseTypesTableSeeder::class,
            StatusLessonTableSeeder::class,
            UsersTableSeeder::class,
            CategoriesTableSeeder::class,
            SubcategoriesTableSeeder::class,
                        
            SelectMultipleSedder::class,
            ChangeStatusSeeder::class,
            AddfinalLessonSeeder::class
            FilesSeeder::class,
            
            ActivityResponsesSeeder::class,
            ObservationSeeder::class,
            AddfinalLessonSeeder::class
            EnrollLessonsSedder::class,
            CertificateSeeder::class*/
            ActivityAnswersSedder::class,
        ]);
    }
}
