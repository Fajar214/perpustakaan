@extends('template')
@section('content')
    <form action="{{ url('datapinjam/submit') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        <div class="main-container">
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tambah Data Pinjam</h4>
                        <br>
                        {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Nama Anggota</label>
                    <div class="col-sm-12 col-md-10">
                        <select name="id" class="form-control">
                            <option value="">--Pilih Anggota---</option>
                            @foreach ($anggota as $item)
                                <option value="{{$item->nomer_anggota}}">{{$item->nama}}</option>
                            @endforeach
                        </select>
                        {{-- <input class="form-control" type="hidden" name="no_anggota" id="kartu" readonly>
                        <input class="form-control" type="text" name="nama_anggota" id="anggota" readonly> --}}
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Nama Buku</label>
                    <div class="col-sm-12 col-md-10">
                        <select name="idbuku" class="form-control">
                            <option value="">--Pilih Buku---</option>
                            @foreach ($buku as $item)
                                <option value="{{$item->id_buku}}">{{$item->nama_buku}}</option>
                            @endforeach
                        </select>
                        {{-- <input class="form-control" type="hidden" name="no_anggota" id="kartu" readonly>
                        <input class="form-control" type="text" name="nama_anggota" id="anggota" readonly> --}}
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Pinjam</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="text" class="form-control" name="tgl_pinjam" value="{{$tgl_pinjam}}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Jumlah</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" name="jumlah" id="jumlah">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Kembali</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" name="tgl_kembali" value="{{$tgl_kembali}}">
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
