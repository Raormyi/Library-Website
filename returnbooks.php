<?php
session_start(); // Start the session to manage user login status

//includes
require_once 'classes/returnbooks.classes.php'; // Include the ReturnBooks class
require_once 'includes/message.inc.php';

ob_start(); // Collect the messages, so that header.php can show them

$return = new ReturnBooks(); // Create an instance of ReturnBooks
$isAdmin = isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']; // Only admins can return books

// Handle ISBN input and find borrowers
if ($isAdmin && isset($_POST['isbn']) && !isset($_POST['submit'])) {
    $isbn = $_POST['isbn'];
    $borrowers = $return->getBorrowers($isbn);
}

// Handle the return book form submission by ISBN and borrower ID
if ($isAdmin && isset($_POST['submit'])) {
    $borrower_email = $_POST['borrower_email'];
    $isbn = $_POST['isbn'];
    $return->returnBookByISBN($isbn, $borrower_email);
}

// Handle the return book form submission by barcode
if ($isAdmin && isset($_POST['barcode'])) {
    $barcode = $_POST['barcode'];
    $return->returnBookByBarcode($barcode);
}

saveMessage(ob_get_clean());

//includes end

include_once 'header.php'; // Include the header for navigation
require_once 'classes/borrowinghistory.classes.php';

$object = new BorrowingHistory();
$history = $object->getBorrowingHistory();
// Ensure only admin can access this page
if ($isAdmin) { ?>
    <h1>Return a book</h1>

    <!-- Barcode scanner container (hidden by default) -->
    <div id="scanner-container" style="display: none;">
        <button type="button" id="stop-scanner" aria-label="Close the scanner">&#10006;</button>
    </div>

    <div class="panels">
        <section class="panel">
            <h2>Using the barcode</h2>
            <!-- Form to input barcode and return book -->
            <form class="form" action="" method="post">
                <div>
                    <label for="barcode">Barcode</label>
                    <div class="input-row">
                        <input type="text" id="barcode" name="barcode" placeholder="Scan or type the barcode" required>
                        <button type="button" id="scan-barcode" class="secondary">Scan</button>
                    </div>
                </div>
                <button type="submit">Return book</button>
            </form>
        </section>

        <section class="panel">
            <h2>Using the ISBN</h2>
            <p class="hint">Use this if the barcode sticker is missing.</p>
            <!-- Form to input ISBN and find borrowers -->
            <form class="form" action="" method="post">
                <div>
                    <label for="isbn">ISBN</label>
                    <div class="input-row">
                        <input type="text" id="isbn" name="isbn" placeholder="Scan or type the ISBN" value="<?php echo htmlspecialchars($isbn ?? ''); ?>" required>
                        <button type="button" id="scan-isbn" class="secondary">Scan</button>
                    </div>
                </div>
                <button type="submit"<?php if (!empty($borrowers)) echo ' class="secondary"'; ?>>Find borrowers</button>
            </form>

            <?php if (!empty($borrowers)) { ?>
                <!-- If borrowers are found, allow admin to select one and return the book -->
                <form class="form next-step" action="" method="post">
                    <input type="hidden" name="isbn" value="<?php echo htmlspecialchars($isbn); ?>">
                    <label>Who is returning it?
                        <select name="borrower_email" required>
                            <?php foreach ($borrowers as $borrower) { ?>
                                <option value="<?php echo htmlspecialchars($borrower['borrower_email']); ?>"><?php echo htmlspecialchars($borrower['borrower_email']); ?></option>
                            <?php } ?>
                        </select>
                    </label>
                    <button type="submit" name="submit">Return book</button>
                </form>
            <?php } elseif (isset($borrowers)) { ?>
                <p class="next-step">Nobody has a book with this ISBN on loan.</p>
            <?php } ?>
        </section>
    </div>

    <!-- Include the JavaScript for scanner functionality -->
    <script src="JS/scanner.js"></script>

    <section class="borrow-history">
        <h2>School's borrowing history</h2>

        <?php if (count($history) > 0) { ?> <!-- Check if there is any borrowing history -->
            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Borrower</th>
                        <th>Borrower's email</th>
                        <th>Borrowed</th>
                        <th>Returned</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($history as $record) { // Loop through the borrow history records ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['title']); ?></td>
                            <td><?php echo htmlspecialchars($record['user_name'] ?? 'User not registered')?></td>
                            <td><?php echo htmlspecialchars($record['borrower_email']); ?></td>
                            <td class="date"><?php echo date('j M Y', strtotime($record['borrow_date'])); ?></td>
                            <td class="date">
                                <?php if ($record['return_date']) {
                                    echo date('j M Y', strtotime($record['return_date']));
                                } else { ?>
                                    <button type="button" class="small" onclick="returnBook('<?= htmlspecialchars($record['barcode']); ?>')">Return book</button>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <p>No books have been borrowed yet.</p> <!-- Display message if no borrow history exists -->
        <?php } ?>
    </section>

    <script src="JS/returnbooks.js"></script>

<?php } else { ?>
    <p>You do not have rights to access this page</p> <!-- Restrict access for non-admin users -->
<?php
} // End of admin check
include_once 'footer.php'; // Include the footer
?>
