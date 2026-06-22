@extends('layouts.main')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&family=Inter:wght@400;500;600;700&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
<style>
:root {
    --navy:#0a1628; --navy2:#112240; --navy3:#1a3358;
    --gold:#f0a500; --gold2:#ffc233;
    --text:#ccd6f6; --muted:#8892b0;
    --green:#2ecc71; --red:#ef476f;
    --border:rgba(255,255,255,.08);
}
*{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--navy);font-family:'Syne',sans-serif;color:var(--text);min-height:100vh;}

.page-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;padding:1.8rem 2.5rem 1.2rem;border-bottom:1px solid rgba(240,165,0,.15);}
.page-header h1{font-size:1.6rem;font-weight:800;color:#fff;}
.page-header h1 span{color:var(--gold);}
.page-header p{font-size:.78rem;color:var(--muted);margin-top:.25rem;font-family:'DM Mono',monospace;}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.2rem;border-radius:8px;font-family:'Syne',sans-serif;font-weight:700;font-size:.82rem;border:none;cursor:pointer;text-decoration:none;transition:all .2s;white-space:nowrap;}
.btn-gold{background:var(--gold);color:var(--navy);}
.btn-gold:hover{background:var(--gold2);transform:translateY(-1px);}
.btn-navy{background:var(--navy2);color:var(--text);border:1px solid var(--border);}
.btn-navy:hover{background:var(--navy3);}
.alert{margin:.8rem 2.5rem;padding:.9rem 1.2rem;border-radius:10px;font-size:.88rem;}
.alert-success{background:rgba(46,204,113,.12);border:1px solid rgba(46,204,113,.3);color:var(--green);}

/* Two-column layout */
.settings-layout{display:grid;grid-template-columns:1fr 420px;gap:0;min-height:calc(100vh - 90px);}
@media(max-width:1100px){.settings-layout{grid-template-columns:1fr;}}
.settings-left{padding:2rem 2.5rem;border-right:1px solid var(--border);overflow-y:auto;display:flex;flex-direction:column;gap:1.8rem;}
.settings-right{background:var(--navy2);position:sticky;top:0;height:100vh;overflow-y:auto;display:flex;flex-direction:column;}
.preview-header{padding:1.2rem 1.5rem;border-bottom:1px solid var(--border);background:var(--navy3);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.preview-header h3{color:#fff;font-size:.9rem;font-weight:800;}
.preview-header p{color:var(--muted);font-size:.72rem;margin-top:2px;}
.preview-area{flex:1;padding:1.5rem;display:flex;flex-direction:column;align-items:center;gap:.8rem;overflow-y:auto;}
.preview-save{padding:1rem 1.5rem;border-top:1px solid var(--border);background:var(--navy3);display:flex;gap:.7rem;justify-content:flex-end;flex-shrink:0;}

.scard{background:var(--navy2);border:1px solid var(--border);border-radius:16px;overflow:hidden;}
.scard-head{background:var(--navy3);padding:.9rem 1.4rem;display:flex;align-items:center;gap:.75rem;border-bottom:1px solid var(--border);}
.scard-icon{width:34px;height:34px;background:var(--gold);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;}
.scard-head h2{color:#fff;font-size:.9rem;font-weight:800;}
.scard-head p{color:var(--muted);font-size:.72rem;margin-top:1px;}
.scard-body{padding:1.4rem;}

.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:.9rem;margin-bottom:1rem;}
.form-grid.g1{grid-template-columns:1fr;}
@media(max-width:700px){.form-grid{grid-template-columns:1fr;}}
.field{display:flex;flex-direction:column;gap:.4rem;}
.field label{font-size:.7rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}
.field input,.field select{background:var(--navy);border:1.5px solid rgba(255,255,255,.1);color:var(--text);font-family:'Syne',sans-serif;font-size:.85rem;padding:.6rem .9rem;border-radius:10px;outline:none;transition:border-color .2s;}
.field input:focus,.field select:focus{border-color:var(--gold);}
.toggle-row{display:flex;align-items:center;gap:.75rem;padding:.65rem .9rem;background:var(--navy);border-radius:10px;border:1px solid rgba(255,255,255,.07);cursor:pointer;}
.toggle-row input[type=checkbox]{width:17px;height:17px;accent-color:var(--gold);flex-shrink:0;}
.toggle-label{font-size:.82rem;font-weight:600;color:var(--text);}
.toggle-sub{font-size:.7rem;color:var(--muted);margin-top:1px;}
.sdivider{height:1px;background:var(--border);margin:1.1rem 0;}
.slabel{font-size:.68rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:.7rem;display:flex;align-items:center;gap:.5rem;}
.slabel::after{content:'';flex:1;height:1px;background:var(--border);}

/* Color presets */
.color-presets{display:flex;gap:.55rem;flex-wrap:wrap;margin-bottom:1rem;}
.cp{width:34px;height:34px;border-radius:8px;cursor:pointer;border:2.5px solid transparent;transition:all .2s;flex-shrink:0;}
.cp:hover{transform:scale(1.14);border-color:rgba(255,255,255,.5);}
.cp.active{border-color:#fff;box-shadow:0 0 0 3px rgba(255,255,255,.25);}
.color-swatch-field label{font-size:.68rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;display:block;margin-bottom:.4rem;}
.color-swatch-wrap{display:flex;gap:.5rem;align-items:center;}
.color-swatch-wrap input[type=color]{width:44px;height:38px;border-radius:8px;padding:.2rem;border:1.5px solid rgba(255,255,255,.1);cursor:pointer;background:var(--navy);}
.color-hex{background:var(--navy);border:1.5px solid rgba(255,255,255,.1);color:var(--text);font-family:'DM Mono',monospace;font-size:.8rem;padding:.5rem .7rem;border-radius:8px;width:90px;outline:none;transition:border-color .2s;}
.color-hex:focus{border-color:var(--gold);}

/* Upload boxes */
.upload-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.8rem;}
.upload-box{border:2px dashed rgba(255,255,255,.12);border-radius:12px;padding:1rem;text-align:center;cursor:pointer;transition:all .2s;position:relative;background:var(--navy);}
.upload-box:hover{border-color:var(--gold);background:rgba(240,165,0,.03);}
.upload-box input{position:absolute;inset:0;opacity:0;cursor:pointer;}
.ub-preview{width:52px;height:52px;border-radius:8px;margin:0 auto .5rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem;background:rgba(255,255,255,.04);border:1px solid var(--border);}
.ub-preview img{width:100%;height:100%;object-fit:contain;border-radius:7px;}
.ub-title{font-size:.75rem;font-weight:700;color:var(--text);margin-bottom:.2rem;}
.ub-sub{font-size:.65rem;color:var(--muted);}

.size-opt{background:var(--navy);border:2px solid rgba(255,255,255,.08);border-radius:10px;padding:.7rem .5rem;cursor:pointer;text-align:center;transition:all .2s;position:relative;}
.size-opt input[type=radio]{position:absolute;opacity:0;}
.size-opt.checked{border-color:var(--gold);background:rgba(240,165,0,.06);}
.size-opt:hover{border-color:rgba(240,165,0,.35);}
.size-icon{font-size:.9rem;margin-bottom:.3rem;color:var(--muted);}
.size-opt.checked .size-icon{color:var(--gold);}
.size-name{font-size:.72rem;font-weight:700;color:#fff;margin-bottom:.15rem;}

/* Live preview card */
.live-card-wrap{
    width:200px;
    height:300px;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 10px 36px rgba(0,0,0,.55);
    position:relative;flex-shrink:0;transition:all .3s;
}
.preview-label{font-size:.65rem;font-weight:700;color:var(--muted);letter-spacing:.1em;text-transform:uppercase;font-family:'DM Mono',monospace;text-align:center;width:100%;}
.preview-note{font-size:.62rem;color:var(--muted);text-align:center;font-family:'DM Mono',monospace;line-height:1.6;}
</style>

@if(session('success'))
<div class="alert alert-success">✔ {{ session('success') }}</div>
@endif

<div class="page-header">
    <div>
        <h1>Card <span>Settings</span></h1>
        <p>Colors · School info · Validity · Logo · Signature</p>
    </div>
    <a href="{{ route('admin.identity-cards.index') }}" class="btn btn-navy">← Back to Cards</a>
</div>

<form method="POST" action="{{ route('admin.identity-cards.save-settings') }}" enctype="multipart/form-data" id="settingsForm">
@csrf
<div class="settings-layout">

<!-- ════ LEFT ════ -->
<div class="settings-left">

    <!-- 1. COLOR SCHEME -->
    <div class="scard">
        <div class="scard-head">
            <div class="scard-icon">🎨</div>
            <div><h2>Color Scheme</h2><p>Colors applied live to all identity cards</p></div>
        </div>
        <div class="scard-body">
            <div class="slabel">Quick Presets</div>
            <div class="color-presets">
                @php $presets = [
                    ['label'=>'Navy Gold',  'p'=>'#1565c0','a'=>'#f0a500','t'=>'#ffffff','bg1'=>'#1565c0','bg2'=>'#f0a500'],
                    ['label'=>'Forest',     'p'=>'#1b5e20','a'=>'#ffca28','t'=>'#ffffff','bg1'=>'#1b5e20','bg2'=>'#ffca28'],
                    ['label'=>'Maroon',     'p'=>'#880e4f','a'=>'#f06292','t'=>'#ffffff','bg1'=>'#880e4f','bg2'=>'#f06292'],
                    ['label'=>'Deep Blue',  'p'=>'#1a237e','a'=>'#82b1ff','t'=>'#ffffff','bg1'=>'#1a237e','bg2'=>'#82b1ff'],
                    ['label'=>'Purple',     'p'=>'#4a148c','a'=>'#ce93d8','t'=>'#ffffff','bg1'=>'#4a148c','bg2'=>'#ce93d8'],
                    ['label'=>'Teal',       'p'=>'#004d40','a'=>'#80cbc4','t'=>'#ffffff','bg1'=>'#004d40','bg2'=>'#80cbc4'],
                    ['label'=>'Crimson',    'p'=>'#7f0000','a'=>'#ef9a9a','t'=>'#ffffff','bg1'=>'#7f0000','bg2'=>'#ef9a9a'],
                    ['label'=>'Indigo',     'p'=>'#1a237e','a'=>'#ffd180','t'=>'#ffffff','bg1'=>'#1a237e','bg2'=>'#ffd180'],
                    ['label'=>'Orange',     'p'=>'#bf360c','a'=>'#ffb300','t'=>'#ffffff','bg1'=>'#bf360c','bg2'=>'#ffb300'],
                    ['label'=>'Slate',      'p'=>'#263238','a'=>'#90a4ae','t'=>'#ffffff','bg1'=>'#263238','bg2'=>'#90a4ae'],
                    ['label'=>'Neon',       'p'=>'#050d1a','a'=>'#00ffc8','t'=>'#ffffff','bg1'=>'#050d1a','bg2'=>'#00ffc8'],
                    ['label'=>'Rose',       'p'=>'#880e4f','a'=>'#ffd180','t'=>'#ffffff','bg1'=>'#b71c1c','bg2'=>'#ffd180'],
                ]; @endphp
                @foreach($presets as $pr)
                <div class="cp" title="{{ $pr['label'] }}"
                     style="background:linear-gradient(135deg,{{ $pr['bg1'] }},{{ $pr['bg2'] }})"
                     onclick="applyPreset('{{ $pr['p'] }}','{{ $pr['a'] }}','{{ $pr['t'] }}',this)">
                </div>
                @endforeach
            </div>
            <div class="sdivider"></div>
            <div class="slabel">Custom Colors</div>
            <div style="display:flex;gap:.8rem;flex-wrap:wrap;">
                @foreach([
                    ['primary_color','primaryColor','primaryHex','Primary (background)'],
                    ['accent_color', 'accentColor', 'accentHex', 'Accent (highlights)'],
                    ['text_color',   'textColor',   'textHex',   'Text on card'],
                ] as [$name,$cid,$hid,$lbl])
                <div class="color-swatch-field">
                    <label>{{ $lbl }}</label>
                    <div class="color-swatch-wrap">
                        <input type="color" name="{{ $name }}" id="{{ $cid }}"
                               value="{{ old($name, $settings->$name ?? '#1565c0') }}"
                               oninput="syncHex('{{ $cid }}','{{ $hid }}');updatePreview()">
                        <input type="text" class="color-hex" id="{{ $hid }}"
                               value="{{ old($name, $settings->$name ?? '#1565c0') }}"
                               oninput="syncColor('{{ $hid }}','{{ $cid }}');updatePreview()" maxlength="7">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 2. SCHOOL INFO (read-only display — hardcoded constants) -->
    <div class="scard">
        <div class="scard-head">
            <div class="scard-icon">🏫</div>
            <div><h2>School Constants</h2><p>Permanently hardcoded on every card</p></div>
        </div>
        <div class="scard-body">
            <div style="background:var(--navy);border-radius:10px;padding:1rem;font-family:'DM Mono',monospace;font-size:.75rem;line-height:2;color:var(--text);">
                <span style="color:var(--gold);">Name :</span> SARASWATI SECONDARY SCHOOL<br>
                <span style="color:var(--gold);">Addr :</span> DAMAK-9, ITAVATTA, JHAPA<br>
                <span style="color:var(--gold);">Tel  :</span> 023-570620 · 9852675320 / 9815031213<br>
                <span style="color:var(--gold);">Email:</span> saraswatitechschool@gmail.com<br>
                <span style="color:var(--gold);">Web  :</span> www.saraswatidamak.edu.np<br>
                <span style="color:var(--gold);">Head :</span> Sitaram Dhakal, Principal
            </div>
            <p style="font-size:.7rem;color:var(--muted);margin-top:.8rem;">To change these, edit the <code>$SW_*</code> constants in <code>card.blade.php</code>.</p>
        </div>
    </div>

    <!-- 3. VALIDITY -->
    <div class="scard">
        <div class="scard-head">
            <div class="scard-icon">📅</div>
            <div><h2>Validity Period</h2><p>Shown at bottom of every card</p></div>
        </div>
        <div class="scard-body">
            <div class="form-grid">
                <div class="field">
                    <label>Valid From</label>
                    <input type="text" name="valid_from" value="{{ old('valid_from',$settings->valid_from) }}" placeholder="2081 BS / 2024 AD">
                </div>
                <div class="field">
                    <label>Valid Until</label>
                    <input type="text" name="valid_until" value="{{ old('valid_until',$settings->valid_until) }}" placeholder="2082 BS / 2025 AD" oninput="updatePreview()">
                </div>
            </div>
        </div>
    </div>

    <!-- 4. IMAGES -->
    <div class="scard">
        <div class="scard-head">
            <div class="scard-icon">🖼</div>
            <div><h2>Images & Signature</h2><p>Override the embedded logo · upload signature</p></div>
        </div>
        <div class="scard-body">
            <div class="upload-grid">
                @foreach([
                    ['logo','logoPreview','Override Logo','🏫','logo_path'],
                    ['principal_signature','sigPreview','Principal Signature','✍️','principal_signature_path'],
                    ['stamp','stampPreview','School Stamp','🔏','stamp_path'],
                ] as [$field,$pid,$title,$icon,$pathKey])
                <div class="field">
                    <label>{{ $title }}</label>
                    <div class="upload-box" onclick="this.querySelector('input').click()">
                        <input type="file" name="{{ $field }}" accept="image/*" onchange="previewFile(this,'{{ $pid }}')">
                        <div class="ub-preview" id="{{ $pid }}">
                            @if($settings->$pathKey ?? null)
                                <img src="{{ asset('storage/'.$settings->$pathKey) }}" alt="">
                            @else {{ $icon }} @endif
                        </div>
                        <div class="ub-title">{{ $title }}</div>
                        <div class="ub-sub">PNG/JPG · Max 2MB</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="sdivider"></div>
            <div class="form-grid">
                <label class="toggle-row" for="showPhotoToggle">
                    <input type="hidden" name="show_photo" value="0">
                    <input type="checkbox" id="showPhotoToggle" name="show_photo" value="1" {{ $settings->show_photo?'checked':'' }}>
                    <div><div class="toggle-label">Show photo on card</div><div class="toggle-sub">Uncheck to hide photo slot</div></div>
                </label>
                <label class="toggle-row" for="showBarcodeToggle">
                    <input type="hidden" name="show_barcode" value="0">
                    <input type="checkbox" id="showBarcodeToggle" name="show_barcode" value="1" {{ ($settings->show_barcode??false)?'checked':'' }}>
                    <div><div class="toggle-label">Show barcode slot</div><div class="toggle-sub">Barcode placeholder at bottom</div></div>
                </label>
            </div>
        </div>
    </div>

    {{-- hidden fields needed by controller --}}
    <input type="hidden" name="school_name"   value="Saraswati Secondary School">
    <input type="hidden" name="card_design"   value="saraswati">
    <input type="hidden" name="card_shape"    value="rounded">
    <input type="hidden" name="card_size"     value="standard">

    <div style="padding-bottom:2rem;"></div>
</div>

<!-- ════ RIGHT PREVIEW ════ -->
<div class="settings-right">
    <div class="preview-header">
        <div><h3>🪪 Live Card Preview</h3><p>3.8" × 2.6" portrait · Updates instantly</p></div>
        <a href="{{ route('admin.identity-cards.index') }}" class="btn btn-navy" style="font-size:.72rem;padding:.4rem .8rem;">Cards →</a>
    </div>
    <div class="preview-area">
        <div class="preview-label">Student Card</div>
        <div class="live-card-wrap" id="liveCard"></div>
        <div class="preview-label" style="margin-top:.5rem;">Teacher Card</div>
        <div class="live-card-wrap" id="liveCardTeacher"></div>
        <div class="preview-note">Preview is scaled down.<br>Printed size: 3.8" × 2.6" (96mm × 66mm)</div>
    </div>
    <div class="preview-save">
        <a href="{{ route('admin.identity-cards.index') }}" class="btn btn-navy">Cancel</a>
        <button type="submit" class="btn btn-gold" form="settingsForm">💾 Save Settings</button>
    </div>
</div>

</div>
</form>

<script>
function syncHex(cid,hid){document.getElementById(hid).value=document.getElementById(cid).value;}
function syncColor(hid,cid){const v=document.getElementById(hid).value;if(/^#[0-9a-fA-F]{6}$/.test(v))document.getElementById(cid).value=v;}
function applyPreset(p,a,t,el){
    document.querySelectorAll('.cp').forEach(o=>o.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('primaryColor').value=p; document.getElementById('primaryHex').value=p;
    document.getElementById('accentColor').value=a;  document.getElementById('accentHex').value=a;
    document.getElementById('textColor').value=t;    document.getElementById('textHex').value=t;
    updatePreview();
}
function previewFile(input,tid){
    if(!input.files||!input.files[0])return;
    const r=new FileReader();
    r.onload=e=>{const w=document.getElementById(tid);w.innerHTML=`<img src="${e.target.result}" style="width:100%;height:100%;object-fit:contain;border-radius:7px;">`; };
    r.readAsDataURL(input.files[0]);
}
function updatePreview(){renderPreview();}

function renderPreview(){
    const p  = document.getElementById('primaryColor').value||'#1565c0';
    const a  = document.getElementById('accentColor').value||'#f0a500';
    const t  = document.getElementById('textColor').value||'#ffffff';
    const vt = document.getElementById('valid_until')?.value||'2083/02/32';

    const makeCard = (role) => `
    <div style="width:100%;height:100%;position:relative;overflow:hidden;font-family:'Inter',sans-serif;border-radius:12px;">
      <!-- bg layers -->
      <div style="position:absolute;inset:0;background:linear-gradient(175deg,${p} 0%,${hexDarken(p,40)} 100%);z-index:0;"></div>
      <div style="position:absolute;top:0;left:0;right:0;height:45%;background:#f0f5ff;border-radius:0 0 58% 58%/0 0 62% 62%;z-index:1;"></div>
      <div style="position:absolute;top:11%;left:44%;right:0;height:36%;background:${hexMix(p,'#fff',80)};border-radius:100% 0 0 0/90% 0 0 0;z-index:2;"></div>
      <!-- logo circle -->
      <div style="position:absolute;top:5%;left:50%;transform:translateX(-50%);width:19%;aspect-ratio:1;border-radius:50%;border:2px solid #fff;background:#fff;z-index:10;display:flex;align-items:center;justify-content:center;font-size:.9rem;box-shadow:0 3px 10px rgba(0,0,0,.25);">🏫</div>
      <!-- school name -->
      <div style="position:absolute;top:27%;left:0;right:0;text-align:center;z-index:10;padding:0 4%;">
        <div style="font-family:'Syne',sans-serif;font-size:.52rem;font-weight:900;color:${p};text-transform:uppercase;letter-spacing:.05em;line-height:1.0;">SARASWATI</div>
        <div style="font-family:'Syne',sans-serif;font-size:.42rem;font-weight:800;color:#c62828;text-transform:uppercase;letter-spacing:.04em;line-height:1.1;margin-top:1px;">SECONDARY SCHOOL</div>
        <div style="font-size:.3rem;font-weight:700;color:#c62828;text-transform:uppercase;margin-top:1.5px;">DAMAK-9, ITAVATTA, JHAPA</div>
      </div>
      <!-- divider -->
      <div style="position:absolute;top:43%;left:6%;right:6%;height:.5px;background:linear-gradient(90deg,transparent,${p},#c62828,${p},transparent);z-index:10;"></div>
      <!-- photo -->
      <div style="position:absolute;top:45%;left:50%;transform:translateX(-50%);width:22%;aspect-ratio:.82;border-radius:5px;border:2.5px solid #fff;background:#d0dce8;z-index:10;display:flex;align-items:center;justify-content:center;font-size:1rem;box-shadow:0 4px 12px rgba(0,0,0,.35);">👤</div>
      <!-- side tab -->
      <div style="position:absolute;left:0;top:45%;width:4%;height:27%;background:${role==='teacher'?'#1a237e':'#2e7d32'};border-radius:0 3px 3px 0;z-index:10;display:flex;align-items:center;justify-content:center;writing-mode:vertical-rl;text-orientation:mixed;transform:rotate(180deg);">
        <span style="font-size:.18rem;font-weight:900;color:${role==='teacher'?'#f0a500':'#ffeb3b'};letter-spacing:.12em;text-transform:uppercase;white-space:nowrap;font-family:'Roboto Condensed',sans-serif;">${role==='teacher'?"TEACHER'S IDENTITY CARD":"STUDENT'S IDENTITY CARD"}</span>
      </div>
      <!-- type badge -->
      <div style="position:absolute;top:73%;left:0;right:0;text-align:center;z-index:10;">
        <span style="display:inline-block;font-size:.28rem;font-weight:800;color:#fff;background:rgba(0,0,0,.28);padding:1.5px 8px;border-radius:20px;letter-spacing:.1em;text-transform:uppercase;border:0.5px solid rgba(255,255,255,.28);">✦ ${role==='teacher'?'TEACHER':'STUDENT'} IDENTITY CARD ✦</span>
      </div>
      <!-- info -->
      <div style="position:absolute;top:77%;left:5%;right:5%;z-index:10;">
        <div style="font-size:.38rem;font-weight:800;color:${t};font-family:'Syne',sans-serif;text-align:center;margin-bottom:2%;">${role==='teacher'?'Ram Prasad Sharma':'Basanta Chapagain'}</div>
        <div style="display:flex;font-size:.3rem;line-height:1.7;color:rgba(255,255,255,.92);">
          <span style="min-width:30%;color:#fff;font-weight:700;">${role==='teacher'?'Subject':'Class'}</span>
          <span style="margin-right:2px;color:rgba(255,255,255,.6);">:</span>
          <span style="color:#b9f6ca;">${role==='teacher'?'Mathematics':'10 (Technical)'}</span>
        </div>
        <div style="display:flex;font-size:.3rem;line-height:1.7;color:rgba(255,255,255,.92);">
          <span style="min-width:30%;color:#fff;font-weight:700;">Contact</span>
          <span style="margin-right:2px;color:rgba(255,255,255,.6);">:</span>
          <span style="color:#b9f6ca;">9814060582</span>
        </div>
      </div>
      <!-- valid + sig -->
      <div style="position:absolute;bottom:8%;left:5%;right:5%;z-index:10;display:flex;align-items:flex-end;justify-content:space-between;">
        <div style="font-size:.25rem;color:rgba(255,255,255,.7);">Valid Till: ${vt}</div>
        <div style="text-align:center;">
          <svg width="36" height="12" viewBox="0 0 36 12"><path d="M2,8 C4,5 7,4 9,6 C10,7 9,9 11,7" stroke="white" stroke-width=".9" fill="none" stroke-linecap="round"/><path d="M11,7 C13,5 15,3 17,5 C18,6 18,8 20,7" stroke="white" stroke-width=".9" fill="none" stroke-linecap="round"/><path d="M20,7 C22,5 25,4 27,6 C28,8 27,9 29,8 C31,7 33,6 34,7" stroke="white" stroke-width=".9" fill="none" stroke-linecap="round"/></svg>
          <div style="font-size:.22rem;color:rgba(255,255,255,.7);margin-top:1px;">Sitaram Dhakal, Principal</div>
        </div>
      </div>
      <!-- footer -->
      <div style="position:absolute;bottom:0;left:0;right:0;height:7%;background:linear-gradient(90deg,#bf360c,#e64a19,#f57c00,#f9a825);z-index:10;display:flex;align-items:center;padding:0 2%;gap:1.5%;">
        <span style="width:1.5%;aspect-ratio:1;border-radius:50%;background:#fff;flex-shrink:0;"></span>
        <span style="font-size:.22rem;color:#fff;font-weight:700;font-family:'Roboto Condensed',sans-serif;white-space:nowrap;">023-570620</span>
        <span style="width:1.5%;aspect-ratio:1;border-radius:50%;background:#fff;flex-shrink:0;"></span>
        <span style="font-size:.22rem;color:#fff;font-weight:700;font-family:'Roboto Condensed',sans-serif;white-space:nowrap;">saraswatitechschool@gmail.com</span>
        <span style="width:1.5%;aspect-ratio:1;border-radius:50%;background:#fff;flex-shrink:0;"></span>
        <span style="font-size:.22rem;color:#fff;font-weight:700;font-family:'Roboto Condensed',sans-serif;white-space:nowrap;">www.saraswatidamak.edu.np</span>
      </div>
    </div>`;

    document.getElementById('liveCard').innerHTML        = makeCard('student');
    document.getElementById('liveCardTeacher').innerHTML = makeCard('teacher');
}

/* Simple hex helpers for preview */
function hexDarken(hex,pct){
    let r=parseInt(hex.slice(1,3),16),g=parseInt(hex.slice(3,5),16),b=parseInt(hex.slice(5,7),16);
    const f=(c)=>Math.max(0,Math.round(c*(1-pct/100))).toString(16).padStart(2,'0');
    return '#'+f(r)+f(g)+f(b);
}
function hexMix(hex,hex2,pct){
    const p=pct/100;
    const r1=parseInt(hex.slice(1,3),16),g1=parseInt(hex.slice(3,5),16),b1=parseInt(hex.slice(5,7),16);
    const r2=parseInt(hex2.slice(1,3),16),g2=parseInt(hex2.slice(3,5),16),b2=parseInt(hex2.slice(5,7),16);
    const f=(a,b)=>Math.round(a*p+b*(1-p)).toString(16).padStart(2,'0');
    return '#'+f(r1,r2)+f(g1,g2)+f(b1,b2);
}

document.addEventListener('DOMContentLoaded', renderPreview);
</script>
@endsection
