<main class="" style="margin: 68px;">
    <?php
    $message = $this->session->flashdata('message');
    if ($message) {
        echo $message;
    }
    ?>

    <button type="button" class="btn btn-primary" id="liveToastBtn">Show live toast</button>

    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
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
    <table class="table align-middle mb-0 bg-white">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>ID_KH</th>
                <th>TỔNG TIỀN</th>
                <th>NGÀY ĐẶT HÀNG</th>
                <th>ĐỊA CHỈ</th>
                <th>SĐT</th>
                <th>TÌNH TRẠNG</th>
                <th>ID_SP</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($donhang as $key => $pro) {
                ?>
                <tr>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $key ?></p>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://mdbootstrap.com/img/new/avatars/8.jpg" alt=""
                                style="width: 45px; height: 45px" class="rounded-circle" />
                            <div class="ms-3">
                                <p class="fw-bold mb-1"><?php echo $pro->id_kh ?></p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->Tongtien ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->Ngaydathang ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->diachi?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->SDT ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->tinhtrang ?></p>
                    </td>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->id_sp?></p>
                    </td>
                    <td>
                        <span class="badge badge-success rounded-pill d-inline">Active</span>
                    </td>
                    <!-- <td>Senior</td> -->
                    <td>
                        <button type="button" class="btn btn-link btn-sm btn-rounded">
                            <a href="<?php echo base_url('product/edit/' . $pro->id) ?>">Edit</a>
                        </button>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop">
                            Edit
                        </button>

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
</main>