<!-- <script setup>
import { RouterLink, RouterView } from 'vue-router';
import { authStore } from '@/stores/auth.js'; // Import your auth store

const store = authStore; // Reference the reactive store

// Function to handle logout
const logout = async () => {
  await store.logout(); // Call the logout function
};
</script>

<template>
  <header>
    <div class="wrapper">
      <nav>
        <RouterLink :to="{ name: 'home' }" class="nav-link">Home</RouterLink>

        <div v-if="store.user"> 
          <form @submit.prevent="logout">
            <button class="nav-link">Logout</button>
          </form>
          <router-link :to="{ name: 'documents' }" >Documents</router-link>

        </div>
        <div v-else> 
          <RouterLink :to="{ name: 'login' }" class="nav-link">Login</RouterLink>
          <RouterLink :to="{ name: 'register' }" class="nav-link">Register</RouterLink>
        </div>
      </nav>
    </div>
    
  </header>

  <RouterView />
</template> -->
<script setup>
import { authStore } from '@/stores/auth.js';
import { useRouter , RouterLink , RouterView} from 'vue-router';


const store = authStore;
// const router = useRouter();

// Fetch the user info when App.vue is loaded
const logout = async () => {
  await store.logout(); // Call the logout function
};
// If the user is an admin, redirect to the admin dashboard
// if (store.role === 'admin') {
//   router.push({ name: 'admin' });
// }
</script>
<template>
  <!-- Conditionally render the main app content for non-admin users -->
  <nav class="navbar">
    <!-- Links for admin users -->
    <div v-if="store.role === 'admin'" class="nav-links">
      <RouterLink :to= "{ name :'admin-users'}"class="nav-link">Manage Users</RouterLink>
      <RouterLink :to= "{ name :'admin-categories'}" class="nav-link">Manage Categories</RouterLink>
      <RouterLink :to= "{ name :'admin-documents'}" class="nav-link">Manage Documents</RouterLink>
      <RouterLink :to= "{ name :'CreateDocument'}" class="nav-link">Create Document</RouterLink>
    </div>

    <!-- Common links for all users (Home, Logout) -->
    <div class="nav-right">
      <RouterLink v-if="store.role === 'user'" :to="{ name: 'home' }" class="nav-link">Home</RouterLink>
      <RouterLink v-if="store.role === 'user'" :to="{ name: 'documents' }" class="nav-link">Documents</RouterLink>
      <RouterLink v-if="store.role === 'user'" :to= "{ name :'CreateDocument'}"class="nav-link"> Create Document</RouterLink>
      <div v-if="store.user">
  
        <form @submit.prevent="logout" class="logout-form">
          <button class="nav-link logout-btn">Logout</button>
        </form>
      </div>
      <div v-else>
        <RouterLink :to="{ name: 'login' }" class="nav-link">Login</RouterLink>
        <RouterLink :to="{ name: 'register' }" class="nav-link">Register</RouterLink>
      </div>
    </div>
  </nav>

  <div>
    <header>
    
        <RouterView />

    </header>
  </div>
</template>
<style scoped>
/* Ensure the navbar stays at the top of the page */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
  background-color: #2c3e50;
  padding: 1rem;
  display: flex;
  justify-content: space-between; /* Space between left and right sections */
  align-items: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.nav-links, .nav-right {
  display: flex;
  align-items: center;
}

.nav-links .nav-link, .nav-right .nav-link {
  color: #ecf0f1;
  text-decoration: none;
  margin: 0 1rem;
  font-weight: 500;
  transition: color 0.3s ease;
}

.nav-link:hover {
  color: #3498db;
}

.logout-btn {
  background: none;
  border: none;
  color: #ecf0f1;
  font-weight: 500;
  cursor: pointer;
  transition: color 0.3s ease;
}

.logout-btn:hover {
  color: #e74c3c; /* Red on hover for logout */
}

/* Responsive design */
@media (max-width: 768px) {
  .navbar {
    flex-direction: column;
  }

  .nav-links, .nav-right {
    flex-direction: column;
  }

  .nav-link {
    margin: 0.5rem 0;
  }
}


</style>
