<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'W|{CIsm:**>{[+}/p&H/1*[kFsdqbEi@THX{V:22mm])GiL,UOg>hW%oKmv^A=WI' );
define( 'SECURE_AUTH_KEY',   'PP1HD8ix_Um2Zszx]PZLD8&7R$-RcF@`CV5R aRn0x?TEoPx}I._AU6$MDl0PnD[' );
define( 'LOGGED_IN_KEY',     '}FTwn)3LrA/$&lig41sUX<Kbgy]i}gD^s!$?!T{+mb,mwp`r=Yj}_ahAePj9cZf[' );
define( 'NONCE_KEY',         'dN{=2/-@F(F@o $L1@:(6_|k#uy^Z2mEGo%.88GZug6[^rQe}Or k)}:KP&gvug@' );
define( 'AUTH_SALT',         'c`=<A$G;}F&CZr2yC/A2avwM$N)7+rKnG7IYy8ZTn7,HEjFK`i<&b9E^l#UB2EoE' );
define( 'SECURE_AUTH_SALT',  'wqt[{JIH&qkK R&f r)uhvrZrfo0mApHjw&E#pEb:q*k&TW-ir?!nHYTITb2JJlr' );
define( 'LOGGED_IN_SALT',    '#RnhT a&(918:aa]=F3$)3Awt%.vv Z5X0G:~z9/z6W78>GwD HE-ZxMn|/l~x G' );
define( 'NONCE_SALT',        '9;(-3j0SlHx6e2.s/Uz~i@=<{{IuiG6t&Fzl%Z}hif{,)}mg-3{>Yx1%9eFY`d~K' );
define( 'WP_CACHE_KEY_SALT', ';*Ad~76[La.8fGZBL%3hfVmyt,R!LeIofzaEOpLpqE9AphU]n (9Zhe/|}}GG^$z' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
