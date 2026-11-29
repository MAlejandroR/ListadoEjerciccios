import {nextTick} from "vue";
import {loginPasswordRef} from "@/Composable/UseModal.js";
import {useCancelableTyping} from "@/Composable/UseCancelableTyping.js";
import {tourStep} from "@/Composable/TourDSL";

export function FillLoginPassword(tour: any) {
    const typing = useCancelableTyping();

    tourStep(tour, "fill-password-login")
        .title("Rellenando el login (contraseña)")
        .text("La misma contraseña del registro.")
        .arrow(true)
        .back("Atrás", () => {
            typing.cancel();
            const input = loginPasswordRef.value as HTMLInputElement | null;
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
        .attachLater(() => loginPasswordRef.value as HTMLElement | null, "right")
        .offset(12)
        .onShow(async () => {
            typing.reset();
            await typing.typeInto(loginPasswordRef.value as HTMLInputElement, "12345678", 60);
        })
        .end();
}
