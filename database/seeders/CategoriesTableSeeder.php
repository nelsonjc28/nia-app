<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categoriesArr = [
            [
                "title" => "Nia School",
                "icon" => "bi bi-heart-fill",
                "state_id" => 1,
                "password" => "niaschool2019"
            ],
            [
                "title" => "Padres de familia",
                "icon" => "bi bi-people-fill",
                "state_id" => 1,
                "password" => null
            ],
            [
                "title" => "Nia School - cursos introductorios",
                "icon" => "bi-wrench-adjustable",
                "state_id" => 1,
                "password" => null
            ]
        ];

        foreach($categoriesArr as $category){

            Category::create([
                "name" => $category['title'],
                "icon" => $category['icon'],
                "state_id" => $category['state_id'],
                "password" => $category['password']
            ]);
        }
    }
}
