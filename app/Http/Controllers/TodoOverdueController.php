<?php

namespace App\Http\Controllers;

use App\Application\UseCases\Todo\OverdueTodo;
use App\Http\Resources\TodoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoOverdueController extends Controller
{
    public function __invoke(Request $request, OverdueTodo $overdueTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $todoList = $overdueTodo->execute($userId);

        return response()->json([
            'data' => TodoResource::collection($todoList),
            'message' => 'Список просроченных задач успешно получен',
        ]);
    }
}
