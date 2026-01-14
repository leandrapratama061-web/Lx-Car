@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card mt-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Tambah Mobil Baru</h3>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Nama Mobil</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Contoh: Fortuner GR Sport" required>
                        </div>

                        <div class="form-group">
                            <label>Tipe Mobil</label>
                            <select name="type" class="form-control" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="SUV">SUV</option>
                                <option value="MPV">MPV</option>
                                <option value="SEDAN">SEDAN</option>
                                <option value="HATCHBACK">HATCHBACK</option>
                                <option value="KOMERSIAL">KOMERSIAL</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" placeholder="Contoh: 500000000"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Singkat</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Foto Mobil</label>
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
