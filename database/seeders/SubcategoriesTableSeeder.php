<?php

namespace Database\Seeders;

use App\Models\Subcategory;
use Illuminate\Database\Seeder;


class SubcategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $subcategoriesArr = [
            [
                "category_id" => 1,
                "title" => "Todo el Staff",
                "icon" => "bi bi-universal-access-circle",
                "state_id" => 1,
            ],
            [
                "category_id" => 1,
                "title" => "Guía Montessori",
                "icon" => "bi bi-gender-female",
                "state_id" => 1,
            ],
            [
                "category_id" => 1,
                "title" => "Asistente Montessori",
                "icon" => "bi bi-person",
                "state_id" => 1,
            ],
            [
                "category_id" => 1,
                "title" => "English Teacher",
                "icon" => "bi bi-people-fill",
                "state_id" => 1,
            ],
            [
                "category_id" => 1,
                "title" => "Dep 11",
                "icon" => "bi bi-calendar-check",
                "state_id" => 1,
            ],
            [
                "category_id" => 1,
                "title" => "Coordinadores",
                "icon" => "bi bi-bullseye",
                "state_id" => 1,
            ],
            [
                "category_id" => 2,
                "title" => "Padres vocales Nia",
                "icon" => "bi bi-star",
                "state_id" => 1,
            ],
            [
                "category_id" => 2,
                "title" => "Abierto al público",
                "icon" => "bi bi-asterisk",
                "state_id" => 1,
            ],
            [
                "category_id" => 3,
                "title" => "Todo el staff",
                "icon" => "bi bi-person-badge",
                "state_id" => 1,
            ],
           
        ];

        foreach($subcategoriesArr as $subcategory){

            Subcategory::create([
                "name" => $subcategory['title'],
                "icon" => $subcategory['icon'],
                "state_id" => $subcategory['state_id'],
                'category_id' => $subcategory['category_id']
            ]);
        }
    }
}
