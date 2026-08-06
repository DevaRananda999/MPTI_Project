<?php

declare(strict_types=1);

namespace App\Repositories;

class UserRepository extends BaseRepository
{
    protected string $path = 'users';

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?array
    {
        $users = $this->getAll();
        foreach ($users as $id => $user) {
            if (isset($user['email']) && strtolower($user['email']) === strtolower($email)) {
                $user['uid'] = $id;
                return $user;
            }
        }
        return null;
    }

    /**
     * Find user by role.
     */
    public function findByRole(string $role): array
    {
        return $this->findBy('role', $role);
    }
}
