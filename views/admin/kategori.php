<?php
include_once '../../includes/header.php';

if (!$is_admin) {
    header('Location: ../login.php');
    exit;
}
$sql = "SELECT id_kategori AS id, ket_kategori AS keterangan FROM kategori";
$result = mysqli_query($conn, $sql);
$kategori = [];

while ($row = mysqli_fetch_assoc($result)) {
    $kategori[] = $row;
}

$no = 1;
?>

<main>

    <!-- ── Page Header ── -->
    <section class="form-hero">
        <div class="hero-badge"><span></span> Panel Admin</div>
        <h1 class="hero-title" style="font-size:clamp(1.8rem,4vw,2.8rem); margin-bottom:0.5rem;">
            Kelola <span class="accent">Kategori</span>
        </h1>
        <p class="hero-desc" style="margin-bottom:0; font-size:0.9rem;">
            Tambah, ubah, atau hapus kategori aspirasi yang tersedia.
        </p>
    </section>

    <div class="section-divider"></div>

    <!-- ── Content ── -->
    <section class="kat-section">

        <div class="kat-layout">

            <!-- ── Tambah Kategori ── -->
            <div class="add-card">
                <div class="add-card-head">
                    <span class="mono-label" style="margin:0;">tambah kategori</span>
                </div>
                <form action="" method="POST" class="add-form">
                    <input type="hidden" name="action" value="tambah">
                    <div class="fg">
                        <label class="fl">Nama Kategori <span style="color:var(--color-accent)">*</span></label>
                        <input type="text" name="keterangan" class="fi" placeholder="cth. Sarana Prasarana..." required autocomplete="off" maxlength="30">
                    </div>
                    <button type="submit" name="submit" class="btn-primary" style="width:100%; margin-top:0.25rem;">
                        Tambah Kategori &rarr;
                    </button>
                </form>

                <?php if (isset($_POST['submit'])) {
                    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
                    $sql = "INSERT INTO kategori (ket_kategori) VALUES ('$keterangan')";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        echo "<script>
                                alert('Kategori berhasil ditambah');
                                window.location.href = 'kategori.php';
                            </script>";
                    } else {
                        echo "<script>alert('Kategori gagal ditambah: " . mysqli_error($conn) . "')</script>";
                    }
                } ?>

                <!-- Info -->
                <div class="add-info">
                    <span class="add-info-num">&#9632;</span>
                    Kategori yang ditambahkan akan langsung tersedia pada form input aspirasi.
                </div>
            </div>

            <!-- ── Table ── -->
            <div class="tbl-card">

                <div class="tbl-card-head">
                    <span class="mono-label" style="margin:0;"><?= count($kategori) ?> kategori tersedia</span>
                </div>

                <div class="tbl-wrap">
                    <table class="kat-table">
                        <thead>
                            <tr>
                                <th style="width:60px">#</th>
                                <th>Kategori</th>
                                <th style="width:140px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kategori)): ?>
                                <tr>
                                    <td colspan="3" class="empty-cell">
                                        &#9632;&nbsp; Belum ada kategori.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($kategori as $k): ?>
                                    <tr id="row-<?= $k['id'] ?>">
                                        <td class="td-kat"><?= str_pad($no++, 2, '0', STR_PAD_LEFT); ?></td>
                                        <td class="td-kat"><?= htmlspecialchars($k['keterangan']) ?></td>
                                        <td class="td-aksi">
                                            <!-- Update -->
                                            <button class="btn-edit"
                                                onclick="openEdit(<?= $k['id'] ?>, '<?= htmlspecialchars($k['keterangan'], ENT_QUOTES) ?>')">
                                                Edit
                                            </button>
                                            <!-- Hapus -->
                                            <button class="btn-del"
                                                onclick="openDel(<?= $k['id'] ?>, '<?= htmlspecialchars($k['keterangan'], ENT_QUOTES) ?>')">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </section>

</main>

<!-- ══════════════════════════════════
     Modal: Edit Kategori
════════════════════════════════════ -->
<div class="modal-bg" id="modalEdit" onclick="closeEdit()">
    <div class="modal-box" onclick="event.stopPropagation()">

        <div class="modal-head">
            <span class="mono-label" style="margin:0;">edit_kategori</span>
            <button class="modal-x" onclick="closeEdit()">&#x2715;</button>
        </div>

        <form action="" method="POST" class="modal-body">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">

            <div class="fg">
                <label class="fl">ID Kategori</label>
                <div class="fi-static" id="edit-id-display">—</div>
            </div>

            <div class="fg">
                <label class="fl">Nama Kategori <span style="color:var(--color-accent)">*</span></label>
                <input type="text" name="keterangan" id="edit-kat" class="fi" placeholder="Nama kategori baru..." required autocomplete="off" maxlength="30">
            </div>

            <div class="modal-foot">
                <button type="button" class="btn-outline" onclick="closeEdit()">Batal</button>
                <button type="submit" name="submitE" class="btn-primary" style="padding:0.65rem 1.5rem;">
                    Simpan &rarr;
                </button>
            </div>
        </form>

        <?php if (isset($_POST['submitE'])) {
            $id = intval($_POST['id']);
            $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

            $cek = mysqli_query($conn, "SELECT 1 FROM kategori WHERE id_kategori = $id");
            if (mysqli_num_rows($cek) == 1) {
                $sql = "UPDATE kategori SET ket_kategori = '$keterangan' WHERE id_kategori = $id";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    echo "<script>
                            alert('Edit kategori berhasil.');
                            window.location.href = 'kategori.php';
                        </script>";
                } else {
                    echo "<script>alert('Edit kategori gagal: " . mysqli_error($conn) . "')</script>";
                }
            }
        } ?>

    </div>
</div>

<!-- ══════════════════════════════════
     Modal: Konfirmasi Hapus
════════════════════════════════════ -->
<div class="modal-bg" id="modalDel" onclick="closeDel()">
    <div class="modal-box modal-box--sm" onclick="event.stopPropagation()">

        <div class="modal-head">
            <span class="mono-label" style="margin:0; color:#ff6b6b;">konfirmasi_hapus</span>
            <button class="modal-x" onclick="closeDel()">&#x2715;</button>
        </div>

        <div class="modal-body" style="gap:1rem;">

            <!-- Warning icon -->
            <div class="del-warn-icon">!</div>

            <div>
                <p class="del-title">Hapus Kategori?</p>
                <p class="del-desc">
                    Anda akan menghapus kategori
                    <strong id="del-nama" style="color:var(--color-text)"></strong>.
                    Tindakan ini tidak dapat dibatalkan dan mungkin mempengaruhi data aspirasi yang terkait.
                </p>
            </div>

            <form action="" method="POST">
                <input type="hidden" name="action" value="hapus">
                <input type="hidden" name="id" id="del-id">
                <div class="modal-foot" style="margin-top:0.5rem;">
                    <button type="button" class="btn-outline" onclick="closeDel()">Batal</button>
                    <button type="submit" name="submitD" class="btn-danger">Hapus &rarr;</button>
                </div>
            </form>

            <?php if (isset($_POST['submitD'])) {
                $id = intval($_POST['id']);
                $cek = mysqli_query($conn, "SELECT 1 FROM kategori WHERE id_kategori = $id");
                if (mysqli_num_rows($cek) == 1) {
                    $sql = "DELETE FROM kategori WHERE id_kategori = $id";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        echo "<script>
                                alert('Kategori berhasil dihapus.');
                                window.location.href = 'kategori.php';
                            </script>";
                    } else {
                        echo "<script>alert('Hapus kategori gagal: " . mysqli_error($conn) . "')</script>";
                    }
                }
            } ?>
        </div>

    </div>
</div>

<script>
    // ── Edit Modal ──
    function openEdit(id, kat) {
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-id-display').textContent = String(id).padStart(2, '0');
        document.getElementById('edit-kat').value = kat;
        document.getElementById('modalEdit').classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('edit-kat').focus(), 150);
    }

    function closeEdit() {
        document.getElementById('modalEdit').classList.remove('open');
        document.body.style.overflow = '';
    }

    // ── Delete Modal ──
    function openDel(id, kat) {
        document.getElementById('del-id').value = id;
        document.getElementById('del-nama').textContent = '"' + kat + '"';
        document.getElementById('modalDel').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeDel() {
        document.getElementById('modalDel').classList.remove('open');
        document.body.style.overflow = '';
    }

    // ── Tutup modal dengan Escape ──
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeEdit();
            closeDel();
        }
    });
</script>

<?php include_once '../../includes/footer.php'; ?>