<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\EzineLinkRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Consts\CommonConsts;
use App\Consts\StepMailConsts;
use App\Models\EzineMailLink;

class EzineLinkRepository implements EzineLinkRepositoryInterface
{

    public function findEzineLinkById($id)
    {
		return DB::table('ezine_mail_link')->where('id', $id)->get();
	}

}


