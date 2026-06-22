{{--
    ════════════════════════════════════════════════════════
    Admin Dashboard Widget — Pending Password Reset Requests
    ════════════════════════════════════════════════════════
    Place this in your admin dashboard blade where you want
    the notification to appear.

    In your AdminDashboardController, add:
        $pendingResets = \App\Models\PasswordResetRequest::where('status','pending')->count();
    and pass it to the view:
        return view('admin.dashboard', compact(..., 'pendingResets'));
--}}

@if(isset($pendingResets) && $pendingResets > 0)
<a href="{{ route('admin.password.requests') }}"
   style="display:flex; align-items:center; gap:14px; background:linear-gradient(135deg,#fef9c3,#fef3c7); border:1px solid #fbbf24; border-radius:16px; padding:18px 22px; text-decoration:none; color:inherit; margin-bottom:20px; transition:box-shadow 0.2s; box-shadow:0 4px 16px rgba(251,191,36,0.2);"
   onmouseover="this.style.boxShadow='0 6px 24px rgba(251,191,36,0.35)'"
   onmouseout="this.style.boxShadow='0 4px 16px rgba(251,191,36,0.2)'">

    <div style="width:46px; height:46px; background:#f59e0b; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0;">
        🔑
    </div>

    <div style="flex:1;">
        <div style="font-size:15px; font-weight:700; color:#92400e;">
            Password Reset Requests
        </div>
        <div style="font-size:13px; color:#b45309; margin-top:2px;">
            {{ $pendingResets }} teacher{{ $pendingResets > 1 ? 's' : '' }} waiting for approval
        </div>
    </div>

    <div style="background:#ef4444; color:#fff; font-size:12px; font-weight:700; padding:5px 11px; border-radius:20px; flex-shrink:0;">
        {{ $pendingResets }} pending
    </div>
</a>
@endif
