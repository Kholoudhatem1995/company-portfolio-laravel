<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'إطلاق الموقع الرسمي الجديد للشركة',
                'summary' => 'أطلقت الشركة موقعها الإلكتروني الجديد بحلّة عصرية.',
                'content' => 'تم اليوم إطلاق الموقع الرسمي الجديد للشركة والذي يتميز بتصميم عصري وسرعة عالية وتجربة مستخدم ممتازة.',
            ],
            [
                'title' => 'افتتاح قسم تطوير التطبيقات',
                'summary' => 'توسّع جديد في خدمات الشركة.',
                'content' => 'يسعدنا الإعلان عن افتتاح قسم خاص بتطوير تطبيقات الهواتف الذكية.',
            ],
            [
                'title' => 'عرض خاص للعملاء الجدد',
                'summary' => 'خصومات مميزة لفترة محدودة.',
                'content' => 'تقدم الشركة عرضًا خاصًا للعملاء الجدد يشمل خصومات على خدمات التصميم والتطوير.',
            ],
        ];

        foreach ($news as $item) {
            News::create([
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'summary' => $item['summary'],
                'content' => $item['content'],
                'published_at' => now()->subDays(rand(1, 20)),
            ]);
        }
    }
}