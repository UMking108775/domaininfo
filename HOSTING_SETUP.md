# 🚀 DomainInfo - Hosting Setup Guide

## ✅ **Current Status: READY FOR HOSTING**

Your domain monitoring system is fully configured and ready for hosting. Here's what's already set up:

### **✅ Email System**
- SMTP configured for Gmail
- Multiple alert intervals: 60, 57, 30, 14, 7, 3, 1 days
- Email templates created
- Test emails working

### **✅ Scheduling System**
- Daily domain updates scheduled
- Multiple alert tracking
- Database migrations complete

## 🔧 **Hosting Requirements**

### **1. Server Requirements**
- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx)

### **2. Required PHP Extensions**
- BCMath
- Ctype
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- cURL
- GD (for image processing)

## 📋 **Hosting Setup Steps**

### **Step 1: Upload Files**
Upload all project files to your hosting server.

### **Step 2: Install Dependencies**
```bash
composer install --optimize-autoloader --no-dev
```

### **Step 3: Environment Configuration**
1. Copy `.env.example` to `.env`
2. Update database credentials
3. Update mail settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME=DomainInfo
```

### **Step 4: Generate Application Key**
```bash
php artisan key:generate
```

### **Step 5: Run Migrations**
```bash
php artisan migrate
```

### **Step 6: Set Up Cron Job (CRITICAL)**

#### **For cPanel/Shared Hosting:**
1. Go to cPanel → Cron Jobs
2. Add this command:
```bash
0 2 * * * cd /home/username/public_html && php artisan schedule:run
```

#### **For VPS/Dedicated Server:**
```bash
# Edit crontab
crontab -e

# Add this line (runs daily at 2:00 AM)
0 2 * * * cd /path/to/your/domaininfo && php artisan schedule:run
```

#### **For Laravel Forge/Envoyer:**
These platforms automatically handle Laravel scheduling.

## 🧪 **Testing After Hosting**

### **Test 1: Verify Scheduler**
```bash
php artisan schedule:run
```

### **Test 2: Test Email System**
```bash
php artisan test:email-system --force
```

### **Test 3: Test Domain Updates**
```bash
php artisan domains:update-days
```

## 📧 **Email Alert Schedule**

Your system will automatically send emails at these intervals:
- **60 days** before domain expiry
- **57 days** before domain expiry
- **30 days** before domain expiry
- **14 days** before domain expiry
- **7 days** before domain expiry
- **3 days** before domain expiry
- **1 day** before domain expiry

## 🔍 **Monitoring & Logs**

### **Check Logs**
```bash
tail -f storage/logs/laravel.log
```

### **Check Failed Jobs**
```bash
php artisan queue:failed
```

### **Check Scheduled Tasks**
```bash
php artisan schedule:list
```

## 🛠️ **Troubleshooting**

### **If emails aren't sending:**
1. Check mail configuration in `.env`
2. Verify Gmail app password is correct
3. Check server logs for errors

### **If scheduler isn't working:**
1. Verify cron job is set up correctly
2. Check server timezone settings
3. Test manually: `php artisan schedule:run`

### **If domains aren't updating:**
1. Check database connection
2. Verify domain data is correct
3. Check for PHP errors in logs

## 📞 **Support**

If you encounter issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Test individual commands manually
3. Verify all environment variables are set correctly

## ✅ **Success Indicators**

Your system is working correctly when:
- ✅ `php artisan schedule:run` executes without errors
- ✅ `php artisan test:email-system --force` sends emails
- ✅ `php artisan domains:update-days` updates domain days
- ✅ Daily cron job runs successfully
- ✅ Users receive email alerts at the correct intervals

---

**🎉 Your DomainInfo system is ready for production hosting!**
