<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = config('agent-editable-prompts.table', 'agent_editable_prompts');

        Schema::create($table, function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('agent_slug');
            $blueprint->string('name');
            $blueprint->text('content');
            $blueprint->integer('priority')->default(0);
            $blueprint->timestamps();

            $blueprint->index(['agent_slug', 'priority']);
        });
    }

    public function down(): void
    {
        $table = config('agent-editable-prompts.table', 'agent_editable_prompts');

        Schema::dropIfExists($table);
    }
};
