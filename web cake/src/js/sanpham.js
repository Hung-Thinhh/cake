const count_input = document.querySelector('.count_input');
const _plus = document.querySelector('._plus');
const plus = document.querySelector('.plus');
const price_sanpham = document.querySelector('.price_sanpham');
const add_cart_title = document.querySelector('.add_cart_title');
const n = convertCurrencyToNumber(price_sanpham.innerText);

function convertCurrencyToNumber(currencyString) {
    let cleanedString = currencyString.replace(/[.đ]/g, '');
    let numberValue = parseFloat(cleanedString);
    return numberValue;
}

plus.addEventListener('click', function () {
    const current = Number(count_input.value);
    count_input.value = current + 1;
    _plus.style.display = 'block';

    updateHref();
});

_plus.addEventListener('click', function () {
    if (count_input.value >= 1) {
        _plus.style.display = 'block';
        const current = Number(count_input.value);
        count_input.value = current - 1;
    } else {
        _plus.style.display = 'none';
    }

    updateHref();
});

count_input.addEventListener('input', function () {
    updateHref();
});

function updateHref() {
    const currentValue = count_input.value;
    const hrefArray = add_cart_title.getAttribute('href').split('=');
    hrefArray[hrefArray.length - 1] = currentValue;
    const newHref = hrefArray.join('=');
    add_cart_title.setAttribute('href', newHref);
    price_sanpham.innerText = n * parseFloat(currentValue) + 'VNĐ';
}
