<template>
  <div>
    <h1>Manage Users</h1>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Current Role</th>
          <th>Change Role</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="user in users" :key="user.id">
          <td>{{ user.name }}</td>
          <td>{{ user.email }}</td>
          <td>{{ user.selectedRole }}</td> <!-- Display current role -->
          <td>
            <!-- Preselect the current role in the dropdown -->
            <select v-model="user.tempRole">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </td>
          <td>
            <!-- Change button is enabled only if a different role is selected -->
            <button @click="updateRole(user)" :disabled="user.selectedRole === user.tempRole">Change Role</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import axios from 'axios';
import Cookies from 'js-cookie';

export default {
  data() {
    return {
      users: [],
    };
  },
  async mounted() {
    await this.fetchUsers();
  },
  methods: {
    async fetchUsers() {
      try {
        const token = Cookies.get("token");

        if (token) {
          const res = await axios.get("/api/users", {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          });
          this.users = res.data.map(user => ({
            ...user,
            selectedRole: user.roles[0]?.name || 'user', // Assuming roles is an array; default to 'user'
            tempRole: user.roles[0]?.name || 'user' // Initialize tempRole to the current role
          }));
          console.log('Users fetched successfully', res.data);
        } else {
          console.error('No token found in cookies.');
          router.push({ name: "login" });
        }
      } catch (error) {
        if (error.response && error.response.status === 401) {
          console.error('Unauthorized: Token invalid or expired.');
          Cookies.remove("token");
          router.push({ name: "login" }); // Redirect to login page
        } else {
          console.error('Error during fetching users:', error.message); // Log general errors
        }
      }
    },

    async updateRole(user) {
      try {
        const token = Cookies.get("token");

        if (token) {
          await axios.put(`/api/users/${user.id}/role`, {
            role: user.tempRole, // Update with the new selected role
          }, {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          });
          user.selectedRole = user.tempRole; // Set the selectedRole to the updated role
          alert('Role updated successfully');
        } else {
          console.error('No token found in cookies.');
        }
      } catch (error) {
        if (error.response && error.response.status === 400) {
          console.error('Bad request:', error.response.data);
          alert('Error updating role: Bad request.');
        } else {
          console.error('Error updating role:', error.message);
          alert('Error updating role.');
        }
      }
    },
  },
};
</script>

<style scoped>
/* Remove max-width or increase it */
div {
  padding: 2rem;
  margin: 0 auto;
  background-color: #f7f9fc;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  /* Increase max-width or remove it */
  max-width: 100%; /* Will now take full width */
}

/* Table Styling */
table {
  width: 100%; /* Make the table take full width */
  border-collapse: collapse;
  background-color: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
}

thead th {
  background-color: #3498db;
  color: white;
  padding: 1rem;
  text-align: left;
  font-weight: bold;
}

tbody tr {
  border-bottom: 1px solid #ecf0f1;
}

tbody tr:hover {
  background-color: #f5f7f9;
  cursor: pointer;
}

td {
  padding: 1rem;
  font-size: 1rem;
  color: #34495e;
}

/* Select Dropdown */
select {
  padding: 0.5rem;
  font-size: 1rem;
  border: 1px solid #bdc3c7;
  border-radius: 5px;
  background-color: white;
  transition: border-color 0.3s ease;
  width: 100%;
}

select:focus {
  outline: none;
  border-color: #3498db;
}

button {
  padding: 0.5rem 1rem;
  background-color: #e74c3c;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #c0392b;
}

@media (max-width: 768px) {
  td, th {
    font-size: 0.9rem;
  }

  table {
    font-size: 0.9rem;
  }

  select {
    font-size: 0.9rem;
  }
}
</style>
