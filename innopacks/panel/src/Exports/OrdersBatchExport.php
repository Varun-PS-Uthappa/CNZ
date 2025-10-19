<?php

namespace InnoShop\Panel\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersBatchExport implements FromCollection, WithHeadings, WithMapping
{
    protected $orders;

    public function __construct(Collection $orders)
    {
        $this->orders = $orders;
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return [
            'Order Number',
            'Order Time',
            'Customer Name',
            'Salesperson',
            'Order Status',
            'Total Amount',
            'Payment Method',
            'Delivery Method',
            'Recipient',
            'Recipient Phone',
            'Shipping Address',
            'Remarks',
        ];

    }

    public function map($order): array
    {
        return [
            $order->number,
            $order->created_at,
            $order->customer_name ?? ($order->customer->name ?? ''),
            $order->sales_name ?? '',
            $order->status_format ?? $order->status,
            $order->total_format,
            $order->billing_method_name,
            $order->shipping_method_name,
            $order->shipping_customer_name,
            $order->shipping_telephone,
            $order->shipping_address_1.' '.$order->shipping_city.' '.$order->shipping_state.' '.$order->shipping_country,
            $order->comment,
        ];
    }
}
