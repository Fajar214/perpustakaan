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
                        <h4 class="text-blue h4 mb-3" style="text-align: center">DATA ANGGOTA</h4>
                        <button class="btn btn-primary mb-3">
                            <a href="{{ url('formanggota/tambah') }}" style="text-decoration: none;color:white">Tambah
                                Data</a></button>
                    </div>
                    <div class="pb-20">
                        <table class="data-table table hover multiple-select-row nowrap js config">
                            <thead>
                                <tr>
                                    <th class="table-plus datatable-nosort" style="text-align: center">NO ANGGOTA</th>
                                    <th style="text-align: center">NAMA</th>
                                    <th style="text-align: center">ALAMAT</th>
                                    <th style="text-align: center">TANGGAL LAHIR</th>
                                    <th style="text-align: center">GENDER</th>
                                    <th style="text-align: center">NO TELEPON</th>
                                    <th class="datatable-nosort" style="text-align: center">AKSI</th>
                                </tr>
                            </thead>
                            @if ($tbbiodataanggota)
                                @foreach ($tbbiodataanggota as $kel1)
                                    <tbody>
                                        <tr>
                                            <td class="table-plus" style="text-align: center">{{ $kel1->nomer_anggota }}
                                            </td>
                                            <td style="text-align: center">{{ $kel1->nama }}</td>
                                            <td style="text-align: center">{{ $kel1->alamat }}</td>
                                            <td style="text-align: center">{{ $kel1->tanggal_lahir }}</td>
                                            <td style="text-align: center">{{ $kel1->gender }}</td>
                                            <td style="text-align: center">{{ $kel1->no_tlp }}</td>
                                            {{-- <td><img src="{{url('storage/fotobuku/'.$kel1->foto)}}" alt=""></td> --}}
                                            {{-- <div class="dropdown">
                                                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
                                                        href="#" role="button" data-toggle="dropdown">
                                                        <i class="dw dw-more"></i>
                                                    </a> --}}
                                            {{-- <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"> --}}
                                            {{-- <a class="dropdown-item" href="#"><i class="dw dw-eye"></i>
                                                            View</a> --}}
                                            {{-- <a class="dropdown-item" href="/formanggota/edit{{ $kel1->nomer_anggota }}"><i class="dw dw-edit2"></i>
                                                            Edit</a>
                                                        <a class="dropdown-item" href="/formanggota/delete{{ $kel1->nomer_anggota }}"><i
                                                                class="dw dw-delete-3"></i> Delete</a> --}}
                                            <td style="text-align: center">
                                                <button class="btn btn-success">
                                                    <a href="{{url('/formanggota/edit/'.$kel1->nomer_anggota)}}"
                                                        style="text-decoration: none;color:white"
                                                        class="fa fa-pen"></a></button>
                                                <button class="btn btn-danger">
                                                    <a href="{{url('/formanggota/delete/'.$kel1->nomer_anggota)}}"
                                                        style="text-decoration: none;color:white"
                                                        class="fa fa-trash"></a></button>
                                            </td>
                    </div>
                </div>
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
