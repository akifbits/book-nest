<?php
class SearchController extends Controller {
    
    public function index() {
        $books = [];
        $searchTerm = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            $searchTerm = $_POST['search'];
            
            $bookModel = $this->model('Book');
            $result = $bookModel->searchBooks($searchTerm);
            $books = $result['items'] ?? [];
            
            // Save search history if user is logged in
            if (isset($_SESSION['user_id'])) {
                $bookModel->saveSearchHistory($_SESSION['user_id'], $searchTerm);
            }
        }
        
        $data = [
            'books' => $books,
            'searchTerm' => $searchTerm
        ];
        
        $this->view('search/index', $data);
    }
    
    public function details() {
        $bookId = $_GET['id'] ?? '';
        
        if (empty($bookId)) {
            header('Location: ' . BASE_URL);
            exit;
        }
        
        $bookModel = $this->model('Book');
        $reviewModel = $this->model('Review');
        
        $book = $bookModel->getBookById($bookId);
        $reviews = $reviewModel->getReviewsByBook($bookId);
        $averageRating = $reviewModel->getAverageRating($bookId);
        
        // Handle review submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review']) && isset($_SESSION['user_id'])) {
            $rating = $_POST['rating'];
            $reviewText = $_POST['review_text'];
            
            $reviewModel->addReview($_SESSION['user_id'], $bookId, $rating, $reviewText);
            header('Location: ' . BASE_URL . '?page=book&id=' . $bookId);
            exit;
        }
        
        $data = [
            'book' => $book,
            'reviews' => $reviews,
            'averageRating' => $averageRating
        ];
        
        $this->view('search/details', $data);
    }
}
?>
