<?php

namespace App\Http\Controllers;

use App\Application\UseCases\User\Dto\UserRegisterParams;
use App\Application\UseCases\User\Exceptions\FailedRegisterUserException;
use App\Application\UseCases\User\UserRegister;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class AuthController extends Controller
{
    public function register(Request $request, UserRegister $userRegister): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:6'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        try {
            $result = $userRegister->execute(new UserRegisterParams(
                email: $request->email,
                password: $request->password,
            ));
        } catch (FailedRegisterUserException $e) {
            throw new UnprocessableEntityHttpException(previous: $e);
        }

        return new JsonResponse(
            data: [
                'message' => 'Регистрация прошла успешно',
                'token_type' => 'Bearer',
            ] + $result->toArray(),
            status: Response::HTTP_CREATED,
        );
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // TODO вынести в отдельный класс
        if (!Auth::attempt($request->only('email', 'password'))) {
            throw new UnauthorizedHttpException('');
        }

        // TODO перенести в репозиторий
        $user = User::query()
            ->where('email', $request->email)
            ->firstOrFail();

        // TODO перенести в enum или в конфиг
        $token = $user->createToken('auth_token');

        return response()->json([
            'message' => 'Вход успешно выполнен',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
            ],
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Вы успешно разлогинись'
        ]);
    }
}
