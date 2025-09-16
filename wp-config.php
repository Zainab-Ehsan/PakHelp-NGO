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
define( 'AUTH_KEY',          'M3JlikoR$E)R/n-%/o]X8|vIH?x;H&{TSHOr2K!vcE7kP}AE*PT,q!`H6IZJVOYw' );
define( 'SECURE_AUTH_KEY',   'OO/IHYVwtDp)AvbN;^`)2jxFJs$s5]&uz|G@3e:)k<Y(@B]ws60,*Oy-cTs_,&tZ' );
define( 'LOGGED_IN_KEY',     'c/d:OvC}pO(afk|6-,%r^|+lQ-}[{d0stRHxa%swgGK6yzI/hY/&D)1}t<Z}%<h)' );
define( 'NONCE_KEY',         '>Wn^<9&sH%2}<yiB_x]6}?JZ;Z^fca]l{]Gm9`6U(4<Ttfo-5g8@.p3V4vRo.P:n' );
define( 'AUTH_SALT',         'PZ}X~.Z`*3{_sP=3zjM$u5={/O~{:Aaqb|sNtQ,}cpW(P&&dL=o>)$l_k5sB4xt4' );
define( 'SECURE_AUTH_SALT',  'jh,k!e<N-P*RW}=qA)S<4{9[zLdp>Cv;3W2tPCPpJ)W3j?3X>V`hoE`IWu/zB/^p' );
define( 'LOGGED_IN_SALT',    'sO7kB]hCU@_$a!um5{KEk5R)qCn2NUo*DSKmG)}O^=feii4$vo_]RU;n_x=-_wVy' );
define( 'NONCE_SALT',        'Sa`RFrF^=YH8?,WE(yFRu n2Hn&cr-t]0`2e=I.C<nYAKHj.HE:??VdYwT%F^fj8' );
define( 'WP_CACHE_KEY_SALT', 'QJPp`$nY8Q@Lrl3gC;y?RT%bhDHY&M2Dq7;IxvgNRf|KpO,{Xh&.Xg^3,LlASDpM' );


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
