<?php

error_reporting(0);

$privateKey = "";
$certificate = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $country = strtoupper(trim($_POST["country"]));

    if (strlen($country) != 2) {
        $error = "Country ID harus 2 huruf. Contoh: ID";
    } else {

        $dn = [
            "countryName" => $country,
            "stateOrProvinceName" => trim($_POST["state"]),
            "localityName" => trim($_POST["locality"]),
            "organizationName" => trim($_POST["organization"]),
            "commonName" => trim($_POST["common_name"])
        ];

        $config = [
            "digest_alg" => "sha256",
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
            "config" => "C:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/extras/ssl/openssl.cnf"
        ];

        $privkey = openssl_pkey_new($config);
        $csr = openssl_csr_new($dn, $privkey, $config);
        $sscert = openssl_csr_sign($csr, null, $privkey, 365, $config);

        if (!$privkey || !$csr || !$sscert) {
            $error = "Gagal membuat sertifikat. Pastikan openssl.cnf ada di folder extras/ssl.";
        } else {
            openssl_pkey_export($privkey, $privateKey, null, $config);
            openssl_x509_export($sscert, $certificate);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SSL Certificate Generator</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    background:
        radial-gradient(circle at top left,#7c3aed,transparent 35%),
        radial-gradient(circle at bottom right,#06b6d4,transparent 35%),
        #020617;
    color:white;
    padding:40px 20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.hero{
    text-align:center;
    margin-bottom:40px;
}

.badge{
    display:inline-block;
    padding:10px 18px;
    border-radius:999px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:#67e8f9;
    margin-bottom:18px;
}

h1{
    font-size:52px;
    background:linear-gradient(90deg,#38bdf8,#818cf8,#e879f9);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:14px;
}

.hero p{
    color:#cbd5e1;
    font-size:18px;
}

.card{
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    backdrop-filter:blur(16px);
    border-radius:30px;
    padding:35px;
    box-shadow:0 25px 70px rgba(0,0,0,.45);
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.full{
    grid-column:span 2;
}

label{
    display:block;
    margin-bottom:10px;
    color:#e5e7eb;
    font-weight:600;
}

input{
    width:100%;
    padding:17px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.1);
    background:#0f172a;
    color:white;
    font-size:15px;
    outline:none;
}

input:focus{
    border-color:#38bdf8;
    box-shadow:0 0 18px rgba(56,189,248,.3);
}

button{
    width:100%;
    margin-top:30px;
    padding:18px;
    border:none;
    border-radius:20px;
    font-size:17px;
    font-weight:bold;
    color:white;
    cursor:pointer;
    background:linear-gradient(90deg,#2563eb,#7c3aed,#db2777);
    box-shadow:0 15px 35px rgba(124,58,237,.5);
}

.error{
    background:#ef4444;
    padding:16px;
    border-radius:16px;
    margin-bottom:22px;
    font-weight:bold;
}

.success{
    background:#22c55e;
    padding:16px;
    border-radius:16px;
    margin-top:25px;
    font-weight:bold;
}

.result{
    margin-top:30px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.output{
    background:#020617;
    border-radius:25px;
    padding:20px;
    border:1px solid rgba(255,255,255,.12);
}

.output h3{
    margin-bottom:15px;
    color:#67e8f9;
}

textarea{
    width:100%;
    height:320px;
    background:#000814;
    color:#22c55e;
    border:none;
    outline:none;
    resize:none;
    border-radius:16px;
    padding:15px;
    font-family:Consolas,monospace;
    font-size:13px;
    line-height:1.5;
}

.footer{
    text-align:center;
    margin-top:30px;
    color:#94a3b8;
}

@media(max-width:900px){
    .grid,.result{
        grid-template-columns:1fr;
    }

    .full{
        grid-column:span 1;
    }

    h1{
        font-size:36px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="hero">
        <div class="badge">🔐 SSL Certificate Generator</div>
        <h1>Generate Private Key & Certificate</h1>
        <p>Buat sertifikat SSL self-signed berbasis RSA dengan tampilan modern.</p>
    </div>

    <div class="card">

        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="grid">

                <div>
                    <label>Country ID</label>
                    <input type="text" name="country" maxlength="2" placeholder="ID" required>
                </div>

                <div>
                    <label>State / Provinsi</label>
                    <input type="text" name="state" placeholder="Kalimantan Barat" required>
                </div>

                <div>
                    <label>Locality / Kota</label>
                    <input type="text" name="locality" placeholder="Pontianak" required>
                </div>

                <div>
                    <label>Organization Name</label>
                    <input type="text" name="organization" placeholder="Nama Organisasi" required>
                </div>

                <div class="full">
                    <label>Common Name</label>
                    <input type="text" name="common_name" placeholder="www.namamu.com" required>
                </div>

            </div>

            <button type="submit">✨ Generate Sertifikat SSL</button>

        </form>

        <?php if($privateKey && $certificate): ?>

            <div class="success">✅ Sertifikat berhasil dibuat!</div>

            <div class="result">

                <div class="output">
                    <h3>🔑 Private Key</h3>
                    <textarea readonly><?= htmlspecialchars($privateKey) ?></textarea>
                </div>

                <div class="output">
                    <h3>📜 Certificate (.crt)</h3>
                    <textarea readonly><?= htmlspecialchars($certificate) ?></textarea>
                </div>

            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        Dibuat menggunakan PHP OpenSSL • Tugas Kriptografi
    </div>

</div>

</body>
</html>