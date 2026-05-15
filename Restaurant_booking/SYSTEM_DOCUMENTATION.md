# Restaurant Booking System - Complete Documentation

## 🍽️ System Overview

This is a comprehensive restaurant booking and ordering system with advanced payment processing, order expiry management, and automated cleanup features.

### Key Features
- **User Management**: Customer registration, admin, and chef roles
- **Table Booking**: Location-based table management (Main Hall, VIP, Patio, Group)
- **Pre-ordering**: Food ordering with payment integration
- **Payment System**: TeleBirr, CBE Bank, and Cash on Arrival options
- **Order Expiry**: 6-hour automatic expiration with countdown timers
- **Automated Cleanup**: Expired orders and payments cleanup
- **Real-time Monitoring**: System health and performance monitoring
- **Mobile Responsive**: Works on all devices

## 🚀 Recent Updates (Latest Version)

### ✅ Payment System Enhancements
- **6-Hour Payment Timeout**: Orders expire after 6 hours if not paid
- **Real-time Countdown Timers**: Visual countdown with urgency indicators
- **Enhanced Payment Status**: Color-coded payment badges across all interfaces
- **Automatic Cleanup**: Expired orders and bookings are automatically cancelled

### ✅ Order Management
- **Order Expiry Display**: "Order expires after 6 hours" with countdown
- **Pay Now Buttons**: Always visible for unpaid orders
- **Visual Indicators**: Critical/urgent styling for expiring orders
- **Auto-refresh**: Pages refresh when timers expire

### ✅ Admin & Chef Interfaces
- **Payment Status Visibility**: Clear payment status in booking management
- **Chef Dashboard**: Payment information for all orders
- **System Monitoring**: Real-time system health monitoring
- **Web-based Cleanup**: Manual cleanup interface for admins

## 📁 File Structure

```
Restaurant_booking/
├── admin/                      # Admin interface files
│   ├── dashboard.php          # Admin dashboard with system links
│   ├── booking-management.php # Enhanced with payment status
│   ├── manage_tables.php      # Table management
│   ├── payment_monitoring.php # Payment tracking
│   └── ...
├── chef/                      # Chef interface files
│   ├── dashboard.php          # Enhanced with payment info
│   └── ...
├── user/                      # User interface files
│   ├── my_orders.php          # Enhanced with countdown timers
│   ├── payment_select.php     # Payment method selection
│   ├── payment_process.php    # Payment processing
│   └── ...
├── includes/                  # Shared functions
│   ├── payment_functions.php  # Payment and expiry functions
│   └── ...
├── config/                    # Configuration files
│   ├── payment_config.php     # Payment settings
│   └── ...
├── cleanup_expired_orders.php # Automated cleanup script
├── system_monitor.php         # Real-time system monitoring
├── web_cleanup.php           # Web-based cleanup interface
├── update_database.php       # System status checker
├── database_setup.sql        # Database schema
└── connection.php            # Database connection
```

## 🔧 Installation & Setup

### 1. Database Setup
```sql
-- Import the database schema
mysql -u root -p restaurant_db < database_setup.sql
```

### 2. Configuration
Update `connection.php` with your database credentials:
```php
$host = "localhost";
$dbname = "Restaurant_db";
$username = "root";
$password = "your_password";
```

### 3. Payment Configuration
Check `config/payment_config.php` for payment settings:
```php
define('PAYMENT_TIMEOUT_MINUTES', 360); // 6 hours
define('REQUIRE_PAYMENT_FOR_ORDERS', true);
```

### 4. Set Up Automated Cleanup (Recommended)
Add to your server's crontab:
```bash
# Run cleanup every 15 minutes
*/15 * * * * /usr/bin/php /path/to/restaurant/cleanup_expired_orders.php

# Alternative: Run every hour
0 * * * * /usr/bin/php /path/to/restaurant/cleanup_expired_orders.php
```

## 💳 Payment System

### Payment Methods
1. **TeleBirr**: Ethiopian mobile payment
2. **CBE Bank**: Commercial Bank of Ethiopia
3. **Cash on Arrival**: Pay when you arrive

### Payment Flow
1. User places order
2. System creates payment record with 6-hour expiry
3. User selects payment method
4. Payment processed (or marked for cash payment)
5. Order confirmed or expires after 6 hours

### Payment Timeout
- **Default**: 6 hours (360 minutes)
- **Configurable**: Can be changed in `payment_config.php`
- **Visual Countdown**: Real-time timers show remaining time
- **Auto-cleanup**: Expired payments are automatically cancelled

## ⏰ Order Expiry System

### How It Works
1. **Order Creation**: Timer starts when order is placed
2. **6-Hour Window**: Users have 6 hours to complete payment
3. **Visual Countdown**: Real-time countdown timers with color coding:
   - **Blue**: Normal (more than 30 minutes remaining)
   - **Pink**: Critical (less than 30 minutes remaining)
   - **Red**: Urgent (less than 5 minutes remaining)
4. **Auto-Expiry**: Orders automatically cancelled after 6 hours
5. **Cleanup**: Both order and booking are cancelled

### Visual Indicators
- **"Order expires after 6 hours"** message
- **Real-time countdown timers** (HH:MM:SS format)
- **Color-coded urgency levels**
- **Pulse animations** for critical timers
- **Auto-refresh** when expired

## 🧹 Cleanup System

### Automated Cleanup (`cleanup_expired_orders.php`)
- **Expired Payments**: Cancels payments past their expiry time
- **Expired Orders**: Cancels orders older than 6 hours without payment
- **Orphaned Records**: Removes invalid payment records
- **Old Records**: Optionally removes very old cancelled orders

### Manual Cleanup Options
1. **System Monitor** (`system_monitor.php`): Real-time monitoring with cleanup buttons
2. **Web Cleanup** (`web_cleanup.php`): Manual cleanup interface for admins
3. **System Status** (`update_database.php`): Comprehensive system checker

### Cleanup Schedule
- **Recommended**: Every 15-30 minutes via cron job
- **Alternative**: Manual cleanup via web interface
- **Emergency**: Run cleanup immediately through admin interface

## 📊 Monitoring & Administration

### System Monitor (`system_monitor.php`)
- **Real-time Stats**: Live system statistics
- **System Alerts**: Automatic alerts for issues
- **Health Status**: Overall system health indicators
- **Quick Actions**: One-click cleanup and management

### Admin Dashboard Enhancements
- **System Monitor** link for real-time monitoring
- **Web Cleanup** link for manual cleanup
- **System Status** link for comprehensive system check
- **Payment status** visible in all booking management

### Chef Dashboard Enhancements
- **Payment Status**: Clear payment indicators for all orders
- **Color-coded Badges**: Paid/Pending/Not Paid status
- **Real-time Updates**: Automatic refresh every 30 seconds

## 🎨 User Interface Enhancements

### My Orders Page (`user/my_orders.php`)
- **Order Expiry Warning**: "Order expires after 6 hours" message
- **Countdown Timers**: Real-time countdown with visual urgency
- **Pay Now Buttons**: Always visible for unpaid orders
- **View Details**: Always accessible regardless of payment status
- **Auto-refresh**: Page refreshes when timers expire

### Payment Status Display
- **Color-coded Badges**: Green (Paid), Orange (Pending), Red (Not Paid)
- **Icons**: Visual icons for different payment methods
- **Expiry Information**: Shows when payments expire
- **Retry Options**: Easy retry for failed payments

## 🔐 Security Features

### Access Control
- **Role-based Access**: User, Admin, Chef roles
- **Session Management**: Secure session handling
- **Admin-only Features**: System monitoring and cleanup restricted to admins

### Payment Security
- **Reference Tracking**: Unique payment references
- **Status Validation**: Secure payment status updates
- **Timeout Protection**: Automatic expiry prevents indefinite pending payments

## 📱 Mobile Responsiveness

### All interfaces are fully responsive:
- **Mobile Navigation**: Collapsible mobile menus
- **Touch-friendly**: Large buttons and touch targets
- **Responsive Grids**: Adaptive layouts for all screen sizes
- **Mobile Timers**: Countdown timers work perfectly on mobile

## 🚨 Troubleshooting

### Common Issues

#### 1. Orders Not Expiring
- Check if cleanup script is running
- Verify cron job setup
- Run manual cleanup via web interface

#### 2. Payment Timeouts Not Working
- Check `payment_config.php` settings
- Verify database `payments` table has `expires_at` column
- Run system status checker

#### 3. Countdown Timers Not Showing
- Check JavaScript console for errors
- Verify page is loading completely
- Refresh the page

### System Health Checks
1. **System Status**: Visit `update_database.php`
2. **Real-time Monitor**: Visit `system_monitor.php`
3. **Manual Cleanup**: Visit `web_cleanup.php`

## 📈 Performance Optimization

### Database Optimization
- **Indexed Columns**: Proper indexing on frequently queried columns
- **Cleanup Schedule**: Regular cleanup prevents database bloat
- **Efficient Queries**: Optimized SQL queries for better performance

### Frontend Optimization
- **Lazy Loading**: Images and content loaded as needed
- **Efficient JavaScript**: Minimal JavaScript for countdown timers
- **CSS Optimization**: Efficient CSS with minimal overhead

## 🔄 Maintenance

### Daily Tasks
- Monitor system health via System Monitor
- Check for any expired orders needing cleanup

### Weekly Tasks
- Review payment success rates
- Clean up old cancelled orders
- Check system logs for errors

### Monthly Tasks
- Database optimization
- Review and update payment configurations
- System backup and maintenance

## 📞 Support & Contact

### System Administrator
- Access admin dashboard for system management
- Use System Monitor for real-time health checks
- Run cleanup operations as needed

### For Developers
- All code is well-documented with comments
- Functions are modular and reusable
- Database schema is properly normalized

---

## 🎯 System Status: FULLY OPERATIONAL

✅ **Payment System**: 6-hour timeout with visual countdown  
✅ **Order Expiry**: Automatic cancellation after 6 hours  
✅ **Cleanup System**: Automated and manual cleanup options  
✅ **Monitoring**: Real-time system health monitoring  
✅ **Mobile Support**: Fully responsive on all devices  
✅ **Admin Tools**: Comprehensive administration interface  

**Last Updated**: December 2024  
**Version**: 2.0 (Enhanced Payment & Expiry System)