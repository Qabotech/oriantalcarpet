<template>
  <nav class="navbar">
    <span>
      <RouterLink to="/" class="logo">Oriental Carpets</RouterLink>
    </span>
    <div class="nav-links">
      <span>
        <RouterLink to="/" active-class="active">Home</RouterLink>
      </span>
      <span>
        <RouterLink to="/Store" active-class="active">Store</RouterLink>
      </span>
      <span>
        <RouterLink to="/About" active-class="active">About</RouterLink>
      </span>
      <span v-if="isAuthenticated">
        <RouterLink to="/Profile" active-class="active">{{ username }}</RouterLink>
      </span>
      <span v-if="isAuthenticated" @click="logout" class="text-white cursor-pointer! font-medium text-sm">
        Logout
      </span>
      <span v-else>
        <RouterLink to="/Login" active-class="active">Login / Sign up</RouterLink>
      </span>
      <span class="cart">
        <RouterLink to="/cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <span class="cart-counter">{{ cartCount }}</span>
        </RouterLink>
      </span>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted } from "vue";

// Reactive variables
const isAuthenticated = ref(false);
const username = ref("");
const cartCount = ref(0);

// Function to check authentication state
const checkAuth = () => {
  const user = JSON.parse(localStorage.getItem("user") || "null");
  const token = localStorage.getItem("token") || "";

  if (user) {
    isAuthenticated.value = true;
    username.value = user.username;
  } else {
    isAuthenticated.value = false;
    username.value = "";
  }
};
const logout = () => {
  localStorage.removeItem("user");
  isAuthenticated.value = false;
  username.value = "";
  // Redirect to the home page or login page
  window.location.href = "/";
};
// Initialize authentication state
onMounted(() => {
  checkAuth();
  window.addEventListener("storage", checkAuth);
});

// Watch for changes in localStorage
watch(
  () => localStorage.getItem("user"),
  () => {
    checkAuth();
  }
);

// Clean up event listener
onUnmounted(() => {
  window.removeEventListener("storage", checkAuth);
});

// Cart functionality
const updateCartCount = () => {
  const cart = JSON.parse(localStorage.getItem("cart") || "[]");
  cartCount.value = cart.reduce((total, item) => total + item.quantity, 0);
};
onMounted(() => {
  updateCartCount();
  window.addEventListener("storage", updateCartCount);
});
watch(
  () => localStorage.getItem("cart"),
  () => {
    updateCartCount();
  }
);
onUnmounted(() => {
  window.removeEventListener("storage", updateCartCount);
});
</script>
<style scoped>
.logo {
  color: white;
  font-weight: bold;
}

.navbar {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 1rem 2rem;
  width: 100vw;
  gap: 2em;
  position: absolute;
  z-index: 999999;
}

.nav-links {
  display: flex;
  justify-content: center;
  gap: 2em;
}

.nav-links a {
  color: white;
  font-size: 15px;
  font-weight: 500;
  text-decoration: none;
  transition: color 0.3s ease;
}

.nav-links a.active {
  border-bottom: white 2px solid;
  padding-bottom: 3px;
  font-weight: bold;
}

.cart {
  position: relative;
}

.cart-counter {
  position: absolute;
  top: -7px;
  right: -7px;
  background: var(--accent-color);
  color: #fff;
  font-size: 12px;
  width: 15px;
  height: 15px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>