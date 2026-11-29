<script setup lang="ts">
import {Menu, X} from "lucide-vue-next"; // icons mobile menu
import {computed, inject, onMounted, ref} from "vue";
import {usePage, router} from "@inertiajs/vue3";
import {logoutButton, registerButtonRef} from "@/Composable/UseModal";
import {useAuth} from "@/Composable/useAuth";
import type {Course} from "@/Components/MyApp/types/Course";


const props = defineProps<{ title: string }>();
const emit = defineEmits(["open-login", "open-register", "open-email"]);

const page = usePage();
const user = computed(() => page.props.auth?.user);
const role = computed(() => page.props.auth?.role);
const courses = computed(() => (page.props.courses ?? []) as Course[]);
const configCourseId = computed(() => String(page.props.configCourseId ?? ""));
const enrolledCourseName = computed(() => page.props.enrolledCourseName as string | null);

const selectCourse = (event: Event) => {
    const courseId = Number((event.target as HTMLSelectElement).value);
    if (!courseId) {
        return;
    }
    router.post(route("admin.config-course"), { course_id: courseId }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const logout_button = ref(null);
const startTour = inject<() => void>("startTour", () => {});

onMounted(() => {
    console.log(`En HeaderContent valor de logout_button ${logout_button.value}`);
        if (logout_button.value && logout_button.value.$el) {
            logoutButton.value = logout_button.value.$el;  // el input real
            console.log(`En HeaderContent Valor de logoutButton ${logoutButton}`);
        }else
            console.log(`En HeaderContent Sin valor  de logoutButton ${logoutButton}`);

    }

);

const {logout} = useAuth();


const mobileOpen = ref(false);
</script>

<template>
    <header class="bg-white border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between items-center">
            <!-- LEFT: Logo + Title -->
            <div class="flex items-center gap-3">
                <img src="/images/logo.png" class="h-10 w-auto" alt="Logo"/>

                <h1 class="text-xl md:text-2xl font-bold italic text-slate-800 whitespace-nowrap">
                    {{ title }}
                </h1>
            </div>

            <!-- RIGHT DESKTOP -->
            <div class="hidden md:flex items-center gap-2">

                <span v-if="role === 'student' && enrolledCourseName" class="text-sm text-slate-600">
                    {{ enrolledCourseName }}
                </span>

                <label v-if="role === 'admin'" class="flex items-center gap-2 text-sm text-slate-600">
                    Configurar
                    <select
                        :value="configCourseId"
                        class="max-w-xs rounded border border-slate-300 bg-white px-2 py-1 text-sm text-slate-800"
                        @change="selectCourse"
                    >
                        <option value="" disabled>Elige un curso</option>
                        <option v-for="course in courses" :key="course.id" :value="String(course.id)">
                            {{ course.name }}
                        </option>
                    </select>
                </label>

                <template v-if="user">
                    <span id="labelUserRegistred" data-user-label class="text-slate-600">{{ user.name }}</span>
                    <button
                        id="logout"
                        ref="logout_button"
                        @click="logout"
                        class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 mouse-pointer"
                    >
                        Logout
                    </button>
                </template>
                <template v-else>
                    <button
                        id="login"
                        @click="emit('open-login')"
                        class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700 cursor-pointer"
                    >
                        Login
                    </button>
                    <button
                        id="register"
                        @click="emit('open-register')"
                        class="px-3 py-1 rounded bg-slate-700 text-white hover:bg-slate-900  cursor-pointer"
                    >
                        Register
                    </button>

                </template>

                <button
                    id="email"
                    @click="emit('open-email')"
                    class="px-3 py-1 rounded bg-green-700 text-white hover:bg-red-700 cursor-pointer"
                >
                    Enviar Email
                </button>
                <button
                    id="startTour"
                    @click="startTour"
                    class="px-3 py-1 rounded
                     bg-green-700 text-white
                     hover:bg-red-700 cursor-pointer
                     active:bg-red-900"
                >
                    Inciar Tour
                </button>
            </div>

            <!-- RIGHT MOBILE: HAMBURGER -->
            <button
                class="md:hidden p-2 text-slate-700 hover:text-black cursor-pointer"
                @click="mobileOpen = !mobileOpen"
            >
                <component :is="mobileOpen ? X : Menu" class="w-6 h-6"/>
            </button>
        </div>

        <!-- MOBILE MENU -->
        <div
            v-if="mobileOpen"
            class="md:hidden border-t bg-white px-4 py-3"
        >
            <p v-if="role === 'student' && enrolledCourseName" class="mb-3 text-sm text-slate-600">
                {{ enrolledCourseName }}
            </p>

            <label v-if="role === 'admin'" class="mb-3 flex flex-col gap-1 text-sm text-slate-600">
                Configurar
                <select
                    :value="configCourseId"
                    class="w-full rounded border border-slate-300 bg-white px-2 py-2 text-sm text-slate-800"
                    @change="selectCourse"
                >
                    <option value="" disabled>Elige un curso</option>
                    <option v-for="course in courses" :key="course.id" :value="String(course.id)">
                        {{ course.name }}
                    </option>
                </select>
            </label>

            <template v-if="user">
                <div data-user-label class="mb-3 text-slate-600">{{ user.name }}</div>

                <button
                    @click="logout"
                    class="w-full mb-2 px-3 py-2 rounded bg-red-600 text-white hover:bg-red-700 cursor-pointer"
                >
                    Logout
                </button>

            </template>

            <template v-else>
                <button
                    @click="emit('open-login'); mobileOpen = false"
                    class="w-full mb-2 px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700"
                >
                    Login
                </button>
                <button
                    @click="emit('open-register'); mobileOpen = false"
                    class="w-full px-3 py-2 rounded bg-slate-700 text-white hover:bg-slate-900"
                >
                    Register
                </button>

            </template>

        </div>
    </header>
</template>
<style scoped>

</style>
