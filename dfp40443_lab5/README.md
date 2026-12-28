# DFP40443 MK05 — `dfp40443_lab5`

`lab_loan` database for the lab equipment loan system (5 InnoDB tables).

## Files

| File | Purpose |
|---|---|
| `schema.sql` | Creates the `lab_loan` database and the 4 base tables (`categories`, `equipment`, `loans`, `loan_items`). |
| `sample_data.sql` | Inserts sample data into the 4 base tables. |
| `maintenance.sql` | Creates the `maintenance` table (FK to `equipment`) and inserts 2 records (Step 4). |
| `lab_loan.sql` | Full `mysqldump` backup (5 tables, data and constraints). |
| `ERD.pdf` | ERD of the 5 tables (A4 landscape) with PK, FK and 1:M / M:N relationships. |
| `ERD.html` | HTML source for `ERD.pdf`. |

## Import through phpMyAdmin

1. Open `http://localhost/phpmyadmin`.
2. Go to the **Import** tab → choose `schema.sql` → **Go**.
3. Go to the **Import** tab → choose `sample_data.sql` → **Go**.
4. Go to the **SQL** tab → run the contents of `maintenance.sql`, or import that file.

To restore the full backup, import `lab_loan.sql` (it contains `CREATE DATABASE` and all 5 tables).

## Constraint tests (MariaDB 10.4.32)

| # | Query | Error |
|---|---|---|
| 1 | `INSERT INTO categories (name) VALUES ('Multimedia');` | `ERROR 1062 (23000): Duplicate entry 'Multimedia' for key 'name'` |
| 2 | `UPDATE equipment SET quantity = -1 WHERE id = 1;` | `ERROR 4025 (23000): CONSTRAINT equipment.quantity failed for lab_loan.equipment` |
| 3 | `DELETE FROM categories WHERE id = 1;` | `ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails` |

## Relationships

- `categories` 1:M `equipment` through `equipment.category_id` (`ON DELETE RESTRICT`)
- `loans` 1:M `loan_items` through `loan_items.loan_id` (`ON DELETE CASCADE`)
- `equipment` 1:M `loan_items` through `loan_items.equipment_id` (`ON DELETE RESTRICT`)
- `loans` M:N `equipment` through the `loan_items` junction table
- `equipment` 1:M `maintenance` through `maintenance.peralatan` (`ON DELETE RESTRICT`)
