<?php

namespace App\Http\Controllers\V1\Profile;

use App\Enums\Roles;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Profile\SaveRoleRequest;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Assign role to user
     */
    public function store(SaveRoleRequest $request)
    {
        // This make sures that request has all the necessary parameters.
        // If not an error with 422 code is returned.
        $data = $request->validated();

        try {
            // For a safer mapping we are coveting the value to an enum first.
            $role = Roles::from($data['role']);
            $request->user()->assignRole($role->value);

            return response()->json([
                'message' => 'Assigned role to the user',
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong while assigning role.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
