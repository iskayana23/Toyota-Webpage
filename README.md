# Toyota-Webpage
This project is a prototype Toyota dealership and automotive showcase website designed for prospective customers to browse and for administrators to manage vehicle listings and applications.

It uses web-based languages (PHP, CSS, JS, and MySQL) to power a dynamic vehicle catalog, customer inquiry portal, and administrative backend. It introduces a dual-interface system: a public-facing portal where guests and registered users can explore Toyota vehicle lineups (including standard cars, family cars, and heavy-duty vehicles), review buying guides, read Toyota company history, and submit buyer applications, alongside an administrative dashboard (admin_manage.php, admin-product.php) for adding, updating, and deleting vehicle listings and managing customer application statuses.
In the vehicle catalog, it organizes product imagery and specifications across dedicated category pages (Cars.php, familycar.php, heavycar.php) to help customers compare Toyota models.

Some bugs and structural redundancies are present due to the early prototype stage (such as duplicate database connection scripts db_connect.php and db_connection.php), and the improvements needed and noted are:   
1. Consolidating database connection files into a single configuration script.
2. Adding interactive filtering, search bars, and side-by-side vehicle comparison tools on the customer browsing pages.
3. Implementing user authentication and saved wishlists or test-drive scheduling for prospective buyers.

To initialize:
1. Clone the repository from GitHub into your local web server directory (e.g., htdocs for XAMPP) and configure the MySQL database in phpMyAdmin using the credentials in db_connect.php / db_connection.php.
2. Register an account via login-register.php or log in through login.php to access user and admin views.
3. Test features (browse Toyota vehicle categories, read the buying guide and company history, submit a customer application, and add, update, or delete Toyota vehicle listings and application statuses in the admin panel).
