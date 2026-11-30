<?php
require_once 'class/form_input.php';
require_once 'class/database.php';

$form = new Form();
$db = new Database();

// Membuat field form
$form->addField("nama", "Nama", "text");
$form->addField("email", "Email", "email");
$form->addField("umur", "Umur", "number");

// Proses menyimpan data
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $simpan = $db->insertUser($nama, $email, $umur);

    if ($simpan) {
        header("Location: latihan6.php?status=berhasil");
        exit;
    }
}

// Mengambil data user
$data = $db->getUsers();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Integrasi Form dan Database</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }

        .container {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 800px;
        }

        h2 {
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        .berhasil {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Form Input User</h2>

        <?php
        if (isset($_GET['status']) && $_GET['status'] == 'berhasil') {
            echo "<div class='berhasil'>Data berhasil disimpan!</div>";
        }

        $form->render();
        ?>

        <h2>Data User</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Umur</th>
            </tr>

            <?php foreach ($data as $user): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($user['id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($user['nama']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($user['email']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($user['umur']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

    </div>

</body>

</html>