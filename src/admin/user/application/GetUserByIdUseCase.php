<?php

namespace src\admin\user\application;

use src\admin\user\domain\contracts\UserRepositoryInterface;

class GetUserByIdUseCase
{
  private UserRepositoryInterface $userRepository;

  public function __construct(UserRepositoryInterface $userRepository)
  {
    $this->userRepository = $userRepository;
  }

  public function __invoke(int $id)
  {
    $this->userRepository->findById($id);
  }
}