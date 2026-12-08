<?php
/** Minimal API stand-ins: test our business logic, not the WordPress runtime itself. */
error_reporting( E_ALL );
define( 'ABSPATH', '/tmp/wp/' );
class WP_Post { public $ID; public $post_title; public $post_content; public $post_status; public $post_type; public function __construct( $id, $type, $title, $status = 'publish', $content = '' ) { $this->ID = $id; $this->post_type = $type; $this->post_title = $title; $this->post_status = $status; $this->post_content = $content; } }
$posts = array(); $meta = array(); $styles = array(); $nonce_good = true;
function add_action() {}
function add_shortcode() {}
function get_post_meta( $id, $key, $single = true ) { global $meta; return isset( $meta[$id][$key] ) ? $meta[$id][$key] : ''; }
function update_post_meta( $id, $key, $val ) { global $meta; $meta[$id][$key] = $val; return true; }
function delete_post_meta( $id, $key ) { global $meta; unset( $meta[$id][$key] ); }
function get_post_type( $id ) { global $posts; return isset($posts[$id]) ? $posts[$id]->post_type : null; }
function get_post_status( $id ) { global $posts; return isset($posts[$id]) ? $posts[$id]->post_status : null; }
function get_posts( $args ) { global $posts, $meta; $result = array(); foreach ($posts as $id=>$p) {
 if (isset($args['post_type']) && $p->post_type !== $args['post_type']) continue;
 if (isset($args['post__not_in']) && in_array($id,$args['post__not_in'],true)) continue;
 if (isset($args['post_status']) && 'any' !== $args['post_status']) { $allowed = (array)$args['post_status']; if(!in_array($p->post_status,$allowed,true))continue; }
 if(isset($args['meta_key']) && get_post_meta($id,$args['meta_key']) !== $args['meta_value']) continue;
 if(isset($args['meta_query'])) {foreach($args['meta_query'] as $cond){if(!is_array($cond))continue; if(get_post_meta($id,$cond['key']) !== $cond['value']) continue 2;}}
 $result[] = $p;
 } if(isset($args['posts_per_page']))$result = array_slice($result,0,$args['posts_per_page']); if(isset($args['fields'])&&'ids'===$args['fields'])return array_map(fn($p)=>$p->ID,$result); return $result; }
function current_user_can( $cap, $id = 0 ) { return true; }
function wp_is_post_revision() { return false; }
function wp_is_post_autosave() { return false; }
function wp_verify_nonce( $nonce, $action ) {global $nonce_good; return $nonce_good && 'pass' === $nonce;}
function wp_unslash( $x ) { return stripslashes($x); }
function sanitize_text_field( $x ) { return trim(strip_tags((string)$x)); }
function sanitize_title( $x ) { $x = strtolower($x);$x = str_replace(['ä','ö','ü','ß'],['ae','oe','ue','ss'],$x); return trim(preg_replace('/[^a-z0-9]+/','-',$x),'-'); }
function sanitize_key( $x ) {return preg_replace('/[^a-z0-9_-]/','',strtolower($x));}
function absint( $v ) {return abs((int)$v);}
function wp_enqueue_style( $name ) {global $styles; $styles[]=$name;}
function shortcode_atts( $defaults,$atts,$tag ) {return array_merge($defaults,$atts);}
function has_post_thumbnail() {return false;}
function esc_html( $v ) {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function esc_attr( $v ) {return esc_html($v);}
function get_the_title( $id ) {global $posts;return $posts[$id]->post_title;}
function wp_kses_post( $v ) {return strip_tags($v,'<p><strong><em><a><br><span><div><h3>');}
function wpautop( $v ) {return '<p>'.$v.'</p>';}
require __DIR__.'/../tus-team-manager/tus-team-manager.php';
function check( $ok, $msg ) {if(!$ok){fwrite(STDERR,"FAIL: $msg\n");exit(1);} echo "PASS: $msg\n";}
$posts[10] = new WP_Post(10,TuS_TM_Plugin::TEAM,'Herren 1');
$_POST = ['tus_tm_team_nonce'=>'pass','tus_tm_area'=>'herren'];
TuS_TM_Plugin::save_team(10,$posts[10]);
check(get_post_meta(10,TuS_TM_Plugin::KEY)==='herren-1','Stable team slug created');
$posts[10]->post_title='Erste Mannschaft';
TuS_TM_Plugin::save_team(10,$posts[10]);
check(get_post_meta(10,TuS_TM_Plugin::KEY)==='herren-1','Rename preserves team ID');
$posts[11]=new WP_Post(11,TuS_TM_Plugin::TEAM,'Herren 1');TuS_TM_Plugin::save_team(11,$posts[11]);
check(get_post_meta(11,TuS_TM_Plugin::KEY)==='herren-1-2','Duplicate team titles receive unique ID');
check(TuS_TM_Plugin::valid_season('2026/27') && TuS_TM_Plugin::valid_season('2099/00') && !TuS_TM_Plugin::valid_season('2026/28') && !TuS_TM_Plugin::valid_season('2026-27'),'Valid season format and year transition');
$posts[20]=new WP_Post(20,TuS_TM_Plugin::TEAM_SEASON,'1. Mannschaft Herren','publish','<strong>Unser Team</strong>');
$_POST=['tus_tm_season_nonce'=>'pass','tus_tm_team_post'=>'10','tus_tm_season'=>'2026/27','tus_tm_org'=>'club_team','tus_tm_years'=>'','tus_tm_training_note'=>'Dienstag (noch zu prüfen)','tus_tm_quality'=>'confirmed'];
TuS_TM_Plugin::save_team_season(20,$posts[20]);
check(get_post_meta(20,TuS_TM_Plugin::ENTRY_KEY)==='herren-1--2026-27','Stable season-team ID created');
check(get_post_meta(20,'_tus_tm_quality')==='confirmed','Valid explicitly approved record');
check(strpos(TuS_TM_Plugin::shortcode_teams(['season'=>'2026/27']),'1. Mannschaft Herren')!==false,'Confirmed team visible in overview');
check(strpos(TuS_TM_Plugin::shortcode_team(['season'=>'2026/27','id'=>'herren-1']),'Unser Team')!==false,'Team detail renders in shortcode');
$posts[21]=new WP_Post(21,TuS_TM_Plugin::TEAM_SEASON,'Duplikat');TuS_TM_Plugin::save_team_season(21,$posts[21]);
check(!get_post_meta(21,TuS_TM_Plugin::ENTRY_KEY) && get_post_meta(21,'_tus_tm_quality')==='needs_review','Duplicate team/season blocked from public');
$posts[22]=new WP_Post(22,TuS_TM_Plugin::TEAM_SEASON,'Ungültig');$_POST['tus_tm_season']='2026/28';TuS_TM_Plugin::save_team_season(22,$posts[22]);
check(!get_post_meta(22,TuS_TM_Plugin::ENTRY_KEY),'Invalid season blocked');
$_POST['tus_tm_season']='2027/28';$_POST['tus_tm_quality']='needs_review';
$posts[23]=new WP_Post(23,TuS_TM_Plugin::TEAM_SEASON,'2027/28');TuS_TM_Plugin::save_team_season(23,$posts[23]);
check(get_post_meta(23,TuS_TM_Plugin::ENTRY_KEY)==='herren-1--2027-28' && strpos(TuS_TM_Plugin::shortcode_teams(['season'=>'2027/28']),'2027/28')===false,'Historical seasons isolated and review records unpublished');
$_POST['tus_tm_quality']='confirmed';TuS_TM_Plugin::save_team_season(23,$posts[23]);
check(strpos(TuS_TM_Plugin::shortcode_teams(['season'=>'2027/28']),'2027/28')!==false,'Review to confirmed transition');
$posts[24]=new WP_Post(24,TuS_TM_Plugin::TEAM_SEASON,'<script>alert(1)</script>','publish');$_POST['tus_tm_team_post']='11';$_POST['tus_tm_season']='2026/27';TuS_TM_Plugin::save_team_season(24,$posts[24]);
check(strpos(TuS_TM_Plugin::shortcode_teams(['season'=>'2026/27']),'<script>')===false,'Titles escaped on public output');
$posts[10]->post_status='trash';
check(strpos(TuS_TM_Plugin::shortcode_teams(['season'=>'2026/27']),'1. Mannschaft Herren')===false,'Removed team not published');
$posts[10]->post_status='publish';
$nonce_good=false;$posts[25]=new WP_Post(25,TuS_TM_Plugin::TEAM,'Not authorized');$_POST=['tus_tm_team_nonce'=>'invalid','tus_tm_area'=>'herren'];TuS_TM_Plugin::save_team(25,$posts[25]);
check(!get_post_meta(25,TuS_TM_Plugin::KEY),'Bad nonce blocks saving');
echo "All smoke assertions passed.\n";
