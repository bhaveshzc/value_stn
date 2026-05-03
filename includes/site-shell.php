<?php
declare(strict_types=1);

function site_icon(string $name): string
{
    switch ($name) {
        case 'menu':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" />
</svg>
SVG;
        case 'cart':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M3.5 5h2l2.2 10.2a1 1 0 0 0 1 .8h8.6a1 1 0 0 0 1-.8L20.5 8H7.3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
    <circle cx="10" cy="19" r="1.3" fill="currentColor" />
    <circle cx="18" cy="19" r="1.3" fill="currentColor" />
</svg>
SVG;
        case 'close':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" />
</svg>
SVG;
        case 'arrow-left':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M14.5 5.5L8 12l6.5 6.5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
</svg>
SVG;
        case 'arrow-right':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M9.5 5.5L16 12l-6.5 6.5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
</svg>
SVG;
        case 'instagram':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <rect x="4" y="4" width="16" height="16" rx="4" fill="none" stroke="currentColor" stroke-width="1.5" />
    <circle cx="12" cy="12" r="3.5" fill="none" stroke="currentColor" stroke-width="1.5" />
    <circle cx="17.2" cy="6.8" r="1.1" fill="currentColor" />
</svg>
SVG;
        case 'whatsapp':
            return <<<SVG
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    <path d="M12 4a8 8 0 0 0-6.9 12l-1.1 4.1 4.2-1A8 8 0 1 0 12 4z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.5" />
    <path d="M9.4 9.2c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.5 1.5c.1.3 0 .5-.1.7l-.4.5c-.1.1-.2.3-.1.5.4.8 1.2 1.6 2 2 .2.1.4.1.6-.1l.5-.4c.2-.1.4-.2.7-.1l1.5.5c.3.1.4.3.4.5v.5c0 .2 0 .4-.4.6-.4.2-1 .3-1.5.2-1.1-.2-2.4-.9-3.6-2.1-1.2-1.2-1.9-2.5-2.1-3.6-.1-.5 0-1.1.2-1.5z" fill="currentColor" />
</svg>
SVG;
        default:
            return '';
    }
}

function render_site_header(): void
{
    ?>
    <header class="site-header" data-site-header>
        <div class="container site-header__inner">
            <button class="icon-button" type="button" aria-label="Open navigation" data-nav-toggle>
                <?= site_icon('menu'); ?>
            </button>

            <a class="brand-mark" href="./index.php">
                <span class="brand-mark__mono">VALUE</span>
                <span class="brand-mark__serif">STATION</span>
            </a>

            <button class="icon-button cart-button" type="button" aria-label="Open cart" data-cart-toggle>
                <?= site_icon('cart'); ?>
                <span class="cart-count" data-cart-count>0</span>
            </button>
        </div>
    </header>
    <?php
}

function render_site_sidebar(): void
{
    ?>
    <aside class="sidebar" data-offcanvas data-sidebar>
        <div class="sidebar__panel">
            <div class="sidebar__header">
                <span class="sidebar__label">Navigation</span>
                <button class="icon-button" type="button" aria-label="Close navigation" data-nav-close>
                    <?= site_icon('close'); ?>
                </button>
            </div>

            <nav class="sidebar__nav" aria-label="Primary">
                <a href="./index.php">Home</a>
                <a href="./index.php#new-arrivals">New Arrivals</a>
                <a href="./index.php#shop">Shop All</a>
                <a href="./index.php?category=Jeans#shop">Jeans</a>
                <a href="./index.php?category=T-Shirts#shop">T-Shirts</a>
                <a href="./index.php?category=Trackpants#shop">Trackpants</a>
                <a href="./index.php#instagram">Our Instagram</a>
                <a href="#contact">Contact</a>
            </nav>

            <div class="sidebar__footer">
                <p>Monochrome essentials with elevated cuts and everyday utility.</p>
            </div>
        </div>
    </aside>
    <button class="backdrop" type="button" aria-label="Close navigation" data-sidebar-backdrop></button>
    <?php
}

function render_customer_fields(string $prefix): void
{
    ?>
    <div class="field-group" data-field-group="name">
        <label for="<?= $prefix; ?>-name">Full Name</label>
        <input
            id="<?= $prefix; ?>-name"
            name="name"
            type="text"
            placeholder="Your full name"
            autocomplete="name"
            inputmode="text"
            required
        />
        <p class="field-error" data-field-error="name" aria-live="polite"></p>
    </div>
    <div class="field-group" data-field-group="phone">
        <label for="<?= $prefix; ?>-phone">Phone Number</label>
        <input
            id="<?= $prefix; ?>-phone"
            name="phone"
            type="tel"
            placeholder="Your phone number"
            autocomplete="tel"
            inputmode="tel"
            required
        />
        <p class="field-error" data-field-error="phone" aria-live="polite"></p>
    </div>
    <div class="field-group" data-field-group="address">
        <label for="<?= $prefix; ?>-address">Address</label>
        <textarea
            id="<?= $prefix; ?>-address"
            name="address"
            rows="4"
            placeholder="Delivery address"
            autocomplete="street-address"
            required
        ></textarea>
        <p class="field-error" data-field-error="address" aria-live="polite"></p>
    </div>
    <?php
}

function render_cart_drawer(): void
{
    ?>
    <aside class="cart-drawer" data-offcanvas data-cart-drawer>
        <div class="cart-drawer__panel">
            <div class="cart-drawer__header">
                <div>
                    <p class="section-label">Cart</p>
                    <h2>Your Selection</h2>
                </div>
                <button class="icon-button" type="button" aria-label="Close cart" data-cart-close>
                    <?= site_icon('close'); ?>
                </button>
            </div>

            <div class="cart-drawer__body">
                <div class="cart-drawer__content">
                    <div class="cart-list" data-cart-items>
                        <div class="empty-state">
                            <h3>Your cart is empty.</h3>
                            <p>Build your edit from the product page and it will stay saved in your browser.</p>
                        </div>
                    </div>

                    <form class="checkout-form" id="cart-checkout-form" data-cart-checkout-form novalidate>
                        <p class="checkout-form__intro">Customer details are required before redirecting to WhatsApp.</p>
                        <?php render_customer_fields('cart-checkout'); ?>
                    </form>
                </div>

                <div class="cart-drawer__footer">
                    <div class="cart-summary">
                        <div class="cart-summary__row">
                            <span>Subtotal</span>
                            <strong data-cart-subtotal>&#8377;0</strong>
                        </div>
                        <p class="cart-summary__note">Complete the form below to generate a structured WhatsApp order with clickable product links for each item.</p>
                    </div>

                    <button class="button button--whatsapp cart-drawer__submit" type="submit" form="cart-checkout-form" data-cart-submit>
                        <span class="button__icon" aria-hidden="true"><?= site_icon('whatsapp'); ?></span>
                        <span>Checkout on WhatsApp</span>
                    </button>
                </div>
            </div>
        </div>
    </aside>
    <button class="backdrop" type="button" aria-label="Close cart" data-cart-backdrop></button>
    <?php
}

function render_policy_modal(): void
{
    ?>
    <div class="modal" data-modal data-policy-modal aria-hidden="true">
        <div class="modal__dialog modal__dialog--policy" role="dialog" aria-modal="true" aria-labelledby="policy-modal-title">
            <div class="modal__header">
                <div>
                    <p class="section-label" data-policy-modal-eyebrow>Information</p>
                    <h2 id="policy-modal-title" data-policy-modal-title>Policy</h2>
                </div>
                <button class="icon-button" type="button" aria-label="Close policy modal" data-policy-modal-close>
                    <?= site_icon('close'); ?>
                </button>
            </div>
            <div class="policy-content" data-policy-modal-content></div>
        </div>
    </div>
    <?php
}

function render_video_modal(): void
{
    ?>
    <div class="modal" data-modal data-video-modal aria-hidden="true">
        <div class="modal__dialog modal__dialog--video" role="dialog" aria-modal="true" aria-label="Instagram reel viewer">
            <div class="video-modal__body">
                <div class="video-modal__frame">
                    <button class="video-modal__close" type="button" aria-label="Close video modal" data-video-modal-close>
                        <?= site_icon('close'); ?>
                    </button>
                    <video class="video-modal__player" data-video-modal-player muted loop playsinline></video>
                    <a class="video-modal__link" href="#" target="_blank" rel="noreferrer" data-video-modal-link>
                        <?= site_icon('instagram'); ?>
                        <span>Open in Instagram</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php
}

function render_product_order_modal(): void
{
    ?>
    <div class="modal" data-modal data-product-order-modal aria-hidden="true">
        <div class="modal__dialog modal__dialog--checkout" role="dialog" aria-modal="true" aria-labelledby="product-order-modal-title">
            <div class="modal__header">
                <div>
                    <p class="section-label">Buy On WhatsApp</p>
                    <h2 id="product-order-modal-title">Complete Your Details</h2>
                </div>
                <button class="icon-button" type="button" aria-label="Close WhatsApp order modal" data-product-order-close>
                    <?= site_icon('close'); ?>
                </button>
            </div>

            <div class="checkout-modal__body">
                <div class="checkout-preview">
                    <p class="checkout-preview__label">Selected Item</p>
                    <div class="checkout-preview__card">
                        <div class="checkout-preview__media">
                            <img alt="Selected product preview" data-product-order-image />
                        </div>
                        <div class="checkout-preview__content">
                            <h3 data-product-order-name>Product Name</h3>
                            <p class="checkout-preview__meta">
                                <span data-product-order-size>Size: -</span>
                                <span data-product-order-color>Color: -</span>
                            </p>
                            <a class="checkout-preview__link" href="#" target="_blank" rel="noreferrer" data-product-order-link>
                                View product page
                            </a>
                        </div>
                    </div>
                </div>

                <form class="checkout-form checkout-form--modal" data-product-order-form novalidate>
                    <p class="checkout-form__intro">Fill in your information to generate a structured WhatsApp order message before redirecting.</p>
                    <?php render_customer_fields('product-order'); ?>
                    <button class="button button--whatsapp" type="submit">
                        <span class="button__icon" aria-hidden="true"><?= site_icon('whatsapp'); ?></span>
                        <span>Buy on WhatsApp</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php
}

function render_size_chart_modal(): void
{
    ?>
    <div class="modal size-modal" data-modal data-size-chart-modal aria-hidden="true">
        <div class="modal__dialog size-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="size-chart-modal-title">
            <div class="modal__header">
                <div>
                    <p class="section-label">Measurements</p>
                    <h2 id="size-chart-modal-title" data-size-chart-title>Size Guide</h2>
                </div>
                <button class="icon-button" type="button" aria-label="Close size guide" data-size-chart-close>
                    <?= site_icon('close'); ?>
                </button>
            </div>

            <div class="size-modal__body">
                <p class="size-modal__status" data-size-chart-status aria-live="polite">Tap Size Guide to load measurements.</p>
                <div class="size-chart-table-wrap">
                    <table id="sizeChartTable" class="size-chart-table" data-size-chart-table aria-describedby="size-chart-support"></table>
                </div>
                <div class="size-modal__notes" id="size-chart-support">
                    <p data-size-chart-note-primary>Model is 5'10 wearing size M</p>
                    <p data-size-chart-note-secondary>For loose fit, go one size up</p>
                </div>
                <button class="button button--secondary size-close-btn" type="button" data-size-chart-close>Close</button>
            </div>
        </div>
    </div>
    <?php
}

function render_site_footer(): void
{
    ?>
    <footer class="vs-footer" id="contact">
        <div class="vs-footer__shell">
            <div class="vs-footer__content">
                <nav class="vs-footer-links" aria-label="Footer navigation">
                    <div class="vs-footer-links__group">
                        <a href="./index.php#shop">Shop</a>
                        <button type="button" data-policy-link="order_process" data-policy-title="Ordering">Ordering</button>
                    </div>

                    <div class="vs-footer-links__group">
                        <button type="button" data-policy-link="store_locations" data-policy-title="Store Location">Store Location</button>
                        <a href="tel:6398854475">Contact</a>
                    </div>

                    <div class="vs-footer-links__group">
                        <div class="vs-footer-social" aria-label="Social links">
                            <a class="vs-footer-social__link" href="https://www.instagram.com/value_station2/" target="_blank" rel="noreferrer" aria-label="Instagram" data-instagram-link>
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
              <path d="M10.202,2.098c-1.49,.07-2.507,.308-3.396,.657-.92,.359-1.7,.84-2.477,1.619-.776,.779-1.254,1.56-1.61,2.481-.345,.891-.578,1.909-.644,3.4-.066,1.49-.08,1.97-.073,5.771s.024,4.278,.096,5.772c.071,1.489,.308,2.506,.657,3.396,.359,.92,.84,1.7,1.619,2.477,.779,.776,1.559,1.253,2.483,1.61,.89,.344,1.909,.579,3.399,.644,1.49,.065,1.97,.08,5.771,.073,3.801-.007,4.279-.024,5.773-.095s2.505-.309,3.395-.657c.92-.36,1.701-.84,2.477-1.62s1.254-1.561,1.609-2.483c.345-.89,.579-1.909,.644-3.398,.065-1.494,.081-1.971,.073-5.773s-.024-4.278-.095-5.771-.308-2.507-.657-3.397c-.36-.92-.84-1.7-1.619-2.477s-1.561-1.254-2.483-1.609c-.891-.345-1.909-.58-3.399-.644s-1.97-.081-5.772-.074-4.278,.024-5.771,.096m.164,25.309c-1.365-.059-2.106-.286-2.6-.476-.654-.252-1.12-.557-1.612-1.044s-.795-.955-1.05-1.608c-.192-.494-.423-1.234-.487-2.599-.069-1.475-.084-1.918-.092-5.656s.006-4.18,.071-5.656c.058-1.364,.286-2.106,.476-2.6,.252-.655,.556-1.12,1.044-1.612s.955-.795,1.608-1.05c.493-.193,1.234-.422,2.598-.487,1.476-.07,1.919-.084,5.656-.092,3.737-.008,4.181,.006,5.658,.071,1.364,.059,2.106,.285,2.599,.476,.654,.252,1.12,.555,1.612,1.044s.795,.954,1.051,1.609c.193,.492,.422,1.232,.486,2.597,.07,1.476,.086,1.919,.093,5.656,.007,3.737-.006,4.181-.071,5.656-.06,1.365-.286,2.106-.476,2.601-.252,.654-.556,1.12-1.045,1.612s-.955,.795-1.608,1.05c-.493,.192-1.234,.422-2.597,.487-1.476,.069-1.919,.084-5.657,.092s-4.18-.007-5.656-.071M21.779,8.517c.002,.928,.755,1.679,1.683,1.677s1.679-.755,1.677-1.683c-.002-.928-.755-1.679-1.683-1.677,0,0,0,0,0,0-.928,.002-1.678,.755-1.677,1.683m-12.967,7.496c.008,3.97,3.232,7.182,7.202,7.174s7.183-3.232,7.176-7.202c-.008-3.97-3.233-7.183-7.203-7.175s-7.182,3.233-7.174,7.203m2.522-.005c-.005-2.577,2.08-4.671,4.658-4.676,2.577-.005,4.671,2.08,4.676,4.658,.005,2.577-2.08,4.671-4.658,4.676-2.577,.005-4.671-2.079-4.676-4.656h0" fill="white"></path>
            </svg>
                            </a>
                            <a class="vs-footer-social__link" href="https://wa.me/919458167330" target="_blank" rel="noreferrer" aria-label="WhatsApp" data-whatsapp-link>
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
              <path d="M25.873,6.069c-2.619-2.623-6.103-4.067-9.814-4.069C8.411,2,2.186,8.224,2.184,15.874c-.001,2.446,.638,4.833,1.852,6.936l-1.969,7.19,7.355-1.929c2.026,1.106,4.308,1.688,6.63,1.689h.006c7.647,0,13.872-6.224,13.874-13.874,.001-3.708-1.44-7.193-4.06-9.815h0Zm-9.814,21.347h-.005c-2.069,0-4.099-.557-5.87-1.607l-.421-.25-4.365,1.145,1.165-4.256-.274-.436c-1.154-1.836-1.764-3.958-1.763-6.137,.003-6.358,5.176-11.531,11.537-11.531,3.08,.001,5.975,1.202,8.153,3.382,2.177,2.179,3.376,5.077,3.374,8.158-.003,6.359-5.176,11.532-11.532,11.532h0Zm6.325-8.636c-.347-.174-2.051-1.012-2.369-1.128-.318-.116-.549-.174-.78,.174-.231,.347-.895,1.128-1.098,1.359-.202,.232-.405,.26-.751,.086-.347-.174-1.464-.54-2.788-1.72-1.03-.919-1.726-2.054-1.929-2.402-.202-.347-.021-.535,.152-.707,.156-.156,.347-.405,.52-.607,.174-.202,.231-.347,.347-.578,.116-.232,.058-.434-.029-.607-.087-.174-.78-1.88-1.069-2.574-.281-.676-.567-.584-.78-.595-.202-.01-.433-.012-.665-.012s-.607,.086-.925,.434c-.318,.347-1.213,1.186-1.213,2.892s1.242,3.355,1.416,3.587c.174,.232,2.445,3.733,5.922,5.235,.827,.357,1.473,.571,1.977,.73,.83,.264,1.586,.227,2.183,.138,.666-.1,2.051-.839,2.34-1.649,.289-.81,.289-1.504,.202-1.649s-.318-.232-.665-.405h0Z" fill="white" fill-rule="evenodd"></path>
            </svg>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <p class="vs-footer__statement" aria-hidden="true">VALUE STATION</p>
        </div>

        <div class="copyright-banner">
            <p class="copyright-text">&copy; 2026 VALUE STATION. All rights reserved. | Designed & Curated for Premium Essentials</p>
        </div>
    </footer>
    <?php
}
