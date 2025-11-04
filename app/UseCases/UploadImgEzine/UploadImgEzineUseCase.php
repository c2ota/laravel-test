<?php

namespace App\UseCases\UploadImgEzine;

use Illuminate\Support\Facades\File;
use App\Consts\CommonConsts;

class UploadImgEzineUseCase
{
	public function __construct(
	){
	}

	public function handle($file) {

		try {

			$filesize = $file->getSize();
			info($filesize);

			// ファイル名
			$img_filename = $file->getClientOriginalName();
			// 画像相対パスpublic/img/ezine/aaa.jpg
			$rel_img_path = $file->storeAs('public/img/ezine',  $img_filename);
			info($rel_img_path);

			// 画像絶対パス
			$ab_img_path = storage_path('app').'/'.$rel_img_path;
			info($ab_img_path);

			$url = asset('storage/img/ezine/'.$img_filename, true);
			info($url);

			// 成功
			$result = [
				'location' => $url, 
			];

	    } catch (\Throwable $e) {

			// エラー
			$result = [
				'error' => 'img upload error',
			];

	        // エラー内容をログに記録
	        logs()->error('img upload error:' . $e->getMessage());

	    }

		return $result;
	}


}
