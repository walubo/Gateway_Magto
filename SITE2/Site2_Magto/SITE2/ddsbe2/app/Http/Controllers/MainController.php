<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use App\Models\User; // Make sure this matches your User model name
use Exception;

class MainController extends Controller
{
    public function getRemoteUsers()
    {
        $client = new Client();
        $allUsers = [];

        // 1. Fetch from Site 1 (Port 8000)
        try {
            $response1 = $client->get('http://localhost:8000/users', ['timeout' => 2]);
            $site1 = json_decode($response1->getBody(), true);
            if (is_array($site1)) { $allUsers = array_merge($allUsers, $site1); }
        } catch (Exception $e) { }

        // 2. Fetch from Site 2 (Local) - DIRECT MODEL CALL
        try {
            // This replaces "new UserController()" and avoids the constructor error
            $site2 = User::all(); 
            $allUsers = array_merge($allUsers, $site2->toArray());
        } catch (Exception $e) { }

        return response()->json($allUsers);
    }
}