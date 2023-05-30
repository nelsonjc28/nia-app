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
        $notifications = ActivityNotification::where('user_id', Auth::user()->id)->where('read', 0)
            ->get()->map(function (ActivityNotification $notification) {

                $comment = $notification->enlist_id == null ? Comment::where('activity_id', $notification->enlistLesson->lesson->activity->id)
                    ->where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->first() : '';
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

    public function markAsRead(ActivityNotification $activityNotification)
    {
        $activityNotification->read = true;
        $activityNotification->save();
        if (Auth::user()->role_id == 3) {
            /* item[0].enlist_lesson.enlist_id+'/'+item[0].enlist_lesson_id */
            return redirect()->route('courseContent', [
                'enlist' => $activityNotification->enlistLesson->enlist_id,
                'enlist_lesson_id' => $activityNotification->enlist_lesson_id,
            ]);
        } else {
            if ($activityNotification->enlist_id != null) {
                return redirect()->route('enlist.show', $activityNotification->enlist_id);
            } else {
                return redirect()->route('enlist_lesson.evaluar', $activityNotification->enlist_lesson_id);
            }
        }
    }

    public function delete()
    {
        $activityNotification = ActivityNotification::where('user_id', Auth::user()->id)->get();
        $activityNotification->each(function (ActivityNotification $notification) {
            $notification->delete();
        });
        return response()->json($activityNotification);
    }
}
