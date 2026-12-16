<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserService
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return User::orderBy('id')->paginate($perPage);
    }

    public function getStudentsList(int $perPage = 15): LengthAwarePaginator
    {
        return Student::orderBy('id')->paginate($perPage);
    }

    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    public function store(array $data, bool $student = false): User
    {
        $account = $student ? new Student() : new User();

        if (! $account->fill($data)->save()) {
            throw new RuntimeException('Unable to create the account.');
        }

        return $account;
    }

    public function update(User $account, array $data): bool
    {
        if(empty($data['password']))
            unset($data['password']);    

        return $account->fill($data)->save();
    }

    public function delete(User $account): bool
    {
        return $account->delete() === true;
    }
}
