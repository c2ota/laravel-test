<?php

namespace App\UseCases\SendTestEzineTemplate;


use App\Consts\CommonConsts;
use App\Consts\StepMailConsts;
use App\Libraries\CommonUtil;
use App\Models\EzineTemplate;
use App\Models\EzineMailLink;
use App\Mail\TestMailEzine;
use Illuminate\Support\Facades\Mail;
use Swift_TransportException;

class SendTestEzineTemplateUseCase
{
	public function __construct(
	){
	}

	public function handle($params) {

		// imgタグのsrcを書き換える
		$replaceResult = CommonUtil::replaceImgSrc($params['editor'], function($src) {
		    return url(CommonUtil::normalizePath($src));
		});

		$newText = $replaceResult['html'];

		// HTML内のaタグ hrefを{link_n}に置換し、元のリンクと置換後リンクを返す
		$replaceResult = CommonUtil::replaceLinksInHtml($newText);

		// 置換後のHTML
		$newText = $replaceResult['html'];

		$before_links = array_column($replaceResult['links'], 'before');

		$send_date = sprintf('%04d-%02d-%02d %02d:00:00', 
			$params['year'], $params['month'], $params['day'], $params['time']);
		$now = date('Y-m-d H:i:s');

		$templateMail = new EzineTemplate([
			'title' => $params['subject'],
			'context' => $newText,
			'send_date' => $send_date,
	        'created_at' => $now,
	        'updated_at' => $now,
		]);

		// メールを送信する
		try {
			Mail::to($params['test_email'])->send(new TestMailEzine($templateMail, $before_links));
		} catch (Swift_TransportException $e) {
		    // メール送信に失敗した場合
		    logger()->error('メール送信エラー: ' . $e->getMessage());
			return CommonConsts::RESULT_ERROR;
		} catch (\Exception $e) {
		    // その他の例外
		    logger()->error('予期せぬエラー: ' . $e->getMessage());
			return CommonConsts::RESULT_ERROR;
		}

		return CommonConsts::RESULT_SUCCESS;

	}


}
