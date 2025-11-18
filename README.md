# Laravel CRUD with Eloquent ORM

This project demonstrates **CRUD (Create, Read, Update, Delete)** operations using **Laravel Eloquent ORM**. It leverages modern Laravel features like **Recomponent**, **Exception Handling**, **Accessors**, and **Mutators** for clean and maintainable code.

---

## Features

- **CRUD Operations**: Create, read, update, and delete records effortlessly.
- **Recomponent Usage**: Reusable components tables, and UI elements.
- **Exception Handling**: Graceful error handling for robust applications.
- **Accessors & Mutators**: Custom attribute transformations in models.
- **Validation**: Request validation using Form Requests.
- **Dummy Data**: Seed sample records using Laravel Factories.

---

## Requirements

- PHP >= 8.2  
- Laravel >= 12+ 
- Composer  
- Node.js & NPM  
- MySQL / MariaDB / PostgreSQL  

---

## Installation Steps

1. **Clone the Repository**
     
    git clone https://github.com/NareshG375/laravel-with-eloquent-v2.git
    
    cd laravel-with-eloquent-v2
    

2. **Install PHP Dependencies**
    
    composer install
    

3. **Install Node Dependencies (for frontend assets)**
    
    npm install
    npm run dev
    

4. **Environment Setup**
    
        cp .env.example .env
       
    - Update database and environment variables:
         
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=your_database
        DB_USERNAME=your_username
        DB_PASSWORD=your_password
       

5. **Generate Application Key**
   
    php artisan key:generate
   

6. **Run Migrations**
    
    php artisan migrate

7. **Seed Dummy Data (Optional)**

    php artisan db:seed

8. **Start the Application**

     php artisan serve

    Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser

## Usage

- **Create Record**: Navigate to the "Create" page to add a new record.
- **Read Records**: View all records on the "List" page.
- **Update Record**: Click "Edit" to update a record.
- **Delete Record**: Click "Delete" to remove a record permanently.


