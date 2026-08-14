(function ($) {
  "use strict";

  /*=============================================
      Swiper (banner del inicio)
  =============================================*/
  $(".tg-swiper__slider").each(function () {
    var thmSwiperSlider = $(this);
    var settings = $(this).data("swiper-options");
    if (!settings) settings = {};

    var prevArrow = thmSwiperSlider.find(".slider-prev");
    var nextArrow = thmSwiperSlider.find(".slider-next");

    if (typeof Swiper !== "undefined") {
      new Swiper(
        thmSwiperSlider[0],
        $.extend({}, settings, {
          navigation: {
            prevEl: prevArrow[0],
            nextEl: nextArrow[0],
          },
        }),
      );
    }
  });

  // Flechas externas del banner (data-slider-prev / next)
  $("[data-slider-prev], [data-slider-next]").on("click", function () {
    var target =
      $(this).attr("data-slider-prev") || $(this).attr("data-slider-next");
    var swiperEl = $(target)[0];
    if (swiperEl && swiperEl.swiper) {
      if ($(this).is("[data-slider-prev]")) swiperEl.swiper.slidePrev();
      else swiperEl.swiper.slideNext();
    }
  });

  /*=============================================
      Fondos por data-background
  =============================================*/
  $("[data-background]").each(function () {
    $(this).css(
      "background-image",
      "url(" + $(this).attr("data-background") + ")",
    );
  });

  /*=============================================
      AOS (animaciones al hacer scroll)
  =============================================*/
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 600,
      once: true,
      offset: 60,
    });
  }

  /*=============================================
      Desplegables del footer (Transparencia)
  =============================================*/
  $(document).on("click", ".cacep-dropdown .cacep-doc-btn", function (e) {
    e.stopPropagation();
    var $parent = $(this).closest(".cacep-dropdown");
    $(".cacep-dropdown").not($parent).removeClass("open");
    $parent.toggleClass("open");
  });
  $(document).on("click", function () {
    $(".cacep-dropdown").removeClass("open");
  });
})(jQuery);
