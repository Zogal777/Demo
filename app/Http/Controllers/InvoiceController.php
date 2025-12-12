<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('items')
            ->orderBy('id', 'desc');

        if ($request->filled('company')) {
            $query->where('company_name', 'like', '%' . $request->company . '%');
        }

        if ($request->filled('client')) {
            $query->where('client_name', 'like', '%' . $request->client . '%');
        }

        if ($request->filled('invoice_date')) {
            $query->whereDate('invoice_date', $request->invoice_date);
        }

        return inertia('Invoices', [
            'invoices' => $query->get(),
            'filters' => $request->only([
                'company',
                'client',
                'invoice_date',
            ]),
        ]);
    }
    public function create()
    {
        return inertia('Invoices/CreateInvoice');
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'payment_date' => 'required|date',
            'company_name' => 'required|string',
            'client_name' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
        ]);

        $year = date('Y');
        $last = Invoice::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $last
            ? intval(substr($last->invoice_number, 5)) + 1
            : 1;

        $invoiceNumber = "{$year}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($request, $invoiceNumber) {

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $request->invoice_date,
                'payment_date' => $request->payment_date,

                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'company_bank' => $request->company_bank,

                'client_name' => $request->client_name,
                'client_address' => $request->client_address,
                'client_bank' => $request->client_bank,

                'total_without_pvn' => 0,
                'total_pvn' => 0,
                'total_sum' => 0,
            ]);

            $totalWithout = 0;
            $totalPvn = 0;

            foreach ($request->items as $i) {
                $sum = $i['price'] * $i['quantity'];
                $pvnSum = $sum * ($i['pvn'] / 100);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item' => $i['name'],
                    'description' => $i['description'] ?? '',
                    'quantity' => $i['quantity'],
                    'price' => $i['price'],
                    'pvn' => $i['pvn'],
                    'item_sum' => $sum,
                ]);

                $totalWithout += $sum;
                $totalPvn += $pvnSum;
            }

            $invoice->update([
                'total_without_pvn' => $totalWithout,
                'total_pvn' => $totalPvn,
                'total_sum' => $totalWithout + $totalPvn,
            ]);
        });

        return redirect()->route('invoices.index');
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');

        return inertia('Invoices/EditInvoice', [
            'invoice' => $invoice,
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'payment_date' => 'required|date',
            'company_name' => 'required|string',
            'client_name' => 'required|string',
            'items' => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request, $invoice) {

            $invoice->update([
                'invoice_date' => $request->invoice_date,
                'payment_date' => $request->payment_date,

                'company_name' => $request->company_name,
                'company_address' => $request->company_address,
                'company_bank' => $request->company_bank,

                'client_name' => $request->client_name,
                'client_address' => $request->client_address,
                'client_bank' => $request->client_bank,
            ]);

            $invoice->items()->delete();

            $totalWithout = 0;
            $totalPvn = 0;

            foreach ($request->items as $i) {
                $sum = $i['price'] * $i['quantity'];
                $pvnSum = $sum * ($i['pvn'] / 100);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item' => $i['name'],
                    'description' => $i['description'] ?? '',
                    'quantity' => $i['quantity'],
                    'price' => $i['price'],
                    'pvn' => $i['pvn'],
                    'item_sum' => $sum,
                ]);

                $totalWithout += $sum;
                $totalPvn += $pvnSum;
            }

            $invoice->update([
                'total_without_pvn' => $totalWithout,
                'total_pvn' => $totalPvn,
                'total_sum' => $totalWithout + $totalPvn,
            ]);
        });

        return redirect()->route('invoices.index');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index');
    }

    public function search(Request $request)
    {
        $q = $request->q ?? '';

        return Client::where('business_name', 'like', "%{$q}%")
            ->limit(20)
            ->get();
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load('items');

        return \PDF::loadView('pdf.invoice', [
            'invoice' => $invoice,
        ])->stream("invoice_{$invoice->invoice_number}.pdf");
    }

    public function searchServices(Request $request)
    {
        $q = $request->q ?? '';

        return Service::where('item_name', 'like', "%{$q}%")
            ->limit(20)
            ->get();
    }
}
