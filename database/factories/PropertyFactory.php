<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $type    = fake()->randomElement(['apartment', 'villa', 'duplex', 'penthouse', 'studio', 'townhouse']);
        $purpose = fake()->randomElement(['sale', 'rent']);

        $titles = [
            'apartment' => ['شقة سوبر لوكس', 'شقة مميزة', 'شقة واسعة', 'شقة بإطلالة رائعة'],
            'villa'     => ['فيلا فاخرة', 'فيلا مستقلة', 'فيلا بحديقة خاصة'],
            'duplex'    => ['دوبلكس رائع', 'دوبلكس بسطح خاص', 'دوبلكس واسع'],
            'penthouse' => ['بنت هاوس فاخر', 'بنت هاوس بتراس خاص'],
            'studio'    => ['ستوديو عصري', 'ستوديو مفروش'],
            'townhouse' => ['تاون هاوس كورنر', 'تاون هاوس مميز'],
        ];

        return [
            'user_id'          => User::factory(),
            'title'            => fake()->randomElement($titles[$type]) . ' - كمبوند النخيل',
            'description'      => 'وحدة سكنية مميزة داخل كمبوند النخيل بالتجمع الأول، تتميز بموقع ممتاز وتشطيب عالي الجودة.',
            'type'             => $type,
            'purpose'          => $purpose,
            'status'           => fake()->randomElement(['available', 'available', 'available', 'reserved', 'sold']),
            'price'            => fake()->randomElement([1500000, 2000000, 3500000, 4200000, 5000000, 7500000, 10000000, 15000]),
            'price_type'       => $purpose === 'rent' ? fake()->randomElement(['monthly', 'yearly']) : 'total',
            'area'             => fake()->randomElement([80, 100, 120, 150, 175, 200, 250, 300, 400]),
            'bedrooms'         => fake()->numberBetween(0, 5),
            'bathrooms'        => fake()->numberBetween(1, 4),
            'floor'            => fake()->numberBetween(0, 12),
            'total_floors'     => 12,
            'finishing'        => fake()->randomElement(['super_lux', 'lux', 'semi_finished']),
            'furnished'        => fake()->randomElement(['furnished', 'unfurnished', 'semi_furnished']),
            'age_years'        => fake()->numberBetween(0, 8),
            'has_garden'       => fake()->boolean(20),
            'has_roof'         => fake()->boolean(15),
            'has_elevator'     => fake()->boolean(80),
            'has_parking'      => fake()->boolean(60),
            'has_security'     => true,
            'has_club_access'  => true,
            'has_pool'         => fake()->boolean(30),
            'has_gym'          => fake()->boolean(25),
            'has_balcony'      => fake()->boolean(70),
            'has_storage'      => fake()->boolean(20),
            'contact_name'     => fake('ar_SA')->name(),
            'contact_phone'    => '+201' . fake()->numerify('#########'),
            'contact_whatsapp' => '+201' . fake()->numerify('#########'),
            'is_featured'      => fake()->boolean(20),
            'is_active'        => true,
            'is_verified'      => fake()->boolean(70),
            'views_count'      => fake()->numberBetween(0, 500),
        ];
    }
}
