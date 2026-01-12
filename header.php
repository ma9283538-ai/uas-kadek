<nav class="navbar navbar-expand navbar-dark bg-danger sticky-top" style="background: linear-gradient(90deg, #dc3545 0%, #c82333 100%) !important;">
    <div class="container-lg ">
        <a class="navbar-brand d-flex align-items-center" href="index.php?x=login" style="text-decoration: none;">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSg3Koi_wFEwrp34GI03iHjpdxqjLkj3P_-5g&s" alt="Ramen 1" style="height: 70px; margin-right: 15px;">
            <div style="color: white;">
                <h4 style="margin: 0; font-weight: 700; font-size: 24px;">RAMEN1</h4>
                <small style="font-size: 12px;">Japanese Restaurant</small>
            </div>
        </a>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <?php
                        echo isset($hasil['username']) ? $hasil['username'] : 'Guest';
                        ?>


                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person-circle"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                data-bs-target="#ModalUbahPassword"><i class="bi bi-key"></i> Ubah Password</a></li>
                        <li><a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-left"></i> LogOut</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Modal Edit User -->
<div class="modal fade" id="ModalUbahPassword" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Ubah Password</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses/proses_edit_user.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="editId" name="id">

                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input disable type="text" class="form-control" id="editUsername" name="username" required
                            value="<?php echo $_SESSION['username_ramen1']; ?>">
                    </div>
                      <div class="mb-3">
                        <label for="editUsername" class="form-label">Password Lama</label>
                        <input disable type="password" class="form-control" id="editUsername" name="passwordlama" required>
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
                    <button type="submit" class="btn btn-danger">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>