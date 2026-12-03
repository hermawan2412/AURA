<?php
// Pratinjau surat (tiruan HTML) di samping form Ajukan Izin. Bagian bertanda data-p diisi izin.js
// dari isian form; tata letak meniru templates/izin_modul_{pegawai,hakim}.docx, bukan hasil render-nya.
// Dipanggil dari form.php dengan $pem, $tujuan, $rute, $pejabat, $zona, $hariIni.

$hakim = in_array($pem['kelompok'], array('hakim', 'wakil', 'ketua'), true);
$tglSurat = \Aurat\Formatter::tanggalIndonesia($hariIni);
?>
<aside class="iz-pratinjau" aria-label="Pratinjau surat" data-zona="<?php echo h($zona); ?>" data-hari-ini="<?php echo h($hariIni); ?>">
  <p class="iz-pratinjau-label">Pratinjau surat <span class="redup">· belum bernomor, tanpa TTD</span></p>
  <div class="iz-kertas">
  <?php if ($hakim): ?>
    <p class="kts-kanan kts-kecil kts-rata">Peraturan Mahkamah Agung Nomor 7 Tahun 2016 tentang Penegakan Disiplin Kerja Hakim Pada Mahkamah Agung dan Badan Peradilan Yang Berada di bawahnya.</p>
    <p class="kts-judul kts-judul--besar">IZIN <span data-p="judul">KELUAR KANTOR</span></p>
    <table class="kts-tabel kts-tabel--hakim">
      <tr><td>Yang bertanda tangan dibawah ini</td><td>:</td><td><?php echo h($tujuan['nama']); ?></td></tr>
      <tr><td>Selaku</td><td>:</td><td><?php echo h($tujuan['jabatan']); ?></td></tr>
      <tr><td>Dengan ini memberikan izin kepada</td><td>:</td><td><?php echo h($pem['nama']); ?><br>NIP <?php echo h($pem['nip']); ?></td></tr>
      <tr><td>Untuk <span data-p="frasa">keluar kantor</span> pada</td><td>:</td><td><span data-p="hari-tanggal"></span><br>Pukul <span data-p="jam"></span></td></tr>
      <tr><td>Untuk keperluan</td><td>:</td><td data-p="keperluan"></td></tr>
    </table>
    <p class="kts-rata kts-jarak">Demikian izin ini diberikan kepada yang bersangkutan untuk digunakan sebagaimana mestinya.</p>
    <div class="kts-ttd"><p>Rantau, <?php echo h($tglSurat); ?></p><div class="kts-ruang"></div><p><?php echo h($tujuan['nama']); ?></p></div>
  <?php else: ?>
    <p class="kts-kanan kts-kecil">Lampiran 2<br>SK Ketua Mahkamah Agung RI<br>Nomor : 071/ KMA / SK/ V / 2008<br>Tanggal : 14 Mei 2008</p>
    <p class="kts-judul">SURAT IZIN <span data-p="judul">KELUAR KANTOR</span></p>
    <p>Dengan ini saya :</p>
    <table class="kts-tabel">
      <tr><td>Nama</td><td>:</td><td><?php echo h($tujuan['nama']); ?></td></tr>
      <tr><td>NIP</td><td>:</td><td><?php echo h($tujuan['nip']); ?></td></tr>
      <tr><td>Jabatan</td><td>:</td><td><?php echo h($tujuan['jabatan']); ?></td></tr>
      <tr><td>Unit Kerja</td><td>:</td><td><?php echo h($tujuan['unit_kerja']); ?></td></tr>
    </table>
    <p>Memberikan izin <span data-p="frasa">keluar kantor</span> kepada :</p>
    <table class="kts-tabel">
      <tr><td>Nama</td><td>:</td><td><?php echo h($pem['nama']); ?></td></tr>
      <tr><td>NIP</td><td>:</td><td><?php echo h($pem['nip']); ?></td></tr>
      <tr><td>Jabatan</td><td>:</td><td><?php echo h($pem['jabatan']); ?></td></tr>
      <tr><td>Unit Kerja</td><td>:</td><td><?php echo h($pem['unit_kerja']); ?></td></tr>
      <tr><td>Waktu Izin</td><td>:</td><td data-p="waktu"></td></tr>
      <tr><td>Untuk Keperluan</td><td>:</td><td data-p="keperluan"></td></tr>
    </table>
    <div class="kts-ttd"><p>Rantau, <?php echo h($tglSurat); ?><br>Pejabat yang memberikan izin</p><div class="kts-ruang"></div><p><?php echo h($tujuan['nama']); ?></p></div>
    <?php if ($rute['mengetahui']): ?>
      <div class="kts-tahu"><p>Mengetahui<br>Wakil Ketua Pengadilan Agama Rantau</p><div class="kts-ruang"></div><p><?php echo h($pejabat[$rute['mengetahui']]['nama']); ?></p></div>
    <?php endif; ?>
  <?php endif; ?>
  </div>
</aside>
