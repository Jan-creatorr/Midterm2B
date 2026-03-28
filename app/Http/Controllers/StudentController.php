<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StudentService;

class StudentController extends Controller
{
    protected $service;

    public function __construct(StudentService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $student = $this->service->createStudent($request->all());
        return response()->json($student, 201);
    }

    public function show($id)
    {
        $student = $this->service->getStudent($id);
        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $student = $this->service->updateStudent($id, $request->all());
        return response()->json($student);
    }

    public function destroy($id)
    {
        $this->service->deleteStudent($id);
        return response()->json(['message' => 'Student deleted successfully']);
    }
}