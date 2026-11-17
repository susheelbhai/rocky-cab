<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Exports\Webpages\Admin\NewslettersExport;
use App\Http\Controllers\Controller;
use App\Models\Webpages\Newsletter;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class NewsletterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = Newsletter::when($search, function ($query, string $search): void {
            $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $search);
            $query->where('email', 'like', "%{$escaped}%");
        })
            ->orderByDesc('id')
            ->paginate(15)
            ->through(fn ($item) => [
                'id' => $item->id,
                'email' => $item->email,
                'is_active' => is_null($item->unsubscribed_at) ? 1 : 0,
                'created_date' => $item->created_date,
            ])
            ->withQueryString();

        $this->seo(title: 'Newsletter — Admin');

        $this->breadcrumbs([['title' => 'Newsletter']]);

        return $this->render('webpages/admin/newsletter/index', [
            'data' => $data,
            'filters' => ['search' => $search],
        ]);
    }

    public function export(Request $request)
    {
        $query = Newsletter::query();

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $format = $request->input('format', 'excel');
        $cursor = $this->toGenerator($query->cursor());
        $export = new NewslettersExport($cursor);
        $date = now()->format('Y-m-d');

        if ($format === 'pdf') {
            return Excel::download($export, "newsletters-{$date}.pdf", ExcelWriter::DOMPDF);
        }

        return Excel::download($export, "newsletters-{$date}.xlsx", ExcelWriter::XLSX);
    }

    private function toGenerator(iterable $iterable): \Generator
    {
        foreach ($iterable as $item) {
            yield $item;
        }
    }
}
