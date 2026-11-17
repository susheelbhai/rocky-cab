<?php

namespace App\Exports\Webpages\Admin;

use App\Exports\Concerns\StylesExcelExport;
use App\Models\Webpages\Newsletter;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class NewslettersExport implements FromGenerator, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    use StylesExcelExport;

    public function __construct(private readonly \Generator $cursor) {}

    public function generator(): \Generator
    {
        return $this->cursor;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID',
            'Email',
            'Status',
            'Subscribed At',
        ];
    }

    /**
     * @param  Newsletter  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->email,
            is_null($row->unsubscribed_at) ? 'Active' : 'Inactive',
            $row->created_at?->toDateTimeString(),
        ];
    }
}
