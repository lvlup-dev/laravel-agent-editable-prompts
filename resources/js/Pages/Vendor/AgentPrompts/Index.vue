<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    prompts: {
        type: Array,
        required: true,
    },
    urls: {
        type: Object,
        required: true,
    },
});

function preview(content) {
    if (content.length <= 100) {
        return content;
    }
    return `${content.slice(0, 100)}…`;
}

function deletePrompt(prompt) {
    if (!confirm(`Supprimer le prompt « ${prompt.name} » ?`)) {
        return;
    }
    router.delete(prompt.urls.destroy);
}
</script>

<template>
    <Head title="Prompts agent" />

    <div class="agent-editable-prompts agent-editable-prompts-index">
        <div class="agent-editable-prompts-header">
            <h1>Prompts agent</h1>
            <Link :href="urls.create" class="agent-editable-prompts-btn-primary">
                Nouveau prompt
            </Link>
        </div>

        <div v-if="prompts.length === 0" class="agent-editable-prompts-empty">
            <p class="agent-editable-prompts-empty-title">Aucun prompt</p>
            <p class="agent-editable-prompts-empty-hint">
                Créez un prompt ou importez vos données.
            </p>
        </div>

        <div v-else class="agent-editable-prompts-table-wrap">
            <table class="agent-editable-prompts-table">
                <thead>
                    <tr>
                        <th>Priorité</th>
                        <th>Agent</th>
                        <th>Nom</th>
                        <th>Aperçu</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="prompt in prompts" :key="prompt.id">
                        <td class="agent-editable-prompts-num">
                            {{ prompt.priority }}
                        </td>
                        <td class="agent-editable-prompts-mono">
                            {{ prompt.agent_slug }}
                        </td>
                        <td>{{ prompt.name }}</td>
                        <td class="agent-editable-prompts-preview">
                            {{ preview(prompt.content) }}
                        </td>
                        <td class="agent-editable-prompts-actions">
                            <Link
                                :href="prompt.urls.edit"
                                class="agent-editable-prompts-link"
                            >
                                Modifier
                            </Link>
                            <button
                                type="button"
                                class="agent-editable-prompts-btn-danger"
                                @click="deletePrompt(prompt)"
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
