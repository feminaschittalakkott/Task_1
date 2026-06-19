<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Simple Site Footer -->
<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-8">

            <!-- Logo + Tagline -->
            <div>
                <?php if (has_custom_logo()) : ?>
                    <div class="mb-3 [&_img]:h-8 [&_img]:w-auto [&_img]:brightness-0 [&_img]:invert">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <p class="text-xl font-extrabold text-white">TestSite<?php //bloginfo('name'); ?></p>
                <?php endif; ?>
                <p class="text-sm text-gray-400 mt-1 max-w-xs">
                    <?php bloginfo('description'); ?>
                </p>
            </div>

            <!-- Contact Info -->
            <div class="text-sm space-y-2">
                <p class="flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    123 xxx xxxxxxx, xxx 100, City, Country
                </p>
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:info@example.com" class="hover:text-white transition-colors">info@example.com</a>
                </p>
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <a href="tel:+10000000000" class="hover:text-white transition-colors">+1 (000) 000-0000</a>
                </p>
            </div>

        </div>

        <div class="mt-10 pt-6 border-t border-gray-800 text-xs text-gray-500 text-center">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
        </div>
    </div>
</footer>
</body>
</html>