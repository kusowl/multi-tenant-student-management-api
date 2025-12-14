<?php

namespace App\Http\Controllers\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Profile\SaveTeacherProfileRequest;
use App\Http\Resources\V1\TeacherProfileResource;
use App\Models\TeacherProfile;
use App\Services\V1\FileService;
use Dedoc\Scramble\Attributes\ExcludeRouteFromDocs;
use Dedoc\Scramble\Attributes\Group;

#[Group('Teacher')]
class TeacherProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[ExcludeRouteFromDocs]
    public function index()
    {
        //
    }

    /**
     * Complete Teacher profile
     */
    public function store(SaveTeacherProfileRequest $request, FileService $fileService)
    {
        try {
            if ($request->user()->teacherProfile()->exists()) {
                return response()->json([
                    'message' => 'Profile already exists.',
                ], 409);
            }

            $data = $request->all();
            $data['user_id'] = $request->user()->id;

            if ($request->hasFile('image')) {
                $data['image'] = $fileService->upload($request->file('image'), 'uploads/profile-images');
            }

            $profile = new TeacherProfileResource(TeacherProfile::create($data));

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
     * Get Teacher profile details
     */
    public function show(TeacherProfile $teacher)
    {
        try {
            return response()->json([
                'profile' => new TeacherProfileResource(
                    $teacher->load('user')
                ),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    /**
     * Update Teacher profile
     */
    public function update(SaveTeacherProfileRequest $request, FileService $fileService)
    {
        try {
            $profile = $request->user()->teacherProfile;
            $data = $request->validated();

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
                'profile' => new TeacherProfileResource($profile->refresh()),
                'message' => 'Profile updated successfully.',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    /**
     * Delete teacher profile
     */
    public function destroy(TeacherProfile $teacher)
    {
        try {
            $teacher->delete();

            return response()->json([
                'message' => 'Teacher profile deleted successfully.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
            ], 500);
        }
    }
}
