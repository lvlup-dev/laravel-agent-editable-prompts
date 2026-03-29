<?php

use LvlupDev\AgentEditablePrompts\Models\AgentPrompt;
use LvlupDev\AgentEditablePrompts\Services\AgentPromptService;

it('renvoie une chaîne vide lorsqu’aucun prompt ne correspond au slug', function () {
    $service = app(AgentPromptService::class);

    expect($service->resolve('missing-agent'))->toBe('');
});

it('concatène les contenus triés par priorité ascendante puis id', function () {
    config(['agent-editable-prompts.priority_sort_direction' => 'asc']);
    config(['agent-editable-prompts.concat_separator' => '|']);

    AgentPrompt::factory()->create([
        'agent_slug' => 'a',
        'content' => 'second',
        'priority' => 10,
    ]);
    AgentPrompt::factory()->create([
        'agent_slug' => 'a',
        'content' => 'first',
        'priority' => 5,
    ]);

    $service = app(AgentPromptService::class);

    expect($service->resolve('a'))->toBe('first|second');
});

it('respecte le tri descendant quand configuré', function () {
    config(['agent-editable-prompts.priority_sort_direction' => 'desc']);
    config(['agent-editable-prompts.concat_separator' => "\n"]);

    AgentPrompt::factory()->create([
        'agent_slug' => 'b',
        'content' => 'low',
        'priority' => 1,
    ]);
    AgentPrompt::factory()->create([
        'agent_slug' => 'b',
        'content' => 'high',
        'priority' => 99,
    ]);

    $service = app(AgentPromptService::class);

    expect($service->resolve('b'))->toBe("high\nlow");
});

it('segments retourne les modèles triés par priorité puis id', function () {
    config(['agent-editable-prompts.priority_sort_direction' => 'asc']);

    $second = AgentPrompt::factory()->create([
        'agent_slug' => 'c',
        'content' => 'second',
        'priority' => 10,
    ]);
    $first = AgentPrompt::factory()->create([
        'agent_slug' => 'c',
        'content' => 'first',
        'priority' => 5,
    ]);

    $service = app(AgentPromptService::class);
    $segments = $service->segments('c');

    expect($segments)->toHaveCount(2)
        ->and($segments->first()->id)->toBe($first->id)
        ->and($segments->last()->id)->toBe($second->id);
});
