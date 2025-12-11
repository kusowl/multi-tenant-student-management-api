<?php

namespace App\Http\Controllers\V1\Batch;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Batch\StoreStudentInBatch;
use App\Http\Resources\V1\BatchStudentResource;
use App\Models\Batch;
use App\Models\StudentProfile;
use Dedoc\Scramble\Attributes\Group;

#[Group('Batch')]
class BatchStudentController extends Controller
{
    /**
     * Get all students in batch
     */
    public function index(Batch $batch)
    {
        /**
         * Eager load student and user relationship
         */

        return BatchStudentResource::collection(
            $batch->with('student.user')->get()
        );
    }

    /**
     * Enroll a student in batch
     */
    public function store(StoreStudentInBatch $request, Batch $batch)
    {
        $validated = $request->validated();

        // Current authenticated user belongs to same institute as the batch is in.
        if ($request->user()->instituteProfile()->id !== $batch->instituteProfile()->id) {
            return response()->json(['message' => 'You cannot perform this action.'], 400);
        }

        $batch->students()->attach($validated['id']);

        return response([
            'message' => 'Student added in batch',
        ]);
    }

    /**
     * Remove a student from batch
     */
    public function destroy(StudentProfile $id, Batch $batch)
    {
        $batch->students()->detach($id);

        return response([
            'message' => 'Student deleted in batch',
        ], 204);
    }
}
