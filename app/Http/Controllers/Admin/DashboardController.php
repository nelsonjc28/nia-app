<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enlist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    protected const STUDENT = 3;
    protected const INSTRUCTOR = 2;
    protected const ADMIN = 1;
    protected const ACTIVE = 1;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $students = User::where('role_id', self::STUDENT)->where('state_id', self::ACTIVE)->count();
        $categories = Category::where('state_id', self::ACTIVE)->count();
        $courses = Course::where('state_id', self::ACTIVE)->count();
        $enlists = Enlist::where('state_id', self::ACTIVE)->count();

        $instructors = User::where('role_id', self::INSTRUCTOR)->get()->map(function (User $user) {
            return [
                'instructor' => $user,
                'courses' => Course::where('user_id', $user->id)->count(),
            ];
        })->sortByDesc('courses');

        $lastUsers = User::where('role_id', self::STUDENT)->where('state_id', self::ACTIVE)->where('created_at', '>=', now()->subDays(30))->get();

        if (Auth::user()->role_id == self::ADMIN) {
            $lastEnlists = Enlist::where('state_id', self::ACTIVE)->where('created_at', '>=', now()->subDays(30))->get();
            $lastCourses = Course::where('state_id', self::ACTIVE)->where('created_at', '>=', now()->subDays(30))->get();
        } else if (Auth::user()->role_id == self::INSTRUCTOR) {
            $myCoursesId = Course::where('user_id', Auth::user()->id)->pluck('id');
            if (count($myCoursesId) == 0) {
                $myCoursesId = [0];
            }
            $lastEnlists = Enlist::where('state_id', self::ACTIVE)
                ->where('created_at', '>=', now()->subDays(30))
                ->whereIn('course_id', $myCoursesId)->get();
            $lastCourses = Course::where('state_id', self::ACTIVE)
                ->where('created_at', '>=', now()->subDays(30))
                ->where('user_id', Auth::user()->id)->get();
        } else {
            $lastEnlists = [];
            $lastCourses = [];
        }
        return response()->view('admin.dashboard.index', compact('students', 'categories', 'courses', 'enlists', 'instructors', 'lastUsers', 'lastEnlists', 'lastCourses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
