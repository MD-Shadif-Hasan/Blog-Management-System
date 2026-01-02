<template>
  <div class="reset-container">
    <div class="reset-card">
      <div class="reset-header">
        <div class="icon-circle">🔑</div>
        <h1>Reset Password</h1>
        <p>Please enter your new password to regain access to your account.</p>
      </div>

      <form @submit.prevent="reset" class="reset-form">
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
          <label>New Password</label>
          <input 
            v-model="password" 
            type="password" 
            placeholder="••••••••" 
            required
          >
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input 
            v-model="password_confirmation" 
            type="password" 
            placeholder="••••••••" 
            required
          >
        </div>

        <button type="submit" class="reset-btn">
          Reset Password
        </button>
      </form>

      <div class="reset-footer">
        <router-link to="/login" class="back-link">
          ← Back to Login
        </router-link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.reset-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 90vh;
  background-color: #f8f9fa;
  padding: 20px;
}

.reset-card {
  background: #ffffff;
  width: 100%;
  max-width: 450px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.icon-circle {
  font-size: 35px;
  background: #f0fdf4;
  width: 70px;
  height: 70px;
  line-height: 70px;
  border-radius: 50%;
  margin: 0 auto 20px;
  text-align: center;
}

.reset-header {
  text-align: center;
  margin-bottom: 30px;
}

.reset-header h1 {
  color: #2c3e50;
  font-size: 26px;
  margin-bottom: 10px;
}

.reset-header p {
  color: #7f8c8d;
  font-size: 14px;
  line-height: 1.5;
}

.reset-form {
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

.reset-btn {
  background-color: #3498db;
  color: white;
  padding: 14px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
  margin-top: 10px;
}

.reset-btn:hover {
  background-color: #2980b9;
}

.reset-footer {
  margin-top: 25px;
  text-align: center;
}

.back-link {
  color: #7f8c8d;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
}

.back-link:hover {
  color: #3498db;
}
</style>

<script>
import axios from 'axios'
import { useRouter } from 'vue-router'

export default {
  props: ['token'],
  data() {
    return {
      email: '',
      password: '',
      password_confirmation: ''
    }
  },
  setup() {
    const router = useRouter()
    return { router }
  },
  methods: {
    async reset() {
      try {
        await axios.post('/reset-password', {
          token: this.token,
          email: this.email,
          password: this.password,
          password_confirmation: this.password_confirmation
        })
        alert('Password reset!')
        this.router.push('/login')
      } catch (err) {
        alert('Error: ' + err.message)
      }
    }
  }
}
</script>