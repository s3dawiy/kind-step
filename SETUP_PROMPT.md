# البرومت المنسق لتوليد صور شرح تشغيل مشروع "خطوة طيبة" (Kind Step)

يمكنك نسخ هذا البرومت واستخدامه في منصات توليد الصور بالذكاء الاصطناعي (مثل Midjourney أو ChatGPT Plus/DALL-E 3) أو لإرساله إلى مصمم جرافيك لإنشاء مجموعة صور توضيحية (Infographics) احترافية لخطوات تشغيل المشروع.

---

## 📋 نص البرومت (Prompt Text to Copy)

> **Role:** Professional UI/UX Designer & Technical Illustrator.
> **Task:** Create a sequence of **4 clean, modern, and high-quality infographic slides (1920x1080 resolution)** in Arabic and English, explaining how to install and run a Laravel 12 web application called **"Kind Step" (خطوة طيبة)** on a local machine using XAMPP.
>
> **Design Theme & Style:**
> - Minimalist, tech-focused, and premium layout.
> - Harmonious dark mode theme (Deep blue `#0F172A`, slate, and vibrant accents like Emerald Green `#10B981` and Calm Purple).
> - High-contrast typography, clear step-by-step numbers, and realistic vector icons representing terminals, databases, and downloads.
> - Keep text clean, centered, and easy to read. Avoid messy AI-generated gibberish text on icons. Use clean mockups of browser pages and terminals.
>
> ---
>
> ### 🖼️ Image 1: Prerequisites & Downloads (المتطلبات الأساسية والتنزيل)
> - **Concept:** A clean checklist of the 3 main tools needed before running the project.
> - **Visuals:** Three cards/sections with icons for each tool:
>   1. **XAMPP Logo:** PHP 8.2+ & MySQL Server.
>   2. **Composer Logo:** PHP Package Manager.
>   3. **Node.js Logo:** JavaScript runtime for assets (Vite).
> - **Text (Arabic/English):**
>   - "الخطوة 1: تنزيل الأدوات الأساسية | Step 1: Download Core Tools"
>   - "تأكد من تنزيل وتثبيت هذه الأدوات لتشغيل المشروع محلياً."
>
> ---
>
> ### 🖼️ Image 2: Database Setup & Config (إعداد قاعدة البيانات والبيئة)
> - **Concept:** Running XAMPP and configuring the database.
> - **Visuals:** 
>   - A split screen showing:
>     - **Left side:** The XAMPP Control Panel with **Apache** and **MySQL** highlighted in green (Running).
>     - **Right side:** A simple terminal/folder view highlighting the creation of `.env` file from `.env.example` and creating a database named `kind_step` in phpMyAdmin.
> - **Text (Arabic/English):**
>   - "الخطوة 2: تشغيل السيرفر المحلي وقاعدة البيانات | Step 2: Database & Server Setup"
>   - "شغل Apache و MySQL من XAMPP، ثم أنشئ قاعدة بيانات باسم `kind_step`."
>
> ---
>
> ### 🖼️ Image 3: Installation Commands (أوامر التثبيت عبر الترمينال)
> - **Concept:** A stylish code terminal mock-up showing the exact commands needed to install dependencies.
> - **Visuals:** A dark-mode terminal window with syntax-highlighted commands.
> - **Commands to display:**
>   ```bash
>   # 1. تثبيت حزم Laravel الخلفية
>   composer install
>
>   # 2. تثبيت مكتبات الواجهة الأمامية
>   npm install
>
>   # 3. توليد مفتاح تشفير التطبيق
>   php artisan key:generate
>
>   # 4. بناء قاعدة البيانات وحقن البيانات التجريبية
>   php artisan migrate --seed
>   ```
> - **Text (Arabic/English):**
>   - "الخطوة 3: تثبيت الاعتماديات عبر الترمينال | Step 3: Running Setup Commands"
>
> ---
>
> ### 🖼️ Image 4: Running the App (تشغيل المشروع وتصفحه)
> - **Concept:** Starting the development servers and launching the application.
> - **Visuals:** A browser mockup displaying the "Kind Step" login page, with two terminal panels next to it running the active servers.
> - **Commands & URLs to display:**
>   - Terminal 1: `php artisan serve` (Starts Server at `http://127.0.0.1:8000`)
>   - Terminal 2: `npm run dev` (Starts Vite Asset Bundler)
> - **Text (Arabic/English):**
>   - "الخطوة 4: انطلاق المشروع! | Step 4: Run & Launch!"
>   - "تصفح التطبيق الآن عبر الرابط: `http://127.0.0.1:8000`"

---

## 🔗 روابط التنزيل الرسمية (Official Download Links)

يمكنك وضع هذه الروابط في نهاية المنشور أو المقال التوضيحي للجمهور ليسهل عليهم التحميل:

| الأداة | رابط التنزيل المباشر |
| :--- | :--- |
| **XAMPP (PHP 8.2+)** | [تحميل XAMPP من الموقع الرسمي](https://www.apachefriends.org/download.html) |
| **Composer** | [تحميل Composer لأنظمة الويندوز والماك](https://getcomposer.org/download/) |
| **Node.js & NPM** | [تحميل Node.js الإصدار المستقر LTS](https://nodejs.org/) |
| **Git** | [تحميل Git للتحكم بالإصدارات](https://git-scm.com/downloads) |
