<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router'; // For navigation
import Cookies from 'js-cookie';
import axios from 'axios';

// Form data for the document
const formData = ref({
  title: '',
  file: null,
  category_id: null,
});

// Categories from API
const categories = ref([]);

// Errors object to store validation or general errors
const errors = ref({});

// Vue Router for navigation
const router = useRouter();

// Handle file upload
function handleFileUpload(event) {
  formData.value.file = event.target.files[0]; // Access formData using .value
}

// Function to create the document
async function createDocumentHandler() {
  // Log form data to ensure correct values
  console.log('Form Data:', formData.value);

  // Check if all fields are filled
  if (!formData.value.title || !formData.value.file || !formData.value.category_id) {
    alert('Please fill in all fields, including the file upload.');
    return;
  }

  // Prepare form data
  const data = new FormData();
  data.append('title', formData.value.title);
  data.append('file', formData.value.file); // File should be appended here
  data.append('category_id', formData.value.category_id);

  try {
    const token = Cookies.get('token'); // Ensure token is valid
    const response = await axios.post('http://localhost:8000/api/documents', data, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'multipart/form-data', // Required for file uploads
      },
    });

    // Check response status
    if (response.status === 201) {
      console.log('Document created successfully:', response.data);
      errors.value = {}; // Clear errors
      router.push({ name: 'home' }); // Redirect to the home page
    } else {
      errors.value = response.data.errors; // Handle response errors
      console.error('Errors:', response.data.errors);
    }
  } catch (error) {
    // Error handling
    if (error.response && error.response.status === 422) {
      console.error('Validation errors:', error.response.data.errors);
      errors.value = error.response.data.errors; // Store validation errors
    } else {
      errors.value = { general: 'Error creating document. Please try again.' };
    }
    console.error('Error creating document:', error);
  }
}

// Fetch categories when the component is mounted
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

fetchCategories(); // Load categories on mount
</script>

<template>
  <main>
<hr>
    <form @submit.prevent="createDocumentHandler">
      <div>
        <label for="title">Document Title</label>
        <input type="text" v-model="formData.title" placeholder="Enter document title" />
        <span v-if="errors.title">{{ errors.title[0] }}</span>
      </div>

      <div>
        <label for="file">Upload Document</label>
        <input type="file" @change="handleFileUpload" />
        <span v-if="errors.file">{{ errors.file[0] }}</span>
      </div>

      <div>
        <label for="category">Select Category</label>
        <select v-model="formData.category_id">
          <option v-for="category in categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
        <span v-if="errors.category_id">{{ errors.category_id[0] }}</span>
      </div>

      <button type="submit">Create Document</button>
      <span v-if="errors.general" class="error">{{ errors.general }}</span>
    </form>
  </main>
</template>


<style scoped>
/* Main layout */
main {
  max-width: 600px;
  margin: 0 auto;
  padding: 2rem;
  background-color: #f8f9fa;
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Form Heading */
h1 {
  font-size: 2rem;
  color: #2c3e50;
  text-align: center;
  margin-bottom: 1.5rem;
}

/* Form Styles */
form {
  display: flex;
  flex-direction: column;
}

/* Form Fields */
form div {
  margin-bottom: 1.5rem;
}

label {
  font-weight: 500;
  color: #34495e;
  display: block;
  margin-bottom: 0.5rem;
  font-size: 1rem;
}

/* Input and Select Fields */
input[type="text"],
select {
  width: 100%;
  padding: 0.8rem;
  border: 1px solid #dfe6e9;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

input[type="text"]:focus,
select:focus {
  border-color: #3498db;
  outline: none;
}

/* File Upload Button */
input[type="file"] {
  padding: 0.5rem;
  border: none;
  background-color: #ecf0f1;
  border-radius: 8px;
  cursor: pointer;
}

input[type="file"]::-webkit-file-upload-button {
  padding: 0.5rem 1rem;
  border: 1px solid #3498db;
  border-radius: 8px;
  background-color: #3498db;
  color: white;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

input[type="file"]::-webkit-file-upload-button:hover {
  background-color: #2980b9;
}

/* Submit Button */
button[type="submit"] {
  padding: 0.8rem;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
  margin-top: 1rem;
}

button[type="submit"]:hover {
  background-color: #2980b9;
}

/* Responsive Design */
@media (max-width: 768px) {
  main {
    padding: 1rem;
  }

  h1 {
    font-size: 1.5rem;
  }

  button[type="submit"] {
    padding: 0.7rem;
  }
}
</style>

