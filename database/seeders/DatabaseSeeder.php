<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ProgramSeeder::class,
        ]);

        // Create admin user
        $admin = \App\Models\User::factory()->create([
            'name' => 'English Booster Admin',
            'email' => 'admin@englishbooster.com',
        ]);

        // Assign admin role
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        $admin->roles()->attach($adminRole);

        // Create sample affiliate user
        $affiliate = \App\Models\User::factory()->create([
            'name' => 'Sample Affiliate',
            'email' => 'affiliate@example.com',
        ]);

        // Assign affiliate role
        $affiliateRole = \App\Models\Role::where('name', 'affiliate')->first();
        $affiliate->roles()->attach($affiliateRole);

        // Create affiliate profile
        \App\Models\AffiliateProfile::factory()->create([
            'user_id' => $affiliate->id,
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Sample Affiliate',
            'commission_rate' => 15.00,
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);
    }
}
