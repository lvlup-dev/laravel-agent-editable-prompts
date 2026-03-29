<?php

namespace LvlupDev\AgentEditablePrompts\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use LvlupDev\AgentEditablePrompts\Models\AgentPrompt;

/**
 * @extends Factory<AgentPrompt>
 */
class AgentPromptFactory extends Factory
{
    protected $model = AgentPrompt::class;

    public function definition(): array
    {
        return [
            'agent_slug' => fake()->unique()->slug(2),
            'name' => fake()->sentence(3),
            'content' => fake()->paragraphs(2, true),
            'priority' => fake()->numberBetween(0, 100),
        ];
    }
}
