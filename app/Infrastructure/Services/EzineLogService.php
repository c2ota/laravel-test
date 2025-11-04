<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\EzineLogServiceInterface;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use App\Consts\StepMailConsts;
use App\Consts\CommonConsts;
use App\Libraries\S3Util;

class EzineLogService implements EzineLogServiceInterface
{

	public function __construct()
	{
		// S3設定情報
		$this->s3_client_config = config('aws.s3_client');

		// S3クライアント生成
		$this->s3_client = new S3Client($this->s3_client_config);

		// バケット
		$this->stepmail_bucket = config('aws.ezine_bucket');
	}

	// accessDate: yymmddの文字列
    public function writeSendLog($userKey, $ezineId, $accessDate)
    {
		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$send_dir = StepMailConsts::DIR_EZINE_SEND;
		$track_key = "${track_dir}/${send_dir}/${ezineId}/${accessDate}/${userKey}";

        try {
            $r = $this->s3_client->putObject([
	            'Bucket' => $this->stepmail_bucket,
	            'Key' => $track_key,
				'Body' => ''
            ]);
        }
        catch (S3Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }
        catch (Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		return CommonConsts::RESULT_SUCCESS;
    }

	// accessDate: yymmddの文字列
    public function writeOpenLog($userKey, $ezineId, $accessDate)
    {
		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$open_dir = StepMailConsts::DIR_EZINE_OPEN;
		$track_key = "${track_dir}/${open_dir}/${ezineId}/${accessDate}/${userKey}";

        try {
            $r = $this->s3_client->putObject([
	            'Bucket' => $this->stepmail_bucket,
	            'Key' => $track_key,
				'Body' => ''
            ]);
        }
        catch (S3Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }
        catch (Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		return CommonConsts::RESULT_SUCCESS;
    }

	// accessDate: yymmddの文字列
    public function writeClickLog($userKey, $ezineId, $linkId, $accessDate)
    {
		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$click_dir = StepMailConsts::DIR_EZINE_CLICK;
		$track_key = "${track_dir}/${click_dir}/${ezineId}/${linkId}/${accessDate}/${userKey}";

        try {
            $r = $this->s3_client->putObject([
	            'Bucket' => $this->stepmail_bucket,
	            'Key' => $track_key,
				'Body' => ''
            ]);
        }
        catch (S3Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }
        catch (Exception $e) {
            logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		return CommonConsts::RESULT_SUCCESS;
    }

	// 送信数取得
    public function getSendCount($ezineId, $startDate, $endDate)
    {
		$allKeys = [];

		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$send_dir = StepMailConsts::DIR_EZINE_SEND;

	    // 日付の範囲
	    $start = new \DateTime($startDate);
	    $end   = new \DateTime($endDate);

	    // $endも含む
	    $end->modify('+1 day');

	    $interval = new \DateInterval('P1D'); // 1日刻み
	    $period   = new \DatePeriod($start, $interval, $end);


	    foreach ($period as $date) {
	        $dateStr = $date->format('Ymd'); // yyyymmdd 形式に変換

	        // 日付ごとにキーを検索
	        $track_key = "{$track_dir}/{$send_dir}/{$ezineId}/{$dateStr}";

	        $select_param_send = [
	            'Bucket' => $this->stepmail_bucket,
	            'Prefix' => $track_key,
	        ];

	        $key_list = S3Util::geKeyNameList($this->s3_client, $select_param_send);

	        // すべてのキーをまとめる
	        $allKeys = array_merge($allKeys, $key_list);
	    }

	    // 重複なしの数を返す
	    return count(array_unique($allKeys));
    }

	// 開封数取得
    public function getOpenCount($ezineId, $startDate, $endDate)
    {
		$allKeys = [];

		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$open_dir = StepMailConsts::DIR_EZINE_OPEN;

	    // 日付の範囲
	    $start = new \DateTime($startDate);
	    $end   = new \DateTime($endDate);

	    // $endも含む
	    $end->modify('+1 day');

	    $interval = new \DateInterval('P1D'); // 1日刻み
	    $period   = new \DatePeriod($start, $interval, $end);


	    foreach ($period as $date) {
	        $dateStr = $date->format('Ymd'); // yyyymmdd 形式に変換

	        // 日付ごとにキーを検索
	        $track_key = "{$track_dir}/{$open_dir}/{$ezineId}/{$dateStr}";

	        $select_param_send = [
	            'Bucket' => $this->stepmail_bucket,
	            'Prefix' => $track_key,
	        ];

	        $key_list = S3Util::geKeyNameList($this->s3_client, $select_param_send);

	        // すべてのキーをまとめる
	        $allKeys = array_merge($allKeys, $key_list);
	    }

	    // 重複なしの数を返す
	    return count(array_unique($allKeys));
    }

	// クリック数取得
    public function getClickCount($ezineId, $linkId, $startDate, $endDate)
    {
		$allKeys = [];

		$track_dir = StepMailConsts::DIR_EZINE_LOG;
		$click_dir = StepMailConsts::DIR_EZINE_CLICK;

	    // 日付の範囲
	    $start = new \DateTime($startDate);
	    $end   = new \DateTime($endDate);

	    // $endも含む
	    $end->modify('+1 day');

	    $interval = new \DateInterval('P1D'); // 1日刻み
	    $period   = new \DatePeriod($start, $interval, $end);

	    foreach ($period as $date) {
	        $dateStr = $date->format('Ymd'); // yyyymmdd 形式に変換

	        // 日付ごとにキーを検索
	        $track_key = "${track_dir}/${click_dir}/${ezineId}/${linkId}/{$dateStr}";

	        $select_param_send = [
	            'Bucket' => $this->stepmail_bucket,
	            'Prefix' => $track_key,
	        ];

	        $key_list = S3Util::geKeyNameList($this->s3_client, $select_param_send);

	        // すべてのキーをまとめる
	        $allKeys = array_merge($allKeys, $key_list);
	    }

	    // 重複なしの数を返す
	    return count(array_unique($allKeys));
    }

}
