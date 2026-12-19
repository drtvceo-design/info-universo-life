<?php
/**
 * Plugin Name: Universo Life · Nodo Padre de Red (Consorcio Eleusis & Panacea)
 * Description: Expone el grafo oficial del Consorcio en /wp-json/universolife/v1/network (solo lectura, 0 secretos) e inyecta metadatos JSON-LD para buscadores y motores de IA.
 * Version: 1.5.0
 * Author: Inversiones y Servicios Eleusis Ícono S.A.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga el grafo maestro JSON del Nodo Padre de Red.
 */
function universolife_get_network_graph() {
	$json_path = WP_CONTENT_DIR . '/mu-plugins/consorcio_network_graph.json';
	if ( ! file_exists( $json_path ) ) {
		return array(
			'schema_version' => '1.5.0',
			'network_role'   => 'NODO_PADRE_DE_RED_CONSORCIO',
			'status'         => 'json_manifest_missing',
		);
	}
	$raw  = file_get_contents( $json_path );
	$data = json_decode( $raw, true );
	return is_array( $data ) ? $data : array();
}

/**
 * Endpoint público REST API para agentes IA y nodos hijos del Consorcio:
 * GET /wp-json/universolife/v1/network
 */
add_action( 'rest_api_init', function() {
	register_rest_route( 'universolife/v1', '/network', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function() {
			$graph = universolife_get_network_graph();
			$resp  = rest_ensure_response( $graph );
			$resp->header( 'Access-Control-Allow-Origin', '*' );
			$resp->header( 'Cache-Control', 'public, max-age=300' );
			return $resp;
		},
	) );
} );

/**
 * Inyecta Schema.org Organization + WebSite JSON-LD en la portada del Nodo Padre.
 */
add_action( 'wp_head', function() {
	if ( ! is_front_page() ) {
		return;
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => 'Consorcio Eleusis Ícono & Panacea Ícono · Universo Life Hub Central',
		'legalName'   => 'Inversiones y Servicios Eleusis Ícono S.A.',
		'url'         => home_url( '/' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Sucre',
			'addressRegion'   => 'Chuquisaca',
			'addressCountry'  => 'BO',
		),
		'sameAs'      => array(
			'https://eleusis-icono.com/',
			'https://universolife.com/',
			'https://panacea-icono.org/',
			'https://drtapiavargas.com/',
			'https://karapanza.in/',
			'https://boliviachic.com/',
			'https://kuchiuyas.com/',
			'https://github.com/drtvceo-design',
		),
	);
	echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 5 );
