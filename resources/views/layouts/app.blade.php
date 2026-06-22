<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- NOTICE CSS -->
    <style>
        .notice-modal{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
            display:none;
            justify-content:center;
            align-items:center;
            z-index:99999;
        }

        .notice-box{
            background:white;
            width:80%;
            max-width:600px;
            padding:20px;
            border-radius:15px;
            text-align:center;
        }

        .notice-images img{
            width:100px;
            height:100px;
            object-fit:cover;
            margin:5px;
            border-radius:10px;
        }

        .close-btn{
            margin-top:15px;
            padding:10px 20px;
            border:none;
            background:red;
            color:white;
            border-radius:8px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="min-h-screen bg-gray-100">

<main>
    @yield('content')
</main>

</body>
</html>
