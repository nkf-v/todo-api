<?php

namespace App\Http\Controllers;

use App\Application\UseCases\Todo\StatsTodo;
use App\Http\Resources\TodoStatsResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoStatsController extends Controller
{
    public function __invoke(Request $request, StatsTodo $statsTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $statsResult = $statsTodo->execute($userId);

        return response()->json([
            'data' => new TodoStatsResource($statsResult),
            'message' => 'Статистика по задачам успешно получена',
        ]);
    }
}
