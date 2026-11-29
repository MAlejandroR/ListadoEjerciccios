import {tourStep} from "@/Composable/TourDSL";
import {showLogin} from "@/Composable/UseModal";

function visibleUserLabel(): HTMLElement | null {
    const nodes = document.querySelectorAll<HTMLElement>("[data-user-label]");
    for (const node of nodes) {
        const rect = node.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0) {
            return node;
        }
    }
    return null;
}

export function LoggedIn(tour: any) {
    tourStep(tour, "step-logged-in")
        .title("Sesión iniciada")
        .text("Ya estás dentro. En la cabecera aparece tu nombre y, a su lado, Logout.")
        .arrow(true)
        .offset(20)
        .beforeShow(async () => {
            showLogin.value = false;
            for (let attempt = 0; attempt < 30; attempt++) {
                if (visibleUserLabel()) {
                    return;
                }
                await new Promise((resolve) => setTimeout(resolve, 50));
            }
        })
        .attachLater(() => visibleUserLabel(), "bottom")
        .next("Siguiente")
        .end();
}
