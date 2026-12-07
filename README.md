
# TP10DPBO2526C1 – Libris (Library Management System)

Tugas Praktikum 10 DPBO 2026

Janji Saya Bozorov Huseyn (NIM: 2521812) mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahannya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

A simple web application built with **PHP Native** using the **MVVM (Model-View-ViewModel)** architecture. The Views are **pure HTML templates** (no `<?php ?>` tags) that use `{{placeholders}}`, which the ViewModel fills in through data binding.

This project is my submission for **Practicum Module 11 – MVVM** (Desain dan Pemrograman Berbasis Objek, Computer Science FPMIPA UPI).

---

## 1. Project Overview

**Libris** is a library management system. It lets a librarian manage books, authors, categories, members and book loans. Every table supports full **CRUD** (Create, Read, Update, Delete).

**Theme:** Library Management (different from the module example, "Rental Kendaraan").

### Features
- Full CRUD on 5 tables
- Dropdowns for foreign keys (for example choosing an author when adding a book)
- `JOIN` queries, so lists show names instead of raw IDs
- Protection against deleting data that is still referenced (foreign key constraint with a friendly error message)
- Success and error messages after every action
- Input sanitization (`htmlspecialchars`) against XSS
- SQL injection protection (PDO prepared statements)
- Responsive dark UI with custom CSS

---

## 2. Database Design

Database name: `library_db`

| Table | Columns | Notes |
|---|---|---|
| `categories` | `id` (PK), `name` | Book genres |
| `authors` | `id` (PK), `name`, `country` | Book authors |
| `members` | `id` (PK), `name`, `email` | Library members |
| `books` | `id` (PK), `title`, `author_id` (FK), `category_id` (FK), `published_year` | Books |
| `loans` | `id` (PK), `book_id` (FK), `member_id` (FK), `loan_date`, `days` | Borrowing records |

### Relations (Primary Key - Foreign Key)

```
authors.id    ──< books.author_id
categories.id ──< books.category_id
books.id      ──< loans.book_id
members.id    ──< loans.member_id
```

All foreign keys use `ON DELETE RESTRICT`, so a record that is still used by another table cannot be deleted by accident.

---

## 3. Project Structure

```
TP10DPBO2526C…/
├── project/
│   ├── config/
│   │   └── database.php          # PDO connection
│   ├── database/
│   │   └── library.sql           # table structure + sample data
│   ├── Models/
│   │   ├── BaseModel.php         # generic CRUD (shared by all models)
│   │   ├── CategoryModel.php
│   │   ├── AuthorModel.php
│   │   ├── MemberModel.php
│   │   ├── BookModel.php         # JOIN authors + categories
│   │   └── LoanModel.php         # JOIN books + members
│   ├── ViewModels/
│   │   ├── ViewModel.php         # template loading, sanitizing, binding
│   │   ├── CrudViewModel.php     # generic list / form / save logic
│   │   ├── CategoryViewModel.php
│   │   ├── AuthorViewModel.php
│   │   ├── MemberViewModel.php
│   │   ├── BookViewModel.php     # builds Author & Category dropdowns
│   │   ├── LoanViewModel.php     # builds Book & Member dropdowns
│   │   └── LayoutViewModel.php   # wraps pages in layout + flash messages
│   ├── Views/                    # PURE HTML, no PHP tags
│   │   ├── layout.html
│   │   ├── categories_list.html / categories_form.html
│   │   ├── authors_list.html    / authors_form.html
│   │   ├── members_list.html    / members_form.html
│   │   ├── books_list.html      / books_form.html
│   │   └── loans_list.html      / loans_form.html
│   ├── assets/
│   │   └── style.css
│   └── index.php                 # entry point + router
├── dokumentasi/                  # screen recording
└── README.md
```

---

## 4. What I Built (Layer by Layer)

### 4.1 Model layer – `Models/`
The Model is the only layer that talks to the database. It contains **SQL only**, with no HTML and no formatting.

- **`BaseModel.php`** is an abstract class that implements the generic CRUD operations once: `all()`, `find($id)`, `create()`, `update()` and `delete()`. Each child model only declares its **table name** and its **writable fields**.
- **`CategoryModel`, `AuthorModel`, `MemberModel`** are very small. They just extend `BaseModel` and set `$table` and `$fields`.
- **`BookModel`** overrides `all()` with a `JOIN` on `authors` and `categories`, so the list can show `author_name` and `category_name`.
- **`LoanModel`** overrides `all()` with a `JOIN` on `books` and `members`, so the list can show `book_title` and `member_name`.

All queries use **PDO prepared statements** (`:id`, `:name`, …) to prevent SQL injection.

### 4.2 ViewModel layer – `ViewModels/`
The ViewModel sits between the Model and the View. It gets data from the Model, sanitizes it, and **binds it into the HTML template**.

- **`ViewModel.php`** is the base class with three helpers:
  - `template($name)` loads a `.html` file with `file_get_contents()`.
  - `e($value)` sanitizes a value with `htmlspecialchars()`. It also encodes `{` and `}`, so a user can never type a fake `{{placeholder}}` into the page.
  - `bind($tpl, $vars, $raw)` replaces the placeholders with `str_replace()`.
- **`CrudViewModel.php`** holds the shared logic for every entity:
  - `index()` loads the list template, repeats the row block for every record, and binds the count.
  - `form($id)` builds the form for Create (no id) or Edit (with id). When editing, it loads the existing record so the fields are pre-filled.
  - `store()`, `update()` and `destroy()` validate the input (trim, required) and call the Model.
- **`BookViewModel`** and **`LoanViewModel`** add the `<option>` lists for the foreign-key dropdowns (authors, categories, books, members), and mark the current value as `selected` when editing.
- **`LayoutViewModel`** puts the page content into `layout.html`, highlights the active menu item, and shows the success or error flash message.

### 4.3 View layer – `Views/`
All views are **pure HTML**. There is no PHP code in them. Instead they use two kinds of placeholders:

| Syntax | Meaning |
|---|---|
| `{{name}}` | A value that the ViewModel **escapes** before inserting |
| `{{{rows}}}` | HTML that the ViewModel **already built and sanitized** (table rows, `<option>` lists, content) |

Repeating table rows are written once in the list template, between two comment markers:

```html
<!-- ROW_START -->
<tr>
  <td>{{id}}</td><td>{{title}}</td> ...
</tr>
<!-- ROW_END -->
```

The ViewModel cuts this block out, repeats it once per record, and puts the result back into the page.

### 4.4 Router – `index.php`
`index.php` is the single entry point. It:
1. Loads the config, Models and ViewModels.
2. Creates the PDO connection and all Model objects.
3. Reads `entity` and `action` from the URL and picks the matching ViewModel.
4. Handles `POST` actions (store, update, delete) and then **redirects** back to the list. This is the Post/Redirect/Get pattern, so refreshing the page never re-submits a form.
5. Handles `GET` actions (list, create form, edit form) and renders the page.
6. Catches errors, such as a foreign key violation, and turns them into a friendly message.

---

## 5. Code Flow

### 5.1 General MVVM flow

```
 Browser (user clicks / submits)
        │
        ▼
 index.php  (router: reads ?entity=...&action=...)
        │
        ▼
 ViewModel  ──asks for data──▶  Model  ──SQL (PDO)──▶  MySQL
        │                         │
        │◀──────── rows ──────────┘
        │
        │  1. file_get_contents("Views/xxx.html")
        │  2. htmlspecialchars() on every value
        │  3. str_replace("{{placeholder}}", value)
        ▼
 Final HTML page ──▶ Browser
```

### 5.2 Example: opening the Books list
`index.php?entity=books`

1. `index.php` sees `entity=books` and `action=index` (the default).
2. It creates `BookViewModel` (with `BookModel`, `AuthorModel` and `CategoryModel`).
3. `BookViewModel::index()` loads `Views/books_list.html`.
4. It calls `BookModel::all()`, which runs a `SELECT … JOIN authors … JOIN categories …`.
5. For each row it fills the `<!-- ROW_START -->` block with the sanitized values.
6. `LayoutViewModel` wraps the result in `layout.html`, and the page is sent to the browser.

### 5.3 Example: adding a book

```
GET  index.php?entity=books&action=create
      → BookViewModel::form()  → books_form.html with empty fields
        + dropdowns filled by AuthorModel::all() and CategoryModel::all()

User fills in the form and clicks Save

POST index.php?entity=books&action=store
      → BookViewModel::store($_POST)
          → trim + required validation
          → BookModel::create()  → INSERT INTO books ... (prepared statement)
      → redirect to index.php?entity=books&success=Record created.
      → list page shows a green "Record created." message
```

### 5.4 Example: deleting an author that still has books

```
POST index.php?entity=authors&action=delete&id=1
      → AuthorModel::delete() → MySQL refuses (foreign key RESTRICT)
      → PDOException (code 23000) is caught in index.php
      → redirect with a red "Action blocked: this record is still referenced…" message
```

---

## 6. How Data Binding Works

The binding is done in `ViewModel::bind()` and follows the module requirements:

1. **Load** – `file_get_contents()` reads the pure `.html` template.
2. **Sanitize** – `htmlspecialchars()` escapes every value (protection against XSS).
3. **Bind** – `str_replace()` swaps each `{{placeholder}}` for its value.

```php
// ViewModels/ViewModel.php (simplified)
$tpl  = file_get_contents('Views/books_list.html');
$safe = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$html = str_replace('{{title}}', $safe, $tpl);
```

Because the View never contains PHP logic and the ViewModel does all the work, the UI can be redesigned without touching the Model or the ViewModel. This is the main benefit of MVVM.

---

## 7. Security

| Threat | Protection |
|---|---|
| SQL Injection | PDO **prepared statements** in every query |
| XSS | `htmlspecialchars()` on every value before binding |
| Placeholder injection | `{` and `}` are encoded, so user input cannot create new `{{...}}` |
| Accidental data loss | Delete is a `POST` request with a confirm dialog, and foreign keys use `ON DELETE RESTRICT` |
| Form re-submission | Post/Redirect/Get after every write action |

---

## 8. Requirements Checklist

| Requirement | Status |
|---|---|
| Free theme (not Rental Kendaraan) | ✅ Library Management |
| Minimum 4 tables | ✅ 5 tables |
| Minimum 2 columns per table | ✅ |
| Minimum 2 relations (PK-FK) | ✅ 4 relations |
| CRUD for all tables | ✅ |
| MVVM structure (config, Models, ViewModels, Views, index.php) | ✅ |
| Pure HTML views with `{{...}}` | ✅ no `<?php ?>` in `Views/` |
| `file_get_contents()` + `str_replace()` + `htmlspecialchars()` | ✅ |

---

## 9. How to Run

**Requirements:** PHP 8.1 or newer, MySQL/MariaDB, XAMPP (or any PHP server).

1. Copy the `project/` folder into `XAMPP/htdocs/`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin and **import** `project/database/library.sql`. This creates the `library_db` database with sample data.
4. If your MySQL has a different username or password, edit `project/config/database.php`.
5. Open **http://localhost/project/** in your browser.

*Alternative without XAMPP's Apache:*
```bash
cd project
php -S localhost:8000
```
then open http://localhost:8000.

---

## 10. Pages

| Page | URL |
|---|---|
| Books | `index.php?entity=books` |
| Authors | `index.php?entity=authors` |
| Categories | `index.php?entity=categories` |
| Members | `index.php?entity=members` |
| Loans | `index.php?entity=loans` |

URL pattern: `index.php?entity=<name>&action=<index|create|edit|store|update|delete>&id=<id>`

---

## 11. Documentation

The screen recording that demonstrates all features (list, add, edit, delete on every table, plus the foreign key protection) is in the link below.

https://drive.google.com/file/d/1SdaEmOTC5voK5YX3LBdrQFOobE9admpi/view?usp=drive_link

---
