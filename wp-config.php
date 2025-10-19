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
define( 'DB_NAME', 'awesome_motive_jinkang' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',          'AOc.)Axk+jYP4l9$tMEZom=tbwAKia<X)jM`fg#H$Pb4/O0S eb##%H%Idu:^6Ic' );
define( 'SECURE_AUTH_KEY',   'Wv8VWhR.#ik]+}F>{z,Fe!qM5&`;l<Z$)**whWomA/6zu4MUzz;^ZgA.Y,NT|izV' );
define( 'LOGGED_IN_KEY',     'Xbt3^1uJGEa3=gQ{m>TKLhHo7&V-ZtYhNx%@D+3[a~AJUWJ<;$!J`E8W+BfBP(IX' );
define( 'NONCE_KEY',         'Nq~3c0g>xDMpMG)WqscJs3;pJHDa~o:Rilq]qgQ*9y=(Tr|kJ-eP%o[-1aI/bJ$^' );
define( 'AUTH_SALT',         ':{kKV.Msa7-^OzNnl;=AQ*Ep~5{PJ7RO2#oF(GzEyq$e0ZHdy}eJqST:c!czisx[' );
define( 'SECURE_AUTH_SALT',  'oWhd&($F%R?jYS0}Uj,H@VI:#`>EFXb8uVBb${B$VSLLy:mX4g4@q,=/ehtqi;tn' );
define( 'LOGGED_IN_SALT',    ';nPrJDLbw} IJHuT?:9+HHxai4W+%t I[Z:Jka&?QC*?<HQ3ik6Z<0e=wy3:m4W1' );
define( 'NONCE_SALT',        '5Nsz@lvn|$!*!>%-_:O<Eoi 2`|PGYZ1)@cDfUd_nF_1Rs~YawDo$akvG9qld(~0' );
define( 'WP_CACHE_KEY_SALT', 's6658e-N ah.IP>7Q~&wTF,)-!-Tf>FSAf%@7<p, [~(?{ &To~=! 7gFb_ hT^A' );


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
	define( 'WP_DEBUG', true );
}
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
