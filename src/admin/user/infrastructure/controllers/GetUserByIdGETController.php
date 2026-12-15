<?php

namespace Src\admin\user\infrastructure\controllers;

use App\Http\Controllers\Controller;
use src\admin\user\application\GetUserByIdUseCase;
use src\admin\user\infrastructure\repositories\EloquentUserRepository;

final class GetUserByIdGETController extends Controller { 

  public function index($id)
  {
    $eloquentUserRepository = new EloquentUserRepository();
    $getUserByIdUseCase = new GetUserByIdUseCase($eloquentUserRepository);
    $user = $getUserByIdUseCase($id);

    return response()->json([
      'success' => true,
      'data' => $user,
      'message' => 'success'
    ]);
  }
}