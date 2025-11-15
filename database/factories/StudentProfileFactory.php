<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'dob' => $this->faker->date('Y-m-d', '-10 years'),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'phone' => $this->faker->numerify('##########'),
            'address' => $this->faker->address(),
            'grade' => 'Grade'.$this->faker->numberBetween(1, 12),
            'school' => $this->faker->company().' School',
            'parent_name' => $this->faker->name(),
            'parent_phone' => $this->faker->numerify('##########'),
        ];
    }
}
