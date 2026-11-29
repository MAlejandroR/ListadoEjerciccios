import {nextTick} from "vue";
import {tourStep} from "@/Composable/TourDSL";
import {showEmail, showLogin} from "@/Composable/UseModal";

export function FormEmail(tour: any) {
    tourStep(tour, "step-email-form")
        .title("Contactar")
        .text("Desde aquí escribes el mensaje para el profesor.")
        .beforeShow(async () => {
            showLogin.value = false;
            showEmail.value = true;
            await nextTick();
            await new Promise((resolve) => setTimeout(resolve, 200));
        })
        .attachLater("#tour-email-form", "left")
        .offset(16)
        .back("Atrás", () => {
            showEmail.value = false;
        })
        .next("Siguiente", () => {
            showEmail.value = false;
        })
        .end();
}
