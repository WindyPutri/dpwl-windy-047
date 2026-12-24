<?php

require_once APPPATH . 'models/Penyewa_model.php';
require_once APPPATH . 'models/Transaksi_model.php';

class Penyewa_controller extends Controller
{
    private Penyewa_model $model;
    private Transaksi_model $transaksiModel;

    public function __construct()
    {
        $this->model = new Penyewa_model();
        $this->transaksiModel = new Transaksi_model();
    }

    /**
     * Menampilkan seluruh transaksi milik penyewa yang sedang login.
     */
    public function riwayatTransaksi(): void
    {
        if (empty($_SESSION['penyewa_user_plg'])) {
            $_SESSION['flash_penyewa_nav'] = [
                'type' => 'info',
                'message' => 'Silakan login terlebih dahulu untuk melihat riwayat transaksi.'
            ];

            header('Location: ' . site_url('auth/login-penyewa'));
            exit;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Method Not Allowed');
        }

        $userPlg = trim((string) $_SESSION['penyewa_user_plg']);

        try {
            $riwayat = $this->transaksiModel->getRiwayatTransaksi(
                $userPlg
            );

            $this->view('penyewa/riwayat_transaksi', [
                'riwayat' => $riwayat,
                'jumlahKeranjang' => $this->jumlahKeranjangAktif()
            ]);
        } catch (Throwable $e) {
            error_log(
                'Pengambilan riwayat transaksi penyewa gagal: '
                . $e->getMessage()
            );

            http_response_code(500);
            exit(
                'Riwayat transaksi belum dapat ditampilkan. '
                . 'Silakan coba kembali.'
            );
        }
    }
}