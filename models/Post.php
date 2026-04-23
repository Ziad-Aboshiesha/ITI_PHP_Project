<?php

require_once __DIR__ . '/../config/database.php';

class Post {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function all() {
        return $this->db->query("SELECT * FROM posts")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        return $stmt->execute([$data['title'], $data['content'], $data['user_id']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE posts SET title=?, content=? WHERE id=? AND user_id=?");
        return $stmt->execute([$data['title'], $data['content'], $id, $data['user_id']]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
        return $stmt->execute([$id, $user_id]);
    }
}