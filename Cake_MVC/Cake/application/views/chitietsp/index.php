<?php
$productId = $product->id;
$productName = $product->ten_sp;
$productGia = $product->gia;
$producTen = $product->anh;
$mota = $product->mota;

?>
<link rel="stylesheet" href="<?php echo base_url('/') ?>/public/css/cliend/chitietsp.css">
<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
<div class="container">
  <div class="sanpham_info">

    <!-- html space -->


    <div class="sanpham_info_top">
      <div class="info_top_image">
        <!-- <div class="info_top_image_list">
          <img src="<?php echo base_url('/') ?>/public/img/img/<?php echo $producTen ?>" alt="" />
        </div> -->
        <div class="info_top_image_full">
          <img src="<?php echo base_url('/') ?>/public/img/img/<?php echo $producTen ?>" alt="" />

        </div>
      </div>
      <div class="info_top_right">
        <h2 class="name_sanpham"><?php echo $productName ?></h2>
        <div class="rating d-flex">
          <div class="stt">In stock</div>
          <div class="star">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-solid fa-star-half-stroke"></i>
          </div>
          <span>2 Đánh giá</span>
        </div>
        <p class="price_sanpham"><?php echo number_format($productGia) . ' VND' ?></p>
        <form id="myForm">
          <div class="soluong  mt-3">
            <p>Số Lượng</p>
            <div class="group-btn d-flex">
              <div class="count_sanpham">
                <button type="button" class="_plus"><i class="fa-solid fa-minus"></i></button>
                <input class="count_input" type="text" name="count" value="1" />
                <button type="button" class="plus"><i class="fa-solid fa-plus"></i></button>
              </div>
              <div class="add_cart">
                <?php
                if ($this->session->userdata('user')) { ?>
                  <input class='them' type="submit" class="add_cart_title" value="Thêm vào giỏ">
                <?php
                } else { ?>

                  <input class='themloii' type="button" class="add_cart_title" value="Thêm vào giỏ">
                  <script>
                    const themloi = document.querySelector('.themloii');

                    themloi.addEventListener('click', () => {
                      alert('Hãy đăng nhập để tiếp tục mua sắm !!!');
                    })
                  </script>
                <?php
                } ?>
              </div>
            </div>
          </div>
          <div class="mua">
            Mua Ngay
          </div>

          <input type="hidden" id="id" name="id" value="<?php echo $productId ?>">

        </form>
        <div class="tp-product-details-social mt-4">
          <span>Share: </span>
          <a href="#">
            <i class="fa-brands fa-facebook-f"></i>
          </a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#"><i class="fa-brands fa-vimeo-v"></i></a>
        </div>
        <div class="tp-product-details-msg mb-15">
          <ul>
            <li>15 hours easy returns</li>
            <li>Order yours before 2.30pm for same day dispatch</li>
          </ul>
        </div>


      </div>
    </div>

    <div class="nav_product my-5">
      <ul class="nav nav-tabs nav-justified mb-3" id="ex1" role="tablist">
        <li class="nav-item" role="presentation">
          <a data-mdb-tab-init class="nav-link active" id="ex3-tab-1" href="#ex3-tabs-1" role="tab" aria-controls="ex3-tabs-1" aria-selected="true">Mô Tả</a>
        </li>
        <li class="nav-item" role="presentation">
          <a data-mdb-tab-init class="nav-link" id="ex3-tab-2" href="#ex3-tabs-2" role="tab" aria-controls="ex3-tabs-2" aria-selected="false">Thông Tin </a>
        </li>
        <li class="nav-item" role="presentation">
          <a data-mdb-tab-init class="nav-link" id="ex3-tab-3" href="#ex3-tabs-3" role="tab" aria-controls="ex3-tabs-3" aria-selected="false">Đánh giá</a>
        </li>
      </ul>

      <div class="tab-content" id="ex2-content">
        <div class="tab-pane fade show active my-5" id="ex3-tabs-1" role="tabpanel" aria-labelledby="ex3-tab-1">
          <p> Mô tả</p>
          <?php echo $mota ?>
        </div>
        <div class="tab-pane fade my-5" id="ex3-tabs-2" role="tabpanel" aria-labelledby="ex3-tab-2">
          <table class="table table-bordered">

            <tbody>
              <tr>
                <th scope="row">Weight</th>
                <td>Mark</td>
              </tr>
              <tr>
                <th scope="row">Dimensions</th>
                <td>Jacob</td>
              </tr>

            </tbody>
          </table>
        </div>
        <div class="tab-pane fade my-5" id="ex3-tabs-3" role="tabpanel" aria-labelledby="ex3-tab-3">
          <div class="tp-product-details-bottom ">
            <div class="container">
              <div class="row">
                <div class="col-xl-12">
                  <div class="tp-product-details-tab-nav tp-tab">
                    <div class="tab-content" id="navPresentationTabContent">
                      <div class="tab-pane fade" id="nav-description" role="tabpanel" aria-labelledby="nav-description-tab" tabindex="0">
                        <div class="tp-product-details-desc-wrapper pt-80">
                          <div class="row justify-content-center">
                            <div class="col-xl-10">
                              <div class="tp-product-details-desc-item pb-105">
                                <div class="row">
                                  <div class="col-lg-12">
                                    <div class="tp-product-details-desc-content pt-25"><span>Seafood</span>
                                      <h3 class="tp-product-details-desc-title">Frozen Spinach</h3>
                                      <p>In a botanical sense, a fruit is the fleshy or dry ripened ovary of a flowering plant, enclosing the seed or seeds. Apricots, bananas, and grapes, as well as bean pods, corn grains, tomatoes, cucumbers, and (in their shells) acorns and almonds, are all technically fruits.</p>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="nav-addInfo" role="tabpanel" aria-labelledby="nav-addInfo-tab" tabindex="0">
                        <div class="tp-product-details-additional-info">
                          <div class="row justify-content-center">
                            <div class="col-xl-10">
                              <table>
                                <tbody>
                                  <tr>
                                    <td>Weight</td>
                                    <td>2.5 kg</td>
                                  </tr>
                                  <tr>
                                    <td>Dimensions</td>
                                    <td>50 × 20 × 30 cm</td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade active show" id="nav-review" role="tabpanel" aria-labelledby="nav-review-tab" tabindex="0">
                        <div class="tp-product-details-review-wrapper pt-5">
                          <div class="row">
                            <div class="col-lg-6">
                              <div class="tp-product-details-review-statics">
                                <div class="tp-product-details-review-number d-inline-block mb-5">
                                  <h3 class="tp-product-details-review-number-title">Customer reviews</h3>
                                  <div class="tp-product-details-review-summery d-flex align-items-center">
                                    <div class="tp-product-details-review-summery-value"><span>4.5</span></div>
                                    <div class="tp-product-details-review-summery-rating d-flex align-items-center"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span>
                                      <p>(1 Reviews)</p>
                                    </div>
                                  </div>
                                  <div class="tp-product-details-review-rating-list">
                                    <div class="tp-product-details-review-rating-item d-flex align-items-center"><span>5 Star</span>
                                      <div class="tp-product-details-review-rating-bar"><span class="tp-product-details-review-rating-bar-inner" data-width="82%" style="width: 82%;"></span></div>
                                      <div class="tp-product-details-review-rating-percent"><span>82%</span></div>
                                    </div>
                                    <div class="tp-product-details-review-rating-item d-flex align-items-center"><span>4 Star</span>
                                      <div class="tp-product-details-review-rating-bar"><span class="tp-product-details-review-rating-bar-inner" data-width="30%" style="width: 30%;"></span></div>
                                      <div class="tp-product-details-review-rating-percent"><span>30%</span></div>
                                    </div>
                                    <div class="tp-product-details-review-rating-item d-flex align-items-center"><span>3 Star</span>
                                      <div class="tp-product-details-review-rating-bar"><span class="tp-product-details-review-rating-bar-inner" data-width="15%" style="width: 15%;"></span></div>
                                      <div class="tp-product-details-review-rating-percent"><span>15%</span></div>
                                    </div>
                                    <div class="tp-product-details-review-rating-item d-flex align-items-center"><span>2 Star</span>
                                      <div class="tp-product-details-review-rating-bar"><span class="tp-product-details-review-rating-bar-inner" data-width="6%" style="width: 6%;"></span></div>
                                      <div class="tp-product-details-review-rating-percent"><span>6%</span></div>
                                    </div>
                                    <div class="tp-product-details-review-rating-item d-flex align-items-center"><span>1 Star</span>
                                      <div class="tp-product-details-review-rating-bar"><span class="tp-product-details-review-rating-bar-inner" data-width="10%" style="width: 10%;"></span></div>
                                      <div class="tp-product-details-review-rating-percent"><span>10%</span></div>
                                    </div>
                                  </div>
                                </div>
                                <div class="tp-product-details-review-list pr-110">
                                  <h3 class="tp-product-details-review-title">Rating &amp; Review</h3>
                                  <div>
                                    <div class="tp-product-details-review-avater d-flex align-items-start">
                                      <div class="tp-product-details-review-avater-thumb"><a href="#"><img src="https://shofi-grocery.vercel.app/images/users/user-3.jpg" alt="user"></a></div>
                                      <div class="tp-product-details-review-avater-content">
                                        <div class="tp-product-details-review-avater-rating d-flex align-items-center"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span></div>
                                        <h3 class="tp-product-details-review-avater-title">John</h3><span class="tp-product-details-review-avater-meta">08 March, 2023</span>
                                        <div class="tp-product-details-review-avater-comment">
                                          <p>Good</p>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <div class="tp-product-details-review-form">
                                <h3 class="tp-product-details-review-form-title">Review this product</h3>
                                <p>Your email address will not be published. Required fields are marked *</p>
                                <form>
                                  <div class="tp-product-details-review-form-rating d-flex align-items-center">
                                    <p>Your Rating :</p>
                                    <div class="tp-product-details-review-form-rating-icon d-flex align-items-center"><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span><span><i class="fa-solid fa-star"></i></span></div>
                                  </div>
                                  <div class="tp-product-details-review-input-wrapper">
                                    <div class="tp-product-details-review-input-box">
                                      <div class="tp-product-details-review-input"><textarea name="message" id="message" placeholder="Write your message here..."></textarea></div>
                                      <div class="tp-product-details-review-input-title"><label for="message">Write Review</label></div>
                                      <div style="color: red;"></div>
                                    </div>
                                    <div class="tp-product-details-review-input-box">
                                      <div class="tp-product-details-review-input"><input name="name" id="name" type="text" placeholder="Shahnewaz Sakil"></div>
                                      <div class="tp-product-details-review-input-title"><label for="name">Your Name</label></div>
                                      <div style="color: red;"></div>
                                    </div>
                                    <div class="tp-product-details-review-input-box">
                                      <div class="tp-product-details-review-input"><input name="email" id="email" type="email" placeholder="shofi@mail.com"></div>
                                      <div class="tp-product-details-review-input-title"><label for="email">Your Email</label></div>
                                      <div style="color: red;"></div>
                                    </div>
                                  </div>
                                  <div class="tp-product-details-review-suggetions mb-20">
                                    <div class="tp-product-details-review-remeber"><input id="remeber" type="checkbox"><label for="remeber">Save my name, email, and website in this browser for the next time I comment. </label></div>
                                  </div>
                                  <div class="tp-product-details-review-btn-wrapper"><button type="submit" class="tp-product-details-review-btn">Submit</button></div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>




    <div class="more_product my-5 ">
      <div class="tp-section-title-wrapper-6 text-center mb-5 ">
        <h3 class="tp-section-title-6">Related Products</h3>
      </div>
      <?php
      $data['layout'] = 4;
      $data['data'] = $related;
      $this->load->view('component/listProduct', $data);
      ?>
    </div>

  </div>
</div>

<script src="<?php echo base_url('/') ?>/public/js/cliend/chitietsp.js"></script>

<script>
  document.querySelector('.mua').onclick = () => {
    console.log('aoaokaokaio');
    listProduct = []
    const id = <?php echo $productId ?>;
    const name = document.querySelector('.name_sanpham').innerHTML;
    const price = document.querySelector('.price_sanpham').innerHTML;
    const count = document.querySelector('.count_input').value;
    const product = {
      id,
      name,
      price,
      count
    }
    console.log(product)
    listProduct.push(product)
    console.log(listProduct)

    function formatCurrency(amount) {
      // Chuyển số thành chuỗi và thêm dấu phẩy ngăn cách hàng nghìn
      const formattedAmount = amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

      // Thêm chữ VND vào cuối chuỗi
      const formattedCurrency = formattedAmount + ' VND';

      return formattedCurrency;
    }

    // Chuyển số 50000 thành chuỗi theo định dạng '500,000 VND'
    const amount = Number(count)*<?php echo $productGia ?>;
    const formattedAmount = formatCurrency(amount);
    console.log(formattedAmount); // Output: "500,000 VND"
    html = {
      listProduct: listProduct,
      total: formattedAmount
    }
    console.log(html)
    localStorage.setItem('checkout', JSON.stringify(html));
    console.log("mới click")
    window.location.href = '<?php echo base_url('checkout') ?>';
  }
  document.addEventListener('DOMContentLoaded', function() {
    const myForm = document.getElementById('myForm');
    myForm.addEventListener('submit', function(event) {
      event.preventDefault(); // Ngăn chặn hành vi mặc định của form

      const formData = new FormData(myForm); // Lấy dữ liệu từ form

      fetch('<?php echo base_url('addCard/' . $this->uri->segment(2))  ?>', {
          method: 'POST',
          body: formData
        })
        .then(function(response) {
          return response.json(); // Chuyển đổi phản hồi thành đối tượng JSON
        })
        .then(function(data) {
          if (data.status === 'success') {
            console.log(data.message);
            console.log(data.id);
            alert(data.message);
          } else {
            console.log(data.message);
            console.log(data.id);
            alert(data.message);

          }
        });

    });

  });
</script>