<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run()
    {
        // Clear existing students only (keep admin users)
        $this->command->info('Clearing existing student data...');
        
        // Get all student user IDs before deleting students
        $studentUserIds = Student::pluck('user_id')->toArray();
        
        // Disable foreign key checks temporarily
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Delete students first
        Student::truncate();
        
        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Delete only the users that were associated with students (not admins)
        if (!empty($studentUserIds)) {
            User::whereIn('id', $studentUserIds)->whereDoesntHave('admin')->delete();
        }
        
        // Get all departments
        $departments = Department::all();
        
        if ($departments->isEmpty()) {
            $this->command->error('No departments found. Please run DepartmentSeeder first.');
            return;
        }

        // Sample student data
        $students = [
            [
                'name' => 'Muhammad Sohaib',
                'email' => 'sabi12@gmail.com',
                'registration_number' => 'FA22-BCS-169',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'sabi@12345'
            ],
            [
                'name' => 'Shahzaib',
                'email' => 'zabi12@gmail.com',
                'registration_number' => 'FA22-BCS-173',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'zabi@12345'
            ],
            [
                'name' => 'Ali Ahmed',
                'email' => 'aliahmed@gmail.com',
                'registration_number' => 'FA22-BCS-175',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'ali@12345'
            ],
            [
                'name' => 'Umar Khan',
                'email' => 'umar.khan@gmail.com',
                'registration_number' => 'FA22-BCS-180',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'umar@12345'
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@gmail.com',
                'registration_number' => 'FA22-EE-120',
                'gender' => 'male',
                'department' => 'Electrical Engineering',
                'password' => 'ahmed@12345'
            ],
            [
                'name' => 'Yousaf Malik',
                'email' => 'yousaf.malik@gmail.com',
                'registration_number' => 'FA22-IT-200',
                'gender' => 'male',
                'department' => 'Information Technology',
                'password' => 'yousaf@12345'
            ],
            [
                'name' => 'Usman Khan',
                'email' => 'usman.khan@gmail.com',
                'registration_number' => 'FA22-ME-150',
                'gender' => 'male',
                'department' => 'Mechanical Engineering',
                'password' => 'usman@12345'
            ],
            [
                'name' => 'Ali Rehan',
                'email' => 'ali.rehan@gmail.com',
                'registration_number' => 'FA22-CS-190',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'ali@12345'
            ],
            [
                'name' => 'Bilal Ahmed',
                'email' => 'bilal.ahmed@gmail.com',
                'registration_number' => 'FA22-CE-110',
                'gender' => 'male',
                'department' => 'Civil Engineering',
                'password' => 'bilal@12345'
            ],
            [
                'name' => 'Kamran Ali',
                'email' => 'kamran.ali@gmail.com',
                'registration_number' => 'FA22-SE-300',
                'gender' => 'male',
                'department' => 'Software Engineering',
                'password' => 'kamran@12345'
            ],
            [
                'name' => 'Tallha Khan',
                'email' => 'tallha.khan@gmail.com',
                'registration_number' => 'FA25-IT-009',
                'gender' => 'male',
                'department' => 'Information Technology',
                'password' => 'tallha@12345'
            ],
            [
                'name' => 'Safdar Ali',
                'email' => 'safdar.ali@gmail.com',
                'registration_number' => 'FA26-CS-087',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'safdar@12345'
            ],
             [
                'name' => 'Asad Ali',
                'email' => 'asad.ali@gmail.com',
                'registration_number' => 'FA22-ME-005',
                'gender' => 'male',
                'department' => 'Mechanical Engineering',
                'password' => 'asad@12345'
            ], [
                'name' => 'Salman Ali',
                'email' => 'salman.ali@gmail.com',
                'registration_number' => 'FA22-CE-145',
                'gender' => 'male',
                'department' => 'Civil Engineering',
                'password' => 'salman@12345'
            ],
             [
                'name' => 'Hameed Ali',
                'email' => 'hameed.ali@gmail.com',
                'registration_number' => 'FA22-EE-166',
                'gender' => 'male',
                'department' => 'Electrical Engineering',
                'password' => 'hameed@12345'
            ],
             [
                'name' => 'Huzaifa',
                'email' => 'huzaifa@gmail.com',
                'registration_number' => 'FA22-ME-100',
                'gender' => 'male',
                'department' => 'Mechanical Engineering',
                'password' => 'huzaifa@12345'
            ],
             [
                'name' => 'Zain Ali',
                'email' => 'zain.ali@gmail.com',
                'registration_number' => 'FA22-EE-300',
                'gender' => 'male',
                'department' => 'Electrical Engineering',
                'password' => 'zain@12345'
            ],
            [
                'name' => 'Abbas',
                'email' => 'abbas@gmail.com',
                'registration_number' => 'FA22-CE-090',
                'gender' => 'male',
                'department' => 'Civil Engineering',
                'password' => 'abbas@12345'
            ],
            [
                'name' => 'Aqeel',
                'email' => 'aqeel@gmail.com',
                'registration_number' => 'FA22-CS-300',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'aqeel@12345'
            ],
            [
                'name' => 'Tayyab',
                'email' => 'tayyab@gmail.com',
                'registration_number' => 'FA22-CS-001',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'tayyab@12345'
            ],
            [
                'name' => 'Yaseen Ali',
                'email' => 'yaseen.ali@gmail.com',
                'registration_number' => 'FA22-CV-094',
                'gender' => 'male',
                'department' => 'Civil Engineering',
                'password' => 'yaseen@12345'
            ],
            [
                'name' => 'Moeez',
                'email' => 'moeez@gmail.com',
                'registration_number' => 'FA22-CS-131',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'moeez@12345'
            ],
            [
                'name' => 'Raza Ali',
                'email' => 'razaali@gmail.com',
                'registration_number' => 'FA22-CS-147',
                'gender' => 'male',
                'department' => 'Computer Science',
                'password' => 'raza@12345'
            ],
            [
                'name' => 'saqib',
                'email' => 'saqib@gmail.com',
                'registration_number' => 'FA22-AI-123',
                'gender' => 'male',
                'department' => 'Artificial Intelligence',
                'password' => 'saqib@12345'
            ],

        ];

        foreach ($students as $studentData) {
            // Find the department
            $department = $departments->where('name', $studentData['department'])->first();
            
            if (!$department) {
                $this->command->warn("Department '{$studentData['department']}' not found for student {$studentData['name']}");
                continue;
            }

            // Create user first (or get existing one)
            $user = User::firstOrCreate(
                ['email' => $studentData['email']],
                [
                    'name' => $studentData['name'],
                    'email' => $studentData['email'],
                    'password' => Hash::make($studentData['password']),
                    'email_verified_at' => now()
                ]
            );

            // Create student record (or get existing one)
            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'user_id' => $user->id,
                    'registration_number' => $studentData['registration_number'],
                    'gender' => $studentData['gender'],
                    'department_id' => $department->id,
                ]
            );

            $this->command->info("Created student: {$studentData['name']} in {$department->name} with password: {$studentData['password']}");
        }

        $this->command->info('Student seeder completed successfully!');
    }
}