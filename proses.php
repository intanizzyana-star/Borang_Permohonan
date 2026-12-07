<?php
$status = "danger";
$title = "Gagal Menyimpan Data";
$message = "";
$data = [];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $message = "Sila hantar borang melalui halaman utama.";
} else {
    $fields = ["nama", "no_matrik", "kelas", "telefon", "email"];
    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }

    if (in_array("", $data, true)) {
        $message = "Sila lengkapkan semua maklumat yang diperlukan.";
    } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $message = "Sila masukkan alamat email yang sah.";
    } else {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = mysqli_connect("localhost", "root", "", "student_db");

        if (!$conn) {
            $message = "Tidak dapat menyambung ke pangkalan data student_db.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO student (nama, no_matrik, kelas, telefon, email) VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                $message = "Gagal menyediakan penyimpanan data: " . mysqli_error($conn);
            } else {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $data["nama"],
                    $data["no_matrik"],
                    $data["kelas"],
                    $data["telefon"],
                    $data["email"]
                );

                if (mysqli_stmt_execute($stmt)) {
                    $status = "success";
                    $title = "Permohonan Berjaya Disimpan";
                    $message = "Maklumat anda telah disimpan dalam pangkalan data.";
                } else {
                    $message = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_close($conn);
        }
    }
}

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="alert alert-<?php echo escape($status); ?>" role="alert">
                            <h1 class="h4 alert-heading"><?php echo escape($title); ?></h1>
                            <p class="mb-0"><?php echo escape($message); ?></p>
                        </div>

                        <?php if ($status === "success"): ?>
                            <h2 class="h5 mb-3">Maklumat Permohonan</h2>
                            <dl class="row">
                                <dt class="col-sm-4">Nama</dt>
                                <dd class="col-sm-8"><?php echo escape($data["nama"]); ?></dd>
                                <dt class="col-sm-4">No. Matrik</dt>
                                <dd class="col-sm-8"><?php echo escape($data["no_matrik"]); ?></dd>
                                <dt class="col-sm-4">Kelas</dt>
                                <dd class="col-sm-8"><?php echo escape($data["kelas"]); ?></dd>
                                <dt class="col-sm-4">No. Telefon</dt>
                                <dd class="col-sm-8"><?php echo escape($data["telefon"]); ?></dd>
                                <dt class="col-sm-4">Email</dt>
                                <dd class="col-sm-8"><?php echo escape($data["email"]); ?></dd>
                            </dl>
                        <?php endif; ?>

                        <a href="index.php" class="btn btn-secondary">Kembali ke Borang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
