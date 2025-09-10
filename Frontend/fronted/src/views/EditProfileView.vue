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
                <input type="text" v-model="customer.zip" placeholder="ZIP Code" required>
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
            customer: {
                username: '',
                email: '',
                password: '',
                phone: '',
                street: '',
                houseNr: '',
                zip: '',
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
                this.customer = {
                    ...response.data,
                    houseNr: response.data.house_nr || '',
                    zip: response.data.zip || ''
                };
            } catch (error) {
                console.error('Error fetching customer data:', error.response);
                this.message = error.response?.data?.message || 'Failed to load customer data.';
            }
        },
        async updateProfile() {
            try {
                const token = localStorage.getItem('token');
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
<style scoped>
section {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background-image: url("https://images.unsplash.com/photo-1587809722949-d0d448d14c55?q=80&w=2057&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D");
}

.edit-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background: white;
    border-radius: 1rem;
    width: 80vw;
}

input {
    display: block;
    width: 100%;
    margin: 10px 0;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    padding: 10px 20px;
    background-color: #005280;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #6d44b8;
}
</style>