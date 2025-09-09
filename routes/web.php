<?php

use App\Models\Tweet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/api/tweets", function (){
    sleep(2);
    return Tweet::latest()->with("user:id,name,username,avatar")->paginate(10);
});