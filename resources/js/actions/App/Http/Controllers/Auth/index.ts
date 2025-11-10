import LoginController from './LoginController'
import RegisterController from './RegisterController'
import ForgotPasswordController from './ForgotPasswordController'
import ResetPasswordController from './ResetPasswordController'
import ConfirmPasswordController from './ConfirmPasswordController'
const Auth = {
    LoginController: Object.assign(LoginController, LoginController),
RegisterController: Object.assign(RegisterController, RegisterController),
ForgotPasswordController: Object.assign(ForgotPasswordController, ForgotPasswordController),
ResetPasswordController: Object.assign(ResetPasswordController, ResetPasswordController),
ConfirmPasswordController: Object.assign(ConfirmPasswordController, ConfirmPasswordController),
}

export default Auth