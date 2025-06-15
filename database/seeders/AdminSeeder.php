<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\file;
use Faker\Factory as Faker;

class AdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $json = File::get(database_path('json/users.json'));
        $users = collect(json_decode($json));
        $users->each(function($user) {
            User::updateOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'password' => Hash::make($user->password),
                    'role' => $user->role,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });


        // fake recorecd create

        // $faker = Faker::create();
        // for ($i = 1; $i <= 10; $i++) {
        //     $email = $faker->unique()->safeEmail;

        //     User::updateOrCreate(
        //         ['email' => $email],
        //         [
        //             'name' => $faker->name,
        //             'password' => Hash::make($faker->password),
        //             'role' => 'admin',
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]
        //     );
        // }
   }
}