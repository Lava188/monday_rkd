<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="recaptcha-site-key" content="{{ config('services.recaptcha.site_key') }}">
    <title>Rikkei Digital - Đối tác chính thức của monday.com tại Việt Nam</title>
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}" />
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
    <meta name="description" content="Nâng tầm hiệu quả và chất lượng quản lý công việc với monday.com. Rikkei Digital - đối tác chính thức duy nhất của monday.com tại Việt Nam."/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

  </head>
  <body>
    <div class="page">
      <!-- ============ HEADER ============ -->
      <header class="site-header">
        <div class="site-header__inner">
          <nav class="navbar" aria-label="Điều hướng chính">
            <a href="#" class="navbar__brand" aria-label="Rikkei Digital">
              <img src="{{ asset('images/RD_logo.svg') }}" alt="Rikkei Digital" class="navbar__logo" />
            </a>

            <button
              type="button"
              class="navbar__toggle"
              aria-label="Mở menu"
              aria-expanded="false"
              aria-controls="mobile-drawer"
              data-action="open-drawer"
            >
              <span></span>
              <span></span>
              <span></span>
            </button>

            <ul class="navbar__menu">
              <li><a href="#dong-hanh" data-nav-link>Đối tác chính thức</a></li>
              <li><a href="#trien-khai" data-nav-link>Dịch vụ đặc quyền</a></li>
              <li><a href="#giai-phap" data-nav-link>AI-Agent</a></li>
              <li><a href="#van-hanh" data-nav-link>Giải pháp</a></li>
              <li><a href="#bang-gia" data-nav-link>Bảng giá</a></li>
              <li><a href="#lien-he" data-nav-link>Liên hệ</a></li>
            </ul>

            <div class="navbar__partner">
              <img
                src="{{ asset('images/monday-com-Avatar1.svg') }}"
                alt=""
                class="navbar__partner-avatar"
              />
              <img
                src="{{ asset('images/monday-com.svg') }}"
                alt="monday.com"
                class="navbar__partner-logo"
              />
            </div>
          </nav>
        </div>
      </header>

      <!-- ============ HERO ============ -->
      <section class="hero">
        <div class="hero__container">
          <div class="hero__content animate__animated animate__fadeInDown">
            <div class="hero__brand">
              <img
                src="{{ asset('images/monday-com-Avatar.svg') }}"
                alt=""
                class="hero__brand-avatar"
              />
              <img
                src="{{ asset('images/monday-com.svg') }}"
                alt="monday.com"
                class="hero__brand-logo" 
              />
            </div>

            <h1 class="hero__title">
              Nền tảng làm việc<br/>AI thông minh cho mọi doanh nghiệp
            </h1>

            <p class="hero__lead">
                Thúc đẩy hiệu suất, tăng cường hiệu quả công việc khi AI Agent và AI Automation trở thành nguồn lực công nghệ cốt lõi của doanh nghiệp.
            </p>

            <div class="hero__actions">
              <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--primary" target="_blank" rel="noopener noreferrer">Đăng ký dùng thử</a>
              <button type="button" class="btn btn--primary" data-open-form>Đặt lịch tư vấn</button>
            </div>
          </div>

          <div class="hero__visual animate__animated animate__fadeInUp animate__delay-1s">
            <div class="swiper hero-slider">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <img src="{{ asset('images/slide-04.png') }}" alt="Giao diện monday.com" />
                </div>
                <div class="swiper-slide">
                  <img src="{{ asset('images/slide-05.png') }}" alt="Tính năng monday.com" />
                </div>
                <div class="swiper-slide">
                  <img src="{{ asset('images/slide-06.png') }}" alt="Quản lý dự án" />
                </div>
              </div>
              <div class="swiper-pagination"></div>
              <div class="swiper-button-next"></div>
              <div class="swiper-button-prev"></div>
            </div>
            <img src="{{ asset('images/monday_partner.svg') }}" alt="" class="hero__visual-card">
          </div>
        </div>
      </section>

      <!-- ============ PARTNERSHIP ============ -->
      <section class="partnership" id="dong-hanh">
        <div class="partnership__container">
          <div class="partnership__visual">
            <img
              src="{{ asset('images/partnership.jpg') }}"
              alt="Đồng hành cùng Rikkei Digital"
            />
          </div>

          <div class="partnership__content">
            <h2 class="section-title animate__animated animate__fadeInUp">
              Đồng hành triển khai thành công với Rikkei Digital - Đối tác
              chính thức duy nhất của monday.com tại Việt Nam
            </h2>
            <p class="section-lead">
              Rikkei Digital đồng hành từ tư vấn đến triển khai, giúp doanh
              nghiệp áp dụng monday.com theo đúng nhu cầu vận hành, tối ưu
              hiệu quả sử dụng và khai thác tối đa giá trị nền tảng, cùng các
              chính sách hỗ trợ riêng cho khách hàng tại Việt Nam.
            </p>

            <div class="partnership__features">
              <button class="partnership__feature-btn">Phân phối chính hãng</button>
              <button class="partnership__feature-btn">Tư vấn chuyên sâu</button>
              <button class="partnership__feature-btn">Đào tạo & Triển khai</button>
              <button class="partnership__feature-btn">Hỗ trợ & Tối ưu hóa</button>
            </div>
          </div>
        </div>
      </section>

        <!-- ============ IMPLEMENTATION SERVICES ============ -->
      <section class="services" id="trien-khai">
        <div class="services__intro">
          <h2 class="section-title section-title--center">
            Dịch vụ triển khai toàn diện từ Rikkei Digital
          </h2>
          <p class="section-lead section-lead--center">
            Rikkei Digital đồng hành cùng doanh nghiệp tối ưu và khai thác
            toàn diện giá trị của monday.com ngay từ những bước triển khai
            đầu tiên.
          </p>
        </div>

        <div class="services__grid">
          <article class="service-card">
            <h3 class="service-card__title">Dịch vụ Tư vấn</h3>
            <ul class="service-card__list">
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Phân tích nhu cầu doanh nghiệp và đề xuất giải pháp phù hợp</span>
              </li>
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Thiết lập và triển khai hệ thống theo từng phòng ban</span>
              </li>
            </ul>
          </article>

          <article class="service-card">
            <h3 class="service-card__title">Dịch vụ<br />License chính hãng</h3>
            <ul class="service-card__list">
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Chiết khấu hấp dẫn, tư vấn lộ trình onboard phù hợp</span>
              </li>
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Cung cấp hợp đồng, hóa đơn VAT, hỗ trợ thanh toán</span>
              </li>
            </ul>
          </article>

          <article class="service-card">
            <h3 class="service-card__title">Dịch vụ<br />Customer Success</h3>
            <ul class="service-card__list">
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Tùy chỉnh giải pháp theo từng quy trình, đào tạo &amp; chuyển giao toàn bộ lên monday.com</span>
              </li>
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Hỗ trợ kỹ thuật L1 song ngữ, giải đáp &amp; xử lý sự cố trực tiếp trong nhóm hỗ trợ</span>
              </li>
            </ul>
            <p class="service-card__badge">
              Miễn phí khi mua license qua Rikkei Digital
            </p>
          </article>

          <article class="service-card">
            <h3 class="service-card__title">Dịch vụ<br />triển khai chuyên nghiệp</h3>
            <ul class="service-card__list">
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Dịch vụ migrate dữ liệu</span>
              </li>
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Kết nối linh hoạt với các hệ thống hiện có của doanh nghiệp thông qua tích hợp sẵn và open API</span>
              </li>
              <li>
                <img src="{{ asset('images/3d-cube-scan.svg') }}" alt="" />
                <span>Theo dõi, đánh giá &amp; tối ưu hóa định kỳ 2 lần/năm</span>
              </li>
            </ul>
          </article>
        </div>

        <div class="services__actions">
           <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--primary" target="_blank" rel="noopener noreferrer">Đăng ký dùng thử</a>
          <button type="button" class="btn btn--primary" data-open-form>Đặt lịch tư vấn</button>
        </div>
      </section>

   

      <!-- ============ DEPARTMENT SOLUTIONS ============ -->
      <section class="departments" id="giai-phap">
        <div class="departments__intro">
          <h2 class="section-title section-title--center animate__animated animate__fadeInUp">
            AI Agent - Giải quyết bài toán nguồn lực & vận hành trong mọi dự án và công việc
          </h2>
          <!-- <p class="section-lead section-lead--center">
            Kết nối các bộ phận, giúp phối hợp công việc mượt mà hơn với các
            giải pháp linh hoạt,<br />dễ tùy chỉnh theo quy trình của từng
            phòng ban và doanh nghiệp.
          </p> -->
        </div>

        <nav class="departments__tabs" role="tablist">
          <button type="button" class="dept-tab dept-tab--active" role="tab" data-tab="pmo" aria-selected="true">PMO &amp; Operations</button>
          <button type="button" class="dept-tab" role="tab" data-tab="marketing" aria-selected="false">Marketing</button>
          <button type="button" class="dept-tab" role="tab" data-tab="it" aria-selected="false">IT</button>
          <button type="button" class="dept-tab" role="tab" data-tab="product" aria-selected="false">Products</button>
          <button type="button" class="dept-tab" role="tab" data-tab="sales" aria-selected="false">Sales</button>
          <button type="button" class="dept-tab" role="tab" data-tab="hr" aria-selected="false">HR</button>
          <button type="button" class="dept-tab" role="tab" data-tab="agent" aria-selected="false">Tạo AI Agent riêng</button>
        </nav>

        <div class="departments__content">
          <!-- PMO Tab Content -->
          <div class="dept-pane dept-pane--active" id="dept-pmo" role="tabpanel">
            <div class="departments__content">
              <p class="note">Mở rộng quy mô các dự án và hoạt động với khả năng thực thi liên tục 24/7</p>
              <div class="swiper departments__slider" data-slider="departments">
                <div class="swiper-wrapper">
                  
                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-1.avif') }}" />
                          <div class="info-text">
                            <h4>Meeting Scheduler</h4>
                            <p>Tự động kiểm tra và đặt lịch trống của các thành viên</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-3.avif') }}" />
                          <div class="info-text">
                            <h4>Vendor Researcher</h4>
                            <p>So sánh báo giá của mỗi nhà cung cấp</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-2.avif') }}" />
                          <div class="info-text">
                            <h4>Project Monitor</h4>
                            <p>Tự động theo tiến độ các dự án</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-1.avif') }}" />
                          <div class="info-text">
                            <h4>Meeting Scheduler</h4>
                            <p>Tự động kiểm tra và đặt lịch trống của các thành viên</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-3.avif') }}" />
                          <div class="info-text">
                            <h4>Vendor Researcher</h4>
                            <p>So sánh báo giá của mỗi nhà cung cấp</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                  <div class="swiper-slide">
                    <article class="dept-card dept-card--dark">
                      <div class="dept-card__head">
                        <div class="dept-card-info">
                          <img src="{{ asset('images/agent/pmo/pmo-agent-2.avif') }}" />
                          <div class="info-text">
                            <h4>Project Monitor</h4>
                            <p>Tự động theo tiến độ các dự án</p>
                          </div>
                        </div>
                        <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                      </div>
                      <img src="{{ asset('images/agent/pmo/pmo-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                    </article>
                  </div>

                </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- Marketing Tab Content -->
          <div class="dept-pane" id="dept-marketing" role="tabpanel">
              <div class="departments__content">
                <p class="note">Khám phá và cập nhật thông tin thị trường nhanh chóng, không giới hạn</p>
                <div class="swiper departments__slider" data-slider="departments">
                  <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Competitor Researcher</h4>
                              <p>Nghiên cứu những cập nhật mới nhất của đối thủ</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Content Creator</h4>
                              <p>Viết nội dung cho mỗi kênh truyền thông theo từng chiến dịch</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-3.png') }}" />
                            <div class="info-text">
                              <h4>Performance Analyst</h4>
                              <p>Phân tích và đề xuất phân bổ ngân sách phù hợp</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Competitor Researcher</h4>
                              <p>Nghiên cứu những cập nhật mới nhất của đối thủ</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Content Creator</h4>
                              <p>Viết nội dung cho mỗi kênh truyền thông theo từng chiến dịch</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/mkt/marketing-agent-3.png') }}" />
                            <div class="info-text">
                              <h4>Performance Analyst</h4>
                              <p>Phân tích và đề xuất phân bổ ngân sách phù hợp</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/mkt/marketing-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

                  

                  </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- IT Tab Content -->
          <div class="dept-pane" id="dept-it" role="tabpanel">
             <div class="departments__content">
                <p class="note">Tự động phân loại và xử lý chính xác các yêu cầu với quy trình được thiết lập sẵn</p>
                <div class="swiper departments__slider" data-slider="departments">
                  <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Intake & Triage Expert</h4>
                              <p>Tự động xử lý mọi ticket</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Knowledge Expert</h4>
                              <p>Chuyển các yêu cầu thành tài liệu hướng dẫn cho doanh nghiệp</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-3.png') }}" />
                            <div class="info-text">
                              <h4>Incident Detector</h4>
                              <p>Tìm kiếm lỗi của hệ thống</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                     <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Intake & Triage Expert</h4>
                              <p>Tự động xử lý mọi ticket</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Knowledge Expert</h4>
                              <p>Chuyển các yêu cầu thành tài liệu hướng dẫn cho doanh nghiệp</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/it/it-agent-3.png') }}" />
                            <div class="info-text">
                              <h4>Incident Detector</h4>
                              <p>Tìm kiếm lỗi của hệ thống</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/it/it-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>

            
                  

                  </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- Products Tab Content -->
          <div class="dept-pane" id="dept-product" role="tabpanel">
            <div class="departments__content">
                <p class="note">Mở rộng và phát triển các sản phẩm nhanh và chất lượng hơn với nhân sự công nghệ thông minh</p>
                <div class="swiper departments__slider" data-slider="departments">
                  <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Spec Writer</h4>
                              <p>Tự động viết spec sản phẩm</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Sprint Planner</h4>
                              <p>Dựng kế hoạch triển khai nhanh chóng và khả thi</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Bug Prioritizer</h4>
                              <p>Phân loại bug theo mức độ ưu tiên xử lý</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-1.png') }}" />
                            <div class="info-text">
                              <h4>Spec Writer</h4>
                              <p>Tự động viết spec sản phẩm</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Sprint Planner</h4>
                              <p>Dựng kế hoạch triển khai nhanh chóng và khả thi</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/prd/product-agent-2.png') }}" />
                            <div class="info-text">
                              <h4>Bug Prioritizer</h4>
                              <p>Phân loại bug theo mức độ ưu tiên xử lý</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/prd/product-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
           

            
                  

                  </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- Sales Tab Content -->
          <div class="dept-pane" id="dept-sales" role="tabpanel">
           <div class="departments__content">
                <p class="note">Tăng hiệu quả tương tác với khách hàng và cơ hội chốt deal khi hệ thống bán hàng hoạt động liên tục</p>
                <div class="swiper departments__slider" data-slider="departments">
                  <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-1.png') }}" />
                            <div class="info-text">
                              <h4>Transcript Summarizer</h4>
                              <p>Tổng hợp và phân tích các bước tiếp theo sau meeting với khách hàng</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-2.png') }}" />
                            <div class="info-text">
                              <h4>Data Quality Expert</h4>
                              <p>Dọn dẹp data - Làm sạch pipeline</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-3.png') }}" />
                            <div class="info-text">
                              <h4>Deal Risk Tracker</h4>
                              <p>Tự động phân loại và đánh dấu trạng thái lead</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-1.png') }}" />
                            <div class="info-text">
                              <h4>Transcript Summarizer</h4>
                              <p>Tổng hợp và phân tích các bước tiếp theo sau meeting với khách hàng</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-2.png') }}" />
                            <div class="info-text">
                              <h4>Data Quality Expert</h4>
                              <p>Dọn dẹp data - Làm sạch pipeline</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/sales/sales-agent-image-3.png') }}" />
                            <div class="info-text">
                              <h4>Deal Risk Tracker</h4>
                              <p>Tự động phân loại và đánh dấu trạng thái lead</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/sales/sales-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                   

                  </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- HR Tab Content -->
          <div class="dept-pane" id="dept-hr" role="tabpanel">
            <div class="departments__content">
                <p class="note">Tuyển dụng nhanh chóng với hệ thống tự đánh giá và chấm điểm chính xác</p>
                <div class="swiper departments__slider" data-slider="departments">
                  <div class="swiper-wrapper">
                    
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-1.png') }}" />
                            <div class="info-text">
                              <h4>Candidate Sourcer</h4>
                              <p>Tìm kiếm ứng viên nhanh chóng</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-2.png') }}" />
                            <div class="info-text">
                              <h4>Interview Scheduler</h4>
                              <p>Lên lịch toàn bộ cuộc phỏng vấn</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-3.png') }}" />
                            <div class="info-text">
                              <h4>Resume Screener</h4>
                              <p>Chấm điểm ứng viên phù hợp với JD</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-1.png') }}" />
                            <div class="info-text">
                              <h4>Candidate Sourcer</h4>
                              <p>Tìm kiếm ứng viên nhanh chóng</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-1.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-2.png') }}" />
                            <div class="info-text">
                              <h4>Interview Scheduler</h4>
                              <p>Lên lịch toàn bộ cuộc phỏng vấn</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-2.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
                    <div class="swiper-slide">
                      <article class="dept-card dept-card--dark">
                        <div class="dept-card__head">
                          <div class="dept-card-info">
                            <img src="{{ asset('images/agent/hr/hr-agent-tab-3.png') }}" />
                            <div class="info-text">
                              <h4>Resume Screener</h4>
                              <p>Chấm điểm ứng viên phù hợp với JD</p>
                            </div>
                          </div>
                          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                        </div>
                        <img src="{{ asset('images/agent/hr/hr-tab-image-3.avif') }}" alt="" class="dept-card__image" />
                      </article>
                    </div>
               


                  </div>
              </div>

              <div class="departments__nav" aria-label="Điều hướng slider" data-slider-nav="departments">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>
          </div>

          <!-- Agent Tab Content -->
          <div class="dept-pane" id="dept-agent" role="tabpanel">
            <div class="departments__content">
                <p class="note">Hoàn thành mọi công việc với các trợ lý ảo được thiết kế riêng cho nhu cầu của phòng ban, doanh nghiệp</p>
                <article class="dept-card dept-card--dark dept-card-fix">
                  <div class="dept-card__head">
                    <div class="dept-card-info">
                      <img src="{{ asset('images/agent/create-agent-image.png') }}" />
                      <div class="info-text">
                        <h4>Thiết kế nhân sự số cho doanh nghiệp</h4>
                        <!-- <p>Tìm kiếm ứng viên nhanh chóng</p> -->
                      </div>
                    </div>
                    <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                  </div>
                  <video autoplay muted loop playsinline class="dept-card__image">
                    <source src="{{ asset('images/agent/homepage-agents-create-video.mp4') }}" type="video/mp4">
                  </video>
                </article>
              </div>

            </div>
          </div>

        </div>
      </section>


      </section>

      <!-- ============ AI ECOSYSTEM ============ -->
      <section class="ecosystem" id="he-sinh-thai-ai">
        <div class="ecosystem__intro">
          <h2 class="section-title section-title--center animate__animated animate__fadeInUp">
            Hệ sinh thái AI - trợ thủ đắc lực giúp doanh nghiệp tối ưu hiệu
            suất công việc
          </h2>
          <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--primary animate__animated animate__fadeInUp animate__delay-1s" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
        </div>

        <div class="swiper ecosystem__cards" data-slider="ecosystem">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="eco-card eco-card--blue animate__animated animate__fadeInUp\">
                <img src="{{ asset('images/moday_workflows.png') }}" alt="" class="eco-card__icon" />
                <h3>Tự động hóa luồng công việc một cách xuyên suốt và liền mạch</h3>
                <img src="{{ asset('images/md_works.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--sky animate__animated animate__fadeInUp animate__delay-1s\">
                <img src="{{ asset('images/monday_sidekick.png') }}" alt="" class="eco-card__icon" />
                <h3>Thúc đẩy tiến độ công việc với trợ lý AI được tích hợp sẵn</h3>
                <img src="{{ asset('images/md_side.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--cream animate__animated animate__fadeInUp animate__delay-2s\">
                <img src="{{ asset('images/monday_vibe.png') }}" alt="" class="eco-card__icon" />
                <h3>Xây dựng hệ thống phần mềm cho doanh nghiệp trong thời gian ngắn</h3>
                <img src="{{ asset('images/md_vibe.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--lightblue animate__animated animate__fadeInUp animate__delay-3s\">
                <img src="{{ asset('images/monday_agents.png') }}" alt="" class="eco-card__icon" />
                <h3>Cung cấp nguồn lực vô hạn, nâng cao hiệu suất vận hành của tổ chức</h3>
                <img src="{{ asset('images/md_agents.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--pink">
                <img src="{{ asset('images/monday_AI.png') }}" alt="" class="eco-card__icon" />
                <h3>Giải quyết bài toán cốt lõi trong công việc với các tính năng AI mới nhất</h3>
                <img src="{{ asset('images/md_AI.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

              <div class="swiper-slide">
              <article class="eco-card eco-card--blue animate__animated animate__fadeInUp\">
                <img src="{{ asset('images/moday_workflows.png') }}" alt="" class="eco-card__icon" />
                <h3>Tự động hóa luồng công việc một cách xuyên suốt và liền mạch</h3>
                <img src="{{ asset('images/md_works.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--sky animate__animated animate__fadeInUp animate__delay-1s\">
                <img src="{{ asset('images/monday_sidekick.png') }}" alt="" class="eco-card__icon" />
                <h3>Thúc đẩy tiến độ công việc với trợ lý AI được tích hợp sẵn</h3>
                <img src="{{ asset('images/md_side.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--cream animate__animated animate__fadeInUp animate__delay-2s\">
                <img src="{{ asset('images/monday_vibe.png') }}" alt="" class="eco-card__icon" />
                <h3>Xây dựng hệ thống phần mềm cho doanh nghiệp trong thời gian ngắn</h3>
                <img src="{{ asset('images/md_vibe.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--lightblue animate__animated animate__fadeInUp animate__delay-3s\">
                <img src="{{ asset('images/monday_agents.png') }}" alt="" class="eco-card__icon" />
                <h3>Cung cấp nguồn lực vô hạn, nâng cao hiệu suất vận hành của tổ chức</h3>
                <img src="{{ asset('images/md_agents.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="eco-card eco-card--pink">
                <img src="{{ asset('images/monday_AI.png') }}" alt="" class="eco-card__icon" />
                <h3>Giải quyết bài toán cốt lõi trong công việc với các tính năng AI mới nhất</h3>
                <img src="{{ asset('images/md_AI.png') }}" alt="" class="eco-card__bg" />
              </article>
            </div>
          </div>
        </div>

        <div class="ecosystem__nav" aria-label="Điều hướng slider" data-slider-nav="ecosystem">
          <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
            <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
          </button>
          <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
            <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
          </button>
        </div>
      </section>


         <!-- ============ OPERATIONS SOLUTIONS ============ -->
      <section class="operations" id="van-hanh">
        <div class="operations__intro">
          <h2 class="section-title section-title--center animate__animated animate__fadeInUp">
            Hệ sinh thái giải pháp tích hợp AI chuyên sâu<br /> - dễ sử dụng cho mọi phòng ban 
          </h2>
          <p class="section-lead section-lead--center">
            Mỗi giải pháp được thiết kế theo từng bài toán quản trị cụ thể của
            các bộ phận, tích hợp AI để nâng cao hiệu quả, tạo nên một hệ
            thống vận hành liền mạch trên toàn doanh nghiệp.
          </p>
        </div>

        <div class="swiper operations__slider" data-slider="operations">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="op-card op-card--orange">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_service.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Hệ thống hóa quản lý ticket thông minh, xử lý nhanh chóng cùng AI</h3>
                  <p>
                    AI tự động phân loại, ưu tiên và đề xuất hướng xử lý, nâng
                    cao hiệu suất và trải nghiệm dịch vụ
                  </p>
                </div>
                <img src="{{ asset('images/monday_services.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--lavender">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_work_managerment.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Lập kế hoạch, theo dõi và triển khai công việc hiệu quả với AI</h3>
                  <p>
                    AI hỗ trợ tự động hóa quy trình, quản lý tiến độ và giúp
                    đội ngũ vận hành nhanh, linh hoạt hơn
                  </p>
                </div>
                <img src="{{ asset('images/monday_work_managerment.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--green">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_dev.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Tăng tốc phát triển sản phẩm với AI hỗ trợ</h3>
                  <p>
                    AI hỗ trợ quản lý lộ trình, theo dõi tiến độ và tối ưu
                    nguồn lực cho đội ngũ kỹ thuật
                  </p>
                </div>
                <img src="{{ asset('images/monday_dev.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--cyan">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_crm.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Quản lý pipeline bán hàng chặt chẽ với CRM tích hợp AI</h3>
                  <p>
                    AI phân tích dữ liệu khách hàng, tối ưu cơ hội và hỗ trợ
                    dự báo doanh thu chính xác hơn
                  </p>
                </div>
                <img src="{{ asset('images/monday_crm.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

              <div class="swiper-slide">
              <article class="op-card op-card--orange">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_service.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Hệ thống hóa quản lý ticket thông minh, xử lý nhanh chóng cùng AI</h3>
                  <p>
                    AI tự động phân loại, ưu tiên và đề xuất hướng xử lý, nâng
                    cao hiệu suất và trải nghiệm dịch vụ
                  </p>
                </div>
                <img src="{{ asset('images/monday_services.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--lavender">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_work_managerment.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Lập kế hoạch, theo dõi và triển khai công việc hiệu quả với AI</h3>
                  <p>
                    AI hỗ trợ tự động hóa quy trình, quản lý tiến độ và giúp
                    đội ngũ vận hành nhanh, linh hoạt hơn
                  </p>
                </div>
                <img src="{{ asset('images/monday_work_managerment.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--green">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_dev.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Tăng tốc phát triển sản phẩm với AI hỗ trợ</h3>
                  <p>
                    AI hỗ trợ quản lý lộ trình, theo dõi tiến độ và tối ưu
                    nguồn lực cho đội ngũ kỹ thuật
                  </p>
                </div>
                <img src="{{ asset('images/monday_dev.png') }}" alt="" class="op-card__image" />
              </article>
            </div>

            <div class="swiper-slide">
              <article class="op-card op-card--cyan">
                <div class="op-card__head">
                  <img src="{{ asset('images/monday_crm.svg') }}" alt="" class="op-card__icon" />
                  <a href="https://monday.com/?utm_source=Partner&utm_campaign=rikkei&utm_banner=rkd_lead_5" class="btn btn--small" target="_blank" rel="noopener noreferrer">Khám phá thêm</a>
                </div>
                <div class="op-card__body">
                  <h3>Quản lý pipeline bán hàng chặt chẽ với CRM tích hợp AI</h3>
                  <p>
                    AI phân tích dữ liệu khách hàng, tối ưu cơ hội và hỗ trợ
                    dự báo doanh thu chính xác hơn
                  </p>
                </div>
                <img src="{{ asset('images/monday_crm.png') }}" alt="" class="op-card__image" />
              </article>
            </div>
          </div>
        </div>

        <div class="operations__nav" aria-label="Điều hướng slider" data-slider-nav="operations">
          <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
            <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
          </button>
          <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
            <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
          </button>
        </div>
      </section>
    

      <!-- ============ TRUST BAR ============ -->
      <section class="trust">
        <h2 class="trust__title">
          Được tin dùng bởi
          <span class="trust__highlight">+250.000<br /></span>
          doanh nghiệp trên toàn thế giới
        </h2>

        <div class="trust__cta">
          <button type="button" class="btn btn--primary" data-open-form>
            Khám phá các câu chuyện thành công
          </button>
        </div>

        <div class="trust__marquee" aria-label="Khách hàng tiêu biểu">
          <div class="trust__track">
            <div class="trust__logo"><img src="{{ asset('images/partner_canva.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_chobani.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_cloudinary.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_cocacola.png') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_uber.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_universal.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_zippo.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_canva.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_chobani.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_cloudinary.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_cocacola.png') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_uber.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_universal.svg') }}" alt="Khách hàng" /></div>
            <div class="trust__logo"><img src="{{ asset('images/partner_zippo.svg') }}" alt="Khách hàng" /></div>
            
          </div>
        </div>
      </section>

      <!-- ============ PRICING ============ -->
      <section class="pricing" id="bang-gia">
        <div class="pricing__container">
          <h2 class="section-title section-title--center">
            Bảng giá linh hoạt cho mọi quy mô doanh nghiệp
          </h2>

          <nav class="pricing__tabs" role="tablist">
            <button type="button" class="pricing-tab pricing-tab--active" role="tab" data-tab="work">
              <img src="{{ asset('images/monday_ic.svg') }}" />
              Monday
            </button>
            <button type="button" class="pricing-tab" role="tab" data-tab="crm">
              <img src="{{ asset('images/crm_ic.svg') }}" />
              CRM
            </button>
            <button type="button" class="pricing-tab" role="tab" data-tab="dev">
              <img src="{{ asset('images/dev_ic.svg') }}" />
              Dev
            </button>
            <button type="button" class="pricing-tab" role="tab" data-tab="service">
              <img src="{{ asset('images/service_ic.svg') }}" />
              Service
            </button>
          </nav>

          <!-- Work Management Tab -->
          <div class="pricing-pane pricing-pane--active" id="pricing-work" role="tabpanel">
            <div class="pricing_note">TIẾT KIỆM 18% khi mua gói năm</div>
            <div class="pricing__grid swiper" data-slider="pricing">
              <div class="swiper-wrapper">
                <article class="pricing-card swiper-slide">
                  <div class="pricing-card__hero">
                    <h3 class="pricing-card__title">Miễn phí</h3>
                    <p class="pricing-card__offer" style="height: 21px;"></p>
                    <div class="pricing-card__price pricing-card__price--large">
                      <span class="pricing-card__currency">$</span>
                      <span class="pricing-card__amount">0</span>
                      <span class="pricing-card__period">Tối đã 2 người dùng</span>
                    </div>

                    <!-- <p class="pricing-card__offer">Thanh toán hàng năm</p> -->

                    <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                      Nhận tư vấn
                    </a>
                  </div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Phù hợp với nhu cầu quản lý công việc cá nhân</p>
                  </div>
                  <div class="pricing-card__divider"></div>

                  
                  <div class="pricing-card__benefits-section">
                    <h4 class="pricing-card__benefits-title">Gói Miễn phí bao gồm:</h4>
                    <ul class="pricing-card__features">
                      <li>Tối đa 3 bảng quản lý công việc (Boards)</li>
                      <li>Tối đa 3 tài liệu (Docs)</li>
                      <li>200+ templates</li>
                      <li>Tùy biến Board với 8 loại cột</li>
                      <li>Ứng dụng trên thiết bị iOS và Android</li>
                    </ul>
                  </div>
                </article>

                <article class="pricing-card swiper-slide">
                  <div class="pricing-card__hero">
                    <h3 class="pricing-card__title">Basic</h3>

                    <div class="pricing-card__price pricing-card__price--large">
                      <span class="pricing-card__currency">$</span>
                      <span class="pricing-card__amount">9</span>
                      <span class="pricing-card__period">người dùng / tháng</span>
                    </div>

                    <p class="pricing-card__offer">Thanh toán hàng năm</p>

                    <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                      Nhận tư vấn
                    </a>
                  </div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Quản lý toàn bộ công việc của đội nhóm trên một nền tảng</p>
                  </div>
                  <div class="pricing-card__divider"></div>

                  
                  <div class="pricing-card__benefits-section">
                    <h4 class="pricing-card__benefits-title">Bao gồm các tính năng trong gói Standard, cộng thêm:</h4>
                    <ul class="pricing-card__features pricing-card__features_highlight">
                      <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    </ul>
                    <ul class="pricing-card__features">
                      <li>Quyền truy cập ngoài chỉ xem, không chỉnh sửa</li>
                      <li>Tạo các mục (task, project, customer,...) không giới hạn</li>
                      <li>Bộ nhớ 5GB</li>
                      <li>Tạo dashboard dựa trên dữ liệu từ 1 Board</li>
                    </ul>
                  </div>
                </article>

                <article class="pricing-card pricing-card--featured swiper-slide">
                  <div class="pricing-card__badge">Most Popular</div>
                  <div class="pricing-card__hero">
                    <h3 class="pricing-card__title">Standard</h3>

                    <div class="pricing-card__price pricing-card__price--large">
                      <span class="pricing-card__currency">$</span>
                      <span class="pricing-card__amount">12</span>
                      <span class="pricing-card__period">người dùng / tháng</span>
                    </div>

                    <p class="pricing-card__offer">Thanh toán hàng năm</p>

                    <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                      Nhận tư vấn
                    </a>
                  </div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Phối hợp liền mạch, tối ưu hiệu suất làm việc liên phòng ban</p>
                  </div>
                  <div class="pricing-card__divider"></div>

                  
                  <div class="pricing-card__benefits-section">
                    <h4 class="pricing-card__benefits-title">Bao gồm các tính năng trong gói Basic, cộng thêm:</h4>
                    <ul class="pricing-card__features pricing-card__features_highlight">
                      <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                      <li>Trợ lý AI Sidekick (bản dùng thử)</li>
                    </ul>
                    <ul class="pricing-card__features">
                      <li>Theo dõi tiến độ qua chế độ xem dạng Timeline & sơ đồ Gantt</li>
                      <li>Theo dõi công việc qua chế độ xem dạng Lịch</li>
                      <li>Quyền truy cập ngoài có thể chỉnh sửa</li>
                      <li>250 lượt Automation/tháng</li>
                      <li>250 lượt Integration/tháng</li>
                      <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 5 Boards</li>
                    </ul>
                  </div>
                </article>

                <article class="pricing-card pricing-card--highlight swiper-slide">
                  <div class="pricing-card__hero">
                    <h3 class="pricing-card__title">Pro</h3>

                    <div class="pricing-card__price pricing-card__price--large">
                      <span class="pricing-card__currency">$</span>
                      <span class="pricing-card__amount">19</span>
                      <span class="pricing-card__period">người dùng / tháng</span>
                    </div>

                    <p class="pricing-card__offer">Thanh toán hàng năm</p>

                    <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                      Nhận tư vấn
                    </a>
                  </div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Tinh gọn và chuẩn hóa các quy trình phức tạp ở quy mô lớn</p>
                  </div>
                  <div class="pricing-card__divider"></div>

                  
                  <div class="pricing-card__benefits-section">
                    <h4 class="pricing-card__benefits-title">Bao gồm các tính năng trong gói Standard, cộng thêm:</h4>
                    <ul class="pricing-card__features pricing-card__features_highlight">
                      <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                      <li>Trợ lý AI Sidekick (bản Lite)</li>
                    </ul>
                    <ul class="pricing-card__features">
                      <li>Giới hạn quyền truy cập cho một số người dùng nhất định (Private Boards & Docs)</li>
                      <li>Biểu đồ trực quan hóa dữ liệu</li>
                      <li>Theo dõi & phân bổ thời gian cho mỗi đầu việc</li>
                      <li>Cột tính theo công thức (Formula column)</li>
                      <li>25000 lượt Automation/tháng</li>
                      <li>25000 lượt Integration/tháng</li>
                      <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 20 Boards</li>
                    </ul>
                  </div>
                </article>

                <article class="pricing-card swiper-slide">
                  <div class="pricing-card__hero">
                    <h3 class="pricing-card__title">Enterprise</h3>

                    <div class="pricing-card__price pricing-card__price--large">
                      <!-- <span class="pricing-card__currency">$</span>
                      <span class="pricing-card__amount">19</span>
                      <span class="pricing-card__period">người dùng / tháng</span> -->
                    </div>

                  <div class="priching-card__icon"><img src="{{ asset('images/ultimate.svg') }}" alt="" /></div>
                    <div class="pricing-card__credits">
                      <p class="pricing-card__credits-amount">Liên hệ Rikkei Digital để Nhận tư vấn tối ưu cho doanh nghiệp</p>
                    </div>
                    <a href="" class="btn btn--primary-border" target="_blank" rel="noopener noreferrer" target="_blank" rel="noopener noreferrer" class="btn btn--primary pricing-card__cta">
                      Nhận tư vấn
                    </a>
                  </div>
                
                  <div class="pricing-card__divider"></div>
                  <div class="pricing_card_enterprise_ai">
                    <div class="enterprise_ai__header">
                      <span class="enterprise_ai__icon"><img src="{{ asset('images/monday-ai.png') }}" /></span>
                      <h3 class="enterprise_ai__title">Gói Enterprise AI</h3>
                    </div>
                    <p class="enterprise_ai__desc">
                      Điều phối toàn bộ AI trong Monday thành một hệ thống tối ưu riêng cho doanh nghiệp.
                    </p>
                    <p class="enterprise_ai__subtitle">Tổng hòa sức mạnh của</p>
                    <div class="enterprise_ai__products">
                      <div class="enterprise_ai__product">
                        <div class="enterprise_ai__product-icon"><img src="{{ asset('images/vibe_footer.svg') }}" /></div>
                        <p>Monday <br/><span>vibe</span></p>
                      </div>
                      <div class="enterprise_ai__product">
                        <div class="enterprise_ai__product-icon"><img src="{{ asset('images/sidekick_footer.svg') }}" /></div>
                        <p>Monday <br/><span>sidekick</span></p>
                      </div>
                      <div class="enterprise_ai__product">
                        <div class="enterprise_ai__product-icon"><img src="{{ asset('images/sidekick_footer.svg') }}" /></div>
                        <p>Monday <br/><span>AI credits</span></p>
                      </div>
                    </div>
                  </div>
                  <div class="pricing-card__divider"></div>
                  <div class="pricing-card__benefits-section">
                    <h4 class="pricing-card__benefits-title">Bao gồm các tính năng trong gói Pro, cộng thêm:</h4>
                    <ul class="pricing-card__features pricing-card__features_highlight">
                      <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                      <li>AI Sidekick (bản Plus)</li>
                    </ul>
                    <ul class="pricing-card__features">
                      <li>Quản lý danh mục dự án (Portfolio) tích hợp AI</li>
                      <li>Quản lý & phân bổ nguồn lực</li>
                      <li>250000 lượt Automation và tích hợp nền tảng/tháng</li>
                      <li>Phân quyền linh hoạt nhiều cấp</li>
                      <li>Bảo mật & kiểm soát người dùng nâng cao</li>
                      <li>Báo cáo & phân tích dữ liệu chuyên sâu</li>
                      <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 50 Boards</li>
                    </ul>
                  </div>
                </article>

              </div>
              <div class="pricing__nav">
                <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
                <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                  <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
                </button>
              </div>
            </div>


          </div>

          <!-- CRM Tab -->
          <div class="pricing-pane" id="pricing-crm" role="tabpanel">
            <div class="pricing_note">TIẾT KIỆM 33% khi mua gói năm</div>
             <div class="pricing__grid swiper" data-slider="pricing">
              <div class="swiper-wrapper">
             

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Basic</h3>
                  <p class="pricing-card__offer" style=" min-height: 63px;">Dành cho cá nhân và doanh nghiệp nhỏ mới bắt đầu triển khai CRM.</p>
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">12</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">MONDAY AI</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                  </ul>
                  <h4 class="pricing-card__benefits-title">HẠN MỨC</h4>
                  <ul class="pricing-card__features">
                    
                    <li>1.000 liên hệ & giao dịch đang hoạt động</li>
                    <li>1 dashboard tùy chỉnh</li>
                    <li>5 cột mỗi Board</li>
                    <li>20 báo giá & hóa đơn /tháng</li>
                    <li>1 không gian làm việc (workspace)</li>
                  </ul>

                  <h4 class="pricing-card__benefits-title">NÂNG CAO</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Trung tâm liên lạc tập trung</li>
                    <li>Ứng dụng trên thiết bị iOS và Android</li>
                  </ul>
                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Standard</h3>
                  <p class="pricing-card__offer">Dành cho các doanh nghiệp đang phát triển, cần bộ công cụ CRM thiết yếu để vận hành hiệu quả.</p>
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">17</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">MONDAY AI</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                    <li>AI Notetaker cho cuộc họp</li>
                  </ul>
                  <h4 class="pricing-card__benefits-title">HẠN MỨC</h4>
                  <ul class="pricing-card__features">
                    
                    <li>10.000 liên hệ & giao dịch đang hoạt động</li>
                    <li>5 dashboard tùy chỉnh</li>
                    <li>5 cột mỗi Board</li>
                    <li>15 cột mỗi Board</li>
                    <li>50 báo giá & hóa đơn /tháng</li>
                    <li>3 không gian làm việc (workspace)</li>
                    <li>250 lượt Automation /tháng</li>
                  </ul>

                  <h4 class="pricing-card__benefits-title">NÂNG CAO</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Trung tâm liên lạc tập trung</li>
                    <li>Ứng dụng trên thiết bị iOS và Android</li>
                  </ul>
                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Pro</h3>
                  <p class="pricing-card__offer">Dành cho các doanh nghiệp tăng trưởng nhanh, sẵn sàng mở rộng quy trình với các công cụ nâng cao.</p>
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">28</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">MONDAY AI</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                    <li>AI Notetaker cho cuộc họp</li>
                  </ul>
                  <h4 class="pricing-card__benefits-title">HẠN MỨC</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Không giới hạn liên hệ & giao dịch</li>
                    <li>50 dashboard tùy chỉnh</li>
                    <li>75 cột mỗi Board</li>
                    <li>15 cột mỗi Board</li>
                    <li>250 báo giá & hóa đơn /tháng</li>
                    <li>15 không gian làm việc (workspace)</li>
                    <li>250 lượt Automation /tháng</li>
                  </ul>

                  <h4 class="pricing-card__benefits-title">NÂNG CAO</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Trung tâm liên lạc tập trung</li>
                    <li>Ứng dụng trên thiết bị iOS và Android</li>
                    <li> Gửi email hàng loạt</li>
                    <li>Gửi chuỗi email</li>
                  </ul>
                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Ultimate</h3>
                  <div class="priching-card__icon"><img src="{{ asset('images/ultimate.svg') }}" alt="" /></div>
                  <p class="pricing-card__offer">Dành cho doanh nghiệp quy mô lớn, có quy trình phức tạp và nhu cầu quản trị chuyên biệt.</p>
                  <!-- <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">28</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div> -->

                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Liên hệ Rikkei Digital để Nhận tư vấn tối ưu cho doanh nghiệp</p>
                  </div>
                   <a href="" class="btn btn--primary-border" target="_blank" rel="noopener noreferrer" target="_blank" rel="noopener noreferrer" class="btn btn--primary pricing-card__cta">
                    Nhận tư vấn
                  </a>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">MONDAY AI</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                    <li>AI Notetaker cho cuộc họp</li>
                  </ul>
                  <h4 class="pricing-card__benefits-title">HẠN MỨC</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Không giới hạn liên hệ & giao dịch</li>
                    <li>Không giới hạn dashboard</li>
                    <li>Không giới hạn cột mỗi Board</li>
                    <li>Không giới hạn báo giá & hóa đơn</li>
                    <li>Không giới hạn không gian làm việc (workspace)</li>
                    <li>Tự động hóa quy mô lớn</li>
                  </ul>

                  <h4 class="pricing-card__benefits-title">NÂNG CAO</h4>
                  <ul class="pricing-card__features">
                    
                    <li>Bảo mật & quản trị nâng cao</li>
                    <li>Phân quyền đa cấp</li>
                    <li>Tuân thủ HIPAA</li>
                    <li>Quy tắc log nâng cao <span>[Sắp ra mắt]</span></li>
                  </ul>

                  <h4 class="pricing-card__benefits-title">Bảo mật & kiểm soát cấp doanh nghiệp</h4>
                   <div class="enterprise_ai__products">
                    <div class="enterprise_ai__product">
                      <div class="enterprise_ai__product-icon"><img src="{{ asset('images/hippa-logo.png') }}" /></div>
                     
                    </div>
                    <div class="enterprise_ai__product">
                      <div class="enterprise_ai__product-icon"><img src="{{ asset('images/soc.png') }}" /></div>
                    </div>
                  </div>
                </div>
              </article>

 
             </div>
            <div class="pricing__nav">
              <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
              <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
            </div>
            </div>


          </div>

          <!-- Dev Tab -->
          <div class="pricing-pane" id="pricing-dev" role="tabpanel">
            <div class="pricing_note">TIẾT KIỆM 18% khi mua gói năm</div>
            <div class="pricing__grid swiper" data-slider="pricing">
              <div class="swiper-wrapper">
             

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Basic</h3>
                  
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">9</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                  
                </div>
                <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Lập kế hoạch và quản lý quy trình Scrum của đội nhóm.</p>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gói Basic bao gồm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                  </ul>
                  <ul class="pricing-card__features">
                    
                    <li>Wiki & tài liệu</li>
                    <li>Quyền truy cập ngoài chỉ xem, không chỉnh sửa</li>
                    <li>Tạo các mục (task, project, customer,...) không giới hạn</li>
                    <li>Templates chuyên dụng cho dev</li>
                    <li>Tạo dashboard dựa trên dữ liệu từ 1 Board</li>
                    <li>Ứng dụng trên thiết bị iOS và Android</li>
                    <li>Lập kế hoạch phân bổ nguồn lực <span>[Mới]</span></li>
                    <li>Họp nhóm hàng ngày (Stand up) <span>[Mới]</span></li>
                    <li>AI tóm tắt sprint <span>[Mới]</span></li>
                  </ul>

                 
                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Standard</h3>
                  
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">12</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                  
                </div>
                <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Dành cho các doanh nghiệp đang phát triển, cần bộ công cụ CRM thiết yếu để vận hành hiệu quả.</p>
                </div>
               
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gồm các tính năng trong gói Basic, cộng thêm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                  </ul>
                  
                  <ul class="pricing-card__features">
                    
                    <li>Theo dõi tiến độ qua chế độ xem dạng Timeline & sơ đồ Gantt</li>
                    <li>Quyền truy cập ngoài có thể chỉnh sửa</li>
                    <li>5 cột mỗi Board</li>
                    <li>Quản lý sprint</li>
                    <li>Lập roadmap trực quan</li>
                    <li>Tích hợp GitHub</li>
                    <li>250 lượt Automation/tháng</li>
                    <li>250 lượt Integration/tháng</li>
                    <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 5 Boards</li>
                  </ul>


                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Pro</h3>
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">20</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                </div>
                 <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Phối hợp & báo cáo hiệu quả trên lộ trình phát triển sản phẩm toàn diện.</p>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gồm các tính năng trong gói Standard, cộng thêm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                    
                  </ul>
                  <ul class="pricing-card__features">
                    
                    <li> Phân cấp công việc <span>[Mới]</span></li>
                    <li>Private Boards</li>
                    <li>Theo dõi & phân bổ thời gian cho mỗi đầu việc</li>
                    <li>Báo cáo Agile</li>
                    <li>Lộ trình đa nhóm</li>
                    <li>Quản lý phản hồi & yêu cầu khách hàng</li>
                    <li>25000 lượt Automation/tháng</li>
                    <li>25000 lượt Integration/tháng</li>
                    <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 20 Boards</li>
                  </ul>

                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Enterprise</h3>
                  <div class="priching-card__icon"><img src="{{ asset('images/ultimate.svg') }}" alt="" /></div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Liên hệ Rikkei Digital để Nhận tư vấn tối ưu cho doanh nghiệp</p>
                  </div>
                  <a href="" class="btn btn--primary-border" target="_blank" rel="noopener noreferrer" target="_blank" rel="noopener noreferrer" class="btn btn--primary pricing-card__cta">
                    Nhận tư vấn
                  </a>
                </div>
                <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Tăng cường phân tích dữ liệu và kiểm soát bảo mật ở quy mô lớn.</p>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gồm các tính năng trong gói Pro, cộng thêm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                  
                  </ul>
                  <ul class="pricing-card__features">
                    
                    <li>Tự động hóa & tích hợp quy mô doanh nghiệp</li>
                    <li>Bảo mật & kiểm soát người dùng nâng cao</li>
                    <li>Báo cáo & phân tích dữ liệu chuyên sâu</li>
                    <li>Phân quyền linh hoạt nhiều cấp</li>
                    <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 50 Boards</li>
                  </ul>

                </div>
              </article>


             </div>
            <div class="pricing__nav">
              <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
              <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
            </div>
            </div>


          </div>

          <!-- Service Tab -->
          <div class="pricing-pane" id="pricing-service" role="tabpanel">
            <div class="pricing_note">TIẾT KIỆM 18% khi mua gói năm</div>
             <div class="pricing__grid swiper" data-slider="pricing">
              <div class="swiper-wrapper">
             

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Standard</h3>
                  
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">31</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                  
                </div>
                <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Tự động hóa vận hành dịch vụ, phối hợp đội nhóm hiệu quả hơn.</p>
                </div>
               
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gói Standard bao gồm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                  </ul>
                  
                  <ul class="pricing-card__features">
                    
                    <li>Số lượng ticket không giới hạn</li>
                    <li>Nhận ticket qua email và WorkForms</li>
                    <li>Tích hợp email 2 chiều với Gmail & Outlook</li>
                    <li>1 email server (monday-inbox) host trên monday.com</li>
                    <li>AI Ticket Triage cho 1 bảng</li>
                    <li>Customer Portal - giới hạn 10 người dùng</li>
                    <li>Tạo dashboard dựa trên dữ liệu từ 1 Board</li>
                  </ul>


                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Pro</h3>
                  <div class="pricing-card__price pricing-card__price--large">
                    <span class="pricing-card__currency">$</span>
                    <span class="pricing-card__amount">45</span>
                    <span class="pricing-card__period">người dùng / tháng</span>
                  </div>

                  <p class="pricing-card__offer">Thanh toán hàng năm</p>

                  <a href="" class="btn btn--primary" class="btn btn--primary pricing-card__cta" data-open-form>
                    Nhận tư vấn
                  </a>
                </div>
                 <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Theo dõi và khai thác insight từ toàn bộ hoạt động vận hành dịch vụ.</p>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gồm các tính năng trong gói Standard, cộng thêm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                    
                  </ul>
                  <ul class="pricing-card__features">
                    
                    <li>Phản hồi tự động trên mọi kênh</li>
                    <li>AI Ticket Triage cho 3 bảng</li>
                    <li>Server email tùy chỉnh</li>
                    <li>Customer Portal - giới hạn 100 người dùng</li>
                    <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 20 Boards</li>
                  </ul>

                </div>
              </article>

              <article class="pricing-card swiper-slide">
                 <div class="pricing-card__hero">
                  <h3 class="pricing-card__title">Enterprise</h3>
                  <div class="priching-card__icon"><img src="{{ asset('images/ultimate.svg') }}" alt="" /></div>
                  <div class="pricing-card__credits">
                    <p class="pricing-card__credits-amount">Liên hệ Rikkei Digital để Nhận tư vấn tối ưu cho doanh nghiệp</p>
                  </div>
                  <a href="" class="btn btn--primary-border" target="_blank" rel="noopener noreferrer" target="_blank" rel="noopener noreferrer" class="btn btn--primary pricing-card__cta">
                    Nhận tư vấn
                  </a>
                </div>
                <div class="pricing-card__credits">
                  <p class="pricing-card__credits-amount">Nâng cấp quản lý vận hành dịch vụ quy mô lớn với các tính năng chuyên biệt.</p>
                </div>
               
                <div class="pricing-card__divider"></div>

                
                <div class="pricing-card__benefits-section">
                  <h4 class="pricing-card__benefits-title">Gồm các tính năng trong gói Pro, cộng thêm:</h4>
                   <ul class="pricing-card__features pricing-card__features_highlight">
                    <li>Hạn mức sử dụng các tính năng AI (AI Credits)</li>
                    <li>Trợ lý AI Sidekick (bản Lite)</li>
                  
                  </ul>
                  <ul class="pricing-card__features">
                    <li>AI Ticket Triage cho không giới hạn số bảng</li>
                    <li>Số lượng server email tùy chỉnh</li>
                    <li>Customer Portal – số lượng người dùng không giới hạn</li>
                    <li>250000 lượt Automation và tích hợp nền tảng/tháng</li>
                    <li>Bảo mật & kiểm soát người dùng nâng cao</li>
                    <li>Phân quyền linh hoạt nhiều cấp</li>
                    <li>Tuân thủ HIPAA</li>
                    <li>Tạo dashboard dựa trên dữ liệu tổng hợp từ 50 Boards</li>
                  </ul>

                </div>
              </article>


             </div>
            <div class="pricing__nav">
              <button type="button" class="nav-arrow" aria-label="Trước" data-direction="prev">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
              <button type="button" class="nav-arrow nav-arrow--right" aria-label="Sau" data-direction="next">
                <img src="{{ asset('images/arrow-left.svg') }}" alt="" />
              </button>
            </div>
            </div>


          </div>
        </div>
      </section>

      <!-- ============ FINAL CTA ============ -->
      <section class="final-cta" id="lien-he">
        <div class="final-cta__container">
          <div class="final-cta__content">
            <div class="final-cta__logos">
             
              <img
                src="{{ asset('images/RD_logo.svg') }}"
                alt="Rikkei Digital"
                class="final-cta__logo"
              />
               <img class="authorized_logo" src="{{ asset('images/monday_partner.svg') }}" />
            </div>
            <h2 class="final-cta__title">
              Chuyên gia đồng hành số hóa<br /> vận hành doanh nghiệp
              trong<br /> kỷ nguyên AI
            </h2>
            <p class="final-cta__lead">
              Bắt đầu hành trình bứt phá với sự sáng tạo và tăng trưởng
              cùng Rikkei Digital ngay hôm nay!
            </p>
          </div>
          <form class="contact-form" data-contact-form novalidate action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="form-grid">
              <div class="form-field">
                <label for="cf-name-final">
                  Họ và tên <span class="form-field__required">*</span>
                </label>
                <input
                  id="cf-name-final"
                  name="fullName"
                  type="text"
                  placeholder="Nhập họ và tên"
                  required
                />
              </div>

              <div class="form-field">
                <label for="cf-phone-final">
                  Số điện thoại <span class="form-field__required">*</span>
                </label>
                <input
                  id="cf-phone-final"
                  name="phone"
                  type="tel"
                  placeholder="+84"
                  required
                />
              </div>

              <div class="form-field">
                <label for="cf-email-final">Email</label>
                <input
                  id="cf-email-final"
                  name="email"
                  type="email"
                  placeholder="example@company.com"
                />
              </div>

              <div class="form-field">
                <label for="cf-company-final">
                  Đơn vị công tác <span class="form-field__required">*</span>
                </label>
                <input
                  id="cf-company-final"
                  name="company"
                  type="text"
                  placeholder="Company name"
                  required
                />
              </div>

              <div class="form-field">
                <label for="cf-size-final">Quy mô nhân sự</label>
                <select id="cf-size-final" name="size">
                  <option value="1-20">1 - 20 người</option>
                  <option value="21-50">21 - 50 người</option>
                  <option value="51-200">51 - 200 người</option>
                  <option value="201-500">201 - 500 người</option>
                  <option value="500+">Trên 500 người</option>
                </select>
              </div>

              <div class="form-field">
                <label for="cf-role-final">Vị trí công việc</label>
                <select id="cf-role-final" name="role">
                  <option value="" disabled selected>
                    Lựa chọn vị trí công việc
                  </option>
                  <option value="ceo">CEO / Founder</option>
                  <option value="manager">Quản lý</option>
                  <option value="pmo">PMO / Operations</option>
                  <option value="it">IT / Technical</option>
                  <option value="hr">HR</option>
                  <option value="other">Khác</option>
                </select>
              </div>

              <div class="form-field form-field--full">
                <label for="cf-message-final">Lời nhắn</label>
                <textarea
                  id="cf-message-final"
                  name="message"
                  rows="4"
                  placeholder="Nhập nội dung lời nhắn"
                ></textarea>
              </div>
            </div>

            <button type="submit" class="btn btn--primary contact-form__submit">
              Gửi yêu cầu tư vấn
            </button>
          </form>
        </div>
      </section>

      <!-- ============ FOOTER ============ -->
      <footer class="site-footer">
        <div class="site-footer__inner">
          <div class="site-footer__brand">
            <img src="{{ asset('images/Group-2.svg') }}" alt="Rikkei Digital">
          </div>

          <!-- <nav class="site-footer__cols" aria-label="Liên kết chân trang">
            <div class="footer-col">
              <h4>Dịch vụ</h4>
              <ul>
                <li><a href="#">Phát triển sản phẩm</a></li>
                <li><a href="#">Tư vấn và triển khai Giải pháp</a></li>
              </ul>
            </div>
            <div class="footer-col">
              <h4>Lĩnh vực</h4>
              <ul>
                <li><a href="#">Logistics</a></li>
                <li><a href="#">Bán lẻ</a></li>
                <li><a href="#">Sản xuất - công nghiệp</a></li>
                <li><a href="#">Tài chính</a></li>
              </ul>
            </div>
            <div class="footer-col">
              <h4>Tài nguyên</h4>
              <ul>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Ebooks &amp; Whitepapers</a></li>
                <li><a href="#">Tin tức &amp; Sự kiện</a></li>
              </ul>
            </div>
            <div class="footer-col">
              <h4>Case study</h4>
            </div>
          </nav> -->

          <div class="site-footer__contact">
            <address>
              Trụ sở: Tầng 21, tòa nhà Handico, Phạm Hùng, Nam Từ Liêm, Hà Nội<br>
              Hotline: 0966.387.353 (Ms Lucy)<br>
              <a href="mailto:contact@digitalworkplace.vn">
                Email: contact@digitalworkplace.vn
              </a>
            </address>

            <ul class="site-footer__social" aria-label="Mạng xã hội">
              <li>
                <a href="#" aria-label="Facebook">
                  <img src="{{ asset('images/Communication-Elements.svg') }}" alt="">
                </a>
              </li>
              <li>
                <a href="#" aria-label="LinkedIn">
                  <img src="{{ asset('images/Channel-Resources.svg') }}" alt="">
                </a>
              </li>
              <li>
                <a href="#" aria-label="YouTube">
                  <img src="{{ asset('images/Communication-Elements1.svg') }}" alt="">
                </a>
              </li>
            </ul>
          </div>

          <div class="site-footer__bottom">
            <p>Copyright 2026 © Rikkei Digital. All Rights Reserved.</p>
            <p>
              Privacy Policy/ Handling of Personal Information/ Matters Concerning
              Retained Personal Data/ Security Policy
            </p>
          </div>
        </div>
      </footer>
    </div>

    <!-- ============ MOBILE DRAWER ============ -->
    <div
      class="drawer-overlay"
      data-drawer-overlay
      hidden
      aria-hidden="true"
    ></div>
    <aside
      id="mobile-drawer"
      class="drawer"
      aria-hidden="true"
      hidden
    >
      <div class="drawer__head">
        <img src="{{ asset('images/RD_logo.svg') }}" alt="Rikkei Digital" class="drawer__logo" />
        <button
          type="button"
          class="drawer__close"
          aria-label="Đóng menu"
          data-action="close-drawer"
        >
          &times;
        </button>
      </div>

      <nav class="drawer__nav" aria-label="Menu chính">
        <ul>
          <li><a href="#dong-hanh" data-nav-link>Đồng hành</a></li>
          <li><a href="#van-hanh" data-nav-link>Vận hành</a></li>
          <li><a href="#giai-phap" data-nav-link>Giải pháp</a></li>
          <li><a href="#he-sinh-thai-ai" data-nav-link>Hệ sinh thái AI</a></li>
          <li><a href="#trien-khai" data-nav-link>Triển khai</a></li>
        </ul>
      </nav>

      <div class="drawer__cta">
        <button type="button" class="btn btn--primary" data-open-form>
          Đặt lịch tư vấn
        </button>
      </div>
    </aside>

    <!-- ============ CONTACT MODAL ============ -->
    <div
      class="modal"
      id="contact-modal"
      data-modal
      role="dialog"
      aria-modal="true"
      aria-labelledby="modal-title"
      hidden
    >
      <div class="modal__overlay" data-action="close-modal"></div>
      <div class="modal__dialog" role="document">
        <button
          type="button"
          class="modal__close"
          aria-label="Đóng"
          data-action="close-modal"
        >
          &times;
        </button>

        <header class="modal__header">
          <h2 id="modal-title" class="modal__title">Tư vấn liên hệ</h2>
          <p class="modal__subtitle">
            Vui lòng điền đầy đủ thông tin để Rikkei Digital hỗ trợ yêu cầu và
            hợp tác nhanh nhất.
          </p>
        </header>

        <form class="contact-form" data-contact-form novalidate>
          <div class="form-grid">
            <div class="form-field">
              <label for="cf-name">
                Họ và tên <span class="form-field__required">*</span>
              </label>
              <input
                id="cf-name"
                name="fullName"
                type="text"
                placeholder="Nhập họ và tên"
                required
              />
            </div>

            <div class="form-field">
              <label for="cf-phone">
                Số điện thoại <span class="form-field__required">*</span>
              </label>
              <input
                id="cf-phone"
                name="phone"
                type="tel"
                placeholder="+84"
                required
              />
            </div>

            <div class="form-field">
              <label for="cf-email">Email</label>
              <input
                id="cf-email"
                name="email"
                type="email"
                placeholder="example@company.com"
              />
            </div>

            <div class="form-field">
              <label for="cf-company">
                Đơn vị công tác <span class="form-field__required">*</span>
              </label>
              <input
                id="cf-company"
                name="company"
                type="text"
                placeholder="Company name"
                required
              />
            </div>

            <div class="form-field">
              <label for="cf-size">Quy mô nhân sự</label>
              <select id="cf-size" name="size">
                <option value="1-20">1 - 20 người</option>
                <option value="21-50">21 - 50 người</option>
                <option value="51-200">51 - 200 người</option>
                <option value="201-500">201 - 500 người</option>
                <option value="500+">Trên 500 người</option>
              </select>
            </div>

            <div class="form-field">
              <label for="cf-role">Vị trí công việc</label>
              <select id="cf-role" name="role">
                <option value="" disabled selected>
                  Lựa chọn vị trí công việc
                </option>
                <option value="ceo">CEO / Founder</option>
                <option value="manager">Quản lý</option>
                <option value="pmo">PMO / Operations</option>
                <option value="it">IT / Technical</option>
                <option value="hr">HR</option>
                <option value="other">Khác</option>
              </select>
            </div>

            <div class="form-field form-field--full">
              <label for="cf-message">Lời nhắn</label>
              <textarea
                id="cf-message"
                name="message"
                rows="4"
                placeholder="Nhập nội dung lời nhắn"
              ></textarea>
            </div>
          </div>

          <button type="submit" class="btn btn--primary contact-form__submit">
            Gửi yêu cầu tư vấn
          </button>
        </form>

        <footer class="modal__footer">
          <p class="modal__footer-title">Hoặc liên hệ qua</p>
          <div class="modal__contacts">
            <a href="mailto:contact@digitalworkplace.vn" class="modal__contact">
              <span class="modal__contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6">
                  <rect x="3" y="5" width="18" height="14" rx="2"/>
                  <path d="M3 7l9 6 9-6"/>
                </svg>
              </span>
              contact@digitalworkplace.vn
            </a>
            <a href="tel:0966387353" class="modal__contact">
              <span class="modal__contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/>
                </svg>
              </span>
              0966.387.353 (Ms. Lucy)
            </a>
          </div>
        </footer>
      </div>
    </div>

    {{-- Google reCAPTCHA v3 - load with callback --}}
    <script>
      // Biến global để track khi reCAPTCHA sẵn sàng
      window.recaptchaReady = false;
      window.recaptchaSiteKey = '{{ config('services.recaptcha.site_key') }}';

      function onRecaptchaLoad() {
        window.recaptchaReady = true;
        console.log('reCAPTCHA loaded and ready');
      }
    </script>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}&onload=onRecaptchaLoad" async defer></script>

    <script src="{{ asset('js/custom.js') }}"></script>

  </body>
</html>
