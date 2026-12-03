<?php

namespace Database\Seeders;

use App\Models\MediationCase;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Demo accounts may only be created locally.');
        }
        $users = [];
        foreach ([['John Doe', 'john@example.com', 'applicant'], ['Jane Smith', 'jane@example.com', 'mediator'], ['Admin User', 'admin@example.com', 'admin']] as [$name, $email, $role]) {
            $users[$role] = User::firstOrCreate(['email' => $email], ['name' => $name, 'role' => $role, 'password' => 'password']);
        }
        MediationCase::firstOrCreate(['title' => 'Contract Dispute Resolution', 'applicant_id' => $users['applicant']->id], [
            'description' => 'Disagreement over contract terms with supplier.',
            'category' => 'Commercial Disputes',
            'urgency' => 'normal',
            'status' => 'assigned',
            'mediator_id' => $users['mediator']->id,
            'scheduled_at' => now()->addDays(3)->setTime(10, 0),
        ]);
    }
}
