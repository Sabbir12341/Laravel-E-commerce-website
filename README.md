# E-Commerce Portal

A full-featured multi-vendor e-commerce platform built with **Laravel 11** and **Tailwind CSS**. This application provides a complete marketplace solution with separate user and vendor portals, product management, shopping cart, and checkout functionality.

## 🚀 Features

### Customer Features
- ✅ User registration and authentication
- ✅ Product catalog with category/subcategory browsing
- ✅ Detailed product pages with descriptions and images
- ✅ Shopping cart management
- ✅ Secure checkout process
- ✅ Order tracking and history
- ✅ User dashboard and profile management

### Vendor Features
- ✅ Vendor registration and seller portal
- ✅ Business profile setup with GST and banking details
- ✅ Product listing and inventory management
- ✅ Sales dashboard and analytics
- ✅ Order management system
- ✅ Vendor earnings tracking

### Admin Features
- ✅ Admin dashboard
- ✅ User and vendor management
- ✅ Product moderation
- ✅ Order management

## 🛠️ Tech Stack

| Component | Technology |
|-----------|-----------|
| **Backend Framework** | Laravel 11 |
| **Frontend Templating** | Blade |
| **Styling** | Tailwind CSS |
| **Database** | MySQL/MariaDB |
| **Build Tool** | Vite |
| **Testing** | Pest Framework |
| **PHP Version** | 8.3+ |

## 📋 Prerequisites

- PHP >= 8.3
- Composer
- MySQL/MariaDB
- Node.js and npm
- Git

## 🔧 Installation

### 1. Clone the repository
```bash
git clone https://github.com/yourusername/ecommerce-portal.git
cd ecommerce
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node dependencies
```bash
npm install
```

### 4. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_portal
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run migrations
```bash
php artisan migrate
```

### 7. Build assets
```bash
npm run dev
# or for production
npm run build
```

### 8. Start development server
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

## 📁 Project Structure

```
ecommerce/
├── app/
│   ├── Http/Controllers/        # Application controllers
│   │   └── VendorController.php
│   └── Models/                   # Eloquent models
│       ├── User.php
│       └── Vendor.php
├── database/
│   ├── migrations/              # Database migrations
│   ├── factories/               # Model factories
│   └── seeders/                 # Database seeders
├── resources/
│   ├── views/                   # Blade templates
│   │   ├── vendor/              # Vendor portal views
│   │   ├── user/                # User portal views
│   │   ├── admin/               # Admin panel views
│   │   └── layouts/             # Layout templates
│   ├── css/                     # Stylesheets
│   └── js/                      # JavaScript files
├── routes/
│   ├── web.php                  # Web routes
│   └── api.php                  # API routes (if applicable)
├── public/
│   ├── index.php                # Application entry point
│   └── assets/                  # Public assets
└── config/                      # Configuration files
```

## 🚀 Usage

### For Customers
1. Visit the homepage
2. Click "Register" to create an account
3. Browse products by category
4. Add items to cart
5. Proceed to checkout
6. Complete payment
7. Track order in your dashboard

### For Vendors
1. Navigate to Vendor Signup
2. Fill in business details (GST number, banking info, etc.)
3. Complete registration
4. Access vendor dashboard
5. Add products and manage inventory
6. Monitor sales and orders

## 🧪 Testing

Run tests using Pest:
```bash
php artisan test
```

## 🔐 Security Features

- CSRF protection
- Password hashing with bcrypt
- SQL injection protection via Eloquent ORM
- Session management
- Email validation
- Unique constraint validation

## 📝 Database Schema

Key tables:
- `users` - Customer accounts
- `vendor` - Vendor accounts and details
- `products` - Product listings
- `categories` - Product categories
- `orders` - Customer orders
- `order_items` - Order line items
- `cart` - Shopping cart items

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

Created as a multi-vendor e-commerce solution.

## 📞 Support

For issues and questions:
- Open an issue on GitHub
- Check existing documentation
- Review Laravel docs at [laravel.com/docs](https://laravel.com/docs)

## 🔄 Future Enhancements

- Payment gateway integration (Stripe, PayPal)
- Email notifications
- Inventory alerts
- Advanced analytics dashboard
- Review and rating system
- Product search with filters
- Wishlist functionality
- API endpoints for mobile app

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
