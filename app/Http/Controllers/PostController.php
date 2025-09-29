<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\PostRespositoryInterface;
use Illuminate\Http\Request;

class PostController extends BaseController
{
    public function __construct(PostRespositoryInterface $studentRepository)
    {
        parent::__construct($studentRepository, 'Post', 'posts');

        $this->rules = [
            'title'    => 'required|string|max:255',
            'description'   => 'required',
            'image_path'     => 'required',
            'tags'  => 'required',
        ];
    }
}
