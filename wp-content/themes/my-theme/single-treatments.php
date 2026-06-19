<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-gray-50 text-gray-900'); ?>>
    
    <!-- Header Section -->
    <header class="nav shadow-sm py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">
                <a href="<?php echo esc_url(home_url('/')); ?>">TestSite<?php //bloginfo('name'); ?></a>
            </h1>
            <p class="text-sm text-white">Our Premium Services</p>
        </div>
    </header>

    <?php while (have_posts()) : the_post(); ?>

        <!-- Two-Column Hero: dark text column + full-bleed image column -->
        <section class="lg:grid lg:grid-cols-2 lg:min-h-[85vh] bg-gray-900">

            <!-- Left Column: Breadcrumb, Title, Excerpt -->
            <div class="flex flex-col justify-center px-6 sm:px-10 lg:px-16 py-16 lg:py-24">

                <!-- Breadcrumb Navigation Map Link -->
                <div class="mb-8">
                    <a href="<?php echo get_post_type_archive_link('treatments'); ?>" class="inline-flex items-center text-sm font-medium backlink transition-colors hover:text-blue-300">
                        <svg class="mr-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to All Treatments
                    </a>
                </div>

                <!-- Category Badges -->
                <div class="flex flex-wrap gap-2 mb-4">
                    <?php
                    $categories = get_the_terms(get_the_ID(), 'treatment_category');
                    if ($categories && !is_wp_error($categories)) {
                        foreach ($categories as $cat) {
                            echo '<span class="bg-blue-900/40 text-blue-300 text-xs font-semibold px-3 py-1 rounded-full">' . esc_html($cat->name) . '</span>';
                        }
                    }
                    ?>
                </div>

                <!-- Page Title -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white main-title mb-6">
                    <?php the_title(); ?>
                </h1>

                <!-- Short Description Highlight Area -->
                <?php if (has_excerpt()) : ?>
                    <div class="text-lg lg:text-xl text-gray-300 leading-relaxed max-w-xl">
                        <?php the_excerpt(); ?>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Right Column: Full-bleed Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="relative min-h-[40vh] lg:min-h-full overflow-hidden">
                    <?php the_post_thumbnail('full', [
                        'class' => 'absolute inset-0 w-full h-full object-cover',
                        'loading' => 'eager',
                    ]); ?>
                </div>
            <?php endif; ?>

        </section>

        <!-- Rich Content Block Base Loop Layout -->
        <article class="mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="prose prose-blue lg:prose-xl max-w-none text-gray-600 leading-8 space-y-6">
                <?php the_content(); ?>
            </div>
        </article>

    <?php endwhile; ?>

    <?php get_footer(); ?>
</body>
</html>