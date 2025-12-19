<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengguna;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = Pengguna::firstOrCreate(
            ['email' => 'admin@pke.com'],
            [
                'name' => 'Admin PKE',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );
        
        // Ensure the role column is set even if user existed but didn't have it
        if ($user->role !== 'admin') {
            $user->update(['role' => 'admin']);
        }
        
        try {
            $user->assignRole('admin');
        } catch (\Throwable $th) {
            // Ignore if role doesn't exist or other spatie error, 
            // as we rely on the column 'role' for login redirection now.
        }
    }
}
