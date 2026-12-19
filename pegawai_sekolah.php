<?php

// CLASS INDUK: PEGAWAI
class Pegawai {
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(string $nama, float $gajiPokok) {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    // Method yang akan di-override oleh class anak
    public function hitungGaji(): float {
        return $this->gajiPokok;
    }

    // Method final: tidak boleh di-override
    final public function info(): string {
        return "Nama Pegawai: " . $this->nama .
               " | Gaji: Rp " . number_format(
                   $this->hitungGaji(), 0, ',', '.'
               );
    }
}

// CLASS GURU
class Guru extends Pegawai {
    private int $jamMengajar;

    public function __construct(
        string $nama,
        float $gajiPokok,
        int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->jamMengajar = $jamMengajar;
    }

    // Method overriding
    public function hitungGaji(): float {
        return parent::hitungGaji() +
               ($this->jamMengajar * 50000);
    }
}

// CLASS STAF
class Staf extends Pegawai {
    private float $tunjangan;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->tunjangan = $tunjangan;
    }

    // Method overriding
    public function hitungGaji(): float {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

// CLASS HONORER

class Honorer extends Pegawai {
    private float $gajiPerJam;
    private int $jamKerja;

    public function __construct(
        string $nama,
        float $gajiPerJam,
        int $jamKerja
    ) {
        parent::__construct($nama, 0);
        $this->gajiPerJam = $gajiPerJam;
        $this->jamKerja = $jamKerja;
    }

    // Method overriding
    public function hitungGaji(): float {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

// ==========================================
// CLASS SEKOLAH (COMPOSITION)
// ==========================================

class Sekolah {
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $pegawai): void {
        $this->daftarPegawai[] = $pegawai;
    }

    public function totalGaji(): float {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    public function tampilkanPegawai(): void {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . "<br>";
        }
    }
}

// ==========================================
// PROGRAM UTAMA
// ==========================================

$sekolah = new Sekolah();

// Membuat objek pegawai
$guru = new Guru("Andi", 4000000, 24);
$staf = new Staf("Budi", 3500000, 500000);
$honorer = new Honorer("Citra", 25000, 80);

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan informasi pegawai
echo "<h3>DAFTAR GAJI PEGAWAI SEKOLAH</h3>";

$sekolah->tampilkanPegawai();

// Menampilkan total gaji
echo "<hr>";
echo "<b>Total Gaji Seluruh Pegawai: Rp " .
     number_format($sekolah->totalGaji(), 0, ',', '.') .
     "</b>";
?>
