@extends('layout.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Data Peminjaman</h6>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">+ Tambah Peminjaman</a>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                @if(session('success'))
                    <div class="alert alert-success mx-3">{{ session('success') }}</div>
                @endif
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Anggota</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Buku</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Pinjam</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Kembali</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman as $p)
                            <tr>
                                <td class="ps-4"><p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p></td>
                                <td><p class="text-xs font-weight-bold mb-0">{{ $p->anggota->name }}</p></td>
                                <td><p class="text-xs mb-0">{{ $p->buku->judul }}</p></td>
                                <td><p class="text-xs mb-0">{{ $p->tanggal_pinjam }}</p></td>
                                <td><p class="text-xs mb-0">{{ $p->tanggal_kembali }}</p></td>
                                <td>
                                    @if($p->status == 'dipinjam')
                                        <span class="badge badge-sm bg-warning">Dipinjam</span>
                                    @else
                                        <span class="badge badge-sm bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'dipinjam')
                                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm">Kembalikan</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-3 pt-3">{{ $peminjaman->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
