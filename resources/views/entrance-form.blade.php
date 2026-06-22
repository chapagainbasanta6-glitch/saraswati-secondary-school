<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Entrance Form – NPR 200</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,600;1,400&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap');

        /* ── Design tokens ── */
        :root {
            --ink:        #1A1A2E;
            --deep:       #16213E;
            --accent:     #C8922A;
            --accent-lt:  #E8B84B;
            --paper:      #FAF7F2;
            --rule:       #D9D3C8;
            --muted:      #6B6560;
            --success:    #2D7A4F;
            --white:      #FFFFFF;
            --shadow:     0 2px 24px rgba(26,26,46,.10);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--deep);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ── Header banner ── */
        .site-header {
            background: var(--ink);
            border-bottom: 3px solid var(--accent);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            min-height: 72px;
        }
        .school-crest {
            width: 48px; height: 48px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'EB Garamond', serif;
            font-size: 1.4rem;
            color: var(--white);
            font-weight: 600;
            flex-shrink: 0;
        }
        .school-name {
            font-family: 'EB Garamond', serif;
            font-size: 1.3rem;
            color: var(--white);
            line-height: 1.2;
        }
        .school-name span { display: block; font-size: .8rem; color: var(--accent-lt); font-family: 'Inter', sans-serif; font-weight: 400; letter-spacing: .05em; }

        /* ── Page layout ── */
        .page-wrap {
            max-width: 720px;
            margin: 2.5rem auto;
            padding: 0 1.25rem 4rem;
        }

        .section-eyebrow {
            font-size: .7rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--accent-lt);
            font-weight: 600;
            margin-bottom: .4rem;
        }
        .section-title {
            font-family: 'EB Garamond', serif;
            font-size: 2rem;
            color: var(--white);
            margin-bottom: .25rem;
        }
        .section-sub {
            color: #9FA8B8;
            font-size: .9rem;
            margin-bottom: 2rem;
        }

        /* ── Card ── */
        .card {
            background: var(--paper);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            background: var(--ink);
            padding: 1.2rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header-title {
            font-family: 'EB Garamond', serif;
            color: var(--white);
            font-size: 1.15rem;
        }
        .fee-badge {
            background: var(--accent);
            color: var(--white);
            font-weight: 600;
            font-size: .85rem;
            padding: .35rem .85rem;
            border-radius: 20px;
            letter-spacing: .02em;
        }

        /* ── Form ── */
        .form-body { padding: 1.75rem; }

        .form-section-label {
            font-size: .65rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 600;
            padding-bottom: .5rem;
            border-bottom: 1px solid var(--rule);
            margin-bottom: 1.25rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        .form-grid.full { grid-template-columns: 1fr; }

        .field { display: flex; flex-direction: column; gap: .35rem; }
        .field label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: .01em;
        }
        .field label .req { color: #C0392B; margin-left: 2px; }

        .field input,
        .field select,
        .field textarea {
            font-family: 'Inter', sans-serif;
            font-size: .9rem;
            color: var(--ink);
            background: var(--white);
            border: 1.5px solid var(--rule);
            border-radius: 7px;
            padding: .6rem .85rem;
            transition: border-color .18s, box-shadow .18s;
            outline: none;
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200,146,42,.15);
        }
        .field textarea { resize: vertical; min-height: 70px; }

        /* ── Payment box ── */
        .payment-box {
            background: #FFF9EE;
            border: 1.5px solid var(--accent-lt);
            border-radius: 9px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .payment-box-title {
            font-family: 'EB Garamond', serif;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: .9rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            color: var(--ink);
        }
        .payment-box-title svg { color: var(--accent); }

        .amount-display {
            display: flex;
            align-items: baseline;
            gap: .4rem;
            margin-bottom: 1rem;
        }
        .amount-display .currency { font-size: 1rem; color: var(--muted); font-weight: 500; }
        .amount-display .value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--accent);
        }
        .amount-display .label { font-size: .8rem; color: var(--muted); }

        .pay-methods { display: flex; gap: .75rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .pay-method {
            border: 1.5px solid var(--rule);
            border-radius: 8px;
            padding: .5rem 1rem;
            font-size: .82rem;
            font-weight: 500;
            cursor: pointer;
            display: flex; align-items: center; gap: .4rem;
            background: var(--white);
            transition: border-color .15s, background .15s;
            color: var(--ink);
        }
        .pay-method.active,
        .pay-method:hover {
            border-color: var(--accent);
            background: #FFF3DC;
        }
        .pay-method input[type="radio"] { accent-color: var(--accent); }

        .transaction-field { margin-top: .5rem; }

        /* ── Submit button ── */
        .submit-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--rule);
        }
        .submit-note { font-size: .78rem; color: var(--muted); }

        .btn-submit {
            background: var(--accent);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            padding: .75rem 2.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background .18s, transform .1s;
            letter-spacing: .01em;
        }
        .btn-submit:hover { background: var(--accent-lt); color: var(--ink); }
        .btn-submit:active { transform: scale(.97); }

        /* ── Admit Card ── */
        #admit-section { display: none; }

        .admit-card {
            background: var(--paper);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            max-width: 680px;
            margin: 0 auto;
        }

        .admit-top {
            background: var(--ink);
            padding: 1.5rem 2rem 1.25rem;
            display: flex;
            gap: 1.25rem;
            align-items: flex-start;
        }
        .admit-crest {
            width: 58px; height: 58px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'EB Garamond', serif;
            font-size: 1.6rem;
            color: var(--white);
            font-weight: 600;
            flex-shrink: 0;
        }
        .admit-school { flex: 1; }
        .admit-school-name {
            font-family: 'EB Garamond', serif;
            font-size: 1.35rem;
            color: var(--white);
        }
        .admit-school-sub {
            font-size: .75rem;
            color: var(--accent-lt);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-top: .15rem;
        }
        .admit-label-chip {
            background: var(--accent);
            color: var(--white);
            font-weight: 700;
            font-size: .75rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: .3rem .8rem;
            border-radius: 5px;
            align-self: flex-start;
            margin-top: .2rem;
        }

        .admit-divider {
            height: 4px;
            background: linear-gradient(90deg, var(--accent) 0%, var(--accent-lt) 100%);
        }

        .admit-body {
            padding: 1.75rem 2rem;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 1.5rem;
            align-items: start;
        }

        .admit-fields { display: grid; grid-template-columns: 1fr 1fr; gap: .9rem 1.5rem; }
        .admit-field label {
            display: block;
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: .2rem;
        }
        .admit-field .val {
            font-size: .95rem;
            font-weight: 600;
            color: var(--ink);
        }
        .admit-field .val.mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: .9rem;
        }

        .admit-photo-box {
            width: 100px; height: 120px;
            border: 2px dashed var(--rule);
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: .7rem;
            color: var(--muted);
            background: #F5F0E8;
            gap: .3rem;
        }

        .admit-footer {
            padding: 1rem 2rem 1.5rem;
            border-top: 1px dashed var(--rule);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
        }
        .admit-sig-line {
            text-align: center;
            font-size: .72rem;
            color: var(--muted);
        }
        .admit-sig-line .line {
            width: 140px;
            height: 1px;
            background: var(--ink);
            margin: 1.5rem auto .35rem;
        }
        .admit-stamp {
            text-align: right;
            font-family: 'JetBrains Mono', monospace;
            font-size: .72rem;
            color: var(--muted);
        }
        .admit-stamp .paid-mark {
            display: inline-block;
            border: 2px solid var(--success);
            color: var(--success);
            font-weight: 700;
            font-size: .78rem;
            padding: .2rem .7rem;
            border-radius: 5px;
            letter-spacing: .08em;
            margin-bottom: .3rem;
            transform: rotate(-4deg);
            display: block;
            text-align: center;
        }

        .print-row {
            display: flex;
            gap: .75rem;
            justify-content: center;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        .btn-print, .btn-back {
            font-family: 'Inter', sans-serif;
            font-size: .88rem;
            font-weight: 600;
            padding: .65rem 1.75rem;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            transition: background .15s;
        }
        .btn-print {
            background: var(--ink);
            color: var(--white);
        }
        .btn-print:hover { background: var(--accent); }
        .btn-back {
            background: transparent;
            color: var(--white);
            border: 1.5px solid rgba(255,255,255,.3);
        }
        .btn-back:hover { border-color: var(--accent-lt); color: var(--accent-lt); }

        .success-banner {
            background: #EDFAF3;
            border: 1.5px solid #A3DBBF;
            border-radius: 9px;
            padding: 1rem 1.4rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1.5rem;
            color: var(--success);
            font-weight: 600;
            font-size: .9rem;
        }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .admit-body { grid-template-columns: 1fr; }
            .admit-photo-box { width: 80px; height: 95px; }
            .admit-fields { grid-template-columns: 1fr; }
            .submit-row { flex-direction: column; align-items: stretch; }
            .btn-submit { text-align: center; }
        }

        @media print {
            body { background: white; }
            .site-header, #form-section, .print-row, .success-banner { display: none !important; }
            #admit-section { display: block !important; }
            .admit-card { box-shadow: none; border: 1px solid #ccc; }
            .page-wrap { margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

<header class="site-header">
<img src="{{ asset('assets/images/school_logo.jpg') }}" alt="logo" height="50">
    <div class="school-name">
     Shree saraswati secondary school, damak-9,ittavatta jhapa
        <span>Established 2024 bs ·Damak-9 jhapa</span>
    </div>
</header>

<div class="page-wrap">

    <!-- ════════════════════════════════
         ENTRANCE FORM SECTION
    ════════════════════════════════ -->
    <div id="form-section">
        <p class="section-eyebrow">Academic Year 2081/82</p>
        <h1 class="section-title">Entrance Form</h1>
        <p class="section-sub">Complete all fields below and pay the NPR 200 entrance fee to receive your Admit Card.</p>

        <div class="card">
            <div class="card-header">
                <span class="card-header-title">Student Application Form</span>
                <span class="fee-badge">Fee: NPR 200</span>
            </div>

            <div class="form-body">
                <!-- Personal Information -->
                <p class="form-section-label">Personal Information</p>
                <div class="form-grid">
                    <div class="field">
                        <label>First Name <span class="req">*</span></label>
                        <input type="text" id="firstName" placeholder="e.g. Sita" required>
                    </div>
                    <div class="field">
                        <label>Last Name <span class="req">*</span></label>
                        <input type="text" id="lastName" placeholder="e.g. Sharma" required>
                    </div>
                    <div class="field">
                        <label>Date of Birth <span class="req">*</span></label>
                        <input type="date" id="dob" required>
                    </div>
                    <div class="field">
                        <label>Gender <span class="req">*</span></label>
                        <select id="gender" required>
                            <option value="">Select gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Nationality</label>
                        <input type="text" id="nationality" value="Nepali" placeholder="Nepali">
                    </div>
                    <div class="field">
                        <label>Applying for Grade <span class="req">*</span></label>
                        <select id="grade" required>
                            <option value="">Select grade</option>
                            <option>Grade 1</option>
                            <option>Grade 2</option>
                            <option>Grade 3</option>
                            <option>Grade 4</option>
                            <option>Grade 5</option>
                            <option>Grade 6</option>
                            <option>Grade 7</option>
                            <option>Grade 8</option>
                            <option>Grade 9</option>
                            <option>Grade 10</option>
                        </select>
                    </div>
                </div>

                <!-- Guardian Information -->
                <p class="form-section-label">Parent / Guardian Information</p>
                <div class="form-grid">
                    <div class="field">
                        <label>Father's / Guardian's Name <span class="req">*</span></label>
                        <input type="text" id="guardian" placeholder="Full name" required>
                    </div>
                    <div class="field">
                        <label>Contact Number <span class="req">*</span></label>
                        <input type="tel" id="phone" placeholder="98XXXXXXXX" required>
                    </div>
                    <div class="field full" style="grid-column: 1 / -1;">
                        <label>Home Address <span class="req">*</span></label>
                        <textarea id="address" placeholder="Ward no., Tole, Municipality / VDC, District" required></textarea>
                    </div>
                </div>

                <!-- Payment -->
                <p class="form-section-label">Entrance Fee Payment</p>
                <div class="payment-box">
                    <p class="payment-box-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                        Pay Entrance Fee
                    </p>
                    <div class="amount-display">
                        <span class="currency">NPR</span>
                        <span class="value">200</span>
                        <span class="label">/ one-time entrance fee</span>
                    </div>

                    <p style="font-size:.8rem;color:var(--muted);margin-bottom:.75rem;">Select payment method:</p>
                    <div class="pay-methods">
                        <label class="pay-method active">
                            <input type="radio" name="payMethod" value="eSewa" checked onchange="highlightMethod(this)"> eSewa
                        </label>
                        <label class="pay-method">
                            <input type="radio" name="payMethod" value="Khalti" onchange="highlightMethod(this)"> Khalti
                        </label>
                        <label class="pay-method">
                            <input type="radio" name="payMethod" value="Bank Transfer" onchange="highlightMethod(this)"> Bank Transfer
                        </label>
                        <label class="pay-method">
                            <input type="radio" name="payMethod" value="Cash" onchange="highlightMethod(this)"> Cash at Office
                        </label>
                    </div>

                    <div class="field transaction-field">
                        <label>Transaction / Receipt Number <span class="req">*</span></label>
                        <input type="text" id="txn" placeholder="e.g. TXN-2081-00123" required>
                    </div>
                </div>

                <!-- Submit -->
                <div class="submit-row">
                    <p class="submit-note">All fields marked <span style="color:#C0392B;">*</span> are required.</p>
                    <button class="btn-submit" onclick="handleSubmit()">Submit & Get Admit Card →</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════
         ADMIT CARD SECTION
    ════════════════════════════════ -->
    <div id="admit-section">
        <p class="section-eyebrow">Application Complete</p>
        <h1 class="section-title">Your Admit Card</h1>
        <p class="section-sub">Keep this card safe. Bring it on the day of the entrance examination.</p>

        <div class="success-banner">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
            Form submitted successfully. Payment of NPR 200 confirmed.
        </div>

        <div class="admit-card" id="printable-admit">
            <div class="admit-top">
                <img src="{{ asset('assets/images/school_logo.jpg') }}" alt="logo" height="50">
                <div class="admit-school">
                    <p class="admit-school-name">Shree saraswati secondary school</p>
                    <p class="admit-school-sub">Entrance Examination · Academic Year 2083/84</p>
                </div>
                <div class="admit-label-chip">Admit Card</div>
            </div>
            <div class="admit-divider"></div>

            <div class="admit-body">
                <div class="admit-fields">
                    <div class="admit-field">
                        <label>Full Name</label>
                        <p class="val" id="ac-name">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Roll / Application No.</label>
                        <p class="val mono" id="ac-roll">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Date of Birth</label>
                        <p class="val" id="ac-dob">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Gender</label>
                        <p class="val" id="ac-gender">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Applying for Grade</label>
                        <p class="val" id="ac-grade">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Guardian's Name</label>
                        <p class="val" id="ac-guardian">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Contact Number</label>
                        <p class="val mono" id="ac-phone">—</p>
                    </div>
                    <div class="admit-field">
                        <label>Payment Method</label>
                        <p class="val" id="ac-pay">—</p>
                    </div>
                    <div class="admit-field" style="grid-column:1/-1">
                        <label>Transaction / Receipt No.</label>
                        <p class="val mono" id="ac-txn">—</p>
                    </div>
                    <div class="admit-field" style="grid-column:1/-1">
                        <label>Examination Centre</label>
                        <p class="val">Shree saraswati secondary school,damak -9</p>
                    </div>
                    <div class="admit-field">
                        <label>Exam Date</label>
                        <p class="val">To be notified via SMS</p>
                    </div>
                    <div class="admit-field">
                        <label>Reporting Time</label>
                        <p class="val">07:30 AM</p>
                    </div>
                </div>

                <div class="admit-photo-box">
                    <svg width="28" height="28" fill="none" stroke="#C8922A" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <span>Paste<br>Photo Here</span>
                </div>
            </div>

            <div class="admit-footer">
                <div>
                    <p style="font-size:.75rem;color:var(--muted);max-width:300px;line-height:1.5;">
                        This admit card must be presented at the examination hall. Candidates without this card will not be permitted to sit the exam.
                    </p>
                </div>
                <div style="display:flex;gap:2.5rem;align-items:flex-end;">
                    <div class="admit-sig-line">
                        <div class="line"></div>
                        Controller of Examinations
                    </div>
                    <div class="admit-stamp">
                        <span class="paid-mark">✓ PAID</span>
                        <span>NPR 200</span><br>
                        <span id="ac-date">—</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="print-row">
            <button class="btn-print" onclick="window.print()">🖨 Print Admit Card</button>
            <button class="btn-back" onclick="goBack()">← Fill Another Form</button>
        </div>
    </div>
</div>

<script>
    function highlightMethod(radio) {
        document.querySelectorAll('.pay-method').forEach(el => el.classList.remove('active'));
        radio.closest('.pay-method').classList.add('active');
    }

    function generateRoll() {
        const y = new Date().getFullYear();
        const r = Math.floor(10000 + Math.random() * 90000);
        return `SA-${y}-${r}`;
    }

    function formatDate(d) {
        if (!d) return '—';
        const dt = new Date(d);
        return dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function handleSubmit() {
        // Grab values
        const first     = document.getElementById('firstName').value.trim();
        const last      = document.getElementById('lastName').value.trim();
        const dob       = document.getElementById('dob').value;
        const gender    = document.getElementById('gender').value;
        const grade     = document.getElementById('grade').value;
        const guardian  = document.getElementById('guardian').value.trim();
        const phone     = document.getElementById('phone').value.trim();
        const txn       = document.getElementById('txn').value.trim();
        const payMethod = document.querySelector('input[name="payMethod"]:checked')?.value || '';

        // Simple validation
        if (!first || !last || !dob || !gender || !grade || !guardian || !phone || !txn) {
            alert('Please fill in all required fields before submitting.');
            return;
        }

        // Populate admit card
        document.getElementById('ac-name').textContent     = `${first} ${last}`;
        document.getElementById('ac-roll').textContent     = generateRoll();
        document.getElementById('ac-dob').textContent      = formatDate(dob);
        document.getElementById('ac-gender').textContent   = gender;
        document.getElementById('ac-grade').textContent    = grade;
        document.getElementById('ac-guardian').textContent = guardian;
        document.getElementById('ac-phone').textContent    = phone;
        document.getElementById('ac-pay').textContent      = payMethod;
        document.getElementById('ac-txn').textContent      = txn;
        document.getElementById('ac-date').textContent     = new Date().toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });

        // Switch views
        document.getElementById('form-section').style.display = 'none';
        document.getElementById('admit-section').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function goBack() {
        document.getElementById('admit-section').style.display = 'none';
        document.getElementById('form-section').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>
</body>
</html>
