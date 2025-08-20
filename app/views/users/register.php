<?php
ob_start();
?>

<div class="form-container">
    <h1>Join BookNest</h1>
    
    <?php if (!empty($data['error'])): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($data['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($data['success'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($data['success']); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">Register</button>
    </form>
    
    <p style="text-align: center; margin-top: 1rem;">
        Already have an account? <a href="<?php echo BASE_URL; ?>?page=login">Login here</a>
    </p>
</div>

<?php
$content = ob_get_clean();
$title = 'Register - BookNest';
include '../app/views/layout.php';
?>
