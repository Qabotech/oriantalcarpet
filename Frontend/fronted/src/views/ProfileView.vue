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

<style scoped>
section {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100vw;
    background-image: url("https://images.unsplash.com/photo-1581879608672-f4b28f26c348?q=80&w=2022&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D");
}

.profile-view {
    width: 80vw;
    max-width: 600px;
    margin: 2rem auto;
    padding: 1rem;
    background: #f9f9f9;
    border-radius: 8px;
    box-shadow: rgba(6, 24, 44, 0.4) 0px 0px 0px 2px, rgba(6, 24, 44, 0.65) 0px 4px 6px -1px, rgba(255, 255, 255, 0.08) 0px 1px 0px inset;
}

h1 {
    text-align: center;
    color: #005280;
}

.profile-details {
    margin-top: 1.5rem;
}

.profile-field {
    margin-bottom: 1rem;
}

.profile-field label {
    font-weight: bold;
    margin-right: 0.5rem;
}

.profile-field span {
    color: #333;
}

.edit-button {
    display: block;
    width: 100%;
    padding: 0.75rem;
    background: #005280;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 1.5rem;
}

.edit-button:hover {
    background: #003f5f;
}
</style>