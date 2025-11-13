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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wpuser01' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

/** Database hostname */
define( 'DB_HOST', '8.152.206.51' );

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
define( 'AUTH_KEY',         '/UL.;,VO-f/:q{O:%9Hd`TTh3SiS9os{2y ;L9K#9C7*_#2OjOzFr,F3^1V%&$>x' );
define( 'SECURE_AUTH_KEY',  '? wnp^Ep;b? -,z*0[d~TcwlgB/&fwg1vF.C3rjBF@<~Np-E-D/ZW[O8*1J}hN&9' );
define( 'LOGGED_IN_KEY',    ',<cXQk8hQQ=w8=~&1yObO5]|4TYm*WtW_<)oWv7&o~VkRVv:%9FaxzKn]cOX3Xhg' );
define( 'NONCE_KEY',        'xDEk #ZkLHfqtC>E`PI;yF[V@Vy|A}zTLYJxFHA:T0.IGPmX7kAtniSNL^z<b4_3' );
define( 'AUTH_SALT',        '~S7uF(oSAq{ppy-*9[UMAV@27lMF .,@*:fcov7T?.l37p#?hBh+TVbZW+AD1/6z' );
define( 'SECURE_AUTH_SALT', 'R*J2LTG)ovNf%QF>tfGk&WG1t^E)NC2@p;[R,X{l!0F{()+Y+b:fmSI]`~TjMr-:' );
define( 'LOGGED_IN_SALT',   'Iy=1r[(Q=I~[/EcHcye[aTuiGO_N(N!B=rU50}X2[2]D:OP7G)v4UUp64-EWDX3>' );
define( 'NONCE_SALT',       'Nt$JKDlq)/?;U@q%2^5h/j_6N<0>pZ-Lm]P;*?u&=OzTVIM~TPxrz%^HvsVDsa-S' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
