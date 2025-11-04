<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\EzineTrackLinkGenerateServiceInterface;
use Carbon\Carbon;
use App\Jobs\SendEzineJob;

class EzineTrackLinkGenerateService implements EzineTrackLinkGenerateServiceInterface
{

	public function __construct()
	{
	}

    public function generate($ezineId, $linkId, $userKey)
	{
        // route() にパラメータを渡す
        $trackingUrl = route('ezine.click', [
            'id' => $userKey,
            'm'  => $ezineId,
            'l'  => $linkId,
        ]);

        // 例: http://your-app.test/ec/123/45/678
        return $trackingUrl;

	}

}
