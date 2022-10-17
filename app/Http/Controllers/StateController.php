<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function getStates(Request $request)
    {
        $statesQuery = State::query();
        if ($request->term) {
            $statesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $states = $statesQuery->get()->map(function ($state) {
            return ['id' => $state->id, 'text' => $state->name];
        });

        return response()->json($states);
    }
}
