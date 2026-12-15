<?php

namespace src\admin\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use src\admin\user\application\CreateUserUseCase;
use src\admin\user\infrastructure\repositories\EloquentUserRepository;
use src\admin\user\infrastructure\validators\CreateUserRequest;

final class UserController extends Controller { 

  public function index(CreateUserRequest $request) { 
    $eloquentUserRepository = new EloquentUserRepository();
    $createUserUseCase = new CreateUserUseCase($eloquentUserRepository);
    $createUserUseCase->execute($request->id, $request->name, $request->email);
  }
  
}