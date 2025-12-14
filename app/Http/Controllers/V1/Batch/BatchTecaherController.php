<?php

namespace App\Http\Controllers\V1\Batch;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Batch\StoreTeacherInBatch;
use App\Http\Resources\V1\BatchTeacherResource;
use App\Models\Batch;
use App\Models\TeacherProfile;
use Dedoc\Scramble\Attributes\Group;

#[Group('Batch')]
class BatchTecaherController extends Controller
{
    /**
     * Get all teachers in batch
     */
    public function index(Batch $batch)
    {
        return BatchTeacherResource::collection(
            $batch->with('teachers.user')->get()
        );
    }

    /**
     * Enroll a teacher in batch
     */
    public function store(StoreTeacherInBatch $request, Batch $batch)
    {
        $validated = $request->validated();

        // Current authenticated user belongs to same institute as the batch is in.
        if ($request->user()->instituteProfile()->id !== $batch->institute()->id) {
            return response()->json(['message' => 'You cannot perform this action.'], 400);
        }

        $batch->teachers()->attach($validated['id']);

        return response([
            'message' => 'Teacher added in batch',
        ]);
    }

    /**
     * Remove a teacher from a batch
     */
    public function destroy(TeacherProfile $id, Batch $batch)
    {
        $batch->students()->detach($id);

        return response([
            'message' => 'Teacher deleted in batch',
        ], 204);
    }
}
