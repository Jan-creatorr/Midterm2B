<?php

namespace App\Repositories;

use App\Models\Student;

interface StudentRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data): Student;
    public function update($id, array $data): Student;
    public function delete($id): bool;
}