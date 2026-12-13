<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    private $tabel = 'transaksi';

    public function semua()
    {
        return $this->db->order_by('tanggal', 'DESC')->order_by('id', 'DESC')
                        ->get($this->tabel)->result();
    }

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => $id))->row();
    }

    public function total($jenis)
    {
        $hasil = $this->db->select_sum('nominal')->where('jenis', $jenis)
                          ->get($this->tabel)->row();
        return (int) $hasil->nominal;
    }

    public function tambah($data)
    {
        return $this->db->insert($this->tabel, $data);
    }

    public function ubah($id, $data)
    {
        return $this->db->where('id', $id)->update($this->tabel, $data);
    }

    public function hapus($id)
    {
        return $this->db->where('id', $id)->delete($this->tabel);
    }
}
