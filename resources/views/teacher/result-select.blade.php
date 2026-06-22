<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Class & Stream</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>

        :root{
            --navy:#0f1e3c;
            --gold:#f0a500;
            --bg:#f8fafc;
            --white:#ffffff;
            --border:#e2e8f0;
            --muted:#64748b;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:var(--bg);
            font-family:'DM Sans',sans-serif;
            color:var(--navy);
        }

        .container{
            max-width:1000px;
            margin:auto;
            padding:40px 20px;
        }

        .header{
            text-align:center;
            margin-bottom:40px;
        }

        .header h1{
            font-family:'Playfair Display',serif;
            font-size:38px;
            margin-bottom:10px;
        }

        .header p{
            color:var(--muted);
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
        }

        .card{
            background:var(--white);
            border:1px solid var(--border);
            border-radius:18px;
            padding:30px;
            text-decoration:none;
            color:inherit;
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-5px);
            border-color:var(--gold);
        }

        .title{
            font-size:24px;
            margin-bottom:15px;
            font-family:'Playfair Display',serif;
        }

        .desc{
            color:var(--muted);
            line-height:1.7;
            margin-bottom:20px;
        }

        .classes{
            display:flex;
            flex-wrap:wrap;
            gap:10px;
        }

        .tag{
            background:#edf2f7;
            padding:6px 12px;
            border-radius:8px;
            font-size:13px;
        }

        .open{
            display:inline-block;
            margin-top:25px;
            color:var(--gold);
            font-weight:700;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="header">

        <h1>Result Management</h1>

        <p>
            Select stream and class for result entry.
        </p>

    </div>

    <div class="grid">

        <!-- GENERAL -->

        <a href="{{ route('teacher.result.entry', ['stream' => 'general', 'class' => 10]) }}" class="card">

            <div class="title">
                General Stream
            </div>

            <div class="desc">
                Manage results for Nursery to Class 12 under General Education.
            </div>

            <div class="classes">

                <span class="tag">Nursery</span>
                <span class="tag">1</span>
                <span class="tag">2</span>
                <span class="tag">3</span>
                <span class="tag">4</span>
                <span class="tag">5</span>
                <span class="tag">6</span>
                <span class="tag">7</span>
                <span class="tag">8</span>
                <span class="tag">9</span>
                <span class="tag">10</span>
                <span class="tag">11</span>
                <span class="tag">12</span>

            </div>

            <span class="open">
                Open →
            </span>

        </a>

        <!-- TECHNICAL -->

        <a href="{{ route('teacher.result.entry', ['stream' => 'technical', 'class' => 9]) }}" class="card">

            <div class="title">
                Technical Stream
            </div>

            <div class="desc">
                Manage results for Technical Education classes.
            </div>

            <div class="classes">

                <span class="tag">9</span>
                <span class="tag">10</span>
                <span class="tag">11</span>
                <span class="tag">12</span>

            </div>

            <span class="open">
                Open →
            </span>

        </a>

    </div>

</div>

</body>
</html>
