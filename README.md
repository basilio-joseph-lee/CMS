# Clinic Management System (CMS)

A comprehensive web-based clinic management system designed for educational institutions to efficiently manage healthcare services, inventory, staff, and patient records.

## 🚀 Features

### Admin Panel
- **Dashboard**: Overview with statistics and charts
- **Monitoring**: Track clinic activities and performance metrics
- **Inventory Management**: Manage medicines and medical supplies with low stock alerts
- **Staff Management**: Add, edit, and manage clinic staff members
- **Patient Management**: Access to all patient records and admission data
- **User Profile**: Manage admin account settings

### Nurse Panel
- **Patient Records**: Search and view patient medical history
- **Admission Records**: Record new patient admissions and treatments
- **Patient Reports**: Generate and view medical reports
- **User Profile**: Manage nurse account settings

### Security Features
- Encrypted user authentication
- Session-based access control
- Password reset with OTP verification
- Role-based permissions (Admin vs Nurse)

## 🛠️ Technologies Used

- **Backend**: PHP 8.2+
- **Database**: MySQL 10.4+
- **Frontend**: Bootstrap 5.3, HTML5, CSS3, JavaScript
- **Charts**: Chart.js
- **Email**: PHPMailer
- **Icons**: Font Awesome 6

## 📋 Prerequisites

- XAMPP/WAMP or any PHP development server
- MySQL Database
- Web browser (Chrome, Firefox, Safari, Edge)

## 🔧 Installation

1. **Clone or Download** the project files to your web server directory:
   ```
   htdocs/ (for XAMPP)
   www/ (for WAMP)
   ```

2. **Database Setup**:
   - Open phpMyAdmin
   - Create a new database named `cms`
   - Import the `cms.sql` file from the project root

3. **Configuration**:
   - The database connection is already configured in `config/dbcon.php`
   - Default settings:
     - Host: localhost
     - Username: root
     - Password: (empty)
     - Database: cms

4. **Start the Server**:
   - Start Apache and MySQL in XAMPP control panel
   - Access the application at: `http://localhost/ClinicManagementSystem`

## 👥 User Accounts

### Default Admin Accounts
The system comes with pre-configured admin accounts. Contact the development team for login credentials.

### User Roles
- **Clinic Admin**: Full access to all features including staff management and monitoring
- **School Nurse**: Access to patient records, admissions, and reports

## 📁 Project Structure

```
ClinicManagementSystem/
├── cms.sql                    # Database schema and sample data
├── index.php                  # Main login page
├── admin/                     # Admin panel files
│   ├── admin.php             # Admin dashboard
│   ├── statistics.php        # Monitoring page
│   ├── inventory.php         # Inventory management
│   ├── staff.php             # Staff management
│   └── user.php              # Admin profile
├── users/                     # Nurse panel files
│   ├── index.php             # Nurse dashboard
│   ├── findrecord.php        # Patient search
│   ├── record.php            # Admission records
│   ├── report.php            # Patient reports
│   └── userstaff.php         # Nurse profile
├── config/                    # Configuration and utilities
│   ├── dbcon.php             # Database connection
│   ├── login.php             # Authentication handler
│   ├── logout.php            # Logout handler
│   └── reset_password*.php   # Password reset functionality
├── plugins/                   # CSS and JS includes
├── image/                     # Static images
├── PHPMailer/                 # Email library
└── path/                      # Additional libraries
```

## 🔐 Security Features

- AES-256-CBC encryption for sensitive data
- Session management with automatic logout
- Input validation and SQL injection prevention
- Role-based access control
- Secure password hashing

## 📊 Database Tables

- `users`: System users (admins and nurses)
- `inventory`: Medicine and supply inventory
- `medical_records`: Patient medical history
- `student_info`: Student information database
- `logs`: User activity logs
- `medlogs`: Medicine update logs
- `notification`: System notifications
- `password_reset1`: Password reset tokens

## 🔔 Notifications

The system includes a notification system for:
- Low inventory alerts
- System announcements
- Password reset confirmations

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile devices

## 👨‍💻 Development Team

**Logic Legends** - BSIT 2B SY 2023/2024

- John Carlo Victoria Dizon (Lead Developer)
- Aron Sebastian
- Aaron Avendano
- Joseph Lee Basilio
- Joel Dizon

## 📞 Support

For technical support or questions, please contact the development team.

## 📄 License

This project is developed for educational purposes.

---

**Note**: This system is designed specifically for educational institution clinics and includes student information management features.