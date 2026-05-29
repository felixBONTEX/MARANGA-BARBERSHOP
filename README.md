# MARANGA BARBERSHOP

A premium barber shop appointment website for MARANGA BARBERSHOP in Limuru, Kiambu County, Kenya. The solution is built with HTML5, CSS3, JavaScript, PHP, and MySQL.

## Features
- Responsive modern UI for desktop and mobile
- Secure registration and login with password hashing
- Appointment booking system with barber and hairstyle selection
- Hairstyle gallery with live search and filter
- Service pricing page with payment option display
- Customer contact form with MySQL message storage
- User dashboard for upcoming appointments and booking history
- Admin analytics dashboard for bookings and user metrics
- Prepared statements and secure form validation

## Files
- `index.php` — Home page
- `about.php` — About page
- `hairstyles.php` — Hairstyle gallery and filters
- `services.php` — Service and pricing page
- `booking.php` — Appointment booking form
- `register.php` — New user registration
- `login.php` — User login page
- `dashboard.php` — Customer dashboard
- `contact.php` — Contact page
- `admin.php` — Admin analytics dashboard
- `logout.php` — Logout endpoint
- `db.php` — Database connection settings
- `functions.php` — Authentication and helper functions
- `style.css` — UI styling
- `script.js` — Interactive features
- `database.sql` — MySQL schema and seed data

## Setup Instructions
1. Install XAMPP, WAMP, or another PHP/MySQL stack.
2. Place the project folder in your web server root, for example `C:\xampp\htdocs\maranga-barbershop`.
3. Create the database using the provided SQL file:
   - Open phpMyAdmin or MySQL console.
   - Run the script in `database.sql`.
4. Update database credentials in `db.php` if needed.
5. Open `http://localhost/maranga-barbershop/index.php` in your browser.

## Default Accounts
- Admin: `admin@marangabarbershop.co.ke` / `Admin123`
- User: `alex@example.com` / `User1234`

## Deployment Notes
- Ensure `db.php` credentials match your production server.
- Use HTTPS for deployment.
- Configure an Apache or Nginx virtual host for `marangabarbershop.co.ke` or similar.
- Enable `mysqli` and `session` support in PHP.

## GitHub Setup Guide
1. Initialize a repository:
   ```bash
git init
git add .
git commit -m "Initial Maranga Barbershop website"
```
2. Create a GitHub repository and connect remote:
   ```bash
git remote add origin https://github.com/<your-user>/maranga-barbershop.git
git branch -M main
git push -u origin main
```
3. Add a `.gitignore` file for local environment files if needed.

## Notes
- The design uses remote image and video links for quick prototyping.
- Update `database.sql` photo and style URLs as needed for offline deployment.
