import {nextTick} from "vue";
import {loginButtonRef} from "@/Composable/UseModal.js";
import {tourStep} from "@/Composable/TourDSL";

export function PressSubmitLogin(tour: any) {
    tourStep(tour, "fill-login-submit")
        .title("Entramos")
        .text("Con esas credenciales iniciamos sesión.")
        .arrow(true)
        .back("Atrás")
        .next("Siguiente", () => {
            const btn = loginButtonRef.value as HTMLButtonElement | null;
            sessionStorage.setItem("pendingStudentTour", "step-logged-in");
            btn?.closest("form")?.requestSubmit();
            return false;
        })
        .beforeShow(async () => {
            await nextTick();
        })
        .attachLater(() => loginButtonRef.value as HTMLElement | null, "top")
        .offset(12)
        .end();
}
