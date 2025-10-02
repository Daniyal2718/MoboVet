# MoboVet - Professional Veterinary Website

A comprehensive, modern veterinary clinic website built with PHP, featuring a professional biscuit tan and cream color scheme. This website provides a complete solution for veterinary practices with client portals, appointment booking, pet management, and more.

## 🎨 Design Features

- **Professional Color Scheme**: Biscuit tan (#D2B48C) and cream (#F5F5DC) palette
- **Responsive Design**: Mobile-first approach with smooth animations
- **Modern UI/UX**: Clean, user-friendly interface with intuitive navigation
- **Accessibility**: WCAG compliant design with proper contrast ratios
- **Performance Optimized**: Lightweight, fast-loading pages

## 🚀 Key Features

### For Pet Owners
- **Client Portal**: Secure login to manage pet information
- **Appointment Booking**: Online scheduling with real-time availability
- **Pet Profiles**: Comprehensive health records and vaccination tracking
- **Medical History**: Complete treatment history and notes
- **Prescription Management**: Track medications and refills
- **Billing & Payments**: View invoices and payment history
- **Emergency Information**: 24/7 emergency contact and guidelines

### For Veterinary Clinics
- **Professional Presentation**: Modern, trustworthy design
- **Service Showcase**: Detailed service pages with descriptions
- **Team Profiles**: Veterinarian information and specializations
- **Contact Integration**: Multiple contact methods and forms
- **SEO Optimized**: Search engine friendly structure
- **Analytics Ready**: Google Analytics integration support

## 📁 Project Structure

```
MoboVet/
├── index.php                 # Homepage
├── api/                      # Backend API endpoints
│   ├── functions.php         # Common PHP functions
│   └── appointments.php      # Appointment management API
├── components/               # Reusable PHP components
│   └── header.php           # Header and footer components
├── database/                 # Database setup and migrations
│   └── init.php             # Database initialization script
├── js/                      # JavaScript files
│   └── main.js              # Main JavaScript functionality
├── pages/                   # Website pages
│   ├── client-portal.php    # Client dashboard
│   ├── pet-profile.php      # Individual pet profiles
│   ├── emergency-care.php   # Emergency services page
│   ├── login-form.php       # Login form
│   └── logout.php           # Logout handler
└── styling/                 # CSS stylesheets
    └── main.css             # Main stylesheet
```

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Custom CSS with CSS Grid and Flexbox
- **Typography**: Google Fonts (Poppins, Inter)
- **Icons**: Unicode emojis and symbols
- **Security**: CSRF protection, input sanitization, session management

## 📋 Installation Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB database
- Web server (Apache/Nginx) or XAMPP/WAMP for local development

### Setup Steps

1. **Clone or Download** the project files to your web server directory:
   ```bash
   # For XAMPP
   C:\xampp\htdocs\MoboVet\
   
   # For production server
   /var/www/html/MoboVet/
   ```

2. **Database Configuration**:
   - Update database credentials in `api/functions.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'mobovet');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

3. **Initialize Database**:
   - Run the database initialization script:
   ```bash
   php database/init.php
   ```
   - Or visit: `http://your-domain/MoboVet/database/init.php`

4. **Configure Web Server**:
   - Ensure PHP is enabled
   - Set up URL rewriting if needed
   - Configure SSL for production

5. **Test Installation**:
   - Visit: `http://your-domain/MoboVet/`
   - Login with demo credentials: `demo@mobovet.com` / `demo123`

## 🎯 Key Pages & Features

### Homepage (`index.php`)
- Hero section with call-to-action
- Services overview with icons
- Pet health dashboard preview
- About section highlighting benefits
- Contact information and forms

### Client Portal (`pages/client-portal.php`)
- Secure authentication system
- Pet management dashboard
- Appointment overview
- Quick action buttons
- Recent activity feed

### Pet Profiles (`pages/pet-profile.php`)
- Comprehensive pet information
- Vaccination tracking with status badges
- Medical history timeline
- Medication management
- Document storage

### Emergency Care (`pages/emergency-care.php`)
- 24/7 emergency contact information
- Detailed service descriptions
- When to seek emergency care guidelines
- Step-by-step process explanation

## 🎨 Color Palette

| Color | Hex Code | Usage |
|-------|----------|-------|
| Biscuit Tan | #D2B48C | Primary brand color, buttons, accents |
| Dark Tan | #B8956D | Hover states, darker accents |
| Cream | #F5F5DC | Background sections |
| Warm Cream | #FFF8DC | Card backgrounds, gradients |
| Soft Beige | #F7F3E9 | Page backgrounds |
| Deep Brown | #654321 | Headings, primary text |
| Dark Brown | #8B4513 | Professional accents |

## 🔧 Customization

### Updating Colors
All colors are defined as CSS variables in `styling/main.css`:
```css
:root {
    --color-biscuit-tan: #D2B48C;
    --color-cream: #F5F5DC;
    /* Add your custom colors here */
}
```

### Adding New Pages
1. Create PHP file in `pages/` directory
2. Include header component: `require_once '../components/header.php';`
3. Use consistent styling classes from `main.css`
4. Add navigation link in header component

### Database Customization
- Modify `database/init.php` to add custom tables
- Update `api/functions.php` for new functionality
- Create new API endpoints in `api/` directory

## 🔒 Security Features

- **Input Sanitization**: All user inputs are sanitized
- **CSRF Protection**: Cross-site request forgery prevention
- **SQL Injection Prevention**: Prepared statements used throughout
- **Session Security**: Secure session handling
- **Rate Limiting**: API request rate limiting
- **Password Hashing**: Secure password storage

## 📱 Responsive Design

The website is fully responsive with breakpoints:
- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

Key responsive features:
- Mobile-first CSS approach
- Collapsible navigation menu
- Flexible grid layouts
- Touch-friendly buttons
- Optimized images and fonts

## 🎪 Interactive Features

### JavaScript Functionality
- Smooth scrolling navigation
- Mobile menu toggle
- Form validation
- Appointment booking modal
- Notification system
- Loading states
- Animation on scroll

### Form Features
- Real-time validation
- AJAX form submissions
- File upload support
- Multi-step forms
- Auto-save drafts

## 📊 Database Schema

### Main Tables
- **clients**: User account information
- **pets**: Pet profiles and basic information
- **appointments**: Appointment scheduling and management
- **medical_records**: Detailed medical history
- **vaccinations**: Vaccination tracking
- **prescriptions**: Medication management
- **billing**: Invoice and payment tracking

## 🚀 Performance Optimization

- **CSS**: Minified and optimized stylesheets
- **JavaScript**: Efficient, vanilla JS without heavy frameworks
- **Images**: Optimized file sizes and formats
- **Database**: Indexed queries and optimized schema
- **Caching**: Browser caching headers
- **Compression**: Gzip compression ready

## 🔧 Maintenance

### Regular Tasks
- Database backups
- Security updates
- Content updates
- Performance monitoring
- Error log review

### Backup Strategy
- Database: Daily automated backups
- Files: Weekly file system backups
- Configuration: Version controlled settings

## 📞 Support & Contact

For technical support or customization requests:
- Email: support@mobovet.com
- Documentation: Available in code comments
- Issues: Report via GitHub issues (if applicable)

## 📄 License

This project is licensed under the MIT License. See LICENSE file for details.

## 🤝 Contributing

1. Fork the project
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📈 Future Enhancements

### Planned Features
- **Online Payments**: Stripe/PayPal integration
- **SMS Notifications**: Appointment reminders
- **Telemedicine**: Video consultation support
- **Mobile App**: iOS/Android applications
- **Multi-language**: Internationalization support
- **Inventory Management**: Medication and supply tracking
- **Staff Portal**: Employee management system

### Technical Improvements
- **API Documentation**: Swagger/OpenAPI specs
- **Unit Testing**: PHPUnit test suite
- **CI/CD Pipeline**: Automated deployment
- **Docker Support**: Containerized deployment
- **Progressive Web App**: PWA features

## 🎉 Demo Information

### Test Accounts
- **Client Login**: demo@mobovet.com / demo123
- **Demo Pets**: Buddy (Dog), Whiskers (Cat), Snowball (Rabbit)

### Sample Data
The database initialization script includes:
- 3 veterinarians with different specializations
- 1 demo client account with 3 pets
- Sample appointment data
- Vaccination records
- Medical history entries

---

**MoboVet** - Professional Veterinary Care Website
Built with ❤️ for pet health and wellness