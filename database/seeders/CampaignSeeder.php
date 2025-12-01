<?php
namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $campaigns = [
            [
                'title' => 'Bantuan Banjir Jakarta 2025',
                'description' => 'Membantu korban banjir Jakarta yang kehilangan tempat tinggal dan harta benda. Dana akan digunakan untuk kebutuhan darurat seperti makanan, air bersih, dan tempat penampungan sementara.',
                'category_id' => 1,
                'target_amount' => 50000000,
                'current_amount' => 15000000,
                'image' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?w=800',
            ],
            [
                'title' => 'Operasi Jantung Anak Yatim',
                'description' => 'Bantu Adik Budi (7 tahun) untuk menjalani operasi jantung yang sangat mendesak. Keluarganya tidak mampu membiayai operasi ini.',
                'category_id' => 2,
                'target_amount' => 30000000,
                'current_amount' => 8000000,
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=800',
            ],
            [
                'title' => 'Beasiswa Anak Pelosok Papua',
                'description' => 'Program beasiswa untuk 50 anak di pelosok Papua agar bisa melanjutkan pendidikan ke jenjang SMA.',
                'category_id' => 3,
                'target_amount' => 75000000,
                'current_amount' => 45000000,
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800',
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::create([
                'user_id' => $user->id,
                'category_id' => $campaign['category_id'],
                'title' => $campaign['title'],
                'slug' => Str::slug($campaign['title']),
                'description' => $campaign['description'],
                'image' => $campaign['image'],
                'target_amount' => $campaign['target_amount'],
                'current_amount' => $campaign['current_amount'],
                'end_date' => now()->addDays(30),
                'status' => 'active',
            ]);
        }
    }
}