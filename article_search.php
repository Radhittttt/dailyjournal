 <?php
    include "koneksi.php";

    $keyword = $_POST['keyword'];

    $sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

    $stmt = $conn->prepare($sql);
    $search = "%" . $keyword . "%";
    $stmt->bind_param("ssss", $search, $search, $search, $search);
    $stmt->execute();

    $hasil = $stmt->get_result();

    $no = 1;
    while ($row = $hasil->fetch_assoc()) {
        $judul = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["judul"]));
        $tanggal = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["tanggal"]));
        $username = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["username"]));
        $isi = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["isi"]));
?>

    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= $row["judul"] ?></strong>
            <br>pada : <?= $row["tanggal"] ?>
            <br>oleh : <?= $row["username"] ?>
        </td>

        <td><?= $row["isi"] ?></td>

        <td>
             <?php
                if ($row["gambar"] != '') {
                    if (file_exists('img/' . $row["gambar"])) {
                            echo '<img src="img/' . $row["gambar"] . '" class="img-fluid" alt="Gambar Artikel">';
                    }
                }
              ?>
        </td>