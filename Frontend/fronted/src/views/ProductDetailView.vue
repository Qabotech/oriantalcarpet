<template>
    <div class="product-detail">
      <ImageCarousel :images="product.images" />
      <div class="product-info">
        <h1>{{ product.name }}</h1>
        <p class="price">{{ product.price }} $</p>
        <p class="origin">Origin: {{ product.origin }}</p>
        <p class="description">{{ product.description }}</p>
        <div class="size-options">
          <button 
            v-for="size in product.availableSizes" 
            :key="size"
            @click="selectedSize = size"
          >
            {{ size }}
          </button>
        </div>
        <button @click="addToCart">Add to Cart</button>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted } from 'vue'
  import { useRoute } from 'vue-router'
  import { products } from '@/data/products' // Your products data
  
  const route = useRoute()
  const product = ref({})
  const selectedSize = ref(null)
  
  onMounted(() => {
    product.value = products.find(p => p.id === route.params.id)
  })
  </script>