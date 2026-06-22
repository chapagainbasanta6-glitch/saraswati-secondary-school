@extends('layouts.app') {{-- use your admin layout --}}

@section('content')
<style>
.mgmt-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.mgmt-header h2 { font-weight:700; color:#0d1b2a; margin:0; }
.btn-add { background:#0d6efd; color:#fff; border:none; padding:10px 22px;
           border-radius:8px; font-weight:600; text-decoration:none; }
.btn-add:hover { background:#0b5ed7; color:#fff; }
.gallery-table { width:100%; border-collapse:collapse; background:#fff;
                 border-radius:12px; overflow:hidden;
                 box-shadow:0 4px 20px rgba(0,0,0,0.07); }
.gallery-table th { background:#f1f3f5; padding:14px 18px; text-align:left;
                    font-size:13px; color:#555; text-transform:uppercase; }
.gallery-table td { padding:14px 18px; border-bottom:1px solid #f1f3f5; vertical-align:middle; }
.gallery-table tr:last-child td { border-bottom:none; }
.thumb { width:70px; height:50px; object-fit:cover; border-radius:8px; }
.badge-img  { background:#d1ecf1; color:#0c5460; padding:3px 10px;
              border-radius:20px; font-size:12px; font-weight:600; }
.badge-vid  { background:#fff3cd; color:#856404; padding:3px 10px;
              border-radius:20px; font-size:12px; font-weight:600; }
.btn-del { background:#dc3545; color:#fff; border:none; padding:6px 14px;
           border-radius:6px; font-size:13px; cursor:pointer; }
.btn-del:hover { background:#b02a37; }
.alert-success { background:#d4edda; color:#155724; padding:12px 18px;
                 border-radius:8px; margin-bottom:20px; }
</style>

<div class="container py-4">

    <div class="mgmt-header">
        <h2>Gallery Management</h2>
        <a href="{{ route('admin.gallery.create') }}" class="btn-add">+ Add Photo / Video</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <table class="gallery-table">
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
        @forelse($items as $item)
            <tr>
                <td>
                    @if($item->type === 'image')
                        <img src="{{ asset('storage/'.$item->file) }}" class="thumb" alt="">
                    @else
                        <span style="font-size:28px;">🎬</span>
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
                <td>{{ $item->created_at->format('d M Y') }}</td>
                <td>
                    <form method="POST"
                          action="{{ route('admin.gallery.destroy', $item->id) }}"
                          onsubmit="return confirm('Delete this item?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-del">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#999;padding:40px;">
                    No items yet. Add your first photo or video!
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="mt-3">{{ $items->links() }}</div>

</div>
@endsection
