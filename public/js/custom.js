/* =====================================================
   script.js — tương tác cho index-standard.html
   ===================================================== */
(() => {
  "use strict";

  /* ---------- 1. SMOOTH SCROLL CHO MENU NAV ---------- */
  const HEADER_OFFSET = 110; // chiều cao header sticky

  document.querySelectorAll("[data-nav-link]").forEach((link) => {
    link.addEventListener("click", (e) => {
      const href = link.getAttribute("href");
      if (!href || !href.startsWith("#")) return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      const top =
        target.getBoundingClientRect().top + window.pageYOffset - HEADER_OFFSET;
      window.scrollTo({ top, behavior: "smooth" });
      // đóng drawer mobile nếu đang mở
      closeDrawer();
    });
  });

  const navbarBrand = document.querySelector(".navbar__brand");
  if (navbarBrand) {
    navbarBrand.addEventListener("click", (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
      closeDrawer();
    });
  }

  /* ---------- 2 & 4. SLIDER (Vận hành + Hệ sinh thái AI) ---------- */
  // Operations and ecosystem are now handled by Swiper
  document.querySelectorAll("[data-slider]").forEach((slider) => {
    const name = slider.getAttribute("data-slider");
    if (name === "operations" || name === "ecosystem") return;
    const nav = document.querySelector(`[data-slider-nav="${name}"]`);
    if (!nav) return;

    const getStep = () => {
      const first = slider.firstElementChild;
      if (!first) return 320;
      const styles = window.getComputedStyle(slider);
      const gap = parseFloat(styles.columnGap || styles.gap || 0) || 0;
      return first.getBoundingClientRect().width + gap;
    };

    nav.querySelectorAll("[data-direction]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const dir = btn.getAttribute("data-direction") === "next" ? 1 : -1;
        slider.scrollBy({ left: getStep() * dir, behavior: "smooth" });
      });
    });
  });

  /* ---------- 3. TAB SWITCHER (Giải pháp toàn diện AI - Departments) ---------- */
  const deptTabs = document.querySelectorAll(".dept-tab");
  const deptPanes = document.querySelectorAll(".dept-pane");
  const deptSliders = {};

  // Khởi tạo sliders cho từng tab
  function initDeptSlider(sliderName) {
    const sliderElement = document.querySelector(`[data-slider="departments-${sliderName}"]`);
    if (!sliderElement) return null;

    const parentPane = sliderElement.closest('.dept-pane');
    const nextBtn = parentPane?.querySelector('.nav-arrow[data-direction="next"]');
    const prevBtn = parentPane?.querySelector('.nav-arrow[data-direction="prev"]');

    return new Swiper(sliderElement, {
      centeredSlides: true,
      slidesPerView: 1.2,
      spaceBetween: 20,
      loop: true,
      initialSlide: 1,
      loopedSlides: 3,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: nextBtn,
        prevEl: prevBtn,
      },
      breakpoints: {
        1600: {
          slidesPerView: 2,
        },
        1200: {
          slidesPerView: 2,
          spaceBetween: 10,
        },
        600: {
          slidesPerView: 1,
          spaceBetween: 10,
        },
      },
      on: {
        init: function () {
          this.slideToLoop(1, 0);
        }
      }
    });
  }

  deptTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const targetTab = tab.getAttribute("data-tab");

      // Remove active class from all tabs and panes
      deptTabs.forEach((t) => {
        t.classList.remove("dept-tab--active");
        t.setAttribute("aria-selected", "false");
      });
      deptPanes.forEach((p) => p.classList.remove("dept-pane--active"));

      // Add active class to clicked tab and corresponding pane
      tab.classList.add("dept-tab--active");
      tab.setAttribute("aria-selected", "true");

      const targetPane = document.getElementById(`dept-${targetTab}`);
      if (targetPane) {
        targetPane.classList.add("dept-pane--active");

        // Khởi tạo slider cho tab này nếu chưa có
        if (!deptSliders[targetTab]) {
          deptSliders[targetTab] = initDeptSlider(targetTab);
        }
      }
    });
  });

  // Khởi tạo slider cho tab mặc định (pmo)
  document.addEventListener('DOMContentLoaded', () => {
    deptSliders['pmo'] = initDeptSlider('pmo');
  });

  /* ---------- 6. MOBILE DRAWER ---------- */
  const drawer = document.getElementById("mobile-drawer");
  const overlay = document.querySelector("[data-drawer-overlay]");
  const toggle = document.querySelector("[data-action='open-drawer']");

  function openDrawer() {
    if (!drawer || !overlay) return;
    drawer.hidden = false;
    overlay.hidden = false;
    requestAnimationFrame(() => {
      drawer.classList.add("drawer--open");
      overlay.classList.add("drawer-overlay--visible");
    });
    drawer.setAttribute("aria-hidden", "false");
    overlay.setAttribute("aria-hidden", "false");
    if (toggle) toggle.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  }

  function closeDrawer() {
    if (!drawer || !overlay) return;
    drawer.classList.remove("drawer--open");
    overlay.classList.remove("drawer-overlay--visible");
    drawer.setAttribute("aria-hidden", "true");
    overlay.setAttribute("aria-hidden", "true");
    if (toggle) toggle.setAttribute("aria-expanded", "false");
    setTimeout(() => {
      drawer.hidden = true;
      overlay.hidden = true;
    }, 280);
    document.body.style.overflow = "";
  }

  if (toggle) toggle.addEventListener("click", openDrawer);
  document.querySelectorAll("[data-action='close-drawer']").forEach((b) =>
    b.addEventListener("click", closeDrawer)
  );
  if (overlay) overlay.addEventListener("click", closeDrawer);

  /* ---------- 7. CONTACT MODAL ---------- */
  const modal = document.getElementById("contact-modal");

  function openModal() {
    if (!modal) return;
    modal.hidden = false;
    requestAnimationFrame(() => modal.classList.add("modal--open"));
    document.body.style.overflow = "hidden";
    // focus đầu tiên
    const firstField = modal.querySelector("input, select, textarea");
    if (firstField) setTimeout(() => firstField.focus(), 200);
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.remove("modal--open");
    setTimeout(() => {
      modal.hidden = true;
    }, 220);
    document.body.style.overflow = "";
  }

  document.querySelectorAll("[data-open-form]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      openModal();
      // đóng drawer nếu đang mở
      closeDrawer();
    });
  });

  document.querySelectorAll("[data-action='close-modal']").forEach((b) =>
    b.addEventListener("click", closeModal)
  );

  // ESC để đóng modal/drawer
  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape") return;
    if (modal && !modal.hidden) closeModal();
    if (drawer && !drawer.hidden) closeDrawer();
  });

  /* ---------- 8. PRICING TABS ---------- */
  const pricingTabs = document.querySelectorAll('.pricing-tab');
  const pricingPanes = document.querySelectorAll('.pricing-pane');

  pricingTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const targetTab = tab.getAttribute('data-tab');

      // Remove active class from all tabs and panes
      pricingTabs.forEach(t => t.classList.remove('pricing-tab--active'));
      pricingPanes.forEach(p => p.classList.remove('pricing-pane--active'));

      // Add active class to clicked tab and corresponding pane
      tab.classList.add('pricing-tab--active');
      const targetPane = document.getElementById(`pricing-${targetTab}`);
      if (targetPane) {
        targetPane.classList.add('pricing-pane--active');
      }
    });
  });

  /* ---------- 9. FORM SUBMIT ---------- */
  const forms = document.querySelectorAll("[data-contact-form]");
  forms.forEach((form) => {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      // Lấy submit button từ event.target
      const submitBtn = e.target.querySelector("button[type='submit']") || e.submitter;

      // validate cơ bản các trường bắt buộc
      const required = e.target.querySelectorAll("[required]");
      let valid = true;
      required.forEach((field) => {
        field.classList.toggle("is-invalid", !field.value.trim());
        if (!field.value.trim()) valid = false;
      });

      if (!valid) {
        const firstInvalid = e.target.querySelector(".is-invalid");
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      // Lấy reCAPTCHA token nếu có grecaptcha
      if (window.recaptchaReady && typeof grecaptcha !== 'undefined' && grecaptcha.execute) {
        try {
          const recaptchaSiteKey = window.recaptchaSiteKey || document.querySelector('meta[name="recaptcha-site-key"]')?.content;
          if (recaptchaSiteKey) {
            const token = await grecaptcha.execute(recaptchaSiteKey, {action: 'submit'});
            // Thêm token vào form
            let tokenInput = e.target.querySelector('input[name="recaptcha_token"]');
            if (!tokenInput) {
              tokenInput = document.createElement('input');
              tokenInput.type = 'hidden';
              tokenInput.name = 'recaptcha_token';
              e.target.appendChild(tokenInput);
            }
            tokenInput.value = token;
          }
        } catch (error) {
          // Silent error for reCAPTCHA
        }
      }

      // Gửi form đến endpoint Laravel
      const formData = new FormData(e.target);

      // Disable button và hiển thị loading
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Đang gửi...";
      }

      fetch(e.target.action || '/contact', {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Hiển thị thông báo thành công
          if (submitBtn) {
            const original = "Gửi yêu cầu tư vấn";
            submitBtn.textContent = "✓ " + data.message;
            setTimeout(() => {
              submitBtn.textContent = original;
              submitBtn.disabled = false;
              e.target.reset();
              closeModal();
            }, 3000);
          }
        } else {
          // Hiển thị lỗi
          if (submitBtn) {
            submitBtn.textContent = "❌ " + data.message;
            setTimeout(() => {
              submitBtn.textContent = "Gửi yêu cầu tư vấn";
              submitBtn.disabled = false;
            }, 3000);
          }
        }
      })
      .catch(() => {
        if (submitBtn) {
          submitBtn.textContent = "❌ Có lỗi xảy ra. Vui lòng thử lại.";
          setTimeout(() => {
            submitBtn.textContent = "Gửi yêu cầu tư vấn";
            submitBtn.disabled = false;
          }, 3000);
        }
      });
    });

    // bỏ trạng thái lỗi khi nhập lại
    form.addEventListener("input", (e) => {
      e.target.classList.remove("is-invalid");
    });
  });
})();

// Swiper initialization
document.addEventListener('DOMContentLoaded', () => {
  if (typeof Swiper !== 'undefined') {
    // Hero Slider
    const heroSwiper = new Swiper('.hero-slider', {
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.hero-slider .swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.hero-slider .swiper-button-next',
        prevEl: '.hero-slider .swiper-button-prev',
      },
    });

    // Operations Slider
    const operationsSwiper = new Swiper('.operations__slider', {
      centeredSlides: true,
      slidesPerView: 1.2, // để thấy 2 bên bị ẩn 1 phần
      spaceBetween: 20,
      loop: true,
      initialSlide: 1,
      loopedSlides: 4,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: '.operations__nav .nav-arrow[data-direction="next"]',
        prevEl: '.operations__nav .nav-arrow[data-direction="prev"]',
      },
      breakpoints: {
        1600: {
          slidesPerView: 2,
          autoplay: true,
        },
        1200: {
          slidesPerView: 2,
          spaceBetween: 10,
        },
         600: {
          slidesPerView: 1,
          spaceBetween: 10,
        },
      },
      on: {
        init: function () {
          this.slideToLoop(1, 0); // 🔥 FIX LỆCH NGAY KHI LOAD
        }
      }
    });

    const ecosystemSwiper = new Swiper('.ecosystem__cards', {
      // slidesPerView: 3,
      slidesPerGroup: 1,
      spaceBetween: 25,
      centeredSlides: false,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: '.ecosystem__nav .nav-arrow[data-direction="next"]',
        prevEl: '.ecosystem__nav .nav-arrow[data-direction="prev"]',
      },
      breakpoints: {
        1600: {
          slidesPerView: 4,
        },
        1200: {
          slidesPerView: 3,
        },
        900: {
          slidesPerView: 1,
        },
        600: {
          slidesPerView: 1,
        },
      },
    });

    // Pricing Slider - Initialize for each pricing pane
    const pricingPanesList = document.querySelectorAll('.pricing-pane');
    const pricingSwipers = [];

    pricingPanesList.forEach(pane => {
      const sliderElement = pane.querySelector('.pricing__grid.swiper');
      const nextBtn = pane.querySelector('.pricing__nav .nav-arrow[data-direction="next"]');
      const prevBtn = pane.querySelector('.pricing__nav .nav-arrow[data-direction="prev"]');
      const navContainer = pane.querySelector('.pricing__nav');

      if (sliderElement) {
        const swiperInstance = new Swiper(sliderElement, {
          slidesPerView: 1,
          spaceBetween: 20,
          centeredSlides: false,
          loop: false,
          simulateTouch: true,
          slidesPerGroup: 1,
          watchSlidesProgress: true,
          navigation: {
            nextEl: nextBtn,
            prevEl: prevBtn,
          },
          on: {
            init: function() {
              this.checkOverflow();
              updatePricingNavigationState(this, navContainer, nextBtn, prevBtn);
            },
            resize: function() {
              this.update();
              this.updateSize();
              this.updateSlides();
              this.updateSlidesClasses();
              this.checkOverflow();
              updatePricingNavigationState(this, navContainer, nextBtn, prevBtn);
            },
            slideChange: function() {
              updatePricingNavigationState(this, navContainer, nextBtn, prevBtn);
            },
            reachBeginning: function() {
              updatePricingNavigationState(this, navContainer, nextBtn, prevBtn);
            },
            reachEnd: function() {
              updatePricingNavigationState(this, navContainer, nextBtn, prevBtn);
            },
          },
          breakpoints: {
            768: {
              slidesPerView: 2,
              centeredSlides: false,
              spaceBetween: 20,
            },
            992: {
              slidesPerView: 3,
              centeredSlides: false,
              spaceBetween: 20,
            },
            1200: {
              slidesPerView: 4,
              centeredSlides: false,
              spaceBetween: 20,
            },
            1400: {
              slidesPerView: 5,
              centeredSlides: false,
              spaceBetween: 30,
              simulateTouch: false,
            },
          },
        });
        pricingSwipers.push(swiperInstance);
      }
    });

    // Hàm kiểm tra và cập nhật trạng thái navigation cho pricing
    function updatePricingNavigationState(swiper, navContainer, nextBtn, prevBtn) {
      if (!swiper) return;
      
      const isLocked = swiper.isLocked;
      const screenWidth = window.innerWidth;
      let slidesPerView = 1;
      if (screenWidth >= 1400) slidesPerView = 5;
      else if (screenWidth >= 1200) slidesPerView = 4;
      else if (screenWidth >= 992) slidesPerView = 3;
      else if (screenWidth >= 768) slidesPerView = 2;

      const totalSlides = swiper.slides.length;
      const canScroll = totalSlides > slidesPerView;

      if (!canScroll || isLocked) {
        swiper.allowSlideNext = false;
        swiper.allowSlidePrev = false;

        if (nextBtn) {
          nextBtn.classList.add('swiper-button-disabled');
          nextBtn.style.pointerEvents = 'none';
          nextBtn.style.opacity = '0.3';
        }
        if (prevBtn) {
          prevBtn.classList.add('swiper-button-disabled');
          prevBtn.style.pointerEvents = 'none';
          prevBtn.style.opacity = '0.3';
        }

        if (navContainer) {
          navContainer.style.display = 'none';
        }
      } else {
        swiper.allowSlideNext = swiper.activeIndex < swiper.slides.length - Math.ceil(slidesPerView);
        swiper.allowSlidePrev = swiper.activeIndex > 0;

        if (nextBtn) {
          if (swiper.activeIndex >= swiper.slides.length - Math.ceil(slidesPerView)) {
            nextBtn.classList.add('swiper-button-disabled');
            nextBtn.style.pointerEvents = 'none';
            nextBtn.style.opacity = '0.3';
          } else {
            nextBtn.classList.remove('swiper-button-disabled');
            nextBtn.style.pointerEvents = '';
            nextBtn.style.opacity = '';
          }
        }
        if (prevBtn) {
          if (swiper.activeIndex <= 0) {
            prevBtn.classList.add('swiper-button-disabled');
            prevBtn.style.pointerEvents = 'none';
            prevBtn.style.opacity = '0.3';
          } else {
            prevBtn.classList.remove('swiper-button-disabled');
            prevBtn.style.pointerEvents = '';
            prevBtn.style.opacity = '';
          }
        }

        if (navContainer && screenWidth < 1400) {
          navContainer.style.display = 'flex';
        }
      }
    }
    // Departments Slider
    const departmentsSwiper = new Swiper('.departments__slider', {
      centeredSlides: true,
      slidesPerView: 1.2,
      spaceBetween: 20,
      loop: true,
      initialSlide: 1,
      loopedSlides: 7,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: '.departments__nav .nav-arrow[data-direction="next"]',
        prevEl: '.departments__nav .nav-arrow[data-direction="prev"]',
      },
      breakpoints: {
        1600: {
          slidesPerView: 2,
          autoplay: true,
        },
        1200: {
          slidesPerView: 2,
          spaceBetween: 10,
        },
        600: {
          slidesPerView: 1,
          spaceBetween: 10,
        },
      },
      on: {
        init: function () {
          this.slideToLoop(1, 0);
        }
      }
    });
  }
});


