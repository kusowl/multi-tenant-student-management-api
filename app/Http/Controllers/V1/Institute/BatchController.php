<?php

namespace App\Http\Controllers\V1\Institute;

use App\Enums\BatchPermissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Institute\Batch\StoreBatchRequest;
use App\Http\Requests\V1\Institute\Batch\UpdateBatchRequest;
use App\Http\Resources\V1\BatchCollection;
use App\Http\Resources\V1\BatchResource;
use App\Models\Batch;
use App\Models\InstituteProfile;
use App\Utils\Huid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BatchController extends Controller
{
    /**
     * TODO: Have user permission
     */
    public function index(InstituteProfile $institute)
    {
        return new BatchCollection($institute->batches);
    }

    /**
     * Returns 422 if validation fail.
     * Returns InstituteProfileResource if student profile created successfully.
     */
    public function store(StoreBatchRequest $request, InstituteProfile $institute)
    {
        try {
            $data = $request->validated();
            $data['institute_profile_id'] = $institute->id;

            DB::beginTransaction();

            // generate batch code and code_number.
            // Code number is used to generate next batch code
            [$code, $codeNumber] = Huid::batchCode();
            $data['code'] = $code;
            $data['code_number'] = $codeNumber;

            // Create batch with relationship
            $batch = $institute->batches()->create($data);

            // create batch price entry for tracking
            $batch->batchPrices()->create([
                'price' => $data['current_price'],
                'recorded_at' => now(),
            ]);
            DB::commit();

            return new BatchResource($batch);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'message' => 'The batch could not be created due to server error',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(InstituteProfile $institute, Batch $batch)
    {
        if ($institute->id !== $batch->instituteProfile->id) {
            return response()->json([
                'message' => 'This action is prohibited',
            ], 403);
        }

        return new BatchResource($batch);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBatchRequest $request, Batch $batch)
    {
        $data = $request->validated();

        try {
            // Update price history if price is changed
            DB::beginTransaction();
            if ($data['current_price'] !== $batch->current_price) {
                $batch->batchPrices()->create([
                    'price' => $data['current_price'],
                    'recorded_at' => now(),
                ]);
            }

            $batch->update($data);
            $batch->refresh();

            DB::commit();

            return new BatchResource($batch);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'message' => 'The batch could not be updated due to server error',
            ], 500);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InstituteProfile $institute, Batch $batch)
    {
        $user = Auth::user();
        if (
            ! ($user->hasPermissionTo(BatchPermissions::DeleteBatch)) ||
             ($user->instituteProfile->id !== $batch->instituteProfile->id) ||
             ($user->instituteProfile->id !== $institute->id)
        ) {
            return response()->json([
                'message' => 'This action is prohibited',
            ], 403);
        }

        $batch->delete();

        return response()->noContent();
    }
}
