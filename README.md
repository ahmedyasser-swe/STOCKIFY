# STOCKIFY (syllabus version)

Inventory management project for XAMPP, written with only the PHP techniques taught in the course
handout (`PHP Handout.pdf`, sections 1 to 10). No JSON, no sessions, no external API.

Every screen is one PHP file. A form posts to the same page, the page checks
`$_SERVER['REQUEST_METHOD'] == 'POST'`, validates the values, runs a prepared INSERT / UPDATE / DELETE,
then sends the browser back to the list with `header("Location: ...")`.

The only JavaScript is `assets/js/app.js`, which runs in the browser only: it opens the mobile menu,
shows quantity x unit price while typing, and asks before a delete. It never calls the server.

## 1. Setup on XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `STOCKIFY` folder into `C:\xampp\htdocs\STOCKIFY`.
3. Open `http://localhost/phpmyadmin/`, choose **Import**, and import `database/stockify.sql`.
   It creates the database `stockify_db`, the four tables and the sample data.
4. Open `http://localhost/STOCKIFY/` in the browser. It goes to the dashboard.

Do not open the files by double-clicking them. PHP only runs through Apache, so always use the
`localhost` address.

If your MySQL password is not empty, change the second line of `config/pdo.php`:
the user is `root` and the password is `""` by default on XAMPP.

## 2. Files

| File | What it does |
| --- | --- |
| `index.php` | Redirects to the dashboard |
| `dashboard.php` | Six counters and the last eight stock movements |
| `products.php` | Product table, search, category filter, delete link |
| `add_product.php` | Form that inserts a new product |
| `edit_product.php` | Form that updates one product (`?id=`) |
| `categories.php` | Add, edit and delete categories, with product counts |
| `suppliers.php` | Add, edit and delete suppliers, with product counts |
| `stock_management.php` | Form for stock in / stock out, plus the last ten movements |
| `stock_history.php` | The last 100 movements |
| `low_stock.php` | Products at or below their minimum stock |
| `reports.php` | Inventory value totals and value per product |
| `about.php` | Project information |
| `config/pdo.php` | The one PDO connection file |
| `assets/js/app.js` | The only JavaScript file: mobile menu, live product total, delete confirmation, available quantity |
| `includes/header.php` | `<head>`, sidebar and title bar, shared by every page |
| `includes/footer.php` | Closes the page, shared by every page |
| `assets/css/style.css` | The dark theme (same file, plus one small media-query at the end) |
| `database/stockify.sql` | Database, tables and seed data (unchanged) |

The eight screens in the menu are Dashboard, Products, Categories, Suppliers, Stock Management,
Low Stock, Reports and About. `add_product.php`, `edit_product.php` and `stock_history.php` are the
small extra pages the Products and Stock Management screens link to, the same way the handout splits
the table page from `register.php`, `updateUser.php` and `delete.php`.

## 3. Which handout section each screen follows

| Screen / file | Handout section |
| --- | --- |
| `config/pdo.php` | 8 - Connecting with PDO |
| `includes/header.php`, `includes/footer.php` | 6 - include and require |
| `dashboard.php` | 8 - SELECT and fetchAll; 9 - Read table with foreach |
| `products.php` | 7 - `$_GET` for search and `?id=`; 9 - Read table, Delete by id |
| `add_product.php` | 7 - form + `$_SERVER["REQUEST_METHOD"]`; 9 - Create (INSERT + `header`) |
| `edit_product.php` | 9 - Update (the `updateUser.php` example: GET fills the form, POST updates) |
| `categories.php` | 9 - Create, Update, Delete, Read |
| `suppliers.php` | 9 - Create, Update, Delete, Read |
| `stock_management.php` | 7 - `$_POST`; 9 - Create; 8 - SELECT before the change |
| `stock_history.php` | 8 - SELECT + fetchAll; 9 - Read table with foreach |
| `low_stock.php` | 8 - SELECT with JOIN; 9 - Read table with foreach |
| `reports.php` | 8 - SELECT with SUM; 9 - Read table with foreach |
| `about.php` | 2 - mixing PHP and HTML |

Security rules used (section 10): prepared statements with `?` placeholders for every value from the
user, `htmlspecialchars()` on everything printed on the page, and no passwords stored in this project.

## 4. What was removed from the first version

The first version had a JSON API. That is gone: no `fetch`, no `controllers/`, no JSON responses,
no `includes/security.php` or `api_helpers.php`, no `session_start`, no CSRF tokens, no PDO
transactions and no row locking. Everything now happens in one request per page. The one JavaScript
file left is `assets/js/app.js`, and it never calls the server.

## 5. Notes

- Delete links ask for confirmation first: `onclick="return confirm('...')"` (section 9).
- A category or supplier that still has products cannot be deleted; the page says so instead of
  letting the database refuse the query.
- The SKU and the category name are UNIQUE in the database, so those pages check for a duplicate
  before inserting.
- Numbers are typed as `<input type="number">` and checked again in PHP before the query runs.
- `style.css` is the same file as before, with one small media-query added at the end: without
  JavaScript the menu button cannot open the sidebar on a phone, so the sidebar simply stays visible
  there. The desktop look is untouched.

## 6. If something does not work

| Problem | Fix |
| --- | --- |
| The browser shows the PHP code itself | Open the page through `http://localhost/...`, not by double-clicking |
| `Not Found` | The folder is not inside `htdocs`, or the name is wrong |
| `could not find driver` | In XAMPP, open `php.ini` and remove the `;` before `extension=pdo_mysql`, then restart Apache |
| `Unknown database 'stockify_db'` | Import `database/stockify.sql` in phpMyAdmin |
| `Access denied for user 'root'` | Your MySQL password is not empty; set it in `config/pdo.php` |
| The page has no colours | Bootstrap loads from the internet, so stay online, or download Bootstrap locally |

## 7. Team

- Ahmed Yasser Attia Mohamed
- Ziad Sherif Mohamed Ali
- Ahmed Ali Bahy El-Din Ashour
- Ibrahim Mohamed Abdel Moneim El-Sherif
- Ahmed Hamdy El-Azb
- Mohamed Samir El-Shehat
- Mostafa Saad Mostafa El-Gendy
