<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Exports\Webpages\Admin\UserQueriesExport;
use App\Http\Controllers\Controller;
use App\Models\Webpages\UserQuery;
use App\Models\Webpages\UserQueryStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class UserQueryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = UserQuery::with('status')
            ->when($search, function ($query, string $search): void {
                $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $search);
                $query->where(function ($q) use ($escaped): void {
                    $q->where('name', 'like', "%{$escaped}%")
                        ->orWhere('email', 'like', "%{$escaped}%")
                        ->orWhere('phone', 'like', "%{$escaped}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $this->seo(title: 'User Queries — Admin');

        $this->breadcrumbs([['title' => 'User Query']]);

        return $this->render('webpages/admin/user_query/index', [
            'data' => $data,
            'filters' => ['search' => $search],
        ]);
    }

    public function show($id)
    {
        $statuses = UserQueryStatus::all()->map(fn ($s) => ['id' => $s->id, 'name' => $s->name]);
        $data = UserQuery::with('status')->findOrFail($id);

        $this->seo(title: 'User Query Detail — Admin');

        $this->breadcrumbs([['title' => 'User Query', 'href' => route('admin.userQuery.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/user_query/show', [
            'data' => $data,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, $id): RedirectResponse|JsonResponse
    {
        $request->validate(['status' => 'required']);
        $data = UserQuery::findOrFail($id);
        $data->status_id = $request->status;
        $data->update();

        return $this->respond('admin.userQuery.index', 'status updated successfully');
    }

    public function export(Request $request)
    {
        $query = UserQuery::with('status');

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $format = $request->input('format', 'excel');
        $cursor = $this->toGenerator($query->cursor());
        $export = new UserQueriesExport($cursor);
        $date = now()->format('Y-m-d');

        if ($format === 'pdf') {
            return Excel::download($export, "user-queries-{$date}.pdf", ExcelWriter::DOMPDF);
        }

        return Excel::download($export, "user-queries-{$date}.xlsx", ExcelWriter::XLSX);
    }

    private function toGenerator(iterable $iterable): \Generator
    {
        foreach ($iterable as $item) {
            yield $item;
        }
    }
}
