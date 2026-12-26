<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{ projects: any[] }>();

const page = usePage();
const editing = ref<any>(null);
const formKey = ref(0);

function reset() {
    editing.value = null;
    formKey.value++;
}

function edit(project: any) {
    editing.value = project;
    formKey.value++;
}

function save(data: any) {
    const options = { onSuccess: reset };

    if (editing.value) {
        router.put(`/manage/projects/${editing.value.id}`, data, options);
    } else {
        router.post('/manage/projects', data, options);
    }
}

function destroy(id: number) {
    if (confirm('Delete this project?')) {
        router.delete(`/manage/projects/${id}`, { onSuccess: reset });
    }
}
</script>

<template>
    <div class="grid gap-8 p-4 md:grid-cols-2">
        <div>
            <p v-for="error in page.props.errors" :key="String(error)" class="text-red-600">
                {{ error }}
            </p>

            <FormKit
                :key="formKey"
                type="form"
                :value="{ ...editing }"
                :submit-label="editing ? 'Update Project' : 'Add Project'"
                @submit="save"
            >
                <FormKit type="text" name="title" label="Title" />
                <FormKit type="textarea" name="description" label="Description" />
                <FormKit type="text" name="category" label="Category" />
                <FormKit type="text" name="project_url" label="Project URL" />
                <FormKit type="text" name="image" label="Image path" />
                <FormKit type="text" name="tech" label="Technologies" />
            </FormKit>

            <button v-if="editing" @click="reset">Cancel</button>
        </div>

        <ul class="space-y-3">
            <li v-for="project in projects" :key="project.id" class="rounded-lg border p-4">
                <h3 class="font-bold">{{ project.title }}</h3>
                <p>{{ project.category }}</p>
                <button class="mr-4" @click="edit(project)">Edit</button>
                <button class="text-red-600" @click="destroy(project.id)">Delete</button>
            </li>
        </ul>
    </div>
</template>