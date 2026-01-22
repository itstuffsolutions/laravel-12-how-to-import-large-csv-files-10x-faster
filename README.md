# 🚀 Laravel 12 – Import Large CSV Files 10× Faster

**SEO Keywords:** Laravel 12 CSV import, fast CSV import Laravel, import large CSV Laravel, LOAD DATA INFILE Laravel

A lightweight example showing how to **import large CSV files 10× faster in Laravel 12** using MySQL’s native `LOAD DATA INFILE`, avoiding slow PHP loops and excessive memory usage.

📘 Tutorial: https://itstuffsolutiotions.io/laravel-12-how-to-import-large-csv-files-10x-faster/

---

## ✨ Features

- ⚡ Ultra-fast CSV import (millions of rows)
- 🧠 Low memory usage
- 🗄 Uses MySQL native bulk import
- 🔧 Simple Laravel controller setup

---

## ⚙️ Requirements

- PHP 8.1+
- Laravel 12
- MySQL / MariaDB
- `local_infile` enabled

---

## 🔧 Database Configuration

Enable `LOAD DATA INFILE` in `config/database.php`:

```php
'options' => [
    PDO::MYSQL_ATTR_LOCAL_INFILE => true,
],
