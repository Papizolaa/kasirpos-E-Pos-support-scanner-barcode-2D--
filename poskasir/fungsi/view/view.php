<?php
/*
* PROSES TAMPIL
*/if (!class_exists('view')) {
class view
{
    protected $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function member()
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function member_edit($id)
    {
        $sql = "select member.*, login.*
                from member inner join login on member.id_member = login.id_member
                where member.id_member= ?";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($id));
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function toko()
    {
        $sql = "select*from toko where id_toko='1'";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    


    public function kategori()
    {
        $sql = "select*from kategori";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function barang()
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori 
                ORDER BY id DESC";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function barang_stok()
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori 
                where stok <= 50 
                ORDER BY id DESC";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function barang_edit($id)
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori
                where id_barang=?";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($id));
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function barang_cari($cari)
    {
        $sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
                from barang inner join kategori on barang.id_kategori = kategori.id_kategori
                where id_barang like '%$cari%' or nama_barang like '%$cari%' or merk like '%$cari%'";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function barang_id()
    {
        $sql = 'SELECT * FROM barang ORDER BY id DESC';
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();

        $urut = substr($hasil['id_barang'], 2, 3);
        $tambah = (int) $urut + 1;
        if (strlen($tambah) == 1) {
            $format = 'BR00'.$tambah.'';
        } elseif (strlen($tambah) == 2) {
            $format = 'BR0'.$tambah.'';
        } else {
            $ex = explode('BR', $hasil['id_barang']);
            $no = (int) $ex[1] + 1;
            $format = 'BR'.$no.'';
        }
        return $format;
    }

    public function kategori_edit($id)
    {
        $sql = "select*from kategori where id_kategori=?";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($id));
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function kategori_row()
    {
        $sql = "select*from kategori";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> rowCount();
        return $hasil;
    }

    public function barang_row()
    {
        $sql = "select*from barang";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> rowCount();
        return $hasil;
    }

    public function barang_stok_row()
    {
        $sql ="SELECT SUM(stok) as jml FROM barang";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function barang_beli_row()
    {
        $sql ="SELECT SUM(harga_beli) as beli FROM barang";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jual_row()
    {
        $sql ="SELECT SUM(jumlah) as stok FROM nota";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jual()
    {
        $sql ="SELECT nota.* , barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
                member.nm_member from nota 
                left join barang on barang.id_barang=nota.id_barang 
                left join member on member.id_member=nota.id_member 
                where nota.periode = ?
                ORDER BY id_nota DESC";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array(date('m-Y')));
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function periode_jual($periode)
    {
        $sql ="SELECT nota.* , barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
                member.nm_member from nota 
                left join barang on barang.id_barang=nota.id_barang 
                left join member on member.id_member=nota.id_member WHERE nota.periode = ? 
                ORDER BY id_nota ASC";
        $row = $this-> db -> prepare($sql);
        $row -> execute(array($periode));
        $hasil = $row -> fetchAll();
        return $hasil;
    }

        public function hari_jual($hari)
    {
        // Format input: "2025-05-30", ubah ke "30-05-2025"
        $tgl = date('d-m-Y', strtotime($hari));
        $param = "{$tgl}%";

        $sql = "SELECT nota.*, barang.id_barang, barang.nama_barang, barang.harga_beli, member.id_member,
                    member.nm_member 
                FROM nota 
                LEFT JOIN barang ON barang.id_barang = nota.id_barang 
                LEFT JOIN member ON member.id_member = nota.id_member 
                WHERE nota.tanggal_input LIKE ? 
                ORDER BY nota.id_nota ASC";
        
        $row = $this->db->prepare($sql);
        $row->execute([$param]);
        return $row->fetchAll();
    }


    public function penjualan()
    {
        $sql ="SELECT penjualan.* , barang.id_barang, barang.nama_barang, member.id_member,
                member.nm_member from penjualan 
                left join barang on barang.id_barang=penjualan.id_barang 
                left join member on member.id_member=penjualan.id_member
                ORDER BY id_penjualan";
        $row = $this-> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetchAll();
        return $hasil;
    }

    public function jumlah()
    {
        $sql ="SELECT SUM(total) as bayar FROM penjualan";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jumlah_nota()
    {
        $sql ="SELECT SUM(total) as bayar FROM nota";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

    public function jml()
    {
        $sql ="SELECT SUM(harga_beli*stok) as byr FROM barang";
        $row = $this -> db -> prepare($sql);
        $row -> execute();
        $hasil = $row -> fetch();
        return $hasil;
    }

 public function tahun_jual($tahun)
{
    $sql = "SELECT nota.*, barang.nama_barang, barang.harga_beli, member.nm_member 
            FROM nota 
            LEFT JOIN barang ON nota.id_barang = barang.id_barang 
            LEFT JOIN member ON nota.id_member = member.id_member 
            WHERE nota.tanggal_input LIKE ? 
            ORDER BY nota.id_nota DESC";
    
    $param = "%$tahun%";
    $row = $this->db->prepare($sql);
    $row->execute([$param]);
    return $row->fetchAll();
}

public function total_hari_ini()
{
    $tgl = date('d-m-Y'); // format seperti: 03-06-2025
    $sql = "SELECT SUM(total) as jumlah_hari_ini FROM nota WHERE LEFT(tanggal_input, 10) = ?";
    $row = $this->db->prepare($sql);
    $row->execute([$tgl]);
    return $row->fetch();
}





public function invoice_periode($periode) {
    $query = $this->db->prepare("SELECT nota.invoice, nota.tanggal_input, SUM(nota.total) as total, member.nm_member 
        FROM nota 
        LEFT JOIN login ON login.id_member = nota.id_member 
        LEFT JOIN member ON member.id_member = login.id_member 
        WHERE nota.tanggal_input LIKE ? 
        GROUP BY nota.invoice");
    $query->execute(["%$periode%"]);
    return $query->fetchAll();
}

public function invoice_harian($tanggal) {
    // Konversi tanggal dari format Y-m-d ke d-m-Y (atau ke format yang sesuai dengan data di database kamu)
    $tanggal_obj = date_create_from_format('Y-m-d', $tanggal);
    $tanggal_format = date_format($tanggal_obj, 'd-m-Y'); // ganti sesuai format real di DB jika perlu

    $query = $this->db->prepare("SELECT nota.invoice, nota.tanggal_input, SUM(nota.total) as total, member.nm_member 
        FROM nota 
        LEFT JOIN login ON login.id_member = nota.id_member 
        LEFT JOIN member ON member.id_member = login.id_member 
        WHERE nota.tanggal_input LIKE ? 
        GROUP BY nota.invoice");
    $query->execute(["%$tanggal_format%"]); // cocokkan format tanggal dengan yang di database
    return $query->fetchAll();
}


public function invoice_tahunan($tahun) {
    $query = $this->db->prepare("SELECT nota.invoice, nota.tanggal_input, SUM(nota.total) as total, member.nm_member 
        FROM nota 
        LEFT JOIN login ON login.id_member = nota.id_member 
        LEFT JOIN member ON member.id_member = login.id_member 
        WHERE nota.tanggal_input LIKE ? 
        GROUP BY nota.invoice");
    $query->execute(["%$tahun%"]);
    return $query->fetchAll();
}

public function invoice_all() {
    $query = $this->db->prepare("SELECT nota.invoice, nota.tanggal_input, SUM(nota.total) as total, member.nm_member 
        FROM nota 
        LEFT JOIN login ON login.id_member = nota.id_member 
        LEFT JOIN member ON member.id_member = login.id_member 
        GROUP BY nota.invoice 
        ORDER BY nota.tanggal_input DESC");
    $query->execute();
    return $query->fetchAll();
}


public function nota_detail($invoice) {
    $sql = "SELECT nota.*, barang.nama_barang, barang.harga_jual 
            FROM nota 
            LEFT JOIN barang ON nota.id_barang = barang.id_barang 
            WHERE nota.invoice = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$invoice]);
    return $stmt->fetchAll();
}




public function nota_info($invoice) {
    $sql = "SELECT invoice, tanggal_input, total, member.nm_member 
            FROM nota 
            LEFT JOIN login ON nota.id_member = login.id_member 
            LEFT JOIN member ON login.id_member = member.id_member 
            WHERE invoice = ? 
            LIMIT 1";
    $row = $this->db->prepare($sql);
    $row->execute([$invoice]);
    return $row->fetch();
}


public function laporan_invoice_detail($invoice_id) {
    $sql = "SELECT nota.id_barang, barang.nama_barang, nota.harga, nota.jumlah
            FROM nota 
            LEFT JOIN barang ON nota.id_barang = barang.id_barang
            WHERE nota.invoice = ?";
    $row = $this->db->prepare($sql);
    $row->execute([$invoice_id]);
    return $row->fetchAll();
}


}

}