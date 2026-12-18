<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    private const NAMES = [
        'Электроника', 'Бытовая техника', 'Книги', 'Одежда', 'Обувь', 'Спорт и отдых',
        'Игрушки', 'Товары для дома', 'Канцелярия', 'Красота и здоровье', 'Автотовары', 'Зоотовары',
    ];

    public function definition(): array
    {
        $name = fake()->unique()->randomElement(self::NAMES);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
