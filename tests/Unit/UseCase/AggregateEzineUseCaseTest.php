<?php

namespace Tests\Unit\UseCase;

use Tests\TestCase;
use Mockery;
use Carbon\Carbon;
use App\UseCases\AggregateEzine\AggregateEzineUseCase;
use App\Libraries\CommonUtil;
use App\Consts\CommonConsts;
use App\Domain\Repositories\EzineRepositoryInterface;
use App\Domain\Repositories\EzineSummaryRepositoryInterface;
use App\Domain\Services\EzineLogServiceInterface;

class AggregateEzineUseCaseTest extends TestCase
{
    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testHandle_ReplacesLinksAndImages()
    {
        // === Arrange ===
        Carbon::setTestNow('2025-09-03 12:00:00');

        // Ezine モックデータ
        $ezine = (object)[
            'id' => 1,
            'send_date' => Carbon::parse('2025-09-01 10:00:00'),
            'mailLinks' => [
                ['id' => 101],
                ['id' => 102],
            ],
        ];

        // ezineRepo モック
        $ezineRepo = Mockery::mock(EzineRepositoryInterface::class);
        $ezineRepo->shouldReceive('getSent')
            ->once()
            ->andReturn([$ezine]);

        // ezineLogService モック
        $ezineLogService = Mockery::mock(EzineLogServiceInterface::class);
        $ezineLogService->shouldReceive('getSendCount')
            ->with(1, '20250901', '20250902')
            ->andReturn(100);
        $ezineLogService->shouldReceive('getOpenCount')
            ->with(1, '20250901', '20250902')
            ->andReturn(50);
        $ezineLogService->shouldReceive('getClickCount')
            ->with(1, 101, '20250901', '20250902')
            ->andReturn(10);
        $ezineLogService->shouldReceive('getClickCount')
            ->with(1, 102, '20250901', '20250902')
            ->andReturn(20);

        // ezineSummaryRepo モック
        $ezineSummaryRepo = Mockery::mock(EzineSummaryRepositoryInterface::class);
        $ezineSummaryRepo->shouldReceive('create')
            ->once()
            ->andReturn(['code' => CommonConsts::RESULT_SUCCESS]);

        // テスト対象インスタンス作成
        $useCase = new AggregateEzineUseCase(
            $ezineRepo,
            $ezineSummaryRepo,
            $ezineLogService
        );

        // === Act ===
        $result = $useCase->handle([]);

        // === Assert ===
        $this->assertEquals(CommonConsts::RESULT_SUCCESS, $result);
    }
}
