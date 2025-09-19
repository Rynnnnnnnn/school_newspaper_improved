<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @param int $category_id The ID of the category.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $category_id, $image_path = null) {
        $sql = "INSERT INTO articles (title, content, author_id, category_id, image_path, is_active) VALUES (?, ?, ?, ?, ?, 1)";
        return $this->executeNonQuery($sql, [$title, $content, $author_id, $category_id, $image_path]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, c.category_name FROM articles a 
                JOIN school_publication_users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieves only active articles.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, u.is_admin, c.category_name FROM articles a 
                JOIN school_publication_users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1 
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT * FROM articles 
                JOIN school_publication_users ON 
                articles.author_id = school_publication_users.user_id
                WHERE author_id = ? ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string|null $title The new title. If null, title is not updated.
     * @param string|null $content The new content. If null, content is not updated.
     * @param int|null $category_id The new category ID. If null, category is not updated.
     * @param string|null $image_path The new image path. If null, image_path is not updated.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title = null, $content = null, $category_id = null, $image_path = null) {
        $setClauses = [];
        $params = [];

        if ($title !== null) {
            $setClauses[] = "title = ?";
            $params[] = $title;
        }
        if ($content !== null) {
            $setClauses[] = "content = ?";
            $params[] = $content;
        }
        if ($category_id !== null) {
            $setClauses[] = "category_id = ?";
            $params[] = $category_id;
        }
        if ($image_path !== null) {
            $setClauses[] = "image_path = ?";
            $params[] = $image_path;
        }

        if (empty($setClauses)) {
            return 0; // Nothing to update
        }

        $sql = "UPDATE articles SET " . implode(", ", $setClauses) . " WHERE article_id = ?";
        $params[] = $id;

        return $this->executeNonQuery($sql, $params);
    }

    public function updateArticleContent($article_id, $content) {
        $sql = "UPDATE articles SET content = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$content, $article_id]);
    }
    
    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $article = $this->getArticles($id);
        if ($article) {
            $sql = "DELETE FROM articles WHERE article_id = ?";
            if ($this->executeNonQuery($sql, [$id])) {
                return $article;
            }
        }
        return false;
    }

    /**
     * Searches for articles by title or content.
     * @param string $searchTerm
     * @return array
     */
    public function searchArticles($searchTerm) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.category_name FROM articles a 
                JOIN school_publication_users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1 AND (a.title LIKE ? OR a.content LIKE ?)
                ORDER BY a.created_at DESC";
        $searchTerm = "%{$searchTerm}%";
        return $this->executeQuery($sql, [$searchTerm, $searchTerm]);
    }

    /**
     * Counts the total number of articles.
     * @return int
     */
    public function countArticles() {
        $sql = "SELECT COUNT(*) as count FROM articles";
        $result = $this->executeQuerySingle($sql);
        return $result['count'];
    }
}
?>