<?php

namespace App\Http\Controllers\V1\Institute;

use App\Enums\BatchPermissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Institute\Batch\StoreBatchRequest;
use App\Http\Requests\V1\Institute\Batch\UpdateBatchRequest;
use App\Http\Resources\V1\BatchResource;
use App\Models\Batch;
use App\Models\InstituteProfile;
use App\Services\V1\HuidService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class BatchController extends Controller
{
    /**
     * List all batches under an institute
     */
    public function index(InstituteProfile $institute)
    {
        // @internal TODO:Check user permission

        return BatchResource::collection($institute->batches);
    }

    /**
     * Create a batch under institute
     */
    public function store(StoreBatchRequest $request, InstituteProfile $institute, HuidService $huidService)
    {
        try {
            $data = $request->validated();
            $data['institute_profile_id'] = $institute->id;

            DB::beginTransaction();

            // generate batch code and code_number.
            // Code number is used to generate next batch code
            [$code, $codeNumber] = $huidService->batchCode();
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
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'message' => 'The batch could not be created due to server error',
            ], 500);
        }
    }

    /**
     * Show batch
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
     * Update batch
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

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'message' => 'The batch could not be updated due to server error',
            ], 500);
        }

    }

    /**
     * Delete batch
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
