<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u451240370_DBOy7' );

/** Database username */
define( 'DB_USER', 'u451240370_yLIkv' );

/** Database password */
define( 'DB_PASSWORD', '9rC3rRg73E' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'zh|76b9w}NhB#{9lQU!#O3ed-%kidCDM9MM9#GPt7xIjd} =oZ;lV>r.t[8gV5R[' );
define( 'SECURE_AUTH_KEY',   'g0C(/<(YU;,p[L 8scs|NR#TunEGL:UgCuu[Wy@xW1p%:P|@Z5+xF)OjT$Dia_Tl' );
define( 'LOGGED_IN_KEY',     'Pyo&@4(x-9UqKXC <==l;JSIuMSd->=HACB{*/]OwD[0=NQu$c!/{}o({,{i:WnH' );
define( 'NONCE_KEY',         ',;(T}kiD_,/7T;r+c/vc49_K{:&.J%/TUi*qODYqRY>8)a4*.}*H?F(C[]cY Ay5' );
define( 'AUTH_SALT',         '<qD+aK=zeqTS+c7K)rSrFvT}HDJ?g=<!Es_L0[F1C>m:GywX?3I)NV+k w.y}Fb{' );
define( 'SECURE_AUTH_SALT',  'rBOEmQPgy(={RU(Ni8zJ3+%e_*>}s4l>-xf.w-mplY0)YvyH^dz4&m3ofYI9G?rw' );
define( 'LOGGED_IN_SALT',    ',V/kf|*qhN^=4Bbdm;nYKpEMGMRzPxN{`2fLkHtC[rN_e/f`/,Lf `&?j48Dq&vi' );
define( 'NONCE_SALT',        'r&l@DWYql.)H3A_pmkp[!D=oi>`KoFBfEyDMz=??*no%Le0=GI2u~9MPS&?5laRz' );
define( 'WP_CACHE_KEY_SALT', '+=>L4B#l_,,RJU+KCEM)v`oH.G*aEd$D%{uwmdzld6Rd >!fudBT1MbQIox!xbmm' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'd804d983a66067989b49c693e296f69a' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
