# Project---SpeedyWheels
🏍️ **Motorbike Rental System**
A full-stack PHP-based Motorbike Rental Management System built using XAMPP (Apache, MySQL, PHP).
This system allows customers to register, rent bikes, and manage their accounts, while providing administrators with full control over bikes, customers, and rental records.

📌 **Overview**
This web application was developed to simulate a real-world motorbike rental company system.
It includes:
* Secure customer account management
* Bike inventory management
* Rental tracking system
* Admin dashboard with CRUD functionality
* Password reset functionality using token verification

🚀** Features**
👤 **Customer Features:**
* Register and create an account
* Secure login system
* Password reset using token generation
* Browse available bikes
* Rent a bike of choice
* Enter payment details during booking

🔐 **Admin Features**
When logged in as an Admin, two additional navigation tabs become available.
🏍️ **Bike Management (CRUD):**
* Add new bikes
* Edit existing bikes
* Delete bikes (if no longer available)
* View bikes in table format

👥 **Customer Management:**
* Search for customers
* Edit customer details
* Delete inactive accounts manually

📄 **Rental Management:**
* View complete rental history
* Mark bikes as returned
* Manually create bookings (e.g., internal company rentals)
* Track bike availability and rental status
* This ensures the company always knows where each bike is, including internal rentals.

🏠 **Home Page Dashboard:**
* The home page displays:
* Total number of bikes
* Number of bikes currently rented out
* This provides a quick operational overview of the business.

🛠️ **Technologies Used:**
* PHP
* MySQL
* Apache (XAMPP)
* HTML5
* CSS3
* JavaScript

⚙️ **Installation & Setup:**
1. Clone the Repository
2. Move Project to XAMPP
Place the project folder inside:
C:\xampp\htdocs\
3. Start XAMPP
Start:
* Apache
* MySQL

4. Import Database
Open phpMyAdmin
Create a new database (e.g., motorbike_rental)
Import the provided .sql file

5. Configure Database Connection
Update your database configuration file with:
$host = "localhost";
$user = "root";
$password = "";
$database = "motorbike_rental";
6. Run the Application
Open your browser and go to:
http://localhost/motorbike-rental-system

🔐 Security Features
* Token-based password reset system
* Role-based access (Customer & Admin)
* Protected admin pages
* Manual validation for rentals and returns

📈 Future Improvements
* Payment gateway integration
* Email verification system
* Responsive UI improvements
* Booking calendar system
* API integration

👨‍💻 Author
Developed by Rohan Ritter.
- This project is for educational purposes.
