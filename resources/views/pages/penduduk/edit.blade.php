@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ubah Penduduk</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/penduduk/{{ $penduduk->id }}" method="post">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="nik">NIK</label>
                            <input type="text" name="nik" id="nik" maxlength="16"
                            class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $penduduk->nik) }}">
                            @error('nik')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama"
                            class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $penduduk->nama) }}">
                            @error('nama')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                <option value="" disabled selected>--- Pilih Jenis Kelamin ---</option>
                                @foreach ([
                                    (object) [
                                        "label" => "Laki-Laki",
                                        "value" => "laki-laki",
                                    ],
                                    (object) [
                                        "label" => "Perempuan",
                                        "value" => 'perempuan',
                                    ],
                                ] as $item)
                                    <option value="{{ $item->value }}" @selected(old('jenis_kelamin', $penduduk->jenis_kelamin) == $item->value)>
                                        {{ $item->label }}</option>
                                @endforeach
                            </select>
                            @error('jenis_kelamin')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                            class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $penduduk->tanggal_lahir) }}">
                            @error('tanggal_lahir')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir"
                            class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir', $penduduk->tempat_lahir) }}">
                            @error('tempat_lahir')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" cols="30" rows="5"
                                class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $penduduk->alamat) }}</textarea>
                            @error('alamat')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="agama">Agama</label>
                            <input type="text" name="agama" id="agama"
                            class="form-control @error('agama') is-invalid @enderror" value="{{ old('agama', $penduduk->agama) }}">
                            @error('agama')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="status_perkawinan">Status Perkawinan</label>
                            <select name="status_perkawinan" id="status_perkawinan" class="form-control @error('status_perkawinan') is-invalid @enderror">
                                <option value="" disabled selected>Pilih Status Perkawinan</option>
                                @foreach ([
                                    (object) [
                                        "label" => "Belum Menikah",
                                        "value" => "belum_kawin",
                                    ],
                                    (object) [
                                        "label" => "Sudah Menikah",
                                        "value" => 'kawin',
                                    ],
                                    (object) [
                                        "label" => "Cerai",
                                        "value" => 'cerai_hidup',
                                    ],
                                    (object) [
                                        "label" => "Jandaa/Duda",
                                        "value" => 'cerai_mati',
                                    ],
                                ] as $item)
                                    <option value="{{ $item->value }}" @selected(old('status_perkawinan', $penduduk->status_perkawinan) == $item->value)>
                                        {{ $item->label }}</option>
                                @endforeach
                            </select>
                            @error('status_perkawinan')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="pekerjaan">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="pekerjaan"
                            class="form-control @error('pekerjaan') is-invalid @enderror" value="{{ old('pekerjaan', $penduduk->pekerjaan) }}">
                            @error('pekerjaan')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="telepon">Telepon</label>
                            <input type="text" name="telepon" id="telepon"
                            class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $penduduk->telepon) }}">
                            @error('telepon')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="" disabled selected>Pilih Status</option>
                                @foreach ([
                                    (object) [
                                        "label" => "Aktif",
                                        "value" => "aktif",
                                    ],
                                    (object) [
                                        "label" => "Pindah",
                                        "value" => 'pindah',
                                    ],
                                    (object) [
                                        "label" => "Almarhum",
                                        "value" => 'meninggal',
                                    ],
                                ] as $item)
                                    <option value="{{ $item->value }}" @selected(old('status', $penduduk->status) == $item->value)>
                                        {{ $item->label }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap:10px;">
                            <a href="/penduduk" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection