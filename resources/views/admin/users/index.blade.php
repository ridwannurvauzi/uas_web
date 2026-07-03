@extends('layouts.admin')

@section('title', 'Data Pembeli')
@section('page_title', 'Data Pembeli')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" class="admin-search">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email pembeli...">
            <button>Cari</button>
        </form>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Daftar</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>{{ $user->address ?? '-' }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pembeli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px">{{ $users->links() }}</div>
@endsection
