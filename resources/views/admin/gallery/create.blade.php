@extends('layouts.app')

@section('content')
<style>
.upload-wrap { max-width:600px; margin:40px auto; background:#fff;
               border-radius:16px; padding:36px;
               box-shadow:0 6px 30px rgba(0,0,0,0.09); }
.upload-wrap h2 { font-weight:700; margin-bottom:24px; color:#0d1b2a; }
.form-label  { font-weight:600; font-size:14px; color:#444; margin-bottom:6px; display:block; }
.form-ctrl   { width:100%; padding:10px 14px; border:1px solid #ddd;
               border-radius:8px; font-size:15px; margin-bottom:18px;
               transition:0.2s; }
.form-ctrl:focus { border-color:#0d6efd; outline:none;
                   box-shadow:0 0 0 3px rgba(13,110,253,0.15); }
.drop-zone { border:2px dashed #0d6efd; border-radius:12px; padding:40px 20px;
             text-align:center; cursor:pointer; transition:0.3s;
             background:#f8fbff; margin-bottom:18px; }
.drop-zone:hover, .drop-zone.dragover { background:#e8f1ff; }
.drop-zone p { margin:0; color:#666; }
.drop-zone .icon { font-size:40px; margin-bottom:10px; }
#preview-wrap { display:none; text-align:center; margin-bottom:18px; }
#preview-img  { max-width:100%; max-height:200px; border-radius:10px;
                box-shadow:0 4px 12px rgba(0,0,0,0.1); }
.btn-submit  { background:#0d6efd; color:#fff; border:none; padding:12px 30px;
               border-radius:8px; font-size:16px; font-weight:600;
               width:100%; cursor:pointer; transition:0.2s; }
.btn-submit:hover { background:#0b5ed7; }
.type-toggle { display:flex; gap:10px; margin-bottom:20px; }
.type-btn    { flex:1; padding:10px; border:2px solid #dee2e6; border-radius:8px;
               text-align:center; cursor:pointer; font-weight:600;
               transition:0.2s; background:#fff; }
.type-btn.active { border-color:#0d6efd; background:#e8f1ff; color:#0d6efd; }
.error-msg { color:#dc3545; font-size:13px; margin-top:-12px; margin-bottom:10px; }
</style>

<div class="container">
<div class="upload-wrap">

    <h2>📤 Add to Gallery</h2>

    @if($errors->any())
        <div style="background:#f8d7da;color:#842029;padding:12px;border-radius:8px;margin-bottom:16px;">
            @foreach($errors->all() as $e) <div>• {{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.gallery.store') }}"
          enctype="multipart/form-data" id="galleryForm">
        @csrf

        {{-- TYPE TOGGLE --}}
        <label class="form-label">Type</label>
        <div class="type-toggle">
            <div class="type-btn active" onclick="setType('image')" id="btn-image">
                📸 Photo
            </div>
            <div class="type-btn" onclick="setType('video')" id="btn-video">
                🎥 Video
            </div>
        </div>
        <input type="hidden" name="type" id="typeInput" value="image">

        {{-- ALBUM --}}
        <label class="form-label">Album / Category</label>
        <input type="text" name="album" class="form-ctrl"
               placeholder="e.g. Sports, Educational Tour, Farewell…"
               value="{{ old('album') }}">

        {{-- TITLE --}}
        <label class="form-label">Title (optional)</label>
        <input type="text" name="title" class="form-ctrl"
               placeholder="Caption for this photo/video"
               value="{{ old('title') }}">

        {{-- IMAGE UPLOAD --}}
        <div id="imageSection">
            <label class="form-label">Photo File</label>

            <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                <div class="icon">🖼️</div>
                <p>Click to browse or drag & drop your photo here</p>
                <p style="font-size:12px;color:#aaa;margin-top:6px;">
                    JPG, PNG, WEBP, GIF — max 5MB
                </p>
            </div>

            <input type="file" id="fileInput" name="file"
                   accept="image/*" style="display:none"
                   onchange="previewFile(event)">

            <div id="preview-wrap">
                <img id="preview-img" src="" alt="Preview">
                <p id="preview-name" style="margin-top:8px;font-size:13px;color:#666;"></p>
            </div>
        </div>

        {{-- VIDEO URL --}}
        <div id="videoSection" style="display:none;">
            <label class="form-label">Video URL (Facebook / YouTube)</label>
            <input type="url" name="video_url" class="form-ctrl"
                   placeholder="https://www.facebook.com/reel/…"
                   value="{{ old('video_url') }}">
        </div>

        <button type="submit" class="btn-submit">Upload & Save</button>

    </form>

    <div style="margin-top:16px;text-align:center;">
        <a href="{{ route('admin.gallery.index') }}"
           style="color:#0d6efd;font-size:14px;">← Back to Gallery</a>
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

function previewFile(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('preview-img').src = e.target.result;
        document.getElementById('preview-name').textContent = file.name;
        document.getElementById('preview-wrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
}

// Drag & drop
const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) {
        const input = document.getElementById('fileInput');
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        previewFile({ target: input });
    }
});
</script>
@endsection
