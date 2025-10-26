// import axios from 'axios';
// import Cookies from 'js-cookie';
// import router from '@/router';

// export const documentStore = {
//   state: {
//     documents: [], // Store documents
//     errors: {},    // Store validation or general errors
//     message: '',   // Store any success or general messages
//   },

//   /******************* Get all documents *******************/
//   async getAllDocuments() {
//     const token = Cookies.get('token');
//     if (!token) {
//       console.error('No token found in cookies.');
//       router.push({ name: "login" });
//       return;
//     }

//     try {
//       const response = await axios.get("/api/documents", {
//         headers: {
//           Authorization: `Bearer ${token}`
//         }
//       });
//       this.state.documents = response.data;  // Store documents in the state
//       return response.data;
//     } catch (error) {
//       console.error('Error fetching documents:', error);
//       this.state.errors = { fetch: 'Unable to fetch documents' };
//     }
//   },

//   /******************* Get a single document *******************/
//   async getDocument(documentId) {
//     const token = Cookies.get('token');
//     if (!token) {
//       console.error("No token found in cookies.");
//       router.push({ name: "login" });
//       return;
//     }

//     try {
//       const response = await axios.get(`/api/documents/${documentId}`, {
//         headers: {
//           Authorization: `Bearer ${token}`
//         }
//       });
//       return response.data;
//     } catch (error) {
//       console.error('Error fetching document:', error);
//       this.state.errors = { fetch: 'Unable to fetch document' };
//     }
//   },

//   /******************* Create a document *******************/
//   async createDocument(formData) {
//     const token = Cookies.get('token');
//     if (!token) {
//       console.error("No token found in cookies.");
//       router.push({ name: "login" });
//       return;
//     }

//     try {
//       const response = await axios.post("/api/documents", formData, {
//         headers: {
//           Authorization: `Bearer ${token}`,
//           'Content-Type': 'multipart/form-data', // Use multipart for file uploads
//         },
//       });

//       if (response.status === 201) {
//         router.push({ name: "home" }); // Redirect to the home page after creating the document
//       } else {
//         this.state.errors = response.data.errors;
//       }
//     } catch (error) {
//       console.error('Error creating document:', error);
//       this.state.errors = { general: 'Error creating document. Please try again.' };
//     }
//   },

//   /******************* Update a document *******************/
//   async updateDocument(documentId, formData) {
//     const token = Cookies.get('token');
//     if (!token) {
//       console.error("No token found in cookies.");
//       router.push({ name: "login" });
//       return;
//     }

//     try {
//       const response = await axios.put(`/api/documents/${documentId}`, formData, {
//         headers: {
//           Authorization: `Bearer ${token}`,
//           'Content-Type': 'multipart/form-data',
//         },
//       });

//       if (response.status === 200) {
//         this.state.errors = {};
//         router.push({ name: "home" });
//       } else if (response.status === 422) {
//         this.state.errors = response.data.errors;
//       } else {
//         throw new Error('Unexpected error');
//       }
//     } catch (error) {
//       console.error('Error updating document:', error);
//       this.state.errors = { general: 'Error updating document. Please try again.' };
//     }
//   },

//   /******************* Delete a document *******************/
//   async deleteDocument(documentId) {
//     const token = Cookies.get('token');
//     if (!token) {
//       console.error("No token found in cookies.");
//       router.push({ name: "login" });
//       return;
//     }

//     try {
//       const response = await axios.delete(`/api/documents/${documentId}`, {
//         headers: {
//           Authorization: `Bearer ${token}`
//         }
//       });

//       if (response.status === 204) {
//         this.state.documents = this.state.documents.filter(doc => doc.id !== documentId); // Remove from state
//         router.push({ name: "home" });
//       }
//     } catch (error) {
//       console.error('Error deleting document:', error);
//       this.state.errors = { delete: 'Unable to delete document' };
//     }
//   },
// };
import axios from 'axios';
import Cookies from 'js-cookie';
import router from '@/router';

export const documentStore = {
  state: {
    documents: [],
    errors: {},
    message: '',
  },

  /******************* Get all documents *******************/
  async getAllDocuments() {
    const token = Cookies.get('token');
    if (!token) {
      console.error('No token found in cookies.');
      router.push({ name: "login" });
      return;
    }

    try {
      const response = await axios.get("/api/documents", {
        headers: {
          Authorization: `Bearer ${token}`
        }
      });
      this.state.documents = response.data;  // Store documents in the state
      return response.data; // Return the fetched documents
    } catch (error) {
      console.error('Error fetching documents:', error);
      this.state.errors = { fetch: 'Unable to fetch documents' };
    }
  },

  /******************* Create a document *******************/


async createDocument(formData) {
  const token = Cookies.get('token');
  if (!token) {
    console.error("No token found in cookies.");
    router.push({ name: "login" });
    return;
  }

  // Prepare form data
  const data = new FormData();
  data.append('title', formData.title);
  data.append('file', formData.file);  // File should be appended here
  data.append('category_id', formData.category_id);

  try {
    const response = await axios.post("/api/documents", data, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': `multipart/form-data`, // Required for file uploads
      },
    });

    if (response.status === 201) {
      this.state.errors = {};
      router.push({ name: "home" }); // Redirect to the home page
    } else {
      this.state.errors = response.data.errors;
    }
  } catch (error) {
    // Error handling
    if (error.response && error.response.status === 422) {
      console.error('Validation errors:', error.response.data.errors);
      this.state.errors = error.response.data.errors; // Display these errors to the user
    } else {
      this.state.errors = { general: 'Error creating document. Please try again.' };
    }
    console.error('Error creating document:', error);
  }
},
  /******************* Get a single document *******************/
  async getDocument(documentId) {
    const token = Cookies.get('token');
    if (!token) {
      console.error("No token found in cookies.");
      router.push({ name: "login" });
      return;
    }

    try {
      const response = await axios.get(`/api/documents/${documentId}`, {
        headers: {
          Authorization: `Bearer ${token}`
        }
      });
      return response.data;
    } catch (error) {
      console.error('Error fetching document:', error);
      this.state.errors = { fetch: 'Unable to fetch document' };
    }
  },

  /******************* Update a document *******************/
  async updateDocument(documentId, formData) {
    const token = Cookies.get('token');
    if (!token) {
      console.error("No token found in cookies.");
      router.push({ name: "login" });
      return;
    }

    const data = new FormData();
    data.append('title', formData.title);
    if (formData.file) {
      data.append('file', formData.file);
    }
    data.append('category_id', formData.category_id);

    try {
      const response = await axios.put(`/api/documents/${documentId}`, data, {
        headers: {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'multipart/form-data',
        },
      });

      if (response.status === 200) {
        this.state.errors = {};
        router.push({ name: "home" });
      } else if (response.status === 422) {
        this.state.errors = response.data.errors;
      } else {
        throw new Error('Unexpected error');
      }
    } catch (error) {
      console.error('Error updating document:', error);
      this.state.errors = { general: 'Error updating document. Please try again.' };
    }
  },

  /******************* Delete a document *******************/
  async deleteDocument(documentId) {
    const token = Cookies.get('token');
    if (!token) {
      console.error("No token found in cookies.");
      router.push({ name: "login" });
      return;
    }

    try {
      const response = await axios.delete(`/api/documents/${documentId}`, {
        headers: {
          Authorization: `Bearer ${token}`
        }
      });

      if (response.status === 204) {
        this.state.documents = this.state.documents.filter(doc => doc.id !== documentId);
        router.push({ name: "home" });
      }
    } catch (error) {
      console.error('Error deleting document:', error);
      this.state.errors = { delete: 'Unable to delete document' };
    }
  },
};
