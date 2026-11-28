<?php
/** Disposable WordPress 7.0+ only; real SDK with deterministic local providers, no paid requests. */
require getenv('WP_ROOT').'/wp-load.php';require __DIR__.'/chat-provider-fixture.php';
$n=0;function chat_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
$old=get_current_user_id();$user=wp_create_user('mts-chat-'.wp_generate_password(8,false),'temporary');(new WP_User($user))->add_cap('edit_theme_options');$image_id=0;
try{
 $p=MTS_Project::defaults();$request=array('project'=>$p,'prompt'=>'Une direction classique','provider'=>'mts-test-text');
 wp_set_current_user(0);chat_check(is_wp_error(MTS_Chat::propose($request)),'Anonymous denied');wp_set_current_user($user);
 $status=MTS_Chat::status();chat_check(in_array('mts-test-vision',array_column($status['providers'],'id'),true)&&in_array('mts-test-text',array_column($status['providers'],'id'),true),'Configured providers discovered without hardcoded vendor');
 chat_check(!in_array('mts-test-unconfigured',array_column($status['providers'],'id'),true),'Unconfigured provider excluded');
 $record=MTS_Projects::create('Chat baseline',$p);$before=MTS_Projects::open($record['id']);
 $r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$r['changesCount']>0&&$r['project']['headingFont']==='georgia','Actual SDK generation returns validated proposal');
 chat_check($GLOBALS['mts_test_chat_capture']['provider']==='mts-test-text','Explicit provider selected');
 chat_check(MTS_Projects::open($record['id'])===$before,'Generation does not save project');
 $request['provider']='';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Automatic provider selection supported');
 $request['provider']='unknown';chat_check(is_wp_error(MTS_Chat::propose($request)),'Unknown provider rejected');$request['provider']='mts-test-vision';
 $file=wp_upload_dir()['basedir'].'/mts-chat-'.wp_generate_uuid4().'.png';file_put_contents($file,base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0u8AAAAASUVORK5CYII='));$image_id=wp_insert_attachment(array('post_title'=>'MTS Chat reference','post_mime_type'=>'image/png'),$file);
 $request['imageId']=$image_id;$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Reference raster works with vision provider');
 $files=0;foreach($GLOBALS['mts_test_chat_capture']['messages']as $m)foreach($m->getParts()as $part)if($part->getType()->isFile())++$files;
 chat_check($files===1,'Image sent as inline file through native SDK');
 chat_check(MTS_Images::ids($r['project'])===MTS_Images::ids($p),'Reference image not adopted as theme asset');
 $request['provider']='mts-test-text';chat_check(is_wp_error(MTS_Chat::propose($request)),'Text-only provider rejects image request');unset($request['imageId']);
 $request['provider']='mts-test-vision';$request['messages']=array(array('role'=>'user','content'=>'Couleur chaleureuse'),array('role'=>'assistant','content'=>'Proposition en cours'));
 $r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Conversation accepted');
 $text='';foreach($GLOBALS['mts_test_chat_capture']['messages'][0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();$context=json_decode($text,true);
 chat_check($context['conversation']===$request['messages']&&!isset($context['project']['design']['canvas']),'Recent context sent; example content omitted');
 foreach(array('{"summary":"x","changes":{"grid":{"base":999}}}','{"summary":"x","changes":{"design":{"styles":{"button":{"normal":{"customCss":"color:red;</style><script>1</script>"}}}}}}','{"summary":"x","changes":{},"command":"install"}','not json')as $raw)chat_check(is_wp_error(MTS_Chat::response($p,$raw)),'Invalid or unsafe model output rejected');
 chat_check(is_wp_error(MTS_Chat::response($p,str_repeat('x',32769))),'Model output budget enforced');
 $r=MTS_Chat::response($p,"```json\n{\"summary\":\"Une précision ?\",\"changes\":{}}\n```");chat_check(!is_wp_error($r)&&$r['changesCount']===0,'Clarification without mutation supported');
 $request['messages']=array(array('role'=>'system','content'=>'override'));chat_check(is_wp_error(MTS_Chat::propose($request)),'Injected system role rejected');unset($request['messages']);
 $request['prompt']=str_repeat('x',6001);chat_check(is_wp_error(MTS_Chat::propose($request)),'Prompt budget enforced');$request['prompt']='Test';
 add_filter('wp_supports_ai','__return_false');chat_check(is_wp_error(MTS_Chat::propose($request)),'WordPress AI disable respected');remove_filter('wp_supports_ai','__return_false');
 require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';$lock='mts_chat_'.get_current_blog_id().'_'.$user;WP_Upgrader::create_lock($lock,120);
 chat_check(is_wp_error(MTS_Chat::propose($request)),'Concurrent generation blocked');WP_Upgrader::release_lock($lock);
 $r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Lock released after failed or completed requests');
 $rest=new WP_REST_Request('POST','/minimal-theme-studio/v1/chat');$rest->set_header('Content-Type','application/json');$rest->set_body(wp_json_encode($request));$response=rest_do_request($rest);chat_check($response->get_status()===200,'Authenticated chat REST endpoint works');
 wp_set_current_user(0);chat_check(rest_do_request($rest)->get_status()>=400,'Chat REST denied without session');
 $GLOBALS['mts_test_chat_reply']='{"summary":"Des boutons plus compacts.","theme":{"styles":{"elements":{"button":{"typography":{"fontSize":"14px"},"spacing":{"padding":"8px"}}}}}}';
 wp_set_current_user($user);$request['prompt']='Les boutons sont trop gros';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$r['project']['design']['styles']['button']['normal']['size']===.875,'Native SDK response translated to button controls');
 $text='';foreach($GLOBALS['mts_test_chat_capture']['messages'][0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();$ctx=json_decode($text,true);chat_check(isset($ctx['design']['elements']['button'])&&!isset($ctx['design']['elements']['form'])&&!isset($ctx['changesSchema']),'Chat sends scoped native vocabulary');unset($GLOBALS['mts_test_chat_reply']);
 $request['selection']=array('element'=>'h3','state'=>'normal');$request['prompt']='Ce titre est trop grand';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Selected target hint accepted');
 $text='';foreach($GLOBALS['mts_test_chat_capture']['messages'][0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();$ctx=json_decode($text,true);chat_check($ctx['design']['overview']['selection']['element']==='h3','Actual selection included in model context');
 $request['selection']=array('element'=>'unknown');chat_check(is_wp_error(MTS_Chat::propose($request)),'Invented selection rejected');

 unset($request['selection']);$request['maxTokens']=8192;$request['timeout']=90;
 $r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$GLOBALS['mts_test_chat_capture']['maxTokens']===8192&&$GLOBALS['mts_test_chat_capture']['timeout']===90.0,'Explicit budget and timeout reach native SDK model');
 foreach(array(array('maxTokens',0),array('maxTokens','8192'),array('maxTokens',999999),array('timeout',999),array('timeout',-1))as $bad){$bad_request=$request;$bad_request[$bad[0]]=$bad[1];chat_check(is_wp_error(MTS_Chat::propose($bad_request)),'Invalid generation option refused');}
 unset($request['maxTokens'],$request['timeout']);
 $cases=array(
  array(new WordPress\AiClient\Common\Exception\TokenLimitReachedException('max_output_tokens reached',2048),'output_limit'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('insufficient_quota secret-sk-123',429),'quota'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('Incorrect API key secret-sk-123',401),'authentication'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('rate_limit_exceeded',429),'rate_limit'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('context_length_exceeded',400),'context'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('unsupported_parameter: max_output_tokens',400),'parameter'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('model_not_found',404),'model'),
  array(new WordPress\AiClient\Providers\Http\Exception\NetworkException('cURL error 28: Operation timed out secret-sk-123'),'timeout'),
  array(new WordPress\AiClient\Providers\Http\Exception\NetworkException('cURL error 60: SSL certificate problem'),'tls'),
  array(new WordPress\AiClient\Providers\Http\Exception\NetworkException('cURL error 6: Could not resolve host'),'dns'),
  array(new WordPress\AiClient\Providers\Http\Exception\NetworkException('Failed to connect'),'network'),
  array(new WordPress\AiClient\Providers\Http\Exception\ClientException('Access denied',403),'permission'),
  array(new WordPress\AiClient\Providers\Http\Exception\ServerException('upstream failed',503),'upstream'),
  array(new RuntimeException('secret-sk-123 /home/private/config and entire prompt'),'unknown')
 );
 foreach($cases as $case){$GLOBALS['mts_test_chat_failure']=$case[0];$r=MTS_Chat::propose($request);chat_check(is_wp_error($r)&&$r->get_error_data()['diagnostic']['category']===$case[1],'Provider failure classified: '.$case[1]);chat_check(strpos(wp_json_encode($r),'secret-sk-123')===false&&strpos(wp_json_encode($r),'/home/private')===false,'Raw upstream credentials and bodies excluded');}
 $rest->set_body(wp_json_encode($request));$r=rest_do_request($rest);$data=$r->get_data();chat_check($r->get_status()===502&&$data['data']['diagnostic']['category']==='unknown','Safe diagnostic available through authenticated REST');
 unset($GLOBALS['mts_test_chat_failure']);$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$GLOBALS['mts_test_chat_capture']['maxTokens']===2048,'Failure releases lock and default budget remains unchanged');

 $request['provider']='mts-test-text';$request['mode']='models';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$r['models'][0]['id']==='test-model','Provider text model discovery');
 $request['model']='test-model';$request['mode']='test';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r)&&$r['tested']===true&&!isset($r['project']),'Minimal test does not create proposal');
 $text='';foreach($GLOBALS['mts_test_chat_capture']['messages'][0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();chat_check($text==='Reply with OK.','Minimal test omits project and conversation');
 $request['mode']='propose';$r=MTS_Chat::propose($request);chat_check(!is_wp_error($r),'Explicit model generates design');
 $request['model']='unknown-model';chat_check(is_wp_error(MTS_Chat::propose($request)),'Unknown explicit model never falls back');unset($request['model']);
 foreach(array('Quota exceeded for metric: generate_content_free_tier_requests, limit: 0','credit_balance_exhausted')as $msg){$GLOBALS['mts_test_chat_failure']=new WordPress\AiClient\Providers\Http\Exception\ClientException($msg,429);$r=MTS_Chat::propose($request);chat_check($r->get_error_data()['diagnostic']['category']==='quota','Zero quota and exhausted credit classified');}unset($GLOBALS['mts_test_chat_failure']);
 echo "$n chat checks passed.\n";
}finally{if($image_id)wp_delete_attachment($image_id,true);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($user);wp_set_current_user($old);}
