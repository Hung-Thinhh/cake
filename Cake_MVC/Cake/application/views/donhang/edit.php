

<main class="" style="margin: 68px;">
    <form action="<?php echo base_url('product/update/'.$product->id) ?>" method="POST" enctype="multipart/form-data">
        
        <!-- 2 column grid layout with text inputs for the first and last names -->
        <div class="row mb-4">
            <div class="col">
                <div class="form-outline" data-mdb-input-init>
                    <input type="text" name="name" id="form12" class="form-control" value="<?php echo $product->ten_sp?>"/>
                    <label class="form-label" for="form12">Tên sản phẩm</label>
                </div>
            </div>
            <div class="col">
                <div data-mdb-input-init class="form-outline">
                    <input type="number" id="form6Example2" name="gia" class="form-control" value="<?php echo $product->gia?>"/>
                    <label class="form-label" for="form6Example2">giá</label>
                </div>
            </div>
        </div>

        <!-- Message input -->
        <div data-mdb-input-init class="form-outline mb-4">
            <textarea class="form-control" id="form6Example7" rows="4" ><?php echo $product->mota?></textarea>
            <label class="form-label" for="form6Example7">Mô tả</label>
        </div>

        

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Update</button>
    </form>
</main>