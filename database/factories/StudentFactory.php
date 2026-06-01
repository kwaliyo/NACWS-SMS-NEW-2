<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'service_number' => strtoupper($this->faker->unique()->bothify('NAF/20##/####')),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
                    'firstname' => $this->faker->firstName(),
                    'middlename' => $this->faker->firstName(),
                    'surname' => $this->faker->lastName(),
                    'sex' => $this->faker->randomElement(['Male', 'Female']),
                    'date_of_birth' => $this->faker->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
                    'arm_of_service' => $this->faker->randomElement(['Nigerian Air Force', 'Nigerian Navy', 'Nigerian Army']),
                    'rank' => $this->faker->randomElement(['Flying Officer', 'Flight Lieutenant', 'Squadron Leader', 'Wing Commander', 'Group Captain', 'Air Commodore']),
                    'corp' => $this->faker->company(),
                    'formation' => $this->faker->randomElement(['1 Flying Training Squadron', '2 Flying Training Squadron', '3 Flying Training Squadron', '4 Flying Training Squadron']),
                    'date_of_ec' => $this->faker->dateTimeBetween('-30 years', 'now')->format('Y-m-d'),
                    'phone_number' => $this->faker->phoneNumber(),
                    'address' => $this->faker->address(),
                    'state' => $this->faker->state(),
                    'lga' => $this->faker->citySuffix(),
                    'blood_group' => $this->faker->randomElement(['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-']),
                    'religion' => $this->faker->randomElement(['Christianity', 'Islam', 'Traditional', 'Others']),
                    'qualifications' => $this->faker->randomElement(['SSCE', 'OND', 'HND', 'Degree', 'Masters']),
                    'bank_name' => $this->faker->randomElement(['First Bank Nigeria', 'GTBank', 'Access Bank', 'Zenith Bank', 'UBA']),
                    'bank_account_number' => $this->faker->bankAccountNumber(),
                    'nok_name' => $this->faker->name(),
                    'nok_phone_number' => $this->faker->phoneNumber(),
                    'nok_relationship' => $this->faker->randomElement(['Spouse', 'Parent', 'Sibling', 'Child', 'Other']),
                    'nok_address' => $this->faker->address(),
                    'passport' => strtoupper($this->faker->bothify('A########')),
        ];
    }
}
