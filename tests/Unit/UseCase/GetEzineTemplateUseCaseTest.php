<?php

namespace Tests\Unit\UseCase;

use Tests\TestCase;
use Mockery;
use App\UseCases\GetEzineTemplate\GetEzineTemplateUseCase;
use App\Domain\Repositories\EzineRepositoryInterface;
use App\Libraries\CommonUtil;

class GetEzineTemplateUseCaseTest extends TestCase
{
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testHandle_ReplacesLinksAndImages()
    {
        // ダミーデータ（リポジトリが返すもの）
        $ezine = (object)[
            'id' => 1,
            'title' => 'テストメルマガ',
            'context' => '<p>本文 {link_1} <img src="img/test.png"></p>',
            'send_date' => '2025-08-25 14:00:00',
            'created_at' => '2025-08-20 12:00:00',
            'updated_at' => '2025-08-20 12:00:00',
            'mailLinks' => [
                ['link_url' => 'https://example.com/link1'],
            ],
        ];

        // リポジトリのモック
        $mockRepo = Mockery::mock(EzineRepositoryInterface::class);
        $mockRepo->shouldReceive('findWithLinks')
            ->once()
            ->with(1)
            ->andReturn($ezine);

        // CommonUtil::replaceImgSrc をモック（static alias を利用）
        $mockCommon = Mockery::mock('alias:' . CommonUtil::class);
        $mockCommon->shouldReceive('replaceImgSrc')
            ->once()
            ->andReturn([
                'html' => '<p>本文 https://example.com/link1 <img src="' . url('img/test.png') . '"></p>',
                'replacedSrcs' => [
                    ['original' => 'img/test.png', 'new' => url('img/test.png')]
                ]
            ]);

        // UseCase 実行
        $useCase = new GetEzineTemplateUseCase($mockRepo);
        $result = $useCase->handle(1);

        // アサーション
        $this->assertEquals(1, $result['id']);
        $this->assertEquals('テストメルマガ', $result['title']);
        $this->assertStringContainsString('https://example.com/link1', $result['context']);
        $this->assertStringContainsString(url('img/test.png'), $result['context']);
        $this->assertEquals($ezine->mailLinks, $result['links']);
    }
}
