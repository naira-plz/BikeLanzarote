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
define( 'DB_NAME', 'bikelanzarote' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'tiger' );

/** Database hostname */
define( 'DB_HOST', 'database' );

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
define( 'AUTH_KEY',         '@u1Z(sl~mvZT<GX F>gYdN}3{+H`Z6o;PBP0Ry+*.72AT_*S!~|@=V(o<%xV/_5,' );
define( 'SECURE_AUTH_KEY',  '~1uPJv&v&%i& GM>UI*Z1|G*&frJgu4=`(&Z1):ecXcG()m<YXOS*&nSk&%+cuj#' );
define( 'LOGGED_IN_KEY',    'HV4;zO/9u,y6H4ikbl0Rv?2slDVm*K :IGy!XbYJqK_9.rt* ]U,{h,5&]l@D~Iy' );
define( 'NONCE_KEY',        '=d(=3/o7I)@k^*|xp&X:%a(#=KB:8]/#M:/J0966k19BEkkN$u@$3ElGGq$2]xV:' );
define( 'AUTH_SALT',        '4+8^xK${H4y|2X#L8o6fuZp]r,*D}GU%ezFo4mM3A-l{3OyTtmZ(Kg7HC~8LUA8d' );
define( 'SECURE_AUTH_SALT', '{7U^N?Tenxigg_lc9xevp,Fsv>u0|3EuEy~)9?vRz-v*VH&M@97JkLHJHe`9Fy(~' );
define( 'LOGGED_IN_SALT',   'PG 7Vz3><V8V &?V>/:$gM|zZ_,`WE:s9!=oGC0RK+!MY+}9p?WJ/stK<jpU>D5H' );
define( 'NONCE_SALT',       '.mr;MKUvCQQTj$xAp#$vhNaA`xbYu~0eJ;?xr8QEb3CqMUwP~N%M- 8TN5D-(=o0' );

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
