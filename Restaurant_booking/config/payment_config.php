<?php
// Payment Configuration for Ethiopian Restaurant System

// Load owner settings for dynamic payment accounts
function getPaymentAccounts() {
    $owner_config_file = __DIR__ . '/owner_settings.json';
    $default_accounts = [
        'telebirr_account' => '0991826385',
        'cbe_account' => '1000324271117'
    ];
    
    if (file_exists($owner_config_file)) {
        $settings = json_decode(file_get_contents($owner_config_file), true);
        if ($settings) {
            return [
                'telebirr_account' => $settings['telebirr_account'] ?? $default_accounts['telebirr_account'],
                'cbe_account' => $settings['cbe_account'] ?? $default_accounts['cbe_account']
            ];
        }
    }
    
    return $default_accounts;
}

// Function to get current payment configuration (for debugging/verification)
function getCurrentPaymentConfig() {
    return [
        'telebirr_phone' => defined('TELEBIRR_PHONE') ? TELEBIRR_PHONE : 'Not defined',
        'cbe_account' => defined('CBE_ACCOUNT') ? CBE_ACCOUNT : 'Not defined',
        'config_loaded' => true,
        'timestamp' => date('Y-m-d H:i:s')
    ];
}

// Get current payment accounts
$payment_accounts = getPaymentAccounts();

// Payment Methods
define('ENABLE_TELEBIRR', true);
define('ENABLE_CBE', true);
define('ENABLE_CASH_ON_ARRIVAL', true);

// TeleBirr Configuration (Dynamic from owner settings)
define('TELEBIRR_MERCHANT_ID', 'RESTAURANT_TELEBIRR');
define('TELEBIRR_PHONE', $payment_accounts['telebirr_account']); // Restaurant TeleBirr number from owner settings
define('TELEBIRR_SANDBOX', true); // Set to false for production

// CBE (Commercial Bank of Ethiopia) Configuration (Dynamic from owner settings)
define('CBE_MERCHANT_ID', 'RESTAURANT_CBE');
define('CBE_ACCOUNT', $payment_accounts['cbe_account']); // Restaurant CBE account from owner settings
define('CBE_SANDBOX', true); // Set to false for production

// Payment Settings
define('REQUIRE_PAYMENT_FOR_BOOKING', false); // Set to true to require payment for table booking
define('REQUIRE_PAYMENT_FOR_ORDERS', true);   // Set to true to require payment for pre-orders
define('BOOKING_DEPOSIT_AMOUNT', 50.00);      // ETB amount for table booking deposit
define('PAYMENT_TIMEOUT_MINUTES', 0);         // No timeout for payment attempts

// Order & Booking Timeout Structure
// When user orders food:
// 1. Order created with status 'pending'
// 2. Table booking created with status 'pending' (table is RESERVED)
// 3. User can pay immediately OR click "Not Now"
// 4. If "Not Now": order status becomes 'pending_payment', table REMAINS RESERVED
// 5. User can pay anytime later - NO TIME LIMIT EVER
// 6. Orders and bookings remain active indefinitely until manually cancelled or paid
// 7. No automatic expiration or cleanup - everything stays active until user action

// Currency
define('PAYMENT_CURRENCY', 'ETB');
define('PAYMENT_CURRENCY_SYMBOL', 'ETB');

// Payment Status
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_COMPLETED', 'completed');
define('PAYMENT_FAILED', 'failed');
define('PAYMENT_CANCELLED', 'cancelled');
define('PAYMENT_EXPIRED', 'expired');

// Order Status Flow
// 'pending' -> User just placed order, can pay or skip
// 'pending_payment' -> User clicked "Not Now", no time limit
// 'confirmed' -> Payment completed successfully
// 'cancelled' -> Manually cancelled

// Booking Status Flow (for orders)
// 'pending' -> Table reserved, waiting for payment
// 'confirmed' -> Payment completed, table confirmed
// 'cancelled' -> Manually cancelled by user or admin

// Webhook URLs (for production)
define('TELEBIRR_WEBHOOK_URL', 'https://yourrestaurant.com/webhooks/telebirr.php');
define('CBE_WEBHOOK_URL', 'https://yourrestaurant.com/webhooks/cbe.php');

// Return URLs
define('PAYMENT_SUCCESS_URL', '/user/payment_success.php');
define('PAYMENT_CANCEL_URL', '/user/payment_cancel.php');
define('PAYMENT_FAIL_URL', '/user/payment_fail.php');
?>