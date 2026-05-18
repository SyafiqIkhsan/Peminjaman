@extends('layout.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Data Buku</h6>
                <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">+ Tambah Buku</a>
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
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Judul</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pengarang</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Penerbit</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stok</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buku as $b)
                            <tr>
                                <td class="ps-4"><p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p></td>
                                <td><p class="text-xs font-weight-bold mb-0">{{ $b->judul }}</p></td>
                                <td><p class="text-xs mb-0">{{ $b->pengarang }}</p></td>
                                <td><p class="text-xs mb-0">{{ $b->penerbit }}</p></td>
                                <td><p class="text-xs mb-0">{{ $b->category->nama_kategori }}</p></td>
                                <td>
                                    <span class="badge badge-sm {{ $b->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $b->stok }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-3 pt-3">{{ $buku->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
