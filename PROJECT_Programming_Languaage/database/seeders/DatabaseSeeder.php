<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\type;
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
        $users = [
            ['name' => 'Admin', 'phone' => '0999999999', 'role' => 'admin'],
            ['name' => 'أحمد محمد', 'phone' => '0911111111', 'role' => 'borrower'],
            ['name' => 'سارة علي', 'phone' => '0922222222', 'role' => 'borrower'],
            ['name' => 'خالد حسن', 'phone' => '0933333333', 'role' => 'borrower'],
            ['name' => 'نور يوسف', 'phone' => '0944444444', 'role' => 'borrower'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['phone' => $user['phone']],
                [
                    'name' => $user['name'],
                    'password' => '12345678',
                    'role' => $user['role'],
                ],
            );
        }

        $categories = [
            ['name_ar' => 'برمجة', 'name_en' => 'Programming'],
            ['name_ar' => 'روايات', 'name_en' => 'Novels'],
            ['name_ar' => 'علوم', 'name_en' => 'Science'],
            ['name_ar' => 'تاريخ', 'name_en' => 'History'],
            ['name_ar' => 'تطوير الذات', 'name_en' => 'Self Development'],
            ['name_ar' => 'أطفال', 'name_en' => 'Children'],
        ];

        $typesByName = [];
        foreach ($categories as $category) {
            $type = type::updateOrCreate(
                ['name_en' => $category['name_en']],
                ['name_ar' => $category['name_ar']],
            );
            $typesByName[$category['name_en']] = $type->id;
        }

        $books = [
            ['type' => 'Programming', 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'quantity' => 5, 'price' => 15, 'description' => 'مبادئ عملية لكتابة شيفرة واضحة وسهلة الصيانة.'],
            ['type' => 'Programming', 'title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'quantity' => 3, 'price' => 18, 'description' => 'نصائح وأدوات لتحسين مهارات تطوير البرمجيات.'],
            ['type' => 'Novels', 'title' => 'مئة عام من العزلة', 'author' => 'غابرييل غارسيا ماركيز', 'quantity' => 4, 'price' => 12, 'description' => 'رواية أدبية تحكي تاريخ عائلة بوينديا.'],
            ['type' => 'Novels', 'title' => 'رجال في الشمس', 'author' => 'غسان كنفاني', 'quantity' => 6, 'price' => 9, 'description' => 'رواية عربية عن رحلة ثلاثة رجال بحثاً عن حياة أفضل.'],
            ['type' => 'Science', 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'quantity' => 2, 'price' => 20, 'description' => 'مدخل مبسط إلى الكون والزمن والفيزياء الحديثة.'],
            ['type' => 'Science', 'title' => 'العلم ببساطة', 'author' => 'جون غريبن', 'quantity' => 3, 'price' => 14, 'description' => 'موضوعات علمية متنوعة بأسلوب سهل.'],
            ['type' => 'History', 'title' => 'تاريخ العالم', 'author' => 'ج. م. روبرتس', 'quantity' => 2, 'price' => 22, 'description' => 'نظرة عامة على أبرز الحضارات والأحداث التاريخية.'],
            ['type' => 'History', 'title' => 'The Silk Roads', 'author' => 'Peter Frankopan', 'quantity' => 4, 'price' => 19, 'description' => 'قراءة تاريخية لتأثير طرق التجارة عبر آسيا.'],
            ['type' => 'Self Development', 'title' => 'العادات الذرية', 'author' => 'جيمس كلير', 'quantity' => 5, 'price' => 16, 'description' => 'خطوات عملية لبناء عادات جيدة والتخلص من العادات السيئة.'],
            ['type' => 'Children', 'title' => 'الأمير الصغير', 'author' => 'أنطوان دو سانت إكزوبيري', 'quantity' => 7, 'price' => 8, 'description' => 'حكاية خيالية مناسبة للقراء الصغار والكبار.'],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                [
                    'type_id' => $typesByName[$book['type']],
                    'author' => $book['author'],
                    'quantity' => $book['quantity'],
                    'price' => $book['price'],
                    'description' => $book['description'],
                ],
            );
        }
    }
}
