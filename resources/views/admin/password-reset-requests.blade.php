{{--
    Blade partial: admin/password-reset-requests.blade.php
    Include this in your admin dashboard OR use as a standalone page.
    Extends your existing admin layout — adjust @extends as needed.
--}}

@extends('layouts.admin')   {{-- ← change to your actual admin layout --}}

@section('title', 'Password Reset Requests')

@section('content')

<div style="padding: 32px; font-family: 'DM Sans', sans-serif; color: #1e293b;">

    {{-- ── Header ── --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size:22px; font-weight:700; margin-bottom:4px;">🔑 Password Reset Requests</h1>
            <p style="font-size:13px; color:#64748b;">Teacher-submitted requests awaiting your action</p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
           style="font-size:13px; color:#6366f1; text-decoration:none; padding:8px 16px; border:1px solid #e0e7ff; border-radius:10px; background:#f0f0ff; transition:background 0.2s;">
            ← Back to Dashboard
        </a>
    </div>

    {{-- ── Flash Messages ── --}}
    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:20px; font-size:14px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- ── Approved Link (share with teacher) ── --}}
    @if(session('approved_link'))
        <div style="background:#eff6ff; border:1px solid #93c5fd; color:#1d4ed8; padding:16px 20px; border-radius:14px; margin-bottom:20px; font-size:13px; line-height:1.8;">
            <strong>✅ Approved for {{ session('approved_teacher') }}</strong><br>
            Copy the link below and send it to the teacher. It expires in <strong>2 hours</strong>.<br>
            <div style="margin-top:10px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <input id="approvedLink" type="text" readonly
                    value="{{ session('approved_link') }}"
                    style="flex:1; min-width:200px; padding:8px 12px; border:1px solid #bfdbfe; border-radius:8px; font-size:12px; background:#fff; color:#1e40af; font-family:monospace;">
                <button onclick="copyLink()" id="copyBtn"
                    style="padding:8px 16px; background:#6366f1; color:#fff; border:none; border-radius:8px; font-size:12px; cursor:pointer; font-family:inherit; font-weight:600;">
                    📋 Copy
                </button>
            </div>
        </div>
    @endif

    {{-- ── Stats Row ── --}}
    @php
        $pending  = $requests->getCollection()->where('status', 'pending')->count();
        $approved = $requests->getCollection()->where('status', 'approved')->count();
        $rejected = $requests->getCollection()->where('status', 'rejected')->count();
    @endphp

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:14px; margin-bottom:28px;">
        @foreach([['⏳','Pending',$pending,'#fef9c3','#ca8a04'],['✅','Approved',$approved,'#dcfce7','#16a34a'],['❌','Rejected',$rejected,'#fee2e2','#dc2626']] as [$icon,$label,$count,$bg,$color])
        <div style="background:{{ $bg }}; border-radius:14px; padding:16px 20px;">
            <div style="font-size:22px;">{{ $icon }}</div>
            <div style="font-size:24px; font-weight:700; color:{{ $color }}; margin:4px 0 2px;">{{ $count }}</div>
            <div style="font-size:12px; color:#475569;">{{ $label }}</div>
        </div>
        @endforeach
    </div>

    {{-- ── Table ── --}}
    @if($requests->isEmpty())
        <div style="text-align:center; padding:60px 20px; color:#94a3b8; background:#f8fafc; border-radius:16px; border:1px dashed #e2e8f0;">
            <div style="font-size:40px; margin-bottom:10px;">📭</div>
            <div style="font-size:15px; font-weight:600; margin-bottom:4px;">No requests yet</div>
            <div style="font-size:13px;">Password reset requests from teachers will appear here.</div>
        </div>
    @else
        <div style="background:#fff; border-radius:18px; border:1px solid #e2e8f0; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.06);">
            <table style="width:100%; border-collapse:collapse; font-size:13.5px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">#</th>
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">Teacher</th>
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">Email</th>
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">Requested</th>
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">Status</th>
                        <th style="padding:14px 20px; text-align:left; font-weight:600; color:#475569;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background 0.15s;" onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background='transparent'">
                        <td style="padding:14px 20px; color:#94a3b8;">{{ $req->id }}</td>
                        <td style="padding:14px 20px;">
                            <div style="font-weight:600; color:#1e293b;">{{ $req->teacher->name ?? '—' }}</div>
                        </td>
                        <td style="padding:14px 20px; color:#475569;">{{ $req->teacher->email ?? '—' }}</td>
                        <td style="padding:14px 20px; color:#64748b; font-size:12px;">
                            {{ $req->created_at->format('d M Y, g:i A') }}<br>
                            <span style="color:#94a3b8;">{{ $req->created_at->diffForHumans() }}</span>
                        </td>
                        <td style="padding:14px 20px;">
                            @php
                                $statusMap = [
                                    'pending'  => ['bg'=>'#fef9c3','color'=>'#92400e','label'=>'⏳ Pending'],
                                    'approved' => ['bg'=>'#dcfce7','color'=>'#14532d','label'=>'✅ Approved'],
                                    'rejected' => ['bg'=>'#fee2e2','color'=>'#7f1d1d','label'=>'❌ Rejected'],
                                ];
                                $s = $statusMap[$req->status] ?? ['bg'=>'#f1f5f9','color'=>'#475569','label'=>ucfirst($req->status)];
                            @endphp
                            <span style="background:{{ $s['bg'] }}; color:{{ $s['color'] }}; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;">
                                {{ $s['label'] }}
                            </span>
                            @if($req->status === 'approved' && $req->token_expires_at)
                                <div style="font-size:10px; color:#94a3b8; margin-top:3px;">
                                    Link expires {{ $req->token_expires_at->diffForHumans() }}
                                </div>
                            @endif
                        </td>
                        <td style="padding:14px 20px;">
                            @if($req->status === 'pending')
                                {{-- Approve --}}
                                <form method="POST"
                                      action="{{ route('admin.password.approve', $req) }}"
                                      style="display:inline;"
                                      onsubmit="return confirm('Approve password reset for {{ addslashes($req->teacher->name ?? '') }}?')">
                                    @csrf
                                    <button type="submit"
                                        style="background:#22c55e; color:#fff; border:none; padding:7px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; font-family:inherit; margin-right:6px;">
                                        ✅ Approve
                                    </button>
                                </form>

                                {{-- Reject --}}
                                <form method="POST"
                                      action="{{ route('admin.password.reject', $req) }}"
                                      style="display:inline;"
                                      onsubmit="return confirmReject(this, '{{ addslashes($req->teacher->name ?? '') }}')">
                                    @csrf
                                    <input type="hidden" name="admin_note" class="reject-note-input" value="">
                                    <button type="submit"
                                        style="background:#ef4444; color:#fff; border:none; padding:7px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; font-family:inherit;">
                                        ❌ Reject
                                    </button>
                                </form>

                            @elseif($req->status === 'approved' && $req->token)
                                {{-- Re-copy link --}}
                                <button onclick="copyText('{{ route('teacher.password.change', $req->token) }}')"
                                    style="background:#6366f1; color:#fff; border:none; padding:7px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; font-family:inherit;">
                                    📋 Copy Link
                                </button>
                            @else
                                <span style="color:#94a3b8; font-size:12px;">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="margin-top:20px;">
            {{ $requests->links() }}
        </div>
    @endif

</div>

<script>
function copyLink() {
    const input = document.getElementById('approvedLink');
    input.select(); input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.textContent = '✓ Copied!'; btn.style.background = '#22c55e';
        setTimeout(() => { btn.textContent = '📋 Copy'; btn.style.background = '#6366f1'; }, 2000);
    });
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(() => alert('Link copied to clipboard!'));
}

function confirmReject(form, name) {
    const note = prompt(`Reason for rejecting ${name}'s request (optional):`);
    if (note === null) return false; // cancelled
    form.querySelector('.reject-note-input').value = note;
    return true;
}
</script>

@endsection
