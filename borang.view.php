<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Sticker Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="container pt-3">
        <nav class="d-flex justify-content-end gap-2" aria-label="Menu utama">
            <button type="submit" form="studentForm" name="action" value="session" class="btn btn-outline-primary btn-sm">Session</button>
            <a href="index.php?show=cookie" class="btn btn-outline-primary btn-sm">Cookie</a>
            <a href="index.php?show=mysql" class="btn btn-outline-primary btn-sm">MySQL</a>
        </nav>
        <h1 class="h3 text-center my-4">Borang Permohonan Sticker Parkir</h1>
    </header>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-4">Maklumat Pelajar Yang Memohon</h2>
                        <?php if (count($fieldErrors) > 0): ?>
                            <div class="alert alert-danger">Sila betulkan maklumat pada ruangan yang ditandakan.</div>
                        <?php elseif ($notice !== ""): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($notice, ENT_QUOTES, "UTF-8"); ?></div>
                        <?php elseif ($showCookie): ?>
                            <div class="alert alert-<?php echo $cookieFound ? "info" : "warning"; ?>"><?php echo htmlspecialchars($cookieInfo, ENT_QUOTES, "UTF-8"); ?></div>
                        <?php endif; ?>
                        <?php if ($showMysql && $mysqlError !== ""): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($mysqlError, ENT_QUOTES, "UTF-8"); ?></div>
                        <?php elseif ($showMysql && $mysqlInfo !== ""): ?>
                            <div class="alert alert-info"><?php echo htmlspecialchars($mysqlInfo, ENT_QUOTES, "UTF-8"); ?></div>
                        <?php endif; ?>
                        <p class="text-muted"><span class="text-danger">*</span> Wajib diisi.</p>
                        <form id="studentForm" action="proses.php" method="POST" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control<?php echo isset($fieldErrors["nama"]) ? " is-invalid" : ""; ?>" value="<?php echo htmlspecialchars($formData["nama"] ?? "", ENT_QUOTES, "UTF-8"); ?>" pattern="[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ .'-]*" maxlength="100" aria-describedby="namaError" required>
                                <div id="namaError" class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors["nama"] ?? "Masukkan nama menggunakan huruf, ruang, titik, apostrof atau sengkang.", ENT_QUOTES, "UTF-8"); ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                                <input type="text" name="no_matrik" class="form-control<?php echo isset($fieldErrors["no_matrik"]) ? " is-invalid" : ""; ?>" value="<?php echo htmlspecialchars($formData["no_matrik"] ?? "", ENT_QUOTES, "UTF-8"); ?>" pattern="[A-Za-z0-9]+(-[A-Za-z0-9]+)*" maxlength="20" aria-describedby="noMatrikError" required>
                                <div id="noMatrikError" class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors["no_matrik"] ?? "Gunakan huruf dan nombor, contohnya 18DIT24F1XXX. Sengkang dibenarkan.", ENT_QUOTES, "UTF-8"); ?></div>
                                <div class="form-text">Contoh: 18DIT24FXXXX </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="kelas" class="form-control<?php echo isset($fieldErrors["kelas"]) ? " is-invalid" : ""; ?>" value="<?php echo htmlspecialchars($formData["kelas"] ?? "", ENT_QUOTES, "UTF-8"); ?>" pattern="[A-Za-z0-9]+(-[A-Za-z0-9]+)*" maxlength="20" aria-describedby="kelasError" required>
                                <div id="kelasError" class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors["kelas"] ?? "Gunakan huruf dan nombor, contohnya DIT1D. Sengkang dibenarkan.", ENT_QUOTES, "UTF-8"); ?></div>
                                <div class="form-text">Contoh: DIT1D.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                                <input type="tel" name="telefon" class="form-control<?php echo isset($fieldErrors["telefon"]) ? " is-invalid" : ""; ?>" value="<?php echo htmlspecialchars($formData["telefon"] ?? "", ENT_QUOTES, "UTF-8"); ?>" pattern="01[0-9]-?[0-9]{7,8}" maxlength="12" aria-describedby="telefonError" required>
                                <div id="telefonError" class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors["telefon"] ?? "Masukkan telefon Malaysia, contohnya 0123456789 atau 012-3456789.", ENT_QUOTES, "UTF-8"); ?></div>
                                <div class="form-text">Contoh: 0123456789 atau 012-345-6789.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control<?php echo isset($fieldErrors["email"]) ? " is-invalid" : ""; ?>" value="<?php echo htmlspecialchars($formData["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}" maxlength="254" aria-describedby="emailError" required>
                                <div id="emailError" class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors["email"] ?? "Masukkan email yang sah, contohnya nama@gmail.com.", ENT_QUOTES, "UTF-8"); ?></div>
                                <div class="form-text">Contoh: pelajar@example.com.</div>
                            </div>
                            <button type="submit" name="action" value="save" class="btn btn-primary w-100">Simpan</button>
                            <div class="form-text text-center mt-2">Simpan akan menyimpan data ke session, cookie selama 5 minit dan MySQL.</div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const studentForm = document.getElementById("studentForm");
        studentForm.addEventListener("submit", function (event) {
            if (!studentForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            studentForm.classList.add("was-validated");
        });
    </script>
</body>
</html>
