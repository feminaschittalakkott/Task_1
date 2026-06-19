<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-gray-50 text-gray-900'); ?>>

    <?php get_header(); ?>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl section-title">Available Treatments</h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">Explore our professional aesthetic and contouring collections.</p>
        </div>

        <!-- The Responsive Card Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                
                <!-- Clickable Card Wrapper -->
                <a href="<?php the_permalink(); ?>" class="group block bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    
                    <!-- Treatment Image Container -->
                    <div class="relative aspect-video bg-gray-200 overflow-hidden">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
                        <?php else : ?>
                            <!-- Fallback placeholder when no image is uploaded -->
                            <div class="w-full h-full flex items-center justify-center bg-blue-50 text-blue-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        <?php endif; ?>

                        <!-- Category Tag overlay -->
                        <div class="absolute top-4 left-4 flex flex-wrap gap-1">
                            <?php 
                            $categories = get_the_terms(get_the_ID(), 'treatment_category');
                            if ($categories && !is_wp_error($categories)) {
                                foreach ($categories as $cat) {
                                    echo '<span class="cat-span backdrop-blur-xs text-xs font-semibold text-white px-2.5 py-1 rounded-full shadow-xs">' . esc_html($cat->name) . '</span>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Card Content Elements -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold card-header group-hover:text-blgreenue-600 transition-colors duration-200">
                            <?php the_title(); ?>
                        </h3>
                        
                        <div class="mt-3 text-sm text-gray-600 line-clamp-3">
                            <?php if (has_excerpt()) : ?>
                                <?php the_excerpt(); ?>
                            <?php else : ?>
                                <p><?php echo wp_trim_words(get_the_content(), 18, '...'); ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Action Indicator Link -->
                        <div class="mt-6 flex items-center text-sm font-semibold text-blue-500 group-hover:text-blue-800">
                            Learn more
                            <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>

                </a>

            <?php endwhile; else : ?>
                <div class="col-span-full text-center py-12 bg-white rounded-xl shadow-xs">
                    <p class="text-gray-500 text-lg">No treatments found. Try adding some items in the dashboard.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php get_footer(); ?>
    
    <?php wp_footer(); ?>
</body>
</html>