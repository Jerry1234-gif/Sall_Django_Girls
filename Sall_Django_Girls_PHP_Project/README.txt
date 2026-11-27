SALL — DJANGO GIRLS PHP AUTHENTICATION WEBSITE
================================================
Student: Sall
Student ID: 90500
Semester: 5
Programme: BIT

DESIGN
------
The selected reference is a feminine technology landing page with a pale pink canvas, a white content panel, coral-pink calls to action, refined serif hero typography, and circular/orbit-inspired accents. The project is branded as Django Girls throughout. The uploaded reference image is included at assets/sall-home-reference.png and is displayed in the homepage hero. No Fedev branding/logo is used; only the layout and visual direction are used as the template.

INSTALLATION WITH XAMPP
-----------------------
1. Extract the folder "Sall_Django_Girls_PHP_Project" into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/
4. Import database.sql using the Import tab, or run its SQL contents.
5. Check includes/config.php. Default XAMPP values are user root and blank password.
6. Open http://localhost/Sall_Django_Girls_PHP_Project/

FEATURES
--------
- Responsive Django Girls homepage based on selected visual template
- Uploaded reference image placed in the homepage hero
- Sign up and login
- Password hashing and verification
- PDO prepared statements and duplicate-email check
- CSRF tokens and session ID regeneration after login
- Session-protected dashboard and POST-based logout
- Footer: Sall, ID 90500, Semester 5, BIT

IMPORTANT
---------
- This is a local academic starter project. Test all flows in XAMPP before submission.
- The supplied screenshot is used as the homepage hero image as requested. If you prefer a clean crop of only the woman, replace the image file with a crop and keep the same filename.
- Confirm any official Django Girls logo/brand usage requirements before public deployment. The included logo is a CSS-created text/mark concept, not the Fedev logo.
- Do not publish local database settings directly to a public server.
