<?php

namespace App\Exports\Cab\Admin;

use App\Exports\Concerns\StylesExcelExport;
use App\Models\Cab\BookingEnquiry;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class BookingEnquiriesExport implements FromGenerator, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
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
            'Phone',
            'Pickup City',
            'Drop City',
            'Vehicle',
            'Trip Type',
            'Travel Date',
            'Travel Time',
            'Status',
            'Message',
            'Created At',
        ];
    }

    /**
     * @param  BookingEnquiry  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->name,
            $row->phone,
            $row->pickupCity?->name,
            $row->dropCity?->name,
            $row->vehicle?->name,
            $row->trip_type_label,
            $row->travel_date?->format('Y-m-d'),
            $row->travel_time,
            $row->status_label,
            $row->message,
            $row->created_date_time,
        ];
    }
}
