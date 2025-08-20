<?php
class Book extends Model {
    
    public function searchBooks($query, $maxResults = 10) {
        $apiKey = GOOGLE_BOOKS_API_KEY;
        $url = GOOGLE_BOOKS_API_URL . "?q=" . urlencode($query) . "&maxResults=" . $maxResults;
        
        if ($apiKey && $apiKey !== 'YOUR_API_KEY_HERE') {
            $url .= "&key=" . $apiKey;
        }
        
        $response = file_get_contents($url);
        
        if ($response === FALSE) {
            return ['items' => []];
        }
        
        return json_decode($response, true);
    }
    
    public function getBookById($bookId) {
        $apiKey = GOOGLE_BOOKS_API_KEY;
        $url = GOOGLE_BOOKS_API_URL . "/" . $bookId;
        
        if ($apiKey && $apiKey !== 'YOUR_API_KEY_HERE') {
            $url .= "?key=" . $apiKey;
        }
        
        $response = file_get_contents($url);
        
        if ($response === FALSE) {
            return null;
        }
        
        return json_decode($response, true);
    }
    
    public function saveSearchHistory($userId, $searchTerm) {
        if (!$userId) return false;
        
        $query = "INSERT INTO search_history (user_id, search_term) VALUES (:user_id, :search_term)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':search_term', $searchTerm);
        
        return $stmt->execute();
    }
}
?>
