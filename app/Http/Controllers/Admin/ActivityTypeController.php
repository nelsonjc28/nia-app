<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityType;
use Illuminate\Http\Request;

class ActivityTypeController extends Controller
{
    public function getTypes()
    {
        $activityTypes = ActivityType::get();
        return response()->json($activityTypes);
        
    }
}
