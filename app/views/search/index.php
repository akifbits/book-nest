<?php
ob_start();
?>

<div class="search-section">
    <h1>Find Your Next Great Read</h1>
    <p>Search through millions of books using the Google Books API</p>
    
    <form method="POST" class="search-form">
        <input type="text" name="search" class="search-input" 
               placeholder="Search by title, author, or keyword..." 
               value="<?php echo htmlspecialchars($data['searchTerm']); ?>" required>
        <button type="submit" class="btn">Search Books</button>
    </form>
</div>

<?php if (!empty($data['searchTerm'])): ?>
    <h2>Search Results for "<?php echo htmlspecialchars($data['searchTerm']); ?>"</h2>
    
    <?php if (empty($data['books'])): ?>
        <p>No books found. Try a different search term.</p>
    <?php else: ?>
        <div class="books-grid">
            <?php foreach ($data['books'] as $book): ?>
                <?php
                $bookId = $book['id'];
                $volumeInfo = $book['volumeInfo'];
                $title = $volumeInfo['title'] ?? 'Unknown Title';
                $authors = isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Unknown Author';
                $description = $volumeInfo['description'] ?? 'No description available';
                $thumbnail = $volumeInfo['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/128x192?text=No+Image';
                ?>
                
                <div class="book-card">
                    <img src="<?php echo $thumbnail; ?>" alt="<?php echo htmlspecialchars($title); ?>" class="book-thumbnail">
                    <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                    <p class="book-authors">by <?php echo htmlspecialchars($authors); ?></p>
                    <p class="book-description"><?php echo htmlspecialchars(substr($description, 0, 150)) . '...'; ?></p>
                    
                    <div style="display: flex; gap: 10px; margin-top: 1rem;">
                        <a href="<?php echo BASE_URL; ?>?page=book&id=<?php echo $bookId; ?>" class="btn">View Details</a>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>?page=favorites" style="display: inline;">
                                <input type="hidden" name="book_id" value="<?php echo $bookId; ?>">
                                <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
                                <input type="hidden" name="authors" value="<?php echo htmlspecialchars($authors); ?>">
                                <input type="hidden" name="thumbnail" value="<?php echo $thumbnail; ?>">
                                <button type="submit" name="add_favorite" class="btn btn-secondary">Add to Favorites</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = 'Search Books - BookNest';
include '../app/views/layout.php';
?>
