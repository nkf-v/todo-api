<?php

namespace App\Http\Controllers;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\OrderValues;
use App\Application\Queries\Enums\SortValues;
use App\Application\Queries\Enums\StatusValues;
use App\Application\UseCases\Todo\CompleteUpdateTodo;
use App\Application\UseCases\Todo\CreateTodo;
use App\Application\UseCases\Todo\DeleteTodo;
use App\Application\UseCases\Todo\Dto\CompleteUpdateTodoParams;
use App\Application\UseCases\Todo\Dto\CreateTodoParams;
use App\Application\UseCases\Todo\Dto\DeleteTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoParams;
use App\Application\UseCases\Todo\Dto\GetTodoListParams;
use App\Application\UseCases\Todo\Dto\UpdateTodoParams;
use App\Application\UseCases\Todo\Exceptions\NotFoundTodoException;
use App\Application\UseCases\Todo\GetTodo;
use App\Application\UseCases\Todo\GetTodoList;
use App\Application\UseCases\Todo\UpdateTodo;
use App\Domain\Todo\Enums\Priority;
use App\Http\Requests\CompleteUpdateTodoRequest;
use App\Http\Requests\GetTodoListRequest;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Http\Resources\TodoResource;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TodoController extends Controller
{
    private const DEFAULT_PER_PAGE = 15;

    public function index(
        GetTodoListRequest $request,
        GetTodoList $getTodoList,
    ): JsonResponse
    {
        $userId = $request->user()->id;

        $priorityStr = trim($request->priority ?? '');

        $priority = [];
        if ($priorityStr !== '') {
            $priority = array_map(fn (string $value): Priority => Priority::from($value), explode(',', $priorityStr));
        }

        $search = trim($request->search ?? '');
        if ($search === '') {
            $search = null;
        }

        $sorts = $request->sort ?? [];
        $sorts = array_map(fn (string $value): SortValues => SortValues::from($value), $sorts);

        $orders = $request->order ?? [];
        $orders = array_map(fn (string $value): OrderValues => OrderValues::from($value), $orders);

        $todoList = $getTodoList->execute(new GetTodoListParams(
            userId: $userId,
            status: StatusValues::tryFrom($request->status ?? ''),
            priority: $priority,
            deadline: DeadlineValues::tryFrom($request->deadline ?? ''),
            search: $search,
            sorts: $sorts,
            orders: $orders,
        ));

        $perPage = $request->per_page ?? self::DEFAULT_PER_PAGE;
        $currentPage = Paginator::resolveCurrentPage();

        $paginated = new LengthAwarePaginator(
            $todoList->forPage($currentPage, $perPage),
            $todoList->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return response()->json([
            'data' => TodoResource::collection($paginated),
            'message' => 'Список задач успешно получен',
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
                'last_page' => $paginated->lastPage(),
                'from' => $paginated->firstItem(),
                'to' => $paginated->lastItem(),
            ],
        ]);
    }

    public function store(StoreTodoRequest $request, CreateTodo $createTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validated();

        $deadline = $validated['deadline'];
        $deadline = $deadline === null ? null : new CarbonImmutable($deadline);

        $todo = $createTodo->execute(new CreateTodoParams(
            userId: $userId,
            title: $validated['title'],
            isCompleted: $validated['is_completed'] ?? false,
            description: $validated['description'] ?? null,
            priority: Priority::tryFrom($validated['priority']) ?? Priority::Medium,
            deadline: $deadline,
        ));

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

    public function update(string $id, UpdateTodoRequest $request, UpdateTodo $updateTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validated();

        $deadline = $validated['deadline'] ?? null;
        $deadline = $deadline === null ? null : new CarbonImmutable($deadline);

        $priority = $validated['priority'] ?? null;
        $priority = $priority === null ? null : Priority::from($priority);

        try {
            $todo = $updateTodo->execute(new UpdateTodoParams(
                id: $id,
                userId: $userId,
                title: $request->json('title'),
                isCompleted: $request->json('is_completed'),
                description: $request->json('description'),
                priority: $priority,
                deadline: $deadline,
            ));
        } catch (NotFoundTodoException $e) {
            throw new NotFoundHttpException(previous: $e);
        }

        return response()->json([
            'data' => new TodoResource($todo),
            'message' => 'Задача успешно изменена'
        ]);
    }

    public function completeUpdate(string $id, CompleteUpdateTodoRequest $request, CompleteUpdateTodo $updateTodo): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validated();

        $deadline = $validated['deadline'];
        $deadline = $deadline === null ? null : new CarbonImmutable($deadline);

        try {
            $todo = $updateTodo->execute(new CompleteUpdateTodoParams(
                id: $id,
                userId: $userId,
                title: $request->json('title'),
                isCompleted: $request->json('is_completed'),
                description: $request->json('description'),
                priority: Priority::from($validated['priority']),
                deadline: $deadline,
            ));
        } catch (NotFoundTodoException $e) {
            throw new NotFoundHttpException(previous: $e);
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
        }

        return response()->json([
            'data' => null,
            'message' => 'Задача успешно удалена'
        ]);
    }
}
