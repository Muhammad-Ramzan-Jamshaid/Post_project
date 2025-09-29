<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\CollageRepositoryInterface;
use Illuminate\Http\Request;

class CollageController extends BaseController
{
    public function __construct(CollageRepositoryInterface $collageRepository)
    {
        parent::__construct($collageRepository, 'Collage', 'collages');

        $this->rules = [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'address'     => 'required',
        ];
    }
}
