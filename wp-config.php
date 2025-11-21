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
define( 'DB_NAME', 'intoodeep_db' );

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
define( 'AUTH_KEY',         'kgg)+*EIaou$XnAO,tz+qMcdV~%Y)+q&1(bI7> za3-R8$dfgL`I3XvPHC@#RAnE' );
define( 'SECURE_AUTH_KEY',  '3FDpz+(.lgn]F;$hsh]%94h*MC,/UTf`&A0VFu5{?764gg:BZ;tK*Q7s mntex3W' );
define( 'LOGGED_IN_KEY',    '25SD!rE(:5X@ymB9XB@JvQ_x8/!V#BKo$bGp?f:NGSinu#?=8U$K7k=g|#yEU`M:' );
define( 'NONCE_KEY',        'RM?LL;iF^.uesNZsTs<B.l_h6-;)67-!/C<C%t@wyMWF^!G6qd[QbFHxBR8`4usX' );
define( 'AUTH_SALT',        '3x #]!wp&5#/{HGQ#t;H9z;uWADD]If7Gj2@FbFyhMZcnMAFP/e1X/H8*/M>cnL;' );
define( 'SECURE_AUTH_SALT', '{U|v$#F=!4Jx$S=i.)p148hG+bB_:V5EYJrIT,RlE|Arq7=a{Xe:QAP>3G)t4KVB' );
define( 'LOGGED_IN_SALT',   ';IsLMuNelk.*AqN0utbLF*EsMPGEn+FT[_Ixl!|;iG~^nP 5>jJbv6#5-cJ+Q6Z9' );
define( 'NONCE_SALT',       ']$@?Y;dS^U}(Mp7A+|>A<VdhRU0`v&H]}=j9r~;xld__&7:)TiB$wb`G.c0*D)u;' );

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
