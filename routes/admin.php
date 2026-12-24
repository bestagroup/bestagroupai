<?php

use App\Http\Controllers\Admin\{AuthController, DirectoryController, EnsureActive, InsightsController, ProjectsController, SalesController, UserController};
use Illuminate\Support\Facades\Route;

Route::get('/admin/login',[AuthController::class,'form'])->name('login');
Route::post('/admin/login',[AuthController::class,'login'])->middleware('throttle:panel-auth')->name('admin.login');

Route::prefix('admin')->name('admin.')->middleware(['auth','auth.session',EnsureActive::class])->group(function () {
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/',[InsightsController::class,'dashboard'])->name('dashboard');
    Route::middleware('can:owner')->group(function () {
        Route::get('/users',[UserController::class,'index'])->name('users');
        Route::get('/users/{user}',[UserController::class,'edit'])->name('users.edit');
        Route::post('/users',[UserController::class,'save'])->name('users.store');
        Route::put('/users/{user}',[UserController::class,'save'])->name('users.update');
        Route::get('/audit',[UserController::class,'audit'])->name('audit');
        Route::post('/organizations',[DirectoryController::class,'saveOrganization'])->name('organizations.store');
        Route::put('/organizations/{organization}',[DirectoryController::class,'saveOrganization'])->name('organizations.update');
        Route::post('/customers',[DirectoryController::class,'saveCustomer'])->name('customers.store');
        Route::put('/customers/{customer}',[DirectoryController::class,'saveCustomer'])->name('customers.update');
        Route::post('/opportunities',[SalesController::class,'create'])->name('opportunities.store');
        Route::post('/projects',[ProjectsController::class,'create'])->name('projects.store');
    });
    Route::middleware('can:crm')->group(function () {
        Route::get('/organizations',[DirectoryController::class,'index'])->name('organizations');
        Route::get('/organizations/{id}',[DirectoryController::class,'organization'])->whereNumber('id')->name('organizations.show');
        Route::get('/customers',[DirectoryController::class,'index'])->name('customers');
        Route::get('/customers/{id}',[DirectoryController::class,'customer'])->whereNumber('id')->name('customers.show');
        Route::get('/calendar',[InsightsController::class,'calendar'])->name('calendar');
        Route::get('/reports',[InsightsController::class,'dashboard'])->name('reports');
        Route::get('/reports/{report}.csv',[InsightsController::class,'export'])->name('export');
    });
    Route::middleware('can:sales')->group(function () {
        Route::get('/briefs',[SalesController::class,'index'])->name('briefs');
        Route::get('/opportunities',[SalesController::class,'index'])->name('opportunities');
        Route::get('/opportunities/{opportunity}',[SalesController::class,'show'])->name('opportunities.show');
        Route::put('/opportunities/{opportunity}',[SalesController::class,'update'])->name('opportunities.update');
        Route::post('/opportunities/{opportunity}/activities',[SalesController::class,'activity'])->name('opportunities.activity');
        Route::post('/opportunities/{opportunity}/convert',[ProjectsController::class,'convert'])->name('opportunities.convert');
    });
    Route::middleware('can:projects')->group(function () {
        Route::get('/projects',[ProjectsController::class,'index'])->name('projects');
        Route::get('/projects/{project}',[ProjectsController::class,'show'])->name('projects.show');
        Route::put('/projects/{project}',[ProjectsController::class,'update'])->name('projects.update');
        Route::post('/projects/{project}/tasks',[ProjectsController::class,'addTask'])->name('projects.addTask');
        Route::post('/projects/{project}/artifacts',[ProjectsController::class,'addArtifact'])->name('projects.artifacts');
        Route::get('/projects/{project}/artifacts/{id}',[ProjectsController::class,'download'])->whereNumber('id')->name('projects.download');
        Route::get('/tasks',[ProjectsController::class,'tasks'])->name('tasks');
        Route::patch('/tasks/{task}',[ProjectsController::class,'updateTask'])->name('tasks.update');
    });
});
