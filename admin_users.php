<?php 

include('_config.php');

$_SESSION['url'] = 'users';

$query = $conn->query("SELECT * FROM user");

$user = $query->fetch_all(MYSQLI_ASSOC);

include('_admin_header.php') ;

?>



<div class="card">

    <h4 class="card-header">Manajemen User</h4>

    <div class="card-body">



        <!-- BUTTON TAMBAH -->

        <div class="d-flex justify-content-end">

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">

                Tambah User

            </button>

        </div>



        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Username</th>

                        <th>Nama</th>

                        <th>Role</th>

                        <th>Aksi</th>

                    </tr>

                </thead>



                <tbody>



                    <!-- ADMIN SISTEM -->

                    <?php

                    $no = 0;

                    foreach ($user as $i) {

                        $no = $no + 1;

                        if ($i['user_role'] == 'admin') {

                            $role = 'Admin Sistem';

                        } else if ($i['user_role'] == 'rs') {

                            $role = 'Manajemen RS';

                        } else if ($i['user_role'] == 'petugas') {

                            $role = 'Petugas Limbah';

                        } else {

                            $role = 'Tidak ada Role';

                        }

                    ?>

                        <tr>

                            <td><?= $no ?></td>

                            <td><?= $i['user_username'] ?></td>

                            <td><?= $i['user_nama'] ?></td>

                            <td><?= $role ?></td>

                            <td>



                                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editUser<?= $i['user_id'] ?>">Edit</button>

                                <?php if ($i['user_role'] != 'admin') { ?>

                                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUser<?= $i['user_id'] ?>">Hapus</button>

                                <?php } ?>

                            </td>

                        </tr>

                        <div class="modal fade" id="editUser<?= $i['user_id'] ?>" tabindex="-1">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title">Edit User</h5>

                                        <button class="btn-close" data-bs-dismiss="modal"></button>

                                    </div>



                                    <div class="modal-body">

                                        <form action="admin_users_update.php?id=<?= $i['user_id'] ?>" method="post" id="editForm<?= $i['user_id'] ?>">

                                            <div class="mb-3">

                                                <label class="form-label">Username</label>

                                                <input type="text" class="form-control" name="user_username" value="<?= $i['user_username'] ?>">

                                            </div>



                                            <div class="mb-3">

                                                <label class="form-label">Nama</label>

                                                <input type="text" class="form-control" name="user_nama" value="<?= $i['user_nama'] ?>">

                                            </div>



                                            <div class="mb-3">

                                                <label class="form-label">Role</label>

                                                <select class="form-control" name="user_role">

                                                    <option value="admin" <?= $i['user_role'] == 'admin' ? 'selected' : '' ?>>Admin Sistem</option>

                                                    <option value="rs" <?= $i['user_role'] == 'rs' ? 'selected' : '' ?>>Manajemen RS</option>

                                                    <option value="petugas" <?= $i['user_role'] == 'petugas' ? 'selected' : '' ?>>Petugas Limbah</option>

                                                </select>

                                            </div>

                                        </form>

                                    </div>



                                    <div class="modal-footer">

                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                                        <button class="btn btn-primary" type="submit" form="editForm<?= $i['user_id'] ?>">Simpan Perubahan</button>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="modal fade" id="deleteUser<?= $i['user_id'] ?>" tabindex="-1">

                            <div class="modal-dialog modal-dialog-centered">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title">Hapus User</h5>

                                        <button class="btn-close" data-bs-dismiss="modal"></button>

                                    </div>

                                    <div class="modal-body">

                                        Yakin ingin menghapus user ini?

                                    </div>

                                    <div class="modal-footer">

                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                                        <a href="admin_users_delete.php?id=<?= $i['user_id'] ?>">

                                            <button class="btn btn-danger">Hapus</button>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



<!-- ================= MODALS ================= -->



<!-- TAMBAH USER -->

<div class="modal fade" id="addUserModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Tambah User</h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>

            </div>



            <div class="modal-body">

                <form id="addForm" action="admin_users_create.php" method="post">

                    <div class="mb-3">

                        <label class="form-label">Username</label>

                        <input type="text" class="form-control" name="user_username">

                    </div>



                    <div class="mb-3">

                        <label class="form-label">Password</label>

                        <input type="password" class="form-control" name="user_password">

                    </div>



                    <div class="mb-3">

                        <label class="form-label">Nama</label>

                        <input type="text" class="form-control" name="user_nama">

                    </div>



                    <div class="mb-3">

                        <label class="form-label">Role</label>

                        <select class="form-control" name="user_role">

                            <option value="admin">Admin Sistem</option>

                            <option value="rs">Manajemen RS</option>

                            <option value="petugas">Petugas Limbah</option>

                        </select>

                    </div>

                </form>

            </div>



            <div class="modal-footer">

                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                <button class="btn btn-primary" type="submit" form="addForm">Simpan</button>

            </div>

        </div>

    </div>

</div>



<?php include('_admin_footer.php'); ?>