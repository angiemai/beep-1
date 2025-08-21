<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\User;

class AddMoreUsersTables extends Migration
{
public function up()
    {
        User::create([
            'name' => 'bp@test.com',
            'email' => 'bp@test.com',
            'password' => Hash::make('Beep123.'),
            'api_token' => Str::random(60),
            'remember_token' => Str::random(10),
            'policy_accepted' => 'accepted',
            'locale' => 'en',
            'avatar' => 'default.png'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
   
    }
}
