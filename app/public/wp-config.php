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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '.$K+of727;}SO--#-^idZN7|%%#^x,CwVFv6R5kZ28[X:zEa?Jh7zv1~o;bm/Tv^' );
define( 'SECURE_AUTH_KEY',  'q.qZmZgdYW_xS&ocvaZ;}&WC2l|nnZ%{y!N 5?3<dT xYeNZ.|dqBZ2k^k]<Ir,2' );
define( 'LOGGED_IN_KEY',    'GGIxo$2QW7<@{X{MneM3~7mX9glNeMME#qx<*Z+kwRnO,O1c.F*`qXsT<_R#|A*$' );
define( 'NONCE_KEY',        'xvBV7`KQ>93?6@j9aw0?60Cm0HD9%${0Rk@-@~6Fdd]&qJ-slM!E&=0<NzuKLuf`' );
define( 'AUTH_SALT',        'uQcv{#%c$]^K5Kc`+yFT{0VP7 tVd4QMXb5aayb}7Be4K7-DXdYi[+^1t,t|LSOt' );
define( 'SECURE_AUTH_SALT', 'b/U9e&5Er#KO2#~FhIVwHkRqI,!U0@%lF#S-!`.5%67kY[-;)L@NC 1?D(ygIz@<' );
define( 'LOGGED_IN_SALT',   '1RMA3&*S53FiU;k[3YfGiW:JUtzc4%|Tw=;q@kab{zNm5s-gy1$m?),2syIkaAD-' );
define( 'NONCE_SALT',       'cf9#~wLt>[B4}`>#z~oZ?!5o#/?hv#VH-4[fHhRbjMe6d=BYWGZW]hP=BdMnPmwC' );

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



define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
