<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PetugasController extends Controller
{
    // {{ Data Pinjam }}
    public function datapinjam()
    {
        $query = DB::table('tbpinjam')->join('tbbiodataanggota', 'tbpinjam.nomer_anggota', 'tbbiodataanggota.nomer_anggota')->get();
        $data = array(
            'tbpinjam' => $query,
            'judul' => 'Tampil Data Pinjam Buku'
        );
        return view('superadmin.datapinjam.datapinjam', $data);
    }

    public function datapinjamtambah()
    {   
        $tgl_pinjam = Carbon::now()->format('d-m-Y');
        $tgl_kembali = Carbon::now()->addDays(7)->format('d-m-Y');

        $data = array(
            'anggota' => DB::table('tbbiodataanggota')->get(),
            'buku' => DB::table('tbbuku')->get(),
            'judul' => 'Tambah Data Pinjam',
            'aksi' => url('/datapinjam/submit'),
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali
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
            'nomer_anggota' => $rq->id,
            'id_buku' => $rq->idbuku,
            'tgl_pinjam' => $rq->tgl_pinjam,
            'status' => 'DIPINJAM',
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
        $update = DB::table('tbpinjam')->where('id_pinjam', $id)->update([
            'status' => 'Selesai', 
            'tgl_kembali' => Carbon::now()->format('d-m-Y')
        ]);
        
        return redirect('datapinjam');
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

    //Data Anggota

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
            'nomer_anggota' => $rq->no_anggota,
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

    //Data Pengembalian
    public function datapengembalian()
    {
        $query = DB::table('tbdetailpinjam', )->get();
        $data = array(
            'tbdetailpinjam' => $query,
            'judul' => 'Tampil Data Pengembalian Buku'
        );
        return view('petugas.datapengembalian.datapengembalian', $data);
    }

    public function datapengembaliantambah()
    {
        $data = array(
            'judul' => 'Tambah Data Pengembalian',
            'aksi' => url('/datapengembalian/submit')
        );
        return view('petugas.datapengembalian.tambahpengembalian', $data);
    }

    public function datapengembaliansubmit(Request $rq)
    {
        // $this->validate($rq, [
        //     'foto' => 'required |image | mimes:png,jpg,jpeg'
        // ]);
        // $foto = $rq->file('foto');
        // $foto->storeAs('/public/fotobuku', $foto->hashName());
        $rq = DB::table('tbdetailpinjam')->insert([
            'id_detailpinjam' => $rq->id_detailpinjam,
            'id_buku' => $rq->id_buku,
            'id_pinjam' => $rq->id_pinjam,
            'nominal_denda' => $rq->nominal_denda,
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
            'result' => DB::table('tbdetailpinjam')
                ->where('id_detailpinjam', $id)
                ->get()
        );
        return view('petugas.datapengembalian.editpengembalian', $data);
    }

    public function datapengembalianupdate(Request $rq)
    {
        $query = DB::table('tbdetailpinjam')
            ->where('id', $rq->kel1)->update([
                'nominal_denda' => $rq->nominal_denda,
                'tgl_kembali' => $rq->tgl_kembali
            ]);
        Alert::success('Congrats', 'Data Berhasil Dirubah');
        return redirect('datapengembalian');
        // return redirect('/datapinjam')->with('success', 'data berhasil diedit');
    }

    public function datapengembaliandelete($data)
    {
        $query = DB::table('tbdetailpinjam')->where('id_detailpinjam', $data)->delete();
        if ($query) {
            Alert::warning('Data Berhasil Dihapus');
            return redirect('datapengembalian');
            // echo "<script>alert('Data Berhasil Dihapus');window.location='/datapinjam';</script>";
        }
    }
}
