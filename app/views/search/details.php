<?php
ob_start();
?>

<?php if ($data['book']): ?>
    <?php
    $book = $data['book'];
    $volumeInfo = $book['volumeInfo'];
    $title = $volumeInfo['title'] ?? 'Unknown Title';
    $authors = isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Unknown Author';
    $description = $volumeInfo['description'] ?? 'No description available';
    $thumbnail = $volumeInfo['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/300x400?text=No+Image';
    $pageCount = $volumeInfo['pageCount'] ?? 'Unknown';
    $publishedDate = $volumeInfo['publishedDate'] ?? 'Unknown';
    $publisher = $volumeInfo['publisher'] ?? 'Unknown';
    ?>

    <div class="book-details">
        <div>
            <img src="<?php echo str_replace('&zoom=1', '&zoom=2', $thumbnail); ?>" 
                 alt="<?php echo htmlspecialchars($title); ?>" 
                 class="book-details-thumbnail">
        </div>
        
        <div class="book-info">
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <p class="authors">by <?php echo htmlspecialchars($authors); ?></p>
            
            <div style="margin: 1rem 0;">
                <strong>Publisher:</strong> <?php echo htmlspecialchars($publisher); ?><br>
                <strong>Published:</strong> <?php echo htmlspecialchars($publishedDate); ?><br>
                <strong>Pages:</strong> <?php echo $pageCount; ?><br>
                <?php if ($data['averageRating'] > 0): ?>
                    <strong>Average Rating:</strong> 
                    <span class="stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <span class="star"><?php echo $i <= $data['averageRating'] ? '★' : '☆'; ?></span>
                        <?php endfor; ?>
                    </span>
                    (<?php echo $data['averageRating']; ?>/5)
                <?php endif; ?>
            </div>
            
            <div class="description">
                <?php echo nl2br(htmlspecialchars($description)); ?>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div style="margin-top: 2rem;">
                    <form method="POST" action="<?php echo BASE_URL; ?>?page=favorites" style="display: inline;">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($title); ?>">
                        <input type="hidden" name="authors" value="<?php echo htmlspecialchars($authors); ?>">
                        <input type="hidden" name="thumbnail" value="<?php echo $thumbnail; ?>">
                        <button type="submit" name="add_favorite" class="btn">Add to Favorites</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="reviews-section">
        <h2>Reviews</h2>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="form-container">
                <h3>Write a Review</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="rating">Rating:</label>
                        <select name="rating" id="rating" required>
                            <option value="">Select Rating</option>
                            <option value="1">1 Star</option>
                            <option value="2">2 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="5">5 Stars</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="review_text">Review:</label>
                        <textarea name="review_text" id="review_text" rows="4" 
                                placeholder="Share your thoughts about this book..."></textarea>
                    </div>
                    
                    <button type="submit" name="add_review" class="btn">Submit Review</button>
                </form>
            </div>
        <?php endif; ?>
        
        <?php if (empty($data['reviews'])): ?>
            <p>No reviews yet. Be the first to review this book!</p>
        <?php else: ?>
            <?php foreach ($data['reviews'] as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <span class="reviewer-name"><?php echo htmlspecialchars($review['username']); ?></span>
                        <span class="rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <span class="star"><?php echo $i <= $review['rating'] ? '★' : '☆'; ?></span>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    <small>Posted on <?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php else: ?>
    <p>Book not found.</p>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = 'Book Details - BookNest';
include '../app/views/layout.php';
?>
