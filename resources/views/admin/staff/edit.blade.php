@extends('templates.app')

@section('content')
    <div class="card m-5" width=20px>
        <div class="card-body">
            <div class="w-75 d-block mx-auto mt-3 p-4">
                <h5 class="text-center mb-3">Update Data Petugas</h5>
                <form method="post" action="{{ Route('admin.staff.update', $user->id) }}">
                    @if (Session::get('failed'))
                        <div class="aler alert-danger">{{ Session::get('error') }}</div>
                    @endif
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <lable for = "name" class="form-label">Nama Bioskop</lable>
                        <input type="text" name="namalengkap" id="name"
                            class="form-control @error('namalengkap') is-invalid @enderror" value="{{ $user->name }}">
                        @error('namalengkap')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <lable for = "email" class="form-label">Email</lable>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <lable for = "email" class="form-label">Password</lable>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"  >
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Data</button>
                </form>
            </div>
        </div>
    </div>
@endsection
