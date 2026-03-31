# Reservation Flow - Setup Instructions

## 1. Run Database Migration

If you have an **existing** database, run these migrations in phpMyAdmin or MySQL (in order):

1. `database/migration_reservation.sql` – email verification, sizes/colors, pickup date
2. `database/migration_reminders.sql` – reminder tracking, email_schedule table

**New installations:** The main `schema.sql` already includes everything.

## 2. Configure Settings

Edit `config/config.php`:

- **WHATSAPP_NUMBER** – Your WhatsApp number for order confirmations (country code + number, no + or 0)  
  - Example: Kosovo `38344123456`, USA `12025551234`
- **SHOP_EMAIL** – Email used as sender for verification and order emails

## 3. Email Setup

The site uses **PHPMailer with Gmail SMTP**. Configured in `config/config.php`:

- **SMTP_USER** / **SMTP_PASS** – Gmail address and app password
- **SHOP_EMAIL** – fatlindhamza19@gmail.com (send & receive)

## 4. Email Reminders (Admin)

Go to **Admin → Email Reminders** to:
- Send 10-day & 14-day reservation reminders
- Send weekly “new products” emails
- **Preview** how emails look
- **Send test email** to verify

**Automatic (optional):** Run `php cron-reminders.php` daily via Task Scheduler/cron.

## Customer Flow

1. **Register** → Receives verification email
2. **Verify email** → Can sign in and place reservations
3. **Select product** → Choose size & color on product page
4. **Add to cart** → “Reserve” items
5. **Checkout** → Choose pickup date
6. **Confirmation** → Email with order number
7. **Confirm via WhatsApp** → Customer sends order number to you
