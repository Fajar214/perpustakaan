@extends('template')
@section('content')
    <form action="{{ url('formanggota/submit') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        <div class="main-container">
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tambah Data Anggota</h4>
                        <br>
                        {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">No Anggota</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" name="no_anggota" id="kartu" readonly>
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Nama</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" name="nama" id="kartu">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Alamat</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="alamat" id="alamat">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Lahir</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Gender</label>
                    <div class="col-sm-12 col-md-10">
                        <select class="form-control" name="gender" id="gender" onchange="previewImage()">
                            <option value="nilai1">Pria</option>
                            <option value="nilai2">Wanita</option>
                        </select>
                    </div>
                </div>  
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">No Telepon</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="no_tlp" id="no_tlp">
                    </div>
                </div>

                {{-- <div class="form-group row">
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
