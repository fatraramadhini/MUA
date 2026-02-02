<?php

namespace App\DataTables;

use App\Models\Order;
use App\Models\OrderModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use PHPUnit\Framework\Constraint\Count;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class OrderDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            // kolom aksi dengan HTML full
            ->addColumn("aksi", function ($row) {

                $detailUrl = url('/admin/detail-order/' . $row->kode_pesanan);
                $acceptUrl = url("/admin/accept-bukti-bayar/" . $row->kode_pesanan . "/" . $row->produk_id);
                $rejectUrl = url('/admin/reject-bukti-bayar/' . $row->kode_pesanan);
                $doneUrl = url("/admin/done-produk/" . $row->produk->id . "/" . $row->id);
                return <<<HTML
                    <a title="Lihat detail bukti bayar" href="$detailUrl"
                        class="btn btn-sm btn-primary text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                        </svg>
                    </a>

                    <a title="Selesaikan Orderan" href="$doneUrl" class="btn btn-sm btn-primary">
                        Done
                    </a>

                    <a title="Accept bukti bayar" href="$acceptUrl" class="btn btn-sm btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16">
                            <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/>
                        </svg>
                    </a>

                    <a title="Reject bukti bayar" href="$rejectUrl" class="btn btn-sm btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                        </svg>
                    </a>
                HTML;
            })
            ->addColumn('tanggal', function ($row) {
                return Carbon::parse($row->tanggal_pelaksanaan)->locale('id')->isoFormat('dddd, D MMMM YYYY hh:mm');
            })
            ->addColumn('tanggal_input_pesan', function ($row) {
                return Carbon::parse($row->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY hh:mm');
            })
            ->addColumn('status', function ($row) {
                $color = match ($row->status) {
                    'Pending' => 'bg-warning',
                    'Paid'    => 'bg-primary',
                    'Done'    => 'bg-success',
                    default   => 'bg-secondary',
                };

                return "<span class='badge {$color} text-white'>{$row->status}</span>";
            })
            ->addColumn('status_bayar', function ($row) {

                if (!$row->payment) {
                    return '<span class="badge bg-danger text-white">Not Uploaded</span>';
                }

                $mapStatus = [
                    'Pending' => 'bg-warning',
                    'Accept'  => 'bg-success',
                    'Reject'  => 'bg-danger',
                ];

                $color  = $mapStatus[$row->payment->status] ?? 'bg-secondary';
                $status = $row->payment->status;

                return "<span class=\"badge {$color} text-white\">{$status}</span>";
            })
            ->rawColumns(['aksi', 'status', 'status_bayar'])
            ->setRowId('id');
    }


    /**
     * Get the query source of dataTable.
     */
    public function query(OrderModel $model): QueryBuilder
    {
        return $model->with(['payment', 'produk', 'user'])->select();
        //  return $model->with(['payment', 'produk', 'user' => function ($query) {
        //     return $query->with("user_data");
        // }]);
        // return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('order-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            //->dom('Bfrtip')
            ->scrollX(true)
            ->autoWidth(false)
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            // Column::make("id"),
            Column::make("user.username")->title("Client"),
            Column::make("kode_pesanan"),
            Column::make("produk.nama")->title("Nama Produk"),
            Column::computed('tanggal')->title("Tanggal Pelaksanaan"),
            // Column::make("tanggal_pelaksanaan")->title("Tanggal Pelaksanaan"),
            Column::computed('tanggal_input_pesan')->title("Tanggal Pemesanan"),
            Column::computed("status"),
            Column::computed('status_bayar'),
            Column::computed("aksi")
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Order_' . date('YmdHis');
    }
}
