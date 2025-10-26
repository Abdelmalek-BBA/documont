// import HomeView from "../views/HomeView.vue";
// import RegisterView from "../views/Auth/RegisterView.vue";
// import LoginView from "../views/Auth/LoginView.vue";
// import { authStore  } from "@/stores/auth.js";

// import { createRouter, createWebHistory } from 'vue-router';

// const router = createRouter({
//   history: createWebHistory(import.meta.env.BASE_URL),
//   routes: [
//     {
//       path: '/',
//       name: 'home',
//       component: HomeView
//     },
//     {
//       path: "/register",
//       name: "register",
//       component: RegisterView,
//       meta: { guest: true },
//     },
//     {
//       path: "/login",
//       name: "login",
//       component: LoginView,
//       meta: { guest: true },
//     },
//   ]
// });
// router.beforeEach(async (to, from) => {
//   // const authStore = useAuthStore();
//   await authStore.getUser();

//   if (authStore.user && to.meta.guest) {
//     return { name: "home" };
//   }

//   if (!authStore.user && to.meta.auth) {
//     return { name: "login" };
//   }
//   if (to.meta.admin && authStore.role !== "admin") {
//     return { name: "home" };
//   }
//   if(to.meta.admin && authStore.role !== "editor"){
//     return { name: "home" };
//   }
// });

// export default router
import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import RegisterView from '../views/Auth/RegisterView.vue';
import LoginView from '../views/Auth/LoginView.vue';
import ManageUsers from '../views/Admin/ManageUsers.vue';
import ManageCategories from '../views/Admin/ManageCategories.vue';
import ManageDocuments from '../views/Admin/ManageDocuments.vue';
import CreateDocument from '../views/Admin/CreateDocument.vue';
import { authStore } from "@/stores/auth.js"; 

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView
    },
    {
      path: "/register",
      name: "register",
      component: RegisterView,
      meta: { guest: true },
    },
    {
      path: "/login",
      name: "login",
      component: LoginView,
      meta: { guest: true },
    },

        {
          path: "/users",
          name: "admin-users",
          component: ManageUsers,
          meta: { auth: true , admin: true },
        },
        {
          path: "/categories",
          name: "admin-categories",
          component: ManageCategories,
          meta: { auth: true , admin: true },
        },
        {
          path: "/documents",
          name: "admin-documents",
          component: ManageDocuments,
          meta: { auth: true , admin: true },
        },
        {
          path: "/CreateDocument",
          name: "CreateDocument",
          component: CreateDocument,
          meta: { auth: true  },
        },
        {
          path: '/documents',
          name: 'documents',
          component: () => import('@/views/Post/ShowDocuments.vue'), 
        },
      ],
    },
);

// Add navigation guards
router.beforeEach(async (to, from, next) => {
  const requiresAuth = to.matched.some(record => record.meta.requiresAuth);
  const isAdmin = to.matched.some(record => record.meta.admin);

  await authStore.getUser(); // Ensure the user is fetched before checking auth

  if (requiresAuth && !authStore.user) {
    next({ name: 'login' });
    
  } else if (isAdmin && authStore.role !== 'admin') {
    next({ name: 'home' });
  } else {
    next();
  }
});

export default router;
