<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $user = new User;
        // $user->name = "superadmin";
        // $user->email = "superadmin@gmail.com";
        // $user->password = bcrypt('12');
        // $user->level = 1;
        // $user->save();
        
        $user = new User;
        $user->name = "Petugas1";
        $user->email = "petugas1@gmail.com";
        $user->password = bcrypt('12');
        $user->level = 2;
        $user->save();

        $user = new User;
        $user->name = "Petugas2";
        $user->email = "petugas2@gmail.com";
        $user->password = bcrypt('12');
        $user->level = 3;
        $user->save();
    }
}
