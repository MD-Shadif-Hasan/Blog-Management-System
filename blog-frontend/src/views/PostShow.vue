<template>
  <div class="post-detail-container" v-if="post">
    <header class="post-header">
      <nav class="detail-nav">
        <router-link to="/" class="btn-home">⬅ Back to Blog</router-link>
      </nav>
      
      <h1 class="post-title">{{ post.title }}</h1>
      <div class="post-meta">
        <div class="author-info">
          <span class="author-name">✍️ Author: <strong>{{ post.user.name }}</strong></span>
        </div>
        <div class="post-stats">
          <span class="likes-badge">❤️ {{ post.likes_count }} Likes</span>
        </div>
      </div>
    </header>

    <div class="image-wrapper" v-if="post.image">
      <img :src="post.image" alt="Post image" class="featured-image">
    </div>

    <article class="post-content">
      {{ post.content }}
    </article>

    <div class="action-bar">
      <div v-if="isAuthenticated" class="interaction-btns">
        <button @click="toggleLike" :class="['btn-icon', post.is_liked ? 'active-like' : '']">
          {{ post.is_liked ? '❤️ Unlike' : '🤍 Like' }}
        </button>
        <button @click="toggleBookmark" :class="['btn-icon', post.is_bookmarked ? 'active-bookmark' : '']">
          {{ post.is_bookmarked ? '🔖 Unbookmark' : '🔖 Bookmark' }}
        </button>
      </div>

      <div v-if="isAuthenticated && post.user.id === user.id" class="owner-actions">
        <router-link :to="`/posts/${post.id}/edit`" class="btn-edit">Edit Post</router-link>
        <button @click="deletePost" class="btn-delete">Delete</button>
      </div>
    </div>

    <hr class="divider">

    <section class="comments-section">
      <h2>Comments ({{ post.comments.length }})</h2>
      
      <div class="comment-list">
        <Comment v-for="comment in post.comments" :key="comment.id" :comment="comment" :postId="post.id" />
      </div>

      <div v-if="isAuthenticated" class="add-comment-box">
        <h3>Write a comment</h3>
        <textarea v-model="newComment" placeholder="Share your thoughts..." rows="3"></textarea>
        <button @click="addComment(null)" class="btn-comment">Post Comment</button>
      </div>
      <p v-else-if="!isAuthenticated" class="login-prompt">
        Please <router-link to="/login">Login</router-link> to join the conversation.
      </p>
    </section>
  </div>

  <div v-else class="loading-full-page">
    <div class="spinner"></div>
    <p>Loading post contents...</p>
  </div>
</template>

<style scoped>
/* Home বাটনের জন্য নতুন স্টাইল */
.detail-nav {
  text-align: left;
  margin-bottom: 20px;
}

.btn-home {
  text-decoration: none;
  color: #3498db;
  font-weight: bold;
  font-size: 1rem;
  transition: 0.3s;
}

.btn-home:hover {
  color: #2c3e50;
}

/* আপনার বাকি সব স্টাইল অপরিবর্তিত আছে */
.post-detail-container {
  max-width: 800px;
  margin: 40px auto;
  padding: 0 20px;
  background: white;
  border-radius: 15px;
  padding-bottom: 50px;
}

.post-header {
  text-align: center;
  margin-bottom: 30px;
}

.post-title {
  font-size: 2.5rem;
  color: #2c3e50;
  margin-bottom: 15px;
  line-height: 1.2;
}

.post-meta {
  display: flex;
  justify-content: center;
  gap: 20px;
  color: #7f8c8d;
  font-size: 1rem;
}

.image-wrapper {
  margin: 30px 0;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.featured-image {
  width: 100%;
  height: auto;
  display: block;
}

.post-content {
  font-size: 1.2rem;
  line-height: 1.8;
  color: #34495e;
  white-space: pre-line;
}

.action-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 40px;
  padding: 20px 0;
  border-top: 1px solid #eee;
}

.interaction-btns {
  display: flex;
  gap: 15px;
}

.btn-icon {
  background: #f8f9fa;
  border: 1px solid #ddd;
  padding: 8px 15px;
  border-radius: 20px;
  cursor: pointer;
  transition: 0.3s;
}

.active-like { background: #ffe3e3; border-color: #e74c3c; color: #e74c3c; }
.active-bookmark { background: #fff9db; border-color: #f1c40f; color: #f39c12; }

.owner-actions {
  display: flex;
  gap: 10px;
}

.btn-edit {
  text-decoration: none;
  background: #3498db;
  color: white;
  padding: 8px 15px;
  border-radius: 6px;
  font-size: 0.9rem;
}

.btn-delete {
  background: #e74c3c;
  color: white;
  border: none;
  padding: 8px 15px;
  border-radius: 6px;
  cursor: pointer;
}

.divider {
  margin: 50px 0;
  border: 0;
  border-top: 1px solid #eee;
}

.comments-section h2 {
  color: #2c3e50;
  margin-bottom: 25px;
}

.add-comment-box {
  margin-top: 40px;
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
}

textarea {
  width: 100%;
  padding: 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  margin-bottom: 15px;
  resize: vertical;
}

.btn-comment {
  background: #2ecc71;
  color: white;
  border: none;
  padding: 10px 25px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

.loading-full-page {
  text-align: center;
  padding: 100px;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 5px solid #f3f3f3;
  border-top: 5px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 20px;
}

@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
import axios from 'axios'
import { useRouter } from 'vue-router'
import Comment from '../components/Comment.vue'

export default {
  props: ['id'],
  components: { Comment },
  data() {
    return {
      post: null,
      newComment: '',
      isAuthenticated: !!localStorage.getItem('token'),
      user: null
    }
  },
  async mounted() {
    try {
      const [postRes, userRes] = await Promise.all([
        axios.get(`/posts/${this.id}`),
        this.isAuthenticated ? axios.get('/user') : Promise.resolve(null)
      ])
      this.post = postRes.data
      this.user = userRes?.data
    } catch (err) {
      alert('Error: ' + err.message)
    }
  },
  methods: {
    async toggleLike() {
      try {
        const res = await axios.post(`/posts/${this.id}/like`)
        this.post.is_liked = res.data.liked
        this.post.likes_count = res.data.likes_count
      } catch (err) {
        alert('Error: ' + err.message)
      }
    },
    async toggleBookmark() {
      try {
        const res = await axios.post(`/posts/${this.id}/bookmark`)
        this.post.is_bookmarked = res.data.bookmarked
      } catch (err) {
        alert('Error: ' + err.message)
      }
    },
    async addComment(parentId) {
      try {
        const res = await axios.post(`/posts/${this.id}/comments`, { content: this.newComment, parent_id: parentId })
        if (parentId) {
          this.updateChildren(this.post.comments, parentId, res.data)
        } else {
          this.post.comments.push(res.data)
        }
        this.newComment = ''
      } catch (err) {
        alert('Error: ' + err.message)
      }
    },
    updateChildren(comments, parentId, newComment) {
      for (let comment of comments) {
        if (comment.id === parentId) {
          comment.children.push(newComment)
          return
        }
        if (comment.children.length) {
          this.updateChildren(comment.children, parentId, newComment)
        }
      }
    },
    async deletePost() {
      if (confirm('Delete post?')) {
        try {
          await axios.delete(`/posts/${this.id}`)
          this.$router.push('/') // useRouter সংশোধিত
        } catch (err) {
          alert('Error: ' + err.message)
        }
      }
    }
  }
}
</script>