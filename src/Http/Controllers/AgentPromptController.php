<?php

namespace LvlupDev\AgentEditablePrompts\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;
use LvlupDev\AgentEditablePrompts\Http\Requests\StoreAgentPromptRequest;
use LvlupDev\AgentEditablePrompts\Http\Requests\UpdateAgentPromptRequest;
use LvlupDev\AgentEditablePrompts\Models\AgentPrompt;
use LvlupDev\AgentEditablePrompts\Services\AgentPromptService;

class AgentPromptController extends Controller
{
    public function index(): Response
    {
        $prompts = AgentPrompt::query()
            ->select(['id', 'agent_slug', 'name', 'content', 'priority'])
            ->orderBy('agent_slug')
            ->orderBy('priority')
            ->orderBy('id')
            ->get()
            ->map(fn (AgentPrompt $prompt) => [
                'id' => $prompt->id,
                'agent_slug' => $prompt->agent_slug,
                'name' => $prompt->name,
                'content' => $prompt->content,
                'priority' => $prompt->priority,
                'urls' => [
                    'edit' => route(AgentPromptService::routeName('edit'), ['agent_prompt' => $prompt]),
                    'destroy' => route(AgentPromptService::routeName('destroy'), ['agent_prompt' => $prompt]),
                ],
            ])
            ->values();

        return Inertia::render('Vendor/AgentPrompts/Index', [
            'prompts' => $prompts,
            'urls' => [
                'index' => route(AgentPromptService::routeName('index')),
                'create' => route(AgentPromptService::routeName('create')),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Vendor/AgentPrompts/Create', [
            'urls' => [
                'index' => route(AgentPromptService::routeName('index')),
                'store' => route(AgentPromptService::routeName('store')),
            ],
        ]);
    }

    public function store(StoreAgentPromptRequest $request): RedirectResponse
    {
        AgentPrompt::query()->create($request->validated());

        return redirect()->route(AgentPromptService::routeName('index'));
    }

    public function edit(AgentPrompt $agent_prompt): Response
    {
        return Inertia::render('Vendor/AgentPrompts/Edit', [
            'prompt' => $agent_prompt->only(['id', 'agent_slug', 'name', 'content', 'priority']),
            'urls' => [
                'index' => route(AgentPromptService::routeName('index')),
                'update' => route(AgentPromptService::routeName('update'), ['agent_prompt' => $agent_prompt]),
            ],
        ]);
    }

    public function update(UpdateAgentPromptRequest $request, AgentPrompt $agent_prompt): RedirectResponse
    {
        $agent_prompt->update($request->validated());

        return redirect()->route(AgentPromptService::routeName('index'));
    }

    public function destroy(AgentPrompt $agent_prompt): RedirectResponse
    {
        $agent_prompt->delete();

        return redirect()->route(AgentPromptService::routeName('index'));
    }
}
