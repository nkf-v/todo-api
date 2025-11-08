<?php

namespace App\Http\Controllers;

use App\Application\UseCases\Todo\CreateTodo;
use App\Application\UseCases\Todo\DeleteTodo;
use App\Application\UseCases\Todo\Dto\CreateTodoParams;
use App\Application\UseCases\Todo\Dto\DeleteTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\TodoListParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\FailedCreateTodoException;
use App\Application\UseCases\Todo\Exceptions\FailedDeleteTodoException;
use App\Application\UseCases\Todo\Exceptions\FailedUpdateTodoException;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Application\UseCases\Todo\Exceptions\NothingUpdateTodoException;
use App\Application\UseCases\Todo\GetTodo;
use App\Application\UseCases\Todo\GetTodoList;
use App\Application\UseCases\Todo\UpdateTodo;
use App\Http\Resources\TodoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class TodoController extends Controller
{
    public function index(Request $request, GetTodoList $getTodoList): JsonResponse
    {
        $userId = $request->user()->id;

        $totoList = $getTodoList->execute(new TodoListParams(
            userId: $userId,
        ));

        return response()->json([
            'data' => TodoResource::collection($totoList),
            'message' => 'Список задач успешно получен'
        ]);
    }

    public function store(Request $request, CreateTodo $createTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $validator = Validator::make($request->only([
            'title',
            'is_completed',
        ]), [
            'title' => ['required', 'string', 'max:255'],
            'is_completed' => ['boolean'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        try {
            $todo = $createTodo->execute(new CreateTodoParams(
                userId: $userId,
                title: (string)$request->json('title'),
                isCompleted: (bool)$request->json('is_completed', false),
            ));
        } catch (FailedCreateTodoException $e) {
            throw new UnprocessableEntityHttpException(previous: $e);
        }

        return response()->json([
            'data' => new TodoResource($todo),
            'message' => 'Задача успешно создана'
        ], Response::HTTP_CREATED);
    }

    public function show(string $id, Request $request, GetTodo $getTodo): JsonResponse
    {
        try {
            $todo = $getTodo->execute(new GetTodoParams(
                id: $id,
                userId: $request->user()->id,
            ));
        } catch (NotFoundTodoException $e) {
            throw new NotFoundHttpException(previous: $e);
        }

        return response()->json([
            'data' => new TodoResource($todo),
            'message' => 'Задача успешно получена'
        ]);
    }

    public function update(string $id, Request $request, UpdateTodo $updateTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $validator = Validator::make($request->only([
            'title',
            'is_completed',
        ]), [
            'title' => ['string', 'max:255', 'nullable'],
            'is_completed' => ['boolean', 'nullable'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        try {
            $todo = $updateTodo->execute(new UpdateTodoParams(
                id: (int)$id,
                userId: $userId,
                title: $request->json('title'),
                isCompleted: $request->json('is_completed'),
            ));
        } catch (NotFoundTodoException $e) {
            throw new NotFoundHttpException(previous: $e);
        } catch (NothingUpdateTodoException | FailedUpdateTodoException $e) {
            throw new UnprocessableEntityHttpException(previous: $e);
        }

        return response()->json([
            'data' => new TodoResource($todo),
            'message' => 'Задача успешно изменена'
        ]);
    }

    public function destroy(string $id, Request $request, DeleteTodo $deleteTodo): JsonResponse
    {
        $userId = $request->user()->id;

        try {
            $deleteTodo->execute(new DeleteTodoParams(
                id: $id,
                userId: $userId,
            ));
        } catch (NotFoundTodoException $e) {
            throw new NotFoundHttpException(previous: $e);
        } catch (FailedDeleteTodoException $e) {
            throw new UnprocessableEntityHttpException(previous: $e);
        }

        return response()->json([
            'data' => null,
            'message' => 'Задача успешно удалена'
        ]);
    }
}
