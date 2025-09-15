import Login from '../views/Login.vue'
import Users from '../views/Users.vue'
import Tasks from '../views/Tasks.vue'

export default [
  { path: '/', component: Login },
  { path: '/usuarios', component: Users },
  { path: '/tareas', component: Tasks },
]
