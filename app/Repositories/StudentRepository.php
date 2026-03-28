<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepository implements StudentRepositoryInterface
{
    public function all()
    {
        return Student::all();
    }

    public function find($id)
    {
        return Student::findOrFail($id);
    }

    public function create(array $data): Student
    {
        return Student::create($data);
    }

    public function update($id, array $data): Student
    {
        $student = $this->find($id);
        $student->update($data);
        return $student;
    }

    public function delete($id): bool
    {
        $student = $this->find($id);
        return $student->delete();
    }
}