<?php

namespace App\Http\Controllers;

use App\Blog\Posts;
use Illuminate\Contracts\View\View;

/** The articles of the pageant, and one article by its address. */
final class BlogController
{
    public function index(Posts $posts): View
    {
        return view('blog', ['posts' => $posts->all(), 'press' => $posts->press(), 'social' => $posts->social()]);
    }

    public function show(Posts $posts, string $slug): View
    {
        $post = $posts->find($slug);

        abort_if($post === null, 404);

        return view('post', ['post' => $post, 'more' => $posts->others($slug)]);
    }
}
