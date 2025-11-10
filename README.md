# ✅ Laravel To-Do App

A clean and responsive **Task Management Web App** built using **Laravel**, **PHP**, and **SQLite**.  
This project was created as part of my internship preparation to demonstrate CRUD operations, database interaction, and UI design.

---

## 🖼️ Screenshots

| Dashboard | Add Task | Edit Task |
|------------|-----------|-----------|
| ![Dashboard Screenshot](assets/dashboard.png) | ![Add Task Screenshot](assets/add_task.png) | ![Edit Task Screenshot](assets/edit_task.png) |


---

## 🚀 Features

- ✅ Full **CRUD** (Create, Read, Update, Delete) operations  
- 📋 **Pagination** using Eloquent  
- 💾 Persistent storage using **SQLite/MySQL**  
- 🧱 Built with **Laravel 10 + PHP 8.1**  
- 🎨 Responsive design using **Bootstrap 5**  
- ⚡ Clean, simple, and easy-to-extend structure  

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-------------|
| Backend | Laravel 10, PHP 8.1 |
| Frontend | Bootstrap 5, Blade Templates |
| Database | SQLite (default) / MySQL |
| Tools | Composer, Artisan CLI, VS Code |

---

## ⚙️ Setup Instructions

```bash
# Clone the repo
git clone git@github.com:Dhru-Will/todo-app.git
cd todo-app

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Use SQLite for simplicity
touch database/database.sqlite
php artisan migrate

# Run the app
php artisan serve
