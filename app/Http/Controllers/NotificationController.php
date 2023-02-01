<?php

namespace App\Http\Controllers;

use App\Models\ActivityNotification;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotification()
    {
        $notifications = ActivityNotification::where('user_id', Auth::user()->id)
            ->get()->map(function (ActivityNotification $notification) {

                $comment = Comment::where('activity_id', $notification->enlistLesson->lesson->activity->id)
                    ->where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first();
                $user = '';
                if (Auth::user()->role_id == 3) {
                    $user = [
                        $notification->enlistLesson->enlist->course->user,
                        $notification->enlistLesson->enlist->course->user->image,
                        $notification->enlistLesson->enlist->course->user->role_id,
                    ];
                } else {
                    $user = [
                        $notification->enlistLesson->enlist->user,
                        $notification->enlistLesson->enlist->user->image,
                        $notification->enlistLesson->enlist->user->role_id,
                    ];
                }


                return [$notification, $comment, $user];
            });
        /* $statesQuery = State::query();
        if ($request->term) {
            $statesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $states = $statesQuery->get()->map(function ($state) {
            return ['id' => $state->id, 'text' => $state->name];
        }); */

        return response()->json($notifications);
    }
}
