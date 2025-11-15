<?php

namespace App\Http\Controllers\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Profile\SaveInstituteProfileRequest;
use App\Http\Resources\V1\InstituteProfileResource;
use App\Models\InstituteProfile;
use App\Utils\File;

class InstituteProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Returns 422 if validation fail.
     * Returns InstituteProfileResource if student profile created successfully.
     */
    public function store(SaveInstituteProfileRequest $request)
    {
        try {
            if ($request->user()->instituteProfile()->exists()) {
                return response()->json([
                    'message' => 'Profile already exists.',
                ], 409);
            }

            $data = $request->all();
            $data['user_id'] = $request->user()->id;

            if ($request->hasFile('image')) {
                $data['image'] = File::upload($request->file('image'), 'uploads/profile-images');
            }

            $profile = new InstituteProfileResource(InstituteProfile::create($data));

            return response()->json([
                'profile' => $profile,
                'message' => 'Profile created successfully.',
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(InstituteProfile $institute)
    {
        try {
            return response()->json([
                'profile' => new InstituteProfileResource(
                    $institute->load('user')
                ),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    public function update(SaveInstituteProfileRequest $request)
    {
        try {
            $profile = $request->user()->instituteProfile;
            $data = $request->validated();

            // TODO: make it a trait
            if ($profile->image && ! $request->hasFile('image')) {
                File::delete($profile->image);
                $data['image'] = null;
            }

            if ($request->hasFile('image')) {
                if ($profile->image) {
                    File::delete($profile->image);
                }
                $data['image'] = File::upload($request->file('image'), 'uploads/profile-images');
            }

            $profile->update($data);

            return response()->json([
                'profile' => new InstituteProfileResource($profile->refresh()),
                'message' => 'Profile updated successfully.',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    public function destroy(InstituteProfile $institute)
    {
        try {
            $institute->delete();

            return response()->json([
                'message' => 'Institute profile deleted successfully.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }
}
