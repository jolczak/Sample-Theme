<?php
$page_id = get_the_ID();

if ( is_home() ) {
	$page_id = get_option( 'page_for_posts' );
} elseif ( is_404() ) {

}

if ( have_rows('page_sections', $page_id ) ) {
	?>
	<div class="page-sections <?php if(is_front_page()) { echo 'homepage'; } ?>">
		<?php
		while ( have_rows('page_sections', $page_id) ) {
			the_row();
			$layout = get_row_layout();
			include( locate_template('acf-flexible-content/'.$layout.'.php') );
		}
		?>
	</div>
	<?php
} else {
	
}