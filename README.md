# Laravel Portfolio App

A comprehensive portfolio web application built with Laravel. This project is designed to act as both a personal showcase and a content management system (CMS) for developers, educators, and content creators. It provides an elegant public-facing portfolio along with a secure, feature-rich admin dashboard to manage various types of content.

## 🚀 Features

- **Custom CMS & Admin Dashboard**: Manage all your content from a centralized owner view.
- **Projects Showcase**: Display your development projects, case studies, and achievements.
- **Blogging Platform**: Write and publish blog posts to share your knowledge and updates.
- **Courses & Lectures**: Host and organize educational courses, broken down into manageable lectures.
- **Certifications Gallery**: Highlight your professional certifications and qualifications.
- **Media Management**: Integrated media uploads and file handling for all entities.
- **Contact Form**: Allow visitors to reach out directly through the site.
- **Authentication**: Secure login, registration, and profile management for the site owner.

## 🛠️ Tech Stack

- **Backend**: Laravel (PHP)
- **Frontend**: Blade Templates, Tailwind CSS (Custom themes)
- **Database**: MySQL / SQLite (Configurable via `.env`)
- **Assets**: Vite for frontend asset bundling

## 📦 Getting Started

1. Clone the repository.
2. Run `composer install` to install PHP dependencies.
3. Run `npm install && npm run build` to install and compile frontend assets.
4. Copy `.env.example` to `.env` and configure your database settings.
5. Run `php artisan key:generate` to generate your application key.
6. Run `php artisan migrate --seed` to create the database tables and seed initial data.
7. Start the development server using `php artisan serve`.
