# Twitter Clone (Laravel Backend API)
A backend API server for the Twitter Clone app built with **Laravel**. 
Provides APIs endpoints for user authentication, tweets CRUD, follow/unfollow.
This project is intended to work with the **Twitter Clone (React Native - Frontend)**: [Frontend Repo](https://github.com/FurrukhJamal/twitterClone-frontend).

---
## Demo
[![Watch the video](https://img.youtube.com/vi/3vkzcbhdgWY/0.jpg)](https://www.youtube.com/watch?v=3vkzcbhdgWY)


---


## Features
- User authentication: register, login, logout  
- Tweet CRUD (create, read, update, delete)  
- Follow / unfollow users  
- Search tweets from all users  
- Avatar/profile support  
- Paginated API responses (for infinite scroll on frontend)  

---


## Prerequisites

### General
- PHP 8.1+  
- Composer (dependency manager for PHP)  
- MySQL (or MariaDB)  

### On **Windows**
- [XAMPP](https://www.apachefriends.org/index.html) (recommended) or [MAMP for Windows](https://www.mamp.info/en/windows/)  

### On **macOS**
- [MAMP](https://www.mamp.info/en/macos/) or install PHP/MySQL via Homebrew  

### On **Linux**
- LAMP stack (Linux, Apache, MySQL, PHP)  

---


## Usage
clone this repo by running 
`git clone git@github.com:FurrukhJamal/twitterClone-backend.git`
cd into the directory by 
`cd twitterClone-backend`

then run 
`composer install`

Copy environment file
`cp .env.example .env`

on windows powershell 
`copy .env.example .env`

Open `.env` and set the following fields:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=twitter-backend
DB_USERNAME=root
DB_PASSWORD=

```
**Important:** In order for uploading of profile pics on to the cloud to work you will need to setup and [cloudinary](https://cloudinary.com/) account and configure a couple of more envoirnment variables mentioned [here](https://github.com/cloudinary-community/cloudinary-laravel)

in short for cloudinary support you need to setup these too
```
CLOUDINARY_URL=cloudinary://API_KEY:API_SECRET@CLOUD_NAME
CLOUDINARY_UPLOAD_PRESET=your_upload_preset
CLOUDINARY_NOTIFICATION_URL=
``` 

Then open phpMyAdmin (via XAMPP/MAMP) or your SQL client.

Create a new database named `twitter-backend`.

run migrations and seed the database by 
`php artisan migrate:fresh --seed`

and then finally run the server by 
`php artisan serve`