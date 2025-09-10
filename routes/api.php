<?php 
use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tweets', function () {
    sleep(2);
    return Tweet::latest()->with('user:id,name,username,avatar')->paginate(10);
});

Route::post('/newtweet', function (Request $request) {
    sleep(2);
    $request->validate([
        "body" => ["required"]
    ]);

    return Tweet::create([
        "user_id" => 3,
        "body" => $request->body,
    ]);
});
