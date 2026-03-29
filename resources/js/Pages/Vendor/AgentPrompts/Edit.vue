<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    prompt: {
        type: Object,
        required: true,
    },
    urls: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    agent_slug: props.prompt.agent_slug,
    name: props.prompt.name,
    content: props.prompt.content,
    priority: props.prompt.priority,
});

function submit() {
    form.patch(props.urls.update);
}
</script>

<template>
    <Head :title="`Modifier — ${prompt.name}`" />

    <div class="agent-editable-prompts agent-editable-prompts-form-page">
        <h1>{{ prompt.name }}</h1>

        <form class="agent-editable-prompts-form" @submit.prevent="submit">
            <div class="agent-editable-prompts-field">
                <label for="agent_slug">Slug agent</label>
                <input
                    id="agent_slug"
                    v-model="form.agent_slug"
                    type="text"
                    class="agent-editable-prompts-input agent-editable-prompts-mono"
                />
                <p v-if="form.errors.agent_slug" class="agent-editable-prompts-error">
                    {{ form.errors.agent_slug }}
                </p>
            </div>

            <div class="agent-editable-prompts-row">
                <div class="agent-editable-prompts-field agent-editable-prompts-field-grow">
                    <label for="name">Nom</label>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        class="agent-editable-prompts-input"
                    />
                    <p v-if="form.errors.name" class="agent-editable-prompts-error">
                        {{ form.errors.name }}
                    </p>
                </div>
                <div class="agent-editable-prompts-field">
                    <label for="priority">Priorité</label>
                    <input
                        id="priority"
                        v-model.number="form.priority"
                        type="number"
                        min="0"
                        class="agent-editable-prompts-input agent-editable-prompts-input-narrow"
                    />
                    <p v-if="form.errors.priority" class="agent-editable-prompts-error">
                        {{ form.errors.priority }}
                    </p>
                </div>
            </div>

            <div class="agent-editable-prompts-field">
                <label for="content">Contenu</label>
                <textarea
                    id="content"
                    v-model="form.content"
                    rows="16"
                    class="agent-editable-prompts-textarea"
                />
                <p v-if="form.errors.content" class="agent-editable-prompts-error">
                    {{ form.errors.content }}
                </p>
            </div>

            <div class="agent-editable-prompts-form-actions">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="agent-editable-prompts-btn-primary"
                >
                    Enregistrer
                </button>
                <a :href="urls.index" class="agent-editable-prompts-btn-secondary">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</template>
