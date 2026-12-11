SMART PERFUME STORE - how to run (XAMPP / WAMP / Laragon)
=========================================================
1. Copy the folder "perfume_store_v2" into  C:\xampp\htdocs\
2. Start Apache and MySQL from the XAMPP control panel.
3. Open http://localhost/phpmyadmin -> tab "Import" -> choose install.sql -> Go.
   (it creates the database "perfume_store_v2" with all tables and demo data)
4. Open http://localhost/perfume_store_v2/

Accounts (demo - change them before publishing!):
  Admin : admin@store.com / Admin@1234   -> http://localhost/perfume_store_v2/admin/
  User  : user@store.com  / User@1234

If your MySQL has a password, edit connect.php.
Product photos: Admin panel -> Products -> Edit -> upload an image (saved in /images).
Products without a photo show a bottle illustration coloured by fragrance family.
