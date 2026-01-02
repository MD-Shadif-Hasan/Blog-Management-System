<template>
  <div class="my-posts-container">
    <div class="header-section">
      <div class="header-left">
        <router-link to="/" class="btn-home">⬅ Back to Blog</router-link>
        <h1>My Posts</h1>
      </div>
      <router-link to="/posts/create" class="create-btn">+ Create Post</router-link>
    </div>

    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Fetching your posts...</p>
    </div>

    <div v-else class="content-wrapper">
      <div v-if="posts.length > 0" class="posts-list">
        <div class="list-header">
          <span>Post Title</span>
          <span class="text-center">Visibility</span>
          <span class="text-right">Actions</span>
        </div>

        <div v-for="post in posts" :key="post.id" class="post-row-item">
          <div class="post-info">
            <span class="mobile-label">Title:</span>
            <router-link :to="`/posts/${post.id}`" class="post-link">
              {{ post.title }}
            </router-link>
          </div>
          
          <div class="post-status">
            <span class="mobile-label">Status:</span>
            <span :class="['status-badge', post.visibility]">
              {{ post.visibility === 'public' ? '🌍 Public' : '🔒 Private' }}
            </span>
          </div>

          <div class="post-actions">
            <router-link :to="`/posts/${post.id}/edit`" class="action-btn edit-btn">
              Edit
            </router-link>
            <button @click="deletePost(post.id)" class="action-btn delete-btn">
              Delete
            </button>
          </div>
        </div>
      </div>

      <div v-else class="no-posts">
        <div class="empty-icon">📂</div>
        <p>You haven't created any posts yet.</p>
        <router-link to="/posts/create" class="start-link">Start writing now!</router-link>
      </div>
    </div>
  </div>
</template>

<style scoped>
.my-posts-container {
  max-width: 1000px;
  margin: 20px auto;
  padding: 20px;
  background-color: #ffffff;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.header-section {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 2px solid #f1f2f6;
  gap: 15px;
}

.header-left {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.btn-home {
  text-decoration: none;
  color: #3498db;
  font-weight: 600;
  font-size: 0.85rem;
  transition: 0.3s;
}

.header-section h1 {
  color: #2c3e50;
  margin: 0;
  font-size: clamp(1.2rem, 5vw, 1.8rem);
}

.create-btn {
  background-color: #2ecc71;
  color: white;
  padding: 10px 18px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 700;
  font-size: 0.9rem;
  transition: 0.3s;
  white-space: nowrap;
}

/* Table List Header */
.list-header {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  padding: 15px 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
  font-weight: 700;
  color: #7f8c8d;
  margin-bottom: 10px;
}

/* Post Row */
.post-row-item {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  align-items: center;
  padding: 15px 20px;
  border-bottom: 1px solid #f1f2f6;
  transition: 0.2s;
}

.post-row-item:hover {
  background-color: #f9fbfc;
}

.mobile-label {
  display: none; /* Hidden on Desktop */
}

.post-link {
  color: #2c3e50;
  text-decoration: none;
  font-weight: 700;
  font-size: 1rem;
}

/* Badges & Buttons */
.status-badge {
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.7rem;
  font-weight: 800;
  text-transform: uppercase;
}

.status-badge.public { background: #e3f9eb; color: #2ecc71; }
.status-badge.private { background: #fdf0ed; color: #e74c3c; }

.post-actions {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.action-btn {
  padding: 7px 14px;
  border-radius: 6px;
  font-size: 0.8rem;
  font-weight: 700;
  cursor: pointer;
  border: none;
  transition: 0.3s;
}

.edit-btn { background: #ebf5ff; color: #3498db; text-decoration: none; }
.delete-btn { background: #fdf0ed; color: #e74c3c; }

/* States */
.loading-state, .no-posts { text-align: center; padding: 50px 0; }
.spinner {
  width: 35px; height: 35px; border: 3px solid #f3f3f3;
  border-top: 3px solid #3498db; border-radius: 50%;
  animation: spin 1s linear infinite; margin: 0 auto 15px;
}
@keyframes spin { to { transform: rotate(360deg); } }

.text-center { text-align: center; }
.text-right { text-align: right; }

/* =============================================
   RESPONSIVE MEDIA QUERIES
   ============================================= */

@media (max-width: 768px) {
  .my-posts-container {
    margin: 10px;
    padding: 15px;
  }

  .list-header {
    display: none; /* Hide header on mobile */
  }

  .post-row-item {
    grid-template-columns: 1fr; /* Stack elements */
    gap: 12px;
    padding: 20px;
    border: 1px solid #eee;
    border-radius: 12px;
    margin-bottom: 15px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
  }

  .mobile-label {
    display: inline-block;
    font-size: 0.75rem;
    color: #95a5a6;
    font-weight: 600;
    margin-right: 8px;
    width: 50px;
  }

  .post-info, .post-status {
    display: flex;
    align-items: center;
    text-align: left;
  }

  .post-actions {
    justify-content: space-between;
    padding-top: 10px;
    border-top: 1px dashed #eee;
    margin-top: 5px;
  }

  .action-btn {
    flex: 1; /* Buttons take equal space */
    text-align: center;
  }

  .header-section {
    flex-direction: row;
    align-items: center;
  }
}

@media (max-width: 480px) {
  .create-btn {
    padding: 8px 12px;
    font-size: 0.8rem;
  }
}
</style>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      posts: [],
      loading: true
    }
  },
  mounted() {
    this.fetchMyPosts()
  },
  methods: {
    async fetchMyPosts() {
      this.loading = true
      try {
        const res = await axios.get('/my-posts')
        this.posts = res.data
      } catch (err) {
        console.error('Fetch error:', err)
        alert('Could not fetch posts. Please try again.')
      } finally {
        this.loading = false
      }
    },
    async deletePost(id) {
      if (confirm('Are you sure you want to delete this post?')) {
        try {
          await axios.delete(`/posts/${id}`)
          this.posts = this.posts.filter(p => p.id !== id)
        } catch (err) {
          alert('Error deleting post: ' + err.message)
        }
      }
    }
  }
}
</script>