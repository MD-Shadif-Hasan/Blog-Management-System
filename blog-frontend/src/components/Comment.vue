<template>
  <div class="comment">
    <p>{{ comment.content }} - by {{ comment.user.name }}</p>
    <button v-if="isAuthenticated" @click="reply">Reply</button>
    <div v-if="showReply">
      <textarea v-model="replyContent" placeholder="Reply"></textarea>
      <button @click="addReply">Submit</button>
    </div>
    <div v-for="child in comment.children" :key="child.id">
      <Comment :comment="child" :postId="postId" />
    </div>
  </div>
</template>

<script>
export default {
  props: ['comment', 'postId'],
  data() {
    return {
      showReply: false,
      replyContent: '',
      isAuthenticated: !!localStorage.getItem('token')
    }
  },
  methods: {
    reply() {
      this.showReply = !this.showReply
    },
    addReply() {
      this.$parent.addComment(this.comment.id, this.replyContent) // Bubble up to PostShow
      this.replyContent = ''
      this.showReply = false
    }
  }
}
</script>

<style>
.comment { margin-left: 20px; }
</style>