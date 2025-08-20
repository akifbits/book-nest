<?php
ob_start();
?>

<h1>My Favorite Books</h1>

<?php if (empty($data['favorites'])): ?>
    <div style="text-align: center; margin: 3rem 0;">
        <p>You haven't added any books to your favorites yet.</p>
        <a href="<?php echo BASE_URL; ?>" class="btn">Start Searching for Books</a>
    </div>
<?php else: ?>
    <div class="books-grid">
        <?php foreach ($data['favorites'] as $favorite): ?>
            <div class="book-card">
                <img src="<?php echo $favorite['thumbnail']; ?>" 
                     alt="<?php echo htmlspecialchars($favorite['title']); ?>" 
                     class="book-thumbnail">
                <h3 class="book-title"><?php echo htmlspecialchars($favorite['title']); ?></h3>
                <p class="book-authors">by <?php echo htmlspecialchars($favorite['authors']); ?></p>
                <p><small>Added on <?php echo date('F j, Y', strtotime($favorite['added_at'])); ?></small></p>
                
                <div style="display: flex; gap: 10px; margin-top: 1rem;">
                    <a href="<?php echo BASE_URL; ?>?page=book&id=<?php echo $favorite['book_id']; ?>" class="btn">View Details</a>
                    
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="book_id" value="<?php echo $favorite['book_id']; ?>">
                        <button type="submit" name="remove_favorite" class="btn btn-secondary" 
                                onclick="return confirm('Remove this book from favorites?')">Remove</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = 'My Favorites - BookNest';
include '../app/views/layout.php';
?>
