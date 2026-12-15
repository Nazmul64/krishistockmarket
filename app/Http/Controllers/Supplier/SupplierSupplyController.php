<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\AgentPointDispatch;
use App\Models\AgentPointDispatchItem;
use App\Models\AppNotification;
use App\Models\MonthlyBazaarItem;
use App\Models\SupplierPayment;
use App\Models\SupplierSupply;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplierSupplyController extends Controller
{
    public function dashboard()
    {
        $supplierId = Auth::id();
        $user = User::with('supplierProfile')->findOrFail($supplierId);

        $supplies = SupplierSupply::where('supplier_id', $supplierId)->get();
        $approvedSupplies = $supplies->whereIn('status', ['approved', 'dispatched_to_agent', 'received_by_agent']);
        $payments = SupplierPayment::where('supplier_id', $supplierId)->get();

        $totalSuppliesCount = $supplies->count();
        $approvedCount = $approvedSupplies->count();
        $pendingCount = $supplies->where('status', 'pending')->count();
        $dispatchedCount = $supplies->where('status', 'dispatched_to_agent')->count();
        $receivedCount = $supplies->where('status', 'received_by_agent')->count();
        $rejectedCount = $supplies->where('status', 'rejected')->count();

        $totalQuantitySupplied = $approvedSupplies->sum('quantity');
        $totalSupplyAmount = $approvedSupplies->sum('total_amount');
        $totalPaidAmount = $payments->sum('amount');

        $openingBalance = $user->supplierProfile ? $user->supplierProfile->opening_balance : 0;
        $totalDue = ($openingBalance + $totalSupplyAmount) - $totalPaidAmount;

        $recentSupplies = $supplies->sortByDesc('created_at')->take(5);
        $recentPayments = $payments->sortByDesc('created_at')->take(5);

        return view('supplier.dashboard', compact(
            'user',
            'totalSuppliesCount',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'totalQuantitySupplied',
            'totalSupplyAmount',
            'totalPaidAmount',
            'totalDue',
            'recentSupplies',
            'recentPayments'
        ));
    }

    public function index()
    {
        $supplies = SupplierSupply::with(['agentPoint', 'dispatch', 'agentUser'])
            ->where('supplier_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('supplier.supplies.index', compact('supplies'));
    }

    public function create()
    {
        $availableProducts = MonthlyBazaarItem::where('status', 'active')->get();
        $agentPoints = AgentPoint::where('status', 'active')->orderBy('name')->get();
        return view('supplier.supplies.create', compact('availableProducts', 'agentPoints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_no' => 'required|string|max:255',
            'supply_date' => 'required|date',
            'agent_point_id' => 'nullable|exists:agent_points,id',
            'delivery_note' => 'nullable|string',
            'note' => 'nullable|string',
            'invoice_file' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
        ]);

        $invoiceFilePath = null;
        if ($request->hasFile('invoice_file')) {
            $file = $request->file('invoice_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/invoices'), $fileName);
            $invoiceFilePath = 'upload/invoices/' . $fileName;
        }

        $targetPoint = $request->filled('agent_point_id')
            ? AgentPoint::find($request->agent_point_id)
            : null;

        $createdSupplies = [];
        $createdDispatch = null;

        DB::transaction(function () use ($request, $invoiceFilePath, $targetPoint, &$createdSupplies, &$createdDispatch) {
            // Normalize items array (multi-item or single-item fallback)
            $normalizedItems = [];
            if ($request->has('items') && is_array($request->items) && count($request->items) > 0) {
                foreach ($request->items as $item) {
                    if (empty($item['product_name']) || empty($item['quantity']) || empty($item['rate'])) {
                        continue;
                    }
                    $normalizedItems[] = [
                        'product_name' => $item['product_name'],
                        'category' => $item['category'] ?? 'খাদ্যদ্রব্য ও বাজার',
                        'quantity' => floatval($item['quantity']),
                        'unit' => $item['unit'] ?? 'KG',
                        'rate' => floatval($item['rate']),
                    ];
                }
            } elseif ($request->filled('product_name')) {
                $normalizedItems[] = [
                    'product_name' => $request->product_name,
                    'category' => $request->category ?? 'খাদ্যদ্রব্য ও বাজার',
                    'quantity' => floatval($request->quantity),
                    'unit' => $request->unit ?? 'KG',
                    'rate' => floatval($request->rate),
                ];
            }

            foreach ($normalizedItems as $item) {
                $createdSupplies[] = SupplierSupply::create([
                    'supplier_id' => Auth::id(),
                    'invoice_no' => $request->invoice_no,
                    'product_name' => $item['product_name'],
                    'category' => $item['category'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'rate' => $item['rate'],
                    'total_amount' => $item['quantity'] * $item['rate'],
                    'supply_date' => $request->supply_date,
                    'invoice_file' => $invoiceFilePath,
                    'delivery_note' => $request->delivery_note,
                    'note' => $request->note,
                    'agent_point_id' => $targetPoint ? $targetPoint->id : null,
                    'status' => $targetPoint ? 'dispatched_to_agent' : 'pending',
                    'dispatched_at' => $targetPoint ? now() : null,
                    'dispatched_by' => $targetPoint ? Auth::id() : null,
                ]);
            }

            // If Supplier directly selected an Agent Point, create live AgentPointDispatch immediately
            if ($targetPoint && count($createdSupplies) > 0) {
                $dispatchCount = AgentPointDispatch::count() + 1;
                $dispatchNo = 'DSP-' . date('Ym') . '-' . str_pad((string) $dispatchCount, 4, '0', STR_PAD_LEFT);

                $createdDispatch = AgentPointDispatch::create([
                    'dispatch_no'        => $dispatchNo,
                    'distribution_month' => date('F', strtotime($request->supply_date)),
                    'distribution_year'  => date('Y', strtotime($request->supply_date)),
                    'agent_point_id'     => $targetPoint->id,
                    'supplier_id'        => Auth::id(),
                    'supplier_supply_id' => $createdSupplies[0]->id,
                    'supply_flow'        => 'direct_agent_supply',
                    'area'               => $targetPoint->area ?? $targetPoint->district ?? 'Agent Area',
                    'vehicle_info'       => $request->delivery_note,
                    'delivery_note'      => $request->delivery_note,
                    'dispatch_note'      => $request->note ?: "সাপ্লায়ার কর্তৃক সরাসরি এজেন্ট পয়েন্টে প্রেরিত (চালান: {$request->invoice_no})",
                    'dispatch_date'      => $request->supply_date,
                    'dispatched_by'      => Auth::id(),
                    'status'             => 'in_transit',
                ]);

                foreach ($createdSupplies as $sup) {
                    $sup->update(['dispatch_id' => $createdDispatch->id]);

                    AgentPointDispatchItem::create([
                        'dispatch_id'       => $createdDispatch->id,
                        'product_name'      => $sup->product_name,
                        'unit'              => $sup->unit,
                        'sent_quantity'     => $sup->quantity,
                        'received_quantity' => 0,
                        'short_quantity'    => 0,
                        'damaged_quantity'  => 0,
                    ]);
                }
            }
        });

        $supplierUser = Auth::user();
        $companyName = optional($supplierUser->supplierProfile)->company_name ?? $supplierUser->name;
        $productSummary = collect($createdSupplies)->map(fn($s) => "{$s->product_name} ({$s->quantity} {$s->unit})")->implode(', ');

        if ($targetPoint && $createdDispatch) {
            // 1. Real-time Notification to Target Agent Point
            AppNotification::createNotification(
                "নতুন মালের চালান আসছে (সাপ্লায়ার)",
                "সাপ্লায়ার {$companyName} চালান নং [{$createdDispatch->dispatch_no}] ({$productSummary}) আপনার '{$targetPoint->name}' পয়েন্টে পাঠিয়েছেন। গাড়ি থেকে মাল চেক করে প্রাপ্তি নিশ্চিত করুন ও মন্তব্য দিন।",
                'agent',
                $targetPoint->agent_user_id,
                route('agent.stock.incoming'),
                'supply_dispatched',
                ['dispatch_id' => $createdDispatch->id, 'invoice_no' => $request->invoice_no]
            );

            // 2. Notification to Admin for full visibility
            AppNotification::createNotification(
                "সাপ্লায়ার সরাসরি এজেন্ট পয়েন্টে মাল পাঠিয়েছে",
                "সাপ্লায়ার {$companyName} চালান নং [{$request->invoice_no}] ({$productSummary}) সরাসরি '{$targetPoint->name}' পয়েন্টে পাঠিয়েছেন।",
                'admin',
                null,
                route('admin.suppliers.pending_supplies'),
                'supply_dispatched',
                ['dispatch_id' => $createdDispatch->id, 'invoice_no' => $request->invoice_no, 'supplier_id' => Auth::id()]
            );

            return redirect()->route('supplier.supplies.index')
                ->with('success', "চালান নং [{$request->invoice_no}] সরাসরি '{$targetPoint->name}' পয়েন্টে পাঠানো হয়েছে এবং এজেন্ট পয়েন্টে নোটিফিকেশন চলে গেছে!");
        }

        // Default: Notify Admin about new supply entry
        AppNotification::createNotification(
            "নতুন পণ্য সরবরাহ এন্ট্রি",
            "সাপ্লায়ার {$companyName} চালান নং [{$request->invoice_no}] এন্ট্রি করেছেন। ভেরিফাই ও এজেন্ট পয়েন্টে প্রেরণের অপেক্ষায়।",
            'admin',
            null,
            route('admin.suppliers.pending_supplies'),
            'supply_created',
            ['invoice_no' => $request->invoice_no, 'supplier_id' => Auth::id()]
        );

        return redirect()->route('supplier.supplies.index')->with('success', 'পণ্য সরবরাহ এন্ট্রি সফলভাবে সম্পন্ন হয়েছে! অ্যাডমিন অনুমোদনের পর লেজারে যুক্ত হবে।');
    }

    public function statement()
    {
        $supplierId = Auth::id();
        $supplier = User::with(['supplierProfile'])->findOrFail($supplierId);

        $openingBalance = $supplier->supplierProfile ? $supplier->supplierProfile->opening_balance : 0;
        $approvedSupplies = SupplierSupply::where('supplier_id', $supplierId)
            ->whereIn('status', ['approved', 'dispatched_to_agent', 'received_by_agent'])
            ->orderBy('supply_date', 'asc')
            ->get();
        $payments = SupplierPayment::where('supplier_id', $supplierId)->orderBy('payment_date', 'asc')->get();

        $totalSupply = $approvedSupplies->sum('total_amount');
        $totalPaid = $payments->sum('amount');
        $currentBalance = ($openingBalance + $totalSupply) - $totalPaid;

        $transactions = collect();

        if ($openingBalance > 0) {
            $transactions->push([
                'date' => $supplier->supplierProfile->opening_date ?? $supplier->created_at->toDateString(),
                'type' => 'Opening Balance',
                'description' => 'প্রারম্ভিক জের (Opening Balance)',
                'debit' => $openingBalance,
                'credit' => 0,
                'ref' => '-',
            ]);
        }

        foreach ($approvedSupplies as $sup) {
            $transactions->push([
                'date' => $sup->supply_date,
                'type' => 'Product Supply',
                'description' => $sup->product_name . ' (' . floatval($sup->quantity) . ' ' . $sup->unit . ' @ ৳' . number_format($sup->rate, 2) . ')',
                'debit' => $sup->total_amount,
                'credit' => 0,
                'ref' => 'Challan: ' . $sup->invoice_no,
            ]);
        }

        foreach ($payments as $pay) {
            $methodText = strtoupper($pay->payment_method) . ($pay->bank_name ? ' - ' . $pay->bank_name : '');
            $transactions->push([
                'date' => $pay->payment_date,
                'type' => 'Payment',
                'description' => 'পরিশোধ (' . $methodText . ')' . ($pay->transaction_id ? ' TxID: ' . $pay->transaction_id : ''),
                'debit' => 0,
                'credit' => $pay->amount,
                'ref' => 'Pay ID: #' . $pay->id,
            ]);
        }

        $sortedTransactions = $transactions->sortBy('date')->values();

        $runningBalance = 0;
        $ledger = $sortedTransactions->map(function ($item) use (&$runningBalance) {
            $runningBalance += ($item['debit'] - $item['credit']);
            $item['balance'] = $runningBalance;
            return $item;
        });

        return view('supplier.statement', compact(
            'supplier',
            'openingBalance',
            'totalSupply',
            'totalPaid',
            'currentBalance',
            'ledger'
        ));
    }

    public function printInvoice($id)
    {
        $supply = SupplierSupply::with('supplier.supplierProfile')->findOrFail($id);
        if ($supply->supplier_id != Auth::id()) {
            abort(403);
        }
        return view('supplier.invoice_print', compact('supply'));
    }
}
