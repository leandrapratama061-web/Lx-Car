@extends('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card mt-3">
                <div class="card-header bg-warning">
                    <h3 class="card-title">Edit Mobil: {{ $car->name }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="form-group">
                            <label>Nama Mobil</label>
                            <input type="text" name="name" class="form-control" value="{{ $car->name }}" required>
                        </div>

                        <div class="form-group">
                            <label>Tipe Mobil</label>
                            <select name="type" class="form-control" required>
                                <option value="SUV" {{ $car->type == 'SUV' ? 'selected' : '' }}>SUV</option>
                                <option value="MPV" {{ $car->type == 'MPV' ? 'selected' : '' }}>MPV</option>
                                <option value="SEDAN" {{ $car->type == 'SEDAN' ? 'selected' : '' }}>SEDAN</option>
                                <option value="HATCHBACK" {{ $car->type == 'HATCHBACK' ? 'selected' : '' }}>HATCHBACK
                                </option>
                                <option value="KOMERSIAL" {{ $car->type == 'KOMERSIAL' ? 'selected' : '' }}>KOMERSIAL
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="price" class="form-control" value="{{ $car->price }}" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required>{{ $car->description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Ganti Foto (Opsional)</label>
                            <input type="file" name="image" class="form-control-file">
                            <br>
                            <small>Foto saat ini:</small>
                            @if ($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" width="100px">
                            @endif
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="{{ route('cars.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
