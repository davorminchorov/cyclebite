<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating MenuDay instances in tests and seeders.
 *
 * @extends Factory<MenuDay>
 */
class MenuDayFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<MenuDay>
     */
    protected $model = MenuDay::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'cycle_menu_id' => CycleMenu::factory(),
            'day_number' => fake()->numberBetween(1, 7),
        ];
    }

    /**
     * Set the cycle menu for this day.
     */
    public function forCycleMenu(CycleMenu|string $cycleMenu): static
    {
        $cycleMenuId = $cycleMenu instanceof CycleMenu ? $cycleMenu->id : $cycleMenu;

        return $this->state(fn (array $attributes) => [
            'cycle_menu_id' => $cycleMenuId,
        ]);
    }

    /**
     * Set the day number.
     */
    public function dayNumber(int $dayNumber): static
    {
        return $this->state(fn (array $attributes) => [
            'day_number' => $dayNumber,
        ]);
    }

    /**
     * Create day 1.
     */
    public function day1(): static
    {
        return $this->dayNumber(1);
    }

    /**
     * Create day 2.
     */
    public function day2(): static
    {
        return $this->dayNumber(2);
    }

    /**
     * Create day 3.
     */
    public function day3(): static
    {
        return $this->dayNumber(3);
    }
}
