            @extends('templates.app')

            @section('content')
                <form class="w-75 d-block mx-auto my-5" method="post" action="{{ route('admin.staff.storeStaff') }}">
                    {{-- csrf : token sebagai kunci agar data form bisa diakses sever/controller --}}
                    @csrf
                    <!-- Email input -->
                    @error('namalengkap')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" id="form3Example3"
                            class="form-control @error('namalengkap') is-invalid @enderror" name="namalengkap"
                            value="{{ old('namalengkap') }}" />
                        <label class="form-label" for="form3Example3">Nama Lengkap</label>
                    </div>


                    <!-- Email input -->
                    @error('email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="email" id="form3Example3" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" />
                        <label class="form-label" for="form3Example3">Email</label>
                    </div>

                    <!-- Password input -->
                    @error('password')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="password" id="form3Example4"
                            class="form-control @error('password') is-invalid @enderror" name="password"
                            value="{{ old('password') }}" />
                        <label class="form-label" for="form3Example4">Password</label>
                    </div>

                    <!-- Submit button -->
                    <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign up</button>
                </form>
            @endsection
