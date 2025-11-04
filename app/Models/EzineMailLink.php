<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EzineTemplate;

class EzineMailLink extends Model
{
    use HasFactory;

    // テーブル名の明示（Laravelの命名規則と異なる場合）
    protected $table = 'ezine_mail_link';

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
        'ezine_template_id',
        'link_url',
        'description',
    ];

    public function template()
    {
        return $this->belongsTo(EzineTemplate::class, 'ezine_template_id');
    }
}
