<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Bencana Alam', 'icon' => '🌊'],
            ['name' => 'Bantuan Medis', 'icon' => '🏥'],
            ['name' => 'Pendidikan', 'icon' => '📚'],
            ['name' => 'Lingkungan', 'icon' => '🌱'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'icon' => $category['icon'],
            ]);
        }
    }
}