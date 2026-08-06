<?php

declare(strict_types=1);

namespace App\Repositories;

class CustomerRepository extends BaseRepository
{
    protected string $path = 'customers';

    /**
     * Find customer by email.
     */
    public function findByEmail(string $email): ?array
    {
        $customers = $this->getAll();
        foreach ($customers as $id => $customer) {
            if (isset($customer['email']) && strtolower($customer['email']) === strtolower($email)) {
                $customer['customer_id'] = $id;
                return $customer;
            }
        }
        return null;
    }
}
