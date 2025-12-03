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
define( 'DB_NAME', 'vrhunec_wp_test' );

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
define( 'AUTH_KEY',         'mKo;?d:X.zao%*FritJY!FeK#[gqI)3?zJf{#;jh<I@ f3AV*YZOCRG}*C7ORaA|' );
define( 'SECURE_AUTH_KEY',  '.X>O8LBk/rQMIiGw@g)iNfXzZ##HU*1))*]I-6uX>v-jdx(FOtY@+{.}KjK^O*8]' );
define( 'LOGGED_IN_KEY',    '^<eN]+K0=P3OO!]&&4Nkk{nhS!_Q;]C5TTvH|,zKHGxxhUIe0Am#$Yq}Wf+SNA|U' );
define( 'NONCE_KEY',        'XXk4[SJbv|gJ<F/UF812-;hn_>W^C0jD{/<D!fI{jCkoTAYzTGO8,ezMW(4W-oG<' );
define( 'AUTH_SALT',        'j}y}dJ$Ytrn;]cR:#uKoP/<0t2Mr4.vZB>+OJz#v{5|IVvv<|=8^gT![>wbApf`t' );
define( 'SECURE_AUTH_SALT', ':_ldO-0F|iL6@3Fhu)DsOY}c8+!h?+%14qKr4?oxD={iX$xm?ssT>M$X2*W8HIoa' );
define( 'LOGGED_IN_SALT',   'OC|IH[X BKX1ZSGO1LZ;@MS*?BN(i`QlUH?A?Tf4p`82BzjJOeDzZog.Dtv8qvs6' );
define( 'NONCE_SALT',       'BKAW<R!]x2]zquuS,)#S|Z=YMrEjDb;+#WU)W*Go.jkKF+eQDkwJOfdO)^>P67Yr' );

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
$table_prefix = 'vr_';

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
