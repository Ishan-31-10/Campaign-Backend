<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $salesTeam = Team::firstOrCreate(['name' => 'Sales Team A'], ['type' => 'sales']);
        $deliveryTeam = Team::firstOrCreate(['name' => 'Delivery Team A'], ['type' => 'delivery']);

        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'team_id' => null,
        ]);

        User::firstOrCreate(['email' => 'sales@example.com'], [
            'name' => 'Sales User',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'team_id' => $salesTeam->id,
        ]);

        User::firstOrCreate(['email' => 'delivery@example.com'], [
            'name' => 'Delivery User',
            'password' => Hash::make('password'),
            'role' => 'delivery',
            'team_id' => $deliveryTeam->id,
        ]);
    }
}
