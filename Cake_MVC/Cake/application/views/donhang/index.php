<main class="" style="margin: 115px;">
    <?php
    $message = $this->session->flashdata('message');
    if ($message) {
        echo $message;
    }
    ?>

    
    <table class="table align-middle mb-0 bg-white">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>ID_KH</th>
                <th>TỔNG TIỀN</th>
                <th>NGÀY ĐẶT HÀNG</th>
                <!-- <th>ĐỊA CHỈ</th> -->
                <th>SĐT</th>
                <th>TÌNH TRẠNG</th>
                <!-- <th>ID_SP</th> -->
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($donhang as $key => $pro) {
                ?>
                <tr>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->id ?></p>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            
                            <div class="ms-3">
                                <p class="fw-bold mb-1"><?php echo $pro->id_kh ?></p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo number_format($pro->Tongtien) . ' VND' ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->Ngaydathang ?></p>
                    </td>
                    <!-- <td>
                        <p class="fw-normal mb-1"><?php echo $pro->diachi?></p>
                    </td> -->
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->SDT ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->tinhtrang ?></p>
                    </td>
                    <!-- <td>
                        <p class="fw-normal mb-1"><?php echo $pro->id_sp?></p>
                    </td> -->
                    <!-- <td>
                        <span class="badge badge-success rounded-pill d-inline">Active</span>
                    </td> -->
                    <!-- <td>Senior</td> -->
                    <td>
                        <?php if($pro->tinhtrang == 'Chờ duyệt'||$pro->tinhtrang == 'chờ duyệt'){?>
                        <button type="button" class="btn btn-link btn-sm btn-rounded">
                            <a href="<?php echo base_url('donhang/edit/' . $pro->id) ?>">Xem</a>
                        </button>
                        <!-- Button trigger modal -->
                        <button style="background-color:#fddee6; color:black" type="button" class="btn btn-primary duyet" id="<?php echo $pro->id?>">
                           Duyệt
                        </button>
                        <button style="background-color:#fddee6; color:black" type="button" class="btn btn-primary kduyet" id="<?php echo $pro->id?>">
                           Từ chối
                        </button>
                        <?php }else{?>
                            <button type="button" class="btn btn-link btn-sm btn-rounded">
                            <a href="<?php echo base_url('donhang/edit/' . $pro->id) ?>">Xem</a>
                        </button>
                        <?php }?>

                        <!-- Modal -->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        ...
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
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
        </tbody>
    </table>
    <script>
                const duyet = document.querySelectorAll('.duyet')
                duyet.forEach((del, index) => {
                    del.addEventListener('click', function(event) {
                        event.preventDefault(); // Ngăn chặn hành vi mặc định của form
                        fetch(`<?php echo base_url('donhang/duyet/') ?>${del.id}`, {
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
                const kduyet = document.querySelectorAll('.kduyet')
                kduyet.forEach((del, index) => {
                    del.addEventListener('click', function(event) {
                        event.preventDefault(); // Ngăn chặn hành vi mặc định của form
                        fetch(`<?php echo base_url('donhang/kduyet/') ?>${del.id}`, {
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
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>