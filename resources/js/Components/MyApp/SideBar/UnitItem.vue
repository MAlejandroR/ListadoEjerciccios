<script lang="ts">
export default { name: "UnitItem" };
</script>

<script setup lang="ts">

import {ref,  computed, watch} from "vue";
import ExerciseItem from "@/Components/MyApp/SideBar/ExerciseItem.vue";
import {router, usePage} from "@inertiajs/vue3";
import {Unit} from "@/Components/MyApp/types/Unit";
import {Exercise} from "@/Components/MyApp/types/Exercise";

const props = defineProps<{unit: Unit,nested?:boolean, exercises: Exercise[], practiced:number[], activeUnitIds?: number[], selectedExerciseId?: number | null}>();


const page = usePage();
const role = computed (()=>page.props.auth.role);
const configCourseId = computed(() => page.props.configCourseId);
const isActive = computed(() => (props.activeUnitIds ?? []).includes(props.unit.id));

const toggleCourseUnit = (event: Event) => {
    const active = (event.target as HTMLInputElement).checked;
    router.put(route("admin.config-course.units"), {
        unit_id: props.unit.id,
        active,
    }, { preserveScroll: true, preserveState: true });
};

const admin_unit=(id)=>{
    router.visit(`admin/units/${id}/edit`)
};

const admin_exercise=(id)=>{
    router.visit(`/admin/exercises/${id}/edit`);
}








const isOpen = ref(false);


//This sectio it is to management to shepherd and controle extenal to open and colose list of exercises
const open  = ()=>{
    console.log ("En UnitItem en Open");
    isOpen.value = true;
}
const close  = ()=>{
    isOpen.value = false;
}
//Para poder hacer cambiar el valor de isOpen desde fuera de este componente
defineExpose({
    open,
    close
})
const toggle = () => {
    isOpen.value = !isOpen.value;
}

//Recojo el evento generado por ExercisesItem y lo propago
const emit = defineEmits(['statement']);
const onStatement = (exercise) => {
    emit("statement", {
        ...exercise,
        unit: exercise.unit ?? {
            id: props.unit.id,
            title: props.unit.title,
            folder_name: props.unit.folder_name,
        },
    });
};
//
// console.log("En UnitItem");
// console.log(`Ejercicios: ${props.exercises}`);
watch(
    isOpen,
        (newValue)=>{
        console.log(`Is open chang to value ${newValue}`)
        });


const icon = props.unit.icon || "fa-solid fa-layer-group";
const hasChildren = computed(() => (props.unit.children?.length ?? 0) > 0);
</script>

<template>
    <div class="space-y-1" :class="nested ? 'pl-3' : ''" :id="`unit-${unit.id}`">
        <div
            class="bg-white shadow-sm rounded-xl p-1.5 border border-gray-100
               transition-transform transition-shadow duration-150 ease-out
               hover:shadow-md hover:-translate-y-0.5 hover:border-gray-200 cursor-pointer"
        >
            <h2 class="text-sm font-semibold text-gray-800 flex items-center gap-2 pb-1 mb-1">
                <i :class="icon"  class="text-blue-600"></i>
                {{ unit.title }}
                <i
                    v-if="role=='admin'"
                    @click.stop="admin_unit(unit.id)"
                    class="fa-solid fa-user-tie text-blue-600 hover:text-blue-800 cursor-pointer"
                    title="Editar unidad"
                ></i>
                <span class="ml-auto flex items-center gap-2">
                    <input
                        v-if="role=='admin'"
                        type="checkbox"
                        class="toggle toggle-xs toggle-primary"
                        :checked="isActive"
                        :disabled="!configCourseId"
                        :title="configCourseId ? 'Incluido en el curso que se está configurando' : 'Elige un curso arriba'"
                        @click.stop
                        @change="toggleCourseUnit"
                    />
                    <i :class="[
                    'flex items-center justify-center w-5 h-5 rounded-full text-gray-600 bg-gray-100 hover:bg-gray-200 cursor-pointer transition-all duration-200 shadow-sm',
                    isOpen ? 'fa-solid fa-sort-up py-[2px]' : 'fa-solid fa-sort-down -translate-y-[1px]'
                ]"
                       @click="toggle"
                    ></i>
                </span>


            </h2>
            <div v-if="isOpen && hasChildren" class="mt-1 space-y-1">
                <UnitItem
                    v-for="child in unit.children"
                    :key="child.id"
                    :unit="child"
                    :exercises="child.exercises ?? []"
                    :practiced="practiced"
                    :active-unit-ids="activeUnitIds"
                    :selected-exercise-id="selectedExerciseId"
                    nested
                    @statement="onStatement"
                />
            </div>
            <ol
                v-if="isOpen"
                class="list-decimal list-inside text-gray-700 space-y-0.5"
            >
                <li
                    v-for="exercise in exercises"
                    :key="exercise.id"
                    class="px-2 py-1 rounded-md bg-gray-50 shadow-sm
                       hover:bg-gray-100 hover:shadow-md transition-all duration-150 inline-flex w-full"
                >
                    {{ console.log(`unit id = ${unit.id}`) }}
                    <ExerciseItem
                        :practiced="practiced"
                        :exercise="exercise"
                        :selected="selectedExerciseId === exercise.id"
                        @statement="onStatement"
                    />
                </li>
            </ol>
        </div>
    </div>
</template>

<style scoped>

</style>
