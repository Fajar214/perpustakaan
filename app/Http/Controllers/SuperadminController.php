<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

// use Alert;

class SuperadminController extends Controller
{
    public function indexanggota()
    {
        $query = DB::table('tbbiodataanggota', )->get();
        $data = array(
            'tbbiodataanggota' => $query,
            'judul' => 'Tampil Data Anggota'
        );
        return view('superadmin.formanggota.formanggota', $data);
    }
    public function indexanggotatambah()
    {
        $data = array(
            'judul' => 'Tambah Data Anggota',
            'aksi' => url('/formanggota/submit')
        );
        return view('superadmin.formanggota.tambahanggota', $data);
    }
    public function indexanggotasubmit(Request $rq)
    {
        // $this->validate($rq, [
        //     'foto' => 'required |image | mimes:png,jpg,jpeg'
        // ]);
        // $foto = $rq->file('foto');
        // $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('tbbiodataanggota')->insert([
            'nama' => $rq->nama,
            'alamat' => $rq->alamat,
            'tanggal_lahir' => $rq->tanggal_lahir,
            'gender' => $rq->gender,
            'no_tlp' => $rq->no_tlp,
            // 'foto' => $foto->hashName(),
        ]);

        if ($rq) {
            Alert::success('Congrats', 'Data Berhasil Ditambahkan');
            return redirect('formanggota');
            // echo "<script>alert('Data Berhasil Disimpan');window.location='/formanggota';</script>";
        } else {
            echo 'gagal';
        }
    }
    public function indexanggotaedit($id)
    {
        $data = array(
            'result' => DB::table('tbbiodataanggota')
                ->where('nomer_anggota', $id)
                ->get()
        );
        return view('superadmin.formanggota.editanggota', $data);
    }
    public function indexanggotaupdate(Request $rq)
    {
        // $this->validate($rq, [
        //     'foto' => 'required |image | mimes:png,jpg,jpeg'
        // ]);
        // $foto = $rq->file('foto');
        // $foto->storeAs('/public/fotobuku', $foto->hashName());
        $query = DB::table('tbbiodataanggota')
            ->where('nomer_anggota', $rq->id)->update([
                'nama' => $rq->nama,
                'alamat' => $rq->alamat,
                'tanggal_lahir' => $rq->tanggal_lahir,
                'gender' => $rq->gender,
                'no_tlp' => $rq->no_tlp,
                // 'foto' => $foto->hashName(),
            ]);
        Alert::success('Congrats', 'Data Berhasil Dirubah');
        return redirect('formanggota');
    }

    public function indexanggotadelete($data)
    {
        $query = DB::table('tbbiodataanggota')->where('nomer_anggota', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('formanggota');
        }
    }
    // public function indexpetugas()
    // {
    //     $data = array(
    //         'judul' => 'Tambah Data Petugas',
    //         'aksi' => url('submit')
    //     );
    //     return view('superadmin.formpetugas.formpetugas', $data);
    // }
    public function databuku()
    {
        $query = DB::table('tbbuku', )->get();
        $data = array(
            'tbbuku' => $query,
            'judul' => 'Tampil Data Buku'
        );
        return view('superadmin.databuku.databuku', $data);
    }

    public function databukutambah()
    {
        $data = array(
            'judul' => 'Tambah Data Buku',
            'aksi' => url('/databuku/submit')
        );
        return view('superadmin.databuku.databukutambah', $data);
    }

    public function databukusubmit(Request $rq)
    {
        $this->validate($rq, [
            'foto' => 'required |image | mimes:png,jpg,jpeg'
        ]);
        $foto = $rq->file('foto');
        $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('tbbuku')->insert([
            'nama_buku' => $rq->nama_buku,
            'rak_buku' => $rq->rak_buku,
            'tgl_masuk' => $rq->tgl_masuk,
            'foto' => $foto->hashName(),
            'kategori_buku' => $rq->kategori_buku,
        ]);

        if ($rq) {
            Alert::success('Congrats', 'Data Berhasil Ditambahkan');
            return redirect('databuku');
            // Alert::info('Info Title', 'Info Message');
            // echo "<script>alert('Data Berhasil Disimpan');window.location='/databuku';</script>";
        } else {
            echo 'gagal';
        }
    }
    public function databukuedit($id)
    {
        $data = array(
            'result' => DB::table('tbbuku')
                ->where('id_buku', $id)
                ->get()
        );
        return view('superadmin.databuku.editbuku', $data);
    }

    public function databukuupdate(Request $rq)
    {
        $this->validate($rq, [
            'foto' => 'required |image | mimes:png,jpg,jpeg'
        ]);
        $foto = $rq->file('foto');
        $foto->storeAs('/public/fotobuku', $foto->hashName());
        $query = DB::table('tbbuku')
            ->where('id_buku', $rq->id)->update([
                'nama_buku' => $rq->nama_buku,
                'rak_buku' => $rq->rak_buku,
                'tgl_masuk' => $rq->tgl_masuk,
                'foto' => $foto->hashName(),
                'kategori_buku' => $rq->kategori_buku
            ]);
        Alert::success('Selamat', 'Data Berhasil Dirubah');
        return redirect('/databuku');
    }

    public function databukudelete($data)
    {
        $query = DB::table('tbbuku')->where('id_buku', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('databuku');
            // echo "<script>alert('Data Berhasil Dihapus');window.location='/databuku';</script>";
        }
    }

    // {{ Data Petugas }}

    public function datapetugas()
    {
        $query = DB::table('users', )->where('level', '2')->get();
        $data = array(
            'users' => $query,
            'judul' => 'Tampil Data Petugas'
        );
        return view('superadmin.datapetugas.datapetugas', $data);
    }

    public function datapetugastambah()
    {
        $data = array(
            'judul' => 'Tambah Data Petugas',
            'aksi' => url('/datapetugas/submit')
        );
        return view('superadmin.datapetugas.tambahpetugas', $data);
    }

    public function datapetugassubmit(Request $rq)
    {
        $this->validate($rq, [
            'foto' => 'required |image | mimes:png,jpg,jpeg'
        ]);
        $foto = $rq->file('foto');
        $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('users')->insert([
            'name' => $rq->name,
            'email' => $rq->email,
            'password' => $rq->password,
            'foto' => $foto->hashName(),
            'level' => $rq->level,
            'tgl_daftar' => $rq->tgl_daftar,
            'gender' => $rq->gender,
            'status' => $rq->status,
        ]);

        if ($rq) {
            Alert::success('Congrats', 'Data Berhasil Ditambahkan');
            return redirect('datapetugas');
            // echo "<script>alert('Data Berhasil Disimpan');window.location='/datapetugas';</script>";
        } else {
            echo 'gagal';
        }
    }

    public function datapetugasedit(Request $rq)
    {
        $data = array(
            'result' => DB::table('users')
                ->where('id', $rq)
                ->get()
        );
        return view('superadmin.datapetugas.editpetugas', $data);
    }
    public function datapetugasupdate(Request $rq)
    {
        $this->validate($rq, [
            'foto' => 'required |image | mimes:png,jpg,jpeg'
        ]);
        $foto = $rq->file('foto');
        $foto->storeAs('/public/fotobuku', $foto->hashName());
        $query = DB::table('users')
            ->where('id', $rq->kel1)->update([
                'id' => $rq->id,
                'name' => $rq->name,
                'email' => $rq->email,
                'foto' => $rq->foto->hashName(),
                'level' => $rq->level,
                'tgl_daftar' => $rq->tgl_daftar,
                'password' => $rq->password,
            ]);
        Alert::success('Selamat', 'Data Berhasil Dirubah');
        return redirect('datapetugas');
    }

    public function datapetugasdelete($data)
    {
        $query = DB::table('users')->where('id', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('datapetugas');
            // echo "<script>alert('Data Berhasil Dihapus');window.location='/datapetugas';</script>";
        }
    }


    // {{ Data Pinjam }}
    public function datapinjam()
    {
        $query = DB::table('tbpinjam', )->get();
        $data = array(
            'tbpinjam' => $query,
            'judul' => 'Tampil Data Pinjam Buku'
        );
        return view('superadmin.datapinjam.datapinjam', $data);
    }

    public function datapinjamtambah()
    {
        $data = array(
            'judul' => 'Tambah Data Pinjam',
            'aksi' => url('/datapinjam/submit')
        );
        return view('superadmin.datapinjam.tambahpinjam', $data);
    }

    public function datapinjamsubmit(Request $rq)
    {
        // $this->validate($rq, [
        //     'foto' => 'required |image | mimes:png,jpg,jpeg'
        // ]);
        // $foto = $rq->file('foto');
        // $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('tbpinjam')->insert([
            'id' => $rq->id,
            'tgl_pinjam' => $rq->tgl_pinjam,
            'status' => $rq->status,
            'jumlah' => $rq->jumlah,
            'tgl_kembali' => $rq->tgl_kembali,
        ]);

        if ($rq) {
            Alert::success('Congrats', 'Data Berhasil Ditambahkan');
            return redirect('datapinjam');
            // echo "<script>alert('Data Berhasil Disimpan');window.location='/datapinjam';</script>";
        } else {
            echo 'gagal';
        }
    }

    public function datapinjamedit($id)
    {
        $data = array(
            'result' => DB::table('tbpinjam')
                ->where('id_pinjam', $id)
                ->get()
        );
        return view('superadmin.datapinjam.editpinjam', $data);
    }

    public function datapinjamupdate(Request $rq)
    {
        $query = DB::table('tbpinjam')
            ->where('id', $rq->kel1)->update([
                'tgl_pinjam' => $rq->tgl_pinjam,
                'status' => $rq->status,
                'jumlah' => $rq->jumlah,
                'tgl_kembali' => $rq->tgl_kembali
            ]);
        Alert::success('Congrats', 'Data Berhasil Dirubah');
        return redirect('datapinjam');
        // return redirect('/datapinjam')->with('success', 'data berhasil diedit');
    }

    public function datapinjamdelete($data)
    {
        $query = DB::table('tbpinjam')->where('id_pinjam', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('datapinjam');
            // echo "<script>alert('Data Berhasil Dihapus');window.location='/datapinjam';</script>";
        }
    }

    // {{ Data Pengembalian }}
    public function datapengembalian()
    {
        $query = DB::table('tbdetailpinjam', )->get();
        $data = array(
            'tbdetailpinjam' => $query,
            'judul' => 'Tampil Data Pinjam Buku'
        );
        return view('superadmin.datapengembalian.datapengembalian', $data);
    }

    public function datapengembaliantambah()
    {
        $data = array(
            'judul' => 'Tambah Data Pengembalian',
            'aksi' => url('/datapengembalian/submit')
        );
        return view('superadmin.datapinjam.tambahpinjam', $data);
    }

    public function datapengembaliansubmit(Request $rq)
    {
        // $this->validate($rq, [
        //     'foto' => 'required |image | mimes:png,jpg,jpeg'
        // ]);
        // $foto = $rq->file('foto');
        // $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('tbdetailpinjam')->insert([
            'tgl_pinjam' => $rq->tgl_pinjam,
            'status' => $rq->status,
            'jumlah' => $rq->jumlah,
            'tgl_kembali' => $rq->tgl_kembali,
        ]);

        if ($rq) {
            Alert::success('Congrats', 'Data Berhasil Ditambahkan');
            return redirect('datapengembalian');
            // echo "<script>alert('Data Berhasil Disimpan');window.location='/datapinjam';</script>";
        } else {
            echo 'gagal';
        }
    }

    public function datapengembalianedit($id)
    {
        $data = array(
            'result' => DB::table('tbpinjam')
                ->where('id_pinjam', $id)
                ->get()
        );
        return view('superadmin.datapinjam.editpinjam', $data);
    }

    public function datapengembalianupdate(Request $rq)
    {
        $query = DB::table('tbpinjam')
            ->where('id', $rq->kel1)->update([
                'tgl_pinjam' => $rq->tgl_pinjam,
                'status' => $rq->status,
                'jumlah' => $rq->jumlah,
                'tgl_kembali' => $rq->tgl_kembali
            ]);
        Alert::success('Congrats', 'Data Berhasil Ditambahkan');
        return redirect('datapengembalian');
    }

    public function datapengembaliandelete($data)
    {
        $query = DB::table('tbpinjam')->where('id_pinjam', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('datapengembalian');
            // echo "<script>alert('Data Berhasil Dihapus');window.location='/datapinjam';</script>";
        }
    }

    public function sensor()
    {
        $send = DB::table('sensor')->update(['rfid' => request()->nilairfid, 'rfiddua' => request()->nilairfiddua]);
        if ($send) {
            echo "data berhasil di update";
        }else{
            echo "gagal";
        }
    }

    public function getkartu()
    {
        $kartu = DB::table('sensor')->value('rfid');
        return response()->json($kartu);
    }

    public function getanggota()
    {
        $kartu = DB::table('sensor')->join('tbbiodataanggota', 'sensor.rfid', 'tbbiodataanggota.nomer_anggota')->value('nama');
        // $result = DB::table('sensor')
        //     ->join('tbbiodataanggota', 'sensor.rfid', '=', 'tbbiodataanggota.nomer_anggota')
        //     ->select('tbbiodataanggota.nama')
        //     ->limit(1)
        //     ->get();
        return response()->json($kartu);
    }
}