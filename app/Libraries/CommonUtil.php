<?php

namespace App\Libraries;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;
use App\Consts\CommonConsts;

use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class CommonUtil
{
	public static function cleanDirFiles($dir) {

		// ディレクトリが存在するか確認
		if (File::exists($dir)) {
			// ディレクトリ内のファイルをすべて削除
			File::cleanDirectory($dir);
		}
	}

	public static function processCheckAndBoot($processName, $command) {

	    $process = new Process(['bash', '-c', "ps aux | grep \"$processName\" | grep -v grep"]);
	    $process->run();
	    if (!$process->isSuccessful()) {
			// プロセスがないときコマンド実行
			exec($command);
			logs()->info("no process, exec command.");
	    }

	}

	public static function writeUserInfoCache($user_key, $attrs) {
		// キャッシュがない時は基本ない

		// S3設定情報
		$s3_client_config = config('aws.s3_client');
		// S3クライアント生成
        $s3_client = new S3Client($s3_client_config);
		// バケット
        $member_info_bucket = config('aws.member_info_bucket');

		// 存在チェック
		$info_key = $user_key;
		if (!$s3_client->doesObjectExist($member_info_bucket, $info_key)) {
			logs()->error("no member info file. [$info_key]");
			return CommonConsts::RESULT_ERROR;
		}

        // 取得設定
        $object_config = [
            'Bucket' => $member_info_bucket,
            'Key' => $info_key
        ];

		$content = null;
        try {
            $r = $s3_client->getObject($object_config);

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
            'Bucket' => $member_info_bucket,
            'Key' => $info_key,
            'Body' => json_encode($content)
        ];

        try {
            $r = $s3_client->putObject($write_params);
        }
        catch (S3Exception $e) {
			logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
        }

		return CommonConsts::RESULT_SUCCESS;

	}

	// パスの../を取り除く
	// 前　../../storage/img/ezine/after.png
	// 後　/storage/img/ezine/after.png
	public static function normalizePath($path)
	{
	    // 絶対URLの場合はそのまま返す
	    if (preg_match('#^https?://#', $path)) {
	        return $path;
	    }

	    $segments = explode('/', $path);
	    $resolved = [];

	    foreach ($segments as $segment) {
	        if ($segment === '' || $segment === '.') {
	            continue;
	        }
	        if ($segment === '..') {
	            array_pop($resolved);
	        } else {
	            $resolved[] = $segment;
	        }
	    }

	    return '/' . implode('/', $resolved);
	}

	// DB保存用にパスを変換する
	public static function foramtSavePath($path)
	{
	    // URLのときはホスト部分を取り除く
	    if (preg_match('#^https?://#', $path)) {
	        $parts = parse_url($path);
	        $path = $parts['path'] ?? '/';
	    }

	    $segments = explode('/', $path);
	    $resolved = [];

	    foreach ($segments as $segment) {
	        if ($segment === '' || $segment === '.') {
	            continue;
	        }
	        if ($segment === '..') {
	            array_pop($resolved);
	        } else {
	            $resolved[] = $segment;
	        }
	    }
	
	    return '/' . implode('/', $resolved);
	}

	// imgタグのsrcを置換する
	public static function replaceImgSrc($html, callable $srcReplacer) {

		$replacedSrcs = [];

	    $newHtml = preg_replace_callback(
	        '/<img\s[^>]*src=["\']([^"\']+)["\'][^>]*>/i',
	        function ($matches) use ($srcReplacer, &$replacedSrcs) {
	            $originalSrc = $matches[1];
	            $newSrc = $srcReplacer($originalSrc);
	            $replacedSrcs[] = ['original' => $originalSrc, 'new' => $newSrc];
	            return str_replace($originalSrc, $newSrc, $matches[0]);
	        },
	        $html
	    );

	    return [
	        'html' => $newHtml,
	        'replacedSrcs' => $replacedSrcs,
	    ];

	}

	// HTML 内の a タグ href を {link_n} に置換し、元のリンクと置換後リンクを返す
	public static function replaceLinksInHtml($html) {

	    $counter = 1;
	    $links = [];

	    // 正規表現で href 属性を抽出
	    $resultHtml = preg_replace_callback(
	        '/<a\s+[^>]*href\s*=\s*(["\'])(.*?)\1/i',
	        function ($matches) use (&$links, &$counter) {
	            $originalHref = $matches[2];
	            $placeholderHref = '{link_' . $counter . '}';

	    		$links[] = ['before'=>$originalHref, 'after'=>$placeholderHref ];
	            $counter++;

	            // href の値だけ置換
	            return str_replace($originalHref, $placeholderHref, $matches[0]);
	        },
	        $html
	    );

	    return [
	        'html' => $resultHtml,
	        'links' => $links,
	    ];

	}


}
