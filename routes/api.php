<?php

use App\Http\Controllers\api\MenuController;
use App\Http\Controllers\api\CurrentLessonController;
use App\Http\Controllers\api\ActivityAnswerController;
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
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
 */

 /* Route::group(['middleware' => ['ApiAdmin']], function(){
    
 }); */

 Route::get('/menu/data/{enlist}', [MenuController::class, 'data'])->middleware('auth:web');
     Route::get('/menu/client/progress/{enlist}', [MenuController::class, 'getClientProgress'])->middleware('auth:web');
     Route::get('/get/lesson/{enlist}/{enlist_lesson_id?}', [CurrentLessonController::class, 'data'])->middleware('auth');
     Route::get('/get/previous/lesson/{enlist}/{position}', [CurrentLessonController::class, 'previousLesson'])->middleware('auth');
     Route::get('/get/last/lesson/{enlist}', [CurrentLessonController::class, 'lastLesson'])->middleware('auth');
     Route::get('/load/lesson/{enlistLesson}', [CurrentLessonController::class, 'getLesson'])->middleware('auth');
     Route::get('/lesson/get/response/test/{enlistLesson}', [CurrentLessonController::class, 'getResponseTest'])->middleware('auth');
     Route::get('/lesson/get/response/multiple/{enlistLesson}', [CurrentLessonController::class, 'getResponseMultiple'])->middleware('auth');
     Route::get('/lesson/get/course/{enlist}', [CurrentLessonController::class, 'getCourse'])->middleware('auth');
     Route::get('/lesson/get/observation/{enlistLesson}', [CurrentLessonController::class, 'getObservation'])->middleware('auth');
     //activityAnswer
     Route::post('/activity/answer/approved/lesson/{enlistLesson}', [ActivityAnswerController::class, 'approvedlesson'])->middleware('auth');
     Route::post('/activity/answer/{enlistLesson}', [ActivityAnswerController::class, 'store'])->middleware('auth');
     Route::post('/activity/answer/save/test/{enlistLesson}', [ActivityAnswerController::class, 'saveTest'])->middleware('auth');
     Route::post('/activity/answer/save/multiple/{enlistLesson}', [ActivityAnswerController::class, 'saveMultiple'])->middleware('auth');
     Route::post('/activity/answer/save/file/{enlistLesson}', [ActivityAnswerController::class, 'saveFile'])->middleware('auth');
     Route::post('/activity/answer/final/survey/{enlistLesson}', [ActivityAnswerController::class, 'saveFinalSurvey'])->middleware('auth');
     /* Route::get('/course/content/{enlist}', [CourseContentController::class, 'index']); */

     /* certificate */
     Route::get('/get/certificate/{enlist}', [CertificateController::class, 'getCertificate'])->middleware('auth:web');

