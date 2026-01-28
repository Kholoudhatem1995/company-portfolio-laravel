<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $services = [
            [
                'title' => 'تطوير مواقع',
                'description' => 'تصميم وتطوير مواقع احترافية باستخدام أحدث التقنيات.',
                'icon' => 'fas fa-code',
            ],
            [
                'title' => 'تصميم UI/UX',
                'description' => 'تصميم واجهات مستخدم جذابة وتجربة استخدام سلسة.',
                'icon' => 'fas fa-palette',
            ],
            [
                'title' => 'تطبيقات موبايل',
                'description' => 'تطوير تطبيقات أندرويد و iOS بجودة عالية.',
                'icon' => 'fas fa-mobile-alt',
            ],
            [
                'title' => 'التسويق الرقمي',
                'description' => 'إدارة الحملات الإعلانية وتحسين الظهور الرقمي.',
                'icon' => 'fas fa-bullhorn',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
