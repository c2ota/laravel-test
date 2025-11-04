<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use Mockery;
use App\Infrastructure\Repositories\EzineRepository;
use App\Models\EzineTemplate;
use App\Models\EzineMailLink;
use Illuminate\Support\Facades\DB;

class EzineRepositoryTest extends TestCase
{
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testFindEzineById()
    {
		// DBチェーンをモック
		DB::shouldReceive('table->where->get')
		    ->andReturn(
		        collect([
		            (object)[
		                'id' => 1,
		                'title' => 'テストメルマガ',
		                'context' => '<p>本文 {link_1} <img src="img/test.png"></p>',
		                'send_date' => '2025-08-25 14:00:00',
		                'created_at' => '2025-08-20 12:00:00',
		                'updated_at' => '2025-08-20 12:00:00',
		                'mailLinks' => [
		                    ['link_url' => 'https://example.com/link1'],
		                ],
		            ]
		        ])
		    );

	    $repository = new EzineRepository();
	    $result = $repository->findEzineById(1);

	    $this->assertEquals(1, $result[0]->id);
	    $this->assertEquals('テストメルマガ', $result[0]->title);
	}

    public function testFindLinkById()
    {
		$ezineMock = Mockery::mock('alias:App\Models\EzineTemplate');
		$ezineMock->shouldReceive('with->findOrFail')
		    ->andReturn(collect([
		        (object)[
		            'id' => 1,
		            'title' => 'テストメルマガ',
		            'context' => '<p>本文 {link_1} <img src="img/test.png"></p>',
		            'send_date' => '2025-08-25 14:00:00',
		            'created_at' => '2025-08-20 12:00:00',
		            'updated_at' => '2025-08-20 12:00:00',
		            'mailLinks' => [
		                ['link_url' => 'https://example.com/link1'],
		            ],
		        ]
		    ]));

	    $repository = new EzineRepository();
	    $result = $repository->findLinkById(1);

	    $this->assertEquals(1, $result[0]->id);
	    $this->assertEquals('テストメルマガ', $result[0]->title);
	    $this->assertEquals('https://example.com/link1', $result[0]->mailLinks[0]['link_url']);

	}

    public function testCreate()
    {
	    // モックデータ
	    $params = [
	        'title' => 'テストメルマガ',
	        'context' => '<p>本文</p>',
	        'send_date' => '2025-08-30 14:00:00',
	        'created_at' => '2025-08-29 12:00:00',
	        'updated_at' => '2025-08-29 12:00:00',
	        'links' => [
	            ['before' => 'https://example.com/link1'],
	            ['before' => 'https://example.com/link2'],
	        ],
	    ];

	    // --------------------------
	    // DB トランザクションをモック
	    // --------------------------
	    DB::shouldReceive('beginTransaction')->once();
	    DB::shouldReceive('commit')->once();
	    DB::shouldReceive('rollBack')->never(); // 成功パターンでは呼ばれない

	    // --------------------------
	    // EzineTemplate::create モック
	    // --------------------------
	    $templateMock = Mockery::mock();
	    $templateMock->id = 123;

	    Mockery::mock('alias:' . EzineTemplate::class)
	        ->shouldReceive('create')
	        ->with(Mockery::subset([
	            'title' => $params['title'],
	            'context' => $params['context'],
	            'send_date' => $params['send_date'],
	            'sended' => \App\Consts\StepMailConsts::EZINE_SENDED_STATUS_RESERVED,
	            'created_at' => $params['created_at'],
	            'updated_at' => $params['updated_at'],
	        ]))
	        ->andReturn($templateMock);

	    // --------------------------
	    // EzineMailLink::create モック
	    // --------------------------
	    $mailLinkMock = Mockery::mock('alias:' . EzineMailLink::class);
	    $mailLinkMock->shouldReceive('create')
	        ->times(count($params['links']))
	        ->andReturnUsing(function($data) {
	            return (object)$data;
	        });

	    // --------------------------
	    // リポジトリ or サービス呼び出し
	    // --------------------------
	    $repository = new EzineRepository();
	    $result = $repository->create($params);

	    // --------------------------
	    // アサーション
	    // --------------------------
	    $this->assertEquals(\App\Consts\CommonConsts::RESULT_SUCCESS, $result['code']);
	    $this->assertEquals(123, $result['ezine_id']);


	}


}
