<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\EzineRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Consts\CommonConsts;
use App\Consts\StepMailConsts;
use App\Models\EzineTemplate;
use App\Models\EzineMailLink;
use App\Domain\Entities\Ezine as EzineEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class EzineRepository implements EzineRepositoryInterface
{
	public function create($params)
	{
		$result = [
			'code'=>CommonConsts::RESULT_ERROR,
			'ezine_id'=>null,
		];

		$requiredKeys = ['title','context','send_date','created_at','updated_at', 'links'];

	    foreach ($requiredKeys as $key) {
	        if (!array_key_exists($key, $params)) {
				return $result;
	        }
	    }

		// メルマガを登録する
		$ezine_id = null;
		try {
			// トランザクション
			DB::beginTransaction();

		    $template = EzineTemplate::create([
		        'title' => $params['title'],
		        'context' => $params['context'],
		        'send_date' => $params['send_date'],
                'sended' => StepMailConsts::EZINE_SENDED_STATUS_RESERVED,
		        'created_at' => $params['created_at'],
		        'updated_at' => $params['updated_at'],
		    ]);
		    $ezine_id = $template->id;

			// メルマガのリンクを登録する
			foreach ($params['links'] as $ls) {
				//info($ls['after']);
			    EzineMailLink::create([
			        'ezine_template_id' => $ezine_id,
			        'link_url' => $ls['before'],
			        'description' => '',
			    ]);
			}

			// コミット
			DB::commit();

		}
		catch (\Exception $e) {
			// ロールバック
			DB::rollBack();
			// エラーログ
			logs()->error($e->getMessage());
			return $result;
		}

		[$result['code'], $result['ezine_id']] = [CommonConsts::RESULT_SUCCESS, $ezine_id];

		return $result;

	}

    public function findEzineById($id)
    {
		return DB::table('ezine_template')->where('id', $id)->get();
	}

    public function findLinkById($id)
    {
		return EzineTemplate::with('mailLinks')->findOrFail($id);
	}

    public function getAll($perPage = 10)
    {

		$paginator = EzineTemplate::with('mailLinks')->paginate($perPage);

        // Entity にマッピングする
        $items = $paginator->getCollection()->map(function ($m) {
            return new EzineEntity($m->id, $m->title, $m->context, $m->send_date, $m->mailLinks);
        });

        // マッピングした Collection を Paginator に差し替え
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            ['path' => request()->url(), 'query' => request()->query()]
        );

	}

	public function findWithLinks($id)
	{
		return EzineTemplate::with('mailLinks')->findOrFail($id);
	}

    public function update($id, $data)
    {
        $ezine = EzineTemplate::find($id);
        if (!$ezine) {
			return CommonConsts::RESULT_ERROR;
        }

		try {
			// トランザクション
			DB::beginTransaction();

			$ezine->update([
                'title'     => $data['title'],
                'context'   => $data['context'],
                'send_date' => $data['send_date'],
                'sended' => StepMailConsts::EZINE_SENDED_STATUS_RESERVED,
                'updated_at' => $data['updated_at'],
			]);

			// 既存の MailLink を削除
			$ezine->mailLinks()->delete();

			// メルマガのリンクを登録する
			foreach ($data['links'] as $ls) {
//				print($ls['after']);
			    EzineMailLink::create([
			        'ezine_template_id' => $id,
			        'link_url' => $ls['before'],
			        'description' => '',
			    ]);
			}

			// コミット
			DB::commit();

		}
		catch (\Exception $e) {
			// ロールバック
			DB::rollBack();
			// エラーログ
			logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
		}

		return CommonConsts::RESULT_SUCCESS;

    }


	public function findUnsent()
	{
	    $now = now();

	    // 配信予定時刻が過ぎた & 未実行 & 未キャンセルのメルマガを取得
	    $mails = EzineTemplate::where('send_date', '<=', $now)
	                  ->where('sended', StepMailConsts::EZINE_SENDED_STATUS_RESERVED)
	                  ->get();

		return $mails;
	}


	public function updateSended($id, $sended)
	{
        $ezine = EzineTemplate::find($id);
        if (!$ezine) {
			return CommonConsts::RESULT_ERROR;
        }

		try {
			// トランザクション
			DB::beginTransaction();

			$ezine->update([
                'sended'     => $sended,
                'updated_at' => date('Y-m-d H:i:s'),
			]);

			// コミット
			DB::commit();

		}
		catch (\Exception $e) {
			// ロールバック
			DB::rollBack();
			// エラーログ
			logs()->error($e->getMessage());
			return CommonConsts::RESULT_ERROR;
		}

		return CommonConsts::RESULT_SUCCESS;

	}


    public function getSent($days = 2)
    {
    	// 送信日から 2日目が終わるまで
		$records = EzineTemplate::with('mailLinks')
		    ->where('send_date', '<', Carbon::now())
		    ->where('send_date', '>=', Carbon::now()->subDays($days))
		    ->where('sended', '=', StepMailConsts::EZINE_SENDED_STATUS_SENDED)
		    ->get();

		return $records;
	}
}


