<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package etereo
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container-main">
			<div class="footer-wrap">
				<div class="footer-left">
					<div>
						<div class="sm-bp">
							<a href="#" class="footer-logo">
								<img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/logo-footer.png" alt="logo">
							</a>
						</div>
						<p class="text-1">Etéreo 1</p>
						<p class="text-7">
							Etereo redefines Goan living, boutique 
							residences that balance architectural elegance 
							with the calm of nature
						</p>
						<div class="sm-tp sm-bp">
							<img src="<?php echo wp_upload_dir()['baseurl']; ?>/2026/01/rera-approved.png" alt="">
						</div>
						<div class="d-flex align-center gap-16">
							<a href="#" target="blank">
								<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_3367_2414)">
									<path d="M11.9141 10C11.9141 11.0571 11.0571 11.9141 10 11.9141C8.94287 11.9141 8.08594 11.0571 8.08594 10C8.08594 8.94287 8.94287 8.08594 10 8.08594C11.0571 8.08594 11.9141 8.94287 11.9141 10Z" fill="#F7FFFE"/>
									<path d="M14.4769 6.61392C14.3849 6.36459 14.2381 6.13892 14.0474 5.95367C13.8622 5.76294 13.6366 5.61615 13.3871 5.52414C13.1848 5.44556 12.8809 5.35202 12.321 5.32654C11.7154 5.29892 11.5338 5.29297 10.0006 5.29297C8.46725 5.29297 8.28568 5.29877 7.68021 5.32639C7.12036 5.35202 6.81625 5.44556 6.61407 5.52414C6.36459 5.61615 6.13892 5.76294 5.95383 5.95367C5.76309 6.13892 5.6163 6.36444 5.52414 6.61392C5.44556 6.81625 5.35202 7.12036 5.32654 7.68021C5.29892 8.28568 5.29297 8.46725 5.29297 10.0006C5.29297 11.5338 5.29892 11.7154 5.32654 12.321C5.35202 12.8809 5.44556 13.1848 5.52414 13.3871C5.6163 13.6366 5.76294 13.8622 5.95367 14.0474C6.13892 14.2381 6.36444 14.3849 6.61392 14.4769C6.81625 14.5557 7.12036 14.6492 7.68021 14.6747C8.28568 14.7023 8.4671 14.7081 10.0005 14.7081C11.534 14.7081 11.7155 14.7023 12.3209 14.6747C12.8807 14.6492 13.1848 14.5557 13.3871 14.4769C13.8879 14.2838 14.2838 13.8879 14.4769 13.3871C14.5555 13.1848 14.649 12.8809 14.6747 12.321C14.7023 11.7154 14.7081 11.5338 14.7081 10.0006C14.7081 8.46725 14.7023 8.28568 14.6747 7.68021C14.6492 7.12036 14.5557 6.81625 14.4769 6.61392ZM10.0006 12.9491C8.37204 12.9491 7.05185 11.629 7.05185 10.0005C7.05185 8.37189 8.37204 7.05185 10.0006 7.05185C11.629 7.05185 12.9492 8.37189 12.9492 10.0005C12.9492 11.629 11.629 12.9491 10.0006 12.9491ZM13.0658 7.62436C12.6852 7.62436 12.3767 7.31583 12.3767 6.93527C12.3767 6.55472 12.6852 6.24619 13.0658 6.24619C13.4464 6.24619 13.7549 6.55472 13.7549 6.93527C13.7547 7.31583 13.4464 7.62436 13.0658 7.62436Z" fill="#F7FFFE"/>
									<path d="M10 0C4.478 0 0 4.478 0 10C0 15.522 4.478 20 10 20C15.522 20 20 15.522 20 10C20 4.478 15.522 0 10 0ZM15.7076 12.3674C15.6798 12.9787 15.5826 13.396 15.4407 13.7613C15.1424 14.5326 14.5326 15.1424 13.7613 15.4407C13.3961 15.5826 12.9787 15.6796 12.3676 15.7076C11.7552 15.7355 11.5596 15.7422 10.0002 15.7422C8.44055 15.7422 8.24509 15.7355 7.6326 15.7076C7.02148 15.6796 6.604 15.5826 6.23886 15.4407C5.85556 15.2965 5.50858 15.0705 5.22171 14.7783C4.92966 14.4916 4.70367 14.1444 4.55948 13.7613C4.41757 13.3961 4.32037 12.9787 4.2926 12.3676C4.26437 11.7551 4.25781 11.5594 4.25781 10C4.25781 8.44055 4.26437 8.24493 4.29245 7.6326C4.32022 7.02133 4.41727 6.604 4.55917 6.23871C4.70337 5.85556 4.9295 5.50842 5.22171 5.22171C5.50842 4.9295 5.85556 4.70352 6.23871 4.55933C6.604 4.41742 7.02133 4.32037 7.6326 4.29245C8.24493 4.26453 8.44055 4.25781 10 4.25781C11.5594 4.25781 11.7551 4.26453 12.3674 4.2926C12.9787 4.32037 13.396 4.41742 13.7613 4.55917C14.1444 4.70337 14.4916 4.9295 14.7784 5.22171C15.0705 5.50858 15.2966 5.85556 15.4407 6.23871C15.5827 6.604 15.6798 7.02133 15.7077 7.6326C15.7356 8.24493 15.7422 8.44055 15.7422 10C15.7422 11.5594 15.7356 11.7551 15.7076 12.3674Z" fill="#F7FFFE"/>
									</g>
									<defs>
									<clipPath id="clip0_3367_2414">
									<rect width="20" height="20" fill="white"/>
									</clipPath>
									</defs>
								</svg>
							</a>
							<a href="#" target="blank">
								<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_3367_2420)">
									<path d="M20 10C20 4.47656 15.5234 0 10 0C4.47656 0 0 4.47656 0 10C0 15.5234 4.47656 20 10 20C10.0586 20 10.1172 20 10.1758 19.9961V12.2148H8.02734V9.71094H10.1758V7.86719C10.1758 5.73047 11.4805 4.56641 13.3867 4.56641C14.3008 4.56641 15.0859 4.63281 15.3125 4.66406V6.89844H14C12.9648 6.89844 12.7617 7.39062 12.7617 8.11328V9.70703H15.2422L14.918 12.2109H12.7617V19.6133C16.9414 18.4141 20 14.5664 20 10Z" fill="#F7FFFE"/>
									</g>
									<defs>
									<clipPath id="clip0_3367_2420">
									<rect width="20" height="20" fill="white"/>
									</clipPath>
									</defs>
								</svg>
							</a>
						</div>
					</div>
					
					<div class="footer-links-container-wrap">
						<div class="footer-links-container">
							<p class="heading-3">Quick Links</p>
							<ul>
								<li>
									<a href="#" class="text-7">Home</a>
								</li>
								<li>
									<a href="#" class="text-7">Properties</a>
								</li>
								<li>
									<a href="#" class="text-7">About Us</a>
								</li>
								<li>
									<a href="#" class="text-7">Contact Us</a>
								</li>
							</ul>
						</div>
						<div class="footer-links-container">
							<p class="heading-3">Contact Info</p>
							<ul>
								<li>
									<div class="d-flex align-center gap-16">
										<svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M14.7148 15.8806L11.179 19.4164C11.0244 19.5712 10.8407 19.694 10.6386 19.7778C10.4365 19.8616 10.2199 19.9047 10.0011 19.9047C9.78228 19.9047 9.56564 19.8616 9.36352 19.7778C9.16141 19.694 8.97779 19.5712 8.82315 19.4164L5.28649 15.8806C4.35417 14.9482 3.71927 13.7603 3.46206 12.4671C3.20485 11.1739 3.3369 9.83352 3.84149 8.61536C4.34608 7.39721 5.20057 6.35604 6.29689 5.62351C7.39321 4.89098 8.68213 4.5 10.0007 4.5C11.3192 4.5 12.6081 4.89098 13.7044 5.62351C14.8007 6.35604 15.6552 7.39721 16.1598 8.61536C16.6644 9.83352 16.7965 11.1739 16.5392 12.4671C16.282 13.7603 15.6471 14.9482 14.7148 15.8806Z" stroke="#F7FFFE" stroke-opacity="0.6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M12.5 11.167C12.5 11.83 12.2366 12.4659 11.7678 12.9348C11.2989 13.4036 10.663 13.667 10 13.667C9.33696 13.667 8.70107 13.4036 8.23223 12.9348C7.76339 12.4659 7.5 11.83 7.5 11.167C7.5 10.504 7.76339 9.86807 8.23223 9.39922C8.70107 8.93038 9.33696 8.66699 10 8.66699C10.663 8.66699 11.2989 8.93038 11.7678 9.39922C12.2366 9.86807 12.5 10.504 12.5 11.167Z" stroke="#F7FFFE" stroke-opacity="0.6" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
										<p class="text-7">
										Etéreo Stays, Arpora, North Goa – 403516
										</p>
									</div>
								</li>
								<li>
									<a href="tel:+918983729330" class="d-flex align-center gap-16">
										<svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M2.5 6.16667C2.5 5.72464 2.67559 5.30072 2.98816 4.98816C3.30072 4.67559 3.72464 4.5 4.16667 4.5H6.9C7.07483 4.50013 7.24519 4.55525 7.38696 4.65754C7.52874 4.75984 7.63475 4.90413 7.69 5.07L8.93833 8.81417C9.00158 9.00445 8.9941 9.21116 8.91726 9.39637C8.84042 9.58158 8.69938 9.73288 8.52 9.8225L6.63917 10.7642C7.5611 12.8046 9.19538 14.4389 11.2358 15.3608L12.1775 13.48C12.2671 13.3006 12.4184 13.1596 12.6036 13.0827C12.7888 13.0059 12.9956 12.9984 13.1858 13.0617L16.93 14.31C17.096 14.3653 17.2404 14.4714 17.3427 14.6134C17.445 14.7553 17.5 14.9259 17.5 15.1008V17.8333C17.5 18.2754 17.3244 18.6993 17.0118 19.0118C16.6993 19.3244 16.2754 19.5 15.8333 19.5H15C8.09667 19.5 2.5 13.9033 2.5 7V6.16667Z"
												stroke="#F7FFFE" stroke-opacity="0.6" stroke-width="1.66667"
												stroke-linecap="round" stroke-linejoin="round"/>
										</svg>

										<p class="text-7">+91 89837 29330</p>
									</a>
								</li>

								<li>
									<a href="mailto:info@etereorealty.com" class="d-flex align-center gap-16">
										<svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M2.5 8.66699L9.075 12.217C9.34888 12.3997 9.67075 12.4972 10 12.4972C10.3292 12.4972 10.6511 12.3997 10.925 12.217L17.5 8.66699M4.16667 17.8337H15.8333C16.2754 17.8337 16.6993 17.6581 17.0118 17.3455C17.3244 17.0329 17.5 16.609 17.5 16.167V7.83366C17.5 7.39163 17.3244 6.96771 17.0118 6.65515C16.6993 6.34259 16.2754 6.16699 15.8333 6.16699H4.16667C3.72464 6.16699 3.30072 6.34259 2.98816 6.65515C2.67559 6.96771 2.5 7.39163 2.5 7.83366V16.167C2.5 16.609 2.67559 17.0329 2.98816 17.3455C3.30072 17.6581 3.72464 17.8337 4.16667 17.8337Z"
												stroke="#F7FFFE" stroke-opacity="0.6" stroke-width="1.66667"
												stroke-linecap="round" stroke-linejoin="round"/>
										</svg>

										<p class="text-7">info@etereorealty.com</p>
									</a>
								</li>

							</ul>
						</div>
					</div>

				</div>

				<div class="footer-right">
					<div>
						<p class="heading-3">Stay Updated</p>

						<form class="subscribe-form" action="#" method="post">
							<input 
								type="email" 
								name="email"
								placeholder="Enter your email"
								required
								class="tag-glosy"
							>
							<button type="submit" class="primary-btn">Subscribe</button>
						</form>

						<iframe
							class="footer-map"
							src="https://www.google.com/maps?q=Mumbai,India&output=embed"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							title="Location Map">
						</iframe>

						<a href="#" class="back-to-top d-flex align-center justify-end gap-16">
							<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M10.0001 15.8332V4.1665M10.0001 4.1665L4.16675 9.99984M10.0001 4.1665L15.8334 9.99984" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<p class="text-7">
								Back to top
							</p>
						</a>
					</div>
				</div>
			</div>
			<div class="footer-row-last opcty-7">
				<div>
					<p class="text-7">© 2025 Etéreo Stays. All rights reserved.</p>
				</div>
				<div>
					<a href="#" class="text-7">Privacy Policy</a>
					<a href="#" class="text-7">Terms of Service</a>
					<a href="#" class="text-7">Cookie Policy</a>
				</div>
				<div>
					<p>Powered by <u>pixoflix</u></p>
				</div>
			</div>
		</div>
	</footer>

<?php wp_footer(); ?>

</body>
</html>
