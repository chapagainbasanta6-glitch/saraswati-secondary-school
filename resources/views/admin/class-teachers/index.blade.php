@extends('layouts.main')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #f8fafc; padding: 30px; }
    .box-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-top: 20px; }
    .panel-card { background: #1e293b; padding: 24px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); }
    .form-ctrl { width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 6px; background: #0f172a; color: #fff; border: 1px solid #334155; }
    .credential-flash { background: #ea580c; color: #fff; padding: 16px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #ff7a00; }
    .btn-action { padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; text-decoration: none; }
    .btn-reset { background: #dc2626; font-size: 12px; padding: 6px 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; }
    th, td { padding: 12px; border-bottom: 1px solid #334155; }
    th { background: #334155; color: #cbd5e1; }
</style>

<div style="max-width: 1200px; margin: 0 auto;">
    <h2>SIMS System Console — Class Teachers Management</h2>

    @if(session('generated_password'))
        <div class="credential-flash">
            <strong>⚠️ CRITICAL DATA STRING SECURITY ALERT:</strong><br>
            System Generated Account Password: <span style="font-family: monospace; font-size: 22px; font-weight: bold; background: #000; padding: 2px 8px; border-radius: 4px;">{{ session('generated_password') }}</span><br>
            Record this credentials string value immediately. For security reasons, it cannot be recovered or displayed again.
        </div>
    @endif

    <div class="box-grid">
        <div class="panel-card">
            <h3>Add New Class Teacher</h3>
            <form method="POST" action="{{ route('admin.class-teachers.store') }}" style="margin-top: 15px;">
                @csrf
                <label>Full Name</label>
                <input type="text" name="name" class="form-ctrl" required placeholder="e.g., Basanta Chapagain">

                <label>Unique System Username</label>
                <input type="text" name="username" class="form-ctrl" required placeholder="e.g., basanta.sims">

                <label>Assigned Stream Segment</label>
                <select name="stream" class="form-ctrl" required>
                    <option value="General">General Stream (Nursery-12)</option>
                    <option value="Technical">Technical Stream (9-12)</option>
                </select>

                <label>Assigned Classes (Hold Ctrl to select multiple)</label>
                <select name="classes[]" multiple class="form-ctrl" style="height: 120px;" required>
                    <option value="Nursery">Nursery</option>
                    <option value="KG">KG</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">Class {{ $i }}</option>
                    @endfor
                </select>

                <button type="submit" class="btn-action" style="width: 100%; margin-top: 10px;">Generate Credentials & Save</button>
            </form>
        </div>

        <div class="panel-card">
            <h3>Active System Profiles</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Stream</th>
                        <th>Classes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                        <tr>
                            <td><strong>{{ $teacher->name }}</strong></td>
                            <td><code>{{ $teacher->username }}</code></td>
                            <td><span style="color: #38bdf8;">{{ $teacher->stream }}</span></td>
                            <td>{{ implode(', ', $teacher->classes) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.class-teachers.regenerate', $teacher->id) }}" onsubmit="return confirm('Regenerate a new random password for this instructor account?')">
                                    @csrf
                                    <button type="submit" class="btn-action btn-reset">Reset Password</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
