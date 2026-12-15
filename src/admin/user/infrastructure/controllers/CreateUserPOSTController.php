<?php

namespace src\admin\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use src\admin\user\application\CreateUserUseCase;
use src\admin\user\application\GetUserByIdUseCase;
use src\admin\user\infrastructure\repositories\EloquentUserRepository;
use src\admin\user\infrastructure\validators\CreateUserRequest;


final class CreateUserPOSTController extends Controller { 

  private CreateUserUseCase $createUser;
  private GetUserByIdUseCase $getUserById;

  public function __construct(CreateUserUseCase $createUser, GetUserByIdUseCase $getUserById)
  {
    $this->createUser = $createUser;
    $this->getUserById = $getUserById;
  }

  public function store(CreateUserRequest $request)
  {
    $user = $this->createUser->execute($request->id, $request->name, $request->email);
    return response()->json("success");
  }

  public function show($id)
  {
    $user = $this->getUserById($id);
    return response()->json($user);
  }
  
}