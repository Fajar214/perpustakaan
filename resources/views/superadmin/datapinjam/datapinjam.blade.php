@extends('template')
@section('content')
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-119386393-1');
    </script>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <!-- Simple Datatable start -->
                <div class="card-box mb-30">
                    <div class="pd-20">
                        <h4 class="text-blue h4 mb-3" style="text-align: center">DATA PINJAM BUKU</h4>
                        <button class="btn btn-primary mb-3">
                            <a href="datapinjam/tambah" style="text-decoration: none;color:white">Tambah Data</a></button>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table hover multiple-select-row ">
                            <thead>
                                <tr>
                                    <th class="table-plus datatable-nosort" style="text-align: center">ID PINJAM</th>
                                    <th style="text-align: center">TANGGAL PINJAM</th>
                                    <th style="text-align: center">NAMA</th>
                                    <th style="text-align: center">STATUS</th>
                                    <th style="text-align: center">JUMLAH</th>
                                    <th style="text-align: center">TANGGAL KEMBALI</th>
                                    <th style="text-align: center">AKSI</th>
                                </tr>
                            </thead>
                            @if ($tbpinjam)
                                @foreach ($tbpinjam as $kel1)
                                    <tbody>
                                        <tr>
                                            <td class="table-plus" style="text-align: center">{{ $kel1->id_pinjam }}</td>
                                            <td style="text-align: center">{{ $kel1->tgl_pinjam }}</td>
                                            <td style="text-align: center">{{ $kel1->nama }}</td>
                                            <td style="text-align: center">{{ $kel1->status }}</td>
                                            <td style="text-align: center">{{ $kel1->jumlah }}</td>
                                            <td style="text-align: center">{{ $kel1->tgl_kembali }}</td>
                                            <td style="text-align: center">
                                                @if ($kel1->status == 'DIPINJAM')
                                                <button class="btn btn-warning">
                                                    <a href="/datapinjam/edit/{{ $kel1->id_pinjam }}"
                                                        style="text-decoration: none;color:white" class="fa fa-check"></a>
                                                </button> 
                                                @else
                                                <button class="btn btn-success">
                                                    <a href="/datapinjam/edit/{{ $kel1->id_pinjam }}"
                                                        style="text-decoration: none;color:white" >DONE</a>
                                                </button>
                                                @endif
                                            </td>

                                        </tr>
                                    </tbody>
                                @endforeach
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Export Datatable End -->
    </div>
    </div>
    </div>
    <script src="{{ url('assets') }}/vendors/scripts/core.js"></script>
    <script src="{{ url('assets') }}/vendors/scripts/script.min.js"></script>
    <script src="{{ url('assets') }}/vendors/scripts/process.js"></script>
    <script src="{{ url('assets') }}/vendors/scripts/layout-settings.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
    <!-- buttons for Export datatable -->
    <script src="{{ url('assets') }}/src/plugins/datatables/js/dataTables.buttons.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/buttons.print.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/buttons.html5.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/buttons.flash.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/pdfmake.min.js"></script>
    <script src="{{ url('assets') }}/src/plugins/datatables/js/vfs_fonts.js"></script>
    <!-- Datatable Setting js -->
    <script src="{{ url('assets') }}/vendors/scripts/datatable-setting.js"></script>
@endsection
