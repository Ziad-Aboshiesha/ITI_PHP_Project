<?php

require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../core/Response.php';

class PostController {
    private $post;

    public function __construct() {
        $this->post = new Post();
    }

    public function index() {
        $data = $this->post->all();
        Response::json(true, $data, "Posts fetched");
    }

    public function show($id) {
        $post = $this->post->find($id);

        if (!$post) {
            Response::json(false, null, "Post not found", 404);
        }

        Response::json(true, $post, "Post fetched");
    }

    public function store() {
        $input = json_decode(file_get_contents("php://input"), true);

        if (empty($input['title']) || strlen($input['title']) < 5) {
            Response::error("Validation Failed", [
                "title" => ["Title is required and must be at least 5 chars"]
            ]);
        }

        $input['user_id'] = $_SERVER['user']['id'];

        $this->post->create($input);

        Response::json(true, null, "Post created successfully");
    }

    public function update($id) {
        $input = json_decode(file_get_contents("php://input"), true);
        $input['user_id'] = $_SERVER['user']['id'];

        $updated = $this->post->update($id, $input);

        if (!$updated) {
            Response::json(false, null, "Not allowed or not found", 404);
        }

        Response::json(true, null, "Post updated");
    }

    public function destroy($id) {
        $user_id = $_SERVER['user']['id'];

        $deleted = $this->post->delete($id, $user_id);

        if (!$deleted) {
            Response::json(false, null, "Not allowed or not found", 404);
        }

        Response::json(true, null, "Post deleted");
    }
}