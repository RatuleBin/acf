<?php
/**
 * Template Name: Contact
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$co = $c['company'];
$cp = $c['contactPage'];

$GLOBALS['afeb_title']       = 'Contact – ' . $co['name'];
$GLOBALS['afeb_description'] = $cp['lead'];

get_header();
$arrow = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'eyebrow'        => $cp['eyebrow'],
			'title'          => $cp['title'],
			'lead'           => $cp['lead'],
			'image'          => $c['images']['contact'],
			'imageAlt'       => $cp['imageAlt'],
			'imagePosition'  => 'center 60%',
			'extra'          => $cp['paragraph'],
		)
	);
	?>

	<!-- ===================== Form + contact card ===================== -->
	<section class="section bg-paper section--tight">
		<div class="shell split" style="gap:2rem;">
			<div class="col-7 reveal">
				<div class="contact-form-wrap">
					<div class="contact-form__title">
						<span class="approach-item__bar" style="width:2.5rem;" aria-hidden="true"></span>
						<?php echo esc_html( $cp['formTitle'] ); ?>
					</div>

					<form class="contact-form" data-theme-email="<?php echo esc_attr( $co['email'] ); ?>" novalidate>
						<div class="form-row">
							<div class="form-field">
								<label class="form-label" for="afeb-name"><?php esc_html_e( 'Full name', 'af-echo-bay' ); ?></label>
								<input class="form-input" id="afeb-name" name="name" type="text" autocomplete="name" placeholder="<?php esc_attr_e( 'Your name', 'af-echo-bay' ); ?>" aria-invalid="false" />
								<p class="form-error" id="afeb-name-error" role="alert"></p>
							</div>
							<div class="form-field">
								<label class="form-label" for="afeb-email"><?php esc_html_e( 'Email', 'af-echo-bay' ); ?></label>
								<input class="form-input" id="afeb-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" aria-invalid="false" />
								<p class="form-error" id="afeb-email-error" role="alert"></p>
							</div>
						</div>

						<div class="form-row">
							<div class="form-field">
								<label class="form-label" for="afeb-organization"><span><?php esc_html_e( 'Organization', 'af-echo-bay' ); ?></span><span class="optional"><?php esc_html_e( 'Optional', 'af-echo-bay' ); ?></span></label>
								<input class="form-input" id="afeb-organization" name="organization" type="text" autocomplete="organization" placeholder="<?php esc_attr_e( 'Company or organization', 'af-echo-bay' ); ?>" />
							</div>
							<div class="form-field">
								<label class="form-label" for="afeb-role"><span><?php esc_html_e( 'I’m reaching out as', 'af-echo-bay' ); ?></span><span class="optional"><?php esc_html_e( 'Optional', 'af-echo-bay' ); ?></span></label>
								<select class="form-select" id="afeb-role" name="role">
									<option value=""><?php esc_html_e( 'Select one', 'af-echo-bay' ); ?></option>
									<option value="Project owner"><?php esc_html_e( 'Project owner', 'af-echo-bay' ); ?></option>
									<option value="Prime contractor"><?php esc_html_e( 'Prime contractor', 'af-echo-bay' ); ?></option>
									<option value="Construction company"><?php esc_html_e( 'Construction company', 'af-echo-bay' ); ?></option>
									<option value="Other"><?php esc_html_e( 'Other', 'af-echo-bay' ); ?></option>
								</select>
							</div>
						</div>

						<div class="form-field">
							<label class="form-label" for="afeb-message"><?php esc_html_e( 'Project or message', 'af-echo-bay' ); ?></label>
							<textarea class="form-textarea" id="afeb-message" name="message" rows="6" placeholder="<?php esc_attr_e( 'Project, scope or timeline', 'af-echo-bay' ); ?>" aria-invalid="false"></textarea>
							<p class="form-error" id="afeb-message-error" role="alert"></p>
						</div>

						<div class="form-submit">
							<button type="submit" class="btn btn-primary group">
								<?php esc_html_e( 'Send message', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?>
							</button>
							<p class="form-submit__note"><?php esc_html_e( 'Opens your email app with your message ready to send.', 'af-echo-bay' ); ?></p>
						</div>

						<div class="form-status" role="status" aria-live="polite" hidden>
							<div class="form-status__head">
								<span class="form-status__icon" aria-hidden="true">
									<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" style="height:16px;width:16px;"><path d="M2.5 8.4 6.2 12l7.3-8.2" /></svg>
								</span>
								<div>
									<p class="form-status__title"><?php esc_html_e( 'Your email app should be opening with your message ready to send.', 'af-echo-bay' ); ?></p>
									<p class="form-status__text">
										<?php esc_html_e( 'If nothing opened, use the buttons below or email', 'af-echo-bay' ); ?>
										<a href="mailto:<?php echo esc_attr( $co['email'] ); ?>"><?php echo esc_html( $co['email'] ); ?></a>
										<?php esc_html_e( 'directly.', 'af-echo-bay' ); ?>
									</p>
									<div class="form-status__actions">
										<a class="btn btn-ink group" data-mailto-link href="mailto:<?php echo esc_attr( $co['email'] ); ?>"><?php esc_html_e( 'Open email draft', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?></a>
										<button type="button" class="btn btn-ghost-dark" data-copy-button><?php esc_html_e( 'Copy message', 'af-echo-bay' ); ?></button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="col-5 reveal">
				<aside class="contact-card">
					<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.4;"></div>
					<div class="glow" aria-hidden="true" style="right:-5rem;top:-5rem;height:16rem;width:16rem;background:rgba(218,34,39,0.25);"></div>
					<div style="position:relative;">
						<h2 class="contact-card__name"><?php echo esc_html( $co['name'] ); ?></h2>
						<a class="contact-card__email" href="mailto:<?php echo esc_attr( $co['email'] ); ?>"><?php echo esc_html( $co['email'] ); ?></a>

						<div class="contact-card__loc">
							<p class="contact-card__loc-label"><?php echo esc_html( $co['locationLabel'] ); ?></p>
							<address class="contact-card__addr">
								<p><strong><?php echo esc_html( $co['location'][0] ); ?></strong></p>
								<p><?php echo esc_html( $co['location'][1] ); ?></p>
							</address>
						</div>

						<a class="btn btn-primary group contact-card__cta" href="mailto:<?php echo esc_attr( $co['email'] ); ?>">
							<?php echo esc_html( $cp['emailCta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
						</a>
					</div>
				</aside>

				<figure class="reveal" style="margin-top:1.5rem;overflow:hidden;border-radius:1rem;border:1px solid rgba(18,16,15,0.1);">
					<img src="<?php echo esc_url( afeb_image( $c['images']['contact'] ) ); ?>" alt="<?php echo esc_attr( $cp['imageAlt'] ); ?>" loading="lazy" decoding="async" style="aspect-ratio:16/10;width:100%;object-fit:cover;" />
				</figure>
			</div>
		</div>
	</section>

	<!-- ============================ Find us ============================ -->
	<section class="section bg-bone">
		<div class="shell split" style="align-items:start;">
			<div class="col-5">
				<div class="reveal section-head" style="position:sticky;top:7rem;">
					<p class="eyebrow text-echo"><?php echo esc_html( $cp['findUs']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $cp['findUs']['title'] ); ?></h2>
					<span class="approach-item__bar" style="width:3.5rem;margin-top:2rem;" aria-hidden="true"></span>
					<div style="margin-top:2rem;border-top:1px solid rgba(18,16,15,0.12);padding-top:1.75rem;">
						<p class="scope-index__label"><?php echo esc_html( $co['locationLabel'] ); ?></p>
						<address style="margin-top:0.75rem;font-size:1rem;line-height:1.6;">
							<p style="font-weight:600;color:var(--ink);"><?php echo esc_html( $co['location'][0] ); ?></p>
							<p><?php echo esc_html( $co['location'][1] ); ?></p>
						</address>
					</div>
				</div>
			</div>

			<div class="col-7 reveal">
				<?php af_echo_bay_region_map(); ?>
			</div>
		</div>
	</section>

<?php get_footer(); ?>
