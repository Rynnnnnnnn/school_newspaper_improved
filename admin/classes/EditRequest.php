<?php

class EditRequest extends Database {

    public function createEditRequest($article_id, $requester_id, $original_content, $requested_content) {
        $sql = "INSERT INTO edit_requests (article_id, requester_id, original_content, requested_content) VALUES (?, ?, ?, ?)";
        if ($this->executeNonQuery($sql, [$article_id, $requester_id, $original_content, $requested_content])) {
            return $this->lastInsertId();
        }
        return false;
    }

    public function getEditRequestsByArticleId($article_id) {
        $sql = "SELECT * FROM edit_requests WHERE article_id = ? ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$article_id]);
    }

    public function getEditRequestsByRequesterId($requester_id) {
        $sql = "SELECT * FROM edit_requests WHERE requester_id = ? ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$requester_id]);
    }

    public function getEditRequestById($request_id) {
        $sql = "SELECT * FROM edit_requests WHERE request_id = ?";
        return $this->executeQuerySingle($sql, [$request_id]);
    }

    public function acceptEditRequest($request_id) {
        $sql = "UPDATE edit_requests SET status = 'accepted' WHERE request_id = ?";
        return $this->executeNonQuery($sql, [$request_id]);
    }

    public function rejectEditRequest($request_id) {
        $sql = "UPDATE edit_requests SET status = 'rejected' WHERE request_id = ?";
        return $this->executeNonQuery($sql, [$request_id]);
    }

    public function getPendingEditRequests() {
        $sql = "SELECT er.*, a.title AS article_title, u.username AS requester_name
                FROM edit_requests er
                JOIN articles a ON er.article_id = a.article_id
                JOIN school_publication_users u ON er.requester_id = u.user_id
                WHERE er.status = 'pending'
                ORDER BY er.created_at DESC";
        return $this->executeQuery($sql);
    }
}
?>