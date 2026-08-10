# HustleHub — PHP & MySQL Integration

Final-assignment addition to the HustleHub site (HTML lab → CSS lab → JS lab →
this PHP/MySQL lab). Adds a real backend: the "Post a Hustle" form now submits
via POST to a PHP script that validates and inserts the listing into MySQL,
and a new page retrieves and displays every saved listing.

## Files

| File | Purpose |
|---|---|
| `db_connect.php` | Shared MySQLi connection (edit credentials here if needed) |
| `process_registration.php` | Receives the form via POST, validates server-side, inserts via a prepared statement, shows what was received |
| `view_listings.php` | Retrieves all rows from `listings` and displays them in a table |
| `schema.sql` | Recreates the `hustlehub_db` database and `listings` table |
| `register.html` | Form now posts to `process_registration.php` on valid submission |
| `index.html`, `services.html`, `gallery.html`, `contact.html` | Rest of the site, each linking to the new "Live Listings" page |
| `csslab.css`, `script.js` | Unchanged from the CSS/JS labs, still shared across every page |

## Running it locally (XAMPP)

1. Copy all files into `htdocs/hustlehub/`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, and run `schema.sql` under the **SQL** tab
   (or create the database/table manually — see `schema.sql` for the exact structure).
4. Visit `http://localhost/hustlehub/` in your browser.
5. Fill in "Post a Hustle" — a successful submission inserts into MySQL and
   shows a confirmation of exactly what was received.
6. Visit "Live Listings" in the nav to see every saved row, pulled live from
   the database.

## Notes

- `db_connect.php` uses the default XAMPP MySQL credentials (`root`, no
  password). Change these if your MySQL setup differs.
- Form validation happens twice: once client-side (`script.js`, blocks bad
  submissions before they're sent) and again server-side
  (`process_registration.php`, so the check still holds even if JavaScript
  were disabled).
- The insert uses a prepared statement (`bind_param`) rather than string
  concatenation, to avoid SQL injection.
