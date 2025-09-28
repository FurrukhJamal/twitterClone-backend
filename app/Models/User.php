<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        "username",
        "avatar",
        "location"
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tweets(){
        return $this->hasMany(Tweet::class);
    }

    /**IN belongToMany the fourth arugment is the column you want to fetch all the users from,
     *  where users id is mentioned in the 3rd argument  */
    public function followers(){
        return $this->belongsToMany(User::class, "follows", "following_user_id", "user_id");
    }

    public function follows(){
        return $this->belongsToMany(User::class, "follows", "user_id", "following_user_id");
    }

    public function isFollowingUser(User $user){
        return Follow::where(["user_id" => $this->id, "following_user_id" => $user->id])->exists();
    }

    public function followUser(User $user){
        $exists = Follow::where(["user_id" => $this->id, "following_user_id" => $user->id])->exists();
        if($exists == false){
            Follow::create(["user_id" => $this->id, "following_user_id" => $user->id]);
        }
    }

    public function unFollowUser(User $user){
        $exists = Follow::where(["user_id" => $this->id, "following_user_id" => $user->id])->exists();
        if($exists == true){
            Follow::where(["user_id" => $this->id, "following_user_id" => $user->id])->delete();
        }
    }
}
