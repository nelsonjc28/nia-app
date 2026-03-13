<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit($id)
    {
        $data['user'] = Auth::User();
        $data['students'] = count(User::where('role_id', '3')->get());
        
        $data['enlists'] = Enlist::where('user_id', $data['user']->id)->get();
        $data['courses'] = []; 
        foreach ($data['enlists'] as $key => $enlist) {
        $data['courses'][$key] = Course::where('id', $enlist->course_id)->first();
        }
        $data['chapters'] = [];
        foreach ($data['courses'] as $key => $course) {
            $data['chapters'][] = Chapter::where('course_id', $course['id'])->get();
        }
        $data['lessons'] = [];
        $data['total_lessons'] = [];
        foreach ($data['chapters'] as $key => $courses) {
            foreach ($courses as $key2 => $chapter) {
                $data['lessons'][$key][$key2] = Lesson::where('chapter_id', $chapter['id'])->get();
                $data['total_lessons'][$key][$key2] = count(Lesson::where('chapter_id', $chapter['id'])->get());
            }
        }
        $data['lessons_by_enlist'] = [];
        foreach ($data['total_lessons'] as $total_lesson) {
            $data['lessons_by_enlist'][] = array_sum($total_lesson);
        }
        $data['completed_lessons'] = [];
        $data['total_completed_lessons'] = [];
        foreach ($data['enlists'] as $enlist) {
            $data['completed_lessons'][] = EnlistLesson::where('enlist_id', $enlist->id)->where('status_lesson_id', '1')->get();
            $data['total_completed_lessons'][] = count(EnlistLesson::where('enlist_id', $enlist->id)->where('status_lesson_id', '1')->get());
        }
        $data['completed_courses'] = [];
        foreach ($data['enlists'] as $key => $enlist) {
            if (count($data['completed_lessons'][$key]) == $data['lessons_by_enlist'][$key] ) {
                $data['completed_courses'][] = 1;
            } else {
                $data['completed_courses'][] = 0;
            }
        }
        
        $data['categories'] = Category::select('id','name')->get();

        return view('student.profile.edit', $data);
        
    }

    public function update(Request $request, $id) 
    {

        // dd($request);
        $request->validate([
            'name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email'
        ]);
        // dd($request);
        $user = User::where('id', $id)->first();
        $all = [
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email
        ];
        if ($request->password) {
            $all['password'] = bcrypt($request->password);    
        }
        if ($request->phone_number) {
            $all['cell_phone'] = $request->phone_number;    
        }
        $user->update($all);
        if ($request->hasFile('img_profile')) {
            $destinationPath = 'profile';
            if ($user->img_profile && Storage::exists($destinationPath . '/' . $user->img_profile)) {
                Storage::delete($destinationPath . '/' . $user->img_profile);
            }
            $fileName = $this->saveStorege($request->file('img_profile'), $destinationPath);

            User::find($id)->update([
                'img_profile' => $fileName
            ]);
        }
        return redirect()->back()->with('success', 'User updated successfully');
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }
}
