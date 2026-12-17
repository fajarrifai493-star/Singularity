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
define( 'DB_NAME', 'projekwebsite' );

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
define( 'AUTH_KEY',         'Pwt[4{=1h/>FYwj|.~V5pp!wE+{4RNjntV%BM]YV(bYrwkuX@|`xp:wVhh30!?FD' );
define( 'SECURE_AUTH_KEY',  'lG8Yb--z(#Br|hnG2E>Jzn0o!6lLsMU|5mW;>}R=v>Ti7D>}*|`|#;G,,@6U7b4U' );
define( 'LOGGED_IN_KEY',    'S%si]E[l(Ce`YrE8{%9+Zx-z2Yx?jlLqkUQY[lg[()Pk!m%uqNGfz6J;AFpbk3vK' );
define( 'NONCE_KEY',        '$6OLrV]c0VB7ykRipz&f/8CD$w~f{G5B m71Nf7>z7NA}l?B#^z;/M7?n_5z-%Q*' );
define( 'AUTH_SALT',        '8jogO{mf6JjTmC=p&yCp?+?Z*nIp%k+sp;|P97uN/gG#1(i~L;]:#Ef,%P.YFnA,' );
define( 'SECURE_AUTH_SALT', 'J}It.G#I7BEaS4t#d]3{{KyvC_&@*ZuNoGtVFav^?rfD<beiiBRpH]JvinvQF<d_' );
define( 'LOGGED_IN_SALT',   'fuGO:8hC:jSuO] zPO/`+iS?]TdT@!30z=z#(3}F#dj&2=Hc)mP&.wA+RT~GO0!d' );
define( 'NONCE_SALT',       'wIvLxCzeG;%|$rt]6mb<Heda7{|%3+`}cs5A~>MK_5kWiNS`5`lqT`{uCl[C^f,t' );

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
