<?php
class Category {
    private $conn;
    private $table_name = "categories";

    public $category_id;
    public $category_name;

    public function __construct($db) {
        $this->conn = $db;
    }

    function create() {
        $query = "INSERT INTO " . $this->table_name . " SET category_name=:category_name";

        $stmt = $this->conn->prepare($query);

        $this->category_name = htmlspecialchars(strip_tags($this->category_name));

        $stmt->bindParam(":category_name", $this->category_name);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function read() {
        $query = "SELECT * FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE category_id = ?";

        $stmt = $this->conn->prepare($query);

        $this->category_id = htmlspecialchars(strip_tags($this->category_id));

        $stmt->bindParam(1, $this->category_id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function edit() {
        $query = "UPDATE " . $this->table_name . " SET category_name = :category_name WHERE category_id = :category_id";

        $stmt = $this->conn->prepare($query);

        $this->category_name = htmlspecialchars(strip_tags($this->category_name));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));

        $stmt->bindParam(':category_name', $this->category_name);
        $stmt->bindParam(':category_id', $this->category_id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function countCategories() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['count'];
    }
}
?>