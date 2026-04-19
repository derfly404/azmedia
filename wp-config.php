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
define( 'DB_NAME', 'azmedia' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '123456' );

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
define( 'AUTH_KEY',         'CQRoH4TUWe3V|j@@TU[<G9q(`HAeZjF-;t42 3r`%/*h)Y0`ChMIQ?#bA1-6szb-' );
define( 'SECURE_AUTH_KEY',  'qh=#S>-2f7t2AZJi|%Q@lg4t72M[>nP/Djh:cSYZiHUs{r]J$A3*X1-VWRBm@2.P' );
define( 'LOGGED_IN_KEY',    '{j$_.Se},mib2?y4PL1k.mB&*QAMX+?F8l]a|I! a)D_:YyCYwz-?N-1I^oxM7jP' );
define( 'NONCE_KEY',        '(e=N(JV< 6}7e.$U#AAd)qKiieT GKn)Ub{r)8O@*=OFlFX|?e`_hgUzW!WH7Uci' );
define( 'AUTH_SALT',        'xUxDYs~ia<Ql7Yl!L{SzLo8t#do7oIw#%(W{g;npMMAj&+G)41Ba_>SwWk>M.tn7' );
define( 'SECURE_AUTH_SALT', '(dj|hB5%>iwlu{+)! %`ucD}qF}.R;Wn1{Jnu^l->D*s,-:+4[]qr&0iB2G6Nx`D' );
define( 'LOGGED_IN_SALT',   'L*R,s09{~ALB2Il/`|vao|;gB^3.$^bUm&t3_[k)BjMm~&!ZVh7B:c)Oroq>>v:e' );
define( 'NONCE_SALT',       'cHP2]_}Kb4D(4_|?Y1u:O3hce/n4N~v{A$KylwZ%$xK!Nsa>fAcnSmjS:x?x=t2!' );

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
