<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         About::create([
            'title' => 'من نحن',
            'content' => 'نحن شركة متخصصة في تقديم الحلول الرقمية المتكاملة، نعمل على تطوير المواقع والتطبيقات وتقديم خدمات تقنية تساعد الشركات على النمو وتحقيق أهدافها في العالم الرقمي.',
        ]);
    }
}