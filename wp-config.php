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
define( 'DB_NAME', 'project1_db' );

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
define( 'AUTH_KEY',         '-|X(05yTj,%]au>*aw2Gz.~?%I.o3sU_P/Vh0d~Q2jf``iu;Qn)U+Qdm}f8x1c4<' );
define( 'SECURE_AUTH_KEY',  '@7jD) uM_tn6&!od9=!{%n?5hAYe3sb{dlR77hk|)zJog0A7;isSwcJYL/+BzGMp' );
define( 'LOGGED_IN_KEY',    'YD6#|k&rOZHQ[}H+gE9$}O3iOkN[z:w=n%_bGd^42W,j)tK`$&9IYrFCT1wGV {V' );
define( 'NONCE_KEY',        'N}_s%;w]8w:$ha`UcbRL^b9Yb~09]9l2VqqTlal[zD$N0*+2):Su[~)rqWPFS/j ' );
define( 'AUTH_SALT',        '.H*F4#/)h,)GD*/NHf[_@D&ssUqmP4*VGFmkW~V?dN.>/{1 u&)Ca5K0&m;[OB(?' );
define( 'SECURE_AUTH_SALT', 'N=x!#7W7.2m(&Uk d;RgXN=QuWY=m%5Y-DD`Z#.i=i6T!eGn}sC!t!fhT%mW2Yw)' );
define( 'LOGGED_IN_SALT',   ']^xQDnq1}ES}fWBD6mvj4g56bZg{<.8l+5L#~xrmEZ3:lM`Cc=72sgcU;(G3U4*y' );
define( 'NONCE_SALT',       '?<XcjFEq~xSdzt}1+qHcgZl_Mp[hMEgT]gc?H,aeC`IM,7}n%OCIh4$6/jvc#)d}' );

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
