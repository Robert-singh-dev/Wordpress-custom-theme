<?php

/**
 * Template Name: Home
 */

get_header();
?>

<style>
    .hero-banner{
        background-image: url("<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/hero-banner.webp");
    }
    .amenities-services-sec {
        background-image: url("<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/section.webp");
    }
    .experience-container {
        background-image: url("<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/experience-container-bg.webp");
    }
</style>

<section class="hero-banner">
</section>

<section class="sm-pd-v">
    <div class="container-main">
        <div class="d-flex justify-center align-center">
            <div class="main-content tac">
                <h1 class="heading-1">
                    Not just a residence, a resort lifestyle,
                    <span class="highlight">curated for you</span>
                </h1>

                <p class="text-1 opcty-7">
                    Still mornings by the Chapora river. The scent of salt in the air. The quiet rhythm of Portuguese lanes beneath coconut palms. Minutes from North Goa’s energy yet far from its rush.
                </p>
            </div>
        </div>

    </div>
</section>

<section class="res-section">
    <?php
    $upload_dir = wp_upload_dir();
    $resort_img_1 = $upload_dir['url'] . '/resort-img-1.webp';
    $resort_img_2 = $upload_dir['url'] . '/resort-img-2.webp';
    ?>

    <div class="resort-images">
        <img src="<?php echo esc_url($resort_img_1); ?>" alt="resort">
        <img src="<?php echo esc_url($resort_img_2); ?>" alt="resort">
    </div>
</section>

<section class="designed-sec md-tp sm-bp">
    <img class="svg-center" src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/svg-center.webp" alt="svg">
    <div class="container-main">
        <div class="designed-heading tac d-flex flex-column justify-center align-center">
            <h2 class="heading-2">Designed for Privacy, Planned for Harmony</h2>
            <p class="text-1 opcty-7"> Etereo 1 comprises Blocks A to F, featuring 1 & 2 BHK residences, with select units offering private plunge pools.</p>
        </div>

        <div class="tab-container d-flex align-center justify-center gap-16">
            <div class="tab active" data-tab="0">
                <span class="text-1">Block A</span>
            </div>
            <div class="tab" data-tab="1">
                <span class="text-1">Block B</span>
            </div>
            <div class="tab" data-tab="2">
                <span class="text-1">Block C</span>
            </div>
            <div class="tab" data-tab="3">
                <span class="text-1">Block D & E</span>
            </div>
            <div class="tab" data-tab="4">
                <span class="text-1">Block F</span>
            </div>
        </div>

        <div class="tab-body">

            <div class="tab-content active" data-content="0">

                <div class="d-flex flex-column-md justify-around">
                    <div>
                        <div>
                            
                            <div class="block-head">
                                <p class="text-3">Block A</p>
                            </div>

                            

                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <path d="M23.6683 12.2847L17.079 23.7765C15.6943 26.206 15.5874 29.2952 17.079 31.8965C19.3213 35.8071 24.3092 37.1595 28.2197 34.9172C32.1303 32.6749 33.4827 27.687 31.2404 23.7764L24.6511 12.2847C24.4334 11.9051 23.8859 11.9051 23.6683 12.2847Z" fill="white"/>
                                </svg>
                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Plunge pools in select 1st–3rd floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <g clip-path="url(#clip0_1_258)">
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                        <path d="M35.7306 23.2032L35.1366 22.8577C33.0909 21.6667 32.0923 19.2562 32.6969 16.9673L32.8723 16.303C33.0418 15.66 32.4546 15.0727 31.8117 15.2423L31.1474 15.4177C28.8586 16.0225 26.448 15.0239 25.2571 12.9782L24.9116 12.3842C24.5767 11.8094 23.7463 11.8094 23.4114 12.3842L23.0661 12.9782C21.875 15.0239 19.4646 16.0223 17.1757 15.4177L16.5114 15.2423C15.8684 15.0727 15.2811 15.66 15.4507 16.303L15.6261 16.9673C16.2309 19.2562 15.2323 21.6667 13.1866 22.8577L12.5926 23.2032C12.0178 23.5379 12.0178 24.3685 12.5926 24.7032L13.1866 25.0487C15.2323 26.2396 16.2309 28.6502 15.6261 30.939L15.4507 31.6033C15.2811 32.2464 15.8684 32.8336 16.5114 32.6641L17.1757 32.4887C19.4646 31.8839 21.875 32.8825 23.0661 34.9282L23.4114 35.5222C23.7463 36.0968 24.5767 36.0968 24.9116 35.5222L25.2571 34.9282C26.448 32.8825 28.8584 31.8839 31.1474 32.4887L31.8117 32.6641C32.4546 32.8336 33.0418 32.2464 32.8723 31.6033L32.6969 30.939C32.0923 28.6502 33.0909 26.2396 35.1366 25.0487L35.7306 24.7032C36.3052 24.3685 36.3052 23.5379 35.7306 23.2032ZM24.1614 31.3426C20.0871 31.3426 16.772 28.0275 16.772 23.9532C16.772 19.8787 20.0871 16.5636 24.1614 16.5636C28.2359 16.5636 31.551 19.8787 31.551 23.9532C31.551 28.0275 28.2359 31.3426 24.1614 31.3426Z" fill="white"/>
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_258">
                                            <rect width="24" height="24" fill="white" transform="translate(12.1616 12)"/>
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Private terraces in top-floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div>
                            <a href="#" class="primary-btn">View Details</a>
                        </div>
                    </div>

                    <div class="slider">

                        <div class="arrow-container d-flex justify-end gap-8">
                        <div class="arrow-btn prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 12L4 12M4 12L10 18M4 12L10 6"
                                    stroke="currentColor" stroke-opacity="0.6"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="arrow-btn next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18"
                                    stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        </div>

                        <!-- Slides -->
                        <div class="slides">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/slider-img-1.webp" class="slide active">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-1.webp" class="slide">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-2.webp" class="slide">
                        </div>

                        <!-- Pagination -->
                        <div class="pagination"></div>
                        
                    </div>

                </div>

            </div>

            </div>

            <div class="tab-content" data-content="1">
                <div class="d-flex flex-column-md justify-around">
                    <div>
                        <div>
                            
                            <div class="block-head">
                                <p class="text-3">Block B</p>
                            </div>

                            

                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <path d="M23.6683 12.2847L17.079 23.7765C15.6943 26.206 15.5874 29.2952 17.079 31.8965C19.3213 35.8071 24.3092 37.1595 28.2197 34.9172C32.1303 32.6749 33.4827 27.687 31.2404 23.7764L24.6511 12.2847C24.4334 11.9051 23.8859 11.9051 23.6683 12.2847Z" fill="white"/>
                                </svg>
                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Plunge pools in select 1st–3rd floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <g clip-path="url(#clip0_1_258)">
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                        <path d="M35.7306 23.2032L35.1366 22.8577C33.0909 21.6667 32.0923 19.2562 32.6969 16.9673L32.8723 16.303C33.0418 15.66 32.4546 15.0727 31.8117 15.2423L31.1474 15.4177C28.8586 16.0225 26.448 15.0239 25.2571 12.9782L24.9116 12.3842C24.5767 11.8094 23.7463 11.8094 23.4114 12.3842L23.0661 12.9782C21.875 15.0239 19.4646 16.0223 17.1757 15.4177L16.5114 15.2423C15.8684 15.0727 15.2811 15.66 15.4507 16.303L15.6261 16.9673C16.2309 19.2562 15.2323 21.6667 13.1866 22.8577L12.5926 23.2032C12.0178 23.5379 12.0178 24.3685 12.5926 24.7032L13.1866 25.0487C15.2323 26.2396 16.2309 28.6502 15.6261 30.939L15.4507 31.6033C15.2811 32.2464 15.8684 32.8336 16.5114 32.6641L17.1757 32.4887C19.4646 31.8839 21.875 32.8825 23.0661 34.9282L23.4114 35.5222C23.7463 36.0968 24.5767 36.0968 24.9116 35.5222L25.2571 34.9282C26.448 32.8825 28.8584 31.8839 31.1474 32.4887L31.8117 32.6641C32.4546 32.8336 33.0418 32.2464 32.8723 31.6033L32.6969 30.939C32.0923 28.6502 33.0909 26.2396 35.1366 25.0487L35.7306 24.7032C36.3052 24.3685 36.3052 23.5379 35.7306 23.2032ZM24.1614 31.3426C20.0871 31.3426 16.772 28.0275 16.772 23.9532C16.772 19.8787 20.0871 16.5636 24.1614 16.5636C28.2359 16.5636 31.551 19.8787 31.551 23.9532C31.551 28.0275 28.2359 31.3426 24.1614 31.3426Z" fill="white"/>
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_258">
                                            <rect width="24" height="24" fill="white" transform="translate(12.1616 12)"/>
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Private terraces in top-floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div>
                            <a href="#" class="primary-btn">View Details</a>
                        </div>
                    </div>

                    <div class="slider">

                        <div class="arrow-container d-flex justify-end gap-8">
                        <div class="arrow-btn prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 12L4 12M4 12L10 18M4 12L10 6"
                                    stroke="currentColor" stroke-opacity="0.6"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="arrow-btn next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18"
                                    stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        </div>

                        <!-- Slides -->
                        <div class="slides">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/slider-img-1.webp" class="slide active">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-1.webp" class="slide">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-2.webp" class="slide">
                        </div>

                        <!-- Pagination -->
                        <div class="pagination"></div>
                        
                    </div>

                </div>
            </div>

            <div class="tab-content" data-content="2">
                <div class="d-flex flex-column-md justify-around">
                    <div>
                        <div>
                            
                            <div class="block-head">
                                <p class="text-3">Block C</p>
                            </div>

                            

                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <path d="M23.6683 12.2847L17.079 23.7765C15.6943 26.206 15.5874 29.2952 17.079 31.8965C19.3213 35.8071 24.3092 37.1595 28.2197 34.9172C32.1303 32.6749 33.4827 27.687 31.2404 23.7764L24.6511 12.2847C24.4334 11.9051 23.8859 11.9051 23.6683 12.2847Z" fill="white"/>
                                </svg>
                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Plunge pools in select 1st–3rd floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <g clip-path="url(#clip0_1_258)">
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                        <path d="M35.7306 23.2032L35.1366 22.8577C33.0909 21.6667 32.0923 19.2562 32.6969 16.9673L32.8723 16.303C33.0418 15.66 32.4546 15.0727 31.8117 15.2423L31.1474 15.4177C28.8586 16.0225 26.448 15.0239 25.2571 12.9782L24.9116 12.3842C24.5767 11.8094 23.7463 11.8094 23.4114 12.3842L23.0661 12.9782C21.875 15.0239 19.4646 16.0223 17.1757 15.4177L16.5114 15.2423C15.8684 15.0727 15.2811 15.66 15.4507 16.303L15.6261 16.9673C16.2309 19.2562 15.2323 21.6667 13.1866 22.8577L12.5926 23.2032C12.0178 23.5379 12.0178 24.3685 12.5926 24.7032L13.1866 25.0487C15.2323 26.2396 16.2309 28.6502 15.6261 30.939L15.4507 31.6033C15.2811 32.2464 15.8684 32.8336 16.5114 32.6641L17.1757 32.4887C19.4646 31.8839 21.875 32.8825 23.0661 34.9282L23.4114 35.5222C23.7463 36.0968 24.5767 36.0968 24.9116 35.5222L25.2571 34.9282C26.448 32.8825 28.8584 31.8839 31.1474 32.4887L31.8117 32.6641C32.4546 32.8336 33.0418 32.2464 32.8723 31.6033L32.6969 30.939C32.0923 28.6502 33.0909 26.2396 35.1366 25.0487L35.7306 24.7032C36.3052 24.3685 36.3052 23.5379 35.7306 23.2032ZM24.1614 31.3426C20.0871 31.3426 16.772 28.0275 16.772 23.9532C16.772 19.8787 20.0871 16.5636 24.1614 16.5636C28.2359 16.5636 31.551 19.8787 31.551 23.9532C31.551 28.0275 28.2359 31.3426 24.1614 31.3426Z" fill="white"/>
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_258">
                                            <rect width="24" height="24" fill="white" transform="translate(12.1616 12)"/>
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Private terraces in top-floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div>
                            <a href="#" class="primary-btn">View Details</a>
                        </div>
                    </div>

                    <div class="slider">

                        <div class="arrow-container d-flex justify-end gap-8">
                        <div class="arrow-btn prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 12L4 12M4 12L10 18M4 12L10 6"
                                    stroke="currentColor" stroke-opacity="0.6"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="arrow-btn next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18"
                                    stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        </div>

                        <!-- Slides -->
                        <div class="slides">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/slider-img-1.webp" class="slide active">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-1.webp" class="slide">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-2.webp" class="slide">
                        </div>

                        <!-- Pagination -->
                        <div class="pagination"></div>
                        
                    </div>

                </div>
            </div>

            <div class="tab-content" data-content="3">
                <div class="d-flex flex-column-md justify-around">
                    <div>
                        <div>
                            <div class="block-head">
                                <p class="text-3">Block D & E</p>
                            </div>

                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <path d="M23.6683 12.2847L17.079 23.7765C15.6943 26.206 15.5874 29.2952 17.079 31.8965C19.3213 35.8071 24.3092 37.1595 28.2197 34.9172C32.1303 32.6749 33.4827 27.687 31.2404 23.7764L24.6511 12.2847C24.4334 11.9051 23.8859 11.9051 23.6683 12.2847Z" fill="white"/>
                                </svg>
                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Plunge pools in select 1st–3rd floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <g clip-path="url(#clip0_1_258)">
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                        <path d="M35.7306 23.2032L35.1366 22.8577C33.0909 21.6667 32.0923 19.2562 32.6969 16.9673L32.8723 16.303C33.0418 15.66 32.4546 15.0727 31.8117 15.2423L31.1474 15.4177C28.8586 16.0225 26.448 15.0239 25.2571 12.9782L24.9116 12.3842C24.5767 11.8094 23.7463 11.8094 23.4114 12.3842L23.0661 12.9782C21.875 15.0239 19.4646 16.0223 17.1757 15.4177L16.5114 15.2423C15.8684 15.0727 15.2811 15.66 15.4507 16.303L15.6261 16.9673C16.2309 19.2562 15.2323 21.6667 13.1866 22.8577L12.5926 23.2032C12.0178 23.5379 12.0178 24.3685 12.5926 24.7032L13.1866 25.0487C15.2323 26.2396 16.2309 28.6502 15.6261 30.939L15.4507 31.6033C15.2811 32.2464 15.8684 32.8336 16.5114 32.6641L17.1757 32.4887C19.4646 31.8839 21.875 32.8825 23.0661 34.9282L23.4114 35.5222C23.7463 36.0968 24.5767 36.0968 24.9116 35.5222L25.2571 34.9282C26.448 32.8825 28.8584 31.8839 31.1474 32.4887L31.8117 32.6641C32.4546 32.8336 33.0418 32.2464 32.8723 31.6033L32.6969 30.939C32.0923 28.6502 33.0909 26.2396 35.1366 25.0487L35.7306 24.7032C36.3052 24.3685 36.3052 23.5379 35.7306 23.2032ZM24.1614 31.3426C20.0871 31.3426 16.772 28.0275 16.772 23.9532C16.772 19.8787 20.0871 16.5636 24.1614 16.5636C28.2359 16.5636 31.551 19.8787 31.551 23.9532C31.551 28.0275 28.2359 31.3426 24.1614 31.3426Z" fill="white"/>
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_258">
                                            <rect width="24" height="24" fill="white" transform="translate(12.1616 12)"/>
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Private terraces in top-floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div>
                            <a href="#" class="primary-btn">View Details</a>
                        </div>
                    </div>

                    <div class="slider">

                        <div class="arrow-container d-flex justify-end gap-8">
                        <div class="arrow-btn prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 12L4 12M4 12L10 18M4 12L10 6"
                                    stroke="currentColor" stroke-opacity="0.6"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="arrow-btn next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18"
                                    stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        </div>

                        <!-- Slides -->
                        <div class="slides">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/slider-img-1.webp" class="slide active">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-1.webp" class="slide">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-2.webp" class="slide">
                        </div>

                        <!-- Pagination -->
                        <div class="pagination"></div>
                        
                    </div>

                </div>
            </div>

            <div class="tab-content" data-content="4">
                <div class="d-flex flex-column-md justify-around">
                    <div>
                        <div>
                            
                            <div class="block-head">
                                <p class="text-3">Block D</p>
                            </div>

                            

                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <path d="M23.6683 12.2847L17.079 23.7765C15.6943 26.206 15.5874 29.2952 17.079 31.8965C19.3213 35.8071 24.3092 37.1595 28.2197 34.9172C32.1303 32.6749 33.4827 27.687 31.2404 23.7764L24.6511 12.2847C24.4334 11.9051 23.8859 11.9051 23.6683 12.2847Z" fill="white"/>
                                </svg>
                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Plunge pools in select 1st–3rd floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="block-spec d-flex align-start gap-24">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="12" fill="white" fill-opacity="0.18"/>
                                    <g clip-path="url(#clip0_1_258)">
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                        <path d="M35.7306 23.2032L35.1366 22.8577C33.0909 21.6667 32.0923 19.2562 32.6969 16.9673L32.8723 16.303C33.0418 15.66 32.4546 15.0727 31.8117 15.2423L31.1474 15.4177C28.8586 16.0225 26.448 15.0239 25.2571 12.9782L24.9116 12.3842C24.5767 11.8094 23.7463 11.8094 23.4114 12.3842L23.0661 12.9782C21.875 15.0239 19.4646 16.0223 17.1757 15.4177L16.5114 15.2423C15.8684 15.0727 15.2811 15.66 15.4507 16.303L15.6261 16.9673C16.2309 19.2562 15.2323 21.6667 13.1866 22.8577L12.5926 23.2032C12.0178 23.5379 12.0178 24.3685 12.5926 24.7032L13.1866 25.0487C15.2323 26.2396 16.2309 28.6502 15.6261 30.939L15.4507 31.6033C15.2811 32.2464 15.8684 32.8336 16.5114 32.6641L17.1757 32.4887C19.4646 31.8839 21.875 32.8825 23.0661 34.9282L23.4114 35.5222C23.7463 36.0968 24.5767 36.0968 24.9116 35.5222L25.2571 34.9282C26.448 32.8825 28.8584 31.8839 31.1474 32.4887L31.8117 32.6641C32.4546 32.8336 33.0418 32.2464 32.8723 31.6033L32.6969 30.939C32.0923 28.6502 33.0909 26.2396 35.1366 25.0487L35.7306 24.7032C36.3052 24.3685 36.3052 23.5379 35.7306 23.2032ZM24.1614 31.3426C20.0871 31.3426 16.772 28.0275 16.772 23.9532C16.772 19.8787 20.0871 16.5636 24.1614 16.5636C28.2359 16.5636 31.551 19.8787 31.551 23.9532C31.551 28.0275 28.2359 31.3426 24.1614 31.3426Z" fill="white"/>
                                        <path d="M24.1618 18.0176C20.8889 18.0176 18.226 20.6805 18.226 23.9535C18.226 27.2263 20.8889 29.8894 24.1618 29.8894C27.4348 29.8894 30.0977 27.2263 30.0977 23.9535C30.0977 20.6805 27.4348 18.0176 24.1618 18.0176Z" fill="white"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1_258">
                                            <rect width="24" height="24" fill="white" transform="translate(12.1616 12)"/>
                                        </clipPath>
                                    </defs>
                                </svg>

                                <div class="d-flex flex-column gap-16">
                                    <div>
                                        <p class="text-2">Private terraces in top-floor units </p>
                                    </div>

                                    <div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                        <div class="tag">
                                            <p class="text-1">A102</p>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>

                        <div>
                            <a href="#" class="primary-btn">View Details</a>
                        </div>
                    </div>

                    <div class="slider">

                        <div class="arrow-container d-flex justify-end gap-8">
                        <div class="arrow-btn prev">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 12L4 12M4 12L10 18M4 12L10 6"
                                    stroke="currentColor" stroke-opacity="0.6"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="arrow-btn next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12H20M20 12L14 6M20 12L14 18"
                                    stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                        </div>
                        </div>

                        <!-- Slides -->
                        <div class="slides">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/slider-img-1.webp" class="slide active">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-1.webp" class="slide">
                        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/resort-img-2.webp" class="slide">
                        </div>

                        <!-- Pagination -->
                        <div class="pagination"></div>
                        
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="scenery-section md-pd-v">
    <div class="container-main">
        <div class="scenery-sec-heading">
            <h3 class="heading-2">The soul of <span class="highlight">North Goa</span></h3>
            <p class="text-1">
                Nestled between river and rhythm, Siolim offers proximity to 
                Anjuna, Morjim & Vagator, yet remains wrapped in quiet charm.
            </p>
        </div>


        <div class="d-flex justify-between flex-wrap-md">
            <div>
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/airport.webp" alt="airport">
                <div class="card-content">
                    <p class="text-4">20 mins</p>
                    <p class="text-5">MOPA International Airport</p>
                </div>
            </div>
            <div>
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/anuja.webp" alt="anuja">
                <div class="card-content">
                    <p class="text-4">10 mins</p>
                    <p class="text-5">Anjuna, Morjim & Vagator</p>
                </div>
            </div>
            <div>
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/mimosu.webp" alt="mimosu">
                <div class="card-content">
                    <p class="text-4">1 mins</p>
                    <p class="text-5">Mimosu Cafesserie</p>
                </div>
            </div>
            <div>
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/church.webp" alt="church">
                <div class="card-content">
                    <p class="text-4">6 mins</p>
                    <p class="text-5">Churches</p>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="rooms-sec">
    <div class="container-main">
        <div class="d-flex justify-center">
            <div class="rooms-sec-heading">
                <div class="">
                    <h4 class="heading-1"><span class="highlight">Private Sanctuaries</span> of calm</h4>
                    <p class="text-1 opcty-7">
                        Spacious 1 & 2 BHK homes where the indoors flow into ripples of blue. Select 
                        residences feature private plunge pools, your own retreat above the skies.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="rooms-container">
        <div class="container-main">
            <div class="rooms-container-head">
                <p class="text-6 color-1">2 BHK</p>
                <p class="text-1 opcty-7">
                    Thoughtfully designed compact homes that maximize space, light, 
                    and comfort, ideal for serene getaways or effortless everyday living.
                </p>
            </div>
        </div>


        <div class="room-scroll-container">
            <div class="room-scroll">

                <div class="scroll-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/living-room-1.webp" alt="living room 1">
                    <div class="tag-glosy">
                        <span class="text-2">Living Room with Pool</span>
                    </div>
                </div>
                <div class="scroll-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/living-room-2.webp" alt="living room 2">
                    <div class="tag-glosy">
                        <span class="text-2">Living Room</span>
                    </div>
                </div>
                
            </div>

        </div>

        <div class="container-main">
            <div class="other-rooms-container">
                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/master-bed-room.webp" alt="room">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Master Bedroom</span>
                    </div>
                </div>
                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/master-washroom.webp" alt="master wash room">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Master Washroom</span>
                    </div>
                </div>


                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/bedroom-2.webp" alt="Bedrroom 2">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Bedroom 2</span>
                    </div>
                </div>

                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/washroom-2.webp" alt="Washroom 2">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Washroom 2</span>
                    </div>
                </div>
            </div>
            <div class="room-img-container">
                <img class="room-full" src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/dining-kitchen.webp" alt="Kitchen">
                <div class="tag-glosy grid-img">
                    <span class="text-2">Dining & Kitchen</span>
                </div>
            </div>
        </div>
    </div>

    <div class="rooms-container rooms-container-2">
        <div class="container-main">
            <div class="rooms-container-head">
                <p class="text-6 color-1">1 BHK</p>
                <p class="text-1 opcty-7">
                    Spacious and refined homes crafted for families and long stays blending contemporary design with open balconies and premium finishes.
                </p>
            </div>
        </div>

        <div class="container-main">
            <div class="room-img-container">
                <img class="room-full" src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/living-room-new.webp" alt="Living room">
                <div class="tag-glosy grid-img">
                    <span class="text-2">Living Room</span>
                </div>
            </div>
            <div class="other-rooms-container">
                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/bedroom-newe.webp" alt="Bed room">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Bedroom</span>
                    </div>
                </div>
                <div class="room-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/washroom-new.webp" alt="Wash room">
                    <div class="tag-glosy grid-img">
                        <span class="text-2">Washroom</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="room-scroll-container room-scroll-container-2">
            <div class="room-scroll">
                <div class="scroll-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/bedroom-new-bg.webp" alt="bedroom">
                    <div class="tag-glosy">
                        <span class="text-2">Bedroom</span>
                    </div>
                </div>
                <div class="scroll-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/balcony.webp" alt="balcony">
                    <div class="tag-glosy">
                        <span class="text-2">Balcony</span>
                    </div>
                </div>
                <div class="scroll-img-container">
                    <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/tarrace.webp" alt="tarrace">
                    <div class="tag-glosy">
                        <span class="text-2">Terrace Pool</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-main">
        <div class="d-flex justify-end md-tp">
            <a href="#" class="secondary-btn">Know More</a>
        </div>
    </div>
</section>

<section class="etereo-sec sm-tp md-pd-v">
    <div class="container-main">
        <div class="etereo-sec-heading md-bp">
            <h4 class="heading-1">The Etereo Lifestyle</h4>
            <p class="text-1 opcty-7">From yoga mornings to café evenings, every detail designed for effortless living</p>
        </div>

        <div class="etereo-sec-content">
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/lifestyle-1.webp" alt="lifestyle">
                <p class="text-2">Swimming Pool</p>
            </div>
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/pickel-ball-court.webp" alt="pick-ball-court">
                <p class="text-2">Pickleball Court</p>
            </div>
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/yoga.webp" alt="yoga">
                <p class="text-2">Fitness & Yoga</p>
            </div>
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/cafe.webp" alt="cafe">
                <p class="text-2">Café</p>
            </div>
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/child.webp" alt="child">
                <p class="text-2">Children’s Zone</p>
            </div>
            <div class="etereo-img-container">
                <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/jogging-1.webp" alt="jogging">
                <p class="text-2">Jogging Trails</p>
            </div>
            
        </div>
    </div>
</section>

<section class="amenities-services-sec">
    <div class="container-main">
        <h4 class="heading-1">Amenities & Services</h4>

        <div class="amenities-services">
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="54" height="42" viewBox="0 0 54 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M38.1676 27.6285L35.5731 23.447C38.2959 26.8301 43.3341 26.9982 46.2754 23.8706C48.961 21.0148 48.8239 16.5299 45.9678 13.8439C43.1132 11.159 38.6274 11.2952 35.9412 14.1515C33.8776 16.3459 33.5033 19.466 34.6652 21.9835L28.3893 11.8686L37.7024 9.18118C40.5947 8.34661 41.9616 5.03595 40.4921 2.40271C39.4251 0.49077 37.2104 -0.420691 35.107 0.186387L21.0075 4.25495C17.3518 5.30995 15.7147 9.5595 17.722 12.7949L21.9836 19.6633L14.5098 24.3007C23.5013 24.5073 29.998 27.2449 38.1676 27.6285Z" fill="white"/>
                        <path d="M2.01502 32.2898C22.4545 26.4796 30.1739 38.2094 52.8172 32.2988C53.6626 32.0782 54.169 31.2139 53.9484 30.3685C53.7277 29.5232 52.8634 29.0168 52.0181 29.2374C30.2637 34.9162 22.5336 23.1676 1.14986 29.2463C0.309484 29.4852 -0.178204 30.3602 0.0606831 31.2007C0.299675 32.0413 1.17496 32.5287 2.01502 32.2898Z" fill="white"/>
                        <path d="M52.0181 36.6181C30.2237 42.3073 22.576 30.5361 1.14986 36.627C0.309484 36.8659 -0.178204 37.7409 0.0606831 38.5814C0.29957 39.4218 1.17485 39.9095 2.01502 39.6705C22.4545 33.8603 30.1739 45.5901 52.8172 39.6795C53.6626 39.4589 54.169 38.5945 53.9484 37.7492C53.7277 36.9038 52.8634 36.3974 52.0181 36.6181Z" fill="white"/>
                    </svg>
                    <span class="text-1">Private pools in select apartments</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="47" height="47" viewBox="0 0 47 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M42.5938 35.2486H38.1875V27.9049H42.5938C42.8448 27.906 43.092 27.8425 43.3114 27.7204C43.5308 27.5983 43.7151 27.4217 43.8464 27.2077C43.9778 26.9937 44.0518 26.7495 44.0614 26.4986C44.0709 26.2477 44.0157 25.9985 43.9009 25.7752L41.3013 20.5611H32.1362L29.5366 25.7752C29.4218 25.9985 29.3666 26.2477 29.3761 26.4986C29.3857 26.7495 29.4597 26.9937 29.5911 27.2077C29.7224 27.4217 29.9067 27.5983 30.1261 27.7204C30.3455 27.8425 30.5927 27.906 30.8438 27.9049H35.25V35.2486H11.75V27.9049H16.1562C16.4073 27.906 16.6545 27.8425 16.8739 27.7204C17.0933 27.5983 17.2776 27.4217 17.4089 27.2077C17.5403 26.9937 17.6143 26.7495 17.6239 26.4986C17.6334 26.2477 17.5782 25.9985 17.4634 25.7752L14.8637 20.5611H5.69875L3.09906 25.7752C2.98435 25.9985 2.9291 26.2477 2.93864 26.4986C2.94819 26.7495 3.0222 26.9937 3.15355 27.2077C3.28491 27.4217 3.46917 27.5983 3.68858 27.7204C3.90799 27.8425 4.15515 27.906 4.40625 27.9049H8.8125V35.2486H4.40625C4.01706 35.2497 3.64413 35.4048 3.36893 35.68C3.09373 35.9552 2.93862 36.3282 2.9375 36.7174V39.6549C2.94091 40.8224 3.40623 41.9412 4.23183 42.7668C5.05742 43.5924 6.17619 44.0577 7.34375 44.0611H39.6562C40.8238 44.0577 41.9426 43.5924 42.7682 42.7668C43.5938 41.9412 44.0591 40.8224 44.0625 39.6549V36.7174C44.0614 36.3282 43.9063 35.9552 43.6311 35.68C43.3559 35.4048 42.9829 35.2497 42.5938 35.2486ZM32.3125 19.0924H41.125C41.3761 19.0935 41.6233 19.03 41.8427 18.9079C42.0621 18.7858 42.2463 18.6092 42.3777 18.3952C42.509 18.1812 42.5831 17.937 42.5926 17.6861C42.6022 17.4352 42.5469 17.186 42.4322 16.9627L38.0259 8.15017C37.8901 7.92497 37.6984 7.73868 37.4693 7.60937C37.2403 7.48006 36.9818 7.41211 36.7188 7.41211C36.4557 7.41211 36.1972 7.48006 35.9682 7.60937C35.7391 7.73868 35.5474 7.92497 35.4116 8.15017L31.0053 16.9627C30.8906 17.186 30.8353 17.4352 30.8449 17.6861C30.8544 17.937 30.9285 18.1812 31.0598 18.3952C31.1912 18.6092 31.3754 18.7858 31.5948 18.9079C31.8142 19.03 32.0614 19.0935 32.3125 19.0924ZM5.875 19.0924H14.6875C14.9386 19.0935 15.1858 19.03 15.4052 18.9079C15.6246 18.7858 15.8088 18.6092 15.9402 18.3952C16.0715 18.1812 16.1456 17.937 16.1551 17.6861C16.1647 17.4352 16.1094 17.186 15.9947 16.9627L11.5884 8.15017C11.4526 7.92497 11.2609 7.73868 11.0318 7.60937C10.8028 7.48006 10.5443 7.41211 10.2812 7.41211C10.0182 7.41211 9.7597 7.48006 9.53067 7.60937C9.30165 7.73868 9.10992 7.92497 8.97406 8.15017L4.56781 16.9627C4.4531 17.186 4.39785 17.4352 4.40739 17.6861C4.41694 17.937 4.49095 18.1812 4.6223 18.3952C4.75366 18.6092 4.93792 18.7858 5.15733 18.9079C5.37674 19.03 5.6239 19.0935 5.875 19.0924Z" fill="white"/>
                        <path d="M23.5 2.9375C22.6285 2.9375 21.7766 3.19592 21.052 3.68009C20.3274 4.16425 19.7627 4.85241 19.4292 5.65755C19.0957 6.46269 19.0084 7.34864 19.1784 8.20337C19.3484 9.05809 19.7681 9.84321 20.3843 10.4594C21.0005 11.0757 21.7857 11.4953 22.6404 11.6653C23.4951 11.8354 24.3811 11.7481 25.1862 11.4146C25.9913 11.0811 26.6795 10.5163 27.1637 9.79173C27.6478 9.06713 27.9063 8.21522 27.9063 7.34375C27.9028 6.17619 27.4375 5.05742 26.6119 4.23183C25.7863 3.40623 24.6676 2.94091 23.5 2.9375Z" fill="white"/>
                    </svg>
                    <span class="text-1">Landscaped open spaces</span>
                </div>
            </div>

            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_2883_3976)">
                    <path d="M24.0842 12.4219H15.9141L15.25 15.0782H24.7483L24.0842 12.4219Z" fill="white"/>
                    <path d="M13.6719 17.4219V20.0782H26.3283V17.4219C25.0084 17.4219 14.9684 17.4219 13.6719 17.4219Z" fill="white"/>
                    <path d="M14.8301 34.0293C16.3425 35.7768 19.0322 39.4873 19.0322 39.4873C19.4974 40.1707 20.5056 40.1692 20.9698 39.4873C22.2304 37.6351 23.5917 35.8553 25.1711 34.0302C21.9167 34.9786 18.3058 35.0424 14.8301 34.0293Z" fill="white"/>
                    <path d="M20.0001 0C10.8894 0 3.59693 7.57821 3.83373 16.6769C3.92772 20.5078 5.40289 24.1879 7.96019 27.0448C7.96175 27.0433 7.96316 27.0415 7.96472 27.0399C14.2206 34.0109 24.9962 34.2345 31.5362 27.5716C31.5378 27.5739 31.5393 27.5763 31.5409 27.5786C34.3325 24.731 36.0643 20.8459 36.1665 16.6769C36.4037 7.56204 29.0944 0 20.0001 0ZM28.6721 21.2502C28.6721 21.8974 28.1474 22.4221 27.5002 22.4221H27.4221V23.1253C27.4221 23.7725 26.8974 24.2972 26.2502 24.2972C25.603 24.2972 25.0783 23.7725 25.0783 23.1253V22.4221H14.9219V23.1253C14.9219 23.7725 14.3972 24.2972 13.75 24.2972C13.1028 24.2972 12.5781 23.7725 12.5781 23.1253V22.4221H12.5C11.8528 22.4221 11.3281 21.8974 11.3281 21.2502V17.4221C11.3281 16.4408 11.9345 15.599 12.792 15.2503L13.6413 11.8536C13.9026 10.8083 14.8375 10.0782 15.915 10.0782H18.8282V9.37511C18.8282 8.72791 19.3529 8.20322 20.0001 8.20322C20.6473 8.20322 21.172 8.72791 21.172 9.37511V10.0782H24.0852C25.1627 10.0782 26.0977 10.8083 26.359 11.8536L27.2082 15.2503C28.0657 15.599 28.6721 16.4408 28.6721 17.4221L28.6721 21.2502Z" fill="white"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_2883_3976">
                    <rect width="40" height="40" fill="white"/>
                    </clipPath>
                    </defs>
                </svg>
                    <span class="text-1">Dedicated car 
                    drop-off</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="52" height="43" viewBox="0 0 52 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.92508 12.7447L26.6388 4.09833L45.3526 12.7447C45.5574 12.8395 45.7789 12.8931 46.0044 12.9023C46.2299 12.9115 46.455 12.8762 46.6669 12.7984C46.8788 12.7207 47.0733 12.6019 47.2393 12.449C47.4052 12.296 47.5395 12.1119 47.6343 11.9071C47.7291 11.7023 47.7826 11.4808 47.7919 11.2553C47.8011 11.0297 47.7658 10.8046 47.688 10.5928C47.6102 10.3809 47.4915 10.1864 47.3386 10.0204C47.1856 9.85444 47.0015 9.72021 46.7967 9.62539L27.3584 0.649793C27.1327 0.545954 26.8872 0.492188 26.6388 0.492188C26.3904 0.492188 26.145 0.545954 25.9193 0.649793L6.48101 9.62539C6.06737 9.81689 5.74674 10.1649 5.58966 10.5928C5.43257 11.0207 5.4519 11.4934 5.6434 11.9071C5.83489 12.3207 6.18286 12.6413 6.61076 12.7984C7.03866 12.9555 7.51143 12.9362 7.92508 12.7447Z" fill="#EEEEEE"/>
                        <path d="M46.0009 26.8453H43.0437C42.8322 25.3761 42.5049 23.9258 42.065 22.5081L40.764 18.33C40.3877 17.1238 39.6357 16.0693 38.6179 15.3206C37.6 14.5719 36.3695 14.168 35.1059 14.168H18.1744C16.9103 14.1681 15.6793 14.5725 14.6613 15.322C13.6434 16.0716 12.8917 17.1269 12.5163 18.334L11.2153 22.5121C10.7755 23.9299 10.4479 25.3801 10.2356 26.8493H7.27741C6.83709 26.8493 6.41481 27.0242 6.10345 27.3356C5.7921 27.6469 5.61719 28.0692 5.61719 28.5095C5.61719 28.9498 5.7921 29.3721 6.10345 29.6835C6.41481 29.9948 6.83709 30.1697 7.27741 30.1697H9.96238C9.95538 30.4199 9.93336 30.6701 9.93336 30.9193V39.3895C9.93363 40.0232 10.1855 40.6307 10.6337 41.0787C11.0818 41.5266 11.6895 41.7783 12.3231 41.7783H14.9801C15.5996 41.7784 16.195 41.5377 16.6405 41.1072C17.086 40.6766 17.3468 40.0898 17.3678 39.4706L17.4249 37.7863H35.8534L35.9115 39.4706C35.9325 40.0896 36.1931 40.6763 36.6384 41.1068C37.0837 41.5374 37.6788 41.7781 38.2982 41.7783H40.9562C41.5897 41.7783 42.1973 41.5266 42.6453 41.0786C43.0933 40.6306 43.3449 40.0231 43.3449 39.3895V30.9153C43.3449 30.6651 43.3229 30.4149 43.3169 30.1657H46.0009C46.4412 30.1657 46.8635 29.9908 47.1748 29.6795C47.4862 29.3681 47.6611 28.9458 47.6611 28.5055C47.6611 28.0652 47.4862 27.6429 47.1748 27.3316C46.8635 27.0202 46.4412 26.8453 46.0009 26.8453ZM13.2358 33.7153C13.2358 33.7153 12.7104 29.8785 17.3078 30.4069C19.9097 30.7071 20.8764 33.7153 20.8764 33.7153H13.2358ZM26.3825 26.0397H13.6301L15.1902 19.1116C15.3204 18.6274 15.6068 18.1997 16.0048 17.8948C16.4029 17.5899 16.8904 17.4249 17.3918 17.4254H35.8865C36.3879 17.4247 36.8755 17.5897 37.2736 17.8946C37.6717 18.1995 37.958 18.6273 38.0881 19.1116L39.6492 26.0397H26.3825ZM40.0425 33.7133H32.4029C32.4029 33.7133 33.3646 30.7051 35.9715 30.4049C40.5679 29.8785 40.0425 33.7153 40.0425 33.7153V33.7133Z" fill="#EEEEEE"/>
                    </svg>
                    <span class="text-1">Covered parking</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                <svg width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_2883_3991)">
                    <path d="M0.566547 3.63672C0.254179 3.63672 0 3.8907 0 4.20287V11.2103C0 11.5225 0.254179 11.7765 0.566547 11.7765H45.4335C45.7459 11.7765 46.0001 11.5225 46.0001 11.2103V4.20287C46.0001 3.8907 45.7459 3.63672 45.4335 3.63672H0.566547Z" fill="white"/>
                    <path d="M22.9989 24.2383C20.25 24.2383 18.0137 26.4733 18.0137 29.2206C18.0137 31.968 20.2501 34.203 22.9989 34.203C25.7477 34.203 27.9841 31.968 27.9841 29.2206C27.9841 26.4734 25.7478 24.2383 22.9989 24.2383ZM22.9989 31.4853C21.7474 31.4853 20.7329 30.4714 20.7329 29.2206C20.7329 27.9699 21.7474 26.9559 22.9989 26.9559C24.2503 26.9559 25.2649 27.9699 25.2649 29.2206C25.2649 30.4714 24.2503 31.4853 22.9989 31.4853Z" fill="white"/>
                    <path d="M3.8418 15.1719V23.242C3.8418 33.7845 12.4363 42.3615 23.0004 42.3615C33.5645 42.3615 42.159 33.7845 42.159 23.242V15.1719H3.8418ZM23.0004 37.5991C18.3773 37.5991 14.6162 33.8401 14.6162 29.2198C14.6162 24.5994 18.3774 20.8404 23.0004 20.8404C27.6234 20.8404 31.3847 24.5994 31.3847 29.2198C31.3847 33.8401 27.6235 37.5991 23.0004 37.5991Z" fill="white"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_2883_3991">
                    <rect width="46" height="46" fill="white"/>
                    </clipPath>
                    </defs>
                </svg>

                    <span class="text-1">24/7 security & 
                    CCTV</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30.134 4.22831H25.1868V2.18749C25.1868 1.53166 24.6551 1 23.9993 1H16.0009C15.3451 1 14.8134 1.53166 14.8134 2.18749V4.22831H9.8662C9.00673 4.22831 8.22852 4.92956 8.22852 5.86171V37.3623C8.22852 38.2218 8.92977 39 9.8662 39H30.134C30.9935 39 31.7717 38.2987 31.7717 37.3623V5.78474C31.7717 4.92956 30.9935 4.22831 30.134 4.22831ZM25.8495 21.5372L16.883 31.205L19.4563 23.7043L14.0737 21.5372L22.9633 11.8694L19.9583 19.0613L25.8495 21.5372Z" fill="white"/>
                </svg>
                    <span class="text-1">Power backup</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.75 7.5V8.75H16.25V7.5H8.75Z" fill="white"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 5C2.5 3.61929 3.61929 2.5 5 2.5H20C21.3808 2.5 22.5 3.61929 22.5 5V21.25H11.25C9.17894 21.25 7.5 22.9289 7.5 25V27.5C7.5 29.5711 9.17894 31.25 11.25 31.25H22.5V35C22.5 36.3807 21.3808 37.5 20 37.5H5C3.61929 37.5 2.5 36.3807 2.5 35V5ZM6.25 13.75C6.25 13.0596 6.80965 12.5 7.5 12.5H10C10.6903 12.5 11.25 13.0596 11.25 13.75C11.25 14.4404 10.6903 15 10 15H7.5C6.80965 15 6.25 14.4404 6.25 13.75ZM7.5 16.25C6.80965 16.25 6.25 16.8096 6.25 17.5C6.25 18.1904 6.80965 18.75 7.5 18.75H10C10.6903 18.75 11.25 18.1904 11.25 17.5C11.25 16.8096 10.6903 16.25 10 16.25H7.5ZM13.75 13.75C13.75 13.0596 14.3096 12.5 15 12.5H17.5C18.1904 12.5 18.75 13.0596 18.75 13.75C18.75 14.4404 18.1904 15 17.5 15H15C14.3096 15 13.75 14.4404 13.75 13.75ZM15 16.25C14.3096 16.25 13.75 16.8096 13.75 17.5C13.75 18.1904 14.3096 18.75 15 18.75H17.5C18.1904 18.75 18.75 18.1904 18.75 17.5C18.75 16.8096 18.1904 16.25 17.5 16.25H15ZM7.5 5C6.80965 5 6.25 5.55965 6.25 6.25V10C6.25 10.6903 6.80965 11.25 7.5 11.25H17.5C18.1904 11.25 18.75 10.6903 18.75 10V6.25C18.75 5.55965 18.1904 5 17.5 5H7.5Z" fill="white"/>
                        <path d="M8.75 25C8.75 23.6193 9.86929 22.5 11.25 22.5H30C31.3808 22.5 32.5 23.6193 32.5 25V27.5C32.5 28.8807 31.3808 30 30 30H11.25C9.86929 30 8.75 28.8807 8.75 27.5V25Z" fill="white"/>
                        <path d="M27.5 3.75C27.5 3.05965 28.0596 2.5 28.75 2.5C33.5825 2.5 37.5 6.41751 37.5 11.25C37.5 11.9403 36.9404 12.5 36.25 12.5C35.5596 12.5 35 11.9403 35 11.25C35 7.79822 32.2017 5 28.75 5C28.0596 5 27.5 4.44035 27.5 3.75Z" fill="white"/>
                        <path d="M28.75 6.25C28.0596 6.25 27.5 6.80965 27.5 7.5C27.5 8.19035 28.0596 8.75 28.75 8.75C30.1307 8.75 31.25 9.86929 31.25 11.25C31.25 11.9404 31.8096 12.5 32.5 12.5C33.1904 12.5 33.75 11.9404 33.75 11.25C33.75 8.48857 31.5114 6.25 28.75 6.25Z" fill="white"/>
                        <path d="M28.125 13.75C29.1605 13.75 30 12.9105 30 11.875C30 10.8395 29.1605 10 28.125 10C27.0895 10 26.25 10.8395 26.25 11.875C26.25 12.9105 27.0895 13.75 28.125 13.75Z" fill="white"/>
                    </svg>
                    <span class="text-1">Intercom access</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="31" height="40" viewBox="0 0 31 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30.1042 25.9841C28.8489 24.0741 25.2672 22.7838 21.7632 22.0506C20.0051 23.3486 17.8341 24.1168 15.4885 24.1168C13.1385 24.1168 10.9657 23.3469 9.20764 22.0488C5.69928 22.7804 2.10887 24.0714 0.855323 25.9841C-1.06864 28.9137 0.85445 40.0009 0.85445 40.0009H30.1042C30.1042 40.0009 32.0273 28.9137 30.1042 25.9841ZM15.4789 35.8029C14.5614 35.8029 13.8203 35.0592 13.8203 34.1443C13.8203 33.2295 14.5623 32.4857 15.4789 32.4857C16.3955 32.4857 17.1375 33.2295 17.1375 34.1443C17.1375 35.0592 16.3955 35.8029 15.4789 35.8029ZM15.4789 30.1148C14.5614 30.1148 13.8203 29.3711 13.8203 28.4562C13.8203 27.5423 14.5623 26.7985 15.4789 26.7985C16.3955 26.7985 17.1375 27.5431 17.1375 28.4562C17.1375 29.3711 16.3955 30.1148 15.4789 30.1148Z" fill="white"/>
                        <path d="M15.4786 21.4481C19.8477 21.4481 23.4006 17.8943 23.4006 13.5261C23.4006 12.51 23.2085 11.548 22.8585 10.6445H21.6974H20.1427C20.663 11.4791 20.9633 12.4707 20.9633 13.5261C20.9633 16.5509 18.5042 19.0108 15.4786 19.0108C12.4547 19.0108 9.99477 16.55 9.99477 13.5261C9.99477 12.469 10.2968 11.4791 10.8145 10.6445H9.24317H8.09874C7.74956 11.548 7.55664 12.51 7.55664 13.5261C7.55751 17.8943 11.1104 21.4481 15.4786 21.4481Z" fill="white"/>
                        <path d="M21.731 1.23085C21.731 0.535114 21.1583 0 20.4608 0H10.5294C9.83449 0 9.2793 0.535114 9.2793 1.23085V8.83506H21.731V1.23085Z" fill="white"/>
                    </svg>
                    <span class="text-1">Concierge</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M39.0498 15.5959C38.7933 16.3672 38.1024 16.8655 37.2896 16.8655H33.6548V15.0667C33.6548 14.558 33.4355 14.1203 33.0282 13.8155L21.0434 4.85055C20.6207 4.53445 20.0621 4.53445 19.6395 4.85055L7.65469 13.8155C7.24734 14.1202 7.02812 14.558 7.02812 15.0667V16.8655H3.39328C2.58039 16.8655 1.88953 16.3673 1.63305 15.5959C1.37648 14.8246 1.63125 14.0118 2.28211 13.5249L18.29 1.55039C18.9076 1.08844 19.6245 0.857422 20.3414 0.857422C21.0583 0.857422 21.7753 1.08844 22.3928 1.55039L38.4008 13.5248C39.0517 14.0117 39.3065 14.8245 39.0498 15.5959ZM35.8574 32.698H18.1125C17.9113 33.0902 17.539 33.3837 17.0813 33.4739L16.5321 33.5822L16.1711 34.4535L16.483 34.9186C16.6163 35.1174 16.6957 35.3387 16.7231 35.5638H35.8574C36.6455 35.5638 37.2903 34.9191 37.2903 34.131C37.2903 33.3429 36.6455 32.6981 35.8574 32.6981V32.698ZM15.7459 32.6224L14.9365 34.5761L15.5746 35.5277C15.6785 35.6827 15.6588 35.8845 15.5269 36.0166L14.0541 37.4892C13.9222 37.6212 13.7203 37.6409 13.5653 37.537L12.6138 36.8988L10.6601 37.7082L10.4384 38.8322C10.4023 39.0152 10.2456 39.1441 10.059 39.1441H7.97625C7.78961 39.1441 7.63289 39.0152 7.5968 38.8322L7.37516 37.7082L5.42148 36.8988L4.46984 37.537C4.31484 37.6409 4.11297 37.6212 3.98102 37.4892L2.50828 36.0166C2.37633 35.8846 2.35664 35.6827 2.46055 35.5277L3.09867 34.5761L2.2893 32.6224L1.16539 32.4009C0.982344 32.3648 0.853516 32.208 0.853516 32.0214V29.9387C0.853516 29.752 0.982344 29.5953 1.16547 29.5592L2.28937 29.3376L3.09875 27.3839L2.46062 26.4323C2.35664 26.2773 2.37641 26.0755 2.50836 25.9434L3.98109 24.4707C4.11305 24.3388 4.31492 24.3191 4.46992 24.423L5.42148 25.0611L7.37516 24.2517L7.5968 23.1278C7.63289 22.9447 7.78961 22.8159 7.97625 22.8159H10.059C10.2455 22.8159 10.4023 22.9448 10.4384 23.1278L10.6601 24.2517L12.6138 25.0611L13.5653 24.423C13.7203 24.3191 13.9222 24.3388 14.0541 24.4707L15.5269 25.9434C15.6588 26.0754 15.6785 26.2773 15.5746 26.4323L14.9365 27.3839L15.7459 29.3376L16.8698 29.5592C17.0529 29.5953 17.1817 29.752 17.1817 29.9387V32.0214C17.1817 32.208 17.0529 32.3648 16.8698 32.4009L15.7459 32.6224ZM13.2044 30.98C13.2044 28.6677 11.3299 26.7932 9.01758 26.7932C6.70523 26.7932 4.83078 28.6677 4.83078 30.98C4.83078 33.2923 6.70531 35.1668 9.01758 35.1668C11.3298 35.1668 13.2044 33.2923 13.2044 30.98ZM28.1904 31.6043V23.3512C28.1904 22.6422 27.6103 22.0622 26.9014 22.0622H22.6003C21.8914 22.0622 21.3113 22.6423 21.3113 23.3512V31.6043H18.2753V29.9386C18.2753 29.2297 17.7767 28.6233 17.0813 28.4861L16.532 28.3778L16.171 27.5065L16.4829 27.0415C16.877 26.4538 16.8005 25.6705 16.3002 25.1701L14.8274 23.6973C14.327 23.197 13.5437 23.1205 12.956 23.5146L12.491 23.8264L11.6197 23.4655L11.5114 22.9162C11.3743 22.2207 10.7678 21.7221 10.0589 21.7221H8.12172V15.1057C8.12172 14.9277 8.19844 14.7745 8.34102 14.6678L20.0138 5.93625C20.2109 5.78875 20.4716 5.78875 20.6688 5.93625L32.3416 14.6678C32.4841 14.7745 32.5609 14.9277 32.5609 15.1057V31.6042H28.1902L28.1904 31.6043ZM19.6332 18.3715C19.6332 17.5431 18.9555 16.8654 18.1271 16.8654H12.4081C11.5798 16.8654 10.902 17.5431 10.902 18.3715C10.902 19.1998 11.5798 19.8776 12.4081 19.8776H18.1271C18.9555 19.8776 19.6332 19.1998 19.6332 18.3715Z" fill="white"/>
                    </svg>
                    <span class="text-1">Rental & property management</span>
                </div>
            </div>
            <div class="amenities-services-box">
                <div class="d-flex flex-column gap-16 justify-center align-center tac">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.2266 23.1797V23.1875V32.1094H17.9844V23.1875V23.1797C16.7344 23.5781 15.4375 23.7734 14.1016 23.7734C12.7734 23.7734 11.4766 23.5703 10.2266 23.1797Z" fill="white"/>
                        <path d="M27.4453 39.7891L28.0781 33.9687C27.6406 30.8516 26.1875 28.0547 24.0625 25.9375V32.1094H24.2109C25.2891 32.1094 26.1641 32.9844 26.1641 34.0625V40H27.4219L27.4453 39.7891Z" fill="white"/>
                        <path d="M4 32.1094H4.14844V25.9297C4.14062 25.9375 4.13281 25.9453 4.125 25.9531C1.57812 28.5078 0 32.0312 0 35.9297V40H2.05469V34.0625C2.04688 32.9844 2.92188 32.1094 4 32.1094Z" fill="white"/>
                        <path d="M25.0156 10.9141C25.0156 4.88281 20.1328 0 14.1094 0C8.07813 0 3.19531 4.88281 3.19531 10.9141C3.19531 16.9375 8.07813 21.8281 14.1094 21.8281C20.1328 21.8203 25.0156 16.9375 25.0156 10.9141Z" fill="white"/>
                        <path d="M8.27344 23.1875H8.04688C7.5625 23.4141 7.09375 23.6719 6.64844 23.9531C6.46875 24.0703 6.28906 24.1875 6.10937 24.3047V34.0625H4V40H24.2109V34.0625H22.1094V24.3125C21.9297 24.1875 21.75 24.0703 21.5703 23.9609C21.1172 23.6797 20.6484 23.4219 20.1719 23.1953H19.9453V34.0625H8.27344V23.1875Z" fill="white"/>
                        <path d="M28.7421 27.2891C28.7343 27.3594 28.7343 27.4219 28.7343 27.4922C28.7343 28.4141 29.4296 29.2031 30.3671 29.3047L30.5546 29.3281L30.1328 33.2109L29.3906 40.0078H32.539L33.2812 33.2109L33.6718 29.6719L33.8593 29.6953C33.9296 29.7031 33.9921 29.7031 34.0624 29.7031C34.9843 29.7031 35.7734 29.0078 35.8749 28.0703L39.2187 22.5625C39.6484 21.8594 39.1953 20.9453 38.3749 20.8594L36.2656 20.6328L35.6484 23.1562L35.3437 20.5312L30.414 19.9922L30.0859 23.3359L28.9453 19.8359L27.8671 19.7187C27.8281 19.7109 27.7812 19.7109 27.7421 19.7109C26.9843 19.7109 26.4296 20.4609 26.6796 21.2031L28.7421 27.2891Z" fill="white"/>
                    </svg>
                    <span class="text-1">Rental & property management</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="define-etereo-sec">
    <div class="define-etereo-container">
        <img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/building-img.webp" alt="building">
        <div>
            <div>
                <h4 class="heading-1">Details that <span class="highlight">Define Etereo</span></h4>
                <p class="text-1 opcty-7 define-content">
                    Thoughtful materials and seamless craftsmanship come together to create homes that feel refined, durable, and timeless.
                </p>
            </div>
            <ul class="ul-list">
                <li>
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.4" y="0.4" width="19.2" height="19.2008" rx="3.6" stroke="#00554C" stroke-width="0.8"/>
                            <path d="M14.683 10.2834L11.0829 13.8836C11.0078 13.9587 10.906 14.0008 10.7999 14.0008C10.6937 14.0008 10.5919 13.9587 10.5168 13.8836C10.4418 13.8085 10.3996 13.7067 10.3996 13.6006C10.3996 13.4944 10.4418 13.3926 10.5168 13.3176L13.4345 10.4004H5.5996C5.49351 10.4004 5.39177 10.3583 5.31675 10.2833C5.24173 10.2083 5.19958 10.1065 5.19958 10.0004C5.19958 9.89433 5.24173 9.79258 5.31675 9.71756C5.39177 9.64254 5.49351 9.6004 5.5996 9.6004H13.4345L10.5168 6.68326C10.4418 6.6082 10.3996 6.50639 10.3996 6.40024C10.3996 6.29409 10.4418 6.19229 10.5168 6.11723C10.5919 6.04217 10.6937 6 10.7999 6C10.906 6 11.0078 6.04217 11.0829 6.11723L14.683 9.7174C14.7202 9.75455 14.7497 9.79867 14.7699 9.84723C14.79 9.8958 14.8004 9.94785 14.8004 10.0004C14.8004 10.053 14.79 10.105 14.7699 10.1536C14.7497 10.2022 14.7202 10.2463 14.683 10.2834Z" fill="#00554C"/>
                        </svg>
                        <p class="text-2">
                            Tile flooring in living areas and bedrooms
                        </p>
                    </div>
                </li>
                <li>
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.4" y="0.4" width="19.2" height="19.2008" rx="3.6" stroke="#00554C" stroke-width="0.8"/>
                            <path d="M14.683 10.2834L11.0829 13.8836C11.0078 13.9587 10.906 14.0008 10.7999 14.0008C10.6937 14.0008 10.5919 13.9587 10.5168 13.8836C10.4418 13.8085 10.3996 13.7067 10.3996 13.6006C10.3996 13.4944 10.4418 13.3926 10.5168 13.3176L13.4345 10.4004H5.5996C5.49351 10.4004 5.39177 10.3583 5.31675 10.2833C5.24173 10.2083 5.19958 10.1065 5.19958 10.0004C5.19958 9.89433 5.24173 9.79258 5.31675 9.71756C5.39177 9.64254 5.49351 9.6004 5.5996 9.6004H13.4345L10.5168 6.68326C10.4418 6.6082 10.3996 6.50639 10.3996 6.40024C10.3996 6.29409 10.4418 6.19229 10.5168 6.11723C10.5919 6.04217 10.6937 6 10.7999 6C10.906 6 11.0078 6.04217 11.0829 6.11723L14.683 9.7174C14.7202 9.75455 14.7497 9.79867 14.7699 9.84723C14.79 9.8958 14.8004 9.94785 14.8004 10.0004C14.8004 10.053 14.79 10.105 14.7699 10.1536C14.7497 10.2022 14.7202 10.2463 14.683 10.2834Z" fill="#00554C"/>
                        </svg>
                        <p class="text-2">
                            Anti-skid tiles in bathrooms and balconies
                        </p>
                    </div>
                </li>
                <li>
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.4" y="0.4" width="19.2" height="19.2008" rx="3.6" stroke="#00554C" stroke-width="0.8"/>
                            <path d="M14.683 10.2834L11.0829 13.8836C11.0078 13.9587 10.906 14.0008 10.7999 14.0008C10.6937 14.0008 10.5919 13.9587 10.5168 13.8836C10.4418 13.8085 10.3996 13.7067 10.3996 13.6006C10.3996 13.4944 10.4418 13.3926 10.5168 13.3176L13.4345 10.4004H5.5996C5.49351 10.4004 5.39177 10.3583 5.31675 10.2833C5.24173 10.2083 5.19958 10.1065 5.19958 10.0004C5.19958 9.89433 5.24173 9.79258 5.31675 9.71756C5.39177 9.64254 5.49351 9.6004 5.5996 9.6004H13.4345L10.5168 6.68326C10.4418 6.6082 10.3996 6.50639 10.3996 6.40024C10.3996 6.29409 10.4418 6.19229 10.5168 6.11723C10.5919 6.04217 10.6937 6 10.7999 6C10.906 6 11.0078 6.04217 11.0829 6.11723L14.683 9.7174C14.7202 9.75455 14.7497 9.79867 14.7699 9.84723C14.79 9.8958 14.8004 9.94785 14.8004 10.0004C14.8004 10.053 14.79 10.105 14.7699 10.1536C14.7497 10.2022 14.7202 10.2463 14.683 10.2834Z" fill="#00554C"/>
                        </svg>
                        <p class="text-2">
                            Modular kitchen with hob and chimney
                        </p>
                    </div>
                </li>
                <li>
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.4" y="0.4" width="19.2" height="19.2008" rx="3.6" stroke="#00554C" stroke-width="0.8"/>
                            <path d="M14.683 10.2834L11.0829 13.8836C11.0078 13.9587 10.906 14.0008 10.7999 14.0008C10.6937 14.0008 10.5919 13.9587 10.5168 13.8836C10.4418 13.8085 10.3996 13.7067 10.3996 13.6006C10.3996 13.4944 10.4418 13.3926 10.5168 13.3176L13.4345 10.4004H5.5996C5.49351 10.4004 5.39177 10.3583 5.31675 10.2833C5.24173 10.2083 5.19958 10.1065 5.19958 10.0004C5.19958 9.89433 5.24173 9.79258 5.31675 9.71756C5.39177 9.64254 5.49351 9.6004 5.5996 9.6004H13.4345L10.5168 6.68326C10.4418 6.6082 10.3996 6.50639 10.3996 6.40024C10.3996 6.29409 10.4418 6.19229 10.5168 6.11723C10.5919 6.04217 10.6937 6 10.7999 6C10.906 6 11.0078 6.04217 11.0829 6.11723L14.683 9.7174C14.7202 9.75455 14.7497 9.79867 14.7699 9.84723C14.79 9.8958 14.8004 9.94785 14.8004 10.0004C14.8004 10.053 14.79 10.105 14.7699 10.1536C14.7497 10.2022 14.7202 10.2463 14.683 10.2834Z" fill="#00554C"/>
                        </svg>
                        <p class="text-2">
                            Wooden flush doors & aluminium windows
                        </p>
                    </div>
                </li>
                <li>
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.4" y="0.4" width="19.2" height="19.2008" rx="3.6" stroke="#00554C" stroke-width="0.8"/>
                            <path d="M14.683 10.2834L11.0829 13.8836C11.0078 13.9587 10.906 14.0008 10.7999 14.0008C10.6937 14.0008 10.5919 13.9587 10.5168 13.8836C10.4418 13.8085 10.3996 13.7067 10.3996 13.6006C10.3996 13.4944 10.4418 13.3926 10.5168 13.3176L13.4345 10.4004H5.5996C5.49351 10.4004 5.39177 10.3583 5.31675 10.2833C5.24173 10.2083 5.19958 10.1065 5.19958 10.0004C5.19958 9.89433 5.24173 9.79258 5.31675 9.71756C5.39177 9.64254 5.49351 9.6004 5.5996 9.6004H13.4345L10.5168 6.68326C10.4418 6.6082 10.3996 6.50639 10.3996 6.40024C10.3996 6.29409 10.4418 6.19229 10.5168 6.11723C10.5919 6.04217 10.6937 6 10.7999 6C10.906 6 11.0078 6.04217 11.0829 6.11723L14.683 9.7174C14.7202 9.75455 14.7497 9.79867 14.7699 9.84723C14.79 9.8958 14.8004 9.94785 14.8004 10.0004C14.8004 10.053 14.79 10.105 14.7699 10.1536C14.7497 10.2022 14.7202 10.2463 14.683 10.2834Z" fill="#00554C"/>
                        </svg>
                        <p class="text-2">
                            Branded sanitary fittings
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<section class="experience-sec">
    <div class="container-main">
        <div class="experience-container">
            <div class="experience-container-content">
                <h5 class="heading-1">Live the Etereo Experience</h5>
                <p class="text-1 opcty-7">
                    Discover refined 1 & 2 BHK residences where modern design meets mindful living, a 
                    serene home in the heart of Goa.
                </p>
                <div class="d-flex align-center gap-10 btns-container">
                    <a href="#" class="secondary-btn">
                        Schedule a Visit
                    </a>
                    <a href="#" class="primary-btn">
                        Download Brochure
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<?php get_footer(); ?>