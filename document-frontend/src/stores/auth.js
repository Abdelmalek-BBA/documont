import axios from 'axios';
import Cookies from 'js-cookie';
import { reactive } from 'vue';
import router from '@/router';


export const authStore =reactive({
  user: null,
  role: null,
  errors: {},

  /******************* Get authenticated user *******************/
  async getUser() {
    try {
      const token = Cookies.get("token");

      if (token) {
        const res = await axios.get("/api/users", {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        });
        
        this.user = res.data;
        this.role = Cookies.get("role");
        console.log('User data set:', this.role);
      } else {
        console.error('No token found in cookies.');
      }
    } catch (error) {
      this.errors = error.response?.data?.errors || {};
      console.error('Error during fetching user:', error);
    }
  },

  /****************** Login or Register user *******************/

  async authenticate(apiRoute, formData) {
    try {
      const res = await axios.post(`/api/${apiRoute}`, formData);
  
      if (res.data.errors) {
        this.errors = res.data.errors;
      } else {
        this.errors = {};
        Cookies.set("token", res.data.token, { expires: 7, secure: true, sameSite: 'Strict' });
        Cookies.set("role", res.data.role, { expires: 7, secure: true, sameSite: 'Strict' });
        this.user = res.data.user;
        this.role = res.data.role;
  

      }
    } catch (error) {
      this.errors = error.response?.data?.errors || {};
      console.error('Error during authentication:', error);
    }
  },
  
  /******************* Create User *******************/
  async createUser(formData) {
    try {
      const token = Cookies.get("token");

      const res = await axios.post("/api/users", formData, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      if (res.status === 201) {
        this.errors = {};
        router.push({ name: "home" });
      } else {
        this.errors = res.data.errors;
        console.error('Failed to create user:', res.data.errors);
      }
    } catch (error) {
      this.errors = error.response?.data?.errors || {};
      console.error('Error during user creation:', error);
    }
  },

  /******************* Logout user *******************/
  async logout() {
    try {
      const token = Cookies.get("token");

      if (token) {
        const res = await axios.post("/api/logout", {}, {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        });

        if (res.status === 200) {
          this.user = null;
          this.role = null;
          this.errors = {};
          Cookies.remove("token");
          Cookies.remove("role");
          router.push({ name: "home" });
        } else {
          console.error('Failed to logout:', res.data.errors);
        }
      } else {
        console.error('No token found in cookies.');
      }
    } catch (error) {
      console.error('Error during logout:', error);
    }
  },
});
