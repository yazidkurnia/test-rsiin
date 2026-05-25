<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}

    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->findAll($perPage);
    }

    public function getById(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \RuntimeException("User with ID {$id} not found.");
        }

        return $user;
    }

    public function create(array $data): User
    {
        $this->ensureEmailIsUnique($data['email']);

        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->create($data);
    }

    public function update(int $id, array $data): User
    {
        $user = $this->getById($id);

        if (isset($data['email']) && $data['email'] !== $user->email) {
            $this->ensureEmailIsUnique($data['email']);
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $this->userRepository->update($id, $data);

        return $this->getById($id);
    }

    public function delete(int $id): void
    {
        $this->getById($id);

        $this->userRepository->delete($id);
    }

    private function ensureEmailIsUnique(string $email): void
    {
        if ($this->userRepository->findByEmail($email)) {
            throw ValidationException::withMessages([
                'email' => ['The email address is already in use.'],
            ]);
        }
    }
}
