<?php if ( is_active_sidebar('coffee-tea-sidebar-primary')) : ?>
 	<div class="col-lg-4">
		<div class="sidebar">
			<?php dynamic_sidebar('coffee-tea-sidebar-primary'); ?>
		</div>
	</div>
<?php else : ?>
	<!-- Add your else code here -->
	<div class="col-lg-4">
	    <div class="sidebar">
	    	 <!-- Add your search widget code here -->
		    <div class="widget wow fadeInUp">
		        <h4 class="widget-title mb-3"><?php echo esc_html('Search', 'coffee-tea'); ?></h4>
		        <?php get_search_form(); ?>
		    </div>
		    <!-- Add your archive widget code here -->
            <div class="widget wow fadeInUp">
                <h4 class="widget-title"><?php echo esc_html('Archives', 'coffee-tea'); ?></h4>
                <ul>
                    <?php wp_get_archives(); ?>
                </ul>
            </div>
            <!-- Add your Categories widget code here -->
	    	<div class="widget wow fadeInUp">
			    <h4 class="widget-title "><?php echo esc_html('Categories Lists' , 'coffee-tea'); ?> </h4>
				<ul>
					<?php wp_list_categories(array(
						'title_li' => ''
					)); ?>
				</ul>
		    </div>
		    <!-- Add your recent posts widget code here -->
            <div class="widget wow fadeInUp">
                <h4 class="widget-title"><?php echo esc_html('Recent Posts', 'coffee-tea'); ?></h4>
                <ul>
                    <?php
                    $coffee_tea_recent_posts = wp_get_recent_posts(array('numberposts' => 5));
                    foreach ($coffee_tea_recent_posts as $post) :
                        ?>
                        <li>
                            <a href="<?php echo get_permalink($post['ID']); ?>"><?php echo esc_html($post['post_title']); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
			<!-- Add your meta widget code here -->
            <div class="widget wow fadeInUp">
                <h4 class="widget-title"><?php echo esc_html('Meta', 'coffee-tea'); ?></h4>
                <ul>
                    <?php wp_register(); ?>
                    <li><?php wp_loginout(); ?></li>
                    <?php wp_meta(); ?>
                </ul>
            </div>
			<!-- Add your dropdown categories widget code here -->
            <div class="widget wow fadeInUp">
                <h4 class="widget-title"><?php echo esc_html('Dropdown Categories', 'coffee-tea'); ?></h4>
                <ul>
					<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
						<?php
						wp_dropdown_categories( array(
							'show_option_none' => __( 'Select Category', 'coffee-tea' ),
							'orderby'          => 'name',
							'hierarchical'     => true,
							'show_count'       => false,
						) );
						?>
						<noscript>
							<input type="submit" value="<?php esc_attr_e( 'View', 'coffee-tea' ); ?>">
						</noscript>
					</form>
				</ul>
            </div>
			<!-- Add your tag widget code here -->
            <div class="widget wow fadeInUp widget_tag_cloud">
                <h4 class="widget-title"><?php echo esc_html('Tags', 'coffee-tea'); ?></h4>
                <ul>
                    <?php wp_tag_cloud('title_li=');  ?>
                </ul>
            </div>
		</div>
	</div>
<?php endif; ?>