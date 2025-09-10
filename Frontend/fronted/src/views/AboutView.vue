<template>
  <div class="wrap">
    <Hero />
  </div>
</template>

<script>
import { ref } from "vue"; 
import Hero from "@/components/About/Hero.vue";

export default {
  components: {
    Hero, 
  },
};
</script>

<style scoped>
.wrap {
  height: 100vh;
}
</style>
