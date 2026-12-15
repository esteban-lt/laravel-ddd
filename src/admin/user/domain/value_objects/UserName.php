<?php

namespace src\admin\user\domain\value_objects;

use InvalidArgumentException;

class UserName
{
  private string $name;

  public function __construct(string $name)
  {
    if (strlen(string: $name < 3))
    {
      throw new InvalidArgumentException("Username must be at least 3 characters long");
    }

    $this->name = $name;
  }

  public function value(): string
  {
    return $this->name;
  }
}
