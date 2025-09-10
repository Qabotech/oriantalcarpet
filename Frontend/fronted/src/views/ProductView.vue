<template>
  <div class="body">
    <img
      src="https://images.unsplash.com/photo-1736421062379-743fc524ec37?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
      alt="" class="bg" />
    <div class="section-fluid-main">
      <div class="bg-color">
        <RouterLink to="/Store">
          <i @click="goBack"
            class="fa-solid fa-circle-xmark absolute cursor-pointer! left-5 z-50 top-5 text-[var(--primary-color)] text-[1.5rem]"></i>
        </RouterLink>
        <div class="section">
          <div class="info-wrap mob-margin">
            <p class="title-up">Oriental Carpet</p>
            <h2>{{ product.name }}</h2>
            <h4>${{ product.price }} <span class="Angebot"></span></h4>
            <div class="section-fluid">
              <input class="desc-btn" type="radio" id="desc-1" name="desc-btn" checked />
              <label for="desc-1">Description</label>
              <input class="desc-btn" type="radio" id="desc-2" name="desc-btn" />
              <label for="desc-2">Details</label>
              <input class="desc-btn" type="radio" id="desc-3" name="desc-btn" />
              <label for="desc-3">Story</label>
              <div class="section-fluid desc-sec accor-1">
                <p>{{ product.description }}</p>
              </div>
              <div class="section-fluid desc-sec accor-2">
                <div class="section-inline">
                  <p><span>{{ product.width }}</span>cm<br />Width</p>
                </div>
                <div class="section-inline">
                  <p><span>{{ product.height }}</span>cm<br />Height</p>
                </div>
                <div class="section-inline">
                  <p><span>{{ product.thickness }}</span>cm<br />Thickness</p>
                </div>
              </div>
              <div class="section-fluid desc-sec accor-3">
                <p>{{ product.story }}</p>
              </div>
            </div>
            <h5>Choose upholstery:</h5>
          </div>
          <div class="clearfix"></div>
          <div class="color-btn-wrap">
            <!-- Dynamic Color Buttons -->
            <div v-for="(image, index) in product.images" :key="image.id">
              <input class="color-btn" type="radio" :id="'color-' + (index + 1)" name="color-btn" :value="index"
                v-model="selectedColorIndex" />
              <label :class="['color-' + (index + 1), { 'first-color': index === 0 }]" :for="'color-' + (index + 1)"
                :style="{ backgroundImage: `url(${image.url})` }"></label>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="info-wrap">
            <button class="btn" @click="addToCart">
              <i class="uil uil-shopping-cart icon"></i> Add To Cart
            </button>
          </div>

          <!-- Dynamic Image Wraps -->
          <div v-for="(image, index) in product.images" :key="image.id" class="img-wrap"
            :class="{ active: selectedColorIndex === index }" :style="{
              backgroundImage: `url(${image.url})`,
            }"></div>

          <!-- Dynamic Background Colors -->
          <div v-if="product.images" class="back-color" :style="{
            backgroundImage: `linear-gradient(196deg, var(--card-background), ${product.colors.split(',')[selectedColorIndex] || '#fff'
              })`,
          }"></div>

          <a href="https://front.codes/" class="logo" target="_blank">
            <img :src="product.logo" alt="" />
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      product: {
        id: null,
        name: "",
        description: "",
        stars: "",
        price: "",
        colors: "",
        story: "",
        width: "",
        height: "",
        thickness: "",
        images: [],
        logo: "",
      },
      selectedColorIndex: 0,
    };
  },
  mounted() {
    this.fetchProduct();
  },
  methods: {
    async fetchProduct() {
      const productId = this.$route.params.id; // Get the ID from the URL
      try {
        const response = await fetch(`https://apicarpets.alowlaomar.de/api/prayer-mats/${productId}`);
        const data = await response.json();
        this.product = data; // Assign the API response to the product object
      } catch (error) {
        console.error("Error fetching product data:", error);
      }
    },
    addToCart() {
      const cart = JSON.parse(localStorage.getItem("cart") || "[]");
      const selectedColor = this.product.colors.split(",")[this.selectedColorIndex];

      const cartItem = {
        id: this.product.id,
        name: this.product.name,
        price: this.product.price,
        color: selectedColor,
        image: this.product.images[this.selectedColorIndex].url,
        quantity: 1,
      };

      // Check if item exists with same ID and color
      const existingItem = cart.find(
        (item) => item.id === cartItem.id && item.color === cartItem.color
      );

      if (existingItem) {
        existingItem.quantity += 1;
      } else {
        cart.push(cartItem);
      }

      localStorage.setItem("cart", JSON.stringify(cart));

      // Trigger storage event to update other components
      window.dispatchEvent(new Event("storage"));
    },
  },
};
</script>

<style scoped>
.color-btn-wrap {
  display: flex;
  gap: 2rem;

}

.bg {
  width: 100vw;
  height: 100%;
  position: absolute;
  z-index: 5;
  object-fit: cover;
}

.bg-color {
  background: rgba(255, 255, 255, 1);
  z-index: 5;
  border-radius: 2rem;
  box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
}

.bg-color * {
  color: var(--accent-color);
}

/* Add your CSS styles here */
.img-wrap {
  opacity: 0;
  transition: opacity 550ms linear;
}

.img-wrap.active {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.body {
  font-weight: 400;
  font-size: 15px;
  line-height: 1.7;
  color: #fff;
  background-color: #1f2029;
  max-height: 100vh;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  justify-content: center;
  align-items: center;
  position: relative;
}

p {
  font-weight: 400;
  font-size: 16px;
  line-height: 1.7;
  color: #fff;
  margin: 0;
}

.section-fluid-main {
  position: relative;
  width: 100vw;
  height: 100vh;
  display: flex;
  overflow: hidden;
  align-items: center;
  justify-content: center;
}

.section {
  position: relative;
  max-width: 80vw;
  min-width: 60vw;
  width: auto;
  margin: 0 auto;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-wrap: wrap;
  flex-wrap: wrap;
  padding: 100px 0;
}

.section-fluid {
  position: relative;
  width: 100%;
  display: block;
}

[type="radio"]:checked,
[type="radio"]:not(:checked) {
  position: absolute;
  visibility: hidden;
}

.color-btn:checked+label,
.color-btn:not(:checked)+label {
  position: relative;
  height: 40px;
  transition: all 200ms linear;
  border-radius: 4px;
  width: 40px;
  overflow: hidden;
  border: none;
  cursor: pointer;
  display: block;
  color: #ffeba7;
  margin-right: 10px;
  box-shadow: 0 12px 35px 0 rgba(16, 39, 112, 0.25);
  z-index: 10;
  background-position: 60px;
  background-size: 130px;
  border: 3px solid transparent;
}

.color-btn:checked+label {
  border-color: #434343;
  transform: scale(1.1);
}

label.first-color {
  margin-left: 500px;
  background-image: url("https://assets.codepen.io/1462889/mat1.jpg");
}

.img-wrap {
  position: absolute;
  top: 100px;
  left: 0;
  width: 500px;
  height: 410px;
  display: inline-block;
  z-index: 9;
  transition: all 550ms linear;
  transition-delay: 100ms;
  background-position: center top;
  background-size: contain;
  background-repeat: no-repeat;
  opacity: 0;
}

.for-color-1:checked~.img-wrap.matt-1 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.img-wrap.matt-2 {
  background-image: url("https://assets.codepen.io/1462889/ch2.png");
}

.for-color-2:checked~.img-wrap.matt-2 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.img-wrap.matt-3 {
  background-image: url("https://assets.codepen.io/1462889/ch3.png");
}

.for-color-3:checked~.img-wrap.matt-3 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.img-wrap.matt-4 {
  background-image: url("https://assets.codepen.io/1462889/ch4.png");
}

.for-color-4:checked~.img-wrap.matt-4 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.img-wrap.matt-5 {
  background-image: url("https://assets.codepen.io/1462889/ch5.png");
}

.for-color-5:checked~.img-wrap.matt-5 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.img-wrap.matt-6 {
  background-image: url("https://assets.codepen.io/1462889/ch6.png");
}

.for-color-6:checked~.img-wrap.matt-6 {
  opacity: 1;
  animation: shake 0.7s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

@keyframes shake {

  10%,
  90% {
    transform: translate3d(-1px, 0, 0) rotate(-1deg);
  }

  20%,
  80% {
    transform: translate3d(2px, 0, 0) rotate(2deg);
  }

  30%,
  50%,
  70% {
    transform: translate3d(-3px, 0, 0) rotate(-3deg);
  }

  40%,
  60% {
    transform: translate3d(3px, 0, 0) rotate(3deg);
  }
}

.back-color {
  position: fixed;

  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: none;
  z-index: 1;
  background-image: linear-gradient(196deg, #f1a9a9, #e66767);
  transition: all 250ms linear;
  transition-delay: 300ms;
}

.back-color.matt-2 {
  background-image: linear-gradient(196deg, #4c4c4c, #262626);
  opacity: 0;
}

.for-color-2:checked~.back-color.matt-2 {
  opacity: 1;
}

.back-color.matt-3 {
  background-image: linear-gradient(196deg, #8a9fb2, #5f7991);
  opacity: 0;
}

.for-color-3:checked~.back-color.matt-3 {
  opacity: 1;
}

.back-color.matt-4 {
  background-image: linear-gradient(196deg, #97afc3, #6789a7);
  opacity: 0;
}

.for-color-4:checked~.back-color.matt-4 {
  opacity: 1;
}

.back-color.matt-5 {
  background-image: linear-gradient(196deg, #afa6a0, #8c7f76);
  opacity: 0;
}

.for-color-5:checked~.back-color.matt-5 {
  opacity: 1;
}

.back-color.matt-6 {
  background-image: linear-gradient(196deg, #aaadac, #838786);
  opacity: 0;
}

.for-color-6:checked~.back-color.matt-6 {
  opacity: 1;
}

.info-wrap {
  position: relative;
  margin-left: 500px;
  z-index: 10;
  display: block;
  text-align: left;
}

.title-up {
  font-family: "Poppins", sans-serif;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 13px;
  line-height: 1.2;
  color: #fff;
  margin-top: 0;
  margin-bottom: 10px;
}

h2 {
  font-family: "Poppins", sans-serif;
  font-weight: 800;
  font-size: 34px;
  line-height: 1.2;
  color: #fff;
  margin-top: 0;
  margin-bottom: 10px;
}

h4 {
  font-family: "Poppins", sans-serif;
  font-weight: 500;
  font-size: 26px;
  line-height: 1.2;
  color: #fff;
  margin-top: 0;
  margin-bottom: 30px;
}

h4 span {
  text-decoration: line-through;
  font-size: 20px;
  opacity: 0.6;
  padding-left: 15px;
}

h5 {
  font-family: "Poppins", sans-serif;
  font-weight: 600;
  font-size: 18px;
  line-height: 1.2;
  color: #fff;
  margin-top: 0;
  margin-bottom: 20px;
}

.desc-btn:checked+label,
.desc-btn:not(:checked)+label {
  position: relative;
  transition: all 200ms linear;
  display: inline-block;
  border: none;
  cursor: pointer;
  color: var(--accent-color) !important;
  font-family: "Poppins", sans-serif;
  font-weight: 600;
  font-size: 18px;
  line-height: 1.2;
  color: #fff;
  margin-right: 25px;
  opacity: 0.5;
}

.desc-btn:checked+label {
  opacity: 1;
}

.desc-btn:not(:checked)+label:hover {
  opacity: 0.8;
}

.desc-sec {
  padding-top: 20px;
  padding-bottom: 30px;
  transition: all 250ms linear;
  opacity: 0;
  overflow: hidden;
  pointer-events: none;
  transform: translateY(20px);
}

.desc-sec.accor-2,
.desc-sec.accor-3 {
  position: absolute;
  top: 25px;
  left: 0;
  width: 100%;
  z-index: 2;
}

#desc-1:checked~.desc-sec.accor-1,
#desc-2:checked~.desc-sec.accor-2,
#desc-3:checked~.desc-sec.accor-3 {
  opacity: 1;
  pointer-events: auto;
  transform: translateY(0);
}

.section-inline {
  position: relative;
  display: inline-block;
  margin-right: 20px;
}

.section-inline p span {
  font-size: 30px;
  line-height: 1.1;
}

.btn {
  position: relative;
  font-family: "Poppins", sans-serif;
  font-weight: 500;
  font-size: 14px;
  line-height: 2;
  height: 48px;
  border-radius: 4px;
  width: 210px;
  letter-spacing: 1px;
  display: -webkit-inline-flex;
  display: -ms-inline-flexbox;
  display: inline-flex;
  -webkit-align-items: center;
  -moz-align-items: center;
  -ms-align-items: center;
  align-items: center;
  -webkit-justify-content: center;
  -moz-justify-content: center;
  -ms-justify-content: center;
  justify-content: center;
  border: none;
  cursor: pointer;
  overflow: hidden;
  background-color: transparent;
  color: #fff;
  box-shadow: 0 6px 15px 0 rgba(16, 39, 112, 0.15);
  transition: all 250ms linear;
  text-decoration: none;
  margin-top: 50px;
}

.icon {
  padding-right: 7px;
  font-size: 20px;
}

.btn:before {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  content: "";
  z-index: -1;
  background-color: #944852;
  transition: background-color 250ms 300ms ease;
}

.btn:hover {
  box-shadow: 0 12px 35px 0 rgba(16, 39, 112, 0.25);
  background-color: #000;
}

.for-color-2:checked~.info-wrap .btn:before {
  background-color: #1a1a1a;
}

.for-color-3:checked~.info-wrap .btn:before {
  background-color: #40566e;
}

.for-color-4:checked~.info-wrap .btn:before {
  background-color: #5e89b2;
}

.for-color-5:checked~.info-wrap .btn:before {
  background-color: #8c7f76;
}

.for-color-6:checked~.info-wrap .btn:before {
  background-color: #5d6160;
}

.clearfix {
  width: 100%;
}

.clearfix::after {
  display: block;
  clear: both;
  content: "";
}

.logo {
  position: absolute;
  top: 25px;
  left: 25px;
  display: block;
  z-index: 1000;
  transition: all 250ms linear;
}

.logo img {
  height: 26px;
  width: auto;
  display: block;
  transition: filter 250ms 700ms linear;
}

@media screen and (max-width: 1024px) {
  .color-btn-wrap {
    margin: auto;
  }

  .section {
    margin: 0 auto;
    text-align: center;
    max-width: calc(100% - 40px);
    width: 90vw;
    max-height: 80vh;
    overflow-y: scroll;
    position: relative;
  }

  .section a {
    position: absolute;
    top: 0;
    left: 0;
  }

  .bg-color {
    padding: 1rem 0;
    position: relative;

  }

  .section::-webkit-scrollbar {
    width: 10px;
    display: block;
  }

  /* Track */
  .section::-webkit-scrollbar-track {
    box-shadow: inset 0 0 5px var(--text-color);
    border-radius: 10px;
  }

  /* Handle */
  .section::-webkit-scrollbar-thumb {
    background: var(--accent-color);
    border-radius: 10px;
  }

  label.first-color {
    margin-left: 0;
  }

  .info-wrap {
    margin-left: 0;
    width: 370px;
    margin: 0 auto;
    text-align: center;
  }

  .img-wrap {
    width: 375px;
    height: 308px;
    left: 50%;
    margin-left: -190px;
  }

  .mob-margin {
    margin-top: 320px;
  }

  .desc-btn:checked+label,
  .desc-btn:not(:checked)+label {
    margin-right: 15px;
    margin-left: 15px;
  }

  .color-btn:checked+label,
  .color-btn:not(:checked)+label {
    height: 40px;
    width: 40px;
    margin: 5px auto;
    text-align: center;
  }

  .section-inline {
    margin: 0 5px;
  }
}

@media screen and (max-width: 575px) {
  .info-wrap {
    width: 280px;
  }

  .color-btn:checked+label,
  .color-btn:not(:checked)+label {
    height: 30px;
    width: 30px;
  }

  .section-inline p span {
    font-size: 24px;
    line-height: 1.1;
  }

  .section-inline p {
    font-size: 14px;
  }
}
</style>
