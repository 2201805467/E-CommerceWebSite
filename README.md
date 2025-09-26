# E-CommerceWebSite
A full-stack e-commerce marketplace built with Laravel and Tailwind CSS for buying and selling used goods, featuring seller dashboards and an interactive Wishlist.
Full-Featured Used Goods E-commerce Marketplace

Project Overview
This project is a full-featured E-commerce Marketplace designed to connect sellers and buyers for the exchange of both used and new products. It offers a smooth, secure browsing experience with a clean and modern user interface.

Project Goals
This marketplace was built to create a comprehensive commercial platform addressing the following needs:

Empowering users to easily list their products for sale (Seller Dashboard).

Facilitating search and filtering for buyers based on category and price.

Providing a convenient shopping experience through features like the Wishlist.

Key Implemented Features
Product Display: A dynamic main page showcasing all products with multiple images.

User Dashboard: A dedicated panel for sellers to manage (add, edit, delete) their product listings.

Wishlist: Allows authenticated users to save favorite products for later review (interactive heart button).

Product Categorization: Products are organized by categories for easy navigation.

Image Management: Supports uploading and editing multiple images for each product.

Authentication System (Auth): Secure user login and registration.

Screenshot / Visual Demonstration
![alt text](image.png) 
![alt text](image-1.png)
![alt text](image-2.png)
![alt text](image-3.png)
![alt text](image-4.png)

Tech Stack
This project was built using a combination of modern technologies to ensure high performance and rapid development:

Category

Technology

Purpose

Backend

Laravel 10+ (PHP Framework)

Application structure, business logic, and database handling.

Database

MySQL

Storage for user data, products, and relationships (Wishlists).

Frontend

Blade Templating Engine

Building dynamic HTML templates within Laravel.

Styling

Tailwind CSS

CSS framework for responsive and aesthetic user interface design.

Environment

Composer

Dependency manager for PHP libraries.

Getting Started Guide
To run the project on your local machine, follow these steps:

Prerequisites
PHP (version 8.1 or newer)

Composer

MySQL or any other Laravel-supported database

Git

Setup Steps
Clone the Repository:

git clone [https://github.com/2201805467/E-CommerceWebSite.git]
cd [E-CommerceWebSite]

Install Dependencies:

composer install

Configure .env File:
Copy the base environment file and generate the application key:

cp .env.example .env
php artisan key:generate

Database Configuration:
Open the .env file and update your database connection details (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

Run Migrations:
Create the database tables (including users, products, and wishlists tables):

php artisan migrate

Link Storage Folder:
This step is essential to ensure that uploaded product images are displayed correctly (the public/storage folder):

php artisan storage:link

Run the Local Server:

php artisan serve

The application will typically be accessible at: http://127.0.0.1:8000.

Contribution and Developer
Developer: [Taha Fathi Msallem]
License: [MIT]

Thank you for reviewing this project!





---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
سوق إلكتروني متكامل للسلع المستعملة (Marketplace E-commerce)
نظرة عامة على المشروع
هذا المشروع عبارة عن سوق إلكتروني متكامل (Marketplace) يهدف إلى ربط البائعين والمشترين لتبادل وشراء المنتجات المستعملة والجديدة. يوفر المشروع تجربة تصفح سلسة وآمنة، مع واجهة مستخدم نظيفة وحديثة.

الهدف من المشروع
تم بناء هذا المشروع لإنشاء منصة تجارية متكاملة تلبي الاحتياجات التالية:

تمكين المستخدمين من عرض منتجاتهم للبيع بسهولة (لوحة تحكم البائع).

تسهيل عملية البحث والتصفية للمشترين حسب الفئة والسعر.

توفير تجربة تسوق مريحة من خلال ميزات مثل قائمة الأمنيات (Wishlist).

الميزات الرئيسية المُنفذة
عرض المنتجات: صفحة رئيسية ديناميكية لعرض جميع المنتجات مع صور متعددة.

لوحة تحكم المستخدم: لوحة خاصة للبائعين لإدارة (إضافة، تعديل، حذف) منتجاتهم.

قائمة الأمنيات (Wishlist): تمكين المستخدمين من حفظ المنتجات المفضلة لديهم للمراجعة لاحقًا (زر القلب التفاعلي).

تصنيف المنتجات: تنظيم المنتجات حسب الفئات لسهولة التنقل.

إدارة الصور: دعم إضافة وتحرير صور متعددة لكل منتج.

نظام التوثيق (Auth): تسجيل دخول وتسجيل مستخدمين آمن.

لقطة شاشة / عرض مرئي
هنا يجب عليك إدراج صورة أو ملف GIF يوضح سير عمل المشروع وأهم ميزاته.
(مثال: صورة للصفحة الرئيسية، صورة لصفحة المنتج مع زر "القلب" الأحمر، أو GIF يوضح إضافة منتج جديد).

[أدخل هنا رابط ملف GIF أو لقطة شاشة عالية الجودة للمشروع وهو يعمل]

التقنيات المستخدمة (Tech Stack)
تم بناء هذا المشروع باستخدام مجموعة من التقنيات الحديثة لضمان الأداء العالي والتطوير السريع:

الفئة

التقنية

الغرض

الخلفية (Backend)

Laravel 10+ (PHP Framework)

هيكل التطبيق ومنطق الأعمال وقواعد البيانات.

قواعد البيانات

MySQL

تخزين بيانات المستخدمين والمنتجات والعلاقات (Wishlists).

الواجهة الأمامية (Frontend)

Blade Templating Engine

بناء قوالب الـ HTML الديناميكية في Laravel.

التصميم والستايل

Tailwind CSS

إطار عمل CSS لتصميم الواجهة سريع الاستجابة والجميلة.

البيئة

Composer

لإدارة التبعيات والمكتبات الخاصة بـ PHP.

دليل التثبيت والتشغيل (Getting Started)
لتشغيل المشروع على جهازك المحلي، اتبع الخطوات التالية:

المتطلبات الأساسية
PHP (الإصدار 8.1 أو أحدث)

Composer

MySQL أو أي قاعدة بيانات مدعومة من Laravel

Git

خطوات الإعداد
استنساخ المستودع (Clone the Repository):

git clone [ https://github.com/2201805467/E-CommerceWebSite.git ]
cd [E-CommerceWebSite]

تثبيت التبعيات (Install Dependencies):

composer install

إعداد ملف البيئة (Configure .env):
قم بنسخ ملف البيئة الأساسي وأنشئ مفتاح التطبيق:

cp .env.example .env
php artisan key:generate

تكوين قاعدة البيانات:
افتح ملف .env وقم بتحديث بيانات الاتصال بقاعدة البيانات (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

تشغيل الترحيلات (Run Migrations):
قم بإنشاء جداول قاعدة البيانات (بما في ذلك جداول users، products، و wishlists):

php artisan migrate

ربط مجلد التخزين (Storage Link):
هذه الخطوة ضرورية لضمان عرض صور المنتجات التي تم تحميلها (مجلد public/storage):

php artisan storage:link

تشغيل الخادم المحلي (Serve the Application):

php artisan serve

سيصبح التطبيق متاحًا عادةً على الرابط: http://127.0.0.1:8000.

المساهمة والمطور
المطور: [taha Msallem ]
الترخيص: [MIT]

نشكرك على مراجعة هذا المشروع!