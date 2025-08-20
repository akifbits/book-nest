<?php
class Favorite extends Model {
    
    public function addFavorite($userId, $bookId, $title, $authors, $thumbnail) {
        $query = "INSERT INTO favorites (user_id, book_id, title, authors, thumbnail) VALUES (:user_id, :book_id, :title, :authors, :thumbnail)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':book_id', $bookId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':authors', $authors);
        $stmt->bindParam(':thumbnail', $thumbnail);
        
        return $stmt->execute();
    }
    
    public function removeFavorite($userId, $bookId) {
        $query = "DELETE FROM favorites WHERE user_id = :user_id AND book_id = :book_id";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':book_id', $bookId);
        
        return $stmt->execute();
    }
    
    public function getFavoritesByUser($userId) {
        $query = "SELECT * FROM favorites WHERE user_id = :user_id ORDER BY added_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function isFavorite($userId, $bookId) {
        $query = "SELECT COUNT(*) FROM favorites WHERE user_id = :user_id AND book_id = :book_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':book_id', $bookId);
        $stmt->execute();
        
        return $stmt->fetchColumn() > 0;
    }
}
?>
