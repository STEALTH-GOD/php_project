# PHP Cookware Shop 

An online cookware shopping website built with PHP, MySQL, HTML, and CSS.  
Fully responsive across devices and also includes an admin-only panel for managing products and orders.  


## Features

**User Features**
  - Browse cookware products with images & details
  - Register, log in, and manage user accounts
  - Add to cart, update quantities, and checkout
  - View order history and account details

**Admin Features**
  - Secure admin-only login
  - Add, edit, and remove products
  - Manage customer orders
  - Oversee registered users

**Extra Highlights**
  - Mobile-first responsive design
  - Modular PHP includes for cleaner structure
  - SQL database integration for dynamic product storage



## Tech Stack

- Backend: PHP  
- Database: MySQL (`.sql` file included)  
- Frontend: HTML, CSS (responsive layout)  
- Server: Works with XAMPP  



## Getting Started

1. Clone the repo:
   ```bash
   git clone https://github.com/STEALTH-GOD/php_project.git
2. Import the database schema:
   mysql -u youruser -p yourdb < samyaklalmaharjan24128462.sql

4. Configure database connection in config.php (or DB connection file).

5. Run the project on a local server (XAMPP/MAMP/WAMP).

6. Open in your browser:
   http://localhost/php_project


## Project Structure
```bash
├── assets/                 # CSS, images, responsive design
├── includes/               # Header, footer, navigation templates
├── admin/                  # Admin-only dashboard
├── account.php              # User account management
├── cart.php                 # Shopping cart
├── checkout.php             # Checkout process
├── contact.php              # Contact page
├── index.php                # Homepage
├── login.php                # User login
├── registration.php         # New user registration
├── shop.php                 # Product catalog
├── singleproduct.php        # Product detail view
├── order_details.php        # Order history
├── payment.php              # Payment handling
└── samyaklalmaharjan24128462.sql # Database schema
```

## Future Enhancements
  - Advanced security (prepared statements, CSRF tokens, password hashing)
  - Payment gateway integration (PayPal/Stripe)
  - Smart product search & filters
  - Enhanced admin dashboard with analytics
  - More polished UI (animations, product zoom)

## Contact
For Feedback or Collaboration: samyaklal111@gmail.com 




