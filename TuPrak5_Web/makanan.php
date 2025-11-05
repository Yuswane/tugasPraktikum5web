<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Makanan Khas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>Makanan Khas</header>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <b>Dashboard</b>
    <span class="hi">Hi, <?= $_SESSION['user'] ?></span>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="makanan.php">Makanan Khas</a>
        <a href="logout.php">Keluar</a>
    </nav>
        </aside>

        <!-- Konten Utama -->
        <section class="content">
            <h1>Daftar Makanan Khas Sulawesi Selatan</h1>

            <!-- Formulir Tambah Makanan -->
            <form id="food-form">
                <h2>Tambah Makanan Khas</h2>
                <label for="food-name">Nama Makanan:</label>
                <input type="text" id="food-name" name="food-name" placeholder="Masukkan nama makanan...">

                <label for="food-desc">Deskripsi Makanan:</label>
                <input type="text" id="food-desc" name="food-desc" placeholder="Masukkan deskripsi makanan...">

                <label for="food-image">Gambar Makanan:</label>
                <input type="file" id="food-image" name="food-image">

                <div class="add-button">
                    <button type="submit" id="submit-btn">Tambah</button>
                </div>
            </form>

            <!-- Tabel Informasi Makanan -->
            <table id="food-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Makanan</th>
                        <th>Gambar</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Coto Makassar</td>
                        <td><img src="img/coto-makassar.jpg" alt="Coto Makassar" width="100"></td>
                        <td>Hidangan sup tradisional khas Makassar, terbuat dari daging sapi dan rempah khas.</td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Pallubasa</td>
                        <td><img src="img/pallubasa.jpg" alt="Pallubasa" width="100"></td>
                        <td>Makanan khas Makassar, mirip dengan Coto Makassar namun dengan tambahan kelapa parut.</td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Pisang Ijo</td>
                        <td><img src="img/pisang-ijo.jpg" alt="Pisang Ijo" width="100"></td>
                        <td>Hidangan penutup berbahan dasar pisang yang dibalut dengan adonan tepung berwarna hijau.
                        </td>
                        <td>
                            <button class="edit-btn" onclick="editRow(this)">Edit</button>
                            <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        let editingRow = null;

        const foodForm = document.getElementById('food-form');
        const foodTable = document.getElementById('food-table').getElementsByTagName('tbody')[0];
        const submitBtn = document.getElementById('submit-btn');

        // Tambah / Simpan data makanan
        foodForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const foodName = document.getElementById('food-name').value.trim();
            const foodDesc = document.getElementById('food-desc').value.trim();
            const foodImage = document.getElementById('food-image').files[0];

            // Validasi: semua input harus diisi
            if (!foodName || !foodDesc || !foodImage && !editingRow) {
                alert("Nama, Deskripsi, dan Gambar harus diisi");
                return;
            }

            if (editingRow) {
                // Update data saat edit
                editingRow.cells[1].textContent = foodName;
                editingRow.cells[3].textContent = foodDesc;

                if (foodImage) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        editingRow.cells[2].innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                    };
                    reader.readAsDataURL(foodImage);
                }

                // Reset state edit
                editingRow = null;
                submitBtn.textContent = "Tambah";
                foodForm.reset();
                alert("Data berhasil diperbarui!");
            } else {
                // Tambah data baru
                const newRow = foodTable.insertRow();
                const cellNo = newRow.insertCell(0);
                const cellName = newRow.insertCell(1);
                const cellImage = newRow.insertCell(2);
                const cellDesc = newRow.insertCell(3);
                const cellAction = newRow.insertCell(4);

                cellNo.textContent = foodTable.rows.length;
                cellName.textContent = foodName;

                const reader = new FileReader();
                reader.onload = function (e) {
                    cellImage.innerHTML = `<img src="${e.target.result}" alt="${foodName}" width="100">`;
                };
                reader.readAsDataURL(foodImage);

                cellDesc.textContent = foodDesc;
                cellAction.innerHTML = `
                <button class="edit-btn" onclick="editRow(this)">Edit</button>
                <button class="delete-btn" onclick="deleteRow(this)">Hapus</button>
            `;
                foodForm.reset();
            }
        });

        // Fungsi Edit
        function editRow(button) {
            const row = button.parentElement.parentElement;
            editingRow = row;

            // Isi form dengan data dari tabel
            document.getElementById('food-name').value = row.cells[1].textContent;
            document.getElementById('food-desc').value = row.cells[3].textContent;

            // Ubah tombol "Tambah" menjadi "Simpan"
            submitBtn.textContent = "Simpan";
        }

        // Fungsi Hapus
        function deleteRow(button) {
            const confirmation = confirm("Apakah Anda yakin ingin menghapus data ini?");
            if (!confirmation) return;

            const row = button.parentElement.parentElement;
            row.parentElement.removeChild(row);

            // Update nomor urut
            const rows = document.getElementById('food-table').getElementsByTagName('tbody')[0].rows;
            for (let i = 0; i < rows.length; i++) {
                rows[i].cells[0].textContent = i + 1;
            }
        }
    </script>



</body>

</html>