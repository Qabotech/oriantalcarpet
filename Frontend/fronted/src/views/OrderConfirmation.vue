<template>
    <div class="h-screen! w-screen! flex items-center justify-center">
        <div class="order-confirmation w-[80%]">
            <h1>Order Confirmation</h1>
            <div v-if="orderDetails" class="confirmation-details">
                <h2>Thank you for your purchase, {{ orderDetails.payer.name.given_name }}!</h2>

                <!-- Transaction Details -->
                <div class="section">
                    <h3>Transaction Details</h3>
                    <p><strong>Order ID:</strong> {{ orderDetails.id }}</p>
                    <p><strong>Status:</strong> {{ orderDetails.status }}</p>
                    <p><strong>Amount:</strong> {{ orderDetails.purchase_units[0].amount.value }} {{
                        orderDetails.purchase_units[0].amount.currency_code }}</p>
                    <p><strong>Payment Date:</strong> {{ formatDate(orderDetails.create_time) }}</p>
                </div>

                <!-- Shipping Address -->
                <div class="section">
                    <h3>Shipping Address</h3>
                    <p>{{ orderDetails.payer.name.given_name }}</p>
                    <p>{{ shippingAddress.address_line_1 }}</p>
                    <p>{{ shippingAddress.admin_area_2 }}, {{ shippingAddress.admin_area_1 }} {{
                        shippingAddress.postal_code
                    }}</p>
                    <p>{{ shippingAddress.country_code }}</p>
                </div>

                <!-- Purchased Items -->
                <div class="section">
                    <h3>Purchased Items</h3>
                    <ul>
                        <li v-for="item in purchasedItems" :key="item.id" class="item">
                            <span>{{ item.name }} ({{ item.quantity }} x {{ item.price }} {{
                                orderDetails.purchase_units[0].amount.currency_code }})</span>
                            <span>{{ (item.quantity * item.price).toFixed(2) }} {{
                                orderDetails.purchase_units[0].amount.currency_code }}</span>
                        </li>
                    </ul>
                    <p class="total">
                        <strong>Total:</strong> {{ orderDetails.purchase_units[0].amount.value }} {{
                            orderDetails.purchase_units[0].amount.currency_code }}
                    </p>
                </div>

                <!-- Back to Home -->
                <RouterLink to="/" class="back-home">Back to Home</RouterLink>
            </div>
            <div v-else>
                <p>Loading order details...</p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            orderDetails: null,
            purchasedItems: [],
            shippingAddress: null,
        };
    },
    mounted() {
        this.loadOrderDetails();
        this.saveOrder();
    },
    methods: {
        // Load order details from localStorage
        loadOrderDetails() {
            const order = JSON.parse(localStorage.getItem("orderDetails"));
            if (order) {
                this.orderDetails = order;
                this.shippingAddress = order.purchase_units[0].shipping.address;
                this.purchasedItems = JSON.parse(localStorage.getItem("cart")) || [];
            } else {
                this.$router.push("/"); // Redirect to home if no order details are found
            }
        },

        // Format date for display
        formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString();
        },
        async saveOrder() {
            const orderData = {
                order_id: this.orderDetails.id,
                payer_name: this.orderDetails.payer.name.given_name + ' ' + this.orderDetails.payer.name.surname,
                payer_email: this.orderDetails.payer.email_address,
                amount: this.orderDetails.purchase_units[0].amount.value,
                currency: this.orderDetails.purchase_units[0].amount.currency_code,
                status: this.orderDetails.status,
                shipping_address: this.shippingAddress,
                items: this.purchasedItems,
            };

            try {
                const response = await fetch('/api/orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(orderData),
                });

                if (!response.ok) {
                    throw new Error('Failed to save order');
                }

                const result = await response.json();
                console.log('Order saved:', result);
            } catch (error) {
                console.error('Error saving order:', error);
            }
        },
    },
};
</script>

<style scoped>
.order-confirmation {
    max-width: 800px;
    margin: 2rem auto;
    padding: 1rem;
    background: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #005280;
}

.confirmation-details {
    margin-top: 1.5rem;
}

.section {
    margin-bottom: 2rem;
}

h3 {
    color: #005280;
    border-bottom: 2px solid #005280;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
}

.item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.total {
    text-align: right;
    font-size: 1.2rem;
    margin-top: 1rem;
}

.back-home {
    display: block;
    text-align: center;
    margin-top: 2rem;
    padding: 0.75rem;
    background: #005280;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    transition: background 0.3s ease;
}

.back-home:hover {
    background: #003f5f;
}
</style>