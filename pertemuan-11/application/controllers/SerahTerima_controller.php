<?php
require_once APPPATH . 'models/SerahTerima_model.php';
class SerahTerima_controller extends Controller
{
 private SerahTerima_model $model;
 public function __construct()
 {
 require_once APPPATH . 'helpers/auth_helper.php';
 $this->model = new SerahTerima_model();
 }
 /**
 * Menampilkan daftar transaksi yang siap diserahterimakan.
 */
 public function index(): void
 {
    require_admin_login();
 $this->wajibMetode('GET');
 try {
 $daftarSerahTerima = $this->model
 ->getDaftarSerahTerima();
 $flash = $_SESSION['flash_serah_terima'] ?? null;
 unset($_SESSION['flash_serah_terima']);
 $this->view('admin/serah_terima', [
 'username' => $_SESSION['admin_username'],
 'daftarSerahTerima' => $daftarSerahTerima,
 'flash' => $flash
 ]);
 } catch (Throwable $e) {
 error_log(
 'Daftar serah terima gagal ditampilkan: '
 . $e->getMessage()
 );
 http_response_code(500);
 exit('Daftar serah terima belum dapat ditampilkan. '
 . 'Silakan coba kembali.');
 }
 }
}
