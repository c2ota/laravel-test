<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\EzineDispatchServiceInterface;
use Carbon\Carbon;
use App\Jobs\SendEzineJob;

class EzineDispatchService implements EzineDispatchServiceInterface
{

	public function __construct()
	{
	}

	public function makeSendDispatchJob($params)
	{
		// 予約日時にメルマガ送信実行
		// 送信ジョブの登録
		//SendEzineJob::dispatch($registJob)->delay(now()->addSeconds(2));
		return new SendEzineJob((object) $params);
	}

}
