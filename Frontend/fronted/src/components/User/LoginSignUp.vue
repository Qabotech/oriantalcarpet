<template>
    <div class="main">
        <input type="checkbox" id="chk" aria-hidden="true">

        <!-- Signup Form -->
        <div class="signup">
            <form @submit.prevent="signupSubmit">
                <label for="chk" aria-hidden="true" class="header text-[#005280]! bg-[#eee]! m-0! w-full! pb-[2rem]!">
                    Sign up
                </label>
                <input type="text" v-model="signup.username" name="txt" placeholder="User name" required>
                <input type="email" v-model="signup.email" name="email" placeholder="Email" required>
                <input type="password" v-model="signup.password" name="pswd" placeholder="Password" required>
                <input type="tel" v-model="signup.phone" name="phone" placeholder="Phone" required>
                <input type="text" v-model="signup.street" name="Street" placeholder="Street" required>
                <input type="text" v-model="signup.house_nr" name="house_nr" placeholder="Home number" required>
                <input type="text" v-model="signup.zip" name="zip" placeholder="Zip" required>
                <input type="text" v-model="signup.city" name="City" placeholder="City" required>
                <button type="submit">Sign up</button>
                <p v-if="signupError" class="error-message">{{ signupError }}</p>
            </form>
        </div>

        <!-- Login Form -->
        <div class="login">
            <form @submit.prevent="loginSubmit">
                <label for="chk" aria-hidden="true" class="singup-Login-label">Sign Up</label>
                <label for="chk" aria-hidden="true">Login</label>
                <input type="email" v-model="login.email" name="email" placeholder="Email" required>
                <input type="password" v-model="login.password" name="pswd" placeholder="Password" required>
                <button type="submit">Login</button>
                <p v-if="loginError" class="error-message">{{ loginError }}</p>
            </form>
        </div>

        <!-- Display any messages -->
        <p>{{ message }}</p>
    </div>
</template>

<script>
export default {
    data() {
        return {
            signup: {
                username: '',
                email: '',
                password: '',
                phone: '',
                street: '',
                house_nr: '',
                zip: '',
                city: ''
            },
            login: {
                email: '',
                password: ''
            },
            message: '',
            signupError: '',
            loginError: ''
        };
    },
    methods: {
        validateEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        },
        validatePassword(password) {
            return password.length >= 8;
        },
        validatePhone(phone) {
            const regex = /^\d{10,}$/;
            return regex.test(phone);
        },
        validateZip(zip) {
            return zip.trim().length > 0;
        },
        async signupSubmit() {
            this.signupError = '';

            // Validate inputs
            if (!this.signup.username) {
                this.signupError = 'Username is required.';
                return;
            }
            if (!this.validateEmail(this.signup.email)) {
                this.signupError = 'Please enter a valid email address.';
                return;
            }
            if (!this.validatePassword(this.signup.password)) {
                this.signupError = 'Password must be at least 8 characters long.';
                return;
            }
            if (!this.validatePhone(this.signup.phone)) {
                this.signupError = 'Please enter a valid phone number (at least 10 digits).';
                return;
            }
            if (!this.signup.street || !this.signup.house_nr || !this.signup.city) {
                this.signupError = 'Address fields are required.';
                return;
            }
            if (!this.validateZip(this.signup.zip)) {
                this.signupError = 'Zip code is required.';
                return;
            }

            try {
                const response = await fetch('https://apicarpets.alowlaomar.de/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(this.signup) // Ensure you're sending the correct data
                });

                if (!response.ok) {
                    let errorMessage = 'Registration failed';
                    try {
                        const errorData = await response.json();
                        errorMessage = errorData.message || errorMessage;
                    } catch (parseError) {
                        errorMessage = response.statusText || errorMessage;
                    }
                    throw new Error(errorMessage);
                }

                const data = await response.json();
                this.message = "Registration successful!";
                this.signupError = '';

                // Trigger checkbox click to switch to login form
                document.getElementById('chk').click();
            } catch (error) {
                this.signupError = (error instanceof TypeError) ? "Registration failed" : error.message;
            }
        }

        ,
        async loginSubmit() {
            this.loginError = '';

            // Validate inputs
            if (!this.validateEmail(this.login.email)) {
                this.loginError = 'Please enter a valid email address.';
                return;
            }
            if (!this.validatePassword(this.login.password)) {
                this.loginError = 'Password must be at least 8 characters long.';
                return;
            }

            try {
                const payload = {
                    email: this.login.email,
                    password: this.login.password
                };

                console.log("Sending login request with payload:", payload);

                const response = await fetch('https://apicarpets.alowlaomar.de/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                console.log("Response status:", response.status);

                if (!response.ok) {
                    let errorMessage = 'Login failed';
                    try {
                        const errorData = await response.json();
                        console.log("Error data from server:", errorData);
                        errorMessage = errorData.message || errorMessage;
                    } catch (parseError) {
                        console.error("Failed to parse error response:", parseError);
                        errorMessage = response.statusText || errorMessage;
                    }
                    throw new Error(errorMessage);
                }

                const data = await response.json();
                console.log("Login successful! Response data:", data);

                // Save user information and token to localStorage
                localStorage.setItem("user", JSON.stringify(data.customer));
                localStorage.setItem("token", data.token);

                this.message = "Login successful!";
                this.loginError = '';

                // Force a re-render of the navigation bar
                window.dispatchEvent(new Event("storage"));

                // Redirect to the home page or profile page
                this.$router.push("/");
            } catch (error) {
                console.error("Login error:", error);
                this.loginError = (error instanceof TypeError) ? "Login failed" : error.message;
            }
        }
    }
};
</script>

<style scoped>
.header {
    border-radius: 0 0 44% 44%;
}

.error-message {
    color: red;
    text-align: center;
    margin-top: 10px;
    font-size: 14px;
    font-weight: bold;
    background: white;
    padding: 1rem 0;
    width: 90%;
    margin: auto;
    border-radius: 3rem;
}

.main {
    width: 60vw;
    height: 80vh;
    background: red;
    overflow: hidden;
    background: url("https://doc-08-2c-docs.googleusercontent.com/docs/securesc/68c90smiglihng9534mvqmq1946dmis5/fo0picsp1nhiucmc0l25s29respgpr4j/1631524275000/03522360960922298374/03522360960922298374/1Sx0jhdpEpnNIydS4rnN4kHSJtU1EyWka?e=view&authuser=0&nonce=gcrocepgbb17m&user=03522360960922298374&hash=tfhgbs86ka6divo3llbvp93mg4csvb38") no-repeat center/ cover;
    border-radius: 10px;
    box-shadow: 5px 20px 50px #000;
    background: rgb(255, 255, 255, 0.2);
}

#chk {
    display: none;
}

.signup {
    position: relative;
    width: 100%;
    height: 100%;
}

.signup form {
    height: 70vh;
    overflow-y: scroll;
}

label {
    color: #fff;
    font-size: 2.3em;
    justify-content: center;
    display: flex;
    margin: 50px;
    font-weight: bold;
    cursor: pointer;
    transition: .5s ease-in-out;
}

input {
    width: 60%;
    min-width: 280px;
    height: 3rem;
    background: white;
    justify-content: center;
    display: flex;
    margin: 0.8rem auto;
    padding: 12px;
    border: none;
    outline: none;
    border-radius: 5px;
}

button {
    width: 60%;
    height: 40px;
    margin: 10px auto;
    justify-content: center;
    display: block;
    color: #fff;
    background: #005280;
    font-size: 1em;
    font-weight: bold;
    margin-top: 30px;
    outline: none;
    border: none;
    border-radius: 5px;
    transition: .2s ease-in;
    cursor: pointer;
}

button:hover {
    background: #6d44b8;
}

.login {
    height: 85vh;
    background: #eee;
    border-radius: 60% / 10%;
    transform: translateY(-15vh);
    transition: .8s ease-in-out;
}

.signup {
    transition: .8s ease-in-out;
}

.login label {
    color: #005280;
    transform: scale(.6);
}

#chk:checked~.login {
    transform: translateY(-86vh);
    border-radius: 0;
}

#chk:checked~.login label {
    transform: scale(1);
    padding-top: 5rem;
}

.login label.singup-Login-label {
    display: none;
    opacity: 0;
    pointer-events: none;
    transform: translateY(-86vh);
    transition: .9s ease-in-out;
}

#chk:checked~.login label.singup-Login-label {
    opacity: 1;
    pointer-events: auto;
    transform: scale(0.6);
    padding-top: 5rem;
    display: flex;
}


#chk:checked~.signup {
    transform: scale(.5);
    transform: translateY(-86vh);
}
</style>
