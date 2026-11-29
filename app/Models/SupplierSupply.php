<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierSupply extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'invoice_no',
        'product_name',
        'category',
        'quantity',
        'unit',
        'rate',
        'total_amount',
        'supply_date',
        'invoice_file',
        'note',
        'status', // pending, dispatched_to_agent, received_by_agent, approved, rejected
        'rejection_reason',
        'delivery_note',
        'agent_point_id',
        'dispatch_id',
        'received_quantity',
        'agent_receive_note',
        'agent_received_at',
        'agent_user_id',
        'dispatched_at',
        'dispatched_by',
        'approved_by',
        'approved_at',
        'stock_updated',
    ];

    protected $casts = [
        'agent_received_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'approved_at' => 'datetime',
        'stock_updated' => 'boolean',
    ];

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function dispatcher()
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function agentPoint()
    {
        return $this->belongsTo(AgentPoint::class, 'agent_point_id');
    }

    public function dispatch()
    {
        return $this->belongsTo(AgentPointDispatch::class, 'dispatch_id');
    }

    public function agentUser()
    {
        return $this->belongsTo(User::class, 'agent_user_id');
    }
}
