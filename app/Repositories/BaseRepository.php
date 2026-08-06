<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Services\FirebaseService;

/**
 * BaseRepository - Abstract repository providing generic CRUD operations.
 *
 * All concrete repositories extend this class and define their Firebase path.
 */
abstract class BaseRepository
{
    protected FirebaseService $firebase;
    protected string $path;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Get all records.
     */
    public function getAll(): array
    {
        $data = $this->firebase->getAll($this->path);
        return is_array($data) ? $data : [];
    }

    /**
     * Get a single record by ID.
     */
    public function find(string $id): ?array
    {
        return $this->firebase->get($this->path, $id);
    }

    /**
     * Create a new record.
     */
    public function create(array $data, ?string $id = null): array
    {
        $id = $id ?? $this->firebase->generateId();
        return $this->firebase->insert($this->path, $data, $id);
    }

    /**
     * Update an existing record.
     */
    public function update(string $id, array $data): ?array
    {
        return $this->firebase->update($this->path, $id, $data);
    }

    /**
     * Delete a record.
     */
    public function delete(string $id): bool
    {
        return $this->firebase->delete($this->path, $id);
    }

    /**
     * Search records by a field value.
     */
    public function findBy(string $field, $value): array
    {
        return $this->firebase->query($this->path, $field, $value);
    }

    /**
     * Get records with search and pagination.
     */
    public function paginate(int $page = 1, int $perPage = 15, ?string $search = null, ?string $searchField = 'nama'): array
    {
        $allData = $this->getAll();

        // Apply search filter
        if ($search && $searchField) {
            $allData = array_filter($allData, function ($item) use ($search, $searchField) {
                if (!isset($item[$searchField])) {
                    return false;
                }
                return stripos($item[$searchField], $search) !== false;
            });
        }

        // Sort by created_at descending
        uasort($allData, function ($a, $b) {
            return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
        });

        $total = count($allData);
        $totalPages = (int) ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $items = array_slice($allData, $offset, $perPage, true);

        return [
            'data' => $items,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_prev' => $page > 1,
            'has_next' => $page < $totalPages,
        ];
    }

    /**
     * Count all records.
     */
    public function count(): int
    {
        return count($this->getAll());
    }

    /**
     * Get Firebase reference for this path.
     */
    public function getReference()
    {
        return $this->firebase->getReference($this->path);
    }
}
