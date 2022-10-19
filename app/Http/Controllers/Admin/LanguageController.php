<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Language;

class LanguageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        $languages = Language::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query) {
            $languages = $languages->where('name', 'LIKE', '%' . $query . '%');
        }

        $languages = $languages->groupBy('id')->paginate(12);
        return response()->json([
            view('admin.language.section.tcontent', compact('languages'))->render(),
            view('admin.language.section.pagination', compact('languages'))->render(),
        ]);
    }

    public function getLanguages(Request $request)
    {
        $languagesQuery = Language::query();
        if ($request->term) {
            $languagesQuery->where('name', 'LIKE', '%' . $request->term . '%');
        }
        $languages = $languagesQuery->get()->map(function ($language) {
            return ['id' => $language->id, 'text' => $language->name];
        });

        return response()->json($languages);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return response()->view('admin.language.index');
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
            'state_id' => 'required|integer',
        ]);

        $language = Language::create([
            'name' => $request->name,
            'state_id' => $request->state_id,
        ]);

        return response()->json([
            $language,
            $language->state,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Language $language)
    {
        return response()->json([
            $language,
            $language->state,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Language $language)
    {

        $request->validate([
            'name' => 'required|string:250',
            'state_id' => 'required|integer'
        ]);

        $language->update([
            'name' => $request->name,
            'state_id' => $request->state_id,
        ]);

        return response()->json([
            $language,
            $language->state,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Language $language)
    {
        $language->delete();

        return response()->json($language);
    }
}
