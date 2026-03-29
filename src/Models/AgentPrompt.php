<?php

namespace LvlupDev\AgentEditablePrompts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use LvlupDev\AgentEditablePrompts\Database\Factories\AgentPromptFactory;

/**
 * @property int $id
 * @property string $agent_slug
 * @property string $name
 * @property string $content
 * @property int $priority
 */
class AgentPrompt extends Model
{
    /** @use HasFactory<AgentPromptFactory> */
    use HasFactory;

    public function getTable(): string
    {
        return config('agent-editable-prompts.table', parent::getTable());
    }

    protected $fillable = [
        'agent_slug',
        'name',
        'content',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
        ];
    }

    protected static function newFactory(): AgentPromptFactory
    {
        return AgentPromptFactory::new();
    }
}
