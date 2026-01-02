import { createRouter, createWebHistory } from 'vue-router'
import Home from '../views/Home.vue'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'
import ForgotPassword from '../views/ForgotPassword.vue'
import ResetPassword from '../views/ResetPassword.vue'
import PostShow from '../views/PostShow.vue'
import MyPosts from '../views/MyPosts.vue'
import PostForm from '../views/PostForm.vue'

const routes = [
  { path: '/', component: Home },
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  { path: '/forgot-password', component: ForgotPassword },
  { path: '/reset-password/:token', component: ResetPassword, props: true },
  { path: '/posts/:id', component: PostShow, props: true },
  { path: '/my-posts', component: MyPosts },
  { path: '/posts/create', component: PostForm },
  { path: '/posts/:id/edit', component: PostForm, props: true }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Guard for auth routes (example for my-posts, postform)
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  const requiresAuth = ['/my-posts', '/posts/create', '/posts/:id/edit'].some(path => to.path.startsWith(path) || to.path === path)
  if (requiresAuth && !token) {
    next('/login')
  } else {
    next()
  }
})

export default router