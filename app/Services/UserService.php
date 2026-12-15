<?php

namespace App\Services;

use App\Models\Collage\Student;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

final class UserService
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return User::whereIn('email', Student::query()->select('email'))->orderBy('id')->paginate($perPage);
    }

    public function getUsers(int $perPage = 15): LengthAwarePaginator
    {
        return User::orderBy('id')->paginate($perPage);
    }

    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    public function store(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): bool
    {
        return DB::transaction(function () use ($user, $data) {
            if ($user->email !== $data['email']) {
                Student::where('email', $user->email)->update(['email' => $data['email']]);
            }
            return $user->update($data);
        });
    }

    public function delete(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            Student::where('email', $user->email)->delete();
            return (bool) $user->delete();
        });
    }

    public function student(User $user): Student
    {
        return Student::with('group')->where('email', $user->email)->firstOrFail();
    }

    public function saveStudent(array $data, ?User $user = null): User
    {
        return DB::transaction(function () use ($data, $user) {
            $profile = $user ? $this->student($user) : new Student();
            $account = Arr::only($data, ['email', 'password']);
            $account['name'] = $data['first_name'].' '.$data['last_name'];

            if ($user) {
                $user->update($account);
            } else {
                $user = $this->store($account);
            }

            $profile->fill(Arr::except($data, ['password']))->save();
            return $user;
        });
    }

    public function groups(): \Illuminate\Support\Collection
    {
        return \App\Models\Group::orderBy('name')->get(['id', 'name']);
    }
}