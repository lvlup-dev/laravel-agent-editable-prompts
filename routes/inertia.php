<?php

use Illuminate\Support\Facades\Route;
use LvlupDev\AgentEditablePrompts\Http\Controllers\AgentPromptController;
use LvlupDev\AgentEditablePrompts\Services\AgentPromptService;

$resource = AgentPromptService::resourceRouteBase();

Route::resource($resource, AgentPromptController::class)
    ->parameters([$resource => 'agent_prompt'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
