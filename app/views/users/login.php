<?php
ob_start();
?>

<div class="form-container">
    <h1>Login to BookNest</h1>
    
    <?php if (!empty($data['error'])): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($data['error']); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Username or Email:</label>
            <input type="text" name="username" id="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">Login</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem;">
        Don't have an account? <a href="<?php echo BASE_URL; ?>?page=register">Register here</a>
    </p>
</div>

<?php
$content = ob_get_clean();
$title = 'Login - BookNest';
include '../app/views/layout.php';
?>
