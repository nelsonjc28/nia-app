<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;


class NotificationController extends Controller
{
    protected const INSTRUCTOR = 2;

    public function index()
    {
        return view('admin.notifications.index');
    }

    public function data(Request $request)
    {
        $notificationsCount = 0;

        $notifications = ActivityNotification::join('enlist_lessons', function ($join) {
            $join->on('activity_notifications.enlist_lesson_id', '=', 'enlist_lessons.id');
        })->join('enlists', function ($join) {
            $join->on('enlist_lessons.enlist_id', '=', 'enlists.id');
        })->join('users', function ($join) use ($request) {
            $join->on('enlists.user_id', '=', 'users.id');
            if ($request->email != '' && $request->email != null) {
                $join->where('users.email', 'LIKE', '%' . $request->email . '%');
            }
        })->select([
            'activity_notifications.id',
            'activity_notifications.read',
            'activity_notifications.enlist_lesson_id',
            'activity_notifications.user_id',
            'activity_notifications.created_at',
            'users.email as email',
        ]);

        if (Auth::user()->role_id == self::INSTRUCTOR) {
            $notifications = $notifications->where('activity_notifications.user_id', Auth::user()->id);
        }

        $notifications = $notifications->groupBy('activity_notifications.id')->orderBy('activity_notifications.id','DESC')->get()->map(function ($notification) use (&$notificationsCount, $request) {
            $notificationsCount += 1;
            return [
                'id' => $notification->id,
                'class' => $notification->read ? 'read' : 'unread',
                'email' => $notification->email,
                'subject' => 'Respondio una actividad',
                'time' => Carbon::parse($notification->created_at)->format('d-m-Y g:i A'),
            ];
        })->toArray();
        return response()->json([
            array_filter($notifications),
            $notificationsCount
        ]);
    }

    public function markAsReadOne($id)
    {
        $notification = Auth()->User()->unreadNotifications->where('id', $id)->markAsRead();
        return back();
    }

    public function markAsReadAndRedirectToCourseclient($id)
    {
        $notification = Auth()->User()->notifications->find($id);
        $notification->markAsRead();

        if ($notification->data['activityanswer_id'] && $notification->data['user_id']) {
            $order = $notification->data['order_id'];
            $activity = $notification->data['activityanswer_id'];
            $user = $notification->data['user_id'];
            return redirect()->route('activityResponseReview', ['order_id' => $order, 'activity_id' => $activity, 'user_id' => $user]);
        }
        //recupera el id de la ruta guardada en la notificacion para hacer la redireccion
        preg_match_all('!\d+!', $notification->data['route'], $order);
        return redirect()->route('view.courseclient', $order[0]);
    }

    public function markAsRead(Request $request)
    {
        foreach ($request->ids as $id) {
            $notification = ActivityNotification::where('id', $id)->first();

            $notification->read = 1;
            $notification->save();
        }
        return response()->json($request->ids);
    }

    public function delete()
    {

        $notifications = Auth()->User()->notifications()->get();

        foreach ($notifications as $notification) {

            $notification->delete();
        }
        return back();
    }

    public function deleteMany(Request $request)
    {
        foreach ($request->ids as $id) {
            $notification = ActivityNotification::find($id);
            $notification->delete();
        }
        return response()->json($request->ids);
    }

    public function deleteOne($id)
    {
        $notification = Auth()->User()->notifications->find($id);
        $notification->delete();
        Session::flash('success', 'Notificación revisada !');
        return back();
    }
}
