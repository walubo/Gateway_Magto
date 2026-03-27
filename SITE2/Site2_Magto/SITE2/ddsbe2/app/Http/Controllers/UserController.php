<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\ApiResponser;

class UserController extends Controller
{
    use ApiResponser;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Constructor left empty for now as per clean architecture
    }

    /**
     * Return the list of users
     */
    public function index()
    {
        $users = User::all();
        return $this->successResponse($users);
    }

    /**
     * Create a new user
     */
    public function add(Request $request)
    {
        $rules = [
            'username' => 'required|max:20',
            'password' => 'required|max:20',
            'gender'   => 'required|in:Male,Female',
            'job_id'   => 'required|numeric|min:1', // ADDED: Requirement from Activity 6
        ];

        $this->validate($request, $rules);
        
        $user = User::create($request->all());
        
        return $this->successResponse($user, Response::HTTP_CREATED);
    }

    /**
     * Obtain and show one user
     */
    public function show($id)
    {
        $user = User::findOrFail($id); 
        return $this->successResponse($user);
    }

    /**
     * Update an existing user
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'username' => 'max:20',
            'password' => 'max:20',
            'gender'   => 'in:Male,Female',
            'job_id'   => 'numeric|min:1', // ADDED: Validation for update as well
        ];

        $this->validate($request, $rules);

        $user = User::findOrFail($id);
        
        $user->fill($request->all());

        if ($user->isClean()) {
            return $this->errorResponse(
                'At least one value must change', 
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $user->save();
        return $this->successResponse($user);
    }

    /**
     * Remove an existing user
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return $this->successResponse($user);
    }
}