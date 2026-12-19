<?php
// Include the database connection class
require_once '../classes/dbh.classes.php';

// Define the Book class that extends the database connection class
class Book extends Dbh{

    // Method to add a book to the database
    public function addBook($isbn, $barcode, $title, $author, $genre, $year, $summary, $classmark, $quantity)
    {
        $dbh = $this->connect();

        // Check if the book with the given ISBN already exists
        $stmt = $dbh->prepare("SELECT available_copies FROM books WHERE isbn = ?");
        $stmt->execute([$isbn]);

        try {
            // Save everything or nothing, so a rejected barcode does not change the stock
            $dbh->beginTransaction();

            if ($stmt->rowCount() > 0) { // If the book already exists
                $currentCopies = $stmt->fetchColumn(); // Get the current number of available copies
                $newCopies = $currentCopies + $quantity; // Update the quantity

                // Update the available copies in the database
                $updateStmt = $dbh->prepare("UPDATE books SET available_copies = ? WHERE isbn = ?");
                $updateStmt->execute([$newCopies, $isbn]);

                $message = "Updated available copies of book with ISBN $isbn to $newCopies.";
            } else { // If the book does not exist, insert a new entry
                $insertStmt = $dbh->prepare("INSERT INTO books (isbn, title, author, genre, year, summary, classmark, available_copies) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $insertStmt->execute([$isbn, $title, $author, $genre, $year, $summary, $classmark, $quantity]);

                $message = "Added new book with ISBN $isbn.";
            }

            // Store the barcode associated with the ISBN in the barcodes table
            $uploadStmt = $dbh->prepare("INSERT INTO barcodes (isbn, barcode) VALUES (?, ?)");
            $uploadStmt->execute([$isbn, $barcode]);

            // Log the book addition with a timestamp in the book_uploads table
            $uploadStmt = $dbh->prepare("INSERT INTO book_uploads (barcode, upload_time) VALUES (?, NOW())");
            $uploadStmt->execute([$barcode]);

            $dbh->commit();
            echo $message;
        } catch (PDOException $e) {
            $dbh->rollBack();

            // Handle SQL integrity constraint violations (e.g., duplicate barcodes)
            if ($e->getCode() == 23000) { // SQLSTATE[23000]: Integrity constraint violation
                throw new Exception('A book with this barcode is already added.');
            } else {
                throw new Exception('An error occurred: ' . $e->getMessage());
            }
        }
    }
}


