@extends('layouts.main')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--navy:#0a1628;--navy2:#112240;--navy3:#1a3358;--gold:#f0a500;--gold2:#ffc233;--text:#ccd6f6;--muted:#8892b0;--red:#e74c3c;--green:#2ecc71;}
*{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--navy);font-family:'Syne',sans-serif;color:var(--text);}
.page-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;padding:2rem 2.5rem 1.2rem;border-bottom:1px solid rgba(240,165,0,.15);}
.page-header h1{font-size:1.7rem;font-weight:800;color:#fff;}
.page-header h1 span{color:var(--gold);}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.2rem;border-radius:8px;font-family:'Syne',sans-serif;font-weight:700;font-size:.82rem;border:none;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;}
.btn-gold{background:var(--gold);color:var(--navy);}.btn-gold:hover{background:var(--gold2);transform:translateY(-1px);}
.btn-outline{background:transparent;border:1.5px solid rgba(240,165,0,.4);color:var(--gold);}.btn-outline:hover{background:rgba(240,165,0,.12);}
.btn-navy{background:var(--navy2);color:var(--text);border:1px solid rgba(255,255,255,.1);}.btn-navy:hover{background:var(--navy3);}
.btn-green{background:rgba(46,204,113,.15);color:var(--green);border:1px solid rgba(46,204,113,.3);}.btn-green:hover{background:rgba(46,204,113,.28);}
.btn-red{background:rgba(231,76,60,.12);color:var(--red);border:1px solid rgba(231,76,60,.3);}
.btn-sm{padding:.35rem .7rem;font-size:.72rem;}
.alert{margin:.8rem 2.5rem;padding:.9rem 1.2rem;border-radius:10px;font-size:.88rem;}
.alert-success{background:rgba(46,204,113,.12);border:1px solid rgba(46,204,113,.3);color:var(--green);}

.role-tabs{display:flex;padding:1.2rem 2.5rem 0;border-bottom:1px solid rgba(255,255,255,.08);}
.role-tab{padding:.7rem 1.6rem;font-size:.85rem;font-weight:700;border-bottom:2.5px solid transparent;color:var(--muted);text-decoration:none;transition:all .2s;display:inline-flex;align-items:center;gap:.4rem;}
.role-tab.active,.role-tab:hover{color:var(--gold);border-bottom-color:var(--gold);}

.stream-bar{display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;padding:1rem 2.5rem;border-bottom:1px solid rgba(255,255,255,.06);}
.stream-bar label{font-size:.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}
.stream-pill{padding:.38rem 1rem;border-radius:50px;font-size:.78rem;font-weight:700;border:1.5px solid rgba(255,255,255,.12);color:var(--muted);text-decoration:none;transition:all .2s;}
.stream-pill.active{background:var(--gold);color:var(--navy);border-color:var(--gold);}
.stream-pill:hover:not(.active){border-color:rgba(240,165,0,.4);color:var(--gold);}

.filters-bar{display:flex;gap:.7rem;flex-wrap:wrap;align-items:center;padding:1rem 2.5rem;background:rgba(255,255,255,.02);border-bottom:1px solid rgba(255,255,255,.05);}
.filters-bar select{background:var(--navy2);border:1px solid rgba(255,255,255,.1);color:var(--text);font-family:'Syne',sans-serif;font-size:.82rem;padding:.5rem .9rem;border-radius:8px;outline:none;}
.filters-bar select:focus{border-color:var(--gold);}
.stats-bar{display:flex;gap:1.5rem;flex-wrap:wrap;padding:.8rem 2.5rem;border-bottom:1px solid rgba(255,255,255,.05);}
.stat-chip{display:flex;align-items:center;gap:.5rem;font-size:.78rem;color:var(--muted);}
.stat-chip strong{color:var(--gold);font-family:'DM Mono',monospace;}

.class-section{padding:1.5rem 2.5rem 0;}
.class-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem;margin-bottom:.8rem;padding-bottom:.8rem;border-bottom:1px solid rgba(240,165,0,.15);}
.class-title{display:flex;align-items:center;gap:.8rem;}
.class-badge{background:var(--gold);color:var(--navy);font-weight:800;padding:.3rem .9rem;border-radius:8px;font-size:.82rem;}
.class-name{font-weight:700;color:#fff;}
.class-count{font-size:.75rem;color:var(--muted);font-family:'DM Mono',monospace;}

.students-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;padding-bottom:1.5rem;}
.student-card{background:var(--navy2);border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:1rem;transition:all .2s;display:flex;flex-direction:column;gap:.7rem;position:relative;}
.student-card:hover{border-color:rgba(240,165,0,.25);transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.3);}
.student-photo-box{width:52px;height:52px;border-radius:10px;overflow:hidden;border:2px solid rgba(240,165,0,.3);background:var(--navy3);flex-shrink:0;display:flex;align-items:center;justify-content:center;cursor:pointer;}
.student-photo-box img{width:100%;height:100%;object-fit:cover;}
.photo-placeholder{font-size:1.4rem;color:var(--muted);}
.student-info{flex:1;}
.student-name{font-weight:700;color:#fff;font-size:.88rem;line-height:1.3;margin-bottom:.25rem;}
.student-meta{font-size:.73rem;color:var(--muted);line-height:1.6;}
.student-meta span{color:var(--text);}
.student-top{display:flex;gap:.7rem;align-items:flex-start;}
.roll-badge{position:absolute;top:.7rem;right:.7rem;background:rgba(240,165,0,.12);color:var(--gold);border:1px solid rgba(240,165,0,.25);border-radius:6px;font-family:'DM Mono',monospace;font-size:.7rem;font-weight:600;padding:.15rem .45rem;}
.no-photo-dot{width:8px;height:8px;border-radius:50%;background:var(--red);display:inline-block;margin-left:.3rem;vertical-align:middle;}
.photo-actions{display:flex;gap:.3rem;flex-wrap:wrap;margin-top:.2rem;}
.photo-btn{display:inline-flex;align-items:center;gap:.25rem;font-size:.68rem;color:var(--muted);cursor:pointer;border:1px dashed rgba(255,255,255,.15);border-radius:6px;padding:.22rem .5rem;transition:all .2s;background:transparent;font-family:'Syne',sans-serif;font-weight:700;}
.photo-btn:hover{border-color:var(--gold);color:var(--gold);}
.card-actions{display:flex;gap:.4rem;flex-wrap:wrap;}
.empty-state{text-align:center;padding:3rem 2rem;color:var(--muted);}

/* ── MODALS ── */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.85);backdrop-filter:blur(6px);z-index:9999;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:var(--navy2);border:1px solid rgba(240,165,0,.25);border-radius:18px;padding:1.5rem;width:92%;animation:popIn .2s ease;}
@keyframes popIn{from{transform:scale(.92);opacity:0}to{transform:scale(1);opacity:1}}
.modal h3{color:var(--gold);font-size:1.1rem;margin-bottom:.4rem;}
.modal p{color:var(--muted);font-size:.82rem;margin-bottom:1rem;}
.modal-close{background:transparent;border:1px solid rgba(255,255,255,.12);color:var(--muted);padding:.5rem 1.2rem;border-radius:8px;cursor:pointer;font-family:'Syne',sans-serif;font-size:.82rem;}

/* CAMERA */
#cameraVideo{width:100%;border-radius:10px;background:#000;display:block;max-height:280px;object-fit:cover;}
#cameraCanvas{display:none;}
#capturedPreview{width:100%;border-radius:10px;display:none;max-height:280px;object-fit:cover;}
.camera-controls{display:flex;gap:.6rem;margin-top:.8rem;flex-wrap:wrap;justify-content:center;}

/* GENERATE ALL MODAL */
#generateModal .modal{max-width:860px;}
.gen-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem;margin-bottom:1.2rem;}
.gen-tabs{display:flex;gap:.4rem;}
.gen-tab{padding:.45rem 1rem;border-radius:7px;font-size:.78rem;font-weight:700;cursor:pointer;border:1.5px solid rgba(255,255,255,.12);color:var(--muted);background:transparent;transition:all .2s;font-family:'Syne',sans-serif;}
.gen-tab.active{background:var(--gold);color:var(--navy);border-color:var(--gold);}
.gen-tab:hover:not(.active){border-color:rgba(240,165,0,.4);color:var(--gold);}

.gen-cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.8rem;max-height:50vh;overflow-y:auto;padding-right:4px;}
.gen-card-row{background:var(--navy3);border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:.8rem;display:flex;gap:.7rem;align-items:center;position:relative;}
.gen-card-row:hover{border-color:rgba(240,165,0,.2);}
.gen-photo{width:40px;height:40px;border-radius:7px;overflow:hidden;border:1.5px solid rgba(240,165,0,.25);background:var(--navy2);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.9rem;}
.gen-photo img{width:100%;height:100%;object-fit:cover;}
.gen-info{flex:1;min-width:0;}
.gen-name{font-size:.82rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.gen-meta{font-size:.68rem;color:var(--muted);margin-top:1px;}
.gen-actions{display:flex;gap:.3rem;flex-shrink:0;}

/* Edit modal */
#editModal .modal{max-width:560px;}
.edit-form .form-row{display:grid;grid-template-columns:1fr 1fr;gap:.7rem;margin-bottom:.7rem;}
.edit-form .form-row.full{grid-template-columns:1fr;}
.edit-form label{display:block;font-size:.68rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem;}
.edit-form input,.edit-form select{width:100%;background:var(--navy);border:1.5px solid rgba(255,255,255,.1);color:var(--text);font-family:'Syne',sans-serif;font-size:.83rem;padding:.55rem .8rem;border-radius:9px;outline:none;transition:border-color .2s;}
.edit-form input:focus,.edit-form select:focus{border-color:var(--gold);}

@media(max-width:700px){
    .page-header,.class-section,.filters-bar,.stream-bar,.stats-bar,.role-tabs{padding-left:1rem;padding-right:1rem;}
    .students-grid{grid-template-columns:repeat(auto-fill,minmax(170px,1fr));}
    .gen-cards-grid{grid-template-columns:1fr;}
}
.modal-bg {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(6px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.modal-bg.open {
    display: flex !important;
}

.modal {
    display: block;
    visibility: visible;
    opacity: 1;
    position: relative;
    z-index: 10000;
}

#editModal.open {
    display: flex !important;
    align-items: center;
    justify-content: center;
}
#editModal .modal {
    max-width: 560px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    z-index: 1;
}
</style>

@if(session('success'))
<div class="alert alert-success">✔ {{ session('success') }}</div>
@endif

<div class="page-header">
    <div>
        <h1>Identity <span>Cards</span></h1>
        <div style="font-size:.78rem;color:var(--muted);margin-top:.3rem;font-family:'DM Mono',monospace;">Manage & print student/teacher identity cards</div>
    </div>
    <div style="display:flex;gap:.7rem;flex-wrap:wrap;align-items:center;">
        <button class="btn btn-gold" onclick="openGenerateModal()">🪪 Generate All Cards</button>
        <a href="{{ route('admin.identity-cards.settings') }}" class="btn btn-outline">⚙ Settings</a>
        <a href="{{ route('admin.students.index') }}" class="btn btn-navy">← Students</a>
    </div>
</div>

<div class="role-tabs">
    <a href="{{ request()->fullUrlWithQuery(['role'=>'student','stream'=>'all','class'=>'']) }}"
       class="role-tab {{ $role==='student'?'active':'' }}">
        👨‍🎓 Students
        <span style="background:rgba(240,165,0,.12);color:var(--gold);border-radius:50px;padding:.05rem .5rem;font-size:.7rem;">{{ \App\Models\User::where('role','student')->count() }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['role'=>'teacher','stream'=>'all','class'=>'']) }}"
       class="role-tab {{ $role==='teacher'?'active':'' }}">
        👨‍🏫 Teachers
        <span style="background:rgba(240,165,0,.12);color:var(--gold);border-radius:50px;padding:.05rem .5rem;font-size:.7rem;">{{ \App\Models\User::where('role','teacher')->count() }}</span>
    </a>
</div>

@if($role==='student')
<div class="stream-bar">
    <label>Streams:</label>
    <a href="{{ request()->fullUrlWithQuery(['stream'=>'all','class'=>'']) }}" class="stream-pill {{ $stream==='all'?'active':'' }}">All</a>
    @foreach($streams as $s)
    <a href="{{ request()->fullUrlWithQuery(['stream'=>$s,'class'=>'']) }}" class="stream-pill {{ $stream===$s?'active':'' }}">
        {{ ucfirst($s) }} <span style="font-size:.65rem;opacity:.7;">({{ \App\Models\User::where('role','student')->where('stream',$s)->count() }})</span>
    </a>
    @endforeach
</div>
@endif

<form method="GET" action="{{ route('admin.identity-cards.index') }}">
    <input type="hidden" name="role" value="{{ $role }}">
    <input type="hidden" name="stream" value="{{ $stream }}">
    <div class="filters-bar">
        <select name="class" onchange="this.form.submit()">
            <option value="">All Classes</option>
            @foreach($classes as $c)
                <option value="{{ $c }}" {{ request('class')==$c?'selected':'' }}>Class {{ $c }}</option>
            @endforeach
        </select>
        <span style="margin-left:auto;font-size:.75rem;color:var(--muted);">Showing <strong style="color:var(--gold)">{{ $users->count() }}</strong> records</span>
    </div>
</form>

<div class="stats-bar">
    <div class="stat-chip">📊 Total: <strong>{{ $users->count() }}</strong></div>
    <div class="stat-chip">📸 With photo: <strong>{{ $users->whereNotNull('photo')->count() }}</strong></div>
    <div class="stat-chip">❌ Missing: <strong style="color:var(--red)">{{ $users->whereNull('photo')->count() }}</strong></div>
    @if($settings->valid_until)<div class="stat-chip">📅 Valid: <strong>{{ $settings->valid_until }}</strong></div>@endif
    <div class="stat-chip">🎨 Colors: <strong style="color:{{ $settings->primary_color ?? '#f0a500' }}">●</strong><strong style="color:{{ $settings->accent_color ?? '#f0a500' }}">●</strong></div>
</div>

@forelse($byClass as $className => $classStudents)
<div class="class-section">
    <div class="class-header">
        <div class="class-title">
            <span class="class-badge">{{ $role==='teacher'?'STAFF':'CLASS '.$className }}</span>
            @if($role==='student' && $stream!=='all')<span class="class-name">{{ ucfirst($stream) }} Stream</span>@endif
            <span class="class-count">{{ $classStudents->count() }} {{ $role }}(s)</span>
        </div>
        <div style="display:flex;gap:.5rem;align-items:center;">
            <a href="{{ route('admin.identity-cards.bulk',['role'=>$role,'stream'=>$classStudents->first()->stream??'','class'=>$className]) }}?print=1"
               target="_blank" class="btn btn-green btn-sm">🖨 Print Class {{ $className }}</a>
        </div>
    </div>

    <div class="students-grid">
        @foreach($classStudents as $student)
        <div class="student-card">
            <div class="roll-badge">#{{ str_pad($student->roll_no??0,3,'0',STR_PAD_LEFT) }}</div>
            <div class="student-top">
                <div class="student-photo-box" onclick="openCamera({{ $student->id }},'{{ addslashes($student->name) }}')" title="📷 Click to capture photo">
                    @if($student->photo)
                        <img src="{{ asset('storage/'.$student->photo) }}" alt="{{ $student->name }}" id="thumb-{{ $student->id }}">
                    @else
                        <span class="photo-placeholder" id="thumb-{{ $student->id }}">👤</span>
                    @endif
                </div>
                <div class="student-info">
                    <div class="student-name">
                        {{ $student->name }}
                        @if(!$student->photo)<span class="no-photo-dot" title="No photo"></span>@endif
                    </div>
                    <div class="student-meta">
                        @if($student->student_code)Code: <span>{{ $student->student_code }}</span><br>@endif
                        @if($student->stream)Stream: <span>{{ ucfirst($student->stream) }}</span><br>@endif
                        @if($student->parent_phone)📞 <span>{{ $student->parent_phone }}</span>@endif
                    </div>
                    <div class="photo-actions">
                        <button type="button" class="photo-btn" onclick="openCamera({{ $student->id }},'{{ addslashes($student->name) }}')">📷 Camera</button>
                        <label class="photo-btn">
                            📁 Upload
                            <input type="file" name="photo" accept="image/*" style="display:none"
                                   onchange="submitPhotoUpload(this,{{ $student->id }})">
                        </label>
                    </div>
                </div>
            </div>
            <div class="card-actions">
                <a href="{{ route('admin.identity-cards.show',$student->id) }}" target="_blank" class="btn btn-gold btn-sm">🪪 View</a>
                <a href="{{ route('admin.identity-cards.show',$student->id) }}?print=1" target="_blank" class="btn btn-green btn-sm">🖨 Print</a>
                <button class="btn btn-navy btn-sm"
    data-id="{{ $student->id }}"
    data-name="{{ $student->name }}"
    data-role="{{ $student->role }}"
    data-class="{{ $student->class }}"
    data-stream="{{ $student->stream }}"
    data-roll="{{ $student->roll_no }}"
    data-iemis="{{ $student->iemis ?? '' }}"
    data-guardian="{{ $student->guardian_name ?? '' }}"
    data-phone="{{ $student->parent_phone ?? '' }}"
    data-address="{{ $student->address ?? '' }}"
    data-subject="{{ $student->subject ?? '' }}"
    data-email="{{ $student->email ?? '' }}"
    onclick="openEditFromBtn(this)">✏ Edit</button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@empty
<div class="empty-state">
    <div style="font-size:2.5rem;margin-bottom:.8rem">🪪</div>
    <p>No {{ $role }}s found.</p>
</div>
@endforelse
<div style="padding-bottom:3rem;"></div>

<!-- ══════════════════════════════════
     GENERATE ALL MODAL
══════════════════════════════════ -->
<div class="modal-bg" id="generateModal">
<div class="modal" style="max-width:880px;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;">
    <div class="gen-header">
        <div>
            <h3>🪪 Generate All Identity Cards</h3>
            <p style="margin-bottom:0;">Browse, edit & print all cards in one place</p>
        </div>
        <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">
            <button class="btn btn-gold" onclick="printAllVisible()">🖨 Print All Visible</button>
            <button class="btn btn-navy" onclick="openBulkNew('student')">👨‍🎓 All Students (new tab)</button>
            <button class="btn btn-navy" onclick="openBulkNew('teacher')">👨‍🏫 All Teachers (new tab)</button>
            <button class="modal-close" onclick="closeGenModal()">✕ Close</button>
        </div>
    </div>

    <div class="gen-tabs" style="margin-bottom:1rem;">
        <button class="gen-tab active" id="genTabStudent" onclick="switchGenTab('student')">👨‍🎓 Students (<span id="genStudentCount">0</span>)</button>
        <button class="gen-tab" id="genTabTeacher" onclick="switchGenTab('teacher')">👨‍🏫 Teachers (<span id="genTeacherCount">0</span>)</button>
    </div>

    <div style="margin-bottom:.8rem;">
        <input type="text" id="genSearch" placeholder="🔍 Search by name…"
               style="width:100%;background:var(--navy3);border:1.5px solid rgba(255,255,255,.1);color:var(--text);font-family:'Syne',sans-serif;font-size:.83rem;padding:.55rem 1rem;border-radius:9px;outline:none;"
               oninput="filterGen(this.value)">
    </div>

    <div class="gen-cards-grid" id="genGrid" style="flex:1;overflow-y:auto;">
        <!-- populated by JS -->
    </div>
</div>
</div>

<!-- ══ EDIT MODAL ══ -->
<div class="modal-bg" id="editModal">
<div class="modal" style="max-width:560px;width:90%;max-height:90vh;overflow-y:auto;position:relative;z-index:10000;">
    <h3>✏ Edit Identity Card Info</h3>
    <p>Changes update the card immediately.</p>
    <form id="editForm" method="POST" enctype="multipart/form-data">
        @csrf @method('PATCH')
        <input type="hidden" id="editUserId" name="user_id">
        <div class="edit-form">
            <div class="form-row">
                <div><label>Full Name</label><input type="text" name="name" id="editName"></div>
                <div><label>Role</label>
                    <select name="role" id="editRole">
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>
            </div>
            <div class="form-row" id="studentFields">
                <div><label>Class</label><input type="text" name="class" id="editClass" placeholder="e.g. 10"></div>
                <div><label>Stream</label>
                    <select name="stream" id="editStream">
                        <option value="">— select —</option>
                        <option value="technical">Technical</option>
                        <option value="general">General</option>
                    </select>
                </div>
            </div>
            <div class="form-row" id="studentFields2">
                <div><label>Roll No</label><input type="text" name="roll_no" id="editRoll"></div>
                <div><label>IEMIS ID</label><input type="text" name="iemis" id="editIemis"></div>
            </div>
            <div class="form-row" id="studentFields3">
                <div><label>Guardian Name</label><input type="text" name="guardian_name" id="editGuardian"></div>
                <div><label>Contact / Phone</label><input type="text" name="parent_phone" id="editPhone"></div>
            </div>
            <div class="form-row full" id="studentFields4">
                <div><label>Address</label><input type="text" name="address" id="editAddress"></div>
            </div>
            <div class="form-row" id="teacherFields" style="display:none;">
                <div><label>Subject</label><input type="text" name="subject" id="editSubject"></div>
                <div><label>Email</label><input type="email" name="email" id="editEmail"></div>
            </div>
            <div style="margin-top:.8rem;">
                <label>Upload New Photo</label>
                <input type="file" name="photo" accept="image/*" id="editPhotoInput"
                       style="background:var(--navy);border:1.5px solid rgba(255,255,255,.1);color:var(--text);font-family:'Syne',sans-serif;font-size:.83rem;padding:.5rem .8rem;border-radius:9px;width:100%;cursor:pointer;"
                       onchange="previewEditPhoto(this)">
                <img id="editPhotoPreview" style="display:none;width:70px;height:88px;object-fit:cover;border-radius:6px;border:2px solid var(--gold);margin-top:.5rem;">
            </div>
        </div>
        <div style="display:flex;gap:.6rem;margin-top:1.2rem;flex-wrap:wrap;">
            <button type="submit" class="btn btn-gold">💾 Save Changes</button>
            <button type="button" class="modal-close" onclick="closeEdit()">✕ Cancel</button>
        </div>
    </form>
</div>
</div>

<!-- ══ CAMERA MODAL ══ -->
<div class="modal-bg" id="cameraModal">
<div class="modal" style="max-width:520px;">
    <h3>📷 Capture Photo</h3>
    <p id="cameraModalLabel">Taking photo for student</p>
    <video id="cameraVideo" autoplay playsinline></video>
    <canvas id="cameraCanvas"></canvas>
    <img id="capturedPreview" alt="">
    <div class="camera-controls">
        <button type="button" class="btn btn-navy" onclick="switchCamera()">🔄 Switch Camera</button>
        <button type="button" class="btn btn-gold" id="captureBtn" onclick="capturePhoto()">📸 Capture</button>
        <button type="button" class="btn btn-green" id="retakeBtn" style="display:none" onclick="retakePhoto()">🔄 Retake</button>
        <button type="button" class="btn btn-gold" id="savePhotoBtn" style="display:none" onclick="saveCapturedPhoto()">💾 Save</button>
        <button type="button" class="modal-close" onclick="closeCamera()">✕ Cancel</button>
    </div>
</div>
</div>

<script>
/* ════════════════════════════════
   DATA from Laravel
════════════════════════════════ */
const ALL_USERS = @json($usersJson);

const ALL_STUDENTS_URL = "{{ route('admin.identity-cards.bulk',['role'=>'student']) }}";
const ALL_TEACHERS_URL = "{{ route('admin.identity-cards.bulk',['role'=>'teacher']) }}";

/* ════ GENERATE ALL MODAL ════ */
let genTab = 'student';
let allForGen = [];

function openGenerateModal(){
    document.getElementById('generateModal').classList.add('open');
    loadGenAll();
}
function closeGenModal(){
    document.getElementById('generateModal').classList.remove('open');
}
document.getElementById('generateModal').addEventListener('click',e=>{
    if(e.target===document.getElementById('generateModal')) closeGenModal();
});

async function loadGenAll(){
    allForGen = ALL_USERS;
    renderGen();
}

function switchGenTab(tab){
    genTab = tab;
    document.querySelectorAll('.gen-tab').forEach(t=>t.classList.remove('active'));
    document.getElementById('genTab'+tab.charAt(0).toUpperCase()+tab.slice(1)).classList.add('active');
    renderGen();
}

function filterGen(q){
    renderGen(q.toLowerCase());
}

function renderGen(q=''){
    const grid = document.getElementById('genGrid');
    const filtered = allForGen.filter(u=>u.role===genTab && (!q||u.name.toLowerCase().includes(q)));

    document.getElementById('genStudentCount').textContent = allForGen.filter(u=>u.role==='student').length;
    document.getElementById('genTeacherCount').textContent = allForGen.filter(u=>u.role==='teacher').length;

    if(!filtered.length){ grid.innerHTML='<div style="color:var(--muted);padding:1.5rem;text-align:center;">No records found.</div>'; return; }

    grid.innerHTML = filtered.map(u=>`
    <div class="gen-card-row" id="gen-row-${u.id}">
        <div class="gen-photo" id="gen-photo-${u.id}">
            ${u.photo ? `<img src="${u.photo}" alt="">` : '👤'}
        </div>
        <div class="gen-info">
            <div class="gen-name">${u.name}</div>
            <div class="gen-meta">
                ${u.role==='student' ? `Class ${u.class||'—'} ${u.stream?'· '+u.stream.charAt(0).toUpperCase()+u.stream.slice(1):''}` : u.subject||'Teacher'}
                ${u.parent_phone ? ' · '+u.parent_phone : ''}
            </div>
        </div>
        <div class="gen-actions">
            <a href="/admin/identity-cards/${u.id}" target="_blank" class="btn btn-gold btn-sm" title="View Card">🪪</a>
            <a href="/admin/identity-cards/${u.id}?print=1" target="_blank" class="btn btn-green btn-sm" title="Print">🖨</a>
            <button class="btn btn-navy btn-sm" title="Edit"
                    onclick="openEdit(${u.id},'${escJs(u.name)}','${u.role}','${u.class}','${u.stream}','${u.roll_no}','${u.iemis}','${escJs(u.guardian_name)}','${u.parent_phone}','${escJs(u.address)}','${u.subject}','${escJs(u.email)}')">✏</button>
            <button class="btn btn-navy btn-sm" title="Camera"
                    onclick="openCamera(${u.id},'${escJs(u.name)}')">📷</button>
        </div>
    </div>`).join('');
}

function escJs(s){ return (s||'').replace(/'/g,"\\'").replace(/"/g,'\\"'); }

function openBulkNew(role){
    window.open(`/admin/identity-cards/bulk?role=${role}&print=0`,'_blank');
}

function printAllVisible(){
    const role = genTab;
    window.open(`/admin/identity-cards/bulk?role=${role}&print=1`,'_blank');
}

/* ════ EDIT MODAL ════ */
function openEditFromBtn(btn) {
    const d = btn.dataset;
    openEdit(
        d.id, d.name, d.role, d.class, d.stream,
        d.roll, d.iemis, d.guardian, d.phone,
        d.address, d.subject, d.email
    );
}
function openEdit(id,name,role,cls,stream,roll,iemis,guardian,phone,address,subject,email){
    document.getElementById('editUserId').value  = id;
    document.getElementById('editName').value    = name;
    document.getElementById('editRole').value    = role;
    document.getElementById('editClass').value   = cls;
    document.getElementById('editStream').value  = stream;
    document.getElementById('editRoll').value    = roll;
    document.getElementById('editIemis').value   = iemis;
    document.getElementById('editGuardian').value= guardian;
    document.getElementById('editPhone').value   = phone;
    document.getElementById('editAddress').value = address;
    document.getElementById('editSubject').value = subject;
    document.getElementById('editEmail').value   = email;
    toggleEditFields(role);
    document.getElementById('editModal').classList.add('open');
    document.getElementById('editForm').action = `/admin/identity-cards/${id}/update`;
    document.getElementById('editPhotoPreview').style.display = 'none';
    document.getElementById('editModal').classList.add('open');
}
function closeEdit(){
    document.getElementById('editModal').classList.remove('open');
}
document.getElementById('editRole').addEventListener('change',function(){toggleEditFields(this.value);});
function toggleEditFields(role){
    const sf = ['studentFields','studentFields2','studentFields3','studentFields4'];
    sf.forEach(id=>{ document.getElementById(id).style.display = role==='student'?'':'none'; });
    document.getElementById('teacherFields').style.display = role==='teacher'?'':'none';
}
document.getElementById('editModal').addEventListener('click',e=>{
    if(e.target===document.getElementById('editModal')) closeEdit();
});
function previewEditPhoto(input){
    if(!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('editPhotoPreview');
        img.src = e.target.result; img.style.display='block';
    };
    reader.readAsDataURL(input.files[0]);
}
document.getElementById('editForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const id = document.getElementById('editUserId').value;
    const fd = new FormData(this);
    fd.append('_method','PATCH');
    const btn = this.querySelector('button[type=submit]');
    btn.textContent='Saving…'; btn.disabled=true;
    try{
        const r = await fetch(this.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'}});
        if(r.ok){
            closeEdit();
            location.reload();
        } else { throw new Error('Failed'); }
    }catch(err){ alert('Error saving. Please try again.'); btn.textContent='💾 Save Changes'; btn.disabled=false; }
});

/* ════ CAMERA ════ */
let currentId=null, camStream=null, facingMode='user';
async function openCamera(id,name){
    currentId=id;
    document.getElementById('cameraModalLabel').textContent='📷 Photo for: '+name;
    document.getElementById('cameraModal').classList.add('open');
    document.getElementById('capturedPreview').style.display='none';
    document.getElementById('cameraVideo').style.display='block';
    document.getElementById('captureBtn').style.display='inline-flex';
    document.getElementById('retakeBtn').style.display='none';
    document.getElementById('savePhotoBtn').style.display='none';
    await startCam();
}
async function startCam(){
    if(camStream) camStream.getTracks().forEach(t=>t.stop());
    try{
        camStream=await navigator.mediaDevices.getUserMedia({video:{facingMode,width:{ideal:640},height:{ideal:480}}});
        document.getElementById('cameraVideo').srcObject=camStream;
    }catch(err){ alert('Camera not available. Use Upload instead.\n'+err.message); closeCamera(); }
}
function switchCamera(){ facingMode=facingMode==='user'?'environment':'user'; startCam(); }
function capturePhoto(){
    const v=document.getElementById('cameraVideo'), c=document.getElementById('cameraCanvas');
    c.width=v.videoWidth||640; c.height=v.videoHeight||480;
    c.getContext('2d').drawImage(v,0,0);
    const p=document.getElementById('capturedPreview');
    p.src=c.toDataURL('image/jpeg',.92); p.style.display='block';
    v.style.display='none';
    document.getElementById('captureBtn').style.display='none';
    document.getElementById('retakeBtn').style.display='inline-flex';
    document.getElementById('savePhotoBtn').style.display='inline-flex';
}
function retakePhoto(){
    document.getElementById('capturedPreview').style.display='none';
    document.getElementById('cameraVideo').style.display='block';
    document.getElementById('captureBtn').style.display='inline-flex';
    document.getElementById('retakeBtn').style.display='none';
    document.getElementById('savePhotoBtn').style.display='none';
}
async function saveCapturedPhoto(){
    const c=document.getElementById('cameraCanvas'), btn=document.getElementById('savePhotoBtn');
    btn.textContent='Saving…'; btn.disabled=true;
    c.toBlob(async blob=>{
        const fd=new FormData();
        fd.append('photo',blob,'capture.jpg');
        fd.append('_token','{{ csrf_token() }}');
        try{
            const r=await fetch(`/admin/identity-cards/${currentId}/upload-photo`,{method:'POST',body:fd});
            if(r.ok){
                const dataURL=document.getElementById('capturedPreview').src;
                const thumb=document.getElementById('thumb-'+currentId);
                if(thumb){
                    if(thumb.tagName==='IMG'){ thumb.src=dataURL; }
                    else{ const img=document.createElement('img'); img.src=dataURL; img.alt=''; img.id='thumb-'+currentId; img.style.cssText='width:100%;height:100%;object-fit:cover;'; thumb.replaceWith(img); }
                }
                const gp=document.getElementById('gen-photo-'+currentId);
                if(gp) gp.innerHTML=`<img src="${dataURL}" alt="" style="width:100%;height:100%;object-fit:cover;">`;
                closeCamera();
            }else throw new Error('Upload failed');
        }catch(err){ alert('Error saving photo.'); btn.textContent='💾 Save'; btn.disabled=false; }
    },'image/jpeg',.92);
}
function closeCamera(){
    if(camStream) camStream.getTracks().forEach(t=>t.stop()); camStream=null;
    document.getElementById('cameraModal').classList.remove('open'); currentId=null;
}
document.getElementById('cameraModal').addEventListener('click',e=>{
    if(e.target===document.getElementById('cameraModal')) closeCamera();
});

function submitPhotoUpload(input,id){
    if(!input.files[0]) return;
    const fd=new FormData(); fd.append('photo',input.files[0]); fd.append('_token','{{ csrf_token() }}');
    fetch(`/admin/identity-cards/${id}/upload-photo`,{method:'POST',body:fd}).then(r=>{
        if(r.ok){
            const reader=new FileReader();
            reader.onload=e=>{
                const thumb=document.getElementById('thumb-'+id);
                if(!thumb) return;
                if(thumb.tagName==='IMG'){ thumb.src=e.target.result; }
                else{ const img=document.createElement('img'); img.src=e.target.result; img.alt=''; img.id='thumb-'+id; img.style.cssText='width:100%;height:100%;object-fit:cover;'; thumb.replaceWith(img); }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }).catch(()=>location.reload());
}
</script>
@endsection
