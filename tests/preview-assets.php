<?php
require getenv('WP_ROOT').'/wp-load.php';
$image='data:image/png;base64,YQ==';$html='<img src="'.$image.'"><style>url('.$image.')</style>';
$first=MTS_Preview_Assets::response($html,'v1,');$hash=hash('sha256',$image);
if(count((array)$first['assets'])!==1||substr_count($first['html'],'mts-asset:'.$hash)!==2)throw new RuntimeException('Deduplication');
$second=MTS_Preview_Assets::response($html,'v1,'.$hash);
if(count((array)$second['assets'])!==0||$first['html']!==$second['html'])throw new RuntimeException('Reuse');
if(MTS_Preview_Assets::response($html,'')['html']!==$html)throw new RuntimeException('Legacy response');
if(count((array)MTS_Preview_Assets::response($html,'v1,evil')['assets'])!==1)throw new RuntimeException('Untrusted cache hint');
echo "4 preview asset checks passed.\n";
