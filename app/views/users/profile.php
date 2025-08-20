<?php
ob_start();
?>

<h1>My Profile</h1>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
    <div>
        <div class="form-container">
            <h2>Account Information</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($data['user']['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($data['user']['email']); ?></p>
            <p><strong>Member since:</strong> <?php echo date('F j, Y', strtotime($data['user']['created_at'])); ?></p>
            <p><strong>Total Favorites:</strong> <?php echo count($data['favorites']); ?> books</p>
        </div>
        
        <div class="form-container" style="margin-top: 2rem;">
            <h2>Recent Search History</h2>
            <?php if (empty($data['searchHistory'])): ?>
                <p>No search history yet.</p>
            <?php else: ?>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($data['searchHistory'] as $search): ?>
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid #eee;">
                            <strong><?php echo htmlspecialchars($search['search_term']); ?></strong>
                            <br><small><?php echo date('F j, Y g:i A', strtotime($search['searched_at'])); ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    
    <div>
        <div class="form-container">
            <h2>Recent Favorites</h2>
            <?php if (empty($data['favorites'])): ?>
                <p>No favorites yet. <a href="<?php echo BASE_URL; ?>">Start searching for books!</a></p>
            <?php else: ?>
                <?php foreach (array_slice($data['favorites'], 0, 5) as $favorite): ?>
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                        <img src="<?php echo $favorite['thumbnail']; ?>" 
                             alt="<?php echo htmlspecialchars($favorite['title']); ?>" 
                             style="width: 60px; height: 80px; object-fit: cover; border-radius: 5px;">
                        <div>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($favorite['title']); ?></h4>
                            <p style="margin: 0.25rem 0; color: #6b5b4f; font-style: italic;">
                                <?php echo htmlspecialchars($favorite['authors']); ?>
                            </p>
                            <small>Added <?php echo date('M j, Y', strtotime($favorite['added_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (count($data['favorites']) > 5): ?>
                    <a href="<?php echo BASE_URL; ?>?page=favorites" class="btn">View All Favorites</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'My Profile - BookNest';
include '../app/views/layout.php';
?>
