import {MainLogin} from "@/Composable/StepsTour/03_Login/01_MainLogin";
import {OpenMenuLogin} from "@/Composable/StepsTour/03_Login/03_OpenMenuLogin";
import {FillLoginEmail} from "@/Composable/StepsTour/03_Login/FillField/01_FillLoginEmail";
import {FillLoginPassword} from "@/Composable/StepsTour/03_Login/FillField/02_FillLoginPassword";
import {PressSubmitLogin} from "@/Composable/StepsTour/03_Login/FillField/03_PressSubmitLogin";
import {LoggedIn} from "@/Composable/StepsTour/03_Login/05_LoggedIn";

export function Login (tour: any){
    MainLogin(tour);
    OpenMenuLogin(tour);
    FillLoginEmail(tour);
    FillLoginPassword(tour);
    PressSubmitLogin(tour);
    LoggedIn(tour);
}
