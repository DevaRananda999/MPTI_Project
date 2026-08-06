<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\CategoryRepository;
use App\Repositories\ActivityLogRepository;

class CategoryService
{
    protected CategoryRepository $categoryRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(CategoryRepository $categoryRepo, ActivityLogRepository $logRepo)
    {
        $this->categoryRepo = $categoryRepo;
        $this->logRepo = $logRepo;
    }

    public function getAll(): array
    {
        return $this->categoryRepo->getAll();
    }

    public function paginate(int $page = 1, int $perPage = 15, ?string $search = null): array
    {
        return $this->categoryRepo->paginate($page, $perPage, $search, 'nama');
    }

    public function find(string $id): ?array
    {
        return $this->categoryRepo->find($id);
    }

    public function create(array $data, ?array $user = null): array
    {
        $id = app(FirebaseService::class)->generateId();
        $data['category_id'] = $id;
        $result = $this->categoryRepo->create($data, $id);

        if ($user) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Tambah Kategori', "Menambahkan kategori: {$data['nama']}");
        }

        return $result;
    }

    public function update(string $id, array $data, ?array $user = null): ?array
    {
        $result = $this->categoryRepo->update($id, $data);

        if ($user && $result) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Edit Kategori', "Mengedit kategori: " . ($data['nama'] ?? $id));
        }

        return $result;
    }

    public function delete(string $id, ?array $user = null): bool
    {
        $category = $this->find($id);
        $result = $this->categoryRepo->delete($id);

        if ($user && $result && $category) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Hapus Kategori', "Menghapus kategori: {$category['nama']}");
        }

        return $result;
    }
}
