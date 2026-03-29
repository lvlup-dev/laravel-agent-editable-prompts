<?php

namespace LvlupDev\AgentEditablePrompts\Services;

use Illuminate\Support\Collection;
use LvlupDev\AgentEditablePrompts\Models\AgentPrompt;

class AgentPromptService
{
    /**
     * Prompts for the given agent slug, ordered by configured priority direction then id.
     *
     * @return Collection<int, AgentPrompt>
     */
    public function segments(string $agentSlug): Collection
    {
        $direction = strtolower((string) config('agent-editable-prompts.priority_sort_direction', 'asc'));
        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        return AgentPrompt::query()
            ->where('agent_slug', $agentSlug)
            ->orderBy('priority', $direction)
            ->orderBy('id')
            ->get();
    }

    public function resolve(string $agentSlug): string
    {
        $separator = (string) config('agent-editable-prompts.concat_separator', "\n\n");

        return $this->segments($agentSlug)
            ->pluck('content')
            ->map(fn (mixed $content): string => trim((string) $content))
            ->filter()
            ->implode($separator);
    }

    public static function resourceRouteBase(): string
    {
        return 'agent-editable-prompts';
    }

    public static function routeName(string $action): string
    {
        $prefix = (string) config('agent-editable-prompts.route_name_prefix', '');

        return $prefix.self::resourceRouteBase().'.'.$action;
    }
}
