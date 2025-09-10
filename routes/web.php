<?php

use App\Models\Tweet;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get("/api/tweets", function (){
//     sleep(2);
//     return Tweet::latest()->with("user:id,name,username,avatar")->paginate(10);
// });

// Route::post("/api/newtweet", function (HttpRequest $request){
//     return $request;
// });