<?php

namespace App\Services;

use App\Traits\ConsumeExternalService;

class User1Service
{
    // This connects the 'performRequest' logic to this service
    use ConsumeExternalService;

    /**
     * The base uri to consume the User1 Service
     * @var string
     */
    public $baseUri;

    public function __construct()
    {
        // This reads the URL (http://localhost:8000) from your config/services.php
        $this->baseUri = config('services.users1.base_uri');
    }

    /**
     * Obtain the full list of users from Site 1
     */
    public function obtainUsers1()
    {
        return $this->performRequest('GET', '/users');
    }

    /**
     * Create a new user on Site 1
     */
    public function createUser1($data)
    {
        return $this->performRequest('POST', '/users', $data);
    }

    /**
     * Obtain a single user from Site 1
     */
    public function obtainUser1($id)
    {
        return $this->performRequest('GET', "/users/{$id}");
    }

    /**
     * Update a user on Site 1
     */
    public function editUser1($data, $id)
    {
        return $this->performRequest('PUT', "/users/{$id}", $data);
    }

    /**
     * Delete a user from Site 1
     */
    public function deleteUser1($id)
    {
        return $this->performRequest('DELETE', "/users/{$id}");
    }
}