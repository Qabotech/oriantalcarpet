<template>
    <section class="featured-products">
      <h2>Featured Products</h2>
      <ul>
        <li v-for="product in products" :key="product.id">
          {{ product.name }} - {{ product.price }}€
        </li>
      </ul>
    </section>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  
  const products = ref([
    { id: 1, name: 'Product 1', price: 19.99 },
    { id: 2, name: 'Product 2', price: 24.99 },
    { id: 3, name: 'Product 3', price: 29.99 }
  ]);
  </script>
  
  <style scoped>
  .featured-products {
    padding: 1.5rem;
    background: #fff;
  }
  </style>
  