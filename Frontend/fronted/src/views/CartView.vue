<template>
  <div class="nav"></div>
  <div class="wrapper">
  <div class="cart-view">
    <h1>Your Cart</h1>
    <Cart :cart="cart" @update-cart="updateCart" @remove-item="removeItem" />
    <div class="cart-summary">
      <h3>Total: €{{ totalPrice.toFixed(2) }}</h3>
      <button class="checkout-button" @click="checkout">Proceed to Checkout</button>
    </div>
  </div>
</div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import Cart from "@/components/Cart/CartItem.vue"; // Adjust path if needed
import { useRouter } from "vue-router";

const cart = ref([]);
const router = useRouter();

onMounted(() => {
  const savedCart = localStorage.getItem("cart");
  if (savedCart) {
    cart.value = JSON.parse(savedCart);
  }
});

const totalPrice = computed(() => {
  return cart.value.reduce((total, item) => {
    const price = parseFloat(item.price.replace("€", ""));
    return total + price * item.quantity;
  }, 0);
});

const updateCart = (updatedCart) => {
  cart.value = updatedCart;
  localStorage.setItem("cart", JSON.stringify(updatedCart));
};

const removeItem = (itemId) => {
  cart.value = cart.value.filter((item) => item.id !== itemId);
  localStorage.setItem("cart", JSON.stringify(cart.value));
};

const checkout = () => {
  localStorage.setItem("totalPrice", totalPrice.value.toFixed(2)); // Store total
  router.push("/checkout"); // Navigate to checkout page
};
</script>

<style scoped>
.nav{
  position: absolute;
  top:0;
  width:100vw ;
  height:6vh;
  background: var(--primary-color);
}
.wrapper{
  min-height: 100vh;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.cart-view {
  width: 80vw;
  margin: 0 auto;
  padding: 20px;
}

.cart-summary {
  margin-top: 20px;
  text-align: right;
}

.checkout-button {
  background: var(--primary-color);
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
}

.checkout-button:hover {
  background: var(--accent-color);
}
</style>