<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Pesan Tiket <?= isset($pesan['tiket']->name) ? $pesan['tiket']->name : '-' ?>
    </h1>

    <div class="card">
        <form method="post" action="<?= site_url('form/add') ?>">
            <div class="card-body">

                
                <input type="hidden" name="bus_type_id" value="<?= $pesan['tiket']->id ?>">

               
                <div class="form-group">
                    <label>Nama Pemesan</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
           
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone_number" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tujuan</label>
                    <select name="route_id" class="form-control" required>
                        <option value="">-- Pilih Tujuan --</option>
                        <?php foreach($routes as $route): ?>
                            <option value="<?= $route->id ?>"><?= $route->route ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="payment_method" class="form-control" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="cash" <?= set_select('payment_method', 'cash') ?>>Cash</option>
                    <option value="transfer" <?= set_select('payment_method', 'transfer') ?>>Transfer</option>
                </select>

                <div class="form-group">
                <label>Nomor Kursi</label>
                <input type="number" name="seat_number" class="form-control" min="1" max="30" required>
                <small class="text-muted">Pilih nomor kursi 1-30</small>
            </div>

            </div>



            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-user btn-block">
                    Submit
                </button>
            </div>
        </form>
    </div>

</div>
