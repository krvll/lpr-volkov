<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    private const TYPES = [
        'Смартфон', 'Ноутбук', 'Наушники', 'Чайник', 'Пылесос', 'Кофеварка', 'Монитор',
        'Рюкзак', 'Кроссовки', 'Куртка', 'Настольная лампа', 'Блендер', 'Фитнес-браслет', 'Колонка',
    ];

    private const BRANDS = ['Xiaomi', 'Samsung', 'Polaris', 'Philips', 'Bosch', 'Redmond', 'JBL', 'Adidas', 'Nike', 'Huawei'];

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name'        => fake()->randomElement(self::TYPES) . ' ' . fake()->randomElement(self::BRANDS)
                             . ' ' . strtoupper(fake()->bothify('??-###')),
            'description' => fake()->optional()->realText(120),
            'sku'         => fake()->unique()->regexify('[A-Z]{3}-[0-9]{5}'),
            'price'       => fake()->randomFloat(2, 199, 99999),
            'stock'       => fake()->numberBetween(0, 500),
            'is_active'   => fake()->boolean(80),
        ];
    }
}
