import HomeController from './HomeController'
import Client from './Client'
import Admin from './Admin'
import Auth from './Auth'
const Controllers = {
    HomeController: Object.assign(HomeController, HomeController),
Client: Object.assign(Client, Client),
Admin: Object.assign(Admin, Admin),
Auth: Object.assign(Auth, Auth),
}

export default Controllers