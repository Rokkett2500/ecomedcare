<?php 
include('_config.php');
$_SESSION['url'] = 'config';

$config      = $conn->query("SELECT * FROM config WHERE config_id = 1")->fetch_assoc();
$carousels   = $conn->query("SELECT * FROM carousel")->fetch_all(MYSQLI_ASSOC);
$keunggulans = $conn->query("SELECT * FROM keunggulan")->fetch_all(MYSQLI_ASSOC);
$layanans    = $conn->query("SELECT * FROM layanan")->fetch_all(MYSQLI_ASSOC);

include('_admin_header.php');
?>

<div class="card">
    <h4 class="card-header">Konfigurasi Landing Page</h4>
    <div class="card-body">
        <form action="admin_config_update.php" method="post" id="landingForm">

            <!-- Judul Website -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Website</label>
                <input type="text" class="form-control" name="judul_website" placeholder="Masukkan judul website"
                    value="<?= htmlspecialchars($config['config_judul'] ?? '') ?>">
            </div>

            <!-- Teks Carousel -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Teks Carousel</label>
                <input type="text" class="form-control" name="teks_carousel" placeholder="Masukkan teks carousel"
                    value="<?= htmlspecialchars($config['config_teks_carousel'] ?? '') ?>">
            </div>

            <!-- Gambar Carousel -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Carousel</label>
                <div id="carouselList">
                    <?php if (!empty($carousels)): ?>
                        <?php foreach ($carousels as $carousel): ?>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="gambar_carousel[]" placeholder="URL gambar carousel"
                                value="<?= htmlspecialchars($carousel['carousel_url']) ?>">
                            <button type="button" class="btn btn-danger" onclick="removeItem(this.parentElement)">Hapus</button>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="gambar_carousel[]" placeholder="URL gambar carousel">
                            <button type="button" class="btn btn-danger" onclick="removeItem(this.parentElement)">Hapus</button>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addCarousel()">+ Tambah Gambar</button>
            </div>

            <hr>

            <!-- About Us -->
            <div class="mb-3">
                <label class="form-label fw-semibold">About Us</label>
                <textarea class="form-control" name="about_us" rows="4" placeholder="Masukkan deskripsi About Us"><?= htmlspecialchars($config['config_about'] ?? '') ?></textarea>
            </div>

            <hr>

            <!-- Keunggulan -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Keunggulan</label>
                <div id="keunggulanList">
                    <?php if (!empty($keunggulans)): ?>
                        <?php foreach ($keunggulans as $k): ?>
                        <div class="card mb-2 p-3">
                            <div class="mb-2">
                                <label class="form-label">URL Gambar</label>
                                <input type="text" class="form-control" name="keunggulan_image[]" placeholder="URL gambar keunggulan"
                                    value="<?= htmlspecialchars($k['keunggulan_image']) ?>">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="keunggulan_title[]" placeholder="Judul keunggulan"
                                    value="<?= htmlspecialchars($k['keunggulan_title']) ?>">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="keunggulan_text[]" rows="2" placeholder="Deskripsi keunggulan"><?= htmlspecialchars($k['keunggulan_text']) ?></textarea>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="card mb-2 p-3">
                            <div class="mb-2">
                                <label class="form-label">URL Gambar</label>
                                <input type="text" class="form-control" name="keunggulan_image[]" placeholder="URL gambar keunggulan">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="keunggulan_title[]" placeholder="Judul keunggulan">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="keunggulan_text[]" rows="2" placeholder="Deskripsi keunggulan"></textarea>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addKeunggulan()">+ Tambah Keunggulan</button>
            </div>

            <hr>

            <!-- Daftar Layanan -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Daftar Layanan</label>
                <div id="layananList">
                    <?php if (!empty($layanans)): ?>
                        <?php foreach ($layanans as $l): ?>
                        <div class="card mb-2 p-3">
                            <div class="mb-2">
                                <label class="form-label">URL Gambar</label>
                                <input type="text" class="form-control" name="layanan_image[]" placeholder="URL gambar layanan"
                                    value="<?= htmlspecialchars($l['layanan_image']) ?>">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="layanan_title[]" placeholder="Judul layanan"
                                    value="<?= htmlspecialchars($l['layanan_title']) ?>">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="layanan_text[]" rows="2" placeholder="Deskripsi layanan"><?= htmlspecialchars($l['layanan_text']) ?></textarea>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="card mb-2 p-3">
                            <div class="mb-2">
                                <label class="form-label">URL Gambar</label>
                                <input type="text" class="form-control" name="layanan_image[]" placeholder="URL gambar layanan">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Judul</label>
                                <input type="text" class="form-control" name="layanan_title[]" placeholder="Judul layanan">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="layanan_text[]" rows="2" placeholder="Deskripsi layanan"></textarea>
                            </div>
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addLayanan()">+ Tambah Layanan</button>
            </div>

            <hr>

            <!-- Lokasi -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text" class="form-control" name="lokasi" placeholder="Masukkan alamat lokasi"
                    value="<?= htmlspecialchars($config['config_lokasi'] ?? '') ?>">
            </div>

            <!-- No. Telp -->
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telp</label>
                <input type="text" class="form-control" name="no_telp" placeholder="Masukkan nomor telepon"
                    value="<?= htmlspecialchars($config['config_telp'] ?? '') ?>">
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="text" class="form-control" name="email" placeholder="Masukkan alamat email"
                    value="<?= htmlspecialchars($config['config_email'] ?? '') ?>">
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Simpan Konfigurasi</button>
            </div>

        </form>
    </div>
</div>

<script>
    function removeItem(el) {
        el.remove();
    }

    function addCarousel() {
        const list = document.getElementById('carouselList');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" class="form-control" name="gambar_carousel[]" placeholder="URL gambar carousel">
            <button type="button" class="btn btn-danger" onclick="removeItem(this.parentElement)">Hapus</button>
        `;
        list.appendChild(div);
    }

    function addKeunggulan() {
        const list = document.getElementById('keunggulanList');
        const div = document.createElement('div');
        div.className = 'card mb-2 p-3';
        div.innerHTML = `
            <div class="mb-2">
                <label class="form-label">URL Gambar</label>
                <input type="text" class="form-control" name="keunggulan_image[]" placeholder="URL gambar keunggulan">
            </div>
            <div class="mb-2">
                <label class="form-label">Judul</label>
                <input type="text" class="form-control" name="keunggulan_title[]" placeholder="Judul keunggulan">
            </div>
            <div class="mb-2">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="keunggulan_text[]" rows="2" placeholder="Deskripsi keunggulan"></textarea>
            </div>
            <div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
            </div>
        `;
        list.appendChild(div);
    }

    function addLayanan() {
        const list = document.getElementById('layananList');
        const div = document.createElement('div');
        div.className = 'card mb-2 p-3';
        div.innerHTML = `
            <div class="mb-2">
                <label class="form-label">URL Gambar</label>
                <input type="text" class="form-control" name="layanan_image[]" placeholder="URL gambar layanan">
            </div>
            <div class="mb-2">
                <label class="form-label">Judul</label>
                <input type="text" class="form-control" name="layanan_title[]" placeholder="Judul layanan">
            </div>
            <div class="mb-2">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="layanan_text[]" rows="2" placeholder="Deskripsi layanan"></textarea>
            </div>
            <div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this.closest('.card'))">Hapus</button>
            </div>
        `;
        list.appendChild(div);
    }
</script>

<?php include('_admin_footer.php'); ?>