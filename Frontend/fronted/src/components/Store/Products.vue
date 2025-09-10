<template>
  <div class="wrapper">
    <div class="overlay">
      <ProductCard v-for="(product, index) in products" :key="index" :product="product" />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import ProductCard from "@/components/Store/ProductCard.vue";

// Reference to store the products
const products = ref([]);

// Load the JSON data when the component is mounted
onMounted(async () => {
  try {
    const response = await fetch("/products.json");
    // Path to the JSON file
    const data = await response.json();
    products.value = data; // Assign the loaded data to the products ref
  } catch (error) {
    console.error("Failed to load products:", error);
  }
});
</script>

<style scoped>
.overlay {
  height: 80vh;
  width: 80vw;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  gap: 2rem;
  overflow-y: scroll;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
}

.wrapper {
  height: 82vh;
  width: 82vw;
  background: rgba(255, 255, 255, 0.2);
  position: relative;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  border-radius: 1em;
  padding: 2rem;
}

.overlay::-webkit-scrollbar {
  width: 10px;
  display: block;
}

/* Track */
.overlay::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px var(--text-color);
  border-radius: 10px;
}

/* Handle */
.overlay::-webkit-scrollbar-thumb {
  background: var(--accent-color);
  border-radius: 10px;
}
</style>