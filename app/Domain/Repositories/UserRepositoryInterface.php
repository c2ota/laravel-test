<?php

namespace App\Domain\Repositories;

interface UserRepositoryInterface
{
    public function findByUserKey($userKey);

    public function findByUserId($userId);

    public function find($userId);

    public function updateExistStepMailAddress($userKey, $existStepMailAddress);

    public function updateEzineStatus($userKey, $ezineMailAddress, $ezineRecp);

    public function getEzineUsers();
}

