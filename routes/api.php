<?php

use App\Http\Controllers\api\MenuController;
use App\Http\Controllers\apiResource\MenuController as MenuResourceController;
use App\Http\Controllers\apiStudentView\MenuController as StudentViewMenuController;
use App\Http\Controllers\api\CurrentLessonController;
use App\Http\Controllers\apiResource\CurrentLessonResourceController;
use App\Http\Controllers\apiStudentView\CurrentLessonResourceController as StudenViewCurrentLessonController;
use App\Http\Controllers\api\ActivityAnswerController;
use App\Http\Controllers\apiResource\ActivityAnswerController as ResourceActivityAnswerController;
use App\Http\Controllers\apiStudentView\ActivityAnswerController as StudentViewActivityAnswerController;
use App\Http\Controllers\api\CertificateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Rutas API que usan sesión web (cookies) para autenticación
Route::middleware(['web', 'auth'])->group(function () {
    
    // Menu y progreso
    Route::get('/menu/data/{enlist}', [MenuController::class, 'data']);
    Route::get('/menu/client/progress/{enlist}', [MenuController::class, 'getClientProgress']);
    
    // Lecciones
    Route::get('/get/lesson/{enlist}/{enlist_lesson_id?}/{position?}', [CurrentLessonController::class, 'data']);
    Route::get('/get/previous/lesson/{enlist}/{position}', [CurrentLessonController::class, 'previousLesson']);
    Route::get('/get/last/lesson/{enlist}', [CurrentLessonController::class, 'lastLesson']);
    Route::get('/load/lesson/{enlistLesson}', [CurrentLessonController::class, 'getLesson']);
    Route::get('/lesson/get/response/test/{enlistLesson}', [CurrentLessonController::class, 'getResponseTest']);
    Route::get('/lesson/get/response/file/{enlistLesson}', [CurrentLessonController::class, 'getResponseFile']);
    Route::get('/lesson/get/response/multiple/{enlistLesson}', [CurrentLessonController::class, 'getResponseMultiple']);
    Route::get('/lesson/get/course/{enlist}', [CurrentLessonController::class, 'getCourse']);
    Route::get('/lesson/get/observation/{enlistLesson}', [CurrentLessonController::class, 'getObservation']);
    
    // Activity Answer
    Route::post('/activity/answer/approved/lesson/{enlistLesson}', [ActivityAnswerController::class, 'approvedlesson']);
    Route::post('/activity/answer/{enlistLesson}', [ActivityAnswerController::class, 'store']);
    Route::post('/activity/answer/save/test/{enlistLesson}', [ActivityAnswerController::class, 'saveTest']);
    Route::post('/activity/answer/send/{enlistLesson}', [ActivityAnswerController::class, 'send']);
    Route::post('/activity/answer/save/multiple/{enlistLesson}', [ActivityAnswerController::class, 'saveMultiple']);
    Route::post('/activity/answer/save/file/{enlistLesson}', [ActivityAnswerController::class, 'saveFile']);
    Route::post('/activity/answer/send/file/{enlistLesson}', [ActivityAnswerController::class, 'sendFile']);
    Route::post('/activity/answer/final/survey/{enlistLesson}', [ActivityAnswerController::class, 'saveFinalSurvey']);
    
    // Certificate
    Route::get('/get/certificate/{enlist}', [CertificateController::class, 'getCertificate']);
    
    // Resources
    Route::get('/menu/resource/data/{enlistResource}', [MenuResourceController::class, 'data']);
    Route::get('/menu/client/progress/resource/{enlistResource}', [MenuResourceController::class, 'getClientProgress']);
    Route::get('/get/resource/lesson/{enlistResource}/{position?}', [CurrentLessonResourceController::class, 'data']);
    Route::get('/get/resource/previous/lesson/{enlistResource}/{position}', [CurrentLessonResourceController::class, 'previousLesson']);
    Route::get('/get/resource/last/lesson/{enlistResource}', [CurrentLessonResourceController::class, 'lastLesson']);
    Route::get('/load/resource/lesson/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getLesson']);
    Route::get('resource/lesson/get/response/test/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getResponseTest']);
    Route::get('/resource/lesson/get/response/multiple/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getResponseMultiple']);
    Route::get('/resource/lesson/get/observation/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getObservation']);
    
    // Resource Activity Answer
    Route::post('/resource/activity/answer/approved/lesson/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'approvedlesson']);
    Route::post('/resource/activity/answer/save/test/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveTest']);
    Route::post('/resource/activity/answer/save/multiple/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveMultiple']);
    Route::post('/resource/activity/answer/save/file/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveFile']);
    Route::post('/resource/activity/answer/final/survey/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveFinalSurvey']);
    
    // StudentView
    Route::get('/menu/student/view/data/{course}', [StudentViewMenuController::class, 'data']);
    Route::get('/menu/client/progress/student/view/{course}', [StudentViewMenuController::class, 'getClientProgress']);
    Route::get('/get/student/view/lesson/{course}/{position?}', [StudenViewCurrentLessonController::class, 'data']);
    Route::get('/get/student/view/previous/lesson/{course}/{position}', [StudenViewCurrentLessonController::class, 'previousLesson']);
    Route::get('/get/student/view/last/lesson/{course}', [StudenViewCurrentLessonController::class, 'lastLesson']);
    Route::get('/load/student/view/lesson/{lesson}', [StudenViewCurrentLessonController::class, 'getLesson']);
    Route::get('student/view/lesson/get/response/test/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseTest']);
    Route::get('student/view/lesson/get/response/file/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseFile']);
    Route::get('/student/view/lesson/get/response/multiple/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseMultiple']);
    Route::get('/resource/lesson/get/observation/{lesson}', [StudenViewCurrentLessonController::class, 'getObservation']);
});

// Rutas públicas (sin autenticación requerida)
// Galería de usuario por NIA (pública)
Route::get('/nia/user/{niaExternalId}/gallery', [App\Http\Controllers\NiaSyncController::class, 'getUserGallery']);
