<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\StudentRepositoryInterface;
use Illuminate\Http\Request;

class StudentController extends BaseController
{
    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        parent::__construct($studentRepository, 'Student', 'students');

        $this->rules = [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255|unique:students,email',
            'age'     => 'required|integer|min:1|max:100',
            'gender'  => 'required|in:male,female,other',
            'address' => 'required|string|max:500',
            'phone'   => 'required',
        ];
    }
}
