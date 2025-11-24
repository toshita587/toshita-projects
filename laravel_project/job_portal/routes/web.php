<?php

use App\Http\Controllers\accountcontroller;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\JobApplicationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeminiController;

use Symfony\Component\HttpFoundation\AcceptHeader;

//Route::get('/', function () {
  //  return view('welcome');
//});
route::get('/',[homecontroller::class,'index'])->name('home');
route::get('/jobs',[JobsController::class,'index'])->name('jobs');
Route::get('/jobs/detail/{id}', [JobsController::class, 'detail'])->name('jobDetail');
Route::post('/apply-job', [JobsController::class, 'applyJob'])->name('applyJob');
Route::post('/save-job', [JobsController::class, 'saveJob'])->name('saveJob');


Route::group(['prefix' => 'admin','middleware' => 'checkRole'],function()
{
	Route::get('/dashboard',[DashboardController::class,'index'])->name('admin.dashboard');
	Route::get('/users',[UserController::class,'index'])->name('admin.users');
	Route::get('/users/{id}',[UserController::class,'edit'])->name('admin.users.edit');
	Route::put('/users/{id}',[UserController::class,'update'])->name('admin.users.update');
	Route::delete('/users',[UserController::class,'destroy'])->name('admin.users.destroy');
	Route::get('/jobs',[JobController::class,'index'])->name('admin.jobs');
	Route::get('/jobs/edit/{id}',[JobController::class,'edit'])->name('admin.jobs.edit');
	Route::put('/jobs/{id}',[JobController::class,'update'])->name('admin.jobs.update');
  Route::delete('/jobs',[JobController::class,'destroy'])->name('admin.jobs.destroy');
	Route::get('/job-applications',[JobApplicationController::class,'index'])->name('admin.JobApplications');
  Route::delete('/job-applications',[JobApplicationController::class,'destroy'])->name('admin.JobApplications.destroy');

});


route::group(['prefix'=>'account'],function(){
//guest routes
Route::group(['middleware' => 'guest'], function () {
  route::get('/register',[accountcontroller::class,'registration'])->name('account.registration');
route::post('/process-register',[accountcontroller::class,'processRegistration'])->name('account.processRegistration');
route::get('/login',[accountcontroller::class,'login'])->name('account.login');
route::post('/authenticate',[accountcontroller::class,'authenticate'])->name('account.authenticate');

});

//authenticated routes
Route::group(['middleware' => 'auth'], function () {
  route::get('/profile',[accountcontroller::class,'profile'])->name('account.profile');
  route::put('/update-profile',[accountcontroller::class,'updateprofile'])->name('account.updateprofile');
  route::get('/logout',[accountcontroller::class,'logout'])->name('account.logout');
  Route::post('/account/update-profile-pic', [accountcontroller::class, 'updateprofilepic'])->name('account.updateprofilepic');
  route::get('/create-job',[accountcontroller::class,'createjob'])->name('account.createjob');
  route::post('/save-job',[accountcontroller::class,'saveJob'])->name('account.saveJob');
  route::match(['get', 'post'],'/my-jobs',[accountcontroller::class,'myjobs'])->name('account.myjobs');
  route::get('/my-jobs/edit/{jobId}',[accountcontroller::class,'editJob'])->name('account.editJob');
  route::post('/update-job/{jobId}',[accountcontroller::class,'updateJob'])->name('account.updateJob');
  Route::post('/delete-job', [accountcontroller::class, 'deleteJob'])->name('account.deleteJob');
  Route::get('/my-job-applications', [accountcontroller::class, 'myJobApplications'])->name('account.myJobApplications');
  Route::post('/remove-job-application', [accountcontroller::class, 'removeJobs'])->name('account.removeJobs');
  Route::get('/saved-jobs', [accountcontroller::class, 'savedJobs'])->name('account.savedJobs');
  Route::post('/remove-saved-job', [accountcontroller::class, 'removeSavedJob'])->name('account.removeSavedJob');
  Route::post('/update-password', [accountcontroller::class, 'updatePassword'])->name('account.updatePassword');
  Route::post('/analyze-resume', [GeminiController::class, 'analyzeResume'])->name('account.analyzeResume');
  Route::get('/resumeai',  [GeminiController::class, 'resumeai'])->name('account.analyzeResumePages');



});

});