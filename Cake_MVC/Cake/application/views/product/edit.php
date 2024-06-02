<main class="" style="margin: 68px auto; width: 50%;">
    <form class="row g-3 align-items-center p-3 my-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" action="<?php echo base_url('product/update/' . $product->id) ?>" method="POST" enctype="multipart/form-data">

        <!-- 2 column grid layout with text inputs for the first and last names -->
        <div class="row mb-4 col-sm-12">
            <div class="col-sm-6">
                <div class="" data-mdb-input-init>
                    <label class="form-label" for="form12">Tên sản phẩm</label>
                    <input type="text" name="name" id="form12" class="form-control" value="<?php echo $product->ten_sp ?>" />
                </div>
            </div>
            <div class="col-sm-6">
                <div data-mdb-input-init class="">
                    <label class="form-label" for="form6Example2">giá</label>
                    <input type="number" id="form6Example2" name="gia" class="form-control" value="<?php echo $product->gia ?>" />
                </div>
            </div>
        </div>

        <!-- Message input -->
        <div data-mdb-input-init class=" mb-4">
            <label class="form-label" for="form6Example7">Mô tả</label>
            <textarea class="form-control" id="form6Example7" rows="8" name="mota"><?php echo $product->mota ?></textarea>
        </div>
        <select class="form-select" aria-label="Default select example" name="id_loai">
            <option selected>Chọn thể loại</option>
            <?php
            foreach ($loai as $key => $pro) {
                if ($pro->id == $product->id_loai){
            ?>
                <option selected value="<?php echo $pro->id ?>"><?php echo $pro->ten_loai?></option>
            <?php
            }else ?>
                <option value="<?php echo $pro->id ?>"><?php echo $pro->ten_loai?></option>
            <?php } ?>

        </select>



        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Update</button>
    </form>
</main>