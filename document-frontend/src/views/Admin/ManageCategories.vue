<template>
  <div>
    <h2>Manage Categories</h2>

    <!-- Form to create a new category -->
    <form @submit.prevent="createCategory">
      <label for="name">New Category Name:</label>
      <input type="text" v-model="newCategory.name" placeholder="Enter category name" required />
      <button type="submit">Add Category</button>
    </form>

    <!-- List of existing categories -->
    <h3>Existing Categories</h3>
    <ul>
      <li v-for="category in categories" :key="category.id">
        <div v-if="editingCategory === category.id">
          <input type="text" v-model="editCategory.name" />
          <button @click="updateCategory(category.id)">Save</button>
          <button @click="cancelEdit">Cancel</button>
        </div>
        <div v-else>
          {{ category.name }}
          <button @click="startEdit(category)">Edit</button>
          <button @click="deleteCategory(category.id)">Delete</button>
        </div>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Cookies from 'js-cookie';

// Reactive data for categories and new category input
const categories = ref([]);
const newCategory = ref({ name: '' });
const editCategory = ref({ name: '' });
const editingCategory = ref(null); // Track which category is being edited

// Function to fetch all categories
async function fetchCategories() {
  const token = Cookies.get('token');
  try {
    const response = await axios.get('/api/categories', {
      headers: { Authorization: `Bearer ${token}` },
    });
    categories.value = response.data;
  } catch (error) {
    console.error('Error fetching categories:', error);
  }
}

// Function to create a new category
async function createCategory() {
  const token = Cookies.get('token');
  try {
    const response = await axios.post('/api/categories', newCategory.value, {
      headers: { Authorization: `Bearer ${token}` },
    });
    categories.value.push(response.data); // Add the new category to the list
    newCategory.value.name = ''; // Clear the input
  } catch (error) {
    console.error('Error creating category:', error);
  }
}

// Function to start editing a category
function startEdit(category) {
  editingCategory.value = category.id;
  editCategory.value = { ...category }; // Copy the category data
}

// Function to cancel editing
function cancelEdit() {
  editingCategory.value = null;
}

// Function to update a category
async function updateCategory(id) {
  const token = Cookies.get('token');
  try {
    const response = await axios.put(`/api/categories/${id}`, editCategory.value, {
      headers: { Authorization: `Bearer ${token}` },
    });
    const index = categories.value.findIndex(category => category.id === id);
    categories.value[index] = response.data; // Update the category in the list
    editingCategory.value = null; // Reset editing
  } catch (error) {
    console.error('Error updating category:', error);
  }
}

// Function to delete a category
async function deleteCategory(id) {
  const token = Cookies.get('token');
  try {
    await axios.delete(`/api/categories/${id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    categories.value = categories.value.filter(category => category.id !== id); // Remove from list
  } catch (error) {
    console.error('Error deleting category:', error);
  }
}

// Fetch categories when the component is mounted
onMounted(fetchCategories);
</script>

<style scoped>
/* Styles for managing categories */
h2, h3 {
  color: #333;
  text-align: center;
}

form {
  margin-bottom: 20px;
  display: flex;
  justify-content: center;
}

input[type="text"] {
  padding: 5px;
  margin-right: 10px;
}

button {
  padding: 5px 10px;
  margin: 0 5px;
  cursor: pointer;
}

ul {
  list-style-type: none;
  padding: 0;
}

li {
  display: flex;
  justify-content: space-between;
  padding: 5px 0;
}

button {
  background-color: #4caf50;
  color: white;
  border: none;
  padding: 5px;
  border-radius: 4px;
}

button:hover {
  background-color: #45a049;
}

button + button {
  background-color: #f44336;
}

button + button:hover {
  background-color: #e41f1f;
}
</style>
