<?php

namespace Database\Seeders;

// 1. เพิ่มบรรทัด use เพื่อเรียกใช้ Model
use App\Models\User;
use App\Models\Role;
use App\Models\Form;
use App\Models\Question;
use App\Models\Choice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Roles ---
        $roles = collect(['Super Admin', 'Admin', 'User'])
            ->mapWithKeys(fn($name) => [
                $name => Role::firstOrCreate(['Role_name' => $name])
            ]);

        // --- Users (mock) ---
        $users = [
            [
                'User_name' => 'admin01',
                'User_Email' => 'admin01@example.com',
                'User_password' => Hash::make('password123'),
                'User_type' => 'internal',
                'Role_id' => $roles['Super Admin']->Role_id,
                'User_status' => '1',
            ],
            [
                'User_name' => 'manager01',
                'User_Email' => 'manager01@example.com',
                'User_password' => Hash::make('password123'),
                'User_type' => 'internal',
                'Role_id' => $roles['Admin']->Role_id,
                'User_status' => '1',
            ],
            [
                'User_name' => 'user01',
                'User_Email' => 'user01@example.com',
                'User_password' => Hash::make('password123'),
                'User_type' => 'external',
                'Role_id' => $roles['User']->Role_id,
                'User_status' => '1',
            ],
             [
                'User_name' => 'Chanom114',
                'User_Email' => '65160149@go.buu.ac.th',
                'User_password' => Hash::make('12345678'),
                'User_type' => 'internal',
                'Role_id' => $roles['Super Admin']->Role_id,
                'User_status' => '1',
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['User_Email' => $userData['User_Email']],
                $userData
            );
        }

        // pick creator
        $creatorId = User::where('User_Email', 'admin01@example.com')->value('User_id') ?? User::first()->User_id;

        // --- Sample Form with Questions ---
        $form = Form::firstOrCreate(
            ['Form_name' => 'แบบประเมินความพึงพอใจระบบ'],
            [
                'Form_status' => 1,
                'Form_limit' => 500,
                'Form_start_date' => Carbon::now()->subDay(),
                'Form_end_date' => Carbon::now()->addDays(30),
                'Form_create_at' => Carbon::now(),
                'User_id' => $creatorId,
                'Form_view_count' => 0,
                'Form_json' => null,
            ]
        );

        // attach roles that can access form
        $form->roles()->syncWithoutDetaching([
            $roles['Super Admin']->Role_id,
            $roles['Admin']->Role_id,
            $roles['User']->Role_id,
        ]);

        // questions + choices (idempotent)
        // $q1 = Question::firstOrCreate(
        //     ['Form_id' => $form->Form_id, 'Question_text' => 'โดยรวมพึงพอใจต่อระบบหรือไม่?'],
        //     ['Question_type' => 'radio', 'Question_required' => '1']
        // );
        // Choice::firstOrCreate(['Question_id' => $q1->Question_id, 'Choice_text' => 'พึงพอใจมาก', 'Value' => '5']);
        // Choice::firstOrCreate(['Question_id' => $q1->Question_id, 'Choice_text' => 'พึงพอใจ', 'Value' => '4']);
        // Choice::firstOrCreate(['Question_id' => $q1->Question_id, 'Choice_text' => 'ปานกลาง', 'Value' => '3']);
        // Choice::firstOrCreate(['Question_id' => $q1->Question_id, 'Choice_text' => 'น้อย', 'Value' => '2']);
        // Choice::firstOrCreate(['Question_id' => $q1->Question_id, 'Choice_text' => 'น้อยมาก', 'Value' => '1']);

        // $q2 = Question::firstOrCreate(
        //     ['Form_id' => $form->Form_id, 'Question_text' => 'ข้อเสนอแนะเพิ่มเติม'],
        //     ['Question_type' => 'text', 'Question_required' => '0']
        // );
    }
}