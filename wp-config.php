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
define( 'DB_NAME', 'db-medical' );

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
define( 'AUTH_KEY',         'K!QY){kGGZfUcM?Xq@MSF6@?O~-1glKa)%X2>9W d;nrvunHw8s@muEwsG.tOH/e' );
define( 'SECURE_AUTH_KEY',  '~c}<$%dG|3@} XQ}SlSFLw%{#dk>j:G~nxSDITx>sW/&;$d(ySwwZ|aVucqB@42+' );
define( 'LOGGED_IN_KEY',    'pdU<<a32=8{S3,47m*>FC=h]eCVipNnXUKL7#CV%r};CxS?)eF0q`REuDqBA%CRt' );
define( 'NONCE_KEY',        'y=`wv7U/?RT!3Pz6~.V?#W0;P~{+mb)ZaG29{ :8xPw;e:Y?wm}A$:e5](11S_Vj' );
define( 'AUTH_SALT',        '$]fS#6[JD1$rVS0ZB%~IeK=mni$XuVK)UT`joyo9^h5TD@oXZxkX}e&}b{![?5b~' );
define( 'SECURE_AUTH_SALT', 'X5X&a1276n$jgi!9W8H,jF6&<H;:vTX:md6iH&k}hXPy:V^Wf>7cC@Nx_$nk{W!T' );
define( 'LOGGED_IN_SALT',   'W6)3`]TlET7m{WfGi..u)oy]Fu*Xzn)E[hWut@<U{RZd@A+<5=FXHn_SZ/;dhp%Z' );
define( 'NONCE_SALT',       'ZWr$y~X*v=J1rTRNNV$KdwhD&<jbZ-B[HX]kQKMuH4]wk2D]WH||NmNSj.[4PK0`' );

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
