

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <?php
                                ?>
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>No. Telp</th>
                                            <th>Tipe Bus</th>
                                            <th>Tujuan</th>
                                            <th>Kursi</th>
                                            <th>Harga</th>
                                            <th>Pembayaran</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($list_tiket as $tiket): ?>
                                    <tr>
                                        <td><?php echo $tiket->customer_name; ?></td>
                                        <td><?php echo $tiket->phone_number; ?></td>
                                        <td><?php echo $tiket->bus_type_name; ?></td>
                                        <td><?php echo $tiket->route_name; ?></td>
                                        <td><?php echo $tiket->seat_number; ?></td>
                                        <td><?php echo $tiket->price; ?></td>
                                        <td><?php echo $tiket->payment_method; ?></td>
                                        <td><a href="<?php echo site_url('kelola/delete/'.$tiket->id); ?>">Delete</a></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->