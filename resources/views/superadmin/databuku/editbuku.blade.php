@extends('template')
@section('content')
    <form action="{{ url('databuku/update') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        @foreach ($result as $kel1)
        <div class="main-container">
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tambah Data Buku</h4>
                        <br>
                        {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                    </div>
                </div>
                        <input class="form-control" type="hidden" name="id"  required value="{{ $kel1->id_buku }}">
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Nama Buku</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" name="nama_buku" id="nama_buku" required value="{{ $kel1->nama_buku }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Rak Buku</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="rak_buku" id="rak_buku" required value="{{ $kel1->rak_buku }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Masuk</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="date" class="form-control" name="tgl_masuk" id="tgl_masuk" required value="{{ $kel1->tgl_masuk }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Foto</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="file" name="foto" id="foto" onchange="previewImage()" required value="{{ $kel1->foto}}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Kategori Buku</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="kategori_buku" id="kategori_buku" required value="{{ $kel1->kategori_buku }}">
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
                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                @endforeach
    </form>
    </div>
@endsection
