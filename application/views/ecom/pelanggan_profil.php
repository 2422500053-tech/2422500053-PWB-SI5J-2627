<div class="container mt-4 mb-5">
    <h4 class="text-center mb-4">Profil Pelanggan</h4>
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <table class="table table-bordered">
                <?php
                $label = array(
                    'nama_pelanggan' => 'Nama', 'email' => 'Email', 'telp_pelanggan' => 'No Telpon',
                    'alamat' => 'Alamat', 'kota' => 'Kota', 'kode_pos' => 'Kode Pos', 'provinsi' => 'Provinsi'
                );
                foreach ($label as $kolom => $judul) : ?>
                    <tr>
                        <th><?= $judul ?></th>
                        <td><?= html_escape($pelanggan[$kolom]) ?></td>
                    </tr>
                <?php endforeach ?>
            </table>
        </div>
    </div>
</div>