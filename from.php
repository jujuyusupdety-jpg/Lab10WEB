<?php
require_once __DIR__ . '/class/form_input.php';
require_once __DIR__ . '/class/database.php';

$form = new Form();

$form->addField("nama", "Nama Lengkap", "text");
$form->addField("email", "Email", "email");
$form->addField("password", "Password", "password");
$form->addField("umur", "Umur", "number");

$db = new Database();
$conn = $db->connect();

$pesan = "";

// Menyimpan data
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $sql = "INSERT INTO mahasiswa (nama, email, umur)
            VALUES (:nama, :email, :umur)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':umur' => $umur
    ]);

    $pesan = "Data berhasil disimpan!";
}

// Mengambil seluruh data mahasiswa
$sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
$stmt = $conn->query($sql);
$data_mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
</head>

<body>

    <h1>Form Pendaftaran Mahasiswa</h1>

    <?php
    $form->render();

    if ($pesan != "") {
        echo "<p><b>$pesan</b></p>";
    }
    ?>

    <hr>

    <h2>Data Mahasiswa</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Umur</th>
        </tr>

        <?php
        $no = 1;

        foreach ($data_mahasiswa as $mahasiswa) {
            ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($mahasiswa['nama']); ?></td>
                <td><?= htmlspecialchars($mahasiswa['email']); ?></td>
                <td><?= htmlspecialchars($mahasiswa['umur']); ?></td>
            </tr>

            <?php
        }
        ?>

    </table>

</body>

</html>