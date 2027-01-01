<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\About;

class AboutsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::create([
            'title_uz' => 'Biz haqimizda',
            'title_en' => 'About Us',

            'content_uz' => '
                <p>Ilmiy tadqiqot yönalişlari: Sun’iy intellekt, robototexnika, tasvirlar va signallarni raqamli işlov beriş, maşinaviy öqitiş.</p>

                <p>Laboratoriyaning asosiy vazifalari:</p>
                <ul>
                    <li>Sensor qurilmalari orqali ma’lumotlarni töplaş va maşinaviy öqitiş asosida havo va suvning ifloslaniş darajalari hamda suyuqliklar tarkibini aniqlaş uçun sun’iy intellektga asoslangan model va algoritmlar işlab çiqiş.</li>
                    <li>Tibbiy tasvirlar va signallarni raqamli işlov beriş asosida tibbiy taşxislaş uçun sun’iy intellektga asoslangan model va algoritmlar işlab çiqiş.</li>
                    <li>Iqtisodiy körsatkiçli ma’lumotlarni intellektual qayta işlaş orqali iqtisodiyotning barqarorligini tahlil qiliş uçun AI modellar va algoritmlar işlab çiqiş.</li>
                    <li>Robot qurilmalarini yaratiş va boşqariş; robotlar uçun tabiiy til modellarini işlab çiqiş orqali xizmat körsatiş sifatini oşiriş usullarini işlab çiqiş.</li>
                </ul>
            ',

            'content_en' => '
                <p>Research directions: Artificial intelligence, robotics, digital image and signal processing, and machine learning.</p>

                <p>The main objectives of the laboratory:</p>
                <ul>
                    <li>Collect data through sensor devices and develop AI-based models and algorithms using machine learning to detect air and water pollution levels and analyze liquid compositions.</li>
                    <li>Develop AI-based models and algorithms for medical diagnostics through digital processing of medical images and signals.</li>
                    <li>Analyze economic stability using AI-based models and algorithms through intelligent processing of economic data.</li>
                    <li>Design and control robotic devices and develop natural language models for robots to improve service quality through AI-based methods.</li>
                </ul>
            ',
        ]);
    }
}
