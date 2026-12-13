<?php
/**
 * footer.php — Footer Template
 *
 * Contains: site footer, booking modal, menu viewer modal,
 * WordPress wp_footer() hook, and closing body/html tags.
 */
$t = get_template_directory_uri();
?>

    <!-- ═══════════════════════════════ SITE FOOTER ═══════════════════════════════ -->
    <footer id="contact" class="site-footer">
 <div class="footer-layout">
  <div class="footer-brand"><a class="logo-container" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Bambu home"><img class="logo-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo.webp" alt="" width="68" height="68" loading="lazy"><span class="logo-title">Bambu</span></a><p class="footer-tagline">Indian &amp; Thai · Limerick</p></div>
  <div class="footer-details"><section><h2>Visit us</h2><address>28 O'Connell Street<br>Limerick City, Ireland</address><a href="tel:+35361217661">+353 61 217 661</a><a href="mailto:info@bambu.ie">info@bambu.ie</a><a class="footer-direction" href="https://maps.app.goo.gl/QWcCknw64kSChXoe8" target="_blank" rel="noopener">Get Directions ↗</a></section><section><h2>Opening hours</h2><p>Monday–Saturday<br>17:00–22:45</p><p>Sunday<br>14:00–22:00</p></section></div>
  <div class="footer-about"><p>Indian &amp; Thai cooking on the banks of the Shannon — two great traditions, one quiet dining room in Limerick.</p><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">Visit &amp; FAQs →</a></div>
 </div>
 <nav class="footer-pages" aria-label="Bambu pages"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">Menu</a><a href="<?php echo esc_url( home_url( '/book-a-table/' ) ); ?>">Book a Table</a><a href="<?php echo esc_url( home_url( '/order-online/' ) ); ?>">Order Online</a><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">Visit &amp; FAQs</a><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">Our Story</a><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">Gallery</a></nav>
 <div class="footer-strip"><div class="footer-social"><a href="https://www.instagram.com/bambu_restaurant_limerick/" target="_blank" rel="noopener">Instagram</a><a href="https://www.facebook.com/bambulimerick" target="_blank" rel="noopener">Facebook</a></div><p>© 2026 Bambu Indian &amp; Thai Restaurant. All rights reserved.</p><p>Designed &amp; Developed by <a href="https://www.cybromarketing.com" target="_blank" rel="noopener">Cybro Marketing</a></p></div>
</footer>
    <!-- ════════════════════════════ END SITE FOOTER ══════════════════════════════ -->


    <!-- ══════════════════════════ BOOKING MODAL ═════════════════════════════════ -->
    <div id="booking-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title">
        <div class="modal-overlay"></div>
        <div class="modal-content dark-theme">
            <span class="close-modal" role="button" aria-label="Close booking form">&times;</span>
            <div class="modal-header">
                <div class="modal-logo">
                    <img src="<?php echo esc_url( $t ); ?>/assets/logo.jpg" alt="Bambu Restaurant Logo">
                </div>
                <div class="modal-divider">
                    <span class="ornament"></span>
                </div>
                <h2 id="booking-modal-title">Reserve a <em>table</em></h2>
            </div>

            <form id="premium-booking-form" class="premium-form">
                <div class="premium-form-grid">

                    <!-- Date -->
                    <div class="form-group-premium">
                        <label for="booking-date"><span class="label-icon"></span> Date</label>
                        <input type="date" required class="dark-input" id="booking-date" name="booking_date">
                    </div>

                    <!-- Guests -->
                    <div class="form-group-premium">
                        <label for="booking-guests"><span class="label-icon"></span> Guests</label>
                        <select required class="dark-input" id="booking-guests" name="guests">
                            <option value="1">1 Person</option>
                            <option value="2" selected>2 People</option>
                            <option value="3">3 People</option>
                            <option value="4">4 People</option>
                            <option value="5">5 People</option>
                            <option value="6">6 People</option>
                            <option value="7">7 People</option>
                            <option value="8">8 People</option>
                            <option value="9">9 People</option>
                            <option value="10">10 People</option>
                            <option value="11">11 People</option>
                            <option value="12">12 People</option>
                            <option value="13">13 People</option>
                            <option value="14">14 People</option>
                            <option value="15">15 People</option>
                            <option value="16">16 People</option>
                            <option value="17">17 People</option>
                            <option value="18">18 People</option>
                            <option value="19">19 People</option>
                            <option value="20">20 People</option>
                            <option value="20+">20+ People (Large Group)</option>
                        </select>
                    </div>

                    <!-- Time -->
                    <div class="form-group-premium">
                        <label for="booking-time"><span class="label-icon"></span> Time</label>
                        <select required class="dark-input" id="booking-time" name="booking_time">
                            <option value="" disabled selected>Select a Date First</option>
                        </select>
                    </div>

                    <!-- Name -->
                    <div class="form-group-premium">
                        <label for="booking-name"><span class="label-icon"></span> Name</label>
                        <input type="text" id="booking-name" name="guest_name"
                               placeholder="Your Name" autocomplete="name" maxlength="120" required class="dark-input">
                    </div>

                    <!-- Phone -->
                    <div class="form-group-premium">
                        <label for="booking-phone"><span class="label-icon"></span> Phone</label>
                        <input type="tel" id="booking-phone" name="guest_phone"
                               placeholder="Your Phone" autocomplete="tel" maxlength="40" required class="dark-input">
                    </div>

                    <!-- Email (full width) -->
                    <div class="form-group-premium full-width">
                        <label for="booking-email"><span class="label-icon"></span> Email</label>
                        <input type="email" id="booking-email" name="guest_email"
                               placeholder="Your Email" autocomplete="email" maxlength="254" required class="dark-input">
                    </div>

                    <!-- Message (full width) -->
                    <div class="form-group-premium full-width">
                        <label for="booking-message"><span class="label-icon"></span> Message</label>
                        <textarea id="booking-message" name="guest_message" rows="2" maxlength="3000"
                                  placeholder="Special requests or dietary needs..."
                                  class="dark-input"></textarea>
                    </div>

                </div>
                <div style="position:absolute;left:-10000px" aria-hidden="true"><label>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <p id="booking-status" role="status" aria-live="polite"></p>
                <button type="submit" class="btn-orange" id="booking-submit-btn">Request a Table</button>
                <p>You'll get an email now, and another once Bambu confirms your table.</p>
            </form>
        </div>
    </div>
    <!-- ═════════════════════════ END BOOKING MODAL ═══════════════════════════════ -->


    <!-- Phone-only quick actions, always in reach of the thumb. -->
    <nav class="mobile-action-bar" aria-label="Quick actions">
        <a class="mab-item" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" data-open-menu>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h11a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3z"/><path d="M8 9h6M8 13h6"/></svg>
            <span>Menu</span>
        </a>
        <a class="mab-item" href="https://food-hub.ie/limerick/bambu-restaurant/4204725/ordernow" target="_blank" rel="noopener">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Order</span>
        </a>
        <a class="mab-item" href="tel:+35361217661">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>Call</span>
        </a>
        <a class="mab-item mab-book btn-book" href="<?php echo esc_url( home_url( '/book-a-table/' ) ); ?>">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            <span>Book a table</span>
        </a>
    </nav>

    <!-- ══════════════════════════ MENU VIEWER MODAL ══════════════════════════════ -->
    <?php
    // Each button jumps to the first menu page of that section.
    $bambu_menu_sections = array(
        1  => 'Set menus',
        2  => 'Starters',
        3  => 'Thai',
        5  => 'Indian curries',
        6  => 'Chef&rsquo;s &amp; tandoori',
        7  => 'Biryani &amp; veg',
        8  => 'Naan &amp; rice',
        9  => 'Wine',
        10 => 'Desserts',
    );
    ?>
    <div id="menu-modal" class="menu-modal" role="dialog" aria-modal="true" aria-label="Bambu menu">
        <div class="menu-modal-overlay"></div>
        <div class="menu-modal-container">

            <div class="menu-modal-header">
                <div class="menu-modal-title">
                    <span class="menu-label">BAMBU</span>
                    <span class="menu-subtitle">OUR MENU</span>
                </div>
                <button type="button" class="menu-close-btn" id="menu-close-btn" aria-label="Close menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <nav class="menu-sections" aria-label="Menu sections">
                <?php foreach ( $bambu_menu_sections as $section_page => $section_label ) : ?>
                <button type="button" class="menu-section-btn" data-page="<?php echo (int) $section_page; ?>"><?php echo $section_label; ?></button>
                <?php endforeach; ?>
            </nav>

            <div class="menu-pages-wrapper" id="menu-pages-wrapper">
                <?php for ( $p = 1; $p <= 10; $p++ ) : ?>
                <div class="menu-page" data-page="<?php echo $p; ?>" role="group" aria-roledescription="page" aria-label="Page <?php echo $p; ?> of 10">
                    <img data-src="<?php echo esc_url( bambu_menu_page_url( $p ) ); ?>"
                         alt="Bambu menu, page <?php echo $p; ?> of 10" width="1065" height="1477" decoding="async" draggable="false">
                </div>
                <?php endfor; ?>
            </div>

            <p class="menu-hint" id="menu-hint">Swipe for the next page &middot; double-tap or pinch to zoom</p>

            <div class="menu-modal-footer">
                <button type="button" class="menu-nav-btn" id="menu-prev" aria-label="Previous page">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg><span>Prev</span>
                </button>
                <p class="menu-page-counter" aria-live="polite">Page <span id="menu-current-page">1</span> of 10</p>
                <button type="button" class="menu-nav-btn" id="menu-next" aria-label="Next page">
                    <span>Next</span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>

        </div>
    </div>
    <!-- ════════════════════════ END MENU VIEWER MODAL ════════════════════════════ -->

<?php wp_footer(); ?>
</body>
</html>
