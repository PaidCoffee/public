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
define( 'AUTH_KEY',          '?oK2V8W_c1CDLg&0#nAf+AK>Cg$#e<*UO2|j,,kpASQ%oX#!(WW3^im3!CJb`R|a' );
define( 'SECURE_AUTH_KEY',   'P0%l0V07hdkH%584Ya>d0i&@.CTaatpr^otz@,mN7M_@cT~nCln1P2&bf7V05:w@' );
define( 'LOGGED_IN_KEY',     '60y^!VmHcI3el1C2l9)/rBv4*/xTRe<Q/65G<dqurt{lD{C+6,[AMVpaU@(A?,*Y' );
define( 'NONCE_KEY',         ',30!EE.MsA{zP[1wfkzh+pP,u!k3rxnE:h{V.U*PdeOKYqU,wRdMk;F}{_ra,q#a' );
define( 'AUTH_SALT',         'W5u?)BMj61daWsVEekSXdY$9oM!8QF#igc.3XQ=I&6qMUpXR4jxE+sI3OV|i_q<g' );
define( 'SECURE_AUTH_SALT',  'Z;aXu|N7%:lS%<fX}n<fqN=G,B.neoJ)DAT>4Ayt*LbZM1G[4qmv Yna{$5a(.2(' );
define( 'LOGGED_IN_SALT',    '1?m70Y:#DiBtKolC:|;?.C29,&wlCy,:PvRCnHJ<?LB*y1v?i`#A{o0$0SAL$TE]' );
define( 'NONCE_SALT',        'Z.#~:.Y:FAEVSn=; s8za.sGgAu`lW!U9]CffOJd54{;Nomc`?Kd/F]5lZe|q!gN' );
define( 'WP_CACHE_KEY_SALT', 'Zz~Zv ,YF2L*ALmGqW`^kJ}ih-S-R-#DdZ(78`sGvpm.S[LDo,POh3aN8][0^o3%' );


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
