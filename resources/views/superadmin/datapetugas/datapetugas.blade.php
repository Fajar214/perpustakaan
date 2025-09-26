@extends('template')
@section('content')
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script>
        // window.dataLayer = window.dataLayer || [];

        // function gtag() {
        //     dataLayer.push(arguments);
        // }
        // gtag('js', new Date());

        // gtag('config', 'UA-119386393-1');
    </script>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <!-- Simple Datatable start -->
                <div class="card-box mb-30">
                    <div class="pd-20">
                        <h4 class="text-blue h4 mb-3" style="text-align: center">DATA PETUGAS</h4>
                        <button class="btn btn-primary mb-3">
                            <a href="datapetugas/tambah" style="text-decoration: none;color:white">Tambah Data</a></button>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table hover multiple-select-row nowrap js config">
                            <thead>
                                <tr>
                                    <th class="table-plus datatable-nosort" style="text-align: center">ID USER</th>
                                    <th style="text-align: center">NAMA PETUGAS</th>
                                    <th style="text-align: center">EMAIL</th>
                                    {{-- <th style="text-align: center">PASSWORD</th> --}}
                                    <th style="text-align: center">FOTO</th>
                                    <th style="text-align: center">LEVEL</th>
                                    <th style="text-align: center">TANGGAL DAFTAR</th>
                                    <th style="text-align: center">GENDER</th>
                                    <th style="text-align: center">STATUS</th>
                                    <th style="text-align: center">AKSI</th>
                                </tr>
                            </thead>
                            @if ($users)
                                @foreach ($users as $kel1)
                                    <tbody>
                                        <tr>
                                            <td class="table-plus" style="text-align: center">{{ $kel1->id }}</td>
                                            <td style="text-align: center">{{ $kel1->name }}</td>
                                            <td style="text-align: center">{{ $kel1->email }}</td>
                                            {{-- <td style="text-align: center">{{ $kel1->password }}</td> --}}
                                            <td style="text-align: center"><img src="{{url('storage/fotobuku/'.$kel1->foto)}}" width="100px" height="100px"></td>
                                            <td style="text-align: center">{{ $kel1->level }}</td>
                                            <td style="text-align: center">{{ $kel1->tgl_daftar }}</td>
                                            <td style="text-align: center">{{ $kel1->gender }}</td>
                                            <td style="text-align: center">{{ $kel1->status }}</td>
                                            <td style="text-align: center">
                                                <button class="btn btn-success">
                                                <a href="/datapetugas/edit{{ $kel1->id }}" style="text-decoration: none;color:white" class="fa fa-pen"></a></button>
                                                <button class="btn btn-danger">
                                                <a href=" /datapetugas/delete{{ $kel1->id }}" 
                                                    style="text-decoration: none;color:white" class="fa fa-trash"></a></button>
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
