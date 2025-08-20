<?php
class UserController extends Controller {
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            $userModel = $this->model('User');
            $user = $userModel->login($username, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: ' . BASE_URL);
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        }
        
        $data = ['error' => $error];
        $this->view('users/login', $data);
    }
    
    public function register() {
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];
            
            if ($password !== $confirmPassword) {
                $error = 'Passwords do not match';
            } else {
                $userModel = $this->model('User');
                
                if ($userModel->register($username, $email, $password)) {
                    $success = 'Registration successful! You can now login.';
                } else {
                    $error = 'Registration failed. Username or email might already exist.';
                }
            }
        }
        
        $data = [
            'error' => $error,
            'success' => $success
        ];
        
        $this->view('users/register', $data);
    }
    
    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?page=login');
            exit;
        }
        
        $userModel = $this->model('User');
        $favoriteModel = $this->model('Favorite');
        
        $user = $userModel->getUserById($_SESSION['user_id']);
        $searchHistory = $userModel->getSearchHistory($_SESSION['user_id']);
        $favorites = $favoriteModel->getFavoritesByUser($_SESSION['user_id']);
        
        $data = [
            'user' => $user,
            'searchHistory' => $searchHistory,
            'favorites' => $favorites
        ];
        
        $this->view('users/profile', $data);
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }
}
?>
