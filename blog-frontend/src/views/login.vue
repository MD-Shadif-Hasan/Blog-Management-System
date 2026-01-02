<template>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <h1>Welcome</h1>
        <p>Login to manage your blog posts</p>
      </div>

      <form @submit.prevent="login" class="login-form">
        <div class="form-group">
          <label>Email Address</label>
          <input 
            v-model="email" 
            type="email" 
            placeholder="example@mail.com" 
            required
          >
        </div>

        <div class="form-group">
          <label>Password</label>
          <input 
            v-model="password" 
            type="password" 
            placeholder="••••••••" 
            required
          >
        </div>

        <button type="submit" class="login-btn">Login</button>
      </form>

      <div class="login-footer">
        <router-link to="/forgot-password" class="forgot-link">Forgot Password?</router-link>
        <p class="register-text">
          Don't have an account? <router-link to="/register">Register here</router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* ফুল স্ক্রিন ব্যাকগ্রাউন্ড */
.login-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  background-color: #f8f9fa;
  padding: 20px;
}

/* লগইন কার্ড */
.login-card {
  background: #ffffff;
  width: 100%;
  max-width: 400px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

/* হেডার সেকশন */
.login-header {
  text-align: center;
  margin-bottom: 30px;
}

.login-header h1 {
  color: #2c3e50;
  font-size: 28px;
  margin-bottom: 10px;
}

.login-header p {
  color: #7f8c8d;
  font-size: 14px;
}

/* ফর্ম স্টাইলিং */
.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-size: 14px;
  font-weight: 600;
  color: #34495e;
}

input {
  padding: 12px 15px;
  border: 1px solid #dcdde1;
  border-radius: 8px;
  font-size: 15px;
  transition: all 0.3s ease;
  outline: none;
}

input:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

/* বাটন স্টাইল */
.login-btn {
  background-color: #3498db;
  color: white;
  padding: 13px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
  margin-top: 10px;
}

.login-btn:hover {
  background-color: #2980b9;
}

/* ফুটার সেকশন */
.login-footer {
  margin-top: 25px;
  text-align: center;
}

.forgot-link {
  color: #3498db;
  text-decoration: none;
  font-size: 14px;
  display: block;
  margin-bottom: 15px;
}

.forgot-link:hover {
  text-decoration: underline;
}

.register-text {
  font-size: 14px;
  color: #7f8c8d;
}

.register-text a {
  color: #3498db;
  text-decoration: none;
  font-weight: 600;
}
</style>

<script>
import axios from 'axios'
import { useRouter } from 'vue-router'

export default {
  data() {
    return {
      email: '',
      password: ''
    }
  },
  setup() {
    const router = useRouter()
    return { router }
  },
  methods: {
    async login() {
      try {
        const res = await axios.post('/login', { email: this.email, password: this.password })
        localStorage.setItem('token', res.data.token)
        this.router.push('/')
      } catch (err) {
        alert('Login failed: ' + (err.response?.data?.message || err.message))
      }
    }
  }
}
</script>