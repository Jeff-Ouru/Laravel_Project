<?php

namespace Database\Seeders;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        $this->call(RolesAndPermissionsSeeder::class);

        $user->assignRole('Admin');

        $prescriptions = [
            [
                'patient_name' => 'Martha Finch',
                'drug_name' => 'Amoxicillin',
                'dosage' => '500mg twice daily',
                'quantity' => 20,
                'prescribed_at' => now()->subDays(2),
                'status' => 'pending',
                'notes' => 'Finish full course',
            ],
            [
                'patient_name' => 'Lucas Young',
                'drug_name' => 'Lisinopril',
                'dosage' => '10mg once daily',
                'quantity' => 30,
                'prescribed_at' => now()->subDays(5),
                'status' => 'approved',
                'notes' => 'Monitor blood pressure',
            ],
            [
                'patient_name' => 'Sofia Rivera',
                'drug_name' => 'Metformin',
                'dosage' => '850mg twice daily',
                'quantity' => 60,
                'prescribed_at' => now()->subDays(1),
                'status' => 'fulfilled',
                'notes' => 'Follow diet plan',
            ],
        ];

        foreach ($prescriptions as $data) {
            Prescription::firstOrCreate([
                'patient_name' => $data['patient_name'],
                'drug_name' => $data['drug_name'],
                'prescribed_at' => $data['prescribed_at'],
            ], $data);
        }
    }
}
