<template>
  <div class="wrapper">
    <div class="main">
      <div class="imgSection">
        <div class="imgWrapper">
          <img
            v-for="(product, index) in products"
            :key="index"
            :src="product.image"
            :alt="product.alt"
            :class="[
              'prdImage',
              {
                'slide-in-blurred-left': isNext && currentProductIndex === index,
                'slide-in-blurred-right': isPrev && currentProductIndex === index,
              },
            ]"
            v-show="currentProductIndex === index"
          />
        </div>
        <img src="/logo.png" alt="logo" class="logo" />
      </div>
      <div class="infoSection">
        <div
          v-for="(product, index) in products"
          :key="index"
          :class="[
            'product',
            'product' + (index + 1),
            { hide: currentProductIndex !== index, show: currentProductIndex === index },
          ]"
        >
          <div class="productName">{{ product.name }}</div>
          <div class="productNo">{{ product.code }}</div>
          <div class="price">{{ product.price }}</div>
          <div class="more">
            <div class="coloring">
              <div class="productColor">FIND YOUR COLOR</div>
              <div class="colors">
                <div class="c1"></div>
                <div class="c2"></div>
                <div class="c3"></div>
              </div>
            </div>
            <div class="line"></div>
            <div class="rating">
              <div class="rate">{{ product.rating }}</div>
              <div class="productRate">Rate</div>
            </div>
          </div>
          <div class="actions">
            <div class="addToCart">ADD TO CART</div>
            <div class="addToWishlist">
              <div class="heart">&hearts;</div>
              ADD TO WISHLIST
            </div>
          </div>
        </div>
      </div>
      <div class="next" @click="nextProduct">&#8594;</div>
      <div class="pre" @click="prevProduct">&#8592;</div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick } from "vue";

const products = [
  {
    image: "matts/star-red.png",
    alt: "Stars Red",
    name: "Turkish style",
    code: "handmade",
    price: "€200.00",
    rating: "4.1 / 5",
  },
  {
    image: "matts/kabe-white.png",
    alt: "Kabe White",
    name: "Saudi style",
    code: "machine made",
    price: "€179.99",
    rating: "4.7 / 5",
  },
  {
    image: "matts/flower-pink.png",
    alt: "Flower Pink",
    name: "Malaysian style",
    code: "handmade",
    price: "€230.00",
    rating: "5 / 5",
  },
];

const currentProductIndex = ref(0);
const isNext = ref(false);
const isPrev = ref(false);

async function nextProduct() {
  isNext.value = true;
  isPrev.value = false;
  currentProductIndex.value = (currentProductIndex.value + 1) % products.length;

  // Reset animation after completion
  await nextTick();
  const currentImage = document.querySelector(`.h${currentProductIndex.value + 1}`);
  currentImage.addEventListener(
    "animationend",
    () => {
      isNext.value = false;
    },
    { once: true }
  );
}

async function prevProduct() {
  isPrev.value = true;
  isNext.value = false;
  currentProductIndex.value =
    (currentProductIndex.value - 1 + products.length) % products.length;

  // Reset animation after completion
  await nextTick();
  const currentImage = document.querySelector(`.h${currentProductIndex.value + 1}`);
  currentImage.addEventListener(
    "animationend",
    () => {
      isPrev.value = false;
    },
    { once: true }
  );
}
</script>

<style scoped>
:root {
  --primary-color: #1e3d2f;
  /* Dark Green */
  --accent-color: #c59b5f;
  /* Gold */
  --background-color: #f5efe4;
  /* Beige */
  --card-background: #e0d0b8;
  /* Dark Beige */
  --text-color: #15261b;
  /* Deep Green */
  --secondary-accent: #b38e5d;
  /* Muted Gold */
}
.product {
  height: 100% !important;
}
.wrapper {
  width: 100vw;
  height: auto;
  min-height: 50vh;
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 5em;
  margin-bottom: 10em;
}
.actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.main {
  display: flex;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
.imgSection {
  height: 70vh;
  width: 35vw;
  background-color: var(--accent-color);
  position: relative;
  border-radius: 15px;
  overflow: hidden;
}
.imgWrapper {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  transition: top 0.5s;
}
.infoSection {
  height: 60vh;
  width: 30vw;
  background-color: var(--primary-color);
  position: relative;
  margin-top: 5vh;
  margin-left: -150px;
  border-radius: 15px;
  box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.2);
}
.product2 {
  height: 300px;
  width: 300px;
  position: absolute;
  left: 33%;
}
.prdImage {
  width: 60%;
  position: absolute;
  top: 40%;
  left: 65%;
  transform: translate(-50%, -50%);
  z-index: 99;
  rotate: -15deg;
  max-width: 400px;
}
.logo {
  width: 130%;
  position: absolute;
  top: 0%;
  left: -40%;
  transform: rotate(-90deg);
  opacity: 0.2;
}
.productName {
  font-size: 25px;
  color: white;
}
.productNo {
  font-size: 13px;
  color: white;
  margin-top: 5px;
}
.price {
  font-size: 40px;
  color: white;
  margin-top: 10px;
}
.productColor {
  font-size: 10px;
  color: white;
  font-weight: bold;
}
.product {
  display: flex;
  justify-content: center;
  flex-direction: column;
  gap: 1em;
}
.colors {
  display: flex;
  margin-left: 5px;
}
.c1,
.c2,
.c3 {
  height: 15px;
  width: 15px;
  background-color: #c5c5c5;
  border-radius: 50%;
}
.c1 {
  box-shadow: 0 0 0 2px var(--primary-color), 0 0 0 3.5px var(--accent-color);
}
.c2 {
  background-color: #6c4b3f;
  margin-left: 10px;
}
.c3 {
  background-color: #daaf84;
  margin-left: 10px;
}
.rate {
  height: 60px;
  width: 60px;

  font-size: 12px;
  color: white;
  font-weight: bold;
  text-align: center;
  line-height: 60px;
  border-radius: 50%;
  border: 2px solid var(--accent-color);
}
.productRate {
  font-size: 10px;
  color: white;
  font-weight: bold;
}
.rating {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 1em;
}
.line {
  height: 100px;
  width: 2px;
  background-color: var(--accent-color);
}
.more {
  display: flex;
  gap: 2em;
}
.coloring {
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 2em;
}
.addToCart {
  height: 35px;
  width: 100px;
  background-color: var(--accent-color);
  border-radius: 25px;

  color: white;
  font-size: 11px;
  font-weight: bold;
  text-align: center;
  line-height: 35px;
  cursor: pointer;
}
.addToWishlist {
  width: 150px;
  display: flex;

  color: white;
  font-weight: bold;
  font-size: 10px;
  cursor: pointer;
}
.heart {
  line-height: 15px;
  font-size: 15px;
  color: var(--accent-color);
  margin-right: 5px;
}
.next,
.pre {
  height: 50px;
  width: 50px;
  background-color: #fff;
  border-radius: 50%;
  font-family: monospace;
  font-size: 25px;
  font-weight: bold;
  text-align: center;
  line-height: 45px;
  color: var(--accent-color);
  position: absolute;
  left: 100%;
  top: 50%;
  transform: translate(-50%, -50%);
  box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
  cursor: pointer;
  z-index: 999;
}
.pre {
  left: 0%;
  box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
}
.h1 {
  top: -30%;
}
.h3 {
  top: 130%;
}
.product1,
.product3 {
  height: 300px;
  width: 300px;
  position: absolute;
  left: 33%;
}
.show {
  opacity: 1;
  z-index: 100;
  transition: opacity 0.5s;
}
.hide {
  opacity: 0;
  transition: opacity 0.5s;
}

.slide-in-blurred-right {
  -webkit-animation: slide-in-blurred-right 0.6s cubic-bezier(0.23, 1, 0.32, 1) both;
  animation: slide-in-blurred-right 0.6s cubic-bezier(0.23, 1, 0.32, 1) both;
}
.slide-in-blurred-left {
  -webkit-animation: slide-in-blurred-left 0.6s cubic-bezier(0.23, 1, 0.32, 1) both;
  animation: slide-in-blurred-left 0.6s cubic-bezier(0.23, 1, 0.32, 1) both;
}
/* ----------------------------------------------
 * Generated by Animista on 2025-2-3 11:42:11
 * Licensed under FreeBSD License.
 * See http://animista.net/license for more info. 
 * w: http://animista.net, t: @cssanimista
 * ---------------------------------------------- */

/**
 * ----------------------------------------
 * animation slide-in-blurred-left
 * ----------------------------------------
 */
@-webkit-keyframes slide-in-blurred-left {
  0% {
    -webkit-transform: translateX(-1000px) scaleX(2.5) scaleY(0.2);
    transform: translateX(-1000px) scaleX(2.5) scaleY(0.2);
    -webkit-transform-origin: 100% 50%;
    transform-origin: 100% 50%;
    -webkit-filter: blur(40px);
    filter: blur(40px);
    opacity: 0;
  }
  100% {
    -webkit-transform: translateX(0) scaleY(1) scaleX(1);
    transform: translateX(0) scaleY(1) scaleX(1);
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    -webkit-filter: blur(0);
    filter: blur(0);
    opacity: 1;
  }
}
@keyframes slide-in-blurred-left {
  0% {
    -webkit-transform: translate(-1000px, -50%) scaleX(2.5) scaleY(0.2);
    transform: translate(-1000px, -50%) scaleX(2.5) scaleY(0.2);
    -webkit-transform-origin: 100% 50%;
    transform-origin: 100% 50%;
    -webkit-filter: blur(40px);
    filter: blur(40px);
    opacity: 0;
  }
  100% {
    -webkit-transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    -webkit-filter: blur(0);
    filter: blur(0);
    opacity: 1;
  }
}

/* ----------------------------------------------
 * Generated by Animista on 2025-2-3 12:12:30
 * Licensed under FreeBSD License.
 * See http://animista.net/license for more info. 
 * w: http://animista.net, t: @cssanimista
 * ---------------------------------------------- */

/**
 * ----------------------------------------
 * animation slide-in-blurred-right
 * ----------------------------------------
 */
@-webkit-keyframes slide-in-blurred-right {
  0% {
    -webkit-transform: translate(1000px, -50%) scaleX(2.5) scaleY(0.2);
    transform: translate(1000px, -50%) scaleX(2.5) scaleY(0.2);
    -webkit-transform-origin: 0% 50%;
    transform-origin: 0% 50%;
    -webkit-filter: blur(40px);
    filter: blur(40px);
    opacity: 0;
  }
  100% {
    -webkit-transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    -webkit-filter: blur(0);
    filter: blur(0);
    opacity: 1;
  }
}
@keyframes slide-in-blurred-right {
  0% {
    -webkit-transform: translate(1000px, -50%) scaleX(2.5) scaleY(0.2);
    transform: translate(1000px, -50%) scaleX(2.5) scaleY(0.2);
    -webkit-transform-origin: 0% 50%;
    transform-origin: 0% 50%;
    -webkit-filter: blur(40px);
    filter: blur(40px);
    opacity: 0;
  }
  100% {
    -webkit-transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    transform: translate(-50%, -50%) scaleY(1) scaleX(1);
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    -webkit-filter: blur(0);
    filter: blur(0);
    opacity: 1;
  }
}
</style>
