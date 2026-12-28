# DFP40443 MK05 — MySQL Database Design & Practical Work 1

## Contents

### Part 1-4 (`Part 1-4/`)

| Path | Description |
|---|---|
| `DFP40443_MK05_Part1-4_jawapan.pdf` | Answer document: theory, reference code, formative exercises, lab checklist and evidence. |
| `DFP40443_MK05_Part1-4_jawapan.docx` | Editable Word version of the answer document. |
| `dfp40443_lab5/` | Database scripts, `lab_loan.sql` backup, ERD (`ERD.pdf`) and lab README. |
| `screenshots/` | phpMyAdmin screenshots for the lab evidence. |

### Part 5 (`Part 5/`)

| Path | Description |
|---|---|
| `DFP40443_MK05_Part5_PW1.pdf` | Practical Work 1 (continued): submission checklist (parts d–f) and CourtBook evidence. |
| `DFP40443_MK05_Part5_PW1.docx` | Editable Word version of the Part 5 document. |
| `courtbook/` | CourtBook system (PHP). Test accounts are in `courtbook/README.md`. |
| `courtbook.zip` | Submission zip — rename to `courtbook-<regno>.zip` with your registration number before submitting. |
| `screenshots/` | CourtBook screenshots for parts (d)–(f). |

`DFP40443_MK05_jawapan.zip` is a bundle of the `Part 1-4/` and `Part 5/` folders.

## Part 1-4 summary

- Database: `lab_loan` (MariaDB 10.4.32 / InnoDB)
- Tables: `categories`, `equipment`, `loans`, `loan_items`, `maintenance`
- Relationships: `categories` 1:M `equipment`; `loans` 1:M `loan_items`; `equipment` 1:M `loan_items`; `loans` M:N `equipment` through `loan_items`; `equipment` 1:M `maintenance`

See `Part 1-4/dfp40443_lab5/README.md` for import steps and the constraint-test results.
