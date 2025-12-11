<?php

namespace App\Http\Controllers\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Profile\SaveInstituteProfileRequest;
use App\Http\Resources\V1\InstituteProfileResource;
use App\Models\InstituteProfile;
use App\Services\V1\FileService;
use Dedoc\Scramble\Attributes\Group;

#[Group('Institute')]
class InstituteProfileController extends Controller
{
    /**
     *  Get all institutes
     */
    public function index()
    {
        //
    }

    /**
     *  Complete institute profile
     */
    public function store(SaveInstituteProfileRequest $request, FileService $fileService)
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
                $data['image'] = $fileService->upload($request->file('image'), 'uploads/profile-images');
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

    /**
     * Show institute profile
     */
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

    /**
     * Update institute profile
     */
    public function update(SaveInstituteProfileRequest $request, FileService $fileService)
    {
        try {
            $profile = $request->user()->instituteProfile;
            $data = $request->validated();

            // TODO: make it a trait
            if ($profile->image && ! $request->hasFile('image')) {
                $fileService->delete($profile->image);
                $data['image'] = null;
            }

            if ($request->hasFile('image')) {
                if ($profile->image) {
                    $fileService->delete($profile->image);
                }
                $data['image'] = $fileService->upload($request->file('image'), 'uploads/profile-images');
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

    /**
     *  Delete institute profile
     */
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
