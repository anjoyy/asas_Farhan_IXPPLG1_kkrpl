
@extends('layouts.app')

@section('title', 'Edit Data Guru')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        <div class="card-header text-white" style="background:#173d79;">
            <h4 class="mb-0">Edit Data Guru</h4>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('data-guru.update', $guru->id_guru) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text"
                           name="nip"
                           class="form-control"
                           value="{{ old('nip', $guru->nip) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text"
                           name="nama_guru"
                           class="form-control"
                           value="{{ old('nama_guru', $guru->nama_guru) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>

                    <select name="id_mapel" class="form-select" required>
                        <option value="">Pilih Mata Pelajaran</option>

                        @foreach($mapel as $m)
                            <option value="{{ $m->id_mapel }}"
                                {{ old('id_mapel', $guru->id_mapel) == $m->id_mapel ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label><br>

                    @if($guru->foto)
                        <img src="{{ asset('storage/'.$guru->foto) }}"
                             width="100"
                             class="rounded mb-2"
                             alt="Foto Guru">
                    @else
                        <p>Belum ada foto.</p>
                    @endif

                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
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
