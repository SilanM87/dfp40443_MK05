# DFP40443 MK05 — MySQL Database Design & Practical Work 1

## Contents

| Path | Description |
|---|---|
| `DFP40443_MK05_Part1-4_jawapan.pdf` | Answer document: theory, reference code, formative exercises, lab checklist and evidence. |
| `DFP40443_MK05_Part1-4_jawapan.docx` | Editable Word version of the answer document. |
| `dfp40443_lab5/` | Database scripts, `lab_loan.sql` backup, ERD (`ERD.pdf`) and lab README. |
| `screenshots/` | phpMyAdmin screenshots for the lab evidence. |
| `DFP40443_MK05_jawapan.zip` | Submission bundle containing the files above. |

## Lab summary

- Database: `lab_loan` (MariaDB 10.4.32 / InnoDB)
- Tables: `categories`, `equipment`, `loans`, `loan_items`, `maintenance`
- Relationships: `categories` 1:M `equipment`; `loans` 1:M `loan_items`; `equipment` 1:M `loan_items`; `loans` M:N `equipment` through `loan_items`; `equipment` 1:M `maintenance`

See `dfp40443_lab5/README.md` for import steps and the constraint-test results.
