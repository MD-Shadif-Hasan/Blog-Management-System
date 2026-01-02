<template>
  <div class="forgot-container">
    <div class="forgot-card">
      <div class="forgot-header">
        <div class="icon-circle">🔒</div>
        <h1>Forgot Password?</h1>
        <p>Enter your email address and we'll send you a link to reset your password.</p>
      </div>

      <form @submit.prevent="sendResetLink" class="forgot-form">
        <div class="form-group">
          <label>Email Address</label>
          <input 
            v-model="email" 
            type="email" 
            placeholder="example@mail.com" 
            required
          >
        </div>

        <button type="submit" class="reset-btn">
          Send Reset Link
        </button>
      </form>

      <div class="forgot-footer">
        <router-link to="/login" class="back-to-login">
          ← Back to Login
        </router-link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.forgot-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  background-color: #f8f9fa;
  padding: 20px;
}

.forgot-card {
  background: #ffffff;
  width: 100%;
  max-width: 400px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
  text-align: center;
}

.icon-circle {
  font-size: 40px;
  background: #ebf5ff;
  width: 80px;
  height: 80px;
  line-height: 80px;
  border-radius: 50%;
  margin: 0 auto 20px;
}

.forgot-header h1 {
  color: #2c3e50;
  font-size: 24px;
  margin-bottom: 10px;
}

.forgot-header p {
  color: #7f8c8d;
  font-size: 14px;
  line-height: 1.5;
  margin-bottom: 30px;
}

.forgot-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
  text-align: left;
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
  padding: 13px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.reset-btn:hover {
  background-color: #2980b9;
}

.forgot-footer {
  margin-top: 25px;
}

.back-to-login {
  color: #7f8c8d;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  transition: color 0.2s;
}

.back-to-login:hover {
  color: #3498db;
}
</style>
<script>
import axios from 'axios'

export default {
  data() {
    return {
      email: ''
    }
  },
  methods: {
    async sendResetLink() {
      try {
        await axios.post('/forgot-password', { email: this.email })
        alert('Reset link sent!')
      } catch (err) {
        alert('Error: ' + err.message)
      }
    }
  }
}
</script>