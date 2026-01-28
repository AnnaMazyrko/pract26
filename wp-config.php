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
define( 'DB_NAME', 'practice26' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'MariaDB-11.8' );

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
define( 'AUTH_KEY',         'zPHD{D-b`z)}wi64)mM{2Upd]fS{MvHBbkt1usMXiORo0)f8?~c5%F31icr!yG^l' );
define( 'SECURE_AUTH_KEY',  'y>nXzjGzhNJXi#]G*=~q-B^i3%srmboMJi $P-X-L`-7q,_vh^<*aqpezNeVFdin' );
define( 'LOGGED_IN_KEY',    '[F5 %x$`#EO]~f=SX7/2dnZj*xBVu [4rjqO7)r;;!c:iB-X-Xc5SJ*q[mqhlk0)' );
define( 'NONCE_KEY',        'L[LzBXl: _*[4cd`S0CxwADrL<iiULiW7_UqR+VG:iFB*K;M,_|PcXctK`BEqD75' );
define( 'AUTH_SALT',        'T$S6QydzCE{}>;3A@l|{[rKzJtg|m1=n6TW%h;#R:sI->-Z1uzr$w%O[j,EOtf=9' );
define( 'SECURE_AUTH_SALT', ')EBb?^YOo;&CJ_I)p!IO2hpPFF-.c56u8D|k1RJj5;b p!0~F;g&glv$%LFvt;P4' );
define( 'LOGGED_IN_SALT',   '9h ((OvAEQ_K@mw{Q8gl}{!iS.TQ7noHhl,1%C!4WW]~;7@mGdfXWpLI[0}}ZhIe' );
define( 'NONCE_SALT',       'U|D*IHY0N 6]1_tOlOK+:h^J7DbB{bdEjnJ|[uZhc$#{67RD:4h3o$;MhM~PG!0u' );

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
