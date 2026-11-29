<script setup lang="ts">
import {ref, defineProps, computed, inject, provide} from "vue";
import {router, usePage} from "@inertiajs/vue3";
import {Exercise} from "@/Components/MyApp/types/Exercise.js";


//Para ver si soy o no admin
const page = usePage();
const role = computed (()=>page.props.auth.role);



const admin_exercise=(id)=>{
    router.visit(`/admin/exercises/${id}/edit`);
}

const toggleSource = () => {
    router.put(route("exercises.source", props.exercise.id), {}, {
        preserveScroll: true,
        preserveState: true,
    });
};




const props = defineProps<{exercise:Exercise,  practiced:number[], selected?: boolean}>()

const isPracticed = computed(() =>
    props.practiced?.includes(props.exercise.id)
);
const sourceVisible = computed(() => Boolean(props.exercise.show_source));

const demoPracticed = ref<boolean>(false);
//Si algún componente externo ha modificado esta variable, tomo su valor (no su copia),
//Si no tomo false
/*
* 1. provide → “comparto algo” (Un componente padre)
  2. Inject → “uso eso que compartieron” (Un componente profundo)
* */
const isTourActive = inject("isTourActive", false);

const changeSelected=()=>{

}
const togglePracticed = (event: Event) => {
    console.log ("Cambiando valor en servidor");
    const target = event.target as HTMLInputElement;
    router.post(
        route("exercises.practice", props.exercise.id),
        { practiced: target.checked },
        { preserveScroll: true, preserveState: true }
    );
};

const onChange=(e)=> {
    if (isTourActive?.value) {
        demoPracticed.value = e.target.checked
        return;
    }
    togglePracticed(e);
}



const exercise = props.exercise;

const emit = defineEmits(['statement']);

const sendStatement = ()=>{
    console.log("En ExerciseItem enviando evento")
    console.log(exercise)
    emit("statement", props.exercise);
};



</script>

<template>
    <div
        class="flex items-center gap-2 text-sm text-gray-700
           px-2 py-1 rounded-md border
           transition-all duration-150 cursor-pointer"
        :class="selected
            ? 'bg-blue-50 border-blue-400 shadow-sm'
            : 'bg-white border-gray-200 hover:bg-gray-50 hover:border-gray-300 hover:shadow-sm'"
        :id="`exercise-box-${exercise.id}`"
        @click="sendStatement"
    >
        <!-- Checkbox estudiante -->
        <input
            v-if="role === 'student'"
            type="checkbox"
            :id="`exercise-${exercise.id}`"
            :checked="isTourActive ? demoPracticed : isPracticed"
            class="checkbox checkbox-secondary scale-50"
            @click.stop
            @change="onChange"
        />

        <!-- Título -->
        <span class="leading-tight" >
        {{ exercise.exercise_title }}
    </span>

        <i
            v-if="role==='admin'"
            class="ml-auto cursor-pointer"
            :class="sourceVisible ? 'fa-solid fa-eye text-blue-600' : 'fa-solid fa-eye-slash text-red-600'"
            :title="sourceVisible ? 'El código fuente se puede ver' : 'El código fuente está oculto'"
            @click.stop="toggleSource"
        ></i>

        <!-- Botón admin -->
        <i
            v-if="role==='admin'"
            @click.stop="admin_exercise(exercise.id)"
            class="fa-solid fa-user-tie text-blue-600 hover:text-blue-800 cursor-pointer"
            title="Editar ejercicio"
        ></i>
    </div>
<!--            <span class="italic text-sm text-gray-500">{{exercise.exercise_title}}</span>-->
</template>

<style scoped>

</style>
