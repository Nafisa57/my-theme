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
define( 'DB_NAME', 'n_tizaraa' );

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
define( 'AUTH_KEY',         '%2txKlLV!Zx eZZxG@)OFTwHVHxfE${ x-/R{A %&8,@-X=;a^NFCKzPQf3HP>VC' );
define( 'SECURE_AUTH_KEY',  'sCzlP]$l%bvdum{l>7~a-s4EO){>3I9Rlws2`^0%0=T,^XX76 WvgPcEY##52UJ/' );
define( 'LOGGED_IN_KEY',    'zPhk9fVUVHaXX>>ckj$dgoUiT?swEXDwl;6z2F%w^e!gdE$!vuHP#Gauu$cwy~,*' );
define( 'NONCE_KEY',        '|=LgCnlzC@db{nt2ojv(*HKNPU22yi{;_3{ew7)/&C=zOq)Ep?Mt;8_D{f3XuqWB' );
define( 'AUTH_SALT',        ']H%hqA>-y]{%Yu#Fq)xiX,+&%=l/to] T$~7/:z(:_7I,#6w|+{*|{LF$acH,-G%' );
define( 'SECURE_AUTH_SALT', 'sKwcD5pdnqHV@jVNwL4PHfK%I1W{w~4<@`5T.Rq<0[$Bt4WR>Coyzfq>}zDLiK7L' );
define( 'LOGGED_IN_SALT',   '9VK?gIniL~9hU8/*D?7<Zw(ZWB&NhGHL01ry=`UAKO>c3PA{GPD3{NZ1M{WK-yw+' );
define( 'NONCE_SALT',       '><wV=*#:}d&X~JIV JT*eELa.4LAit/=f<=R,*ADtr;@uglpK1@M?=kvu/D[g5KN' );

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
