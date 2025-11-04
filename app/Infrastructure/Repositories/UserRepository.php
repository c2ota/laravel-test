<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Consts\CommonConsts;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
	public function findByUserKey($userKey)
	{
		return DB::table('users')->where('user_key', $userKey)->get();
	}

	public function findByUserId($userId)
	{
		return DB::table('users')->where('user_id', $userId)->get();
	}

	public function find($userId)
	{
		return User::find($userId);
	}

    public function updateExistStepMailAddress($userKey, $existStepMailAddress)
	{
		// ステップメールアドレスを登録する
		try {
			// トランザクション
			DB::beginTransaction();

			// 追加
			DB::table('users')
				->where('user_key', $userKey)
				->update([
					'exist_step_mail_address' => $existStepMailAddress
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

	public function updateEzineStatus($userKey, $ezineMailAddress, $ezineRecp) {
		// メルマガ情報を登録する
		try {
			// トランザクション
			DB::beginTransaction();

			// 追加
			DB::table('users')
				->where('user_key', $userKey)
				->update([
					'ezine_mail_address' => $ezineMailAddress,
					'ezine_recp' => $ezineRecp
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

    public function getEzineUsers()
    {
    	// メルマガに必要
    	// user_id、mail_address、title、main_text、ezine_id

		$users = DB::table('users')
			->select('user_id', 'user_key', 'ezine_mail_address')
		    ->where('ezine_recp', 1)
		    ->where('ezine_mail_address', '!=', '')
		    ->get();

			return $users;
		}

}


