<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'testsite_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'bq(z8,#Xm2W(o2FiAobJNC_z6|-Sg:cd*lYNpaT`<pYxHU-:-!5M NBAqcCTeLeG' );
define( 'SECURE_AUTH_KEY',  '1|LRKq*>)FvhIoV<HpcT)8EAv*q!H1jwWdWHla0n[THA*U@gDRep4+,.|RZl^xR[' );
define( 'LOGGED_IN_KEY',    '.?}y@0X:B=wcIS>Aq7ugpXa1Xhs,wKtnq!$,ZCk}!j!njp SoYT+,uqWt-3`+S#;' );
define( 'NONCE_KEY',        'E,/Vn.cm=7D.`1fg&>^GF+%`%#9-&7t~5hsk%M;M`j&X9!V4iTaSm0eg3MZP5*SI' );
define( 'AUTH_SALT',        '(Tvr[`*u(v{-iLr/[,4-AP@n-SMA;&MbL/+@D=h5[}|i26#UB(aMDX)/4fiK6I16' );
define( 'SECURE_AUTH_SALT', 'DbTzp;fE~@&&z.-Uk%YXU4-c%@ld4;d$Aej+TWoQAym;+XwGj[26bU96v VsP n>' );
define( 'LOGGED_IN_SALT',   'sEo~)8qP?>)-@8_?wrOv8cq3.9qL+Ea%s:bBnoudS| sy@=a[CpQfXr5cEq>xe<o' );
define( 'NONCE_SALT',       'H/H<PJ6uitryL%*>x5O;@|50a=S@ko1ljRW.Xq1@*<n2Piq.Xp#_-LsvX{m1cjQ~' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
