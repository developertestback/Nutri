<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nutrihaven_Exercise;

class NutrihavenExerciseController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'muscle_id' => 'sometimes|string',
            'tag' => 'sometimes|string',
        ]);

        $exercises = Nutrihaven_Exercise::query()
            ->when($request->has('muscle_id'), function ($query) use ($request) {
                $muscleIds = explode(',', $request->input('muscle_id'));
                return $query->whereHas('muscles', function ($query) use ($muscleIds) {
                    $query->whereIn('muscle.muscle_id', $muscleIds);
                });
            })
            ->when($request->has('tag'), function ($query) use ($request) {
                $tagNames = explode(',', $request->input('tag'));
                return $query->whereHas('tags', function ($query) use ($tagNames) {
                    $query->whereIn('tag_name', $tagNames);
                });
            })
            ->get();

        if ($exercises->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No exercise data found',
            ], 204);
        }

                return response()->json([

                    'status' => 'success',

                    'data' => $exercises,

                ], 200);

            }

        

            /**

             * Store a newly created resource in storage.

             */

            public function store(Request $request)

            {

                //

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

        