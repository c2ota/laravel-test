<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EzineMailLink;

class EzineTemplate extends Model
{
    use HasFactory;

    // テーブル名の明示（Laravelの命名規則と異なる場合）
    protected $table = 'ezine_template';

    // 主キー（Laravelのデフォルトは "id" なので省略可）
    protected $primaryKey = 'id';

    // 主キーがオートインクリメント
    public $incrementing = true;

    // 主キーの型
    protected $keyType = 'int';

    // タイムスタンプを自動管理しない場合
    public $timestamps = false;

    // 一括代入を許可するカラム
    protected $fillable = [
        'id',
        'title',
        'context',
        'send_date',
        'sended',
        'created_at',
        'updated_at',
    ];

    // 日付型として扱うカラム
    protected $dates = [
        'send_date',
        'created_at',
        'updated_at',
    ];

    public function mailLinks()
    {
        return $this->hasMany(EzineMailLink::class, 'ezine_template_id');
    }
}
