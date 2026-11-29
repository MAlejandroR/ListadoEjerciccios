import {router} from "@inertiajs/vue3";
import {tourStep} from "@/Composable/TourDSL";

export function Logout(tour: any) {
    tourStep(tour, "step-logout")
        .title("Logout")
        .text("Para salir de la aplicación.")
        .attachLater("#logout", "bottom")
        .offset(20)
        .next("Siguiente", () => {
            sessionStorage.setItem("pendingStudentTour", "step-login");
            router.post(route("logout"), {}, {
                onFinish: () => window.location.reload(),
            });
            return false;
        })
        .end()
}
