<template>
    <section class="newsletter">
      <h2>Subscribe to Our Newsletter</h2>
      <form @submit.prevent="subscribe">
        <input v-model="email" type="email" placeholder="Enter your email" required />
        <button type="submit">Subscribe</button>
      </form>
    </section>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  
  const email = ref('');
  
  const subscribe = () => {
    if (email.value) {
      alert(`Subscribed with ${email.value}`);
      email.value = '';
    }
  };
  </script>
  
  <style scoped>
  .newsletter {
    text-align: center;
    padding: 1.5rem;
    background: #f0f0f0;
  }
  input {
    padding: 0.5rem;
    margin-right: 0.5rem;
  }
  button {
    padding: 0.5rem;
    background: blue;
    color: white;
    border: none;
    cursor: pointer;
  }
  </style>
  