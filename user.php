<?php
include "proses/connect.php";
$query = mysqli_query($conn, "SELECT * FROM tb_user");
$result = array();
while ($record = mysqli_fetch_array($query)) {
    $result[]= $record;
}
?>
<div class="col-lg-9  mt-2">
    <div class="card">
        <div class="card-header">
            Halaman user
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col d-flex justify-content-end">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahUser">Tambah User</button>
                </div>
            </div>
            
            <!-- Modal Tambah User Baru -->
            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah User</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="proses/proses_tambah_user.php" method="POST">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="level" class="form-label">Level</label>
                                    <select class="form-select" id="level" name="level" required>
                                        <option value="">Pilih Level</option>
                                        <option value="1">Admin</option>
                                        <option value="2">Staff</option>
                                        <option value="3">User</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="nohp" class="form-label">No HP</label>
                                    <input type="text" class="form-control" id="nohp" name="nohp" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal View -->
            <div class="modal fade" id="ModalView" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Data User</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label"><strong>Nama:</strong></label>
                                <p id="viewNama"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Username:</strong></label>
                                <p id="viewUsername"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Level:</strong></label>
                                <p id="viewLevel"></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>No HP:</strong></label>
                                <p id="viewNohp"></p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit User -->
            <div class="modal fade" id="ModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit User</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="proses/proses_edit_user.php" method="POST">
                            <div class="modal-body">
                                <input type="hidden" id="editId" name="id">
                                <div class="mb-3">
                                    <label for="editNama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="editNama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editUsername" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="editUsername" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editLevel" class="form-label">Level</label>
                                    <select class="form-select" id="editLevel" name="level" required>
                                        <option value="">Pilih Level</option>
                                        <option value="1">Admin</option>
                                        <option value="2">Staff</option>
                                        <option value="3">User</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editNohp" class="form-label">No HP</label>
                                    <input type="text" class="form-control" id="editNohp" name="nohp" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Delete Confirmation -->
            <div class="modal fade" id="ModalDelete" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Konfirmasi Hapus</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus user <strong id="deleteName"></strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <a href="#" id="deleteLink" class="btn btn-danger">Hapus</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php
              if(empty($result)) {
                  echo "<p>Tidak ada data user.</p>";
              }
              else {
              ?>
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Username</th>
                            <th scope="col">Level</th>
                            <th scope="col">No HP</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result as $row) {
                            ?>
                        <tr>
                            <th scope="row"><?php echo $no; ?></th>
                            <td><?php echo $row['nama'] ?></td>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $row['level'] ?></td>
                            <td><?php echo $row['nohp'] ?></td>
                            <td class="d-flex">
                                <button class="btn btn-info btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalView" onclick="viewUser('<?php echo $row['username']; ?>', '<?php echo $row['nama']; ?>', '<?php echo $row['level']; ?>', '<?php echo $row['nohp']; ?>')"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalEdit" onclick="editUser('<?php echo $row['id']; ?>', '<?php echo $row['nama']; ?>', '<?php echo $row['username']; ?>', '<?php echo $row['level']; ?>', '<?php echo $row['nohp']; ?>')"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ModalDelete" onclick="deleteUser('<?php echo $row['id']; ?>', '<?php echo $row['nama']; ?>')"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <?php
                        $no++;
                     } 
                     ?>
                    </tbody>
                </table>
            </div>
            <?php 
        } 
        ?>
        </div>
    </div>
</div>

<script>
function viewUser(username, nama, level, nohp) {
    document.getElementById('viewNama').textContent = nama;
    document.getElementById('viewUsername').textContent = username;
    document.getElementById('viewLevel').textContent = level;
    document.getElementById('viewNohp').textContent = nohp;
}

function editUser(id, nama, username, level, nohp) {
    document.getElementById('editId').value = id;
    document.getElementById('editNama').value = nama;
    document.getElementById('editUsername').value = username;
    document.getElementById('editLevel').value = level;
    document.getElementById('editNohp').value = nohp;
}

function deleteUser(id, nama) {
    document.getElementById('deleteName').textContent = nama;
    document.getElementById('deleteLink').href = 'proses/proses_delete_user.php?id=' + id;
}
</script>