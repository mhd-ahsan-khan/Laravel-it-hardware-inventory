# Laravel IT & Hardware Inventory

A **minimalistic, fully functional inventory management system** built with **Laravel 8.83.29**.  
It includes CRUD operations for stock and categories, authentication-secured backend, PDF invoice export, and an inventory search feature in the order creation module.

---

## Features
- **Inventory Management** (products, types, customers)
- **PDF Invoice Export**
- **Inventory Search** while creating orders
- **MySQL Database with Migrations & Seeders**

---

## Tech Stack
- **Framework:** Laravel 8.83.29  
- **Database:** MySQL (Laragon support) 
- **Frontend:** Blade + Bootstrap  
- **Libraries:** DOMPDF / Laravel Excel (for reports)

---

## Database & Migrations
Includes tables:
- `users`
- `products`
- `customers`
- `product_types`
- `customer_product`
- `books`

Each migration is organized chronologically and pre-tested for smooth seeding.

---

## Installation
1. **Clone repository**
   ```bash
   git clone https://github.com/mhd-ahsan-khan/laravel-it-hardware-inventory.git
   cd laravel-it-hardware-inventory
