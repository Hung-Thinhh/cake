<main class="" style="margin: 100px;">
    <?php
    $message = $this->session->flashdata('message');
    if ($message) {
        echo $message;
    }
    ?>


    <div class="position-fixed bottom-0 end-0 p-3 my-5" style="z-index: 11">
        <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <img src="..." class="rounded me-2" alt="...">
                <strong class="me-auto">Bootstrap</strong>
                <small>11 mins ago</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Hello, world! This is a toast message.
            </div>
        </div>
    </div>
    <button style="background-color:#fddee6; color:black" class="btn btn-primary mt-3"><a href="<?php echo base_url('product/create') ?>" class="nav-link">Create product</a></button>
    <table class="table align-middle mb-0 bg-white mt-5">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Lượt bán</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($product as $key => $pro) {
            ?>
                <tr>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->id ?></p>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo base_url('/') ?>/public/img/img/<?php echo $pro->anh ?>" alt="" style="width: 45px; height: 45px" class="rounded-circle" />
                            <div class="ms-3">
                                <p class="fw-bold mb-1"><?php echo $pro->ten_sp ?></p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo number_format($pro->gia) . ' VND'  ?></p>
                    </td>
                    <td>
                        <span style="    background: black;" class="badge badge-success rounded-pill d-inline"><?php echo $pro->trangthai == '0' ? 'Active' : 'Unactive' ?></span>
                    </td>
                    <td><?php echo $pro->luot_ban ?></td>
                    <td>
                        <button type="button" class="btn btn-link btn-sm btn-rounded">
                            <a href="<?php echo base_url('product/edit/' . $pro->id) ?>">Edit</a>
                        </button>
                        <!-- Button trigger modal -->
                        <?php if ($pro->trangthai == '0') { ?>
                            <button style="background-color:#fddee6; color:black" type="button" class="btn btn-primary ban" id="<?php echo $pro->id ?>">
                                Ban
                            </button>
                        <?php
                        } else {
                        ?>
                            <button style="background-color:#fddee6; color:black" type="button" class="btn btn-primary unban" id="<?php echo $pro->id ?>">
                                Unban
                            </button>
                        <?php
                        } ?>
                        <!-- Modal -->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        ...
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary">Understood</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php
            }
            ?>
            <script>
                const ban_btn = document.querySelectorAll('.ban')
                ban_btn.forEach((del, index) => {
                    del.addEventListener('click', function(event) {
                        event.preventDefault(); // Ngăn chặn hành vi mặc định của form
                        fetch(`<?php echo base_url('product/ban/') ?>${del.id}`, {
                                method: 'GET',
                            })
                            .then(function(response) {
                                return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
                            })
                            .then(function(data) {
                                if (data.status === 'success') {

                                    alert(data.message);
                                    window.location.reload();
                                } else {
                                    console.log(data.message);
                                    console.log(data.id);
                                    alert(data.message);

                                }
                            })

                            .catch(function(error) {
                                console.log(error); // In thông báo lỗi

                                document.getElementById('result').innerHTML = 'Có lỗi xảy ra trong quá trình gửi yêu cầu.';
                            });
                    });
                })
                const unban_btn = document.querySelectorAll('.unban')
                unban_btn.forEach((del, index) => {
                    del.addEventListener('click', function(event) {
                        event.preventDefault(); // Ngăn chặn hành vi mặc định của form
                        fetch(`<?php echo base_url('product/unban/') ?>${del.id}`, {
                                method: 'GET',
                            })
                            .then(function(response) {
                                return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
                            })

                            .then(function(data) {
                                if (data.status === 'success') {

                                    alert(data.message);
                                    window.location.reload();
                                } else {

                                    alert(data.message);

                                }
                            })
                            .catch(function(error) {
                                console.log(error); // In thông báo lỗi

                                document.getElementById('result').innerHTML = 'Có lỗi xảy ra trong quá trình gửi yêu cầu.';
                            });
                    });
                })
            </script>
        </tbody>
    </table>
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>