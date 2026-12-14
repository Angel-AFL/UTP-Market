<!--------------- blog-tittle-section---------------->
<section class="blog about-blog">
    <div class="container">
        <div class="blog-bradcrum">
            <span><a href="/">Home</a></span>
            <span class="devider">/</span>
            <span><a href="#">Dashboard</a></span>
        </div>
        <div class="blog-heading about-heading">
            <h1 class="heading">User Dashboard</h1>
        </div>
    </div>
</section>
<!--------------- blog-tittle-section-end---------------->


    <!---------------user-profile-section---------------->
    <section class="user-profile footer-padding">
        <div class="container">
            <div class="user-profile-section">
                <div class="dashboard-heading ">
                    <h5 class="dashboard-title">Change Password</h5>
                    <div class="dashboard-switch">
                        <span class="text">Switch Dashboard</span>
                        <span onclick="switchDashboard()" class="switch-icon"></span>
                    </div>
                </div>
                <div class="user-dashboard">
                    <div class="nav nav-item nav-pills  me-3" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">

                        <!-- nav-buttons -->
                        <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"
                            aria-selected="true">
                            <span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.21258 4.98254C9.21258 6.17687 9.20926 7.37119 9.21391 8.56552C9.21723 9.41928 9.69987 9.9079 10.5483 9.90989C12.2512 9.91454 13.9547 9.91454 15.6576 9.90989C16.5007 9.9079 16.9966 9.40799 16.9979 8.56751C16.9999 6.16757 16.9999 3.76763 16.9979 1.36835C16.9973 0.508624 16.4961 0.00340804 15.6423 0.00274416C13.9613 0.000752505 12.2804 0.00141639 10.5994 0.00274416C9.69722 0.00340804 9.2159 0.488044 9.21391 1.40022C9.21059 2.59388 9.21258 3.78821 9.21258 4.98254ZM7.78722 12.0522C7.78722 10.8579 7.78921 9.66359 7.78656 8.46926C7.78456 7.57036 7.31122 7.09104 6.42028 7.08971C4.73933 7.08639 3.05837 7.08705 1.37742 7.08971C0.489805 7.09104 0.00251398 7.57965 0.0018501 8.46395C0.000522332 10.8526 0.000522332 13.2413 0.0018501 15.6299C0.00251398 16.4896 0.503747 16.9969 1.35551 16.9982C3.04775 17.0002 4.73933 17.0002 6.43157 16.9982C7.2913 16.9969 7.78257 16.5036 7.78589 15.6359C7.78988 14.4409 7.78722 13.2466 7.78722 12.0522ZM3.89022 5.66236C4.75261 5.66236 5.61499 5.66767 6.47738 5.66103C7.28665 5.65439 7.77925 5.16444 7.78523 4.35782C7.79253 3.34075 7.79253 2.32302 7.78523 1.30595C7.77925 0.505968 7.27337 0.00473581 6.47339 0.00274416C4.75924 -0.00123915 3.04576 -0.000575264 1.33161 0.00274416C0.519016 0.00407193 0.00516952 0.516591 0.00251398 1.32719C-0.00146932 2.32236 -0.000141552 3.31752 0.00251398 4.31268C0.00450564 5.15648 0.49578 5.65638 1.33626 5.66169C2.18736 5.667 3.03846 5.66236 3.89022 5.66236ZM13.1083 11.3372C12.2459 11.3372 11.3835 11.3319 10.5211 11.3386C9.71248 11.3452 9.21988 11.8358 9.21457 12.6431C9.20793 13.6602 9.20727 14.6779 9.21457 15.695C9.22055 16.493 9.72908 16.9955 10.5271 16.9969C12.2412 17.0008 13.9547 17.0002 15.6689 16.9969C16.4801 16.9955 16.994 16.481 16.9973 15.6704C17.0013 14.6752 16.9999 13.6801 16.9973 12.6849C16.9953 11.8418 16.502 11.3425 15.6622 11.3379C14.8111 11.3333 13.9594 11.3372 13.1083 11.3372Z" />
                                    <path
                                        d="M9.21223 4.98269C9.21223 3.78837 9.21024 2.59404 9.2129 1.39971C9.21489 0.487533 9.69621 0.00289744 10.5984 0.00223355C12.2794 0.000905786 13.9603 0.000241902 15.6413 0.00223355C16.495 0.00356132 16.9963 0.508777 16.9969 1.36784C16.9983 3.76778 16.9989 6.16773 16.9969 8.567C16.9963 9.40748 16.5004 9.90739 15.6566 9.90938C13.9537 9.91402 12.2502 9.91402 10.5473 9.90938C9.69886 9.90672 9.21622 9.41877 9.2129 8.56501C9.20891 7.37135 9.21223 6.17702 9.21223 4.98269Z" />
                                    <path
                                        d="M7.78832 12.0524C7.78832 13.2467 7.79098 14.441 7.78699 15.6353C7.78434 16.503 7.2924 16.9963 6.43267 16.9976C4.74043 16.9996 3.04885 16.9996 1.35661 16.9976C0.504845 16.9963 0.00361284 16.4891 0.00294895 15.6294C0.00162118 13.2407 0.00162118 10.8521 0.00294895 8.4634C0.00361284 7.57911 0.490904 7.09115 1.37852 7.08916C3.05947 7.08651 4.74043 7.08584 6.42138 7.08916C7.31231 7.09115 7.785 7.56981 7.78766 8.46871C7.79031 9.6637 7.78832 10.858 7.78832 12.0524Z" />
                                    <path
                                        d="M3.89062 5.6621C3.03952 5.6621 2.18775 5.66609 1.33665 5.66077C0.496177 5.65613 0.00490302 5.15622 0.00224748 4.31243C-0.000408054 3.31726 -0.00107194 2.3221 0.00224748 1.32694C0.0055669 0.516336 0.519413 0.00381733 1.33201 0.00248957C3.04616 -0.000829855 4.75964 -0.000829855 6.47379 0.00248957C7.27311 0.00448122 7.77965 0.50505 7.78563 1.30569C7.79293 2.32276 7.79293 3.3405 7.78563 4.35757C7.77965 5.16485 7.28771 5.6548 6.47777 5.66077C5.61539 5.66741 4.753 5.6621 3.89062 5.6621Z" />
                                    <path
                                        d="M13.1081 11.3378C13.9592 11.3378 14.811 11.3338 15.6621 11.3391C16.5019 11.3444 16.9952 11.843 16.9972 12.6862C16.9998 13.6813 17.0005 14.6765 16.9972 15.6716C16.9939 16.4822 16.48 16.9968 15.6687 16.9981C13.9546 17.0014 12.2411 17.0014 10.527 16.9981C9.72831 16.9961 9.21977 16.4935 9.21446 15.6962C9.20716 14.6791 9.20716 13.6614 9.21446 12.6443C9.21977 11.837 9.71237 11.3464 10.521 11.3398C11.3834 11.3325 12.2458 11.3378 13.1081 11.3378Z" />
                                </svg>
                            </span>
                            <span class="text">Dashboard</span>
                        </button>

                        <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile"
                            aria-selected="false">
                            <span>
                                <svg width="14" height="19" viewBox="0 0 14 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.96898 10.7061H3.78814C1.6967 10.7061 0.00346265 12.4028 0 14.4942V18.3481H13.7606V14.4942C13.7571 12.4028 12.0604 10.7061 9.96898 10.7061Z" />
                                    <path
                                        d="M6.88098 9.17603C9.41488 9.17603 11.469 7.12191 11.469 4.58802C11.469 2.05412 9.41488 0 6.88098 0C4.34709 0 2.29297 2.05412 2.29297 4.58802C2.29297 7.12191 4.34709 9.17603 6.88098 9.17603Z" />
                                </svg>
                            </span>
                            <span class="text">
                                Parsonal Info
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-payment-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-payment" type="button" role="tab" aria-controls="v-pills-payment"
                            aria-selected="false">
                            <span>
                                <svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.7405 0.0107422H3.61054C1.81171 0.0136959 0.352563 1.46989 0.349609 3.27167H15.9985C15.9985 1.47284 14.5394 0.0136959 12.7405 0.0107422Z" />
                                    <path
                                        d="M0.349609 8.48814C0.352563 10.287 1.80876 11.7461 3.61054 11.7491H12.7405C14.5394 11.7461 15.9985 10.2899 16.0015 8.48814V4.57739H0.349609V8.48814ZM4.91314 8.16323C4.91314 8.70377 4.47598 9.14092 3.93545 9.14092C3.39492 9.14092 2.95776 8.70377 2.95776 8.16323C2.95776 7.6227 3.39492 7.18554 3.93545 7.18554C4.47598 7.18554 4.91314 7.6227 4.91314 8.16323Z" />
                                </svg>

                            </span>
                            <span class="text">
                                Payment Method
                            </span>
                        </button>

                        <!-- NUEVO APARTADO: Product CRUD -->
                        <button class="nav-link" id="v-pills-products-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-products" type="button" role="tab" aria-controls="v-pills-products"
                            aria-selected="false">
                            <span>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 4.5V13.5C14 14.0523 13.5523 14.5 13 14.5H3C2.44772 14.5 2 14.0523 2 13.5V4.5C2 3.94772 2.44772 3.5 3 3.5H13C13.5523 3.5 14 3.94772 14 4.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5 3.5V2.5C5 1.94772 5.44772 1.5 6 1.5H10C10.5523 1.5 11 1.94772 11 2.5V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="text">
                                Manage Products
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-order-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-order" type="button" role="tab" aria-controls="v-pills-order"
                            aria-selected="false">
                            <span>
                                <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.9643 15.8454C10.8728 15.8399 10.8054 15.8331 10.7381 15.8331C9.37517 15.8324 8.01229 15.8324 6.60539 15.8324C6.85294 16.5145 6.77799 17.099 6.11648 17.4676C5.68672 17.7076 5.24457 17.6615 4.86018 17.3562C4.36027 16.9594 4.3087 16.4409 4.56175 15.8317C3.82667 15.8317 3.13285 15.8406 2.43903 15.8296C1.53136 15.8152 0.910425 14.8958 1.25974 14.0638C1.34845 13.852 1.51898 13.6581 1.69295 13.502C2.43628 12.8384 3.19199 12.1872 3.95182 11.5429C4.11204 11.4075 4.16499 11.2816 4.11479 11.074C3.36389 7.96037 2.61506 4.8454 1.87999 1.72768C1.82085 1.476 1.71564 1.42512 1.48597 1.432C0.997754 1.44712 0.507472 1.43681 0 1.43681C0 1.06824 0 0.741614 0 0.390921C0.782525 0.390921 1.54786 0.377856 2.31182 0.397798C2.58825 0.405362 2.70308 0.630905 2.76772 0.885329C3.01389 1.86177 3.27725 2.83339 3.5138 3.81189C3.57775 4.07732 3.68846 4.22034 3.96901 4.19971C3.98001 4.19903 3.9917 4.20315 4.00339 4.20315C4.60369 4.21003 4.95026 4.4507 5.25488 5.03863C6.60195 7.64613 10.1907 7.96587 12.0686 5.68981C12.2206 5.50622 12.3512 5.44639 12.585 5.4904C13.0911 5.58529 13.6027 5.64855 14.1136 5.71801C14.333 5.74826 14.4306 5.85416 14.4251 6.08314C14.3839 7.93906 14.3461 9.79498 14.3144 11.6509C14.3089 11.9816 14.0937 11.9665 13.8661 11.9665C11.0819 11.9651 8.29697 11.9693 5.51274 11.9596C5.2425 11.959 5.03897 12.0291 4.8368 12.2072C4.05428 12.8962 3.25525 13.5659 2.47135 14.2536C2.37095 14.3416 2.32488 14.4908 2.25337 14.6111C2.38264 14.6552 2.51192 14.737 2.64119 14.737C6.60608 14.7439 10.571 14.7425 14.5358 14.7425C14.6823 14.7425 14.8288 14.7425 15 14.7425C15 15.1152 15 15.4514 15 15.8193C14.3426 15.8193 13.6935 15.8193 13.0127 15.8193C13.25 16.4568 13.2156 17.0055 12.6442 17.4064C12.2536 17.68 11.7406 17.6814 11.3521 17.4091C10.78 17.011 10.7339 16.4636 10.9643 15.8454Z" />
                                    <path
                                        d="M8.8449 6.1337C7.15883 6.12476 5.787 4.74744 5.78906 3.06549C5.79113 1.37254 7.18564 -0.00685072 8.88753 2.55979e-05C10.5702 0.00690192 11.9413 1.38835 11.9392 3.07374C11.9372 4.77563 10.555 6.14264 8.8449 6.1337ZM9.94924 1.61802C9.38194 2.22039 8.85178 2.78287 8.31199 3.35636C8.11326 3.12806 7.94342 2.93278 7.76394 2.72786C7.48201 2.96853 7.22553 3.1872 6.95735 3.41618C7.28191 3.80125 7.57484 4.16708 7.8884 4.51502C8.10157 4.75225 8.43232 4.77082 8.65236 4.54458C9.33656 3.83907 10.0042 3.11775 10.6382 2.44593C10.4031 2.16332 10.1858 1.9027 9.94924 1.61802Z" />
                                </svg>
                            </span>
                            <span class="text">
                                Order
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-wishlist-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-wishlist" type="button" role="tab" aria-controls="v-pills-wishlist"
                            aria-selected="false">
                            <span>
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_113_3017)">
                                        <path
                                            d="M8.00893 1.94252C8.25673 1.67321 8.45526 1.43486 8.67664 1.22099C10.387 -0.427293 13.0628 -0.40281 14.7246 1.2714C16.3985 2.95785 16.4356 5.687 14.7674 7.39721C12.6907 9.52652 10.5848 11.6263 8.48882 13.7369C8.13819 14.0897 7.85825 14.0876 7.50619 13.7326C5.4188 11.6306 3.32426 9.53588 1.25187 7.41953C-0.424185 5.70788 -0.410617 2.98738 1.25258 1.293C2.92721 -0.413611 5.62304 -0.434494 7.35265 1.24836C7.56475 1.4543 7.76042 1.67825 8.00893 1.94252Z" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_113_3017">
                                            <rect width="16" height="14" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </span>
                            <span class="text">
                                Wishlist
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-address-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-address" type="button" role="tab" aria-controls="v-pills-address"
                            aria-selected="false">
                            <span>
                                <svg width="14" height="20" viewBox="0 0 14 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M11.864 15.9822C11.4632 12.6506 9.25877 11.1118 7.04363 11.0545C5.70166 11.0223 4.5422 11.5126 3.57598 12.4609C2.60976 13.4057 2.19465 14.5938 1.99067 16.0288C1.37873 15.7461 0.809733 15.5063 0.272945 15.2128C0.147695 15.1449 0.0582333 14.8944 0.0582333 14.7262C0.0439189 13.5631 -0.0849134 12.3822 0.0940158 11.2478C0.365988 9.54079 1.99067 8.23819 3.71555 8.05568C4.60661 7.96264 5.46547 7.9519 6.35296 8.1702C6.88617 8.3026 7.51243 8.19167 8.06711 8.05926C10.2357 7.52963 13.1559 8.64973 13.7571 10.9973C14.0577 12.1675 14.0577 13.3663 13.8751 14.5615C13.8107 14.9981 13.6068 15.3202 13.1737 15.4812C12.7336 15.6387 12.3042 15.8105 11.864 15.9822Z" />
                                    <path
                                        d="M10.6071 3.72194C10.5928 5.77962 8.96814 7.38999 6.93193 7.36494C4.8814 7.33989 3.24241 5.7009 3.26388 3.69331C3.28535 1.59984 4.90287 -0.0212607 6.94982 0.000210833C9.01824 0.0181038 10.6215 1.64994 10.6071 3.72194Z" />
                                    <path
                                        d="M10.9467 16.0178C10.9109 18.2795 9.07512 19.9972 6.74188 19.9507C4.58041 19.9077 2.77681 18.0719 2.80902 15.9498C2.8448 13.7454 4.69493 11.9776 6.9387 12.0062C9.17174 12.0384 10.9789 13.8492 10.9467 16.0178Z"
                                        fill="white" />
                                </svg>
                            </span>
                            <span class="text">
                                Address
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-review-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-review" type="button" role="tab" aria-controls="v-pills-review"
                            aria-selected="false">
                            <span>
                                <svg width="16" height="18" viewBox="0 0 16 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_113_3028)">
                                        <path
                                            d="M9.2481 10.6955C9.42603 10.6955 9.5544 10.6955 9.68504 10.6955C10.8044 10.6955 11.9238 10.6933 13.0431 10.6955C14.2729 10.7 14.8224 11.6158 14.2413 12.6692C14.2008 12.7401 14.2053 12.8665 14.2413 12.9419C14.4801 13.4365 14.4328 13.8888 14.104 14.3301C14.0454 14.41 14.0274 14.563 14.0612 14.6606C14.2278 15.1462 14.1625 15.5764 13.8382 15.9822C13.7706 16.0665 13.7436 16.2328 13.7751 16.3392C14.0341 17.1974 13.4756 17.9825 12.5612 17.9869C10.4418 17.9958 8.32242 17.9913 6.20305 17.9891C5.67603 17.9891 5.63549 17.9403 5.63549 17.4325C5.63549 15.0752 5.63098 12.718 5.6445 10.3629C5.64675 10.1633 5.72783 9.92604 5.8517 9.76859C6.6445 8.78178 7.16251 7.68408 7.35396 6.43781C7.48459 5.58404 8.0026 5.35563 8.74585 5.82354C9.45305 6.26927 9.71206 6.9545 9.76161 7.7373C9.81792 8.60437 9.61747 9.43596 9.37422 10.2609C9.34044 10.3851 9.30441 10.507 9.2481 10.6955Z" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_113_3028">
                                            <rect width="16" height="18" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </span>
                            <span class="text">
                                Reviews
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-password-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-password" type="button" role="tab" aria-controls="v-pills-password"
                            aria-selected="false">
                            <span>
                                <svg width="16" height="19" viewBox="0 0 16 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.9919 6.43707V5.3498C12.9919 2.39616 10.5957 0 7.64208 0C4.68844 0 2.29227 2.39616 2.29227 5.3498V6.43707C0.900288 7.04304 0 8.41771 0 9.93435V14.5224C0.00346265 16.6311 1.71054 18.3417 3.82276 18.3451H11.4683C13.5771 18.3417 15.2876 16.6346 15.2911 14.5224V9.93781C15.2807 8.41771 14.3804 7.0465 12.9919 6.43707ZM8.40386 12.9953C8.40386 13.4178 8.06106 13.7606 7.63861 13.7606C7.21617 13.7606 6.87337 13.4178 6.87337 12.9953V11.4648C6.87337 11.0424 7.21617 10.6996 7.63861 10.6996C8.06106 10.6996 8.40386 11.0424 8.40386 11.4648V12.9953ZM11.4614 6.11505H3.81584V5.3498C3.81584 3.23758 5.52639 1.52703 7.63861 1.52703C9.75083 1.52703 11.4614 3.23758 11.4614 5.3498V6.11505Z" />
                                </svg>
                            </span>
                            <span class="text">
                                Change Password
                            </span>
                        </button>

                        <button class="nav-link" id="v-pills-ticket-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-ticket" type="button" role="tab" aria-controls="v-pills-ticket"
                            aria-selected="false">
                            <span>
                                <svg width="18" height="20" viewBox="0 0 18 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6.25959 11.7769C4.29097 12.7964 3.80544 13.2903 2.96997 15.1301C2.40643 14.5916 1.85349 14.0636 1.28388 13.519C1.61565 12.979 1.93756 12.4548 2.25872 11.9299C2.47914 11.5686 2.211 10.8982 1.80349 10.7967C1.20511 10.6483 0.605962 10.5051 0 10.3574C0 9.20229 0 8.06763 0 6.88903C0.588541 6.74739 1.18466 6.6065 1.77926 6.46031C2.21555 6.35276 2.48672 5.68923 2.25342 5.30671C1.93832 4.79089 1.62095 4.27582 1.31645 3.77969C2.14359 2.95179 2.95331 2.14283 3.78499 1.31191C4.28491 1.61868 4.80982 1.94211 5.33701 2.26327C5.67787 2.47081 6.35276 2.20116 6.44819 1.81713C6.59741 1.21798 6.73981 0.616567 6.88979 0C8.04263 0 9.18639 0 10.3627 0C10.5013 0.579451 10.6407 1.16496 10.7831 1.74972C10.8967 2.21555 11.5489 2.48975 11.9526 2.24206C12.4677 1.9262 12.9812 1.61034 13.4698 1.31039C14.2962 2.13677 15.0983 2.93892 15.936 3.77742C15.6391 4.26294 15.318 4.78559 14.9983 5.30974C14.7658 5.69074 15.04 6.35048 15.4778 6.45804C16.0641 6.60196 16.6526 6.74057 17.2502 6.88449C17.2502 8.04718 17.2502 9.1932 17.2502 10.3627C16.6943 10.4945 16.1428 10.624 15.5922 10.7551C14.9923 10.8982 14.7362 11.508 15.0559 12.0283C15.3521 12.5108 15.6475 12.9941 15.955 13.4948C15.4286 14.0583 14.9165 14.606 14.3689 15.1915C13.7614 13.5281 12.6692 12.4101 11.0634 11.7935C13.1335 9.92414 12.6858 7.32608 11.2823 6.01266C9.77341 4.60001 7.41092 4.6394 5.95055 6.11037C4.57047 7.50105 4.29248 10.0234 6.25959 11.7769Z" />
                                </svg>
                            </span>
                            <span class="text">
                                Support Ticket
                            </span>
                        </button>

                    <div class="nav-link">
                        <a href="/login">
                            <span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-7h5a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span class="text">Logout</span>
                        </a>
                    </div>
                </div>
                <!-- ============ FIN MENÚ LATERAL ============ -->


                <!-- ============ CONTENIDO DE LAS PESTAÑAS ============ -->
                <div class="tab-content nav-content" id="v-pills-tabContent" style="flex: 1 0%;">

                        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                            aria-labelledby="v-pills-home-tab" tabindex="0">
                            <!-- [Contenido de Home omitido por brevedad, se mantiene igual] -->
                        </div>

                        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                            aria-labelledby="v-pills-profile-tab" tabindex="0">
                            <!-- [Contenido de Profile omitido por brevedad, se mantiene igual] -->
                        </div>

                    <!-- Empresas (el panel con id="v-pills-empresas" vive en empresas/index.php) -->
                    <?php require __DIR__ . '/empresas/index.php'; ?>

                    <!-- Payment Method -->
                    <div class="tab-pane fade" id="v-pills-payment" role="tabpanel"
                        aria-labelledby="v-pills-payment-tab" tabindex="0">
                        <!-- TU CONTENIDO DE PAYMENT -->
                    </div>

<!-- ===== PESTAÑA MANAGE PRODUCTS ===== -->
<div class="tab-pane fade" id="v-pills-products" role="tabpanel"
    aria-labelledby="v-pills-products-tab" tabindex="0">
    <div class="cart-section">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h5 class="heading">Product Management</h5>
            <button type="button" class="shop-btn" data-ap-open>Agregar productos</button>
        </div>
        <?php include __DIR__ . '/agregar_producto.php'; ?>

        <!-- Filtros: búsqueda por nombre y empresa -->
        <section class="filtros-productos" id="filtros-busqueda-productos">
            <div class="filtro-campo filtro-busqueda">
                <label for="buscar-producto">
                    <span aria-hidden="true">⌕</span>
                    Buscar producto por nombre
                </label>
                <input type="search" id="buscar-producto" class="control-filtro"
                    placeholder="Escribe el nombre del producto..." autocomplete="off">
            </div>

            <div class="filtro-campo filtro-categoria">
                <label for="empresa-producto">
                    <span aria-hidden="true">◇</span>
                    Empresa
                </label>
                <select id="empresa-producto" class="control-filtro">
                    <option value="">Todas las empresas</option>
                </select>
            </div>

            <p id="mensaje-busqueda-productos" class="mensaje-filtro" role="status" aria-live="polite">
                Escribe un nombre para buscar productos.
            </p>
        </section>

        <style>
            .filtros-productos {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(220px, 1fr);
                gap: 22px;
                padding: 24px;
                margin: 22px 0;
                background: #f8f9ff;
                border: 1px solid #e5e9fb;
                border-radius: 18px;
                box-sizing: border-box;
            }
            .filtro-campo { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
            .filtro-campo label { color: #564d24; font-size: 15px; font-weight: 700; letter-spacing: .1px; }
            .filtro-campo label span { color: #b67f1a; margin-right: 7px; font-size: 19px; }
            .control-filtro {
                width: 100%; min-height: 49px; padding: 12px 15px; background: #fff;
                border: 1px solid #dce2f2; border-radius: 12px; color: #615724;
                font: inherit; font-size: 14px; outline: none; box-sizing: border-box;
                transition: border-color .2s, box-shadow .2s;
            }
            .control-filtro::placeholder { color: #929bb0; }
            .control-filtro:focus { border-color: #f1bb63; box-shadow: 0 0 0 4px rgba(154, 112, 45, 0.12); }
            .mensaje-filtro {
                grid-column: 1 / -1; margin: 0; padding: 12px 15px; border-radius: 10px;
                background: #edf2ff; color: #8d7b52; font-size: 13px; line-height: 1.5;
            }

            /* Modal "Ver" */
            .view-product-modal .modal-main {
                max-width: 580px; width: 92%; background: #ffffff; border-radius: 24px;
                padding: 35px; box-shadow: 0 20px 40px rgba(45, 55, 72, 0.12); border: 1px solid #edf2f7;
            }
            .view-product-header {
                display: flex; align-items: center; gap: 18px; margin-bottom: 25px;
                padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;
            }
            .view-product-thumb {
                width: 90px; height: 90px; border-radius: 16px; object-fit: cover;
                border: 2px solid #f8fafc; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            }
            .view-product-title-area h4 { margin: 0 0 6px 0; font-size: 20px; font-weight: 700; color: #1e293b; }
            .view-product-badge {
                display: inline-block; padding: 4px 12px; background: #ecfdf5; color: #059669;
                font-size: 12px; font-weight: 600; border-radius: 20px;
            }
            .view-details-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
            .view-detail-card {
                background: #f8fafc; padding: 14px; border-radius: 14px;
                border: 1px solid #f1f5f9; text-align: center;
            }
            .view-detail-card span.label, .view-detail-box span.label {
                display: block; font-size: 11px; color: #64748b; margin-bottom: 6px;
                text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;
            }
            .view-detail-card span.value { font-size: 16px; color: #0f172a; font-weight: 700; word-break: break-word; }
            .view-detail-box {
                background: #f8fafc; padding: 18px; border-radius: 14px;
                border: 1px solid #f1f5f9; margin-bottom: 25px;
            }
            .view-detail-box p { margin: 0; font-size: 14px; color: #334155; line-height: 1.6; word-break: break-word; }

            .sin-resultados td { text-align: center; padding: 30px; color: #8d7b52; }

            /* ---------- CRUD de productos: diseño (todo limitado a esta pestaña) ----------
               Se adapta al ancho REAL disponible (no al de la ventana), así que
               funciona igual con o sin el menú lateral. */
            #v-pills-products .pm-scope { container-name: pm; container-type: inline-size; min-width: 0; }

            #v-pills-products .pm-card {
                background: #fff; border: 1px solid #e8ebf3; border-radius: 18px;
                box-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 10px 28px rgba(16, 24, 40, .05);
                overflow: hidden;
            }
            #v-pills-products .pm-card-head {
                display: flex; align-items: center; justify-content: space-between; gap: 12px;
                padding: 16px 20px; border-bottom: 1px solid #e8ebf3;
            }
            #v-pills-products .pm-card-title { font-size: 16px; font-weight: 700; color: #1f2937; }
            #v-pills-products .pm-count {
                padding: 3px 12px; border-radius: 999px; background: #f1f5f9; color: #475569;
                font-size: 12px; font-weight: 600; white-space: nowrap;
            }

            #v-pills-products .pm-table { width: 100%; table-layout: fixed; border-collapse: collapse; margin: 0; }
            #v-pills-products .pm-table td {
                min-width: 0; padding: 16px 14px; vertical-align: middle; text-align: left;
                background: transparent; border: 0; border-bottom: 1px solid #eef0f6;
                overflow-wrap: anywhere; word-break: break-word;
            }
            #v-pills-products .pm-table .table-top-row td { background: #f7f8fc; padding: 12px 14px; border-bottom: 1px solid #e8ebf3; }
            #v-pills-products .pm-table .table-heading { margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .4px; color: #64748b;
                white-space: nowrap; overflow-wrap: normal; word-break: normal; }
            #v-pills-products .pm-table .table-wrapper-center { display: flex; align-items: center; justify-content: flex-start; }
            /* El fondo y el resaltado los controla la FILA completa; las celdas siempre transparentes */
            #v-pills-products .pm-table tr.ticket-row {
                background: #fff; border: 0; box-shadow: none; transform: none; margin: 0; padding: 0;
                transition: background .15s;
            }
            #v-pills-products .pm-table tr.ticket-row:hover { background: #fafbff; }
            #v-pills-products .pm-table tr.ticket-row td,
            #v-pills-products .pm-table tr.ticket-row:hover td,
            #v-pills-products .pm-table tr.table-top-row td {
                background: transparent; box-shadow: none; transform: none; margin: 0; height: auto;
            }
            #v-pills-products .pm-table tr.table-top-row { background: #f7f8fc; }

            /* Distribución en cuadrícula: los anchos de las columnas son fijos y no dependen del tema */
            #v-pills-products .pm-table { --pm-cols: minmax(0, 1fr) 120px 140px 100px 252px; }
            #v-pills-products .pm-table,
            #v-pills-products .pm-table tbody { display: block; width: 100%; }
            #v-pills-products .pm-table colgroup { display: none; }
            #v-pills-products .pm-table tr.table-top-row,
            #v-pills-products .pm-table tr.ticket-row { display: grid; grid-template-columns: var(--pm-cols); align-items: stretch; }
            #v-pills-products .pm-table tr.table-top-row td,
            #v-pills-products .pm-table tr.ticket-row td { width: auto; min-width: 0; }
            #v-pills-products .pm-table tr.sin-resultados { display: block; }
            #v-pills-products .pm-table .pm-extra:not([hidden]) { display: block; }
            #v-pills-products .pm-table .pm-extra td { display: block; width: 100%; box-sizing: border-box; }

            /* Producto: imagen + nombre */
            #v-pills-products .pm-table .wrapper { display: flex; align-items: center; gap: 14px; min-width: 0; }
            #v-pills-products .pm-table .wrapper-img { flex: 0 0 60px; width: 60px; height: 60px; margin: 0; }
            #v-pills-products .pm-table .wrapper-img img {
                width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 14px;
                border: 1px solid #eef0f6; background: #f1f5f9;
            }
            #v-pills-products .pm-table .wrapper-content { min-width: 0; }
            #v-pills-products .pm-table h5.heading { margin: 0; font-size: 15px; font-weight: 600; line-height: 1.35; color: #1f2937; }

            /* Empresa y calificación */
            #v-pills-products .pm-chip {
                display: inline-block; max-width: 100%; padding: 4px 11px; border-radius: 999px;
                background: #fdf6e7; color: #8a5d0c; font-size: 13px; font-weight: 600; line-height: 1.4;
            }
            #v-pills-products .pm-rating {
                display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px;
                background: #fffbeb; border: 1px solid #fde68a; color: #92400e;
                font-size: 13px; font-weight: 700; white-space: nowrap; overflow-wrap: normal; word-break: normal;
            }
            #v-pills-products .pm-star { color: #f59e0b; }

            /* Precio */
            #v-pills-products .pm-price { font-size: 15px; font-weight: 700; color: #1f2937; white-space: nowrap; overflow-wrap: normal; word-break: normal; }

            /* Acciones */
            #v-pills-products .pm-actions { display: flex; flex-wrap: nowrap; align-items: center; justify-content: flex-start; gap: 8px; min-width: 0; }
            #v-pills-products .pm-btn {
                display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; flex: 0 0 36px;
                border-radius: 10px; border: 1px solid #e5e7eb; background: #fff;
                transition: background .15s, border-color .15s;
            }
            #v-pills-products .pm-btn.view:hover   { background: #eff6ff; border-color: #bfdbfe; }
            #v-pills-products .pm-btn.edit:hover   { background: #f3f4f6; border-color: #d1d5db; }
            #v-pills-products .pm-btn.delete:hover { background: #fef2f2; border-color: #fecaca; }
            #v-pills-products .pm-more {
                display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 36px; min-width: 84px; padding: 0 14px; flex: 0 0 auto; white-space: nowrap;
                border-radius: 999px; border: 1px solid #e5e7eb; background: #fff; color: #475569;
                font-size: 13px; font-weight: 600; cursor: pointer;
                transition: background .15s, border-color .15s, color .15s;
            }
            #v-pills-products .pm-more::after {
                content: ""; width: 6px; height: 6px; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor;
                transform: rotate(45deg) translateY(-2px); transition: transform .2s;
            }
            #v-pills-products .pm-more:hover { background: #f8fafc; }
            #v-pills-products .pm-more[aria-expanded="true"] { background: #fdf6e7; border-color: #f1d9a8; color: #8a5d0c; }
            #v-pills-products .pm-more[aria-expanded="true"]::after { transform: rotate(-135deg) translateY(-2px); }
            #v-pills-products .pm-btn:focus-visible,
            #v-pills-products .pm-more:focus-visible { outline: 2px solid #f1bb63; outline-offset: 2px; }

            /* Panel "Más" */
            #v-pills-products .pm-extra[hidden] { display: none; }
            #v-pills-products .pm-extra td { background: #f9fafd; padding: 18px 20px; border-bottom: 1px solid #e8ebf3; }
            #v-pills-products .pm-extra-grid {
                display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px;
                animation: pmOpen .2s ease-out;
            }
            #v-pills-products .pm-extra-item { background: #fff; border: 1px solid #e8ebf3; border-radius: 12px; padding: 12px 14px; min-width: 0; }
            #v-pills-products .pm-extra-item .label { display: block; margin-bottom: 4px; font-size: 12px; font-weight: 600; color: #64748b; }
            #v-pills-products .pm-extra-item .value { font-size: 14px; color: #0f172a; overflow-wrap: anywhere; word-break: break-all; }
            #v-pills-products .pm-extra-item a { color: #2563eb; text-decoration: underline; }
            #v-pills-products .pm-extra-item .value.pm-extra-text { word-break: normal; overflow-wrap: anywhere; line-height: 1.6; color: #334155; }
            #v-pills-products .pm-extra-wide { grid-column: 1 / -1; }
            @keyframes pmOpen { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
            @media (prefers-reduced-motion: reduce) {
                #v-pills-products .pm-extra-grid { animation: none; }
                #v-pills-products .pm-more::after, #v-pills-products .pm-btn, #v-pills-products .pm-more { transition: none; }
            }

            /* Sin resultados / error */
            #v-pills-products .pm-table .sin-resultados td { text-align: center; padding: 44px 14px; color: #8d7b52; }
            #v-pills-products .pm-table .sin-resultados strong { display: block; margin-bottom: 4px; font-size: 15px; color: #564d24; }
            #v-pills-products .pm-table .sin-resultados span { font-size: 13px; }

            /* ---- Modo tabla: celdas con el alto de la fila y contenido centrado ---- */
            @container pm (min-width: 860px) {
                #v-pills-products .pm-table tr.ticket-row td,
                #v-pills-products .pm-table tr.table-top-row td { display: flex; align-items: center; }
                #v-pills-products .pm-table tr.ticket-row td .wrapper,
                #v-pills-products .pm-table tr.ticket-row td .table-wrapper-center { min-width: 0; }
            }

            /* ---- Poco espacio: cada producto es una tarjeta ---- */
            @container pm (max-width: 859px) {
                #v-pills-products .pm-card { background: transparent; border: 0; box-shadow: none; border-radius: 0; overflow: visible; }
                #v-pills-products .pm-card-head { padding: 0 2px 12px; border-bottom: 0; }

                #v-pills-products .pm-table,
                #v-pills-products .pm-table tbody { display: block; width: 100%; }
                #v-pills-products .pm-table colgroup,
                #v-pills-products .pm-table tr.table-top-row { display: none; }

                #v-pills-products .pm-table tr.ticket-row {
                    display: flex; flex-wrap: wrap; align-items: center;
                    background: #fff; border: 1px solid #e8ebf3; border-radius: 16px;
                    padding: 6px 0 0; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
                }
                #v-pills-products .pm-table .ticket-row td { display: block; width: auto; border: 0; padding: 6px 16px; }
                #v-pills-products .pm-table .ticket-row:hover td { background: transparent; }
                #v-pills-products .pm-table .ticket-row td.wrapper-product { flex: 1 0 100%; padding-top: 12px; }
                #v-pills-products .pm-table .ticket-row td.pm-td-act {
                    flex: 1 0 100%; margin-top: 6px; padding: 12px 16px; border-top: 1px solid #eef0f6;
                }

                #v-pills-products .pm-table .pm-extra:not([hidden]) { display: block; margin: -6px 0 12px; background: #f9fafd; border: 1px solid #e8ebf3; border-radius: 16px; }
                #v-pills-products .pm-table .pm-extra td { display: block; width: 100%; border: 0; padding: 14px; box-sizing: border-box; }
                #v-pills-products .pm-extra-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }

                #v-pills-products .pm-table .sin-resultados { display: block; }
                #v-pills-products .pm-table .sin-resultados td { display: block; width: 100%; background: #fff; border: 1px solid #e8ebf3; border-radius: 16px; box-sizing: border-box; }
            }

            @media (max-width: 650px) {
                .filtros-productos { grid-template-columns: 1fr; padding: 16px; gap: 16px; }
                .mensaje-filtro { grid-column: auto; }
                .view-details-grid { grid-template-columns: 1fr; }
                .view-product-header { flex-direction: column; align-items: flex-start; }
            }
        </style>

        <!-- ================= Modal Editar Producto ================= -->
        <div class="modal-wrapper product-modal">
            <div onclick="modalAction('.product-modal')" class="anywhere-away"></div>
            <div class="login-section account-section modal-main">
                <div class="review-form">
                    <div class="review-content">
                        <h5 class="comment-title" id="product-modal-title">Editar</h5>
                        <div class="close-btn">
                            <img src="assets/images/homepage-one/close-btn.png"
                                onclick="modalAction('.product-modal')" alt="close-btn">
                        </div>
                    </div>

                    <!-- ID oculto del producto que se está editando -->
                    <input type="hidden" id="prodid">

                    <div class="review-form-name address-form">
                        <label for="prodname" class="form-label">Product Name*</label>
                        <input type="text" id="prodname" class="form-control" placeholder="Enter product name">
                    </div>
                    <div class="account-inner-form">
                        <div class="review-form-name">
                            <label for="prodempresa" class="form-label">Company*</label>
                            <select id="prodempresa" class="form-control"></select>
                        </div>
                        <div class="review-form-name">
                            <label for="prodresena" class="form-label">Review ID</label>
                            <input type="number" id="prodresena" class="form-control" placeholder="0" min="0">
                        </div>
                    </div>
                    <div class="account-inner-form">
                        <div class="review-form-name">
                            <label for="prodprice" class="form-label">Price ($)*</label>
                            <input type="number" id="prodprice" class="form-control" placeholder="0.00" step="0.01" min="0">
                        </div>
                        <div class="review-form-name">
                            <label for="prodrating" class="form-label">Rating (0-5)*</label>
                            <input type="number" id="prodrating" class="form-control" placeholder="0.0" step="0.1" min="0" max="5">
                        </div>
                    </div>
                    <div class="review-form-name address-form">
                        <label for="proddesc" class="form-label">Description*</label>
                        <textarea id="proddesc" cols="10" rows="3" class="form-control" placeholder="Write product description"></textarea>
                    </div>
                    <div class="review-form-name address-form">
                        <label for="prodimg" class="form-label">Image URL</label>
                        <input type="text" id="prodimg" class="form-control" placeholder="https://...">
                    </div>
                    <div class="review-form-name address-form">
                        <label for="prodvideo" class="form-label">Video URL</label>
                        <input type="text" id="prodvideo" class="form-control" placeholder="https://...">
                    </div>
                    <div class="login-btn text-center">
                        <a href="#" id="btn-save-product" class="shop-btn">Save Product</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- ================= Modal Visualizar Producto ================= -->
        <div class="modal-wrapper view-product-modal">
            <div onclick="modalAction('.view-product-modal')" class="anywhere-away"></div>
            <div class="login-section account-section modal-main">
                <div class="review-form">
                    <div class="review-content">
                        <h5 class="comment-title">Product Information</h5>
                        <div class="close-btn">
                            <img src="assets/images/homepage-one/close-btn.png"
                                onclick="modalAction('.view-product-modal')" alt="close-btn">
                        </div>
                    </div>

                    <div class="view-product-header">
                        <img src="assets/images/homepage-one/product-img/product-img-1.webp" alt="Product" class="view-product-thumb" id="view-prod-img">
                        <div class="view-product-title-area">
                            <h4 id="view-prod-name"></h4>
                            <span class="view-product-badge" id="view-prod-rating"></span>
                        </div>
                    </div>

                    <div class="view-details-grid">
                        <div class="view-detail-card">
                            <span class="label">Price</span>
                            <span class="value" id="view-prod-price"></span>
                        </div>
                        <div class="view-detail-card">
                            <span class="label">Company</span>
                            <span class="value" id="view-prod-empresa"></span>
                        </div>
                        <div class="view-detail-card">
                            <span class="label">Review ID</span>
                            <span class="value" id="view-prod-resena"></span>
                        </div>
                    </div>

                    <div class="view-detail-box">
                        <span class="label">Description</span>
                        <p id="view-prod-desc"></p>
                    </div>

                    <div class="view-detail-box" id="view-prod-video-box" hidden>
                        <span class="label">Video</span>
                        <p><a id="view-prod-video" href="#" target="_blank" rel="noopener">Ver video</a></p>
                    </div>

                    <div class="login-btn text-center">
                        <a href="#" onclick="modalAction('.view-product-modal')" class="shop-btn"
                            style="background: #f1f5f9; color: #475569; border-radius: 12px; font-weight: 600;">Close</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Tabla de productos (se llena con JS) ================= -->
        <div class="pm-scope">
            <div class="pm-card">
                <div class="pm-card-head">
                    <span class="pm-card-title">Listado de productos</span>
                    <span class="pm-count" id="pm-count">0 productos</span>
                </div>
                <table class="pm-table">
                    <colgroup>
                        <col>
                        <col style="width:130px">
                        <col style="width:152px">
                        <col style="width:100px">
                        <col style="width:252px">
                    </colgroup>
                    <tbody id="products-table-body">
                        <tr class="table-row table-top-row">
                            <td class="table-wrapper wrapper-product"><h5 class="table-heading">PRODUCTO</h5></td>
                            <td class="table-wrapper"><div class="table-wrapper-center"><h5 class="table-heading">EMPRESA</h5></div></td>
                            <td class="table-wrapper"><div class="table-wrapper-center"><h5 class="table-heading">CALIFICACIÓN</h5></div></td>
                            <td class="table-wrapper"><div class="table-wrapper-center"><h5 class="table-heading">PRECIO</h5></div></td>
                            <td class="table-wrapper"><div class="table-wrapper-center"><h5 class="table-heading">ACCIONES</h5></div></td>
                        </tr>
                        <!-- Las filas se generan con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    /* ---------- Configuración ---------- */
    var API_URL = <?= json_encode(url('api/productos.php')) ?>;
    var FALLBACK_IMG = 'assets/images/homepage-one/product-img/product-img-1.webp';
    var EMPRESAS = {
        1: 'Dope Prints',
        3: 'NOVACUT',
    };

    var products = [];
    var loadError = '';

    /* ---------- Referencias al DOM ---------- */
    var tbody        = document.getElementById('products-table-body');
    var inputBuscar  = document.getElementById('buscar-producto');
    var selectFiltro = document.getElementById('empresa-producto');
    var mensaje      = document.getElementById('mensaje-busqueda-productos');
    var countEl      = document.getElementById('pm-count');

    var f = {
        id:      document.getElementById('prodid'),
        name:    document.getElementById('prodname'),
        empresa: document.getElementById('prodempresa'),
        resena:  document.getElementById('prodresena'),
        price:   document.getElementById('prodprice'),
        rating:  document.getElementById('prodrating'),
        desc:    document.getElementById('proddesc'),
        img:     document.getElementById('prodimg'),
        video:   document.getElementById('prodvideo'),
        title:   document.getElementById('product-modal-title')
    };

    /* ---------- Utilidades ---------- */
    function escapeHtml(str) {
        return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function money(n) { return '$' + Number(n).toFixed(2); }
    function companyName(id) {
        if (id === null || id === undefined || id === '') return 'Sin empresa';
        return EMPRESAS[Number(id)] || ('Empresa #' + id);
    }
    function findProduct(id) {
        for (var i = 0; i < products.length; i++) {
            if (products[i].id === id) return products[i];
        }
        return null;
    }
    function isSafeUrl(u) { return /^(https?:\/\/|assets\/|\/)/i.test(u || ''); }

    /* ---------- Select de empresa del formulario ---------- */
    function fillEmpresaSelect() {
        f.empresa.innerHTML = Object.keys(EMPRESAS).map(function (k) {
            return '<option value="' + k + '">' + escapeHtml(EMPRESAS[k]) + '</option>';
        }).join('');
    }

    /* ---------- Normaliza lo que devuelve la API ---------- */
    function normalizarProducto(p) {
        return {
            id: Number(p.id),
            name: p.nombre || 'Sin nombre',
            price: Number(p.precio) || 0,
            companyId: p.empresa_id === null || p.empresa_id === undefined ? null : Number(p.empresa_id),
            resenaId: (function (r) { return r === null || r === undefined || r === '' ? null : Number(r); })(p.resena_id !== undefined ? p.resena_id : p['reseña_id']),
            img: p.url_imagen || '',
            video: p.url_video || '',
            desc: p.descripcion || '',
            rating: Number(p.calificacion) || 0
        };
    }

    async function apiRequest(url, options) {
        options = options || {};
        options.headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});

        var response = await fetch(url, options);
        var data = await response.json().catch(function () { return {}; });

        if (!response.ok) {
            throw new Error(data.message || 'No se pudo completar la operación.');
        }
        return data;
    }

    /* ---------- Filtro de empresas (según los productos cargados) ---------- */
    function fillCompanyFilter() {
        var current = selectFiltro.value;
        var ids = [];

        products.forEach(function (p) {
            if (p.companyId !== null && ids.indexOf(p.companyId) === -1) ids.push(p.companyId);
        });
        ids.sort(function (a, b) { return a - b; });

        selectFiltro.innerHTML = '<option value="">Todas las empresas</option>' +
            ids.map(function (id) {
                return '<option value="' + id + '">' + escapeHtml(companyName(id)) + '</option>';
            }).join('');

        selectFiltro.value = ids.some(function (id) { return String(id) === current; }) ? current : '';
    }

    /* ---------- Panel "Más": las demás columnas ---------- */
    function linkOrDash(url) {
        if (!url) return '—';
        if (!isSafeUrl(url)) return escapeHtml(url);
        return '<a href="' + escapeHtml(url) + '" target="_blank" rel="noopener">' + escapeHtml(url) + '</a>';
    }
    function extraItem(label, value) {
        return '<div class="pm-extra-item"><span class="label">' + label + '</span><span class="value">' + escapeHtml(value) + '</span></div>';
    }
    function extraHtml(p) {
        return '<div class="pm-extra-grid">' +
            extraItem('Reseña', p.resenaId || '—') +
            '<div class="pm-extra-item pm-extra-wide"><span class="label">Descripción</span><span class="value pm-extra-text">' + escapeHtml(p.desc || 'Sin descripción.') + '</span></div>' +
            '<div class="pm-extra-item pm-extra-wide"><span class="label">URL de la imagen</span><span class="value">' + linkOrDash(p.img) + '</span></div>' +
            '<div class="pm-extra-item pm-extra-wide"><span class="label">URL del video</span><span class="value">' + linkOrDash(p.video) + '</span></div>' +
        '</div>';
    }

    /* ---------- Render de la tabla ---------- */
    function render() {
        var text = inputBuscar.value.trim().toLowerCase();
        var empresa = selectFiltro.value;

        var list = products.filter(function (p) {
            var okName = p.name.toLowerCase().indexOf(text) !== -1;
            var okEmpresa = !empresa || String(p.companyId) === empresa;
            return okName && okEmpresa;
        });

        // Conserva la fila de encabezados (la primera)
        var header = tbody.querySelector('.table-top-row');
        tbody.innerHTML = '';
        tbody.appendChild(header);

        if (loadError) {
            var errorRow = document.createElement('tr');
            errorRow.className = 'table-row sin-resultados';
            errorRow.innerHTML = '<td colspan="5">' + escapeHtml(loadError) + '</td>';
            tbody.appendChild(errorRow);
            mensaje.textContent = loadError;
            countEl.textContent = '0 productos';
            return;
        }

        if (!list.length) {
            var empty = document.createElement('tr');
            empty.className = 'table-row sin-resultados';
            empty.innerHTML = '<td colspan="5"><strong>No se encontraron productos.</strong><span>Prueba con otro nombre o empresa.</span></td>';
            tbody.appendChild(empty);
        }

        list.forEach(function (p) {
            var tr = document.createElement('tr');
            tr.className = 'table-row ticket-row';
            tr.innerHTML =
                '<td class="table-wrapper wrapper-product">' +
                    '<div class="wrapper">' +
                        '<div class="wrapper-img"><img src="' + escapeHtml(p.img || FALLBACK_IMG) + '" alt="' + escapeHtml(p.name) + '"></div>' +
                        '<div class="wrapper-content"><h5 class="heading">' + escapeHtml(p.name) + '</h5></div>' +
                    '</div>' +
                '</td>' +
                '<td class="table-wrapper pm-td-emp" data-label="EMPRESA"><div class="table-wrapper-center"><span class="pm-chip">' + escapeHtml(companyName(p.companyId)) + '</span></div></td>' +
                '<td class="table-wrapper pm-td-cal" data-label="CALIFICACIÓN"><div class="table-wrapper-center"><span class="pm-rating" aria-label="Rating ' + p.rating.toFixed(1) + ' of 5"><span class="pm-star" aria-hidden="true">★</span>' + p.rating.toFixed(1) + '</span></div></td>' +
                '<td class="table-wrapper pm-td-price" data-label="PRECIO"><div class="table-wrapper-center"><span class="pm-price">' + money(p.price) + '</span></div></td>' +
                '<td class="table-wrapper pm-td-act" data-label="ACCIONES">' +
                    '<div class="pm-actions">' +
                        '<button type="button" class="pm-more" data-action="more" aria-expanded="false">Más</button>' +
                        '<a href="#" class="pm-btn view" data-action="view" data-id="' + p.id + '" title="View" aria-label="View">' +
                            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>' +
                        '</a>' +
                        '<a href="#" class="pm-btn edit" data-action="edit" data-id="' + p.id + '" title="Edit" aria-label="Edit">' +
                            '<svg width="14" height="14" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 2L16 7M2 16H7L16.5 6.5C17.3284 5.67157 17.3284 4.32843 16.5 3.5V3.5C15.6716 2.67157 14.3284 2.67157 13.5 3.5L4 13V16H2V14Z" stroke="#2D3748" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
                        '</a>' +
                        '<a href="#" class="pm-btn delete" data-action="delete" data-id="' + p.id + '" title="Delete" aria-label="Delete">' +
                            '<svg width="14" height="14" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.7879 5.95508C14.7102 6.91333 14.6353 7.84896 14.5582 8.7853C14.3801 10.9315 14.2028 13.0776 14.0219 15.2238C13.9604 15.9503 13.9208 16.6802 13.8176 17.4018C13.7074 18.1756 13.0827 18.719 12.3039 18.7225C9.39528 18.7352 6.48733 18.7367 3.57867 18.7218C2.71582 18.7176 2.09748 18.0823 2.01904 17.158C1.79291 14.4959 1.58161 11.8332 1.36254 9.17114C1.28269 8.19735 1.19859 7.22426 1.11733 6.25117C1.10955 6.15931 1.10673 6.06744 1.10107 5.95578C5.66688 5.95508 10.2171 5.95508 14.7879 5.95508Z" fill="#EB5757"/></svg>' +
                        '</a>' +
                    '</div>' +
                '</td>';

            // Si la imagen falla, usa la imagen por defecto
            var rowImg = tr.querySelector('img');
            if (rowImg) {
                rowImg.addEventListener('error', function () {
                    rowImg.onerror = null;
                    rowImg.src = FALLBACK_IMG;
                });
            }

            var extra = document.createElement('tr');
            extra.className = 'pm-extra';
            extra.hidden = true;
            extra.innerHTML = '<td colspan="5">' + extraHtml(p) + '</td>';

            tbody.appendChild(tr);
            tbody.appendChild(extra);
        });

        countEl.textContent = list.length + (list.length === 1 ? ' producto' : ' productos');

        if (!text && !empresa) {
            mensaje.textContent = 'Escribe un nombre para buscar productos.';
        } else {
            mensaje.textContent = list.length + (list.length === 1 ? ' producto encontrado.' : ' productos encontrados.');
        }
    }

    /* ---------- Mostrar más / menos ---------- */
    function toggleMore(btn) {
        var extra = btn.closest('tr').nextElementSibling;
        var open = extra.hidden;
        extra.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.textContent = open ? 'Menos' : 'Más';
    }

    /* ---------- Cargar productos desde la API ---------- */
    async function loadProducts() {
        loadError = '';
        mensaje.textContent = 'Cargando productos...';
        tbody.setAttribute('aria-busy', 'true');

        try {
            var data = await apiRequest(API_URL);
            products = (Array.isArray(data) ? data : []).map(normalizarProducto);
            fillCompanyFilter();
        } catch (error) {
            products = [];
            loadError = error.message || 'No se pudieron cargar los productos.';
            fillCompanyFilter();
        } finally {
            tbody.removeAttribute('aria-busy');
        }

        render();
    }

    /* ---------- Ver producto (usa los mismos datos ya cargados de la lista) ---------- */
    function openView(p) {
        document.getElementById('view-prod-img').src = p.img || FALLBACK_IMG;
        document.getElementById('view-prod-name').textContent    = p.name;
        document.getElementById('view-prod-rating').textContent  = '★ ' + p.rating.toFixed(1);
        document.getElementById('view-prod-price').textContent   = money(p.price);
        document.getElementById('view-prod-empresa').textContent = companyName(p.companyId);
        document.getElementById('view-prod-resena').textContent  = p.resenaId || '—';
        document.getElementById('view-prod-desc').textContent    = p.desc || 'Sin descripción.';

        var videoBox  = document.getElementById('view-prod-video-box');
        var videoLink = document.getElementById('view-prod-video');
        if (p.video && isSafeUrl(p.video)) {
            videoLink.href = p.video;
            videoLink.textContent = 'Abrir video';
            videoBox.hidden = false;
        } else {
            videoLink.removeAttribute('href');
            videoBox.hidden = true;
        }

        modalAction('.view-product-modal');
    }

    /* ---------- Editar producto: precarga el formulario ---------- */
    function openEdit(p) {
        // Si la empresa del producto no está en la lista, la agrega al select
        if (p.companyId !== null && !EMPRESAS[p.companyId]) {
            var opt = document.createElement('option');
            opt.value = p.companyId;
            opt.textContent = companyName(p.companyId);
            f.empresa.appendChild(opt);
        }

        f.title.textContent = 'Edit Product';
        f.id.value      = p.id;
        f.name.value    = p.name;
        f.empresa.value = p.companyId === null ? '' : p.companyId;
        f.resena.value  = p.resenaId || '';
        f.price.value   = p.price;
        f.rating.value  = p.rating;
        f.desc.value    = p.desc;
        f.img.value     = p.img;
        f.video.value   = p.video;

        modalAction('.product-modal');
    }

    /* ---------- Guardar cambios con PATCH ---------- */
    async function saveProduct(e) {
        e.preventDefault();

        var id     = parseInt(f.id.value, 10);
        var name   = f.name.value.trim();
        var desc   = f.desc.value.trim();
        var price  = parseFloat(f.price.value);
        var rating = parseFloat(f.rating.value);

        if (!id || !name || !desc || isNaN(price) || isNaN(rating) ||
            price < 0 || rating < 0 || rating > 5) {
            alert('Completa nombre, precio, calificación (0-5) y descripción con valores válidos.');
            return;
        }

        var payload = {
            id: id,
            nombre: name,
            empresa_id: f.empresa.value ? parseInt(f.empresa.value, 10) : null,
            resena_id: f.resena.value ? parseInt(f.resena.value, 10) : null,
            precio: price,
            calificacion: rating,
            descripcion: desc,
            url_imagen: f.img.value.trim(),
            url_video: f.video.value.trim()
        };

        try {
            await apiRequest(API_URL, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            modalAction('.product-modal');
            await loadProducts();   // vuelve a leer de la BD: la tabla y "Ver" muestran lo guardado
        } catch (error) {
            alert(error.message || 'No se pudo actualizar el producto.');
        }
    }

    /* ---------- Eliminar producto con DELETE ---------- */
    async function deleteProduct(p) {
        if (!confirm('Delete "' + p.name + '"? Su imagen y video también se eliminarán si ningún otro producto los usa.')) return;

        try {
            await apiRequest(API_URL + '?id=' + encodeURIComponent(p.id), { method: 'DELETE' });
            await loadProducts();
        } catch (error) {
            alert(error.message || 'No se pudo eliminar el producto.');
        }
    }

    /* ---------- Eventos ---------- */
    // Delegación: un solo listener para más / ver / editar / eliminar
    tbody.addEventListener('click', function (e) {
        var el = e.target.closest('[data-action]');
        if (!el) return;
        e.preventDefault();

        var action = el.getAttribute('data-action');
        if (action === 'more') { toggleMore(el); return; }

        var p = findProduct(parseInt(el.getAttribute('data-id'), 10));
        if (!p) return;

        if (action === 'view')   openView(p);
        if (action === 'edit')   openEdit(p);
        if (action === 'delete') deleteProduct(p);
    });

    document.getElementById('btn-save-product').addEventListener('click', saveProduct);
    inputBuscar.addEventListener('input', render);
    selectFiltro.addEventListener('change', render);
    document.addEventListener('producto:creado', loadProducts);

    /* ---------- Inicio ---------- */
    fillEmpresaSelect();
    loadProducts();
})();
</script>
<!-- ===== FIN PESTAÑA MANAGE PRODUCTS ===== -->

                    <!-- Demás pestañas: pega aquí tu contenido original -->
                    <div class="tab-pane fade" id="v-pills-order" role="tabpanel" aria-labelledby="v-pills-order-tab" tabindex="0"><!-- Order --></div>
                    <div class="tab-pane fade" id="v-pills-wishlist" role="tabpanel" aria-labelledby="v-pills-wishlist-tab" tabindex="0"><!-- Wishlist --></div>
                    <div class="tab-pane fade" id="v-pills-address" role="tabpanel" aria-labelledby="v-pills-address-tab" tabindex="0"><!-- Address --></div>
                    <div class="tab-pane fade" id="v-pills-review" role="tabpanel" aria-labelledby="v-pills-review-tab" tabindex="0"><!-- Reviews --></div>
                    <div class="tab-pane fade" id="v-pills-password" role="tabpanel" aria-labelledby="v-pills-password-tab" tabindex="0"><!-- Change Password --></div>

                    <!-- ===== PESTAÑA SUPPORT TICKET ===== -->
                    <div class="tab-pane fade" id="v-pills-ticket" role="tabpanel"
                        aria-labelledby="v-pills-ticket-tab" tabindex="0">
                        <div class="cart-section">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                <h5 class="heading">Support Tickets</h5>
                                <button type="button" class="shop-btn" id="btn-open-ticket-modal">New Ticket</button>
                            </div>

                            <!-- Filtros: búsqueda por asunto/folio y estado -->
                            <section class="filtros-productos" id="filtros-support-tickets">
                                <div class="filtro-campo filtro-busqueda">
                                    <label for="buscar-ticket">
                                        <span aria-hidden="true">⌕</span>
                                        Buscar ticket por asunto o folio
                                    </label>
                                    <input type="search" id="buscar-ticket" class="control-filtro"
                                        placeholder="Ej. #TCK-102 o problema con pedido..." autocomplete="off">
                                </div>

                                <div class="filtro-campo filtro-categoria">
                                    <label for="estado-ticket">
                                        <span aria-hidden="true">◇</span>
                                        Estado
                                    </label>
                                    <select id="estado-ticket" class="control-filtro">
                                        <option value="">Todos los estados</option>
                                        <option value="Abierto">Abierto</option>
                                        <option value="En proceso">En proceso</option>
                                        <option value="Cerrado">Cerrado</option>
                                    </select>
                                </div>

                                <p id="mensaje-busqueda-tickets" class="mensaje-filtro" role="status" aria-live="polite">
                                    Mostrando todos los tickets de soporte.
                                </p>
                            </section>

                            <style>
                                #v-pills-ticket .st-scope { container-name: st; container-type: inline-size; min-width: 0; }

                                #v-pills-ticket .st-card {
                                    background: #fff; border: 1px solid #e8ebf3; border-radius: 18px;
                                    box-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 10px 28px rgba(16, 24, 40, .05);
                                    overflow: hidden;
                                }
                                #v-pills-ticket .st-card-head {
                                    display: flex; align-items: center; justify-content: space-between; gap: 12px;
                                    padding: 16px 20px; border-bottom: 1px solid #e8ebf3;
                                }
                                #v-pills-ticket .st-card-title { font-size: 16px; font-weight: 700; color: #1f2937; }
                                #v-pills-ticket .st-count {
                                    padding: 3px 12px; border-radius: 999px; background: #f1f5f9; color: #475569;
                                    font-size: 12px; font-weight: 600; white-space: nowrap;
                                }

                                #v-pills-ticket .st-table { width: 100%; table-layout: fixed; border-collapse: collapse; margin: 0; }
                                #v-pills-ticket .st-table,
                                #v-pills-ticket .st-table tbody { display: block; width: 100%; }
                                #v-pills-ticket .st-table { --st-cols: 120px minmax(0, 1fr) 130px 130px 180px; }

                                #v-pills-ticket .st-table tr.st-top-row,
                                #v-pills-ticket .st-table tr.st-row {
                                    display: grid; grid-template-columns: var(--st-cols); align-items: stretch;
                                }
                                #v-pills-ticket .st-table tr.st-top-row { background: #f7f8fc; }
                                #v-pills-ticket .st-table tr.st-top-row td {
                                    padding: 12px 14px; border-bottom: 1px solid #e8ebf3; min-width: 0;
                                }
                                #v-pills-ticket .st-table .st-heading {
                                    margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .4px;
                                    color: #64748b; white-space: nowrap;
                                }

                                #v-pills-ticket .st-table tr.st-row {
                                    background: #fff; border-bottom: 1px solid #eef0f6; transition: background .15s;
                                }
                                #v-pills-ticket .st-table tr.st-row:hover { background: #fafbff; }
                                #v-pills-ticket .st-table tr.st-row td {
                                    min-width: 0; padding: 16px 14px; vertical-align: middle; text-align: left;
                                    overflow-wrap: anywhere; word-break: break-word;
                                }

                                #v-pills-ticket .st-folio { font-weight: 700; color: #1f2937; font-size: 13px; }
                                #v-pills-ticket .st-subject-title { margin: 0 0 3px; font-size: 15px; font-weight: 600; color: #1f2937; }
                                #v-pills-ticket .st-subject-meta { font-size: 12px; color: #64748b; }
                                #v-pills-ticket .st-date { font-size: 13px; color: #475569; white-space: nowrap; }

                                #v-pills-ticket .st-badge {
                                    display: inline-block; padding: 4px 11px; border-radius: 999px;
                                    font-size: 12px; font-weight: 600; white-space: nowrap;
                                }
                                #v-pills-ticket .st-badge.abierto { background: #ecfdf5; color: #059669; }
                                #v-pills-ticket .st-badge.proceso { background: #fdf6e7; color: #8a5d0c; }
                                #v-pills-ticket .st-badge.cerrado { background: #f1f5f9; color: #475569; }

                                #v-pills-ticket .st-actions { display: flex; align-items: center; gap: 8px; }
                                #v-pills-ticket .st-btn {
                                    padding: 6px 12px; border-radius: 10px; border: 1px solid #e5e7eb;
                                    background: #fff; color: #1f2937; font-size: 12px; font-weight: 600;
                                    cursor: pointer; transition: background .15s, border-color .15s; white-space: nowrap;
                                }
                                #v-pills-ticket .st-btn:hover { background: #f8fafc; border-color: #cbd5e1; }
                                #v-pills-ticket .st-btn.close-btn:hover { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }

                                #v-pills-ticket .st-empty { display: block; text-align: center; padding: 40px 14px; color: #8d7b52; }
                                #v-pills-ticket .st-empty strong { display: block; font-size: 15px; color: #564d24; margin-bottom: 4px; }

                                .ticket-detail-modal .modal-main {
                                    max-width: 560px; width: 92%; background: #fff; border-radius: 24px;
                                    padding: 32px; box-shadow: 0 20px 40px rgba(45, 55, 72, 0.12); border: 1px solid #edf2f7;
                                }
                                .ticket-message-box {
                                    background: #f8fafc; border: 1px solid #e8ebf3; border-radius: 14px;
                                    padding: 16px; margin-bottom: 18px; color: #334155; font-size: 14px; line-height: 1.6;
                                }

                                @container st (min-width: 820px) {
                                    #v-pills-ticket .st-table tr.st-top-row td,
                                    #v-pills-ticket .st-table tr.st-row td { display: flex; align-items: center; }
                                }

                                @container st (max-width: 819px) {
                                    #v-pills-ticket .st-card { background: transparent; border: 0; box-shadow: none; }
                                    #v-pills-ticket .st-card-head { padding: 0 2px 12px; border-bottom: 0; }
                                    #v-pills-ticket .st-table tr.st-top-row { display: none; }
                                    #v-pills-ticket .st-table tr.st-row {
                                        display: flex; flex-wrap: wrap; align-items: center;
                                        background: #fff; border: 1px solid #e8ebf3; border-radius: 16px;
                                        padding: 10px 0 0; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(16, 24, 40, .04);
                                    }
                                    #v-pills-ticket .st-table tr.st-row td { padding: 6px 16px; }
                                    #v-pills-ticket .st-table tr.st-row td.st-col-subject { flex: 1 0 100%; }
                                    #v-pills-ticket .st-table tr.st-row td.st-col-actions {
                                        flex: 1 0 100%; margin-top: 8px; padding: 12px 16px; border-top: 1px solid #eef0f6;
                                    }
                                }
                            </style>

                            <!-- ================= Modal Crear Ticket ================= -->
                            <div class="modal-wrapper create-ticket-modal">
                                <div onclick="modalAction('.create-ticket-modal')" class="anywhere-away"></div>
                                <div class="login-section account-section modal-main">
                                    <div class="review-form">
                                        <div class="review-content">
                                            <h5 class="comment-title">Create Support Ticket</h5>
                                            <div class="close-btn">
                                                <img src="assets/images/homepage-one/close-btn.png"
                                                    onclick="modalAction('.create-ticket-modal')" alt="close-btn">
                                            </div>
                                        </div>

                                        <div class="review-form-name address-form">
                                            <label for="ticket-subject" class="form-label">Subject*</label>
                                            <input type="text" id="ticket-subject" class="form-control" placeholder="Describe the issue briefly">
                                        </div>

                                        <div class="account-inner-form">
                                            <div class="review-form-name">
                                                <label for="ticket-category" class="form-label">Category*</label>
                                                <select id="ticket-category" class="form-control">
                                                    <option value="Orders">Orders</option>
                                                    <option value="Payments">Payments</option>
                                                    <option value="Account">Account</option>
                                                    <option value="Products">Products</option>
                                                </select>
                                            </div>
                                            <div class="review-form-name">
                                                <label for="ticket-priority" class="form-label">Priority*</label>
                                                <select id="ticket-priority" class="form-control">
                                                    <option value="Low">Low</option>
                                                    <option value="Medium" selected>Medium</option>
                                                    <option value="High">High</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-form-name address-form">
                                            <label for="ticket-message" class="form-label">Message*</label>
                                            <textarea id="ticket-message" cols="10" rows="4" class="form-control"
                                                placeholder="Write all details so we can help you..."></textarea>
                                        </div>

                                        <div class="login-btn text-center">
                                            <a href="#" id="btn-submit-ticket" class="shop-btn">Send Ticket</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ================= Modal Detalle Ticket ================= -->
                            <div class="modal-wrapper ticket-detail-modal">
                                <div onclick="modalAction('.ticket-detail-modal')" class="anywhere-away"></div>
                                <div class="login-section account-section modal-main">
                                    <div class="review-form">
                                        <div class="review-content">
                                            <h5 class="comment-title" id="detail-ticket-title">Ticket Details</h5>
                                            <div class="close-btn">
                                                <img src="assets/images/homepage-one/close-btn.png"
                                                    onclick="modalAction('.ticket-detail-modal')" alt="close-btn">
                                            </div>
                                        </div>

                                        <div class="view-details-grid">
                                            <div class="view-detail-card">
                                                <span class="label">Folio</span>
                                                <span class="value" id="detail-ticket-folio"></span>
                                            </div>
                                            <div class="view-detail-card">
                                                <span class="label">Category</span>
                                                <span class="value" id="detail-ticket-category"></span>
                                            </div>
                                            <div class="view-detail-card">
                                                <span class="label">Status</span>
                                                <span class="value" id="detail-ticket-status"></span>
                                            </div>
                                        </div>

                                        <div class="ticket-message-box">
                                            <span class="label" style="display:block;font-size:11px;color:#64748b;font-weight:700;text-transform:uppercase;margin-bottom:6px;">Message</span>
                                            <p id="detail-ticket-message" style="margin:0;"></p>
                                        </div>

                                        <div class="login-btn text-center">
                                            <a href="#" onclick="modalAction('.ticket-detail-modal')" class="shop-btn"
                                                style="background: #f1f5f9; color: #475569; border-radius: 12px; font-weight: 600;">Close</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ================= Tabla de Tickets ================= -->
                            <div class="st-scope">
                                <div class="st-card">
                                    <div class="st-card-head">
                                        <span class="st-card-title">Ticket History</span>
                                        <span class="st-count" id="st-count">0 Tickets</span>
                                    </div>
                                    <table class="st-table">
                                        <tbody id="tickets-table-body">
                                            <tr class="st-top-row">
                                                <td><h5 class="st-heading">FOLIO</h5></td>
                                                <td><h5 class="st-heading">ASUNTO</h5></td>
                                                <td><h5 class="st-heading">ESTADO</h5></td>
                                                <td><h5 class="st-heading">FECHA</h5></td>
                                                <td><h5 class="st-heading">ACCIONES</h5></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    (function () {
                        'use strict';

                        var STORAGE_KEY = 'user_support_tickets_v1';
                        var defaultTickets = [
                            {
                                id: 1,
                                folio: '#TCK-101',
                                subject: 'Consulta sobre estado de envío',
                                category: 'Orders',
                                priority: 'Medium',
                                status: 'En proceso',
                                date: '2026-12-10',
                                message: 'Hola, quisiera confirmar si mi pedido ya salió a reparto.'
                            },
                            {
                                id: 2,
                                folio: '#TCK-102',
                                subject: 'Duda con comprobante de pago',
                                category: 'Payments',
                                priority: 'Low',
                                status: 'Cerrado',
                                date: '2026-12-05',
                                message: 'Ya quedó resuelto el folio del pago realizado.'
                            }
                        ];

                        var tickets = loadTickets();
                        var tbody = document.getElementById('tickets-table-body');
                        var inputBuscar = document.getElementById('buscar-ticket');
                        var selectEstado = document.getElementById('estado-ticket');
                        var mensaje = document.getElementById('mensaje-busqueda-tickets');
                        var countEl = document.getElementById('st-count');

                        function loadTickets() {
                            try {
                                var raw = localStorage.getItem(STORAGE_KEY);
                                if (!raw) {
                                    localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultTickets));
                                    return defaultTickets.slice();
                                }
                                var parsed = JSON.parse(raw);
                                return Array.isArray(parsed) ? parsed : defaultTickets.slice();
                            } catch (e) {
                                return defaultTickets.slice();
                            }
                        }

                        function saveTickets() {
                            try { localStorage.setItem(STORAGE_KEY, JSON.stringify(tickets)); } catch (e) {}
                        }

                        function escapeHtml(str) {
                            return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
                                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                            });
                        }

                        function badgeClass(status) {
                            if (status === 'Abierto') return 'abierto';
                            if (status === 'Cerrado') return 'cerrado';
                            return 'proceso';
                        }

                        function render() {
                            var q = inputBuscar.value.trim().toLowerCase();
                            var st = selectEstado.value;

                            var filtered = tickets.filter(function (t) {
                                var matchText = !q ||
                                    t.subject.toLowerCase().indexOf(q) !== -1 ||
                                    t.folio.toLowerCase().indexOf(q) !== -1;
                                var matchStatus = !st || t.status === st;
                                return matchText && matchStatus;
                            });

                            var header = tbody.querySelector('.st-top-row');
                            tbody.innerHTML = '';
                            tbody.appendChild(header);

                            if (!filtered.length) {
                                var empty = document.createElement('tr');
                                empty.className = 'st-empty';
                                empty.innerHTML = '<td colspan="5"><strong>No hay tickets que coincidan.</strong><span>Crea uno nuevo o limpia los filtros.</span></td>';
                                tbody.appendChild(empty);
                            } else {
                                filtered.forEach(function (t) {
                                    var tr = document.createElement('tr');
                                    tr.className = 'st-row';
                                    tr.innerHTML =
                                        '<td><span class="st-folio">' + escapeHtml(t.folio) + '</span></td>' +
                                        '<td class="st-col-subject">' +
                                            '<div>' +
                                                '<h6 class="st-subject-title">' + escapeHtml(t.subject) + '</h6>' +
                                                '<span class="st-subject-meta">' + escapeHtml(t.category) + ' · Prioridad ' + escapeHtml(t.priority) + '</span>' +
                                            '</div>' +
                                        '</td>' +
                                        '<td><span class="st-badge ' + badgeClass(t.status) + '">' + escapeHtml(t.status) + '</span></td>' +
                                        '<td><span class="st-date">' + escapeHtml(t.date) + '</span></td>' +
                                        '<td class="st-col-actions">' +
                                            '<div class="st-actions">' +
                                                '<button type="button" class="st-btn" data-ticket-action="view" data-id="' + t.id + '">Ver</button>' +
                                                (t.status !== 'Cerrado'
                                                    ? '<button type="button" class="st-btn close-btn" data-ticket-action="close" data-id="' + t.id + '">Cerrar</button>'
                                                    : '') +
                                            '</div>' +
                                        '</td>';
                                    tbody.appendChild(tr);
                                });
                            }

                            countEl.textContent = filtered.length + (filtered.length === 1 ? ' ticket' : ' tickets');
                            mensaje.textContent = filtered.length + (filtered.length === 1 ? ' ticket mostrado.' : ' tickets mostrados.');
                        }

                        document.getElementById('btn-open-ticket-modal').addEventListener('click', function () {
                            document.getElementById('ticket-subject').value = '';
                            document.getElementById('ticket-message').value = '';
                            modalAction('.create-ticket-modal');
                        });

                        document.getElementById('btn-submit-ticket').addEventListener('click', function (e) {
                            e.preventDefault();
                            var subject = document.getElementById('ticket-subject').value.trim();
                            var category = document.getElementById('ticket-category').value;
                            var priority = document.getElementById('ticket-priority').value;
                            var message = document.getElementById('ticket-message').value.trim();

                            if (!subject || !message) {
                                alert('Completa el asunto y el mensaje del ticket.');
                                return;
                            }

                            var nextNum = 101 + tickets.length;
                            tickets.unshift({
                                id: Date.now(),
                                folio: '#TCK-' + nextNum,
                                subject: subject,
                                category: category,
                                priority: priority,
                                status: 'Abierto',
                                date: new Date().toISOString().slice(0, 10),
                                message: message
                            });

                            saveTickets();
                            modalAction('.create-ticket-modal');
                            render();
                        });

                        tbody.addEventListener('click', function (e) {
                            var btn = e.target.closest('[data-ticket-action]');
                            if (!btn) return;
                            var id = Number(btn.getAttribute('data-id'));
                            var action = btn.getAttribute('data-ticket-action');
                            var ticket = tickets.find(function (item) { return item.id === id; });
                            if (!ticket) return;

                            if (action === 'view') {
                                document.getElementById('detail-ticket-title').textContent = ticket.subject;
                                document.getElementById('detail-ticket-folio').textContent = ticket.folio;
                                document.getElementById('detail-ticket-category').textContent = ticket.category;
                                document.getElementById('detail-ticket-status').textContent = ticket.status;
                                document.getElementById('detail-ticket-message').textContent = ticket.message;
                                modalAction('.ticket-detail-modal');
                            } else if (action === 'close') {
                                ticket.status = 'Cerrado';
                                saveTickets();
                                render();
                            }
                        });

                        inputBuscar.addEventListener('input', render);
                        selectEstado.addEventListener('change', render);
                        render();
                    })();
                    </script>
                    <!-- ===== FIN PESTAÑA SUPPORT TICKET ===== -->

                </div>
            </div>
        </div>
    </section>
    <!--------------- user-profile-section-end --------------->