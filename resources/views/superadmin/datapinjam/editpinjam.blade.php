@extends('template')
@section('content')
    <form action="{{ url('datapinjam/update') }}" method="post" enctype="multipart/form-data">
        {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
        @csrf
        @foreach ($result as $kel1)
        <div class="main-container">
            <div class="pd-20 card-box mb-30">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tambah Data Pinjam</h4>
                        <br>
                        {{-- <p class="mb-30">All bootstrap element classies</p> --}}
                    </div>
                </div>
                <div class="form-group row">
                        <input type="text" class="form-control" name="reza" id="reza" value="{{ $kel1->id_pinjam }}" readonly>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Pinjam</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="date" name="tgl_pinjam" id="tgl_pinjam" required value="{{ $kel1->tgl_pinjam }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="text" class="form-control" name="status" id="status" required value="{{ $kel1->status }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Jumlah</label>
                    <div class="col-sm-12 col-md-10">
                        <input type="text" class="form-control" name="jumlah" id="jumlah" required value="{{ $kel1->jumlah }}">
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-12 col-md-2 col-form-label">Tanggal Kembali</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="date" name="tgl_kembali" id="tgl_kembali" required value="{{ $kel1->tgl_kembali}}">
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
                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                @endforeach
    </form>
    </div>
@endsection