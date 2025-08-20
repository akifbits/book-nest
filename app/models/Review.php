<?php
class Review extends Model {
    
    public function addReview($userId, $bookId, $rating, $reviewText) {
        $query = "INSERT INTO reviews (user_id, book_id, rating, review_text) VALUES (:user_id, :book_id, :rating, :review_text)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':book_id', $bookId);
        $stmt->bindParam(':rating', $rating);
        $stmt->bindParam(':review_text', $reviewText);
        
        return $stmt->execute();
    }
    
    public function getReviewsByBook($bookId) {
        $query = "SELECT r.*, u.username FROM reviews r 
                 JOIN users u ON r.user_id = u.id 
                 WHERE r.book_id = :book_id 
                 ORDER BY r.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':book_id', $bookId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAverageRating($bookId) {
        $query = "SELECT AVG(rating) as avg_rating FROM reviews WHERE book_id = :book_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':book_id', $bookId);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['avg_rating'] ? round($result['avg_rating'], 1) : 0;
    }
}
?>
