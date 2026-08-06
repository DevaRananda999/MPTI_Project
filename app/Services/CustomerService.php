<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\CustomerRepository;
use App\Repositories\UserRepository;
use App\Repositories\ActivityLogRepository;

class CustomerService
{
    protected CustomerRepository $customerRepo;
    protected UserRepository $userRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(
        CustomerRepository $customerRepo,
        UserRepository $userRepo,
        ActivityLogRepository $logRepo
    ) {
        $this->customerRepo = $customerRepo;
        $this->userRepo = $userRepo;
        $this->logRepo = $logRepo;
    }

    public function getAll(): array
    {
        return $this->customerRepo->getAll();
    }

    public function paginate(int $page = 1, int $perPage = 15, ?string $search = null): array
    {
        return $this->customerRepo->paginate($page, $perPage, $search, 'nama');
    }

    public function find(string $id): ?array
    {
        return $this->customerRepo->find($id);
    }

    public function updateProfile(string $id, array $data): ?array
    {
        // Update customer record
        $result = $this->customerRepo->update($id, $data);

        // Also update user record if nama changed
        if (isset($data['nama'])) {
            $this->userRepo->update($id, ['nama' => $data['nama']]);
        }

        return $result;
    }

    public function count(): int
    {
        return $this->customerRepo->count();
    }

    public function delete(string $id, ?array $user = null): bool
    {
        $customer = $this->find($id);
        $result = $this->customerRepo->delete($id);

        if ($user && $result && $customer) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Hapus Pelanggan', "Menghapus pelanggan: {$customer['nama']}");
        }

        return $result;
    }
}
