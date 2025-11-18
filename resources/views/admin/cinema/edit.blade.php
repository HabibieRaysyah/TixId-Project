@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto mt-3 p-4">
        <h5 class="text-center mb-3">Update Data Bioskop</h5>
        <form method="post" action="{{ Route('admin.cinemas.update', $cinema->id) }}">
            @if (Session::get('failed'))
            <div class="aler alert-danger">{{Session::get('error')}}</div>
            @endif
            @csrf
            @method('PUT')
            <div class="mb-3">
                <lable for = "name" class="form-label">Nama Bioskop</lable>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{$cinema->name}}">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <lable for = "location" class="form-label">Lokasi</lable>
                <textarea name="location" id="location" class="form-control @error('location') is-invalid @enderror ">{{$cinema->location}}
                </textarea>
                @error('location')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>
@endsection
