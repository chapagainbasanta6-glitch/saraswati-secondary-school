<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family:'Segoe UI',sans-serif; background:#f5f7fb; margin:0; padding:20px; }
  .card { max-width:650px; margin:auto; background:#fff; border-radius:14px;
          overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
  .header { background:linear-gradient(135deg,#0f172a,#1e3a8a); color:#fff; padding:30px 35px; }
  .header h2 { margin:0 0 6px; font-size:22px; }
  .header p  { margin:0; opacity:0.8; font-size:14px; }
  .badge { display:inline-block; background:rgba(255,255,255,0.2); padding:4px 12px;
           border-radius:20px; font-size:12px; font-weight:700; margin-bottom:10px; }
  .body  { padding:30px 35px; }
  .section { margin-bottom:24px; }
  .section-title { font-size:12px; font-weight:700; color:#1e3a8a; border-left:4px solid #1e3a8a;
                   padding-left:10px; margin-bottom:12px; text-transform:uppercase; }
  table { width:100%; border-collapse:collapse; }
  td { padding:8px 12px; font-size:14px; vertical-align:top; }
  td.label { color:#6b7280; font-size:11px; font-weight:600; text-transform:uppercase;
             width:45%; background:#f9fafb; border-radius:6px; }
  td.value { color:#111827; font-weight:500; }
  .footer { background:#f9fafb; text-align:center; padding:16px;
            font-size:12px; color:#9ca3af; }
  .msg-box { font-size:14px; color:#374151; margin:0; padding:10px;
             background:#f9fafb; border-radius:8px; }
</style>
</head>
<body>
<div class="card">

  <div class="header">
    <div class="badge">{{ strtoupper($formData['stream'] ?? 'GENERAL') }} STREAM</div>
    <h2>📋 New Admission Application</h2>
    <p>Submitted via Saraswati Tech School Online Form</p>
  </div>

  <div class="body">

    <div class="section">
      <div class="section-title">👤 Student Information</div>
      <table>
        <tr><td class="label">Full Name</td>    <td class="value">{{ $formData['name']        ?? '—' }}</td></tr>
        <tr><td class="label">Date of Birth</td><td class="value">{{ $formData['dob']         ?? '—' }}</td></tr>
        <tr><td class="label">Gender</td>        <td class="value">{{ $formData['gender']      ?? '—' }}</td></tr>
        <tr><td class="label">Nationality</td>   <td class="value">{{ $formData['nationality'] ?? '—' }}</td></tr>
      </table>
    </div>

    <div class="section">
      <div class="section-title">👨‍👩‍👧 Parent Information</div>
      <table>
        <tr><td class="label">Father's Name</td>    <td class="value">{{ $formData['father_name']  ?? '—' }}</td></tr>
        <tr><td class="label">Father's Contact</td> <td class="value">{{ $formData['father_phone'] ?? '—' }}</td></tr>
        <tr><td class="label">Mother's Name</td>    <td class="value">{{ $formData['mother_name']  ?? '—' }}</td></tr>
        <tr><td class="label">Mother's Contact</td> <td class="value">{{ $formData['mother_phone'] ?? '—' }}</td></tr>
      </table>
    </div>

    <div class="section">
      <div class="section-title">🏠 Address</div>
      <table>
        <tr><td class="label">District</td>      <td class="value">{{ $formData['district']     ?? '—' }}</td></tr>
        <tr><td class="label">Municipality</td>  <td class="value">{{ $formData['municipality'] ?? '—' }}</td></tr>
        <tr><td class="label">Ward No</td>        <td class="value">{{ $formData['ward']         ?? '—' }}</td></tr>
        <tr><td class="label">Tole</td>           <td class="value">{{ $formData['tole']         ?? '—' }}</td></tr>
      </table>
    </div>

    <div class="section">
      <div class="section-title">🎓 Academic Information</div>
      <table>
        <tr><td class="label">Previous School</td>  <td class="value">{{ $formData['school'] ?? '—' }}</td></tr>
        <tr><td class="label">Applying for Grade</td><td class="value">{{ $formData['grade']  ?? '—' }}</td></tr>
      </table>
    </div>

    @if(!empty($formData['message']))
    <div class="section">
      <div class="section-title">📝 Message</div>
      <p class="msg-box">{{ $formData['message'] }}</p>
    </div>
    @endif

  </div>

  <div class="footer">
    Saraswati Tech School · saraswatitechschool@gmail.com<br>
    Auto-generated from the online admission form.
  </div>

</div>
</body>
</html>
