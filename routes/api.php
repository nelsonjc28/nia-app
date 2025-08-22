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
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
/*
Route::middleware('auth','cors:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
 */

/* Route::group(['middleware' => ['ApiAdmin']], function(){
    
 }); */

Route::get('/menu/data/{enlist}', [MenuController::class, 'data'])->middleware('auth','cors');
Route::get('/menu/client/progress/{enlist}', [MenuController::class, 'getClientProgress'])->middleware('auth','cors');
Route::get('/get/lesson/{enlist}/{enlist_lesson_id?}/{position?}', [CurrentLessonController::class, 'data'])->middleware('cors');
Route::get('/get/previous/lesson/{enlist}/{position}', [CurrentLessonController::class, 'previousLesson'])->middleware('auth','cors');
Route::get('/get/last/lesson/{enlist}', [CurrentLessonController::class, 'lastLesson'])->middleware('auth','cors');
Route::get('/load/lesson/{enlistLesson}', [CurrentLessonController::class, 'getLesson'])->middleware('auth','cors');
Route::get('/lesson/get/response/test/{enlistLesson}', [CurrentLessonController::class, 'getResponseTest'])->middleware('auth','cors');
Route::get('/lesson/get/response/file/{enlistLesson}', [CurrentLessonController::class, 'getResponseFile'])->middleware('auth','cors');
Route::get('/lesson/get/response/multiple/{enlistLesson}', [CurrentLessonController::class, 'getResponseMultiple'])->middleware('auth','cors');
Route::get('/lesson/get/course/{enlist}', [CurrentLessonController::class, 'getCourse'])->middleware('auth','cors');
Route::get('/lesson/get/observation/{enlistLesson}', [CurrentLessonController::class, 'getObservation'])->middleware('auth','cors');
//activityAnswer
Route::post('/activity/answer/approved/lesson/{enlistLesson}', [ActivityAnswerController::class, 'approvedlesson'])->middleware('auth','cors');
Route::post('/activity/answer/{enlistLesson}', [ActivityAnswerController::class, 'store'])->middleware('auth','cors');
Route::post('/activity/answer/save/test/{enlistLesson}', [ActivityAnswerController::class, 'saveTest'])->middleware('auth','cors');
Route::post('/activity/answer/send/{enlistLesson}', [ActivityAnswerController::class, 'send'])->middleware('auth','cors');
Route::post('/activity/answer/save/multiple/{enlistLesson}', [ActivityAnswerController::class, 'saveMultiple'])->middleware('auth','cors');
Route::post('/activity/answer/save/file/{enlistLesson}', [ActivityAnswerController::class, 'saveFile'])->middleware('auth','cors');
Route::post('/activity/answer/send/file/{enlistLesson}', [ActivityAnswerController::class, 'sendFile'])->middleware('auth','cors');
Route::post('/activity/answer/final/survey/{enlistLesson}', [ActivityAnswerController::class, 'saveFinalSurvey'])->middleware('auth','cors');
/* Route::get('/course/content/{enlist}', [CourseContentController::class, 'index']); */

/* certificate */
Route::get('/get/certificate/{enlist}', [CertificateController::class, 'getCertificate'])->middleware('auth','cors');



//resources
Route::get('/menu/resource/data/{enlistResource}', [MenuResourceController::class, 'data'])->middleware('auth','cors');
Route::get('/menu/client/progress/resource/{enlistResource}', [MenuResourceController::class, 'getClientProgress'])->middleware('auth','cors');
Route::get('/get/resource/lesson/{enlistResource}/{position?}', [CurrentLessonResourceController::class, 'data'])->middleware('auth','cors');
Route::get('/get/resource/previous/lesson/{enlistResource}/{position}', [CurrentLessonResourceController::class, 'previousLesson'])->middleware('auth','cors');
Route::get('/get/resource/last/lesson/{enlistResource}', [CurrentLessonResourceController::class, 'lastLesson'])->middleware('auth','cors');
Route::get('/load/resource/lesson/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getLesson'])->middleware('auth','cors');
Route::get('resource/lesson/get/response/test/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getResponseTest'])->middleware('auth','cors');
Route::get('/resource/lesson/get/response/multiple/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getResponseMultiple'])->middleware('auth','cors');
Route::get('/lesson/get/course/{enlist}', [CurrentLessonResourceController::class, 'getCourse'])->middleware('auth','cors');
Route::get('/resource/lesson/get/observation/{enlistLessonResource}', [CurrentLessonResourceController::class, 'getObservation'])->middleware('auth','cors');
//activityAnswer
Route::post('/resource/activity/answer/approved/lesson/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'approvedlesson'])->middleware('auth','cors');
Route::post('/activity/answer/{enlistLesson}', [ResourceActivityAnswerController::class, 'store'])->middleware('auth','cors');
Route::post('/resource/activity/answer/save/test/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveTest'])->middleware('auth','cors');
Route::post('/resource/activity/answer/save/multiple/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveMultiple'])->middleware('auth','cors');
Route::post('/resource/activity/answer/save/file/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveFile'])->middleware('auth','cors');
Route::post('/resource/activity/answer/final/survey/{enlistLessonResource}', [ResourceActivityAnswerController::class, 'saveFinalSurvey'])->middleware('auth','cors');
/* Route::get('/course/content/{enlist}', [CourseContentController::class, 'index']); */

/* certificate */
Route::get('/get/certificate/{enlist}', [CertificateController::class, 'getCertificate'])->middleware('auth','cors');


//StudentView

Route::get('/menu/student/view/data/{course}', [StudentViewMenuController::class, 'data'])->middleware('auth','cors');
Route::get('/menu/client/progress/student/view/{course}', [StudentViewMenuController::class, 'getClientProgress'])->middleware('auth','cors');
Route::get('/get/student/view/lesson/{course}/{position?}', [StudenViewCurrentLessonController::class, 'data'])->middleware('auth','cors');
Route::get('/get/student/view/previous/lesson/{course}/{position}', [StudenViewCurrentLessonController::class, 'previousLesson'])->middleware('auth','cors');
Route::get('/get/student/view/last/lesson/{course}', [StudenViewCurrentLessonController::class, 'lastLesson'])->middleware('auth','cors');
Route::get('/load/student/view/lesson/{lesson}', [StudenViewCurrentLessonController::class, 'getLesson'])->middleware('auth','cors');
Route::get('student/view/lesson/get/response/test/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseTest'])->middleware('auth','cors');
Route::get('student/view/lesson/get/response/file/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseFile'])->middleware('auth','cors');
Route::get('/student/view/lesson/get/response/multiple/{lesson}', [StudenViewCurrentLessonController::class, 'getResponseMultiple'])->middleware('auth','cors');
Route::get('/lesson/get/course/{enlist}', [StudenViewCurrentLessonController::class, 'getCourse'])->middleware('auth','cors');
Route::get('/resource/lesson/get/observation/{lesson}', [StudenViewCurrentLessonController::class, 'getObservation'])->middleware('auth','cors');

// Galería de usuario por NIA
Route::get('/nia/user/{niaExternalId}/gallery', [App\Http\Controllers\NiaSyncController::class, 'getUserGallery'])->middleware('cors');
