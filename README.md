# STOCKIFY

STOCKIFY is an inventory management system for a small store. It keeps track of products,
categories and suppliers, records stock coming in and going out, flags the products that are at or
below their minimum stock, and reports the value of the inventory. It is written in PHP, stores
everything in MySQL, and runs on XAMPP.

A live demo of this project is running at https://stockify-ahmed.infinityfreeapp.com/ - the dashboard, product list, stock movements, low stock and reports all work there against a seeded copy of the database.
The project was built as the required project for **Web Applications**, a course taken in the third
year of the Software Engineering department of the Faculty of Computers and Information, Mansoura
University. It was completed and submitted for that course. Seven students built it together, and
their names are at the end of this document.

The code uses only the PHP techniques the course handout covers (`PHP Handout.pdf`, sections 1
to 10). There is no JSON API, no sessions and no external API. The only JavaScript is
`assets/js/app.js`, and it runs in the browser only: it opens the mobile menu, shows quantity x unit
price while typing, asks before a delete, and shows how many units the chosen product has in the
stock form. It never calls the server.

## What the project does

The application has eight screens in the menu: Dashboard, Products, Categories, Suppliers, Stock
Management, Low Stock, Reports and About.

- **Dashboard** shows six counters and the last eight stock movements.
- **Products** lists the products, with a search box, a category filter and a delete link.
- **Categories** adds, edits and deletes categories and shows how many products use each one.
- **Suppliers** does the same for suppliers.
- **Stock Management** records stock coming in and stock going out, and lists the last ten
  movements.
- **Low Stock** lists the products at or below their minimum stock.
- **Reports** shows the total value of the inventory and the value of each product.
- **About** gives the project information.

`add_product.php`, `edit_product.php` and `stock_history.php` are the small extra pages the Products
and Stock Management screens link to, the same way the handout splits the table page from
`register.php`, `updateUser.php` and `delete.php`. `add_product.php` inserts a new product,
`edit_product.php` updates one product (`?id=`), and `stock_history.php` lists the last 100
movements.

## Setting it up on XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `STOCKIFY` folder into `C:\xampp\htdocs\STOCKIFY`.
3. Open `http://localhost/phpmyadmin/`, choose **Import**, and import `database/stockify.sql`.
   It creates the database `stockify_db`, the four tables and the sample data.
4. Open `http://localhost/STOCKIFY/` in the browser. It goes to the dashboard.

Do not open the files by double-clicking them. PHP only runs through Apache, so always use the
`localhost` address.

If your MySQL password is not empty, change the second line of `config/pdo.php`:
the user is `root` and the password is `""` by default on XAMPP.

## File layout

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

## How the screens map to the course material

Each file was built from a particular part of the handout, and the table shows which part each one
puts to work. The section numbers are the ones in `PHP Handout.pdf`.

| Screen / file | Course material applied |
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

## Design decisions

Every screen is one PHP file, and every action happens in one request per page. A form posts to the
same page, the page checks `$_SERVER['REQUEST_METHOD'] == 'POST'`, validates the values, runs a
prepared INSERT / UPDATE / DELETE, then sends the browser back to the list with
`header("Location: ...")`.

The first version had a JSON API. That is gone: no `fetch`, no `controllers/`, no JSON responses,
no `includes/security.php` or `api_helpers.php`, no `session_start`, no CSRF tokens, no PDO
transactions and no row locking. Everything now happens in one request per page. The one JavaScript
file left is `assets/js/app.js`, and it never calls the server.

## Notes

- Delete links ask for confirmation first: `onclick="return confirm('...')"` (section 9).
- A category or supplier that still has products cannot be deleted; the page says so instead of
  letting the database refuse the query.
- The SKU and the category name are UNIQUE in the database, so those pages check for a duplicate
  before inserting.
- Numbers are typed as `<input type="number">` and checked again in PHP before the query runs.
- `style.css` is the same file as before, with one small media-query added at the end: if JavaScript
  is unavailable the menu button cannot open the sidebar on a phone, so the sidebar simply stays
  visible there. The desktop look is untouched.

## Troubleshooting

| Problem | Fix |
| --- | --- |
| The browser shows the PHP code itself | Open the page through `http://localhost/...`, not by double-clicking |
| `Not Found` | The folder is not inside `htdocs`, or the name is wrong |
| `could not find driver` | In XAMPP, open `php.ini` and remove the `;` before `extension=pdo_mysql`, then restart Apache |
| `Unknown database 'stockify_db'` | Import `database/stockify.sql` in phpMyAdmin |
| `Access denied for user 'root'` | Your MySQL password is not empty; set it in `config/pdo.php` |
| The page has no colours | Bootstrap loads from the internet, so stay online, or download Bootstrap locally |

## Team

The seven students who built the project:

- Ahmed Yasser Attia Mohamed
- Ziad Sherif Mohamed Ali
- Ahmed Ali Bahy El-Din Ashour
- Ibrahim Mohamed Abdel Moneim El-Sherif
- Ahmed Hamdy El-Azb
- Mohamed Samir El-Shehat
- Mostafa Saad Mostafa El-Gendy
