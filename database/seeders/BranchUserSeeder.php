<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;

class BranchUserSeeder extends Seeder
{
    public function run(): void
    {
        // Get staff user
        $staff = User::where('role', 'staff')->firstOrFail();

        // Get branches
        $branches = Branch::whereIn('branch_code', [
            'BR-001',
            'BR-002',
            'BR-003',
        ])->get();

        // Assign staff to multiple branches
        $staff->branches()->syncWithoutDetaching(
            $branches->modelKeys()
        );
    }
}