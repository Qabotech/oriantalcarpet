<template>
  <div class="cart">
    <div v-if="cart.length === 0" class="empty-cart">Your cart is empty.</div>
    <div v-else>
      <div v-for="item in cart" :key="item.id + item.color" class="cart-item">
        <img :src="item.image" :alt="item.name" class="item-image" />
        <div class="item-details">
          <h3>{{ item.name }}</h3>
          <p>Color: <span class="circle " :style="'background:'+item.color+';'"></span>
          </p>
          <p>Price: {{ item.price }}</p>
          <div class="quantity-control">
            <button @click="decreaseQuantity(item)">-</button>
            <span>{{ item.quantity }}</span>
            <button @click="increaseQuantity(item)">+</button>
          </div>
        </div>
        <button class="remove-button" @click="removeItem(item.id)">Remove</button>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  cart: {
    type: Array,
    required: true,
  },
});

const emit = defineEmits(["update-cart", "remove-item"]);

// Increase quantity of an item
const increaseQuantity = (item) => {
  const updatedCart = props.cart.map((cartItem) =>
    cartItem.id === item.id && cartItem.color === item.color
      ? { ...cartItem, quantity: cartItem.quantity + 1 }
      : cartItem
  );
  emit("update-cart", updatedCart);
};

// Decrease quantity of an item
const decreaseQuantity = (item) => {
  const updatedCart = props.cart.map((cartItem) =>
    cartItem.id === item.id && cartItem.color === item.color
      ? { ...cartItem, quantity: Math.max(1, cartItem.quantity - 1) }
      : cartItem
  );
  emit("update-cart", updatedCart);
};

// Remove an item from the cart
const removeItem = (itemId) => {
  emit("remove-item", itemId);
};
</script>

<style scoped>
.circle {
  height: 18px;
  width: 18px;
  background: #0071c7;
  border-radius: 50%;
  margin: 0 4px;
  cursor: pointer;
  border: 1px solid var(--text-color);
  transition: all 0.4s ease;
}

.cart {
  margin-top: 20px;
}

.empty-cart {
  text-align: center;
  font-size: 18px;
  color: #666;
}

.cart-item {
  display: flex;
  align-items: center;
  border-bottom: 1px solid #bab9b966;
  padding: 10px 0;
}

.item-image {
  width: 300px;
  height: 300px;
  object-fit: contain;
  margin-right: 20px;
}

.item-details {
  flex: 1;
}

.item-details h3 {
  margin: 0;
  font-size: 18px;
}

.item-details p {
  margin: 5px 0;
  color: #666;
  display: flex;
}

.quantity-control {
  display: flex;
  align-items: center;
  margin-top: 10px;
}

.quantity-control button {
  background: var(--primary-color);
  color: #fff;
  border: none;
  width: 25px;
  height: 25px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.quantity-control span {
  margin: 0 10px;
  font-size: 16px;
}

.remove-button {
  background: #ff4d4d;
  color: #fff;
  border: none;
  padding: 5px 10px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
}

.remove-button:hover {
  background: #ff1a1a;
}
</style>
