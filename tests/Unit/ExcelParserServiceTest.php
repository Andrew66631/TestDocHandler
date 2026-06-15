<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\ExcelParserService;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Mockery;
use Tests\TestCase;

final class ExcelParserServiceTest extends TestCase
{
    public function test_parse_returns_rows(): void
    {
        $file = Mockery::mock(
            UploadedFile::class
        );

        $file
            ->shouldReceive('isValid')
            ->once()
            ->andReturn(true);

        $file
            ->shouldReceive('getClientOriginalExtension')
            ->once()
            ->andReturn('xlsx');

        Excel::shouldReceive('toArray')
            ->once()
            ->with([], $file)
            ->andReturn([
                [
                    [
                        'document_number',
                        'title',
                        'author',
                        'date',
                        'amount',
                        'description',
                    ],
                    [
                        'DOC-001',
                        'Документ',
                        'Иванов',
                        '2023-10-13',
                        '1000',
                        'Тест',
                    ],
                ],
            ]);

        $service = new ExcelParserService();

        $result = $service->parse($file);

        $this->assertCount(2, $result);

        $this->assertEquals(
            'document_number',
            $result[0][0]
        );

        $this->assertEquals(
            'DOC-001',
            $result[1][0]
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}