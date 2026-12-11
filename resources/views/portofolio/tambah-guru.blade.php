
@extends('layouts.app')

@section('title', 'Tambah Data Guru')

@section('content')

<div class="container mt-4">

    <div class="card shadow border-0">

        <div class="card-header text-white" style="background:#173d79;">
            <h4 class="mb-0">Tambah Data Guru</h4>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('data-guru.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip"
                           class="form-control"
                           value="{{ old('nip') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru"
                           class="form-control"
                           value="{{ old('nama_guru') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>

                    <select name="id_mapel" class="form-select" required>
                        <option value="">Pilih Mata Pelajaran</option>

                        @foreach($mapel as $m)
                            <option value="{{ $m->id_mapel }}">
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Guru</label>
                    <input type="file" name="foto"
                           class="form-control"
                           accept="image/*">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Data
                </button>

                <a href="{{ route('data-guru') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
