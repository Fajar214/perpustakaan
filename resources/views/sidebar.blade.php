<div class="sidebar pe-4 pb-5">
    <nav class="navbar bg-light navbar-light">
        <a href="index.html" class="navbar-brand mx-1 mb-3 ms-5 mt-1">
            <h5 class="text-primary">SUMBER ILMU</h5>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="template/img/testimonial-2.jpg" alt=""
                    style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <span>SuperAdmin</span>
            </div>
        </div>
        <div class="navbar-nav w-100">
            @if (Auth::user()->level == 1)
                <li class="nav-item">
                    <a href="/home" class="nav-link "><span class="pcoded-micon"><i
                                class="fa fa-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                </li>
                {{-- <li>
                            <a href="/admincamat" class="nav-link "><span class="pcoded-micon"><i class="fa fa-users"></i></span><span class="pcoded-mtext">Admin Kec</span></a>
                        </li>
                        <li>
                            <a href="index.html" class="nav-link "><span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Admin Kel</span></a>
                        </li>
                        <li>
                            <a href="index.html" class="nav-link "><span class="pcoded-micon"><i class="fa  fa-server"></i></span><span class="pcoded-mtext">Data Limbah</span></a>
                        </li>  --}}
                <li>
                    <a href="{{ url('/datapetugas') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Data
                            Petugas</span> </a>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/formanggota') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Data
                            Anggota</span> </a>
                    </a>
                </li>
                <li>
                    <a href="{{ url('databuku') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-server"></i></span><span class="pcoded-mtext">Data
                            Buku</span> </a>
                </li>
                <li>
                    <a href="{{ url('datapinjam') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-server"></i></span><span class="pcoded-mtext">Data
                            Pinjam</span> </a>
                    </a>
                </li>
                <li>
                    <a href="{{ url('datapengembalian') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-server"></i></span><span class="pcoded-mtext">Data
                            Pengembalian</span> </a>
                    </a>
                </li>
                </ul>
            @elseif(Auth::user()->level == 2)
                <li class="nav-item">
                    <a href="/home" class="nav-link "><span class="pcoded-micon"><i
                                class="fa fa-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                </li>
                <li>
                    <a href="{{ url('/formanggota') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-user"></i></span><span class="pcoded-mtext">Data
                            Anggota</span> </a>
                    </a>
                </li>
                <li>
                    <a href="{{ url('datapinjam') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-server"></i></span><span class="pcoded-mtext">Data
                            Pinjam</span> </a>
                    </a>
                </li>
                <li>
                    <a href="{{ url('datapengembalian') }}" class="nav-link">
                        <span class="pcoded-micon"><i class="fa fa-server"></i></span><span class="pcoded-mtext">Data
                            Pengembalian</span> </a>
                    </a>
                </li>
                </ul>
            @elseif(Auth::user()->level == 3)
                <li class="nav-item">
                    <a href="/home" class="nav-link "><span class="pcoded-micon"><i
                                class="fa fa-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                </li>
                <li>
                    <a href="/datalimbah" class="nav-link "><span class="pcoded-micon"><i
                                class="fa fa-server"></i></span><span class="pcoded-mtext">Data Limbah</span></a>
                </li>
                <li>
                    <a href="index.html" class="nav-link "><span class="pcoded-micon"><i
                                class="fa fa-database"></i></span><span class="pcoded-mtext">Data Sungai</span></a>
                </li>
                </ul>
            @endif
        </div>
</div>
</nav>
</div>
