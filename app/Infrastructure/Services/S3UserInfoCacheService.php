<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\UserInfoCacheServiceInterface;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use App\Consts\CommonConsts;

class S3UserInfoCacheService implements UserInfoCacheServiceInterface
{
	private $s3_client_config;
	private $s3_client;
	private $bucket;

	public function __construct()
	{
		// S3設定情報
		$this->s3_client_config = config('aws.s3_client');

		// S3クライアント生成
		$this->s3_client = new S3Client($this->s3_client_config);

		// バケット
		$this->bucket = config('aws.member_info_bucket');
	}

	public function update($userKey, $attrs)
	{
		// キャッシュがない時は基本ない
		// 存在チェック
		$info_key = $userKey;
		if (!$this->s3_client->doesObjectExist($this->bucket, $info_key)) {
			logs()->error("no member info file. [$info_key]");
			return CommonConsts::RESULT_ERROR;
		}

        // 取得設定
        $object_config = [
            'Bucket' => $this->bucket,
            'Key' => $info_key
        ];

		$content = null;
        try {
            $r = $this->s3_client->getObject($object_config);

            $r['Body']->rewind();
            $body = $r['Body']->read($r['ContentLength']);
            $content = json_decode($body, true);

            $r = null;
        }
        catch (\S3Exception $e) {
			logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		foreach ($attrs as $k => $v) {
			$content[$k] = $v;
		}

		// 出力
        $write_params = [
            'Bucket' => $this->bucket,
            'Key' => $info_key,
            'Body' => json_encode($content)
        ];

        try {
            $r = $this->s3_client->putObject($write_params);
        }
        catch (S3Exception $e) {
			logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		return CommonConsts::RESULT_SUCCESS;
	}

}










