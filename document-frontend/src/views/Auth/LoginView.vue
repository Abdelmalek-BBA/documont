<template>
  <main>
    <h1 class="title">Login to your account</h1>

    <form @submit.prevent="login" class="w-1/2 mx-auto space-y-6">
      <div>
        <input type="text" placeholder="Email" v-model="formData.email" />
        <p v-if="errors.email" class="error">{{ errors.email[0] }}</p>
      </div>

      <div>
        <input type="password" placeholder="Password" v-model="formData.password" />
        <p v-if="errors.password" class="error">{{ errors.password[0] }}</p>
      </div>

      <button class="primary-btn">Login</button>
    </form>
  </main>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { authStore } from '@/stores/auth.js';

const formData = reactive({
  email: '',
  password: '',
});
const errors = ref(authStore.errors);

const login = async () => {
  await authStore.authenticate('login', formData);
};
</script>
