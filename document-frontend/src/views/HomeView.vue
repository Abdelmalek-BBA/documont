<template>
  <!-- <div class="document-manager">
    <h1 class="title">Manage Documents</h1>
    <ul class="document-list">
      <li class="document-item" v-for="document in documents" :key="document.id">
        <span class="document-title">{{ document.title }}</span>
        <button class="btn-delete" @click="deleteDocument(document.id)">Delete</button>
      </li>
    </ul>
  </div> -->
</template>

<script>
// import { documentStore } from '@/stores/document.js';

// export default {
//   data() {
//     return {
//       documents: documentStore.state.documents,
//       errors: documentStore.state.errors
//     };
//   },
//   async mounted() {
//     await documentStore.getAllDocuments();
//   },
//   methods: {
//     async deleteDocument(documentId) {
//       await documentStore.deleteDocument(documentId);
//     }
//   }
// };
</script>

<style scoped>
.document-manager {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  background-color: #f9f9f9;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.title {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #333;
  text-align: center;
}

.document-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.document-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  margin-bottom: 10px;
  background-color: #fff;
  border-radius: 6px;
  transition: box-shadow 0.2s ease, transform 0.2s ease;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
}

.document-item:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transform: translateY(-2px);
}

.document-title {
  font-size: 18px;
  color: #333;
}

.btn-delete {
  padding: 8px 12px;
  font-size: 14px;
  color: #fff;
  background-color: #e74c3c;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.btn-delete:hover {
  background-color: #c0392b;
}

@media (max-width: 600px) {
  .document-item {
    flex-direction: column;
    align-items: flex-start;
  }
  .btn-delete {
    margin-top: 10px;
    align-self: flex-end;
  }
}
</style>
