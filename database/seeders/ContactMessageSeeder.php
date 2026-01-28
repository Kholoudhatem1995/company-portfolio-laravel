<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactMessage;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'أحمد محمد',
            'email' => 'ahmad@example.com',
            'phone' => '0599000000',
            'message' => 'أرغب في الاستفسار عن خدمات تصميم المواقع.',
        ]);

        ContactMessage::create([
            'name' => 'سارة علي',
            'email' => 'sara@example.com',
            'phone' => '0566000000',
            'message' => 'هل تقدمون خدمات تطوير تطبيقات موبايل؟',
        ]);
    }
}