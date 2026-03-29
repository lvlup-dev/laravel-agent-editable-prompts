<?php

use Inertia\Testing\AssertableInertia as Assert;
use LvlupDev\AgentEditablePrompts\Models\AgentPrompt;
use LvlupDev\AgentEditablePrompts\Services\AgentPromptService;

it('affiche la liste des prompts en Inertia', function () {
    AgentPrompt::factory()->create([
        'agent_slug' => 'test',
        'name' => 'N1',
        'content' => 'Hello',
        'priority' => 1,
    ]);

    $this->get(route(AgentPromptService::routeName('index')))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Vendor/AgentPrompts/Index')
            ->has('prompts', 1)
            ->where('prompts.0.name', 'N1'));
});

it('affiche le formulaire de création', function () {
    $this->get(route(AgentPromptService::routeName('create')))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Vendor/AgentPrompts/Create'));
});

it('enregistre un nouveau prompt', function () {
    $this->post(route(AgentPromptService::routeName('store')), [
        'agent_slug' => 'new-agent',
        'name' => 'Règles',
        'content' => 'Contenu',
        'priority' => 2,
    ])->assertRedirect(route(AgentPromptService::routeName('index')));

    expect(AgentPrompt::query()->where('agent_slug', 'new-agent')->exists())->toBeTrue();
});

it('met à jour un prompt existant', function () {
    $prompt = AgentPrompt::factory()->create([
        'agent_slug' => 'x',
        'name' => 'Old',
        'content' => 'c',
        'priority' => 0,
    ]);

    $this->patch(route(AgentPromptService::routeName('update'), ['agent_prompt' => $prompt]), [
        'agent_slug' => 'x',
        'name' => 'New',
        'content' => 'c2',
        'priority' => 3,
    ])->assertRedirect(route(AgentPromptService::routeName('index')));

    $prompt->refresh();
    expect($prompt->name)->toBe('New')
        ->and($prompt->priority)->toBe(3);
});

it('supprime un prompt', function () {
    $prompt = AgentPrompt::factory()->create();

    $this->delete(route(AgentPromptService::routeName('destroy'), ['agent_prompt' => $prompt]))
        ->assertRedirect(route(AgentPromptService::routeName('index')));

    expect(AgentPrompt::query()->find($prompt->id))->toBeNull();
});
