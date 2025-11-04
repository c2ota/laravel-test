<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\EzineSummaryRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Consts\CommonConsts;
use App\Consts\StepMailConsts;
use App\Models\EzineSummary;
use App\Models\EzineLinkStatistics;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class EzineSummaryRepository implements EzineSummaryRepositoryInterface
{
	public function create($params)
	{
		$result = [
			'code'=>CommonConsts::RESULT_ERROR,
			'summary_id'=>null,
		];

		$requiredKeys = ['ezine_template_id','delivered_count','opened_count','aggregate_date','created_at','updated_at', 'links'];

	    foreach ($requiredKeys as $key) {
	        if (!array_key_exists($key, $params)) {
				return $result;
	        }
	    }

		// サマリーを登録する
		$summary_id = null;
		try {
			// トランザクション
			DB::beginTransaction();

		    $summary = EzineSummary::create([
		        'ezine_template_id' => $params['ezine_template_id'],
		        'delivered_count' => $params['delivered_count'],
		        'opened_count' => $params['opened_count'],
		        'clicked_count' => array_sum(array_column($params['links'], 'clicked_count')),
		        'aggregate_date' => $params['aggregate_date'],
		        'created_at' => $params['created_at'],
		        'updated_at' => $params['updated_at'],
		    ]);
		    $summary_id = $summary->id;

			// サマリーのリンクを登録する
			foreach ($params['links'] as $ls) {
				//info($ls['after']);
			    EzineLinkStatistics::create([
			        'ezine_summary_id' => $summary_id,
			        'ezine_mail_link_id' => $ls['ezine_mail_link_id'],
			        'ezine_template_id' => $params['ezine_template_id'],
			        'clicked_count' => $ls['clicked_count'],
			        'created_at' => $params['created_at'],
			        'updated_at' => $params['updated_at'],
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

		[$result['code'], $result['summary_id']] = [CommonConsts::RESULT_SUCCESS, $summary_id];

		return $result;

	}

}


