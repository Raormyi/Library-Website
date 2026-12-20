<?php
session_start(); // Start a new session or resume the existing session

include_once 'header.php'; // Include the header file for consistent navigation and styling
require_once 'classes/catalogue.classes.php'; // Include the Catalogue class for managing book data

// Retrieve search, sort, and order parameters from the URL, if available
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'title';
$order = isset($_GET['order']) ? $_GET['order'] : '';

// Determine the current offset for pagination (a new search always starts from the first page)
if (isset($_GET['offset'])) {
    $offset = max(0, (int)$_GET['offset']);
} elseif (isset($_GET['search'])) {
    $offset = 0;
} else {
    $offset = isset($_SESSION['catalogue_offset']) ? (int)$_SESSION['catalogue_offset'] : 0;
}

// Instantiate the Catalogue class and retrieve books based on search, sort, order, and offset
$catalogue = new Catalogue();
$result = $catalogue->getBooks($search, $sort, $order, $offset);
$books = $result['books']; // Array of books to display
$has_more = $result['has_more']; // Flag indicating if there are more books to load
$page = $offset / 10 + 1; // Calculate the current page number

// Store the current offset in the session for persistence
$_SESSION['catalogue_offset'] = $offset;
?>

<h1>Library catalogue</h1>

<!-- Search and Sort Form -->
<form class="search-form" action="catalogue.php" method="get">
    <input type="text" name="search" aria-label="Search the catalogue" placeholder="Search by title, author, or genre" value="<?php echo htmlspecialchars($search); ?>">
    <label>Sort by
        <select name="sort">
            <option value="title" <?php if ($sort == 'title') echo 'selected'; ?>>Title</option>
            <option value="author" <?php if ($sort == 'author') echo 'selected'; ?>>Author</option>
            <option value="average_rating" <?php if ($sort == 'average_rating') echo 'selected'; ?>>Average rating</option>
            <option value="year" <?php if ($sort == 'year') echo 'selected'; ?>>Year</option>
        </select>
    </label>
    <select name="order" aria-label="Sort order">
        <option value="asc" <?php if ($order == 'asc') echo 'selected'; ?>>Ascending</option>
        <option value="desc" <?php if ($order == 'desc') echo 'selected'; ?>>Descending</option>
    </select>
    <button type="submit">Search</button>
</form>

<?php if ($search !== ''): ?>
    <p class="search-summary"><?php echo $books ? 'Results' : 'No books found'; ?> for “<?php echo htmlspecialchars($search); ?>”. <a href="catalogue.php?search=">Show all books</a></p>
<?php endif; ?>

<!-- Display Books -->
<ul class="books">
    <?php foreach ($books as $index => $book):
        $copies = $book['available_copies']; ?>
        <li>
            <!-- Button to trigger modal for book details -->
            <button type="button" class="book-title" data-bs-toggle="modal" data-bs-target="#modal-<?php echo $index; ?>">
                <?php echo htmlspecialchars($book['title'] ?? 'Untitled'); ?>
            </button>
            <p><?php echo htmlspecialchars($book['author'] ?? 'Unknown author'); ?></p>
            <p><?php echo $book['average_rating'] > 0 ? 'Rated ' . round($book['average_rating'], 1) . ' / 10' : 'Not rated yet'; ?></p>
            <p class="book-footer">
                <?php if ($copies !== null): ?>
                    <span class="<?php echo $copies > 0 ? 'available' : 'unavailable'; ?>"><?php echo $copies > 0 ? $copies . ' available' : 'None available'; ?></span>
                <?php endif; ?>
                <?php if ($book['classmark'] ?? ''): ?>
                    <span class="classmark" title="Classmark: where to find the book on the shelves"><?php echo htmlspecialchars($book['classmark']); ?></span>
                <?php endif; ?>
            </p>

            <!-- Modal for displaying detailed book information -->
            <div class="modal fade" id="modal-<?php echo $index; ?>" tabindex="-1" aria-labelledby="modalLabel-<?php echo $index; ?>" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title" id="modalLabel-<?php echo $index; ?>"><?php echo htmlspecialchars($book['title'] ?? 'Untitled'); ?></h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <dl class="book-details">
                                <dt>Author</dt><dd><?php echo htmlspecialchars($book['author'] ?? 'Not found'); ?></dd>
                                <dt>Genre</dt><dd><?php echo htmlspecialchars($book['genre'] ?? 'Not found'); ?></dd>
                                <dt>Year</dt><dd><?php echo htmlspecialchars($book['year'] ?? 'Not found'); ?></dd>
                                <dt>Classmark</dt><dd><?php echo htmlspecialchars($book['classmark'] ?? 'Not found'); ?></dd>
                                <dt>Available copies</dt><dd><?php echo htmlspecialchars($copies ?? 'Not found'); ?></dd>
                            </dl>

                            <!-- Book summary with 'Show more'/'Show less' functionality -->
                            <h3>Summary</h3>
                            <?php if (($book['summary'] ?? '') === ''): ?>
                                <p>There is no summary for this book.</p>
                            <?php else: ?>
                                <p id="summary-short-<?php echo $index; ?>">
                                    <?php echo htmlspecialchars(mb_substr($book['summary'], 0, 300)); ?>
                                    <?php if (mb_strlen($book['summary']) > 300): ?>
                                        ... <a href="javascript:void(0)" onclick="showMore(<?php echo $index; ?>)">Show more</a>
                                    <?php endif; ?>
                                </p>
                                <p id="summary-full-<?php echo $index; ?>" style="display:none;">
                                    <?php echo htmlspecialchars($book['summary']); ?>
                                    <a href="javascript:void(0)" onclick="showLess(<?php echo $index; ?>)">Show less</a>
                                </p>
                            <?php endif; ?>

                            <!-- Rating form, visible only to logged-in users -->
                            <?php if(isset($_SESSION['userID'])): ?>
                                <form class="rating-form" action="includes/ratebooks.php" method="POST">
                                    <input type="hidden" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>">
                                    <label>Your rating
                                        <select name="rating" required>
                                            <option value="">Choose</option>
                                            <?php for ($rating = 10; $rating >= 1; $rating--): ?>
                                                <option value="<?php echo $rating; ?>"><?php echo $rating; ?> / 10</option>
                                            <?php endfor; ?>
                                        </select>
                                    </label>
                                    <button type="submit">Rate book</button>
                                </form>
                            <?php else: ?>
                                <p class="rating-form"><a href="login.php">Log in</a> to rate this book.</p>
                            <?php endif; ?>

                            <?php if(isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']): ?>
                                <!-- Edit Form (hidden by default) -->
                                <form id="edit-form-<?php echo $index; ?>" class="edit-form" action="includes/editbook.inc.php" method="POST" style="display: none;">
                                    <h3>Edit book</h3>
                                    <div class="form two-columns">
                                        <input type="hidden" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>">
                                        <label class="full-width">Title <input type="text" name="title" value="<?php echo htmlspecialchars($book['title'] ?? ''); ?>"></label>
                                        <label>Author <input type="text" name="author" value="<?php echo htmlspecialchars($book['author'] ?? ''); ?>"></label>
                                        <label>Genre <input type="text" name="genre" value="<?php echo htmlspecialchars($book['genre'] ?? ''); ?>"></label>
                                        <label class="full-width">Summary <textarea name="summary" rows="5"><?php echo htmlspecialchars($book['summary'] ?? ''); ?></textarea></label>
                                        <label>Year <input type="number" name="year" value="<?php echo htmlspecialchars($book['year'] ?? ''); ?>"></label>
                                        <label>Classmark <input type="text" name="classmark" value="<?php echo htmlspecialchars($book['classmark'] ?? ''); ?>"></label>
                                        <label>Available copies <input type="number" name="available_copies" min="0" value="<?php echo htmlspecialchars($copies ?? ''); ?>"></label>
                                        <button type="submit" class="full-width">Save changes</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="modal-footer">
                            <?php if(isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']): ?>
                                <button type="button" class="edit-button" onclick="showEditForm(<?php echo $index; ?>)">Edit</button>
                            <?php endif; ?>
                            <button type="button" class="secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </li>
    <?php endforeach; ?>
</ul>

<!-- Pagination Controls -->
<div class="load-more-container">
    <?php if ($offset): ?>
        <button type="button" class="secondary" onclick="loadPreviousBooks()">Previous page</button>
    <?php endif; ?>
    <span>Page <?php echo $page; ?></span>
    <?php if ($has_more): ?>
        <button type="button" onclick="loadMoreBooks()">Next page</button>
    <?php endif; ?>
</div>

<!-- JavaScript for pagination -->

<script>
    function loadMoreBooks() {
        const currentOffset = parseInt('<?php echo $offset; ?>');
        const newOffset = currentOffset + <?php echo Catalogue::ITEMS_PER_PAGE; ?>;

        const params = new URLSearchParams(window.location.search);
        params.set('offset', newOffset);

        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }
    function loadPreviousBooks() {
        const currentOffset = parseInt('<?php echo $offset; ?>');
        const newOffset = currentOffset - <?php echo Catalogue::ITEMS_PER_PAGE; ?>;

        const params = new URLSearchParams(window.location.search);
        params.set('offset', newOffset);

        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }
</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="JS/show-more-less.js"></script>

<?php include_once 'footer.php'?>
