<!DOCTYPE html>

<?php
$page_id = get_the_ID();

if ( is_home() ) {
	$page_id = get_option( 'page_for_posts' );
}

$sections = get_field('page_sections', $page_id);
$with_banner = false;
?>

<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo('charset');  ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1" />

		<script>
			var ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>",
				ajaxcurrentuserid = '<?php echo get_current_user_id(); ?>',
				ajaxpostid = "<?php echo get_the_ID(); ?>";
		</script>

		<?php wp_head(); ?>

		<meta http-equiv="x-dns-prefetch-control" content="on">
        <link rel='dns-prefetch' href='//maps.googleapis.com' />
		<link rel="preconnect" href="https://fonts.gstatic.com">
	</head>
	<body <?php body_class(); ?>>
        <?php get_template_part( 'template-parts/header', 'main', ['with_banner' => $with_banner] ); ?>
	
		<div class="main-wrapper <?php echo $with_banner ? '' : 'main-wrapper--spaced'; ?>">
			<div class="main-content">