<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        \DB::table('departments')->delete();

        $departments = [
            // Engineering Departments
            'Computer Science',
            'Software Engineering',
            'Information Technology',
            'Electrical Engineering',
            'Mechanical Engineering',
            'Civil Engineering',
            'Chemical Engineering',
            'Mathmatics',
            'Artificial Intelligence',
            'Cybersecurity',         
            
        ];

        foreach ($departments as $name) {
            Department::create(['name' => $name]);
        }
    }
}
