<?php

namespace App\Domain\Services;

interface EzineTrackLinkGenerateServiceInterface
{
    public function generate($ezineId, $linkId, $userKey);
}
