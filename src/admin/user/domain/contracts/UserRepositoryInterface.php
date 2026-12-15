<?php

namespace src\admin\user\domain\contracts;

use src\admin\user\domain\entities\User;

interface UserRepositoryInterface
{
  public function findById(int $id): ?User;

  public function save(User $user): void;
}
