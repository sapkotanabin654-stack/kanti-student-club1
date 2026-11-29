KANTI STUDENT CLUB - CONTACT FORM DATABASE SETUP
================================================

This package keeps your existing multi-page website and adds a PHP/MySQL
backend for the Contact Us form.

1. Extract the entire "Student club website" folder into:
   C:\xampp\htdocs\
   The resulting path should be:
   C:\xampp\htdocs\Student club website\

2. Start Apache and MySQL in the XAMPP Control Panel.

3. You already imported the database successfully. If you need to recreate
   it, open http://localhost/phpmyadmin, choose Import, select database.sql,
   and click Go.

4. Open db.php. The default XAMPP settings are:
   host: 127.0.0.1
   database: kanti_student_club
   username: root
   password: (blank)
   Change DB_PASS only if your local MySQL root account has a password.

5. Open the contact page through Apache (not by double-clicking the file):
   http://localhost/Student%20club%20website/ContactUs.html

6. Submit a test message. Then open phpMyAdmin:
   kanti_student_club > contact_messages > Browse
   The submitted name, email, subject, message, and timestamp should appear.

IMPORTANT
- Keep all original HTML pages and image files in the same folder so their
  relative links continue to work.
- PHP does not run if you open ContactUs.html using file://.
- This is a local development setup. Before publishing online, configure
  production database credentials, HTTPS, spam protection/rate limiting,
  and appropriate database permissions.
- The contact form uses prepared SQL statements and validates the submitted
  email and field lengths.
