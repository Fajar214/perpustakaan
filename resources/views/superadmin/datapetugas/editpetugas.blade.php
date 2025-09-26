@extends('template')
@section('content')
    <form action="{{ url('datapetugas/update') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        @foreach ($result as $kel1)
            <div class="main-container">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Tambah Data Petugas</h4>
                            <br>
                            {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                        </div>
                    </div>
                    <input class="form-control" type="hidden" name="id" required value="{{ $kel1->id }}">
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Nama Petugas</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="text" name="name" id="name" required
                                value="{{ $kel1->name }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Email</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="email" name="email" id="email" required
                                value="{{ $kel1->email }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Password</label>
                        <div class="col-sm-12 col-md-10">
                            <input type="password" class="form-control" name="password" id="password" required
                                value="{{ $kel1->password }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Foto</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="file" name="foto" id="foto"
                                onchange="previewImage()" required value="{{ $kel1->foto }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Level</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="text" name="level" id="level" required
                                value="{{ $kel1->level }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Tanggal Daftar</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="date" name="tgl_daftar" id="tgl_daftar" required
                                value="{{ $kel1->tgl_daftar }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Gender</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="text" name="gender" id="gender" required
                                value="{{ $kel1->gender }}">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                        <div class="col-sm-12 col-md-10">
                            <input class="form-control" type="text" name="status" id="status" required
                                value="{{ $kel1->status }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
        @endforeach
    </form>
    </div>
@endsection
