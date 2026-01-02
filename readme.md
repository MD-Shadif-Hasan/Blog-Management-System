# Blog Management System README

## Overview
- **Youtube Video Link:** https://youtu.be/1VucarAYyM4 ||
***
This is a comprehensive full-stack blog management application developed using a Laravel-based RESTful API for the backend and a Vue.js 3 single-page application (SPA) with Vite for the frontend. The system supports user authentication, post management, tagging, nested commenting, likes, bookmarks, and more. Authentication is implemented via Laravel Sanctum, providing JWT-like API tokens. Guest users can view public posts, while authenticated users can create, edit, and delete their own posts, with visibility controls (public/private). Posts are always sorted by creation date in descending order (latest first).

**Key Features**:
- **Authentication**: User registration, login, password forget/reset, unique usernames, optional profile picture uploads (with a default image).
- **Post Management**: Create, edit, delete posts (title, content, optional image); public/private visibility.
- **Tags**: Assign multiple tags to posts.
- **Comments**: Add comments and nested replies to public posts.
- **Interactions**: Like/unlike posts, bookmark posts.
- **Vue.js Specifics**: Utilizes conditional rendering (v-if, v-show), list rendering (v-for), two-way binding (v-model), computed properties, watchers, lifecycle hooks (e.g., mounted), Vue Router for navigation, and Axios for API calls with error handling.
- **Database**: MySQL with tables for users, posts, tags, post_tag (pivot), comments, likes, and bookmarks.
- **File Handling**: Image uploads for profiles and posts stored in Laravel's public storage.

The project assumes the backend runs on `http://localhost:8000` and the frontend on `http://localhost:5173`. As of January 02, 2026, this setup is compatible with Laravel 12.x and Vue.js 3.x.

## Tech Stack
- **Backend**: Laravel (REST API) with Sanctum for authentication.
- **Frontend**: Vue.js 3, Vite, Axios, Vue Router.
- **Database**: MySQL.
- **Other**: JWT-like authentication, file storage for images, email for password resets.

## Prerequisites
- PHP 8.1+ with Composer installed.
- Node.js 18+ with NPM.
- MySQL 8+ (create a database named `blog_db`).
- Mail server configuration for password resets (e.g., SMTP via Mailtrap, Gmail, or similar).
- Optional: A default profile image (`default.jpg`) for users without uploads.

## Installation

### Backend Setup (`blog-api`)
1. Create the Laravel project:
   ```
   composer create-project laravel/laravel blog-api
   cd blog-api
   ```

2. Install Laravel Sanctum:
   ```
   composer require laravel/sanctum
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   ```

3. Configure the environment file (`.env`):
   - Database settings:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=blog_db
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - Mail settings (example using Mailtrap):
     ```
     MAIL_MAILER=smtp
     MAIL_HOST=smtp.mailtrap.io
     MAIL_PORT=2525
     MAIL_USERNAME=your_username
     MAIL_PASSWORD=your_password
     MAIL_ENCRYPTION=tls
     MAIL_FROM_ADDRESS=admin@blog.com
     MAIL_FROM_NAME="Blog Admin"
     ```
   - Sanctum stateful domains (for frontend integration):
     ```
     SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:8000
     ```
   - Generate application key:
     ```
     php artisan key:generate
     ```

4. Create database migrations for the following tables:
   - `users` (modified to include username and profile_picture).
   - `posts` (user_id, title, content, image, visibility).
   - `tags` (name).
   - `post_tag` (pivot for posts and tags).
   - `comments` (post_id, user_id, parent_id, content).
   - `likes` (post_id, user_id).
   - `bookmarks` (post_id, user_id).
   Run migrations:
   ```
   php artisan migrate
   ```

5. Link storage for file uploads:
   ```
   php artisan storage:link
   ```

6. Place a default profile picture:
   - Add `default.jpg` to `storage/app/public/profiles/`.

7. Implement models, controllers, and routes:
   - Models: User (extended), Post, Tag, Comment, Like, Bookmark.
   - Controllers: AuthController, PostController, CommentController, LikeController, BookmarkController.
   - Routes: Defined in `routes/api.php` (e.g., auth endpoints, post CRUD, etc.).
   - Middleware configuration: In `bootstrap/app.php` (for Laravel 11+), add Sanctum middleware to the 'api' group:
     ```php
     ->withMiddleware(function (Middleware $middleware) {
         $middleware->api(prepend: [
             \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
         ]);
     })
     ```

8. Start the backend server:
   ```
   php artisan serve
   ```

### Frontend Setup (`blog-frontend`)
1. Create the Vue.js project:
   ```
   npm create vite@latest blog-frontend -- --template vue
   cd blog-frontend
   npm install
   npm install axios vue-router@4
   ```

2. Configure Vite for API proxy (to avoid CORS issues):
   - Update `vite.config.js`:
     ```js
     import { defineConfig } from 'vite';
     import vue from '@vitejs/plugin-vue';

     export default defineConfig({
       plugins: [vue()],
       server: {
         proxy: {
           '/api': {
             target: 'http://localhost:8000',
             changeOrigin: true,
           },
         },
       },
     });
     ```

3. Implement core files:
   - `src/main.js`: Set up Axios with base URL, interceptors for authentication and errors.
   - `src/router/index.js`: Define routes (Home, Login, Register, ForgotPassword, ResetPassword, PostShow, MyPosts, PostForm).
   - Views: Home.vue (post list), Login.vue, Register.vue, ForgotPassword.vue, ResetPassword.vue, PostShow.vue (with nested comments), MyPosts.vue, PostForm.vue (create/edit).
   - Components: Comment.vue (recursive for nesting).

4. Start the frontend development server:
   ```
   npm run dev
   ```

## Running the Application
1. Launch the backend: `php artisan serve` (http://localhost:8000).
2. Launch the frontend: `npm run dev` (http://localhost:5173).
3. Access the application in your browser at http://localhost:5173.
   - Register or login to manage posts.
   - Guests can browse public posts.
   - Test features like commenting, liking, bookmarking, and password reset (check configured email).

## API Endpoints
- **Authentication**:
  - POST `/api/register`
  - POST `/api/login`
  - POST `/api/logout` (authenticated)
  - GET `/api/user` (authenticated)
  - PATCH `/api/user` (profile update, authenticated)
  - POST `/api/forgot-password`
  - POST `/api/reset-password`
- **Posts**:
  - GET `/api/posts` (public or all for authenticated)
  - GET `/api/my-posts` (authenticated)
  - GET `/api/posts/{post}`
  - POST `/api/posts` (create, authenticated)
  - PUT `/api/posts/{post}` (update, authenticated, owner)
  - DELETE `/api/posts/{post}` (delete, authenticated, owner)
- **Comments**:
  - POST `/api/posts/{post}/comments` (add comment/reply, authenticated, public post)
- **Interactions**:
  - POST `/api/posts/{post}/like` (toggle like, authenticated)
  - POST `/api/posts/{post}/bookmark` (toggle bookmark, authenticated)

## Testing
- Use Postman or similar for API endpoint testing.
- In the browser, verify frontend functionality: registration, post creation, nested comments, likes/bookmarks, and guest restrictions.
- Check console for errors and ensure images upload correctly.
- Test edge cases: Private post access, unique username validation, password reset emails.

## Troubleshooting
- **Database Issues**: Verify `.env` credentials and run `php artisan migrate:fresh` if needed.
- **CORS/CSRF Errors**: Ensure Sanctum middleware and stateful domains are configured.
- **File Uploads**: Confirm storage link and folder permissions (e.g., `chmod -R 775 storage/`).
- **Email Failures**: Test mail config with `php artisan tinker` or logs.
- **Authentication**: Tokens are stored in localStorage; check for 401 errors redirecting to login.
- **Laravel Version Conflicts**: If using Laravel 11+, use `bootstrap/app.php` for middleware; for older versions, use `app/Http/Kernel.php`.

---
***
## 👤 Author Info

**Name:** *MD SHADIF HASAN*  
**GitHub:** [github.com/MD-Shadif-Hasan] <br>
https://github.com/MD-Shadif-Hasan/Blog-Management-System  
**Institute/Class:** [OSTAD], (Full Stack Web Development with PHP, Laravel & Vue Js, Batch-8) 

---