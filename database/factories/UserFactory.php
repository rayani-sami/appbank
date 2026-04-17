<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nom'               => fake()->lastName(),
            'prenom'            => fake()->firstName(),
            'email'             => fake()->unique()->safeEmail(),
            'telephone'         => '+216 ' . fake()->numerify('## ### ###'),
            'cin'               => fake()->unique()->numerify('########'),
            'adresse'           => fake()->address(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'role'              => 'client',
            'statut'            => 'actif',
            'remember_token'    => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'admin']);
    }

    public function agent(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'agent']);
    }

    public function bloque(): static
    {
        return $this->state(fn (array $attributes) => ['statut' => 'bloque']);
    }
}
