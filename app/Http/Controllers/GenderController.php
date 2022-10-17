<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use Illuminate\Http\Request;

class GenderController extends Controller
{
    public function getGenders(Request $request)
    {
        
        $genderQuery = Gender::query();
        if ($request->term) {
            $genderQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $genders = $genderQuery->get()->map(function ($gender) {
            return ['id' => $gender->id, 'text' => $gender->name];
        });

        return response()->json($genders);
    }
}
