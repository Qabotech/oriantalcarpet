<template>
  <!-- Product Card Component -->
  <div class="flex flex-col gap-8">
    <div class="product-card" v-for="product in prayerMats" :key="product.id">
      <div class="logo-cart">
        <img src="/logo.png" alt="logo" class="product-logo" />
        <i class="bx bx-shopping-bag" @click="showCart = !showCart"></i>
      </div>

      <div class="main-images" @click="goToProduct(product.id)">
        <img v-for="(img, index) in product.images" :key="img.id"
          :class="['main-image', { active: activeImageIndex[product.id] === index }]" :src="img.url"
          :alt="img.file_name" />
      </div>

      <div class="shoe-details">
        <span class="shoe_name">{{ product.name }}</span>
        <p>{{ product.description }}</p>
        <div class="stars">
          <i v-for="n in 5" :key="n" :class="n <= product.stars ? 'bxs-star' : 'bx-star'"></i>
        </div>
      </div>

      <div class="color-price">
        <div class="color-option">
          <span class="color">Colour:</span>
          <div class="circles">
            <span v-for="(color, index) in product.colors.split(',')" :key="index"
              :style="{ backgroundColor: color.trim() }"
              :class="['circle', { active: activeColor[product.id] === color.trim() }]"
              @click="changeColor(product.id, color.trim(), index)"></span>
          </div>
        </div>
        <div class="price">
          <span class="price_num">€{{ product.price }}</span>
        </div>
      </div>

      <div class="quantity-selector">
        <button @click="decreaseQuantity(product.id)">-</button>
        <span>{{ getQuantity(product.id) }}</span>
        <button @click="increaseQuantity(product.id)">+</button>
      </div>

      <div class="button">
        <div class="button-layer"></div>
        <button @click="addToCart(product)">Add To Cart</button>
      </div>

      <!-- Toast Notification -->
      <div v-if="toastMessages[product.id]" class="toast z-index-[99999]!">
        {{ toastMessages[product.id] }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const prayerMats = ref([]);
const quantities = ref({});
const activeImageIndex = ref({});
const activeColor = ref({});
const showToast = ref(false);
const toastMessages = ref({}); // Store toast messages for each product

// Fetch all prayer mats from API
onMounted(async () => {
  try {
    const response = await fetch('https://apicarpets.alowlaomar.de/api/prayer-mats/');
    const data = await response.json();

    // Check if the response contains a 'data' property and it's an array
    if (data.data) {
      prayerMats.value = data.data; // Assign the 'data' array to prayerMats

      // Initialize quantities and color/image state for each product
      prayerMats.value.forEach(product => {
        quantities.value[product.id] = 1; // Initialize quantity for each product
        activeColor.value[product.id] = product.colors.split(',')[0].trim(); // Set the default color
        activeImageIndex.value[product.id] = 0; // Set the default image index
      });
    } else {
      console.error('API response does not contain a valid array:', data);
    }
  } catch (error) {
    console.error('Error fetching prayer mats:', error);
  }
});

// Navigation to product detail page
const goToProduct = (productId) => {
  router.push(`/products/${productId}`);
};

// Quantity handling
const increaseQuantity = (productId) => {
  quantities.value[productId] += 1;
};

const decreaseQuantity = (productId) => {
  if (quantities.value[productId] > 1) {
    quantities.value[productId] -= 1;
  }
};

const getQuantity = (productId) => {
  return quantities.value[productId] || 1;
};

// Color selection handling
const changeColor = (productId, color, index) => {
  activeColor.value[productId] = color;
  activeImageIndex.value[productId] = index;
};

// Cart functionality
const addToCart = (product) => {
  const cart = JSON.parse(localStorage.getItem('cart') || '[]');
  const cartItem = {
    id: product.id,
    name: product.name,
    price: product.price,
    color: activeColor.value[product.id],
    image: product.images[activeImageIndex.value[product.id]].url,
    quantity: quantities.value[product.id],
  };

  const existingItem = cart.find(item =>
    item.id === cartItem.id && item.color === cartItem.color
  );

  if (existingItem) {
    existingItem.quantity += cartItem.quantity;
  } else {
    cart.push(cartItem);
  }

  localStorage.setItem('cart', JSON.stringify(cart));

  // Show toast
  toastMessages.value[product.id] = `${product.name} (${activeColor.value[product.id]}) added to cart!`;
  setTimeout(() => {
    toastMessages.value[product.id] = '';
  }, 3000); // Hide the toast after 3 seconds
};
</script>



<style scoped>
.product-card {
  position: relative;
  max-width: 355px;
  width: 100%;
  border-radius: 25px;
  padding: 20px 30px 30px 30px;
  background: #fff;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
  z-index: 3;
  overflow: hidden;
}

.logo-cart {
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
}

.logo-cart img {
  height: 60px;
  width: 60px;
  object-fit: contain;
}

.logo-cart i {
  font-size: 27px;
  color: #707070;
  cursor: pointer;
  transition: color 0.3s ease;
}

.logo-cart i:hover {
  color: #333;
}

.cart-counter {
  position: absolute;
  top: -10px;
  right: -10px;
  background: var(--accent-color);
  color: #fff;
  font-size: 12px;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.main-images {
  position: relative;
  height: 210px;
}

.main-images img {
  position: absolute;
  height: auto;
  width: 150px;
  object-fit: cover;
  transform: rotate(18deg);
  left: 50%;
  top: 35%;
  z-index: -1;
  opacity: 0;
  transform: translate(-50%, -50%);
  transition: opacity 0.5s ease;
}

.main-images img.active {
  opacity: 1;
}

.shoe-details .shoe_name {
  font-size: 24px;
  font-weight: 500;
  color: #161616;
}

.shoe-details p {
  font-size: 12px;
  font-weight: 400;
  color: #333;
  text-align: justify;
}

.shoe-details .stars i {
  margin: 0 -1px;
  color: #333;
}

.color-price {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 10px;
}

.color-option {
  display: flex;
  align-items: center;
}

.color-option .color {
  font-size: 18px;
  font-weight: 500;
  color: #333;
  margin-right: 8px;
}

.circles {
  display: flex;
}

.circles .circle {
  height: 18px;
  width: 18px;
  background: #0071c7;
  border-radius: 50%;
  margin: 0 4px;
  cursor: pointer;
  border: 1px solid var(--text-color);
  transition: all 0.4s ease;
}

.price {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.price .price_num {
  font-size: 25px;
  font-weight: 600;
  color: #707070;
}

.price .price_letter {
  font-size: 10px;
  font-weight: 600;
  margin-top: -4px;
  color: #707070;
}

.quantity-selector {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 20px;
}

.quantity-selector button {
  background: var(--primary-color);
  color: #fff;
  border: none;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.quantity-selector span {
  margin: 0 10px;
  font-size: 18px;
}

.button {
  position: relative;
  height: 50px;
  width: 100%;
  border-radius: 25px;
  margin-top: 30px;
  overflow: hidden;
}

.button .button-layer {
  position: absolute;
  height: 100%;
  width: 300%;
  left: -100%;
  background-image: linear-gradient(135deg,
      var(--primary-color),
      var(--accent-color),
      var(--primary-color),
      var(--accent-color));
  transition: all 0.4s ease;
  border-radius: 25px;
}

.button:hover .button-layer {
  left: 0;
}

.button button {
  position: relative;
  height: 100%;
  width: 100%;
  background: none;
  outline: none;
  border: none;
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 1px;
  color: #fff;
}

.toast {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: var(--primary-color);
  color: #fff;
  padding: 10px 20px;
  border-radius: 5px;
  animation: fadeInOut 3s ease-in-out;
  z-index: 9999;
}

@keyframes fadeInOut {

  0%,
  100% {
    opacity: 0;
  }

  10%,
  90% {
    opacity: 1;
  }
}
</style>