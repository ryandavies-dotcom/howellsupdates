<?php
/**
 * Template Name: Contact Us New
 */
get_header();
?>

<!-- ===================== INTRO SECTION ===================== -->
<section class="cu-intro">
    <div class="container">
        <div class="cu-intro-grid">
            <div class="cu-intro-left">
                <div class="cu-intro-text">
                    <?php if (get_the_content()) { ?>
                        <?php the_content(); ?>
                    <?php } else { ?>
                        <p>Howells Solicitors is one of the most respected law firms in the North,
                        trusted in South Yorkshire since 1979, delivering specialist and
                        compassionate legal support to families for over 40 years. Established in
                        Sheffield and now operating across Sheffield, Rotherham, and Barnsley—
                        with UK-wide coverage in many areas of law—we're here to help with
                        both big and small matters. Our friendly, tailored advice is available by
                        phone, video call, or email at times that suit you, making it easier than
                        ever to access the local expertise you need.</p>
                    <?php } ?>
                </div>

                <!-- ReviewSolicitors Badge -->
                <div class="cu-reviews-badge">
                    <div id="rswidget_contact" style="max-width:300px;"></div>
                    <script type="text/javascript">
                    (function(){
                        function load(){ try{ rs.loadWidget('rswidget_contact','transparent',15761,{}); }catch(e){} }
                        if(typeof window.rs==='undefined'){
                            var s=document.createElement('script'); s.async=true; s.src='https://www.reviewsolicitors.co.uk/widget/rs.js';
                            s.onload=load; document.head.appendChild(s);
                        } else { load(); }
                    })();
                    </script>
                </div>
            </div>
            <div class="cu-intro-right">
                <?php
                $cu_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                if ($cu_image) { ?>
                    <img src="<?php echo esc_url($cu_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="cu-intro-img">
                <?php } else { ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact-1.png" alt="Contact Us" class="cu-intro-img">
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FORM + CONTACT INFO SECTION ===================== -->
<section class="cu-form-contact">
    <div class="container">
        <div class="cu-form-contact-grid">
            <!-- LEFT: Request a Call back form -->
            <div class="cu-form-col">
                <div class="services_contact_form">
                    <div class="contact_us_heading">
                        <h2><span>Request a </span>Call back</h2>
                        <p>
                            Please provide as much information as possible so that
                            your enquiry can be directed to the most appropriate
                            department. Your enquiry will be treated in confidence,
                            however we take the safety of your personal information
                            seriously, therefore please refrain from sending confidential
                            information, such as full names of 3rd parties involved,
                            address details etc.
                        </p>
                    </div>
                    <div class="contact_us">
                        <?php echo do_shortcode('[gravityform id="4" title="false"]'); ?>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Contact numbers -->
            <div class="cu-info-col">
                <div class="cu-contact-info">
                    <h3>Contact Us</h3>
                    <div class="cu-phone-list">
                        <p>Sheffield Office: <a href="tel:01142496666"><strong>0114 249 66 66</strong></a></p>
                        <p>Barnsley Office: <a href="tel:01226805190"><strong>01226 805 190</strong></a></p>
                        <p>Rotherham Office: <a href="tel:01709364000"><strong>01709 364 000</strong></a></p>
                        <p>London or elsewhere in the UK: <a href="tel:02038695075"><strong>02038 695 075</strong></a></p>
                    </div>
                    <div class="cu-email">
                        <p><i class="far fa-envelope"></i> <a href="mailto:info@howells.law">info@howells.law</a></p>
                    </div>

                    <h3 class="cu-new-enquiries-title">New Enquiries</h3>
                    <div class="cu-enquiries-list">
                        <p><strong>Wills, Trusts &amp; Probate:</strong> <a href="tel:01142743481">0114 2743 481</a></p>
                        <p><strong>Family Law:</strong> <a href="tel:01142235807">0114 2235 807</a></p>
                        <p><strong>Medical Negligence:</strong> <a href="tel:01142496611">0114 2496 611</a></p>
                        <p><strong>Personal Injury:</strong> <a href="tel:01142496611">0114 2496 611</a></p>
                        <p><strong>Civil Liberties &amp; Inquests:</strong> <a href="tel:01142496648">0114 2496 648</a></p>
                        <p><strong>Social Service Involvement:</strong> <a href="tel:01142496693">0114 2496693</a></p>
                        <p><strong>Criminal Defence &amp; Motoring:</strong> <a href="tel:01142235803">0114 2235 803</a></p>
                        <p><strong>Conveyancing:</strong> <a href="tel:01142743481">0114 2743 481</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== OUR OFFICES SECTION ===================== -->
<section class="cu-offices">
    <div class="container">
        <h2 class="cu-offices-title">Our Offices</h2>
        <?php
        $icon_path = get_template_directory_uri() . '/assets/images/';

        // Get child pages (office pages) of the Contact Us parent
        // First try the current page's children
        $office_parent = $post->ID;
        $mypages = get_pages(array(
            'child_of' => $office_parent,
            'parent'   => $office_parent,
            'sort_column' => 'post_date',
            'sort_order'  => 'desc'
        ));

        // If no children, try finding the main "Contact Us" page
        if (empty($mypages)) {
            $contact_page = get_page_by_path('contact-us');
            if ($contact_page) {
                $mypages = get_pages(array(
                    'child_of' => $contact_page->ID,
                    'parent'   => $contact_page->ID,
                    'sort_column' => 'post_date',
                    'sort_order'  => 'desc'
                ));
            }
        }

        if (!empty($mypages)) {
            foreach ($mypages as $office_page) {
                $contact_data = get_field('countact_us', $office_page->ID);
                if (empty($contact_data) || !is_array($contact_data)) continue;

                $office_image = !empty($contact_data[0]['image']['url']) ? $contact_data[0]['image']['url'] : '';
                $office_address = !empty($contact_data[0]['address']) ? $contact_data[0]['address'] : '';
                $office_phone = !empty($contact_data[0]['phone_number']) ? $contact_data[0]['phone_number'] : '';
                $office_fax = !empty($contact_data[0]['fax_number']) ? $contact_data[0]['fax_number'] : '';
                $office_email = !empty($contact_data[0]['email_address']) ? $contact_data[0]['email_address'] : '';
                ?>
                <div class="cu-office-card">
                    <div class="cu-office-img">
                        <?php if ($office_image) { ?>
                            <img src="<?php echo esc_url($office_image); ?>" alt="<?php echo esc_attr($office_page->post_title); ?>">
                        <?php } ?>
                    </div>
                    <div class="cu-office-details">
                        <h4><?php echo esc_html($office_page->post_title); ?></h4>
                        <div class="cu-office-meta">
                            <?php if ($office_address) { ?>
                                <p><span class="cu-office-icon"><img src="<?php echo $icon_path; ?>cnt-1.svg" alt="Address"></span><?php echo $office_address; ?></p>
                            <?php } ?>

                            <?php if ($office_phone) {
                                if (strpos($office_phone, '|') !== false) {
                                    $phones = explode('|', $office_phone);
                                    foreach ($phones as $ph) { ?>
                                        <p><span class="cu-office-icon"><img src="<?php echo $icon_path; ?>cnt-2.svg" alt="Phone"></span><a href="tel:<?php echo preg_replace('/[^0-9+]/', '', trim($ph)); ?>"><?php echo trim($ph); ?></a></p>
                                    <?php }
                                } else { ?>
                                    <p><span class="cu-office-icon"><img src="<?php echo $icon_path; ?>cnt-2.svg" alt="Phone"></span><a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $office_phone); ?>"><?php echo trim($office_phone); ?></a></p>
                                <?php }
                            } ?>

                            <?php if ($office_fax) { ?>
                                <p><span class="cu-office-icon"><img src="<?php echo $icon_path; ?>cnt-3.svg" alt="Fax"></span><a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $office_fax); ?>"><?php echo trim($office_fax); ?></a></p>
                            <?php } ?>

                            <?php if ($office_email) { ?>
                                <p><span class="cu-office-icon"><img src="<?php echo $icon_path; ?>cnt-4.svg" alt="Email"></span><a href="mailto:<?php echo $office_email; ?>"><?php echo $office_email; ?></a></p>
                            <?php } ?>
                        </div>
                        <div class="cu-office-btn">
                            <a href="<?php echo site_url(); ?>/contact-us/<?php echo $office_page->post_name; ?>" class="btn">Learn More</a>
                        </div>
                    </div>
                </div>
            <?php }
        } ?>
    </div>
</section>

<?php get_footer(); ?>
