<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\PembayaranModel;
use App\Models\ShiftModel;
use App\Models\NotifikasiModel;

class KasirController extends BaseController
{
    protected $pesananModel;
    protected $detailPesananModel;
    protected $pembayaranModel;
    protected $shiftModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->detailPesananModel = new DetailPesananModel();
        $this->pembayaranModel = new PembayaranModel();
        $this->shiftModel = new ShiftModel();
        $this->notifikasiModel = new NotifikasiModel();
    }

    public function index()
    {
        $idKasir = session()->get('id_user');

        // 1. Shift Aktif Kasir
        $shiftAktif = $this->shiftModel
            ->where('id_kasir', $idKasir)
            ->where('waktu_selesai', null)
            ->first();

        // 2. Ringkasan dashboard: pesanan terbaru + jumlah antrean.
        $dashboard = $this->getDashboardSnapshot();

        return view('kasir/index', [
            'shiftAktif'        => $shiftAktif,
            'jumlahMenunggu'    => $dashboard['jumlahMenunggu'],
            'jumlahTunai'       => $dashboard['jumlahTunai'],
            'jumlahQris'        => $dashboard['jumlahQris'],
            'jumlahSiap'        => $dashboard['jumlahSiap'],
            'pesananBaruMasuk'  => $dashboard['pesananBaruMasuk'],
            'jumlahDapurAktif'  => $dashboard['jumlahDapurAktif'],
        ]);
    }

    /**
     * Halaman antrean customer: pembayaran tunai + pesanan siap diantar.
     */
    public function antrean()
    {
        $idKasir = session()->get('id_user');

        $shiftAktif = $this->shiftModel
            ->where('id_kasir', $idKasir)
            ->where('waktu_selesai', null)
            ->first();

        [$pesananTunai, $pesananSiap] = $this->ambilPesananAntrean();

        return view('kasir/antrean', [
            'shiftAktif'   => $shiftAktif,
            'pesananTunai' => $pesananTunai,
            'pesananSiap'  => $pesananSiap,
        ]);
    }

    /**
     * Endpoint polling ringkasan dashboard kasir.
     *
     * Dipakai halaman dashboard untuk memperbarui daftar pesanan terbaru
     * dan jumlah antrean tanpa harus me-reload seluruh halaman.
     */
    public function pesananTerbaruData()
    {
        $dashboard = $this->getDashboardSnapshot();

        return $this->response->setJSON([
            'status' => true,
            'html'   => view('kasir/_pesanan_terbaru_rows', [
                'pesananBaruMasuk' => $dashboard['pesananBaruMasuk'],
            ]),
            'counts' => [
                'menunggu' => $dashboard['jumlahMenunggu'],
                'tunai'    => $dashboard['jumlahTunai'],
                'qris'     => $dashboard['jumlahQris'],
                'siap'     => $dashboard['jumlahSiap'],
                'dapur'    => $dashboard['jumlahDapurAktif'],
            ],
            'orders' => array_map(static function (array $p): array {
                return [
                    'id_pesanan'    => (int) $p['id_pesanan'],
                    'kode_pesanan'  => $p['kode_pesanan'],
                    'no_antrian'    => $p['no_antrian'] === null ? null : (int) $p['no_antrian'],
                    'nama_customer' => $p['nama_customer'],
                    'nomor_meja'    => $p['nomor_meja'],
                    'metode_bayar'  => $p['metode_bayar'],
                    'status'        => $p['status'],
                ];
            }, $dashboard['pesananBaruMasuk']),
        ]);
    }

    /**
     * Data ringkasan dashboard kasir.
     *
     * @return array{pesananBaruMasuk: array, jumlahMenunggu: int, jumlahTunai: int, jumlahQris: int, jumlahSiap: int, jumlahDapurAktif: int}
     */
    private function getDashboardSnapshot(): array
    {
        // Semua status ikut ditampilkan supaya pesanan customer yang masih
        // "Menunggu Pembayaran" juga langsung terlihat oleh kasir.
        $pesananBaruMasuk = $this->pesananModel
            ->select('id_pesanan, no_antrian, kode_pesanan, id_customer, nama_customer, nomor_meja, metode_bayar, status, total_bayar, waktu_pesan, updated_at')
            ->orderBy('waktu_pesan', 'DESC')
            ->orderBy('id_pesanan', 'DESC')
            ->limit(5)
            ->findAll();

        $jumlahTunai = $this->pesananModel
            ->where('status', 'Menunggu Pembayaran')
            ->where('metode_bayar', 'Tunai')
            ->countAllResults();

        $jumlahQris = $this->pesananModel
            ->where('status', 'Menunggu Pembayaran')
            ->where('metode_bayar', 'QRIS')
            ->countAllResults();

        $jumlahSiap = $this->pesananModel
            ->where('status', 'Siap Diambil')
            ->countAllResults();

        $jumlahDapurAktif = $this->pesananModel
            ->whereIn('status', ['Dibayar', 'Diproses'])
            ->where('waktu_pesan >=', date('Y-m-d 00:00:00'))
            ->countAllResults();

        return [
            'pesananBaruMasuk' => $pesananBaruMasuk,
            'jumlahMenunggu'   => $jumlahTunai + $jumlahQris,
            'jumlahTunai'      => $jumlahTunai,
            'jumlahQris'       => $jumlahQris,
            'jumlahSiap'       => $jumlahSiap,
            'jumlahDapurAktif' => $jumlahDapurAktif,
        ];
    }

    /**
     * Data antrean yang dipakai halaman Antrean Customer.
     *
     * @return array{0: array, 1: array}
     */
    private function ambilPesananAntrean(): array
    {
        $pesananMenunggu = $this->pesananModel
            ->where('status', 'Menunggu Pembayaran')
            ->orderBy('no_antrian', 'ASC')
            ->orderBy('waktu_pesan', 'ASC')
            ->findAll();

        foreach ($pesananMenunggu as &$p) {
            $p['items'] = $this->detailPesananModel
                ->select('detail_pesanan.*, menu.nama_menu')
                ->join('menu', 'menu.id_menu = detail_pesanan.id_menu', 'left')
                ->where('detail_pesanan.id_pesanan', $p['id_pesanan'])
                ->findAll();

            $p['pembayaran'] = $this->pembayaranModel
                ->where('id_pesanan', $p['id_pesanan'])
                ->first();
        }
        unset($p);

        $pesananTunai = array_values(array_filter(
            $pesananMenunggu,
            static function ($p) {
                return ($p['metode_bayar'] ?? 'Tunai') === 'Tunai';
            }
        ));

        $pesananSiap = $this->pesananModel
            ->where('status', 'Siap Diambil')
            ->orderBy('no_antrian', 'ASC')
            ->orderBy('waktu_pesan', 'ASC')
            ->findAll();

        foreach ($pesananSiap as &$p) {
            $p['items'] = $this->detailPesananModel
                ->select('detail_pesanan.*, menu.nama_menu')
                ->join('menu', 'menu.id_menu = detail_pesanan.id_menu', 'left')
                ->where('detail_pesanan.id_pesanan', $p['id_pesanan'])
                ->findAll();
        }
        unset($p);

        return [$pesananTunai, $pesananSiap];
    }

    /**
     * Riwayat semua transaksi, 5 baris per halaman.
     */
    private function getRiwayatTransaksiData($page = 1, $perPage = 5)
    {
        $page = max(1, (int) $page);
        $perPage = max(1, (int) $perPage);

        $kolom = 'id_pesanan, no_antrian, kode_pesanan, id_customer, nama_customer, nomor_meja, metode_bayar, status, total_bayar, waktu_pesan, updated_at';

        $total = $this->pesananModel->countAllResults();

        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $data = $this->pesananModel
            ->select($kolom)
            ->orderBy('waktu_pesan', 'DESC')
            ->orderBy('id_pesanan', 'DESC')
            ->findAll($perPage, ($page - 1) * $perPage);

        return [
            'page'       => $page,
            'per_page'   => $perPage,
            'total'      => $total,
            'total_pages' => $totalPages,
            'from'       => $total > 0 ? (($page - 1) * $perPage) + 1 : 0,
            'to'         => min($total, $page * $perPage),
            'data'       => $data,
        ];
    }

    /**
     * Halaman sidebar riwayat transaksi.
     */
    public function riwayat()
    {
        $hasil = $this->getRiwayatTransaksiData(
            $this->request->getGet('page') ?? 1
        );

        return view('kasir/riwayat', [
            'page'             => $hasil['page'],
            'perPage'          => $hasil['per_page'],
            'total'            => $hasil['total'],
            'totalPages'       => $hasil['total_pages'],
            'from'             => $hasil['from'],
            'to'               => $hasil['to'],
            'riwayatTransaksi' => $hasil['data'],
        ]);
    }

    /**
     * Endpoint polling halaman riwayat transaksi.
     */
    public function riwayatData()
    {
        $hasil = $this->getRiwayatTransaksiData(
            $this->request->getGet('page') ?? 1
        );

        return $this->response->setJSON([
            'status'      => true,
            'page'        => $hasil['page'],
            'per_page'    => $hasil['per_page'],
            'total'       => $hasil['total'],
            'total_pages' => $hasil['total_pages'],
            'from'        => $hasil['from'],
            'to'          => $hasil['to'],
            'data'        => $hasil['data'],
        ]);
    }

    /**
     * Detail satu transaksi untuk modal di halaman riwayat.
     */
    public function riwayatDetail($idPesanan)
    {
        $pesanan = $this->pesananModel->find($idPesanan);

        if (!$pesanan) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ]);
        }

        $items = $this->detailPesananModel
            ->select('detail_pesanan.*, menu.nama_menu, menu.harga, menu.foto')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu', 'left')
            ->where('detail_pesanan.id_pesanan', $idPesanan)
            ->orderBy('detail_pesanan.id_detail', 'ASC')
            ->findAll();

        $pembayaran = $this->pembayaranModel
            ->where('id_pesanan', $idPesanan)
            ->first();

        return $this->response->setJSON([
            'status' => true,
            'data'   => [
                'pesanan'    => $pesanan,
                'items'      => $items,
                'pembayaran' => $pembayaran,
            ],
        ]);
    }

    /*
     * ==========================================
     * MENANDAI PESANAN SUDAH DIAMBIL
     * ==========================================
     *
     * Siap Diambil -> Selesai (self service).
     *
     * Endpoint ini khusus kasir. Sebelumnya halaman
     * kasir memanggil endpoint dapur yang hanya boleh
     * diakses role dapur, sehingga selalu gagal.
     */
    public function selesai($idPesanan)
    {
        $pesanan = $this->pesananModel->find($idPesanan);

        if (!$pesanan) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ]);
        }

        if ($pesanan['status'] !== 'Siap Diambil') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Pesanan harus berstatus Siap Diambil sebelum ditandai sudah diambil.'
                ]);
        }

        $this->pesananModel->update($idPesanan, [
            'status'         => 'Selesai',
            'id_user_update' => session()->get('id_user'),
        ]);

        $this->notifikasiModel->insert([
            'id_pesanan'  => $idPesanan,
            'pesan'       => 'Pesanan ' . $pesanan['kode_pesanan'] . ' telah diambil customer (self service).',
            'status_baca' => false,
            'waktu_kirim' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Pesanan telah ditandai selesai (diambil customer).',
            'data'    => [
                'id_pesanan' => $idPesanan,
                'status'     => 'Selesai',
            ]
        ]);
    }


}
