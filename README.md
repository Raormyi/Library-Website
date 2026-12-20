# School Library Website

A library management system I built for my school library as my Computer Science A-level coursework. Students can search the catalogue, rate books and get personal recommendations. Librarians (aka admins) can add, lend and return books by scanning barcodes with a camera.
You can see more information on how it was built in "Computer Science Coursework report.docx" where I meticulously describe every line of my code, and quickly cover the theoretical basis behind the SVD matrix factorisation which I used for my recommender system. 

A couple of words from the author. When I was first writing this coursework in 2024 I barely used any AI, and now when I opened my website I wanted to cut my eyes out. So, I used AI so make it look slightly better (it still looks bad). Also, I generated the following description of the structure of the project so that you do not need to go through all the project files (there are A LOT of them), and an instruction on how to run it. Thanks for reading this, please enjoy.


## Features

**Everyone**
- Search the catalogue by title, author, genre or ISBN, and sort the results

**Students (logged in)**
- Rate books from 1 to 10
- See their borrowing history
- Get book recommendations based on their ratings

**Librarians (admins)**
- Scan ISBNs and barcodes with a webcam or phone camera
- Fill in a book's details automatically from the Google Books API
- Add and edit books, lend them out, and take returns by barcode, by ISBN or from the borrowing history

## How it is built

| Part | Technology |
| --- | --- |
| Website | PHP (object-oriented, PDO), JavaScript, Bootstrap |
| Database | MySQL |
| Barcode scanner | QuaggaJS |
| Recommendations | Python, Flask, Polars, scikit-surprise (SVD matrix factorisation) |

The recommender is a separate Python service. It trains an SVD model on a public book-ratings dataset together with the ratings made on the website, and the profile page asks it for recommendations over HTTP.

## Running it locally

You need PHP 8, MySQL and Python 3. I used [MAMP](https://www.mamp.info/), and the project uses its default database settings (`root` / `root` on port `8889`).

1. **Get the code** and put the folder in your web server's root (`htdocs` in MAMP).

2. **Create the database** by importing `database/schema.sql` in phpMyAdmin.

3. **Install the Python packages and load the books:**
   ```
   pip install -r requirements.txt
   python3 database/import_books.py
   ```

4. **Start the recommender** and leave it running. The rest of the site works without it.
   ```
   python3 recommender/get-recommendations.py
   ```
   The model is trained when the service starts, so restart it to include new ratings.

5. **Open the website** and sign up. To make your account a librarian, run this in phpMyAdmin, then log in again:
   ```sql
   UPDATE users SET is_admin = 1 WHERE user_email = 'you@example.com';
   ```

### Optional: Google Books API key

Copy `config.example.php` to `config.php` and add your key. Git ignores `config.php`, so the key stays private. `Update Existing Books/update-books.py`, which fills in missing book details, reads the key from the `GOOGLE_BOOKS_API_KEY` environment variable.

### Different database settings

The connection details are in `classes/dbh.classes.php`, `recommender/connector.py`, `database/import_books.py` and `Update Existing Books/update-books.py`.

## Project structure

```
*.php                    Pages
includes/                Form handlers
classes/                 Database and application logic
JS/, CSS/                Front end
recommender/             Recommendation service
database/                Database structure and book import
Update Existing Books/   Fills in missing book details from Google Books
Dataset/                 Library catalogue and book ratings
Structure diagrams/      Website map and database diagram
```

The analysis, design, testing and evaluation are in the [coursework report](Computer%20Science%20Coursework%20Report.docx).
