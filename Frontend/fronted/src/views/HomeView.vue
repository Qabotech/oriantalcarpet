<template>
  <main>
      <HeroSlider />
      <AboutUs />
      <ProductSlider />
  </main>
</template>

<script setup>
import { ref } from 'vue'
import ProductSlider from '@/components/Home/ProductSlider.vue'
import HeroSlider from '@/components/Home/HeroSlider.vue'
import AboutUs from '@/components/Home/AboutUs.vue'
</script>