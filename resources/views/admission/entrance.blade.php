@extends('layouts.main')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #0f172a;
    --blue:    #1e3a8a;
    --bg:      #f5f7fb;
}
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg);
}
.form-hero {
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    color: #fff;
    text-align: center;
    padding: 90px 20px;
}
.form-hero h1 { font-size: 42px; font-weight: 800; }
.form-hero p  { opacity: 0.85; }

.form-container {
    max-width: 1000px;
    margin: -50px auto 60px;
    background: #fff;
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
}
.section-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--blue);
    margin: 25px 0 12px;
    border-left: 4px solid var(--blue);
    padding-left: 10px;
}
.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 14px;
    outline: none;
    box-sizing: border-box;
    font-family: inherit;
}
input:focus, select:focus, textarea:focus {
    border-color: var(--blue);
}
.btn {
    width: 100%;
    margin-top: 20px;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: var(--blue);
    color: #fff;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}
.btn:hover { background: #162f6b; }

/* Alerts */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 28px;
    animation: fadeIn 0.4s ease;
}
.alert-success {
    background: #d1fae5;
    border-left: 5px solid #10b981;
    color: #065f46;
}
.alert-error {
    background: #fee2e2;
    border-left: 5px solid #ef4444;
    color: #991b1b;
}
.alert ul { margin: 0; padding-left: 18px; }
.alert-icon { font-size: 22px; flex-shrink: 0; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .grid { grid-template-columns: 1fr; }
    .form-hero h1 { font-size: 28px; }
    .form-container { margin: -30px 16px 40px; padding: 24px; }
}
</style>

{{-- HERO --}}
<div class="form-hero">
    <h1>Entrance Admission Form</h1>
    <p>Fill all details carefully for the school admission process</p>
</div>

{{-- FORM CARD --}}
<div class="form-container">

    @if(session('success'))
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span class="alert-icon">❌</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <span class="alert-icon">⚠️</span>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form method="POST" action="{{ url('/entrance-submit') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="stream" value="{{ request('stream') }}">

        {{-- STUDENT --}}
        <div class="section-title">👤 Student Information</div>
        <div class="grid">
            <input type="text" name="name" placeholder="Full Name *"
                   value="{{ old('name') }}" required>
            <input type="date" name="dob" value="{{ old('dob') }}" required title="Date of Birth">
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male"   {{ old('gender') == 'Male'   ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other"  {{ old('gender') == 'Other'  ? 'selected' : '' }}>Other</option>
            </select>
            <input type="text" name="nationality" placeholder="Nationality"
                   value="{{ old('nationality') }}">
        </div>

        {{-- PARENTS --}}
        <div class="section-title">👨‍👩‍👧 Parent Information</div>
        <div class="grid">
            <input type="text" name="father_name"  placeholder="Father's Name"  value="{{ old('father_name') }}">
            <input type="text" name="mother_name"  placeholder="Mother's Name"  value="{{ old('mother_name') }}">
            <input type="tel"  name="father_phone" placeholder="Father's Contact" value="{{ old('father_phone') }}">
            <input type="tel"  name="mother_phone" placeholder="Mother's Contact" value="{{ old('mother_phone') }}">
        </div>

        {{-- ADDRESS --}}
        <div class="section-title">🏠 Address</div>
        <div class="grid">
            <input type="text" name="district"     placeholder="District"      value="{{ old('district') }}">
            <input type="text" name="municipality" placeholder="Municipality"  value="{{ old('municipality') }}">
            <input type="text" name="ward"         placeholder="Ward No"       value="{{ old('ward') }}">
            <input type="text" name="tole"         placeholder="Tole"          value="{{ old('tole') }}">
        </div>

        {{-- ACADEMIC --}}
        <div class="section-title">🎓 Academic Information</div>
        <div class="grid">
            <input type="text" name="school" placeholder="Previous School" value="{{ old('school') }}">

            @if(request('stream') == 'technical')
                <select name="grade" required>
                    <option value="">Select Class</option>
                    <option value="9 (Computer Engineering)"
                        {{ old('grade') == '9 (Computer Engineering)' ? 'selected' : '' }}>
                        Class 9 (Computer Engineering)
                    </option>
                </select>
            @else
                <select name="grade" required>
                    <option value="">Select Class</option>
                    @foreach(['Nursery','KG','1','2','3','4','5','6','7','8','9','11'] as $g)
                        <option value="{{ $g }}" {{ old('grade') == $g ? 'selected' : '' }}>
                            {{ is_numeric($g) ? 'Class ' . $g : $g }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        {{-- DOCUMENTS --}}
        <div class="section-title">📎 Documents</div>
        <div class="grid">
            <div>
                <label style="font-size:13px;color:#6b7280;display:block;margin-bottom:5px;">
                    Student Photo (JPG/PNG, max 2MB)
                </label>
                <input type="file" name="photo" accept="image/jpeg,image/png">
            </div>
            <div>
                <label style="font-size:13px;color:#6b7280;display:block;margin-bottom:5px;">
                    Supporting Document (PDF/JPG/PNG, max 5MB)
                </label>
                <input type="file" name="documents" accept=".pdf,image/jpeg,image/png">
            </div>
        </div>

        {{-- MESSAGE --}}
        <div class="section-title">📝 Message</div>
        <textarea name="message" rows="4" placeholder="Write a message (optional)">{{ old('message') }}</textarea>

        <button type="submit" class="btn">🚀 Submit Application</button>
    </form>

</div>

@endsection
