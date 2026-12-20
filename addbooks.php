<?php
session_start(); // Start a session to track user authentication
include_once 'header.php'; // Include the header for navigation and styling

if(isset($_SESSION['isAdmin']) and $_SESSION['isAdmin']){ // Check if the user is an admin
    $config = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : []; ?>
    <script>const googleBooksApiKey = <?php echo json_encode($config['google_books_api_key'] ?? ''); ?>;</script>
    <script src="JS/addbooks.js"></script> <!-- JavaScript file for additional book functionality -->

    <section class="panel wide">
        <h1>Add a new book</h1>

        <form class="form two-columns" action="includes/addbooks.inc.php" method="post">
            <!-- Scanner container for barcode scanning (hidden by default) -->
            <div id="scanner-container" style="display: none;">
                <button type="button" id="stop-scanner" aria-label="Close the scanner">&#10006;</button>
            </div>

            <!-- ISBN Input and Scanner -->
            <div class="full-width">
                <label for="isbn">ISBN</label>
                <div class="input-row">
                    <input type="text" id="isbn" name="isbn" placeholder="Scan or type the ISBN" value="<?php echo old('isbn'); ?>">
                    <button type="button" id="scan-isbn" class="secondary">Scan</button>
                    <button type="button" class="secondary" onclick="fetchBookData()">Fetch book info</button> <!-- Fetch book details using an API -->
                </div>
                <p class="hint">Fetch book info fills in the details below from Google Books.</p>
            </div>

            <!-- Barcode Input and Scanner -->
            <div class="full-width">
                <label for="barcode">Barcode</label>
                <div class="input-row">
                    <input type="text" id="barcode" name="barcode" placeholder="Scan or type the barcode on the sticker" value="<?php echo old('barcode'); ?>">
                    <button type="button" id="scan-barcode" class="secondary">Scan</button>
                </div>
            </div>

            <!-- Book Information Inputs -->
            <label class="full-width">Title
                <input type="text" id="title" name="title" value="<?php echo old('title'); ?>">
            </label>
            <label>Author
                <input type="text" id="author" name="author" value="<?php echo old('author'); ?>">
            </label>
            <label>Genre
                <input type="text" id="genre" name="genre" value="<?php echo old('genre'); ?>">
            </label>
            <label class="full-width">Summary
                <textarea id="summary" name="summary" rows="5"><?php echo old('summary'); ?></textarea>
            </label>
            <label>Year published
                <input type="text" id="year" name="year" inputmode="numeric" value="<?php echo old('year'); ?>">
            </label>
            <label>Classmark
                <input type="text" id="classmark" name="classmark" value="<?php echo old('classmark'); ?>">
            </label>
            <label>Quantity
                <input type="text" id="quantity" name="quantity" inputmode="numeric" value="<?php echo old('quantity', '1'); ?>"> <!-- Default quantity is set to 1 -->
            </label>

            <button type="submit" name="submit" class="full-width">Add new book</button>
        </form>
    </section>

    <script src="JS/scanner.js"></script> <!-- Scanner functionality -->

<?php } else { ?>
    <p>You do not have rights to access this page</p> <!-- Restrict access for non-admin users -->
<?php }
include_once 'footer.php'; ?>
