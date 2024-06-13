<link rel="stylesheet" href="<?php echo base_url('/') ?>/public/css/cliend/collection.css">

<div class="collection">


    <section class="breadcrumb__area include-bg pt-100 pb-50">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcrumb__content p-relative z-index-1 false">
                        <h3 class="breadcrumb__title">Shop Grid</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="tp-shop-area pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    <div class="tp-shop-sidebar mr-10">
                        <!-- <div class="tp-shop-widget mb-35">
                            <h3 class="tp-shop-widget-title no-border">Price Filter</h3>
                            <div class="tp-shop-widget-content">
                                <div class="tp-shop-widget-checkbox">
                                    <ul class="filter-items filter-checkbox">
                                        <li class="filter-item checkbox"><input id="on-1" type="checkbox" name="on-1"><label for="on-1" class="">Dưới 100.000₫</label></li>
                                        <li class="filter-item checkbox"><input id="on-13" type="checkbox" name="on-13"><label for="on-13" class="">100.000₫ - 300.000₫</label></li>
                                        <li class="filter-item checkbox"><input id="on-35" type="checkbox" name="on-35"><label for="on-35" class="">300.000₫ - 500.000₫</label></li>
                                        <li class="filter-item checkbox"><input id="on-51" type="checkbox" name="on-51"><label for="on-51" class="">500.000₫ - 1.000.000₫</label></li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <!-- <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Product Status</h3>
                            <div class="tp-shop-widget-content">
                                <div class="tp-shop-widget-checkbox">
                                    <ul class="filter-items filter-checkbox">
                                        <li class="filter-item checkbox"><input class="status" id="on-sale" type="checkbox" name="on-sale"><label for="on-sale" class="">On sale</label></li>
                                        <li class="filter-item checkbox"><input class="status" id="on-stock" type="checkbox" name="on-stock"><label for="on-stock" class="">In Stock</label></li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Categories</h3>
                            <div class="tp-shop-widget-content">
                                <div class="tp-shop-widget-categories">
                                    <ul>
                                        <?php foreach ($getCate as $cate) {
                                            $idloai = $cate->id;
                                            $tenloai = $cate->ten_loai;
                                            $mota = $cate->mota;
                                            if ($mota == $this->uri->segment(3)) {
                                                // echo $tenloai;
                                        ?>
                                                <li><a class="pointer active" href="<?php echo base_url('/').'category/'.$idloai.'/'.$mota.'/'?>"><?php echo $tenloai ?> <span>5</span></a></li>


                                            <?php
                                            } else {
                                            ?>
                                                <li><a class="pointer" href="<?php echo base_url('/').'category/'.$idloai.'/'.$mota?>"><?php echo $tenloai ?> <span>5</span></a></li>

                                        <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Reset Filter</h3><button class="tp-btn"> <a href="<?php echo base_url('/collection')?>"> Reset Filter </a> </button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="tp-shop-main-wrapper">
                        <div class="tp-shop-top mb-45">
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="tp-shop-top-left d-flex align-items-center">
                                        <div class="tp-shop-top-tab tp-tab">
                                            
                                        </div>

                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="tp-shop-top-select text-md-end d-flex flex-row-reverse">

                                        <div class="accordion accordion-flush" id="accordionFlushExample">
                                            <div class="accordion-item filter">
                                                <h2 class="accordion-header" id="headingOne">
                                                    <button data-mdb-collapse-init class="accordion-button nice-select undefined collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                        Default Sorting
                                                        <i class="fas fa-angle-down rotate-icon"></i>
                                                    </button>
                                                </h2>
                                                <div id="collapseOne" class=" accordion-collapse collapse" aria-labelledby="headingOne" data-mdb-parent="#accordionFlushExample">
                                                    <ul class="list text-md-end " role="menubar">
                                                        <li class="option selected focus" role="menuitem">Default Sorting</li>
                                                        <li class="option" role="menuitem">Low to Hight</li>
                                                        <li class="option" role="menuitem">High to Low</li>
                                                        <li class="option" role="menuitem">New Added</li>
                                                        <li class="option" role="menuitem">On Sale</li>
                                                    </ul>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="tp-shop-items-wrapper tp-shop-item-primary">
                            <div>
                                <?php
                                $data['data'] = $getallsp;
                                $data['layout'] = 3;
                                $this->load->view('component/listProduct', $data);
                                ?>
                            </div>
                        </div>
                        <div class="tp-shop-pagination my-5">
                            <?php echo $links; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <script>
        const currentSegment = "<?php echo $this->uri->segment(4) ?>";
        const pagination_link = document.querySelectorAll('.pagination a');
        pagination_link.forEach((item) => {
            if (item.innerHTML.trim() === currentSegment) {
                item.parentElement.classList.add('active');
            } else if (!currentSegment && item.innerHTML.trim() === '1') {
                item.parentElement.classList.add('active');
                console.log(currentSegment)
            }
        })

        const sort = document.querySelectorAll('.list .option')
        for (let i = 0; i < sort.length; i++) {
            sort[i].addEventListener('click', function() {
                console.log('hahaha');
                console.log(sort[i].innerHTML);
                const haha = sort[i].innerHTML
                switch (haha) {
                    case 'Low to Hight':
                        window.location.replace('?gia=asc')
                        break;
                    case 'High to Low':
                        window.location.replace('?gia=desc')

                        break;
                    case 'High to Low':

                        break;

                    default:
                        break;
                }
                // getSort(i);
            });
        };
    </script>
</div>