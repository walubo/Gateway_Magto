<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\ApiResponser;
use App\Services\User1Service;
use App\Services\User2Service;

class UserController extends Controller
{
    use ApiResponser;

    public $user1Service;
    public $user2Service;

    public function __construct(User1Service $user1Service, User2Service $user2Service)
    {
        $this->user1Service = $user1Service;
        $this->user2Service = $user2Service;
    }

    /**
     * Helper to decode service response and fix the "Double Data" issue
     */
    private function serviceResponse($serviceData, $code = Response::HTTP_OK)
    {
        $decoded = json_decode($serviceData, true);
        
        // This removes the extra "data" wrapper if it exists
        $finalData = isset($decoded['data']) ? $decoded['data'] : $decoded;

        return $this->successResponse($finalData, $code);
    }

    /**
     * --- SITE 1 METHODS (Port 8000) ---
     */
    public function getUsers1()             { return $this->serviceResponse($this->user1Service->obtainUsers1()); }
    public function show1($id)              { return $this->serviceResponse($this->user1Service->obtainUser1($id)); }
    public function delete1($id)            { return $this->serviceResponse($this->user1Service->deleteUser1($id)); }
    public function addUser1(Request $request) 
    { 
        return $this->serviceResponse($this->user1Service->createUser1($request->all()), Response::HTTP_CREATED); 
    }
    public function update1(Request $request, $id) 
    { 
        return $this->serviceResponse($this->user1Service->editUser1($request->all(), $id)); 
    }

    /**
     * --- SITE 2 METHODS (Port 8001) ---
     */
    public function getUsers2()             { return $this->serviceResponse($this->user2Service->obtainUsers2()); }
    public function show2($id)              { return $this->serviceResponse($this->user2Service->obtainUser2($id)); }
    public function delete2($id)            { return $this->serviceResponse($this->user2Service->deleteUser2($id)); }
    public function addUser2(Request $request) 
    { 
        return $this->serviceResponse($this->user2Service->createUser2($request->all()), Response::HTTP_CREATED); 
    }
    public function update2(Request $request, $id) 
    { 
        return $this->serviceResponse($this->user2Service->editUser2($request->all(), $id)); 
    }
}