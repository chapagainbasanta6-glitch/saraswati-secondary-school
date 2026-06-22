<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Upload | Teacher</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:#0d1b35; --navy2:#162444; --gold:#e9a800;
            --cream:#f5f6fa; --white:#fff; --text:#1e293b;
            --muted:#64748b; --border:#e2e8f0;
            --green:#059669; --green-lt:#d1fae5;
            --red:#dc2626; --red-lt:#fee2e2;
            --radius:12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--cream); color:var(--text); font-size:14px; }

        /* TOPBAR */
        .topbar {
            position:sticky; top:0; z-index:100; height:64px;
            background:var(--navy); display:flex; justify-content:space-between;
            align-items:center; padding:0 28px;
            box-shadow:0 2px 12px rgba(0,0,0,.18);
        }
        .brand { display:flex; align-items:center; gap:12px; }
        .brand-logo { width:38px; height:38px; border-radius:50%; border:2px solid var(--gold); object-fit:cover; }
        .brand-name { font-family:'Playfair Display',serif; font-size:17px; color:#fff; }
        .top-right { display:flex; align-items:center; gap:10px; }
        .role-pill { background:var(--gold); color:var(--navy); padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
        .btn-back { text-decoration:none; background:rgba(255,255,255,.12); color:#fff; padding:8px 14px; border-radius:8px; font-size:13px; font-weight:600; transition:.2s; }
        .btn-back:hover { background:rgba(255,255,255,.22); }

        .wrap { max-width:900px; margin:auto; padding:28px 24px; }

        /* HERO */
        .hero {
            background:var(--navy); border-radius:16px; padding:28px 32px;
            margin-bottom:24px; color:#fff; position:relative; overflow:hidden;
        }
        .hero::before {
            content:''; position:absolute; right:-40px; top:-40px;
            width:200px; height:200px;
            background:radial-gradient(circle,rgba(233,168,0,.2) 0%,transparent 70%);
        }
        .hero h1 { font-family:'Playfair Display',serif; font-size:26px; margin-bottom:6px; }
        .hero p  { color:#94a3b8; font-size:13px; }

        /* ALERT */
        .alert { display:flex; align-items:center; gap:10px; padding:12px 16px;
                 border-radius:10px; font-size:13px; font-weight:600; margin-bottom:18px; }
        .alert-success { background:var(--green-lt); color:#065f46; border:1px solid #a7f3d0; }
        .alert-error   { background:var(--red-lt); color:#991b1b; border:1px solid #fca5a5; }

        /* UPLOAD CARD */
        .upload-card {
            background:var(--white); border:1px solid var(--border);
            border-radius:var(--radius); padding:28px; margin-bottom:24px;
            box-shadow:0 2px 12px rgba(0,0,0,.04);
        }
        .card-title { font-family:'Playfair Display',serif; font-size:17px; color:var(--navy); margin-bottom:20px; display:flex; align-items:center; gap:8px; }

        /* TYPE TOGGLE */
        .type-row { display:flex; gap:10px; margin-bottom:20px; }
        .type-btn {
            flex:1; padding:11px; border:2px solid var(--border); border-radius:10px;
            text-align:center; cursor:pointer; font-weight:600; font-size:14px;
            transition:.2s; background:var(--white); color:var(--muted);
        }
        .type-btn.active { border-color:var(--gold); background:#fef9c3; color:var(--navy); }

        /* FORM */
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px; }
        .form-row.full { grid-template-columns:1fr; }
        .fg { display:flex; flex-direction:column; gap:5px; }
        .fg label { font-size:12px; font-weight:600; color:var(--navy); }
        .fg input, .fg select {
            padding:9px 12px; border:1.5px solid var(--border); border-radius:8px;
            font-family:'Inter',sans-serif; font-size:13px; background:#fff;
            transition:border-color .2s;
        }
        .fg input:focus, .fg select:focus {
            outline:none; border-color:var(--gold);
            box-shadow:0 0 0 3px rgba(233,168,0,.12);
        }

        /* DROP ZONE */
        .drop-zone {
            border:2px dashed var(--gold); border-radius:12px; padding:36px 20px;
            text-align:center; cursor:pointer; transition:.3s; background:#fefdf7;
            margin-bottom:14px;
        }
        .drop-zone:hover, .drop-zone.dragover { background:#fef9c3; }
        .drop-zone .dz-icon { font-size:38px; margin-bottom:10px; }
        .drop-zone p { color:var(--muted); font-size:13px; }
        #preview-wrap { display:none; text-align:center; margin-bottom:14px; }
        #preview-img  { max-width:100%; max-height:180px; border-radius:10px; box-shadow:0 4px 14px rgba(0,0,0,.1); }
        #preview-name { margin-top:8px; font-size:12px; color:var(--muted); }

        /* SUBMIT */
        .submit-btn {
            background:var(--navy); color:var(--gold); border:none;
            padding:12px 28px; border-radius:10px; font-weight:700;
            font-size:14px; cursor:pointer; font-family:'Inter',sans-serif;
            transition:.2s; width:100%; margin-top:8px;
        }
        .submit-btn:hover { background:#1e3a6e; }

        /* UPLOADS TABLE */
        .table-card {
            background:var(--white); border:1px solid var(--border);
            border-radius:var(--radius); overflow:hidden;
            box-shadow:0 2px 12px rgba(0,0,0,.04);
        }
        .table-hd { background:var(--navy2); padding:14px 20px; }
        .table-hd h3 { font-size:14px; font-weight:600; color:#fff; }
        .tbl-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead tr { background:#f8fafc; }
        thead th { padding:10px 14px; font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.4px; text-align:left; border-bottom:1px solid var(--border); white-space:nowrap; }
        tbody tr { border-bottom:1px solid var(--border); transition:background .12s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:#f8faff; }
        td { padding:11px 14px; font-size:13px; vertical-align:middle; }
        .thumb { width:60px; height:44px; object-fit:cover; border-radius:8px; }
        .badge-img { background:#dbeafe; color:#1e40af; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .badge-vid { background:#fef9c3; color:#92400e; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .del-btn { background:var(--red-lt); color:var(--red); border:none; padding:4px 12px; border-radius:6px; font-size:12px; font-weight:700; cursor:pointer; font-family:'Inter',sans-serif; transition:.2s; }
        .del-btn:hover { background:#fca5a5; }
        .empty { text-align:center; color:var(--muted); padding:28px; font-size:13px; }

        @media(max-width:640px) {
            .form-row { grid-template-columns:1fr; }
            .type-row { flex-direction:column; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">
        <img class="brand-logo"
             src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGj3mFIbjWakW8cE4e8hOTDzXg3TTkHcLzNeDdNOQdwvJQNmxj-z15HURaCV-uFIcqDG1zNsNahFJt626kX1DRC&_nc_ohc=EucBv1iQ2scQ7kNvwEW2tLZ&_nc_oc=Adqed59uXiQSM-CLKrpzJtIq4pcjcW7lfcgAaWysdnlzyxdfGuP0UAgSDHT8Mylg-_w&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=GmIh7s6JOWPFm46BvzKM1Q&_nc_ss=7b2a8&oh=00_Af_dlo9JcI4nTMCFxMc_U4k_wD4FfaMtiPYI-0MKjDv25w&oe=6A2BF25D"
             alt="Logo">
        <span class="brand-name">Saraswati Secondary School</span>
    </div>
    <div class="top-right">
        <span class="role-pill">TEACHER</span>
        <a href="{{ route('teacher.dashboard') }}" class="btn-back">← Dashboard</a>
    </div>
</header>

<div class="wrap">

    <div class="hero">
        <h1>🖼️ Gallery Upload</h1>
        <p>Upload photos and videos to the school gallery. They will be visible to all visitors on the website.</p>
    </div>

    @if(session('gallery_success'))
        <div class="alert alert-success">✅ {{ session('gallery_success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">❌ {{ $errors->first() }}</div>
    @endif

    {{-- UPLOAD FORM --}}
    <div class="upload-card">
        <div class="card-title">📤 Add New Item</div>

        <form method="POST" action="{{ route('teacher.gallery.store') }}" enctype="multipart/form-data" id="galleryForm">
            @csrf

            {{-- TYPE --}}
            <div class="type-row">
                <div class="type-btn active" onclick="setType('image')" id="btn-image">📸 Photo</div>
                <div class="type-btn" onclick="setType('video')" id="btn-video">🎥 Video</div>
            </div>
            <input type="hidden" name="type" id="typeInput" value="image">

            {{-- ALBUM + TITLE --}}
            <div class="form-row">
                <div class="fg">
                    <label>Album / Category</label>
                    <input type="text" name="album"
                           placeholder="e.g. Sports, Educational Tour, Farewell…"
                           value="{{ old('album') }}">
                </div>
                <div class="fg">
                    <label>Title (optional)</label>
                    <input type="text" name="title"
                           placeholder="Caption for this item"
                           value="{{ old('title') }}">
                </div>
            </div>

            {{-- IMAGE UPLOAD --}}
            <div id="imageSection">
                <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                    <div class="dz-icon">🖼️</div>
                    <p>Click to browse or drag & drop your photo here</p>
                    <p style="font-size:12px;color:#aaa;margin-top:6px;">JPG, PNG, WEBP, GIF — max 5MB</p>
                </div>
                <input type="file" id="fileInput" name="file" accept="image/*"
                       style="display:none" onchange="previewFile(event)">
                <div id="preview-wrap">
                    <img id="preview-img" src="" alt="Preview">
                    <p id="preview-name"></p>
                </div>
            </div>

            {{-- VIDEO URL --}}
            <div id="videoSection" style="display:none;">
                <div class="fg">
                    <label>Video URL (Facebook / YouTube)</label>
                    <input type="url" name="video_url"
                           placeholder="https://www.facebook.com/reel/… or https://youtu.be/…"
                           value="{{ old('video_url') }}">
                </div>
            </div>

            <button type="submit" class="submit-btn">📤 Upload & Save</button>
        </form>
    </div>

    {{-- MY UPLOADS --}}
    <div class="table-card">
        <div class="table-hd">
            <h3>My Uploads ({{ $myUploads->count() }})</h3>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Title</th>
                        <th>Album</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($myUploads as $item)
                    <tr>
                        <td>
                            @if($item->type === 'image')
                                <img src="{{ asset('storage/'.$item->file) }}" class="thumb" alt="">
                            @else
                                <span style="font-size:26px;">🎬</span>
                            @endif
                        </td>
                        <td>{{ $item->title ?? '—' }}</td>
                        <td>{{ $item->album ?? '—' }}</td>
                        <td>
                            @if($item->type === 'image')
                                <span class="badge-img">📸 Image</span>
                            @else
                                <span class="badge-vid">🎥 Video</span>
                            @endif
                        </td>
                        <td style="color:var(--muted);">{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <form method="POST"
                                  action="{{ route('teacher.gallery.destroy', $item->id) }}"
                                  onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="del-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No uploads yet. Add your first photo or video above!</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function setType(type) {
    document.getElementById('typeInput').value = type;
    document.getElementById('btn-image').classList.toggle('active', type === 'image');
    document.getElementById('btn-video').classList.toggle('active', type === 'video');
    document.getElementById('imageSection').style.display = type === 'image' ? '' : 'none';
    document.getElementById('videoSection').style.display = type === 'video' ? '' : 'none';
}
function previewFile(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        document.getElementById('preview-img').src = ev.target.result;
        document.getElementById('preview-name').textContent = file.name;
        document.getElementById('preview-wrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
}
const dz = document.getElementById('dropZone');
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) {
        const input = document.getElementById('fileInput');
        const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
        previewFile({ target: input });
    }
});
</script>
</body>
</html>
