<?php
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => !empty($_SERVER["HTTPS"]) && strtolower((string) $_SERVER["HTTPS"]) !== "off",
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();

$status = "danger";
$title = "Gagal Menyimpan Data";
$message = "";
$data = [];

if ($_SERVER["REQUEST_METHOD"] === "GET" && ($_GET["view"] ?? "") === "records") {
    header("Location: index.php?show=mysql");
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $message = "Sila hantar borang melalui halaman utama.";
} else {
    $fields = ["nama", "no_matrik", "kelas", "telefon", "email"];
    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }
    unset($_SESSION["field_errors"]);

    $action = $_POST["action"] ?? "save";
    $fieldErrors = [];

    foreach ($data as $field => $value) {
        if ($value === "") {
            $fieldErrors[$field] = "Ruangan ini wajib diisi.";
        }
    }

    if (!isset($fieldErrors["nama"]) && !preg_match('/^[\p{L}][\p{L}\p{M} .\'-]*$/u', $data["nama"])) {
        $fieldErrors["nama"] = "Nama hanya boleh mengandungi huruf, ruang, titik, apostrof atau sengkang.";
    }
    if (!isset($fieldErrors["no_matrik"]) && (strlen($data["no_matrik"]) > 20 || !preg_match('/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/', $data["no_matrik"]))) {
        $fieldErrors["no_matrik"] = "No. Matrik mesti 20 aksara atau kurang dan menggunakan huruf/nombor (sengkang dibenarkan).";
    }
    if (!isset($fieldErrors["kelas"]) && (strlen($data["kelas"]) > 20 || !preg_match('/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/', $data["kelas"]))) {
        $fieldErrors["kelas"] = "Kelas mesti 20 aksara atau kurang dan menggunakan huruf/nombor (sengkang dibenarkan).";
    }
    if (!isset($fieldErrors["telefon"]) && !preg_match('/^01[0-9]-?[0-9]{7,8}$/', $data["telefon"])) {
        $fieldErrors["telefon"] = "Telefon mesti lengkap, contohnya 012-3456789.";
    }
    if (
        !isset($fieldErrors["email"])
        && (strlen($data["email"]) > 254 || !filter_var($data["email"], FILTER_VALIDATE_EMAIL) || !preg_match('/\.[A-Za-z]{2,}$/D', $data["email"]))
    ) {
        $fieldErrors["email"] = "Sila masukkan email yang sah, contohnya nama@gmail.com.";
    }

    if (count($fieldErrors) > 0) {
        $_SESSION["student_form"] = $data;
        $_SESSION["field_errors"] = $fieldErrors;
        header("Location: index.php");
        exit();
    } elseif ($action === "session") {
        $_SESSION["student_form"] = $data;
        $_SESSION["notice"] = "Input terkini telah disimpan sementara dalam session.";
        header("Location: index.php");
        exit();
    } elseif ($action === "cookie") {
        unset($_SESSION["student_form"]);
        $cookieOptions = [
            "expires" => time() + 300,
            "path" => "/",
            "secure" => !empty($_SERVER["HTTPS"]) && strtolower((string) $_SERVER["HTTPS"]) !== "off",
            "httponly" => true,
            "samesite" => "Lax",
        ];
        foreach ($data as $field => $value) {
            setcookie("student_form_" . $field, $value, $cookieOptions);
        }
        setcookie("cookie_demo", "1", $cookieOptions);
        $_SESSION["notice"] = "Data borang disimpan dalam cookie selama 5 minit.";
        header("Location: index.php");
        exit();
    } elseif ($action === "save") {
        $cookiesSaved = null;
        $_SESSION["student_form"] = $data;
        $cookieOptions = [
            "expires" => time() + 300,
            "path" => "/",
            "secure" => !empty($_SERVER["HTTPS"]) && strtolower((string) $_SERVER["HTTPS"]) !== "off",
            "httponly" => true,
            "samesite" => "Lax",
        ];
        $cookiesSaved = true;
        foreach ($data as $field => $value) {
            if (!setcookie("student_form_" . $field, $value, $cookieOptions)) {
                $cookiesSaved = false;
            }
        }
        if (!setcookie("cookie_demo", "1", $cookieOptions)) {
            $cookiesSaved = false;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = mysqli_connect("localhost", "root", "", "student_db");

        if (!$conn) {
            $message = "Tidak dapat menyambung ke pangkalan data student_db: " . mysqli_connect_error();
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

            if ($status === "success") {
                $_SESSION["notice"] = $cookiesSaved
                    ? "Data telah disimpan dalam session, cookie selama 5 minit dan MySQL."
                    : "Data telah disimpan dalam session dan MySQL, tetapi cookie gagal disimpan.";
                header("Location: index.php");
                exit();
            }
        }

        $message .= $cookiesSaved
            ? " Data telah disimpan dalam session dan cookie selama 5 minit, tetapi tidak dapat disimpan ke MySQL."
            : " Data telah disimpan dalam session, tetapi cookie dan MySQL gagal disimpan.";
    } else {
        $message = "Tindakan simpan tidak sah.";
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
