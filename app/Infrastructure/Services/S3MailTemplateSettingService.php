<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\MailTemplateSettingServiceInterface;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use App\Consts\StepMailConsts;

class S3MailTemplateSettingService implements MailTemplateSettingServiceInterface
{
	private $s3_client_config;
	private $s3_client;
	private $stepmail_bucket;

	public function __construct()
	{
		// S3設定情報
		$this->s3_client_config = config('aws.s3_client');

		// S3クライアント生成
		$this->s3_client = new S3Client($this->s3_client_config);

		// バケット
		$this->stepmail_bucket = config('aws.exsit_stepmail_bucket');
	}

	public function getSettingsFromS3($tplId, $name)
	{
        // 取得設定
        $object_config = [
            'Bucket' => $this->stepmail_bucket,
            'Key' => StepMailConsts::DIR_MAIL_TEMPLATE . "/${tplId}/" . $name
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
        }

		return $content;
	}

    public function isRegistedStepMailFromS3($registedKey)
    {

		$exist = false;

		// メール登録済みかどうか確認する
		if ($this->s3_client->doesObjectExist($this->stepmail_bucket, $registedKey)) {
			$exist = true;
		}

		return $exist;
	}


}










