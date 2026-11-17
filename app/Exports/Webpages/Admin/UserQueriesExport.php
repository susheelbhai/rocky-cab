<?php

namespace App\Exports\Webpages\Admin;

use App\Exports\Concerns\StylesExcelExport;
use App\Models\Webpages\UserQuery;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class UserQueriesExport implements FromGenerator, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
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
            'Name',
            'Email',
            'Phone',
            'Subject',
            'Message',
            'Status',
            'Created At',
        ];
    }

    /**
     * @param  UserQuery  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->name,
            $row->email,
            $row->phone,
            $row->subject,
            $row->message,
            $row->status?->name ?? '—',
            $row->created_at?->toDateTimeString(),
        ];
    }
}
