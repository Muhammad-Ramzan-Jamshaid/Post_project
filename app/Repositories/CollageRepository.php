<?php

namespace App\Repositories;

use App\Models\Collage;
use App\Repositories\Interfaces\CollageRepositoryInterface;

class CollageRepository implements CollageRepositoryInterface
{
    public function all()
    {
        return Collage::orderBy('id', 'desc')->paginate('10');
    }

    public function find($id)
    {
        return Collage::findOrFail($id);
    }

    public function create(array $data)
    {
        return Collage::create($data);
    }

    public function update($id, array $data)
    {
        $student = Collage::findOrFail($id);
        $student->update($data);
        return $student;
    }

    public function delete($id)
    {
        $student = Collage::findOrFail($id);
        return $student->delete();
    }
}
