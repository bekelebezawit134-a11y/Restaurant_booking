# 🚀 Quick Start Guide - Restaurant Booking System

## ✅ What's Been Completed

Your restaurant booking system now has a **complete payment and order expiry system** with the following features:

### 1. **6-Hour Order Expiry System** ⏰
- Orders automatically expire after 6 hours if not paid
- Real-time countdown timers with visual urgency indicators
- Automatic cancellation of expired orders and bookings
- "Order expires after 6 hours" message displayed to users

### 2. **Enhanced Payment System** 💳
- Payment timeout: 6 hours (360 minutes)
- Three payment methods: TeleBirr, CBE Bank, Cash on Arrival
- Color-coded payment status badges (Paid/Pending/Not Paid)
- Payment expiry tracking and automatic cleanup

### 3. **Visual Countdown Timers** 🎨
- Real-time countdown in HH:MM:SS format
- Color changes based on urgency:
  - **Blue**: Normal (30+ minutes remaining)
  - **Pink**: Critical (5-30 minutes remaining)
  - **Red**: Urgent (less than 5 minutes)
- Pulse animations for critical timers
- Auto-refresh when expired

### 4. **Automated Cleanup System** 🧹
- `cleanup_expired_orders.php` - Main cleanup script
- Cancels expired payments automatically
- Cancels orders older than 6 hours without payment
- Removes orphaned payment records
- Cleans up old cancelled orders (30+ days)

### 5. **Admin Monitoring Tools** 📊
- **System Monitor** (`system_monitor.php`) - Real-time system health
- **Web Cleanup** (`web_cleanup.php`) - Manual cleanup interface
- **System Status** (`update_database.php`) - Comprehensive system checker
- All accessible from admin dashboard

### 6. **Enhanced User Experience** 👤
- "Pay Now" button always visible for unpaid orders
- "View Details" button always accessible
- Clear payment status indicators
- Mobile-responsive countdown timers
- Automatic page refresh when orders expire

## 🎯 How to Use the System

### For Users:
1. **Place Order**: Select table and food items
2. **See Timer**: "Order expires after 6 hours" with countdown
3. **Pay Now**: Click "Pay Now" button to complete payment
4. **Track Status**: Watch countdown timer and payment status
5. **Order Confirmed**: Once paid, order is confirmed

### For Admins:
1. **Monitor System**: Visit "System Monitor" from dashboard
2. **Check Status**: View real-time stats and alerts
3. **Run Cleanup**: Use "Web Cleanup" for manual cleanup
4. **View Bookings**: See payment status in booking management
5. **Track Payments**: Monitor all payments and their status

### For Chefs:
1. **View Orders**: See all orders with payment status
2. **Payment Indicators**: Color-coded badges show payment status
3. **Prepare Orders**: Only prepare orders that are paid
4. **Track Status**: Monitor order preparation status

## 🔧 Setup Instructions

### Step 1: Database (Already Done)
Your database has all required tables including the `payments` table with expiry tracking.

### Step 2: Set Up Automated Cleanup (IMPORTANT!)

**Option A: Cron Job (Recommended for Production)**
```bash
# Add this to your server's crontab (crontab -e)
# Runs cleanup every 15 minutes
*/15 * * * * /usr/bin/php /path/to/your/restaurant/cleanup_expired_orders.php
```

**Option B: Manual Cleanup (For Testing)**
- Visit `web_cleanup.php` from admin dashboard
- Click "Run Cleanup" button
- Do this regularly (every 15-30 minutes)

### Step 3: Test the System
1. Create a test order
2. Watch the countdown timer
3. Try paying with different methods
4. Let an order expire (or wait 6 hours)
5. Run cleanup to see expired orders cancelled

## 📁 Important Files

### Core System Files:
- `user/my_orders.php` - User orders with countdown timers
- `includes/payment_functions.php` - Payment and expiry functions
- `config/payment_config.php` - Payment configuration
- `cleanup_expired_orders.php` - Automated cleanup script

### Admin Tools:
- `system_monitor.php` - Real-time system monitoring
- `web_cleanup.php` - Manual cleanup interface
- `update_database.php` - System status checker
- `admin/dashboard.php` - Enhanced with new links

### Payment Processing:
- `user/payment_select.php` - Payment method selection
- `user/payment_process.php` - Payment processing
- `admin/payment_monitoring.php` - Payment tracking

## 🎨 Visual Features

### Countdown Timer Colors:
- **Blue Background**: Normal time remaining
- **Pink Background**: Critical (less than 30 minutes)
- **Red Background**: Urgent (less than 5 minutes)
- **Pulse Animation**: For critical/urgent timers

### Payment Status Badges:
- **Green**: Paid (completed payment)
- **Orange**: Payment Pending
- **Red**: Not Paid (with pulse animation)

### Order Status:
- **Pending**: Awaiting payment
- **Confirmed**: Payment completed
- **Cancelled**: Expired or manually cancelled
- **Preparing**: Being prepared by chef
- **Ready**: Ready for pickup/serving

## 🚨 Important Notes

### Payment Timeout:
- **Current Setting**: 6 hours (360 minutes)
- **Configurable**: Can be changed in `config/payment_config.php`
- **Applies to**: All new orders and payments

### Order Expiry:
- **Expiry Time**: 6 hours from order creation
- **Countdown Starts**: Immediately when order is placed
- **Auto-Cancel**: Both order and booking are cancelled
- **User Notification**: Visual countdown and expiry message

### Cleanup System:
- **Frequency**: Should run every 15-30 minutes
- **What it Does**: Cancels expired orders and payments
- **Manual Option**: Available via web interface
- **Safe to Run**: Can be run multiple times without issues

## 📊 Monitoring Your System

### Check System Health:
1. Visit `system_monitor.php` (linked in admin dashboard)
2. View real-time statistics
3. Check for alerts and warnings
4. Run cleanup if needed

### View System Status:
1. Visit `update_database.php`
2. See database structure status
3. View payment system status
4. Check order expiry system
5. See system statistics

### Manual Cleanup:
1. Visit `web_cleanup.php`
2. See current system status
3. Run test cleanup (preview only)
4. Run actual cleanup
5. Clean old records

## ✅ System Checklist

Before going live, verify:
- [ ] Database is set up correctly
- [ ] Payment configuration is correct (6 hours)
- [ ] Countdown timers are working
- [ ] Payment methods are configured
- [ ] Cleanup script is set up (cron job or manual)
- [ ] Admin can access monitoring tools
- [ ] Test orders expire correctly
- [ ] Payment status displays correctly
- [ ] Mobile interface works properly

## 🎉 You're All Set!

Your restaurant booking system is now **fully operational** with:
- ✅ 6-hour order expiry with countdown timers
- ✅ Automated payment timeout and cleanup
- ✅ Real-time system monitoring
- ✅ Enhanced user experience
- ✅ Comprehensive admin tools
- ✅ Mobile-responsive design

### Next Steps:
1. Set up the cron job for automated cleanup
2. Test the system with real orders
3. Monitor system health regularly
4. Train staff on the new features

---

**Need Help?**
- Check `SYSTEM_DOCUMENTATION.md` for detailed documentation
- Visit `system_monitor.php` for real-time system status
- Use `web_cleanup.php` for manual cleanup operations

**System Version**: 2.0 (Enhanced Payment & Expiry System)  
**Last Updated**: December 2024