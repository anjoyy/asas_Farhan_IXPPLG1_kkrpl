
@extends('layouts.app')

@section('title', 'Data Guru PPLG')

@section('styles')
<style>
    .page-title {
        color: #173d79;
        font-weight: bold;
    }

    .search-box {
        max-width: 300px;
        border-radius: 20px;
    }

    .guru-card {
        background: #70ed4c;
        border-radius: 20px;
        padding: 22px 15px;
        text-align: center;
        min-height: 230px;
        box-shadow: 0 4px 8px #0002;
        color: #173d79;
        transition: .3s;
    }

    .guru-card:hover {
        transform: translateY(-5px);
    }

    .guru-card i {
        font-size: 40px;
        margin-bottom: 12px;
    }

    .guru-card img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 50%;
    }
</style>
@endsection

@section('content')

<div class="container-fluid px-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h2 class="page-title">Data Guru</h2>
            <p>Daftar Guru Jurusan PPLG</p>

            @auth
                <a href="{{ route('data-guru.create') }}"
                   class="btn btn-success rounded-pill">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Data Guru
                </a>
            @endauth
        </div>

        <input type="text"
               id="searchGuru"
               class="form-control search-box"
               placeholder="Cari nama guru...">

    </div>

    <div class="row g-4" id="guruContainer">

        @forelse($dataGuru as $guru)

            <div class="col-6 col-md-4 col-lg-3 guru-item">

                <div class="guru-card">

                    @if($guru->foto)
                        <img src="{{ asset('storage/'.$guru->foto) }}"
                             alt="Foto Guru"
                             class="mb-3">
                    @else
                        <i class="fa-regular fa-user"></i>
                    @endif

                    <h6 class="fw-bold">{{ $guru->nama_guru }}</h6>

                    <p class="mb-1">
                        NIP: {{ $guru->nip ?? '-' }}
                    </p>

                    <p class="mb-2">
                        Mapel: {{ $guru->mapel->nama_mapel ?? '-' }}
                    </p>

                    @auth
                        <div class="d-flex justify-content-center gap-2">

                            <a href="{{ route('data-guru.edit', $guru->id_guru) }}"
                               class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>

                            <form action="{{ route('data-guru.destroy', $guru->id_guru) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>

                            </form>

                        </div>
                    @endauth

                </div>

            </div>

        @empty

            <div class="col-12 text-center">
                <p>Belum ada data guru.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection

@section('scripts')
<script>
    document.getElementById('searchGuru').addEventListener('input', function() {
        let keyword = this.value.toLowerCase();

        document.querySelectorAll('.guru-item').forEach(function(item) {
            item.style.display = item.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>
@endsection
