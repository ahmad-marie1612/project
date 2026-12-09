<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\type;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin',
            'phone' => '0999999999',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // 2. إنشاء تصنيفات تجريبية
        $programming = type::create(['name_ar' => 'برمجة', 'name_en' => 'Programming']);
        $action = type::create(['name_ar' => 'اكشن', 'name_en' => 'Action']);

        // 3. إنشاء كتب تجريبية
        Book::create([
            'type_id' => $programming->id,
            'title' => 'Clean Code',
            'author' => 'Mohamed Aseem',
            'quantity' => 5,
            'price' => 15.00,
            'description' => 'دليل عملي لكتابة كود برمجي نظيف وقابل للصيانة.',
        ]);

        Book::create([
            'type_id' => $action->id,
            'title' => 'spaeder man',
            'author' => 'Doin joson',
            'quantity' => 3,
            'price' => 10.00,
        ]);
    }
}
