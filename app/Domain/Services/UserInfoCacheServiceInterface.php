<?php

namespace App\Domain\Services;

interface UserInfoCacheServiceInterface
{
    public function update($userKey, $attrs);
}
