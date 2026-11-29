import {nextTick} from "vue";
import {tourStep} from "@/Composable/TourDSL";
import {showLogin} from "@/Composable/UseModal";

export function ClickEmail(tour: any) {
    tourStep(tour, "step-email")
        .title("Contactar")
        .text("Puedes enviar un correo al profesor en cualquier momento, incluso sin iniciar sesión.")
        .beforeShow(async () => {
            showLogin.value = false;
            await nextTick();
        })
        .attachLater("#email", "bottom")
        .offset(20)
        .back("Atrás")
        .next("Siguiente")
        .end();
}
