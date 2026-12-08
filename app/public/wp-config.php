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
define( 'DB_HOST', 'localhost:/Users/kento/Library/Application Support/Local/run/iEb7p9nli/mysql/mysqld.sock' );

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
define( 'AUTH_KEY',          'PMxrANPAFd8dO7Ia2=O-P{kXrMG{C&W6%Qs$sTy#33T6d+gx8hxWdEdSDA^gi1K(' );
define( 'SECURE_AUTH_KEY',   '^EMd)i{|?@rkC;UQQ--R[7a0VcmgkcVaF:j!%k{%2=_rWlRG)N@4G:+WZzM,|7 E' );
define( 'LOGGED_IN_KEY',     '{SG<Q=dYuGMTmx +)|#>b2g-6- ]WnmfKR]S,`:bscCH8&dLQ!_`dg5$YSt21x=H' );
define( 'NONCE_KEY',         'ih!o+Lx=OA(s-LVwljmp2oW=t{VdPmQl9JFBGqxBao^nr(C~.8}Po*#i3h0!P5JR' );
define( 'AUTH_SALT',         'xYgWFQRVQ>{4rMkI51soVxY;M-T06lRVBe/ZyXfZb3Knm)w$Gln?!16,Ue.>s?gG' );
define( 'SECURE_AUTH_SALT',  '0#P{5`dRXw->*p-m.MxuS{Xgo)?Yg0jxZ>pcym#BLi3bUUC^2d(R^=bt90@1=8=%' );
define( 'LOGGED_IN_SALT',    'Tx1TNN[TVcn*m}`l16/6]qD}p_Sy*E?R?.vDM&8R0A!56bV!3m+][f1L3MA${J=V' );
define( 'NONCE_SALT',        'A1G>t}u]/th;8bXl^{U$,ivYxRduY2{eL`xxc@JT{i^1mrOEWlpN<IL:5_NvV|:%' );
define( 'WP_CACHE_KEY_SALT', '&k&,(158v)_5yu+Jj1q w>=hxKsLuh6L)YITy3{=0aaoq~YI?L`78n_tB!12Rtqs' );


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
