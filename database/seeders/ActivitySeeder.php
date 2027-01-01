<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $activities = [
            [
                'title_uz' => "Ilğor tadqiqot",
                'title_en' => "Advanced Research",
                'description_uz' => "Maşinali örganiş, çuqur örganiş va neyron tarmoqlarida zamonaviy sun'iy intellekt tadqiqotlari.",
                'description_en' => "Modern AI research in machine learning, deep learning, and neural networks.",
            ],
            [
                'title_uz' => "Innovatsiya markazi",
                'title_en' => "Innovation Center",
                'description_uz' => "Sun'iy intellekt texnologiyalari orqali real muammolarga innovatsion yeçimlar yaratiş.",
                'description_en' => "Creating innovative solutions to real-world problems through AI technologies.",
            ],
            [
                'title_uz' => "Hamkorlik",
                'title_en' => "Collaboration",
                'description_uz' => "Dunyo böylab sanoat liderlari va akademik muassasalar bilan hamkorlik qiliş.",
                'description_en' => "Collaborating with industry leaders and academic institutions worldwide.",
            ],
            [
                'title_uz' => "Kelajak ösişi",
                'title_en' => "Future Growth",
                'description_uz' => "Sun'iy intellekt tadqiqotçilari va mutaxassislarining keyingi avlodini tayyorlaş.",
                'description_en' => "Preparing the next generation of AI researchers and experts.",
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}
