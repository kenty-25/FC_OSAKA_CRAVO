<?php
/**
 * Instagram feed integration.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_instagram_api_request( $path, $token, $query = array() ) {
	$query['access_token'] = $token;
	$url = add_query_arg(
		$query,
		'https://graph.instagram.com/v27.0/' . ltrim( $path, '/' )
	);
	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept' => 'application/json',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		error_log( '[FC CRAVO Instagram] API request failed: ' . $response->get_error_code() );
		return new WP_Error( 'instagram_request_failed', 'Instagramから投稿を取得できませんでした。アクセストークンとAPI権限を確認してください。' );
	}

	$status = wp_remote_retrieve_response_code( $response );
	$data   = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $status || ! is_array( $data ) || isset( $data['error'] ) ) {
		error_log( '[FC CRAVO Instagram] API returned an invalid response (HTTP ' . $status . ').' );
		return new WP_Error( 'instagram_invalid_response', 'Instagramから投稿を取得できませんでした。アクセストークンとAPI権限を確認してください。' );
	}

	return $data;
}

function fc_cravo_get_instagram_media( $token_option, $expected_username, $account_name ) {
	$token = trim( (string) get_option( $token_option, '' ) );
	if ( '' === $token ) {
		return new WP_Error( 'instagram_token_missing', $account_name . 'の自動表示には、管理画面「外観 > CRAVO設定」で長期アクセストークンを設定してください。' );
	}

	$cache_key = 'fc_cravo_instagram_' . substr( hash( 'sha256', $token_option . ':' . $token ), 0, 32 );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return $cached;
	}

	$profile = fc_cravo_instagram_api_request(
		'me',
		$token,
		array( 'fields' => 'user_id,username' )
	);
	if ( is_wp_error( $profile ) ) {
		set_transient( $cache_key, $profile, 10 * MINUTE_IN_SECONDS );
		return $profile;
	}

	if ( isset( $profile['data'][0] ) && is_array( $profile['data'][0] ) ) {
		$profile = $profile['data'][0];
	}

	$user_id  = isset( $profile['user_id'] ) ? (string) $profile['user_id'] : '';
	$username = isset( $profile['username'] ) ? strtolower( (string) $profile['username'] ) : '';
	if ( ! ctype_digit( $user_id ) || strtolower( $expected_username ) !== $username ) {
		error_log( '[FC CRAVO Instagram] The configured token does not match the expected account.' );
		$error = new WP_Error( 'instagram_account_mismatch', '設定されたアクセストークンがInstagramアカウント「' . $expected_username . '」と一致しません。' );
		set_transient( $cache_key, $error, 10 * MINUTE_IN_SECONDS );
		return $error;
	}

	$media = fc_cravo_instagram_api_request(
		$user_id . '/media',
		$token,
		array(
			'fields' => 'id,caption,media_type,media_url,permalink,timestamp,thumbnail_url,children{media_type,media_url,thumbnail_url}',
			'limit'  => 12,
		)
	);
	if ( is_wp_error( $media ) ) {
		set_transient( $cache_key, $media, 10 * MINUTE_IN_SECONDS );
		return $media;
	}

	$posts = array();
	foreach ( isset( $media['data'] ) && is_array( $media['data'] ) ? $media['data'] : array() as $item ) {
		if ( ! is_array( $item ) || empty( $item['permalink'] ) || empty( $item['media_type'] ) ) {
			continue;
		}

		$permalink = esc_url_raw( $item['permalink'], array( 'https' ) );
		$host      = wp_parse_url( $permalink, PHP_URL_HOST );
		if ( ! $permalink || 'https' !== wp_parse_url( $permalink, PHP_URL_SCHEME ) || ! in_array( $host, array( 'instagram.com', 'www.instagram.com' ), true ) ) {
			continue;
		}

		$media_type = (string) $item['media_type'];
		$image_url  = '';
		if ( 'CAROUSEL_ALBUM' === $media_type && ! empty( $item['children']['data'] ) && is_array( $item['children']['data'] ) ) {
			foreach ( $item['children']['data'] as $child ) {
				if ( ! is_array( $child ) ) {
					continue;
				}
				$image_url = 'VIDEO' === ( $child['media_type'] ?? '' )
					? ( $child['thumbnail_url'] ?? '' )
					: ( $child['media_url'] ?? '' );
				if ( '' === $image_url ) {
					$image_url = $child['thumbnail_url'] ?? '';
				}
				if ( '' !== $image_url ) {
					break;
				}
			}
		} elseif ( 'VIDEO' === $media_type ) {
			$image_url = $item['thumbnail_url'] ?? '';
		} else {
			$image_url = $item['media_url'] ?? '';
		}

		$image_url = esc_url_raw( $image_url, array( 'https' ) );
		if ( ! $image_url || 'https' !== wp_parse_url( $image_url, PHP_URL_SCHEME ) ) {
			continue;
		}

		$caption = isset( $item['caption'] ) && is_string( $item['caption'] ) ? trim( wp_strip_all_tags( $item['caption'] ) ) : '';
		$posts[] = array(
			'image_url' => $image_url,
			'permalink' => $permalink,
			'timestamp' => isset( $item['timestamp'] ) ? (string) $item['timestamp'] : '',
			'alt'       => '' !== $caption ? wp_html_excerpt( $caption, 120, '…' ) : $account_name . 'のInstagram投稿',
		);
	}

	usort(
		$posts,
		static function ( $left, $right ) {
			return ( strtotime( $right['timestamp'] ) ?: 0 ) <=> ( strtotime( $left['timestamp'] ) ?: 0 );
		}
	);

	$posts = array_slice( $posts, 0, 12 );
	set_transient( $cache_key, $posts, 6 * HOUR_IN_SECONDS );
	return $posts;
}

function fc_cravo_refresh_instagram_access_token_for_option( $token_option, $refreshed_option ) {
	$token = trim( (string) get_option( $token_option, '' ) );
	if ( '' === $token ) {
		return;
	}

	$last_refresh = (int) get_option( $refreshed_option, 0 );
	if ( $last_refresh && time() - $last_refresh < 30 * DAY_IN_SECONDS ) {
		return;
	}

	$url      = add_query_arg(
		array(
			'grant_type'   => 'ig_refresh_token',
			'access_token' => $token,
		),
		'https://graph.instagram.com/refresh_access_token'
	);
	$response = wp_safe_remote_get( $url, array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) ) {
		error_log( '[FC CRAVO Instagram] Token refresh failed: ' . $response->get_error_code() );
		return;
	}

	$data      = json_decode( wp_remote_retrieve_body( $response ), true );
	$new_token = is_array( $data ) && isset( $data['access_token'] ) && is_string( $data['access_token'] ) ? trim( $data['access_token'] ) : '';
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || '' === $new_token ) {
		error_log( '[FC CRAVO Instagram] Token refresh returned an invalid response.' );
		return;
	}

	update_option( $token_option, $new_token, false );
	update_option( $refreshed_option, time(), false );
}

function fc_cravo_schedule_instagram_token_refresh() {
	$tokens = array(
		'fc_cravo_instagram_access_token',
		'fc_cravo_instagram_school_access_token',
	);
	$has_token = false;
	foreach ( $tokens as $token_option ) {
		if ( '' !== trim( (string) get_option( $token_option, '' ) ) ) {
			$has_token = true;
			break;
		}
	}
	if ( ! $has_token ) {
		return;
	}

	if ( ! wp_next_scheduled( 'fc_cravo_instagram_token_refresh' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'fc_cravo_instagram_token_refresh' );
	}
}
add_action( 'init', 'fc_cravo_schedule_instagram_token_refresh' );
add_action(
	'fc_cravo_instagram_token_refresh',
	static function () {
		fc_cravo_refresh_instagram_access_token_for_option( 'fc_cravo_instagram_access_token', 'fc_cravo_instagram_token_refreshed_at' );
		fc_cravo_refresh_instagram_access_token_for_option( 'fc_cravo_instagram_school_access_token', 'fc_cravo_instagram_school_token_refreshed_at' );
	}
);
