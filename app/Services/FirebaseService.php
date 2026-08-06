<?php

declare(strict_types=1);

namespace App\Services;

use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * FirebaseService - Base service for Firebase Realtime Database operations.
 *
 * Provides generic CRUD methods used by all repository classes.
 * Implements lazy loading for the database connection.
 */
class FirebaseService
{
    protected ?Database $database = null;

    /**
     * Get database instance (lazy loaded).
     */
    protected function getDatabase(): Database
    {
        if ($this->database === null) {
            $this->database = app('firebase.database');
        }

        return $this->database;
    }

    /**
     * Get a reference for a given path.
     */
    public function getReference(string $path)
    {
        return $this->getDatabase()->getReference($path);
    }

    /**
     * Get all records from a path.
     */
    public function getAll(string $path): array
    {
        try {
            $value = $this->getReference($path)->getValue();
            return $value ?? [];
        } catch (Exception $e) {
            Log::error("Firebase getAll error [{$path}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get a single record by ID.
     */
    public function get(string $path, string $id): ?array
    {
        try {
            $value = $this->getReference("{$path}/{$id}")->getValue();
            return $value;
        } catch (Exception $e) {
            Log::error("Firebase get error [{$path}/{$id}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Insert a new record.
     */
    public function insert(string $path, array $data, ?string $id = null): array
    {
        try {
            $id = $id ?? $this->generateId();
            $data['created_at'] = $data['created_at'] ?? now()->toIso8601String();

            $this->getReference("{$path}/{$id}")->set($data);
            return $data;
        } catch (Exception $e) {
            Log::error("Firebase insert error [{$path}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update an existing record.
     */
    public function update(string $path, string $id, array $data): ?array
    {
        try {
            $reference = $this->getReference("{$path}/{$id}");
            $existing = $reference->getValue();

            if (!$existing) {
                return null;
            }

            $updatedData = array_merge($existing, $data, [
                'updated_at' => now()->toIso8601String(),
            ]);

            $reference->set($updatedData);
            return $updatedData;
        } catch (Exception $e) {
            Log::error("Firebase update error [{$path}/{$id}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete a record by ID.
     */
    public function delete(string $path, string $id): bool
    {
        try {
            $reference = $this->getReference("{$path}/{$id}");
            if (!$reference->getValue()) {
                return false;
            }
            $reference->remove();
            return true;
        } catch (Exception $e) {
            Log::error("Firebase delete error [{$path}/{$id}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Set data at a specific path (without generating ID).
     */
    public function set(string $path, array $data): void
    {
        try {
            $this->getReference($path)->set($data);
        } catch (Exception $e) {
            Log::error("Firebase set error [{$path}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query records with ordering and filtering.
     */
    public function query(string $path, string $orderBy, $value): array
    {
        try {
            $result = $this->getReference($path)
                ->orderByChild($orderBy)
                ->equalTo($value)
                ->getValue();

            return $result ?? [];
        } catch (Exception $e) {
            Log::error("Firebase query error [{$path}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate a unique ID.
     */
    public function generateId(): string
    {
        return str_replace('.', '', uniqid('', true));
    }

    /**
     * Generate a formatted order number.
     */
    public function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
