<main class="" style="margin: 125px auto; width: 60%;">
    <form class="row g-3 align-items-center p-3 my-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" action="<?php echo base_url('product/create') ?>" method="POST" enctype="multipart/form-data">

        <!-- 2 column grid layout with text inputs for the first and last names -->
        <div class="row mb-4 col-sm-12">
        
            <div class="col-sm-6">
                <div class="" data-mdb-input-init>
                    <label class="form-label" for="form12">Tên sản phẩm</label>
                    <input type="text" name="name" id="form12" class="form-control" />
                </div>
            </div>
            <div class="col-sm-6">
                <div data-mdb-input-init class="">
                    <label class="form-label" for="form6Example2">Giá</label>
                    <input type="number" id="form6Example2" name="gia" class="form-control" />
                </div>
            </div>
        </div>
        <div class="col-sm-12">
                <div class="" data-mdb-input-init>
                    <label class="form-label" for="form12">Ảnh</label>
                    <input type="file" name="image" id="form12" class="form-control" />
                </div>
            </div>

        <!-- Message input -->
        <div data-mdb-input-init class=" mb-4">
            <label class="form-label" for="form6Example7">Mô tả</label>
            <textarea class="form-control" id="form6Example7" rows="8" name="mota"></textarea>
        </div>
        <select class="form-select" aria-label="Default select example" name="id_loai">
            <option selected>Chọn thể loại</option>
            <?php
            foreach ($loai as $key => $pro) {

            ?>
                <option value="<?php echo $pro->id?>"><?php echo $pro->ten_loai?></option>
            <?php
            } ?>
        </select>



        <!-- Submit button -->
        <button style="background-color:#fddee6; color:black" data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Create</button>
    </form>
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>