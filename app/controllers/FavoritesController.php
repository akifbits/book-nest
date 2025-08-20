<?php
class FavoritesController extends Controller {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?page=login');
            exit;
        }
        
        $favoriteModel = $this->model('Favorite');
        
        // Handle add favorite
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_favorite'])) {
            $bookId = $_POST['book_id'];
            $title = $_POST['title'];
            $authors = $_POST['authors'];
            $thumbnail = $_POST['thumbnail'];
            
            $favoriteModel->addFavorite($_SESSION['user_id'], $bookId, $title, $authors, $thumbnail);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
        
        // Handle remove favorite
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_favorite'])) {
            $bookId = $_POST['book_id'];
            $favoriteModel->removeFavorite($_SESSION['user_id'], $bookId);
            header('Location: ' . BASE_URL . '?page=favorites');
            exit;
        }
        
        $favorites = $favoriteModel->getFavoritesByUser($_SESSION['user_id']);
        
        $data = [
            'favorites' => $favorites
        ];
        
        $this->view('favorites/index', $data);
    }
}
?>
