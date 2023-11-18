function fadeIn(element) {
  element.style.display = "block";
  element.style.animationName = "fadeIn";
}
function fadeOut(element) {
  element.style.animationName = "fadeOut";
  setTimeout(() => {
    element.style.display = "none";
  }, 300);
}

// header scroll
document.addEventListener("DOMContentLoaded", function () {
  const signup_btn = document.querySelector(".dangky");
  const login_btn = document.querySelector(".dangnhap");
  const login_form = document.querySelector(".login");
  const signup_form = document.querySelector(".signup");
  const cart_container = document.querySelector(".cart_container");
  const show_cart_btn = document.querySelector(".show_cart");
  const header_element = document.querySelector(".banhkem");
  const slider = document.getElementById("sider_container");
    if (signup_btn) {
        signup_btn.addEventListener("click", (event) => {
            event.preventDefault();
            fadeIn(signup_form);
            fadeOut(login_form);
          });
    }
    if (login_btn) {
        login_btn.addEventListener("click", (event) => {
            event.preventDefault();
            fadeIn(login_form);
            fadeOut(signup_form);
        });
    }
  document.addEventListener("click", (event) => {
    const target = event.target;
    if (
      target !== login_form &&
      !login_form.contains(target) &&
      target !== login_btn &&
      target !== signup_form &&
      !signup_form.contains(target) &&
      target !== signup_btn
    ) {
      fadeOut(login_form);
      fadeOut(signup_form);
    }
  });
  window.addEventListener("scroll", () => {
    const scrollY = window.scrollY;
    const scrollDelta = scrollY - window.scrollYOld;
    if (scrollDelta > 0) {
      header_element.style.top = "-215px";
    } else if (scrollY <= 215) {
      header_element.style.top = "0";
    } else {
      header_element.style.top = "0";
    }
    window.scrollYOld = scrollY;
  });


});
