<template>
    <div class="product-card">
      <router-link :to="`/products/${product.id}`">
        <img :src="product.thumbnail" :alt="product.name" />
      </router-link>
      <h3>{{ product.name }}</h3>
      <p class="price">{{ product.price }} $</p>
      <p class="origin">{{ product.origin }}</p>
      <button @click="addToCart">Add to Cart</button>
    </div>
  </template>
  
  <script setup>
  const props = defineProps({
    product: {
      type: Object,
      required: true
    }
  })
  
  const emit = defineEmits(['add-to-cart'])
  
  const addToCart = () => {
    emit('add-to-cart', props.product)
  }
  </script>