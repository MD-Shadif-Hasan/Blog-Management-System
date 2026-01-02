<template>
  <div class="register-container">
    <div class="register-card">
      <div class="register-header">
        <h1>Create Account</h1>
        <p>Join our community and start blogging</p>
      </div>

      <form @submit.prevent="register" class="register-form">
        <div class="profile-upload">
          <div class="preview-box">
            <img v-if="preview" :src="preview" alt="Preview" class="profile-preview">
            <div v-else class="placeholder-icon">📸</div>
          </div>
          <label for="file-upload" class="custom-file-upload">
            Choose Profile Picture
          </label>
          <input id="file-upload" type="file" @change="onFileChange" accept="image/*">
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label>Full Name</label>
            <input v-model="name" placeholder="John Doe" required>
          </div>

          <div class="form-group">
            <label>Username</label>
            <input v-model="username" placeholder="johndoe123" required>
          </div>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input v-model="email" type="email" placeholder="john@example.com" required>
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label>Password</label>
            <input v-model="password" type="password" placeholder="••••••••" required>
          </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <input v-model="password_confirmation" type="password" placeholder="••••••••" required>
          </div>
        </div>

        <button type="submit" class="register-btn">Sign Up</button>
      </form>

      <div class="register-footer">
        <p>Already have an account? <router-link to="/login">Login here</router-link></p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.register-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background-color: #f8f9fa;
  padding: 40px 20px;
}

.register-card {
  background: #ffffff;
  width: 100%;
  max-width: 500px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.register-header {
  text-align: center;
  margin-bottom: 30px;
}

.register-header h1 {
  color: #2c3e50;
  font-size: 26px;
  margin-bottom: 8px;
}

.register-header p {
  color: #7f8c8d;
  font-size: 14px;
}

/* Profile Picture Styling */
.profile-upload {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 25px;
}

.preview-box {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #f1f2f6;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border: 2px dashed #bdc3c7;
  margin-bottom: 10px;
}

.profile-preview {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.placeholder-icon {
  font-size: 30px;
}

.custom-file-upload {
  font-size: 13px;
  color: #3498db;
  cursor: pointer;
  font-weight: 600;
}

#file-upload {
  display: none;
}

/* Form Layout */
.register-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.form-group label {
  font-size: 13px;
  font-weight: 600;
  color: #34495e;
}

input {
  padding: 10px 15px;
  border: 1px solid #dcdde1;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.3s ease;
  outline: none;
}

input:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

/* Button */
.register-btn {
  background-color: #3498db;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
  margin-top: 15px;
}

.register-btn:hover {
  background-color: #2980b9;
}

.register-footer {
  margin-top: 20px;
  text-align: center;
  font-size: 14px;
  color: #7f8c8d;
}

.register-footer a {
  color: #3498db;
  text-decoration: none;
  font-weight: 600;
}

/* Responsive */
@media (max-width: 480px) {
  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<script>
import axios from 'axios'
import { useRouter } from 'vue-router'

export default {
  data() {
    return {
      name: '',
      username: '',
      email: '',
      password: '',
      password_confirmation: '',
      profile_picture: null,
      preview: null
    }
  },
  setup() {
    const router = useRouter()
    return { router }
  },
  watch: {
    profile_picture(newFile) {
      if (newFile) {
        this.preview = URL.createObjectURL(newFile)
      }
    }
  },
  methods: {
    onFileChange(e) {
      this.profile_picture = e.target.files[0]
    },
    async register() {
      const formData = new FormData()
      formData.append('name', this.name)
      formData.append('username', this.username)
      formData.append('email', this.email)
      formData.append('password', this.password)
      formData.append('password_confirmation', this.password_confirmation)
      if (this.profile_picture) {
        formData.append('profile_picture', this.profile_picture)
      }

      try {
        const res = await axios.post('/register', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })

        // ১. টোকেন সেভ করার এই লাইনটি ডিলিট করে দেওয়া হয়েছে
        // localStorage.setItem('token', res.data.token)

        // ২. ইউজারকে হোম পেজের পরিবর্তে লগইন পেজে রিডাইরেক্ট করা হচ্ছে
        this.router.push('/login')

        // ৩. সফল রেজিস্ট্রেশনের মেসেজ দেখানো
        alert('Registration successful! Please login to your account.')
        
      } catch (err) {
        alert('Registration failed: ' + (err.response?.data?.message || err.message))
      }
    }
  }
}
</script>