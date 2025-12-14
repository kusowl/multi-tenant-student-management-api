<?php

namespace App\Http\Controllers\V1\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Profile\SaveStudentProfileRequest;
use App\Http\Resources\V1\StudentProfileResource;
use App\Models\StudentProfile;
use App\Services\V1\FileService;
use Dedoc\Scramble\Attributes\ExcludeRouteFromDocs;
use Dedoc\Scramble\Attributes\Group;

#[Group('Student')]
class StudentProfileController extends Controller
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
     * Complete Student profile
     */
    public function store(SaveStudentProfileRequest $request, FileService $fileService)
    {
        try {

            if ($request->user()->studentProfile()->exists()) {
                return response()->json([
                    'message' => 'Profile already exists. You can only have one student profile.',
                ], 409);
            }

            $data = $request->all();
            $data['user_id'] = $request->user()->id;

            if ($request->hasFile('image')) {
                $data['image'] = $fileService->upload($request->file('image'), 'uploads/profile-images');
            }

            $studentProfile = new StudentProfileResource(StudentProfile::create($data));

            return response()->json([
                'profile' => $studentProfile,
                'message' => 'Profile created successfully.',
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong when creating student profile',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Student profile details
     */
    public function show(StudentProfile $student)
    {
        try {
            return response()->json([
                'profile' => new StudentProfileResource(
                    $student->load('user')
                ),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update Student profile
     */
    public function update(SaveStudentProfileRequest $request, FileService $fileService)
    {
        try {
            $profile = $request->user()->studentProfile;
            $data = $request->validated();

            // TODO: make it a trait
            // If user is deleting existing image
            if ($profile->image != null && ! $request->hasFile('image')) {
                $fileService->delete($profile->image);
                $data['image'] = null;
            }

            if ($request->hasFile('image')) {
                // If user is updating the image then delete the existing image file, else user is uploading image for first time
                if ($profile->image != null) {
                    $fileService->delete($profile->image);
                }
                $data['image'] = $fileService->upload($request->file('image'), 'uploads/profile-images');
            }

            $profile->update($data);

            return response()->json([
                'profile' => new StudentProfileResource($profile->refresh()),
                'message' => 'Profile updated successfully.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something gone wrong',
            ], 500);
        }

    }

    /**
     * Delete student profile
     */
    public function destroy(StudentProfile $student)
    {
        try {
            $student->delete();

            return response()->json([
                'message' => 'Student profile deleted successfully.',
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Something went wrong.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
