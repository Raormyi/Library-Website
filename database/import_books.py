"""Fills an empty LibraryDatabase with the books from Dataset/LibraryBookData.csv."""
import csv
from pathlib import Path

import mysql.connector

CSV_FILE = Path(__file__).resolve().parent.parent / "Dataset" / "LibraryBookData.csv"

books = {}     # isbn -> book details
barcodes = {}  # barcode -> isbn

with open(CSV_FILE, encoding="utf-8", errors="replace", newline="") as file:
    for row in csv.DictReader(file):
        row = {key: (value or "").strip() or None for key, value in row.items()}
        if not row["ISBN"] or not row["barcode"]:
            continue
        books.setdefault(row["ISBN"], row)
        barcodes.setdefault(row["barcode"], row["ISBN"])

# Every barcode is one physical copy
copies = {}
for isbn in barcodes.values():
    copies[isbn] = copies.get(isbn, 0) + 1

conn = mysql.connector.connect(
    user='root',
    password='root',
    host='localhost',
    port=8889,
    database='LibraryDatabase')
cursor = conn.cursor()

# INSERT IGNORE skips books that are already in the database, so the script is safe to run again
cursor.executemany(
    "INSERT IGNORE INTO books (isbn, title, author, year, summary, classmark, publisher, location, available_copies) "
    "VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
    [(isbn, b["title"], b["author"], b["year"], b["summary"], b["classmark"], b["publisher"], b["location"],
      copies.get(isbn, 0)) for isbn, b in books.items()])
cursor.executemany("INSERT IGNORE INTO barcodes (barcode, isbn) VALUES (%s, %s)", list(barcodes.items()))
conn.commit()

cursor.execute("SELECT (SELECT COUNT(*) FROM books), (SELECT COUNT(*) FROM barcodes)")
print("The database now has %d books and %d copies." % cursor.fetchone())
conn.close()
