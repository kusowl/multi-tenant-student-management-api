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
        $data = $request->validated();
        if ($request->user()->roles->isNotEmpty()) {
            return response()->json(['message' => 'You already have a role.'], 400);
        }
        // For a safer mapping we are coveting the value to an enum first.
        $role = Roles::from($data['role']);
        $request->user()->assignRole($role->value);

        return response()->json([
            'message' => 'Assigned role to the user',
        ], 200);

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
