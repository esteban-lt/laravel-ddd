<?php

namespace src\admin\user\infrastructure\repositories;

use App\Models\User as EloquentUser;
use src\admin\user\domain\contracts\UserRepositoryInterface;
use src\admin\user\domain\entities\User;
use src\admin\user\domain\value_objects\UserEmail;
use src\admin\user\domain\value_objects\UserName;

class EloquentUserRepository implements UserRepositoryInterface
{
  public function findById(int $id): ?User
  {
    $user = EloquentUser::findOrFail($id);

    return new User(
      $user->id, 
      new UserName($user->name), 
      new UserEmail($user->email)
    );
  }

  public function save(User $user): void
  {
    EloquentUser::updateOrCreate(
      ['id' => $user->id()],
      ['name' => $user->name()->value()],
      ['email' => $user->email()->value()]
    );
  }
}
