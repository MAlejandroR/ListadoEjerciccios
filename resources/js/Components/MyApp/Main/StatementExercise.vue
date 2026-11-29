<script setup lang="ts">
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import type { Exercise } from "@/Components/MyApp/types/Exercise";

const props = defineProps<{ exercise: Exercise | null }>();
const page = usePage();

const statementUrl = computed(() => {
    const base = String(page.props.statementBaseUrl ?? "").replace(/\/$/, "");
    const unit = props.exercise?.unit?.folder_name;
    const folder = props.exercise?.folder_name;

    if (!base || !unit || !folder) {
        return null;
    }

    return `${base}/temas/${unit}/${folder}/enunciado.html`;
});
</script>

<template>
    <iframe
        v-if="statementUrl"
        :src="statementUrl"
        class="w-full rounded border h-[calc(100vh-20rem)] min-h-64"
        title="Enunciado del ejercicio"
    ></iframe>
    <p v-else class="text-gray-500">Elige un ejercicio para ver el enunciado.</p>
</template>
