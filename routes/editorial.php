<?php
use App\Http\Controllers\{EditorialController as Cms,BriefController};
use App\Http\Controllers\Admin\EnsureActive;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth','auth.session',EnsureActive::class])->group(function(){
    Route::get('briefs/{brief}',[BriefController::class,'show'])->whereNumber('brief');
    Route::get('attachments/{attachment}',[BriefController::class,'download'])->whereNumber('attachment');
    Route::middleware('can:cms')->group(function(){
        Route::get('content',[Cms::class,'index'])->name('cms.index');
        Route::get('content/new',[Cms::class,'form']);
        Route::get('content/{entry}/edit',[Cms::class,'form']);
        Route::put('content/{entry}',[Cms::class,'save']);
        Route::post('content',[Cms::class,'save']);
        Route::delete('content/{entry}',[Cms::class,'remove']);
        Route::get('media',[Cms::class,'library']);
        Route::post('media',[Cms::class,'upload']);
        Route::delete('media/{media}',[Cms::class,'deleteMedia']);
        Route::put('contact',[Cms::class,'settings'])->middleware('can:owner');
    });
});
