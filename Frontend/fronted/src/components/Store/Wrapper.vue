<template>
    <main>
        <img src="https://images.unsplash.com/photo-1628924775596-f83c0438e5e7?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="background">
        <Products />

    </main>
</template>

<script setup>
import { ref } from 'vue'
import Products from '@/components/Store/Products.vue'

// Boolean ref to control the visibility of PrdPage
const showPrdPage = ref(false);

</script>


<style scoped>

main{
    height: 100vh;
    width: 100vw;
    position: relative;
    overflow: hidden;
}
main > img{
    position: absolute;
    width:100vw;
    height: 100vh;
    object-fit: cover;
    z-index: -1;
}
#togglePage{
    position: fixed;
    top: 10px;
    left: 10px;
    z-index: 999999;
}
</style>