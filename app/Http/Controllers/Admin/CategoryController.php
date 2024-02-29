<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use PhpParser\Node\Expr\Cast;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        $categories = Category::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query != 'null') {
            $categories = $categories->where('name', 'LIKE', '%' . $query . '%');
        }
        
        $categories = $categories->groupBy('id')->paginate(20);
        // return response()->json($categories);

        return response()->json([
            view('admin.category.section.tcontent', compact('categories'))->render(),
            view('admin.category.section.pagination', compact('categories'))->render(),
        ]);
    }

    public function getCategories(Request $request)
    {
        $categoriesQuery = Category::query();
        if ($request->term) {
            $categoriesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $categories = $categoriesQuery->get()->map(function ($category) {
            return ['id' => $category->id, 'text' => $category->name];
        });

        return response()->json($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.category.index');
    }

    public function subcategoryCourses($id)
    {
        $courses = Course::where('subcategory_id', $id)->where('state_id', '1')->orderBy('position', 'asc')->get();
        return view('admin.category.courses', compact('courses', 'id'));
    }

    public function savePositionCourses(Request $request, $id)
    {
        if ($request->order != null) {
            $order = json_decode($request->order);
            $count = count($order);

            foreach ($order as $key => $course) {
                Course::where('subcategory_id', $id)->where('id', $course)->update([
                    'position' => $key + 1
                ]);
            }

        }
        
        return redirect('/subcategory-courses' . '/' . $id)->with('message', 'Posiciones Actualizadas');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string:250',
            'icon' => 'required|string|max:250',
            'state_id' => 'required|integer',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'password' => $request->password,
        ]);

        return response()->json([
            $category,
            $category->state,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        return response()->json([
            $category,
            $category->state,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {

        $request->validate([
            'name' => 'required|string:250',
            'icon' => 'required|string|max:250',
            'state_id' => 'required|integer',
        ]);
        //se extrae el anterior icono para enviarlo al front y eliminar la clase
        $oldIcon = $category->icon;

        $category->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'state_id' => $request->state_id,
            'password' => $request->password ? $request->password : $category->password,
        ]);

        return response()->json([
            $category,
            $category->state,
            $oldIcon,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Category $category)
    {
        $category->delete();

        return response()->json($category);
    }
}
