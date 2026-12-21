<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MasterDomSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаём администратора (по ТЗ: masterdom / masterdom)
        User::updateOrCreate(
            ['login' => 'masterdom'],
            [
                'fio' => 'Администратор',
                'name' => 'Администратор',
                'login' => 'masterdom',
                'phone' => '0000000000',
                'email' => 'admin@masterdom.local',
                'password' => Hash::make('masterdom'),
                'role' => 'admin',
                'moderation_status' => 'approved',
            ]
        );

        // 2. Категории и подкатегории из ТЗ
        $cats = [
            'Ремонт квартир' => ['Косметический ремонт', 'Капитальный ремонт', 'Черновая отделка'],
            'Электромонтаж' => ['Проводка', 'Установка розеток', 'Щиты и автоматы'],
            'Сантехнические работы' => ['Разводка труб', 'Установка сантехники', 'Устранение протечек'],
            'Отделка помещений' => ['Штукатурка', 'Покраска', 'Обои', 'Плитка'],
            'Установка оборудования' => ['Кондиционеры', 'Бойлеры', 'Вентиляция'],
        ];

        foreach ($cats as $catName => $subs) {
            $cat = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName]
            );

            foreach ($subs as $subName) {
                Subcategory::firstOrCreate(
                    ['slug' => Str::slug($subName)],
                    ['name' => $subName, 'category_id' => $cat->id]
                );
            }
        }
    }
}
