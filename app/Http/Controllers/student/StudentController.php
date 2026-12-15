<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Http\Requests\student\StoreStudentRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private UserService $service) {}

    public function index(): View
    {
        return view('students.index', ['records' => $this->service->getAllPaginated()]);
    }

    public function create(): View
    {
        return view('students.form', ['record' => null, 'groups' => $this->service->groups()]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $record = $this->service->saveStudent($request->validated());
        return redirect()->route('students.show', $record)->with('status', 'Запись создана.');
    }

    public function show(User $student): View
    {
        return view('students.show', ['record' => $student, 'profile' => $this->service->student($student)]);
    }

    public function edit(User $student): View
    {
        return view('students.form', ['record' => $student, 'profile' => $this->service->student($student), 'groups' => $this->service->groups()]);
    }

    public function update(StoreStudentRequest $request, User $student): RedirectResponse
    {
        $this->service->saveStudent($request->validated(), $student);
        return redirect()->route('students.show', $student)->with('status', 'Изменения сохранены.');
    }

    public function destroy(User $student): RedirectResponse
    {
        $this->service->student($student);
        $this->service->delete($student);
        return redirect()->route('students.index')->with('status', 'Запись удалена.');
    }
}