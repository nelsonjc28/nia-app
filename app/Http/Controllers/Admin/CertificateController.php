<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;


use Illuminate\Http\Request;

class CertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $certificates = Certificate::with('user', 'course')
            ->whereHas('user')
            ->whereHas('course')
            ->get();
        return view('admin.certificate.index', compact('certificates'));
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
    public function show($enlist_id, $user_id)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $certificate = Certificate::with(['user', 'course'])
            ->where('user_id', $user_id)
            ->where('enlist_id', $enlist_id)
            ->firstOrFail();

        $course = $certificate->course;
        abort_unless($course && $certificate->user, 404, 'El certificado no tiene un curso o usuario asociado.');
        // dd($certificate->user->full_name);
        $title = $course->title;
        $nameUser = $certificate->user->full_name;
        $date_certificate = date('d-m-Y', strtotime($certificate->created_at));
        $image = public_path('default/firma-coordinador.png');
        date_default_timezone_set("Europe/Madrid");
        setlocale(LC_TIME, "spanish");
        return  Pdf::loadView('admin.certificate.download', compact('title', 'nameUser', 'date_certificate', 'certificate', 'image'))
            ->setPaper('a4', 'landscape')->stream('certificate.pdf');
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
        // dd($id);
        $certificate = Certificate::where('id', $id)->first();
        $certificate->delete();
        return redirect()->back()->with('success', 'Certificate deleted succesfully');
    }
}
