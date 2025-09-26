@extends('template')
@section('content')
    <form action="{{ url('datapetugas/submit') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        <div class="main-container">
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tambah Data Petugas</h4>
                        <br>
                        {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Name</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="name" id="name">
                    </div>
                </div>
                <div class="form-group row mb-2 ">
                    <label class="col-sm-12 col-md-2 col-form-label">Email</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="unique" class="form-control" name="email" id="email">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Password</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="password" name="password" id="password" >
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Foto</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="file"name="foto" id="foto">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Level</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="level" id="level">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Daftar</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="date" name="tgl_daftar" id="tgl_daftar">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Gender</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="gender" id="gender">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="status" id="status">
                    </div>
                </div>
            </div>

            {{-- <div class="form-group row mb-2">
            <label class="col-sm-12 col-md-2 col-form-label">Color</label>
            <div class="col-sm-12 col-md-10">
                <input class="form-control" value="#563d7c" type="color">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-md-2 col-form-label">Input Range</label>
            <div class="col-sm-12 col-md-10">
                <input class="form-control" value="50" type="range">
            </div>
        </div> --}}
            <button class="btn btn-dark btn-sm mb-3" type="submit">Tambah Data</button>
    </form>
    </div>
@endsection
