import {tourStep} from "@/Composable/TourDSL";
import {sidebarExercisesRef} from "@/Composable/UseModal";

const firstExerciseBox = () =>
    document.querySelector("#unit-1 [id^='exercise-box-']") as HTMLElement | null;

export function MarkExercisesAsPracticed(tour: any) {
    tourStep(tour, "step-exercise")
        .title("Ejercicios")
        .text("Podremos marcar ejercicios como realizados.<br />" +
            "Esto se guardará y la próxima conexión los veremos marcados.")
        .beforeShow(async () => {
            sidebarExercisesRef.value?.openFirstUnit();
            await new Promise((resolve) => setTimeout(resolve, 250));
            const box = firstExerciseBox();
            const checkbox = box?.querySelector("input[type='checkbox']") as HTMLInputElement | null;
            if (checkbox && !checkbox.checked) {
                checkbox.click();
            }
            box?.classList.add("exercise-highlight");
        })
        .attachLater(() => firstExerciseBox(), "right")
        .offset(12)
        .onHide(() => {
            document
                .querySelectorAll(".exercise-highlight")
                .forEach((el) => el.classList.remove("exercise-highlight"));
        })
        .next("Siguiente")
        .back("Atrás")
        .end()
}
