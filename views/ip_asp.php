<?php include_once '../includes/header.php'; ?>

<main>
    <!-- ── Hero ── -->
    <section class="form-hero">
        <div class="form-hero-content">
            <div class="hero-badge"><span></span> Input Aspirasi</div>
            <h1 class="hero-title" style="font-size: clamp(1.8rem, 4vw, 2.8rem);">
                Sampaikan<br>
                <span class="accent">Aspirasi Mu</span>
            </h1>
            <p class="hero-desc" style="margin-bottom: 0;">
                Isi form berikut dengan jujur dan lengkap. Setiap aspirasi akan
                ditangani secara transparan agar setiap perubahan dapat kita pantau bersama.
            </p>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- ── Form Section ── -->
    <section class="form-section">

        <div class="form-layout">

            <!-- ── Sidebar info ── -->
            <aside class="form-sidebar">
                <div class="sidebar-block">
                    <span class="sidebar-num">01 —</span>
                    <h3 class="sidebar-title">NIS & Kategori</h3>
                    <p class="sidebar-desc">Pilih NIS Anda dan kategori yang paling sesuai dengan aspirasi yang ingin disampaikan.</p>
                </div>
                <div class="sidebar-block">
                    <span class="sidebar-num">02 —</span>
                    <h3 class="sidebar-title">Lokasi</h3>
                    <p class="sidebar-desc">Cantumkan lokasi kejadian atau tempat yang relevan dengan aspirasi Anda.</p>
                </div>
                <div class="sidebar-block">
                    <span class="sidebar-num">03 —</span>
                    <h3 class="sidebar-title">Keterangan</h3>
                    <p class="sidebar-desc">Jelaskan aspirasi Anda secara detail dan jelas agar mudah ditindaklanjuti.</p>
                </div>

                <div class="sidebar-note">
                    <span class="sidebar-note-icon">&#9632;</span>
                    Aspirasi Anda akan tampil secara publik. Gunakan bahasa yang sopan untuk membangun sekolah yang lebih baik.
                </div>
            </aside>

            <!-- ── Form ── -->
            <div class="form-card">

                <div class="form-card-header">
                    <span class="form-required-note">* wajib diisi</span>
                </div>

                <form action="" method="POST" class="asp-form">

                    <!-- Row: NIS + Kategori -->
                    <div class="form-row">

                        <div class="form-group">
                            <label for="nis" class="form-label">
                                NIS <span class="required-star">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="nis" id="nis" class="form-select" required>
                                    <option value="" disabled selected>Pilih NIS...</option>
                                    <?php
                                    $ambil_nis = mysqli_query($conn, "SELECT * FROM siswa");
                                    while ($a_nis = mysqli_fetch_assoc($ambil_nis)) {
                                        echo "<option value='$a_nis[nis]'>$a_nis[nis] — $a_nis[kelas]</option>";
                                    }
                                    ?>
                                </select>
                                <span class="select-arrow">&#8595;</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="kategori" class="form-label">
                                Kategori <span class="required-star">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="kategori" id="kategori" class="form-select" required>
                                    <option value="" disabled selected>Pilih kategori...</option>
                                    <?php
                                    $ambil_kategori = mysqli_query($conn, "SELECT * FROM kategori");
                                    while ($a_kategori = mysqli_fetch_assoc($ambil_kategori)) {
                                        echo "<option value='$a_kategori[id_kategori]'>$a_kategori[ket_kategori]</option>";
                                    }
                                    ?>
                                </select>
                                <span class="select-arrow">&#8595;</span>
                            </div>
                        </div>

                    </div>

                    <!-- Lokasi -->
                    <div class="form-group">
                        <label for="lokasi" class="form-label">
                            Lokasi <span class="required-star">*</span>
                        </label>
                        <input type="text" name="lokasi" id="lokasi" class="form-input" placeholder="cth. Kelas XII-A, Kantin, Lapangan..." required autocomplete="off">
                    </div>

                    <!-- Keterangan -->
                    <div class="form-group">
                        <label for="keterangan" class="form-label">
                            Keterangan <span class="required-star">*</span>
                        </label>
                        <textarea name="keterangan" id="keterangan" class="form-textarea" rows="4" placeholder="Tuliskan aspirasi, ide, atau keluhan Anda secara detail..." maxlength="50" required></textarea>
                        <span class="char-hint" id="charHint">0 karakter</span>
                    </div>

                    <!-- Submit -->
                    <div class="form-footer">
                        <a href="../index.php" class="btn-ghost-sm">&#8592; Kembali</a>
                        <button type="submit" class="btn-primary" name="submit">
                            Kirim Aspirasi &rarr;
                        </button>
                    </div>
                </form>
                <?php
                if (isset($_POST['submit'])) {
                    $nis  = $_POST['nis'];
                    $kategori = $_POST['kategori'];
                    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
                    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

                    $insert = mysqli_query($conn, "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) VALUES ('$nis', '$kategori', '$lokasi', '$keterangan')");

                    if ($insert) {
                        echo "<script>alert('Simpan data berhasil, silahkan tunggu untuk ditindaklanjuti')</script>";
                        echo "<script>window.location = 'asp.php'</script>";
                    } else {
                        echo "Gagal menyimpan:" . mysqli_error($conn);
                    }
                }
                ?>

            </div>
        </div>

    </section>
</main>

<?php include_once '../includes/footer.php'; ?>

<script>
    // Character counter untuk textarea
    const textarea = document.getElementById('keterangan');
    const hint = document.getElementById('charHint');

    textarea.addEventListener('input', () => {
        const len = textarea.value.length;
        hint.textContent = len + ' karakter';
        hint.style.color = len >= 50 ?
            'var(--color-accent)' :
            'var(--color-muted)';
    });
</script>