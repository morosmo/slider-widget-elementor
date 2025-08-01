window.addEventListener("elementor/frontend/init", () => {
  if (typeof elementorFrontendConfig === "undefined") {
    console.error("elementorFrontendConfig is not loaded!");
    return;
  }

  if (
    typeof elementorModules === "undefined" ||
    typeof elementorModules.frontend === "undefined" ||
    typeof elementorModules.frontend.handlers === "undefined"
  ) {
    console.error("Elementor frontend handlers are not loaded!");
    return;
  }

  // console.log("Elementor is fully loaded!");
  class UnqorkSlidesWidgetHandler extends elementorModules.frontend.handlers
    .Base {
    onInit() {
      super.onInit(); // Ensure the parent class initializes first
      this.initTabs();
    }

    initTabs() {
      console.log(this.$element[0]); //To see all the properties of class
      let slider = this.$element.find(".mySwiper");
      console.log(slider);

      var swiper = new Swiper(slider[0], {
        slidesPerView: "auto",
        speed: 3000,
        loop: true,
        grid: {
          rows: 2,
        },
        autoplay: {
          delay: 2500,
          disableOnInteraction: false,
        },
        spaceBetween: 2,
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    }
  }

  elementorFrontend.hooks.addAction(
    "frontend/element_ready/grid_animated_slides.default", //grid_animated_slides here si coming from hpp get_name()
    ($element) => {
      elementorFrontend.elementsHandler.addHandler(UnqorkSlidesWidgetHandler, {
        $element,
      });
    }
  );
});
