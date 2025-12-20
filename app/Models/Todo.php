<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    /**
     * モデルのIDが自動インクリメントされるかどうかを示す。
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * 自動インクリメントIDのデータ型。
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * マスアサインメント可能な属性。
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'title',
        'completed',
    ];

    /**
     * キャストすべき属性を取得する。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
        ];
    }

    /**
     * 属性のデフォルト値。
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'completed' => false,
    ];
}
