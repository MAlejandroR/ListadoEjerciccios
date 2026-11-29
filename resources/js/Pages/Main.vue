<script setup lang="ts">
import SidebarExercises from "@/Components/MyApp/SidebarExercises.vue";
import HeaderContent from "@/Components/Layouts/HeaderContent.vue";
import FooterContent from "@/Components/Layouts/FooterContent.vue";
import StatementExercise from "@/Components/MyApp/Main/StatementExercise.vue";
import ExecutionExercise from "@/Components/MyApp/Main/ExecutionExercise.vue";
import ModalLogin from "@/Components/Modal/ModalLogin.vue";
import ModalEmail from "@/Components/Modal/ModalEmail.vue";
import ModalRegister from "@/Components/Modal/ModalRegister.vue";
import {computed, onMounted, onUnmounted, provide, ref, watch} from "vue";

import type {Unit} from "@/Components/MyApp/types/Unit";
import type {Exercise} from "@/Components/MyApp/types/Exercise";
import type {Course} from "@/Components/MyApp/types/Course";

import {showEmail, showLogin, showRegister} from "@/Composable/UseModal";
import CreateTour from "@/Composable/CreateTour";
import {router} from "@inertiajs/vue3";


const props = defineProps<{
    units: Unit[];
    exercises: Exercise[];
    courses: Course[];
    practiced: number[];
    activeUnitIds: number[];
}>();

const isTourActive = ref<boolean>(false);

const {startTour, resumeTour} = CreateTour(isTourActive)

provide("isTourActive", isTourActive);
provide("startTour", startTour);

onMounted(() => resumeTour("mount"));
const stopResume = router.on("finish", () => resumeTour("finish"));
onUnmounted(() => stopResume());

const sidebarRef = ref(null);


// //MRM ????? i believe these events are  never  invoke
// onMounted(()=>{
//     window.addEventListener('open-register-modal',()=>showRegister.value=true);
//     window.addEventListener('hidden-register-modal',()=>showRegister.value=false)
//     if (sidebarRef.value && sidebarRef.value.$el) {
//             sidebarExercisesRef.value = sidebarRef.value.$el;  // el input real
//         }
//     sidebarExercisesRef.value=sidebarRef.value
// });

const handleLoginSuccess = () => {
    showLogin.value = false
    // router.reload({
    //     only: ["units", "exercises", "practiced", "dir"]
    // });
}
const selectedExerciseId = ref<number | null>(null);

const withUnit = (exercise: Exercise, unit: Unit): Exercise => ({
    ...exercise,
    unit: exercise.unit ?? {
        id: unit.id,
        title: unit.title,
        folder_name: unit.folder_name,
    },
});

const findExercise = (unit: Unit, id: number): Exercise | null => {
    const own = unit.exercises?.find((exercise) => exercise.id === id);
    if (own) {
        return withUnit(own, unit);
    }
    for (const child of unit.children ?? []) {
        const nested = findExercise(child, id);
        if (nested) {
            return nested;
        }
    }
    return null;
};

const selectedExercise = computed(() => {
    if (selectedExerciseId.value == null) {
        return null;
    }
    for (const unit of props.units ?? []) {
        const found = findExercise(unit, selectedExerciseId.value);
        if (found) {
            return found;
        }
    }
    return null;
});

const showStatement = (exercise: Exercise) => {
    selectedExerciseId.value = exercise.id;
};

const executionOpen = ref(false);

watch(selectedExerciseId, () => {
    executionOpen.value = false;
});
</script>

<template>
    <div class="flex flex-col min-h-screen bg-gray-50">

        <!-- TOP BAR Filament-like -->
        <header class="bg-white border-b border-gray-200 shadow-sm">
            <HeaderContent
                title="Listado de Ejercicios de PHP"
                @open-register="showRegister = true"
                @open-login="showLogin = true"
                @open-email="showEmail = true"
            />

        </header>

        <div class="flex flex-1 overflow-hidden">

            <!-- Sidebar -->
            <SidebarExercises
                ref="sidebarRef"
                :units="units"
                :exercises="exercises"
                :practiced="practiced"
                :active-unit-ids="activeUnitIds"
                :selected-exercise-id="selectedExerciseId"
                @statement="showStatement"
            />

            <!-- MAIN CONTENT Filament-style -->
            <main class="flex-1 overflow-auto p-6">
                <div class="space-y-6">
                    <!-- ENUNCIADO --->
                    <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Enunciado</h2>
                        <StatementExercise :exercise="selectedExercise"/>
                    </section>

                    <!-- EJECUCIÓN --->

                    <section class="bg-white border border-gray-200 rounded-xl shadow-sm">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between gap-3 p-6 text-left cursor-pointer hover:bg-gray-100  transition-colors rounded-md p-2"
                            :aria-expanded="executionOpen"
                            @click="executionOpen = !executionOpen">
                            <h2 class="text-lg font-semibold text-gray-800
                           ">
                            Ver <strong>Ejecución</strong>
                        </h2>
                            <i
                                class="fa-solid text-gray-500"
                                :class="executionOpen ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                        </button>
                        <div v-if="executionOpen" class="px-6 pb-6">
                            <ExecutionExercise :exercise="selectedExercise"/>
                        </div>
                    </section>

                </div>

            </main>

        </div>

        <!-- FOOTER -->
        <FooterContent/>

        <!-- Modales -->
        <ModalEmail title="Enviar Correo" :show="showEmail" @close="showEmail = false"/>
        <ModalLogin title="Login" :show="showLogin" @success="handleLoginSuccess" @close="showLogin = false"/>
        <ModalRegister title="Resgistrarse" :show="showRegister" :courses="courses" @close="showRegister =false"/>
    </div>
</template>
