<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $search;

    public function __construct($search = null)
    {
        $this->request = $search;
    }

    public function query()
{
    $payments = DB::table('payments as p')
    ->join('users as u', 'u.id', '=', 'p.farmer_id')
    ->join('honey_collection as c', 'c.id', '=', 'p.collection_id')
    ->select(
        'p.id',
        'p.amount',
        'p.status',
        'p.payment_method',
        'p.paid_at',
        'p.created',

        'u.name as farmer_name',
        'u.phone as farmer_phone',

        'c.batch_id',
        'c.qty',
        'c.id as collection_id'
    );

// Search by Farmer name
if ($this->request->filled('searchq')) {
    $payments->where('u.name', 'like', '%' . $this->request->searchq . '%');
}

// From date only
if ($this->request->filled('from_date')) {
    $payments->whereDate('p.paid_at', '>=', $this->request->from_date);
}

// To date only
if ($this->request->filled('to_date')) {
    $payments->whereDate('p.paid_at', '<=', $this->request->to_date);
}

$payments  = $payments->orderByDesc('p.created');


return $payments;


}

    public function headings(): array
    {
        return [
            __("Farmer"),
            __("Phone"),
            __("Collection Batch#"),
            __("Amount"),
            __("Payment Method"),
            __("Status"),
            __("Paid At")
        ];
    }

    public function map($row): array
    {

        return [
            $row->farmer_name,
            $row->farmer_phone,
            $row->batch_id,
            $row->amount,
            $row->payment_method,
            $row->status,
            $row->paid_at
        ];
    }
}
