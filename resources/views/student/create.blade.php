<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Students Add | Laravel</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header">
                Tambah Siswa
                <a href="/student" class="btn btn-danger float-right">Kembali</a>
            </div>

            <form action="/student/add" method="POST">
                @csrf
                <div class="card-body">
                    @if(session('notifikasi'))
                        <div class="form-group">
                            <div class="alert alert-{{ session('type') }}">
                                {{ session('notifikasi') }}
                            </div>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>NIM <b class="text-danger">*</b></label>
                        <input required type="text" id="nim" name="nim"
                            class="form-control @error('nim') is-invalid @enderror"
                            value="{{ old('nim') }}" placeholder="Masukkan NIM">
                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama <b class="text-danger">*</b></label>
                        <input required type="text" id="nama" name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}" placeholder="Masukkan Nama">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>E-Mail <b class="text-danger">*</b></label>
                        <input required type="email" id="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="Masukkan E-Mail">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Prodi <b class="text-danger">*</b></label>
                        <select required id="prodi" name="prodi"
                            class="form-control @error('prodi') is-invalid @enderror">
                            <option value="">- Pilih Prodi -</option>
                            <option>Teknik Informatika</option>
                            <option>Teknik Rekayasa Keamanan Siber</option>
                            <option>Teknik Rekayasa Perangkat Lunak</option>
                        </select>
                        @error('prodi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <a href="/student" class="btn btn-danger">Batal</a>
                    <button type="reset" class="btn btn-warning">Reset</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>