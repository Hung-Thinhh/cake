<main class="" style="margin: 100px;">
    <?php
    $message = $this->session->flashdata('message');
    if ($message) {
        echo $message;
    }
    ?>

    
    <button style="background-color:#fddee6; color:black" class="btn btn-primary mt-3">
    <a href="<?php echo base_url('loai/create') ?>"  class="nav-link">Create Loai</a>
</button>

    <table class="table align-middle mb-0 bg-white">
        <thead class="bg-light">
            <tr>
                <th>ID</th>
                <th>TÊN LOẠI</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($loai as $key => $pro) {
            ?>
                <tr>
                    <td>
                        <p class="fw-normal mb-1"><?php echo $pro->id ?></p>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="ms-3">
                                <p class="fw-bold mb-1"><?php echo $pro->ten_loai ?></p>
                            </div>
                        </div>
                    </td>
                    <!-- <td>
                        <p class="fw-normal mb-1"><?php echo $pro->email ?></p>
                    </td> -->
                    <!-- <td>
                        <span class="badge badge-success rounded-pill d-inline">Active</span>
                    </td> -->
                    <!-- <td>Senior</td> -->
                    <td>
                        <button style="background-color:#fddee6; color:black" type="button" class="btn btn-primary">
                            <a class="nav-link" href="<?php echo base_url('loai/edit/' . $pro->id) ?>">Edit</a>
                        </button>
                        <!-- Button trigger modal -->
                       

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
        </tbody>
    </table>
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>