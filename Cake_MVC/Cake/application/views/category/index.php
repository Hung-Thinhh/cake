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
                        <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Product Status</h3>
                            <div class="tp-shop-widget-content">
                                <div class="tp-shop-widget-checkbox">
                                    <ul class="filter-items filter-checkbox">
                                        <li class="filter-item checkbox"><input class="status" id="on-sale" type="checkbox" name="on-sale"><label for="on-sale" class="">On sale</label></li>
                                        <li class="filter-item checkbox"><input class="status" id="on-stock" type="checkbox" name="on-stock"><label for="on-stock" class="">In Stock</label></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Categories</h3>
                            <div class="tp-shop-widget-content">
                                <div class="tp-shop-widget-categories">
                                    <ul>
                                        <li><a class="pointer active">Frozen Foods <span>5</span></a></li>
                                        <li><a class="pointer">Meat and Fish <span>2</span></a></li>
                                        <li><a class="pointer">Milk &amp; Dairy <span>2</span></a></li>
                                        <li><a class="pointer">Beverages <span>3</span></a></li>
                                        <li><a class="pointer">Vegetables <span>2</span></a></li>
                                        <li><a class="pointer">Fruits <span>3</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="tp-shop-widget mb-50">
                            <h3 class="tp-shop-widget-title">Reset Filter</h3><button class="tp-btn"> Reset Filter </button>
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
                                            <ul class="nav nav-tabs" id="productTab" role="tablist">
                                                <li class="nav-item" role="presentation"><button class="nav-link active"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M16.3327 6.01341V2.98675C16.3327 2.04675 15.906 1.66675 14.846 1.66675H12.1527C11.0927 1.66675 10.666 2.04675 10.666 2.98675V6.00675C10.666 6.95341 11.0927 7.32675 12.1527 7.32675H14.846C15.906 7.33341 16.3327 6.95341 16.3327 6.01341Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M16.3327 15.18V12.4867C16.3327 11.4267 15.906 11 14.846 11H12.1527C11.0927 11 10.666 11.4267 10.666 12.4867V15.18C10.666 16.24 11.0927 16.6667 12.1527 16.6667H14.846C15.906 16.6667 16.3327 16.24 16.3327 15.18Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M7.33268 6.01341V2.98675C7.33268 2.04675 6.90602 1.66675 5.84602 1.66675H3.15268C2.09268 1.66675 1.66602 2.04675 1.66602 2.98675V6.00675C1.66602 6.95341 2.09268 7.32675 3.15268 7.32675H5.84602C6.90602 7.33341 7.33268 6.95341 7.33268 6.01341Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M7.33268 15.18V12.4867C7.33268 11.4267 6.90602 11 5.84602 11H3.15268C2.09268 11 1.66602 11.4267 1.66602 12.4867V15.18C1.66602 16.24 2.09268 16.6667 3.15268 16.6667H5.84602C6.90602 16.6667 7.33268 16.24 7.33268 15.18Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg></button></li>
                                                <li class="nav-item" role="presentation"><button class="nav-link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M15 7.11108H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15 1H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15 13.2222H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg></button></li>
                                            </ul>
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
        sort[2].onClick = function() {
            console.log('hahahah');
        };
        const getSort = (type) => {
            fetch(`<?php echo base_url('collection/sort') ?>?sort=${type}`, {
                    method: 'GET',
                })
                .then(function(response) {
                    return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
                })
                .then(function(data) {
                    if (data.status === 'success') {

                        alert(data.message);
                        document.querySelector('.tp-shop-item-primary').innerHTML =
                            data.data
                        document.querySelector('.tp-shop-pagination').innerHTML =
                            data.links

                    } else {
                        console.log(data.message);
                        console.log(data.id);
                        alert(data.message);

                    }
                });
        }
    </script>
</div>