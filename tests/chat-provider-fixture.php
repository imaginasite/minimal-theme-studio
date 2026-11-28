<?php
/** Local deterministic SDK provider, registered only when explicitly included by tests. */
if(!defined('ABSPATH')){exit;}
use WordPress\AiClient\Providers\Contracts\ProviderInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\TextGeneration\Contracts\TextGenerationModelInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\ModelConfig;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;
use WordPress\AiClient\Messages\DTO\ModelMessage;
use WordPress\AiClient\Messages\DTO\MessagePart;
use WordPress\AiClient\Messages\Enums\ModalityEnum;
use WordPress\AiClient\Results\DTO\GenerativeAiResult;
use WordPress\AiClient\Results\DTO\Candidate;
use WordPress\AiClient\Results\DTO\TokenUsage;
use WordPress\AiClient\Results\Enums\FinishReasonEnum;
class MTS_Test_Chat_Provider implements ProviderInterface {
    const ID='mts-test-vision';const VISION=true;const CONFIGURED=true;
    public static function metadata():ProviderMetadata{return new ProviderMetadata(static::ID,static::VISION?'Test Vision':'Test Text',ProviderTypeEnum::server());}
    public static function availability():ProviderAvailabilityInterface{$ready=static::CONFIGURED;return new class($ready) implements ProviderAvailabilityInterface {private $ready;public function __construct($ready){$this->ready=$ready;}public function isConfigured():bool{return $this->ready;}};}
    public static function modelMetadataDirectory():ModelMetadataDirectoryInterface {
        $options=array(new SupportedOption(OptionEnum::outputModalities()),new SupportedOption(OptionEnum::systemInstruction()),new SupportedOption(OptionEnum::maxTokens()),new SupportedOption(OptionEnum::inputModalities(),static::VISION?null:array(array(ModalityEnum::text()))));
        $metadata=new ModelMetadata('test-model','Test model',array(CapabilityEnum::textGeneration()),$options);
        return new class($metadata) implements ModelMetadataDirectoryInterface {
            private $m;public function __construct($m){$this->m=$m;}
            public function listModelMetadata():array{return array($this->m);}public function hasModelMetadata(string $id):bool{return 'test-model'===$id;}
            public function getModelMetadata(string $id):ModelMetadata{if(!$this->hasModelMetadata($id))throw new RuntimeException('Unknown model');return $this->m;}
        };
    }
    public static function model(string $id,?ModelConfig $config=null):ModelInterface{return new MTS_Test_Chat_Model(static::modelMetadataDirectory()->getModelMetadata($id),static::metadata(),$config??new ModelConfig());}
}
class MTS_Test_Text_Provider extends MTS_Test_Chat_Provider {const ID='mts-test-text';const VISION=false;}
class MTS_Test_Unconfigured_Provider extends MTS_Test_Chat_Provider {const ID='mts-test-unconfigured';const CONFIGURED=false;}
class MTS_Test_Chat_Model implements ModelInterface,TextGenerationModelInterface,WordPress\AiClient\Providers\ApiBasedImplementation\Contracts\ApiBasedModelInterface {
    private $meta,$provider,$config,$requestOptions;
    public function __construct($m,$p,$c){$this->meta=$m;$this->provider=$p;$this->config=$c;}
    public function metadata():ModelMetadata{return $this->meta;}public function providerMetadata():ProviderMetadata{return $this->provider;}
    public function getConfig():ModelConfig{return $this->config;}public function setConfig(ModelConfig $c):void{$this->config=$c;}
    public function setRequestOptions(WordPress\AiClient\Providers\Http\DTO\RequestOptions $options):void{$this->requestOptions=$options;}
    public function getRequestOptions():?WordPress\AiClient\Providers\Http\DTO\RequestOptions{return $this->requestOptions;}
    public function generateTextResult(array $prompt):GenerativeAiResult{
        $GLOBALS['mts_test_chat_capture']=array('provider'=>$this->provider->getId(),'messages'=>$prompt,'system'=>$this->config->getSystemInstruction(),'maxTokens'=>$this->config->getMaxTokens(),'timeout'=>$this->requestOptions?$this->requestOptions->getTimeout():null);
        if(isset($GLOBALS['mts_test_chat_failure']))throw $GLOBALS['mts_test_chat_failure'];
        $reply=$GLOBALS['mts_test_chat_reply']??'{"summary":"Une hiérarchie plus douce et des titres classiques.","studio":{"headingFont":"georgia","scale":{"ratio":1.2}}}';
        $text='';foreach($prompt[0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();$data=json_decode($text,true);
        if(!isset($GLOBALS['mts_test_chat_reply'])&&preg_match('/bouton/i',$data['request']??''))$reply='{"summary":"Des boutons plus compacts.","theme":{"styles":{"elements":{"button":{"typography":{"fontSize":"14px"},"spacing":{"padding":"8px"}}}}}}';
        return new GenerativeAiResult('test-result',array(new Candidate(new ModelMessage(array(new MessagePart($reply))),FinishReasonEnum::stop())),new TokenUsage(1,1,2),$this->provider,$this->meta);
    }
}
foreach(array(MTS_Test_Chat_Provider::class,MTS_Test_Text_Provider::class,MTS_Test_Unconfigured_Provider::class)as $class)WordPress\AiClient\AiClient::defaultRegistry()->registerProvider($class);
