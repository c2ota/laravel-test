<?php

namespace App\Domain\Services;

interface EzineLogServiceInterface
{
    public function writeSendLog($userKey, $ezineId, $accessDate);
    public function writeOpenLog($userKey, $ezineId, $accessDate);
    public function writeClickLog($userKey, $ezineId, $linkId, $accessDate);

    public function getSendCount($ezineId, $startDate, $endDate);
    public function getOpenCount($ezineId, $startDate, $endDate);
    public function getClickCount($ezineId, $linkId, $startDate, $endDate);

}
