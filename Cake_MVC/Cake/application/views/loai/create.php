<main class="" style="margin: 120px auto; width: 90%;">
    <form class="row g-3 align-items-center p-3 my-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" action="<?php echo base_url('loai/create') ?>" method="POST" enctype="multipart/form-data">

        <!-- 2 column grid layout with text inputs for the first and last names -->
        <div class="row mb-4 col-sm-12">
            
            <div class="col-sm-12">
                <div class="form-outline" data-mdb-input-init>
                    <input type="text" name="name" id="form12" class="form-control" />
                    <label class="form-label" for="form12">Tên loại</label>
                </div>
            </div>
          
        </div>

     
        



        <!-- Submit button -->
        <button style="background-color:#fddee6; color:black" data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Create</button>
    </form>
</main>
<script src="<?php echo base_url('/') ?>/MDB/js/mdb.umd.min.js"></script>