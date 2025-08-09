<?php

use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });
// ,'verify' => true
Auth::routes(['register'=> false,'verify' => true]);
Route::group(['middleware' => ['cvariable']], function(){
Route::get('/', [App\Http\Controllers\FrontController::class, 'index'])->name('home');
Route::get('/recentpost', [App\Http\Controllers\FrontController::class, 'rpost'])->name('recentpost');
Route::get('/contact', [App\Http\Controllers\FrontController::class, 'contact'])->name('contact');
Route::get('/recentposts/{id}/{slug}', [App\Http\Controllers\FrontController::class, 'singlerpost'])->name('rpost');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/user/logout', [App\Http\Controllers\Auth\LoginController::class, 'userLogout'])->name('user.logout');
});
//Routes for user   ,'verified'
Route::group(['middleware' => ['auth','verified','cvariable']], function(){
    Route::get('/posts',[App\Http\Controllers\user\PostController::class, 'post']);
    Route::get('/posts/create',[App\Http\Controllers\user\PostController::class, 'create']);
    Route::post('/posts/store',[App\Http\Controllers\user\PostController::class, 'store'])->name('post.store');
    // Route::get('/results',[App\Http\Controllers\user\ResultController::class, 'result']);
    Route::get('/friends',[App\Http\Controllers\user\FriendController::class, 'friend']);
    Route::get('/class_elections',[App\Http\Controllers\user\ElectionController::class, 'celection'])->name('classelection');
    Route::post('/vote_class',[App\Http\Controllers\user\ElectionController::class, 'vote'])->name('vote_class');
    Route::get('/user/{id}/{name}',[App\Http\Controllers\user\FriendController::class,'user'])->name('user');
    // Route::get('/profile',[App\Http\Controllers\user\FriendController::class,'profile'])->name('user');
    Route::get('/useredit/{id}/edit',[App\Http\Controllers\user\FriendController::class,'useredit'])->middleware(['auth'])->name('useredit');
    Route::post('/useredit/{id}',[App\Http\Controllers\user\FriendController::class,'usereditsave'])->middleware(['auth'])->name('usereditsave');
    Route::get('/postedit/{uid}/{id}/edit',[App\Http\Controllers\user\FriendController::class,'postedit'])->middleware(['auth'])->name('postedit');
    Route::post('/postsave/{id}',[App\Http\Controllers\user\FriendController::class,'posteditsave'])->middleware(['auth'])->name('post.save');
    //read Notification
    Route::get('/readnotification/{id}', [App\Http\Controllers\FrontController::class, 'readnotification'])->name('notification.read');
    //Like
    Route::get('/like/{id}',[App\Http\Controllers\FrontController::class, 'like'])->name('like');
    Route::POST('/comment/{id}',[App\Http\Controllers\FrontController::class, 'comment'])->name('comment');
    //monitor controlling mechanism
    Route::get('/monitorcontrol/{id}',[App\Http\Controllers\FrontController::class, 'monitorcontroll'])->name('mcontrol');
    Route::get('/monitorcontrolledit/{userid}/{monid}',[App\Http\Controllers\FrontController::class, 'monitorcontrolledit'])->name('mcontroll.edit');
    Route::post('/monitorcontrollsubmit/{userid}/{monid}',[App\Http\Controllers\FrontController::class, 'monitorcontrollsubmit'])->name('mcontroll.submit');
    //post delete mcontroll.submit
    Route::delete('/postdelete/{id}',[App\Http\Controllers\user\FriendController::class,'postdelete'])->middleware(['auth'])->name('postdelete');
    Route::get('/changepassword', [App\Http\Controllers\FrontController::class, 'cpassword'])->name('changepassword');
    Route::post('/changepassword', [App\Http\Controllers\FrontController::class, 'cpasswordchange'])->name('changepassword');
    
});
//routes for admin
Route::group(['prefix' => 'admin'], function() {
    Route::group(['middleware' => 'admin.guest'], function(){
        // Route::view('/login','admin.login')->name('admin.login');
        Route::get('/login',[App\Http\Controllers\admin\AdminController::class, 'std_log'])->name('admin.login');
        Route::post('/login',[App\Http\Controllers\admin\AdminController::class, 'authenticate'])->name('admin.auth');
    });
    
    Route::group(['middleware' => 'admin.auth'], function(){
        Route::resource('/class_election',App\Http\Controllers\admin\ClassElectionController::class);
        Route::resource('/recentpost',App\Http\Controllers\admin\RecentPostController::class);
        Route::resource('/slider',App\Http\Controllers\admin\SliderController::class);
        Route::resource('/students',App\Http\Controllers\admin\StudentController::class);
        Route::resource('/result',App\Http\Controllers\admin\ResultController::class);
        Route::resource('/user',App\Http\Controllers\admin\UserController::class);
        //for user password
        Route::get('/adminchangepass', [App\Http\Controllers\admin\UserController::class, 'cpassword'])->name('adm.cpass');
        Route::post('/adminchangepass', [App\Http\Controllers\admin\UserController::class, 'changepassword'])->name('adm.changepassword');
        //testing for ckeditor and its working
        Route::post('ckeditor/upload', [App\Http\Controllers\admin\AdminController::class, 'upload'])->name('ckeditor.upload');
        Route::get('/classelectionsetting', [App\Http\Controllers\admin\CESettingController::class, 'setting']);
        Route::get('/classelectionsetting/{class}', [App\Http\Controllers\admin\CESettingController::class, 'settingpost']);
        Route::get('/showelectionresult/{class}', [App\Http\Controllers\admin\CESettingController::class, 'showresult']);
        Route::post('/endclasselection/{class}', [App\Http\Controllers\admin\CESettingController::class, 'endelection'])->name('endelection');

        Route::get('/student/changepassword/{id}',[App\Http\Controllers\admin\StudentController::class, 'changepassword'])->name('student.changepassword');
        Route::post('/student/changepassword',[App\Http\Controllers\admin\StudentController::class, 'changepasswordpost'])->name('student.changepasswordp');
        Route::get('/dashboard',[App\Http\Controllers\admin\DashboardController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/logout', [App\Http\Controllers\admin\AdminController::class, 'logout'])->name('admin.logout');
        Route::get('resultimport', [App\Http\Controllers\admin\ResultControllerExcel::class, 'importExportView'])->name('import');
        Route::get('export', [App\Http\Controllers\admin\ResultControllerExcel::class, 'export'])->name('export');
        Route::post('import', [App\Http\Controllers\admin\ResultControllerExcel::class, 'import'])->name('imports');
    });
});