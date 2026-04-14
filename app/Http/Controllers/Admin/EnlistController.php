<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Enlist;
use App\Models\EnlistLesson;
use App\Models\Course;
use App\Models\User;
use App\Models\Chapter;
use App\Models\Activity;
use App\Models\StatusLesson;
use App\Models\Comment;
use App\Models\ActivityAnswer;
use App\Models\ActivityResponse;
use App\Models\Certificate;
use App\Models\Lesson;
use App\Models\ActivityNotification;
use App\Models\Category;
use App\Models\Response as QuestionsResponse;
use App\Support\ClientCourseProgress;
use App\Notifications\InstructorEvaluatedActivity;
use App\Notifications\UserAnsweredActivity;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EnlistController extends Controller
{
    protected const STUDENT = 3;

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function data($query = null)
    {
        $categories = Enlist::query()/* where('role_id', self::INSTRUCTOR) */;
        if ($query) {
            $categories = $categories->where('name', 'LIKE', '%' . $query . '%');
        }

        $categories = $categories->groupBy('id')->paginate(20);
        // return response()->json($categories);

        return response()->json([
            view('admin.enlist.section.tcontent', compact('categories'))->render(),
            view('admin.enlist.section.pagination', compact('categories'))->render(),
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

    public function index($id)
    {
        if (Auth::user()->role_id != 1) {
            $courses = Course::where('user_id', Auth::user()->id)->pluck('id');
        } else {
            $courses = Course::pluck('id');
        }
        $data['certificates'] = Certificate::where('user_id', $id)->get();
        $data['enlists'] = Enlist::where('user_id', $id)->whereIn('course_id', $courses)->get();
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
            $data['completed_lessons'][] = EnlistLesson::where('enlist_id', $enlist->id)->whereIn('status_lesson_id', [1])->get();
            $data['total_completed_lessons'][] = count(EnlistLesson::where('enlist_id', $enlist->id)->get());
        }

        $data['completed_courses'] = [];
        foreach ($data['enlists'] as $key => $enlist) {
            if (count($data['completed_lessons'][$key]) == $data['lessons_by_enlist'][$key]) {
                $data['completed_courses'][] = 1;
            } else {
                $data['completed_courses'][] = 0;
            }
        }

        return view('admin.enlist.index', $data);
    }

    public function show($id)
    {
        $this->ensureCertificateWhenViewingEnlistIfEligible($id);

        // Verificar si solo falta aprobar la última lección
        $data['can_approve_last_lesson'] = $this->checkIfCanApproveLastLesson($id);

        $data['enlist_lessons_all'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('enlist_id', $id)->get();

        $data['lessons'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('enlist_id', $id)->get()->map(function ($item) {
            return $item->lesson_id;
        })->toArray();

        $data['lessonsOrder'] = Lesson::whereIn('id', $data['lessons'])->orderBy('position', 'asc')->get();
        $data['enlist_all'] = [];
        foreach ($data['lessonsOrder'] as $lessonOrder) {
            $data['enlist_all'][] = EnlistLesson::with('lesson', 'enlist', 'statusLesson', 'activityNotification')->where('lesson_id', $lessonOrder->id)->where('enlist_id', $id)->first();
        }
        if ($data['enlist_lessons_all']->isNotEmpty()) {
            $data['user'] = User::where('id', $data['enlist_lessons_all'][0]->enlist->user_id)->first();
            $data['course'] = Course::where('id', $data['enlist_lessons_all'][0]->enlist->course_id)->first();
        }
        // dd($data);
        return view('admin.enlist.show', compact('data'));
    }

    public function evaluarEnlistLesson($id)
    {
        $data['enlist_lessons'] = EnlistLesson::with('lesson', 'enlist', 'statusLesson')->where('id', $id)->first();
        $data['user'] = User::where('id', $data['enlist_lessons']->enlist->user_id)->first();
        $data['chapter'] = Chapter::where('id', $data['enlist_lessons']->lesson->chapter_id)->first();
        $data['activity'] = Activity::where('lesson_id', $data['enlist_lessons']->lesson_id)->first();
        $data['statusLesson'] = StatusLesson::all();
        // dd($data['activity']);
        if ($data['activity'] != null) {
            if ($data['activity']->activity_type_id == '1') {
                $data['answer'] =  ActivityAnswer::where('enlist_lesson_id', $data['enlist_lessons']->id)
                    ->where(function ($query) {
                        $query->where('status', 'sent');
                    })->get();
                $data['comments'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->get()->toArray();
                // dd($data['comments']);
            }
            if ($data['activity']->activity_type_id == '2') {
                $data['answer'] = 'seleccion';
                $data['questions'] = QuestionsResponse::where('activity_id', $data['activity']->id)->get();
                $data['comment'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->orderBy('created_at', 'desc')->first();
                $data['responses'] = [];
                $data['correct_responses'] = [];
                foreach ($data['questions'] as $question) {
                    $data['responses'][] = ActivityResponse::where('enlist_lesson_id', $data['enlist_lessons']->id)->where('response_id', $question->id)->first();
                    if ($question->response_type_id == '1') {
                        $data['correct_responses'][] = $question->option_a;
                    }
                    if ($question->response_type_id == '2') {
                        $data['correct_responses'][] = $question->option_b;
                    }
                    if ($question->response_type_id == '3') {
                        $data['correct_responses'][] = $question->option_c;
                    }
                    if ($question->response_type_id == '4') {
                        $data['correct_responses'][] = $question->option_d;
                    }
                }
            }
            if ($data['activity']->activity_type_id == '3') {
                // dd($data['enlist_lessons']->pdf);     
                $data['answer'] = 'file';
                $data['comment'] = Comment::where('activity_id', $data['activity']->id)->where('user_id', $data['user']->id)->orderBy('created_at', 'desc')->first();
            }
            return view('admin.enlist.evaluarlesson', $data);
        } else {
            return redirect()->back();
        }
    }

    public function saveEvaluar(Request $request, $id)
    {
        // dd($request);
        if ($request->observacion) {
            $activity = Activity::where('id', $id)->first();
            $comment = Comment::create([
                'mensaje' => $request->observacion,
                'activity_id' => $id,
                'activity_type_id' => $activity->activity_type_id,
                'user_id' => $request->user_id
            ]);
        }
        if ($request->status) {
            $enlist_lesson = EnlistLesson::where('id', $request->enlist_lesson_id)->first();
            $enlist_lesson->update([
                'status_lesson_id' => $request->status
            ]);
        }
        if ($request->rechazado || $request->aprobado || $request->observacion) {
            $activity_notification = ActivityNotification::create([
                'enlist_lesson_id' => $request->enlist_lesson_id,
                'user_id' => $request->user_id
            ]);
        }

        $enlistLesson = EnlistLesson::where('id', $request->enlist_lesson_id)->first();
        try {
            $evaluationStatus = $request->status ?? null;
            $comment = $request->observacion ?? null;
            $activityName = $enlistLesson->lesson->activity->title ?? 'Actividad';
            Notification::send($enlistLesson->enlist->user, new InstructorEvaluatedActivity($evaluationStatus, $comment, $activityName));
        } catch (\Exception $e) {
        }

        $enlistForProgress = Enlist::with('enlistLessons', 'course')->find($enlistLesson->enlist->id);
        if ($enlistForProgress && ClientCourseProgress::isComplete($enlistForProgress)) {
            $this->certificate($enlistLesson);
        }

        return redirect('/enlists/show/' . $enlistLesson->enlist->id)->with('success', 'Actividad evaluada correctamente');
    }

    /**
     * Si el progreso coincide con la barra Vue (100%) y el curso incluye certificado, crea el registro si no existe.
     * Se ejecuta al abrir /enlists/show/{id} para no depender solo de otros flujos.
     */
    private function ensureCertificateWhenViewingEnlistIfEligible($enlistId): void
    {
        $enlist = Enlist::with('enlistLessons', 'course')->find($enlistId);
        if ($enlist === null) {
            return;
        }
        if (! ClientCourseProgress::courseIncludesCertificate($enlist->course)) {
            return;
        }
        if (! ClientCourseProgress::isComplete($enlist)) {
            return;
        }

        $enlistLesson = EnlistLesson::where('enlist_id', $enlistId)->first();
        if ($enlistLesson !== null) {
            $this->certificate($enlistLesson);
        }
    }

    public function certificate(EnlistLesson $enlistLesson)
    {
        $enlistLesson->loadMissing('enlist.course');
        $enlist = $enlistLesson->enlist;
        $course = $enlist->course;
        if (! ClientCourseProgress::courseIncludesCertificate($course)) {
            return;
        }

        Certificate::firstOrCreate(
            [
                'enlist_id' => $enlist->id,
                'course_id' => $course->id,
                'user_id' => $enlist->user_id,
            ],
        );
    }

    public function downloadActivityFile($id)
    {
        $enlistLesson = EnlistLesson::find($id);
        if (!$enlistLesson) {
            abort(404);
        }

        $resolved = $enlistLesson->latestStudentActivityFile();
        if ($resolved === null) {
            abort(404, 'No hay archivo para esta actividad.');
        }

        return Storage::download($resolved['key'], $resolved['download_name']);
    }

    /**
     * Redirige a URL firmada en B2/S3 para descargar directo sin pasar el stream por PHP.
     */
    public function downloadActivityFileDirect($id)
    {
        $enlistLesson = EnlistLesson::find($id);
        if (!$enlistLesson) {
            abort(404);
        }

        $resolved = $enlistLesson->latestStudentActivityFile();
        if ($resolved === null) {
            abort(404, 'No hay archivo para esta actividad.');
        }

        try {
            $safeName = str_replace(["\r", "\n", '"'], '', $resolved['download_name']);
            $url = Storage::temporaryUrl($resolved['key'], now()->addMinutes(30), [
                'ResponseContentDisposition' => 'attachment; filename="'.$safeName.'"',
            ]);

            return redirect()->away($url);
        } catch (\Throwable) {
            return Storage::download($resolved['key'], $resolved['download_name']);
        }
    }

    public function delete($id)
    {
        $enlist = Enlist::where('id', $id)->first();
        $enlist->delete();
        return redirect()->back()->with('success', 'Enlist deleted succesfully');
    }

    public function deleteLesson($id)
    {
        $enlist_lesson = EnlistLesson::where('id', $id)->first();
        $enlist_lesson->delete();
        return redirect()->back()->with('success', 'Enlist Lesson deleted succesfully');
    }

    /**
     * Verifica si solo falta aprobar la última lección
     * Retorna información sobre la lección que se puede aprobar
     */
    public function checkIfCanApproveLastLesson($enlistId)
    {
        try {
            // Obtener todas las lecciones del enlist
            $allLessons = EnlistLesson::with(['lesson', 'enlist.course'])
                ->where('enlist_id', $enlistId)
                ->get();


            Log::info("Verificando si se puede aprobar última lección", [
                'enlist_id' => $enlistId,
                'total_lessons_found' => $allLessons->count()
            ]);

            if ($allLessons->isEmpty()) {
                Log::info("No hay lecciones para este enlist", ['enlist_id' => $enlistId]);
                return null;
            }

            // Contar lecciones aprobadas y totales
            $totalLessons = $allLessons->count();
            $approvedLessons = $allLessons->where('status_lesson_id', 1)->count(); // 1 = APROBADO
            $pendingLessons = $allLessons->where('status_lesson_id', '!=', 1);
            $pendingCount = $totalLessons - $approvedLessons;

            Log::info("Estado de lecciones", [
                'enlist_id' => $enlistId,
                'total_lessons' => $totalLessons,
                'approved_lessons' => $approvedLessons,
                'pending_count' => $pendingCount
            ]);

            Log::info("Verificación de condiciones para mostrar botón", [
                'enlist_id' => $enlistId,
                'pending_count' => $pendingCount,
                'condition_met' => $pendingCount === 1
            ]);

            // Verificar si solo falta 1 lección por aprobar
            if ($pendingCount === 1) {

                // Obtener la última lección (por posición)
                $lastLesson = $allLessons->sortBy('lesson.position')->last();
                $pendingLesson = $pendingLessons->first();

                Log::info("Verificando si la lección pendiente es la última", [
                    'enlist_id' => $enlistId,
                    'last_lesson_id' => $lastLesson ? $lastLesson->id : 'null',
                    'last_lesson_position' => $lastLesson ? $lastLesson->lesson->position : 'null',
                    'pending_lesson_id' => $pendingLesson ? $pendingLesson->id : 'null',
                    'pending_lesson_position' => $pendingLesson ? $pendingLesson->lesson->position : 'null'
                ]);

                // Verificar que la lección pendiente sea efectivamente la última
                if ($pendingLesson && $lastLesson && $pendingLesson->id === $lastLesson->id) {

                    $result = [
                        'can_approve' => true,
                        'enlist_lesson_id' => $pendingLesson->id,
                        'lesson_title' => $pendingLesson->lesson->title ?? 'Última lección',
                        'user_name' => $pendingLesson->enlist->user->name ?? 'Usuario',
                        'course_title' => $pendingLesson->enlist->course->title ?? 'Curso',
                        'includes_certificate' => ClientCourseProgress::courseIncludesCertificate($pendingLesson->enlist->course ?? null)
                    ];

                    Log::info("Se puede aprobar la última lección", [
                        'enlist_id' => $enlistId,
                        'result' => $result
                    ]);

                    return $result;
                } else {
                    Log::info("La lección pendiente NO es la última", [
                        'enlist_id' => $enlistId,
                        'pending_is_last' => $pendingLesson && $lastLesson ? ($pendingLesson->id === $lastLesson->id) : 'false'
                    ]);
                }
            } else {
                Log::info("No se cumple la condición de solo 1 lección pendiente", [
                    'enlist_id' => $enlistId,
                    'pending_count' => $pendingCount
                ]);
            }

            return null;
        } catch (\Exception $e) {
            Log::error("Error verificando si se puede aprobar última lección: " . $e->getMessage(), [
                'enlist_id' => $enlistId,
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Aprueba la última lección manualmente y genera el certificado
     */
    public function approveLastLesson(Request $request, $enlistId)
    {
        try {
            DB::beginTransaction();
            
            Log::info("Iniciando aprobación de última lección", ['enlist_id' => $enlistId]);
            
            // Verificar que solo hay una lección pendiente y es la última
            $enlist = Enlist::findOrFail($enlistId);
            $course = $enlist->course;
            
            // Obtener todas las lecciones del curso
            $totalLessons = $course->lessons()->count();
            
            // Obtener lecciones del enlist
            $enlistLessons = EnlistLesson::where('enlist_id', $enlistId)->get();
            
            // Verificar que hay exactamente una lección pendiente
            $pendingLessons = $enlistLessons->where('status_lesson_id', 2); // PENDIENTE
            
            if ($pendingLessons->count() !== 1) {
                Log::warning("No se puede aprobar: debe haber exactamente 1 lección pendiente", [
                    'enlist_id' => $enlistId,
                    'pending_count' => $pendingLessons->count()
                ]);
                return redirect()->route('enlist.show', $enlistId)
                    ->with('error', 'No se puede aprobar esta lección en este momento.');
            }
            
            $pendingLesson = $pendingLessons->first();
            
            // Verificar que la lección pendiente es la última del curso
            $lastLesson = $course->lessons()->orderBy('position', 'desc')->first();
            
            if ($pendingLesson->lesson_id !== $lastLesson->id) {
                Log::warning("La lección pendiente no es la última del curso", [
                    'enlist_id' => $enlistId,
                    'pending_lesson_id' => $pendingLesson->lesson_id,
                    'last_lesson_id' => $lastLesson->id
                ]);
                return redirect()->route('enlist.show', $enlistId)
                    ->with('error', 'Solo se puede aprobar la última lección del curso.');
            }
            
            // Aprobar la lección
            $pendingLesson->status_lesson_id = 1; // APROBADO
            $pendingLesson->save();
            
            Log::info("Lección aprobada exitosamente", [
                'enlist_id' => $enlistId,
                'lesson_id' => $pendingLesson->lesson_id
            ]);
            
            // Crear notificación de actividad
            ActivityNotification::create([
                'user_id' => $enlist->user_id,
                'enlist_id' => $enlistId,
                'enlist_lesson_id' => $pendingLesson->id,
                'type' => 'lesson_approved',
                'message' => 'Tu lección "' . $lastLesson->title . '" ha sido aprobada.',
                'is_read' => false,
            ]);
            
            $enlistFresh = Enlist::with('enlistLessons', 'course')->find($enlistId);
            $certificateIssued = $enlistFresh && ClientCourseProgress::courseIncludesCertificate($enlistFresh->course)
                && ClientCourseProgress::isComplete($enlistFresh);
            if ($certificateIssued) {
                Log::info("Generando certificado", ['enlist_id' => $enlistId]);
                $this->certificate($pendingLesson);
            }
            
            DB::commit();
            
            Log::info("Aprobación completada exitosamente", ['enlist_id' => $enlistId]);
            
            return redirect()->route('enlist.show', $enlistId)
                ->with('success', 'Lección aprobada exitosamente.' . ($certificateIssued ? ' Certificado generado.' : ''));
                
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error("Error al aprobar lección", [
                'enlist_id' => $enlistId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('enlist.show', $enlistId)
                ->with('error', 'Error al aprobar la lección: ' . $e->getMessage());
        }
    }
}
