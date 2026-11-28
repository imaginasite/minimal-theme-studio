<?php
/** Trusted bundled sample copy and images; no editable page content is stored. */
if(!defined('ABSPATH')){exit;}
class MTS_Context {
    public static function id($p){$id=$p['chart']['id']??'';return in_array($id,array('standard','classic-premium','atelier','editorial'),true)?$id:'';}
    public static function data($p){
        static $cache = array();
        $id = self::id( $p ) ?: 'standard';
        $locale = determine_locale();
        if ( ! isset( $cache[ $locale ][ $id ] ) ) {
            $cache[ $locale ][ $id ] = require __DIR__ . '/contexts/' . $id . '.php';
        }
        return $cache[ $locale ][ $id ];
    }
    public static function image($p){
        $id=self::id($p);if(!$id||!empty(MTS_Design::effective($p,'image')['imageId']))return null;
        return array('id'=>$id,'file'=>dirname(__DIR__).'/assets/chart-images/'.$id.'.webp','path'=>'assets/images/chart-'.$id.'.webp');
    }
    public static function typography($html,$p){
        if(!self::id($p))return $html;$d=self::data($p);$i=0;$paragraphs=array($d['lead'],$d['intro'][0],$d['intro'][1],$d['imageText'][0]);
        return preg_replace_callback('/<(h[1-6]|p)\b([^>]*)>(.*?)<\/\1>/s',static function($m)use($d,$paragraphs,&$i){$text='p'===$m[1]?$paragraphs[$i++%count($paragraphs)]:$d['headings'][(int)substr($m[1],1)-1];return '<'.$m[1].$m[2].'>'.esc_html($text).'</'.$m[1].'>';},$html);
    }
    public static function component($html,$type,$p,$id){
        if(!self::id($p))return $html;$d=self::data($p);
        if('image'===$type)$html=str_replace(esc_html__( 'An image and its caption.', 'minimal-theme-studio' ),esc_html($d['caption']),$html);
        if('button'===$type){$index=array_search($id,array('demo-button-a','demo-button-b','demo-button-c'),true);$html=str_replace(esc_html__( 'Explore', 'minimal-theme-studio' ),esc_html($d['cards'][false===$index?0:$index][2]),$html);}
        if('link'===$type)$html=str_replace(esc_html__( 'A link to explore', 'minimal-theme-studio' ),esc_html('demo-more'===$id?$d['more']:$d['linkText']),$html);
        if(in_array($type,array('list','ordered-list'),true))$html=str_replace(array(esc_html__( 'A first list item', 'minimal-theme-studio' ),esc_html__( 'A second item for comparison', 'minimal-theme-studio' ),esc_html__( 'A sequence of well-ordered ideas', 'minimal-theme-studio' )),array_map('esc_html',$d['list']),$html);
        if('quote'===$type)$html=str_replace(array(esc_html__( 'Design gives form to ideas and meaning to details.', 'minimal-theme-studio' ),esc_html__( 'A quote for inspiration', 'minimal-theme-studio' )),array(esc_html($d['quote']),esc_html($d['cite'])),$html);
        if('form'===$type)$html=str_replace(array(esc_html__( 'Your request', 'minimal-theme-studio' ),'value="' . esc_attr__( 'Submit', 'minimal-theme-studio' ) . '"'),array(esc_html($d['formLegend']),'value="'.esc_attr($d['formSubmit']).'"'),$html);
        if('table'===$type){$html='<!-- wp:table --><figure class="wp-block-table"><table><thead><tr>';foreach($d['tableHeaders']as $v)$html.='<th>'.esc_html($v).'</th>';$html.='</tr></thead><tbody>';foreach($d['tableRows']as $row){$html.='<tr>';foreach($row as $v)$html.='<td>'.esc_html($v).'</td>';$html.='</tr>';}$html.='</tbody></table><figcaption class="wp-element-caption">'.esc_html($d['tableCaption']).'</figcaption></figure><!-- /wp:table -->';}
        return $html;
    }
    public static function pattern($p,$path){
        $d=self::data($p);$slug=MTS_Project::slug($p);
        $name = str_replace( array( '*/', "\r", "\n" ), ' ', $d['name'] );
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Serialize the theme-relative image path as a PHP string literal in the exported pattern.
        $path_literal=var_export($path,true);
        return "<?php\n/**\n * Title: Image — ".$name."\n * Slug: ".$slug."/charte-image\n * Categories: media\n */\n?>\n".
            '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '.$path_literal.' ) ); ?>" alt="'.esc_attr($d['alt']).'"/><figcaption class="wp-element-caption">'.esc_html($d['caption']).'</figcaption></figure><!-- /wp:image -->';
    }
}
