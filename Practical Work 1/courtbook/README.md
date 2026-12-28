# CourtBook

Court booking system for DFP40443 Practical Work 1 (MK05 Part 5, continued).
PHP 8.4 + Bootstrap 5. Data is stored in arrays; no database is used.

## Run

```powershell
php -S localhost:8000 -t public
```

Open <http://localhost:8000/index.php>.

## Test accounts

| E-mail | Password |
|---|---|
| ali@example.com | Password123! |
| siti@example.com | Courtbook456! |

## Question parts

| Part | Where |
|---|---|
| (a) PHP logic: court list and fee calculation | `public/index.php`, `src/CourtBook/Booking.php` (`fee()`) |
| (b) Modular code, namespace and error handling | `src/CourtBook/*` namespace `CourtBook`, explicit requires and try/catch in `src/bootstrap.php`, validation errors in `Booking::validate()` |
| (c) Booking form and validation | `public/book.php`, `Booking::validate()` (court, date, time, hours 1-8, closing time) |
| (d) Cart in the session and preference cookie | `src/CourtBook/Cart.php`, `preferredCourt` cookie in `public/book.php` |
| (e) Secure login | `public/login.php`, `src/CourtBook/Auth.php` (`password_verify`, generic error, session regeneration) |
| (f) Session security and logout | `src/bootstrap.php` (HttpOnly/SameSite cookie, strict mode, 20-minute idle timeout), `Auth::logout()`, `public/logout.php` (POST + token) |

Parts (d) to (f) were completed and tested in the second session. Every PHP file has a header comment block at the top.

## Structure

```
courtbook/
  public/       pages (the only web root)
  src/          bootstrap + namespaced classes
  views/        header and footer
  data/         courts and users arrays
```

No file outside `public/` should be reachable from the browser.
