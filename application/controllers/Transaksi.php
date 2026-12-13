<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Transaksi_model');
        $this->load->library('form_validation');
    }

    // Halaman utama: ringkasan dan daftar transaksi
    public function index()
    {
        $data['transaksi']   = $this->Transaksi_model->semua();
        $data['pemasukan']   = $this->Transaksi_model->total('pemasukan');
        $data['pengeluaran'] = $this->Transaksi_model->total('pengeluaran');
        // Rekap untuk kartu dan grafik
        $kosong  = array('pemasukan' => 0, 'pengeluaran' => 0);
        $kartu   = array('Hari Ini' => $kosong, 'Bulan Ini' => $kosong, 'Tahun Ini' => $kosong);
        $bulanan = array_fill(1, 12, $kosong);
        $tahunan = array();

        foreach ($data['transaksi'] as $t) {
            list($thn, $bln) = explode('-', $t->tanggal);
            if (!isset($tahunan[$thn])) $tahunan[$thn] = $kosong;
            $tahunan[$thn][$t->jenis] += $t->nominal;

            if ($t->tanggal == date('Y-m-d')) $kartu['Hari Ini'][$t->jenis] += $t->nominal;
            if ($thn == date('Y')) {
                $kartu['Tahun Ini'][$t->jenis] += $t->nominal;
                $bulanan[(int) $bln][$t->jenis] += $t->nominal;
                if ($bln == date('m')) $kartu['Bulan Ini'][$t->jenis] += $t->nominal;
            }
        }
        ksort($tahunan);
        $kartu['Seluruh'] = array('pemasukan' => $data['pemasukan'], 'pengeluaran' => $data['pengeluaran']);

        $data['kartu']   = $kartu;
        $data['bulanan'] = $bulanan;
        $data['tahunan'] = $tahunan;
        $this->tampil('transaksi/index', $data);
    }

    public function tambah()
    {
        if ($this->validasi()) {
            $this->Transaksi_model->tambah($this->input_form());
            $this->session->set_flashdata('pesan', 'Data berhasil ditambahkan.');
            redirect('transaksi');
        }
        $this->tampil('transaksi/form', array('judul' => 'Tambah transaksi', 't' => null));
    }

    public function edit($id = 0)
    {
        $t = $this->Transaksi_model->cari($id);
        if (!$t) show_404();

        if ($this->validasi()) {
            $this->Transaksi_model->ubah($id, $this->input_form());
            $this->session->set_flashdata('pesan', 'Data berhasil diubah.');
            redirect('transaksi');
        }
        $this->tampil('transaksi/form', array('judul' => 'Ubah transaksi', 't' => $t));
    }

    public function hapus($id = 0)
    {
        // Hapus hanya boleh lewat tombol (POST), bukan lewat link
        if ($this->input->method() !== 'post' || !$this->Transaksi_model->cari($id)) show_404();

        $this->Transaksi_model->hapus($id);
        $this->session->set_flashdata('pesan', 'Data berhasil dihapus.');
        redirect('transaksi');
    }

    private function validasi()
    {
        $v = $this->form_validation;
        $v->set_rules('tanggal', 'Tanggal', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $v->set_rules('jenis', 'Jenis', 'required|in_list[pemasukan,pengeluaran]');
        $v->set_rules('kategori', 'Kategori', 'trim|required|max_length[50]');
        $v->set_rules('keterangan', 'Keterangan', 'trim|required|max_length[150]');
        $v->set_rules('nominal', 'Nominal', 'required|is_natural_no_zero|less_than_equal_to[1000000000]');
        $v->set_message('required', '{field} wajib diisi.');
        $v->set_message('is_natural_no_zero', '{field} harus angka lebih dari 0.');
        return $v->run();
    }

    private function input_form()
    {
        return $this->input->post(array('tanggal', 'jenis', 'kategori', 'keterangan', 'nominal'));
    }

    private function tampil($view, $data)
    {
        $this->load->view('template/header');
        $this->load->view($view, $data);
        $this->load->view('template/footer');
    }
}
