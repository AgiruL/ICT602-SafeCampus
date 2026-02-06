<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct()
    {
        // Only super admins can view audit logs
        $this->middleware('super');
    }

    public function index()
    {
        $logs = AuditLog::with(['actor','target'])->latest()->paginate(25);
        return view('admin.audit_logs.index', compact('logs'));
    }
}