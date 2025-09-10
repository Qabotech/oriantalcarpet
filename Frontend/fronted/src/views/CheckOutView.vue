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
      <div class="noAddress flex items-center gap-4" v-if="!userAddress && !isLoggedIn">
        <button @click="showAddressForm = true" class="add-address-btn w-full">Continue as Guest</button>
        <b>OR</b>
        <RouterLink to="/login" class="add-address-btn w-full">Login</RouterLink>
      </div>
      <div class="address-list" v-if="userAddress || addresses.length > 0">
        <div v-if="userAddress" class="address-card selected">
          <p>{{ userAddress.name }}</p>
          <p>{{ userAddress.street }} {{ userAddress.house_nr }}</p>
          <p>{{ userAddress.zip }} {{ userAddress.city }} </p>
          <p>{{ userAddress.country }}</p>
        </div>
        <div v-for="address in addresses" :key="address.id" class="address-card"
          :class="{ selected: selectedAddressId === address.id }" @click="selectAddress(address.id)">
          <button class="remove-address-btn" @click.stop="removeAddress(address.id)">×</button>
          <p>{{ address.name }}</p>
          <p>{{ address.street }}</p>
          <p>{{ address.zip }} {{ address.city }}</p>
          <p>{{ address.country }}</p>
        </div>
      </div>
      <button @click="showAddressForm = true" class="add-address-btn" v-if="isLoggedIn && !userAddress">Add New
        Address</button>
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
      ApiClient: "Aa1HUlWfPf3-eOO0RGjIYpAZXxluRHCfnB2PFugXXZIY3RNxQX5Fo724rYFcPwXD6SGJQ80n67yxzry5", // Replace with your sandbox client ID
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
      userAddress: null,
      isLoggedIn: false,
    };
  },
  mounted() {
    this.loadUserAddress();
    this.loadAddresses();
    this.loadTotalAmount();
    this.loadPayPalScript();
  },
  methods: {
    // Load user address from localStorage
    loadUserAddress() {
      const user = JSON.parse(localStorage.getItem("user"));
      console.log("User data from localStorage:", user);

      if (user) {
        this.isLoggedIn = true;
        this.userAddress = {
          name: user.username,
          street: user.street,
          house_nr: user.house_nr, // Ensure this matches your data structure
          city: user.city,
          state: "", // Add state if available
          zip: user.zip, // Add ZIP if available
          country: "", // Add country if available
        };
      }
    },

    // Load saved addresses from localStorage
    loadAddresses() {
      const savedAddresses = localStorage.getItem("addresses");
      if (savedAddresses) {
        this.addresses = JSON.parse(savedAddresses);
      }
    },

    // Load total amount from localStorage
    loadTotalAmount() {
      const storedTotal = localStorage.getItem("totalPrice");
      if (storedTotal) {
        this.totalAmount = parseFloat(storedTotal);
      }
    },

    // Save a new address
    saveAddress() {
      if (!this.validateAddress(this.newAddress)) {
        alert("Please fill in all required address fields.");
        return;
      }

      this.addresses.push({
        id: Date.now(),
        ...this.newAddress,
      });
      localStorage.setItem("addresses", JSON.stringify(this.addresses));
      this.showAddressForm = false;
      this.newAddress = { name: "", street: "", city: "", state: "", zip: "", country: "" };
    },

    // Validate address fields
    validateAddress(address) {
      return (
        address.name &&
        address.street &&
        address.city &&
        address.zip &&
        address.country
      );
    },

    // Select an address
    selectAddress(addressId) {
      this.selectedAddressId = addressId;
    },

    // Remove an address
    removeAddress(addressId) {
      this.addresses = this.addresses.filter((address) => address.id !== addressId);
      localStorage.setItem("addresses", JSON.stringify(this.addresses));
      if (this.selectedAddressId === addressId) {
        this.selectedAddressId = null;
      }
    },

    // Load PayPal SDK script
    loadPayPalScript() {
      const script = document.createElement("script");
      script.src = `https://www.paypal.com/sdk/js?client-id=${this.ApiClient}&currency=EUR`;
      script.addEventListener("load", this.initPayPal);
      document.body.appendChild(script);
    },

    // Initialize PayPal buttons
    initPayPal() {
      window.paypal
        .Buttons({
          createOrder: (data, actions) => {
            if (!this.validateOrder()) {
              throw new Error("Please select a valid address and ensure the total amount is correct.");
            }

            return actions.order.create({
              purchase_units: [
                {
                  amount: {
                    currency_code: "EUR",
                    value: this.totalAmount.toFixed(2),
                    breakdown: {
                      item_total: {
                        currency_code: "EUR",
                        value: this.totalAmount.toFixed(2),
                      },
                    },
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
              // Save order details to localStorage
              localStorage.setItem("orderDetails", JSON.stringify(details));

              // Clear cart and total price
              localStorage.removeItem("cart");
              localStorage.removeItem("totalPrice");

              // Redirect to confirmation page
              this.$router.push("/order-confirmation");
            });
          },
          onError: (err) => {
            console.error("PayPal Error Details:", {
              error: err.toString(),
              correlationID: err.correlationID,
              details: err.details,
            });
            alert(`Payment Error: ${err.toString()}`);
          },
          validate: () => {
            if (!this.validateOrder()) {
              alert("Please select a valid address and ensure the total amount is correct.");
              return false;
            }
            return true;
          },
        })
        .render("#paypal-button-container");
    },

    // Validate order before submission
    validateOrder() {
      return (
        this.totalAmount > 0 &&
        (this.selectedAddressId || this.userAddress)
      );
    },

    // Get the selected address for PayPal
    getSelectedAddress() {
      const address = this.addresses.find((a) => a.id === this.selectedAddressId) || this.userAddress;

      if (!address) {
        throw new Error("No valid address selected.");
      }

      return {
        address_line_1: address.street + (address.house_nr ? ` ${address.house_nr}` : ""),
        admin_area_2: address.city || "",
        admin_area_1: address.state || "",
        postal_code: address.zip || "",
        country_code: address.country || "DE", // Default to Germany if missing
      };
    },
  },
};
</script>
<style scoped>
.navbg {
  background: var(--primary-color);
  width: 100vw;
  height: 3.5rem;
  position: absolute;
}

.add-address-btn {
  color: white;
  background: var(--accent-color);
  padding: 1rem;
  border-radius: 10px;
  margin-top: 1rem;
}

.checkout-container {
  max-width: 800px;
  margin: 3.5rem auto;
  padding: 20px;
}

.address-section {
  margin-bottom: 30px;
}

.address-form {
  border: 1px solid #ccc;
  padding: 15px;
  margin: 10px 0;
}

.address-form input {
  display: block;
  margin: 5px 0;
  padding: 8px;
  width: 100%;
}

.address-list {
  display: grid;
  grid-gap: 15px;
  margin-top: 15px;
}

.address-card {
  position: relative;
  border: 1px solid #ddd;
  padding: 15px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.address-card.selected {
  border-color: #007bff;
  background-color: #f0f8ff;
}

.remove-address-btn {
  position: absolute;
  top: 5px;
  right: 5px;
  background: #ff4444;
  color: white;
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  cursor: pointer;
  font-size: 16px;
  line-height: 1;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.remove-address-btn:hover {
  background: #cc0000;
}

#paypal-button-container {
  margin-top: 30px;
}
</style>