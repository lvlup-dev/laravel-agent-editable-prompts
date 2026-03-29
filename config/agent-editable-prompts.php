<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Database table
    |--------------------------------------------------------------------------
    */
    'table' => env('AGENT_EDITABLE_PROMPTS_TABLE', 'agent_editable_prompts'),

    /*
    |--------------------------------------------------------------------------
    | Concatenation when resolving prompts for an agent slug
    |--------------------------------------------------------------------------
    */
    'concat_separator' => env('AGENT_EDITABLE_PROMPTS_SEPARATOR', "\n\n"),

    /*
    |--------------------------------------------------------------------------
    | Sort direction for priority when resolving (asc = lower first)
    |--------------------------------------------------------------------------
    */
    'priority_sort_direction' => env('AGENT_EDITABLE_PROMPTS_PRIORITY_SORT', 'asc'),

    /*
    |--------------------------------------------------------------------------
    | HTTP routes (Inertia CRUD)
    |--------------------------------------------------------------------------
    */
    'register_routes' => env('AGENT_EDITABLE_PROMPTS_REGISTER_ROUTES', true),

    'middleware' => array_values(array_filter(array_map('trim', explode(',', (string) env('AGENT_EDITABLE_PROMPTS_MIDDLEWARE', 'web'))))),

    'route_prefix' => env('AGENT_EDITABLE_PROMPTS_ROUTE_PREFIX', ''),

    'route_name_prefix' => env('AGENT_EDITABLE_PROMPTS_ROUTE_NAME_PREFIX', ''),

];
