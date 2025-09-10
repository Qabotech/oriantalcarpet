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

<template>
  <div class="navbg"></div>
  <div class="checkout-container min-h-[90vh] flex flex-col justify-center overflow-y-scroll">
    <!-- Address Management -->
    <div class="address-section">
      <h2>Shipping Address</h2>

      <div v-if="showAddressForm" class="address-form">
        <input v-model="newAddress.name" placeholder="Full Name" />
        <input v-model="newAddress.street" placeholder="Street" />
        <input v-model="newAddress.city" placeholder="City" />
        <input v-model="newAddress.state" placeholder="State" />
        <input v-model="newAddress.zip" placeholder="ZIP Code" />
        <input v-model="newAddress.country" placeholder="Country" />
        <button @click="saveAddress">Save Address</button>
        <br>
        <button @click="showAddressForm = false">Cancel</button>
      </div>
      <div class="noAddress flex items-center gap-4" v-if="!address">

        <button @click="showAddressForm = true" class="add-address-btn w-full">continue as guest</button>
        <b>OR</b>
        <button class="add-address-btn w-full">Login</button>
      </div>
      <div class="address-list">
        <div v-for="address in addresses" :key="address.id" class="address-card"
          :class="{ selected: selectedAddressId === address.id }" @click="selectAddress(address.id)">
          <button class="remove-address-btn" @click.stop="removeAddress(address.id)">×</button>
          <p>{{ address.name }}</p>
          <p>{{ address.street }}</p>
          <p>{{ address.city }}, {{ address.state }} {{ address.zip }}</p>
          <p>{{ address.country }}</p>
        </div>
      </div>
      <button @click="showAddressForm = true" class="add-address-btn" v-if="address">Add New Address</button>
    </div>

    <!-- PayPal Button -->
    <div id="paypal-button-container"></div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      showAddressForm: false,
      ApiClient: "AW7iFUUg1eKoUeNIXIPP01YFZqb1t12QkrCvvZunOkyt7231iUqQqfDvW_xL8q2Rm3ITtrtNcLwKuM0q",
      selectedAddressId: null,
      newAddress: {
        name: "",
        street: "",
        city: "",
        state: "",
        zip: "",
        country: "",
      },
      addresses: [],
      totalAmount: 0,
    };
  },
  mounted() {
    this.loadAddresses();
    this.loadTotalAmount();
    this.loadPayPalScript();
  },
  methods: {
    loadAddresses() {
      const savedAddresses = localStorage.getItem("addresses");
      if (savedAddresses) {
        this.addresses = JSON.parse(savedAddresses);
      }
    },
    loadTotalAmount() {
      const storedTotal = localStorage.getItem("totalPrice");
      if (storedTotal) {
        this.totalAmount = parseFloat(storedTotal);
      }
    },
    saveAddress() {
      this.addresses.push({
        id: Date.now(),
        ...this.newAddress,
      });
      localStorage.setItem("addresses", JSON.stringify(this.addresses));
      this.showAddressForm = false;
      this.newAddress = { name: "", street: "", city: "", state: "", zip: "", country: "" };
    },
    selectAddress(addressId) {
      this.selectedAddressId = addressId;
    },
    removeAddress(addressId) {
      this.addresses = this.addresses.filter((address) => address.id !== addressId);
      localStorage.setItem("addresses", JSON.stringify(this.addresses));
      if (this.selectedAddressId === addressId) {
        this.selectedAddressId = null;
      }
    },
    loadPayPalScript() {
      const script = document.createElement("script");
      script.src = `https://www.paypal.com/sdk/js?client-id=${this.ApiClient}&currency=EUR`;
      script.addEventListener("load", this.initPayPal);
      document.body.appendChild(script);
    },
    initPayPal() {
      window.paypal
        .Buttons({
          createOrder: (data, actions) => {
            return actions.order.create({
              purchase_units: [
                {
                  amount: {
                    value: this.totalAmount.toFixed(2), // Use stored total price
                  },
                  shipping: {
                    address: this.getSelectedAddress(),
                  },
                },
              ],
            });
          },
          onApprove: (data, actions) => {
            return actions.order.capture().then((details) => {
              alert("Transaction completed by " + details.payer.name.given_name);
              localStorage.removeItem("cart"); // Clear cart after payment
              localStorage.removeItem("totalPrice");
            });
          },
          onError: (err) => {
            console.error("PayPal error:", err);
          },
        })
        .render("#paypal-button-container");
    },
    getSelectedAddress() {
      const address = this.addresses.find((a) => a.id === this.selectedAddressId);
      return address
        ? {
          address_line_1: address.street,
          admin_area_2: address.city,
          admin_area_1: address.state,
          postal_code: address.zip,
          country_code: address.country,
        }
        : {};
    },
  },
};
</script>

<template>
    <section>
        <div class="edit-container">
            <h1>Edit Profile</h1>
            <form @submit.prevent="updateProfile">
                <input type="text" v-model="customer.username" placeholder="User name" required>
                <input type="email" v-model="customer.email" placeholder="Email" required>
                <input type="password" v-model="customer.password"
                    placeholder="New Password (leave blank to keep current)">
                <input type="text" v-model="customer.phone" placeholder="Phone" required>
                <input type="text" v-model="customer.street" placeholder="Street" required>
                <input type="text" v-model="customer.houseNr" placeholder="Home number" required>
                <input type="text" v-model="customer.city" placeholder="City" required>
                <button type="submit">Update Profile</button>
            </form>
            <p>{{ message }}</p>
        </div>
    </section>
</template>

<script>
import axios from 'axios';

export default {
    name: 'EditView',
    data() {
        return {
            // The customer object will be populated with the API data.
            customer: {
                username: '',
                email: '',
                password: '',
                phone: '',
                street: '',
                houseNr: '',
                city: ''
            },
            message: ''
        };
    },
    mounted() {
        this.getCustomerData();
    },
    methods: {
        async getCustomerData() {
            try {
                const token = localStorage.getItem('token');
                const response = await axios.get('https://apicarpets.alowlaomar.de/api/customer', {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                });
                // Set the returned customer data into our form.
                // Note: if the API returns a different structure adjust accordingly.
                this.customer = {
                    ...response.data,
                    // Ensure houseNr is set from house_nr if needed.
                    houseNr: response.data.house_nr || ''
                };
            } catch (error) {
                console.error('Error fetching customer data:', error.response);
                this.message = error.response?.data?.message || 'Failed to load customer data.';
            }
        },
        async updateProfile() {
            try {
                const token = localStorage.getItem('token');
                // Copy the customer data and remove password if left empty.
                let updateData = { ...this.customer };
                if (!updateData.password) {
                    delete updateData.password;
                }
                const response = await axios.put('https://apicarpets.alowlaomar.de/api/customer', updateData, {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                });

                this.message = response.data.message || 'Profile updated successfully!';

            } catch (error) {
                console.error('Update error:', error.response);
                this.message = error.response?.data?.message || 'Profile update failed';
            }
        }
    }
};

</script>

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
</script><template>
  <div class="body">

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


<template>
    <section>
        <div class="profile-view">
            <h1>User Profile</h1>
            <div v-if="user" class="profile-details">
                <div class="profile-field">
                    <label>Username:</label>
                    <span>{{ user.username }}</span>
                </div>
                <div class="profile-field">
                    <label>Email:</label>
                    <span>{{ user.email }}</span>
                </div>
                <div class="profile-field">
                    <label>Phone:</label>
                    <span>{{ user.phone }}</span>
                </div>
                <div class="profile-field">
                    <label>Address:</label>
                    <span>{{ user.street }} {{ user.houseNr }}, {{ user.city }}</span>
                </div>
            </div>
            <div v-else>
                <p>Loading profile...</p>
            </div>
            <button @click="editProfile" class="edit-button">Edit Profile</button>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const user = ref(null);
const router = useRouter();

// Fetch user data from localStorage
onMounted(() => {
    const storedUser = JSON.parse(localStorage.getItem("user"));
    if (storedUser) {
        user.value = storedUser;
    } else {
        // Redirect to login if no user is found
        router.push("/login");
    }
});

// Function to navigate to the edit profile page
const editProfile = () => {
    router.push("/Edit");
};
</script>

<template>
  <main>
    <Wrapper />

  </main>
</template>

<script setup>
import { ref } from "vue";
import Wrapper from "@/components/Store/Wrapper.vue";

</script>
<script setup>
import userForm from '@/components/User/LoginSignUp.vue'
</script>
<template>
  <div class="wrapper flex w-screen h-screen justify-center items-center">
    <userForm />
  </div>
</template>
