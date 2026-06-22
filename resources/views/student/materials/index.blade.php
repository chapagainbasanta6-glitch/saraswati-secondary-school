<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Materials | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f1e3c;
            --gold: #f0a500;
            --cream: #f8f9fc;
            --white: #ffffff;
            --text: #2d3748;
            --muted: #718096;
            --border: #e2e8f0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }

        .topbar {
            height: 70px; background: var(--navy);
            display: flex; justify-content: space-between;
            align-items: center; padding: 0 30px; color: white;
        }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { width: 42px; height: 42px; border-radius: 50%; border: 2px solid var(--gold); object-fit: cover; }
        .brand h2 { font-size: 20px; font-family: 'Playfair Display', serif; }
        .badge { background: var(--gold); color: var(--navy); padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; }
        .btn { text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: .3s; }
        .btn-light { background: white; color: var(--navy); }

        .container { max-width: 1100px; margin: auto; padding: 30px; }

        .hero {
            background: linear-gradient(135deg, #0f1e3c, #1f4d8f);
            color: white; padding: 35px; border-radius: 18px; margin-bottom: 25px;
        }
        .hero h1 { font-size: 32px; margin-bottom: 8px; font-family: 'Playfair Display', serif; }
        .hero p { color: #d6e2ff; }

        .filters {
            background: white; border-radius: 14px; padding: 20px 25px;
            border: 1px solid var(--border); margin-bottom: 25px;
            display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;
        }
        .filter-group { display: flex; flex-direction: column; gap: 6px; }
        .filter-group label { font-size: 12px; font-weight: 600; color: var(--muted); text-transform: uppercase; }
        .filter-group select {
            padding: 9px 14px; border: 1px solid var(--border);
            border-radius: 8px; font-size: 14px; font-family: 'DM Sans', sans-serif;
            background: #f7fafc; color: var(--text);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .material-card {
            background: white; border-radius: 16px; padding: 24px;
            border: 1px solid var(--border); transition: .3s;
        }
        .material-card:hover { transform: translateY(-4px); border-color: var(--gold); }

        .card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
        .card-title { font-size: 17px; font-weight: 600; color: var(--navy); line-height: 1.4; }
        .file-icon { font-size: 28px; }

        .card-desc { color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 16px; }

        .tags { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .tag {
            padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;
        }
        .tag-class { background: #ebf8ff; color: #2b6cb0; }
        .tag-stream { background: #f0fff4; color: #276749; }
        .tag-subject { background: #faf5ff; color: #6b46c1; }

        .download-btn {
            display: block; width: 100%; padding: 11px;
            background: var(--navy); color: white; text-align: center;
            border-radius: 9px; text-decoration: none; font-size: 14px; font-weight: 600;
            transition: .3s;
        }
        .download-btn:hover { background: #1f4d8f; }

        .empty {
            text-align: center; padding: 60px 20px;
            background: white; border-radius: 16px; border: 1px solid var(--border);
        }
        .empty p { color: var(--muted); font-size: 16px; margin-top: 10px; }

        .back-link { display: inline-block; margin-bottom: 20px; color: var(--muted); text-decoration: none; font-size: 14px; }
        .back-link:hover { color: var(--navy); }

        @media(max-width: 768px) {
            .topbar { padding: 0 15px; }
            .brand h2 { font-size: 16px; }
            .container { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png">
        <h2>Saraswati Secondary School</h2>
    </div>
    <div class="top-actions" style="display:flex;align-items:center;gap:15px;">
        <span class="badge">STUDENT</span>
        <a href="{{ route('student.dashboard') }}" class="btn btn-light">Dashboard</a>
    </div>
</div>

<div class="container">

    <a href="{{ route('student.dashboard') }}" class="back-link">← Back to Dashboard</a>

    <div class="hero">
        <h1>Study Materials</h1>
        <p>Download notes, PDFs, question papers, and resources shared by your teachers.</p>
    </div>

    {{-- Filters --}}
    <div class="filters">
        <div class="filter-group">
            <label>Class</label>
            <select onchange="filterMaterials()">
                <option value="">All Classes</option>
                @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                    <option value="{{ $c }}">{{ is_numeric($c) ? 'Class '.$c : $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Stream</label>
            <select onchange="filterMaterials()">
                <option value="">All Streams</option>
                <option value="General">General</option>
                <option value="Technical">Technical</option>
            </select>
        </div>
    </div>

    {{-- Materials Grid --}}
    @if($materials->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📂</div>
            <p>No study materials have been uploaded yet.</p>
        </div>
    @else
        <div class="grid" id="materials-grid">
            @foreach($materials as $material)
                @php
                    $ext = strtolower(pathinfo($material->file_name, PATHINFO_EXTENSION));
                    $icon = match($ext) {
                        'pdf'           => '📄',
                        'doc', 'docx'   => '📝',
                        'ppt', 'pptx'   => '📊',
                        'jpg', 'jpeg', 'png' => '🖼️',
                        default         => '📁',
                    };
                @endphp
                <div class="material-card"
                     data-class="{{ $material->class }}"
                     data-stream="{{ $material->stream }}">

                    <div class="card-top">
                        <div class="card-title">{{ $material->title }}</div>
                        <div class="file-icon">{{ $icon }}</div>
                    </div>

                    @if($material->description)
                        <div class="card-desc">{{ $material->description }}</div>
                    @endif

                    <div class="tags">
                        <span class="tag tag-class">
                            {{ is_numeric($material->class) ? 'Class '.$material->class : $material->class }}
                        </span>
                        <span class="tag tag-stream">{{ $material->stream }}</span>
                        @if($material->subject)
                            <span class="tag tag-subject">{{ $material->subject }}</span>
                        @endif
                    </div>

                    <a href="{{ route('student.materials.download', $material->id) }}"
                       class="download-btn">
                        ⬇ Download {{ strtoupper($ext) }}
                    </a>

                </div>
            @endforeach
        </div>
    @endif

</div>

<script>
function filterMaterials() {
    const selects = document.querySelectorAll('.filters select');
    const classVal  = selects[0].value;
    const streamVal = selects[1].value;

    document.querySelectorAll('.material-card').forEach(card => {
        const matchClass  = !classVal  || card.dataset.class  === classVal;
        const matchStream = !streamVal || card.dataset.stream === streamVal || card.dataset.stream === 'Both';
        card.style.display = (matchClass && matchStream) ? 'block' : 'none';
    });
}
</script>

</body>
</html>
