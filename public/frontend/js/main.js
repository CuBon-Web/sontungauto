(function ($) {
  "use strict";

  // mobile dropdown

  jQuery(".dropdown-icon").on("click", function () {
    // alert()
    // $(this).next('.mob-submenu').slideToggle();
    jQuery(this).toggleClass("active").next("ul, .mega-menu, .mega-menu2").slideToggle();
    jQuery(this).parent().siblings().children("ul, .mega-menu, .mega-menu2").slideUp();
    jQuery(this).parent().siblings().children(".active").removeClass("active");
  });
  // sticky header

  window.addEventListener('scroll', function () {
    const header = document.querySelector('header.header-area');
    if (header) {
      header.classList.toggle("sticky", window.scrollY > 0);
    }
  });
  // popup on load
  $(document).ready(function () {
    setTimeout(function () {
      $("#myModal").modal("show");
    }, 500);
  });

  // wow scroll animation
  if (typeof WOW === "function") {
    new WOW({
      boxClass: "wow",
      animateClass: "animated",
      offset: 80,
      mobile: true,
      live: true,
    }).init();
  }


  // img hover zoom in
  $(".product-img--main")
    // tile mouse actions
    .on("mouseover", function () {
      $(this)
        .children(".product-img--main__image")
        .css({ transform: "scale(" + $(this).attr("data-scale") + ")" });
    })
    .on("mouseout", function () {
      $(this)
        .children(".product-img--main__image")
        .css({ transform: "scale(1)" });
    })
    .on("mousemove", function (e) {
      $(this)
        .children(".product-img--main__image")
        .css({
          "transform-origin":
            ((e.pageX - $(this).offset().left) / $(this).width()) * 100 +
            "% " +
            ((e.pageY - $(this).offset().top) / $(this).height()) * 100 +
            "%",
        });
    })
    .each(function () {
      $(this)
        // add a image container
        .append('<div class="product-img--main__image"></div>')
        // set up a background image for each tile based on data-image attribute
        .children(".product-img--main__image")
        .css({ "background-image": "url(" + $(this).attr("data-image") + ")" });
    });

  //list grid view
  $(".grid-view li").on("click", function () {
    // Get the class of the clicked li element
    var clickedClass = $(this).attr("class");
    // Extract the class name without "item-" prefix
    var className = clickedClass.replace("item-", "");
    // Add a new class to the target div and remove old classes
    var targetDiv = $(".all-products");
    targetDiv.removeClass().addClass("all-products list-grid-product-wrap " + className + "-wrapper");
    // Remove the 'selected' class from siblings and add it to the clicked element
    $(this).siblings().removeClass("active");
    $(this).addClass("active");
  });
 
  // sidebar
  $(".filter").on("click", function (e) {
    e.stopPropagation();
    $(".filter-sidebar, .filter-top").toggleClass("slide");
  });

  // password-hide and show
  const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');
  if(togglePassword){
  togglePassword.addEventListener('click', function (e) {
  // toggle the type attribute
  const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
  password.setAttribute('type', type);
  // toggle the eye / eye slash icon
  this.classList.toggle('bi-eye');
  });
  }
  // confirm-password
  const togglePassword2= document.getElementById('togglePassword2');
  const password2 = document.querySelector('#password2');
  if (togglePassword2){
  togglePassword2.addEventListener('click', function (e) {
  // toggle the type attribute
  const type = password2.getAttribute('type') === 'password' ? 'text' : 'password';
  password2.setAttribute('type', type);
  // toggle the eye / eye slash icon
  this.classList.toggle('bi-eye');
  });
  }
  // confirm-password
  const togglePassword3= document.getElementById('togglePassword3');
  const password3 = document.querySelector('#password3');
  if (togglePassword3){
  togglePassword3.addEventListener('click', function (e) {
  // toggle the type attribute
  const type = password3.getAttribute('type') === 'password' ? 'text' : 'password';
  password3.setAttribute('type', type);
  // toggle the eye / eye slash icon
  this.classList.toggle('bi-eye');
  });
  }
  // confirm-password
  const togglePassword4= document.getElementById('togglePassword4');
  const password4 = document.querySelector('#password4');
  if (togglePassword4){
  togglePassword4.addEventListener('click', function (e) {
  // toggle the type attribute
  const type = password4.getAttribute('type') === 'password' ? 'text' : 'password';
  password4.setAttribute('type', type);
  // toggle the eye / eye slash icon
  this.classList.toggle('bi-eye');
  });
  }
  // confirm-password
  const togglePassword5= document.getElementById('togglePassword5');
  const password5 = document.querySelector('#password5');
  if (togglePassword5){
  togglePassword5.addEventListener('click', function (e) {
  // toggle the type attribute
  const type = password5.getAttribute('type') === 'password' ? 'text' : 'password';
  password5.setAttribute('type', type);
  // toggle the eye / eye slash icon
  this.classList.toggle('bi-eye');
  });
  }


  $(document).on("click", function (e) {
    if (!$(e.target).closest(".filter-sidebar, .filter-top, .filter").length) {
      $(".filter-sidebar, .filter-top").removeClass("slide");
    }
  });

  $(".price-selector").on("click", function (e) {
    e.stopPropagation();
    $(".range-wrap.style-2, .price-selector").toggleClass("slide");
  });

  $(document).on("click", function (e) {
    if (!$(e.target).closest(".range-wrap.style-2, .price-selector").length) {
      $(".range-wrap.style-2, .price-selector").removeClass("slide");
    }
  });
  /* ---------------------------------------------
     NiceSelect
--------------------------------------------- */
  
  $("select").not(".vf-select").niceSelect();
  // cart menu

  $(".header-cart-btn, .search-btn").on("click", function (e) {
         
        let parent  = $(this).parent();

        parent.find(".cart-menu, .search-input").toggleClass("active");

    e.stopPropagation();
    // $(".cart-menu, .search-input").toggleClass("active");



  });




  $(document).on("click", function (e) {
    if (!$(e.target).closest(".cart-menu, .header-cart-btn, .search-input, .search-btn" ).length) {
      $(".cart-menu, .search-input").removeClass("active");
    }
  });



  //category menu
  $(".category-button").on("click", function (e) {
    e.stopPropagation();
    $(".category-menu").toggleClass("active");
  });
  $(document).on("click", function (e) {
    if (!$(e.target).closest(".category-menu, .category-button").length) {
      $(".category-menu").removeClass("active");
    }
  });
  $(".serch-close").on("click", function (e) {
      $(".search-input").removeClass("active");
  });

  var swiper = new Swiper(".banner1-slider", {
    slidesPerView: "auto",
    speed: 1200,
    loop: true,
    autoplay: true,
    spaceBetween: 0,
    navigation: {
      nextEl: ".banner1-next-btn",
      prevEl: ".banner1-prev-btn",
    },
    pagination: {
      el: ".swiper-pagination1",
      clickable: true,
    },
  });

  var swiper = new Swiper(".banner2-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    speed: 2000,
    loop: true,
    autoplay: true,
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    pagination: {
      el: ".swiper-pagination2",
      clickable: true,
    },
  });

  var swiper = new Swiper(".product-banner-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    speed: 1500,
    autoplay: true,
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    navigation: {
      nextEl: ".pd-banner-next-btn",
      prevEl: ".pd-banner-prev-btn",
    },
  });
  var swiper = new Swiper(".newest-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: ".next-btn",
      prevEl: ".prev-btn",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  var swiper = new Swiper(".face-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    draggable: true,
    navigation: {
      nextEl: ".face-next",
      prevEl: ".face-prev",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  var swiper = new Swiper(".body-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    draggable: true,
    navigation: {
      nextEl: ".body-next",
      prevEl: ".body-prev",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  var swiper = new Swiper(".hair-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    draggable: true,
    navigation: {
      nextEl: ".hair-next",
      prevEl: ".hair-prev",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  var swiper = new Swiper(".makeup-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    draggable: true,
    navigation: {
      nextEl: ".makeup-next",
      prevEl: ".makeup-prev",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  var swiper = new Swiper(".category-top-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: ".ct-top-next-btn",
      prevEl: ".ct-top-prev-btn",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      350: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      500: {
        slidesPerView: 3,
      },
      768: {
        slidesPerView: 4,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 5,
      },
      1400: {
        slidesPerView: 6,
      },
    },
  });
  var swiper = new Swiper(".pt-thumb-bottom-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: ".ct-top-next-btn",
      prevEl: ".ct-top-prev-btn",
    },
  });
  var swiper = new Swiper(".product-full-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: ".pt-full-next-btn",
      prevEl: ".pt-full-prev-btn",
    },
    autoplay: {
      delay: 2500,
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      380: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 3,
      },
      768: {
        slidesPerView: 4,
        spaceBetween: 15,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  //home 2 Suggest slider
  var swiper = new Swiper(".sg-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    speed: 1000,
    loop: true,
    navigation: {
      nextEl: ".sg-next-btn",
      prevEl: ".sg-prev-btn",
    },
  });
  //home 2 Top Sell slider
  var swiper = new Swiper(".top-selling-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: ".top-sell-next-btn",
      prevEl: ".top-sell-prev-btn",
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      576: {
        slidesPerView: 2,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 4,
      },
      1400: {
        slidesPerView: 4,
      },
    },
  });
  //home 2 Testimonial slide
  var swiper = new Swiper(".testimonial-slider", {
    loop: true,
    spaceBetween: 30,
    speed: 2000,
    centeredSlides: true,
    navigation: {
      nextEl: ".testimonial-next-btn",
      prevEl: ".testimonial-prev-btn",
    },
    autoplay: {
      delay: 5000,
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
      },
      386: {
        slidesPerView: 1,
      },
      576: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 1.5,
      },
      992: {
        slidesPerView: 3,
      },
      1200: {
        slidesPerView: 3,
      },
      1400: {
        slidesPerView: 3,
      },
    },
  });

  function initReviewTextToggle() {
    $(".review-text-wrap").each(function () {
      var $wrap = $(this);
      var $content = $wrap.find(".review-text-content");
      var $btn = $wrap.find(".review-text-toggle");
      if (!$content.length || !$btn.length) return;

      $content.removeClass("is-expanded").addClass("line_3");
      $btn.removeClass("is-visible").attr("aria-expanded", "false").text("Xem thêm");

      if ($content[0].scrollHeight > $content[0].clientHeight + 1) {
        $btn.addClass("is-visible");
      }

      $btn.off("click.reviewToggle").on("click.reviewToggle", function () {
        var expanded = $content.hasClass("is-expanded");
        if (expanded) {
          $content.removeClass("is-expanded").addClass("line_3");
          $btn.attr("aria-expanded", "false").text("Xem thêm");
        } else {
          $content.addClass("is-expanded").removeClass("line_3");
          $btn.attr("aria-expanded", "true").text("Thu gọn");
        }
      });
    });
  }

  initReviewTextToggle();
  $(window).on("resize.reviewToggle", function () {
    initReviewTextToggle();
  });

  if (document.querySelector(".buy-together-slider")) {
    new Swiper(".buy-together-slider", {
      slidesPerView: 3.3,
      spaceBetween: 10,
      speed: 500,
      navigation: {
        nextEl: ".buy-together-next",
        prevEl: ".buy-together-prev",
      },
      breakpoints: {
        480: { slidesPerView: 3.1, spaceBetween: 10 },
        768: { slidesPerView: 4.5, spaceBetween: 12 },
        992: { slidesPerView: 4.2, spaceBetween: 12 },
        1200: { slidesPerView: 5, spaceBetween: 12 },
      },
    });
  }

  // Video showcase slider
  if (document.querySelector(".video-slider")) {
    new Swiper(".video-slider", {
      slidesPerView: 1,
      spaceBetween: 20,
      speed: 800,
      navigation: {
        nextEl: ".video-next-btn",
        prevEl: ".video-prev-btn",
      },
      pagination: {
        el: ".video-pagination",
        clickable: true,
      },
      breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 20 },
        992: { slidesPerView: 3, spaceBetween: 24 },
      },
    });
  }

  function getYoutubeId(url) {
    if (!url) return "";
    var m = url.match(
      /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/
    );
    return m ? m[1] : "";
  }

  // Fallback: use YouTube thumbnail when uploaded image is missing/broken
  $(".video-card").each(function () {
    var $card = $(this);
    var id = getYoutubeId($card.data("video"));
    if (!id) return;
    var ytThumb = "https://img.youtube.com/vi/" + id + "/hqdefault.jpg";
    var $img = $card.find(".video-card-thumb img");
    if (!$img.length) {
      $card.find(".video-card-thumb").prepend('<img src="' + ytThumb + '" alt="video" loading="lazy">');
      return;
    }
    function useFallback() {
      if ($img.attr("src") !== ytThumb) $img.attr("src", ytThumb);
    }
    $img.on("error", useFallback);
    if ($img[0].complete && $img[0].naturalWidth === 0) useFallback();
  });

  $(document).on("click", ".video-play-btn", function () {
    var $card = $(this).closest(".video-card");
    if ($card.hasClass("is-playing")) return;
    var url = $card.data("video");
    var id = getYoutubeId(url);
    if (!id) {
      if (url) window.open(url, "_blank");
      return;
    }
    var iframe =
      '<iframe src="https://www.youtube.com/embed/' +
      id +
      '?autoplay=1&rel=0" title="video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    $card.addClass("is-playing");
    $card.find(".video-card-thumb img").remove();
    $card.find(".video-card-thumb").append(iframe);
  });


  $("#slick2").slick({
    rows: 2,
    dots: false,
    arrows: true,
    arrows: true,
    infinite: false,
    speed: 2000,
    autoplay: true,
    slidesToShow: 3,
    slidesToScroll: 2,
    responsive: [
      {
        breakpoint: 1200,
        settings: {
          slidesToShow: 3,
        },
      },
      {
        breakpoint: 991,
        settings: {
          arrows: true,
          slidesToShow: 3,
        },
      },
      {
        breakpoint: 768,
        settings: {
          arrows: true,
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 576,
        settings: {
          arrows: true,
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 480,
        settings: {
          arrows: true,
          slidesToShow: 1.2,
        },
      },
      {
        breakpoint: 350,
        settings: {
          arrows: true,
          slidesToShow: 1.2,
        },
      },
    ],
  });

  var swiper = new Swiper(".exclusive-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    speed: 1000,
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    navigation: {
      nextEl: ".exclusive-next-btn",
      prevEl: ".exclusive-prev-btn",
    },
  });
  var swiper = new Swiper(".brand-slider", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    speed: 2500,
    autoplay: {
      delay: 2000,
    },
    breakpoints: {
      280: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 2,
        spaceBetween: 10,
      },
      576: {
        slidesPerView: 3,
      },
      768: {
        slidesPerView: 4,
      },
      992: {
        slidesPerView: 4,
      },
      1200: {
        slidesPerView: 6,
      },
      1400: {
        slidesPerView: 7,
      },
    },
  });

  var swiper = new Swiper(".say-about-slider", {
    slidesPerView: 1,
    spaceBetween: 40,
    loop: true,
    navigation: {
      nextEl: ".about-next-btn",
      prevEl: ".about-prev-btn",
    },
    pagination: {
      el: ".swiper-pagination2",
      clickable: true,
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 1,
        spaceBetween: 30,
      },
      576: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 2,
      },
      1200: {
        slidesPerView: 3,
      },
      1400: {
        slidesPerView: 3,
      },
    },
  });
  var swiper = new Swiper(".instagram-slider", {
    spaceBetween: 15,
    loop: true,
    speed: 2500,
    autoplay: {
      delay: 2000,
      disableOnInteraction: true,
    },
    breakpoints: {
      280: {
        slidesPerView: 1,
        spaceBetween: 15,
      },
      386: {
        slidesPerView: 2,
      },
      576: {
        slidesPerView: 4,
        spaceBetween: 15,
      },
      768: {
        slidesPerView: 5,
        spaceBetween: 15,
      },
      992: {
        slidesPerView: 6,
        spaceBetween: 15,
      },
      1200: {
        slidesPerView: 7,
      },
      1400: {
        slidesPerView: 8,
      },
    },
  });

 /// active sidebar item added active class
 
/// active  slider item
$(".swiper-slide .nav-item .nav-link ").on("click",function(){  
  $('.swiper-slide .nav-item .nav-link').removeClass('active');
    $(this).addClass("active");
})



  //Video popup
  $('[data-fancybox="popup-video"]').fancybox({
    buttons: [
      //   "slideShow",
      //   "thumbs",
      //   "zoom",
      //   "fullScreen",
      //   "share",
      "close",
    ],
    loop: false,
    protect: true,
  });

  $(".sidebar-button").on("click", function () {
    $(this).toggleClass("active");
  });
  var sidebarButton = document.querySelector(".sidebar-button");
  if (sidebarButton) {
    sidebarButton.addEventListener("click", function () {
      var sidebarMenu = document.querySelector(".main-menu, .sidebar-menu");
      if (sidebarMenu) {
        sidebarMenu.classList.toggle("show-menu");
      }
    });
  }

  $(".menu-close-btn").on("click", function () {
    $(".sidebar-menu").removeClass("show-menu");
  });
  //Quantity
  $(".quantity__minus").on("click", function (e) {
    e.preventDefault();
    var input = $(this).siblings(".quantity__input");
    var value = parseInt(input.val());
    if (value > 1) {
      value--;
    }
    input.val(value.toString().padStart(2, "0"));
  });
  $(".quantity__plus").on("click", function (e) {
    e.preventDefault();
    var input = $(this).siblings(".quantity__input");
    var value = parseInt(input.val());
    value++;
    input.val(value.toString().padStart(2, "0"));
  });

  $(function() {
    $('.payment-methods .payment-list li').on('click', function() {
      $('.payment-methods .payment-list li').removeClass('active'); // Remove active class from all list items
      if ($(this).hasClass('check-payment')) {
        $('#strip-payment').hide();
        $(this).addClass('active'); // Add active class to the clicked list item
      }
      else if ($(this).hasClass('cash-delivary')) {
        $('#strip-payment').hide();
        $(this).addClass('active'); // Add active class to the clicked list item
      }
      else if ($(this).hasClass('paypal')) {
        $('#strip-payment').hide();
        $(this).addClass('active'); // Add active class to the clicked list item
      }
      else if ($(this).hasClass('stripe')) {
        $('#strip-payment').show();
        $(this).addClass('active'); // Add active class to the clicked list item
      }
      else {
        $('#strip-payment').hide();
      }
    });
  });
  
  //Select wrap
  $(".select-wrap").on("click", function () {
    $(this).addClass("selected").siblings().removeClass("selected");
  });

  // Product detail thumbnail up/down controls
  (function initDetailThumbScroller() {
    var $wrap = $(".detail-thumb-nav-wrap");
    if (!$wrap.length) return;

    $wrap.each(function () {
      var $currentWrap = $(this);
      var $viewport = $currentWrap.find(".detail-thumb-nav-viewport");
      var $prev = $currentWrap.find(".detail-thumb-prev");
      var $next = $currentWrap.find(".detail-thumb-next");

      var isHorizontal = $currentWrap.closest(".detail-gallery-h").length > 0;

      function getLinks() {
        return $currentWrap.find(".nav-link");
      }

      function currentIndex() {
        var $links = getLinks();
        var idx = $links.filter(".active").first().index();
        return idx < 0 ? 0 : idx;
      }

      function scrollThumbIntoView($link) {
        if (!$link || !$link.length) return;
        var horizontal =
          isHorizontal || window.matchMedia("(max-width: 576px)").matches;
        var el = $link[0];
        var vp = $viewport[0];
        if (!vp) return;
        if (horizontal) {
          var left = el.offsetLeft;
          var right = left + el.offsetWidth;
          var viewLeft = vp.scrollLeft;
          var viewRight = viewLeft + vp.clientWidth;
          if (left < viewLeft) {
            $viewport.stop().animate({ scrollLeft: left - 8 }, 180);
          } else if (right > viewRight) {
            $viewport.stop().animate({ scrollLeft: right - vp.clientWidth + 8 }, 180);
          }
        } else {
          var top = el.offsetTop;
          var bottom = top + el.offsetHeight;
          var viewTop = vp.scrollTop;
          var viewBottom = viewTop + vp.clientHeight;
          if (top < viewTop) {
            $viewport.stop().animate({ scrollTop: top - 8 }, 180);
          } else if (bottom > viewBottom) {
            $viewport.stop().animate({ scrollTop: bottom - vp.clientHeight + 8 }, 180);
          }
        }
      }

      function updateArrowState() {
        var $links = getLinks();
        var last = $links.length - 1;
        var idx = currentIndex();
        $prev.show();
        $next.show();
        $prev.prop("disabled", idx <= 0);
        $next.prop("disabled", idx >= last);
      }

      function goTo(idx) {
        var $links = getLinks();
        var last = $links.length - 1;
        if (idx < 0) idx = 0;
        if (idx > last) idx = last;
        var $target = $links.eq(idx);
        if (!$target.length) return;
        // Activate the pill so the main image switches.
        $target.trigger("click");
        scrollThumbIntoView($target);
        updateArrowState();
      }

      $prev.on("click", function () {
        goTo(currentIndex() - 1);
      });

      $next.on("click", function () {
        goTo(currentIndex() + 1);
      });

      // Keep arrows in sync when a thumbnail is clicked directly.
      $currentWrap.find(".nav-link").on("click", function () {
        var self = this;
        setTimeout(function () {
          scrollThumbIntoView($(self));
          updateArrowState();
        }, 0);
      });

      $(window).on("resize", updateArrowState);
      updateArrowState();
    });
  })();

  // timer start
  $("[data-countdown]").each(function () {
    var $deadline = new Date($(this).data("countdown")).getTime();
    var $dataDays = $(this).children("[data-days]");
    var $dataHours = $(this).children("[data-hours]");
    var $dataMinutes = $(this).children("[data-minutes]");
    var $dataSeconds = $(this).children("[data-seconds]");
    var x = setInterval(function () {
      var now = new Date().getTime();
      var t = $deadline - now;
      var days = Math.floor(t / (1000 * 60 * 60 * 24));
      var hours = Math.floor((t % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((t % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((t % (1000 * 60)) / 1000);
      $dataDays.html(`${days} <span>Days</span> <span>D</span>`);
      $dataHours.html(`${hours} <span>Hours</span> <span>H</span>`);
      $dataMinutes.html(`${minutes} <span>Minutes</span> <span>M</span>`);
      $dataSeconds.html(`${seconds} <span>Seconds</span> <span>S</span>`);
      if (t <= 0) {
        clearInterval(x);
        $dataDays.html("00 <span>Days</span> <span>D</span>");
        $dataHours.html("00 <span>Hours</span> <span>H</span>");
        $dataMinutes.html("00 <span>Minutes</span> <span>M</span>");
        $dataSeconds.html("00 <span>Seconds</span> <span>S</span>");
      }
    }, 1000);
  });

  (function initReviewPhotoModal() {
    var modal = document.getElementById("reviewPhotoModal");
    if (!modal) return;

    var state = { review: null, index: 0 };
    var $modal = window.jQuery ? jQuery(modal) : null;

    var $image = $modal ? $modal.find(".review-photo-modal__image") : null;
    var $title = $modal ? $modal.find(".review-photo-modal__title") : null;
    var $stars = $modal ? $modal.find(".review-photo-modal__stars") : null;
    var $date = $modal ? $modal.find(".review-photo-modal__date") : null;
    var $vehicle = $modal ? $modal.find(".review-photo-modal__vehicle") : null;
    var $content = $modal ? $modal.find(".review-photo-modal__content") : null;
    var $more = $modal ? $modal.find(".review-photo-modal__more") : null;
    var $author = $modal ? $modal.find(".review-photo-modal__author") : null;
    var $thumbs = $modal ? $modal.find(".review-photo-modal__thumbs") : null;
    var $prev = $modal ? $modal.find(".review-photo-modal__nav--prev") : null;
    var $next = $modal ? $modal.find(".review-photo-modal__nav--next") : null;

    function parseReviewData(galleryEl) {
      if (!galleryEl) return null;
      var raw = galleryEl.getAttribute("data-review");
      if (!raw) return null;
      try {
        return JSON.parse(raw);
      } catch (error) {
        try {
          var textarea = document.createElement("textarea");
          textarea.innerHTML = raw;
          return JSON.parse(textarea.value);
        } catch (innerError) {
          return null;
        }
      }
    }

    function renderStars(rating) {
      var value = Math.max(0, Math.min(5, parseInt(rating, 10) || 0));
      var html = "";
      for (var i = 1; i <= 5; i += 1) {
        html += '<i class="bi ' + (i <= value ? "bi-star-fill" : "bi-star") + '"></i>';
      }
      return html;
    }

    function updateNavState() {
      var total = state.review && state.review.images ? state.review.images.length : 0;
      if ($prev) $prev.prop("disabled", state.index <= 0);
      if ($next) $next.prop("disabled", total <= 1 || state.index >= total - 1);
    }

    function renderImage() {
      if (!$image || !state.review || !state.review.images || !state.review.images.length) return;
      var src = state.review.images[state.index];
      $image.attr("src", src).attr("alt", state.review.customer_name || "Review photo");
      if ($thumbs) {
        $thumbs.find(".review-photo-modal__thumb").removeClass("is-active");
        $thumbs.find('.review-photo-modal__thumb[data-index="' + state.index + '"]').addClass("is-active");
      }
      updateNavState();
    }

    function renderReviewDetails() {
      var review = state.review;
      if (!review) return;

      if ($title) $title.text(review.title || "Customer Review");
      if ($stars) $stars.html(renderStars(review.rating));
      if ($date) $date.text(review.reviewed_at || "");
      if ($vehicle) $vehicle.html(review.vehicle_name ? "<strong>Vehicle:</strong> " + review.vehicle_name : "");
      if ($content) $content.removeClass("is-expanded").text(review.content || "");
      if ($author) $author.text(review.customer_name || "");
      if ($more) $more.removeClass("is-visible");

      window.requestAnimationFrame(function () {
        if ($content && $content.get(0) && $content.get(0).scrollHeight > $content.get(0).clientHeight + 2) {
          $more.addClass("is-visible");
        }
      });

      if ($thumbs) {
        $thumbs.empty();
        (review.images || []).forEach(function (src, idx) {
          var $btn = jQuery('<button type="button" class="review-photo-modal__thumb" data-index="' + idx + '"><img src="' + src + '" alt=""></button>');
          if (idx === state.index) $btn.addClass("is-active");
          $thumbs.append($btn);
        });
      }
    }

    function openModal(review, index) {
      state.review = review;
      state.index = index || 0;
      if ($modal) $modal.find(".review-photo-modal__helpful").removeClass("is-active");
      renderReviewDetails();
      renderImage();
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      document.body.classList.add("review-photo-modal-open");
    }

    function closeModal() {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("review-photo-modal-open");
      state.review = null;
      state.index = 0;
    }

    document.addEventListener("click", function (event) {
      var trigger = event.target.closest(".review-gallery-trigger");
      if (!trigger) return;

      event.preventDefault();
      event.stopPropagation();

      var gallery = trigger.closest(".review-feedback-gallery");
      var review = parseReviewData(gallery);
      if (!review) return;

      var index = parseInt(trigger.getAttribute("data-index"), 10) || 0;
      openModal(review, index);
    });

    modal.addEventListener("click", function (event) {
      if (event.target.closest("[data-review-modal-close]") || event.target.classList.contains("review-photo-modal__backdrop")) {
        event.preventDefault();
        closeModal();
      }
    });

    if ($prev) {
      $prev.on("click", function () {
        if (state.index > 0) {
          state.index -= 1;
          renderImage();
        }
      });
    }

    if ($next) {
      $next.on("click", function () {
        var total = state.review && state.review.images ? state.review.images.length : 0;
        if (state.index < total - 1) {
          state.index += 1;
          renderImage();
        }
      });
    }

    if ($thumbs) {
      $thumbs.on("click", ".review-photo-modal__thumb", function () {
        state.index = parseInt(jQuery(this).data("index"), 10) || 0;
        renderImage();
      });
    }

    if ($more) {
      $more.on("click", function () {
        if ($content) $content.addClass("is-expanded");
        $more.removeClass("is-visible");
      });
    }

    if ($modal) {
      $modal.find(".review-photo-modal__helpful").on("click", function () {
        jQuery(this).toggleClass("is-active");
      });
    }

    document.addEventListener("keydown", function (event) {
      if (!modal.classList.contains("is-open")) return;
      if (event.key === "Escape") closeModal();
      if (event.key === "ArrowLeft" && $prev) $prev.trigger("click");
      if (event.key === "ArrowRight" && $next) $next.trigger("click");
    });
  })();
})(jQuery);

