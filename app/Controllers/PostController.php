<?php
require_once "app/Models/Post.php";

class PostController {
    public function index() {
        $posts = Post::all();
        require "app/Views/posts/index.php";
    }

    public function show($id) {
        $post = Post::find($id);
        require "app/Views/posts/show.php";
    }
}
