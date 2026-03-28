<?php

namespace App\Services;

use App\Repositories\StudentRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class StudentService
{
    protected $repository;

    public function __construct(StudentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createStudent(array $data)
    {
        $this->validate($data);
        return $this->repository->create($data);
    }

    public function getStudent($id)
    {
        return $this->repository->find($id);
    }

    public function updateStudent($id, array $data)
    {
        $this->validate($data, $id);
        return $this->repository->update($id, $data);
    }

    public function deleteStudent($id)
    {
        return $this->repository->delete($id);
    }

    protected function validate(array $data, $id = null)
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:students,email' . ($id ? ",$id" : ''),
            'phone_number' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:12',
            'address' => 'required|string',
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}