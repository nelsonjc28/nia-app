<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\CategoryCoursesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Student\DashboardController as DashboardStudentController;
use App\Http\Controllers\Student\ProfileController as ProfileStudentController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\PhotographerController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\GenderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\SubcategoryCoursesController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\CoursePositionController;
use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\CertificateController as CertificateAdminController;
use App\Http\Controllers\Admin\EnlistController as EnlistAdminController;
use App\Http\Controllers\Admin\ActivityTypeController;
use App\Http\Controllers\Admin\SelectMultipleController;
use App\Http\Controllers\Admin\FinalSurveyController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\StudentViewController;
use App\Http\Controllers\CourseDetailController;
use App\Http\Controllers\Student\EnlistController;
use App\Http\Controllers\Student\EnlistResourceController;
use App\Http\Controllers\Student\CourseContentController;
use App\Http\Controllers\Student\ResourceContentController;
use App\Http\Controllers\Student\ResourceController as ResourceFrontController;
use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\api\CertificateController;
use App\Http\Controllers\GenerateDataController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Student\imageFrontController;
use App\Http\Controllers\Student\MyImageController;
use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Student\ShoppingcartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\StorageFileController;
use App\Models\Group;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);

// Sirve archivos desde Storage (B2/S3) sin hacer el bucket público
Route::get('/storage/file/{path}', StorageFileController::class)->where('path', '.*')->name('storage.file');

// Authentication Routes (replacing Auth::routes())
// Guest routes (users NOT logged in)
Route::middleware('guest')->group(function () {
    Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    
    // Registration Routes
    Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
    
    // Password Reset Routes
    Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

// Auth routes (users logged in)
Route::middleware('auth')->group(function () {
    Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    
    // Email Verification Routes
    Route::get('email/verify', [App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');
    
    // Password Confirmation Routes
    Route::get('password/confirm', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
    Route::post('password/confirm', [App\Http\Controllers\Auth\ConfirmPasswordController::class, 'confirm']);
});

//home
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/change/status/activity/answer', [HomeController::class, 'changeStatusActivityAnswers'])->name('changeStatusActivityAnswers');


Route::group(['middleware' => ['AdminsOnly']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    //instructor
    Route::get('/instructor', [InstructorController::class, 'index'])->name('instructor');
    Route::get('/instructor/data/{query?}', [InstructorController::class, 'data'])->name('instructor.data');
    Route::post('/instructor/store', [InstructorController::class, 'store'])->name('instructor.store');
    Route::get('/instructor/show/{user}', [InstructorController::class, 'show'])->name('instructor.show');
    Route::post('/instructor/update/{user}', [InstructorController::class, 'update'])->name('instructor.update');
    Route::DELETE('/instructor/destroy/{user}', [InstructorController::class, 'delete'])->name('instructor.delete');

    //photographer
    Route::get('/photographer', [PhotographerController::class, 'index'])->name('photographer');
    Route::get('/photographer/data/{query?}', [PhotographerController::class, 'data'])->name('photographer.data');
    Route::post('/photographer/store', [PhotographerController::class, 'store'])->name('photographer.store');
    Route::get('/photographer/show/{user}', [PhotographerController::class, 'show'])->name('photographer.show');
    Route::post('/photographer/update/{user}', [PhotographerController::class, 'update'])->name('photographer.update');
    Route::DELETE('/photographer/destroy/{user}', [PhotographerController::class, 'delete'])->name('photographer.delete');


    //student
    Route::get('/student', [StudentController::class, 'index'])->name('student');
    Route::get('/student/data/{category_id?}/{subcategory_id?}', [StudentController::class, 'data'])->name('student.data');
    Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
    Route::get('/student/show/{user}', [StudentController::class, 'show'])->name('student.show');
    Route::post('/student/update/{user}', [StudentController::class, 'update'])->name('student.update');
    Route::DELETE('/student/destroy/{user}', [StudentController::class, 'delete'])->name('student.delete');



    //category
    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/category/data/{query?}', [CategoryController::class, 'data'])->name('category.data');
    Route::get('/category/get/categories', [CategoryController::class, 'getCategories'])->name('category.getCategories');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/show/{category}', [CategoryController::class, 'show'])->name('category.show');
    Route::post('/category/update/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::DELETE('/category/destroy/{category}', [CategoryController::class, 'delete'])->name('category.delete');
    Route::get('/subcategory-courses/{id}', [CategoryController::class, 'subcategoryCourses'])->name('category.courses');
    Route::post('/category-courses/{id}', [CategoryController::class, 'savePositionCourses'])->name('save.position');

    //subcategory
    Route::get('/subcategory', [SubcategoryController::class, 'index'])->name('subcategory');
    Route::get('/subcategory/data/{query?}', [SubcategoryController::class, 'data'])->name('subcategory.data');
    Route::post('/subcategory/store', [SubcategoryController::class, 'store'])->name('subcategory.store');
    Route::get('/subcategory/show/{subcategory}', [SubcategoryController::class, 'show'])->name('subcategory.show');
    Route::post('/subcategory/update/{subcategory}', [SubcategoryController::class, 'update'])->name('subcategory.update');
    Route::DELETE('/subcategory/destroy/{subcategory}', [SubcategoryController::class, 'delete'])->name('subcategory.delete');


    //language
    Route::get('/language', [LanguageController::class, 'index'])->name('language');
    Route::get('/language/data/{query?}', [LanguageController::class, 'data'])->name('language.data');
    Route::post('/language/store', [LanguageController::class, 'store'])->name('language.store');
    Route::get('/language/show/{language}', [LanguageController::class, 'show'])->name('language.show');
    Route::post('/language/update/{language}', [LanguageController::class, 'update'])->name('language.update');
    Route::DELETE('/language/destroy/{language}', [LanguageController::class, 'delete'])->name('language.delete');


    //course
    Route::get('/course/create', [CourseController::class, 'create'])->name('course.create');
    Route::get('/course/{instructor?}', [CourseController::class, 'index'])->name('course');
    Route::post('/course/store', [CourseController::class, 'store'])->name('course.store');
    Route::get('/course/edit/{course}', [CourseController::class, 'edit'])->name('course.edit');
    Route::get('/courses/all', [CourseController::class, 'coursesAll'])->name('course.all');
    Route::get('/course/show/{course}', [CourseController::class, 'show'])->name('course.show');
    Route::post('/course/update/{course}', [CourseController::class, 'update'])->name('course.update');
    Route::get('/course/copy/{course}', [CourseController::class, 'copy'])->name('course.copy');
    Route::DELETE('/course/destroy/{course}', [CourseController::class, 'delete'])->name('course.delete');
    Route::get('/suscritos/{id}', [CourseController::class, 'suscritos'])->name('suscritos');
    Route::get('/change-course-status/{id}', [CourseController::class, 'changeStatus'])->name('change.status');

    //chapter
    Route::get('/chapter/get/chapters/{course_id}', [ChapterController::class, 'getChapters'])->name('chapter.getChaters');
    Route::get('/chapter/data/{course_id}/{query?}', [ChapterController::class, 'data'])->name('chapter.data');
    Route::post('/chapter/store', [ChapterController::class, 'store'])->name('chapter.store');
    Route::get('/chapter/edit/{chapter}', [ChapterController::class, 'edit'])->name('chapter.edit');
    Route::get('/chapter/show/{chapter}', [ChapterController::class, 'show'])->name('chapter.show');
    Route::post('/chapter/update/{chapter}', [ChapterController::class, 'update'])->name('chapter.update');
    Route::DELETE('/chapter/destroy/{chapter}', [ChapterController::class, 'delete'])->name('chapter.delete');


    //lesson
    Route::get('/lesson/data/{course_id}/{query?}', [LessonController::class, 'data'])->name('lesson.data');
    Route::post('/lesson/store', [LessonController::class, 'store'])->name('lesson.store');
    Route::post('/lesson/response/store', [LessonController::class, 'storeResponse'])->name('lesson.storeResponse');
    Route::get('/lesson/edit/{lesson}', [LessonController::class, 'edit'])->name('lesson.edit');
    Route::get('/lesson/show/{lesson}', [LessonController::class, 'show'])->name('lesson.show');
    Route::get('/lesson/last/lesson/{course}', [LessonController::class, 'lastLesson'])->name('lesson.last');
    Route::get('/lesson/response/show/{response}', [LessonController::class, 'showResponse'])->name('lesson.showResponse');
    Route::post('/lesson/final/class/{course}', [LessonController::class, 'finalClass'])->name('lesson.finalClass');
    Route::post('/lesson/update/{lesson}', [LessonController::class, 'update'])->name('lesson.update');
    Route::post('/lesson/response/update/{response}', [LessonController::class, 'updateResponse'])->name('lesson.updateResponse');
    Route::DELETE('/lesson/destroy/{lesson}', [LessonController::class, 'delete'])->name('lesson.delete');
    Route::DELETE('/lesson/response/destroy/{response}', [LessonController::class, 'deleteResponse'])->name('lesson.deleteResponse');
    Route::get('/lesson/reindex/{course}', [LessonController::class, 'reindexLessons'])->name('lesson.reindex');
    Route::get('/multiple-lessons', [LessonController::class, 'multipleLessons'])->name('multiple.lessons');
    Route::get('/multiple-lesson/{id}', [LessonController::class, 'editMultipleLesson'])->name('editmultiple.lesson');
    Route::post('/update/multiple-lesson/{id}', [LessonController::class, 'updateMultiple'])->name('updatemultiple.lesson');

    //chapter
    Route::get('/activity/type/get/types', [ActivityTypeController::class, 'getTypes'])->name('chapter.getTypes');


    //selectMultiple
    Route::get('/select/multiple/{lesson}', [SelectMultipleController::class, 'index'])->name('select_multiple');
    Route::get('/select/multiple/data/{query?}', [SelectMultipleController::class, 'data'])->name('select_multiple.data');
    Route::post('/select/multiple/store', [SelectMultipleController::class, 'store'])->name('select_multiple.store');
    Route::get('/select/multiple/edit/{lesson}', [SelectMultipleController::class, 'edit'])->name('select_multiple.edit');
    Route::get('/select/multiple/show/{lesson}', [SelectMultipleController::class, 'show'])->name('select_multiple.show');
    Route::post('/select/multiple/update/{lesson}', [SelectMultipleController::class, 'update'])->name('select_multiple.update');
    Route::DELETE('/select/multiple/destroy/{lesson}', [SelectMultipleController::class, 'delete'])->name('select_multiple.delete');


    //EnlistAdmin
    Route::get('/enlists/data/{query?}', [EnlistAdminController::class, 'data'])->name('enlist.data');
    Route::get('/enlists/{id}', [EnlistAdminController::class, 'index'])->name('enlist');
    Route::DELETE('/enlists/destroy/{id}', [EnlistAdminController::class, 'delete'])->name('enlist.delete');
    Route::get('/enlists/show/{id}', [EnlistAdminController::class, 'show'])->name('enlist.show');
    Route::post('/enlists/approve-last-lesson/{id}', [EnlistAdminController::class, 'approveLastLesson'])->name('enlist.approveLastLesson');
    Route::DELETE('/enlists-lesson/destroy/{id}', [EnlistAdminController::class, 'deleteLesson'])->name('enlist_lesson.delete');
    Route::get('/enlists-lesson/evaluar/{id}', [EnlistAdminController::class, 'evaluarEnlistLesson'])->name('enlist_lesson.evaluar');
    Route::post('/save/evaluar/{id}', [EnlistAdminController::class, 'saveEvaluar'])->name('save.evaluar');
    Route::get('/enlist/download/activity/file/{id}', [EnlistAdminController::class, 'downloadActivityFile'])->name('download.activityfile');
    Route::get('/enlist/download/activity/file/{id}/direct', [EnlistAdminController::class, 'downloadActivityFileDirect'])->name('download.activityfile.direct');

    //resourse
    Route::get('/resource', [ResourceController::class, 'index'])->name('resource');
    Route::get('/resource/data/{query?}', [ResourceController::class, 'data'])->name('resource.data');
    Route::get('/resource/create', [ResourceController::class, 'create'])->name('resource.create');
    Route::post('/resource/store', [ResourceController::class, 'store'])->name('resource.store');
    Route::get('/resource/edit/{course}', [ResourceController::class, 'edit'])->name('resource.edit');
    Route::get('/resource/show/{resource}', [ResourceController::class, 'show'])->name('resource.show');
    Route::get('/resource/users/all', [ResourceController::class, 'usersAll'])->name('resource.usersAll');
    Route::get('/resource/courses/all', [ResourceController::class, 'coursesAll'])->name('resource.coursesAll');
    Route::post('/resource/update/{resource}', [ResourceController::class, 'update'])->name('resource.update');
    Route::get('/resourse/show/qr/{resource}', [ResourceController::class, 'showQr'])->name('resource.showQr');
    Route::DELETE('/resource/destroy/{resource}', [ResourceController::class, 'delete'])->name('resource.delete');

    //finalsurvey
    Route::get('finalSurvey/data/{course_id?}', [FinalSurveyController::class, 'data'])->name('finalSurvey.data');
    Route::post('finalSurvey/generateExcel', [FinalSurveyController::class, 'generateExcel'])->name('finalSurvey.generateExcel');
    Route::post('finalSurvey/generate/multiple/choice/Excel', [FinalSurveyController::class, 'generateMultipleChoiceExcel'])->name('finalSurvey.generateMultipleChoiceExcel');

    Route::get('finalSurvey', [FinalSurveyController::class, 'index'])->name('finalSurvey.index')->middleware('auth');
    Route::get('finalSurvey/create/{enlist}', [FinalSurveyController::class, 'create'])->name('finalSurvey.create')->middleware('auth');
    Route::post('finalSurvey/store/{enlist}', [FinalSurveyController::class, 'store'])->name('finalSurvey.store')->middleware('auth');
    Route::get('finalSurvey/show/{enlist}', [FinalSurveyController::class, 'show'])->name('finalSurvey.show')->middleware('auth');
});
//dashboard
Route::get('/dashboard/student/{certificates?}', [DashboardStudentController::class, 'index'])->name('dashboard.student');

//ProfileStudent
Route::get('/edit-student-profile/{id}', [ProfileStudentController::class, 'edit'])->name('student.profile');
Route::post('/update-student-profile/{id}', [ProfileStudentController::class, 'update'])->name('student.profileupdate');

//state
Route::get('/state', [StateController::class, 'getStates'])->name('getState');

//state
Route::get('/gender', [GenderController::class, 'getGenders'])->name('getGender');




//payments
Route::get('/payment', [AdminPaymentController::class, 'index'])->name('payment');
Route::get('/payment/data/{query?}', [AdminPaymentController::class, 'data'])->name('payment.data');
Route::get('/payment/show/{category}', [AdminPaymentController::class, 'show'])->name('payment.show');


//categoryCourses
Route::get('/category/courses/{category}/{subcategory}', [CategoryCoursesController::class, 'index'])->name('categoryCourses');
Route::post('/category/unlock/{subcategory}', [CategoryCoursesController::class, 'unlock'])->name('categoryCourses.unlock');
Route::get('/category/unlocked/{category}', [CategoryCoursesController::class, 'unlocked'])->name('categoryCourses.unlocked');



//subcategoryCourses
Route::get('/subcategory/courses/{subcategory}', [SubcategoryCoursesController::class, 'index'])->name('subcategoryCourses');



//groups
Route::middleware('AdminsOnly')->group(function () {
    Route::get('/group', [GroupController::class, 'index'])->name('group');
    Route::get('/group/data/{parent_group_id?}', [GroupController::class, 'data'])->name('group.data');
    Route::get('/group/breadcrumb/{group}', [GroupController::class, 'breadcrumb'])->name('group.breadcrumb');
    Route::post('/group/store', [GroupController::class, 'store'])->name('group.store');
    Route::get('/group/show/{group}', [GroupController::class, 'show'])->name('group.show');
    Route::get('/group/content/{group}', [GroupController::class, 'content'])->name('group.content');
    Route::post('/group/update/{group}', [GroupController::class, 'update'])->name('group.update');
    Route::DELETE('/group/destroy/{group}', [GroupController::class, 'delete'])->name('group.delete');
});

//package
Route::middleware('AdminsOnly')->group(function () {
    Route::get('/package', [PackageController::class, 'index'])->name('package');
    Route::get('/package/data/{query?}', [PackageController::class, 'data'])->name('package.data');
    Route::get('/package/create', [PackageController::class, 'create'])->name('package.create');
    Route::post('/package/store', [PackageController::class, 'store'])->name('package.store');
    Route::get('/package/show/{package}', [PackageController::class, 'show'])->name('package.show');
    Route::post('/package/update/{package}', [PackageController::class, 'update'])->name('package.update');
    Route::DELETE('/package/destroy/{package}', [PackageController::class, 'delete'])->name('package.delete');
});



//course detail
Route::get('/course/detail/{course}', [CourseDetailController::class, 'index'])->name('coursedetail');
Route::match(['get', 'post'], '/course/detail/search/{course}', [CourseDetailController::class, 'detailSearch'])->name('coursedetailSearch');

//coursePosition
Route::get('/position/course', [CoursePositionController::class, 'index'])->name('coursePosition');
Route::get('/position/course/data/{search}', [CoursePositionController::class, 'data'])->name('coursePosition.data');
Route::post('/course/position/store', [CoursePositionController::class, 'store'])->name('coursePosition.store');


//Enlist
Route::post('/course/enlist/{course?}', [EnlistController::class, 'store'])->name('enlist.store');
Route::get('/course/enlist/qr/{course?}', [EnlistController::class, 'storeQr'])->name('enlist.storeQr');
Route::post('/resource/enlist/{course?}', [EnlistResourceController::class, 'store'])->name('enlistResource.store');


//CertificateAdmin
Route::get('/certificates', [CertificateAdminController::class, 'index'])->name('certificate.index');
Route::DELETE('/certificates/destroy/{id}', [CertificateAdminController::class, 'destroy'])->name('certificate.delete');
Route::get('/certificate/download/{enlist}/{user}', [CertificateAdminController::class, 'show'])->name('certificate.show');

//ProfileAdmin
Route::get('/edit-profile/{id}', [ProfileController::class, 'edit'])->name('edit.profile');
Route::post('/update-profile/{id}', [ProfileController::class, 'update'])->name('admin.profileupdate');

//courseContent
Route::get('/course/content/{enlist}/{enlist_lesson_id?}', [CourseContentController::class, 'index'])->name('courseContent');

//studentView
Route::get('/student/view/content/{course}', [StudentViewController::class, 'index'])->name('studentViewContent');


//resourceContent
Route::get('/resource/content/{enlistResource}/{enlist_lesson_resource_id?}', [ResourceContentController::class, 'index'])->name('resourceContent');


//myCourses
Route::get('/my/courses', [CourseController::class, 'myCourses'])->name('myCourses');

//myRsources
Route::get('/my/resources', [ResourceFrontController::class, 'myResources'])->name('myResources');
Route::get('/my/resources/courses/{resource}', [ResourceFrontController::class, 'resourceCourses'])->name('resourceCourse');


//download
Route::get('/download/compressed/{file}', [DownloadFileController::class, 'compressed'])->name('download.compressed');
Route::get('/download/activity/file/{enlistLesson}', [App\Http\Controllers\DownloadActivityFileController::class, '__invoke'])->name('download.activity.file')->middleware('auth');
Route::get('/download/activity/file/{enlistLesson}/direct', [App\Http\Controllers\DownloadActivityFileController::class, 'direct'])->name('download.activity.file.direct')->middleware('auth');


//downloadCertificate
Route::get('/certificate/download/{enlist}', [CertificateController::class, 'pdfDownload'])->middleware('auth');

//notifications
Route::get('/notification/get', [NotificationController::class, 'getNotification'])->middleware('auth');
Route::get('/notification/mark/as/read/{activityNotification}', [NotificationController::class, 'markAsRead'])->middleware('auth');
Route::DELETE('/notification/destroy', [NotificationController::class, 'delete'])->middleware('auth');

//AdminNotificationController
Route::get('/notification', [AdminNotificationController::class, 'index'])->name('notification')->middleware('auth');
Route::get('/notification/data', [AdminNotificationController::class, 'data'])->name('notification.data')->middleware('auth');
Route::post('/notification/mark/ssrd', [AdminNotificationController::class, 'markAsRead'])->middleware('auth');
Route::delete('/notification/delete/many', [AdminNotificationController::class, 'deleteMany'])->middleware('auth');
/*



notification/mark/ssrd
 /notifications/getNotifications
 Route::get('/notification/mark/as/read/{activityNotification}', [AdminNotificationController::class, 'markAsRead'])->middleware('auth');
Route::DELETE('/notification/destroy', [AdminNotificationController::class, 'delete'])->middleware('auth');
 */

//imagegroup

Route::post('/img/group/store', [ImageController::class, 'store'])->name('img_group.store');
Route::get('/img/group/show/{groupImage}', [ImageController::class, 'show'])->name('img_group.show');
Route::post('/img/group/update/{groupImage}', [ImageController::class, 'update'])->name('img_group.update');
Route::DELETE('/img/group/destroy/{groupImage}', [ImageController::class, 'delete'])->name('img_group.delete');
Route::get('/img/group/files', [ImageController::class, 'files'])->name('img_group.files');
Route::get('/img/group/file/{image}', [ImageController::class, 'serveFile'])->name('img_group.serve')->middleware('auth');


//wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist')->middleware('auth');
Route::post('/wishlist/store', [WishlistController::class, 'store'])->name('wishlist.store')->middleware('auth');

//imageFront
Route::get('/image/front/data/{parent_group_id?}', [ImageFrontController::class, 'data'])->name('image_front.data')->middleware('auth');
Route::get('/image/front/breadcrumb/{group}', [ImageFrontController::class, 'breadcrumb'])->name('image_front.breadcrumb')->middleware('auth');
Route::get('/image/front/package/{package}', [ImageFrontController::class, 'indexPackage'])->name('image_front.package')->middleware('auth');
Route::post('/image/front/unlock/{group}', [ImageFrontController::class, 'unlock'])->name('image_front.unlock');
Route::get('/image/front/unlocked/{group}', [ImageFrontController::class, 'unlocked'])->name('image_front.unlocked');
Route::get('/image/front/{parent_group_id?}', [ImageFrontController::class, 'index'])->name('image_front')->middleware('auth');

//shoppingcart
Route::get('/shoppingcart', [ShoppingcartController::class, 'index'])->name('shoppingcart.index')->middleware('auth');
Route::get('/shoppingcart/packages', [ShoppingcartController::class, 'packages'])->name('shoppingcart.packages')->middleware('auth');
Route::get('/shoppingcart/total/cart', [ShoppingcartController::class, 'totalCart'])->name('shoppingcart.totalCart')->middleware('auth');
Route::post('/shoppingcart/store', [ShoppingcartController::class, 'store'])->name('shoppingcart.store')->middleware('auth');
Route::DELETE('/shoppingcart/destroy/{rowId}', [ShoppingcartController::class, 'delete'])->name('shoppingcart.delete');

//payment

Route::post('/payment/store', [PaymentController::class, 'store'])->name('payment.store')->middleware('auth');
Route::post('/payment/store/package', [PaymentController::class, 'storePackage'])->name('payment.storePackage')->middleware('auth');
Route::get('/payment/asignedPackge', [PaymentController::class, 'asignedPackge'])->name('payment.asignedPackge')->middleware('auth');
Route::get('/payment/check-and-assign-packages', [PaymentController::class, 'checkAndAssignPackages'])->name('payment.checkAndAssignPackages');

// Verificación y asignación de lecciones faltantes a estudiantes
Route::get('/assign-lessons-to-students', [App\Http\Controllers\Admin\LessonController::class, 'assignNewLessonToStudents'])->name('assign.lessons.to.students');


//myImage
Route::get('/my/image', [MyImageController::class, 'index'])->name('my_image')->middleware('auth');
Route::get('/my/image/package/content/{package}', [MyImageController::class, 'packageContent'])->name('my_image.packageContent')->middleware('auth');
Route::get('/my/image/download/{image}/direct', [MyImageController::class, 'downloadImageDirect'])->name('my_image.downloadImage.direct')->middleware('auth');
Route::get('/my/image/download/{image}', [MyImageController::class, 'downloadImage'])->name('my_image.downloadImage')->middleware('auth');

Route::get('/subcategory/get/{category_id}', [SubcategoryController::class, 'get'])->name('subcategory.get');


//Route::get('/g/d', [GenerateDataController::class, 'index'])->middleware('auth');

// Sincronización con NIA (otra aplicación)
Route::get('/nia/sync', [App\Http\Controllers\NiaSyncController::class, 'syncNiaExternalIds'])->name('nia.sync');
Route::post('/nia/login', [App\Http\Controllers\NiaSyncController::class, 'loginByNiaExternalId'])->name('nia.login');
Route::post('/nia/assign-id', [App\Http\Controllers\NiaSyncController::class, 'assignNiaExternalId'])->name('nia.assignId');
