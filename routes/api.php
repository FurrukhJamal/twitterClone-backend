<?php

use App\Models\Follow;
use App\Models\Tweet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

Route::get('/tweetsall', function () {
    // sleep(2);
    return Tweet::latest()
            ->with('user:id,name,username,avatar,profileInfo,location,created_at')
            ->paginate(10);

     /*returning the number of followers each user has to using the through method and subtrating 1 as 
    everyuser follows themselves too*/
    // return Tweet::latest()
    //         ->with('user:id,name,username,avatar,profileInfo,location,created_at', 
    //                 "user.follows",
    //                 "user.followers"
    //         )
    //         ->paginate(10)
    //         ->through(function($tweet){
    //             $tweet->user->followingsCount = $tweet->user->follows->count() - 1;
    //             $tweet->user->followersCount = $tweet->user->followers->count() - 1;
    //             return $tweet;
    //         });

});


Route::middleware("auth:sanctum")->get('/tweets', function () {
    $user = User::find(2);
    $followings = Auth::user()->follows->pluck("id");
    
    /*returning the number of followers each user has to using the through method and subtrating 1 as 
    everyuser follows themselves too*/
    // return Tweet::latest()
    //                 ->with('user:id,name,username,avatar,profileInfo,location,created_at', 
    //                         "user.follows",
    //                         "user.followers"
    //                 )
    //                 ->whereIn("user_id", $followings)
    //                 ->paginate(10)
    //                 ->through(function($tweet){
    //                     $tweet->user->followingsCount = $tweet->user->follows->count() - 1;
    //                     $tweet->user->followersCount = $tweet->user->followers->count() - 1;
    //                     return $tweet;
    //                 });

    return Tweet::latest()
                    ->with('user:id,name,username,avatar,profileInfo,location,created_at')
                    ->whereIn("user_id", $followings)
                    ->paginate(10);
});

Route::middleware('auth:sanctum')->post('/newtweet', function (Request $request) {
    // sleep(2);
    $request->validate([
        "body" => ["required"],
        // "user_id" => ["required"]
    ]);

    return Tweet::create([
        "user_id" => Auth::id(),
        "body" => $request->body,
    ]);
});

//get users tweets
Route::get("/users/{user}", function (User $user){
    return $user->tweets()->with("user")->latest()->paginate(5);
});


 
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required',
    ]);
 
    $user = User::where('email', $request->email)->first();
 
    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }
 
    $token = $user->createToken($request->device_name)->plainTextToken;

    return [
        "token" => $token , 
        "user" => $user->only("id", "name", "username", "email", "avatar")]; 
});

Route::post('/logout', function (Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json("logged out", 200); 
})->middleware('auth:sanctum');

Route::post("/register", function (Request $request){
    $request->validate([
        "name" => ["required"],
        "email" => ["required", "email", "unique:users"],
        "username" => ["required", "min:4", "unique:users"],
        "password" => ["required", "min:6", "confirmed"]
    ]);

    $user = User::create([
        "name" => $request->name,
        "email" => $request->email,
        "username" => $request->username,
        "password" => Hash::make($request->password),
        "avatar" => "https://www.gravatar.com/avatar/?d=mp"
    ]);

    //make the user follow himself so that their tweets appear on their homepage
    Follow::create(["user_id" => $user->id, "following_user_id" => $user->id]); 

    return response()->json($user, 201);
});

//for testing sanctum token route
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// follow unfollow routes
Route::middleware("auth:sanctum")->post("/follow/{user}", function (User $user){
    // return["hellol" => "world"];
    // Auth::user()->followUser($user);
    auth()->user()->followUser($user);
    return response()->json("followed", 201);
});

Route::middleware("auth:sanctum")->post("/unfollow/{user}", function (User $user){
    auth()->user()->unFollowUser($user);
    return response()->json("unfollowed", 201);
});

Route::middleware("auth:sanctum")->get("/isfollowing/{user}", function (User $user){
    // return $user;
    // return [
    //     "auth_id" => auth()->id(),
    //     "route_user_id" => $user->id,
    //     "db_check" => Follow::where([
    //         "user_id" => auth()->id(),
    //         "following_user_id" => $user->id
    //     ])->exists(),
    //     "whats rtuened" => auth()->user()->isFollowingUser($user)
    // ];
    return [
        "isFollowing" => auth()->user()->isFollowingUser($user),
        "followingCount" => $user->follows->count() - 1, //minus 1 cuz user follows himseilf too
        "followersCount" => $user->followers->count() - 1,
    ];
    
});

Route::middleware('auth:sanctum')->delete('/deletetweet/{tweet}', function (Tweet $tweet) {
    if($tweet->user->id == Auth::id()){
        $tweet->delete();
        return ["deleted" => true];
    }
    
    abort(403);
});

Route::middleware("auth:sanctum")->post("/uploadprofileimage", function (Request $request){
    $user = Auth::user();
    try {
        //first delete the existing profile pic if there is any
        Storage::disk('cloudinary')->delete($user->avatar);    

        
        $path = Storage::disk("cloudinary")->putFileAs("twitter/usersProfilePic", $request->file("profileImage"), Auth::id().".jpeg");
        $url  = Storage::disk("cloudinary")->url($path);
        
        // $user = User::where(["id" => $user->id])->update(["avatar" => $path]);
        $user->update(["avatar" => $url]);
        
        return["user" => $user];    
    } catch (\Throwable $th) {
        return["user" => $user]; 
    }
    
});

