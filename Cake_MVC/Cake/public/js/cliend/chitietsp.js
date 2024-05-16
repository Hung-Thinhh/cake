document.addEventListener("DOMContentLoaded", function () {
    const count_input = document.querySelector(".count_input");
    const _plus = document.querySelector("._plus");
    const plus = document.querySelector(".plus");
    const price_sanpham = document.querySelector(".price_sanpham");
    console.log(price_sanpham);
    const add_cart_title = document.querySelector(".add_cart_title");
    const n = convertCurrencyToNumber(price_sanpham.innerText);
    console.log(n);
  
    function convertCurrencyToNumber(currencyString) {
      let cleanedString = parseFloat(currencyString.replace(/,/g, '').replace(' VND', ''));
  
      return cleanedString;
    }
  
    plus.addEventListener("click", function () {
      const current = Number(count_input.value);
      count_input.value = current + 1;
      _plus.style.display = "block";
        total_gia = n * parseFloat(count_input.value);
        console.log(total_gia)
  
        price_sanpham.innerText = total_gia.toLocaleString() + ' VND'
    });
  
    _plus.addEventListener("click", function () {
      if (count_input.value >= 1) {
        _plus.style.display = "block";
        const current = Number(count_input.value);
        count_input.value = current - 1;
          total_gia = n * parseFloat(count_input.value);
          console.log(total_gia)
        price_sanpham.innerText = total_gia.toLocaleString() + ' VND'
      } else {
        _plus.style.display = "none";
      }
    });
  
    count_input.addEventListener("input", function () {
      // updateHref();
    });
  
    
  });
  