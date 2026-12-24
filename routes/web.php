<?php
use App\Http\Controllers\{StudioController as Studio,BriefController as Brief};
use Illuminate\Support\Facades\Route;
require __DIR__.'/admin.php';
require __DIR__.'/editorial.php';
Route::get('/',[Studio::class,'home'])->name('home');
Route::get('/sitemap.xml',[Studio::class,'sitemap']);
Route::get('/robots.txt',[Studio::class,'robots']);
Route::get('/{form}',[Brief::class,'form'])->whereIn('form',['contact','consultation','start-a-project']);
Route::post('/requests',[Brief::class,'store'])->middleware('throttle:10,1');
Route::get('/receipt',[Brief::class,'receipt']);
Route::get('/{path}',[Studio::class,'catalog'])->whereIn('path',['articles','portfolio','services','news','faq']);
Route::get('/{pageName}',[Studio::class,'page'])->whereIn('pageName',['about','team','terms','privacy','process']);
Route::get('/{path}/{slug}',[Studio::class,'detail'])->whereIn('path',array_values(App\Models\Content::PATHS))->where('slug','[a-z0-9-]+');
