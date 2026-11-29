import Shepherd from 'shepherd.js';
import {Welcome} from '@/Composable/StepsTour/1_WelcomeStep';
import {Register} from "@/Composable/StepsTour/2_Register_1_Step";
import {Units} from "@/Composable/StepsTour/3_Units_step";
import {Logout} from "@/Composable/StepsTour/5_Logout_step";
import {Login} from "@/Composable/StepsTour/6_Login_step";
import {Email} from "@/Composable/StepsTour/7_Email_step";
import axios from "axios";
import {Ref} from "vue";
import {showEmail, showLogin, showRegister} from "@/Composable/UseModal";
import {router, usePage} from "@inertiajs/vue3";

const PENDING_TOUR = "pendingStudentTour";

function CreateTour(isTourActive?: Ref<boolean>) {
    let running = false;
    let skippingFinish = false;
    let currentTour: Shepherd.Tour | null = null;

    function buildTour() {
        const tour = new Shepherd.Tour({
            useModalOverlay: true,
            defaultStepOptions: {
                classes: "shepherd-fancy tour-border bg-white p-6 rounded-2xl shadow-xl max-w-md text-base",
                scrollTo: {behavior: 'smooth', block: 'center'},
                cancelIcon: {enabled: true}
            }
        });

        tour.on('cancel', () => {
            void finishTour();
        });
        tour.on('complete', () => {
            void finishTour();
        });

        Welcome(tour);
        Register(tour);
        Units(tour);
        Logout(tour);
        Login(tour);
        Email(tour);

        return tour;
    }

    function dismissWithoutCleanup() {
        skippingFinish = true;
        running = false;
        currentTour?.cancel();
        currentTour = null;
    }

    async function finishTour() {
        if (skippingFinish) {
            skippingFinish = false;
            return;
        }
        if (!running) {
            return;
        }
        running = false;
        currentTour = null;
        if (isTourActive) {
            isTourActive.value = false;
        }
        showRegister.value = false;
        showLogin.value = false;
        showEmail.value = false;

        try {
            const response = await axios.delete(route("tour.deleteUser"));
            if (response.data?.logged_out) {
                window.location.reload();
            }
        } catch (error) {
            console.error("Error al cerrar el tour", error);
        }
    }

    async function begin(stepId?: string) {
        if (running) {
            return;
        }
        running = true;
        if (!stepId) {
            try {
                await axios.delete(route("tour.deleteUser"));
            } catch (error) {
                console.error("Error al limpiar el usuario de ejemplo", error);
            }
        }
        if (isTourActive) {
            isTourActive.value = true;
        }
        currentTour = buildTour();
        if (stepId) {
            currentTour.show(stepId);
        } else {
            currentTour.start();
        }
    }

    async function startTour() {
        const user = usePage().props.auth?.user;
        if (user) {
            sessionStorage.setItem(PENDING_TOUR, "welcome");
            router.post(route("logout"), {}, {
                onFinish: () => window.location.reload(),
            });
            return;
        }
        await begin();
    }

    function resumeTour(source: "mount" | "finish" = "mount") {
        const step = sessionStorage.getItem(PENDING_TOUR);
        if (!step) {
            return;
        }
        const waitsForReload = step === "welcome" || step === "step-login";
        if (waitsForReload !== (source === "mount")) {
            return;
        }
        sessionStorage.removeItem(PENDING_TOUR);
        if (running) {
            dismissWithoutCleanup();
        }
        void begin(step === "welcome" ? undefined : step);
    }

    return {startTour, resumeTour};
}

export default CreateTour
