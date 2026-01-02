<template>
  <div class="blog-container">
    <header class="blog-header">
      <h1 class="page-title">Blog Posts</h1>
      
      <nav class="auth-nav">
        <div v-if="isAuthenticated" class="nav-links">
          <router-link to="/posts/create" class="btn btn-primary">Create Post</router-link>
          <router-link to="/my-posts" class="btn btn-outline">My Posts</router-link>
          <button @click="switchAccount" class="btn btn-warning">Another Account</button>
        </div>
        
        <div v-else class="nav-links">
          <router-link to="/login" class="btn btn-outline">Login</router-link>
          <router-link to="/register" class="btn btn-primary">Sign Up</router-link>
        </div>
      </nav>
    </header>

    <div v-show="loading" class="loading-spinner">
      <div class="spinner"></div>
      <p>Loading posts...</p>
    </div>

    <ul v-if="!loading" class="post-list">
      <li v-for="post in posts" :key="post.id" class="post-card">
        <div class="post-image-wrapper" v-if="post.image">
          <img :src="post.image" alt="Post image" class="post-image">
        </div>
        
        <div class="post-content">
          <router-link :to="`/posts/${post.id}`" class="post-title">
            {{ post.title }}
          </router-link>
          
          <p class="post-excerpt">{{ post.content.substring(0, 100) }}...</p>

          <div class="post-tags">
            <span v-for="tag in post.tags" :key="tag.id" class="tag">#{{ tag.name }}</span>
          </div>

          <div class="post-footer">
            <div class="post-stats">
              <span class="likes-count">❤️ {{ post.likes_count }} Likes</span>
            </div>
            
            <div v-if="isAuthenticated" class="post-actions">
              <button @click="toggleLike(post)" :class="['action-btn', post.is_liked ? 'liked' : '']">
                {{ post.is_liked ? 'Unlike' : 'Like' }}
              </button>
              <button @click="toggleBookmark(post)" :class="['action-btn', post.is_bookmarked ? 'bookmarked' : '']">
                {{ post.is_bookmarked ? 'Unbookmark' : 'Bookmark' }}
              </button>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      posts: [],
      loading: true,
      isAuthenticated: !!localStorage.getItem('token')
    }
  },
  mounted() {
    this.fetchPosts()
  },
  methods: {
    async fetchPosts() {
      try {
        const res = await axios.get('/posts')
        this.posts = res.data
      } catch (err) {
        // Error fetching posts message
        console.error('Error fetching posts:', err.message)
      } finally {
        this.loading = false
      }
    },
    async switchAccount() {
      // টোকেন রিমুভ করে অন্য একাউন্টে লগইন করার অপশন
      localStorage.removeItem('token');
      this.isAuthenticated = false;
      this.$router.push('/login');
    },
    async toggleLike(post) {
      try {
        const res = await axios.post(`/posts/${post.id}/like`)
        post.is_liked = res.data.liked
        post.likes_count = res.data.likes_count
      } catch (err) {
        alert('Error: ' + err.message)
      }
    },
    async toggleBookmark(post) {
      try {
        const res = await axios.post(`/posts/${post.id}/bookmark`)
        post.is_bookmarked = res.data.bookmarked
      } catch (err) {
        alert('Error: ' + err.message)
      }
    }
  }
}
</script>

<style scoped>
/* আপনার আগের কোড এবং স্টাইল সব একই আছে */
.blog-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
  background-color: #f8f9fa;
  min-height: 100vh;
}

.blog-header {
  border-bottom: 2px solid #eee;
  margin-bottom: 30px;
  padding-bottom: 20px;
}

.page-title {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 20px;
  font-size: 2.2rem;
  font-weight: 800;
}

.auth-nav {
  display: flex;
  justify-content: center;
}

.nav-links {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  justify-content: center;
}

.btn {
  padding: 10px 18px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.95rem;
  transition: all 0.3s ease;
  cursor: pointer;
  border: none;
  display: inline-block;
}

.btn-primary {
  background-color: #3498db;
  color: white;
}

.btn-primary:hover {
  background-color: #2980b9;
  box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-outline {
  border: 2px solid #3498db;
  color: #3498db;
  background: transparent;
}

.btn-outline:hover {
  background-color: #3498db;
  color: white;
}

.btn-warning {
  background-color: #f39c12;
  color: white;
}

.btn-warning:hover {
  background-color: #e67e22;
  box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
}

.post-list {
  list-style: none;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 25px;
}

.post-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  transition: transform 0.3s ease;
}

.post-card:hover {
  transform: translateY(-5px);
}

.post-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.post-content {
  padding: 18px;
}

.post-title {
  font-size: 1.3rem;
  color: #2c3e50;
  text-decoration: none;
  font-weight: 700;
  margin-bottom: 8px;
  display: block;
}

.tag {
  background: #edf2f7;
  color: #4a5568;
  padding: 3px 10px;
  border-radius: 15px;
  font-size: 0.8rem;
  margin-right: 5px;
}

.post-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 15px;
  padding-top: 12px;
  border-top: 1px solid #f1f1f1;
}

.action-btn {
  padding: 6px 12px;
  border: 1px solid #ddd;
  background: white;
  border-radius: 6px;
  cursor: pointer;
  margin-left: 5px;
  font-size: 0.9rem;
  transition: 0.2s;
}

/* শুধুমাত্র এই অংশটুকু যোগ করা হয়েছে বাটনের কালারের জন্য */
.action-btn.liked {
  background-color: #ff69b4; /* Pink */
  color: white;
  border-color: #ff69b4;
}

.action-btn.bookmarked {
  background-color: #ff1493; /* Deep Pink */
  color: white;
  border-color: #ff1493;
}
/* ------------------------------------------ */

.loading-spinner {
  text-align: center;
  padding: 40px;
}

.spinner {
  width: 35px;
  height: 35px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>