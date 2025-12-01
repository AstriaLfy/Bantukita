<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin BantuKita',
            'email' => 'admin@bantukita.com',
        ]);

        $this->call([
            CategorySeeder::class,
            CampaignSeeder::class,
        ]);
    }
}