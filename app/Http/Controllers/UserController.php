<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private UserService $service) {}

    public function index(): View
    {
        return view('users.index', ['records' => $this->service->getUsers()]);
    }

    public function create(): View
    {
        return view('users.form', ['record' => null]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $record = $this->service->store($request->validated());
        return redirect()->route('users.show', $record)->with('status', 'Запись создана.');
    }

    public function show(User $user): View
    {
        return view('users.show', ['record' => $user]);
    }

    public function edit(User $user): View
    {
        return view('users.form', ['record' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->service->update($user, $request->validated());
        return redirect()->route('users.show', $user)->with('status', 'Изменения сохранены.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->service->delete($user);
        return redirect()->route('users.index')->with('status', 'Запись удалена.');
    }
}