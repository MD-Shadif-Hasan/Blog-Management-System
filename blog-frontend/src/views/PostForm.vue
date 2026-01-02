<template>
  <div class="post-form-container">
    <nav class="form-nav">
      <router-link to="/" class="btn-home">⬅ Back to Blog</router-link>
    </nav>

    <div class="post-card">
      <div class="form-header">
        <h1>{{ isEdit ? '📝 Edit Post' : '✍️ Create New Post' }}</h1>
        <p>Share your thoughts with the world</p>
      </div>

      <form @submit.prevent="submit" class="styled-form">
        <div class="form-group">
          <label>Post Title</label>
          <input v-model="title" placeholder="Enter a catchy title..." required class="title-input">
        </div>

        <div class="form-group">
          <label>Content</label>
          <textarea v-model="content" placeholder="Write your story here..." required rows="10"></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Visibility</label>
            <select v-model="visibility" class="styled-select">
              <option value="public">🌍 Public</option>
              <option value="private">🔒 Private</option>
            </select>
          </div>

          <div class="form-group">
            <label>Cover Image</label>
            <div class="file-input-wrapper">
              <input type="file" @change="onFileChange" accept="image/*" id="post-image">
              <label for="post-image" class="file-label">📸 Upload Image</label>
            </div>
          </div>
        </div>

        <div v-if="preview || (isEdit && post.image)" class="image-preview-container">
          <img :src="preview || post.image" alt="Preview" class="preview-img">
        </div>

        <div class="tags-section">
          <label>Tags</label>
          <div class="tag-input-wrapper">
            <input v-model="newTag" placeholder="Press Enter to add tags" @keyup.enter.prevent="addTag">
          </div>
          <ul class="tag-list">
            <li v-for="(tag, index) in tags" :key="index" class="tag-item">
              #{{ tag }}
              <button type="button" @click="removeTag(index)" class="remove-tag">&times;</button>
            </li>
          </ul>
        </div>

        <button type="submit" class="submit-btn">
          {{ isEdit ? 'Update Post' : 'Publish Post' }}
        </button>
      </form>
    </div>
  </div>
</template>

<style scoped>
/* Home বাটনের জন্য নতুন স্টাইল */
.form-nav {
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
.post-form-container {
  max-width: 800px;
  margin: 40px auto;
  padding: 20px;
}

.post-card {
  background: #ffffff;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-header {
  text-align: center;
  margin-bottom: 30px;
}

.form-header h1 {
  color: #2c3e50;
  margin-bottom: 5px;
}

.form-header p {
  color: #7f8c8d;
}

.styled-form {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-weight: 600;
  color: #34495e;
  font-size: 14px;
}

input, textarea, .styled-select {
  padding: 12px 15px;
  border: 1px solid #dcdde1;
  border-radius: 8px;
  font-size: 15px;
  outline: none;
  transition: 0.3s;
}

.title-input {
  font-size: 18px;
  font-weight: bold;
}

input:focus, textarea:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

textarea {
  resize: vertical;
  line-height: 1.6;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.file-input-wrapper {
  position: relative;
}

#post-image {
  display: none;
}

.file-label {
  display: block;
  padding: 10px;
  background: #f8f9fa;
  border: 2px dashed #bdc3c7;
  border-radius: 8px;
  text-align: center;
  cursor: pointer;
  color: #7f8c8d;
  transition: 0.3s;
}

.file-label:hover {
  background: #ebf5ff;
  border-color: #3498db;
  color: #3498db;
}

.image-preview-container {
  width: 100%;
  max-height: 300px;
  overflow: hidden;
  border-radius: 10px;
}

.preview-img {
  width: 100%;
  height: auto;
  object-fit: cover;
}

.tag-list {
  list-style: none;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 10px;
}

.tag-item {
  background: #3498db;
  color: white;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.remove-tag {
  background: rgba(255, 255, 255, 0.2);
  border: none;
  color: white;
  border-radius: 50%;
  width: 18px;
  height: 18px;
  cursor: pointer;
  line-height: 1;
  font-size: 14px;
}

.remove-tag:hover {
  background: rgba(255, 255, 255, 0.4);
}

.submit-btn {
  background: #2ecc71;
  color: white;
  padding: 15px;
  border: none;
  border-radius: 8px;
  font-size: 18px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.submit-btn:hover {
  background: #27ae60;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
}

@media (max-width: 600px) {
  .form-row {
    grid-template-columns: 1fr;
  }
}
</style>

<script>
import axios from 'axios'
import { useRouter } from 'vue-router'

export default {
  props: ['id'],
  data() {
    return {
      title: '',
      content: '',
      visibility: 'public',
      image: null,
      tags: [],
      newTag: '',
      preview: null,
      post: {}
    }
  },
  computed: {
    isEdit() {
      return !!this.id
    }
  },
  watch: {
    image(newFile) {
      if (newFile) {
        this.preview = URL.createObjectURL(newFile)
      }
    }
  },
  async mounted() {
    if (this.isEdit) {
      try {
        const res = await axios.get(`/posts/${this.id}`)
        this.post = res.data
        this.title = this.post.title
        this.content = this.post.content
        this.visibility = this.post.visibility
        this.tags = this.post.tags.map(t => t.name)
      } catch (err) {
        alert('Error: ' + err.message)
      }
    }
  },
  setup() {
    const router = useRouter()
    return { router }
  },
  methods: {
    onFileChange(e) {
      this.image = e.target.files[0]
    },
    addTag() {
      if (this.newTag) {
        this.tags.push(this.newTag)
        this.newTag = ''
      }
    },
    removeTag(index) {
      this.tags.splice(index, 1)
    },
    async submit() {
      const formData = new FormData()
      formData.append('title', this.title)
      formData.append('content', this.content)
      formData.append('visibility', this.visibility)
      if (this.image) {
        formData.append('image', this.image)
      }
      this.tags.forEach(tag => formData.append('tags[]', tag))

      try {
        if (this.isEdit) {
          formData.append('_method', 'PUT')
          await axios.post(`/posts/${this.id}`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          })
        } else {
          await axios.post('/posts', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          })
        }
        this.router.push('/')
      } catch (err) {
        alert('Error: ' + err.message)
      }
    }
  }
}
</script>