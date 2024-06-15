

<main class="" style="margin: 140px; width:80%">
    <form class="row g-3 align-items-center p-3 my-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" action="<?php echo base_url('loai/update/'.$loai->id) ?>" method="POST" enctype="multipart/form-data">
        
        <!-- 2 column grid layout with text inputs for the first and last names -->
        <div class="row mb-4">
            <div class="col">
                <div class="" data-mdb-input-init>
                    <label class="form-label" for="form12">Tên sản phẩm</label>
                    <input type="text" name="name" id="form12" class="form-control" value="<?php echo $loai->ten_loai?>"/>
                </div>
            </div>
            
        </div>

        

        

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Update</button>
    </form>
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>