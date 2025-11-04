<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use App\Consts\CommonConsts;
use App\UseCases\UploadImgEzine\UploadImgEzineUseCase;
use App\UseCases\SendTestEzineTemplate\SendTestEzineTemplateUseCase;
use App\Libraries\CommonUtil;

class EzineController extends Controller
{

	private $uploadImgEzineUseCase;
	private $sendTestEzineTemplateUseCase;

	public function __construct(UploadImgEzineUseCase $uploadImgEzineUseCase,
		SendTestEzineTemplateUseCase $sendTestEzineTemplateUseCase) {
		$this->uploadImgEzineUseCase = $uploadImgEzineUseCase;
		$this->sendTestEzineTemplateUseCase = $sendTestEzineTemplateUseCase;
	}

    public function uploadImg (Request $request) 
    {
		$rules = [
	        'file' => 'required|image|max:10000|mimes:jpeg,png,jpg',
		];

		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {
	        logs()->error($validator->errors()->toArray());
			// 終了する
			exit;
		}

		$result = $this->uploadImgEzineUseCase->handle($request->file('file'));

		return response()->json($result, 200);

    }


    public function testsend (Request $request) 
    {

		$params = $request->all();

		info(print_r($params, true));

		$r = $this->sendTestEzineTemplateUseCase->handle($request->all());
		if ($r == CommonConsts::RESULT_SUCCESS) {
			$status = 0;
		}
		else {
			$status = 1;
		}

        return response()->json([
            'status' => $status,
            'message' => '',
        ]);
	}

}
