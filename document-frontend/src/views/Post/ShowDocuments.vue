<script setup>
import { onMounted, reactive, ref, computed } from 'vue';
import { documentStore } from '@/stores/document';
import Cookies from 'js-cookie';
import axios from 'axios';

const documents = reactive([]); // Store the fetched documents
const categories = ref([]); // Store the categories fetched from the API
const selectedCategory = ref(''); // Reactive reference to hold the selected category
const currentUserId = ref(''); // Reactive reference to store the current user ID

// Fetch documents when the component is mounted
async function fetchDocuments() {
  try {
    const fetchedDocuments = await documentStore.getAllDocuments(); // Use the documentStore to fetch all documents
    documents.push(...fetchedDocuments); // Push the fetched documents to the reactive array
  } catch (error) {
    console.error('Error fetching documents:', error);
  }
}

// Fetch categories for the filter dropdown
async function fetchCategories() {
  const token = Cookies.get('token');
  try {
    const response = await axios.get('/api/categories', {
      headers: { Authorization: `Bearer ${token}` },
    });
    categories.value = response.data; // Assign fetched categories to the ref variable
  } catch (error) {
    console.error('Error fetching categories:', error);
  }
}

// Fetch current user information (assuming the token contains the user's ID)
async function fetchCurrentUser() {
  const token = Cookies.get('token');
  try {
    const response = await axios.get('/api/user', {
      headers: { Authorization: `Bearer ${token}` },
    });
    currentUserId.value = response.data.id; // Assign the logged-in user's ID to currentUserId
  } catch (error) {
    console.error('Error fetching current user:', error);
  }
}

// Filtered documents based on the selected category and current user
const filteredDocuments = computed(() => {
  // Filter documents based on the selected category and current user
  const userDocuments = documents.filter(document => document.user.id === currentUserId.value);
  if (!selectedCategory.value) {
    return userDocuments; // Show all documents for the user if no category is selected
  }
  return userDocuments.filter(document => document.category.id === selectedCategory.value);
});

// Run fetchDocuments, fetchCategories, and fetchCurrentUser when the component is mounted
onMounted(() => {
  fetchDocuments();
  fetchCategories();
  fetchCurrentUser();
});

</script>

<template>
  <div>
    <h1>Documents</h1>

    <!-- Category Filter Dropdown -->
    <div>
      <label for="category-filter">Filter by Category:</label>
      <select v-model="selectedCategory" id="category-filter">
        <option value="">All Categories</option>
        <option v-for="category in categories" :key="category.id" :value="category.id">
          {{ category.name }}
        </option>
      </select>
    </div>

    <!-- List of Documents -->
    <ul>
      <li v-for="document in filteredDocuments" :key="document.id">
        <h3>{{ document.title }}</h3>
        <p>Category: {{ document.category.name }}</p>
        <p>Uploaded by: {{ document.user.name }}</p>
        <a :href="`/storage/${document.file_path}`" target="_blank" download>Download PDF</a>
      </li>
    </ul>
  </div>
</template>

<style scoped>
ul {
  list-style-type: none;
  padding: 0;
}

li {
  padding: 10px;
  border: 1px solid #ddd;
  margin-bottom: 10px;
}

a {
  color: blue;
  text-decoration: underline;
}
</style>
