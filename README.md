# PHP PDF Export using TCPDF

A simple PHP project that generates and downloads employee records as PDF files using the **TCPDF** library and MySQL database.

## 🚀 Features

- Connect PHP with MySQL database.
- Fetch employee records from the database.
- Generate PDF documents using TCPDF.
- Display employee details in a structured PDF table.
- Download employee records as a PDF file.

## 🛠️ Technologies Used

- PHP
- MySQL / MariaDB
- TCPDF
- Composer
- HTML

## 📁 Project Structure

```text
PHP-PDF-Export-TCPDF/
│
├── vendor/             # Composer dependencies (not included in GitHub)
├── composer.json
├── composer.lock
├── pdf.php
├── db.php
├── .gitignore
└── README.md
```

## ⚙️ Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/pawaryash994-prog/PHP-PDF-Export-TCPDF.git
```

### 2. Open the project folder

```bash
cd PHP-PDF-Export-TCPDF
```

### 3. Install dependencies

Make sure Composer is installed, then run:

```bash
composer install
```

This installs TCPDF and creates the `vendor` folder.

### 4. Configure the database

Create a MySQL database and configure your database connection in `db.php`.

Update the database host, username, password, and database name according to your local setup.

### 5. Run the project

Place the project inside your XAMPP `htdocs` folder.

Start Apache and MySQL from XAMPP.

Open your browser:

```text
http://localhost/PHP-PDF-Export-TCPDF/pdf.php
```

## 📄 PDF Output

The project generates a PDF containing employee information, including:

- Employee Name
- Job Title
- Salary

## 📚 Learning Outcomes

- PHP and MySQL database connectivity.
- Fetching records from MySQL using PHP.
- Working with Composer dependencies.
- Generating PDF documents using TCPDF.
- Exporting database records into PDF format.

## 👨‍💻 Author

**Yash Pawar**

GitHub: [pawaryash994-prog](https://github.com/pawaryash994-prog)

---

⭐ If you find this project useful, consider giving it a star!
