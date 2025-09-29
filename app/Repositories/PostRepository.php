<?php

namespace App\Repositories;

use App\Models\Collage;
use App\Models\Post;
use App\Repositories\Interfaces\CollageRepositoryInterface;
use App\Repositories\Interfaces\PostRespositoryInterface;

class PostRepository implements PostRespositoryInterface
{
    public function all()
    {
        return Post::orderBy('id', 'desc')->paginate('10');
    }

    public function find($id)
    {
        return Post::findOrFail($id);
    }

    public function create(array $data)
    {
        if ($data['image_path']) {
            $file = $data['image_path'];
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);

            // Store path in data array
            $data['image_path'] = 'uploads/' . $filename;
        }

        return Post::create($data);
    }

    public function update($id, array $data)
    {
        $student = Post::findOrFail($id);
        $student->update($data);
        return $student;
    }

    public function delete($id)
    {
        $student = Post::findOrFail($id);
        return $student->delete();
    }
}
