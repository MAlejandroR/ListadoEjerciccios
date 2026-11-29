import {nextTick} from "vue";
import {loginEmailRef} from "@/Composable/UseModal.js";
import {useCancelableTyping} from "@/Composable/UseCancelableTyping.js";
import {tourStep} from "@/Composable/TourDSL";

export function FillLoginEmail(tour: any) {
    const typing = useCancelableTyping();

    tourStep(tour, "fill-email-login")
        .title("Rellenando el login (email)")
        .text("El mismo email con el que te registraste.")
        .arrow(true)
        .back("Atrás", () => {
            typing.cancel();
            const input = loginEmailRef.value as HTMLInputElement | null;
            if (input) {
                input.value = "";
                input.dispatchEvent(new Event("input", {bubbles: true}));
                input.blur();
            }
        })
        .next()
        .beforeShow(async () => {
            await nextTick();
        })
        .attachLater(() => loginEmailRef.value as HTMLElement | null, "right")
        .offset(12)
        .onShow(async () => {
            typing.reset();
            await typing.typeInto(loginEmailRef.value as HTMLInputElement, "usuario_prueba@gmail.com", 60);
        })
        .end();
}
