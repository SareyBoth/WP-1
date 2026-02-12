<?php
namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        Position::insert([
            [
                'position_title' => 'Junior Developer',
                'description' => 'Entry-level software developer',
                'level' => 'Junior',
                'department_id' => 1,
                'is_managerial' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_title' => 'Senior Developer',
                'description' => 'Experienced backend developer',
                'level' => 'Senior',
                'department_id' => 1,
                'is_managerial' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_title' => 'Team Lead',
                'description' => 'Leads development team',
                'level' => 'Lead',
                'department_id' => 1,
                'is_managerial' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_title' => 'HR Manager',
                'description' => 'Manages HR operations',
                'level' => 'Manager',
                'department_id' => 2,
                'is_managerial' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
