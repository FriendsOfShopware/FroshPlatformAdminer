<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.4
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.4";error_reporting(24575);set_error_handler(function($Cd,$Gd){return!!preg_match('~^Undefined (array key|offset|index)~',$Gd);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$co=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($co)$$X=$co;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($h=null){return($h?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$nc=adminer()->credentials();$I=Driver::connect($nc[0],$nc[1],$nc[2]);return(is_object($I)?$I:null);}function
idf_unescape($u){if(!preg_match('~^[`\'"[]~',$u))return$u;$Fg=substr($u,-1);return
str_replace($Fg.$Fg,$Fg,substr($u,1,-1));}function
q($R){return
connection()->quote($R);}function
idx($Ga,$x,$l=null){return($Ga&&array_key_exists($x,$Ga)?$Ga[$x]:$l);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($V){return
in_array($V,idx(driver()->structuredTypes(),lang(0),[]));}function
full_type_sql(array$n){$V=$n["type"];return(is_user_type($V)?idf_escape($V).substr($n["full_type"],strlen($V)):$n["full_type"]);}function
is_searchable(array$n,array$X){if(!isset($n["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$V=$n["type"];$tl=$X["val"];$Za='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Za~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$qi="CAST(NULL AS $V)";if(driver()->convertSearch($qi,$X,$n)==$qi){if($X["op"]=="SQL")return
false;static$vl=[];$G="SELECT ".adminer()->selectSearchCondition($qi,$X["op"]?:"IN",$tl);if(!isset($vl[$G]))$vl[$G]=!!connection()->query($G);return$vl[$G];}}if(preg_match(number_type(),$V)){$si='-?\d+(\.\d+)?';$Kh='';if(preg_match('~IN$~',$X["op"])){$tl=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$tl);$Kh="( *, *$si)*";}elseif($X["op"]=="BETWEEN")$Kh="\\s+AND\\s+$si";return
preg_match('~^'.$si.$Kh.'$~i',$tl);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$tl);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$tl);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$tl);return
true;}function
bracket_escape($u,$Sa=false){static$Cn=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($u,($Sa?array_flip($Cn):$Cn));}function
url_escape($R){static$Cn=[];if(!$Cn){$Cn=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$qb)$Cn[$qb]=sprintf('%%%02X',ord($qb));for($s=0;$s<256;$s++){if($s<32||$s>126)$Cn[chr($s)]=sprintf('%%%02X',$s);}}return
strtr((string)$R,$Cn);}function
min_version($Eo,$bh="",$h=null){$h=connection($h);$Sl=$h->server_info;if($bh&&preg_match('~([\d.]+)-MariaDB~',$Sl,$A)){$Sl=$A[1];$Eo=$bh;}return$Eo&&version_compare($Sl,$Eo)>=0;}function
charset(Db$g){return(min_version("5.5.3",0,$g)?"utf8mb4":"utf8");}function
ini_set($Si,$Y){return(function_exists('ini_set')?\ini_set($Si,$Y):false);}function
ini_bool($Sf){$X=ini_get($Sf);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($Sf){$X=ini_get($Sf);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$kj){$fh=(int)ini_get("max_input_vars");return($fh?(int)floor(($fh-$kj)/$J):0);}function
max_input_vars_error(){$Sf="max_input_vars";return
lang(1,"<b>$Sf = ".ini_get($Sf)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Do,$N,$W,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$uj=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$uj["lifetime"]);}$_SESSION["pwds"][$Do][$N][$W]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$n=0,$Vb=null){$Vb=connection($Vb);$H=$Vb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$n]:false);}function
get_vals($G,$d=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$d];}return$I;}function
get_key_vals($G,$h=null,$Wl=true){$h=connection($h);$I=[];$H=$h->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($Wl)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$h=null,$m="<p class='error'>"){$Vb=connection($h);$I=[];$H=$Vb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$h&&$m&&(defined('Adminer\PAGE_HEADER')||$m=="-- "))echo$m.adminer()->error()."\n";return$I;}function
unique_array($J,array$w){foreach($w
as$v){if(preg_match("~^(PRIMARY|UNIQUE)$~",$v["type"])&&!$v["partial"]&&!$v["invalid"]){$I=[];foreach($v["columns"]as$x){if(!isset($J[$x]))continue
2;$I[$x]=$J[$x];}return$I;}}}function
where_function($Ie,$d,array$n){if($Ie=="md5")return
driver()->md5($d,$n)?:$d;return(in_array($Ie,driver()->functions)||in_array($Ie,driver()->grouping)?apply_sql_function($Ie,$d):$d);}function
where(array$Z,array$o=[]){$I=[];foreach((array)$Z["where"]as$x=>$X){$x=bracket_escape($x,true);$d=idf_escape($x);$n=idx($o,$x,[]);$fe=$n["type"];$fg=$n&&(is_blob($n)||preg_match('~binary~',$fe));$I[]=$d.($fg&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$fe=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$n["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$fe)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$fe)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($n,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$fe)&&preg_match("~[^ -@]~",$X))$I[]="$d = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$x)$I[]=idf_escape($x)." IS NULL";foreach((array)$Z["col"]as$s=>$Gb){$X=idx($Z["val"],$s);$I[]=where_function(idx($Z["fun"],$s),idf_escape($Gb),idx($o,$Gb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$o){$I=[];foreach((array)$_GET["null"]as$x)$I[$x]=true;foreach(array_keys((array)$_GET["where"])as$x)$I[bracket_escape($x,true)]=true;foreach((array)$_GET["col"]as$Gb)$I[$Gb]=true;return
array_intersect_key($I,$o);}function
where_check($X,array$o=[]){parse_str($X,$tb);return
where($tb,$o);}function
where_link($s,$d,$Y,$Pi="="){$Mi=($Y!==null?$Pi:"IS NULL");return"&where[$s][col]=".url_escape($d).($Mi!=first(adminer()->operators())?"&where[$s][op]=".url_escape($Mi):"")."&where[$s][val]=".url_escape($Y);}function
convert_fields(array$e,array$o,array$M=[]){$I="";foreach($e
as$x=>$X){if($M&&!in_array(idf_escape($x),$M))continue;$Ha=convert_field($o[$x]);if($Ha)$I
.=", $Ha AS ".idf_escape($x);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($B,$Y,$Pg=2592000){header("Set-Cookie: $B=".rawurlencode($Y).($Pg?"; expires=".gmdate("D, d M Y H:i:s",time()+$Pg)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($B=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($m){return(ini_bool("html_errors")?html_entity_decode(strip_tags($m)):$m);}function
php_errors($kb){$Fd=[];set_error_handler(function($Cd,$m)use(&$Fd){$Fd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($m));return
true;},E_WARNING|E_NOTICE);$kb();restore_error_handler();return$Fd;}function
get_url($lo,$ec){$Fd=php_errors(function()use($lo,$ec,&$I,&$if){$http_response_header=null;$I=file_get_contents($lo,false,$ec);$if=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($if,0,''),$A)?$A[1]:''),(array)$if,($I===false?implode("\n",$Fd):''),];}function
json_decode_exact($ng){$ng=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$ng);$ng=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$ng);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$ng));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$re=0){$ng=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$re));$ng=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$ng);return
str_replace(["\2","\3"],['\\\\','\\"'],$ng);}function
get_settings($ic){parse_str($_COOKIE[$ic],$Xl);return$Xl;}function
get_setting($x,$ic="adminer_settings",$l=null){return
idx(get_settings($ic),$x,$l);}function
save_settings(array$Xl,$ic="adminer_settings"){$Y=http_build_query($Xl+get_settings($ic));cookie($ic,$Y);$_COOKIE[$ic]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($ue=false){$oo=ini_bool("session.use_cookies");if(!$oo||$ue){session_write_close();if($oo&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($x){return$_SESSION[$x][DRIVER][SERVER][$_GET["username"]];}function
set_session($x,$X){$_SESSION[$x][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Do,$N,$W,$k=null){$ko=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($k!==null?"db|":"").($Do=='mssql'||$Do=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$ko,$A);return"$A[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Do!="server"||$N!=""?url_escape($Do)."=".url_escape($N)."&":"")."username=".url_escape($W).($k!=""?"&db=".url_escape($k):"").($A[2]?"&$A[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($Xg,$vh=null,$Q=303){if($vh!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($Xg!==null?$Xg:$_SERVER["REQUEST_URI"]))][]=$vh;}if($Xg!==null){if($Xg=="")$Xg=".";header("Location: $Xg",true,$Q);exit;}}function
query_redirect($G,$Xg,$vh,$Fk=true,$Nd=true,$Yd=false,$pn=""){if($Nd){$P=microtime(true);$Yd=!connection()->query($G);$pn=format_time($P);}$mm=($G?adminer()->messageQuery($G,$pn,$Yd):"");if($Yd){adminer()->error
.=adminer()->error().$mm.script("messagesPrint();")."<br>";return
false;}if($Fk)redirect($Xg,$vh.$mm);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$Hd='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$Hd($S)))return
false;}return
true;}function
queries_redirect($Xg,$vh,$Fk){$uk=implode("\n",Queries::$queries);$pn=format_time(Queries::$start);return
query_redirect($uk,$Xg,$vh,$Fk,false,!$Fk,$pn);}function
format_time($P){return
lang(2,max(0,microtime(true)-$P));}function
relative_uri($ko=''){return
preg_replace_callback('~^[^?]*~',function($A){return
str_replace(":","%3A",$A[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($ko?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($sj=""){return
substr(preg_replace("~(?<=[?&])($sj".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($B,$Bc=false){$he=$_FILES[$B];if(!$he)return
null;foreach($he
as$x=>$X)$he[$x]=(array)$X;$I=[];foreach($he["error"]as$x=>$m){if($m)return$m;$p=$he["name"][$x];$xn=$he["tmp_name"][$x];$cc=file_get_contents($Bc&&preg_match('~\.gz$~',$p)?"compress.zlib://$xn":$xn);if($Bc){$P=substr($cc,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$cc=iconv("utf-16","utf-8",$cc);elseif($P=="\xEF\xBB\xBF")$cc=substr($cc,3);}$I[]=[$p,$cc];}return$I;}function
get_file($x,$Bc=false,$Jc=""){$ke=get_files($x,$Bc);if(!is_array($ke))return$ke;$I='';foreach($ke
as$he){$cc=$he[1];$I
.=$cc;if($Jc)$I
.=(preg_match("($Jc\\s*\$)",$cc)?"":$Jc)."\n\n";}return$I;}function
upload_error($m){$nh=($m==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($m?lang(3).($nh?" ".lang(4,$nh):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$A);$bm=strlen($A[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($A[2])?:$bm).'})*\d{'.$bm.'}$)~',$A[1],$I);return
strtr($I,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$x){$X=idx($T,$x,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$Ca=($x=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($x,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($Ca?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$Zd=false){$I=table_status($S,$Zd);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$q){foreach($q["source"]as$X)$I[$X][]=$q;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$x=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$x];$_POST["fields"][$X]=$_POST["field_vals"][$x];}}foreach((array)$_POST["fields"]as$x=>$X){$B=bracket_escape($x,true);$I[$B]=["field"=>$B,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($B==driver()->primary),];}return$I;}function
dump_headers($xf,$Oh=false){$I=adminer()->dumpHeaders($xf,$Oh);$mj=$_POST["output"];if($mj!="text"||$I=="tar"){$Rb=($mj!="text"&&$mj!="file"&&preg_match('~^[0-9a-z]+$~',$mj)?".$mj":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($xf).".$I$Rb");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$Pn=$_POST["format"]=="tsv";foreach($J
as$x=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($Pn?'\t':'[,;]|^$').'~',$X))$J[$x]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($Pn?"\t":";")),$J)."\r\n";}function
parse_csv($qc,$Gl){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$qc,$dh);foreach($dh[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$Gl]*)$Gl~",$J.$Gl,$eh);$I[]=$eh[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($r,$d){return($r?($r=="unixepoch"?"DATETIME($d, '$r')":($r=="count distinct"?"COUNT(DISTINCT ":strtoupper("$r("))."$d)"):$d);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($p){if(is_link($p))return;$Ae=@fopen($p,"c+");if(!$Ae)return;@chmod($p,0660);if(!flock($Ae,LOCK_EX)){fclose($Ae);return;}return$Ae;}function
file_write_unlock($Ae,$uc){rewind($Ae);fwrite($Ae,$uc);ftruncate($Ae,strlen($uc));file_unlock($Ae);}function
file_unlock($Ae){flock($Ae,LOCK_UN);fclose($Ae);}function
first(array$Ga){return
reset($Ga);}function
password_file($i){$p=get_temp_dir()."/adminer.key";if(!$i&&!file_exists($p))return'';$Ae=file_open_lock($p);if(!$Ae)return'';$I=stream_get_contents($Ae);if(!$I){$I=rand_string();file_write_unlock($Ae,$I);}else
file_unlock($Ae);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$_,array$n,$nn,array$Mj=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$tg=[];foreach($X
as$wo)$tg+=array_fill_keys(array_keys($wo),null);foreach(array_keys($tg)as$qg)$I
.="<th>".h($qg);foreach($X
as$wo){$I
.="<tr>";foreach(array_merge($tg,$wo)as$xo)$I
.="<td>".select_value($xo,$_,$n,$nn,$Mj);}}else{foreach($X
as$qg=>$wo)$I
.="<tr>".($X!=array_values($X)?"<th>".h($qg):"")."<td>".select_value($wo,$_,$n,$nn,$Mj);}return"<table>$I</table>";}if(!$_)$_=adminer()->selectLink($X,$n);if($_===null){if(is_mail($X))$_="mailto:$X";if(is_url($X))$_=$X;}$X=driver()->value($X,$n);$I=adminer()->editVal($X,$n);if($I!==null){if(!is_utf8($I))$I="\0";elseif($nn!=""&&is_shortable($n))$I=shorten_utf8($I,max(0,+$nn),"",$Mj);else$I=highlight_matches($I,$Mj);}return
adminer()->selectVal($I,$_,$n,$X);}function
is_blob(array$n){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$n["type"])&&!in_array($n["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$n){return$n["auto_increment"]&&(JUSH=="mssql"||$n["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($sd){$Ja='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$cd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$Lj="$Ja+(\\.$Ja+)*@($cd?\\.)+$cd";return
is_string($sd)&&preg_match("(^$Lj(,\\s*$Lj)*\$)i",$sd);}function
is_url($R){$cd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($cd?\\.)+$cd(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($pa){$Pe='[\da-f]{1,4}';$eg='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($Pe:){7}$Pe|($Pe:){6}$eg|(($Pe:)*$Pe)?::(($Pe:)*($Pe|$eg))?)$~iD",$pa);}function
is_shortable(array$n){return!preg_match('~'.number_type().'|date|time|year~',$n["type"]);}function
url_host($sf){return(strpos($sf,":")!==false?"[$sf]":$sf);}function
server_parts(array$Fj){return["scheme"=>(string)$Fj["scheme"],"host"=>(string)$Fj["host"],"port"=>(string)$Fj["port"],"socket"=>(string)$Fj["socket"],"path"=>(string)$Fj["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Uk=substr($N,1);if(preg_match('~^\d+$~D',$Uk))return
server_parts(["port"=>$Uk]);return(preg_match('~^/[-\w.:/]*$~D',$Uk)?server_parts(["socket"=>$Uk]):null);}$rl="";if(preg_match('~^([-+.\w]+)://~',$N,$A)){$rl=strtolower($A[1]);$N=substr($N,strlen($A[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$A))return(is_ipv6($A[1])?server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$rl,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$A))return
server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$A)?server_parts(["scheme"=>$rl,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);}function
count_rows($S,array$Z,$gg,array$Pe){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($gg&&(JUSH=="sql"||count($Pe)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$Pe).")$G":"SELECT COUNT(*)".($gg?" FROM (SELECT 1$G GROUP BY ".implode(", ",$Pe).") x":$G));}function
slow_query($G){$dm=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($dm?:$G),null,false);}function
get_token(){$Ck=rand_string();return
bin2hex($Ck^"$_SESSION[token]").":$Ck";}function
verify_token(){list($yn,$Ck)=explode(":",$_POST["token"]);$wl=$_SESSION["token"];return
is_string($wl)&&strlen($Ck)==strlen($wl)&&bin2hex($Ck^$wl)===$yn&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$Qc=""){$_a=array_flip(str_split(compress_alphabet()));$y=strlen($R);$_o=($y?13*($y-1)/2-$_a[$R[0]]:0);$Za="";$Uk=0;$Vk=0;for($s=1;$s<$y;$s+=2){$Uk=($Uk<<13)+$_a[$R[$s]]*93+$_a[$R[$s+1]];$Vk+=13;while($Vk>=8&&$_o>=8){$Vk-=8;$_o-=8;$Za
.=chr($Uk>>$Vk);$Uk&=(1<<$Vk)-1;}}if($Za=="")return"";if($Qc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$Qc]),$Za,ZLIB_FINISH);return($Qc==""&&function_exists('gzinflate')?gzinflate($Za):inflate($Za,$Qc));}function
inflate($Za,$Qc=""){$Mg=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Ng=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$Uc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Wc=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$Qc;$F=0;do{$me=inflate_bits($Za,$F,1);$V=inflate_bits($Za,$F,2);if(!$V){$F=($F+7)&~7;$y=inflate_bits($Za,$F,16);$F+=16;$I
.=substr($Za,$F>>3,$y);$F+=$y<<3;}else{if($V==1){$Vg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Xc=array_fill(0,30,5);}else{$Ug=inflate_bits($Za,$F,5)+257;$Vc=inflate_bits($Za,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$Bh=array_fill(0,19,0);$Ah=inflate_bits($Za,$F,4)+4;for($s=0;$s<$Ah;$s++)$Bh[$C[$s]]=inflate_bits($Za,$F,3);$Ch=inflate_table($Bh);$Og=[];while(count($Og)<$Ug+$Vc){$Km=inflate_symbol($Za,$F,$Ch);if($Km==16)$Og=array_merge($Og,array_fill(0,inflate_bits($Za,$F,2)+3,end($Og)));elseif($Km==17)$Og=array_merge($Og,array_fill(0,inflate_bits($Za,$F,3)+3,0));elseif($Km==18)$Og=array_merge($Og,array_fill(0,inflate_bits($Za,$F,7)+11,0));else$Og[]=$Km;}$Vg=array_slice($Og,0,$Ug);$Xc=array_slice($Og,$Ug);}$Wg=inflate_table($Vg);$Zc=inflate_table($Xc);while(($Km=inflate_symbol($Za,$F,$Wg))!=256){if($Km<256)$I
.=chr($Km);else{$y=$Mg[$Km-257]+inflate_bits($Za,$F,$Ng[$Km-257]);$Yc=inflate_symbol($Za,$F,$Zc);$_i=strlen($I)-$Uc[$Yc]-inflate_bits($Za,$F,$Wc[$Yc]);for($s=0;$s<$y;$s++)$I
.=$I[$_i+$s];}}}}while(!$me);return($Qc==""?$I:substr($I,strlen($Qc)));}function
inflate_bits($Za,&$F,$kc){$I=0;for($s=0;$s<$kc;$s++){$I+=((ord($Za[$F>>3])>>($F&7))&1)<<$s;$F++;}return$I;}function
inflate_table(array$Og){$S=[];$Fb=0;for($ab=1;$ab<=max($Og);$ab++){foreach($Og
as$Km=>$y){if($y==$ab){$S[$ab][$Fb]=$Km;$Fb++;}}$Fb<<=1;}return$S;}function
inflate_symbol($Za,&$F,array$S){$Fb=0;$ab=0;do{$Fb=($Fb<<1)+inflate_bits($Za,$F,1);$ab++;}while(!isset($S[$ab][$Fb]));return$S[$ab][$Fb];}function
script($im,$Bn="\n"){return"<script".nonce().">$im</script>$Bn";}function
script_src($lo,$Fc=false){return"<script src='".h($lo)."'".nonce().($Fc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($Id,$Ye,$Da=null){$Fa=[];foreach(array_slice(func_get_args(),2)as$X)$Fa[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$Id='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$Ye(".implode(", ",$Fa).")")."'";}function
input_hidden($B,$Y=""){return"<input type='hidden' name='".h($B)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($B,$Y,$wb,$xg="",$c="",$Bb="",$Bg=""){$I="<input type='checkbox' name='".h($B)."' value='".h($Y)."'".($wb?" checked":"").($xg==""&&$Bb?" class='$Bb'":"").($Bg?" aria-labelledby='$Bg'":"").$c.">";return($xg!=""?"<label".($Bb?" class='$Bb'":"").">$I".h($xg)."</label>":$I);}function
optionlist($Ui,$Cl=null,$po=false){$I="";foreach($Ui
as$qg=>$wo){$Wi=[$qg=>$wo];if(is_array($wo)){$I
.='<optgroup label="'.h($qg).'">';$Wi=$wo;}foreach($Wi
as$x=>$X)$I
.='<option'.($po||is_string($x)?' value="'.h($x).'"':'').($Cl!==null&&($po||is_string($x)?(string)$x:$X)===$Cl?' selected':'').'>'.h($X);if(is_array($wo))$I
.='</optgroup>';}return$I;}function
group_system(array$Xh,$ql=false){$I=[];$Lm=[];foreach($Xh
as$B){if($ql?driver()->isSystem(DB,$B):driver()->isSystem($B))$Lm[]=$B;else$I[]=$B;}if($Lm)$I[lang(8,'')]=$Lm;return$I;}function
html_select($B,array$Ui,$Y="",$c="",$Bg=""){static$xg=0;$_g="";if(!$Bg&&substr($Ui[""],0,1)=="("){$xg++;$Bg="label-$xg";$_g="<option value='' id='$Bg'>".h($Ui[""]);unset($Ui[""]);}return"<select name='".h($B)."'".($Bg?" aria-labelledby='$Bg'":"")."$c>".$_g.optionlist($Ui,$Y)."</select>";}function
html_radios($B,array$Ui,$Y="",$Gl=""){$I="";foreach($Ui
as$x=>$X)$I
.="<label><input type='radio' name='".h($B)."' value='".h($x)."'".($x==$Y?" checked":"").">".h($X)."</label>$Gl";return$I;}function
confirm($vh=""){return
on('click','confirmClick',$vh?:lang(9));}function
print_fieldset($t,$Lg,$Ho=false){echo"<fieldset><legend id='legend-$t'>","<a href='#fieldset-$t' class='toggle'>$Lg</a>","</legend>","<div id='fieldset-$t'".($Ho?"":" class='hidden'").">\n";}function
bold($bb,$Bb=""){return($bb?" class='active $Bb'":($Bb?" class='$Bb'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$rc){return" ".($D==$rc?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$nk,array$Bf=[],$ck=''){$I=false;foreach($nk
as$x=>$X){if(!in_array($x,$Bf)){if(is_array($X))hidden_fields($X,[],$x);else{$I=true;echo
input_hidden(($ck?$ck."[$x]":$x),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$jo){$jo=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($jo?on('submit','uploadProgress',ME."upload=$jo",SESSION_NAME."=$jo"):"");}function
file_input($c,$Uk=""){$hh="max_file_uploads";$ih=ini_get($hh);$nh="upload_max_filesize";$oh=ini_bytes($nh);$Yj=ini_bytes("post_max_size");if($Yj&&$Yj<$oh){$nh="post_max_size";$oh=$Yj;}$ph=ini_get($nh);return(ini_bool("file_uploads")?"<input type='file'$c".on('change','fileChange',(int)$ih,lang(10,"$hh = $ih"),$oh,lang(10,"$nh = $ph")).">$Uk":lang(11));}function
enum_input($V,$c,array$n,$Y,$vd=""){preg_match_all("~".driver()->enumLength."~",$n["length"],$dh);$ck=($n["type"]=="enum"?"val-":"");$wb=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($n["null"]&&$ck?"<label><input type='$V'$c value='null'".($wb?" checked":"")."><i>$vd</i></label>":"");foreach($dh[0]as$X){$X=stripcslashes(idf_unescape($X));$wb=(is_array($Y)?in_array($ck.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$c value='".h($ck.$X)."'".($wb?' checked':'').'>'.h(adminer()->editVal($X,$n)).'</label>';}return$I;}function
input(array$n,$Y,$r,$Qa=false,$go=false,$Bg=""){$B=h(bracket_escape($n["field"]));echo"<td class='function'>";$Bd=driver()->enumLength($n);if($Bd){$n["type"]="enum";$n["length"]=$Bd;}$Ui=($n["type"]=="enum"||$n["type"]=="set");if(is_array($Y)&&!$r&&!$Ui)$r="json";$ng=($r=="json"||preg_match('~^jsonb?$~',$n["full_type"]));if($ng&&$Y!=''&&(JUSH!="pgsql"||$n["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$re=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$re):json_encode_exact(json_decode_exact($Y),$re));}$Tk=($go&&is_identity_always($n));if($Tk&&!$_POST["save"])$r=null;$Je=(isset($_GET["select"])||$Tk?["orig"=>lang(12)]:[])+adminer()->editFunctions($n);$c=" name='fields[$B]".($Ui?"[]":"")."'".($Qa?" autofocus":"");$Ag=($Bg?" aria-labelledby='$Bg'":"");if(!$Ui)$c
.=$Ag;echo
driver()->unconvertFunction($n)." ";$S=$_GET["edit"]?:$_GET["select"];if($n["type"]=="enum")echo
h($Je[""])."<td>".adminer()->editInput($S,$n,$c,$Y);else{$af=(in_array($r,$Je)||isset($Je[$r]));$ne=0;foreach($Je
as$x=>$X){if($x===""||!$X)break;$ne++;}echo(count($Je)>1?"<select name='function[$B]'$Ag".on('change','functionChange').on_help_value('^SQL$').">".optionlist($Je,$r===null||$af?$r:"")."</select>":h(reset($Je)))."<td".($ne&&count($Je)>1?on('input','skipOriginal',$ne):"").">";$Uf=adminer()->editInput($S,$n,$c,$Y);if($Uf!="")echo$Uf;elseif(preg_match('~bool~',$n["type"]))echo"<input type='hidden'$c value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$c value='1'>";elseif($n["type"]=="set")echo
enum_input("checkbox",$c,$n,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($n)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$B'$Ag>";elseif($ng)echo"<textarea$c cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($ln=preg_match('~text|lob|memo~i',$n["type"]))||preg_match("~\n~",$Y)){if($ln&&JUSH!="sqlite")$c
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$c
.=" cols='30' rows='$K'";}echo"<textarea$c>\n".h($Y).'</textarea>';}else{$Un=driver()->types();$Sn=$Un[$n["type"]];$Ga=preg_match('~\[]~',$n["full_type"]);if($Ga)$qh=0;elseif(preg_match('~date|time|year~',$n["type"])){$bk=($n["length"]==""&&JUSH=="pgsql"?6:$n["length"]);$Be=(preg_match('~time~',$n["type"])&&preg_match('~^[1-9]\d*$~',$bk)?$bk+1:0);$qh=($Sn?$Sn+$Be:0);}elseif(!preg_match('~int|vector~',$n["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$n["length"],$A))$qh=(preg_match("~binary~",$n["type"])?2:1)*$A[1]+($A[3]?1:0)+($A[2]&&!$n["unsigned"]?1:0);else$qh=($Sn?$Sn+($n["unsigned"]?0:1):0);echo"<input".((!$af||$r==="")&&preg_match('~^'.int_type().'$~',$n["type"])&&!$Ga?" type='number'":"")." value='".h($Y)."'".($qh?" data-maxlength='$qh'":"").(preg_match('~char|binary~',$n["type"])&&$qh>20?" size='".($qh>99?60:40)."'":"")."$c>";}echo
adminer()->editHint($S,$n,$Y),(count($Je)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$n){$u=bracket_escape($n["field"]);$r=idx($_POST["function"],$u);if($r=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?idf_escape($n["field"]):false);if($r=="NULL")return"NULL";if(is_blob($n)&&ini_bool("file_uploads")){$he=get_file("fields-$u");if(!is_string($he))return
false;return(JUSH=="sql"?"_binary".q($he):driver()->quoteBinary($he));}$Y=idx($_POST["fields"],$u);if($Y===null){if(!isset($_FILES["fields"]["name"][$u]))return
false;$Y="";}if($n["type"]=="enum"||driver()->enumLength($n)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($n["auto_increment"]&&$Y=="")return
null;if($n["type"]=="set")$Y=implode(",",(array)$Y);if($r=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($n,$Y,$r);}function
jump_input(){$Cg=['select'=>lang(13),'insert'=>lang(14),'search'=>(support("table")?lang(15):''),'schema'=>lang(16),'database'=>lang(17),];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".lang(18)."' aria-label='".lang(18)."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Cg
as$x=>$X)$I
.=($X!=""?" data-$x='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".lang(18)."' class='hidden'></span> ";}function
search_tables($G,$Mi=""){$_GET["where"]=[["op"=>$Mi,"val"=>$G]];$Fl="<ul>\n";foreach(table_status('',true)as$S=>$T){$B=adminer()->tableName($T);if(isset($T["Engine"])&&$B!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$jk="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$B</a>";echo"$Fl<li>".($H?$jk:"<p class='error'>$jk: ".adminer()->error())."\n";$Fl="";}}}echo($Fl?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($ln,$am=0){return
on('mouseover','helpMouseover',$ln,$am).on('mouseout','helpMouseout');}function
on_help_value($Mk="",$Sk=""){return
on('mouseover','helpValueMouseover',$Mk,$Sk).on('mouseout','helpMouseout');}function
edit_form($S,array$o,$J,$go,$m='',$G='',$pn=''){$Tm=adminer()->tableName(table_status1($S,true));page_header(($go?lang(20):lang(21)),$m,["select"=>[$S,$Tm]],$Tm);adminer()->editRowPrint($S,$o,$J,$go,$G,$pn);if($J===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$qd=false;$Oo=($go&&!isset($_GET["select"])?where_columns($o):[]);$fc=(count($Oo)!=count($o));if(!$fc)$Oo=[];if(!$o)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Qa=!$_POST;$s=0;foreach($o
as$B=>$n){$xg="label-field-".($s++);echo"<tr".($Oo[$B]?on('change','whereChange'):"")."><th id='$xg'>".adminer()->fieldName($n);$l=idx($_GET["set"],bracket_escape($B));if($l===null){$l=$n["default"];if($n["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$l,$Ok))$l=$Ok[1];if(JUSH=="sql"&&preg_match('~binary~',$n["type"]))$l=bin2hex($l);}$Y=($J!==null?($n["type"]=="set"&&is_array($J[$B])?implode(",",$J[$B]):(is_bool($J[$B])?+$J[$B]:$J[$B])):(!$go&&$n["auto_increment"]?"":(isset($_GET["select"])?false:$l)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$n);if(($go&&!isset($n["privileges"]["update"]))||$n["generated"])echo"<td class='function'><td>".($J===null&&$n["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$n,null));else{$qd=true;$r=($_POST["save"]?idx($_POST["function"],bracket_escape($B),""):($go&&preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$go&&$Y==$n["default"]&&($n["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$r="SQL";if(preg_match("~time~",$n["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_timestamp");}if(preg_match("~date~",$n["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_date");}if($n["type"]=="uuid"&&$Y=="uuid()"){$Y="";$r="uuid";}if($Qa!==false)$Qa=($n["auto_increment"]||$r=="now"||$r=="uuid"?null:true);input($n,$Y,$r,$Qa,$go,$xg);if($Qa)$Qa=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($qd){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$fc){$Rc=($Oo&&($m!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($go?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$Rc".($go?on('click','ajaxForm',lang(27)):"").">\n";}}echo($go?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($Lj,$y){return
str_repeat("$Lj{0,65535}",$y/65535)."$Lj{0,".($y%65535)."}";}function
shorten_utf8($R,$y=80,$Fm="",array$Mj=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$y).")($)?)u",$R,$A))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$y).")($)?)",$R,$A);$y=strlen(isset($A[2])?$A[1]:preg_replace('~\n[^\n]*\z~',"\n",$A[1]));return
highlight_matches($R,$Mj,$y).$Fm.(isset($A[2])?"":"<i>…</i>");}function
highlight_matches($R,array$Mj,$y=null){if($y===null)$y=strlen($R);$I="";$F=0;if($Mj&&@preg_match_all("((?|".implode("|",$Mj)."))su",$R,$dh,PREG_OFFSET_CAPTURE)){foreach($dh[0]as$A){list($ln,$P)=$A;if($ln!=""&&$P<$y){$xd=min($P+strlen($ln),$y);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$xd-$P))."</mark>";$F=$xd;}}}return$I.h(substr($R,$F,$y-$F));}function
icon($vf,$B,$uf,$sn,$c=""){return"<button ".($B?"type='submit' name='$B'":"draggable='true' tabindex='-1'")." title='".h($sn)."' class='icon icon-$vf".($B?"":" jsonly")."'$c><span>$uf</span></button>";}function
copy_icon(){$jc=lang(29);return"<a href='' class='jsonly icon-copy' title='$jc'><span>$jc</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string(')c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
%W0rW!T%9S.2b0rVLW_:Swm8Q4kBHdMZ]%;}cz2zlGp*"V&Vg$KSV=loS)WTa*y/)A993@0`.jTvvoJC>^U+;6cPFd`5?"U~);ldC$*f_]t0I?lxT$Y[Gq!2Z9)`wR^sq
_mlz*Y*@`1#n:|Cxp])~-99)WKVe&ON7YNmF_3VbcpwR)bFw2
Ogo>NHoY5dN)
{"Gp*]t;>K>0L(n%^aAfN$/Kk]oJvVrv4j%g=L`Ak1ZJ4[f$XUREe>>hFOe3>ce%Q_>#mR3&sh:(bPpGS[zsk;."J;eBnc}J$fT.u0__^NT:rN+>^&(;}^qHfD9?vbF0^h,/OQ|gG[HjmF&qBEM:8POvU."0UA$rQuFE-hnJX=ka&j7>LI+^L]hL1q+bxgeDY#.J[M@_uomP&@qRS=}b$vxgMKZuZ[r-ki}"h7NQcxf2)J,4p4$
5#$aay"Qg3/Fsg?8!O.cXW"0RY#B!KvVB:y0B>SG))}S#vwlw6wLp<iF,+x/5-1p<DMs%I#
&>~r]#BJ)iPxX0Z%)f6*;_=NBEWhC`*h[.Tj)>#%_x"8w^1aNR2ti"
2j97bx8Klh1X)`NoFX6=O?LS_;cVaiVzo!pLnB<fcB"7aEIV7Q3Oi5g@OoPaQ]s,N3X|[5D[GZ2Z;O<~FtO`H=Wn.X/<[@fPNNAG_hP#%M6s/[/9s?@%NO8]AORbWuywULW-Qk.<]<Q44`efjLO2hY1"6F<m%7,m!U<=?:`dg70IhYm^+BL.yGh/7Pwql&V+5t*
nF)-G4$S!;({
xj-qB=FeU(GHpj0+uk(K-%"!?u{"zg5<VhU?y&f-8UihU6vZ.WRn|PmnBcdN.h9v,/-?IDPwCLH%ovxQV"7);3~<(^ca?VK,RrK=KWmewr#Y
d,(#BtoA
x^ynqX9oI[E/`<8a<.f"h%Qs8@I==uT0!B8GwZ_g3.fCSiuyDvrrvczIH*bki7Jn*hFn6B<fp6bdrZr&XhV4&j&FkF(s:fEXx9(QqP2N/jm[93knCfl6&pGTA`w2/.,;0#^>:Ac!sZYF2j1,l72YBf#P;M!u7dop>R&%E
d+u%!A}fedkW/#%H$&I/KZaI7S~-njMVI7}PrG&U2.U!Z-O#%6Z]b6u?h
L9*G=f;.+."rt!8[gI[D;-xq//rO-^wmqx~=/Jm&PT:lA$}9JO(`u
$e#*+wa
u0-X{:K0_;WO5fnR@I
6D@6JBA3K;6iby(|^ua]dMo@jK)h[NWYp^^e&/1y,njZ2:9nqK/[2k4TWS5Y>i&aP:;JBU8,,,hy7PoQ[EGk)*yv:)?w[Q70WI"-$CO[NU+mf6b2BR#(h^/0c72IZ3wgiC.V&5/--!jc7_BN&jb9Kd;{"m0e4XO1OO?$?Inv9f"oN"ARB[wVp`
Uk?%>a1VUap4U<M(WuB/6d_fNL(2_EVNp?@lR;+51q7gadeQ,r?XcmqZT<`,Nr.f[uz$YlR%~HB8OYc?-*YQc<:!9]P:o.5rU&:YN1SIw/A63`1=}hQWXgK?;%Drq]3*%XTs?*3>Mp{q;UqbF9?b
GvF;hi6/U=+f_xjh
1-?#Nm/$-E*TQh8C.NI.K=7@j#v:~XFNw,WyNfF(4kGsTNZ5LZaVu3Y+@Ofp`WIET8#/}CP$Sh6!B5s%8I;m|XqkZW]G6e1v:o|xiFlTwXeO8f1Pd<R9nwhEWs*gfZfc:Km#?*U1=H*VGTy(`)97leA=.#H=X&|oRaABCB34E]v#B/|kIY(5{ERo4Hgx(&V?d(6Hn8!lD!U@E
{[ZB&OlN^[mOA1ts0g)WSY;@tYH<8ICaY<HfaqtGzH"C]!HNI&w350b8:Emvv[RWY?5,NK$p|
{8m;AFKZxgAu36y$`5q$C4A.*M0lA"Np(%WRUD02IlAbH83*(fn&fpW-V@CO!)6[(Ixqz9GMkVF([5D>O3e>lPs_BC0QNo]%o.&i*5Vd}-Lox^gXc&@t<m$$jr5_(E9>(.d,CqY_^XQD9YF3.szutTUySPX;|%*&0D~y0k6igmX;#
5V~.CJ)K0?m!!.x&qt4,qetI$5#]
RbcDJR7?[zauG~=A<g-C6["*<wKn!IRxEuUNxE=q=9EZw3_W>y6Q;~Dn-lXNdXn)IW(YY8(O9Ob%@ytY6@T>uL"B
QW*XQL<A?[@T)":5YOeSH5JC"d=Sc22dcI3Nf+_!1Hn:|QPIjpfk#&60@o,8H)J9L5]4kQ5
r9oT5QRFqU&mLUyF]x(Bk/WS)P}W?O:70YB0cVN03<I5YmsTgE?>MU(Uw1"-k/$_IjGnZEA!U*HNgJ!mrr6,)U&C?XXAj!sN*n[_*xI/_BZn+nb3#W4r/lv1&ZkqA.5+xJAJmnd>ayfR$N{[kZ;,3XPsL`6SZ2vRqgRHw&(/~f-7`@Zq6#}!.gyZ1a%]&J9#b-)93Cd;f3pq
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[6dB7D^6;]XT&?h_,%LD:Phu`mgPzY1JcYhArv*fb]Sr:VWd8[|a%&-0P4K2vK40+_/,wd+F3HEkosKyU"&P/^SqvIz%<6Uf*3
]tHqD[J!%sm}o"+-KdGXV?ukas2,
`*:6,(p)XuS&9@P(KPb`zT294`.m-H:U2K%cmLCO=,}k+;#PPZjxgGC7PtEeA>E%hXSS5fsbG>,_ue]&?5h)DjDh5X6C@bo3~)t+VXWQDz$rMIty+I4Kt
krnn]]&y(q,nkW;G@lsxI,jkL@6nC7_^Aq~R,vMlWxa`{B}W;c4%1S"w9]ntWW_x#+dc}q&9inrwVWLK4l%x_x
s$g$/FtW_pU~qKMBU@x=y1+Y4*g%,*
/r_>e.X[K73XGl?l&lkhCt9Jy9c78a6TiyFh1LZ].s]x@N%*3X|(",svVjLUfHDt:BjR:L#3CrO<Z(K4z.cjYH-<!d!@:nSLrN#qlM6iGw}uyz(xAMzX65xJVcf4v]:kT-{UJ(oTT@"DMC<$3cZm
t.5gWx_nM$r:$6c
f
0X>;u95J!2x_!?)Q]Np?7<qs7O?YTvnmR*JJc(m]$GpJvlBzH>;g@M7=6=<W
6I1W`6M[Hw"srb3X:iN?5epjyf_%+ESr-$l9Z4FUGnX
tCV9iR3p/;6ul;Priq^vgCC2,Qn6l6wA0Jk$]p!OHI<g]E
`+9*@.=./U_UBTu^Pv[1[~x?k}hY5}fBbZy)-O-QbWtNfvFSK{%g$ttOv>cawz)4LToduY=OrM[5rF.q.7V?,!H)<:L:5Z0x&u&DMfh^b)_a87YK.p
duqJt6f-^vXt<L6cpLjm"i.],[,,cpG^[^64`-"w}csG@Ds@1vmh%w>x[7fpg@:_"(~)mKL
uigF.v3;3K$JT9XKHXJ!7^^Tk&r
5Gy+L).1XNYO&?,d^#+5]4TN2[qq^ZkM41X=gH%Ou$D12m(VN/}Dy?SMt$:71TxRp->8LcfSxGY#8yPr%"d8/I8XWj~29Z(F8Lu%Nf46YB
y`B&?h&qeOMv`e>>h.K7cx(Tf_C?fck5Pt_5ARa`Lr?ZHyed
wQY$@UAfga.N?wjF22wd=jN)7iX`BuEHkw~P#H$Maml%u2ahZNEH-W|w;]atZ:4pm*Y7NW[D@YTZMwv0c=?FeXSOJ)Sd7&NuTq(F&(up80hRa+N@vz&TJq&
~L:+I$Z^IXmD4.E2IqKoZiCGm`*o]>Dfsr]"/W<N-^.U9N+68MBK0@fE4u[Oa_NZ|V5Q6CAS+u^UT9eWU
7[
%64T^BV$A%Ywjg8~_&,6t!VZTsTzN]a;TlVw>z5m&;aP)jY.ot6kN-H:?P!:w~!iP[B{Unarmjc
qfd3[jJbr4BUXEt5b>H@u`yN_0[
&CV[ITfBR.f."5R_qB30hW?)B3G`e0WWgGw/X
$4^42fIEG#)!>X9

/)c`VsG`0blT.?L19,`MM+^s,p*p#J0#sFt&:fW[{&
s0m7Vo-"eLc%^3c}Rg$!C~e+$&+URN%C`GvWePtT6wp<@nI"08:81c`4wo&9dLxhUW62q,
A;lZI+cA3g
74(XVHs+
>A-G!7ifVtM#E-hHl%z"<0LZ.ABB)l7%r`>E%2_S?^mL;]WxRKpP:(P^f-,evm_<qxngtTSY@)2tkm9rDiGMSmvb<3i"R1Q#l59,`H2P<7w44R!`WVD@]sHX8Ss@HJM6Rde*Q`S1?4}:&I|=:W-;pD9LO772T++Qwb"(Hkbv7
=+qTHoC+CNXaYNgPgATCCluP]NndkjA?<dy"7JY4x+~d:M;Oft&-[K)v5n8EAB&vye^ispUi.
f]3&8<Kl~&K4a@.*X28$=UTP$#RV,+*PRr%e*Th=$Mtd/>$:+C+Eqh@MeiLmv6uLg
G9/WXl40ArC2.7*MUb$rQX$9e>.A
%r-9a{A9#;O*]m:[4q*/b%%|Ew7?Hm(cr/%&/tZ?D[Rb/lTX[,$(<("(/Ul_[j@_A8Th#@4Df%UIBAq-CPx)W.,ONDqX&fq(s[;/R~8Ui<`rXzrpBOIVH1Xzm8SNaub_E!`q%-9N
7j
+Gy=J_MiAH9p"ySZ<+rs=uA0a
HBQ~+T?OW^`@Jj+.1l4M`LUNF0Aa6ZX.WQRMqzYEJn^j6>kp_m6Dnl
um9Mml^0})p(Z9e/zk"XK9rM-N*:)PVZkBT*b4b95bL->.&J~._4Mr
,see#Fn-s}3BN<FMBmvndTjw!YJ7:?![H&r|]NZA3QXd]tH{QXs_^:in;NAKCs3t,C%m!J1,h@yH=X%mUu%tL}nmxd');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('#OsbOb3V?!K0U*,j#-4P2Bz+35Y(O]|GIGFDsyf"RV_CWG&(<hG7poe1|](vZ=6gKb*-e*bfu`XNvNZUFTxP<kqOjr%%43Ge]*BE&fsS#$XGQs=jy?$Jqw)[=$pZs!#`BwhTS`Hx]c/
gWB0SBBXi)^FyF(MQLF,

CntAU.ADCkT^/<4hx@Sg^
Q:{DP1JO0$3OTgwkiNq>)k;xr&Qh*bS(@Bze[?PjZu!*h&UmI7<lxWc9)SaQvxR#;%$<pQAd+6,HWq@]vu3^lY1Y-Ns9y3L5H!=QP`I(rW5Hmx2spr4^XPbOa]@XKH,y^@Lq?=.-z7}qzeIF=B7yM-[7f*y?wDLK<WkFEA"t,#vW6>r<#Kf"]LY,kcXWxcX43
Ass`W9ARbvKD)]-@s[:$!rwYav_$?oR*(xrD_R;EA_gOpnVg]m(S7@|g#&qK8`wv8>Ve+uJAe<BCTZ=x251_N$KrVP!Q@9e&?&z={f4CNVgErN_i?URd=Xht|Qr-%P%uCSWYu<D86`]A3;1;d$x"Gm))J17Q
ZpWmu{G[:S:^$855HJcKZKE;S1-dlyr~:<jt
vN|yIqN`"?)$N>~l|SM3|;g7*iHMqkDXK,u=-Hto:2;IM[pN!44bS5#B},0<$3}je*,c@B7eav8x71@N{#iT(Z;#k)kUdlPj<1JMoyDm5@QZU5N:f5nPG96r~P]]M=:)mv=gMBhrpK&S2geLF@mf&uke2lkXlf8RiG~[JJkKov&yU$W
^-NPh_0Dd/,;3Lh5Xqqi+oH&|*hdQ%wk_U3(QJAG!:|Lxc<M4!tXBPGbzHyeN$$4U![h!BOH|/uZL0S@0?`M=qbV;Bk,}@3+n@Eq"FY;GKX`tx."s9E7uY,[6Rh;.v
(<8kBLH"Ke-/4^wv
dI2k`b#;@i+L}<oMML3kc
T*|N]?c(A]J!zj7Z6v?+[v"xR^qVr&HXOk_>=2=n10?w,o5J{Y;tk.Fnt^[!s$xmrAHN.V+S6?wVou8,Nt:OJ3#T6');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('-`KbGmTZ51pK,ikUFUK"H:3G}`UZT$]n0n$n:
;[?m]5]ag2W:z>"T,"/:NQ^_bgD2QY.u|a}GIo!>O4Nmc%L@37=MRHU5kUT9og*!t-m[X1*?D]LX~s^jR^?scugMjER0a)`q*23Jdr)QvBn`mm2QMB^Q;rp*550b-X=.iN$K!]j^BS7[8fQF+HbD"u3=>o}vJxJu@7{r6stT<j{"dMey&qhF=s*J(=!#8Xv]Ay^ZGo$69g!k61Eil9|=~c`r-v]=Q_V6%[>7|q;TW@(lgVKM/*Ke&q%nfguIWdn676qvQAKVfj2YDWcIJ1#UNiI=8e#CzF3pxhF,PDh>`g3l_1$8SuP?"%
ku5SK1Hn3K:T[1bIV}!Nh/0He;7f.quT<NX-WZX2_7*bJ^HwX#qg-N1@:E//EQ"Fl:#?K>pZS3InUFtRwXTjXD`weJBc8bm.@]<E[fhD%d?5vH,tVCHb!HIy
eXHmJ;Yb}`-hIKp[en/eJ@/Zd
&-(f*ckW!Avq7_gv[yfg7ew%_`T;WJ#M6kDS
U*?%)b;,X#i^q#X{W[&351bxWhkxhq3D5/m
_XMzXki$qEw_HC[Hqbq,4c[`x`KqM{5lZOFV/7M&]0PF2aq"&MBfREu>&lq.0=KM:fMcD81_q9c]w;#mZX=BeJ[u#(+#G75
6_Xn[fMVsSmx)W5G0k,1yJaG]k+o+
+(f$h[9cQu6BlJ6UkeI~bvqwBtYl#"7JX$Xd:T`QW&BBH-((bK+6i4F6aqOoBGSr8J/kc;_u=^
kw~oj
X.;x-:p:KoPiIUWd|Q3Z}aFrW7ZpD547jkGFS
wL6@e$If<q<Ko3hAps<X$FelCw7)<E!eHXfJdDaZy4cQ-4Y#r_YGWixM/!ecgJ}_eP`;")-CYobyi4|Bn.3r8-o93,%y5CEsP[z$y@HyP7BB_SAM#cXxYH)k!]4;7(6,Y>L74KmkUB8h"vRG8_H#rRCkq,BZt/pxuEKRUU2/7n6q"Kp+Nu~:#H]djC$`F]gjyjk03wILJRgU_RB*R4r>jK4_4;fJL%zHx?1_BB*^R+oy#/d(,xcp7#u;3Z7!zYQ2AMEBN)E?;^/dVCcx9?G@6
R3ubk@wBtjZGF%a4LmcLTit:P;JcO*yH)AR&%K<X6Nv;/>{2fp5g[Nnb[3REgu.8S(WU>Y9SG>t;z-4Y[*UWTK7>kh2?dNXO?2TRRenM+RF+@Z?@q6]?)0=z)av/xM>@&$ZCU9oCXQbm.EevY622:"#vZXaXUn7z"8k9H#Y,4$Qq"Xb!5:Ggj]~2__0mAVk`->8B><:3zrQhO`w[fz%xxwmy*t~3a4Q.Y^d4oSyr$Jc2OCucG]WR,%^<J--K+/XA
=Y6I6Qcfcp?.X@p)q::Nj}U"E?yS)~)4/eNmI[6/a$RlRO7qY<H#;aAwJSer@g
)0!BzZ"8f(,bbqf$&9t%&Wd,b84?D[7&DL/cz#`??49y3*0JJ3@L$K+#9_vMedgKzt8uJnUSIl0eWPd6|w9J
8
!8o$Px9
3tJMIl20`
YP8g3hN#+h%CRE2&wLiK#SBhKvEU<__rGOm8Y@lzwEp3)wsZa/+g#fWbjWGG$+&Z`e#1lK6Md-V&L_eDr,Nkr
=g:UX-TlSLUc>q5t[*iC"/iO[l(~F6Gl;!aRozZg1>"MIcRiCmZ1ba?^+g8-1t^rs;ngU{vGXjj/HU/NeD"Ps}+=6[YM<G
~_/+cKe*NxwDN=^<cx,FoWI>1qoj{,g3UVQ,qIfg#s0v?Q<44=_P2#]i7`8nRRlNDQ8q-$8qwp0;Rn&8}3FC09^1(q;?t$OT(7/nMp_1U=(sl$["i/$o4>>m67@$.haSZc%-{hd<?S;KFr_)+]t59G[c+9*1l?(i,yPqL.72XiWl+k3Wlo=%(&oAu
l[7
get]e#`+IAU;}Bn$+3t]OLGGM6%,>I]Txx&MIut/RN&w43T6+mYNcX#Ja@<&$-x6p7`?=gjg|1vs*WuL4@[v<hI--;x=~&U
aT3DoQl#Cy._A#)m#nbAo"zijx!dh*hZ7--<yi%_lJDteP8.i,![0jO*yxMEMe+pmGwm-V5J?upo/g,jWmmPp/hcQ/9=my?O%]6ZY.6Z:MM]iAF`W1&E`K>,"w}8X97_R?96(rk!WFCr&A|+-]pWK:evA;ZcdD|b~j^Y;Q!Ee"+5Mj>tBv<$(N2m!tOT&d7^998H.j@$]cV7qv&)|.69:ku/w9pJ,IH0~tOA]dylR(i(,SZj}T}gl[#EYM)h4tC,qU_VSwp,RXQqH)F!MC3bBA|Z/.Rvk7d8SQMmdTO9}Ah$h&C#48+"nU%<1V,J%"(BkRL^FvY4+vK3}?Va:67.*vb;phR:1P"VAsAMO!dZ+v1MdQ@[2Yf#-xMcG/7Xh/:S8t2inMm!=bA#vyf_Tu[@vf%e$Dx&;q8?CtN"F4uIX.L@X-HYzN<`{ugQXN+,V`%gx-](pRh#I$XEof&`4W`=zbAGAM`0&pr4qYFbu;6S7)YRODry[M|B:"jxUm44{Lz+Cdx<U;Oo+Tps?jN%lB2?*&B.XV?jvHEbhP]i83}$0]s[mO?U{wL+]5X,
8}bG!HjoHGF*Z<we1R<p4kE_2Fv:4x*wNr7B4cQ_5DjEWz-+V5<wS`Y@$xrPrSBzmiqS
OPm,T(.I1bIEl#J]6v-&x1/r^)C3:NmoIUb.F6Qsc/to2(m2/anXDDTmT=7!T4zR[q}"cmBl%`OeybN[0f"#PFF^~N(ZoA#ZLHb!CHMf&NB526uJ;tUp1t=F=XXsmmq:9%H]^QfL`iL.GU`n%"[k+].UwFX4eczX1OlQl()*y9"L8]!Q,g9Qb=7>t05^H@Q`dTA#)i1Yy>8h^PT)Yoq/O%I?lS)RFKK87;G"R-F5[9+gg;tyEY/C+=x3mr.VN.h40E-q?(pO>K;pI"S<-$;Rgk,lXpeKhn5&Q@G.S1W+@C,TxpIgS7}u9&0.T<TsgL}+{cU/I1Z,w@t?x!~vVA-&:#Z/P*gvVgZ<5:3uA<}-2_/f+L+JR^F)vE/<euC`ovP_!v"Ekt(d=Y?"3A?$kn?-`tJJmC&hgG#1Lg}Gs-!"!d=-}E
6j#wB(1B!e
eam[m5i7_O6VV`Ze}?cPt%"Q@:$
VW3j$qXO.9.26Xi=^x&<
)aE%BcnZ.m7k6rRv`nnJ0V6e/R<}Xc4Yu:PQ!KDsag2n_fq_Ks//
~]|;"CVpWq[J
EJ-tJtCI<fIXX!k(;5s=5)[R,*fUUwXpa8QZfltE7Y.Gi5
=m?.{-,qX_S>i]*&7<aIdT}WDvfsAGL3@!]>HP(h6fq94Le!s8?"*7{*sgKU5f;LY0v2BhomJo%]i(}89a)6F^b+vfrjGn6MbW>P&Ct:~n
"(SW9_xkE9S>(wp)(`hIynmGC6K]4B>GDMZRZlZ{!b8>uS;w?W!gIMsnU&oYNVOmIH8o(::5N+nq
iZJP.3&A48][Y[/wo^877^i^}wrt%>xY$^|PY?_,aD_F5R,$B`=Xp;W*QxwClE+rZ]{K>c5V<GoFhOAg]]}JIt|>z7~UwFr2(RbQ3#
>i^8%P=y:Bg&@Od2QEWM(pNgNznWi+"0U^!yN+00IcO4JKWDV<qDDo^Ob*i}rNUO$?1B63pjEUI;j`*5lY.n(;S&[Pvex<A-7|^Ry
Eb$G66hF!Lz#fMynU*z!b]H2D8*wrRQWWoF=E_G),Pl#KUMdekSK7lUZyXv@OHxxL_ye:iy^P*UsRZ*p[97pY|8UwzSk=pkwV?Dtltg~t;<4X_k!o;8huoVM!{O
$1-kT+ky@m(cM9UUbQ9r:x4^(Sa#32sdmCV1hK6aZC06ohBdR^9Z,$JC5%fm4cp($PxA/*eQ>(eU!j*O/RSsq$=R0e)~7SoT[$VV#5W{6ZxH`T(z,f>8n6HfQX/<YWo&O2,7F?bCUgQm`Q7a1mB-d]W;>uA$gnoSZT&_DPnhh0nlltbZc6ZZ4@?rHBCu;VFX5*M!/(2")_@jeM3hQJq$Ra3[!~cg*@*S3tpn>&hmP#2Ip6B4
v@%#t&=aq$q]84txyJ,x=K05)6xyzXAo>,*U>FPlz@Xhuv}q@?NE
YiDcOp7d(d7p<hmb97dBx<&V.4mH+V(,o[F@W^5NDg16xk#rJDo3taw#Y>!*B"p69&gWKl5x+A6&5&,QCOjg)$J(Q4k3iLOcV#38f<*c!%kPDi;JuPY9>ZSUip6;-_5AeRi}R-(YL}T)rF"mpn&sUxsrnqdCVE3QiBa$YOo5*1td1m%?ui*#J$`:P&dfsss7)3lzH>Q|NT>"]00w^-f)X.<l8V-:xHgBt!o0WcS7P3J,(_dYho=rnb2yOG5iF
)VW(F]Hj*K8Xm)kC<Oa<omOXt!&IroVt>SO^l)G+99j2kjUB]_6,Ar/x"{;@=ZP#JC
?;-!%fgLm<]c6gHd+sI5p*
7,K^I43)8^L=e+sIjXK?o@too
4}p}QtD/-yB*w4UV0l3!"0]J54FfSk[BXBK^87/(9$J2GM:b_/v2Rq-M?Yd?3"9p9+NHG:,q=&e"7LJK/qT@$aNndGgU7H!VEbRg4a2
ArP8l6ROBMaN,~.F3{=-cU5TMn*A_n^Dk;p@:kWf
3fZ=7P*VS=UgtNJ^o(L9b!js;%b=p4l?EY<5#rf!C&Nbgc;->pT/Oy/mA,
Z{+4FR"-h->AVhcXtaZCm/w5Pw"<v~Rr726;+#>p$U9IPrTr^g_v#J[nSwf*Tye
gL.oMOrA^AGOoA%H%V530Y.5BGaIR=Flg0-9b]9w`|V*7)5yh0,VyC5{/DZ.k"QqWr`,<.ak-zK"oCm4J"EYF^`YK_2=ur8t801x<*^khL>daEP2i|tdT-(W*7.gt{D>U},RLgyKm&I1mA9A)qoM7qRe#Co)Wyua1**tM/.Lq8Z)O4md@$V|M@<Ndb8_-ALv[py,tbi;uJkf`Btl(8rl2wgH9IL=@e,Wdim=!sP=UtkGSf,[F4?SQt;<-o=l&jf5u<h;8{V0)PYj:C;<st?c?pD#O-LC$ClZ0_*8v6yMDt,8R?;8L<A*6,9dgf^Mm5!aj"<4;:D{!t+kEIVSG1d-K5aVg*O&)]t;0NI[&ds.>5L&&=Nce{ex?fLSk:Tt!xE3e7/3hsxaazB4-93~Dly;@lc=XLD]D7a,:cE|7UmK?JLFTz&_0wP>@hN"<^H/EZtOtRvTJY3uJ/p)YdI(NCglRc*5OLb&4i8X.e!r,or-cks;9<O_0"@$.40|a7xRN03C4,Q6=0])/KMA?A*>=?o8@SuabaXO
W7vM|lLd4BN:(^%uxi:kYA-OgX8cDZry&Ut4/DXO2rtS2c+JSAM<#RFZ[7g4=eA3koC:Ui[G)`r
|77W~uJ?m3`"+xO44"|IG_.)e7OCsJ4H.pnjW$|%a#km=JR9^&Ibc@E*i&2y3J@2"Ag@e3$F|Z{EZhzQ9oDr.BeEW<c8{RyK_6<A.mAmCo!Ri@7)@b@*Wm[[s,~A41/:ly*C+)AFTtNmusf%.6FvD(@A{-K;Zp;ZpUZz(pv$Ti(ZqBS`6oFa%WB^Dud?fXBvqT
tGimmO`N!!pqpkb##Z@]n]2U?M-k
$L[jE&}wQC_5[C1`*r&W"`+a&^;uty2s/c45@10!3+?;[k#oNPg1(`Wn*nWNbTpt[,`rQ4bW@&b*;S>.nmLL(I?CIP}W7]~a<pQmjqlrgCEWUhM#np@aF+_K7tc_SSawFgu[Pw1(?
T=gu+EU1<deb)4~q0)vG9Y-4?Wv6SIh=ps-yZ]P%oTJ&rj)pG%+^$KB!GyVD
-O7@;;5l>5-q)]hY+:"x0;c-BnvNT>Zc-p+qqJ"d"EQuNeB{B>mx.6yZ%~=6T$uJl)+esYTQa+9=iGBcPO2,K{PGh@<me_N=wAAD2A9s0!]m4N<x)KZVb0/|pbU
d.s~BHURfJZ6W&8nux
,4BJao-WecCZ0R8nnq|Q?Wi=O-)b`m7gK37,&++uO
IDy_34Dp9/kAdQEZGp-Yc&993,71hinEoQCH)o@11?XGfE9e|RK,}Lshv$bhh.;>B34@^
gIM&z&upKY>Vz4)!gX5*:#=.|2BFc9JXkU1#[bWla30ETd&YL3X!xO?A~r/0@krlD
u]?]}?LT3nwU-@iAc>%GU&?BvNhtr,TAlZ_x:]L#?s>TTOs5q5e:Z%yr62fKxl~q?]zYWvd7hK5w
%AO_HeYfi3niYtkjsh1Dc.D8N$wu0RB>Sk.e8+^Mqh]Af,/-*yBB$$(4EsGj.=pMmk$HJBK%*`$"^@9OR.533$X_e$[gj9!4uG_PY>Ilerst?mbk6+B4a?N8]7*7WMc]tb?K$hyW74"QPHV!mLa:<{ujA:G<+/[oya]d!^fKxZ&z;)>
xap<dt9i^w1HbXa9@4&@3jc*yNDQ(X65;Xe8lC(3G6w@>!%bhthM#Vuwv:Xsr,4V@%w{j+#VrXqg=H8>b$v-Pu(2&xRYq8LFP?r2!ix2$(JHsX*#2I>Uh5DKO1AQu/rr!#&%a8m^#)f2o:uhwag1su/W0&Ju^0L0S{4"m+A#B!SPOdN7@}:G=y#EKeQP5#)uXJe`m=)ys`9]<_k7wjS*8Jt&6.#O<bVQ&2CK&!W<wJ7q72F5rPe<3`+VeHIqOPvu"gWnihQF?]:>1r7t@oP"),f~Bli5#`$+YiO9GEb0OQWycO!&PLD1%j23ZxX9,Ro!0BHA9|O8(m_:asW6^~Gtj&S:wkgSv1i!EGXUjM.ElC8@DS(n>H
2#"Fc^l)AuGlapS4odU$^&hy!FiHl`Q]U1qiM-c*XK&F4Oq/{=uqJqL->_
bffo"!`6$L"4c@-i9Ja7()#G3cOIBVOo^fsW=^,y!O4k]tS8.m$XwP=Dq~CRkR_]S->0`G2~)UcD"|e3d^4bTQ6LGmOgJ/NnHhLY2)2`y9+>D2@m9pR4mW=mE)xb8fu;E!1,
a(Cj{22N&7!ETZt_+N-$`kS%,)Lnx[z5IB&qFS1Ib3f6;4TXGb+>&IPSXF`NAj/bxo44&C;BNGaH&*},@p8lZhfZvX@GL9La&H
R;La4UMS.rRTHn$CyrZ0?{+3a6A2]F"DfNuiD;wmKHD_T{%cu[oO,G6?,sSQRVq/9WQp#3:)doO]shyM"n,<-Hr
Ji+LG]c**b^v$T3g&m3>+hRjOO&g/a.4_;D0Ih!pu#I8iQjaM4W>GIv,ce)<Y.w|m`1+C78TR<wUQ{=NvDg!Gd%
gVB8Z2kp%xR{O9pI!)c-mqA,A<7Y+q5J@Q+LT;MJ,8)%6)rf$4%X)<+7IaoxnG1SkivCGTY>Lrw<<ai`-kDAok`m!/U}0^gp"1`F2Q[&P7PU6q6HBj6@0eJeH!HH$A-zs)p
?t>55USYM|0^:V
?10,{v#^PQIu,Iykag]&u-DHnJM>]*@T!_<7EG)EH$Bv^C#T2WldE?^KaF1Zm^iU.Ao*d#<=/#QT`L^o41a%HMX0f0=#%tCNSyf&y3PxQ+jc`(qPZ5EiwiEaLUCO*4f_baKROx_(&;#E#J4nZ]Cm[_"0.:Xw>,)(!j8)y&0$Y[7KQG?6dCE:19TPiY&wB@`
kdtYzy7
&SRG8[ymhwdKNX$F|=9lMMmv$o_)}3`0}R%<N%J)(p&NimZG>tAG~OGpuRWW.o?<NNkE.$f%yg(y
ipgDhx=glV)ZG)K`1?13)g`R"o({;~(~^~BLJXddP]ATH"c1=QDjTZ/KrXyPb!&|VB-}Xsvv&^fl^idvyqRY>u>T1FetjMrt@S
4SPKSRq4&d8JSWC
3-~LV<6j<Cg%Gv
bv0(VM)OOrB@F%"*$JCha02Bo>SmKz-t"H;5/*_0OSj@SD@QU%)/YM6D-959vO2"L0)oR#W+G9(tMLG8:8b;ly<6^C6A0gn:4nsUKE)Atry5TV]Q$RQi]]=)n
;BaE+9%+24K@d/(N(wvy1
8vawM!Q:Ogyia-`kd9XyYX>L-lO?eir~)O!b6I"-smg*?c]nQwAQZ/"`-7h-t91_!_9M-;*;.p`^Z}V]YyE}u3<bG1v6=Hw-KM";0cV
g.7Y9vn7r/HR+}qbSq.1p(Xy)^5SX(36_iMqrg7aD(ZU"^+#"a?1Qf:vjQwq>r0MB]0vLu?i!L$LQ{PQ8BXYCaH1NDtGQmCbUcifBkLZ@im6$}.1.(kq%gae()10eAt!?H^*.t5o%@C!#"(c@|rWE`KrKCiWt-5?S)>r8Omn!;Bw4N1js%cfJdp[_uIG)j^Zit+lWO#"^RiC4q!oop`Ht{ID2GG
b-"Dx0q<*fDshXw@@@uYFNXRpq&_P2H<H|pa.)R[DXPT^#mU>y/{`]x]bH?*%M5m2<+GFme@Ef2NFa8$).5^H-8eOi,;9`LIk2u{:|@ABc;QL!<V"bjq/+=[Pq[Q@KGYl+`mH=38CC4_@E
]1.-
NHa-kINV9XEOCVgT)W-DXFynX}K)iAq/+xZ"XP3Y>;rB`:B;L./g3uZ`Bo(zFR[C>)Pb@~bkJD]I_H8Q"~`yO_i7
%46/_AMl%VcX00LuEX/(.g(bol/+YPQrk7X1N28fKF>*>4%aEG]H0MlwH.ZJK]O6d.<g45Q^&XV,%*O2VED<YJCe55U!=nx^7361!%s*VV&"5aZ3iGP-H-.s/Qdpxeme8+.qzrKLPoj=,]l!,0OZBWr2$jfh{X?H9f:V!wmIER0l:q4B;k-T8l
ot9KE5"K#54Rg6x2D~D1F0VFtz8Y5n0v]7QM$8gG+-p:9u/B2ky/7_p`WrXTB55/:|Yehq8MGIbZgXy<g"F9GHR85r1Za:w@u[a[MO1Ga=EkZnL/D*<0v8L[@/aHru+n5Zm-21u}<aa%xA[D`nAPjVx_J->ZN)ZCl{3rybC]dF
iKWP`Pmiumlr-C][p]%t-Lzsey=VzhtXS&?ZVk_FCmQ;nod9r4KpX:cdn,mHO]y_}`i(OVZn*22Zb7T0e]=x^a$6q)UBgZ,EzbCG
xjw!i!HgX.-5Z$j-?/xyysvf=%]<j/boYKAcE5G%*Q1p.[?G`R7;ZzWV?;A*2hl":1PQ/=kJJ0NPIFRCm_8lKS,;CD7`z!6EW[lsuxw;gnG4B~/](N!3bz
1oa#)IHWTM:
Vb&F^dON]+B"Cu@:O_zaP@B3$TYP8#)FA=Yq$^NLrs.C
I~wlw7N(Y,%I^<vog0lcB^hXJ}Iwm^%^]uVXZPcr6btolW^a"&c+#)o{A`_RLQoV"Pi0%i5:!ioMv.U&jjE7CsKKQ_#wD[1IU>P#={"W6)[:M@*t=ODJ3vkKX_uDB?6"Wb+(F<%k#-,gyV;r86Po:~,E+p:ISBZiGmnY:!KhOQ
y,&!"UTWT=+BRvYLosXqqrV
mtk=U84csh)SHm
X-XKKNjCYZb#R$egJ4T6
kj.9LcxP+=wFzAV
RTlfr6Xugp{*ro]>eIz$x]k4<kKxs_9Ziz!n-5C;Y!"3hb]r5#~!jHH.DQB(=PDI_;[1Y*{p@W(l!x7opezt-Y"3*>kK=^Gy11"LQ@,yh
2c+<4n&WcIqbV/jW>W~1_3_JxBd]u?Hp|5wN]m~3Yfs&LME@F3gkt`7@]Y.j:Z}-1Y0)Nce$qMCP/0o_]<>YKqC%?bJF2LP$fI&^t*XX%Ly!1quRR*2
%9e4u&?CJ%V+V3jb1Ylu&]yG
;Yv!ns4s3@a7i%EACd**2M1`<A6DA3m``q_M!hTw1a[xG91kb)6<FC&+.6;C`{DJt9MSe?GT*]*#j0yy_WPyY}cq8dX(DteE,cN>GHA+%vqSk)G~EV&v^8LEn$@?F~i%Z[Bh"9h:KIQwe1h?1AF}Vo2gJ|P3UR-5gaB.sQuWAk)M&*B]OJU|?I3_Dr*S$H[>J|)M<@q9KaSli{F89U"xe_mO6.b&k6e<`sk=b=(qMkZV$4Cc"El)k|OQ<h-C-C8|`XtD0xc"_2`@L[U7$h5G%2/d@QhV&?3`*DyN6I;#;B2]J}By:fFZRE-WU}?0_f@aR*?-J?)jI`cxBfyf;|o@x%UG*c#/vP/9YD>o&r(2*;aiM9qbZQ$,s?!nv:<aQ-q2Tvaeq7)(6l0a/*xZO{8yhRx5w!R!`xrn?@e?-goi0YV-"<99366l[V
+d<b}.
CM#Z0+,G8,F>P<m/fViT&$ptxe7&GUd`!-a^wY-=+N]wvLVlS<[D?*SU7mxGSv!2)*OGfS0>@^Nm.49}slxtqlsTn-r1=7nNVyCjT}>Un"Uv$C5KFIX=QnDcLCNd2r>z+r]xDO(#&)$K(LAR7yx+9Vq1G9:_y?Xl03kp@&8s;_OG-
-@_+R?86q"9UBGT6#5#P?N+D3/gm++bw,#=wLqWaH#stoplOc6wEO!f0$
0.u_/7`),Cm}ePy%Q7fr(hm{Ce@Uf3JIl{VR#=KB48bg61:Sgo$<`$F`OVA%-ovPSc3r<TT8Ao,.Dp)6hCGF=@)=+23YS|`0&VhuR&CP8_RbrN2EsNHp4Zh6ur&1YNh:74;qwTppe|?NMM%x`*Z8w%C.dz-8J^(|-&p*3c
N;|G6e6D;vd_U:ENr=p0eQkS9w7<:6:fR#=11Jn/:5J/oM9ZSIFOIKv:mPVKF3:6_p4%|0<%Ow.D7WSvgjko~`J-g-^K^Hy@*);SZ%M&"xaUtZnyjZ9y47>dfQ;F>l&_X+QQf#Wi=Y941i.>eW;cLeSC$j{QU1Y&=kk-/DdT36q7NO[R@7iXS3u<6<o_}<]!a2r._S4PBk@-_f&9/..V"l%%r%U*`5&Xgk*BT#8#9?)AK]`:VO.P;5hFT:m_ZqZ^[5:DIoRoxO_.lc>PF21?!h6);)kt.:[]~4T@i%f%d:rXm2}bG[tZY5+c.#.<sGdm1SUJ("V?#%&O$Uta26oP$o.Jjr!pS"D-ZEn*pE{5BJiAY3`4L?10lhqlhR//Dm~(PG-;aw^<M-6az0;&pm73_HmmO6e0;,!:vp]*/=C_1e][Sps:jqIY%lqdY+,0tju;ViAl6cqN2xH1qHBKty"nR2LYnAGDbH?*z-1fgWA!k*;cI/U-5n0[/N9ReFtwgDkb(Ikw](7bYHV+c^4gQy4V#Ks*DOsiP?JJqD`ly:qkWy)lML}bHICGEu6QkUJc/#+]L9#lB>`!44dmp4U2+<e_E4v^`_nYAi3^r=H!wHY^Xc,3DYs=hb38;:p@k<jJg4kaAH:qu+T/7no5v3uSNf9-vc1=ck]c-Z@.ORvl,2EJ=YyJ_sz;(u;A*qn<&p5`x*rM8;H:"c=g~X9u3X-.CaL
Ef>^3)3#2%*pU8nUFbp^zdu!`(@iX``l}CP.N+Tu=CF-+TD%4+g/3H^==!}C|qY23@zio/*q.bDCr5!sRv$8Sv)=[,M"oI[`!)I.idHw>d@)10mNJo:M2e//hH?:Wa~Pgho?
.+C|f7T7wm3UtUrVgQP&)-P3EWA1R{ZDL1-|XEsx0o?&esP`d&e^G_7S%"o[%>Ic4l=+Yi
qR"=1+TGc!SIcQX#VN{1$5xpqPF;ImcEjo5aFP
N6M[o05o_6U]MsB=PU9;o9rns&2]Fnirb6TB:4-zQNJ1Q?7$]YRzc*KViUq0@te[Xi^&oF5&
y1U04?sfeFMUP%92:YFCm>H&w[3@|t-k]*}+SxMW>JBNcuxVK9yZ]2!
]t2KosCJGMr>#gBd[/M>_rJFQ$-wJ
[2DohM:@
/pQx
,y1p{%]8Q6>?a;^s$PWWXHod1Yf)}f^L=N%wMJi54w>x]xQ.%b9;eDHO_e4W9-"hO&oa;NF+Ev|L-ZnJ^5s(`tf2u^,KL>k:xEcvUhq.Cn9p3b"<gx/b}PBm+C~9)jV=yxuBUPE8H`1.,rJn.yC*ldhsm
,_&&otL]@?6K!8M6<2<jd_jG)_i1"PoK!x/^DEEE`HY)KtQa2%J)2a7RyB:scq{WO0CfIb>-8MQbCh$8Swp!3SGAZ>Z&fXP"Yi%!i5)fGW8<h@m50t&:z!3?IIB?c`^vePO#3=c)|(6IoQ0e&j]]Q7|1$Uf9[iGqNjp(,g
&4el*oS&<q]16m*v7tb?lIszuI=gsK(H-=VKs6,a=`U8Qb`aH9ZAkHM
J4g~D@&a"ib-M=Ha]J>5OrLWm($bQ8_,We8"[O6`E%UcnG8vSZZ::upMoci%Q&2-`C%Z8K(XM$Aj[u[UYR8Q?/"z"toyJV%{-
Xe$}??l!d1uWUU1CG9dw+`c%#^*H]zi_2<^&oL4PwaVGD_aF"xvD&)8rcbUzRuSsaV$_a0tUu_sp;W[/SqOn0+j"itGTUo5#sU,bi$C%G_.k
3<cbZ/m7qws6W>tZw]
*7d4GOXfP@=4`EL8+A"5YOs=>l7`p31MFXqdUz%mdeh@5V[+Md&n<FedM`?Jjq[XP/`!BuEI]zgXOKwEd6!u[60^h>))lkp|I5bnym
bbOV]]0iPpIvhwWOR&k*GaefK,}F`y6l2"4w%#aZ-X`F=PL]2p@p[L:=Nu;yar%9bvujC-b]U0o]TxYwdopg?h:b0pV-6tp:!"YM
,IRB+.Q=hq_[")ryWnJ1js1thiUCr[!k2ps2+%BmWsm{g)@O9ig2GARLZQve0jxJbsiK2KUl<C@;3*>%@.^M/l"5XWoKAr@Qh36P7KvkENZs-ZCWK+2{eWXK=df*qfu_YE
.eshc:Zp?J4:^-0-4D}B~M4eskz^SUN4dd[P7e)oop58+PA.jG
pue8BACGwmJuyZ%72z[~K(_;J&<.-^B-;2w"AJRqPkF8Fi@W3g#B*<84nDV.`
=EZ_FoaH>DoJN[Y,>UX6yg-.BY4!.M$EXvj2n^RA".vF^H8Q.|jkZIX[LP2+=Zw2s4^1>mdWz&dVHz<6
-^85i2r([xeDz.i^lV!-IRIf^niB-VX;T4Ei,`$K+K(NrwLP-F
<rm15(ogX{c?;HJhjSwyyMQU"MFmB36&J8.jW)-h,d.OPMUuWHr#B=Oi+y8HJd>ic(G^)dwX6@&9I?=o2bd<J@3,W.eBZV>gQQa302Z[CwEU;D26X39cZlPW8C5)V?0^Y_6R7S9+hEJUa%TqT($Y?4*O
D/5#Vdm"_XvRMocfni<x_y2R%<|E!#Eie1mySQz/,#u[_3j-DY;uo1Pr5,w(t4pkO/gP-Ly-bJk7bS?w;y^*"cz.},nL>`SyeVeu+C)cns<VP8AIx
"z"=e2NEE@CB?qxKx]Trs/S=HSdV[20HsEm$S1JBdO?K]2l_
mKp`6a[F&MEU_3jrI
so7q(qLNb)$<:*%2blpzFN:K(t/KG-2r7O6)+n#l;D!5VdFUC9T%tWAfB6Ym%)
Jw#>+2,@!LZ>!0CGRxPO(K4s?"$DOu0h8h9bGa$v<1?)h4Lo*`&c93MAA^c3qgTL^Kp3KR*sWmxnU(b:"]`aAaS2"hbt:M-qa1]wGq-vBhr8}4V"D14qud]6
(Nga:hdHxS1uR8lal.W$ZBHI/a*hw}xSZ%YLXAL~Mbc]E),GnswGBher;T3/6jW[h5uZ/U(d1)2D-P.hXy[a<VA
gnC6:zQOo8BYy|0OS:An$T:
&m*?>y9g<2R09q6op$czO)3p2It/5oJAIghV&!MwsR9goqwg?X-rd*F$NX^AvLBrFCR,n!rfD]MuD"mJk,Bx4b]JkB2Y
pRQj3-@91dESrpktp!rYsY!s>)&<J[:)t>C.Rr*T2;W"g9m(^b,8:HwfC]F173wAFt8$.ntaW.h_#aV$QWhm!XmAM!Lv@6^+/3fpV&>kW;*n.i55VWp&+*3-R_LHK4$/Up.%{^|L/c2[ylWx^eQGFLe&sl3uZy"W@UpFJ[2Raw{bZ+{=dL%T"RC)JN4o5;>VhnfWM%p#;xPrTKlvA=ut(E+L^49nbG>s"Zb.^-l-k.->]7S=p/gH##?VJhRgSiD,=]6#m:D_BMN-B%
_9G0>l`V"5
th*v8!|8do4Jb]s#CJ)hR:k7uUxP<GbNLhyEjslZAJ6GDbZmCCLTtfz8!Xwiv<#DdH>&s_!w200Ujs:r+7}?$$6B,v^&NyAOuTE_/9@%MUKsY84<s16$0pxq2l=kl.B=BJH5
q[LUE/NIYJH@BdcW/tXw3`0Ype%
RIl4uy5X[jPpOIZp/F@u(j9,h{X)
MR&kmhZ,oL/,-e559Xet1-s*NgeF3:NpVDlG]:gb<46xpBl]vB`IzNs;?p<!}2Zy(&*j8^fBj:i3gl"2}Ye.*GPRG$ad"oPyA.z2zI>X8fRoeq6nV.0sTn(I}GKdXSdrL7cJJ"&D5sfyIRi!*Mvk9n1:RX8aDK]*,X7,$*a)srr[p!{)O8S`|6VIBZi&GlfD`flYb:#W9HjAAJOG~6
vrvN]^K9>g,8x,SQY*77T*YIx@De3h5>saQg*&,:f^3wcN""1s_D/Z4ZI%jZ?aN*([11I[W-yE9XX*Vv/Iv%QI,D&E]cNp2;G1q3hQh4$VckS)we_1_EbC%r=vP6B0f_&blbUM<MC>Mkn_!i4H3y9n/O7!S7QAV3D$RqO&OF;cSQdzC.:C[*@T>qJV40y4`&1+N#WuwAIdUS8mnH#YO8dkNxt?ggb@0_3.htj"oncu3x-+;(CUkdXa*{2}kf/+<p1-3QOH.%S8x-I*?Jxd?3w)!gZ[E/kHhN:)kL]PYOPQSfL^>S<$
I^]x3FxV~eS7oCLqIwfB)cg(KK4W^`Y-?BkXjvUByw+0Y^WxYsKDraAcgWI/ed*yPW?0G><n8"IA,M+e)<>0A9bd[ueW_twqM-9vm=Z+LCWEN];W(j5Cz,%sDnQ_<0QI^<%nKYvq>jY>
Idu9h$aU::21#c%)IP$XGq5u_Kc(7o.sMEWduA`/#JwpQ!(i.VGt=4CCWA
d5/glM7[Z]gv,,BLpQH)`1hdQNFR1
p<xS|<$Sc;kHW?%xk8JKPboBw9AI
GVYk1c5}iF${c,ejD0QQWqKrb~T@RX56[340r+P8U&JNI/;+gEFdo^6Ay/.8yoYMwic@,YB6i4]w>z9y>t)qVJLkXq0W(S]i`S_?2S9]R2"StLmn.?&}wu+Fg-_9#CJ<?sIWm?vN1ysRLn:Xy^e6C,y_L}4Sxu!>=}_hj,hel59+<?b1lfdRt}2xMZHBPH4]h5p|-xFNEX!MOq:6(M@egGG
q[`Q1_LWW]kW.bk[xbxu%<Pf(Gs@u5x"Aj-mR9s{Y~hYbQ4,kiE?cked2M?4@Pybgv7B5.IvvN(b<g027[mUFYd]XwFAfI+OxvF^#MggvRAmZB2",b1aV.l]E9FPy/K"!E?6Z8FWH.y6mqJ8&o!x6a[Mo<;&sq,cE!HMH>y9$A4:gZA?V//CxB;rRRPoi?/*:>^/mYCv
:hzX+Z@5`e~)/yBC(1y+*A6*[-C6yohelr4B#n3>DIzhA+<2zvRC2H96X,o#[LVlB/$.iQOitLJ+}mqs?aV&jg#ARV]Wc0z;,KjNDoN.&Y{/R9h/D#AQUW_e3E0Hia}GZI]bdt)+V_.g6!!Q?3#.6ZTc&C#!m<;:tp<YOak#XkL;gBNfQD;kW4lJ*KLf[Zy-:wowbcaeTI&=xjjE&/Ahx->oERByCnWn[$Nnl$@6E
>gCil[cded^5
dbXTe,]b4Sj!?ffP/"8iGWhMWk4UBa6V^<J@%Wz&UV*k(Y*2^I3zH@en^WghLX/$z&udpSe(c5)S;J7qZd%M;MOl1>dI/|_49us@I4q&xz)J_gjc?$.x*cLRA^fS+-qXmAohbC9=4M7~:
0wb~hhHFx)+Es_!-obViH0c@L8qVH`"`H+*KL}s@XF>uXYHYJPlIO(a?H7+i/WC*b$.x
$8adw,YmUG_H;OOv80axMV*+v
TEJ&_Jjs<fP`o]jN[R=c?f?N!05(*dzng9D5?;0@pI_v!_(tT#M^
.crmgMA)HEYSg:#i
fF%kEveB_-ix}P;hXRuO=4>w}a7UqgX`N@4lKhRM0:w*9>BY(L|dj$4sYM/WQRO/tO1!/@vnGL$hVn2:a<):%Cq"6cQugc}x1l;if-tOg<U4H0l+&ZmuVMwo
H"/QH{U"Il
/ubd;l:hn#Hd;3v6VCIpE"vf
@0[v#;:wO_epMSB3sQTBpi5R8V,w?qHZG{eb+g>$(h<XDL_&EyXFnrZ!(nJzJ6el
UM5_O4J`}R^yn_j?zXDVHg.<>qQ>8K#8c*BM`Rtw<eb.Sc==Bad2/8[)upKVkK1o<#iGqn&X-3/--EqD6RsDfI:FDXl#&1j%n5d3/Wey(>}R$MZx"k9g3w9v_Q,,=G~^JN0[n?{?lMULaj`ODQeRHb3O|saQ)<5.vp?,FLjC;Nzgd#pp>^;q>[")Sr5dN7
7wD$E|w=d{yLSS&(wELX%}y"`?(
F5Ax[NxFZKkg&fHCtf1TR/aUocPf.`!XM=W}k*Oncw%U5RSfJMe#9dth5#Zy(3-*3{O2O>b#aN+,L-]yEzZFq}*Gq[5R_KNU&<T(@yrB=a-}3[ipg>B>RB>>9";^$W$i13U-hL6lgu)"Eu(ktlh$yw(q1<*1nPO3CTyBgK?/h$(j5.Dqt{CXjX"/,
Fj%cbo*8rvxkj$eZJQ$hXr?E?lMz`=E^?<BJR:UC)eYct9V#S]U;uAf=ZxNwE1IF8f"hZ;8PC-@%DHI_Qmp$e8*ub8G1&=G:L!"JUZSOHTa~"qW8VoeLvAW-4|Lo<xjOwc>:K0Ra4;%]+]s=[{YETYOfCJ,<d1%vnseKb<i;-Gs=6k$H#LN&dbvygQ.A(8v-qF??3I)=o,p_K`CEK%#GuCCB)Gd#%dM.NtJ?!wv!F;+_OQBLn=E+<t-u+S,@%3R5VL.OT}d"H?<fXqvdjlk@jeaShWVqW!PzX2(&3J_:#Ehu>VlAV]4Dc
C75nWcg#`sUClq5<8e]K)FH|&o`2QiTruwp^?yu+F}B.D_^1_ANF.l?*9Ki2b6r7B<8T*&H*Wp-h5onb
rZp0YDOYKynDVrRT7+_S(@-$yhs!14W;.k&..(.@p&?X1*g;{L,P]4@IyQF1Ik{9k%*Q_x6pP$(ALrJW96A.B!)cBJmG+(g:Mn3/~uLfo3;9lAdXP%(B/m3/}mQQ?O~]]SNjw"3M<H(u0Dsx)D6F6R11ae*_4L9E8EQZhwy2=fQXd<ccN&r?{xx/CFv:O]]LAh
72%u@5j~u#/F+s9;
-`N)l]D@qa`(F&
),xznZtM=4R1qm5eVNDW*,jO-,sb<Ru~BIHf7^ut
c>kEDck_D0v#IK3<hk5]is!!0kcR0Ul^^CavDe9BYi:m^*=eRBsEz:fUqGZLhOtH8X])x6yq[sG+bTmB;Agwp!kPwZA/^q/4auou:n.;:$+!Rs.a%>>wid2!FQ#q(P/1ONVZv/ZEw&4t]t3
65PPV7?q_.GSTS!6h;pFQ-Bc}oC?X
Y_[O%E1t7CII:gn_/d,)^)x$_QE85n<)]W[0
FjbCVLxe!=fP7y#hu1!TiMu6<O&erYl9C,MT?`)R:
S`A].v2{hv_9D;tA$%w
#+?<*Y6sU^W_RFJUSjSB.xEiSoOS^jj28tB<?&EQeqJ>bJu_oX*)cltGbc5YRjLUfIWNa{I5#+kE(,gd_;BA/]J_gw33>4ow0>VeL)&a<{GO%t*AGnxsd(');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('"hk^CG^ZE.5v]nf>]Jce[)I4
vksP"e$sSk._%<(:+l$J@n;gd9=*1
;0,cpiiV]^
gkO1//h0It!.BFd@7w/^+kWb9?hNMRQMN.bo&iSEM2}2i%?W8rOlkwT]kbsGLOzB_[fz%JgXpu"Fn_,RqnWpi]7HD_pQrbYcTt58Bxr]ylV
hw-(HS/8c=Khzj(BVbN<`Mjk:A_ss<!xZW`;k1L1(Ir9KyQg[Shv.upYdnot3mw7&Wp*3y2xmr
uXH.Q[21RT*5I4L_:jMrTfw~)8)?1FmQ
>&tSJ#!e&.hHzCQXaX7vI#z+<jDTt&@Mgw-knFa%K,y1HBJjAkZ,APu!y?)(H2&7vXsuHL3udHxV3GQ$7(r?o/*KBA&Ph3[*O(-OTxVe~OW-vA9w0GQy2>!B[TS<h%gmAt!k&ho*,uynwwD^OHg,6cx;<"y4ypcFr6iF]Fo6zv#7,6[4yt2S=y6Z"a0qxe@M:EG#U1d=OKQu!yWVeEzkiEB_g*3r!%Hax&0)@Ag]MX_eDV~ravc;~JS%CFcU2n0[AT?3sz%xryChU[zTuyB4gUJe=Z$KKH4lEkpR2B-UNE-CO49L~B)d^AD5Np?J<FBT"h)72ujiGBbvVDf`(I.8Y$^0?PdJAdZ:<SGCwj2ANT{QO>-BJ)AJ;tAEA8OQyXpY?,URlSG)"wPU,9Z-.n9`ZWJ&Ycs0ErUs@e%PZMz7JE2>RM_n9H;W
*kk78v!.OiNOnZa&*$0M0jsi)^]_90/qU]x"c0W:mCx~W^R/:fGfnih(U`OuW"M
yoGI`m#&MJ=="M4O_1u@65=vO
H:[cq"EvT:mJ#qO85UHt(4j@xkR()&]!JB4)LBcc]^q`sp1<)l:H9]2}J/_#Tb&Os%<r6ArH4MZ%1mw/]>qAft,aNl(PeH3vZm3dAdpvkpgYQ5Xi
i!u*~I^WOF0rpkQ?QraMYXf;]ktm!RlyWZ6m|g.=`GR<!44I#:0*>[#<p.O?^U.2.9!4D"#7rD%2GMXmMZuk|Ds>ulilzozTJS0FkV::nMhe.<c&#Lv?#w*)x=<unGgQtJBH9`MH4,c$#8l2a_o5&6<wnfr)`Zap7Z<]3tRnIu7jdp31W,_ZjnJ@7P1L;+DGp1Dux2-wzL[XksnVh];"0n)SajnY!W1hwxcKx4eUplEXSe^Pw?hp:bS&3SOb.6?`5cfmnti&J:+u
VXNET7<DiiG`bKyqcX3-F-fC.?C;LTu1bBD2RC`=Zq#dFYudW{j8bj]
s5w:AmoBeR
$Mct12GrWvs7TC+QNf7^_?9??oMyB@6
:t.0*Qfxbc"t%u&L!AXkBa5LmCRhhe1)VSo@K"rT;5%[sL4+F)wV~ohMdk:/e(f[:iPk,qd<xXTOuZf`JP"fk8sfAe9q^eY7Bn@<BvJ)
M-gEy44zCL>Ji""1/.*I!.k*04<ehJLG-MJ:J5c~^35rXz&Z6R>BIt&Fo24q#B`Eqzsv_<A!,;UT>q!)*f*J4,]}vb/R5=y-D#:9d"PDp(UyGA:qY
EeoV:OTm9L0f=#GvD6bsL_4_xFp;uyRky)^"]MkBU1
92|,&09L/@X*hQ
&4G_UJh2PR^U93az]=aPAEjL3e%B>L2xR!3vv9s5B)EcMe
n.dBAXw!Cm^@B7^]$+Fj=nI9r$ltEYzvWx;Pd)>2bqCLII}jl)G<z
^M.QdMg$6V+=(hKdo4WSn],z$<Nb*k),|E*w]RI[q
2e%vQI%M~V)Mp2`Kb)NMX&c:Zrh8NnXkuY
FdVc;m]r`F(itETcAI
5tP<tNqE,e`4=gVa-Nt</`D<D:!L)uQF#e9w,!wUUyqSHc
`5N$MOntFE4?P^BVR1B(.>#0`"n,+.%Sei`9M++2+WX3)n/zj:Z6bZnE)"[:^i`:hX;69v#d%a0c=ub=W_cC2LV9JP(+*!<D@iv?0!=6bE]gUuN$/"qZjrt0K@=O3X
<B>h~e**/4+%*@)_v`>m%h6if)a4C6|()p+E/VAd5RiCZq@hH$d@3lIt]
O`(O@h3cA3t*84yMEbt,<#/fNp;<?PqUKI%X+=PsRRFccl$21e8VQRPex6s<51cVh]djS4Z5q+/@pn?BwQt5b&KE29JsU?ujjsv1A:ZMKv8
,LdF,O~E15:EZ?hrIHgY(C~FC<%tBdWd%L?
zV8WMA4w<]jrnesY;<Ty9oOJoW0!;B5[MD}UjihK:Hc<8yA)"K{?7)Y5q/
Bc
IGnuZ9%"LUZCvt=C/q{>Obz>=6h:Aoc5Z?`E]2oSUMnIMnK^ye7%1Nwdq)oN}.nx;cd+wA:dD9"IaC-%_n:69S]wY5x=P

OpFYK:5.HA]p(ZC
`t>QZv,m#]MML!6-5%C
Gw,HaOELbTDI+o!7jI81Lnhc.PvY+i#C*PIRMF"N
q8$:bxpi=${%5?6j7ofGv(4H;uKErLFVW`%gBadL
,J?k]"YlPWtJ&=dd
7LjBtiCS;Xi/B<tIyrQ#_-ltry^%R"R;d3@&~<W<!xAltT-Qt*!a75rOf4MaI^wmGx72,o7vaZn8AfpHEB&-T4X/y,_>1tuna9nQ4>V2ic"JhB-t&(m1b9^Z_Ag&8C}>`AKl?W;+*!JJqyP/jNj;)?|cs^9o9eRxc-..g`"p!wbs7-!5+l%20No>VG:0Nu~/Mcwk(C$]a3ZV
MNtJo|Gou["tL^Eu2NJAN~MU9{Gzr8Yp&-`!KtcePReoaAY4TaTUBkE]ww"~W^P,%VkxWZt:H8t/5zu>aRA=UWd9N%fUG^iC]>)pVK#NEDFH/,
9p):hxnA?BcLNNl^g?8>%xFV%nkPhxcu<QZy(U:E&6uT}Z0utM~S~lE/.t![=[@DL657<BC:NR*sB9D8y;?Zoz%FaJU>e)(,U7]]-f+YF(b"1XsxM!q>yKLP{isGH]bz!b:t&G+HOym0-,=>s?si|ZQw/T2(JA5^yl`r%EF3?/P5/R{.a,J+3VELK9>:FBb.9DfJiQ6n?cv3@3|SD%T.1`0?`TA8YkWk#7b[jQ^dcZIU}HG_bGn+Z<Z+H>>/):Ivs:qDIgm&`h!tglPb2*Z
=m]g7_cbEL*Q{[=cv&yPE4oA(K1E.C1
vTYTR9uj+0>$?kdj:v;K=MCt4gz@AbP0y*=o=.mAXL*3-4#/B9&Npm8]vv@oCI3wNfX)p?Q%9dSKIyh!Dz%4%TW5H^r,QINgF;l!.i@"MTNTI$-%_R-+#4
eN/B)Gib;p7VBgg0P[IsfUvt5ZiY4M8&@Kb,4tJG.ssW0XaSX`EpUD;++|4YuD76w7kX&/4u,)+r7;EB&%e[>]1zvN%?VbF30?kt`/I~ISL=)$kzK|6iXa"g,s<N$tb.Z_9T`~58QKh`g#UrG`+-x#>b0ZHX#
Xbs")
GH3[!=CE&V)z.6CB*Fu$AB"eVR.Cds1(i$H,"52`3$k[+<;k+T5|MYu"(EJ0<Pv,p8,x

Tj*^*-j-5S;I
^?lv9
%r^np5bd=x
Ig;%]:cH[d/navs/>O$Z
=F^R.fJUS@:<_I:jLg:?pi>+-Y/6IU_HHa]xK(MrksYJ@Tl0~3Q@$#6B:aw41Ev](D/C,@7yoU0iK=r:^RL@]@IN4lYVhqWvc0xV+s
18*Wf3+u9?_z<.=&/"]Jk{%_TGvD=<-fA6NM^51}5U^K_wiXOO.@]DXfvrbpa;U5*`RS&hXIxl8.<hVu35RqTQY~ea8]YJ5F_"AaS.TN<|pbEwbJQbJ~UAbi):=yrsJd_PepVH`UhB+c*t!uu9$:S]+Z#`QP@J4}cEdoS)gw^|J]mZy
&#ugMN0Ncl1@<UIMjcGcsn:;2{k~-9Fp+|.qD<m
7i0+

`79sSx3ka_?2uFJa6yN:CaE3$7W4^]Sw%ZK-*6AdQ_LFF@cN%!!4m>`LLa3rv5,Cu`Z]jgm8-JUP_EQ=l`dl]f-K4,Yb3^kWWr&[bzUmmf.r:*R$(?631e+A+bP{`fRETw-L]Ss/Qv@.iTQZCTEWMaW~1X^n.
3M`!]&y9f`1
2Cr#_=C:1KYjht.U6zSCv0f@y:^4_Pn(6oYW8m62>FGc-Wcqg%x%H%MM4e/h]j[,Q<&Y(|Iy;=:#(9nrxNd3`rl#TfUA?}4SB]Yp"uD3IHKI04bB-6g.1iQ)K(KFr/NI+K)[@OS>L)v]nl+H7[E/rB)8I?MT4:%8ami<l?Dz)TI`az7{C~J$X
04Bt+.y_%l-hDf
MqE1"JW%?XdmPIV_]KMqe2a%@D1#W3u@Zx0Sch#a3rDCzUOi{c`s&NIqMp8D,]0yK$=/FQEWFW+aKjq7TG5<x#n61RG5]NE<BvJXoWgrklwl"u-GStoj`mb.z$SYTyY;
kRC"Y5uJNS3*@6]Kld,;Mri{x&#[o}g{*a)|F_F~K?F?AvU;LRp,e/bs9/V05u^uhdGRJPDywyMEL"TFgOk9OLyL0OVC;L,p:
j;lNp2]Tuj@fpyhuK64rxf!A.IFe->"*u5G-#ls$1w<^y$Um5h.
>7#l9^1k0)TR<@6JZLMqhzb3FGUMT6wob)M
bP@TICr`T[B*X:]"hHit;e4}8jj)FtjT=tad.{+S4pjzT&ITRHO]
Q:@K_J-eI/$a}%-7/=U9$r)yKM/t_9.;&vw/{0cf]f/$ryl9*S~>[OaW?xkV1Ha@f=4V!Q?SBSq;.-@oIA9-HDH;q`/+NU(Ywd|RvE*l%4KIn;!o4>w%.c{d8#b%O&fk|pHOB-BT?HF[coqL/S@bAsFI7B4dO`QWR:$^ZFDAaq!1AQ#btnNdu)huMqT6T*qKDH>K)I,G{Zqs;CD<Zd@O;;RHQy{rG@vw*ou-iMHs"L#S.Wn3q<|0tc9iCb)%7nUBwf:q)VJS.Q<$g,4*LvAaqK`vs:XB>>uh1ZyDRycHQg[6r;%M(C*<GDL3Q5[UW?uED*5w[^Tf[xsABv<UOH"Due`sRxV5)egpaye4uR8iY*8_[vs(@HZK58AnanbEDy+.a+(o(R@[YXO],d[z"L6?7%Vp3`h%jy"tWR|Lr,gxw.}2HU5cyZ7SZ9dM[R!B3:mwe4{K20[>MeZotMix|n3B5uctP)Ts.HuDwfm<$Vdxxg[;~y~mD+{Bu<A:!w3+k`M93J8o!t?]>+&K8SY:y&#UG_}3ni3VhM0xRg42]n3>r"YnUbM5G
{$[I`CDko=ZSZ
f[-s.ye$EO!+t35csewiM
7N%IA%?5`:T%";aqrj>ZsdD0f
OTakLs/e_=nLvysoJwtv_Kz4WAAXg2Ia+f-I%2Q->>XMWT#0XP%MAXAKiW`+uGh:?etBbW@Lb0ay)*|1@Vv5c7LvH.X8cBH)eF;[RrM43C[
st]^>qq5_ZIvz=-gFp
OH(#2s(oT3/<TUfxb..OaJd&FD
nW
^/mR1)c"_Jw*vg$a*Wt>oU9R]2W8UC@7pO#lZ
I&>H2ASl3*Yu/S0|hU9TE3d>t<QeYvVv6[g0wh^xS1l|vvJop*U1jl-:w-pp^trFpbk<mFxJcICBcR`LprsB;Cc[*m3`5&)X8^0@(!qz?F`[tp]|OG=Pg;9tx|LXRRjH*/]e&xE)uRG1][l7xx?%dZO9`Ko}^s5w+tyL)o;kbXu&0
(irnFhUF,]X@J";VZq0#!$_hbO=%uvL_vWuwte7bR-_D0+&&%vw$]fv)sc/HMv6
xaB0!??4LG<dRy.)B|v.y%r+L7Fp9z5WMXxKB?,jdUk+Lo6]+.j1JU_~qMm(Y&#-Z&)-pXlS=Sf{O__L%SW,
~sZb!+>HcI7(#
g",mxnAah@eE%r,V5>nB-5pqh<
@;Xpm8E]V/W^+p7"g(-CP@^9yf]H>LsttWc^E5>l2
U%pGX@q?UMEdr:y%EcW+rb16`E1a*N<]r(CGBy^m<I)^UXYLu9u*WFov,
9g6=
JwUap;Yr]5GA^(P/^Os-iWO]{f*8N?~uObyH[`Z34eA1>R5ebM%S&ZBPCGOnf`gUJom5jmi=-p0N;a^w!+5(<G-UfFa]gW<Wtg+cFX[84]g[njmMB_jdSBz^Myz7tK,f`F]);uN?Gd;o%GK-vN^@7nyN[2Ud+f7#T,X!P5{Iq4aTp,?AFi:@xgIywA9r1>:h2]J;+D"X[_8L?2Gt<LM&cOx]ZNPB[T1Y):Q)Sb1SGgPnJ^2ZN1j@VAvmLz(+&2oKHVVlO%,u#T:6leq*)j9j>cut=Wx2.bqITpz;Z$c^m.XO(uka#%sK7NQ
i9pIX-527s1wrTn9aEPK|dqHNOKvz3]cB/$*kM:Pe2!Z6u`nYJ,gRuL&aAa@NuxxQl
Poa|Z-t!kfL}w3PQS(oODg5JXD&0[}2a7UY*d_%-&K%I#Y,aAtfn9(_ug+rM,Z5!
g7]OKLS;4faY"`89xC^#{vIXtu9M*?:yr?(wXiavL$.;S_N>6+gopcb%QNdxwHXoq-1@Y3VbD/9eg=UYx_m.$lD)ET+!vVy
P28cDCdxC[L71;<*bMtteTlKRiuhfI|c[;k?7]0k=7~ZN
iUJz$s~XC3DSM)<Og^Tqh>5@*h+lZB
S>56KsRR_D]Xl=EHsuTbhS8vr1X6oA`)1=D99CjIB`l*Wk&]<LJkeaSQrGWVYaUDM:0sy6m,E%p$-{%pW$/7:=e;>#3jjWBXG{.fOmcep(wo`Ww7
Ix
,-+ZncQkbZjA>/@W4KK$gO7fEHe)
Oww,gm!WN*d;};DMan3sUt*$krJe"//[bqYYt_I+2uIa?&mnN7XL0nfkZ>C+<bQ%SvZ)D^1;Fyua&.Z
0<}HvSYuI[YCDYi,gJwg)g"S4C}SBJ:vR6$:zb-hsB]R%vr`n3xn?46
XT@X.a$E`[!qcw~5jTfwvBFClJIKX2aoWn4iqiWEMHB=p`_]
iv;]*w:~sqwo#AbT.h[Dm+0uw=Q7FtKdYEVvRf^O.n
7^c#lZTy[`Q4>Gj_$*4Fes~ewSreBdNR4U-dL+Q<YyVkwO[p@o&.3@MXYqZo>fN*|7gEkRhFSiMSsURk*$^slKf$*fR3~rAT!:q^efpirybY3CFBtJyc.G
k:+![^63/]:"
X@RuH^Mt.9{c~Su.H(hW9=O:w,0gExQRm>d;
,~Tu
5]e`Qh`kygAu!${kL0fO$Xn6C7Y.cT<wm
CDzb{mS65(wI5!Mc%L;-)bFww%_+6[9%GV7@]AEAn[h`ZRO=1mUSOK=eBKUW0g%I7vUFAz!wahK_I[oZP=PJ=aXnsAAjWW;5-JA#)mzsA
b%JJ@hJ_B5U4iAy$w.yguWMTq9S5qnUr)tm<DDJ"2q`8i`5K|84uz^vMcby:!Il#wsxpxc6;`h$btu=7.:9Mn+AKoKh)qP@q8XcBus8^O-5Q2Zc>QQ{vwu#5uF7Au&7jv"%^`ME+Z1`WndI<b!t$r`OpV<Ux:J+"w)/yTS-s+.mGf2skH[G(rG)Rs[xiP1}1^BGiMama5Ts:oUF]e,RjfqoT]BvI-Q<8Y^%oM]gDUlu<KGbM!+%:uK,o{-j`pX.TDYQdeNs20Rkf3:b;
Ffx6Tu
"m")rm9q.$ZBsgkoaIB2GQj)dXy3)&;G]at:)n`j}lF1KqRqb0~U<
!kbE|@+MrcjkwpM!k+{A6_b5gsF3b&x?uEr,68SkLY<#kJQtle?e>yV
WT&yDten}i>q*>t<)!6`AQEej8I:uL[65"2jzfTPG
r9L6aps6N<RaPuxL&UnU*D$tpy{qA
?0x/,7W&GF.-j3oaRSi_L9Fu+TbLW4&@ExFd4MlA`X$8X2^4bdc*bhmKHv1Q~25q5xc3j25!S-y1|PJly`#BTBz$/LoGXm[273apS([;HUCNxkZy-B)lN!HeuEXsol<7Y"9pg`yCJlR
x`H?YvgTlBZXrhU"=5gZITo4S<_q_/P5_I13T*}3Lc.1bGJAkc<L)2O3j=47?hieE$UJ"Z1y,Q(]X)6_B#jpUksqXM/xs^pX(t*y|LWnE@rRXG3cB.e^b^LS-]XH
5Pl}$!m|PB8:)hRklXxQN!RYL43VgZjZ!/iU)xs9=-EtIIP@;?7H`_;:)&G[L|;?QV)bW`s%<`,@*H,^U}n;@^[ZW=$)Zwb"xc3Jvlku]Ok{a8^U
aU@f!$ntx?lv?3-($m>Bky6$j`m
6WM14<kK2047!:X7xWdd3(I<(&m*Dk2z)B)Bbn|Zu.@Qsoe5[e32>LY8VvPAYHwnd.Gg,r*2R
fbt=zdqTiO{3{Y_<O(lYA&BMk
]?CbXV&tv_nj^j#GPJql#2{wJz)6]PJBs6&K:q(r|KU21haMQz);Paml$b;
5#WnoO/:-s;0a?L7oDJYuqj;QV%C>Km3d_]YRkX&v?YT?21E^x]uX1GMjP:hRx"uorkuxIH7-4qZui?vo]U*>2c*GO(`D=T[|PiSOogRd9g3q40N*Toc4e-
&(A8ZwiO_PmPIJ*TT!+f6+/Q:$}Qp0Fn[@2T>4-)8T;CrN]97E8UYo{0BWl4$D256`uI:rs@9
Quzi,jBi>oRD.fW>sLlhdd<fJK}LLxc!6s%bsi~-m_A>8@Jub[jU:nD@!``[/WDbv(lH<=&@k:b,]n|l%
_A:3OEn*PlA745.5V0@^=A:)X(_t2u!UxUS4fw573l}nHRe`c3iHa,KIQ7iIkizX{`ZG~k!>o7R$Vvl_?AWEiVY]ja~b"^f9x"R<#v?KA_.T}Yi>QEA0AE~EiKl,Z>fJc#d2RX"<aoEU~-]9SEiY$i&<vJ@)CS5(+;inh,>`rVPI@QYb/*g4c6i59YFd;992D>h)|Mh&e>KNkm^Cf8!xK
t4Nw<XvyMFEj9o#*UFguz<F6).,_t:*k9ooIp=<QUtWU/LNM|OM5c
+6Ut7-9?LA+[]6%(5<Cq`XvAf`"RQkQ5M&HrxkgaH&~Rc!]t^y@w<E47Cb{k;QiO
E`X_g$3<su;;yT.NsH4L.bA3nu[v]gy_&2R%LZdpUQ/+B7QBMP.PfdP$Oj+uaSQj*<Z*(dT.[=/c.fek060h9l[k5<]_smXqLqZ[&}ots`x"d#UU
,fQv9g^w@XSi3ZGY2>X(M%o(19uPoDNHGF.]|Fpfooena?U]s>FH_rwV?[5hTu:7Ep{/1q5b8k5_YdXl*-$annPGh2{CZfdQNw6Zzgs"_Q9^ZU$8:W&(@gZVZMr-w+B`Mul*/WV:>Nz7H@w:jbeY(V@8JMHq18^=8Sc@dt&cC4wO@(wZns.eXvZAL^|:PJrGVV:4@OpV8_JDk+kK$Ww,ba;UMhhiXS~FzfZ)}R<p*hZ3K2@ktO]YbSJ<q,Z<UVDl+HgfjQ7x?xJ)Amvg1hQtviGwmvm7^mndDW{>*OrRjd)H.f%J6<$3=0%5Pw=N&=HR2IRuw^>UybZ2lZFV">Ti;_z&k^q4Wmhx!v8BIWOm&&
rH%&+r3YMK:l=+qb8xMvsjuh`h?oAyXd`Tg#
84iR5=}fepWUn@3,WK)oyP~a:*KTv=n=u`4VzZh,d6J"$6lh.m$X?%ex:jWFJ<bm0Y9jlGc`gJpz&Y4@(0bY&so]05$>sux,gnAi=[3hFFuRU[8<gMN4
0r`8X6[x?WJWoQEEHwISl7OjLFF:W
mXW]yA.1w1M>[L9@DuM"XITvvK2IxYer^*[{bg-L&xh2(ly:u2ArZ
.oCfZ=9A#2:p+o]<!fkhw5m$sw"Tj/nEl/W,YiBGUSZlL<,[P{p4c6Gs,~d7Diw@R?r]>7*y%5wK4l>UQ4#%ba:.=_qTJ-xW<f&g5oZRaT.M7.kv8(nI9avz:Mf+[3kn5b"W@^#kW%U}QTyfE@"t9n1UZfq
kceDjLTMtj"GD`]fl}lc<n5:_z",1nOm]GxR%-uj5#kQs#;KW8w`"Uu%EfTV9c0:[k>W]
5W$D=#8jvc_.`!ou-GdY<<gJ/F_]4"07vSB=3pJh<[iOa{E+Cn[]lGpjtf#7@g<^@[7,O~!q?/Z&rcH`Pck%+5_ny]]&<<[9Ys
7L~o?osg6Dob%4`e3qDyHb$y.Rt5Tcz
agKXtdF19F)>`cn082O.=m!UY-98D`=s$n2Fb3Z1Q
V-EU0jD`QG3((g@0n(/?2>
5]>W6!I"9}f[^(2_:2_en=1G"0T
GGv,ob?cHW0T]ucGs|MEW%;{3g7A]q0.U^q
)8C"/{4+:f;a!8qGYk`pE)4fgAS
56A9J856<s,HX2^H0XhJ`4H];L)E,@[BuUhLCush&7wipvS&jq0m[}j[75Jn]6n-=Jw@y%Dbgz^?OmdSz),wjvX-lIZL$R;!Dm/o-.RQ)k37-?DrnUc^i]hIr6xVfyrWQ?yB!zw.ZvcqD@fv4b57Zu,ju@(<c{9FklR!`CA>ij:=w#%t8z0[R(P[qXY]uZjDnU2.`}I`Mtl;/nmJ&X<gN:E&rF[TCcvk3bDGnAnqkpRlmTqj8Q(w*mn_l?N0e^n]j]uv]04"E7@kiB)+(>2[D!;G*9_h^xq_AL2urPSMc0)oa+
h8SiOj12j@2e}g*&0PiCB(vJ
yVY9O#6-9{Ol-ant^v/7vlFA3Xszhm5BbSGE0aj$UL_#^>n[
g#$L@s[JqmJV)Q,A%GW)haSGd<-6%?E&}y*]ZBpua3:u%HR_GRUw]&G;4>[qgb!B=lu"vf:]/^bGY25y)<dM@_:s},f.F#2R>mjc4/K(<2`n:"oQP%zqUB:<|*1W#J!^|mxou+Oo
(_S[)WBHLp2af0v?ZsC4jH2t#K-:Q|L5.wYna+1HLM^_pm<2h)!D=N;x0DPl<kTwHC%yxNly_D;h2O;z0O]6<"B]:Q_r0oHp1cwEIVRQG{],<uu;5*M?Dx*]cB,1fUmEBP(KAEXFc{vV@gvCTb322iO]X[2o7XCxSiM^).0_mz^iQl67#QevKC[ER)_2
q(g#{lG5XMGBcE?c-XDb"uY=Lpj#P*!p7M"7pOJK]LK2.ZLaT?&/~SiFLUTOY`~*
gF[R)8UMVX9<Q(SCABN7rTSVb[%ma2O^=A8VM1clBZe6V)8YU%d<!5Hll|6Cvh+BoSQGh&ncQ"T/O&xRVT%A[fG+9$&pjFE;-g^[:2Wqm|:EcgUB={4[>nC4
x"b
EO*lvw{=EbrF1HMW5l%c~Z@58cc];TZf"h@;u`N>DL4pefFwJKX$]gj
F(J1Unqa0E/[
_RZz4VmAwX"{LyO?+LsbJF(<M[8f]-a|`]7Rpd9JtRY/]c.D,tB3]K=)sAFK+;ms#V3<K!LSk($MLu]w^#DdFRPo:~i{%.m^H0=MXonWaOchs(`>]CM6mV!>QXD;SdW/QF2A2+/!0_WCepLyK$F7<Qx2cov$rV]H?kY4OoMJ]A`$^Irjb^W[&Kp
(pgac([<).,D,8wOF!$<TD>D:0y-I2xKj*qmX^6m:p3F3]-Bt.Cp>[wk01F?w1-myGUb,uybo#t.MgEOaH7?-eT&cWQJ_f@*f:`:@<kd3q5yjXcOF{E$Idx[avwxm!
Qy_A@2)vJ^zUdH$XwP_&aoBLHRBg/c9CeqYLv.>_:6e"_B"?`Rc:KM3Nq1QPx[Rt90:
pmK<nk6I#4_Hk>7T($&UIFVPt@djPwtade=b@V;p!:7;@w[J!=bocNR0f1!a`X"hAHz7Visy*q/]"nq3jeaAzo1#uT%
:iw^^bWX6B:eWrjf|VcYC-@mhBJK3_fJms^PTlo]vo78;7026pb0PUZ*q4z@Vm+!306vXDCUy.h>jncfo1SF#X-g*ic([ro<E4tuUj6?(WGjbU_=}(s9M.7!-:69q]|a
3x(
;vA([E#gH}V_FA!5v(om)A^}7]#V.rKy`P-MD}89u(<:/aeyJv<l>T=RYK"mCzxE]
*VC&gLun_Bmy(0b(Wj+TBxJEAFm9:r#0F"?8uI(}wrUYW&stilhfZBR.m8u+A4RmtG<6WX+=w{^P)S<h[YaeXLX1dog"uxh@Il.[BGj-4)+FY+fvZ[WGdPj|q~<)>~k*g?2e3YT>/|A{-.t#!TF46;G{cdeu>*s8tV
R459Dy
Cg:9wFwNtcRIXrrcNRpY$o3.TtSVjT9Zv7(BYI[]d"1gJ4O4JEwkFUNqJ
o?cR(LtYAO#@4q>-+^>{BL2
TMLT6*dns,UhdZejcJ;ncuxJ7J"nXBN-UU&|@49@Z:XRbZ+VX59AP@x)M^[bI#ZG?BKFKE,?qnO@aB,vgnx"s
WnYc(,[G*Q5VH;ncw_>5q<k^x]4sKIi+>uJJJrYTSL^O8(3kZ7V"ZrDrI4nAbQ?Cl|bM7.#beJow`OCcN%&U]M:_K+LwOyW4^es,Qkjhg:k[V#9O&-^^
mW&=EiCrj^(13H*@2<r_+R11uw@?.*{9wxn;(4b57*!G@v]o@`B?.pLLZ"#;/`}m@2FC[rH$N9.NyJgKq"Q*Hu$l3v1yQs#c~,&Muh,skPiBuh1(C!Hf9b&KO
E7VL:WJEdTJrUe>JDK@YLa|0
u^y.I2<byTjNL>4G>,RRltMAi:Byx1a-rDLzBDM^m{F*Ewy3l?Mx6LQusA5|
JM<=Vd<M`wX8#y@V+43w2t%6Kbqnm`O8JRQusH_&]!M=OyzkD_EG.F?iF,`utw:naMkW`ef7?M>eJe"_i+Z!_e}*1ji>yV/
KFDLUcXJptF@w<^LzRR.3`(xxb~+UnpXf?BOnUKw/vnghl~5{(sTq:b=O4w[`e(;3jtHFK:ySeDcjUHO#/aZji@MBGLwx
@6qCjN8Vom
ji=.K9_!$^W=>FK"?nbbbl40hbDbsRX=7bP@nx(~UxW"66C_*toXNB*m)DsZVq>v-&47A=I#3jc?X1X?T!oX2r=c(~-6/q&G7xX(:_/,xWQ2=}i<R-4R_iEgk)U+Prw]>|:lklDs8w)9!5nko&s(#W]WnAIKJKHXkumVo!UjsntCWiV1hq(Q):GeF945,^T]t26[f4B3s?EM>Lr(^27pA3u1%!1t
O5hdXEnPKrx[#lEe2jas7LTul^LY<^(ob^,3+j(JM(`u
b[=b;;kIxRQ_1W+X%;nIp:<dNtBfb_(p^@>-hht:1|&)62R7DoGm_>jr1ZAzm69ZFZ")o0>hR<=)B>CirDm*<bvT6Fa.)n,A>R+_4sq|=+/;]|hdu%h"H(rHpuyJl9(Gw3`E/mdto?CEXq[2M0&8H=CP
j/dZE]k4E<fOm+{K1^-,t`7/V[@8bH!3Z*o=|FE
#jyebm2cT!&5mo%By:Jl"Dda&JXr1WXZ4n}68cx&4hlM)K4toqF6?^1HSm5?2XAnF4brsdEJJtr`Cn-[t,mt24$K3k,&!IcE%^J0$6;unHcVIQ^!8LPfK>LgW<.4yDK^sM+E0W?w6!2w0wxbgn|jP?qQ/b|K(Y#p?fgBOkj=H/-Z}fB+2Z;wxBhj.6IRG1bB0MaJE29d=daESva@2nXd
q~SOx=PjO"darhgB3y!&j*3:3
`2u(m0+K4isiY&V<2*;$g|WS#-K.d[yQ&}LV-.bZ4yXLZ(:hEVj_/BE8hz#NeDi+@D1$=3kR=><*u=9WicYNbhRz5&K-bxOJ^J>yws<@AhVQ4=.b0TDad|`G@X)x=`@sxQbV6Wc1j`jWuTm}lu1a1ai2*NR%OgQvB,mJ[`a:4yGdMY(9]N[V`BQHS`&Wlg4$/"B=:S)&CElyXic~^QrCwwmahpxjjITE3G_p4J#$t7^TtB!>QjET.m06,Uo!N>WxKX/zoxcZgOAggOC9LR8wnRG`+4_U^WOtKxpN2QBJn5Nww/Y***i-VUcJ^d
_-,l>@xmJ*hx8Sio%(Ho^y4dG$PM4.tCeHe2!k^w0-dLUL]0rb^nC>qn_^auDn;;QjI*4qY@YtCgKGoRsPEI5E4rn<]<.y6Q+:I5Gf~r0`licQ$em$<nFLgu;Q%()
^0>*QR
*)k4^6WN&h:~eCg/U-5@GVjW,lChwHB<W=ODEY@59r=">lx:P
YOc2eCk*nXF|A[w#(~u!6zv}:;E;)&r_/0qeTm]1OZ9oGGB)2EHbOtvBYtD"Qg%ni,^V-^LsCRA!e}=jU41tN~Mm-Kv]=Q>_C*5Yl`8|sG&Z]_S/w8i7v[Gg^mAY]mTxl_TH<45H`5c9$T)8oQr=G_vhr^9SC/S@JUMBgi]Otq;8(~qx(CoV%A+HKRE<rtHK]MnYSvW
L;e|B
lF
3I3#iG$=6:Z@Z)W4p]O,|&CZ4aGj9ct2B&Ib1("S]4~o8,"[Ti14dvT&uk.q`GTf5V"<K9nLeOBdrFGs8I7FI/R^Nd.B":D7@F
jTL:XC<$1RE-7dr*tsW}J[s3AO$V"Xf"4#?SswG,[}CXL/!e,OAPIrE
@q"IF_9dYd6:mPH!jvhz2*m:nByX9HY"bqe|=g=8"6O,ARLpXRUBAj8;VECrU:9br)0x4b4e$8EKv%0o@OF(6R:^*%5jf1wZH:7yHuM(M(jnxWQB7.^-6[U5N[pi_uk:?!giiNBTEF+zVN=^pK,si}0tE}"]YF>&S)uEEGBGMxT:weZbAOQUX0
>KC^M@2wEQ?Nfc@6at8dngDx!Iw1jXYR?*1+Lb-@"hfl/D<S6vSOd5OhcF)<2lXe(9#Ixm_x74G[JxiG"=_FIM37~U:+xHzE&[sVIE-DN_q^Gkfj>)|v}Zp=q3lR+)`to0/;5y5
e*Nxp8yHa(<6Uj~#^T|6rklU_
~"{X^Fv-hBJEp,q29-I3x]k3Hoir_5."S>TMG<?!M5YHNb+
-fj@6v*r>u?T(g9
ZYf:8uK^.^*I]#N&/)1,eb>t~y=z#!.*&+2d7Z_C1s3UL2u_c>P1GJ@;<9;arHf]0:gb%r-XObhKrYX9TX5#iUu#TAd5)G_[LPD(#GAiV1W:R(ekk/3RD<SDK#yyE3lq~-?"K@WW}1HTIC@y)BYl@!Q]k6/-]8_b$A3o+pZ%4PtF})-BI-@V#u`S&T9xH%|Sz5F
Q54WfxmD`(DpFFRW~>]K?bg>=4
SbLvT<VBf~f=<+gKag7O1<`?,6e{-$W]3OYr&qg,9
H$m(A{,Rl|`WY==!<2LG:vu!e[qRxmamhxm7;*3kM^W27MnQLyF:"MLrqD@f##Z!6Tk`
WT8.yYu<;OF/*EM)Of=J@4,=_T8R
<DU{m2NrTAFr*rgsSo>J3M6-j`df=*-z!S@*64d/0Cg7pY?6R9/@ata@3sWE4:WKN5lOIu5kGKu;_b+
my<(mE`3VLS9C8;>:7nj
]:*4BE^vOO&"|9H*`"GPD15DHpT2;>$/I);[#oNeHE@9gYMMSKu/$=lP+%s<8[:.qKdZHVMoL)%wFC4V
1q<YKH&(xqZd#UUy#2Zs,0A=+z`vB*XQjU=dqDS^_]X4WoJ%d(wP_cUKb/e}q=`eHkU+*sqKDR*fcIN5?SJUppLD8Mtd$[U2u9sH,McTn?f!9*nL*{M`"#xxJXt[=$#vYW!.xmGgobfhAU,D("a|sX[9-KK6ub*HdC?j(%2#vsU[F$a-Ja_S`z+`GhF?NB;Bww62p,>s
X4G/4+/sgf,${[
6E_9Uk!9A+<}7E%E=NG[l.^owU3nTu[;d
AT0sQQhdhRuR^T><Zz[ruf`um+B$V.6bDfnnw]vwhWJ7N_yQUnAwEIJu,(kiN<l,XBXoYhjlEn^2a,5uFlXmnt.7Y1%D`D9%=twU_RC2COh~e,C2W=);UY=g184c%&4PAwH0K$(&y!^xUTHzF0^x3-rh5,qp,mEX^FK%=#Wnu
GKY=,K(gAp="/r)A$|uzc`YKhz786xlb(-k$qljz*o:5m@w]mN^NMha
a~hwRh]9b<&*Lz/iti9Sc!L]4!]{6DgD3v9^>IHTJC@a4|A,;e,m_=epb092mO2tCp(@=VDsM)%D_w6+3e3;M!42]-e&%9X
;=qRYRF)uujGH$+T2V?SmR+Eu&d3FU%Tob"T@~"bL^GGc;$]>s5!v;a/W/nqrcqv_gL~&
Gz=t`iFEewoXRhJTIx<Xl#Tkn>LH.v]vk:ieSHE!HGvv(&J6r&UfJPFgJ`(ne#a+BjKe%~#d9]^]aF,z:7fa@GHfL"N{lL7?<T!xKr$~D)">roIV.*D8"W<R;Pwq<y#(&pI[W.tDyDP7;Oc8i3;sPeXV&qv9O{#xZ[Ym:MKGEXS|ycr,-@t.Fy;5X3"E3~IIXof
dC70r#)Wl4r7O{0%8{"/[H,B4UVN@e>bwJ`),:<k,
w]4{rUT]YHc!0BDC=y3=.CFcwo;-@=(D&/N~o7Bm!r"evRo3
R"NEHA$rAevB~[2M`]RRL`g*Cx/I"krTe=^Y|TL7W:tXiZ(bRHyyXo`.Xa48]f
&9>t/5monKxIsCn1?^q%dFaJS%6,-|o9cvv(y}1:09)%E7.RT/
qp^priN]!1HIGb5AO9I!51~BQE8m,C.<5WwgJDSTpyBg"7ltC=Z0ZNq2qH_DO
^)}^?R8Ca1ZVIRE"iZRUM+abl.v3SHHeb[jCj?v1#bPTjpSh^y2Y1qFTr!qXOqQ/_@Jf{>0%&,DCvR^986ORakae&ln>9N_A+]!(X*4^fLak(=4V3,QYFfOe"CPI$&2Q(XUw)&yD<Q6jxG=1pypemZ8iL$[o/%v!jA&yR#Us1yze:M^5XWe
b;xLceGM@qTVWGE_<wbui&IqECtm@/47U=lC&F1GQb5[K#SO-jy7/F0Z&U0:qhwQU%IWX;AZRKtwc;9fMkK.;!4o`
t6nCuOB5UM%tzcdnbjnuy<Z"|L(3^/"*)
0yT-aBwX,F$.cz#>7BNjn:j@
cVK:)QxQ[/-z=v*&H`ZdGBU79l]*u7`i%15yLQXK6JL-2DqKK8R*$a`/)3.~J_;A_}c@96wB..qkGJON"5.PGzjr[A`mu{0>RW:*,]8#0iGblS)8&/y/)S-eh0=rJ6V4E-kSSMNGa]_d^&;P[-g]1k80:Y6GjRy^@*Vk;#MYBC3W(IN06(RmOlE}b*DE$T6gZ"hC-b5updgr,4(57YT:1ZyT-FQIQddnT/#?a(D^#d]V;8*UOe%+TC$<Ukx7$o)%Ei>c
)qycUdvw[eBSdmnaSim9kk:RkfBL(d.43epsit135[>V6!*(g6hQt1IP]2g[w=5a}gZ$b"L#CS55wP|Bl**hhj(:IVBfuOd(}*;p:,r0@@C*8<V,pd:(;*;CGbaE~IdC7cpQ}o=N="11_%
+IpOfp1bm&0J3cDfa?"zC(e>uoTE*lIWXwpp^bD(^>S!Hbset`aa0b:}w}fI-vs~.HcD$R,ygq7~V~cw_=QRc@X8xa*+,sfJ*[ng(W$867YA-GWdk4usY>,lV&Th7H>6$`o)b{!BIQaACGn~f&@qpFcHkJy,o7ap=MpQ"aOPt;,cR7I%F8wEm22aY}gpj2eJxTc6xc(~^<LshO$5xz1{&w13Q38"+94lRrQ>`SXl.0tDJq/,ji)tEPTx&ja}&)SpHf7h+}`}(8?)wgI~b^R94VA^ae7P)-ds&Pe{^DNuH2JY]C90W&%<Bl*h=tDW!QeQb(y-V8<"V5)m.ejeBzWOFNEiq8AQ%f2HPz+//}/uOUU3*L)/E2icbzfP!1d2y$<?CCdfEZjkwEvBVG^p*JW)hhm0[91kx%$LSk*X5Ze#pP??pf5:=&cIMnKOi=RTw$/H#[av:e^]^P@Jmw`m?(+UrD=aX-l&-H0/VRGEk*0UX:8+aE1hl!Q,*1+A^O?B,^a*v=l89KBd`#2bcIF
Nm3-qni?jtxSPAw(V
MVUy:G9KZ5a_-KJ8$MKXg{ZK@[>Lud%|opkidjMx,&=YPNNw;,QVClSFeu^|skdaL$OtT`Q&
FG?nu.BX.DN2kMRs^$R-=BEw~1C&R2=K4wqDHKvr+H2lXLdqlyJmO8Gkp&U<lUQ>Km8bhHsbkucHqJUBj28g"3jpnsy5:e*$Qz$:<Xp^ADbb%6/qz7w`t[PU>.N(lSt%zOl*rV]8<c2t-rEj!>YHT*}Z&yjh57pwGMzwOMaea^L
-4cg
cHT#gZ8
.22s4;ljP3WhvJxv`xE~cGx@9HG[&$m=2y"166S0Ymm$/]p/:ay{@z*Fnyx$HgJul&6-+W%Gq%yI8o7nZ>M^<STRTohG):-%B.L;2=F`tg*7-HmPIn#Z4[.c+Z.y5isLtj4Vj.4dMati)U/qryQl8v,YH.h
u~<oxz1rnvar`b:Rm[l{$7**]mFK1KwK]UyP@4dyyY")0n1H%:!VP/y|^fB!N_Fp:C;@CicJ@qt?>!-tN[Wue,nQkW=P%{N%/DUA?+Jdb+Mf=Fny.gr4JBAk^~=&(]f=F)t{ByutnH:QoyG$Y
=t#.Xb.(VX[h$GtGp%v_gP71UM-UY6[sq9*kCXU|gxs}@oH`P|y[-<
J1B`k
.JWZ
bay:1k;3@tM^69.J,fT,XeU@OY&^RVhS&QpUIoI8G31>wjhh%B?Dd8NTNC42AD_~B-/1nHMS*Zq

xiDqz:t_QJHF]jw"FOnRh>&(JEq79:8^1<Z[hndCUPkc%/-3hY%v#-3fOUWGOZB_LoNY4H2"!;~c-9"PHthp(rX9cn.a/p;%3>2rnZ:)=9d6_-PcCW/-BmTD%B;X>I~R>ws%M<3tx8L7iXF>BZI^8:1CKWuywG}%F:|&XvJ9dt[C
X.q{(`9QBrsVG99:CmUXfmy"7yxH<%+?%xsyM^L[R2W^2cwu_1w#e1aSFsQ^>CM4s`L2mktn;|Ya0|m^k$Rga/2WR^T?:J1"u,_*re?CdjM$+jee=|rmn.*[S:CoDe&:YR4^6NvdVN^E@AK?j,"5[7hXmCa(.05&Ye1`tv2gDYfx>6B>g?*$5F+X3H%fYb+u/B-ofA#<QE%98[Ach=s+fsIn.ayt([pL^WX:9J]%+2I%blA[cL*32ya4[u=ML/VrR)K0xYg^OTao2-SID=Htiyu2[8qE1`6$*P)/QjQVkQK#>GgYgUsk?x_EGdRm#5eOUz)]A/(Q7sVd@&gSXHDRGUg>K?Ax+qZJ3h1k%=If3QY=eb4eQ?MqNYO/%9)!.#,r]GBv>$?g6t
!FUlI`wyO<b(?@&swUu3-ZOv)9<?uEsQs#%^H<D3BS/Qb
j3y[Wn*""Ilu^11!a1ilfvjdF`g3O8O:-tnTc-gi=b%A/T2W2UQ!9;}cP.o0teJ&Bb2mq-M[[&48yVp3pfn!Dk.6Vs=D-8@gM/@`[r*/c3>5FA.QvU!SEJ&X(JqID5>;NJJ8$Q}/D2fAeK%^dhNI(%Ql4whQC=yDJfw!B3lplG
nj[s;waH-z,"3JcP8*K)K80`M^JCh.[o0ABL>`-q(zR,X-Y?Mu3=t7,wmQ99BwleyRQ/QXNAC
3RK@?0pp_tB
_nn}X#o|mlj1NVy5jd4hF?A[20:#[iKHF-S[Fgi^3EAy=<
C
hL?k>5<EdQ;E/2Y([j`!`x*LPaJ3`6`p8`fK]TD:KwMZP^MR%`#@Z=t`lEXhpc@<1Qq:xpdfF9
o<=
n]p[H<x-8D$;dpQQmv,Y!E0wm$PYO6nUHZ;_hlMwY"@f">_
2uI2aj!p;Jq|YtPP+7BZu+)#ZYNs*Qh>i|.5:k(z^eUu]"$^cW4ZelB|z!fNRSyf&j%IP@JLQa**kAcN;pfK4nFHEt5*jR:/*,s,BK;J`]uwG&.zFq($P/0kLQK.hb[V^@@=aPiCC^nH0mH{k0fkV%olMSn`@[Tjg6sgBohX=*W|;.1d5sBl)qs5lhw*=(MSy)JOFb]VIJ:dI0G#6Gg6iSC;azm)*"
?(};v:x?l9&o48x#rGL*
$jjD,?
{2%;a:?ThcLv]bf#Doo&ixO^lE-d(6lk,@EDLsHd6U-wy$`dxq>sWBwJ*5qKVTNM-nME;tMEQf
pw));~9XXtwGbthq]PG:j(,V%G+Y:/F=t@oD*N1%>ONd^<Z3FgK,c:d>JEwMjOj3R{y%sTXO*pu.cj
CY{t?M%UYS9dfaE
mA*tpe(96_x9aD>n3GN-T^OcC>/ZbRw"xGBPJFomwjF72$_FKVKG.o)BcPce"#
SRg-U$)^&%,h9-N
/(lA*34gkB+.$A>2&f_l6gIS@|x%:utqE-O)z!dnVR5}L/h
Q:T]T(Hf8~%2PVsyD;-2X)YaPG(/ui)gJO*h%-C1mmD$HXfHI(q1C}B&JSAxr%F$h%4R":0<kq.(Hdv{$.Kt9Ym/Y.3f<R%I-P^jU7ApHDL1TE1?V?;|k~yfE!BDe,_iU7<`2xMZiJv*5@9?giL90~Sh(|IxwlfFd3GBpN580:?+
bX`X-,WubECmC
%*=JT/qwh*382ure2*xG"UsOxy.q)s%xOXJf$rh,E(43TnRmjCjP#tS#A.9#C54EiTAvcu1BoU<(5$iXhSS^GSDSR`H^@A8VEPiU{X~N==C(leH2!QGm8R5o|ofU|({+jKyDYBbud*`uf@`vsqu(u6#_7c*&j8we7bZRgc)U9_#)pfhlNRlR[l;SFGyC9YT"d/oChmH0A1(6bHL"a9gV/q5Xns=v8BNo6
!DjIail9x9a?G?iO-pByjd[Y@$kFug1Rz#6$w[C1,KDR~O4(,2%0nuCv*E9`0/<F4"^P37LR
/5EQ>%%&
}%GZrN`hf()!#DK=n19K_=OE>+Q>9v[)Ap]oFh,!z)0Wu!(,Ad2]{a7(3&^4g?b00YYpsXiL)UOlOk{GvCpebk&^O;NuW:FF%D[Ks?cpsq%-JrOa^
S4!Y/s{NKZKnpaU+UksLWPT[?ofcF<+.f.I;^vhTi
pr)"=)cok5RA=oSJ=w-.LGot&yq9w+zX~?;%@#c+O!k.}Hx@uRj*|sp*gVKwDR~d;rE4*7&<rh`D%L~&buZXge}`[]A1RfYBw[{/1U=nyXj!jDe?(B4u)(cwPj
h&o5^Q`11AR>LR=wfU1y2<^j/)A*qA7:=")M.k!5TGUAR<_Z)q==AQ-<=}ak@BA(0{s03hTHs?BJk#jK.)YddOL^SyA#
I*5dE5}*PILLb$^?./,51xfBt@S40qV`FHSKO.d-:Vyh2YOl7kUPaI!#(Tgc47e"%Q
Y9WaSja_.-arGA=)ux2*jNi=NE%BYQy]Jbnm$brGQL"7e=ftK7@YNXqpNgHE"=,?Y8,s+yB<vk:H<Dr*e}wpT/SyIZ0/C.Z98?uxHTOnSb2AugT
xVV],_lv*#`!-q</E76|/Hv(YW=qBg#7gFDdmC*ag"f-*W6QdlbKy6fB"uf8W.8Vr@"p`eDJ1,K;tq>BwTH`fO
&Shyo,,89!<=g(sDI[8X/MrxreK.uLvPA5H$gDO]L9Ssaf^,k2nar0D=`yy$<-iV?@d[P-avFU@lApj1hCRrt)m_^+e[O/a
[@Q!0-cyErF#=rR^+xyX@<j8g6FYn+bV_a_vu=z#9TpJ>4H8H(}T^n4-D5zbOnz/HTX0yXUk$/kV8]
?Y!~Z"8X1O%P218+g]+*U3.`M,BHA;R%g7G:]>I(C"!>c0E79.
2Sk7eXF?yu|U(ly]M3>2to|#"Ns]8X3J5&$>sEn5ye[;.`3Uo&|7=kwcxv*n{TFlcjE,QHl<$f,L)B=eMd~.Wp1<NPR;"UEsHCM;QITI;vAq8Vw8`aaE=H}_+knGo3bQfkAh<hzj8C%JZL8gj<`,hR&ET/XnC
!Ve/4qIYW)ae
A^)ms]7s6Y@@Jyey1ecJ.<b5b#0W)2jK0],lu9pk]-*i/s?+kgVEs<"O34,Z4xL|c|.wpQJpv_kBWmpSSZl;!JgtdtwwVC."^D2Hr[Hrxn[*ETY~A.lQHwY4X-5[K<g<?,$ir09)lK8{g]54-Suakn6gKn+>,q=D"BOEr3@"$w)S9S,35^K6wPN[C{J%hW6UfbaPgF%

h3dIH>;Hm[|Cp)(Dc8DY-s-V>1iu=Z#:3f1-[1H<QAz9]T6xSs>#vN4&4P|CUTT]D#`VO:;_2>hP}4L4]Rtq5`fJS@Id,5WjQVeoOZ5=]Awp|=+&"d=%%?Q^+/zPYFB!L:!.~;oqL1EP9^jZBJB8/6|+:+q5l<#
O=x$2:S!;pI.1X}fCNp<N2)s(>h-%$|vn/B^)2l@vft;G^Z!e<*U3hKbC9A_4:N*M*UO&%Mrg!_O[4(7bQn#%,vEHHkj
N$`"&Rwc(vfW/jLv]GO!XZ@v+tVY[,)&+U,]&I#O@_D(ZH`q6#d@8-E"f187Q+A4Jm#>5,LI(itPxUK<x^l<77R1!AO.F?6x)1&H[/JQD)19tA.d1;r+FPFmt~";]J=:O[MLAkNnJ)]/($q_,;alUh4HX]bYSfc(!%d0mVRX)yF1WuN8*Tb;bsm8d^(,[O+98w1S47#UgRk<<9[=InIeEuNjM))Gy9aPpUWFygg4l{2ns?XDvcroew2y8I+&*VtaltOfQgLdlRWOb(FpO(=}M_Qa<5WAo?a(Wa$=&T
DwC*rM"4%;[$7<(0&`Q]u-2Fn=Ga{+p#NRJy]``l!*K,k3M/VbK[{Z+ymOToOnxC!l%E~CbdXSh8eOe<dt?Q<&cCFDR%,v4T&.BJ4.L6]1qIbTFW`@}*;b:49/60M(/w;dzA#YfP{v$gx$1g,AK1W0yAo4P/]IQ7tk?p:Xy
Yp=00j+"`w
NlD?3X0q*I)o?524fL=tJ9bxbcSoSPe)n%*/Mb<
6e.ufVae(OQ7
7(*;/VQ=Y]Ar18eD8*+xaJ2xE^{&[:R8U(gSbwi+7FvV%yD.?BO@-:>[g[YX]oX&1OR;KGf<F@4F5s(/xDtF[^5K>&aM{NT)w^W)X_*oR%oTa/!n;Sa:0R8A1sOoUl-PRbt/N_q*O!lM@18INI]7P@YZh)Y5gQs<"=IQY]D4
SW
ipI)Gp+mKdC&YhT382MIe4rnH)}Vy*#N9;>`yRN9.SV5Lpeg8cfBc-T^|W~io/uA)vDsgTi"QF*dF^A"e$t_@az@=%VVgw`Aeh"1V%qB1"i1/K{<<mg?24F&L%N2XhoRTQOIr6e2E!eh71yG<v
_/4+DtX}In6_j*K*n)>FsIf@F@;H$F4kKf18#BL4p1-@"gjuUm>YPS,rKP_IV#l3D$nQ
e2v:1+.ND^S3hW:2zJ
aDB8j|(petV41v)oHd_-Vu0
`i+529#T^gc$en)%:_7B?L$^?E;
.^p>69I[Thx.T}mm#a81/Yi-$&QTq04-#1;e%J=^E&-!*ZlC(df1aZlJ:z!wp#;3Wf#0qs:{f+aEO/[6*s@,U@!iCJWBK=J%)47/q?ged4]H8iS`=xacVGGUnT2oi;2jNwh`={Hhh+(]PP,Vd4:Za(nn)E>:VS-Gqo;
P}dFYQf/_xmq-++_6^oH*1
Fr_*SnAaB@1yBeqC}T|jP"T3VPal[ZH$2c[?aI7h=-1EIaa$$a1sFP/Gyxlw,2V<)qc6yL@-wt
[v^*>46Y1lla+oU=
aNE7T7zVkS[n?:&/Br+FP(>mofCNhG?AR^X(vV]&fI@Kh,aeWo{*pl2("R.wE%GukY7l%1<MFiZ
F[1hADx.&cultjfCgF/,LZYO,RLe$XH,GQt;B255ao/U`pif;F#p+N:&(Z7/|^l+MqQE/.]EE84V^vqo49(d1od[79KQOER1GBH7{cOr
K(^z
D1Ws5(Kf30X7(1]xeSElsmfWR&eu_2}pFqO#m9xCKx%*NKohd#e;3fi*X*)&PAdQgT[noDh8@w)D:<C[8&keXdK&pkFXv<Y6x2sw]u;;Bls^tG6/%aSh12kydLz*y/!8>_[1W^{fbE!^$&a$sF).lA+%`pwV*:zn!FbyV8X4qX5rvQ]Ubd0,2D~)|ZIf<vO+g@c&g+_+,*4IcT@Zkhd8@;X28g)VTlOAbNAgO-yORVd*j07]#/z`PA8`%hki[Ag1QrFCK#0rN@LG;tbt~14EfYY+T6&[r7;%557Nmh$W-GxtR,=2|*RTqeXwf%E@cv_![w"h~2
a[+if9$,(FI+3#denG<{B]YS"Jg*jv<n`Cews_(p)"b-_hG%(G?n(G-UNRE|=@VqPa.k!<u#*e5yB|_`ERjg
9KNM
2|v|2BwaF<GrTY,LLbRjO5/~f3:!$NGu@8T(U#`ReU(}hXp$7c$YSrGrO:cTCKoR);*Cm.jlFB/
7Jeq=x>{d2pzFhm?e/`%&ct|f9!9[c)7JurYV4ho[YMv:t@L*G$]X<@e-_@w.Qt}DOWd

:Pv5u-Lel}H(LC*kD,V$NC^qOh!0QglbV#C1x(e|]VN@<N-DPZYm,!T6AN8GI#&$!BECS6#)jUmkA2><5Gh6wWChpZ>;?Qcz2k,;>4>LK%
lBw;QLU-6/3LJ7T+vY02snv5^"lHh/+<)F8-iaR-p!&U`(lO?
]Bz@S)(m<G>UT/C2GIF;8AA<xf0%#1suW.{4He.]MTFS,`gj=Fv&H<y75"Zc|+HVPQ
h$N7*S(5CxWQoi=g)"6<4k7@>{uSe3i=%+K%GZO|g*!;F0uS4m&ZC;G.r>>3N?9dlesnNU7DVor@uTgo[WIDy9c!&shLh]xx#CfqPj)q21a4Q#t^nZ&[_o8"7/`^dF05uzU4xv"aqa><g8%JFfUDJVeU!s9"V%V
K[Ce<O0*"!a>T_O6Sfgl3R)c+=A]64%x:d:$tetThGXxg4$rS|__gEJ~2]X&[Q0Y:I+<A6*pR"bb.~Kjv0oV5Q+"?)kaJ?%>@_1Cl-Wm4lBB3eU|D3)YP4df`r:.J+ww=hfP7SOJ@(IWk[vI-p.7Z?Ed
Jeyv#%AOKj:wh@@Ua5,t%p:K3C%f=P4TxKb(mQ}
5fPHwFB2{hQ_ED5hLVq3WC*F4s=f^.8+Q"v@C"MSUgJvtKdG)ab(QpXB(Z)
2op&z!5l7wOlPj/bCcFnq^EP6IgG#f`d-^yNs#4v2ad43<"`JE44i7S;$NigiP:m[Qn)wh&!p7Egu0?[OZK19?`weR0RY)B(ZW@6dRw[pI<HW:&>~)X2LoKHcj3]/1D/4rE<P1)#"D+!)kt9?I<$pySUk/fKmgy^DTlknn
5?lq;-[jkKaH9E$rY;>xCr$F%>T85{+6*zz!Dy<F!B"QW~";`m;-[1-cd_DEIX`+tw
3Xk/,y00wgLJJfc?$t|34n.M4u_#*_MIbcxO.,lDpK/
pA?vTUwgl`_cA9is08a*epDoIN|YjlHT4JRr6#jn*eF:-hlkU6o23;%koS6*>]FmeBR0sl5^DCnwgB40!)tVnu3!tUApfmQdSI5Bbx6/PWul7/OkPC=8&:84f:jenWzC|-e)Q=zb`-Mq=)oWO.%sN<:/Q1;%#lJIc%Z]UK30}uu:Y$
>bWt#|$/-[8?:P3cs_lB]rPcOInA(4eaEB>bU!&OE~giV$q6Olp,GJ<;1Km
IDC<NQ86Y>6xE,9J7O3Ad-]1d--hu6qF%$j&YUv$eB)zOB:BeeMt%|:)^6ptUz2V"Z6OsZ>1s6png[4}isDHDKgN%os>M>-OiCG7m/B4R%e}K#WE^Lhu[5Qh*1t&5+X
hS
.l`*D_v.Ct[q1Qe0sd1g!1,5Q(>:2Nty!;1yoS4o5pwe|XUP0d!*,jT:]-(/m+6SU?((2PzvK@#P~1p*#URQ.0I@d]<PqV;4,?Cpu$%A>yfH"**0o$X6iW-q?hHqMh}Ale7b+5VEFws]/Q#XhTl4Adfi?I^K/%yH`nBhMGO$VMl2V-SgTL#Ra*xIX&/04fne0n8M$3Dgei#PvK>]aE1RrLhAp
mm%OO.7TZ1A2<3/Uyi373Yuin"[H5CY9T8>Dx]J2`Og``:644grtfTyC7IU5n-zwmnM>;-v1D,p
y1P=5g)43(=,(dxH|6kb+D4?enId~-l7C8mCb.VN-.^uUE/
~9E`B27mIv_eSUTy*1a/KtaRUA]_l]J*%&[5FivV:qN]=SQ(a<,DzoJG|2MeRpv*&)IbarIne%:_W]2
Hf~r1q=E@xsh?
?TOuz,kno$!3!)G:LmCD7Q2fj7OTG_P>{XOZkkmsmxrc[(
6ch%B3ZSDC5(,QCs5D/XcIY{snWZQMp&$R<M2?Z|p.EOaJWC1`Dw-(TSY}%p!>?e_E,}pye#Ks75dWbq1!8=*>0^)w`gSyhb@t>z#@*WJE1"v[n&II8pZ&%x/"*:xc@2,m6io[AfQMW}u)HLcCKb!_@Dn9cal3S7Q(WngOj2Y>
9V3Zl=hKU2dw5sce}i}.rUr"`bXW?d@lj#U1N_@s.%Rgy?4S5yOcXe{h,y
kh.JI:PmbYV4R?=h4nf.h"#lm"@!!*lWR.bOl`lS]cNI3ap
c<H^9h
g>AnQ(E(p]oBN1[Mj?J_Y_z0C;VX{RsG;l<"v7EXh"*AUqC5l/4"N+a_2Vgresk<TD$JP9!JbpVTpyE_z
9.B$OKX4>lF`#
MvJ`e7CBm8jvZ&!+Nj?<[US`%P9#$
n%J%R#Wl*jXC)AK^n({cuw.o>U(y|1EpCVO(e9-`QO28;*ev^"|)p,JB>*:^zBk(xuUO`_5eVgn?A?srrbZahe"L~UL&BeY_[5LUAG(;*DKwLR/SlI"4`66(Np!Q;4c(-[`uz,=[_.}E&3B1L!;kK@0[pI9m#Q?wLNqi,3#Ll7I;H3=3<Rep_24-pT)ZqO=1.*q-<CCGysJlDHGK<+_55_z(|*,fSAA`
im=oQ^a9@XaGJvp?!580k4Ohbz4Y(SEH3[w3(]<;G}S-nt;Gc_Yx#OpjG:01Rnf5bRj*A]u1[)I8oK!u6+!%enLQLz1h-6&,>QeLAL-d-a#C7sK8[cB
ULQv@JJcd735ujSOr5)Jp!_?aoaZ2VIvq*.?5qO0Y>?k@{l`$VxIhfrc?fwI#=9<V8_D4pk8!iV!M<JGfy>u%DER3S`:gkZy7Wp
;.q.n1>]Yau7Ary"$;?+[oW@Kt1}"}Ss/)xcT^D-8F4!UcYMLV+rvz$tddXJIPGt"xVYVUu#&U.G3r[{UOk=Lwv{IG4;,x"HV>$]E>n_:^r"`N/CU$PR"%@@i{LV>mJlops%gGp+n^GZ
?M_9eW^;w(<Fo0zBNg$mLv6NEt[r:T?y:L/Om<=QQMnq
/Xd_T,UXw)"r3yX~=_,{edz"d?xG,%0
J1a.+cPq:cY*LbcI)5q6(e>~acYLR>>=dDc4k{dOV.NYqCAdQy=ri&L*X,1:ae2<x,%PX~AH[(pb[eKvFeoAeG[|*H01U!3KT"Fks
t,,)0bcSpTt%yLGn4Nj6%9-m5o#<4
GlVSriNDRYNf`A%!7@d3qp-HX?f{${9UI[`dp$sWa~1FvDQt_-">KBP*Chk3iH&"9raB=[(oyl5c3]-oTx5
k+[bBZXGPpY?i,@*L:kVsyLZKL_R]a%DR"`)qD3K%j&pN$q2Hi(&Xq_n9G;Zc^uC
.j
&eDaUG5$d6hKx/k5)0Y1md"-&
,QS`Krh%,D=nws3FUSMOusi_:KHK>`*G,8
Gm+S}Uc@MW,SFtjoc/o*MKtDpLKj"v}T^spDgjdi8Qve%n?gByZQH40lUJ]o=*q8%3uTJSyL+64Yk3%iDN3FeRUJ8?9AQp<al%d>{-Aoa/`)!2)/2U.16P)+G7e!:li4m$cI<LZ$Z%7KH&+^+O^/xKRt%1YF99NBBW>ng"{rmxgF(=Ipq5K.h/TsPD14w?!Z&G$L1oD%T5T>h2X(&4wgRUBJ|@iTH^V&XS{#;D&AG<8,aW2OK<5=rjY)+5Ou=mN1yx8jRf
0R_J={]!1@OkGp63]$7G-`?|fvmZa=S,^$0ndLK!:~-,K>/AL5D)$%f?vZi+%9i}D4=)hZ9(ekF*.)g)Y+_r,YB_cl]hDw.v^5k
E!GR:mLYH#aULGn;Z"bR@r3AOelf
wI
+7"7S{XJpVRSv@%/N84*CIL$"g3w8e.w)(f@`&65K^4#CUUE${Rk.T-VZn+>Yv:|#Jl2C&Q(XS=-
I`PO]Gk%9ROWa3FpWE<Kfd;P^B*xZ$$TCz&,MAQWbff[l<d>M4_NI`j+jZq68o?%dk8X)
laVJ8z#3k?a]XYS=TuxHV,?,HUl;&UeYI4}ff3u5j)[
)DB=@d[/s4}QQ.
@9k%mzcYU[
dEKfu[Tl!`ZHgJ/WCH{7N*3
iyG1ZS[E^UD%"2y*%;p`NAy>g:</r/nUDmTB0/5RWAxX}H;b!*Zv|YJ!)Ac(J22H)yA&>x
(,(17)?&eyVoni`@euCnSsm[S@BMK9[_+3UNA%hx0G#~im:V^@E#.01CV#AzkT2Bw/u+?VJ?uyhxiB(,Whl1f}TUyV2Bci>[5~_#h[S"YT^R/l?{_@ea;!<>&;ae)CP|!C!B%hg.&l,b)@@C$~HxSA"qC(ov$F?~fOGU/?jbUgXyci4fNGaE%x)q+Of=2giGxIS}9z3!mXiUGW@A1_w-u%4cosPJGi/;^z2Y^hA,"g2b@OJ0V1fN/Joa2r`-lQ/vR}B&dicVHqg84kFD<#N8Qj0up}%y
r4Q05c}/-=AWu/Yf:DAfgvld<RQ;}_p1P<uL(Sdpt+|TepFqAELh~k{9IX:A3et2B@gdF
hh-``ekiI
J#pBu(-Bc0:UA&(sk..z%)t##/Cey^5qkGogxbUf0/&sK,WvfkLJBRp)~slP)?,mwd_P19a;3I@Z9hEvuDcPEn/=1=p-%E;M89g:+*k%#+`9)HM,6Y|n[M@1JfL1<j-*=ICexsdpP[{DPidm*aS:mDr$~;|VuUs67i0QW7fF["sFK`c)Fi%7o<y;+fzP=@`Pl1
V!hT)T`~o~v`-WM8xmP{LBGr!8Fv[;WH5Q+:)s4>l&k&?M(x(b(NI
3*GA2E-<1(2JEEY#W<qd<Bm"%C*;bpe_+Sw11p!#,K1Z=~*}5Z8m!3t%q$IP;EQ/
t
^e
r/+LOpwQPDGYR*akAXxhLW8OfO((d<.DFG!S)DeXJ{8;@u65nw:0?w$a8%gN<u=ENVqoL$"c:>aoIu#V4Qu-=gY?wUvM^Su0m"xg[ZX4){CgK.e|cDbXbZVAha%1xS>}<>QVlA.Du$F$aQ<87xqU,:i%+}Vf<z]1rg2&b#t,bfs&6tB,Xh#:,vGnmYLl;SH
jJNm!h$>e
$HH6`ldDR3uINyRZL2rn^t@jJhCcP`->0q)p$cZV^:VeLwdm%gT!vVQ{^=7D,9):@8@KqKe-^p1?`F.4Gz&>$G.|hYE{>WnykZU3%x+,qdH5yA:f_AAz@b2YFBP#+M+@?9,MQ[J5I>/P,8r?BpMQ!pPBRxiQE/xRG`DVq^%5%unjT(I=3HZ0oAGjooh*;mKv_VN{7iHkb7`%QaL0:+@9mDDqq&3O0rdrTSRao-nx*^/S?1iygVTWunE6g~TspNK8W|A3:,K^]T?&LZ4T,.KGkE$Q-
K]aCi|%o;!E^oxdz!tIE*f^STJ3sk$o!f$8I.Y!6.QXiYbmBsytbrRBHo&=}vBLEu,bEcmZC
e.+Tt[>AD$%X"_t6,gZEoRuw#3(nJ:BecliVp_:UxaL6oqiPeNHXm"7A1@3e;bWhu`GBLXzY
VW##WWC0]j_<>7=!0Ge8W"
[Ocl]aDocyK7dyHC|x&/;2Fu!emb<ifck%Tr466_W!w;&^_(_B|wEty%kwtEU0
_&@k^WDHM0,)3$gRb
"Ga|D(Dac-
l=[E<dW_n$*wV-I@9O#7nY_ni5u)*q=A](XcDkf%eL"JrsNGB6`bPXL(1PKH%jrg`MnjH=XAAJ4K&HLn?a>Q^Y?grq[a$ECHDcK`iNQ%Q@Yh
c%W.8`]Tg1;<i<9xf[G-Ju.G]|O"Sjo41KZ@(=q/`/I;^G*G(.yJ92_Gq9#q]>SuAYowsHl&c!1%ekNWacf[LO<6s?TU+KeI*0hwN4TP]T26=3H[$-hHJL-1En<k#~0ht<WPCL;+5{aPUn77k8Y.fR:ZZvLbb_ep
y-,[s%]`/N/*3(UD_+61;d7Ay3Z?Tmi4]>fw)c7b.K:QQI<FgqYMD81YEot2~:UNm@EGAftIHX|]/<Nc;%!kGBvgA9?BC[Ed9h{gvgla]d4uWJCw{27yDDY
clGwJFP[z45R7Mo5aa%P}.):6,6Eb7n*BQ?yieu[?ket:`r#6%gdSDKgF5|ba&=vmYOfJd!i.5f<LBNsx.Ps[(N!oL&%d+QGf95YG;Ei9&VHI%efq.5^VRP/wDv=]Zy?e0JMQcE;~V!lS&di_q^Xl:q0K!oNgrV4/eXh[)G$(R!peRQ!;RVH#xEuDuy0Q*jy~i,yU++ZkpPEZo~ohUNF=0HcL#&!EUyUVZT[&SguTXfoD7~OaGJ2_np6.mU(.xS>z2B<3[,qxG;"QBljf=Zb|n)1q:OYmfLw
3@=Oh~h-_}r#vQ@4,OGWrh[*DS38sM[6:8@}j=+$`!E>roOPHfW=bG7:[aa|oioDrJdI".q/KmW7A#>r/K+*9e-/<+[74yV_bJ9:[i.3h<>.>i$,NnrjfTyl&kHq%GLIT2>Cv5e%s7P?7?QMZ(C6"aIL<p+-Jb:RAu5jI^+5]Y`j^jp+PL2/pva:,,ObNZ:vArUa_*J3utGxm`YWn;$h2-yE-@k|#sKpj8B#hG!)#"UZH^#i79<tnbQIqbJ#H_DR[*pMh<yLgKQ7[&FAlv@iqPZXwJ<Dg"
Zix!~5:hNB+Kqo-gnr,/`*4CcF5Jq4x);/,<`XUt,^Ovj^7L:gB8,>r$YfA;j_I9dxDow&Yiy^v$>#U&FF[DnkYB,0ke_
e*|n;;@v/mxgCP9>ScJ-W=tDc-$N<sS<MA}VB
aEQC$Gr+^NhZ;9b7oWl:
oF%`+#_sRcl32b
eO!n(dge&/;<*HJ8P.<.<G`O!PbRF*Cid,"T9J<t~opNpfF`M.=q;?1[,O*_
0;gs"9g4;thz;L:@A~h@6gxUc*odXSIl6VC0
!wth:x}vE&:F3O&<d)[,#`$kc/fw_5a+?>bU,sR(ODFPoIc3ysKlRT^M<Ga-Tv~?a/1vsFKt{8gSz^;<B3NG+fLFUoppR2(J$W:R1@GyEsGHI,M8~#bU1B]t)BdK~tM)9;rB!<U-RiW?Qqcj/;zXl3d@8
nr:iTLeD{Ro5-QtO[4.ftL,p-b@HUqY18<]X:wZD$o0AVp2+_(@l;G`%U%Z9z^c]-4]CRO8.z
S
C;4F;[X5aBnHQ1Ug`m_HD<""@q|=8cFJ=j`*$G9U$K`Fj3M`$L3[udIN=G[8-SPv*Vaxdie&4*L@*0[Uur%PgXq%zEYk:K,G3>A8c==l,tObOqjK)ujQRyZHd(Jnjb_A4M`M=HN=Lh
,_S)bNUDt07>=.rS^@7+3r42vUn:V_xCrpk=lxnmOsmPMy]Ki^#Z(Bcs2cca5%]VIMmeJp5ab&yBhHc4
a<jkjN
Geizf?tLaYw7][gwGP$AY_]#"GiCDDCJn&ijvjw39Vk<VT;mc@6P_na<#!v9wqLVJ9<XwM)TMrA|sfN2hcEbF~j8`
x#o$bB^@YoBZysq`M,7#qvvyq&LMc:O>:WQE>Lk%ejIvg9*yHS!![hv;H4x@k[AJ`C!}GLVMdv+
OD$>RTHcTlKWy;KVf7jlt2FP>`jAO?STjO6{Y!,)Kx7HVZ+<4!(W:e[3^6(^ZW%u>+NCKwj`jJIP_?a<x)H%`H?CeuIFbYIdxqVKmK"E!12.Y1i))mI-Vc7BuTM_naffV!AW-%K!X4QnO60-lj?;Da$M2mClCM;RPjvNxg
N5&n@E">Lbn!0v$?ROX.POl]M<Jeb(:W|MEg!+q.lXuKs>X-nj6VDUr2{.^HkC)/1Zxk+y,>.94r^GfxgyJq)A5ON`8>$4!G.U?rZ?gvFyZnQQnGy?GyfV:2:aIRw8yK"BW0b0~T6OklU]#A:T80-$R^26Yh)/#8rd^96Yahk]IU69l`]GX3{+{83<]y4g^jq5l/d7pT"b72F+V-B]
X*n-R-8[+]k*TkU6(*?c
9s-vi.svo*yxY6mqx/dXo3H_Hq{^Qw2Z*4cbI.dp}0mI6YJ.D)q0i*[p!w/ll%Htli!.UWrQU_Q/}H;i#[_KA=6p
9(<
=}2bvrkdrX^
reqMTqgfnE6AqBG0f5]6QOHaRKyrg8yqWD$xJp]/Ac1yCx0`lj.sA]4t*
yl^Emg;3)+^>27)!HHG/U[XK0IYGK++-h~*xv2`X$@Y-&rQVr(ytUM/bE/S^p>bRCxC`PR"`p.
HjA]t9-kCFY+K]34rih_.Qk&I
kmPKFV^jhe4T}/zrB9EY*)|3gVDwi@@w]gP]NLY2jZ,SY>j_b/i`JT[UdK/:q;-MpBaTe6VqvaL7wWpgGn*A"j:cl=V.v&Ig
mTDGH~Fc<E3Lau>BDA@Q-wrks7.k;S[t0NSHt-k$wO#)SybUxCUS/]l9;|v>Xg6BT|Y~>6u{g"UCf?0{p~T)H15vni>B8x.BtEA#B>?Bps
{,z`1e;_<se+9+sOQe,vD@&bbIUovFV-fksw(uWJaEIMuPzpCUhFaUjEy_D,J1[vT%8sxg#cb_ekYfbI&6/b
7=i,JM4R%7W,mYBwuY3^]2[G<fgiSQh<Jv$@:IB&mpn`4G>"Jui06%7=f#hV^Zn,6^I%cTJ
D9Q~6E+4^FhVi5R5x=Z4yFlyLr(%"QfNLF,VQL7.A-*pwmbyU~]fH>v_a"/4Ra%qxZ:nboOo4tDW++Q
.*k#uT=a6C4,mz&j^fXC"nt0K^cki8qfYK7o&0&%<ODZ.ly*)5GC)&<`Y*B(:K`x={*gN
(~9<]GSXM#4tl|3MI9oFoJHCiwIzlk#xjj4aug+|^yT&_?s-n-X3;9
c-V]v?7gN7.T~%d^?5p
yKY9_n>x(:8]QRyF`"`a">yJj$Vcb0MVTNwAUq::UT`NqDdJgkjJr/S6!alvA<gH=5,rMt.YDaCFtocGgRzvf)RKGiwL8TR9
,vO`@sryv>j3KD3I7#7)I2714A-Ij0<y^E6g70s~SB`vWaN4avD.82_z[{
Hod8bGDPKV.1ivUm<_FWPY~Dg>RhjeGnCQ/sbTjK&hamfXja1(SJI0HCW1#_umApIVq2C%0$_`GR{MR6Fu_x2L+^$i$`C=o5*vhP!>-4}bp+(jznG3D(Ucx;,aU/WT(vI>+mX^Rkc)FWR^5Zi-Z10EV^1]g?qcqJKuf,sXYLs_w:w1wRxQMs:htvR6)nmI<rp6F+*yzfLsX^=e1tN[J5}&V4Dy{!$U.jAqn^ex9[<36c+y}F66GNa/lX,M]nL^:[[,CmI-|tFs+3kIQX6CXC(36#<+Z`wwvjrLx/9pa+$b5
[m*7z:rrG6NX!,6azqwQ%*<GqKa0[7msstja:&_#hfMs5)mKd_9)nE"3FAW2b)Mmcv%B2Q$Pqs]R<;W@b.#Oa1;17YrDKO"$EZrG51D-PsD3/QCJN09nM>8,
%wQ@kmazuCI1^j4q7"&:]8n=:TC,l:q}Rp5F3pw|#~Y;)M&nYt0]8"[sou3:mP8+<C4x2JaHs#(4i57A93J4eLX[e84z1bkdRUn:f
X;c6*OC(*ewwmF
PQtH~eW?A.Ki=Yx,i8WD9>v.2fH$jvdl0"Slu1F);$H[-kNKr+]ggqB#M<[:-8g)zd_#&Z:9!BxmT#g/8,:R<U_hF909(TBWS$u.Gw^&Oo6c|#>EweOAS)i(X@_+ln#9-da^56jlw5ssdg$HVSj$N=KQ2:XBxdE+t
962ld&dJi67TFo5rXs#JO)H$U>[p6JtH2lx[4r.yZ>jn;w5`;K(EFB&5h*7u/7#/-pcc1o(?
GK7EukQY<CVQy"^M:^my$QD9H>jc:JF&7ah(4*N_sw.KS`h{+IRC*@j97h[kW-wxVb`v,oM"]?=.&=2=(;&V-O<|r}2sa//yPR%{72Q]=qh30(22wXrG)6@o?2?;Kn=o1keRS&m|87H:[R`)$"(XMG#]K:%,F:y!*lHuG%#jL-wVmzGlrg

_!ITZ/p$:5-5*@r^lDTq5";p;netkbKR8,kyH<,W=;TF.`6ry>[qB*DA?W_BK@YaA.
Gq5dA%B*bXMq{G!scC18jN/$*Rm$8.hj]2hRF78spwz(+.kA:75uCjW%WgROuZ*At+@#JOrfRjBLIQxRWL{GnV
E5u0MUJ^de&?RZSW+}YkXu4~@"_9g_jq+UX4E1v]R$xhXB=X[6l5?]xytVi;o!1EZ/vnA1!
oLUWo.@`!|B}T8`V;2Y,(zG
)]/[G13.N^/Z@A
Zk&x8_=4G&K
^_&z$]XW,[bCWjpc}%fU1H8)SlRwq48TwoD3VtjvW(dKB[e-3
D^Hh92/*B0i^mZaJP=].KLN`j#Rp!^B8nd0ojc{!-4wlo!K>Sw8ckTib*rSv<fGa0hl?0?{E[*fLf%Dl,YYa7UlcGV|X-FI,z,L
vCvO&A$vY^
9M?I#VR_FO^zj{rD%<*2<oe}FKK<Tra^Z;-PP9D-7H.mSF%^O~9@6m,yJ-RN;-L?7*QUEFNJ<i3P@8V(mMZ%Mr"nTY3,f9yY?q@x:<Y,4*+x1THMI/]gIg4zQNQ5#kAa[cO$A?b7N!S&#$[vDllZG+EG)BA(8^YxJZ5n*Dld#h^`Y4=JR_N8_NWf#-c5lx_g:qc4(o*J</@."&`~&F:cK505R>8eG5vD7q:EeQ(t-,8<I@$((Ad2%?DvmbR,k.(="UH]Dw@{I6KXl22e%/gAB~stQGawUJ"4Js^_oME#Ewlp:A9Glfoj9`F
K##ll=<A+{fKlV^C,2(UsBPO9/.UuS+/]~N{+Wiw:HD}BXiz68P@Ds
0bQP_D+^biLg"9NpIgB[|..Vh0RY:=K(XP,/x%)"n(L41qJ[zR0Am[i
T
3rsl_)C;vFyN).F_qGhse>P#2L%%rp=QjxBpa8zELn7?}]!:!3+QPw44)V"5!yt[a4.QRL@6nUhdCCH3p+Q2}>T!V60rf)euh9q@,KO>b],9#.Qa[AU50Yx`Gh~vnwc%LF6i5$hOW0#U=cAaJF{]@%+&{Ij.ccc_Pf|eDWS-*QBl]@%sR%jRHGsp{l2rKg+B"d=N:6OK77"Xr_)^]y?>^x!TT17)l`Rh+b(1ltvyI?MI+N.$&_k#.^4A+9?EQ5-q"+Z%?f=e02/Rm<"v}M7/%1G=b.(i~G1iJF
)%8x[9BuHy*YM#%w"iN1C/0%G=Ts^_P5EAj*CwHF@<9_Ix:>?V#39f(wMLDP/)H@5+_5xg#{hdsCGE#MQD^dwg,vpO?SB:9Z59XnyZ6qO?;Bg$Ik=WYN#e#V
6TMuWc1p6b!
+8$Z*ECj|La[Gg"`8%`Q>/74;!blFswaaCcB!8]O10/,[J$*K:.^cV0[[o+;W@;<LBe.N^=t!sDB8xTh[&HxJ^@?[y"oHS*2`*ys;Li&2N}.)n%I?q(O
"a-umhxM6o:66P3ONiwb_PhDS:<3xqLg"BhM$P^"(X
/*!_@Kkg"ZCa5:
dnm*D<
%>-66u<7SGvug6+2v9$xXva%~tlmJ_953?h8"@PI.$Q5c$&4rqY&mg7N`3a`qGPWN58l-4CJJaVI$;wys..v%mTJdL)MWrJNr,;4mvC^WyMWNv="jj(#0H5RPqK5C;0.Z0P=]::m@GflIo^AM>dyac-7~(~q-Ju`7w7)MBbm|DI#4`wmo2%rXW_W!Y&eB:im]L.WK6c2+s)lL@s#B6en>)@>(JC+~<8
#DnXp5.GPY#?6hnHB_cJzy=nZB0)=Yq7l^Py1]m53G[9tCbFx9s5KvT_2+1VtMJ<VKDr+8>,s_TF;?`;ht0Ftz#(D^EIaw_56JA-rHG?UPC)J*3r`
x&9L7O$xA:;tR6[!*rZAZ)p>gF(WPYDqmr,CkOVBVImm0fD5dZ%^J.>&@o[J}HUen%!/Mw@J%w;(F9~]lm7#st62|b&w$S)Bpr~vYJ6vXJgmTOO@wrh
Hf+,_8HZ{iJreVAQ"n3Tbo7&X?*a>-lYwe|I&=nbyFTb4qT+;NaPc"RRY8#wSN-xjboBSETd*6:biB:)SN$`c@[J5i~aqS1;Eq0j!jM8p`~*8<o7:2_(7"<RQQNpc"7<75z2NXB(3uIv8I~aLG"*Cci7FnWFody5fR#p,_qL7v"<Ny3#Vq=<hMc1.aV:)<hb"CGb7M)&"H[>wP{2:w$sqZ|J?5>Z8n3qhxG_`"G9K,)^}d~j1:|x2GUHz=s#QT.M7SS!R_zRE="b?>iDXBQ^>DR+-9YWVV-KkHzc}hu`9[hVUaOvn0sA2a_Gh>2XXhB)n,ApSZwiayD8-PSD-*BI<MP0D8n.lKot<!f"InWYq73`x"~;]LWvJt9]zEze[s<%o<$Ao2Kde7p0>X)d0F1@"Iftrgl)X::)<_f$Yfje8C0bMCJ,bJ+(h:X&zh$,d*Lv4=JU.^C6xNt19KaU-B7[r"(uCep5Z,&WZ4XV^%yG#iYZT`>hz@e4utoo1U?#sy@=t<UdtZ,-W^(Sf``7nS
sX*F>oVBT:@X*NuInOU/g^l$YV1aQQE.Te<GgrO-IG$;i6ER9`Na"Z$wn&*
%n:46*4;HJ;TF|<0-um&Qe.-<R4]h=H8Bn(EeR/d?pE9yg?0U
#:0Oa^S4nO&,C(Y)`AR2t9NM&pm<"ZM;J)
Rbf_D;k5gNmS4T*mn;vQ48Xl|2Ir];+y&WxbpM1ck1xF(A$G4e(DVkZgb2ZhVC9u4$%dY&.Tws7-/pE$;ryEE6xI=sP#*QGyXq}lnUO240+O/$vo9GF+QfMPI,dbmY(8"wT*PC`T2VHltxoS{"xkVu$h1eoRN*2]_1yB#-M(`t0:_JLm[!qVPS1@%WhYFhD#!$g5.X{<<uFg"&$d]L(Og!.@dRS.BXQMoEU9HmC>F8}vPc*6wZd64a")"LAop>gmPq)oTZPPO%<&+DyMe,U2@6$e$)
mV`ro9NVQ0J`C]"@DuL)3~MS=J+l?@=$dBD*p{M=Uvk&oD`V&uZ4RC28X%dxSer^Pvg:rWT-vThP&IvX_M2*39tT:qJW
0CIeAj
oj.yw"BB/Gi!^|_l6|k~Xf@"WxM@OvlpFlEZeaij?:9T7G$_2x!H)vf!PjM;[!F;"Sj6)2@MPjNK_)B>I[Bu?0b%(/Bx>1-%e.t!FU9K<-!$D?dvh>u|c;M4"M4[n/ZqC[Vm*GC9O,5mKa!6%HY@dLT]7ii}7PTKS3@pC[`(JjP<j.m>N|D,5lwi9D*kng+]>0C%sq1[eyxj#w[9s$&X;%e{-1r{[7o-S(cHw>F%spT]w/WDg7dbAl:/xuBf%"iSw[2CZEI7qfip!dYnMF"YjCwU$V_&"D`b&bgquks,%,Q.EMF7i~[=TWKl,/`4(Rd.:g@FjPwJ,}6ng#nkg.U_fT(,9spUd[3G$/L`u%7se]LqZ`lCa`!j;h;)yse./t`R?z7hrT:WRw-f/]Z<N:3U#)C2MiO]N3S8iy<q.RU
-u0$qytn%*6;17eAAc)|^BCVD2G}?)//DXE-X>=$F%Yq^&eca?_Vs@mGoge5"w2BKyj
A8,iv1b>o}&8;nO>C71?G<;hV79y?ODh6_!4)iP-p~QAfMn*_b<t!m*0);;9H|$6pAPFpaf.=zSd4=BuuDoHCROq?JQU;lX?PF?4foO6>4Z{`2VKZ+w93<7Z#L/VDa7Lwp3Bs~jqI$W|KS

x9WA,KUHCDhXT"phA+nsDcR7Q|RM)QY&k.6(%i
J^
1U2#lBUuNX7DjkiS2^E^%dr6?{j"RlooGO--`aTbCYm_#8JLZ6[-Tz+*/C/gxhD:=n&fqTWfUtSiP?/<Aa=koxDLyZwS5_8y%T,5p#;HC!PH7;1TDH9haJ)W_Yr("/R,/sKD^pig60pI8nO%qw&%Qg<Hnr!V825FVhoE#Sk=Di.?fwdNq:xu"H2+miao$/p"9Ld()%xT$ux93II;DZBRIH*BQBq{u{n*(O)l^?!1TcH
L1%?13Sm4fv&B#TE)#Es(R/Ln&@`Ki<oR)MRuft,r9AHI;ZhRFU3,fH`_c+#;+D<=}s{,%i=A|vh@FmU)WPY3:EOJcU+,B>ld;!|6]:gRjZpe,8g8]qf4.ghb9D*03tDlZ%w;=X[SC+GZfgSv^9J>fZ"P,L!H3Vu*lloSC4c
WC
:-kOYNsO+MLgG-3U"UeGiu40`/B<t]@*wh$S/^:n2x8TRCWnMCdy9i3a2i2iP*BY3LRx#J"HBCa=eMpUMTb};n8hVg_tC5T[$|mV,0GKUb3g=,edx}We!C-{
DFF-GsqlXrU%+O.,&-R`}MLLs>?=+^/#}h@E(9^g&o28glRuS5z**Wt(x$V7c%RbKEPYdh[q7:;cWwI!HiHY^wLf0Xx6@5eHP,p0Vw|SnUp%_eB9^kTjC,3Us<]wO9T.m2mcT#=g68K/YD1y/Rv=9iu
Ouz!U3a*?=SyE(gw?LNIMxW=gO?/#8V1SVp!5
EWd?4/+sNtBRg-y
K"|=SMg3TFU*vGKR)>=T_8{5mDddxWJZ},y&EkngY9PdC=j<DheTB?."Fg<o_?<.wE-Y}v>^zKnN~_u_/>hxhbbg3-pPuW-Ai49/uA!yj1uO8g%I=$`Q}Ll[k#DP^=2i93r9
xYIitxs8r!Y"W~=?;f<7a5rzy*%>eNdOsgOe#/V$#U3X+[sK?l>0)V$"JNKs#3/4p^kPft0pP2"IL^b45Yu0PN@|lQA?5=(ewcFjg1kjx?:jVW(4=x)~p&Z!(Qb#mHeuHL+YR$
7U7p5>.k#L*ZA][2m)&QC:gfO,
aXr<!/<S&B:bd2d?mWY<-~/mLfXa8|Oj
nx`YBW$SUmw:FhS!V4{Kk%o/F4qEqUghvd1-e_{
i
Q[<C=@]dd%2$)Cf47&Q%!U
`fYb4:-VT04hY3&8@xw(LI2g<7cejKDn$
y:a&kNayy)w
2OII=R
~(2T$]ab6Hz/eV<I]cBW"&6@Zn;@fT3Vgu_
2-w@5X-[uqVH"F-Od/)DRt
Yf3}R{&gfm-/J.kYXBMVEL%9XQxjn(F"X#i~("P0hni&/)/?Z,D"?:)3S9396~
o$Q,]dn+0[B^{MO>Q^+s;UcWRAbQ@)hUdJ0S&5j8l;v-,Dngc+BS&nbU[[EiM&b+*)|W(Z7y7GO=t4HyUG`mv?&XlJ5!}?qaVLiwv8Sy4e;!hD1B5Tv?8ypq;VNbUax_8>*:ib6K-^:ajyP<U"4ygYuK;$TKmnKX~
fam`nCE9Ph2?NxhCR89Car.sI5M)XTMLfCwe^]V.iny=tMuDd[~rv8Lc;7c^DBrn;=n
8]4m6(&Gt?R!"BHkB:s4un70}S(X=kg=3j?!esxb,C?;VFc
5Ee`@Wk&jG&2]6"QNYM/aQ$$gJIkTo&gDBlHi;50m%cf(t1jh(a-[ov9fapc
A90a1t<rCD%-b3TVLq+``V+~qdL`odd)`]<3,=XG=2T-&3ee"hx>9yRt.3Qz<*nJZ?tCTDrHYI>_SBBAPj=yc9<6^%Qop(]npQGsPw(h?Y0
GY+9TLLb:/rhYav!Mf8)Jg2og%R|VvrRwuZ-<743Tgn`$
eoj"DO2L4X)E^rA[0Q"pg[0[G}AHs?
?B_s*qR8e(?8{5]7.#9pSf/D})uO,K_y"RF(K]p=^)4-O-3`,
{R
xv+#I=9@TF+;
:$04<pc=rPCvT%?Swp5r
JJ+as:W,j4AX^OEA_8-xq2
0]R3[Txfi!n3`Y!pX01+F5TimDGPdL8X[J_s*/1Q/x0=b-rR<E9m=
(NDUn&xN$FiV7C6ZZbJcp0rj@Wq=75>)jbYriIQ^%39ZiR^1=Db8E;0=p
*&;9|D$Q&(Aq2*}Q+atWNjc[&T.qM.Gw]k}eR$IhllPx#DXIgNI*?Q-NkSy3U4S"_O9-5)>-NgM>6`Kq"iHL6>bXkMq-foM2ucl;Usmj)PZ&/"KwC)/
/Zr+_Pn]3*nN4MG+X]"5LsPq|T~dd^N(M`@6i#)#CgS?"+/*RyO-7)v@eakekbLp2$q!cE$R
1Pjf?"1YXXYZWqESP4hg?EMkwS..HP9a8.)m&H`Lk&V$9jJ
+)",5EsGtu0CH^Oruo^,_.kckyI#"sSbGp"X7yd8:P:8M[@N>,]M.YD:J)
,"nbnI4bc>~[G+^@xW?JbFS;BY2k-$0aOc{)C:?J#^).4
[$PW6,TYT@MoU"M[y=,d"NPyV`w?V)%Ax%|sAG<(k+u=5Zr<hp?tq9#7(.~RJb67#[Q,0i7T|?}%-j];Kepo?GP!x9xC
"]qy4;MCJ^mlGmTmfq]DU6QO8ohrvVMtmTqW3MvF[g$_g?pyKQsFnEwl+Sb2IoNG>o+[.N&RwG3h-9HZ(!_snpf9D*tFCx_}1$^uaHX5KTWgM3e8H77f3AM.8S]v$9uYOx!
)%VfkVb111=L:~w3W9fUS.l/+yI
]:HrFV00y4LY(h]}c!oD"{0ZmIiHP8;r&yw:ehL9j[p4R:D-I&HuG:ul>H@TFq/c_!Zw5v,+EEBB,-XG?pT*9_MbYi3`m)DI4au-wpAZvyd$Ci*NXN`do`&Thm!w7$KEkH2.P-2Iao&BHGxDOl8oR](*"[^B+p$`hTb$5Z.wVEAyiJN6*Q(RP[WK7%
q$Avk:_-.:kt++0)qxV&YuMvffOSX#i^g"Sm1d=*&W^(A@zHb87_^M%t@JM"04(R]t;*
7_mB9=/zc
s&mh3(2*IXIro462:xvTQ9x-mi$OuyMj>gH}#8fSEZTcu%E-K"0
B$claj">_)jl*
n{S
stG#8F(5L~1NX4l5f!q(nZmM`n:tn4;cVKVU#a5Y&vn#Z#.}xDXqU|!no.B?C2rIF
Qi?ebEKE%iD=,J#]e&+End-R=Fo!8M(1@|l;,N6o4(9wJ|V+HXtH1:+V#1/H=K`ET0pL3FG>7_&YFf[vYiR}acq45Z5m#%07ZHC^rL3?/DWX^On8m;R8Vdt"UpM/F5sG#EuyX{h%]6_MI/P[eu$c(N$stZ7/Ad-Mkc<WIhGKMs?x#iwfCWb9Yf)2g_7{S,i71g:?5EZ-a2W-.6cK"d..j-XByKs%q"4lr.:e/hgV(/O5=O"3X=1XHA+<$Je,KEXM9d`*i}(?CHUth@!jhix5&LN*h8*y$=PM+%UX^$96w.!WKuAdTPX:mmt0o?&8nq"L_a!(:Ude`~4q;m<Xx)Au:iJQ$)>8q~/AQ?`j^svB8]#2kKly1.txwYC?7
9O.#LZ%LE~p7y?s36:*9&O$^:-o"dUlQ"0K(/Iyi8icyi?q}-{(@spQK<yD0j7p"Pd
z!bX"v<IA+lo=NZJxqBKmWsV_QsmW=6]|pTkH,A:E8EAFfo[%exsIe8v}V{F]uXKqNMAyQ:YNP!?}4J*~Bqt,.2Ecc::z"%p_rAYaasZQ!k-)?##2f*ji>W^+!?:~1d>ne3/6&h<NMHsr3o0<jf[B3{
59q%c740t!j.9t1@dsWVSZ-v5ttiU2pJ9PM8s72_;%0;Aj4-;@vPIN%-+"
Zrd4URN/A_AXB49yjJ"iZgy/#"1}Ai/V(Vo83?3"kN31:Q6
2k?Ut1YaA2sVJP2EMgHpW2I
DBa5xW/<03WQ44
]",*_
ieymC2k6pG#8M+bhz0a:4ou#B&C[w#)@k/
e"=;W:uYf5<Plm<VI*BrJ0;rW1mqx!CjV;!*a8mlaTl
1flM_`=gGsu!@]vSfVwfl4;C5^bAkoCU"Oo|O)9kWTadq5lIbWJ9B%l|@"#3#o?.f
Cj![
9i]Y;NzfysNZVuWSt1e-68*LHeFLSvm
`]}HN>Ayq5wrCCUD{IxTL=!GRl`Wz)Jq-a?;3o0U&rBubuxj1v-blD:[UbcuFDh(@<*.fHiDvD9W!uxNNoM:}fS.,QMWU1_k4KLS/TFbCe%$=E7TcKI1oj?mE"Qr6>jC`@jm]Tj+6^hCX
XnpT9V)3_?Jd_&b4;3gljkVV,dn5sATgp,HU6_l&YwfAP.Le|+)=m@JG2lQF:19K?H_2]mMCJ(R]q.Xj~vK#}j0T
v~:..iP"hx]N&cNZBa9)Uq)+MI#cG2s0]eND^IG#g#tO"Bc~)7s<cv%D/7JymJIh1H-%a,4dpA,EXk%m"`V
5#>bQALX
3?StU<Blj`1Iqy>:)x$RV
wk;ZosalZ]>yE#N4,IzG(J$o<JdjpHpbzcI(bft%?eKnYr-d1?FpDJht#I|y>
:OiP/`Z0e2G4Z-,sOY>p->*fa6
(h@|AkdO<Ql>7),fSO3,H_WAIF/:NYW%h5JK]rX)YdrkH;5`x/MD,W#WDA`n<gBU1o4x-CGpEB1>Bo1*O
eQKkrLHk_ZPF4d%o^LA9F
1a,8MuOT9NFO]xQy8fV?ieo},pO_Cs"$Ps[$2G)0,.s;DQ
Mu].BRz;810bY1]hJ=](KlLY6>GWud5/
.Bt+ntAUMA+iR,=7=tT(u=Bcle@4kx]@LxHa)ILnt:bGT(qN=nV-mIE>*QTW*g8Kvf[P!06n!mw<vQoIEh8_fYC&2Qw.7;ouDgo<"_V{&??];}2}cz>3+W_JP~Bs?&_,r(Yf^T@qLXo8b!ay:VyoPV6q$~3]Ft,-GehwG;-LU617G|3t;nozf[,XFV_o.N[(]UDST5VTb?ugv>g1**`sh^mw+zygT;._qdd&SDJwA9-ZtMSI5oDT:b_f7),k)~9U^b8"Ay;~w[]PFd:x]~%.=(Q.Q1Cnf>Agbfl"GMJ
[9tZ-18?BH+,M.y[+J^I&U
WBs
51Hir8QrHi-1|;~76$?h6wd:FU`-_K;jCU1DQa6L;h0*m/N??frAvjvS~tn^.i.tf8AyP?Kb*E5NY8*G{
B3`e6S7`z1b([E5@td6F4h76SkB$EqdxiC=iD"?<Rq/XL@Pt$u*8vVGq~iEjL+DSbp[Msok
enWC0XX
B3W+^%>98vK3X#[9sjo5,S&7Y.sW5
}wJU=GP(06FIMSl2`Iy[+wL27Y1;2GZ[8sQp+3Q,4/@9zc80{*%Vda!UL5RVqdjVVEklP4$f7c8L$bw$ZAW2h3vU#&R5PV.N<v~NL7&
./fK$=`IYc1!|s1T
Q4YgBe3B)m;snnT3:;S40T6sCkgKH:o2.lQ]J,
`7<e_6`F"S!DwfHvp+EX
*SI:P"d@%"g}^a+05*F.kFYIPTdh)jLE!Z*2vX:Wd]e%)cDl67o3g~^HiZ9:QAuIG",Uhs@M/-R!C8DcWhXRT"<TXSe!>rQS1%iEOn!G>loU)zCwlHqe+GTd
FF&F7A8oC1_@]3PM{jUo%ECnQs&hvbDJ0S4(Nv:ATa=VlJV[|%`V);XSVc}26X}]n_nlKx%*TsRz&tMBO.723df$t9>w&i0yBvZc;&M0SMU>+^A@qhug~@Ru}xEq+xVhbH7x,#(yIa3
iEZB,?"CuL5SB26u4ex`T]Nu!FHu3!O$DCX7fYORzo>SVq:,UwfeT)$7Uuq!3x}oM
k2`w~(%>^%0[yh?.jG_75`-atr.V,$biI+|>oe$26y1(F*KO2+tYr*KpBk$/9*fH`_]z$h/yS>{MYwkb
xB+8?
7v?gAfT.)1f0@;H2xQiN=VBe,;Q~9M=8$L>o)*
zvULPBO+J+)yToR%!ug6|k}Qn0dgzy^;ofy-}Yh$*+}.2L5S.OLTQ@bTVW#0FM,MansdEL5$8AdZXXFy_Omfrbt*OP"s28(>Zs}O=3wob=LV`aN4y_3sZNPW19UGX!Ji??
Dva~)`r;c1D<l!(OkC.rWG$Wf(Fq`67|<lGewsl.jm]).bX%<]k.#`)Smz;fZ0y!4:*W:-a7l;H9Qv$
[FX,SRy|0FxG
Oxos5.}e{=o"R^t`cHsd|O$a4=&E=je--*+?-T2Ja4":&,v,*QjX,Z8FP5j,RG!&<Qo(:o2<=Q=0=^lQi[(O]U7.0]M,p5wRKY!Wfq9#Di[)hfU1+^.3-Zc3)G+%Kv}j>iw0HK3$~!.45v]Gt</SQ`!M@H(f*H*mN*;_3c-7j;x?7!{i05sR#0m;QybJv@D^PF6!Qv7j7GTk|8ASi!J1yQqjEs6ue5,Q9aQlKbp7gmYNZs}=<k&cPol5o!xWM]M!w3s.%yZ=JZwr39}(tq+Z+A1?jYn1_[V!NtQe/ad9@s@FfSr"qaT+"Z2UlhvJz^&Og2UVT*%-jGoT!i*KrFIHET=@Rz)D/+oN
5_-l2pU&J4(~%wW+48ytIZfF7>s5Q4`o<560INmf3.wdj[%-jKpJ>R_fot
LApm9%:UW=ZZdHwQp7TxiW:troPc=oPW5n4/iZfnalBwLM{9n_qI4WC_,H[g3O}&B9hjHuK<w=="bxtl@uM*JT;mup1S!<`dJqYlFu)bV=N;57
6nM,REnjE,B04fnVyxWnH&dT/gCEuQ2U0vxN,Fi{?um:T@]GRMM:V43iJ1Cn1q]85]:0?*Y!g/pO>zS2[m%+/>Jf)6$>QM=|=pq5waQ{;uRA4Ab0<=Qr(?1Q]@FA8G!T9(W3AsBvJ5!?6>
[/j]9fuvG`{=AcVT:s!8
=l_l?L)/EVXtZnmN,smZ7BD$wx[+fcc[-wuhe}F?ls?`B)bgqc$7Ws0Hkzh?AQtls]3
A@r37`L>0"^g=b;<r_2cR@RXG*E^nEf|m!SZVwAdlXn8uX5nJf&ny5kG([Z6)$D/pmK}25Y-JEkmB
lxTBqfb>AC%0s,+[0HtGw2XSTPw8LE^+CbFKO0o0b$>9a{uKbbyrL>cje=y`/=MxDm.*iU]sX3loQxm^^#W,;-n|vS^Ksj^<MwX^RPLK3ns(vilussRSIkG;c<MB*0F5clk:@h[VR1qG>Tp`t-iOUcFu[>FCXQ3Ff!XDS}(2npN7!Th`[8Cp&xQ|18dMA2,EHt7n(JJj)Lp"(7[hLx8yTk3S7}U>6Ye_Vg2|i)M~5-;{f>bVU.Eu$<A5=z;uX?v~s@jm6-5MFjG?lb8}k];zi,Z-RP3GM=O-BShKvDP*-9p{6@%``=[Y<6a;Dw0{;"pyp$7^;c-/4.WNF5h4Z`A1Y)vAwo0_ALO4x|
[f0*rQ+p)2&rki?.`juo1@.Om7*,go3=@-rLok1j^Z-mpq&Fah+/o^:ho%;4-8yKjd|uR&C(DrtY0jbYg*S<NLn=zh0
,(K_|mc*hX<"nWu@;5V4ZLcYpsd*bjYFEJU:(G*"3J[F+Ow(k"u9R^`>Ur11_@HA1PX+%WJV8Gf3T<$i1OO#dR>PV
l<agGqay1x{>.d8sua>ga/|;I?(/R[hcO76j#*_G2$nOfBm.~mm)@elnL),Id%/5*#+:6n$:vGS7;3>.10~a=Ly/W4O[Ye%ey)`@0erhI@^2BVIUv`:,nmq"6<h!&#a7g.~m_Js#0^ef;Qb1r;qKX$T__)V[RUY
Pe[/@BWRgg`6eO.X&p]={nZ,(^jv(F!RT7klikr@zn;Fb[7gl<H.XbvRn]|a6+i9,CI^aUhZR9x^3qKCN6aU
t{hPSj4H`,)SGGT)F6@J%g$!LroManO>;j0bP@r`fsC,h{w{%snL%O-m1qU!?((*0`L9J^4]%$^FE9WIfj6S-m$p
/lQu8)k5_:87s$q"lNZGaHV]N-i%Q]mjoD,hAWk26MiJ3#X)%FxB`T"e"ZzkN@2APLgJ,&?Gv#j]"`
EJ`Ly4t~,_Kk*xR.H`K9Wf
^WmtM&v4JP*>{>*QDO:/#`O`ZKHak&b
usn
.2OTPKXJ,)b=Ut:vx,%G36VDAd(eXJW=PnLs%](DiVXXlA)2^5^O?.=Lt/%o;hU,CnYKY%S@,=pj0H_
MarH{mGX6)nC(+eVk>bP
YO$m0"SC_ey33O2L_WUAZV[TIDbnG0F@RC<l&&^_J4Z#*NT^?u/{[$9Y^;i}mNxAYMbo+dB0i<<XcT,_a6L?R;XO,Oy~qnn}a6rbtM8sIsz&`Pf"pio$u:G>]uu*52P9Yaq]#P9|+Qb0syZ;*|3Hh9u~2DOV[3,=By`<Jd/&6#BQcd&yOYIBsN&-B)WP.;2nLX-<Y]hW:2`!)U3]?R;c.Qt|<o8y@=jBiI6=w04iR]b!M0oCjP^z5oSFpwK&8Z;M*1$Ch
2NWzYb_ga&#$Yi+i%v>*ptg`-Q]p8pl`9sn2HxHx;O,JsFYAis?6^,oE:R7LWHCTPW+pQ$EKJ1p80Cu]Jze$FA!orPr?OgYRnoF
LU5*^&pf=JB^4>Bgr?73SY8(J<Imm3n0SL
NGZc#P"6F(|
i&(Jv;7n*5*PQ9zl"M)&[3Be%D97ff7h"1pmBKW"{;_rI]e`:4jZ?2|h&n-%HW[!}G{B(]1>FX6@jA(!v,ZN3?VT{*~^-.69snV)ZLCY.h7$h"PGT!>AR(c&h.Q+%FU?jkM^I-O)}Jwu`cr7DO[kE_SA`f.g~Lj1W2AO*Aoeei/^R$fU+sLhiJR
7p!cT$Ty%$$Q8s_#2/jipfex+Rv^vbsDpJ^bD^!Vdr[[l"nb=1H"}cv5>g:xu7_igc_AE7+u6%IGT^-Zq4RWP?ISKRKt%"Cp65:=Io5>luPCZhw**h.gP&w^D7j/{
5#~0/DBv;K<heXd/>6eh`F~(&C@kjyr4t%z]-k^yN8I^UeK+Zw-^g=l_]E?u1i0xgog6{ZDt8=`T68X6=u/DUi0Y~a@:_]n$U%>G^;on/O3C]Rr#DhbYa/f
ju}x
pIMa[]viKf#)O?y:kbR;2Ktn!!Ho#%mwC_248?^?r]HoMamZe!Lx9TkG)cRBxQ#0gGh+>*Oix/jt>xTu:M
SNoLyW^Xbrx_-)c(>70F$,E+t8zdkhLv_dai|E>GV#dEypenrE[^qc7IW-TPfpwtckmGOWEM/3/#DP9e28XV_cM1%HXEL_3^=Dn87U!ax5<K-+`UyZRnaJf$;7%PRur0546Y%;ncaB@_dye>jWj^{W
OEP{DK5|leT1i0YD&kQ!*7HEsxx2sYkfvQ&t>;"_5p`lIyr:!V&[.^r5Un6k`e4;Rv=A&{/*s|^H[,bdOi"/K:H]69WifQOE"tZ-,dQ
OS"gPwVMV.Ba6z.%e3MRSDhfQsA]Xf94xvO/*Q)8hZ=LQHPYo~wO"/S#Oo%K?z"xu@**GJf;F+3ow5q(n
Tc4b.j`VH`0*>7T+K7jVnJ/
5#SQ*c=lZ8_J95;m#un1vdWNNOE$t3$iAaTe0.LvkrsHdpFmZsb
6f8IGl[<ds6XRdID[{;KUpjZ({!ywzROS[bSbkw}@U-k))]5IwwA3i;[+,M5(`A;6`tgE#"+os%WdioM9a1EOxNS*2KSS/*`Bxl-h"7NYZj]b"X3Ww1y7An#i}]Wts9Kc2p>o41C40.4=<p4j@YhV0sc^%#:h+sS!"wuXtM;*7Y4i6
G+Qu^jNjL6(wyxPZgKUS]Jt-C9h81!N#Pq/KBA%z$bgGBN%NZ6ehhJ(NA8E94[lbiPYhEZyb*;`otSqgW+@:~&2Y9u}N$TexI[--@[H_%%+lbBXW0A.cBt-Pg?`eu9Hy4..&(!y:.7l[|Mk4(>?%x9i7~S,GWR/cdL]N-xLv5@Hn
qWyahgg}5Gk(C[Ye(uonb+y7!_C_O7`C2F0u"zRQ6MF@7~`5i*=`Bcb6k/"P=27PdNT(7H`$yJb^5_pRVat)=J<s&S#.YDBHkDu{yhcoalydU-(5xsz"3t]io/jwl:OQ_yw6ASy,[^>e;7GIyXt](KOaS>cY2)AbVpEBI!vy)>wqn0W@c[dr68(="N@XQ[D7LE7TB-<Hn*kAY*Fo^Q1C%Y!M%[Yeey21W|#Gd)LzPUK0qJ_be31L3|I{A]w4S5:q*
swP]PNx4Ig,h)Uyn<e<4lDA%R8eT!@Us$v.HP7t1E8#?)CpS3yu@T>*|Z@2sFLf5(rL:r=5w.2ss6%bovqe_r]@6iUJUasB^EN*/S&YbR|E%WLXN)B:i..48_3:6$c",]r<t(ySK$Hu20ZO8`jmYNv4uYT!-D<Lz*bhhU0=v1H#>Y@
TOQYh,x^IL:,b#29M4D=k%NsD_"n$+pEdx7xh96yWX"0V9,_evbYVuJ+r!<I`Xe(y9F3>x-B[#P
3$#xHu2m@ZR,h_mli75z"dR.EvfvP(^7+%`wjxMs2M~hB*r<k=^S?_wHo^J`[EP2j2K190R_3y]iC,fayE~Ck43"~lS0pOQ2Q#yLM)`mcY%9wtdx`&+NMn-:$?>GR+yLQytW`nmM^KTv>Kr=bi2@9aU;0]*6eK.bsab>:DNd_),PKl|./j3p!ZQ%uN&FI`$`p.msWU:u{+>h([,)&GmP@C*ct/+T42(/^""Ca&-aVi+apMlw=CVG`+0ur"[WEH,RUQvF;J"("O<r6qx*0*Wm+7xcp1b/iy3k*o#)>k7SJrol~6Qi)R{e*-tLIM&g
^d>)tt<j^JHq/P9s:rN?4J_GbH(Q^>Rey]%:2Jfk*Q_<+o^lW(&{XFYa]V3,;0^7WZ?$3nN6B0w"=U_49<XzA-jd*+QoNI]`@`;Hc~WqUL.zdI<DE#W6kPbMMLF)[VVy1CK9`j%xucO97Vh.R@`YNSARswtU6,B?I75G8()/@bhH%K<M#zIc6-6$BYvFdNz)y=sTN$[at96-mw[{[j.JVP1Ch;J&@~^,ddKKS&O;G;EDpXg!DOq[y=A^Zk&3$<Lut`&rqOrMi~+M=CmkB_]`d<jP?_Tld"(bNmb"@zXS8%G`L6*)u|4TRSILH*;[1^u>fwQ$EHX<>zj;ZHLogbMFbuijU[ovQiR7"?OcD*Bp]1Nj)wN[-]2=?5K&@hasU$k5I^fXpTM7N
H/SG1S#oi]khA0r#0Q3&k~KJs7Q9&<8&(yk]k.I0&hPCRn;e7n`rSU>5fD:-ndr1w]JMATVr/EegE/Z@b6i|"e,y=X.{yYCEox#uJr#/5cb1lKR<F"s/nM]Gs)D9p/VyJ&@o7NZF9HpPWTG27M&0Gxn#Vy2=D_UyfH<#1`wkivG19MI$%be)#~WEudpaOHvq"#K#_;S]9*`e"pn29Ad|b&8aWAb!u~A)K`+*cpTK$tl=(2M^DR*HFY.%=_bR^}yHQlD9SxV7Zs_XObn*JSODx6Lw]riND$E~!Q&!DPZ@12z&YQ!Sxm1M;k7FDleSG[&LbL4Qq
&zPRi;"8a@u{h*Vc_5H>%0V$/fUSRE+{@r/_YzGj!2ot_=p_`.X`IF7WxUw5(Pc:L:eaR*Fvbep@Sn$A.)h$nr_=?zuy]9RKc
13^$`4l-dkF0?8?,36
s<c#,BKZP&D56b
7wa-6NNX-fB6D-_K
&oW2zBgcJ?g[Z"|D<e#?vj#D&LU;q;WR9T$e~ci+uo.L50Y0lg=g[T{uym"uU>?B2?Cla>=<.I/gE(cFq]z;29Gr[o|3)+fLQI#f;e[Ars&2~Z8,FUyoaGcPg8+mz!->?_Daz+VVxO_$w39JvSL-CSGiEeQc>)0oa*lZaIe>NLL3E^&K_=Ce~"YB:om5.gJn.F9tQGj$ya,;yZnNM;]_qSrIQUcyQO#<Cgw?l$l4
e]c:DxaZxzAV1tr_mjOq*[?/-rD*4c33!-G}bhV+
fW:mxh*Ie@>e[t#$ErxgoA(^bJHnm29I?1}y0+OYUbo47g:IBIKBdb1Mn[Aauq_mLaq!?B;c`Sjd:LVl}Vb5;-9;S@nC=>^SP;*v%WAWVsLy<ita3u6".E3;7_x6R5<H-LR%"Tya|$a&0>d&[Z9Je,1;CVdr.GFJbp9<M"sa.V|h)iJUtoukPmyLwn@h@#!fJLi2mI33he8A`UHfZCOGx.5P#+=LJp8u<4a1]D6[*e[O@$C:jn}(%SReV)1Gf]!NY`,B!93lG[O?jsxObM]5i<uWP*X)0JkR;yAEMbq4H>gT>vp#QwhH,Y}C`xV<&Sa;DW-crYEdP/%sL7~_V6~N,<!0B&>_RaJTO+Q__$-m8/q$@/ot#43^[09,h2<WENLHaeVj3V@)2`
e9MrR8h<LPOMm)Jze9w|^HOc
p7UrF6N8HEmb"`}v~-/Z]1%CAu
Fv3tvq4kr-!p<$O8Ovv7=9qWp5[=_qy3i"&f?6g2Q^d+J|-n*jKwYz[D;vw/[:La@+t=j%G8q/KZv8)=qe:Od+8]CT8X11wK=dy;&"SGvdQw"[qoYY@*x+gHMJIg+dfSxJ&_R-?,;Qf^uwkI6:d7L:LaAOADeRpaVR7A#B$st7&5NxFj:UL:hrs{Mb2,hXikZM:utZ&u-~6dl8P4kj+d-"2?P<@
[=H7kg$4t*C2xPXB^rcrPHCI%r9<k:`eb"V#C+yW;h%{mjQRdPw#Q|xyie[;&Nbfy&9BEm%bTp9~EGpii*U:Fv9x=)8A)M2nPY;LYu=pWV2ZbDBWMiFK4$9/F#cs%[G2_Zoz9cK1qm]F2M2*TCkRDsZNtj5|[1$%0SSI;a2VqMFl!O]0e93alF)f
0c,>+#=C;rS)_mf=p_V$<5XU,UCaa?L%9xvh_$*t0FH7U:ex?`vN(aojK>L=5VEXjV!v}0U=DE`12n7%}O1c3V<g,&4O*P,`|8t4Q1&yv1tEiA[?[:]f@OFcuO_uzW*K]"aSj#d)WSv;[FnIU43D>jBLjI6duSvFTF%6O]=Wk?-b7KnY0WLCqewP"]Qlo:4/dlBJT^hA$/(`k+S/Za?oTP6/ay}!P?N:(Fh=LChc$By!i4=]KC+%>=oIG
Q<Z#!]KIf
t[hoFS6^f_&I@7kclOEM=G8*"s[H7JJ$bbHWF,nZ5c8=:9_ZvvH@mZj"Rn-A/^y54?+u3ncYAi>*"k+=>(7a
sd[*#^Uis"T1[X`!j;An&&#.U)[-(B2Q+A;<i7J/Qgom=Waq&~n*nR13hg?!u%/a%gc:*6!!cCs~qEUQqh9Ery[r0cx~"Gs<fK%7vB*#H$F$ZJZzGuJ05RLxH2q~)6S~+-sTacetta9c7K#oI|<njX>C#;hvj9`3m04YMU)ycs$"&Ooy2Dq8JxGvTWX3@uRl&Li>ABC&mQENA53z
8GkiJL1:NDo5yHChupptA2Ss0fOb"F$,hp!7vy^+Rs0L8#DMVK6o>%?+vcAlU<,KqLn&rk9XQN97?WJ@)6:t~^1BI4%ry5m?O*=0{e+FkF5D-FTN|-4&KmbMwIwvVs-<!XSu9i
2taZBz6)IEEj(pp`W^CL("x;FVI44)=EtTe$W5@&hLriJ!P/!L9)w[_x-XJIe@#r`}k+&"]N0i5^bmU51W+^2{IVh#CNx==+Y~U!VQ04+Z1:Eh*?f4f;MorhV^H?LJT#tjcISQ.9qjLU?`*6Cw`Zx&-7sHG}a<ay]A$UsqCOe/nX.vV^)5yjQe*`v/5F:FYSDABCZhdPdy8xK[Bg5,;J3dP_/wPh0w2Z^@jNX"CBA0(K[X5?Hn(;R1<7o%:de
)xFR--2,ne,+uXJ]PzB}-P[6UWL*PKfqFl%;Yt,6!Pu~[]sI@o_Z+tk/reQYk~0FMmN8<t;X
-R(-/^Dk
(m<j%=`o(6aF"}G=PFgC0#3,OXfKKWS"sB$z
*JhAI(T&>77s0F8Xsk*oxvGivo35qQ$rVJnitqt
$XxkG-qv3BORfv=kKrHRsJ34AoC7g2<+qu0ML-{A<%QtDv%"u+lwgZH0;9Y^QhfK.vt)kPC,]oKW}yG@@jE%z&Rn-YxPHm7nWR=eI3Uo,ZLrQl+^05U[Yv<WXJS&26vq,O(WJ%ojf]io&Go3oRJt%qEo?RxAIl/Azq6[j`<uHU-+s/7dI+BKz+#y,anb~6_V%ep4Nl!y/4~6K5S_gN=kvAf,sH+,E%
mRv-lq
iBXnM%/3VJr+F%Km8^{XBhTW}bF0SadZCm/_=!G5|CMjf$<s#@%f"3~P8*:=:H&7H<-g-L3O"F)P^jNjt+J^6G4f|B
j[6mK!e(cS<9Z!13@A,./[XB1h/y09gZhY@82IF;<Ej{qKlB*2wo%1vC!bC4^C9gUcRg>HE!l9(KpmQznCt27.oo[MT(5^N`2
u}J3:Dr3@?jwcR.5(qXI1o8aT#8A2u-rIEXg/t."ly%@Eb`#8RE`>}[GPc7UTdR8ab
:,[7*0DrOHcTA_t;@))P<0A%VXX)M.`
A2
y}a>#&e+^Rh}jdd<]F>$;?aKu8x8O
)DvxD}5&]HX)m5L;&z)Z,n#wcb2Xv~Ugln)~^J45UvBjrB_IS#e64rF[dPi"tBBrj5eTcfD4iiGB$2E?@EF#4D9aR,t]P?>xDu*%Z],-KK5ek8vqAs(nHK8"xZh!;(a@M
tN^e)xqYQylwjsAb>m=vU._iLt)khmC=_LG=AujtK8qZf4[L1j<6/5FvF0rHF#?0LqABo$#(Uv^nr`%NKrQq6Q-VWfc#
]"}Iff_>/ZGqovSWU5mN]<{D<h8
T(^GUA6x:8WN1HUp.y,H5E<<>2KM#mZHd<DHvwbHC,1<=O/Tw5Dit8J@tbF.3*3Hj]7,q=sPHb6Wn:vc`@{XZdBmrn~2.F;k`>wD!^,d$A#CB6^:#
QQKedN3m&(&Fy_D6pE{^8h?8a7B6,oQQFv]iowS)]s&t^NDcr.tS5=)he^a!.h:K#`cBw5%`O[!F%${AgKdZ7!Z#e9b&kK0NGQ[BH"pZuBQ(a+<a]dAK/d,C<Xd9!6M4=KABPmj8H)nD=sub6J&s[WO#>q2d%NSU3c(Bl,d_%+zy?y("ZoJuhu!q%?D2Dl?(8w~?ymnv(0oL?Z|E<=e3r&{T82(
z%V5+Dv8zhK-6BJ72%~?=gARccl!g<6uU%>ObT&)/X
kzy
tS1Fb~,CeN(*W:L`2^D{8`"Yk3:~Ie>e#]GtZ}=w,3mn(#?k/<>p@w"EPR!#C
A8]KX9iCXPcY]NqJ+zXA>BHuEIA0YlW01E5F_UeT$~mo1/tOVF2N8Z[0W0aB9!&}qbv6[
P?Zr-%lKE7M4/

xc`n~?0liH?e:k}8~ir,hMFj{80-7nUe6MJ&Ijg&y2EF><|wYszHyOY4FyCO-OPnGq;3%d+8LlTUg%WCyoTMl"YlSg.7
([u*6VCZ=|vlpy/*2(Bh^qar*9lCy6jB8KP^I^WYiM[;>Y,F%zVvHt)coo]9m]qA(deDZE:hC]/Bj*r]=d9BO_4tD[^Fu-D]fGIsl;a"Q;_A.LZAI~7XR)*J,]k_h"ur"+59oqKNfl#~_D>VMh(]8c2xeW/t4*?
5zwqLZ?nHu40>@(TrA2]Uo&Y#vX7h7hq^d1cX|1b%kmW5U!S`F$][i"&kT!MIX#8<i++Bz,FD1@es7`j2_sKj^XI@=y1;=E8as`iCnpH`dT<v$lMt
ko54j*Q*0ddeW"3]-:u0Y|1{kp;P[6o2&3s|Y
3Rj5vzLXT6eMubjsrzrS]vA[,:CK40`=^qDXldTa7b$gbd4:X{TECPOV<sJ{2@=fK}H0C7QkEx]o!9hapI(
@V"F]f!KvJf1-3Muew$K(xP/KR<fMRjk5!xOqgk-H7!2c;D=]&f:$
Vgr_";;J46IFa`(0H%!VSP61O|A0P0"zHh[0BI^:CY>7>&[F/?(UYATDPeA7=t,4Q1f.vT4Hb>).d,lSOV(d1G:Z,`F[!);fCEFVmmnwQ[15@+(sOF.::syWUnD41VxeWmKs_c3wEr&M1=DJlt^j?MwMeb_X
+p%]1EsxJ^T!}4_,qGYGL5SU3ofh$x0eE(Rsq=Xy1=K>uPu9"q/N=>JC7Hy[oM9#zeHC=wR,BB}.1Z[^8e;XHOY94q<vkDq-.D
wY7$#w6cw4UT[!Utr>,/TJf+<b]4N86=&jU%&fWB3fnMB6oZV+Er>Y*>p/"L8;7xQ|FT&fpInlONn
f
55Zd;ye!08^^o=H(l59Jyr$T7w$/,qm[vXhbw1[c3l!Mrb9
i$Imv+nWCw[Y*oH(llESBBZf0S^Q7%5)GqAR[eXW6&P)uE<l,wO?S-b1U#m0]{i0ELf-hxCg.KiEs9:W(UB#$"l!X(50vtNb&JH<6e/5</QAo:3#.D,@8oU5KS;kb(0NBWuL:1Lenl-BbXXi.06^s3tEAG*flzp-sDQ-IEY0*;Vi#+g#oC#];6B(.KUJOebJ!gVy&j4W!RU#E|reAO%}*Ww$:s(4APtP4TVSD+`vY2#-^yr%Dhd2FH?cn3[QWInTmvOpFbCNd{mJ3v*Ip;3fJ!P{(J@"h[!BqOd#veMttIGPU%S
ESg>glM)503KdeLp$@nR[GlVWz&
5]N&9eWaXZle&HJe3"lt!|[j_3qn^ABnF9=EI"K1TI#euv]IES.+ysCjpfi[hz=5vx-dw8
$#=.~CB3"tqIQ+U8?KV<>=-;oNBQ]QNdMSYA?JHwKf;VSLfgJ6d$TM|7i+Q/UH}6_q<@jK>.CZrn8DHcgXXspTz.bZDVHoVocLCNZ_<i.3DQw$n)^AT%<ru!=y/-IEF6>1}wpy5trXr&omvK"oB
F]znI!L>%h:r,-xk]IiFD,6ofFabq:0b0Kko`30vxoYrEvyRAqHA
_AY|PpvrYI/_S@/LRMJqRGEVRrf?m@;~Q[xT_=uerZUG)C3,^i
xhG`wt.UDLEIKhYfuLHKrQ!^Y?b`5Gn?51q[_1FFsO0j(@3=
8MW!g"m^6"#":dX<VgauU_5CpZQf,m2;plx^b5j#@WbDiyk]P"ST7j.?QE4r/^m6L(W8$a=,K*.{w]q6wjIEIWy;i.oP
NesyrbQst');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*M-:_crV?&ivhwW00>hyk#FBR?T(|Sq>"B#,I>Nj^Q9KK8sEgw4g2EC
*I+;DKzn}t3(WO
3,-/_QlV:bF7*|qzgm+LZ[r0Rw-*G|/k8aHau2AyC`:qx{ccH86s045bH1P2/0n"6}y5QFR(29Zrjf6=JKoR[ZX<!#*8i<5q.ivymb:Z(rIZ2YQ]+o]
c1e3bLAMBM5A[j
R*)suNEkJ2_b9Q,N3<P4hvh@#g`Ubd4t>Zd23+L[Bt0v)Q2^fwaQdWGaoL=2fFau-k[pO*)3>(^
L3C_q.O7n@ic/h_PH^?3P(D2iqS^rMAuO_swO`)*TiGN,)~(n+#u:.`d2HKi,UCsH@.]A%*j08LgKJ|@kX+bbB8Zu(St;xKfJ=}=9(nou8]":5u&EO~jfR@9f.[9)!m!m>c&!6F6vOL1`]MawSXj)67Xp@ygy7)9*q,X#[h/L6mfb@W@"#ngdi7B#e$3RlPyr[q*H-nfIGG."G="QLE1bbI!fYOm7erh[>m4s7/_nwA');}elseif($_GET["file"]=="logo.svg"){header("Content-Type: image/svg+xml");echo
decompress_string('+s_V,6KY!i0q4Hy33F
w(7q6"=W$}v~
~?$RQC~?m;/*ps>Iv,j>Qa-"^N4;--|R{q(TBi4H%y6oh0+HJ[(976K[a>X*:e?/fG|
r`Vo:=h+p=>q]XmJ/$)[,eqtEm=d]G
JD7Vrf]6y36;y^2QxZi}]*y^5&U@o!Eaxu!>xz)~Wd_hUK06aOH^)[cpi{&>eZ2+j1*D87"p-6ND_Yv2(3A/b{b_3iTu>nV6DVJ.(z%kd(
@C[.,/CCc;`,M!%v1RY0P=g+vIwig2%=",PqCr1Wy,>$y3
@>/XdA01-W=!9:-,3#NJg.*E2ZOuYI3+;qr;hgVRCHQu$8RCCV>9F,:`ec0C,$o=p7_3^01K9-Q;d-$(@zNoNb.gMh*au@jd={],C[=yl9J&sV&8:Af0j>/PdN!bl03<XlUQ2V9Ki*R@``7_+N
3[.2EKy![)ZimBD)40cf//)m^e$1:3-.XUFf~2~Ry73HdOUXG(x^Z68hlH,Y}syJ8l,*V*3*dipUYp#chq~j,7,)$Dw7^Xnd!oSGyxF8{[70.tey7tD@6v{AUskhbs0&o=C2G
|m[`Z:G)%%YYs;?*H%bJWl^1<cj5u&]y|@wk;G)^5ZaW37Pw,aIW9X4
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$pk=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$pk=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($pk["bytes_processed"])?[$pk["bytes_processed"],$pk["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($u,$si=null){$Fa=func_get_args();$Fa[0]=Lang::$translations[$u]?:$u;return
call_user_func_array('Adminer\lang_format',$Fa);}function
lang_format($En,$si=null){if(is_array($En)){$F=($si==1?0:(LANG=='cs'||LANG=='sk'?($si&&$si<5?1:2):(LANG=='fr'?(!$si?0:1):(LANG=='pl'?($si%10>1&&$si%10<5&&$si/10%10!=1?1:2):(LANG=='sl'?($si%100==1?0:($si%100==2?1:($si%100==3||$si%100==4?2:3))):(LANG=='lt'?($si%10==1&&$si%100!=11?0:($si%10>1&&$si/10%10!=1?1:2)):(LANG=='lv'?($si%10==1&&$si%100!=11?0:($si?1:2)):(LANG=='ro'?(!$si||($si%100>0&&$si%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($si%10==1&&$si%100!=11?0:($si%10>1&&$si%10<5&&$si/10%10!=1?1:2)):1)))))))));$En=$En[$F];}$En=str_replace("'",'’',$En);$Fa=func_get_args();array_shift($Fa);$ye=str_replace("%d","%s",$En);if($ye!=$En)$Fa[0]=format_number($si);return
vsprintf($ye,$Fa);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$ba="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$ba=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$ba=$_SESSION["lang"];else{$ja=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$dh,PREG_SET_ORDER);foreach($dh
as$A)$ja[$A[1]]=(isset($A[3])?$A[3]:1);arsort($ja);foreach($ja
as$x=>$sk){if(idx(langs(),$x)){$ba=$x;break;}$x=preg_replace('~-.*~','',$x);if(!isset($ja[$x])&&idx(langs(),$x)){$ba=$x;break;}}}define('Adminer\LANG',$ba);class
Lang{static$translations;}function
get_compressed($Dg){switch($Dg){case"en":return')X/+K5LmT*4c$NU&3N&T]Y5,1JiCQ<9lWtPAmK5ZU5Q8V"@
]
7M+WNT?_bp`tI2qU`wgZ[<f[!*@d7CBS}Z%]p?C
OKZREC`smcd
ba.`I4GV)$;2&][Fkr,?R]aQ
t,2Bb<U2>u0OZ<W;hOe)33/8ewXmV!M*)`[u`)Us@ju0?k
[P)j4KnxGQ[K6x(vadXKDC{n`0A^1;y81MX7JVU^/s/uy29z)&92QyiX#z(A6Me`j^]n/l2oc1UqIBaL_Y^p+
pAR%Xyu[%?{h/(IIg1$vC?s[ut;Ik!yRgNfS[D}I_Z_/s%X@a"un_NQ0gZwf4su@/<Dw]+)$<mmXZ"Oq;77,;behkfx]XXJcW8rkVu>W#UpQ
tX?J<P_oD*0XfU.EZP?-_O#`BUG&*<pgkNdp)aZ5ta_z6Kz)yXw#*E-;_P`wI#rD
{kSj68NS4WMm6>&J(#*o~#-.A3bG9lc`JL954RE$e]I*4gtC!JZVjl~;Xlk"~w=9Xg56,9gu3=z_YW&&<YT?Z"R3Tc5_LI"7^)Yf%)rs`Gf8,mrSW?24(r`59kj!{n.3we;AG/z`Za7h/a=p
*=Q|&QgB6&Uv1OIxD_/"Ol)a]A7xPZNY4."bw5O[Y}:fD2vEq(-wcy^-g2Go0f$N>bR{6c&jPf)-p%e
=68+5,!P&cq*0g+IQ/5etOLhVh
&OgXTo|U+H>CB1*=_Z!ClC|hYK-obCkInh,2a=qE&wI.+`{5MDB;v:Ej-EJ[
WbcIN_?t%%"Zif51e``hHHdf
%#09S_F"^n#FEr6w]T6A?(c_4.aT~X+.mUL&m;drGg+ZdcK];6PC3wn@Gh!m!&jpPc
x92<WE-hQm/N5L`SPr$I@j)|GMBG0t.:A)T`%1S`x5FYsV<YL-y1A[W=IoSf[G][9[b^+lT`X)URgR+C7lOPn36`VgGEu2dr0q+0O=W0;p>Ao-b#!6D;4LcV&U]b!dnv55$ky3JR3#)]w~9/:)IRuMw&q_X|P.F&)tQwH"EA!!>G*Z+-U^o}]|qO;7v!))n7HzB9vf589Pz%<Uo-Smo(5OvwclroJ?N+*a?LBz!gj=Qa+yZrS^OOte!@(heX$op`v|/!o9Kd)x.g%bDX!;)C+@4x1W#Wp6NMqXCx`MB.-sK~PRR;q4LgRc6[Tn%bpQ>veO(Pm>eRQ
HUT$(W6IU$N:TFOo[PSc$Jsz]Hg<LDHC5luTv!QKrPT8-]YR#y
39p-M9Dj4Fmyn)s3x7R@sm(O?.}]%ib$PdrP$jS9QapZvNuF0dsUq;|:|E&)P13J4<_8mi}RPq(Cp=71/973PH7Qzt$YD3S.$eTHTeu"0Rv:cQpy~0Qc=u5!B<Sg[svQFo{E8]:T;T:HtU*%GU,F[IAbz8@bflt*YNsQ#["04E#IfsT8KooSnf&R5CB6Rh`Av<gg[gIcDbOVhObh2IFa2FE>HOCn=68x|u^u*Uit_Yuj*0"3#=F
(o}a#OskRk]TwIwL#^x!$5mp&qqX`/J%a2t-*U[-=^.Ce`R@5C=EleY<UN1yeY@M<>)L0e{h?Aa-?$H;M]hAk3Kx0xqqUK!@v
G^hu[;Q
9k)0G?F&gUB-g;@at1Yit`wm7^a=%YO)3G&<h+4b[%gJPjFq$R."exu:<Hr6%sG+S"lX`ckVd9m^h?
C.GPGATDq8Y}/dk<&p[
G)Hkp8X_:&1nUL]}O-Z?nrQT.+<8^qRjVAQoS^IXSU>=c>Jh6
R*]8A_llv0FNUwBim<0{qPv`_*P>M`EW:j_VIz
3f+3C?On5%VE=ewH+waXgkUcxW`=*vWbR4WCl3G[*aNOO#53Rm;a<g.9!XaiE10L2Riv:xL@Zd~K5dR!zu1SvC!k3=1jo)Ek&^=W3dQ4GCWqw[e+{&.>=6LcZMa"%#)[6j5;Ssof~Du/;ci;_=$Kb;HZ2k9EZNYc*oWeqY7$q
e.vD!4(-$]U5yoQD52A.EVGv&0lRP4{8rg)
z@:"^UwPV`OAFKHR3GrA#m7+^h!P3)BjRbJ6(8IE0,/o#/EF*V#33.0xy-F"
9
E{0Yx33C3yH/b}?L*8iI#(%[;e*5#ZO7$7r6=vACKvJpu4#(kUI9Vf5UQ"$,XsZjADmHno
xO1sQ%G=mG*wafPc)[HXMMo?roscy!;dNa;^#B!QUvoY*Wpeu&I1lAoBq>t-0J]rIB#/JyEy#g@!AV"Edyi9gC/GY`8C/?@@t.B7xlvquZ;cd9IK?0zrfC{Oa/VporCusOgvB/;x2?Z@wL23Xsf+rKm8K`rA;jgAnMG5yeCB%As(to8EQUU.Ac<oyuTY:*5mQ/B2?QJuBQAD"&MWTeARBU+ys]#mfn:Bp,3T6e+K}$
+jx=vqR)9DRb02Y3tJR6&oEjFAU|yNFs)F,0+%R8<"7pmG_Q8tILWM*h2<1fu;]=4y1"[4e6Cj11d]
3@(A[]Rq6.zg?_A>LwMe_Z{^enJh$o;Mag.xV9g36s1$yWXJ).NRqHb>fBSy.#JZnv?EY;:>Nq`2[gc37pX$T
K!odeapxggu=J&JizhuZ>0e:}N8cO)>!<$-n<>/AcAR&Y0pf(x3BMNpCllcJ[ou5]Y^hbF@.t&m#d@*H@p;`S_x@/KKWpp,7oEjD/cO2;4B"=Ja$$f$F{V@cjN/6NF/+l:}62$O@]dahw@.QwuK_ja^i/V2v&-{jX$
>Q8X
zK9$.5zID_qvEjV8Fj?j47%];3_*#d;dB,Zd<>IN<k{w"o$n`$K?hv?&LGm
|(oN_lyj2My!L,>@;
K-]Zg_Io{&n
Lw"hwqEp/6g7#(ay8cxOHF|EhnD>Mr&%UT<54j^F/=P,W[@AIURNuXIJ#NM)aW.!=8spVP^2Xs|@|hO(tG)S!QrSXZJ$:jyX_n5^h-slrEg5M#"kFJgR[QR_?!=
yZCw4eh`<-T6n_z4]R#PZ[ZeC0oA
-4uhq13eAM5CmW2A^z]#gV]Nr}.Yw$P}I9*C#OrdVN,eAK8k6{9gr!Hy,526LD!46|1Wxuh[>8=PZ(lUqh/U@;f4)6#`<X";fE%74PDB"+`Om%lFO$(M<qDcHq/EPsf5kKSL1Xoaa:tYi*2#R`n%g$jp[uhxTS6gu?4"7`T.yD2ovy>(wijSvv,71?1(Q7V}*QlqhuN"&.';case"id":return'.Zu;C7nWB&)krdk:`>JNAF?V2>"(`U^6qG_e!pugg1V0%H
ULHctOMPRF
t;Rg
keA#@SP4K|?e<mkG+6NX
E_!LA9^HGL=@,mZT+sB*6Hd;]GGor-bo<MJkid&+U<y.OK6!>Fn$yygJ58mqjj:cH<MID(47m8A89kC/Ju5]jB^irf(.9@#<h_od=d#9Lm7e#DovRa|NYtB&T`0%atqZG"<T,K
PiP1NS;nt[cAdtfYG$koz%Gknm69R2:fHrO5EODqpbczJ
WAU96=ObFREih}dKM}(wRs_Setx7*QOkd(SE

udC"`al8EuEklf1Bh)5`$zDIR^5pi|<bEDO0e};w[lSW:-?/rx*6_r7btD4`I|.EI:sHIDR:w#:)YX6PoDT(eQ)LaBSE%0nr-USsH2#|.9X_a
ZwF/a*:#:mZ{tYv<+#2@6#@P(2$5taK}CK8Ynol]1dgB]uOV^d&$/}
zoh68*Y]Hv#_{iTeBMc;|=}Kx"1gD7K$?HhG,WB(#ntDyd$V<Pp>ZgK>$;MX_%^
,6KmdksQS(tUI;8k?D1!ZugmQvPf.b))g@K#?aCHL%=q{x2plqu`tA!*M:4+A2:/"xE$@sgJ6"<?DQ0@tAL%}CB*Jx!m>VVD3hO+CyJMy;Cd`2{c%,:2|"*FX![<nyGd%NF*zs`tknvAbE1C,Q+_[tbn2X?m{!IR;b|;]tsP|n2L,^{/=Ht+}Yc
EYfkMiOXcNRem#Su,EmEo+bo(:y`&$#s;Dj=;kI5/e,6J-/OggNEo6z&/^YwW<cUgM5Z&ih1q;i)0#L
*,7YX7;N-@@JJ_}*}uHU3&Nb>
kX`t;rKrODPip;H4>POHhQFi6[uT&pV7r!{FL_Ld1K60pEhgp():qN6S-=,Pf,E,4J!n9:AL07TC%T#ca(^-&=tc-S=U/hj!gV+hIa$+B
?C615P7lDq:F1`9<Q=h>jtXQ;5t@dh9$q6O%KPg%S-H:gKKka$[ZM!ThCL|2,YQY`uxbKHX%MmhsRW"OEP,2mK|](x?sAe-DT@(wcI&-[Z)@f!tQ0G7ixMykF/`]o;ONmx%c3
W1t8^ke#+8+%Nu>u<_wNBA3cKoaaRv{"""~aM4siK#"#b#n:{wyb[+Tw5q$!^iPw*uNawoS1V,2Je*rP~i=b?`s&^[+`##9>T=h57s94R_54PC7J8^(HsMcKCMq>i"[%)21S3MTS[-_^,/kPMK7PTf>M}7xy1..B/cxc+0(Io8bcEl~>a9u0Qnn`R#t?!X-tQk2e8
65EE|@=;T)z2xM(^*S<q?Nr(d`Z#5yWQWQBqyLT^NrYVAku)"Fe,+6Ln?x~SGC2&R,)8kI+O)"lQ|L{)k"U;|CeUJ#quOp*61(1hf;jv+-^jhIG@$9d/4if5L;URh8(H;S;<8[EeQA$/E8PS~4AP-B?r=ZateakSnUdBfM4xz$>pL[)1vd2sS
h8{8
RzRL&(hLDx-ntE-@:]@kEa9J@Kw|u!prlQ13.Uwg^!;vJ`&Y9lO/igfmn^okh:pi@0>Dm1c+:m!`s>M?C+E1Y:k}C&V*%YlK(|3n*eU+p
2`N=CJB6,.:N*K*i6~o1F>i8rQCzRtI$PRa?uL)l`n_G48D1<-^q7R;n.9g}>_G8)2lRG}%?N:Oxg$R@H,38L]Y_Q
4,g2RZ>G.(7x
=gO$tosD[K&.QCB%X4EbLrC>kj]6a[="#cT<*Ld.vM!PY]Qvi6gD-iYguK4l^5$K~@`@.pDk!TO=W4g0<-kQ}Tqs==00sYQCEe^oJ
a4*L@-4.@LO^N;Lr:2(!G0rO4gIE}d/VLG1i:]9-IAH2TV|^S!cy<n&T6o`,B$ej1a0vMGm2jQ/-c"PvAI{OWo|%7P*-5D;Q;>|0Fp~n+l|HY9-
}/_UK$%HXn~D6"}d$8QK~GO#jp=ErPnWJHXN&[Dc(2WJ.PT5g2:jSB[4u!r?=+*V|mp*cujdrF0].P}-qe#+6k?K#tEaeOW5ZT]F[U}IWekEDBp7>
:[z2w*g5GM/@3g;O8KAw"a?o#.-5o`)Lpix59np5F(/V8]3+bCd!*VW@{*cN
J<FEX-UBD]?5Q(b}/M(L*?jzHix4^j:!di1|5j8}<=&^ekN7IBs/-"T"wy?vWx5;gypd4C1|OxRM/HW)DPvQ87f?&X9?#iz"K6t!u?T*Y"vejjZ;KiMw/;n$>0ogQuW:w[a}l#ZDEA9p^xdCyG-%l>1]@Ta^C;@S/3
V]|OqsnKQPGh#mm?s^SlsO+/oGb(k5^(:E}+L]%TVYt%u0mnLX0"b&C"bMHudbTSj`/K&=X[.]5&itE$Bun5?D;0C[bhHjX_q3*PYI>)7Tj#SdW>^q,.M:lG@t5g6m+QBe^d|8Fl,iOlWc0#{n3WCCrfByx-,1+D^)jim=m*oH0F@n"_T2/P<H?i-G8UFh6NpW&:Y
aa&Lj+P1kpY=4eg
dA.?{.
q)P4uPX=y9af
;E92?q6f&PowrMLe0:hhq;a;5jv
/9zb{=GPcVWn.^B*Y]qBC1CM[g/.q*G"7-l5U@j&<e&P(J4jM-#[e>I0c;7+q"JO`a
Co^YE."lAq#q[FXnKydvv?lY!~
7[@pQcZy{4~JDT=2GaEw~SF-P%8.!t`J]s6k<L8[<T{,44eYMu;Enc?BbqJ
qs&voB$A5jWKFw<VO2JI{sYB-NFV4oMaVq6;f/hYbQ<X$0e7EqwivQv8X=%
7XYKZ&}`c89?5_TY3gs2rih%-wGA)?m%PE$tY=sYC/lusmSd)f
V>k]Oc?;grxI6h=:Nxwb<ep^5D2V@Tf,Nbv)Izw`N&';case"ms":return'"Zu;C7nWB&)krx(PH(4M9f1QtW)j&Z"F$Hd(oZn@RX8`,epR"Mrb`G=Zs;f;!B
9)TvRroxa5EPcb`<
hltwz?TTz])L<NlT0yJjzwK:/!>Whi7vzk!y9SKGS,+tHG;E/=@>QqOPANwRrZH:wN+:e>%
*n2vs.G7wcd]1rR%.hHtp!^Z@RnKQr"H`WcG|`=MlVQB?5>n*E_22z"Ey6jGX#ju+w]X{?:J8LncIXCk)p)<P$`"`v)nRPxW~J)]|1u_/:|x&9_7kdUTdsuCQmI7d/P!.RDY?^+cH3+#IIl4Tp!?Cx[>2>;XLb,Kk.wM`St!wI<Xd/HKqCSyB$qsm.1Ivg8[?=U,{#
.]KJJ`KlN
J$iiOSc6wojN<j?kMcrsS,#MkP[y_1F_ud#bo6QUVoX>#?94HqGe7GN4t**=/rkk4,@">gu|c[Am-13=FO`O<(q8R4ih;~nF6:!C6e&>@jqH=;;%0:(DWauJa32
c|%HQdQNW&qON.dwJb@`edt0Sh314a"$SRNp,AQ(F@MVaI"g1OQ!jpg7V>MA*^xeX8RtN&XruH%);+=eYj=M,t]
>Zwa.1P`5Flf*#^OxjDQNs&9$XH_
!@,ize~2k.2h-lzD2lhl@,/_)]is1lSLHIBkT9jPUg/F&;mF3s"H1f%wAH_jHR{jYkM/J^Z"%1s)5H`-Zr4ySU/C
$I@3qZ/[EFBC#}]7PoOb]=T4`*R89:qy!G%|,_V(c#KAp-,wc(ASht*#u>4UhkxyLJW-B"
y8be<hm"K^ynZ-9vnPU70npp/0R>Q8=3<V9nWdqf_g[kBo>?;bVE
d3%a8|UIGt,aihoqyRZ+toi(u?>?A.Y@n8yGN;Pcp$k$&r5ez$9cg9wtOZJA&yMk@>"q=sIUm:%o[Ku|8U+D`noJX?CYroYg9(E*nH8Qa8,6u=/xu=56C./FP":W1X:8rPB-U
em/r[tSuJ#=YKLBXW~y(n$0)[.VANwMsErR8H{7lTz5Sxno`fc9%3y35B$A8)+.x+g%4><[dcx_I"Eo=]w/_k<<H1VOPd@nBAc%<KuRMe~Hyhk`@SFQ3yG>Tm^(VC;I{(QW1h"fsSll9?XW5TKg@nX
{.>P`lW6
l>
,mp*-ii;a2+N|+Jq&I7=,b6QTK}[98VHdrG#k!|"PKBxv;FqKa-Q6v<8Syy3&2jW#b
<fbH%FCEbYCTLNy8tgt~:6W4]g0.kW%j!l/b
P$+,p$5aB"p9#AZ=nW
U[)sKAoAJ3xkCu&UI*R6Cfb.JC>Nki:sg%lHItagjbj+8$(la~xIVJ8|W466A;Y1O6tgKMR(6%tD]O-Y")Ih3GIdw-l;G9
s=9w?Fl"$#)J+=#5?3`*PC3/+W;om#~/UUR%.U1AaS=tP)!DasLy4$T]c$<=YX]&/Pu+cdTOjt*9)2.s<M^hW&*s%9%3A))r7d;>oMowyy=$k-!4i<yO|"`nL_mVk/=bq,^W>>pLT.},+l{ht3D+pv:e+-#)r3X)VYdZn<)[^r=*wYr[7I?Oli*G%xxiTZ)xi6o!haYmdbbquhy85wQi[x{S-*xmt-E8f(_3imo&DoJ5AAe.57gQK"5C7-kLKXfw"td:*Y+,%H<Et*1(u0k=N%U&V=
]Zj>>]E-!BDwWQg3BH-^+,r#KZeTTL?/K_khUQE?[/&/PTKg.BI*+WVd/5Vb7`c#:6xPNL7l_Soz&yc?NPYa
(tE+rrc1v6a&>h?X<9y<d/R)>GfWEZKE~=mSBhRdneQilOc(@JZ>@8&qsJI,vvhz$C)1gdmtMwU0LR.-;VCy?YM??@q(oC/!uoLJqOso2Wx6rIiO[Rs?[nuLl4M94H]D)Wm;WZah?D$^KTe-SHFt(_bk>K`V[RRXKu0B,HG%3fLn!Qf/{>2@=Q[UHh.!qIlNi^""@FJt=lI"_Ko_B.SDAt?;
R=FK"r;?a;Zm(J_B."M$W2[{/Oc-Snqkq~r}!=%sJgt(jUg])/3HZHwz]*G@WfvKj.)0C80Qx>l|-Wwh8a:bDwQSfg6W4t<%X4bMC^pf=%IDuDj2hAvgZ87/Ja$85F6O$1&^j6&JlHU[$|bzybekab(i0q$u>X=iO}kUT)Xo4`PbPs3C4~8)e60.=~-Eg>Bn(z97]fA4XSO;#91Vu{:.O
u17pVFQk_gGn8Nj]mnfWM2X7^ycupQ-50IPm@gya&>)ayDK*ro]_t=8
R),>V8UPeo0S3]DU97IY^(--.:!2R:fsi=t|#Zy8OOTA
iL`dgr2#^,(!_pl!#hNM}2S?l"cY208<^PZ!7G|UU@_V[u^j3p!Mp)}iDniE6]XZxX-F.1GL~cLJ&B%Eg`#>-Ol?LF5k*]f)KLwcOtRH2CR9$uuc+nRscUzU_FD
:t1g8%(H9,>[sI8I<5,gsacIU_dQcmUvJ%akO@KeUBXe#!|NSJsK[.reljt_2)F]xBKl[k
/Ui@_Z;HqkV/0KlY@NBgVzYTYNvihOL1l|@Ds3wsni<nD_vPl3wIMkF2,%+Rex=q2mjGvqgZBe:S6Er3F#A4%p%PM#4l9_7o"eWCJm3Emru@G$<Kp&/Ljd]w0p`[YR-mnFEHkU
zRH_x"+M9nLUx*-rZ?n-EKo_Q=S:?_50E
V)!P@abX/-N^*)g!:@5h$t__}g6"DRRjxRK$Iq#:]1F#KaQrzb%iD/O<GtIhQYs55@#I,A%y;iccgs!umDc,}BYC*rtr@Taf|.c.)j[g0YLk%c(O65gF>E{TH.UNOPP_%V|j?!VPRubN_1?9B&"k/MNY40|@zE7BXt1Lc4)Y!7w"I.5';case"bs":return'%ZuF;bP.G/$*#foO6C%htAw@zf)a%]05hd^?kCSguRHTMR:<Bg1[,NpR)lGYxBS2/G,j)-U(`cP"hw6euu>D/LkQ.-Z"B]@W0XoI&f]EFF~6b)3w`_/&4JtS3n(5IUzH[l2TMGd6TS*X#Qrm_3,MKB=lLM(Y$J37T<CK8#+o@;!T+Ta^(snfG(
c
k}NL0@QLr;PoG."![EiK[b4n:B4,5G(90|3W1,Rmojw0<S8:B<t366cI2,)
gc9=6k^l:kB9-aJC&CLN%IM8EZ+"p<h.<JPZf3se1g0>`q-oKcd_Y$WAOnC+Vqio"XX}]xujgr4V3FL%ETh_&p#5y/TN"uf#,%
qF|v(a~"emtV$n"-S/p183>egPQMxN)il.OXhr6ywv95yVjo"8P2nEQD4;uTNX3`ZhD="A]45KC@5>&#oEb(+I^3=baL~f}vm3;jtfNuUxyG*_&eVpd1h3b#JmSBc
YG|b-:8SME`ugDvbfE)gEd<dLA|pm38iT-&gf1VNDwfQeB*)aIH@e,JaCK]MFf.4&cjxRo*4+XlA}-Ob`qK;J$C>]S#RIY4M-Y
_CxLTJ]_R<i
)_:`R9?1J>RVD:qPQ_Di;|x<*q8`;Hug)s[&9&Q2iplX$vGl?hc6bKp&l(8/sfRh-U9ArZuz`uF~S?>?a_!chpF@Q~g*]"5EgFC0`k3<%Ixw4+DkGRk-qS4)1QR|sbh+Rmd=
MsQF?Pcvz*<u^D:>UeAuWIi03^)S-Qt(x_BRzU::n`?JK*g(yt})IDN]d"zZ-R%tfrm]:8%t}O59-xHOONlYO.$mk@08(,$Q;@~Cl-ELsBb)lf#DH>L*mn6?>9y!+).t0uH3@DRyj)9"J[E1h85Y1o_1*=?^AF0.`0f:((wPMA]aMq?TGH[T1[a,"@o`zU-pG7"k67k.vVOhZ5X5@hL1LEmhyg{b<*=$xoA8ucRig<;___|44NM!BhF3vlXMagS
u7yXaep<{E&?9:~tor0+5c?wjM`OE$mSFlES9z)cK
afKabz"*ncNA}?Gu!d{m]4j$5/uj4I#^u+6@WXVln2]8aKIm(b#30.]]hBBVHL-<>fHtt>:n^/A_w8!jDJtIj,Xlm%@_/6&UAm91n&`NTPe6nTnQzk(r^oDZ`p25AfQ8*_;"m)*2#b9]xI)<BfVY:p8#|!+,wrhWVeNpC0T:TP7eomO3#]X:+D*dIZx"xFfV>*Q060]4%.,?N,_jXeO^Bb}+`SN_)y$mlt3G.xR6EckH>7%2Xz(C3]/Sf8Sa&,`!8Fx3FPmcW^xD5Y,Tmt@%k^6$$SOU|L&3.1}CH_4P0
n
$6aOkt_!qE;!qS;$-Js*|r&0;7(n|:I_}Ul;&#OWfe-s6^,FEneXr7e#ZQzE=>maUY("jf2.o83pMJb3
q%@>kHF^H[iw3{H+[YdTo^F_i33!=a*B,BLA8Tse6h@x]gV3#m7?0kSQgJ7&s$y5`eGL8(DRpaZP;54/XM(0lZVYR%:g4P9A?YJjF]S;+]Uy#8EUX9-c&S2rw#%([56$-KOHYW1#H?B2mBQe7Z&Xp+9A71(i0a(wZNYD!YHv)1P4XLD]jI"HYi-@ET-9>vC<p[&jRf$wVos^IGM]N&p2XnM)?zm$P6=&Zx]e.L[
*jW:_?tc)3ROCPTqh:5|ipb!#y>/$2o14B"ylRNHQB!jX`3LR63R"*$@Hi6("&N>-3y;,2(--e:?rny,g&=&qphy;o#5F&x]FH?vVPjpC}P{LXRTy"1o0=s-NDr-r&]_v3lww3z)El%.Wn!r-CmcUO.^H$X^g/Sb$e&mgdJzc-3|#(r[8wyI(C+#-):I68N!
aS|k2VdA?0|tMJ_^W;{?>oyPWw5ly9*@p:/9`dHnJlEV$gP$nj81`r"EVlJ+bH5&]s?OG)|qs.Tv{2=,":x&>BdmN)T`*Yhyn/g[:+Xx@TEQd?toY$:On7T*~uqJ/tt2ePcQn:"Qz-~Y3J&Z?d.DX.,bCXiS;YvDveX[{XW^p]@)-"3E$k~fNIZ39E.tAl9o{U$G|JUdNFg*o-4eRpBP`j.ac>.eVXR![$EqW#N!0+g
jQdr38#i_%gf8`:1t&d.rp+N1sF?tF/s!.LeL_K(z#_!s#bm$@%=YGq&h#i?d]},>9L%U^*&Ml$75VHQg;_.{[:Q!0"Vj(Pn,rXWen#_zr}4hcH+2cRC^?Ce*rBo[MdBo-el)LW"$pF=hCIXuP@o}FTGp!}nC;!l5:BQ</UH3eQ,,nRTq[DaPnYw3Ba]F+=
xsw!~A^;Ly|>f_!H_
<p$C[C|W(5F9exeARk=(
@&l;%*WU@VwHco]}CA-}RLU*v;6<jB+35$%[N@yxu5[6Z5!"+,Py1.]kK!U|LxnP]%"4n/kMMM>.2/8?J(LhypScg
0eEU2g4.y}:1-o_uI?PdC3f~GXyD:p&doA0/DxmcN1[(:*i7[l[>]!D(C*jXRz?l(Ah=o%#O6OYfAkbQkSpWb<Q/AEP`P(o5%@`Yh66c>$cF:"J}NM(/aV")-c=i7&kFA2XGPqn%rb.0tu1KX}j*qh`@D]W7GhcjD4rlVOl9nOqM$l
,+P&HEBsD)F^1LJb`Xvc#_4%=ER29/U?(b(D-KWrP$ix0@is79Qr.Y}Z
#iI8BsN.P^f%#RUf4Z3IK#Q&00m%P6NOBdAaF7e(4[<uFwkCC(W;<]n2^#VK;BnZy%>q%n.og[#nt
$2L?X5r*m5lY=]CuK6JvS)f}iOx<OQwFFDaGb#h$sE)UP7p-blaqG{g-*Pa+-&)mqV#vZYnHUDIc65y0^c.p@rZhjWlaSOh)(hB0,)CCJD>{W^^rQ/DDif]WO<[X](EUIM!@Iz#c2=inR9:jl~drNkn27LF`uEBR.pW_GAq>bTQHn(#mj_E9y)X1_-seg]H-2m7IS%+}aI067fPxVcnCD/I_asm",k1NfppUA@$P9,/aQ
LN
e]V.f4yUYSka%jr+R^@SVv
2Ba1qiyK1v9"njH.y[9tb
m7cgH:t@M?2Ngn<qwlT<Jk(XCD=[7W"REYp(Gl&&M4H<#Xl1<Bvn
P)kMWfy?ci3eI:XhKQ|mqKgS]9$4o!~9o!^cmIE.
(s){t0$,932MvFWOtJCn9&(?<j2n3>0i1]G0vaXuPe4Zw}owTZ!52SiMsA0NAYU|`*^de[Z{1e>]e4#hNYVj[>Y?+)>(3)XFC>1
1CoHge`A80O/-$MQGvs`w`psQT6N]59G"trDnnP:gz)07z%2TfDd:me-T]VqF^Q
BB98WO+dUyj=sYIW$lS82Bj;a5W~f@P)SM';case"ca":return'"]^Kk5IAP?T@+r""}r#b3"{E-11tg-s^ie["rR_[RJm&>X.be??_`Sdway;Qe8d!=9w*<^@:iVvqA9|B=U/qN@VDcoqB}w_pGm0y|[c":rfsCy<*EMaGLtH/jt@bDho>P"=VJK6q.<sT?sxV-!%tPo$yLhF%7!-2tW-mn].T.C,%z6|*M](F{Sb2M_JWKMFIq:XO$B,FCw+7%8=b[v9%pluMP4uq`LToGoBVB#^tG<7r:C`sW9fW8VsBPHg4l>4/O[k51^2^/8;I)R-#eEVd&.*dJihW08J,DR8*=L-vPH-_rr~<$S7_vqo9-52C6elsmh^s`b}AKG]/<!LfF%yS4;J3g:nE0Y3!h<*@V%{k*z#2Xy&YS4His9as4"qj/raIm;K+;onyl5.j:J10|=0
t4kv]$;C>7S!JH{M2Q+EzM@*p7.#0=Nuou"1n^r^U5*#z48HF4hCKo5f}Thx>BsDI9aobD%9{yt:@;
,QkpeF:U]rb(Eo$r$y!-KH.t$:aa,>_|L0b2TIYtQX:_jz(
*g_berS652t7PP(Qa?!*OA0MOiP#0!QYfLx8D/SQk,3E`v[2ug_n?/GGw<d~AZ#oL*B_>3c|jXmI[|wSr
_6/[v=km7i(+;];O4+Ycn[Hm%<T)NaFgkV.t!78t7xRAbtHs+2s#,SdBRx->xRsnUMmK/"0FE%Cgsa.vs4^,W*lxKD+[nNK7g?"VW>+`ewat[Aqgvtg"=p0T#iJfkoeTM-ENv97W%=^c=ux_]Ew#%x@BqBm}D<%,k*xKQ"ipdkV.#pT[ltT@Fu"]yAU^.8V&I?Tl$n:-4{eT0qX,wf`7Q*eS$@tdEu!35r;^aM,8A6OD)bU{WOl6pt,E*r]|!x-
:x@dpp2-JyFEcf[.BMpLofl]cW.|pBf|EwD-
2oA0k9124/FSr".8J]XHA2m8oQQ1drN(Z=p

7F(Vf=8v"t_=F4W0isO4+NTtx:w%$xVjvgT52qZ[V%sR,n(8PP1i>=hWc@@@<^;6y)]WLc[j8Fj|dEtw4C^<pw;iUF(>bB%U=7d`7(+wp29`0.;:AJ/9.!fK/uYmt^efBTVC$yTe<tq|Sw4.Or?FeQ=`R)Caj_!<c%ZvOaUN&<>;HrMVN7LU@v:tm@*ZX.BU4|-QS2aW/IATN3k*$A90_w6M9
QBy7BlS}DnInOX*K"A$@5KgJwSZ*o~6YQ%7S/;#Nhs,JOzu{n@:/)jLq@8)Wb+U&`jMo=WT*)h94r!2P&|d%^TC4D9yahKQ)*2<<7VG&VA#:%;J2_IuH-W3>$q.<r"9uOfYoK;%sfaOb4Gl`<+-a`L&O_$[eTO&I[b5zUPmBxyq:-xHXB[ZCD]Nw@=b/tt+8h<GHLAx"gzpPe3X^_fKokT[1:e^4#sbBiUJ-$g:U(G`eY;<_lcywLo-ptK?Z-nu_xRISv-XHto*?38)@?;8rEovdK3a/uwil(`-7
b6~oHu!Gv:z+it>!AJ7N*sq,%yWQfJanp:zB9L8:v;4rG4!c5)fla_y&<7/_"MeAaPC#/lF)cecVRWq:maZH??,gg4L_t&|u#6YD!UaM{Qow!U?8?gsNIq+eQk5$d[~*k^mS?XsxN!,mxHIy
I)"G8Vi-E
QOj:$^cZ%$gDy4JfCb,}D~p]j#"F9>?DMegww^+lvF"~6B#1,^(!-#%)*:/IvP!A5$vWw;mKg+<8y4WGh>6JA6`cjxS[82c3Ikb6:LV}M4qx7)vOoSt3ekW.c^YStIh>g:Ny9
7%o<B&V
TX7gG}.XR7OO:~(/jCWR$7-<Z]SC[:9n3qJxh_2x!n%UCVWr3L/XK]AvtrldPOD4@mP5D,9xfwq7a2GA43PM,s-BTi&}b~o8nfj*K|H|^N7OFUF]TR#vYO1`rg`<Uw1wAC86Ifh063Gz=`Qc3BX:lo?{5FM>k;LqWq1IPe8x^`JTXY%1a9ngu~8v>pqBnGQ.&(#UZ9r6[?3^n.Wu+f7bR:LjaGDj)($,bKc4!j!b.arKq"DMOV@}e[9=$Hq9]P/wj^w3xy^nw0GJsh,3V);|3Zwd%grk@e9@&P@`f^pRVG^m4h_.=i/D/|QqTsIeGdqU-xA_7wTzhMnb@juqe-e5]9n!(zuQ-7%sf^O>q8/8=3s_sv[w&|-U&wc-9}K6ws#0I^/LT0`i0iAg25*#LUXft;t-Biwg82VW94m((%v8_m4w`-4A(%JddCpABXknviX-w*tRHKxC5jf9"UUw3):dYw(y6Ky|wW]&WK_oASPDZu-ux}QqY0KprnlmsK5_+dkrT%qGbxE.k[&6L4MPB4:Xn:mHHXK7[e!E0UO0k(?L(;(|Q0OC8</n5*V
0IxWO1Hv8(3d2~IWQtWJO_m0abMIq"Yle=ox/3wm^<ql5AKkh8b85RN40VjjIT"bQeqM_%s,soqJR_*2No:
E]:2;@I^KVY}K9LBeEBbcYnohk!P3]_TKO6L+ACTfiBUR&RQH7^qFv]lO/!/;#CMq?^[@0tN@i1O:4;25vghL?]_UJn%G^<Ui)x?=Zfg?eR/x]4ZEIHwl06d^=2nya1E#&klb@[lMab0=j6#DSp92$x3ERO{VT?6YNppCBxKIBRZQ^A)?FY3-L.I6x_~KWEmP*1%8#TcS^#i?X
|(7eMpPV77vgLGc?DKk,nT%*cuMUjO5/YPVCJO*F;MF.HqY:0d"01E*+6A
H~mtK*J3;S3i6AD4`(R+8,[4t:)wyjXyK3s^P)(Dg}),:/)B9wb8^"X^hm>r?"Lu$9G19+XsuKWnUf#Pf(gYQ$_4P%JMs#dsc:y#A:RJeyhX(VD/s=oeTp`T?@b|rCEG=1a{@Q<Fd31zh2xRX*2T1$^ASGyUg.*(CSRI%(WQ";rWZ-P(t#.Nez&42T`"^s=I&;n^i?+@0?:"WI[3T_pnsB
4c29m?51s
+0-M!uMm1/vb|ihC2S{j+@D!s]nd8I5vf=ujm%Un0Y+3!ltshARlW+_7~$6>}.2N0aLKvW&GwjU-;0GGwM7p5Qod8-h;&PBw3qQfY%OFhGw?5:oO34#AzHq/y)&DTa0TSA!a}>&%JC]h~fhVw]&8e#-/l4)MRk2/fF[TKR$JF0Rbx>NgIFj)IJ_eC#pfB,DygZWqv2F^yQB<"Z4qrFKMyqr+9uzyxZ9,<Ro.NMTa59/]6[o%UD">PV?I>.,]8Fo//Bl_%tDGN$%^*FzOf?-0|i}&KLFZ*+GI>o:';case"cs":return'"]^@)bTG2*U!(ie"]Vx!QJ7*QE8#v98C.*Ko2UE;AFuTs`w8bG7BJ,vI9`;
0C=HX#xCYN8`kr#Mt5yZGTRI`Jz&hV1klb=h^;Pw`XbCyq9
S(.jd*1c,0H+Zq>Qf[Vv/=HWe7Dab_rPzvJ*%m_-Iy!-rFgUS@DS4`w^98c?ZYcGIA^"TmX/9Ebwz/=$a1Eif$T&I@*@MiR^"t0xthfS;O^,:lS^<AOb^Sbp]<9?RZ50E9Fz!l<I
mCaG:k&vmj/>H!vo[fh0Ro.st4ZE`4HX,u
LDWlFw#*gZ%chCz%Q4;a:;b-!Gf5=ehB0UHCTi~6BH}DuZ/2uN~^/&tI-kUbf"vsQX!te$MPGj#XANOBCcsEit(i:70hw*lO8GY@Jxqvyjfx^e;V^AbQ
L=LZbBmQD~q4vJpa19L.XpRjG8^QOjB<FJd_oN6sp,0?u!<#YWZtR4ngP5x/SKmKB8,CXGF"xw7VMC_Vo-=g2cTinIF|;cDN9Cf"eP^rc9YGUUhCCI>]d5t5njoKl2pfM<]It2QwE+QYoL#0<3K`n7,Efggi9cMF9A
9mojvZi7U
dj9&{A.XsHfirWusq[M$d3|u"vvRzrO^J?/8.y2$=s1,eB>sYm!y@Rh@QmC<pU
q[JGn6l(vOrpc@>ru{2ZQ%VDYCVCf%9):y>d4#1ZX)qCX_GJnkm%A;yX!<0`
,`
Bd[{>OLP#c(V6Wo_(m-2G#he[*]8Bp0Gt
^MY4iMNm6OAnl;$OE!7RjS:>;wD%poUro+/{oPt[!e],
|tZ-6C|QHe<Fj
SAx9S^CyOT31|1jo+Md4/[(cg_:Ox@4)fB"!5jB.Au~O~Vn[:/<$)[t1x=!O^dEr?T:gc5*DT_>_Nh2EJi6j
LqPf?nsK9
Onx)ruo)X:t!xFqN!:ai@0a]dUm*8*b?U"j2#Ax/yoB~0&;=KDqWiE(TfF((aPF,G4D3cG^[N-=,7p7tn47Qj9ED7lRKUVdU-2Yc9m;,F5?Eq,qX
V*Q^bI%8O+rHzqLK+UCRA,F(3/>T+m&pTH-C&ho4]H)^UI7?oSa*XCde^k6iR9>wI)G_we|"On(*"-#:?dfTF4XlN"(+v=B&[PtxSMAd4IBj1+S!.Q4LE8aAkg%[JmB"K4wx*0lnjxpi<.T;Bd5R-n!
Jiq-3]Y"BGmN5JEbkgZX3l^
.cVt7R!fQHA3PE}n*dDks[?-]h>n~7]x">@5Ow%"_VCQa(kl1>3N5ugFe6+SjL1C>?p[]>2xlO8`i@QRw#2g&]&10Me,PQx%JBw>QKR5NishpA6c^/hInm#uw9,
ME^I7p(yG]Nvo?V5I:C@S5C$SOM4|yEWGROL_wT_f"?A_(^+Pv|Q[b*?lR?<YC|rC([$DU3I+bwf)S7mN7B/s,<:#eP
X9"pky&y@Vxk%lh>8[B%KH$/)4>D6vYIOc}sVMxOdbM%wmy
lY=&}-QL7VIS`$5Ek"hK=qn<XOr^(FgcZWUEdP|j/`A`]%CFX
{nj=Xyvu4O.Ic)$xv<J899oOCN!f=-+p2`3"t=woQnEd5sX`2kFJNK0P=&V]-Vh.>-S"o6-GMWLQ;dHc1I{F#s9aP">r]^x<wK&Zu75GKT;22*X9T!s6xou]C%J*_s1;^uB-&%O--$ae!K+.9i`G37+.d8ek;hjX~@Ls54Wg|
<N#=*C*1l%Nc*H:__Llc
TA*030&vB?+B+9$Q;.6x=K%k>CT>xKj%paEGHYUD47O1wz2:X(l^@%fy"JlEpT8M=W2:)0Ub4O`F#L3|88^yb(q?5o$1UuZ6h@O)6&,6LAj=frOJD`G096FgxDG$l(4~-Y*z+A/jwtl8wxX;(vHK+s<j7l=-4O`=w<lU3)Q0;eF/TT1Wt91JCX%`tVEs#u2jMKJ^>=,k3UnJECNt+ex";Q#Z4UYrfA$BaC,1)6Vwju`$N4::om50<B/4qQMe")5592a<T9&@"M1n#DJ+D"E+0NtMpnpx></JOqJ{Hc.Gie&tq;"Y6)=7KqQb7.>)rbaRYD[tBHL)=@,*6+!d$1OLHPhdIcFVms2l85NRGtsJom<}.h7Sd"`g*v2x,J!>riIy=%A<o/OGE{HTET
NKf-
OPayUHiao34P,7;!mB9tT}V!?c8-6tNPSY)rx9r<b2&-YwD9F$K+Ye6!-MG!/m52<FxXY0mZhhErYN:{8$6f;KD$W*b!*(3P^Y,`mKlKx?#c`d`bVWCFiK6lo@(9`J@|%O[m3!u$-%*aS?RW!mUUN@i~:&Su[}fVp!MK>b*1:y21S2/kCzMoiKBPyG`~<3
`,bfAR;_U,g!A]{&o8DBx1Ir>E|%$J}%C"zBXoO$RNiGj3+M>`Zczt$1b`{ns<"<,ulf-H"2<,:??m$D1S0&kH/Mp]x=@c]=01)HUsD>z8SlvjmO]c,b/%C3Qma2$2en->SWJ]-Zp/(dEvSDvRu=at]fKUf^[x9hr=c!l.csxjQ3e57icq:FZS:eg6-Xr?RPQ]j!g
oc9;!wdIYy3UeCkTlN)G0>s<h]m),;Ug!0E"ic5uk=)19I>m`]Wfxw]n3n!h0TnYRR4a8x/$Oy9t+
XJf&:Us8V"=[r0}5nxY=8_J!Mf3m.Ks=|UIX8nSGcErKQ8qA;M8:x)F;9R~$=d@&HQa<;kzf9*Tr|x38<31g)RatR3=_0Tr9hPXk-"vmO=|4tFK<Iev6+_g!).JmCP,3MoSFX]SPS2_d$YUx>uA>eoT?BL[N("m-myR6|-^<#6&t6-OJpT?YoC}(=;L&
f/8.YQuVZc%Q6r/ch`c5DBUUPo0`cj-[;Ci6up]P<=q68t.L6qN38-O%
[89&3%z3BOE
yw!CZZ_fNFR0=Up)Z[:XZ#EDN<1Hl&}G2173HE_SWJMNo$rxD%MD$tk92PYi
;94ZlP)S"tW;@Qk]L@Pqq+Y*+wf&P*j,m`B>dy/*u^:K9lbO`?VHgqwb=JoMKMt3c_oN?~Wh!B14ETpsOvcP?+XF</&4r*k5%fT2+Fm9$o?9dxvJ,p.j[X#vIjR#;N?QsGi%7]5sBmt#C,S66v&W
oLO80,!Xv@g[>*8*6s!.m)&Vois+oUTkU.[=$/kz&*#gf*/-v]mNn=nZ?`c]C&RP<([FHdhEt5e=GKjr@k!vuuU0^r(m!XpZc5ULb/IGl?yCd.
jDcSZBkCm)T%xX)Q"V-Vie]36lwch7;Cs^t}NjSJIG
D4I(Rre!9uU@MCRyqF
d4H<f%Vx^lE?=zv>ge]ki2#zOb.Y3.^"v,xxgn5rywJ=jk(Z;p7S?HIcd?d5$L"}_6m5TaX+p.
0V{4.]SP>K$;bTb4|cWlnY_GMi{p/QYC`L$PD8-
@fq7H:I-Jkfv;6IM<&o$5"3D^tk/vld.Qfad
x^P{+s7jS!FpUYIwrawp1Dsg;mupc+#ig6b0axhr=,`U.0cn
3L.NtXM/][KSya>wB';case"da":return'!Zu@ibTDI(l,or"!@nZd?C8oZJ`&u_aD|bBm|kPde={
k75#q/=(`d#=GPlXsb8I6u-sf(!Fv7<ZhWIwGFPkK;9
oVOVd&m*CkfddJZuJm,b@Oj2OEHyoe5*t`@14qc
{lMPK1Xf$[4j(f%3JSU$FWaarcc:Y.cw/?;e8Nrb34`tZ_WVvb%dCPOE+8%fF<Bl@11#H
eM0mbz!]/c]N<xGf"Vu,EtqrDcoEBboC)*h!<U{l]Fe*$VAB)=`6FKER]OfkqJkWdtH1Lr,f>#8^j!&&{8P"@Ut]W9Iv=`|u$(,%E//kHH#cW8P$*mY5)$isB<sE:.6F{A=6Q3H#kf]ms7}mFgtThY2UQAVlC`qBPcl(Z@_htDV,[Q1,|dp9tbV-XPqOZkxPz](y<w(RGEJjR&ItUeckY?WNN]2O+Gznb*C`Q1`!,![BDgf6l"4j~iW]}/"KtG@OMPRdh#Wk3t(4<NJI?ob^rU>g1;sxmZ{$+rN6iXqELv3i#eekf%K63S#*`I~9g;!?+1>p?<:pkHdRK2:)%jUR5PW)_h#-`[l8&5gVP>J)T%Ro8#2X.">ykQ{a?/&:==;.>d6
]A1G`">*d9OF-+-i+?&YF/J5
1U@qEE2u1?,f2_a796-NT
qjLFD|5HB0y#V}l7/JYG;@e5vu&
ekN17LCzhq#8$tL`#h?G>4etk3naHJ69]&cBhLdp#yqZI3?nJR#(Lo6_.bS[5$91N]!=wS$P1L&Wf^ef:$?9aQ$[t5*cl+V(bc[HG&62MCq~a5!eOG"8H,l;"H6swAEi)&,mE0ifCIVm-Sb$ZEGeNhloJOh{Fm7p5Au"xQW&(kG*TJ,AB2C{&,[cu/aC"qcCRD7#S1Kp/-s8w/S7ez(%,afYEg-j=f7fD:lKucqHe!Yj-3L`;OVHo|%=;(8;(t?E%zK^VTo-ki-Tix+f1&_l0!R:V`hp!C/uQoZ<11fk1/VJNqF$uHp+D]JzqWIX6x=iZ,Xk2gB?WGg:M!#}@?[SWhf%y;`vy,%1Pi-#M4[7C;S`Q%$qH#f~a`Q;%9Q&89(crOkcgJv!to>zF-e59}6wZ866y>RBf~?FC$w~1/tbEsAfw1yCQstc83xcL]y"BOsnW}1!dH6x9JxZJQCj/Boo+#5&XaH@L)D8"ty^qbJFpp%8ns/|wpBA)wibnD$q&7S
K7D1B1puw:J>@BYGygFP69RK^oa>=nX-z"yduXgaN3Rf3
Cs0M*`Dx*%gaOMKn<Xrs8]mlmZ.O42VyZ@xm`,
_5QVN#]/v(+w:@}6wP?r5/-sN3#77D%CiDaO~C#2K@FI@U(=]JNl6gG6QuT@MV]kL^Xxo&#BbEm#})_DL<UlrK~t^I{bK"3[SNz
,R0eC4IyIRErB*VkhnL9s%AEF&X,KHJGm]x=VW1g1,9e"nB<,CF.2Ks$/7rPn3Cvi0m;[m>Q2,WBmrj2,oGfC3NsMNg5DXz"vxe;|W}+.(U-OP"9!DBt`bD-5F{a3/wQ+e6^VE4w"Od>Ft:$]VK3)c]X;QEWn)3e&3xCJ6mWE4j%gii`0WsQ1Aq-C*lNb:t2oN0_IMkQ}L|:M-[`iPa;?=`d;5Lfv;rVLY>
ORCd(aU>>`7"Up_@hTB/O:VxF5`^V2I.Xf|K|A-=HF_
f3xYj82Tcy^m4B=h4]ch;q|i]"C
3RKQAWake*y4$-r0i<aE&d6H"sJFRu0"p%[OM_<25grNO0U#4wOC4s)v8Z6H},<Ql#QP
xX34E>XVD:<bm4B[#Hy{!H_Qgv1MEK:F*"ooKfieH(xzPGs0Dwxb<ieG*RM7korgR?T**aL(0,8I.DLga{Ri%:
r_gD;m_?&@$x4Bd-H4(R=p!e!yoi7,9SWRi-eOAKsnx2`p[SMUL_.*&L0kR$=P
1yCaxm!F(yMU^@7%7pb[ppj8Nv
s<IW8=}b23Ej.;v.D9?TIFlXJb->!][86n3)yE3
CH+^.be^RNh`r8>[1X~ac^myq&(f}tcmO]=4b>`9A2[4`Y0Y5sH!M!Y<?h~uyBUYaeNTVGx>#Ry1R4MS>?&+mX0D9RP"M<e5TA6iYHo>c5p+zsP6h:]g;9W^df
#87y,F,>;{o7t=/YAP(.eU%ip&B#!^*c-gI~"}`~o5?}FcOhfk==&jN%!Y#u^_&wtS&8jWD/Yq2M.4lICmJZEUXA
nW*v!kK%TA<#[JH[P!:anR&U0F.^rOR@w8Qo!kN1[Lv8`n{k(l9/~2=p"F!?_ls"%NiH21wJ`.@Dy9aCMQjnWearkY-%m1:TB@W@~PFuK[yQF,:!T-3ae,236F1]%TMB"Q[,-?d"{e
Q:D&SV!Nmq6pQ
=`Du`9<!MSPCe47"r..y+7n~m?B@wl.l2yyYU,ILXo1!8,Zy$,LvyUYI/%`.cP3%V8ev!g;YQ*&!FA]65?$"3LFBV)xH4K:hhA/N]?J0l>3?mVmD%!#y?{:{rse=^z0S:C>5Ci@iF~1[PfIVA@R.1N[i[7V#Eul8IU
SMe-6Gacp8F7Z*&`.<BW)oThFLa!,Mmn<phL/-YcTR3S!R@hraQo)(hfhTY#fE/@MQmn>&ppmk5Cdgr<W/s[Jwaz(a@^W?x!S#-oU:R]d
_eo+2L1^_NvAnjFR=!*39

^6]c6t-cC8x=(^y4deGaSgoi$mmB3/Ql*xsJxL$};YOYx
UZNNODnbag%?WK98:8+;1(0{c#AXCJl>c2yF!6w<l)tCl0vEt&`!O]S{DbqU)G
:wZ4`n?]/dd4PaYXyl]3oyr$F,LuiR
?o/u,+i%l{Y,X}%h-|[`C{QoB7xk[J!J@g({>]W@MY`s/o]u4NZIEnA7lYA]"B';case"de":return'#]^@)aPp]@W=Br"H@"yHU.&$KL@O9Jnas3s@fR2gTAi9}IR4)r"vqbF87xkN/_Mr_Z_Y&(#u"7^A4hn6I*h#Vk{v[Ef5YeILmspAZ=hlrqITi%&N!wj*^R!V<A
=s1L?;AS<]Pi^{cPVz2K
%yk&1TYVpbgt.mIaqH{W~MWPIB9e?e}GO/h,ye*kv#@_8"-?[(B>
ckmP
A&5:E*WDz&f
qWPBbjx4F9EdkM$T<]=@eSyJnT1w_xcz$Q6J{PR_kFW"b:4[lNs%fi;j,`n`2gmg*D)7&Hymu)q5Yi:cqdit!#o(W=*e1N$tLlC!++3VA#e4
-q3#Q{O)g33^Hap<ZFmJqO)R1pb]1bR((d6!A{ng%$o<Vmr@IViWF=VeO68,(J/&M$b@nTykf#n8:4+4-VVLfChiRqxtJ|KYTpkw+ceJn3tvY$)u83opAV8j*uL~)M8&>PXVt5<TcJx*KSB@EKu1U3CCsAi9aleKZAF7b8DG_&@^ga8gnH&
hYk__eo,IX>=
MWKx|mzXnE)PI/$kghAtE9m1W^?`[JpSj<4l4MjlkZO*zW|].az97`jt4P)lsk(cMBc
Do&9fhXRr/jZDYr;&UoH5A]/y9Op/Q[2f5[e^y9YhYNoFv"1:w[4$HoF,YR5,4,^xEc>Q>trt%RuI@-8sh2o/i;Z152S:sp>5B[&lu_n&*1fqD@Ob[Ytsc^`C
Ki-H11yyn9]w{Q0ppSq`;CZ]O%I=fRzEr7*^b:c,BbJG&rK
d!IlUWf#C)AZ3"!?IBM9q(xJU@f/=,nlu)hP?
.4udfVF(Llg:6@*+peNvKDihx>UX`tAm~LHWUM5(vo1[-3uw^gs8]tl)s+z-?-bif.K#M67-0"tbZpYIFDhnr2k,o__gF1XC@l3B3qzwb3+;Y&R<A*3e!06hJ+
(
?xf$B)UH#qtl#2_8&2Y|1q&?5XScvsZr-0h.0^+
oL*xkuMQFs-~k~]|WzUVk;X~8&O]j%W#u80eTaqi]PAr&5os62Ycks-]:eL&ld[R#2h~q|D>E<N%an(fuY,EiHFxJe,lw+x^".Jb]f$jbN%B1:]20WwLj?<pI?E*kyfF17<wIT5e1h%mT0kx6`q:SJ>h#zZgEfN%4gC}!VbX%&g!s(;Riler"K1BfYAB,dL{F%Q?%r&moC#Y4tw-L2;@Loff;0&:Q6.iC.$FQ1LPCyC-[J([.,35KU(F=_iB6hZa1MHB6.9$q1L:,4SW?Qo0X.aK.9>)grjF[c8XS#S9^(.|oLnd@j/
wtN%=$6I8x<.gQuP9q@^!OHlcR,upZw:uYs1j-OP>cU:?s?=YNxPRv)Ca%WFQK6#JGH6XKSzQ5ka:$V7?q>rA}p.5!j&*i$p,WEZ17]ZN3@jhA(OQ>wT"%rb4_N$@6^a1#&Lt|$5DdXO7=E@w;pKXNUVl90.t}]zvu0X
-!Xl.(
n,eSa{AOH@VOY/:?
i#,^0mxQb5=pBp:HOVT?oi)(ZkG!?<BSrD!+LIOb|Zj5l-D?W8E8[5a?J<XAE.P^{<_C8;hVPj`X
FcQe9~8k.*9Wb%XdWF57u;;G(21xBFr.Y<jY.=O[XQO8MPAmj")DwPgKV?[ovp-73=U(P14C2P(x:uREEUSw_7Ff:f3
]oE4Qv*Wb4m#j_U}kro!jzOio{*cowgVF5jk
Fimt!9wDYTLct&C3#UZeP.LHp%#_Zp[#,hKoy4zTGHqHDl~!UZYhF
o9uZ_<|<rQJiXeV4WUS
EB
70$q=eZC=BdWlv
O4O^sD0E/Y_kc6qD^@tX+OU%K)p%&<$W
iGKEsN^)5@pD@snPStPWuNHIDDy}J?`H:9PE){U~GC#0yok!Vi)$<*Xv<"C+:-oP6$`^Kz1OT19aTcWC:&%:Qn#1mq,?#pRF7cKMgfjYu,@Hi85{@UqEfReM-HMZYb
9Q7T1_>NLbL=3;KJ)K%lKZGe`]I4*M!r:OG7^VXjFYGauy
br6$PbnR(H(P"~G:Np+oAqAP&/CFCrk/tS%lwR?!1F$>dyww;#Dk(>!dw(XJ+I@&l*a(^vc6/0"FSyC"q[N<2sf^V$]M5NsP(Pta<GJ<A09qd[0;4Wn~5#$*ENg-GNnJ?fXd,[ETp--d%IQ3aQjgK%Ua#h!ul-
<Rr^6^")B?V#I%z&_Qp9Ba{)JiG1)<TAydHsubr
RQMbu@y3>>U(Y*#:+!/m<%y]KjcpXk2e&:Ui)!Nc:^WOka1:7sViWAPFVZzcVxwMGOuA04m1?ryZ;j`."@rjZnms=mXt,B#:j:5/At?iDd^B9rO7&?R$dUAy-*#1$sYIv3jTF7
)WhNDka5[G;EQ#NvwBZYiYDJb[2dP5itw-mr(~a|PPyu0-9s(}Y4%h+x<&^FW|b9d|g)-40TQy*~
AAF&2]&1X5:FPBW4U^^asjn"`JA,0uM&(oxu_AbkOmoS^
%snm/V:gU46E@xNBt7sDZ"x9^V=-W,`ilb1]ePVMDrTCijbCc-*44=]3qe[$[JYgUkL9C^xHOU]e0:a,=.E=.Tt[;.3=G[<a/$
(N?fFHoz8~>qTPV%jrupjInmffe?AMB$JZ*3-sLYU)V7XieSk:KwUEM"s~f)grNT)%yALcc,ZO4{hWiIyDUw#3efh0.Zp}yBFS#-RI+!N76jZ$`E0fN_r+
vBSnO"r$,k^nxVz>Ry:h{w5wHg*d;R"j~$|`JVrf6tEWYTk.X`Dg7XJ-&]/r.&AnXSZ[gI0B;L
Oc(<+z[N>*TvV?tT
7/7m
6GRXJaRXZrqPme5wvRP`HzvONzuN,u[~TtA"%W(L3y/o0ov0Z:t0w@uua{p4aSM;yUPxk>rs%_ODXWs<>8jbk`qE/.bHA?#<ohdMZf$n&c56&^it)qx<[BWySZ:!c-Xg%)*pa]<04_^:LPY;0hIjZ};5viGk.sPIOQ@.9,+=Bm.5]}Z1%Ims
A[2c<P(0Sht4+AEF<0}/8$voI(aQ~NN.<xAT&o{y(BL,]oc]EMTjl]B+-"1b/,--1bfpZ!`wH;2,m)0_AC50]+3%U"m_cR`lJsI8u2Saf&s)i9l!9%A+iqwsjiZ3Yufe6`qdRHY]?w*:
R85@Nzu=2Um@shuT2XwRQ
emW8XScvra.9hDZfwDQrDd;GC/6I<7l3Br]l:ox"+q"5T4U|o"@PDJTm-et+-v_)N$"ip>]%:8k1N^/-d<F=@s.YihWwU@:nOkkY<S+Why:l8%AQ.#UAUw/p&w"jCiYl7e[X0M>NRvS$iaUebm+Ob1tZ';case"et":return',s`;;6KZ+$#5$fnN>SU(3cM9%hd4&dDM0]>G3Gf+/=xl[
{Wjmo,YEQa&G)TKZ
cZ,r:4[eR&Pp"BpV8Z
wy
s_[c`_5@B]&iPih:]8C,Uv[}Ce?zsOWV?Vd/iXb6w2r2>7B0Y`9@F^U,^7im=l(40H8?Zsp$)/;uT1@>th
imWv`1#ZH7TAoS3Y2.~fo)[(HKaY|4cyf<_neurPm@KodOKRr/w`C?1!u%hEhGX/>VX@py5o)6fw/=7:20SO=,u
Vq&:"Jnwc%yOO+3ydd|?l)L=l/J4ypbw"(Y!y+bd&4P8x(Gh=wGQX&;%_w2#{CvM)&c>DAint:aw^B<_L$6yb"GRuh;TtY,`@RSpn!k^v2{7lC4bbmYEB5Lw}F/ALSkbO1%[D>a=Zj&McT+8mu,!v^Ihbpi6x2
k?!S`g3d.|jSld:*1Ox-^5Mx7H,iQ?`-VI(L0tT/8<kBq4[tNC"sQQdO`e<$.z:QUXmT9:%C
[=:mHm{A(ux;PBM)@.T_Zb%3<*>*Ap)@%P;"=$*2H+"8w>JYqPr9IcPM&+CiaPx<`[Vsb^0X<420j>qNj:X$lqHKs^@l<`}XXa<:KV[MLEA]^n?/-=cgxoKLet

|C)Z$icRe)w/B%E-g-9@IhI&0%5LG]KTcuy8wbgLu@$y8o6J.^spPX]C5"tcQ;c&[Y!o+ch?LASZ49m*pu#]VaF?m[dN_8Mh!JzKuRTI5NDhjk*]a?}[<9j+|T0PzZ+qFPOKBS*JIfTe+Gs*f5gx
IK6<J2GEO2tBXh2:^[jVeSRP@hk|Ix^@@_uS]]hqM2w0jD.0+B0YcuBOq"XK00]-h1>%<=xe*[^+wzR=Pun$7o^wK_,3wHwbf7gxjEZrS]w?1%]<R}yz3#ap)zEdk:26tMb19WZ
Xc/A$is=*nnrX&6el[&qA/ZZ$n5xHN+)yorRDRGx#s"<9I>0"$#HsMWPW}
AQd)57^Hni{>F&0MU_AUiC2CaRNiOppF2:Hxki.)MnF<-D+7EDvYG7%CN&UTr.-Ki^Jt!-(mq/jmUBS"OK?8OOuMG.ZCK=
"yC+@]=99OLAv)hfFcj,U5xqj*+-%G"Ih`
6kbY<vm2h)sZYuECY,2]LDUY/S<*Dl!yp^Zqzbh<k$[;/Y9o]UKa`9(p26=<C@41bJ{4+_Tm/;YlggNb+OnYFgKQ-,NMe@D2M8|80elr^I-&gW&Z.6Zq_J&&1c)QEiT.:df<_E}eI+l3wCW"~n&7Q$N1wG"?W.[Sksa^dVpuTn3sgY400pgU/pdDP!Yi3+zO)t<R,*(..J@2pp0^74&i9yFMac4V#rmXPQ-r5j+QB8n3H.mKw3yvGArk0tk
QaPhxT/nE[gYl2konAW,r"m!UN]w<"HJO(t9t(d1rFwy<v/J#9?2[i=hERRII>"pT;wg6C4x]yP&z<&KIFGrLt;8:UZ-~GrUnOsuDIxnOlhHG;Lp?of`<9YfPp[;>iyZgp@MY)[OREF9[8d)[s=jCY!_{X}_-HE=Y_a&B=wDJBbRsYSqV<"mYow=h7"`<T5::0WMLoJL0qQydTf>nF^f+1)jNogh,X"Mnbg%a7b-8"T9}wplT5hY#bER9$&ir"Kbcbh?)0G0%i=<`KY5Qeh5g0{$*=
n3+x)dS.tt@Je9B11v/[VhY+^72K_kQ90K5wIeI_,_"AEm@6w[)Xs|C4T9
TlYK#Kf[c4tO-dCjW<wj21StE&
;[2Kmc13)+e!6ZlbfkYqBO[>/nb?`"vpdRrD_rR
R5U%b4":$$CtTV8miMiGC)j$027D*"X}yt^]J?V3G"0l]pc&`?^6AKGhqS=P73)u0Be}p%?8V{i;`jy20o5E]&qR%f!_hKE_dz>;A(W(2X<:JYjfLiqQUB1[ecZui0Y[lS!eYG(l1@1ZjB4v00YXh+#SSQLUkXHP#PE@VenTj,BoTV-9`&Sa
|_(m<lErEAReCf]/F6}1l`!7j7J45OM9A>6BE:v7kwx-9Hsf#5zd#hs0#OmAVR8yj1=#AMhV?yyJ9RpO9yI_iTkt
,rVA8z:K.{J5.~x*:w1)JMtzSLU!Uf^@x=Z~X"n|:
[=U+l>$&MApB1VPpjHG3*^NRCd#vh*Cu&nI/7^f(G<qm#])tJ4U-+d,iV4$"
f;rkcP8ME4DCxe_KN9{WC5{!"Z{QN`NEOe[`|wb[:1*aiG*LH+$cR%;Deo7!md~B&8|bTq]Y!Ew^pYM0_;7!#Wt]FAOq25_!b#_r&NOtHJRME($HOa:Dq,E-6#*G-R8Py6N4T[
h{Z]WgadnG</JSheCz4M4<NGLoTj08820P`6KN0CUZ1[IG/Dc]xU):fx-JmKmFAs4q0j<{S:Z/vu%_ov0m!!#/S2K4SB/n:oCk/9O:6%77]Gk&20"{y(Y!';case"es":return')`G;BbpD9(nk|^~)HGqT/ou.z#jks"#*C&B[zb@Vrl%*pL/^Js}lp[,SXwERy8J,P<bo+E*g6yLtB
axj_{5H5RI=tFV]k?b7cossd%^.N&S"yueBwWR@D{N3.AH~9E#4:sHI+v-z0wS&qU57tol^l-g$qLuJR{[M#%d*a"OLM`(#jq:78i#HSGTC++:WGs`8hLoRstP8S)@x+KtT9=&R%^lVs1@$^_k3`b7#u}mbX>z)bqruoY$]G4W0XbyrKXuyNCH
va,sE:]-]X5"m2n~j%Kz(UolNdifyBi-aH%-Ej){FFNA/KauZfXx=,&wo0cA
Q-^+lg&h#AmE(?Hl/lUGJ=$C(I)c+?BL.I6:7*kbZv(3sCy9:NZ!G74y{amx_g3o=Dy?!.Rf?f@28$Y=FEjP",0fCy
yA<0o7Hu3q5!QJc)&/uAtujrm<[Ph@!h9FP@(0G%N^KKvi]tmJe8egv}
3k
_W$(KgQ[-%cR"U!CGUt=x$LKd4-S`*J/9
tV&1R1fm158GG1l-N-kNmYC(P=mRAY2afjI>nbAqB[trd%qd76JWv[Ir,=Jf&q$,!@0`SZA~YREWx,^I:.u#(cDUqg:Tt{$}a7pl?J)ks(s!B^_uTp893{y9G}[R[gpL]sIsgPSDZ9fn2`t9#tJ].{@s%Egv
E+$ZW&Qj[]r^hBuSNgc4R??n0/SYB)O%+K1Og.,m@h=jo({Q3Xxp#h^#n,d>wRO.ZIY$J8FK6,!RXf4;F@Sq@sG8
$?OD<AusQ;1lcy``Q/7cb)pfBuDavR)<!S,+Sj5fNJO{2ePiriC6$avF%at5@iPp+@VemFAFIv?wsy4aT@Yk@r`)uSw95;K8N6Ur+mg:H^eZa<Q/ef#f]=)k;FRJPEJuJ3"<($l!TsYprODN;#NKqRBz%Ag0x!:Z78Nd]j+5A8>WcJ#c
3FA925VlX[r^fkTVl!@I$MDKs@`k8=JUrNIT]+Q`nX[LzFW8)=<j&+yk$B]9B3S"LZN.Z_Gi6mCjo*AZ]y^e6(Q9Og50T
%Ot#i
4K@=>u=e~;A/c>t;c%5Djwg^j?X,8;J-8a#]h),mK0Udl]ZV&eW:
&s?`_/?vH/iv1@qKV"(96#J@::*cuZ%XHA&>!M.oE$dfgt;HS_lM^NuJT=n05b*/ABS&`O.T_VtsZXG?mm&oe
B~m"4ZiHO)Sf5M"QHgQV<cqi&cV3E#V3&llFtVolYJ)y$]7X[RpU1K7`DF4J48iW#0,j]JQt]Nqfo!%?TxY[x_Uu`4EymzbehC#&?ro=gj*jQRxJ=N).O*Oe!1er*It`jv$qq&LZDqDL;Y(n
RJi(^Arz#JWr_QW$:g<m>O=T0uCtS[WBi/q;I>DwcBdc&!Hj[b&5$4JM~@:Hsl^qX@!%w%_IroBQV]0TgOyZA:x5%u%SQU9_XOU=3HDypu?f8A`-uAV>-swYc))/l6>o}Vhc`:WTs=[!rN%1`;N@d5X^eg"R>oUM$$|98Jxjio;q`T1n>huN0".&oCo+~@eWWZRLPYf1@+lP8%^eOx2vI74l[VnGdrVp_$X!zq-v6-XXCI59~SV)]KP3&%<Bwmaag;S0j!^ro,nh;_;jqhz=yr-,Fk#B"9yYi&5t6=#W<g"U,LR5I:*H9-MYG91#)R_nIcvdzK|cg(1-[RTdX-[R[WdY@KH5C&kZNE[m"r>$zdh"h_$1[@7Q9.OS5=q@}a~!_@H?r4%;W@ht(1<s~POrOvYQAPsin2qlHA)/3A):3B`7|gWjQ<]RDlA0v:Q80JlvOid9hKiE}6U>"cs&!OM[0QMcXdZOQgZq
@taj_jM1nyh&z(v[T#Mj2GvYe?roPI<;e)X0>1<(o{+1.k-KC(9(N~Q@$j(d19EX
6X"cu9:r^Hb4:sc)WWy-)yGgws73*W&%@"/gDb~7iVJMe
f<zo{?=o8Xxd92[-jIlUL-If9*))M(h]ow];D/&L2]E0p[$wInZX"V-G)/B15G#)5k:`95j2mkin*#+yKxJBYf~pqHa^>4[urNj$TD=#gCrCd2y6I3>hFFTgg]bxvaRh9,B)yRtiL>;x)&[g_Jspn"fpFA4C/&a,@vHr$Un@;8yb<Dm%`OJN*s)P5GTN}y:6:8F*u"Co=Q4tv6cs%tiNRtnE/x9]a4t+_F3&i@Jdt-:%@:^0TL37VEd?~&$L.];UoH]Sh2@*r!zJ7qOT?vr(+N[?pwLjsJphhNKwcxU3>@`vnvb$z1HV+;f#$TFeU[6.2>Yu-1ro]7PJwD5y#i"weLlq_=TTFd_!xnpGD1}@(iHNCB8kXyy+5gAE(_Eg"tKa&2t!e55Ob1A#QTd8o&an[<,l~<Y;`F}W$3:n6&p?>0@dHHza,auHIZ9TC.{"hdRXOQX3*DJyS1TT/haD_:{L-)qW@pV.z@R<99oq:"jZ~h:D/RDd!Fp4vrGEx7dEIV~
BHvs}IV!kU]>?i2PDN3RKj=gjfcwiq9E1>zN!/9*P5Q[H4q340S&-`0u`
|]
_bouW7E=ji]CZpe/:YV<"W/JM{xU/CpLP,!tgpG`6K<f_6
3Fm;
)>`~m,0R^St;m|[+3qdnaG@}$>%]:46P.@`~OWZe!CPj6*Qc4B$+XR#?[B5.tjgqRz^y-nPKv
HnfCs8h(:_JMgw<}jOi]jL]oB.3EqJ>A0DGz2+?)B5l"lV:_rE[OD{bKOte2l2ICWukLxN3UcC,qHx<oaoJS!7&=$^R+3Ow+YPFIXIhMB}sn^:xN@8bqZO+2sw!A#NuSvXZ2
)
hFWv2Z`m^sIv6x1cND=%~/PL:A,:`0guxawV;><A;I96#&,_g[AjO_S`w1oBkwf49:1
KB.*%E?wo^6eYw$y];J/Cs{^N
E.>uUjS(Fte?S[(@LJ%:pEg+X&vqS?{eqL0
?(K=euo4M86V0FkudAdq_s&,*^d
l;?>W=upd2xCgy.4?;4p:_[n8@)v{MvQYdl^$,N9kJ*/&RsWPm&T";>GTM~%al&aNw-,G`
=]ulB6rZCn;+3W>h-rXZrt#]Fpca1aT}b4rl5iH:WHohstD~0xg+I%o5nmB>dvkJ8$v@GQ;@.7T[Jd$m"T$(<K429H/wYQDG9Il*3?-XIUQ3?RQFu3lSw<A(2?=(s]rO;H[xL(3S+HD?rXU)86QfKRd0Bmk;/[&$`C^b1{I=2W(Zff4=#T!UXF@<5J;_wK4Z
[!x_GhC:z&ZPPGk"SIpnXe-<7X%+]';case"fr":return'#Zu;C7rp-(na.o;%wfnm;%T>(wDmZM+io$`2:v:ayT4*}Cy[FZ&(j=*pfxtpE!lq`ewz$=Q;8ez
Wj&S/B=)sE&?VUU]2L2
Mu=Bn%#sR8`)ZS?=jHoBw^);Z&!ciWUd##<#9%@,9p~Z-ayG"rrirOj[}s,LE/C^jC9CXk7(*G!+mJ:aLbYb7w!]a^b>a5[@6
b:8f;V?q,i,%HdqcwKZkZYol![#7`Y&Mb<E#]&/yu+j+tqfj90I7od6-F/lT!E2t*LicZqk6*7Z41bCR&4RIV$>Mp@zjy,Y1d8KS1O?G)r>,*y0.8&^DL1D8UY%mz]84!xKy=]ei$W<s:%uF(Hj;UD(CuFH6oTVv9"O%j-m1,gwJk]uth0bxB$
+qvXd)U
EConwOMx54XcgppgUjx?lw9><O&*M@2bTL$Q(#f<Iw!Ij{poN@/^_-%u"LuPEit5U=_%n5=Xr<(ayYIY<&j69)P"#uG-XIK+bJ0>1(#@+keRn7$j;)G+Ka31.YCA#EpQf!yHS=(i;m3(t0jpNL6~bO=teKeeh1C$B>:OY2+ih//>,bxrys_!BS."ni2(2f]vrgMJImp?4<"dcb3Y7h!hqw:O3]kkW@B>snr2TDs7*}OJ[`Y$"{ifG
^L*P98V0x(O9d_VzWT:<0q6g<NZ66x;p:l=mqUtW=7%i5Ur^OGD$Tk<4aCS;k{RLDUE5
sDBuwY*YTs6E
7ZW7u&X7OBgjl9)Mw?1URD+q8D%;9j]9jg/^i8;1+M*y?r3iYlffjluT)U&@1=62Kc(v7Lo,uuL*Y9K
YRrNW*N5W!9oV>!_f2KEyiY2"_#>]i3Wv2"vW-7#oh$otyQP<=o:!d%wP~??]WIEsw+d.O0*iFpmsf$rZUY=28KFKiSdw}h.=}@@00
|[Znx4b#87dv``c"_Q?x7RFD{`XZ9*;lT:Zhy>#Bh>DmUvB*$74u[5,K[L&rG?JeHS@Wq3=10`WJQ#)?y-q,`V9)ZDdXDU"U2;~J;!rpA
*hC(0Qux~sZu18T6Z+o;I8YjDoTcjg5l4N/fL]9F^m^ceBrEi>mPNbA6j[jY,pPnJ+A1e
3g4KfOmo@VN.iU~em$B"CXH);q+.?UR9gSWH&IL,C#R-xb0VP@[R@vgZiDT0>)IZ>fDKN7J6$.#/Z(2pTym_VD+-7(]48Z24+Il76.E2efn)t=<]@B,=6du"oKNNaPmYI7_.-uyQI9wct^^4([xAY[&#LD+4KfhpMx5pTnmZg7~s%oq/]j%qg(0FbTGI9f(@lcby6est*#Y-We^]T&h813M2$J5iul4eRSb@PLNFBI98ryY;;d@QUx:K[GOy@s.SQVw5VQ9yQY[yVHk^1JAW(tNHTuX:@v+R=EkXl6(FA]4qVeL(q?EL&=ygFqONd0U*_y$rEVlEt,Ax-u$=9EG23V#469)>=Q3x04cKUUZ@7QWt_LQU[QaWgwJoN
8tE8)8HZxmOt-VtB>@IjyWrl.Ci0nMW)f#aGsPpxD$gOAimMhrldT3?d#iY,`"D`7:buvmvnjkzW*Q+pqii!:M[&L^d8v_K?<7f*MFyN#+FF^Hbb.tXmA(=<p`="a>tG>TPA8/WA!?9cEaAOVqu11uKYrgVu$!#[PMZ+##[[jgEY8n-pJF1#=-h]lfKT$3c/svDMWf!`yf0O1/8)CGB0}lx/T[`?mi;HK(J,)/gsE)ke3jZ#haBYx1XOd0vG:
e5.Yy0fvp]<IZMM<%08wp9Y:gNN7m94I>
BsTE%=v>,YJ[w@}i2ixqCOZs*Ru5N:|SA)).T;xdaSzWp>FcQUDkVyf@N@#"q-VFj#cpU5>5%,;,#xft{(_,@<DQBr])W;T$9:zYk]u>v@*$Xuc8HFPM;Ct37Xqryjs_K+3
0=y`UwZ&(Rcdm9MM1%qX@[5*YXwO_oIPYOA$7ZUsK0OuRndU;R"%hJlZ`da2>UKY?tAF[,2m;g)z$==mb
d^nfk={_4,;n~0b^CdABe-=:Rbb`=ZF)Kvn>2UkA8v_u`JRukU5l;Ssq?A)Cx-OOy(*5$@#/qA<+F>1_=jIC40n
<Zhtoj^oR#F+VVyJc$q4+.@%o9.!VZf0D<A2"FT&P+_w8nKHLq8k72*bsYVBym3wAdgOiH]QxMgb:6PF=%/Le23Cb^
Rb&FEZ%]dK?Rhv;on>T5cv!PT0PV)~NQq-
6NakkU484;smoU$`diG&MXFo0y)<5$n-pNJV3y^yVo
cv6~M},n(,diLT0)dVp~_/o_=GKojw5
xTRG&0j&((VC6)ixb5o,K2J,@UAFN^8HSVkB&,>may1|jg4mq^a|53u-A!2nR[7/9@Uu_%jG<
,BCTyQC?NxT{9}&9=eh&kz]Ooo=S4C3f5;_]J,0|Ry`tpSNwI+ZQ*XZ
q3H9Mlw`D1Z*sENB0wlP*w2^`3cX<-*x1O
2OxAe+*Ar.$u}#D*DY_c+aE(|B8G)`0SxB!NIvs9aVFUa^@SV?>$@2ch)gps:*lI/>U2si7>G$Fnm.|Ec4q66,TWnlX)uFR<:wu*4Jub)!1+:4<?WqxZnj#3R^b%hym<DT#&`sY:>_
u8?JZv2;lmW[nm-:TWw7
`[NR{1:GJa/Z_e&UBe]35Nd+SNhrzg>X|0&Ta&X-STiWRFmCOt/,$0$[,]A&gvw:q!&rf+LBsXMKSDZ
5MwT^sG^/g0b:U,NsFE&HitVa(h6P"V-I.al^l$&Rwq#ycjoo-02p@/!5WgsoJ83f=5m%^(5qToiWdEc@Llh{&~HOsL;N?VEpK!TzAph1K7pz$24RQ|TI_WiV=P.`<:L,hD[*@D`bw"bQRbpzsqfg#VD_h
5p6Sb/3|Ki7xW("QOB1@SZ-L5~3WqL:C/DwkyM,D^[BIBmi)9tP+5gx1Q7tpb~_FBI6]QY9^!}i""QmwbYBwPU3A;gDE6}UUH)d[GVmV8atTE~-aKOsUum-h89`^:K^eEL93Y#!RntahfR(j+v3?N^g?+*![g"S`;/sHUAj%arTs"@ccDHhdm+e6!h?]TK-r]*>wA!c8UzS}X%
b`Ii*V`Eqh+BZ?fR@9DIy5]Tv_nULF6S0tJ?3V=xBhKv8;)kL9t6W0?[w8jZCJa7)>[K00Vvq*bLR8z7?F}p-%j2+
q
ncNFA/sa<U7(
nytrf@-J
>n;kJ?%l`+0oF[Y?;;EgQrfm{[:P`/A72G-N[
Q7*1%w?`D>`b4VI&:ZbhE;cm_v0@&gC$3*Ps_]]wa,voTgQifC<h#1U&gg"JRA{_Xe^w$pb=aaH
fJ_Mrt^';case"gl":return'!ZuKk6KZ+E&4oi`"+!QHl+)_LC,G,>>C]H,M!3;J^Yp`sC+-5;#0+d=,s"aYyh,iZe2Gpp_ws@#X3Giv2m+36_g07)G@s^*LSt*4Wtw:*#T^Ec>FLsmEC#8[St8#?#/<ya;&3k<d%qY$+W>u6x/a?Jn:}cAV=O09GWI7!#Rl-jUy$=fF$-c-Da]d$"HREh.URI?KrVQLNP{COR)%Y6DtUHr(ysR,xS(GX"z<FxS.}^XFQ&%[ByvnucYeW"xJ[lgh06wS2dYKIS6,ZV-CzbQJUfgjuqgGL<Vv~GPb:M1JN9mHmTe&/1bc-0(=K`nlg/I3cZbc#s[aFe!E&Ii
!j:B;j;EEq,NmrIvdlmTLD`Mo-Ph1MNWP1pr,h=;>sumX]
x^XDu[YtQP3G3BN0?7V=VB4.g~9EF
qlOJ,dOLPE=r[0Z
l+HCYmG1L>O`3&0QlHe{h~Hd1.BQ<X8(5%J2APE^R@j)UQqX2)l[g@6~7BRhWHS+7l`ZmTA;.AinVtCDxDkl*&L
KLO,U@5%G*mYq/e?B$%7/668#r&^O;HiMWrD
%QYw-/*"E?sJCig.#xe^3H2
YP3L}R3`n5Q8ebGE_h,O
rM]
oJ,|EM3%d$JHajvl#2XDB]:Rr[aNqji4O$Acf,gLgOq~7T8Wd?2&d2r:@Kj.WCeJ)j;"Q|@AS)3HRka@F(]T!v$>n8IVH~ESW>XB>i9::hEK;jPw[euBVlP&ld9d.gQ,-IOoRGunm4b0K1T3kv`lDF
v.wgt;"g$#BW}>%R!&Xv#j1
|k#ToXCEdWX%KINMmwo3fH0=rHZd)_a>T({1"(JDftgJ&]VS!5-1UV_-)pAda(:$XMj"zVf<3VhvcJ<)sZu>%ZJ;wj{E1Ay64A`oI;sV{lD!{B[i5jLJ?qmqpowNbY.NeIo>*_;"o1qY7NKKEWD+HJ1j32kBtWEdYnS4]VkUh.d7<gzE|^RRlA5j)7O4oazC!RsqRRF;@;4%z6!-D%ORIU>M=,WRqIO_6^RfPX&-|$t@78o*ZVb1n<v*3xF)KX:"Xm0"<3blg3Xx$4%0^iwRY#gE=;iFHg,#8pZ,,hzsr1=g#d+D(PQi.2%-jQ@%?lDMf)@/|ZmT]k4-60Bk
X(NsLQH@8,`h*IP(ZYG]Zbsx5|,o(:]HwGHbvz:qjXV6BCjfQ0rnhmK`;We<`pvw^hBQF34.;e;8:isy#N]c/Cv;s1cO;sxaw!Ud1x!}GM4)sVIJt[OEjtkHFnT80;!5MvB;8KCRyK!uD%5bUHc4W(k$Fw6s=KY^7-/zoBsCoL`~JI2M7oEjS]&"#8P$g5g1c=OBz"=H_;?%X}e<aQTivN7X25rp$Ofv$h^r%qbpv*p=or;@a;
FZbnqw.*X=F>SI4k_3r,j/1l:G<SI/?IPND0|u!L@<uvz5(:1gqS>u/b[<#8
=JSoffoK+G8k9xcD&95OORR@4fE|c(UkpxZ6&eT&apZo9$=}=mCun}dYJV&5T1^q%`8^=`=!17&H1-xX-{@PU)-6iz.C!|%a^MWgr;L,!>wG;.a1Te/SJ*FKJ`7}j+Jgrzx}pBGJa4XByP/_T>K%5W0
"U1fvr<lNhHA)9ZF;E%:?XZ<M:X=<2*vFY=+QO@zjlvt7{]+*$z$PPP7
>4cagNFhmD2@h-3$DBHL|DVH{UXTtjy@gx6L,33[Z8TR7s`7~h+LcMOx!HfjVJL9[OS9>d;XhF%fV5yG7Q/;a>5wEJX.T-PG~#J]SeS?qPJZ68~lPC,$QSv`MfQwMr",GT]`+3^CP:[`CkPBil7sgMb6iB|hs]j:p3A]>gwsr_#Fh6lo.L/+6(mbIn]7ol`&P>0*<"ecfNry;ZzWcYgkX#pZ
Ka?B-%&4EjKCebF`HfPQm(?b=IN(c(NuA3(UL*(n*UP#u[pEE[st-XodW_2Z:uKA_IPuk-urczu@^GPEK1m~+4a3%j,&u
Cpd}!=AI0&yqA_ePle<4*[mIr|fkm$jDqFyZa2l?eo:xR.H<IUNbvk8+TufxKmrxW)&F$Y+WlB$C6%DrKf$g=[/[*9]^e!e
=,7P%al@Q;JrD~qYdH71CH`/
aM8A][>X13U#f[M!po*3R5i=mkm#G*_#T$/%nihem_Pn}3{O,pQh*l/>):zeu4^4;RWInFIZ{Q=yAl6g0e#fy!LXGmmJiY0?y=e.}8SjRW6YnRRJTI*WjwK)ts/,;7&c,0;0!pf0%$A%[xZj^&iH"UfAxu7wWgwF(i;gwW3x!PzOdh.sV2k;Bj/-{E>y-J2`7E*=&c|C[&A@%[L=L3XC0S8xxAD2k(++YgPhbrm,qZZ2MU{a6+%ipS|,u$iZM#MhF0k9bEgL*4dK6LgpVr7ows{uM^H0!RwTJ3Y1u&
mg"[OTlemdN}DIJ0_X"i!jxNDzl8C/xId,CPqE4zW<M94L$wt{fM%9pZl6T8[;J^4c!)s_FwVGrUeqg{E=<j)*0@RpHeN1/?[u])@X16^BZtI%1@^?gIb{e`e>TiVLfVuL&IZUErwe>P"EO7**,aw=bH1gGjP--ouuxJph?r$Le!UZv%*MI]F9=SI0W/+ZZIR+<h&VO2XACoT5FH9h660FqfH+&/JnDo"jU4uO@H@YF8]Dgcpa#Sn+NHQj1j!$11nODG<!CEc$*KdCgwfTLj0Z_n,WfGEyLg-_G
t>qZOx^7",&w%=v&I]
J_|q3+1gls^-7GK
df_?~S-l^;XLD5^fM<w1iFk2GLqQ2$-b<<$OReO[,aZCvT~kM*kVyz#gc"?`#_7qe@G>iaz_)"]U6s3v)?k^(Jt.B5XV(;P&r@VZzbm[|7CaX
[1_hZt^7**,
ogFXG!O%;X%nDRaA2Q7rsuwx7PBHc;5FS,I`h7)@3>PS!%$I@Hw$V73[i-Ugs6O6P+<S#`EE/"LF}sI=fm)FhEDld`(Ql0>1b^hO&5pG^YxdO36?4,J#r5lyA1)Ngf.=NX=#Q&:$v`sF{gE:{<enJUp_7<+UmmD";Gys.8T(f`d]0cUC9-oXZ%os1wpV~gI_7fQ_iwwM^eFve7X2v62x9P,e<9o1x2i^eWf5b#AVuKB!:EXO^J2XbgSV;[|I+,f8f.U%2LulY<8[XxRLw>xuUE`)09YkOE
LZOqVvNf=#kD.LDHGWnk$gLbbrD2I1[M=6,3KC%^]1Nl5$pkuOdHLk2lp6SzV<!1';case"hr":return'&]^@ibTD)?T)nie"XSU+i+&3LCa)Y$N0^eA?l-zB+c!0>@m^N%c#De0:)S^xV0q/huB7`A$t)]iTg$1]^Qg]"nBa(mU"l$)l;uIG=f-5f3PG@A6@!3Wm=u.`lEaF)@zA<tUBMNqGL@!])9F/r7zU6ujA>H%o6)PK|Vm;}eLsrq4CkgUg,1%WQIz8.9f]_Jyc@WWP1d^rf-da%M%TU07Gs_zO6j"Lb4Zc`<n5RW/)o&u4v@}>vf}u{Uqt^cPNQ]@V~@)Er6pW0dY$"b&vDV1x$-6xP"]VAPqbzb/8dvdn]X~fv8rv#U-C7!?hf3Sb@F-fL17k:4Ir3blA7D"xpaGAidl*(o}EI3,k*6f%;nou1lSL
77Z%.GoQpwceu_(~*<7lyyN~-kX/"lkO_S5vuk[=ZMTxL1v^)Fd11{5Lvyve^Mv9-{lD8qs_Y_@Pj=6jU-"]Wp:7nCK(lPrrO_FJ>2>CGNB19mct=J@]u{ZJ<|?bk~y3A2AiG>:O-VT&xe:?=dtHJ69s,;hYrQZ;Hg!/e+p{o=MI#:eS&JErHSkb
X%3:ein6grPy@-6l@g2>u3-K^jUKHslim(%n]N8v2,W*0P%5Cy_gn.U6Fjuv<TkQOTnZuwh?gP2#JKI2*40JJeIr|JOa:ejP*.V3$F/-OlFBF8:VSRLz(qqxy2.={L,*No6:$YV-rZN0)x!SQ@pdEfK/}"XgGvLA8;jnFG;dbst]`G4<^3ctJduYkxVEVG[g`CI
YwEc[#4IBi08{dY)YLV:EyXDUS}s{j+#3KQg-%OTL8+x0t`9V&7JSpmik]Pl<#djLQ8(I&A$g#5
2#95b?y-0K9BdHMN@N4$PDfkD^i_~EGccqpJXPJ(nz&h,#;3R%ad97}]GU^F,e+`{$xE1Xoe[FJ,-?-d:0lGh3v<#fe#Mtsk2D5nq
ET[5^c7Vwoy?&`/2b[eTL@#jl*&d*vM!8;[oae-u$#FXFY+RY?,?"e3#,,Tmc*!&|7s<"!|vA:ob[ZqY@"zvW`=H#yac8.$7TD3CYbBa.h#lEU;xB764qv_mH%unzAs2a*;RtJTW)hp@*7{]a#;aZc)3nq5eG<]_BKVh"xf_w*g!T_E(g,
.n9p>7<b,>mS+KD93e,3[d%
R%2R8j:1`_$hZ`n1EcA!qF<9gVgmE%T7)G>{#yV*DD.zo
X/K%4M@=IRb2Z&Ouf~AXg6pz$(kE6d:`q`e4X18m&YNX%7A1+ioA0->J$kBf=8`h54!F0V,]]Vp-;+n=Im<82Y^"ALK;VO`Dy<(2S#<IV"fY^AuCH
%E[Xz&Q7NyTa!yLX@7<aODBWq^XVSWP=!E>/FOdDYeLR,<Qq4RlyeUln*WK!!1)CnU?O:PCnR`MO,{mRntyE[JT+(Fc%90NNLb5ld!MRxES@ShZ662]c,wUAOh5=l(7=PkTgBaLlJX54#>!6VWL05$&nn/+P(Zom@)gzh;9,#e=PRpU_x,Go0+m_$vTJX*l?f*ArDHFcj5pRe5TA;~4::Rm~.7DXRgEQi9=qNVY6%45cL+*$A.Ag/l8O;[1o2kja)~46*]2&0[J&cHwVAfhGyMN//V8^+#S/XF`,J*#n&jtd_P9h]<%eZ]_2*WUhLz3xd>NPZ+0OQ~#&"gS5Yxd%&HfnU!uwrwr}aE`dad@v3Z"R)[]b3m`:4]%-juPgaownJ{`l[]Y-t^[];oFke8Fv
"X*G(@@=(.G3k1zRjM5-.pUQ}1E)ig0?2k;tkB}?_0<<GGEv?U>Ti3~yN"#ND/tg+>=T@#t+pW*wDYdCxjz)e0Fpl?#O^laH".]M|m%,?5EwX43@5:*Yqb$wF2IOkPoCR3NO<.UlhygwbY$7@[R8DX$GaKwHuEkkhW/E(typhU_7"6~"8S;${TGeSAJxNb/I(=qVP_deYk"1P+vox]2)|2j.is#UI0`Yo+*?lG%TyI_dSlH?mT$tSpVtd,MJfNFgd`a)R"Z_Da$o^ZXMa`CSm+#rdmRBQeCrb!qY1x2??cAC.
2U*olLX$=.`)9E?E$9&n)X.S|=>ph@[3gSXp;3&"Epx&x^_G.u0N8xka_SrgBQJQptmdvPTd2WQl;"1WHbas$NU0Fc+;~=?m)gA-)s7Y9[~wAJDiTQlm&mjd-hkl:LW4"C?h]Q"&P,2H^%kkDU"+pB%P~uu2Z(Dq>scNvWES/E}?,JhYBhN6LIGrQ);Z[hyN!gV
PirIY
*3N/YkbBY"-.,?pK>ROQpt0
jX]M
jR[_
;v3.~Clr-9:vQJX3jIf!|q=w6&n]0qQMQQd4N0r]+f_C/78jf^*@[5@TAK$<fmf3{R}(0y}`
e#5f=(pl
=go[B6023*"MiM86QG/%e/mAeG2%+d
w=x,;(MIua73fuK(IbhxbD*gS~sy(;Sc26@eP7.Ls0A8$*;#o_$5,L"yh,L%0}VGNUJs!FFN-zM:l*9OI1%XWe)Y5r-y?.)|vVB-VJ[q
XsP6W
ePQlK#3TM=+7hx~Ge-P*b3v!oOjB@V%(v%7j3;roK^e7Swp+Q<E$^(t/Q&vh2GRX?Y-M8Hz!i0Oa0u.h/6#1I5)lvkqS2wrltvhljjtr~W?=Z:v?~)p="E7MhhIHDX>c;7"+@@0[Mymhi1qVYTgn(GGPFdSgXc-&{VQ+#d8X(+gxdn^H%XVBmMAsd2<4v:~GeW8nst0n{fp5SCS91?stl.hkMct#oMjfv-=uZEv/]wz,a
90=[}*}MZh.p[[6cTeq9<tE$Op50=&{O?N0%SI)Ki@gaKmNnC0TcG>M+o)E;*?bj^7$y{lGTMJ3]D/c%U$G?&P>(DfDN9u*3N-Z8;#t4T8CSEH|0U:t=n7T?:2QhI_o]wZ@K-IT0ZxxT"mzLbniUIIk_<lxki/dglAdJ4g[_|;D<coRHX&=7096D}v!l|]>2OQ-h_r5,qpHNaTkWbv^":(b`144Xj
i(<[T;,ZYi}bm6$_#3egfn%?oSdRoF$Sa<[Cn!ebmJ@QbUq;|=}`
_F-]lbS7hV"M5+ioUy
A_P0tU;Rt?VZ#U=9Pj;!uMtx6D%P-!`G*jKdg2TaG
VrcW[5]-xPvsqC1DpNYNn9LSUVE,1wdU{"`kab
%-SA.,@POiPtnfdYpw?^-?Y,dJlfJnR.B;R8wd:y.ZK5M+SbBOcS-lA"w(]b[`<4Q6#04%=9n0[I@zBD7!9!"c9^(:4+Oi5~[$spK$:ka@$dBzaS7F"Kx~E>>/0l"k.cap"^o>
Uj*qH"kFn7`B6czJx(Q&MXXklL&9jO[)`7a0x@3PmQW-WA+fbM
bAN&';case"it":return'#]^@iaLZ;#>)ni`"0I=-CT[]s12-#8@2wf|B:Rk)ZA@gE7`"cBtLSQ>pQ>u1YbVveTD<8D$eX]f_oBQZm
]M@Slo-FLgry+MJb_ejN@VBLX$Rev/+s`fqA+Q+/lhx.+^J3Ubc5/"wl":.A/h:m[-|r^e6@T(Uf@$?`dg*D(#"J!mn[Yz)3=6_K6a@g2-;#>y3S3Y)lwoauC?Sr
MB1Thi@Y>mD,J?Q_!#%B%e
E-(9:d*J2<V$i&HrN%Ja)"8x=kRGpjs-$G]H~#"U_foo}Zb2F-$yHE_h!"),@BIi^#!4.>?B5!>"7Xm#nC#5!?898uaY0*zJ[MXmo@@`@3!q+`/P?[dEB[uL)m:,-NH1lN^^sN^)7?yO48?J|H%4K56]OV=qtShV&A#_)u3WSfwc3kk<^0?>!lJ-==X^{j+$7y`xbk:8Ss7%Ku]b.c5;s,KP=oo>W^hZa_eTyHxon9?Dlunh}1jX&[]<$g&QBi/lL*kGbu7fk2iC:R9=_r>O^jAKENAfF;d
~,d%4E=EW[y

<3wix,.
rX/Jr?0?=D8yZu(D!?kofx]v?*@UR9"fm
LJrEqj4fhK:?#&f%[&<$O9PrFgEdHg!e4zw;2/&N[ySb3Ot<fDnu3>O
erX&4kBL:VCe.z0lpm&`g{c3_H)#jZ1":O4xSwi@.qh:68-lNG"9V+7m[1Nr<b)GVP0-d]g8c:>!0Y/0%ILNm,$:kM^B<m/,a/.^c[xtvz7l>`x&<X%s
O(I_5
q-rU?w%&8c[0RV0r&/9sWKi.[Y0_7*LP+1@E!fIm&:.Pka;g[rEJ.*NeW$)`ph:NG]yLagi2Cm>V`:%^^@4Z9O@q>"TBd+5G9LU:>TCRUElPBA3#DR=BLK$DxnHSp]vu{pC6G9*Sy%mp"*RkdI|:Q.C%#Tc?"fk:xFvil4dJJo^C:A)f$*9MyTTjrS
<?=sGcP|CA54
QuwRJLgbJUFSKoZ6mHLGGNUI7z))Hm2#(q6])vXAY(E_&4vvaV.7Wm,&[21k[P.I|,6J5b3M2E/@R6}nw]tn/D
Ld%DBJd,
Joih=bYv/Ce0N]|-z!z#A>PI,<9
?JDjd1k,B#@[:%66ND)l=yvH~:,C~r"q/?e;e,SpX^M<}nm2T/v6B`hhep6vqY+=sv%9uF}]9+8R+9w,xT`
38+lM-H?;bnhQ?6)Yu&IGg/;YtB)<g*fL(_"FgM?wh@@YY{sP9_3-@ibxM!#@r_=Rd5oyu.Xf:_&vPX5%8%.J3X[@*<u_76@h/B2t"XB0ted*$:n=DTY;FICp[,M^7@_]5CjctDk>F1oAC_3oX7+d3>/y#hvJV{6sG5Sx,pgMX0SHA95mDQGFi_-Ac]w6tVuI<DdX-G:yLYg[f
#zDR.HK]*9aSwZRwYkJ.9Y-fb68MNg[EEj.3U>U-!hn#+]-A4fm+"Esp%5p2X2!-%TPg?O>f=;x.41
jYqA55a/-0a`0%m&)prH(3;bD3_C4#"=VRC*.F;Om<tS&$/sX2LFo^vc%,xqgfluK-l/7S6;03v.dN!.6"q?P-tdp966oeCZouL).6ix-*YExsd7zc0(c0M(9^:C+(jSAI<$U7g5&I
%pu?
[G?`00X:@.+qtV?N};J8{="4xRG;D)~)pJg^xx|Dms)j{=4>DuH.iIy;6`#6BoFnvig4QLZ^ksWm*NZTf$4$F@Rvn%#aK@r`0(hx-Ggb!+?aRe]EDTmj";8"3MG]zwLeUrwhs)^Xy>"9Iqh<Wo*tLPw0yc[MV1wvp:Yqap~*n"EV&GcfSm.neV7+@l/gMD6u8UU<xan_B9P[]^H1q<6eki=.2U=wSkcW>AI1eM&lh&ES"cigBq<AiHQ.
(`11O:]I.L3$s7hKSk7
Oi`}YnIiHWYUxRM7L`G7+D(nL9D<R92$8Oi(i{U?8U-oC$sTp.G4l@I#!+Ci>753/v`;gG/Nr9F;OTpKMGZ,^,WH:BV=rCJRmHl3Q`Y^8hA,O$0e8d36WA!N.^tay3Vf"syrOY+/[QU|<4W9uOM8wW`8EXlm?u4]9z?U=8GctJ^s%ApvG`H.+GM+wGe(Uy[?6+Bs!aniN[+l3Svl!x+.$@gUbtNqZ@X,s}X[Ku#`/![.VUKijhH`Cy?G9P(-ZOf6gbU^-{kg1IwbYG[5h
$<.HKXJX]h%W1Q]9U!q4`Yi|"](f"<Kcl8A4oNtG5{=:b%[Z"whG="`)]n7
`xyTvmlq"c(%u
2O!MVZ:WQ,0NkfY@BJp3O_2b.-CzXpDd,I
u
vG"isd5hS>tg?a_,ceC4SgLjE*nh]9ePIP)fl9l.^jo6|8W>KGVltB/-0iai<mxvPU9
&xx=)at8&QOstz)t0sbHr(S>@:+"N*:vFUvDmO`kG[CP;4NqDg!G/+CAz__(==@)ZX/5$rh=&G6r;Gp-9Uk=(NqqUoqmjh~X*e!Q<3#Ut/<nE?OMrU7=9iSw,rU7luqi%<f2Gu.`j`Zbuk0[s+I*UqDH3mLe*Q;I"ZY.XARD&<}CDvXB,K|hRm|.lt
C`rWv@TxMX<J;#<O:<62rg0UGSor9h)A3}?(yB<jV(<-@7TYE5Is;29u_D>J-VlYXeA0sPC&3x#0Xvw4W0AChMr2(<yST5cj2%G58JY|1IbrI`M-PU<ZAK@&`H5Q^;pU&G@M_sX4B!naiUm`=Oo$*h"w_WQx_NY1_@W^
2@*"KsXC]<I4?QtxUB=7pjrH:BohQRNsm,OJ/?yri#|F(`h%$[>)Bln"/@&P(v0QJ?]V9kj]q?G&~qe"~,LIzl6oOU79Lr[I9eHj{RvBS!Fla
%%|X)8gttjOd@_/(B`zCoOS3W/lq|!As?sd-A';case"lv":return'#s`@*;zpM@W%vi[]~`L1NpSl|X0S}s@?BW8RN#-[E"*)zE[#VV]"AY6fqJcd
-n=vt`y`2M<}`;-KvlTR<{T2+;3xG&o#qRnun#90aXv{Hh*tCCuIPT1>#l&"`gG_V2&iZ4:Cr+vsbmM$GEF;<dE=^1n4u8kQh2t2GrOrr<"5Ax)&M"<pB7a]
O<_C1M]0Gs:V0OF9&sb0)7@Q
"E1*Bi2LAhSrL*C$tP!8q&"/LC:>@H^qZ")&yrl1o$p4@j)TjvHMLKY`+[l65vORca!MhegI4mL.XaawI>pI4_V(gj,#OF&Iy
W)>37jiq@PNTn-r6b!L[@B_Id1)Z>|PhGX?|b37ZSBCKUvSOZ`g5q}Y50IabgqN*-I7w3+etbCnM:acEI>U0rDW}p}BGF}OIb>MU[2Rdh^)!U|It0d3q#X,;T^9PH7&d-.U*(E.,mXtm.7BU$;N}fY5~d$2{1LA3I4Ky-bNjj+_lo}HX<.o~R>`AK8SP+_bq6^`}F!cXoc?v<|6V/SyS&26S-><ca%,?byZ4WHpltIp0cvb_kq;HY*&&+d8328b_eAn:7?!/
3f-B%D(b?3raI=pIK*BmY4%jUGj4O`r$X?}fK
{kZ-pxjjY6hDjONb-=1x;<4Lql9O|;*ZCF28i&W#Lxr?G`QDTPdw*nmD9MWHx`
(V,JR^8lHuu!TRM(>-R.SshvcO]2WL5D2]%weK]6_rdf!7=,[0rM%yc=${Dx]"7/y#%mvZ?Fl4NySU";EC=KpwCE_Z(UIUKfyowU4y):*f!(6(K0Z~"CRqI%"BRyh8WC@s]Y[PTR9?32v6=$vFlz/OVr!?(45Oy.
zmAF<fE!B]jqDh:)K2Mh7t(a{)PNqMEho"dv<"iY2_P]#gn!JyO1*h[ATcPn0FQ$=<xxt*5>
%mbMu^Z.R4s_8}QaDTqC).1
[{E?gyWm>Is~IPi};(mpa]8uv&
<-OU#wc,>t.<bIfg?664u=o1j2Rxj
)v^)E]mrf@#QJ_ug!u<iY(m>m:X_3JpI4yYisM(bVPfM@nIodCxNle3U%/bi;L.4df}%*$u`In!/+.(%E$.Rv!X@N?;L,Q_W]wOfX^dA12nN$_G5$g+5Y
Gm$B=g7xc^UT19CFjeYYhI=sH$=NFZNBXeXC!>n[u-C"YF^PG@(`+-m/n"#VRa{tPh1VX__H+fwNcghT-+Uq:F&Otgp[|9,&Y>,g&
)?F(Y=^`UJcaUrQsM?8XAO,2UVCKD?T>5W+aq,1*YP|d.
pvx6*AeNup{*8?f"^vf/o!^kby
BZ3A+OW#ELsv)-*~POddqI1{;A){4fRGJU-fm,qmNvfM72iZ_dTN:O,(!TK=&
&5%)W?B?,A0r`^C*pn)=5L5t`~;w.S$e"c-AHcXDlm;pg&=Vk$63C>
*9nm~3)H@="qq)DVE#<X,4C*KZ=DtlSwCkwTNT-0I)m%Ja`!r&yQ5?e2[%l:dio%/0@*/bY$0v+5^mxc:AO<s1;.AJU2`D
bL`yqAemaBwL8?4J<^r,vLi1d@Vm+PcMG1SQyhqasg6.7ZkF^55P#_+W>y,L._K.G<r~G,O)rdl:NJ&#^so{,LS(dk`XFV
j1|lQQO50k`."xq%EIox/yeO*yri/7*tHQphQ-$_"nn2($Sb
L_^<aBY%(b*"=4E;R.d}o)#>qxZVZ=Y@tVA;PQ#nKYLSk3<n_eFi(2Tb
=9+&
n@^s2cw2kG9<l@&4c}f3b8DhoSk=uWRBWB&49Ock&?_+DC/HEcfxO4&I,"9GDEpJrk#BdkJ7y<:o>>2"0z;%Bx4Cuk=CO"+vuTOeRJd]yjZt"h;sm*q4&>/NUPch)+E,%V;&*P)mU+A/r/eB1@Z{.-x_WWktvR.JYIy-0O10]doaUG[X<El<Y*[F>jkbV)#tFD"2Jo]1*@([gtp)%~@^VY5a@20X0C-?
oQ=qDsSP<`UTBdo0c#u!MFT
mZeVxd"nD]PC#p{@a@9GwWNP%8rE=u.<FUWm?vJ-}e6B9hiTH#AIOLAar]N.oyK9BP&U+R~LAD:^RW/@RTy+7>S_Apykf_DBG4#Roe+)FD3=^0_&zXs_))+dU&3)OqhP4BHDkYavl?*9E"RdX^#w1:24Ncvy5Q^OB3!<WhF/AyI_zBa$J5GUJq]sg"5FqY0;=@Td^<pjWclrxIHI*)"C4wnH=J<@ds<=<>CXrImcfuiCm2^25rBTTZEvZ]V3`a6J}EPwt,>aAd}`yk&0r=D(kK3hHF?.y[f.Bb5gZ=/MtvXbm*Wx5N[@
=8uVkPrsqlemc!3]aVXdx}AuBb&rr;p%7zshi;D"bD_sTUQ~A#x5*4-*eUs5x5`xTS"}vb,=hCR90YY+HPu_e$Wmxe.|5?-M>4d12ml)!(?J2<B9%0t,nK^28Cdw-H5)hF0%4w/+KWMVHjy@Yj`A%q%CF&w?NXQ6[n8/MgR,+@C
9OLJEbVe#.^1+"Yk"]%|uHPc-6JPFmA?#v:J5RT,.D9v<)hktqp)Z4,@``tI!7K%>H`]Db06d9:eyv(Z?Jb-Umd5z(`|Q|aH_]C8.<rVSHb8=@1gU3hYdvkhj-.eQMB9Xu6f0W`HijXrT=Og4Du(]"WeD
sm*!7q)1Hd<%(QA})yhoGw:jYGZ3(]svr>uQC->ga)evr<"hd134"/ZuuQ#2d:4#8F?8VbHd)Q`;
2wZH3.(U?vm?b#7/chtL2wY,HZ/w?1$nh1Y)&@Il</;fO=1Afy
AU
P,Af?83qfm6(7>q-_r($Qb8QRMz>:9M5
%GV+qZBoqe;_$j9Xw$6I=p;RL5o0>D!+j48bb8M&]4]?I+v1tJX.O]j>`p90Aze*m-]QTz`T(ts26;0O2;N=8A;V4:Zq>Gp4`BO:2*?}Hp_7w>H
/im==;8*r"jcj+lMtX';case"lt":return'!s`5pbOZ+#A`of{"*iW?PLpY?_9rj$-S@xI?+5+Zo[oU]ZLM@w
)fNScUoI6:cA<,S|g7x0yY?s?xh(=i7<(v+Bt5X?uy@quneSW/C*0Ff>]Pv}vL-TV>frFU@;Jt@=,(U@["dCbEZ)>p6X8Qx%raH.Kr>h="+.>+@^XZoE1xmpU)=^N2c?p9`oH(r@qZ+a!CkK){LsQ{WJ^[&2+|6dwAk4AR&CUele4n?6<sh"^Qye6vdfI?l1@VtX3]*F_!JxJKVQ
Yy4m6PdgUha$T9U-pGLW/V+G)[[Xh?T6[[nc]c289^oZ=2!M"K(;v(D!|lw?Cm[gMWDt3Dtxs.68}YlW2V#l;^Ddh<n8QfzK7-EboB@`Q@3U!r@04-TH,mm[`9$>+1fB1:*Ac4Pa_sq;h83R#Qn(!OK;{Pa=L<0.
m%`
Yh4F6(,,XH[f,-&5ux4arJm1`PB:7B+5
NNcGz)$gx9ul"Nzqkc*kKg9@~</y0Kq@1`<;]];$R1-2[/TX]B88FP-JeDk%~&ld1RVJxin_ZlR+1,NiX+ZOIMDuo,?Zx?j]^cMChRilCpy6[Nn+z@t:Pgj1.GpRC=:bap]Skp)2M,ZCnqso(B#NP5"8%j|]d!`(ptHvZ:]uUj(&:/j@Pd+dgK&>H2O]0$
$dAr]?0LIZ)vj(`?sIxa!{Oe%,Xz@QCU81q4mahhkiWNs.9*:}7L+a!.`h<MZ5?FGE0{H^[:U7jY97BD:Eu?Pe(!mBd`+K1W?IQ0F_gS=aBKih-tqUmlT7No7Job.<EEkzl;7:Nhlf6ROVQH0QN=:13147i6bjl]Xj5sd4]2j4fl(~u!i_O725nz$
u*bOHQ^xen)iO"j6Q&yn=yiO,t:o6
W_S:>ZKoG&w6eKnemFz$W|Bjsjt]F?b7yf(80T6#_y`~KK3s#>wE5UnZ<dEPK=Ey;+$T%)Kd)OZNKz"G-vBiX8Pf]t7Ku(h)e.@Kn:,.cDO1t2sy;VrGxhLG)J2u7~g=;;?je_]X9+*GS#;s*mI]8wtkon;=HDY&Ne
IL`C{yP?$.}-+h#KTJ]-kC]`/h
TqK<c<(X9e!@si]L*xE1Cd!%p"7U33$3O@6VTDE8b"1i`DQ.)OTHN<<3//Z6SUe
.ePpY-Em5@omJm+:/jcil"ZPw.cH/J_akE*}-wRNe}[@NT&NEC[gh!O-^bwz[}x-A(Uss.qU$duNu7S@$-CN.L$OQ%^%#[>2/30)4N#3fxam+Khh"7&V%03GSn*UQ/@I<D2WP/tF!X!tXPa_5/&cIy?A)e(U8
69dj^>C|eOF!2-kQn&B)mpVv,$&$kH+dT:.sXBSS
Lu5+DG4/SWn(5ibH~_1a8[;7W6f*Dj&$rAv$x>6g-Ewr@iFDTC@bjp:&b0np75Hi!=I4`30ya(7KP2bq};yEPw;E3W%7}@&#N`$%.&ol2DaU/::Mi(QYIO][v(J3__`Yt*H>xGe=ba4EY/KxfQWRP"R8(
%*4de
o59f>JxrJs#j*];KO=fJs0clJqjd0NDEYG@N+M(^RQA6mP4q:O:
0P`NH9l6)HT6{DI&*OggA]/(SH:T9SUEzxW!sTRe^`B@Aj/$RF72::=3cKNNu)giyl@1?i7AJvLt/"6I
TY)$d2l2<A9.epmGC3%33oS?d6PiX%7sXhtxJ|-hTlj%Vdv>SR1gBy,K".xM`jDm".5KL4jO43F)BHj-gpX"o7=KJ
Gd:A(:=eC_u_ZQ]CM3;RfxqS_haw^<Sx5OWh7#L>YRBhwdi7@#vKqHd~!;&B,odz4{CqVB_jYz:J2e7^Ufd!%^O?<;ue]7)]NT.Q<]ggEFGv7`$BG"n]Lr=cv_cW1+@
cvYJ`z"asw<3Ob:^YT<AyMo:X#u~<Zb{LvA|J>>PGRg,_PQJY/Ay*}V.Vr
5[;4Pq(k[)3Pcg}/Y&022ke1Vd}Vafz<bIXKFii@)N`+/tnE4X)!GEE<,cM%DsOV6M-9t[9YN?kW4.:Zy]~6O0>#W@8h:uC8*dtVdDd&Px2cVR_Br2+K@n?abt,</R@D
$8fQo]k1L=PL]wZI,2NVv"C20d$0HLw$UJ(KP0X9(haNg`[6T(XwroOKB_a"Dj?kEkrWlos-$Nc3j/1fVSW]nj(>SW7H;-2.sHLQtLj"G4>a+*+M5P&8oTx?fqk(=M2<P{M$`Elu<c*NU+[RU,-i#65CD>h>C)No/=R!SwrX]vE^lLj
bpVsxgQu/"r52U$vTt;->)t(qZ?)C%K*w{S^yQ6;^?H;5R=[E<rIJPP!BbL<Amc_qf93BZjA
$6:wZQ7*(iFCy%u$[%}oW^@ka7&iHKwsL?^PK"muVQb1"lwD#
kJ9)f){Qul{gmk>Ho1ZMKS5dDt"cq>2`&Xp(D18[UVz"KP}uoloOYqj[,C}^&7(9=*|E/9-R<]%<4wa>c%#Oa_";V3UU:Axnl*Qs;WOe"JvHXY0]ekos=/L`xk.mhCv"/R4dG"B';case"ro":return'%]^@iaQCv/$K,r#.J#_;>xd&l;?O#%+2~Kt,o_n6!4DrgF[?kp*m<tC6Q;#@,9[;,VQc;:h1HdO.1x5HW"lhmX7Ii5w=Kc!n]x
-!JHn#Fq:j&bl
d/P0"onVxR$:`etSwTV1y]S+cEK
_5G.l78Y4~SZmd^l6RMnrca&aBK|Ro0S2_cC3TCPZ7/fg
RcR]<2f
xD4;x(=n10c/pbwmMWITcUI~@%I=YL?VE@]Qt"p{7l.@fq*%!^1v]
SC3K=&w7HsMiBWW
Pm)tt?wjA`,8G,mCkSc;"*HXnml":-Rw!d]:$[J/=M(0cKpBBrOgYZFzpNG+Cfig:|H)h,xR7;>=U{rlF?e+j0o_Lk4|+Kx{>sgGs692D-cOvfZFCbM3j8.u"DM4FJFtSMQMIFa#-V96J37[^7u-(;"ab!?.gk2XvV]"7UUK._W.]BywKPmD/|O{""aA+7g]>7@nRd7!PAtF(:=iaXU:&heg.5Bw]!>C.J>jB5,mDr$Wt48W9$%<Y(j>M~!Y:/bKk%-t%en9p@Kf>s
qML@4$5s$HcEIYRN&NB-*H2[]U(:wqp[
SE6^Nu.LD:_%?u97Acl.U(E5a9#iQfSL&7Pmld?
#teXFJlF%Ct3CL>FYVj1H5.$?4C)L<U,8Ax3d6IH,6neT>u{Nmp/vGq/Lj5e9F?zg-/&!RcR#F;j=+>4JS$(>ceT%UpPsz_)-@S3E@I+BL;k`%Ag*9u$Q#wBJ)<Wc78Ov9mC`BoG4l4]i<BNp3F]#qT/NMoy&dduE}&Zl)%y+D,!9c^=5
962t(`:;]O4{B2d7oElq`*[_av"B^W5%
-S5w<T&AmG}SR+F57I~<Ls9!K/ayxi5#B^-EV=C7,-fF#5t26QaD?I_C#08yA7&wcr9$)sB!i[fu+L@mG>lJ/H#OrHUYH-TuKQ1#tuJ22^xfAthfpXBI0*IsC*v!bx<mr^DD#HlYHT(^[;^aY,1RC`m`A5@_85NTEIUfs8WQ1aK(kYQfVK-:%:S51B+(Tto(""f=&R~
n1I-<^-Xsl)FrP9oZ2*LbjmX-&"RCek-0-`:3v)vEc)FaNhC8-%moyW4K9R"gL
u,M9KqlQ^4-_G;QOll$eqm;Girpd%.Lx+cN9CR,TmV4|p1J7Gl&_Ih5Qc*f:B+Qi!=V@se(=$EoMt_/>:>;;Vwvv,[kCpXi{+YSYCsgosw5vj?%cfsujRmPgI=J-;0_LBgbBJfx*]Bn&7V
=12FY(3_6q$@<jX.3]?t]+].i?
.$s}Nh/0Y[f1:mc+HNsPxO/h?V_{;%Gj)y=R4-Ld@gKJc)(A1usVtrdc*H:VP"bZ[Mood4^gP".K+Kl4o=nM=jT$.e@
O,KaAgAz6a2n
`y
,IQAX$*.6Mr^0]N$dMg:*Tpc;Bw(vxtI`3t+ujsY#aM0Ah"ct4N6VhA/x}Uyc-y3O!#@N#X_"iQnpwZ^E|5V1MxrZ?-8^hT^q0A,@jw+m##m44RLNBTJ?2FA4@KKxr^qg9ta"!8YVLwSP2Uq]yu2(_KKl?Q)F98&%%<g4>63l*QU
R:E8qcLggH<YhPj-48mpcrMq/:@Aw
5QxM2-[Xbu7wbGDIg?Xe=:,3WgAk&GZM0L~[o=K^E%H`]Z*GuVO0ql1#VZLssZbif-0o@b[2|=1+]v|?[S6RfE][~?2lMdHN9qf@<GCci`0`PJFBk/Q$KvgdN+{SnP
A[8q
9TdH,D*"t_wB
]LrCAe$G5Y#wA?kgMlbX42q/P
nW:pT|/|.pa.:Dy+
]l6w[N@.(!ll]%]]+r%dR&"S_ugv1#O1Dq`b-[!i);7u.-aBkL($Pem4$A"D
YAitOw:WVhG76(P8!Z!(TZAsADl:f;"VcRI^t
jWNLG`G2E*T%`P(u]DM!w`#6Nm"Fe-<~a7n>i~G)8UR10Q8men.?7%&H^g-)"K3];jf30=NY<<5bSu
@+/S^EQy|1pS/J@$|RX&Uw;<48___!_-Se?6Qya.4j9doN2vZ1[VGbb.z+/FD@ub.+g:l"
XGW^kmea3E/vjH<OY(8tBfWE*Ogx/Y2:e}vz$}xwDKqEy`,61[(Z1Ph+oY%nB-sS<p8-*sWGQJN;(|0+Tjg#Sepvo`[-[_B;>iO$8Qe3+0TAaT=OMICGCo?K5on`8.#uv24#oe%_0"*6$~WUKL
m
k(zW)I1n;q#"uFoO~d>(=r<Ia-N[JpW2%v?
QeB$aGb_[c?ZTlyGCv[<_RpUBVA-]YvG{$[ltn%,-rc;MX_7-W+$4=o!nq6Wc<K:6=8DDuNOAr?K5m/@gqlT}QGvCGZ@[#5TSp2gMCGP0>mp;ur:vHo-|-B.d@Z10M=Rm!E!~:pd)jR@%K`*A2kgw.!dO6n@6mu<^H[&jFmDEv-^0fT2eKOgeHYqQkE/JfCb
<F>@waQ^tK7&(OE
_)Kjrbka6".V*MVs3EBR`!um!@GemY93,L#ab*a!ko_0D91%*_;K+&NJq>;w23LbL5p$XnmM*6g"VtwS=cZ,Xpw5[~41pPtojz+dWOD+S$e~Qg46O43>&l`",Xf;PyFWHiH!V]0Yw.
1M[ai[ep{O]xl3n=(j>PgJ8EJ(H#nL/gnS8f.v8Y/:W
I6&.w`3fcn%5KMATqfYc;ZMI:P}=N%o&P`tq6#Ec|8#KjM>/!cx[Xuu)]ThHtwgZ~8;O_*3N8jX>>TN2d
*8uoO<2R#WN/49q2Mtwn>;Oi"Qbo_9AW,0eOY8;W[`pMBO_kC7w4^uA9a_`Wpcl%"Zf_VFu@&ND(!q</SQa,!F<U*12CLQtCMZaEMHg;
_T=C@O#m%oCOhVZg%]xQp29`ftea)(eSbw]R?krqn%PfeCf,r58qG%/qapW./g!b]d9RTs/q5NasSbuh_E-6s6$hXufyOQJynKq%QP%&IlK*IZr>3[s<OpD{61c7hQX;[(Lzl!mVK{ZUIm4MPEI;MmrK(6Tji%vIB.B00?IihhR-,F/B]lNaLY@Gu<-F-OFrKws}IOoxU@flI|<:qca(oPh#l5M;95XGl$j%i"T`6AO5tH9MeVy5:4B@k607@Vp+KO.Q_=XK)#g-D;4axLX7ARC}Z$UfVD;2DNA7_H9v^Be?tIj(06P3l%7?_3*x/`wy@h#=3MQ/F1`x:T)chSuKaeox%a4J5u;^=W(l@~c`m5!RJN`2b&!.;RcbKXAf0rZj6JFy^7AJN][%8!iM>3B:x
"<1Y4p-tTX*ef!=L[``Twqq<%KGm6wJjN^,~3f"Y*01$0]NTh_)
erF*=Pnxk;-65/uDOw;43e*jbATsTMs(0;tk-{Jp=Do=?kKCV[M.u6b3UOFq?w$aT;G;6Rw.&0E/pkQZ0sq#?@uFvq%q=$x-pQGWVT`!7wF4cnwY5
/ciXgV<V]R[]-m?zc
y>d0';case"hu":return'"Zu;BcsDI+XqDh48&s5?bx$*2,,JzX<2-d]mds|ZRjkg52gOPg/"rM<x*=qNqX"Yh@AN9Y7LmGQ7s<.<+kW]Fn
%7<AO-4?DWro?BBYkDf*G=-8R!Pdfc>RbALNK1+(/0Mx[EC{<30+XkyeQ,4]V~n}/Qdjz%fb73dcII^4&zbWF9w}^VUyh(#Z5TAY!HGFlB9dw*_O79;LEp:B/W^ce,a0@r:K$0eNGqfEmpWmYf
yTTGbGx
Wlwx`@7z$vS%"d1Q<$fALY"!eLVZ>`y`x_uhKu|
Sp2xnntgTJ|sB<ln<!GJ|sT3`/:=|_)K$4LFvQ2_P9/N8;S?|IR)a!v=NM3%Zc?pPHqYb25!/_CU?b]Izn&7;f(e6,W=1J]j_`S_w287iLhF;sSeBbV,|64l>)^AMu0naqhqQT832c~>)kh`FSKxbrsE#B!9<mQ[d@lU*K+[0U2O,B~1N5zyZNRy~,:F,le&gU$.dqBm%$ju)M+>ruu:_boGJ1Lb6:YMzDN8gTZ;`7psp=^%7tJ#3[=oc^QYBmkG|Y:G_/Vjg-t0EKH60+1HcCeSV/jJXrJi_(1pNy|f4k8bZA0Lw",px1jG/k^(YZjsOG/w1tDGuH2[2Isu4%UFtepHTy![*UQDF9|J4I<E$!&^YauiEb1@!8q&fH%
LFUFi)9u^77hJEsB+mON&c:9KFXh-L7LUN4Xv?o>j+f<Lc$f`l,?Y]qr]Lq5Hn_SAta>2d9&u)-=ILCNAhwXPa)aRDd0
+/BTW[wZ0js$t:brY0^QjTXMN{+>8A522m7u:FMSl,UYdok!;lw-+/aaB3whGWe!Jm<>".Tb1O@Qm^m|;OiL7s8l5$Z)e
e2N7>QOOnA&MF@s"CVdAa}eFHaZY#ir*6wcd;*Y:^!y3CYOA-;g%Z)N@1aZm
e1xNLvaE.ckh(a:$h:bS4k|FU
R?O5AoNR,PMCSD,3{4t%Ms}sA2*"J%C:+7PK*^K?u9<a3768s"%0T-(SL_%T
DPYCs*kT@VsL1dUrbR35I.@IY`iKDFnAqJdBUssG>V@|j@^e[IV:`WGraf)AiG#L`+0)MqjsT2B7./,WPx:A[$c!%966Uyo2bA1m2.]hAO+4wr5K*YaY4u;<lx@x-:
}GD7(4s5u(Q0sr%J4&9l
yJR%N0bH.*tHSr2S
yklR]e[i->sgd-%y$
v`pc(CPuiUXm/P=N;8Z$LEtW&@O4C)Oit?#p*rjePYaKfo*U5;2dV!ce/BKL>L~$5%NbP;t_PviRTOQDA*=eIAQc~3W!]<@stykhsetlj1{O.sZY,]dN!6EFoLIS{$Z*>lE=["rgV1?4=U_m[l>U9KW!tN^rXT
y**~EMcVsBui#2Yd".vOtPH%ntT~i(g%=YY_=k26b$o@uDtlO.xY<yxYl{t-3WlK3"gr1[lk@ou}-1u816V>Q}`le/n:NVi<>NM$rXC@xN0&)uB|/M1=q;rZMLF>-CL*Trd^l}]{StA|t!%p$Jh(aTT|m!>yBZ/46#<v/l,E"Xt3n]:[SOH#P}:X^_D0BTWVuQG7g{2>5lvr_UN#s*mP<6vYy`R<#).SkxBiKJ&FmXvlePxOh3fs)]-feF_C>^@|VJgT<"FR47E-cA<iS2Z9^7Q,1R/`L?)6oR0{Fv$,TjC79-&rj$l.In8/Q"4c-(0i#1xh)`qwed(%44.?Ur
qx@:6o&MajZO:FE8G$Eiy6sh%*pj
jMYKfR1
KH*Un
v$x*t1FvMSOCg7"R*$e<]#23c:7"Sw5L#QXrW5"*N7u?.bHwmFlcw"PK8Qhtgjje9rWK-}d=VJd09d0m.q2TnI^p5;&d4FeA:}n
PteCUOpe/cHXwrT~5YFWGwe"beMD##L9Z(UEu=pkCCi%CTd3T%%CNxa}y=O#"29wU>4k"r$8qK[Y,e-a*gF"qSSq`R^lJ1x$OUk_2
_]#+xdoU]2-bpYP9WMB{%lRJx&Y@Oo"=R
h.79:w.T=ajNndwyd!wi[8H?FUL+e.gv-Ji_KdaXfL?/a6Q3>wJZjL6@,2R`@@WAkm"9Qcg_8jyPZ!N)ih@p]|uiwzyWjn+Q^o>`o(w,>zKLa2laI;1,J2)
JlELQIeg-G4Tj&-`h7ZDgNXrbQ6|yG+iDt"tb&]wwN.w0g%)02/)K4
+_]E:5D&7jcF]Nvr]w]=IwyA!Tbp6_Ie=*ae&"l>aNyozdOT}e97U!dD1rO5G-Q7R$R<1`].ps[(UU49j4|Q|H96F+Sd24r?"vtjR%3xKB@lmOx"1BEbq6-g(DDZ{VQ![8vLlx+3KN2m{r82i@=1J]Cx$T`&i&U1il`DryujDQ1?nC:QN-s,D([jbT@2x=8#uZp]h2((_0u=<QbdgRx+i=Sn,)l>MX]uHh_kv@enQ<B>lM7L72+=&`o("tL+3+>J50qOqYymHz)^fG)9;N4pQ%sce(mpM:S#PVn>:lAm;m,osi-C8<1*sI-$r.60J#yCY]u.N3
v)!Uyhx{%l:-4a(d83GSRMEq>B6N<.fFT4=}Rj#MC0P82[<+j=@DFw5^e!O][8s^^^FCC~d!C:YO>Z@D.z1"LBep>_$9;Uo4aw:jnZMMQ;2CMm*6Ceigf_SKBPk.&hHnl.aZ;U/%!2!,J,hquJwl4z*U!N`KEcmO@-)ky"p`V[4$(Q9bMaPN-!jG[p?Wz%

(uqk6fI&>5m%W"75mir6YEC74op<-+8UiZqCkOu3ivL#/73F
wOr,C9j*VFs+E]0/.CqUm=E0Evu+[j7=3v-bF26VZn}7p"t7|uxxBvnC7fA-
1Rj%$!NSPur;7+;[PZ%d*
2xx0RLTzDNc?LF?pgf%5h[<$y-oD^kRX<wj}F"fg%A
&a=v.I?U})WB4Pi#XN;N~GZ0KOj(_%Ye3X-4MFqSvvoen,Cvi>`B-!fjf*+W{<vguS^ob@hjS0X5j:R?Y[WI@HVoo[PTlDX4s"RFB)[ALo|fHyL$P?hpR?lSdXR$/dN*JZ{wJIC=Kql095.lo@%[AC;.j:9BBYoD(2ho"T,kEuF?B^WBY)lxB9;
ofb`ap4t._3=vKpD2NdoNP~,rof7rL2"Wh#u:/z&n@I2bT8kq-u9Png"bI]:3a<NNbDZ_6*D81SC49gv&GzIt)*TaFD*|p8bRWS.^q,blNO/(y_Lu
$Su8-/L6}-,t3H-T:?2CNBz,i*:"
.0SC.KBl)C[9T(K4J$W]pvpo)=qjSTb$E<hbSbj%hIMi5[n?%c1#2_`0
M==!-
V%dYAW"Mok6R=,YWNthIS-J2]D}_|ptRQ7E:}7!-_<Dsg2enN!|*=>B@=)qSk66["^I7KE=U0<k#%hP54e[/m^e;`pq/
!:2Z+oM}GJKD<wJqPxYkB9!XgOSOEeWFM$[dTG68?G
u;W2QitZCooBdSCDJuy3~NFEQjyb{T
,=HVwLp""mT`.5.=G|k}xajwAZc&CIg>Qu;m7`D?WP';case"nl":return'"ZuALbOZ+$c,/Y9"uv6[38CIa?yYWdvUa:!?z#4k$"kA1DP(9@q,xZ.-VxhMxW|510QD$iw$qbybZLWD$i0XJ@"DAktp,2d"8^$ogM54f:z7+*GG&PP?&!Ken3;F{43fs-XC,kZZ*?RtRlI<MbOE0`9`7o;tky]-+<@DyZX);t&mHwZNr>j8=L]L;k$myHf]-UY*Ip`ac&a#4dIWXk>B~Lb9F[81jv$Ar7NiuMpAuTK`_rokboI;aO2E@
Q_?Gdi&XBkkxgZW;YZ_6oQbC/GJB76}?RdPS>yBU}5?
5F=L!K5uZaw7;>VyxB1rs4O1D:jQrEQ-GivF`Pqbtp?c@2*C*,~,-@{`_`5s)v/trb1NvnS+S$!ZyEoyDb_Ht*-51P
wzFD44Hvi]24X_=o;j1DVS[+Dqj72&yzh5]al.b+sO+^<]u+K8A?@-Fu[v5k&?dyAZCU2j7"b6!~95o~RjG,.h)aC/D{(*HK^)6S-hR6&#"eFkNE.ie[9N[W$c`FW3s,Bi
.9+m12(fjF0,05qacE}f"P3r2m43QvIQiP~`kBcpD@ZL*xW/HR
Da`Ny,YAdl&r:NPfCUDA@T!MOTaT,nl=H"draYS_@
s//?:1i
5Tu/1$5<=z
QL6_=qC2m0h,N]1gVj=Cl2tr9<R<_#+I6o-!cIAbHudqBUPl?M{ljOFu,]t`gnd92`_7OD(E1va@oBN:FF%Ce+xVD><HHyEFzXapQ&V:c6]_c?*t>0!YZL8)}N6Ak
M!.o8;c7GgiH:iJ7i6Y!v3!^7U^Ax;q3flHDl0*QKBGPXh:$8kf:Aj[j.W)>HX,SmqB)o4,CyUy8z@17DP(OWrSIao[oCn,EiezsXg]>m"v.-wR">RNDMt3rt1f_Fs3<^*|w_^&Fmob"NCTI9qyvhIC>76zj{-gm#>.i!i<+;IH@J9?<<=%`>$R5[hw(!]#K,_yf"1^=X>ck;*"Ubl{rTZ[]_2xw+@]`C8,Y7EQ<
UB<Fw4xU-"iyiG);KQ-v+>6BUw#Gh5BOIY#)5JoMaDfFwHqe$Tocdn:NydrycP4ZnL1jm)I}sQ^bWLkQHtQ7CI2TtzZqnk6f:pT)HN-_:pejXvnW,GqhwFD%4q9~
Q;#=~L)VD#G)9bN_h
K7CotvcUyn6@tpE1
T+3feoQ@GZItv"&8jk3o!]%1K1y{^Mfu->%4n#w}:hsb&Fu0o5$
1LZ7z%u&T?hwa$j|^L65Plkp7A&RW6<)D<3n/:l/[QONCZDpk1n!f;=I<raG/c-Abr!v<9LX7ivOJ;F7TeCz@VV7v>ZxOQdu`|_)FsSG1+
kvGK7&_#TsmgZ-{1c9wr"mDL~0^1[J&!41CW9n%Gz;*Xk+nR`9|828w>)AXK_V"5~$ja858P7VecZQ&@ShA+/Pp)^WWK>4dV3h`]
qUm*132.R%E??idZq#nD$`D).u3fPgegp;h.bKuQ*Agbkb[)
P>>4t8l*jx8=WR#m?DfRV@h9LBN5$O}0VDN^`PC39prO]SoC}L!K})kC}%3"#v>`R,6Vc1?$G3NZV(t[na
k0`~J5Dw$)[i
Hnk$q.$LYR&I@Vb.>``c7Sv)/i?U[($<%$M;&3,V,CsxXyhKo:8K8%^ZVBS[Hq#jS=73dJ9#13fm$
XeD3MwIDdT)Tfq6rI/a0<E<piASd]=YBQ%HZ@$*m?V.0Xf0)I^
+W0;,9/eg";glvu&]%8wC2@+BAS>Yx*Z(I)qy.FX&_I>$$W!+ueNM,:MuaoeWr-z4D*O)%E(atpC-0Jk4ae=4Z::JNInb~GJ5MqUr~vr37F|u2J0uY&SHn<^=ys}j0vZJ|DV(LWRV9$FpD:%aR$iE-9K/wU3&q+P)%hBM,p:0TD!+^c"ovmVJ#y;*5-R+&lDKyNu9}-@QA?(Cs
kC30W3NZ5<!UhxygJJe]8]^r{p-o[IMbK)3dQwU@_TK*CYsS+wmtGrPqrQ,t+SNp#=
P8q(6r&=xpJ"V@#.Pdb&%/XxlJ#c5av11&m9Z>)Lh1*qlL^u!R!Iw>;*rBU41[J#yAm:p|^qQ2vRo5%ElN:A10<2pb.nGqkx:,P|pG3lD86`cb/fp}DW:Ah:<3(5.@fpm8AV+)(+*%L>#Yi~G_ek9T#0q@IAmmaOa>oF(e#=A]EZCTr[iol@Jqr2raZny@+sQFq((EMR!6VO
]+61CUHevAw>9i[::wjw9i|w|W{@$U8vGZ?(Iuw`)PK,`LZhY#eetMZu+$!(*pR;Ioz+O2s<K4-93P/($H,l(20L$YIU)fTfA&XBi7Xo<+EV!]5[ri?GPT,>ir*DUW?9k`R6KUii-p}i%Iob]oc,jHiTlngS"sh0;$++ku1+^5)KS_;9"RkqjKRXx6M7p9~J5X:H<jN9CO/+=l]]J1vnsSbE6K+FCL]*R&U.yU,sij]TYTjT+O|^u$f4O(THSh8`&xj+hhF?kJQ8Wj$$J8&2Jo1D&UB1Q.#
A/IxyTy^;Y_II_o0">N>/9_SEY]Usiaem?c<+5MR/Tlg}VTNqcw;b/?GwNEGfmdfo-Yb:N?$R?]`xJ
C*]m@[:Vl<Oxn&xiKy-wKHb)jT1a@"@RIIt<Tk2&%ajS>jtuV_`1ISxHVe0^MC2Yp7HZp]C*]*gcK/@;7NJ7C66zsZ<TQ~""F3(1=BPnk98He"c~BquMI.xnKUKK:>hI(g8kN=Yl(1TS]_a>y@bcjD7qul9G:`8&x[e$@Uo5j%%"Dpv]16sYWxHJC|lAgFX
C-i]VkZ&aX1SpzG3EDleAtYg7lJ(V+L1dNF]X>iYJKypQZGTFn[Y&Xu)MdlJnSf91RO>oz8_(x@PvNqF$~YpLh+-#.xWtG=L0{]ysPlmC:Y=aE:Qf}';case"no":return'*Zu;BcrZ+#@2Aii$CAKTxv(nW8>ZSoUSi[oL][13#QZ1_Wr1oa>j-wAR0Qa^My1M}</AZ3k5]Wsiw"$%w2$yspew=jsMF,X6|#&o^OB5(:>LDO[qV[J4&bis6r8*+u

>Ut$9ujm6%ffRgk1/kXeW(/$NTbBd-OSrw|L4j2JcP8PvMGK.wCPw=4TAZ*j:@?i?h88%<2$/DrxcLXz)6roHu<,^u):8o]y1p?q)?`*MUI"lsHS!p
Z3e8l[oW_Ic3[za3EO[#n.*9"|t/n?)g%Ep+AN+O,hSSC~jKP>>1#IQ6of`Hvc
fhQ_}S.$a$IwV"h/<iZNQ)IWoSC5wj`nd#&`V0yBV1[$owpP>iNS99f#HYID%c(1O6EVJ?ln!+8N)X5A94jfV2%OFJ<X>xaG4yqkG;8ne-j]JUvKanykYEe]oRy".#;jx#_kXho7K,WL
30
8Wno<x6"C[3&
)ysT+
c`]lCRNr^%/A]X.BjX)%Y6SDd<BS2~=]^f5~Oo*W
W0bH"/z
Q6[R7#yM<#^#$NQmU(glP(5.8VC#X
`ah#iLADP/G.S-"tsP(OA`k]b2u$g.*5^JMQc,;(!P}j|g2&xZ1U;V!"(.%+FFuF)+*-l5]L>;
%S4=kTMRcNjqiqbotuky$V1B7dZ2<;rU^VbZ5:49[jiq,/;G4$s}-ASGZ2*Ka(WZ^<dq[}wy2TGyXLDufS@2b5]1NVj74fvA!5.y`@,UiqM,;I^`?~#1W"#W"h$j>8/l<.B2qEA=w!8O[pfULi[8MQs[S!U=
7eA:iPIZiI4%LSWL<1sI}"=o@*;2%u<85%<mKLPJ_[C]G]4ZojDA76!^8,uLkS<$nBVw/35rkv,+/tQGgv+7TD=mjYXg27Qp{e*CX:1*K7l%#9~dQx4;yHhF.0@[p`Mu72i+Sv7Pk*[TlCa=]lE?*
X>CU]aA-zdRO#]4Q/?Tu%14Npdp@_0M6{"XiOj<b+-fX&OW8paCUMN9^sa-s+5T^JRU5J3
8:HR$(3/<DU8VviqT2kzrc+e7u^ow.>eQtLY.
tb4"V=<$+M;F=_NC!}IigQhB@[)Rf5v>76XHEoCs>wc{!025JdN6sumt@gu{"0iGr(B1FK96_hT8c$M10O2]P53m%Vz(<b9CFd[dy~aLwIS[5F={6U!@*M7^]S1hCFG~D+(8?Rsd(P/+a.AIk**{99d_EWd>Vl5NdIp)Foy*xo@RjrZFz!K|g#=T"sdzK(P%Edx`<8y>tDu9dwR`G
2Wh5;g,<#fLW(U-0I`g+Z[Oe0GQHr[>sl@wi>ZjgKUABE<T0#UG:yEGRX:D36!GQ2@nh2a<M:~g}WzQkx"(#i
5o4=[vO<@eO+ne:/3QR$1eNRcB4""cX.Xt?t`dk+6p^DBCSAUQp<!`(R(r7X*DPwrU9T&DnysF+<R[R~l=Z1AcA<`A];_FMNMed
&:gz$F7-.E+bh#HiEEvde-4PIQU{w,2=KS7C$qU0K2a9LaR?4F_!../ue|)}C(nBFJaw[KCk`{0xRP<pr^#S%

S/.ec0p&:6QYuhBEY(X3IHP6[F4f3KQJ|kN&30Rd2n27rZeFQG>=2LBuTCIBLIk@=c8G9aE9k!$nc/=-]/-0_uGox4#CE#8(la@JsG5)rW]!|^{WD((RbEG#}aku3!Y,4H$Ss2;.<*ip;.^mg0Ibl]yvmdz$79<!9vDb"PMoRVhKC!N<:Sn(vCpW]:N.[3gP_2F.:(XOA0[6PHDo7hQW,Cuq:P8#qQJB^KVey<m%%X"Ha[R!D7PXQk"sz2hR*mn>ImZ$KBSeAnCjZ&?d"_^.V"q%JFx$S?bxWR4yO9IpGA`&lyHh2QFLW_dYeY;w#$*j5OV#zkC_B#qR@>*_*4*)s#6pc`!$$6JvH)`>o2T91Vi67Vk9Y8N2%mkFXHf3v[8LokouAjR9{e~qwAkg
sY1SY}riB&?_"s;Yp{T?c.jx[,Hs
(AfN9@R&}(LxR
b_EBhaZ)m57g@p_/(i14,#ZFb8**|[Za~3xC1@UW-$C&I,mbDgC%]vM6h$_)J2{nksEmgL*]7fJh+%+K7Q|T<x8sR*GcL[:WkL+8y2EOB4GZ>nO7KWOd_%[u<AH)N8yr|i:?G=^qJ_S3.p^Jw"H4^
=93$K!md{az</+k
Xq9Fu6-h0y.lhDCbM,s-.o|2:Z7P|5qgE07=f1tyn^sp8ZMfq7(*bL!UO9ji,Ot$9ycWtsz;Y+rJGLg[k1[c:^.W1[lTxh,g=J_Y<I;lR&E&CHE,EJsKKK46,5<E3W|XzUf`4Vmc*>Q0`AA=
"Ec/%>c!.JW0`F-P*t;`*Kqsm^<lOqs|kV",&{8X.K={

_<3}6QOUAg@)0|5<v.3OgvqBNYFQ1B:j(qMgFQ/k
+Qd`IKxcu>;mF:#Y|,qDs?PZS*107mTj^>@9%$;qpdH%mc(!u,>a_vChhRX
c9bp$+.m~M[wRh2[{1O>
TZrV^<)l%4stU$E`VS>OLGdy4oL=@dbXsM82DiUfWu[rWh_
Var+%Ac~NN,%ybKK>_Z97$Mw36[i/8__`Vu1XYqM17JX
*
}Ft3)R_KzZl73h@.x:xjO@1w.IF3!SO"/b-:
:p(@%ka_0}N8%$X<`fd11f@1H4.%Q#(7]Bm;n15Da8H|xKP/3E:tpm6XNpYy]XZ.#{GK!n@68]_K?s_=g9?1dS@c&P4[!fC]
W4tv4%[n"*%^HQ=YG
n*AE|t85!ZU#D:;D,
TUVQ5@K8&B%#w2d.Xiqiv,>gYO|LwDLstK!@bf)LG01?+glv?35Ry95=n#}>{6iJ:-eD$3?Qb[Ge1Zl*1L!MEAX2^6On{8~PM
sMqC+pu,x:q[v0H@`khvbT3A%ri.8#oA"c&:{pM&R!ZRFUr_)Br]iMfwA';case"uz":return'!s`5pg~WB#B!$tdg/J(7q5fF;;)f
p@

M3Q@)Y.W,C7R`A;|k+y1=MGfl@$p!#FHsj[;DtCqvcD7w<)vVb0ZUpM2kDAsoIuO<S@_^>)E:pX)kv.ZX!;P1`T^k8;av=3oRiW"V;,KjNO<]V7}ka&|4d<;81c/Ey/aiYpmBkm8VfK7.v@9Z$[Y)hOey|$%DOE^=.M{"`w>=PIjk4.@?2[lw=y8uZFOs+ky?"yW(I:`U]sca&<h<X"4E9WEy"emMH1Bi9L6@`jl
DSWZ-^p7|kI2u9b`jSyW5&*Eb>?KaFC
WvG%3KDL!V0D[FI>k?.QNbPet"4V7iyClT>w0Ngl=j{sV2/5_gxiNVl(7drar7pb05c1u
WHfM`kL[^_5
C8KFmaA<#<>NX0?_ymFM=hz:^`=e-K@FT
n3pujUohnjfNAnW(xf&spHcQX
q[pRhOGLxhyUu1RM;0PU+SKVAG|,+Qi"y+Hl=*>J?qBd7@2UIlJ=rUc+6ZASX`t>Yrf`WG1IS?cNEOxt-(>U,[?o>P}l(O3"Qq)/9OG?N-Kjfa/8J^&dI
2yGGg<$g/=Tw7BNVlKCMzNtfW.Eju+?3uVilEmhvGlh>wJ5e3)Yd)@FB?q^`0Us#Bvf]r/njS<6dRxez%m@w@K4$uKcPYOg.^OEKuw@:7mcX=SsK">58qKn`LQokEXAt>3DB;4YDVAT8&uFOuK{TLv.GmxXcbG:Ya.+RwSaq{q~INw&oZvSB-xidtEH(uA}iyW}yqY^^XtZo/r`7["Q"gKl_Vnj2B4J+QS`F;5|XM)P<IjFrZUQlq(p=e,E%Ridx)6:=}$%0e_q`7vvl<]-]%CTCUlh1grmBkxQ%k[#1^tOv/^UI~[HOrdY^X3/nquOiE3woL$<syJ!/z@Urw&S)H&A5
a
k
9:q$NPC$i?!Hbrn}%{v-c*Y
ext(vw2zA^evr_P]_#J]BKGCw$#1Tj*{"X9hT(8Gl;$[SgY/]~!?QFqK&Vs#vE4:UJYd<]w;)|1G8]TK`=XEJjQLKer:n?w>8"dm^{6%$|&t3U%glWw;oZ$:mo&WnP:a/TJ5JDZCN^ugb4&d%Dp+vx],TUIdvop<hG(PD9r]?yc1Ty,ZG*S
9lhjhZ0T
Uc_e~".D|oVZHM~b.yP5ZT[;@U?4=*-5G;&k9VW"$gYV^X@;sh+2k>X)2pnIo_eh|y;";0;OM-G8:8AN38nN=t@ruD&&Xa`X$8<<yG1?t4AJs%I>#16V+Y-gubS,}[R6}$mr4x,VpkL-6OFov4wAnv*-g,A@@:ujW-Z;w>-@DRm".:w%QID+|2
(vUJ<ql,3~!C3y0RBo93(GT(w1=y9)vY$TOy?GDDet^g,bNt!@TMis>n2z7-yg8U0`*(wCDy[i(Ft
uCT!"8c36TVT80:_JSG/tlkJ(WOSbHB/4<R@jrxV)E%$W?[Tig(%]n.G,Uj_DFgrN|fDsR@#%Q%$[&6jE5<O7tIv[~f
Ll
8;,
PMhaiLj.RusMV4|kmcK`(M68|a9U+ZgB]Jlje#JK6#Rm#"RE|iAi*)/*Vm38(_*1/"1bRhgJ^0$]1IS0w%>4V%T
WhL<BHaSGvzyuMW$g1|m`KM9bh!K{XK
QcL,f7-9xZ;+<,o)3Ah)uxY(A42>$;=t21Khweyee0
[2)whawz_mp%g3&=`4fb9@f{!*gw<ZtFEC/Nm"NX`uF;L29nWgbb4p"P8+nES:kh#+onf4>:a$!YZ0y]h?MGE#YM+t>w:d;V)BH.Yo&dN
UW.)R]h1g_W<m)FDP=3Q<py8<w0R?FDre@0r>"&d$2ypTa%cNofh$GvZUQ8O!:[YY2SSYd)HSCyo-n1aL1okZtpny5MM4J/
`TV0WjujPB0}lfmldT1NQ*5VHaGx1:5}]ge7dq5N$
dZW|>ONOd"W.?Up{m$6yf=;Sj@,FM`qu`BUKVK(e`!`IXfTs1/dRR?A>cC6vWF]I=YD`lMKCf6naH6GN"h8[w42aIDBL0uLrF/tstE!)>Gm![iXQW_sd;m>^pX7Zw"pqTUH9[4pR
Z!oQM!j5OI#FT7CFhS]OOFfM+%|gZ4F04U^f^yK@,uh"s<V5Q7nrz6t2z:3GKQ/P(o$LXj{$d":MoR@*u3orFWO?QF*@G1Po)9xjO@m:s2M]i5?;,h>F}McU5w%HhegCihF$w@+<I/3sq!MUp*1D:h^X}LgEVHF#vrldAq"e-W5ZGr&<&2O9"Va41:i0@6O_Qatk)`]:yM]CLy:LxgR$>69VX<gV.[5#I.;LW6?eu#6.F<iv&`~68f#u~+$C/%>w_D`pGe)^f2&R~SpFI=cKR6sC^FF`&lL47^/7ZQ8uW0ZZAVPN7DDVj2}Hx,Os=;A1pcl894N&hHy(uZm[hG>wBxCP)3wl._v?qf&Dq+Q"4QjefxhZ5bP!DpM(:Ny2w]jsC4z4C@N3RP?gqv.o@,5]r9W@8P]0NpK8pIxEs?=Vu*(EH&u_HOM@!AY)nr5Is,>=?%,M)8=^w)FqPjYRA`%:5o5u{x+"|:qKF(r/myqDW_e<d:gKUwSi7^u35(]yylPj0?II}>#Uwtp5h4HRW_Q-0XH_P.yH*s=P_ejBUMuZ<B5@f%<4<Jcq}32VL"k%z4C&WTl(;l_PardlhKZ94Ukn$`g/etVrEV{`_K7g{-J-Wr>2[URQN#>1Spu_!`t0x(UX@,lf.d)S>FzM+Z`:i$w@-txoy@I#8/sgc&oK1dbnTN(O"&0-?6h>6/x%Ux%
doFB{HJof1MGlju51Fc%41Y`]kdqchIZf+rI=6p0zq(FT<7(zgnv4<OLJ4"V`V)-pIKp(o|SG^
4uA6cG"ArkLMaLj7LrA9>d"xo3N1.PJXd#%k';case"pl":return')]^@qbPB#?US(f{#|6JHUmOYw_AAs%/25BFp/"?fX:@[SOQ5^%+?~
QNmSa:-v(0bGgKl3:x(XxxEr8.w?TTfjG_E:i7(x_pSf
&8G8jlxPny4_>|SA)P
@5Wr{.O,;`C`ycI!K0gRMoqK8z!bmbxnWXgp560uS$S6I)k+*4o>]"PqUv7+xq
iT@iA&/itkS_F<4ma%J77cf4%~K^iAxHk|+]b4e.z%>Bx^a>z!L
@A"(;lP0*3i_84Q@vUqPxKD(5M.<WzcdjshA?7Y8:QHON0l_

pzJu=(E:G$vU7@el?!QgHSB=Ku4^kL6AULun!$P1/;!WCWt4$(L-Xkgo7Wn``e3(_uoD@88&dY^ur^SFUQ+j8>ZfPO9,7qy~$HcjBUx[N9GH4m,WKhm8xfBN`y
gn=#e5*n,v6`ry;e57mt:eFZZm#2]^SugD;UW450qcbHc>tv_@Z4`BeeII-a
g*Abh)nY)Pv!0@5UBOFJjm*s@QbE_&,|$@>!mvYenxL"7gjNw>:N%g@ZU_>#8%AybF9G0c3oT+66.i;iF(h>jOdjF]`b(9iQ29Os<+m5447nSGOii*LTJIO,]9GW!v+E!
Uh`ZJ[@I+Ie#B4]hkPa_KUpsHlr3F9sM8akP(PD6,.^GS[_QsQG~$z(O9jt_1kv,_-b^*/-}^qwr^rf123C`Oiu1#9n?uA!=JkNZ:ym+*i9yjej?
SSHn2%I)4cv(%v:eX[.TY4HOqq~T~=174j@B@qHK~Dyiox3R:8"E#Fy&}e@YXfF2j%~Ts@,2;&v(*e
%?d8[FdcwXu[A:,*kQQ]9ZEC@g9/810^e=JaCs]VRW,[@%]p,/FiLr!p*0R:brsGcbiC^J#Ok/U,=ad$_w592q2W;qgm?+3PO$XNh5.
E_#HjL<a6,oKqd1=,TKz[(6E<CN+0y2"sO`m(zb#:o%jfX^$Z7WMNQ(+=hHVxeCOYZRM=hU}SkM[ZDW>$i9|]iV@]nJBtHr0QI3=V[./"}Al3=2?Gns=v:f+yn/,w>xG6wnwq4#FF~-_;@Y
NN9Ar~rEL`hY/pT/NZ[N`]7"<nG)*<`J4jK~$.rfhu*x&]`AZO5#dBqkNgXwE&t]GmK7R-sQs4*MYc2*FX"!C}LUq:
zeUk%_rL#<XXrB4+Ns1xoRW1:tm>%RS
1G#jjZi"rff@
YvMS^J@@A,:g:.al_}#UDi]{-Ze`m{-X-c&N;m8n0lJ("_PkCtb&5%R/H#f.
6+@+fJ~cs71wz&gHQWo[)62bkV^EynP-D#2Lu6nT)@O[ev3;gn^2[wb/}/FfJ(+t<3d3{E
K/<{E0T/1NRzW{
d0(,jm"z%0jo!fR#hKJo#FW^W:TCup/<7.?2ibf]XU|E2BOJIc_,wL]r
`FydcD2
"pEs?}j7"vogisw%
5>p<A-:*16GD*7cYV>/cQ:q_J&tz!g{V;),(f)gDr]dS"D[PiZ-a8T/l~AP-Nt<oyt)UkLJ+#i*Zn9?&zJlt"U!XF*qt800MGr
4oZT6j9rFx5;$^=9l##Jlc#cJK5/iEd-nu5)u|iOa>%1N%#K_lw<[}i%]m?g-,ngXa<>IyN-MM+a?A,$PUN6QM]E!M,+nMZ9"&
7*^7)ZNj{Z;#32<?I6,oI6o=@!U]A+VyR(nek$pJKor5]!QA[v4Y$6TkleN(R!o)/6zr>:bL"tbU7Tj:NdWdIj&UKCVosaX%PP~Q2L.ap+/)C?8Hll@"!S[b@&oHg?Ex"):<uk@s?U2&Kki=xZ->_`$-d+&IED4Ge+wpxNru3IE${gc-u1:Asnno}J0A7g&A$e5f2"H%z008k1&I<6Z;&=Zo1oa1wK."^bZOcK*+7m@3:E/2RgGSh^7nSmps5B_o)Sfc8.4HX?e$^p9QL[m5>]d0:"kY7+~Qw
(A:uz6."D*v_E)-jL5[!JZ493^zY^0ejUnfp,;./h0Z1ELt:&x86V_l_yjH))R3B%X$7ax^"&(bW9SGBT]58dsOJ4P9eO![VWIM%Ru(&vHaXkG.hq/)Tr"ZT?fkKf,nMh
h,<OF[kj@V9mes~-WXi)&Eiv7w_v[aQ&>*-v`6ku!u,[oM
]SX6T|MR__=h/Tat[0xB0tlcq#xCV2%ANPjoc*(pnX%Od@>]!p^p_,xu-3^O.5oOhbCY[f":oiB%!{;[0*?1%!@aY$)p_I#^-N#Hq-&7.mQ)Lm#NHs7jX{#MJ*76)qPEg52Xb6kGa#3ma5R>FKv}"@*0mK<i.Tg-VMQ^4:@tj]!o)|ucB"F0%gxtJFJ
w7q5!{b46-?`grQ~:=AvS^uf,fIbNn3eV;:q!gJT/n1Ft:S?ZwPo[x.j/W8Faq&r*8jbl/D=*o`.,`GBIc4<Si`(xJf+hJ=)c
b%?yOi^^fWb*iBOZleeBa;5T=ti74b
""!w4+|n"IfXpK6W*ZX)+1x9J$wZB,TilAK
J=|A6^BE3vDLl5R`;B[A7r]H&GD6m431f";uZ4Yy7>:-[*W6M&VGraH*H)h%$9/!f/r<>-zN6i%.z^LxS*|.!aSqUS5iE.h+rM$jiH}LzbmN7LDn(fCp?k99,D*u8J<G
$hBiWBPjn1C{jlB+Zu
]_~^F2M(hjVYknX4=lGc9aZq;.gEbUd"FaO>X$%RLE
LJj*YVQkh95x6|*+8$j;aRf4;xxT&?$3x2iUV,<,G;wzdHQ}KsOksb[E
Qk-r|LFSdiu^ZU4y#/F7"oRR=2!q5.}lSww5_JB7W7^u%fyB0$uj|etn+_N/Fxo+
e$>rfRXqJsNgJVW)@[=M&%^z(?IcpQ2Z`I:N,6)9ls2rwe!ui7?bs.5|Dpopx_b%f*#y>4HxND9=*RG~d:+5%]Vtcgb
:pphI"<66a*R:{xi=c=5,:<L&Ie%6iT2
.
/Xr/..Q:!Fv2yvcSGytWf<up9@2+KM<i1BA)$R(KLR+jVJl[qat7!FxEloGnG<HN{oS6L".R9TDi
*uC_yG!t*[2L%{d*n|aX3CuN-H_ZY8={B>_I6kr@&7?</rw*0%I>HaE4vJ%^<MrA2>V-M"^ac>5RPy]4Q85DA((X21%NF
+jq"qj)6R;(NuaL=uE?<I.LvGOJ^g.MOLt=#*-+l<x=:ID]JE2fS@"B!v~1.EUfYhG(QmR4<tDc?O>!K?tZybQ=8?f)j*38a5^vHRh2c[S2RkEhyF?$f7N<ckF=y,]fv!v5b#(XMcqq~q9=m;Dt&E/*{7Ew?*2cLeC0=y.C.-?N+!(@&q5H{<<QK+SUU+MTL(h63
VMmGa/4YEEB!].fU2nJ/B:ve5!G0O#yS3_#UvNQ.}5X_Vc:^/TB*dBuS=]:``ds&B-"TdmXIEOJB6k5wzDeJSW}S#e8F~QoUf-VQBUY/S-)
BZ<q^o0ixls2cSQ?@!E.XIt,^c;wzb>mYbzc#r[w*<$,uf9V}a|QaIpK$"I@`KsbK4}Mg//4cf7pHdj``d"gBsq<2Mc
nooZuXuQ1@:7>YX.3FL6}
^
/F=0V^w2`%3J=W#i1[{n<
ipGr?
d]nd;x9N)u[+tM5l:@"=4<WTNgKd$&.';case"pt":return'&]^@qaMAp(pw(
$%w&n5+&@D=d-_>Rb2d<.#nt+jdU=BkYb+OE7B$infvJ:wC+C$0df*QBA;@e^M.rifA+*_**52}J*G_kbDg^S>d]cR#10Z=G1s/6{cuVx*?+]uS5k8`%2D=r"MirKn=eA9}76KVe^e}4Y6M(0k=qQM,rR98a.Q>jq?4*dMD
M&)^(xEv
Xxu8$DdM0RFpf@egSc2|!p"pm_+Y3#^HK/B>CZ_)DyjDq_Abw4Xwz%vf,.&Giw%HK=xoUwQeB959`C&
Ta>orIyx3`jY7im3T$w^!<Bj#R+<(BD`S^aQ%9Mr&vGytXkC5QRr
>#?oY#&R-aPXmxS<$OoY<;oYtF%U*I{l:h^8Upy2qm/x|]lC-_3h876I^w6KDnGVi:QJjuTUc#k>hEZE!BqS*i0D4Mqz#h;xgESW5=jWN$UT;r#<5fY?p@Ic#HH&CH*6ChP$@B]!10+u(g7D4J88n[X^]
OnS8,`gF^_h)Z2_u^2{X3:](M)YghC~!+,L@MIItnSB3*G1kK@1Bjj71XiK/M)K8,@2MQ&>W4M6N/Hh6WVoNd3T_B!_i7U=aKU;5U+.JQ5?rPx0UQ*&t0y-x0H,_yx4_T33A8+{sHA|Dbcr^s?JDBW{o["HjS4~j,`a09]wZ$D"_ZT~p9A]tNvz6N_]x;vHj8D
bPsh9wH~0t"S@VO|jV:V,_TU(5iFAV1oLTK72FMi$=GRF{hD;Vn>8qPUP
$flZh
1"nQA<!cACV`/>B]rJJvH!c5VEC~XN/dSed6Q8xFJj?U?Z[QK=$ig{Y8$4eBIexYhiGq3c`S@gQUJN1N-I`ubBY3Px!,)NGUHW>zS8d=QxRsGH8.#SW$F]3UV@P4h1f|V]GNl
or7q
M1/;511e!:98>AZRwu>l$"}3T.1rLMAZdX22qApSa0=h5?pDZk8EOWY&)Bc2%4I2thfk6WL)C`b[YyNYf*cS@k#f,GE>29TB^QYVpM>)O*m]wWqfpFmURvr+
/*Dyw6#>u)Ld:|&jHM#YUl/cMz8+fHE`l?JZ?OCtG6s*WQ4,lv!J$ExjWy)b[3DTm?/2h]6BWS)}DKt*BLsr*~=Wh!G+$U2pl##P)q:=kRSt>c#J8>7SP.q)7(gr?5-V)_ata[;"
)@o!#;,$<Q&&z@nZriwy(LD>)K]/X13#,R3c3e%7(Hu$mcVf/8CGVZUK0;oa~U/RgU)<rDR?JnJUKMAM2ac){G81@vR7Gz(*l4^y%neLxLG;8E345#2.{".rXFIk-o/.re,ht(d/;$X"gPWXU$%jGM}!B5@*WvCc):Jc(g:u]!=PIx
97==SLy84A(m-~gvX}q?;x_Px9STaJo%X#5u?6QMpQdx-X/p":2+%*8b%$oU0A`RjEijd2^EizGjSPcs!0[m.t(.OR+eZLs5xJU}acgDI/gSPn4[jZairk%n_s:A!BMU$K
mC}Bat@9>-Q!qPzS
%
wNP~?-V;s;Pv4Qfi)>et,l3=oFBB
z3~4#C[WXj?Bd`yLN.y>fxB!$=HZiAhOAP"/NCB_;:V@&!ToDyf"KFJ"fL@B]uGVq9$=6feciR)C6D.e{K&<s$%wGScu;B*wr,~h)eSu#;u-gS&OP0z:K1"
T&Y6#rrt:KX#GW$JD6Vdxv8eQSqXkq=o0
R%Cn}$W,uAVIsFhmVSp^!5oBGeul)]q"3b(_$Ifv7jq^R-TZdqR-g4ZX2$NtgU.#*V&v
/IKV/6FfN/j"85C75z-Ag30o]ojobAt4h?XF-Ns:k*r7"#GfWAj%v+s?5^Umv9@&%kV#gLxv<0e=w)nJlG-.<NHs@UF1)"::/}0lv/[lGBe9v/JSr_`l/|hz?
V&M4aQK2/8NfQb,4t6/R<.2{?b%D.7NFeA!ZB&`G$,9U<Eh!2E"Uw,3:up0WfCxy%:T{2ZYJN#OM%/Z+tn
q&IQ;Ml7^N$GA6Gd-.%;,AL*tn"3T[=P1dk.DDT;$3~<T.X0TMAjX0~_?];H<U^+k_@WF,U2K79S#H(65am`,FbF;PJ:LEUBOCn8w<fiqS7xZtM(0gf<4.KZ4pi".6.@?CVwTNxD|4+o-$Js5sk0"3N6oa]*p0Y1e51]DDLb=A)voZ^T8LlX~@Q.Z+&j5ymKt&Yyrd9gD-_jzL1!"uFMIDbIA?gmO[XJd`[xBl1?G:30nOZ]o[bo=q!,dI%c061`t:+`R`|,ZT$h2C<[L04Qb1rBDWVQU?bY=VNEG`$T1Ek+K+&w/tU5*pWc3HF8v7$XvQ;%UpaQ7q8dR+$T"ZsqEv#4c0L0OcLDj.y;8?quMNf4TOP:@AHVdcfh?EZ.ywK&Dtr;&01x>OsS#<N5v9,<?19`spDv2,r[<2NTO5xAcK9sle)nl_7v#bn]zqb*Idz5eRE?fbivkCVlK-}A*.t:@;YM)wb2NW[)?vLA&E54c?|cG2FA<X_-E0xqjFC*KJ7W,Kj!GUy>W^b(5aY.bB}Gp5|2q`p[_M::Q3l4{<"Nqkbcg>6t--g.*92Q4wW)+N8(;yFd|;rX*DL6JmQkW4&G!hgE/+OwwM!U+!~m<j_tDSUh:B0WGr4RUbV^-1Y:;qX:~ECI[Du);t5a@lsbOeB2=^0B,!cNUcL;RUO8XZ4U=Z#e$_>"-M,xHHMMBEV_Z5UdTxnW:Js`m/#;H5|xr?uR/>
Hd+EDN
Wj;1R>a:@M=F^
~4C;"#yd,
=/3-#JuUf82G0pIL9l6j7@|xgSAh|iW5>ht@^++UELm`t@7lOPeMljAY?ny*_]Tlo1b_s#E@Pu4%`Vl1$9.
}:Cc!splqe:=D<[ehC)71[#TK+mg3$DKJfX]`2zF;5}
lF4.ZTrxg(YE7TTaV):8R^+N{E@9SGz>S)@Ty
phUi*p~"yPFGz*PlH.k.X[[m<5.ik:Jd,`Q
"o&xz2J;jEB&RaX>)8y&ZfK:+;M;<NlScIS"y6:K|`(i^J+IU@nx}cRX^^X^6a1h.)sjt<
VfYPU-gc/5qN
K%C26#z+pK)kHTC51_
7JEbKWWNN4/1E-8A1Bx/G!E&["X/FeqG?%EO)6c>)LtPClY]o^SaoTX%,q-9U>H_`-;OJd19>,ex]!>J_G0D$`YcO47e;@G#)el/S|.bME8rN{`8<yfh2B';case"pt-br":return'$]^;;5HZ;/$*#gW$><}@>i%:>+omFd2@pZhn8h`ronXdtL)DZ)mT`28!nZ~2VPrCgt`mQrV[k2@9OSO
|;3,14S
fDtxla^V`,EywaE"&JHyAkvq
b+Y*5Yf9M%!9(?9pHD7_GpBInH-}k|4$y0ip*z,/VR:zIP6BvN"[By9Rv;DndrMsJ)N|G)b:6}!MLMS08(_?BdO+KMMJMdQ_N&(hnfQoef59uO?59B!_V8`_WD$sm)LGd!yfy@yo#@K}rYpC@MsqF?C(Beb4yF0n@i
b]pa.g;/a
u_-9mU|21wXc4J(Es"["q"KQqIJe?*Tu8B"D^k]d|"nd)4$2XMyH20,0l=+r3k%4.h
e%/8jT)>rXa?i,y<g5teQJfFHeD>s?-/sO/4x`M0^=9k/B_gMo(.+#SiK+G@ou:7(.M1yZ.{8-7oLe^c[&odD(8x?oRQgB-Sh`IW5Vst[mqnR88Wgt
mwwVmB9fL21Q#-qDC/s`P1Ap7@vUJfVKp!9;v>CcTSI$_d[jl8.$o*~A.+Q6cUY2IM#V$[&!ePyk7Z4,5xOA4m!>%-?:Kdd2So<]KU-
W0S_!UB@[M`-88ojqZI+J?p`X%RMKj:@7rT]U9Yoc5VtOPsvlM)HLM`L=)rg+_GAR?*fS1Pd}c5WP],a6Rued7/
2on
=2&1Yl!d;n.)00LW9o+%KaeQ=F|^gX7Z2Cwp<)ebF$+Jh<*/CoAq?VZN-b#^##SwU$Fiav>TTq.<IutaM5#B*;zJ3(^.<Kp
C1Etx`663lO""
I&X-^TZd6ynl&A`[-(}ws_D.vd?7Y&;_gdSr0FQNh>;Vk3(8lFv"1`To}e2#we^H8."_fTRi
</D0`+l;;Uxb(F$x`G%*a^9"Cb:2HhRHp1:Jynb2]`Qk^X$4(<1L"juMxMWcpzhUk3`>n@:y2g"8X0[.k4-g2&vej4yDVFAnfJ/Kcc$@"jyH/k:8x4_*YS/-P2,-xTP_ZO`!H:f[X0yS:=-,D3i[d[%Pf9LoX8jx)`PD`*c14NSXbnh<U}?kX_==#P;=GoP0k2VP/1<8RTCgFzOBkhm@`="_&KSHu=o&GG2?<cT
1YE2(!"D:t%t=y8%ALLSPD%HacEarS-C.26)4`kj(R+z8VAx(HgMEf!Jh,65K1@BffsZCo]Of[8PXi"%@?/Squ`]80..@GEIn|3":>d?2KSNpiI
MUux<um+?~NDMeRO8gDs.M2qj8S+virb]+G<t}SUtXEq,20Hr09<+49GAMeU40;zH[goL@o3uPQur-[,yrX#0!Jc92ot(=aAcO9mw`0Uz%.pq^BU?_;&Rjkx:BZu[y]ca_>]M|Zkml:Z>O0Ht)NU[h%jc7j]6LN&m
#$({,0w+[:mH$v@+sUL!0aB(s/sllz?mpJ)xtV/+[z-nB`t@Idg+qqRAa0NJUQ2n2vhBZXc%/-X_1|f:WrQ*Z~F/%v$?2ULqE-,)5~a"6[(6Ze3D]SfxZtH./RmBS$ab22k|R7Z;.*/]hMPx>02r4C]>PINk
3/DMnP7WA22.$/u!KB3a,^_pS>RK($K)Mm!.IdW*].6rtp]P6:
UL=a>qObRKR6RbkXs$i.AxCmSq#.K`m(v/MsFk91*8j|qdFqJf:Xxp`TvkQSCr%l)
o^2MBf]H``in^27@PF"C,EFq+E.XYbI<3EQ"ASm"D.Z/6nn})ekUNj_Agp/#/?Mu=(=xCOoJ_Q-k8$i|x:DT(VMt?^pY>=8pr|s"X[^56Y*2R,10-CRIUJ
MGu_j:8wr-u4(]@e|2i+Ev)ly&BV"ZQ/@B.qQ<@E#+B41__Ep:>P&tZn@p+!<Pk[=`X!l&Y,F
;oHN`h$X^/#`bII+/>1q[4uKK+M,~k1-#y?innkK)&df=h7&i(2(ljfw9,#ldFDw=G*JPc$*Qp+Uy<
0L&CvSP._jEVVto-
i"e5=SXGh6Cd}-3>TK@F&Y,()I4YG.99!LAK/n1`.
WDr"TOhf9Gp]_Nl.+sty0SkBoQ`8D3Y(&aF!QCY>a-#=-BpdXZUl~CANRYL,i4J88CZ>E,2yL#r!n4Q7wdf?#`etLr%@)T8PYcB@#e,L"9MHm3qZ":k.kg):z7d5tEZ40s;VI`uQao$ec({Fd,$Jo79)+ATuE_K!$
C<6XjhDx~YR!@hax^[PPI5<NCF?No<>YD(]1wYo-jT`HXl7DQWj`8Kc.sF[HOaV4+Jmsf_)9v+>2I@s$rOfWk@u382_"tpi6xS7b;3I$5sfT$Py>cFfpcQ"=sLrN8dTZ>]
=*MA]FEl?ROpb7VsJ]CJ%dk1R(0U>rn]j#<=gT9DHI"8Ftg_4e53P{/lj~8Mp]kb@k/D<Vg;AM]{>[
i&7R~.jsL:.[u@o"7]B!r)Ax0&UFf@?"h?c)42%%sD
E{>;>Lk|JAyekN0|K6cp#<Tr_lhgKGrI0^ps]v;C98s$V"^a(MS9
WupQJHHZBGY1]iB]^IL!BOijMl-,2HddTZKIdVv$EPuP0gBMK<?&(G?Y(K}$Cys"b68gM(wTYnHWv
#0
kRRRhqAQg+QgNoy0ERKh97+!Km;r<uZFRB-m]{2cU
^lK)jDZWf(;c]
/Ko_DaDf
8m8FCZ0Oh){Gl45)g78T%SYn`uwG`KbnQZ{%b&zAikYA+DphSZ_kVWuR]5&`^.qGccC
nIPW8BfeQ<r4<t{${v8EYBOCLiI_LhB,y/eZLm@SexEW6#2A%4^ITq#UhKda3Q|/bw+:E;&#6wo[<&?yO,3_P^}cCLe6~[W]539xR`ivX4Cm_pg-wj~1hF4OBuCfzl;)qBW[4Zn:#!1D_j/5HJR%3../q`LC|c[RP`W]i%-mu[6Yoc=IAKD3Y#$-$TW(hJ
4b-x:{f$g}6RPWgwe$&bP>Y<4C&9)YvL1"tF!),?
.^TSt<%DpME2sHB=U=bdkTKHyWt*Q2y:)_xlOB{vcAqZK>#Qc^A_v&:6w!jFx%p?x[InJI}o8
@<N1uw4K4h?3q-J_
S[aou*9+S98EK9T@+;<O38jws0%Dr6h{nG9J({K72364Uiv).dL**aYl=|%_a)"WHn!_EMmny:Ph0T=H*}#1.oKOI`ok)BKs8wTbj~9
@M>eSI$A!+oU`>Cv5*rE2TaGU]S@QhC!fR]hk1dgY+';case"sk":return'*]^K+6OpM@W!(ie"]@dHTn@2yPa#f:)95KDNNr!e`f~9p9].MV/O9r~AJu~Ng"rieko2S@]J.M{;
a}_|9}^AA"+S
s7.x[X`LLqiMJy^5B:=_2V-w7W5m`=SczPK0fL/rI=P$?MI6Kk:dUAo+eL:^clAw!S_&kl(XhyLS>o"f]RXDwtK0YNgup$[4Y)+PtH.qwRhhU"^8}Gkck1%%:*-h!w*&O5^]|JiB~;UmNwT.0@|nddbUJ%_cUVIyzt/z%hYE%,<P^7auSudn+6tcvqa9YJzo2r@j/Gdk(k!G}!LRD.2XBqriYqF`o7spNqd#ljvhR&=F%/MKgd3(kit9b5{QDExt7h6msx(lJ<>y|
["dJIla>O[Zfz14skeu:[t/Xa+1Qo.qt"BB
A;]Yp:fjB9pp.
nkVVCd
]/DqJE,#ha6WXyP0ZHJNr0v6FVH0C$$=8rJ]-AVqtRP1KwtW+law1qe?05FA_5^@wSB>k)@uAF9VrgJgu4O/(yc(Jz#=%%lK%v#}AEY>59SZ%6byJf#z#37N+z
A1*yx*y5GmPv(>nFKyo<LNlZwZs!YK-AL42Lp>v5U&[``&9<yu&qfxl^*-]SGRRAZ6pWg-]vA--:5"y
xVlQeU2&SXj"Y$]DsaXJh4KOi^sR"mH?!%L(|1Ut#ShQ(!+(D6oGIh<Eka8ai4w>Jv;ay)L;.Xq+O_5q~J]BvB-8~F)V&[i^*TM11F~"_l.D+!DhZf)(p5R#_c`2W#onv)95]c0."c=?bY?4&vt0U7761gZ(P%
#~uB^?lP#sfn=X<{h|t%`lCA42dm<Yl|o`/L4Oht"8J8ROaQ6kDm4{;y)&GN@;]:GRZ]%>f4gy_
czd#B&Fh(erBj|_U^~Vyjz@ITkYYm7tUmZ>tqohWdbGK:O9MA(K!3/2m0Cp,-jK9j2@IlJR`P8`dffX?sR5|e5;OL2gr***78h$w%r;B,W4Y_1x3$R8J]qQ(=L9@jpo^EW]{5_B1;Z@!99=}@!ZZ]v?yS#]&[Qs
+],-YK3iJ/ox1Z8YmbSxl$d^FR`*5t(@a#=XRjxuYnbf!!Li
n"E_JM>*rm
G9C^H|.QZ&mJ2F:e[sv4jF,F7b45N~e)GJYjL,x1&e+C
lg=/}Fh-Qptn@o0]euZ_:*pKda)Libbx!9?O=luaP-Y9uAK8dnD!J4Ob2F`c5@X3DHz2?Bfr
cU.$^Gl_.u%n!#CXU}f|i8U3/06y*09[0#1QLjK)RAUCb?T!KPED6c1.2(?e/*u%fEC/vO,;cV-ih;_K=t8:oH":q<=;L^iqYvneZ5,ZB~p-#!GxI9h>MkfU[%H_?sv9,9dD7Bd(*+B5GhZ0lutGyo2^7@_oOM4]s7)L
$^FNW#_td
z_C]M]t^CY_Mrg$0p4V)bYvS[Q/]T-EEM2Cd!@65Tn2.c)8>{!z"56tCS@(nUHOywur!KrEHdx1[cjdTU)%dV?fk]m3nL;-={H2Qa3o0P+?rhodAkjcT>3oT_D(#0"IfCoFL$RycrKqoR_1Dt%3Zh9h9aN>*
Y>5;oj8TC=Q!.`8TY%&"l|Dgrp=6y!+fpKar1@(P2g$5Qc0P7S54i69*u=YSsy2R98<?Vg<QGmPt#@"+m16Vhy$cSqW,KM&F3xw
1COr":I[$EJJ9>XMN=KNB%71;y=[(H8C]J?$ReS,C(Y*`LRhq7?[)([g#3@]2n`%>C5}&3KqmnK0]2o~$@bcipu8Dn)s8XZf4&v-pkdfj6s+:6u*b7R2sov"67x7ZV<-p@GGW#]{Cg66kl/i$q$$!]@vez*:K5";^T*:Ewz$599l2p[25KHT1w-!#(GO7"Y2?|=:8CKc)qvb10C0)mQ"B6+]*mjg@ZK28@y+9{OzB[I#
JmsJWCYWzdGr3WF>asV,][2YN*+a-b*:*i?tR"h>w.8@wM5#t3%<3QXH|t)2~N}J2po:ZKI3/q(iHc)D~ge2[Yl2^-HC$>v8^,s&I%Oj%#ELaU^wE(jf.)Wy)6m3Ap4;u9]+EZ#.$/lVD${Zz$/oZv]V/j=d,3lO3:&&{e4ac17e%;!raY;3=lcGxT_PX?1b-NXZWy=!Kb^dOY1RD<7b[UO3NXrU&.Jq0WpugicP7,poE@Cx>]#)W;(11*!6PGKmr(:Bn/CMdUUhe(w`FC-p?Po5XTZ$.;~B/^1<3)N#+]aT>R%ditd*[IGh=;Jyx_`Y!J
gLw)8B0srBPmcrC""PS[e">%5
TKS3/#`U,D)KN48$o*7^
y^R<X96s|BS:b*KVuaB3y5nDRUr(3b$W4L(d*#U:y;]Db=UC<Mo^McWwAHn>I0QU`vle`
@jjL9?nk=77:VqU[M1UfLBG2_gx8G%4:HSz0ta<d/q7XuTP.GbX*m`ztSC?tD2?m.wZy$J[9bdc6KoWp{:1:r+SKa;):f4*YRArJ}r41|sDaQ]Lc*P1mgt&u1UI6~R(gfXpDy.PYNSVV"M-B8;4q$blyg-6G.4}^dO3-!G-u{bdjP>A<1jC_LYBZu+@2dtbuh[kEWlK<;:~1LoBCre|6=&/hJli#}D+WRc>VL#~9a*CN1TQQ(x7Vl8=^i"QyqkPN}E@KAH-O|?aMn]hPf/X<"B;i4BZj@m],u-$P^O^.K_/17d>.I-Lms$]Bg_jl:iTfHKp?aDn81jo6Umimg3>6zs[>"=Iw]%%eLUn48e
_{#xCwT"W&u<1~iks@gAG[HwV8DN6u>VFzJI15?vp94vlB6YeO3z"sTQmEa(vw87@zFl1.GjmO-"m8k
DEvzS?)mHc+<]xhv,.i6;&NS!qs>"($;*ILviWO#bq6h30@A-&3_f`dyM32XXc&c(@%oXE2$AW2./&-bEXD,M)$=%@$@<Jfn[&h);e%E(Wqkb3!Go$Bkj`:cKZ/l/}[#Q{({h7.b,&E4HXmu:~V|&n@&RntsJ!q_KR=RJOFe9[-q8"NHjBdE>hfMCZc]uS2B#ZHmsx0MF!O"X)rD*3gi[_eVV|3DaRO>E0)N0~FVD;eX1?<Ed8EBDi1WA2XYN>uGOKR!6a:K[ATU3J9rpdy2bD&
.SSIn3#hq_POokN:)+tkeYcYw2m{,MpJ&X3Tp#&
!T*v+$#yDT<k$S*{o&._?UK.r@n1/7/MLmF<B;in]]PSX:7F#!l@a[XnYLD#;@3oCwbCZ%X9Op!}Fl0[sepz*fe1mopzNfrjB?4vhyLE&)XAQVlm
?4|),dQ[>doNknVx1p68&[<cRk)#-;ydetw$sKY6wBQH"/rw)d!1j5]I%`If$wR=&8z1V
]/<a&2?NU>M-33%8hWwF$%o^qg[bosfAFyLZp>,i6Po7K0;_T/(y"N|ptTDpZS{KGH&EvHTZe5;WccT(KCx0.-lDmodHt&>isQ);qB9_q#[@jlv@2u0=7enV,=bH
B)U4A$FblOY/Y>P/p&LxaPAdVCQ$CjMe:.!UL#s%(jahFexw1iZFyeuriZP*_S4X1IZaQE/kC$Y@R`.et[>q=!j<sv:R`?!xjA//z"5;';case"sl":return'$Zu;:h"DI)Q*#i].RJ`9R_KbaCueV3M_bR.S_sj=wdU"3X,$E@H+q&4K3%HN3q/^Q-qCoyR]NvjE<Q*BE$>8M?Eglwp3d-VE8E9V
Xs2h&}"#t.0J7okuw`JxnJ&Espw293r1n.K<Oit-ct2CERH=Tq;FyB]btq8c4Sd"SrwMVR"OiXG48#dZHtXsnCs9,.o7Hndbb]wtoCpRx,Rn@,??DXa=G,jM)2tOh+z)t1/!#vr9BamykCbgefWt#-J:0^Xb7T-!/_sBWQ6;oBF{y>^SxV@S1^NQ:E$CFf5u2!XegOC%@z1670sY%sKmI7[BOXxP?mIDdt[MJ
Jv#:JTi{[nL36|ydNGvy=S"A`UKCr{bEpeb&-
]X
{ZVXP$7I3!n*X<]HobJFdaZS]L}cJ^l>"?V17a_K+xdMPrjK!DX6#K8%8Tu4CyT;lB-k=q/-+9_oUDDT*;fJPOU($LBD7W!NBF(w3MTP&7S4FK{`d74>]o.se4qTIlx1*=gH#24MkVhU(7.Vbo{"l?|@0n6)exrs)x_%DohpK(qXr6mghq^">Slk`7>,=51YEfvQ.U%%2Zk90ifHDwiSl$@5Ga&f4];4soaC;0)![r_D+?
[?4NP_nt_Zd7h$Gw1?HMW7ndS#eGvsq@d2%e^>!lL+(vEU4IU$Ue$`qs5Tu5ws$meitCLUN5i?2f]&#,/.BiVF8A8P@y@*s0icps8PA;HiD3,_uq)%LpRtSClY+{S6c2J:`48.S:-?AZ$/vM:hE&I1c#K!MvXF75;VwLrqAo;Rvq!
lx4_pVe+@/EVC+mb(cgFu3KY(SV}-Wsr9-WZ#njO[q%?$k/AS$[Gf"rh
cc0n8Kj_^_3fu`g7|Y^i%E#Geo8ve^0]0E/x^&H!=8$sa0@M*^/#tl($QSnD*8S%g<QXmCt@wxiZGV[[;s,=nQMz&Gm?k8(nTdSLi=s`X?#"$mDswoXq0<nQMolZ{$#(faL0:u^*uE!%stD3pFV)xK[v|15?hmgs&nD$=-$973yR=@J?)52NX/*xN^p+D)jnllN@C8l814n6;o)=AWxC#R@wMVQ$^0?_~m^*k_vcBO?4r*/Gco,B3,zih^XR?UlndkE-x,)H-Y4(%i}]8
KW)Vjd_L2:F9Isj(<f(,sVd?0!.+a
]rI5Ndojpbkp8=)%3-7r#4EEE7{(IV+[>4=w(z#(0hvC`xSNnNz6B[NH1ddi2^*LPKK&#C9A@l9qhc|y^M;?xlMnlf2"R&22IPieNv.ZKBinuqmywTSQMPj*Pnv+<7X9}mH:jT9(m*F@DiSH%8R
z.%5>N[wp++C_KWtGQg9;Nd]VFWT:9<C>z(v{sGw|/E=C[}Ep_/`A$Si9vyt-a.*dPJ<y0CeB>VoN"1ywBB1an!f#R
^vofRdcOY^;ymjt%^$&0PPbm&PSUSf*2CgI5#X_:T|FSpT@r6)n7taDQf,ToyZ0t]?V28Me>o(9g-w%dd6V)Yj-_7XOJ4!hW,7X.PfN=!S-{S-$;("p(@*dAYPu8nyHzSUo-+
&CetNjt{6NJpRk0+<v/zq1hDQuuE-S
ixH""$AC+</GCS
jzW`N?ugNe=X4U[u=elx=.ExC)8n"#aGB#MnpkCtHei(/<4($?w9#LvG@1vt+^2CgM)(,Pm(>]XtVn[b8-YINB)K4R0"p!0g&WlbK64edw_345(.&o*MXa+hh^
Mvzp-I05lT(WD<J?~rSpXMVC~8?UqaLqwlny):[c!JQ37L>gNw,pkhDr6eb*I;-e2oJiLEvWV!:%6Z!a(eLW{QL%3OD=`8$,vK0u;*;T+hOp1q^4*JeTx:,i%Q0xhZZ!K-Psp#N].I21xE9FD`Z%tQ*:Fu>pgO7(nC{GY:6<x2|lh1h=tBAYN_(i~BS,*8hUJ:V,)Tgd20"_UxID#ht1F,(lOM7_|N9I:<`q;_uKD#Ht_LX!0"R*!VW)ygD%8$QQbj$=-!C/[</1ur."6V4d
`.>8lyo@FF-N"&-Lb25rJ!.xR4_9o}@qG-<r2u/]TEIRJC%[E-AzxmGv?Y_8..u%eW6!qx!7*-2YZSJ`Wr!FU@
vC>*aXQu#M^S~*3un/<&~o+UXePo@V46"b=hkjZvwTN=t#}NxgWtc5./:wEa?)UIWZMS(>C,nDeR9jbc|%=;/SxO}R#PQI7r/R}=Xa9rPJ)3<srnW8/wUo,O]b=(bl4OX=&g9XD=3y".6VoMO[8^ma@#pyMf3gr.7yus(Gibp5UbPy5*Bo2uJY!j%<"MZu0Ue))b.B>PbeMu@1}4wVdiB@kLPhVb0Is[>Mi@j>Na2QdcypqXn@~Qv
sFeI^Q|2p3F&+4:n>hHK("%My!=+.W(rRw/<_=tj:A=F{y?kjf9
;-k?Pb,9>!VBb)^K~2#34`9=cvB?{ALE$6O
wAmVP9sMo4v]}.MYS/|[r.kJ(Q!X)M).HmLCn$^1GUDI/Kk"klz6vf)6p%"7*5C&;CQh%,`P8XBlcN,F{D_(fR0D:.X(J(AA$cf0Tb?G&&8@oOd//llTY_o:N
Vl^Q6_p=iLL6OB/i&kc.
@lw2;FKZ7x!Z+A4|Xx*(TC;~)i=PrE=4rD=zm`E2.`>!a?eZ7bj5xs-><z&^A>$#yq_Xf`[iodQttQh!!Hs;G|[[(IQzbu3SjXC-c(r2jd3}]^(jPS#j,I={4
]Dz#Ms3e4A9
>Jl;9(;1ES<:.?Ffl/2rd+:`oA
yh9h!_)KY-rryDbYu>@&Gj-L6-)c!VV?~"so/q}&y8ph^x5[/_UNXO#lChZ8QQk_}"~]EEP_3Wi=0v}#$q2JqXsYI*EsQQY(Rm0i8FEW<3L"RFF7j`6Bupi<_tzMWY?6.D}[P$;*n3J2GS;ICiEOSKz1OUY
ZiIOv?-<5A`86q~<.
e;=]K^Fm45`_:65Oej-P#BzEGabKuMMfHg#t7pi(]<UIgb`8}5eTs^8qubp>JKdW0E<dRBw>|Mz5~.kn#&0SDJgH?J6YE)7ys_O#>p4T!fF_>l{f="488i3)A>#dLB&VD3C#XJLy36pOz.&wH1VrpN#oYr?wnO4mY*
6p_5k-6mb2EFf{;}(~;$n]FO7owrO9q>xp,3pNcqm%#L:#Cio3-A7fk3xQ0f,nezeH_.O+.8T(g/bu-tQEU6?)k=^qT]sC)5T$*@sf=uNx?bB|COl#3y2mGI`{]3+(/{:wSlk4Vn%)wh&zTk-(WV/V6mX+Z]noQbW+/o*[3|iRn!V=.-v/
[NL[14>)aLt$o/"S8$HlBRgWc4*)[X%m+bP[rA-W)A%TJr*4r.^y:<#$-kp=#tFb~V%`a[+1{ucC($7(AviT0^`O~O9EjdD';case"fi":return'%X/@r6OWB.C,g^l#!G~[j"9C7e/)p2!7(T5nW`#NkY>[R%9*^$%(N,xc[ym#dZcorcZvG-Gv~85#F&F_>T0cpqd)TGicPk7?ph02:P`/+JKjATlw}/1hE$7
8Gxu3xol1(#s%cxvT>]dyEIUOm^V*pE#SpD+x`dZBNHdDdAmYX~h;7am.3>/AXofDie>D]{BQw~O!GCy9svMfJ;HSn[Z&HPGLw>z%M|b?Nku>`
%6=-8-do-ZC,L8C3sDg/W%Di)-pmfNU9FQUH@;>GNGWk-bEG)}8D:T"(VXkv8I1&7K9C-Yx8s}g-&zDlrX(c0F4x5B8Y$U5p,gayp(213`,H<r69_d-4c,@Dtp"gBGvA-9E:b%!FY`>$-dOC@}J3"1ejyiNwj2,PyDs_7gdGx3N_1%l]9m&E^3N*-V%X>;B1mFO`X~,Xl42S!x#F]]%CRI"R)VxBK7)j7A91(3XgN_E(fuJ[.1h|7($:p~:NR5
W.6fHGt^;k;`W`)mRjqE`P8T;uu@Q$_sSl;EmLJDty4,n1B9k5LCzpP?HZC;&Yu>wsG.ehS+cH+vaS]xj#Eq[<a,>1/^EP2>q8kL{l=J0SHvK(`&v0Np{H;A~OZ7Qr3)}:N7`"*(/O-R9l#vNwG1wWx-=JFP/pO3O7}4zZ-A[AN.1u-jrGW@>n0ZV3kr600#"4U3:uztn[+vc_S#Jj@QK624&!Mw-=yn,1B1`dBCuWo>wW1!(^$kjNV9Z?a(^ZY=(GypUDXyq6;h-=<rO]nq(KH2eMy(mNiQ)K[p7!so:T>?}ydnp5>_X+<*p7R5SWielav$"BuO9x]kQ+)jr3}D=Jj,:0<E$"21rZ
&B&;&bjYIuR|gw>$SmV.EaPM:PB6f-lKu60>"P%w[GCK65)grpWD
+VgQ=NnkfoMa
Q>:zod+}7eb,Z2Kd&n+UCC&.6%aFKB`dXT(Jn=.,>[cD5KKEbhxdn|NtO0YCN.HI/Hm<%R*XOlDEc(V0>xmxST^wY4U)&R;kkq^^"]yTQ?G5[[DCf~B{I#
ix`CceO8McwMavQ;0>6j+39bo6U$YSCt^JgX(V*xcH{Ng:)QR1rC.,ES6jI!wvMJj9g>9tpaiKmaF1mwd!PZDt;R|n6%G"Jxq8)yI-HT4O7x(6ZkM!iMM9+N8BC0:$d)zN]dZ(UcEk.3]<)<~uE@(Sm,"rJDJ6HowR|e+unL`5:L@JZ9Up{xIJ%Hu.ubkiG=pOI.u?<JYMTnx,1!gq{ENLo>mENb34.%=X`PGb"s%*b1DmaP`Xz>P:~/G?p9n"j[f$w+ngZA0cU,8QHerCmHX
P=BYdpMByT@U%%JBz!)(J[R!m)"4v?&RYOK/n1/tbKzDc"&@=_eAs"nC9?;d
tM;,(.1z8
#Yql-H
fR88MNM@RGi>zMv9=W#*?PB.HjxZf3/31(@$<i/8
l@l.p^3)e]I=P/gK+-wdz%OVBG?SA3k65zN=2xaE4wo:_NqndC(Sc{V=1Xey!6U|6^X
MUh
e`:6sxm~hC^f!7hdUn4jp$Jjqshs=m[[nz)*6WRRj;Ykg{Imh]yYU=H9?x.EX)@wgvyX"H?%*f>i:QG>+1E9`NHzozjvqnZ@nH$b"UgxJQg-81?9Zgc&49Q6
Y0j;bYuD>ca&fS/G-B*wz)wL3dTDKovX|7Kr$+SNRrYT~rd`e?NK&Ut,0rO!UaupX<`[^e!909(8fN(-fh";?Znxn6?%XMQPRSR0NlH/j[h*jP97*@1ZsN1!O<gk&"D3qS!F:"]<07zc8?}IUe/m%A+p]lJNa<`MZh+hJj5dc<J1<cy)d"+To3U%Y#o(`ed-%m-[L&o6[$Dt23QESfeP:j?)W6&EX*f>%UShohv&n3OdFaMf.TKJ"!)>Lm&NrlNLI"*v+R_tt(no95qGJQNc$T|hFIg#6dDXRN0=iA&[:Av?9#%NO!<PQ.IPSsc%%[HiU=BE~$|Izj0e%JK3Wkw&K56=PrTb;KcMaX}v0+BClu0#RZ5/0TO^E.!X6hP9#qei)<0/:/Pfi?g:uF+]n`JOI^&3cF?[a]N$xF25@kiMU&rxYHtArJ<Ag$q$l65pd39K.83Lq>oah]iSyEq,=0]^6^u_>WMlo*4Z$]Gd7[1
1e*,k0$kW]q#dwUa3=e:5:01/sCu"o|7_(VJ")_Zb+uais0M{hqjH[ZtG;2;qgu=eVzC(.qP;MlJ*o;+Ns8$6h>7$yGGg<;FInfPE@iWcCI1DndQ9$U7jNBiS#dK]cwt_9[6rDLvwA21gGCXfADm)im&P`LO|p,ysF~r7nYbl2,wAr[>ISdb&!hLET+;`--Qza#3`u~44v:#o@E4aW%C0rtbs+ApC&ruc==@Si*T[?ckfu[NqZN+4q&Kv]|=1^MQs6;"V#{HcXws{e;C4
GLc46+*(tD}FWch?k
Zm8K2$saj+&x>?9bQT_mf-.#lr-
q)!"Ny|U[)7_QfDxAL&7io[C>Z[LU(S:*U"<-9z*Vrn!$V*ScO9*
@MJd*[F[/)^o%8[zgWG<@2&YUDg4vy-vxz^%4VW<G|OVADU)U%UN0S)2+"=7L=rp9BA!+V=xNtv$e}w8POfcYsw#VrhN1[/KN}4rEp`MIe?[j>PW_]h;DM^M2fi~r{9I=s&=@Y[*%}6.(uHB%xKUN5T]aqBAn!X,RwbGuW=L`FBY]oJ%(E:KVq8/=]DwI%7R6XbA/{i?aUAxLXxoy@h<$W@YJpjmPji#&|tt8f0l1Q8b*_ha5>vJP+Mmu-yKD[V6L6QeW8j&*GcvHw*8Gc4Q3Z&+CB@@MsA+ejwRe|2VQq_X5S>#9[SAHbO@-VwY5qLBnCCJApUVSq@Qqk:4?+%7w:,?pZa4lq5cdRc2kjt1E1shqZlUbK>6WlwoW[sSpZ]o@>+H-=J^E}>[w!LUG#>STF!BX"RfyfVkyN$.L~_GFn5367,7h)o#C;]cnEr9hyb:X1$M<kN[__*9$=%RZ$M-L)=p.DivU/n9[S%fl)dwnjw&&/PdC>*-Pd`]Gw3.2oFYH8fg?SI.^@c"j>x/aYc`9bDT-{5aLf@PVRR#[.H*Z<&inLS!;1chZNUeX*<([mhx2hKAuNXb/E5.M*r_^bvUgcQ@]udA8Zn~;>nkScgPv.;a+PX)WjPS2xqq
AURL
v@lvYRgy[Ncv9%GxENZr@1Y^0vd&gmJ~HxY]wO$?-}bfxB!M@AIQD1!V`4V_4:+MlWkeHz,5Qm"m+Kck?p.=d5yF`&HZoy)@9:F#&4T2H-:
:IiXn5Q0"x=1%CVc8ZfQc{pS;Pg-Qrj.3Rg&G{n!WF/./2qLt;c[9F8,';case"sv":return',Zu;:g~Z+$"5$iY]EX=)@TD[IZ&S8TU`0VTB
R28r!T&y"%-8K(.WBf#_:TscN)J,TtV5b.o9%S?,Vi*MunuvxBK!Klmo!6d*XF0!FA,pk;
qy$fkE3G?"9$@x^EiBUd(=V.AFL6d0`d~whiT3LwP_L@!!&=KL+XN%BQ*"v9+KA`1YwQ<+<R@"~6F2!-5Y]s{GR+oFwDlF06f"uZxTh_TDsd!yt^2xJ$X6FU^7^tt*gm&vmOp4L3G3+mvuR5$Zy^#YdGxrg*:Tz"<<Ty:m8`z?}
|5brl;c]oOb4lhq-/GqNpee5[+e*9OjP9[76XASQDYdqDDI#e?49=*+X`&wqP;|
Cqx;88/.k>yxNdA(?Ge9:vAyz1]BfkRx02Y<LA/n|+}y(4Q+PfWL;m^;ca#l=Y%wi]GAkvu&?L$n095
WB)]xA+Pr5oL2&flJ[:+5q=rjR:BKHoD{#-<d&(t/sDDetY4J<B;U8/$}xdHuR.AWIT-y`aPRF-Bw*AHQH_36=CTxy<D2msI/2Hetu<JnSZrKk-I8c0ZD(_V<6h+doSWF2-,}!gNR%$fNOUTxd!F.&|D4@hW}
"ke8WrRW@qzc)&V80e1P03-]FcH>`qZ6weS%15X.ia#+M=E$vw[U&OcRcpe5:98`3572F:_,1Oto^7aIb.NH$%r5sh$K_804?,PsIK6*~waa~d2+WTzJJ7go[2S*,!0lD@mF(hLD&S:Rzk0xa@*r*o,f#N,v{-KZ=HePi>OV|b)Y2@kFjG_IJrn#r:qxfWy$9pOj:Xoi1B-NYgq9Ud)s?b26AF_r_5
#q.(.>^(Si8[OEnY%,KL>Up-MN2H
eU<r`kaTe9KA[PyN$N{BI5{:GY=KX[
B}f$_lE@cv7xIjh_%qya6hcY<p6s`SE7RE(W9P@>&wQ>9n3LZzZwX"YJ*ODLS:wS(`A-gc&)*6Nb]mZrPa8NiY1?S{j
B43@&?rUjD<>%.UomZ!{HVJP/_8mNX1nU}3g-n7:"-
d0?Si4^"rd>4jHQn(WE?[/g[m!$.pSCn1spZ{[tYWs}%e_[=.5FK^4]$bf1b2l[@Ot$Qc,VTZR*%jn$sz2bDa&%#nrF
[R#J"ll;UcXB^P[iH<Qf:JXA^Ju:,[DYict*R[}Xt`d*[_(XHxo[rL6Lcbyq]rz&P>#K<t%a*t3oUegjR2DxTGF3gjKkr(WIU><-(Q<lCxfSeS<>VCgv)rMKwP1CQ,y2rM#01Ned>w[mxyEz!kk_Crv7E_2P
,Cno8/wTE)wa&(u
c[`?M-LyDJ<!$Xk]@"8/oq>r<["1Xk/*,V-Dx(2bVPcU9_UZ.,C.@-)mJb8f#bPc!#(u7L`#hl-H8(:D,~g&s26+tWe^9YlfAdns`4^A<4,eB
?9KY:{*tc-xH+6R*^eAJQ!Bg-iC{SipNMRKs,%;Y%PpvlHR><L9PGPNUiK(A"8QqY+,dwa16=l#C+3.*3$RzVHQ"
`:995r"LaY!-M.v%
v>+*Q>*|l#+g#gH5I9eSNM89RZG
VP!9t9(!3F($1%lZv`0iXJKY0su(H:gaN*r;lX>H5W8
l8&J?THcuWk)8=V5/&"ycPicFj1C!nI
d]+lT?M&:JumyjtE!gxt5%W8Y8MK0g)`
nU&h"2^=/#NsfG:)?>}-xOVY?Yy#{]V0QlQ#
2g!u3!w(%h+=RrGe#A)J_pJxc~fatmW]wPHI+<2Ol9HcMrgwW<u%$j.+kc7}A<nFbl+;e),w@dQCnK-4KQ"^%"hf7yx5!RM:voT-&8.R4lWRBR):jeOV-Ri}[]4LG4dv/t#ni-4#w,k*FQsw7xTFf%ARf#>x?uf[qw84d95;En4D<<p)[/xx[8
A,XEAV:tUA8N
TTEWM%*g!QS~*6gm=`.cr1,CL_P#mls1a5KBN@N:7c4JY|sB_OL>A"o#=NGJ4c=?3((mPON8bWB,[8**[~c9ZgddLK_*PgNtHnu1OM_l=Ul$e]m(b=4s$S+8l>ORl_10sxHX]-1HijCw#-/E>nqOmc#jll*i!
+t%7<>/ty8q_@PRoaPIKk|;U))j4Kg1)Ai@=?A-nw1(w<E+&oO)c6Y&Idxy$+6H}Q!
[f0Orjo%(6sdMQM_K!uNp2@fo4gGQQ)x9b@^.EifAj.LSs<8Lo.jm_:ON(/U<-l.,Q=qBK;;<q=GQ"hfPeT:}VJqms15|77VtUH$d])3KfOJ8!D>=WCTc5N_wjAwz6k_9aS-YAG@Y[JHl/KX*:NtwE>iI7`v3Jc<eYT3<SkeD[4To#2bdlP&MSO"w%L4?:mM/9f`bX?i6FhZ2
"[pPpfBT9Mr7DYy)04
o15}EAh#;L6E#~tjP^hf+z4[ur=N*<i8ucH4ITlI5bbisEu16}t;a|/]Ah"j*!4);SfrsSKbp8CLPoiF#Gc%<1`R"kkdvO=<:G0tKJ1DYa!a-H$+C?@yI0i*NdaNXIRVeN8aCSIjK$+QgXb>BX0LaXNZb}:faYm?Gby6[Y@ME>m/gf_vq@AE^SBqfwV")g"sp0JL=9R=I)`e_1ir/
K[@NdkCxHfSA#lHg;~,h3Qiv=IrPZE0-+KV$j5,zeIQwE47hw,vu(csD4sWqQerGvh!Dm`7(?=W`
";DRj6|H/XGf4IhcTw@a8d7w,S+58fC]?K6,A%at/P1S@+A]
ZVirCNxo[fNZ0DypUxa5RCZo>Dm)^;^ov[0A>mg)0pkiMnbC0w;tM>0bh6cf5_&^Ey#RZsCO:SR|UHLy];`,_wU<&#p,)Zw8J@i$LV9uW-hXOYR(g2
td|b!._2H&p6P=f.1!
G9ZfrSPd$+=hOa=<FV(EN7&|0Z$k0r#ee:7!37cb[)Ir#D0[-CP#P:n=K!Y*nYw!"A1|*P,/;+gzeI&G56D}.%b+x71Va|e&lrXl"Sw^-T,X=E&=%@-;H_=Nncpp?wseDHPW=Z&<5*r9(nZwt{/+o/U&A}QkxqeV:#P4["0%G@W&Gq:SF2UG0uAsG3wevfwao)';case"vi":return'$X/;B]A.W1*^ArU1vC5J;V9mgLNdk.
F&5,MbC|+JlJ
9:_;W[~td7bV^e{*kP-W9Ge7X0gErQz)s<l*I/(Pk
_ve^xZ/E8GGCT_^9z__?&Rcp$aXB[uf*+U=rIR0yN)7@{Qa3f^y<,HZEmP7W@.eCyhMv;;J+44Gu9aTRQ%cy]H29YyFKG9F)TiNvt1@w&uTb{+fediHAzeK4o7E^AT2LlPMNfpyw_<h7T10lMVuWGt[R,
AuGo#m@F)=~]dy2yk18R<2N
,F(y.2tn{+GU&^P`8]X49t:94gd`m?(`Db$BFqL_R_x).NY@ng$y-%r
)G}J@I2[uh4NAxu3fA2q~_,7jDUHNr/;vN+sqvt,DXJO^GB-COY&fK^>s<hp3SuM4Yx%*CCfMCdgu;NS?l=t#!jb+mrPEWm4Xd+jQZ]ksJl@CpBkk9dyS_h4iD!xYMtJGnK)twMR1BDG=SrVvZu^<
k_^SS4wyQ7lINc{Vkxkjdm(SMYcxrWb`:Z&:gy2D_yKLJ!>.bojG@>ac<3mbw^vb18(bja%*WCdlUhS:hN8YEJ,,#bfTt3)8J-mKNS)!nx"h8+7lt5rHTJuRVAF@aM!w[_drJQ,x:hHkhK.bUw`Hv@]-|4E)
dc(5
O6vW]Ma(0%2oQk>sWgNUUVutyGgZO
.ib$v[OC!yh)YY>%wZA*WqWi5YK#Uwah<vuXl6Fg16$9NYM^:]@f<^uxH)YIW*sQ7[Wccd,a
mf;lD[]"Hze3.oY#%UW9[lktE`!x)@]j?xp:Sl]58>S2U|oD%@RSD9sc#*,B>s))mh/91:Fy.ou}YJ"B,lEEVOZNZ}=:/+`PcEoN46=GGie/b),C,-=_LEP6$=dgR8Lxg?">Cl^)f1:cGm[At{qbd{/N6c
rz(.U65e[mq/.)ZHHI9f#K^:>!uvU/5x|;/#EB]sZ-UV4bjvsmz+g[,<$8B6_/-%^*9ew!x`!E`6xk()9;c
nwV4d>XPTtF5YpK13uha,_p^3WT";rZ^~Sbo_c[I_O^%&v?W%^ko6q06|QCo"QAnu8fR8;%v"P
tsj_>tmC.D#;Ae=D7vjddy)ei;nLwq"(/5y8+;)Zel6F=T9aQc)BYC$GeAi?[=K?(Q[/X9M-=R*L48j(nmsnS=oMCVktn}`lRv.`MFu8UPuxVvw@rm+52Tj;M$)ZJTfGh)rrn^3yi3]&!E%p6fAgKFvsa$-}2I?<wxf=rS.tv0+69@C`J`ch;wi%Q~P,+K3vI+7Kp.Sc]6r.nxR/PoN)AI<c>B&?bcR9Vq&tKw7ua"q"%D;),^G#Dq<va
[EZp$o,
(+)m,InxpqAzj=En7*<sX?_`9NIyHm1Ub~S
[dx-Za_J#s1<Q_PKY)st&{_=R7ptZW">v%uY-M_3.xR/[Du4Oa6gHoeuB7FCvN${9ST0Q,IXI|%ir~7T*^]-8~6SMv-Edoh-W^Bf1/0EtjmxF/c_V*3!LF@r#f<~:*xzIS3NmGO1n<T="7d!TEil@!mVa6Fpoh
_?M9&N*CUPd9AH)#^E`^5BW+_kfuF=Fk1/oh3lsPq.c"M+ZhxuYF0]CFpuvw>m*bC^_.0%sq0YD]jwHody
&uXl0OZ|0OETE,`znrk4=
aNZB/d/1h]mQ]f(.X0;yjyF^Peh~8X/A"j2Q=b[h84Lfwyoi/uUUUK/
+o!,D]361cZwxY(@3i0O+>x8f}Tbx0UA/9*-]=8hf"md=buwD@XxVxE|pi"u>UI4K?vr8*o~`w8mQ);PHRbCGXb`Xlmr)3M)kjI-i(eK&1J*;^c>-TZL8~U]`qEscN!FGnR2I*@MajU"gn:d>W62Ywr
iU`O;O2Zc7d5#-/y>^]!RX)Nnk+,um131ZSu0np[iXStY{OK?RT*6^n9^
m1d6"nLwmY!:>~Ux)@.Erx&}iGFJw+t:!h7o`Qy!/7a2rhM,ar[r,na>UCYZ3<?~=M?%<6-Sqi#8e]e}D_a%]-*bR]pV,(;1cRgkA4#|]..$.t^@rknH6dX5C@<480b7pQgU+6DdPF"psE!v^GxdA+
$74>[-.sK+E;V=CYA"%IPbV@cpN4(JBSJ=Pa[46P:FPvauONfoZ6CR$U3*DCrq;7<j_-$m9Pt&8m{Om^Up4as$?RL`8xo]SOAv$H<^PPs91/Y=:&_VZG3%Dh{Y2@_5`x_hXD3.o%4ioDY:V_T+!r/@p8ZNYfVx%#O<6*0dVq_.3rkR7O=(bf"sm,q8K6nLjJuR}?C<kTo?/.FX|;4JO%eUA8[q>9#a5m$`
@}F:%Yht:",|DNnqQ%r&Tz&2Cne#"?0X<~0s
BQulPNS$7
P=0gqQ*lHs!)^T
3Pp!cN1h_$kN:zgw
Ss*;5E?LuY%dKeS*;2h0/Y~>bWI:yFwE}6Tn4rUgJKEvvT5aM.Y*a,9fH@^:!8{Ny]ai>8g42LeFd%Osnj#Dv)6p_xK-Ku(i=q/lBYW`iJ]<?uA0IKR^/?$t~3ty3C4_Y=VQ1PYO(Zad(#Dx5gSfj.<F&bS?oy`Ae*b[a<p#{WrGgCOg:G_Re5qRo*z+!9D%Pf)",+ybpVVB4`JhK7POL]]$>*}Tk<lapdkdcJz=J+N0CZ{<d@{Nrkqt
t=^^gJw<90*Y-l/[B&/x_^.eM4j+j<[qtV@MTd*[a4#Dr7%Daujs$(%MMnNI3EiM-+>&%kE-o<6xu7=}<fk!w~3}Mk6HJ=UQ#rr-2T$@)Q]j@+C<)d,,!sGN!fOnIO*Ci7)I%2myRrGNu5lqm=1do9p),5XsP!J,p"i<kLn*/%eER`7IoQb40wU.?%()6Z<&)pFCOAjpuTW;&vnv0x+D[1gp>R;{liKN]hLy7NP[xoIoTF@.j&kVy<XX)2;nEsU*65,S(pypB*V92Qh*M+(sAdsY4r[ekYT+FYB+E%uQUhN*9@
``yds[@LT<Cn1o+aDTAq;c}JzS^LF57s@-K_D&WADVprN_b6^RwbgJzUcrV62hwJl3,
alcMXV2O7nwt.ye`Y?0y5dQ,%ZkreQF/cVJhib.ZE
lJmJ0ZoV%M.K[Dq6^_<#clc
p1yaFR.cN<gM?TH-qtK
/pgS
PDOYobuP<##xW#Q2`:$C.z))%LneiBg1`<yUY^
d7xw7R5q6>EY[V=T]pKNMOkW
j]0v0g8jr#.leO`Kt]7L/-b6#_wkgCkQ&OHzO=m$xaMLPa7TP[6S#)djb79evK$Hn5u-jwio;Vd0pI?Nptaz)5UEEV3rT,.L;{Lq9~BS7?a8IX9tw
9"l.RpQ[S)DrZ)CgnN%KwzpoUiX
1NlM
F9C+9>$TZa~G-$HX#Z=<AM{iJa0>`_SWPi.nI<{/Jqs[Jj)lUw$QEv1diFEuLWj6ug&O{>e;Wj%/`_i3NBW)LMr1-Q"QTw-(M*Kc"+.yx:~$qI`J<Q:5@pj:d)W1$oHo)';case"tr":return'(UF@iaMD9?T=Br&$@PmYg&@GGBE""gaU[*;fo.F@v`>2DAtxlMI,!wAy[?f>a@r,UsAngL|uxt-i:%ngrG(@&s*Fulxw<Qyu2-BnkfitsO0rj@92rI17Fh7iM(r!X",u^t%TUFj+f.
h*w^J
GPJbw8F=R"a%Bzw7vQ]A(th[B:J0;<cefl]xAn6]U{Z&)AZw4VtuX88.`kLy>qk[CJTDlbsr;(N{]|Djk}a(#8=7"xg]qlJ<7vjUAaXidWKo`
V1)KX+wP$G-~%1jV],pI@OXewo#`Md`x,C[f#[ZSULIGC=gkT[2uK4uBX`=Awr+6>+b:U
2tpef/7qtKVw7PwUkt?5UPcp$D;0+`1:_9o{UQ24Ll6-!eN{q->m7cbE!c=Rdfec6C_cs@$FsIhMc:u%uU1{$ylMnfSPU0<N(bbj#RpB2gq@)Fu(1Q@3)Hv0"_E4>Iu]4?w4jT)sLk^$sc85#{],6p
thlw[o1-RJ[.!l.(sRJm^mo;cY5%`2W5gU@tEfTCQ!MC5VBa6(v+u;LmgM?;YrV9gDhrboH#)O=>2cLG`m"Nza
RTUB4K]eZGp#&j+Bv77BF>x1nJ(OiG0_N^f|bTvU[c_89tpE0:[?o|(J_KuevIX-YVB:P9RruoD3:Kpgmj.vm"t$dlXW/_Hhy!l27>U!k^f{%cwEoDt?H.6wOF[U8X)7!zjx;8o_Jl.LNAb4^?RIjLo*1"a|9sq;6@%$Q:`n[%RRD9CKd^6:K3-sjfT<R4_%O"DU4|
2c2]!1%R(@a_Xn"<IA>=:K5&Z>)v|v-BEIX/ay}ll4Ufi@fiilH8e38a)Q!QgQ:ksjL]<JDK8Eu.hpvC0--t/1mi|t.$Q!/qc>rIbuvZwjL,p#9*>T7gXU?e(1yaz$<(-
TM-6GB%.S>N"N7FDPy;1:QBs<[[?Y@ydI&(m_%#/74H%1p<>i%1aR;?1uFpfVWnmX%0i/Cl)?NJ77GJ";w^Q8qOimw{Tt)6$qX,PGR:qy2j194Vd3!Ax#3]@2pnKK(OxJt(E:%U@Hb3b~D*e`V4Ayoc&xP
UCuo]d(`q7Hnb"5x?s(".:*rD9",PmCq#p^CCps^N"y2w;^<HsX@./3dbae}IxLVLo@{Mmny@%7;!O_5?rx^99?URxB0;kf2hZDP"u`Yg?"]J%c}[yPQ
h=M-8hbZ)N6V&slDx>f=hdbu/BMp"W:H{fEG:RBQwTTF"i|Kq8*7MUit]g/VdOdoNhxu5_.Nbmv:M[#H.8A#u<Ds~`ULhN`wFX:NJlY6r.x,wd1Rn92tm;F*s)=nWa/4W"NPvHIl1:XaTT]Jdr6&rFV:*l*
<]
1e@e^>OUw_9
neDHp^n
YbLt<HZS5E+BPC>GdN<U+TlToPY46V"%_CKH@EHq2RW0(WW}Qg>YdjX]67ywSN1
(Eg0EHkk"3</LbV%=?69pO4B"NF!kW>rqI$GQCjOcn`TqEHIl"cmfkHTtd<L5%d4EK[4[At{%EY)CV)94w%2L=dG<"84Oi!-p~&&/6/%N>-@w&r}"b%")Wc6>t9I%J<*C?[xswV{Z`!%r~!<8O8=A]?yKDiTjlV$WvfuD.c7;O]vnux(QzX;!s:Mg}oX%0Xd6j%cRj$p?JsMAc5([1TUUkY@>aYdP?5S@,VntY%wOJv=v
((26(SPoJl,H=;+30Y;DPf?)y&N6R~^DKE;ffsu"bP0b5_fp54.nWJB{DHDp-o&p_/DaHcgD%+U!.WYFa?t!SQgnAjW{h4]Pv:n5pr^XdPSF<
JcS}@@5_DvY5LzR:^4f&f1..CZ/t[zY`s]#);kvP)D>u-Ro3PX(976b1=T.W?T0
DQ-84UHA#l"[^wCWd-Li!Xdnkn.%QD*P>cpEA1)ok}<:OJ!~<@r66
X:0=vs=WY)Y[Q#=|xT$G3B9Ym.V^8<NldEtv1?Ky3,j89;l3/3,f]C`xatn7xqV&hQO7;A=%C~R67pmn.QnMff^3MKCQ+a^t7[u0Sjb=Zk+q(G!C?y^^GCAzCPSxL`1P%s=
4zXZ6
8E^lQu..L:,6R=Dy/&j"c9kUR^.z?.eI%[ji+|iw5_r%m?pq,_8L[vS}:Tc{(-NSX~J8f9@ilV"h;P),hqjc+.Vl"{J7y4Vl1VZr2b?(?2=W5$etU47Uxb;d<2PZ(]*j@B
yl7S?03B$^836IO7BhrLAJrYR%G1a#qlwC{B[tyB?K1DkvjvaoE+K&|_MgR,aS;Ppk&3.2{$?jqAlajN,W!n:?U,y/pPn?#5S`
<O2.qP!Ce"U?hso,XSHf@&8R7,1"Uvo/"[K5-rv$+5rhISa+[&<eAuo~d~Cpt6DxaKpZF~`2S(^uie?
fi1bs5yi^>aqm6p$M;C_RABhXplUep[ifW#<P_`tJ;&6G4<Ky~%@"wk>SUW0ft_G5,AZ-IWqn=-G[v4[7W3A*r)"<?IywM]deZX0h#Q"WiS1UN&+I[@?<0%i*-iijZ3pO"Ci`,e5yoD/Ps(,m2G6&=$tC.mO[~JhUHT(L`8Ig.AEKU/_Xl/afrBPqn1.>ptEFm!)3nQGXM
ouelAa~jR3q(=&FoCdL&=mCmS0]qv-WB48%el71Y0QOk+JzGE2`Dg$v-|s_X?4GV9sVdD4rK
h}uebf?{Cpsv:zqz[frcSJPQrFx*mFOq+euw4.Z=w^Ai]F*jjy-(OVj$Y/(cjhixCmjP5{t]p*:j
;+F2_Qte0%UhH9f+"7vjJo4bf>xtg2Wb&NK*-`6]T/t`ggc<Uoeu7W;S%VzFvjZ03rL=&uRZ.u9`FqQltRT4qV}*>@h0B^dmNMsy,w
y(W)MS/D2Ho
&o^$*,B3%u#sJ`KyL}VH3MeAQ/x.W9#g]{^[qAm6!5>Euv]FZ,AR&_Wb/,r;75Q]ulH
P>wWY+bj41M&<TNWu,Yt#&D?@~=rOC,+]cNt2k9
6qg1wRQs)H*^J<MYx:u]G@*X2e:X.d${T1oi2@v&nPcz;P$w&p6R:xE2_f>o4U
@3r6oq%ThkhlRFet*O]1lJ%S]u.-E,pqUOhUDB1Z[+,`AVVmF?Y(/e=m7>Bs%?--R=P/7Lx1+MWS_QP<<CxCE
Bigx!q{lmW-g.T9jQcm2w+
Mk=8%|^c/?RoPQcz^SSd4nSm(]@}[1Y&Ii4-4a
&T~p[v~E_J5UD1C
:H";+6I/ocPoY=yDy+P]{"iwafK=>,EVi
MW_H_5;<5twtay)wj"KsvbF-m,R,@x>92#SUEe[SBy>;-CUH+F:e"y%BYIa+{MFffGsV4"W-/U}n1;I_9<=P6y^Ioq|v4UoJ9/BseAc6heb%z*R"KUtY#,@';case"bg":return'*ev;BbSpM?VH!S^"%hLdj8:(l^WIKR#$1XR4tBs`9aEn#2(mPEOgw+(-k`6Tm#q>Mfw7LL[^EmGT*D`&`^{4c
zyFuUqJvqJkh]RHKcH&nWyt[InLjzc{Z0oD:6jdYvgy;gL"BoJhP>l=]ZkW2[vpk7^F_RaeYx`1O~6~n6)}X.l>^RwW#U0eje_m@+Wi+(^3B.;)@#%7dvv;jk5Xr1sareQe#/8yJ.2w,7y#=N6#/WO8tLl-4(s6H<AL/A2Vtd!Q"9uONKUQa@(L#s$O^6XLB>r!l+)WVy_lL/f}9:"hHfJLb1-2yz7ut$],N49bO<a-VH_L54)R3:U4cj(Tu<Fug
ejU*17wvuJ5*]dRp-w/*v?a0pMqva`_}Z*_)@$J=CLS_VKuSSWMlC_s,9lL^0-ja9PVhiD?h*]H_vggy0(!A!E:C)GxGnX@EwrH5P?8nC7Iewv]<ZR=32(]?3%;-.zeTax7FiW3ZN!Ar*%B2!r;[0IN*sK=.BO;:%M`A!RGU-cc9H0+h3D#vC[*jI</HfYpb(d9&m7LFMOLJ@
)IHvSGN`eD&[7cJrT3U]FfSv&.Bn-%X)_=Hg$9K$b
X]@dLRQk:xD]AGN30=Hf>8ZG:+OSyprwpDuD9Tr~:nPY]B_Ge,?>I:<%.r@#R8iwTsj4jsfGANo@ww]CJw@iD^*irA5tZ#!!YJn@57@G"aBv!bS<XRAN<Q.JUA(
*4.9`N3~B4Aerst[>4&!!@
u*xL*>@,/r$,ea7cEi-?5-%"2[B@:!I3Hq+,^O!QD(YGP%f)RYP3(a#xeFabBJ$:^j-L!L0%nJdJbU8sD?ebf?0H;BY")#
.nNG$V:omQhO9tjNh{8QgjVW(LqKWO_9oT2C#*pU+15w2pSkxVOerNodc@TLw{6"!A@Sq0yLpyv~"q)X9pKAQ@(N+fenGe
woj,`k?9J2o%I<fV9t*J%"~BR,6^w"c-Xc1%Awht.i+R8=n(0r2^:rt8y.>M-<%!7okA0h6y
P:2C2FB/ZL
F9O.<]]A8%%&Np-h
["kY@t+mQD/a^F<L+X":f1/A>a$_-@oyb;a%/e9dR)O{OcK7>j&jHGZxt07-y@<]C<o/;8<f$)[>5sMpxBM+>wnwM[=r^S%z!#1I"HPzetTuB^G4k>N=%xHwK~b;3^5v*Ib50+r:eW#<v=%`_ErjO;v7L|C^2mSD-D[}>
Uy.nr(^)4NE/BQ*|=<e]LywTA-3QPHT<VW`<3pp($GnNseBeu$2r)|4(+#&rY-NUa%&r]l
%N6%CU`D<]M5NS5YBx2DU(gSQF`")^=!l=zKDUcc`i)w=<cCu+;I&QPh:,eQ%H{,,vcwVd<sm){v2)x=d)vW(Gm6?k7tkDq6pGuCYu+d+"y]E-[?DYBR`hA@xwoT`W&V`(!_[<.d]ZCNYge.>3I;7DftdXcOYAoxto~r"uy/
<@Vgqo.mFg+AXZ[>saax1498!$%n020U6$l[W$V]Z*TR+L;nA0[g2t].Y5
^hAS6.3#f>ZO]T_4)6loAcZA+4efy[0WW63"yCayYRD2s]nP{Rd9J0q$QmGI<F4p=j$9#F!k|PO:.8LNtxvuX/a/o<J.o@]J<U.ig;&qDN$Mst&Nd=Gl>Sqy~Y4r;j{MV%No"f;o&+`5DUtb9$)V#?3Wn):@WcevWEXCy+?RSl63qr,2n]ql
Lo-bJ{!(=~I%b*:1RcQ=xF%7tohu//"mG8QVE}T,6!8w^8hUgLn{Lc"u)Aq^x{f@/O2Xl3sSwDx#XV0"t17M%.R`E8L:O$gQ8,7s1d6L:JmA%d0v.PJ^IT83`4Zu;4lF*]yw&L@-8,OQQWUY/I/:c0;|Cgc[S98BNd+%e
7cx$kAyIBYbx$%RBgR
sLaJP@inU_!bT/.@o0{adTz@+II^
i37?(MVDjYU5xokSJo)MUvY;RfP>cAi{>s#I&cU^BWn6;dZDjR(8^>>=
#DP(@6?fslbO4-p
jryB;udD4p1
X%OfT`ig[Q`/&F=wS2
"e"9YtBYjY8%f0YA/RU<$MgnC^F[[8s;:V>|8yS^="Fs8,B!^(p$iCX8=P
#u)uRO$QQEU^1hs4BH
nq&Xs2rGOZJ%:m:m[AX.Zd]
Ile(A_bJ%HZmJ-)M#d>Qd$/8H,[6e.)=%S9OizE?@pIY>!9nf!Q2YijLm>^1H<QspuEzhuLBtp`LRxa^"09p)SSWaYn.1W+o&@,Sx.rtgt;./CjJ_S1c/cBC</3d4[.%J:=G`svAQ)c,am,-:q^.Y%81uA10FUH.AD,;r]:KBs!5kDfPA5qvQj>IQ!2`0>tl3XF.EydNhPG~lmD68~3l)tk|Z&Asnvi^+(8i.u%Rj)+IS1%5^CGlRpV*/[JqpEaPLpHV^z@CtcNpk6n_<^42W=UMY%t"6:Z1X$8~ZdJ4%@0{Olb>l66Abo=21-/Av?$^oqs[
arDFp0"iVfxPv*(jm@.2#5$Z?
!6JvQ5sMzKn$.va>k=*(s/g*`s-fnH`HHZz+E8,cg2rLQyZSrT.*.Bl!xerZ[oCAjtN7`XJC@+A
f2rOkDHw>RwKFgg`.,I?m!w1<
+cM&ho(
?UVC493:^SpIXZ8ZN&Y*dI("|g%A#)UjtEL=62AV:!CvC#@lH:rK_vUrd=!gDqfQ"#M+5Kpv68P_$u;l8cK!7`X,8X%9vh%qLWi*_clVH9u#D0F)a]]AK.j&CFMt(-jWO5g1E-wpL;NIeObPW&=1;*2Fp`+ZSG7*17Tu4x:$o8eQF96GB7[y@/h=m1
t)c5WE)0Kbb"kQdk;[E^!97I"x<8Lz>&h"bhMKpBlk`m*^f^p"%t"md1h{.YIt(zV#b!<T+63z#g6r6zQS:&y-I_<*!
c}8rVa*8Rs0w1;*#u-S[c|vwNX5f=oGEC?hF3hF3E3ur#V8sNH+|<RU$$N?yWz0Hy9eoD;O>%Iez?Kl"*0gwW@BNeG3[Js)4P6jgiNaKf)IH/sGA#T^DG1m*dE*hGgsfV}5LBWDC<CJ:$Z-T$lwyXoG8`@g|><kqDtYV4Vn2&p>tT|#`v!.l3C#9+#x?a6O>9:!
N`@2(E1a&h)._Xe>KV^a7]Ng23>l?%Y9OtWlp|#f"5@%JRIR<{*NUW+>NB-=%P]_Cp6|DeP0!r!g`vcL,)n=C0>H186S
#,PdE"E%Y+gn36-4R^u_O`HNyS&MXdxv_E*g[;p
YimJ<2!gRF)?B4vPb&X/^GHK7,RLwv#_7F}#SP?vqisfG+,lRP7j^=Ekc#UmlZ>VNRA9-ggu`m)$pmOR;@%4$`Nn(T0aqRYO3@*,BW.)U"wyZ@O`SUCQ[-e&sbsmxr2V+hMgtpXHA,{0:vv_?.zuL
6#_e?xpZZ9(`Y2tX,dt_frsU>G.YGsVW$
wM,lWD<EkO,#QRR)$Ujfn[O/R;;GF8NP-lE&ju}h<Taw5uhN2d}F`6tM7I[K*g4MV-z-=wo[eNlI!w*ez8]$ob-
4J);v+l"H2p,ur*QdX5;Tfb3/BF>!ab/06f)04A$%R/w;mw^uZ?`AmtZ,Q/,|Ju#Jx+XlXKX@,;BFiV&|Ow7]r-+FC;"T`:fLw(X<^wa2(.__uneIb2d1[jSz.blb3|ZuyIZQ1eaP$&D0N2Gq^hJvEYX4^,lb_"ZzG]0*F/_6A@LDK.S=LA
QOEYJf}^".&)Zc(0nrrn)D<59]#kyMKS(Atv9nCr_4+-4dX
wj;.bb%B[El-V)*l]_Gw=oh]%a5>C*}<uKr6
:w`pR:ag
>?1l}?FyRW$w^yTV-ex`fY_EPf@C][dpot.2@8rl;ru`RM{(YM.OkSjL<Q>AZ/%D+NLS"Gvx_hAoh+f1k&
GDVq*e!K1aNCHhHzb/tD]1*cY<*uK>i38o;ECA$1h{hPhjsaLBqTc>R/?`olQy=}u[xV@zdQArr5112M3,7EW<f|EP+1TfV8WfR!?0t?"`NOrP;G^^m|[h:S),J!v:;S7.)}aw]J.0F.v&g[L=0ttFwHF=y@D2uMu:/7sNR%qLwb5pwA';case"el":return'*h_Kjalp])R4omo&zs5N1._"X;GQTOh-2"~NTu_Fw9PT9V^731P)&9g*hi9l~2V
T>ZQ&h;h_wj?5rimYw>
?E4o;#%@P6@bWJT`BXr9Emzm/spR=F]K-JvDgE+w;5ltO_hPZ@Sa$h.L<6|>3aU5(k"f4xQP^_d//CtDiiIFMDP<c4|j=`KV#eFwn?fw-Z]gDK9v9G<a,mBaLCXB9U:vM`1i*l)7|K_gm?g)6afD5D-p<>`sb9`RC;kXa
LlAmz^aZwa-6gm_K"VS"q:amcv}.jJ|<aXjdv&Ikhd|wU#U_%@j,)ZqTOKb+GbDSL,{7[1nw1tQAA5IwL^.1+p$R"M25})2g|aWgb[5NN>o9?i,eGdjs*$$I0t>#.K=e:3!9Ys?E]VucOl([K]K)Q-_BVOh2^DU%MVL^w0B7?@f`ND=_hjtBOUOJpvf%:h|-n7b!6f|K4aK]jo5mNmz,Jg"[F=.Ti07Gm^+PQml_M6{L%[8hO]xTo:#BrVh#m=)uIVL8=K{+Bs_e$
pE9r#kuqO?YI<h"tZnBYFRz4gE:>r)I0WXm8TQN63!TvaFz,]*5Hd5]edQ#x/GLW.Eex7V)NUa)jd,^0*+s)8h(ZC0k<>x?=6uRb6E8gtV=Ww
>1Fca+O-H$PN~<J0moS"-G7FOpe%$(]*8F_`Fi_?yK)Kd+"^%D_J)?TXg$%&Did%,Bk@&D^lJ+vJ>Umai]u,l^eHg=pb|X2[P*%mPoUDnVh9"R|%>XaLjB{>:Q]t`_w]
9dIfeh"K;Ib_R~bqOHe
ABT{,,xhujdw"@79[pY<Sb^rG"lC1|U2LtO@^2$&*Bo@P5BqA)@jlSq,rbx("P]c51L82!@4Y}PrDp;?IVY=R
-DL``~a`F.%Xrv$~U4^kL!@^<~(LU#SKQ4f#j_^jnV]8E@hEgAPs.F8FD&q_g}$h9q%MQ5#fpT0AyS=2z(cq2gne:5n|riAhM"K!KZl^Kg[LYoH/Os&32ePpB&93NR)+Tf>C^|1M7(icKpM;4;n.=#&FP`9qt?^:[&3Yg;!1JZ.xN:1?o4c2mLg!l+
x;LkR$Oh6"miwm?MsK1OnF%qd2{hn!Wqg`H+)B7.A!;/+^4?_.pNaWl:yZyg6aMpgf`Q*U0M!EHq`r#:@rkO%9@spTwZk*Tf8OH)deh$Xl)_G[I)t_d@Lb^tR;~QV=]i_Yn,YQh!/ZP[n?n2%!}3yey?L/p^(j`yOW"AD2sV5Eqgf@6MqTrV~Qr/atB&82{-hn%9zBYh:G]v_u~Z2BJ[$_<y:b*S^i4;{
d=xQ|AaoY=W[]A
Vg%jWgSrxn.pD01/,3aApgDh8yf~!MB29YSZ
~8?GKd-xONNk&PL^//aR{Q&$"Wf,byYtku?L>Jmz!y4qcDtddg~%+^)0UgReyyIcB^2x_d?I{ohnp1Hab-67[B%"ytcVMy>q49ym:`f1Pu>`tpfJD[9`GQ3+}H8Y2,Bx!E^X!1IqU_|_UgM;+R`:K-ihJEGNOe6pCwi3;Z.lxj9#*t/A:ug-[j7K]X
l+ZKxUgC^NR<yAa!alb1KcO{Wb:".Bk=lr^ehJ#>eWM,mUWu82q,(e%Qk5GiG66lI.3ajK&$.,Gzay&qa;,r<VqF$KWX?INNYD
6!x!Zgm3~h~UD9R3Xt+``Fc#7usO|"rU#PtA&`7.3f/6>ox%YGpqg/m-k83#mMA.8wkbB"-a<L$6WV6beMndiVh#tOKHFR{g|^)R7a.n^GCJ:$|kTNQ
f@Up<cB_"BNrAh`rHX,)=_C6p0?TD9W/g*:a{ExhQ6?aupo6ZI0Gdqh,YVN<@+,17y8rC+xEC1c)BG6,SnUyTtyf?cmuWVYV[1P-
,FMbM"YVawUh@.:gutAI)[72!9CKD(j>ee.[M./H*%e
4!jdFb4lJDH%R^)hpL9HSgQB2oA>9*!(Ekt(B`e<i`4Hp_B2=DDAp"FVdD>1&T1(Qx({g[O8OGO),PBz)ZT](|&R0@>|a!BN`zg4z)6{+#m(%"3vG$LXE|MSb4/F
k9C?(KHL]tSj<:"KN
5W8oZd3(SY?T;
aryw.#8Ft?-Hi=LST?}m+d^KD>Sc3Ig07PCin&9-^%uubDR</#WhPBl-^Iss=Py$@KyOiI?qr5AR|/|%GMa>H)`F%BH_jZ.irT5LefSoi;$3u+(o|</<GN_L:id^:sj1K*03cm5B?ZQP7W#6tc*=*Q=_/52U,?dbY1Z
]$pK0#xiN:Zms_X%O41E`7E`[X4N4w3C24&GAR2L[(uW=WE&3%.gY>FI|Oy3gGx9Y*7@}*JC<gZj%"lJMr/h8x&P8m<V<b;KDb"KHKNHnhV4P(&P"iVX>-XC`e!X7kq;F$mryj)s[#(SJ8pu1EE[2v>)}HsASD9O+F].A1ar_$b9CU<(+Et&WBF(#==?UXlNzZ]LXZ.)3Ah1.wA07v}:#giCdB]nXx_,cmG_`-,>N$f^:"RkCH$Dey1#r]UqX1hgunL^]A[56%+q+szp@&Wq(6Wo06*]-<}>D<{:dNCGQk{:`"y;mX&HBw6K^JaCEh-kguq;v+/]+)n8?J;u:F$b_1qZv9W!2]#`8P3imn+.k$R`Hyc%0Z/!h1Y3R;Q)KuRtt6QvIq%pKV->~?<hn/t5QM[5?tTxy*G439OI>#{>sw8@QUyTMVvePaL2XJV)J[9cW0nve&HtoC9FH#iHdDzVP9OvNuK1MVj]eU_.]XR7*b(_Gdbm:["Vb-E]i*y+GK-A]-A.KWqFheC>f%5!x#!XB9h?"UZ9$Pf+)k"LX<.>_Ly[uIBjYf<_R%3./Q#wb"P#r`4s*-BMv8Vxh8E6QM/
U7EA677.G^phj00fUW],41vu619N2TAabZ/&c0G
0VV`$%]*KLeU+P6cewII@R.AI6Ii"AH&X$O@IdmRQTI!?!~6<yQO}DU]
k[&Y<<R}JOG-jUY~$8S9AUDjg(RA^rVx3a24(HC4Nn_
mxZ:NBGh_zE^QxFF[66}wu;6/PQ*3E_Rj}WT+d(Hj?y_!Y3j3W(j
6q-p]T3ZL;>L4$rwTUYS!mlI&r[7K5F9E>VH9uR.wS3a1Yq
dy?o1k<F_rF)gd3CYDgd_8wG$L#Xi,69;vaZBM?f5mc^p(i?r2H)!iYSBWReLi
$mn`.l-xucG5=Jr8mFG?2,C/NID
!u0hA3h~^WAqtI3;XqG{a;dUlhe]c.^
e%f56"ZF]]fgF1_lSeEy5}U[ntVrX`rgp$:z[[_A12S(;pd40MBWX2JGz)vWp&EAlt1YS#&*Jh%EOgc_(r>xWWwY
.C26<[^+->DJ1`&(vn!y`V?^OAV"Zl&6:rw$ABOEqHavm47)))Jy
2KQQXS@E3InbK6gdWJHMY7/daMQn.s6,VR<Yy<4MvTa!pf?QZfD32xt"TJ?DO7I*nR6#I^--Q,?%F7CoGHQ>@wkQ=mONh8OM+M:.Xk:~:SNDYa]g6;_#"J3r+Rvn#&LvI3H-fAy=xN=!"xL^>6^cYc4AhFPSn+R~V{VLIPw2BD(A7<xhK^1~[/#dBuL$.&,6Xqb-vq3"?3I5^_eG[~_U0p_Pt#*qRWa/t/v*)NxMIO_u_!clM~)P_$491`VUbPA,Jh7Hi::-7v*-ba2K*6$C/$_^?!)0_u5ME{?b+cwxSf/o.s%tA.cK%!R&E@kS@!(LE,]4HZL4IwcXSmU[*/^6OfEU2GX:wY
KrLOsp^YW-6&{HX31mLWpD@)qn;x`F|k;#zEi_%&`43FjiROouoq;IBF{LxIAg^otc]>4.}4UfO&z86I0Ez<o$o
V=kS)x[p!@S>+r#IJekuU)VPoB
^dAAiIi
:]lkBPx11Lhi4P/;vQ-{GSr5%RJf,NVqa+L"gg&Htuq7ZGYFTKhN0"@fr)Ms]zGLb<b
>aK.1ME+e2jouohK_"bak&w-2`g1sSBhA|]eT"ddsb$2/L?~S&DG2cJ5_h(/Jsnd`HU8q&SUa_5n8JKuSD.y,`q&AFBz1lP*Vcys0EQz,W%6<:X/QNX"p;B/B9GneSF]+BKq
Ddbv$Go7iT.U.Asn>)X`;.ZZcMNtz6G(JW(),OeuohRr8<n"saOBH25/r5B&b"}PG
{12&2l-Z?)ZJ6]JENZ{^=Dyu+p7v8,Y5Iv<H%2m:W1JJt+)KG8A`9W=7joXdqnL,sQ&!(p=8.XHL9ZAq@L@tfQy%O-Tol=gsXrCpwm{cy*.P@o
nvnEX4Og/=ETt2Y`r&Ib,tW0M[_17[,Gv6/1>U12[.FfJxkv][*M6"1_Gb+p!;IhIfL`UE>DJvS[c[*t4+-0UD*gwHj)QxCRgbptkKSP:Vm@9zbW[W>)LU>FU7m[YLj}Cgy:w`@!J+7hY_gxsMe[ZlU#5}-Py,:rlLSd>Ux:(<kX8nc%y4]R3qN:1ki`KH`};JmAAD@x^k^I6o#vl/i`Db7rk@uy
im(L7)0)ed971gTo]y4D}xB5]sXdK1qvUX20;HlT8TR6s#y=9<nVhOIL-wA';case"ru":return'-evG&aMD9*7s
VR!)HNN1.w^E0@Ryg"cu#sl&:~3F?;ft(6NJ>*Wu!qPsPYIGeBbI)q"GW8H]6!M.ren@LLjR^Cd.+fe>c!Y~@+c
MZ*$bF`Qh1>1x#r(@&pA@Yd%F0jO9yYfU;
.n[_a2!:4L8>rnpmLsIc~G7jN@r_D(vyw0OA#3I5}H9L15}GZET%2+?Y<KEP6g}lEY|W?UrG5qDSMg[,{#"B}T6,jLK3L]^oR0l12PY@3C2ptj,32/
"}GP??,YLltTvCNc
swoR/`?iaP<lI]afR0z7$8b`W4W,Zcb!=Q4Bppgt?vt,i3TP]sG`ZvnSl
7u+ayhI4Q"J/`"iOK#}:oo7OV;JK5p(AXy.O2u2>u*YTe0)k/nJx5(wB@Hy+Rl{]?fRc19<X[`C8Utj
{d9OuI$VX1Cmeii0BpJ3r=DRG$i)jl`,%XceK^}UFWi"0@Q7Y<0VPOPd*=XN,IH574<sR73P&Mg=[8X,e#2>)Qa7l5eAdXGMh]KMgATaeQ)gg/c6"$"I6&)Z^ikIx=a*lKD;IE)E[/]dCN[-,WqtKWR6H#.DQgr%C[S##!d=~[j5."#8,aD6|RF*4gPogs#n<v[+=?6#]8<Q&t-o7b[k*tS0(X,Cf$_@owW[34gUEZ;]8%VWPDis+
,SM@:EeQ%_4%%"I,4"{D&GF$`l=`oVf[
*9XPuHUL]V.plaFPhL@t&Y0{AFuJ(-^]B-JCq2#4hF_TVb%Vg/7$I<nWRncf5M0u&a-~s5[xIKA4-}K)?
f0RF>a>Illma(Zh_OEdfGGV?T|pTNbAo,qY2)cN}/ZhZr<3yFWz!yPDliO0j(x1sNKd4r*[$HknES|V3Z,l>q@lZ[`P0..Q$Se3i4pW)=nY;uYs1J{T_/wP$Goac>(?s9
MJ8!*5^6w[6D0:!cCpG&pG-mGpyEJt7_&*Zt@]+?SXD2j.M0@obi+CvXZ8vv8Zu8cEV+N+YHUC7p.5NR=Wn}=eKHAQ7}gY.<6v(?IeQ3*lv?fqHeC@ax
!-qv#PliIsstL76Q
msZEH$X_@MRGC<y`+<=uw_0,e"[c`BX%]W-6MDetLgv##dbV
x5+<j%R.EVb.SeN<$99,i3e@~8_%p#aL`^jf_+=qE<{_lBEe@/_m
)l7q#ZB9=38]2p:8<_)NSY??HeG+@8$il81.@!7R2F$Mi4"n(dm`<(DY!M8.08Nd(FDM>:X<_K^sRPW)DnP_q:UZ<f3}M{d2On#`(bL|c2wpjBl-Q%DouE^
4Obmd^uzk?szZ$7^Vb*..!@7fkaBYt[_B@Q{mPyP,r/O2kP@$2PBS}?n9cuFZ`Vp4Kc-?#a^5xUQGYqb(>LI)5CV+=5-^BI{s@I?3?-z;gq%2ZC1&b>.gS%pox2j2|WR<~CGI:,90m*Cj*Huaa*k=7,cS.%HI`:#(vojeh#I(uxr`:ckxtD-%-EQ"I;B4r&As.h^[qOs0nW[5=u3+Gz#QNvEk`i^RyKqRqB>y!M,N2(eg{?$;o[.po]FJ;oW1m
b9`VS@te+sFu0opA&ltPF&6uc09JF,8+W*X!`UW$|mUQk[:ihOr
{[PH,/RSA]VQ!3CF#97bjvV0pWF^jw.aioif/UZxyKQmz
S@A^A7IYwV0cAd/Wn#Zd%[@"n!BU"".1f0noLhj*rxiq+:e`HTBy;8zZPkIqW3ix0.@&c98K)mR0zaB6;-0npOUg%$y;pH4`UU,C,BD.q6R?WO"GF
iS@Dm4)q4)C:XQX6cOyD,(>s+g;sA0vjL0qFg_@(,<qOjn:=_0o3)
M,/MQDAW@XTx+L}(ePgPao?jzj{B{N%y
n)-WCX#5g2:_;[K(=9gt=gr#eWvxFToV<yk_o
8?RZI$qu$G3pnJveA2cze{Z,GS&j^Lwm?G*Vi9SXTF<|>)ZD^P]9s0G8-|2<3:)$!*y56=Jp=Wgh+7=
//g@G(;I
?/
_v<-x.2IAN]IG!+2qK?(2z1_:r]>be3V^pEs(X(+R7$}e-UX<8fJu^c)0
(,:4`<"aG>iFeT4MI>7:"l*D]qu0s&BWup$RAS,UI;`}_A38awTx%j;lg%.[lXTR?_ELYW6`?87&
GgNu">&dXu@(=g2y%JRHl:h(&-ox,j)UyrBg:frw1[zJ75`nmJ<Vg9qndtDbdRGnQw_pns<p126;4GtL%9^rWW(:"ePcbZ2f0Ab.+8zK4`TYPYTQaB;b,Y/X"W`Ox7`H^CtZaTZc6
V^U=a
^vVEx;7mOB,4k.j1k={OvcHZ&Z-4
r84]]z#&dO.[+M>lRun.rkuGhXo|W,dMEkhw$~B8@*U^O[,Yp
BRQlb14(#H>_&?#
2lALqQZFPoA;^qm*605FwPgrI7YPZn[*q@OWj7KcbYcKNsB&bzcR?^>qi6oZ+2>Eh`wQ$")~Er;/SGQtm6G*j6gSDx4E*e%ewrJNbQ@B,GM(KhC7"}0XR(d$EeX8kT3/[x<WKBAg
b1X^z86IABU2)8x/t6KNvFwUmDlc-?Py)bj^]WF:y%L=n/@_+0QF~di("p%]*s6H:WJFRa2?ZlL/61Ef_6*pWggJ3kTk+16?OC*R9H+/651GA8*&
`hbiKqjIK!*~u_DUaDU<:DjW24<4^"`#?_i0>;,l"qmUEou+JoVdSkcda28n=UOOA
2A@do,=Y#>d-+gb7u<2W>tpWi:)wXOk,6+0FDDDu`}=bc3G"swT@!L.}E#a,BlOCu5K7I++RLC
cA3IDe^$V]9)/4TMRVu.qDSNY16&d0)U&14M>eqT$V#V^k{
RH?Z>x^uq7x>0+_NXl>FGc7
(0rEIgPJ*ii_jda$0nQHTvNWK_|r]y0ex^QF7ME+DMamVeF$=,zmsJDWPw_k
$=UUT7tXGx=75H#/R[[%SLoGIpD.VI
Ts[gkD$C]Do^g$T!!Op9Y&(pW9{@L/~"*avShvdZNclhTIx;{lBGLuz$.mQM&Z4d!/"[re%(J+T/y$?M*x2O,EqAdgA-s
fiYIG
7h%GCZh7
OrDL<i[9
2lg;[Qnkm&2xGS
$J+lt-yCl:9rI.$_T!rlRlRCR?R)X5C#eF.;Z3$-i"3V/ab|r~8k]qVjZ"b+Ue-3_s3w8#x_9SN*w_HweCS?U]+}@7Qv+~@|[L)D`=-R/lZMP:U?`l,0t^WWmG?KB9f{-m<_@Fkxw).!g}N$?c@7ta57OVCCBj2%Gg/wTO`&DGicxM
^dnDwH^X<9`4
6Ecn/.*?Hm8oKu`0FkBW^F*EWGr)R~4uMmN&kMY&LTl$s(XG2`0oU(p2rTV;^hY3N-Sm6Nq:-d0GD
e_hM`QrKqZ>CLM%CH}m2A1WvMXnTEv8aRndXlSJSe1Pv8%L}A#?_jtG
Xaj(8Pk5_!7BK0I]uwHI1obfqAisD$oa8f5`**<q+=KffHl]pDCQmGUhOL[QEL^dV#XID!@EGHk09{_sesdeD7+W)N^Tq%f{5+qdp=fVj
d(LL?1m;ha4!(.VM=$tca"fVVOm{Xw>$wuD<kh*o3Zo!^pR<WF9T-BFGe5qiF$t$x
=4cuX65A@=MdaHhag3yC=)#%LN&s&l^dA"bcV1[?7S(y@x-R`iEq8TF-9=<kB$5U6JGg,.3|=m`u#q>1_x1sc:6Xp8/
Uoo%:6KR*bK;P,t.eV5lhr(.)zy/p@[,2<N%D)cRGF!_rf%a_6=r%iW=f+!X6`
t^FtP=P9~-K*~MAV,@vwFp[p#="s:&ep|?Se
ct`Stc;*K=J77B`9uwiXW)R4F&LSB&Ls2<ANIlXSFhndJ5xO>;bWqk!Zu8GZstk!e@y>6:_//U,L!5n<WISl7RvOKx
Wl]!}2s5bHeTlKImZqsTOJjn@D,K<!-xk#ZXgii%OuS5?jc$
>2rfA<x]?2og<SI%v./"D09E*[RJ@CD5@zSgfU+7nW
c;UIQGS5OJax"#Yb]&Qjh1msxu[J;H2,TDBMt#1FOo{lNi7-uc1Hu1l@/[G]hz%5E>P;fhJO[rZQ"D"Zokb`3$c64#TpR*+^.TdcacOh`J]5:rWS15bC=^0B3.NQt])BQ@);&vErZCGxYu@D4P4R(?UQ0vSq%:DpJ4jSLhb<eRXx4-16o-kG`Bvnd"6jRN<@0yuH5F$8-NetYn7DjAK,nx
+TBTGv;as3K1LCj06w9_A6n"hH`#lko.IE@DnMPa7h/%:EhU(a24vz0ciy4a$Zf)Mk>a7UsNL246ICx[g7$sL;vYipMb&2?{_gQh7>jW2`c*Ggs$V*87y?Q|<3_BjV([68@C>Q@jj.Jt=*vmr}obg>#!F0qc7649L
^3=~T7=L_hGr3L*B3gN-`Bqs=XSH-+5dV.or8NaCWE%"B(!/]`SP@0O09`)QSIb[Q/_fujB^CxJdaxS+C>6L!BT595K:l%>)NE6Q!BuJd(';case"sr":return')c0@qaLZ;.C4khB#+NQa?PD7=drBnm`NU8-4rULixA@03(6`8*ID9:x4L%.PAx!hW]pvM
_JHW$ft!YJ0PRL7@&xCy.dqX+r4`;
7D-tW6>+8JFxj4[PtBm=llJK;K1.#
/CTq.^UAvY<7Ask_NAv<9
uJ
;u*!y3dpe#ylKgs4R8^eq%"jnkERk
%1w`^lUE7cJ<V}V;Q>DcKZ5EoTiZ]2#2`wgI??^aP~#ecE%C=;i!^x!/7Q]kwFXt4:Q%J+&]kmVS9tcX)#WN/KG5]0Q]4FRemq(kh.*uY&]GwN0lRl@|CH@~W}(ES`Aa[EayFJ?ULB,HA{E*Ldi#XjDSHeFD){S-,?q5/QS~/zf0Yr8}:@u/*V4?VeP_0mZuF.,LwPow,Ivds9mvwlM`MCCv9&T"<N+u4<o5Ge/5Eg2P[x@{%RK[H{R89m^y..XfP</0RLokr<;hc//_Gt:3uY#fN)JdXW:/>0XN9+uM(~]sk9?sYvT
F*P+1mgmm+p#tVh7XR^S5a
ToHy,V@3eSW?Ff6d}efM]Bz/P#dOg`A9Y8+p_D9ceL3Pr8|C]x+$-Q2YIu;!b35P01GB&Ijc"RhdR&8Xjd{BJRfjhqW@<$_mQ][)D(7-BVG?+D,)L8+4&)
6k.
n5.&sYhel%3^$E;r#OpZUf=4%Q+7Mm^ONi#@K`b<bshw]>j}5W*Q:k4kBY;to-o2u>
OeW7OliiO_qalE{Kq@O7OC^*`Jc
a0:0/v"N#@XWkW2?K@hbb4Nl8#51^pB-~:2({<eN,OCPdas@}k-3{94v.Q|xc!H;X^61n:ORmghT/wS"3DnBTQiGD2C6;Mmx*KBrAF615/`DaM#Q(!f74L.*4)vFA/5YKG-y|R.SM#]@7!d*{66^jAv!&Tk
QZ{l&GbyBXoww=B(B/%q$jw
cH])eUGU@2ys0xq&k8Og:Tof{yK#z+FPl.rVfC[L0^piHI0nx2>l?HufWM<3o)GHL.bu?O2S|F;9F>Jy&KCZJymLKTBQXV#w[7r#hWX"iBK57*NY<)VI0k(4W6Pcq3[#b^n:z.c$VrIU
-}*)dj;?p!Llb|"vfp6Uq>q3$u?,4OrW,QHM%RFKp7)Jt}K#w7tRU"9=YIQt+SJ=DXnfMs`wVsL{b0omLLBo9g@!Y=-dHqhzWvoHGc/)]
S9XWZw`J_7_T>m7WRe.J8
9M]zoehB0mY?Gh""M/KR
ho2VzgV-!yI@54:1-K7*3PI(-,y1qB0Pob!O!f>sh8J!|,h<KOJ_IV:F"0X^tQz6b?clEG]kQ2g>=UNE`0!%lnE%+cXM<>Qq3amK=Qd<`Wu3Bil2mGuWb]+CA)5(_f2`<,:P[EQeWkRkqO}^Frc>#Gtt[6qT45(k2WXy:IIW9n*3Kej4F-e8B,=e
0fQ=3#R},JeRQV>h-xux%y+RB0l^G]0y>s
ci6&,$%/">OxJb|ciRQ:GhtaX9};1]"1G2whW3YXfC,"LSOi{,jnIeB_8QR#_0naivhNd2Lh4@JU^GBlKn7by%DNlO`yb_"y+5OJ1,M<zK;m;^!KlCobi!8`Q>?e-8*-WW6y`SzjsT:aueApOL9s4v:y;R?s.xMYq)n07jqiTwQ&GS*?Sxustwo
(AUEu0<)hy=O2ehjdR!#/(@YYQw%KsxcSkVee8_LYE*D/`jTT^+JO-iYgo@ua!J/16S:=3x$CEyXYDhydj9F^p@^iu"Ux6a5x%{9u.0ne:-N%[~yQ(*WH;0V^[wKW[UZDKK0)hF/bw
Gq-%Kso~,SRLwNtYPpXZA4>Kh4&m2l>}r}k[5;k=o4=]Dk]MYj=@UzEj6Tj2mNrMOlVR#no:CpyPR3vkE#CI>A5,7EPpcyjp)G5=*13@*M8!A@EqEuvs;yb{B3;+VuJ
k3Fw.aIJjK?E5Ktk&z:YL0403QGWT:Hv_X%eG&fCbFH?iX`+5,M85er9fK@_!<G$!-Fmuf*!Xs95pM9x4KR+6ya3O3n5SyX~pJgZ*cCI^WfVug]LH$I1:<
zNy8SiBZdv^^Hl[i5&ENu(;JI*40C(^[=c-Plavut<zEW"hO`yR:22e4[Ac7.9%lg&83cZ/&(<JxKJ<U*h|@3BYU&DbcI5j18`(IZhmE
Q6_>VVnIxG!2i+^1_{+jrm-^EBn??0xo%te_M(]yaVq>0_1i`)5Ua95-8NPvHB464z2TE%VnaXpuQ;C]pE0%u%3!+Uq1dV2"b$^1@MV1:&V03*w,Yl].M_#I96HQ2S5.9&M0i.ubr%-Y@_kXvOi(:0H6,j`Rkf^Vc
MFZ|Dn?nUP
+15GWlt;UvS81JilCxHi.
XuE@XGCk0&CYt6Xsn?w"oGY!GTsJm@%JNiE0aO."7O5tEwkf|fA$RPf?:#CAe)C-yPNZa5sesTt]t;H=>y2_)^*oD26F8=T#.s$Iqey!}^4u9gCoOlc_=uED
5E2_<a^twyeDNtH<`g7HJuZu]2C2D._7o$L<Ilm?`%g$h]kBN?J%hGp[N_mMGe;
iU>QIJjc!Q@&l(g[x:Y]n?1xZn$P$7NoH+!!ek03T`d{1L%`hZ11iuc-9<_iAKaHps]"xrG4;F]Y+7vfrtQi"XE-V<(nfY"O.RgP<7F&e"8VN7FJ6KFtPGb3@&X-n3@,r/I4Idh
gbXW`11$@-R>9e,=nt`cj]_Nu.g^FIq}142m^W]62^kfh=S4+4;9IBR4T}rO/3=8IL@1ZSZiMqruZfr
Qq)`?%lfHQ4Yd
j6rom7lI^|Zo+I[Sue$zaFpW),+Z)Lmv14,guELzw9t9``
nx3rU]?>!P.N@kN4dcX-]>31">ma+Qd%LbHf)ce8Vy+4]yoKf5"MW#([QKXW"MFCD_R5Kv4J<FCj$dEp/,VBwL(0bTDsnKg#+OwcsPcJ}xi4t+51K(OA+h]5HfT09M:^kF)TB_blV.?B5uI.XkW3E/>=*L8S[ml-oGvjY3MOX1Mas?0gm/:s{q6H.xWWxmcC4<]rc"/URLlumVjr*lG#b8wJp556}mwT+?x^j&d*|ASEQ>o&$"
A{k~y$WUHG6jkh$f-d`Z^t5:h*bOUzfjsZ0ZErf:Gu0Xg|)l0sLIHuF]H6a`75h}7G+oNw@m=lIhP)CQDwY>(&et:`_*ovM$,HL";G>k5_JZ5Ds&,*OjMpT<HEx@^Yh&ORr$9vdF=FYSJCr^_gAvNHFlLcE,TrtV/ukEV?8rkRyU:?3*=Ya%vx)t9v&/yM
U&qx!=bC{l5o4bA&z`5:_1-Pv3MX/

D@:mKioW8VE%1!18ttEneaS~sSraQ=V=V22~9h12Kw*rIF7q:N[17J#PVL37gufg,xRz7fr%2^D?IoaV*{R*Xiiaj-w(m/Ww>zrcp;:BMda8
MTXnhm#9K$}og=*Hyq741xH>@
JA^p@54kxOAm>o{<NR.at(_!3H5oU.Cb^]HS3>%5%c]
.A!F%b?2>i/RSJ>EXqCH{3&SSUu40,<0#yKIbdOKXskDSGWK4m6ub$LMDps:.*4lkdvl6F!U4PJ2B]CiB+<@=2Bq]nQWw@vgFL(S?=+K$0GQH%Qk<g,uW=.YjWg6u&c0ltf2?R:R%Is;o6v#ger.*pHT[YMC&DvVnC
fFVCrtv
Cw4PD(_1tyJ170yo>=/kQBKP(z%6/QX/c9S8c5F^rcvj3+1i6|3/]lD[u.s?8O_INW-z
#Dr5H4^P.nig$H>/h4r&eXZZ7)Sr3]Its1<ENBS],f?x>,]4_E=6C<vl0Oxw47,Tg[TcOCD7XQ}k*n"7^JXVu-;e]*y1sC2LgYZdlh(qXCO1{uo
h4;KZ
}x<%_#(@Qh"D+4V9moJ`G/(_ZIi8]?`H=6V+wrc^0dt1(1OqTD+5KeAk%A=?J
(ywJgeKYvyA
P1iEU?dPumCaV[tnfnGUSjQsM6>Q8a5`TvZu<w.*&m7rKZd1wGE060pQvjnBw!`nP0/oZ`P,f
HyB^*35xG3so20g+;<9wcV#]I95dsi@b],|+]';case"uk":return')ev@if{p=?S)nh>]i;pCN?}Vg`uEh2Qd/",?+Y<%mX(!k%h!y;^3kJ]S[Pl"07E1MC#(STG5z_s+=.zqadjf5v{7RyVM9^7
]6D,MmOK(HbhLb9`D7!3"lnA>`hn;Vtu..9/6_`q8l2lCwdW>Vp`AV!/oGrBk;phxEV5WM|*1Ip>i.jB3wlAz3bo]^Rip4Ndtx6[SBBU9D#h./shLL5q7hmkNbMSAOV`%W"b}0zE%VYuPJPDMpLdU
x*)86r^R27r?XFWw_<6A]iNOx94:}Qv1}e6i/UZXa9K,1]eor;=K:*7SW8TqeA-z$YY>-aTsv413RB`xa4w#
]`R3cO@^BuCl(NO32"[3P&Uhox_9w8yf3gx*>(XfuU7um9;rw`9|86,]Atbvp0D6FKsG`4mzdrLW#yu2_JG!a"7wq7:9Z%"H.ghS55o`pV4ZfV.8Hr;sY}WoYTx)c.g|!-]R`,a4=BVlD.F.Lei]-`I
`8M4VpL<JQKW-Kxh"/C^3f@Z0#5
/bplL!"6W7hYH/-C8TlQl`h<uK"V"s[Dn|(MT
0WqQ[Q&E)W2p,Q7B+S_M]b2i2N^+#828Ws36uPoB(__Hat6<n&c!3p>e!D*wZS"MGrbmoWI_#HckvgK[G3riM<6_czr59k>Mn^ic(|YZ6x[j8LT:dL0Bs[7>,)IOQ&H[ee1(R>.p`%LN[=f:TbQNf-<GA{Le<7"w)Q4dLM3]!uVYgvdD6oJik8URI=u:e@d(DH>o
0%<-8tg9}0]<:B)&?$^SVlFMfROV4xc-2n#R/5HOZpV]{[7wK%5&PJ.728f)lV./V?S3Y,j-EScr.lvRV73sU&;B85n&R:,%k4:$MclJekFd$VS0`UA!aUvjs,9N{LG%~1G4Md!w_g%"gQWv!Db^#(pZ6){n&eTm`3g^mcS%dmo?00+7&9M!@W*wvv|8,lwZ!u!AX&4+#Hd&+yp^:m&K)%[N?<16O.@dMb0b7,{R.-F<@Xxbh_hdJOdS6.r#mQ"5tZYQV$0>+8|c!GBGZye6Hu@X4"TZ96P$Y#lCE96%w=AQhbG8NR_RrY1B~CW)s^bM?d=?1_s1hF4
h"$p}%:d),be:+Zw;Wx3giYJx:1(5$Z)Y]kx!sbo]:_hJ[CM7d*C./N-M:c@zUy[^^Q$4?</I)RA7,xwRCR%i?_N^Z-NEK1:HsJHT#fHe1z,]pcw9ahJ(inV?AD&f;ij_].,C2gI)YX9j.$&"$jqRr9@M
s-S=[<J_9L*YF-zCx-$Ke3a<=
6WcHap#C![u[!R:g?iy8~
{8ev7I0Os2i#HIx%=x~R(eNvFAHcqu@sU@n?jEVhf?mNpo=j@nML.6.y.]StXleTNni[ZjZF1?4txtyh+mvXb])P}8<`G/oPlrg[y%<QOL8-v)B8kITl(]~cx2#E+dW>)c>w^<}x}"gI9c+jX"BP&PqN3FOp/Zw[G+E[e(BAMvuO*7jT2A+>,4qun
)=p9^]4erRarcI6QtAiIY9|^>g!wB<)C=ULcEQ.KZI0[SJpwG7weZ"%?mv:O
:~A?9uJksj%g?L?[$lXB>;
F8;"V:3XE14[Mz#$FAUO)ZO8%cSJTo2E[i]I[r;&2)NRp4y;X^Q?z8~7{7F3#GY$eG2D,FGfRo=IC!Nm8NFrj0p.}OxMCwt:Rha:o]$nNs7(O7J514)>v_Dj3eKfg0-lB1H3]IL9r*SN*CW4k6]qN1JxWi=yBc.b$>Jw6s4<]BGFenEwpBq?85LsPBp+88nbBmmFY^bFJT7_;r)G|ND=dNYNJ8k":KO`.C,6BHmD"TPJks-4(W;gcPT[GBMD@(e^kfm10Y>g}Hjw@VBJ&K)t0t8G=i/1uOGd~R
HOHLxXd%"t6XV
-DE?_?F4kR>H52Lr$xDA6N/~&P1muBuk`&-g.CTN;R;pU38jXitJEkd8]
;D/x-H.y_)%5xz_qVV@]51d0@4CoW8fh2FqB;=#
2);0fsP$-Br-rw+)T?K>P)]qYn.F_saIu9S{?kf~_*M$[2e-7Yw$QH^;D(qZx3T^hyRX%X.n)"(P_iY,WkMZffG^S}o/5OHLJE0qn"1-JL%dh_1,EC;O;EYdxpX)ZrOS<is(_[&32=(v:%d(2KTw,r>*H$,/C|pzAq`<gpr8L5^CleJ<KUpuE?209Yd[p3*fT!0tn/op2q=9nSIi%aaAK84f
01eTx*4eLE0gJ#[+%%oR.KgSO"l?{i<aBnUaPkP,m:"Qg0CbX>bt5&3"ieIOJ)^"(oi?TYHoG6)qh<#9+-+f+n5*DKnTU^HfO$N;~xGs=s#OY]e";p!Y84nd(m=.GWS>l]ro6DJ8cftyxse)eV8O&Kkmr"[D8)P>$9!Zxm?m)VS?+o^d_(9%_bxpBZvhT/k]u&#8qaD8y?swcC1X$^:pF@CG[eN6#g}
K_J@"vm/O(:nhT)P"Co8RGBM<jD:q4Kwo48rp]s0Y^K,~=xZp
F)m3Fu;yS!MLTqhl%="TW2+NeR(H=PjTb,u0/@5O=VNEv[j_vdmmgT+U@Eo9l-y;$m?cV@ivFPk`V:JAyQIkxdtG*HaVP#6!]U7lMXVy/5T5YT
&eI)!$xK!Uc7]lm<:76*!f-AZ]M{KYovas%pbT`Hn#/?*2:}qiDFOn.p2AJgqL2I2k/Mi^F=]$d#pqGxhTDeb|0X!;,Xe%Z6q^eQLI-YFi7cdIfhW+#c(BTsX4R1%(3Lg0xxhm?Y0sX4iCe
,h9*lCX<S1HwFF^2T*n+[$[9tQ;ZqlCS:xjXErl6":>0;9Vc<<EZ^AIxkhb)NqeA+z+
NX
]_k@EH_"V`d<qi(>C1(Y;@Y+P8O!I$WEMH3csVq;{wp-&UFO:B-:>:W.TN!BTk9_{U{^sHp
T`}Oi/aqFD!#mNoLET[M8^&bLNwAr*`v&v"_L#W+$]GFGk!J3FID/B:f9l!%&ZcINw:lA$mK?iQ/>CpvNtP)pS?kd*dS/Z]J1k6KUOoZzZQ]6?dxMn;_3]GCWC::!e%^c.a?PhY6C^GxaCx`Ohbh5H:a}j4FLLTIGU&2Vt?_m_q]$K2
Q;H)^(!E<>QD1U.r^)KSd&bDmAmEdP^inH[Q_U}RmH4A5;E/KATBdKC[[J7S;?l;n*hT
>,c]#:)*35GhV08:1yZ,+}#qtB`Jp]#jmpsM9KI/Dk:S,/3=pECenL^xA=.8d<`]Bu
Y[jkF>kc$+6]H`fVl^?m1vuNShpAE0W4~COet:pKYxg3<vj_X8lqN;`a{D~VA&x
et5Q5xGm%i[()ZUT*(:pB?[6JTB+>WEnIS,wSwMmX-xJno9TLhXuoU/9ml9H)C0<k9vLm?0mOD4DS!cf{Y~jeJ7H>EE2Oc&A^^h)cxkKz/5xb2gwWuDL-L8;G)H%WO2+)I~_g47dp6re1>1$F].
?W^29lbsh1GyfxED8ceb^lBPob"l"IPw(1?=Vbs(Bn>>n
upb<.w9E?2-avLmoy[_SBvn-_+G-]mz=(;b3{/OtIY8rTVU45b(9#$J.mY
8T7yUr^$P*V-v8Jt*6X|=(h*,^_A,RJQ>e1p&p!w(([^GS10pw
swVpNsP
-`yYa]MUEFhCNWcyNmYQx??:9n9F-c[^6"
FvvJLzJtC;xs*])"8bk?%_>YSAImB=[gvAvU"}kwpNl&l}x%3l.Q&%6X5i@G82LIs/#KvbUGaY:n/oG`7on4.=Fh@6a=JLb(3P][bj
vW|EH@le`u`QL]<GL_C@Z/0D*IfMZKj_|3pA+Oi!Yt7l|eq)v?+mN5}I"tvJl]7v^^m5:gjBrfUU7)Rq-(xB6S0Ad<~rMq1spd7StD8Q,fXp<Zsm?$,eq]v6U!1J6W&kvZRS|
i-8Qj_Ei(D5w~76rFn2xIaYAgw}hL$bX!(Dw_BjpOTHNCN%D4Hm=FP
XSv!l:418U*wLkm"1br"QS?G#gYNJLb`l>P>(alJ!B*HBNv9c.n-HQ1#-NfSg+2kI*q|=G.y5-AslzD/uQvDOsBA!{fWl5c&>6X+T"jU6yBgySZ?9Ebhk8@j^6apX?J:w2auRpx9&eEa`
$!eoy<^>V>b/.JX7.u&dL7BdkdhmWPWDmZl=T]t$Rekxb02Pd
lFNtt1#VX3P.gpes4xS)_98q=PL;kw0)$Gq4/3<LJW_!)Ex?j[.@P#K_(P=jG8mYN7i|loXMmFR[K30VqPc2FscGr{[<hY_N]jUN=GuARe+rPmOS7OB&f;;CJ+iqUT3_/pekw>#o+(w953b)c8,|#E';case"he":return'+s`/W;zZ+&Hp.Q
7W0Zn9Ciq&J{gC%9xg-#g>QSNzVN9G?|9up;kZs8"[#z0e<}P7dMi^*x70^Lv,bD*M2&-
Y#c
A"/ZmP:,!T@.3%oXu?u#M6%}YYcci=&7hTR8?e,jOp=cg+K6n~BrjcutfY0aYUsANfO&4IHdL%oV`VI[ll>&gIb0oM+,F~#~UHl1(eu~`MmoHJ!CK3[y!Ia8%Q:sA3i,"W5tp63w<KLc#&"eO#QS,.ex@}:PRMRI5UOSVmO!cNN:qE!kv#>$h7$:8[$HB{6>T?&;mwe)4}4}L&hJI*^NGUO1P*FMh$YsEUn69_t5IBf,tBtjB9SfZ5.JD9W+*EeXN<up6+?DQ/ESUu@b-mV!Bl-AiK/"SZ.&i*O;=MM.KW0s+@u7xxb"y}#]*;,qE*6
+*.mLaP68S[rRK1`7H#[C;W*$:t@VL$^FQ)VGcG>F(Dqqs#=uYI+%NpFpo<`uPbf_.`-`DJs=)+C*KK%:
V{sDB3u|$TW72d5Q]_#?MPO)bBBX*sV!FG2PiWT"`"LaWbcOe)
h;/.1e*aF<#b8otZnP)8|
oG,Cgz)DIYpl+gn6^WnjzT4y7b,7}5>1|UK<rXP>WE9H28VpVrp73.L<GGv6e>y!P*[4GwHU@h<TcGt%b>7<^S!Be^iM#9/q]>^U8E$T7.2R;x;6&m?aaX9Gu)k+fS)i!!VgmH2U~%%n"[1"0&q:-i^nMS4YiG]K]${mWd)WqRK12Y+:o9SMaBQ7M)BD-!ygIs%Xqhg<u#ZKW=m@(wg:
L6)1NZ6tML&F,E;>Tzufx{9OfYn"n~.%f!p$kv5@mbGa%7`TL]cO*vT?DP9U2m)=l1/E;QU?EDz(P!/
Z@Q5X/s3z(#22W5aI4^g#bD)LJH$C+TJJ4#z$-.rau=Y%rjCp5sKge&;9Z%MyHpEgrxvHR"r1)X6gs:@iRd$ySk;!35GR,c(*7_6O9I(F3$u%rFKVdrjp^_?0`0c._V$%u^($dB>"n^!"0iA!aT*utkj(5bc&2W^uon%N~xA;W2kYBL+,BkcT%Uk
(%c5
GiRSE}lx]
Qj0`:*Ve$=N/XgC.!30Ou8^YI?nMob)a`-h}%E!^ZCV&D>yAXfQUMD9_wVJq`5nG"IF.>4>&iPmZZWk@ol.IHb_BLki4pCJTIhSWB:/IYq";o*N:i%3WLX0;_"+;#6:z.#Q7+,OYSc;$le8G=/j&E#a4W"F0sx)cU$y(%is%[6,j?<kobwbcV=(Y>[_[+GCLuY87-^!r9;?%WX
[?_TI7u,f+HoT4Ia%:HUCoQ=lZBDex5)f(!+!J0GD6]E3b@==8
JI9G%DQ]+SVmeNtKgWCI+3@6KT37"?3j$G&vO?DY"GU-@X8D?E5f/5jv^ENvNHMl38][OtI@w9#^p;0uTnl05l=JV2
Q!Oi2QH@XlKIBPJUj+U/_r&e}ggDK#+@(v2jk"H@9
m_Pe+>BEvu>]*#iAqi{v4&d#q89`NYua[u6bLTK-i0EheHg(]Y5WYlK+i.)!-ALuARTi)"
5P*qx8YXSh.R[nSPHdT#Hj-}]X6A&bn,ZVs_R5T$$|Zt##)Bs|_9^=IO-Ip_Q7dTBC:B2<EAuiM/_PO:,,Ln<RO%w2nD"_b#pS@UQoqdT&[j+vA)kx3-h0:
f~iXsxT:h?h^iIm(/
[-V5(VptlE;hL4+gsIs"U8F?=qvIfB#
Q]@?KGV@sfG@
Je"LBwV#k>~T9;71G[[u{&Y<;G%,f]HO[#XTO+NUB9YfXn~
rc;H`tcBm;scX!e09_y^lKh/#K0?A(|:JtjYl=CSFp7tTIkYP%
16VV={xMS/H}rc4`IO6g]yyxD3ruq],Bh2Ztul*!?Qb!xgl<OZ>bUO>E](=A_g,g.|a$Gu8/!8=4iI;rjwcuybTX4
eI4A:Yi%1;=[_XW>]?[(jtU#c_%]QB<k]5%@9b+>fN/El&mRn)XTJ+(`2KtWx|3,o#>=G}7wedTbbMa>.p3M]nm
YgEV2Mm<Z(c:lI<P:TQmD$q/t-6Lb)28AlKHeQA[9~MXhqKPH&Ax<N.hBP$Lkv.bOI:6@,I^a2;;.+vpJXp_=(iQcf/|REkCS&Tdke_V(w5paQgWifJ)>[8xEGPonZU^@Hr&n50viql
IU1FkD%jXP-tZaP,m+
<JCwO7Jwnkn(w.{/)r{vuWWeI5^)]Bc$_9`N`BY2l^`l<MlSa8ig+aJy*1e`.n6&%Ww*QmrIwp3=YsOe<V8/40qk#a{hVF7
z^lULbyd]J<<$:"%0=m:c.{Qplc2uV}Z]Bt?t!zeb*O4aO1e1Lxv>&Nh9eJ7-u(k`(%FsD+TP`6;uiu-^U"fiuxx80o*#e43b_"lb!l3u&CDbW8"?J-hem(]cULaa!xDG4.PBiTK=fUkz+&A}:Eh~fpS32}.;@ap3er`Ke
1_qeLN7_0p*7n!rmt`iR8IDlp,YwyCsLJ7%zahO|R6`V:urdHrO`oZ!Uc4>c?.q?4Z+wLorU5X_JHoDuO}T~E%A:_ziyE;+jZ~)h5}];F>I{a4C~i2BVgZ#13GVx0ABn%^jNkiGHT7pIXqH;?8gxh]BkW`G%)Dj+jC5ZD*yH2R';case"ar":return'"c0@iapp=)Rv}_%0m#+1/dL;|r<82h1q7e$+m&O9t1OVKcu(Wd1*,Sy5MO^e_*8V5H>A|>0ba@6iXTDP1lRy}_P?|[X?/bLGl$zqY_fby_3Wy:Bv`Y^`WTkU
fCujDeu@K>Q{5@<!#EJiUTV"a~`2A7w|$FiRF"rar`e15kTtj2qJ0ITtL[b]pGNGWH0q=G3XX,wtH(yIx<=(J`@>l$d{H9yds#)v=:NIBX/0@hpZ9QI&7-=s1(R_EbZ.os`wanW+i5
|?(3NAIw
QTH]V4uAwwt:ZCTql&/q0~1fKT)LUuBLV"38LldJ4rG~M^F%L2&$_Q.1Fg"ZROX|@"=DkwXBVE$F8EuT!Mlo?{A8f~Wbvz8/<E<X<K-k2ADr8s3r[vV
E]b|t0<n$M2JCHnA
T4njqc#qJ6G$#i6gq`R=5AL?V0H(A`mS@<i%&152|6X=yhy!|48o
?s]w4T+sk{cW<6X|=X
C!Fs9Q^+9Y=*zW:kYr==neKDf0W%$]rJ
:VSjF9K(^EC<GnIXprPk6NEQpm^K6#+[bPA@-EMTX~f8jdBsOrcysjsP4cqVJq0P+XWm7pE!Y}c/+Ghy_jFb`}NW@@PqmzLSfrg:fOSsqbN4QypTni:15A4gDT1}wHT>Zum,JuEsBBpb&5kN4QC*cA<nKQkCi2.fyt6eCfnTc7qQe,t#NB+V
_B;R.!gsjDKWA;,bXCh7M.sv])2s$4W/KoQYXW^>gx)ZrLqyJ7ct-_Fpe@tJFfPjW_%-ps|!}!sn"DX*gZ73_ZTJvV6,57B^Ds%$T?quNGsOe*be+bw[T=}%=$waDI!+Dat3B={i{XGeZ;z?Xm/fFq
6ss:?m@`+C)0TSv$o
vtc=8@bZSMMD!zT$*<:;K&P?R#SPZN
k:Hh(;l;xC7lg76S*0tI).F
t
<w$WH2[(%qSAg(O%!Iyxzmtm=C;O<!d)wh&ipcHqS:rZhsu,0"4ReV`<d"YB8@IB
T/A08fj}n0%
q/;gZ3lzHx_#.,_,o.,*R"(mRaW)WhO6iwpW1d,VyLX3LEAwtadF9Ft.%ht`FP5iwRL/H~04.:v)e7aP!G%9Ui+LlJ7]Qx6e(D5Kp?s];>P#-Tg(ojMtw%9jAIA>:sNa*T)Ut*`YX=soJ=KAiMHrS^UMmfFxC"qr52XIf
[;2s&xc)nR:j*PD,4otSqv*5ii+#":C/=/ruHl^_]3
cY]hRf6dzPCfeaj//UAS}G"CVdCThgp9X656M.mgxkLe-MZsU<*K06f%q[^OIHXkkaRV8X%vlcV<h*KWTG]%4&N,nUo,7wGt?vhq3>>hK"9JJdXwm>;rKT0N+!#cCc|kTcoVXX=!^fr0_4{HI!p2Y&%UGE8.l>8(n"+Y4w"."]u;]R"hIEpz(83"5[#"poAn7,9![8&f1Su8}^fE)x3y>,AqaDr,2m5baxlf)w
BC%WGKR]z"q2bjk1<&.dbC[~1`=wSF9&Ge$VE!NLE%qwq?p5G97%mxGR)666Q7d`]`#<3&ORZ71zN-l]w>
C,PLh62/(BiP+lB/%7s=i%#CRd_h{&iZ^<x.")NRCSqblw<vOHx+`dcwh(@=m(=noPD=/5bnH%:lYKAXalZ$vhGAq&vWn*
[u:FKnAb&L]{f.5@+58:WS2Q:;=1u;fCNxW1#<wSl7]T@WYof>L:EWo@GLm%i;"+qdOu8#.WUo#LYufo5qGjRz.u9/Nd8.Ke"y")C)?*it)+yc1>W*9Z,PgqU9AlRE]W:862>2EVQ+<CiG>PK1ElEzj,F,ds;23/Nmd7z)Z}cb#_20Sd.GX{I@df3e)kIF`d1Oe@,_9AHs3`%8d1,SV8/KFvVYYP<$<fuIxJ`?0fHyDDX*fKGSc?;_7t(%Z|eD^L%!)/n$^T&MsdHa!3N>0wS0d/N1ZPsX!Z7DmAfWK.@.EZEe-F
l5a<.?{=dY6
h=@:LqA-0Ebadj"24RSY)m3R"-GCh-1sX
Jqv:{g7>d@~fEd*!%=Z4
I60W`$by(8uCdED-KL+}A-j;:!v$83o5TmB&n%,!8-m7ao5hM5<D>*agb#t"aO19>Z]lbUQ[id%JMgA5w)HpN%;hKY*OCAPKp*KwnM;eOq[`mukL%@u}.D48:-$w?pne6,V.gX"EC)NG]Y10u1T@Sw_L)%A1r2X4(vXI
PJT14J/3y^(8&GVeQG?vxp.6Xn8sN(9[H6Q<b3"ST2L6!e]#
$a`$M)ntAbX8#)93`.G,9A[xHC[PQ(^rZ7<#"4xO%E.RbV*<>$]$ihnAHP>kVxv`Kq5#(cyc)lUzQsRnP0q6nv>*#4%c+k.gF8V%vQW>J#n;143:JhrVT3ShEQ=p7[r"^sp34X<><V@cSG:Zx}A2DvAae
jFL_i9S;Ui?</ik
l7Xs"ZPYM;v~aq]cQaxm9*QF!s>+Q(%|?Lq]10@.:M%_KmqypUAEjTsF:V+UGge~fQyR4*xIy8-xw;y(V4&=.xr:<^Ls=]*C+?[ng;YdWvo_[-K{k1F^Qvhuk3[8UoC9[a1WLm>SXP_]iij"t:kuoms&%}/+bO[b0>:

[N|35G`?X4B-A
tDavN.Re,A
0j^Qs
y=svoeCs$AH/]*^d]nM*a)6E6<)fH".g=cqy;"s]g9lU$|SSa08{"kR]t>u|Q6_%T_y$JCfk`qo;#Mr9?X.9%.8p2]PdF,_s@v?0X;euP?1QSA#yEURqaX)2bbtfstdnlJMWQ-Gw0a,6GFdt:1n}3[7#:C+`7v)i>QrcR0_|0Y^>]lY<l5C^xT-6y8dP
yJe<ktT#k$~<#/nK;D7>
++ZUEwCBoOKKr%RSrNliyF%A6^:.&iJ?#q3Gq17+Q>h.2t.w8TxvOT:%PUImvTl4<.%r>7y91"3Z_RLP5e_[<loy
r"i"lw)J*R[[?64dwC8GQ9&c1a,B>O1G2ynDF#bH~xK7+TVX
?3%qCfD@)##`8q!Jh~)Q)[iz)JE>*eXk_}Q8Ku-$h/y*Z.2QKjUIH1Zb3}m&hYNoA#NhCov8=QsmhE
Jx
8zv:vY>$DVD|mNI.lspo^Xf?B`7*>Av{gN<7!c4?QcBF/;CjU|LgOO7&!MKJrP+~hxCS`:n]c[7!:XbQZ@H,n]Vreds,HFwaI:"F<w[USb(+Yier/q#z[{@"]D5AG+#jHYHLvoS`TPZY#W#I_nme(IPR.BlSr)/f(yEoh>5
*9MF])oP!VJ;(E:(--=],qyZaw(WxiR+/]]IHU]JK<8<@1I1T}EgP8Z}BgY6l6SnLCi-g)LSrOdYGF;<up)U2LCGx#q2E;:I9"K$Kvw{y|:ra(.5gJ<=,-CgVO%?6,4cCgj|siOgBs<>B)u-Z&:
]=I.jjeCHHJ51~ChP,1,qXw#w><tB_#ecSc,cq#)9@QZ?AgVb,+$Y)6sGnR.+sF(jT_>S}jK+9[r]E?b--q=5{G+bW0V]!>qb8OziI_FY}wu+5lL!-iIT~O0k%
(>AxW!pmRZ9';case"fa":return')s`;:h%Z*hoq40r?w/b.`?N_BAs&!4+M$6RVf1x__:L>(JM8:7Ix2t~K>tM$1Q
6D3@.X?[`w1a7N-&w>"=%bv{HO]GbTy@7zjq6Gk_c<Fi@%5CMZUPhyB`B-H,2Bs!yA`ww"
|;lmxmLMmf8^LCX!gKj&k1#b0T!Ao]T(g?c:yKDR@?6;vOI77k^ypt>$[BWy;mt3ccC_vdsvPgqC<q"t2P/bTR3r."rqC@eaSJ?+)(
xX>*M`M^g"Ro)s6GcR!0ZE:+teB0(e5
c$NXbcjYPeaCl*!GL21-,_H([:xV0}d$d~-gHrr(rLf|8y9REt5T0OZyno*2JTO):EbrPC=S+KBc%EU$dl=l[|#g*/GMclGHf$U>TB-Z@Py*JrXi
}YF$[&T0$$2
I[-)K),C8Ol){^+=Eq7w#hH"WEs-/
v*hhYZZ>U:Z62/J$.ZGZ>N/*ZF}TIDmM!1ZC#*k1zLJ0DonblL0Dm>4-H7__(R0k4u"ul<Z/MMN^ytBqvL"]S)49ieX
%:D20U7:#$^mA9!Y%V;t==|Aq>N
z9b6<$EX(0n-OZfXXC:G|@A3v(sP/Ti+D<Vky[j$;@1.Wl;#NqXnyOMw)7!>uWiSx]QbU+VR3k<sWT&r5s=;*5>_ZAy7`7<@g32k.X_2N++J@Fmn.,TH<n6(5alW,b*J<`/8sN1jBYFkZpIUcczQQ<<Svq,Fp/Z.Ak7`s2LA{OgbS-[6W*,`h)JEEZ?oFBcLH*83!%Vo4A`4vpvMR9hmC,t15j>Y1+ctBT!xqXxsPX2.,&[p"FgesaQ.:X|]!6f<!$F)j!9ZvJAR9Ov/Yu&/^L2nG#J;:Hb&fQO%8Q6C_3Nc1FCy!n;(w@*edOHz!0!*-3%/m%Z[57g^|QhgD%&B
tfKtH:pdk4)"O%rVmd[fEAO
ygBnhHu62O^s&h]KJ
"=iKkMWz"MaYY;:W<}KNvC;5jm0"`Xd7OVu_ZU
&QxEgrgkt1n>loQtKPPnykRw<v!*5[{xl4e?0A6d2i8=?w8.rF62>#*OUSW;1>x.LQ~m^*v]l+%(g*f5OO7V4BNw?Vyqt&/JF$Yt+AH>Urqej>NPw:/=_:Z,ZB$)65HDHwfbx`4a4V
+@h}NVD[tnJO%}Qp-f;q*>f1xkec)uLg6$/;pfAy*/^WDK_O$=#"dLw4ZXhsM/0=Y}hR?Y?76?:*nOfGND6-V)i9cv?^<GiUDY]pN:Kaew0~>,OPcqQ1?"N^EJUz6Ic4Zn_Ai(4x?^+:w1O-UZnIf+CU#dCv(6O_rFgdpbBCTe$|f8Pl]"jvr@?Dw[sYFqM@:}?STT$0hiMZqOW-m+F"fc8-5wd6K(CL@)(aSaxBCpKI8,tp1^UOjH!eEtA(eN[(+$?)7gp4T5&CKx-9b>CuF_EKK0g*9p8RsNOJ+%&(A]2yfX+=a}a3qumFeIWJhL6=tb$Yq.OZN*UR_;())j?M>302cU1fd0f~UMshX@[S*@?,mvNKud;sX@.CT$9`p2RB/NpqW;(0N^AIj^V,<nwuRs&fdrp.,LvRU`ZDSwf:e_;(;7H^"]hUKYebeOVEGzn)y
GIR/+/afUPrV0F@*(ti|:XPqT~5G]h(9Ey[TUFY{il2*EQOx!s"r1+5W9eIMAw;MK_,!i8?39^yb
5^Lb-M.3AP3`E4/#"krx~0[K>>@(@p%bcIZCMDEcz85guP<0k><"w-)Ue"W*gT*rFT_hN8#@`-X:.i*vC
CE9K5!WHA^^7Wf(:JiYeY?>VQ#W!tU0GdfPZmsE%!>
gF"nTXC,lE&2f)QdIM#Ay?^7X%9o$u0S=OliT51iaiduJ=QGdRN-cwYW]=As.VA1]n<^6-YM1a3-({t&7{3

oN.HxcQ$u8c/p)[G1biV<p
:J_@1Y&nH0@|!lb
Fy<S"%$F3Q5Ew"bG0jG=]`lbDzUcDi`ZoJ:.KoE[;}+re16yuj40)Z;[>TH1E7&jbJ:)81hLHbZq@jZ8l4T7>Mp^<Wft=GQp;KF_3t#*[B,/bj20w-_Vf#unUN:W
cIvP=ay&dSMGGqUSAxgTfrWUjy
g!-&aAkVG5"(&mmkAH
|fTg,hTNV8I9-d/9$i.C]gzEgj^.TQZ=w,Zx%)"HYudlt;YU_fSn4*BvLAM[f-mwuTDn=RW#9TR@Isx
j[Fr3*`NhWbRe<QDbq8jYGDArK0,d##lnHY_;3CM)#.O&_bE8]raDwBGBC|R<"0()Y^Z!:UXW%Vy])(;Do6X}_!]qpAcmEj%Nti^F%R41``D6yL.4C1
/5@j@$eFwko"_!Z)@KSASk90pkNWGi*&-Q13Wc=leqO!)RaOY$X`d=bNRmS_RyXMlgB
b(A<-i3&I>Yp0mlWF"ND!/BfE+,G:ogquRzOi4&h?5X2rFlv7&DYJ+HPeFlSZ?JJ%d:1@"c&1G!=mECLTLcm*Z{f1Q;z"=U1w"eNA(oQs5tCB9X/+.87:kwvs`3EQ$TUG>{],RX2~9XG7BmR0DY_(QZArm5hE*tRtV^<qOl;DD<P2Hn>g>8cxrdT~_`M8XN0d%%hJc=m)`o:`Qh(v:7DpT,e;v^UZ#+CD!rr-]iqs[!9D+YVq)B>K:/yg=r3Xk5lZ`b#AEVv<sOrd9dW2=_3u;@O5vV0EYxXEld!7w{:t0D*3(FRVVjV_2x*V?eZU
_OQ=-_Q_#>cZ#YZ=k(0(U5<!yqe&1dN(xPEV^V9?k1pIi.|r4Doi0`ayw#3$.D(C^W+eHY&:Z$d#E';case"hi":return'%c(KjbOZY-[xe9CW|29KZIj-SEb4gq/xt)R)bOanR*W9gJTex4jOyZ%(4QoP,o8YRxvR9BWn?]];F@c4*VHS2?Sb=m9^[E%]d
a;Ak|kEZ

s0g(OhivLQc9nnby#eEn~CPz(9qo~UE@fyR;b]PFekfEh@4Y,=-d`O8wpIMiGw%^u*2[tlKteIbl<
d2g_#66ak.v##Mqb,<9"
>$
_2We:%CXoZXSzAiPaBcy1cM>pGt`aq/=#Sav-N@o^P7+z[&:(`HK&@
.Kl(unT2
wKiYbeB(k!?0p/,-GLx6<6w"n:*Ve7C3Oy*"k^("sFy_0m>?TQfi$HxB^8RZr*^P*w#*^Gr2T>ymj.`g^-Y[4<H)V7,h
Q:pe9l"y<#xknsxgcF/zAd7-g<>0aN*Vp+SZC58_l.)PK0*D-=N?I]<:#<3DXXyNA`#z0]Ax8_x0u%.B$b<~eS!4C0=G<mUhfLNTSSB.a}3&6ixtP%b"/Y!6)O^&P*-W?+5LSsu<EA4E>Vd7w]?j
T2ZfAd"(3k:.S=zMC1#:u(4w2L~!j.0mlD)CYQu
?rhd!S49+e|hO_c8]Yj^aGNd9h7)Bs;)zG}6(y#UR$SMS?/6SIhGqR!2r[F&rhfwU!Jq12=rRCo8|`z,*;NqVG)UNper1eAu:R/D8FoJd0SBw3C.r3{*d*ZVGg0em(oN
d@wY8]x!>%KXrd=cIDb,b2J%j(a$kOe#@
&rhb4fz$R`"oqd_)xJqpdc>)![Jj>[QOQ(T_Y^oFEZRc!o.0>KyzKd@&)J1Vu2h4A)kn_}hi$LmilD6
o?p^owPF+l;nX+X|A7`mWw.~+upSx!K@sB8*kOF:?6&tM34#?@__Rcv)#ZVKT|Qqg3HCtPB&ruw!f!i1eGQCk<wQvNd4!j*k>A$*=G.SP`e3J.1j_|"e:(pLx8Hf^~]4tHeFm>0::4AzN6!hd}ZO8%EhbmO
;W]y6{+bq`kJWHmAOqAPY6n?#Rgxp1GU6_n7DYTxrKgNYKo4@Q3d&I.^*X8R^~%;1R%@_zm^w],-gI)~&JONVmH4d5YmA@%:YXF+7~*E?1X]&M37UMHhHsR5uXOk*{->J;8R#DfN"T9/(]mW5EG47T554fCC5~eB]Uj/d4yW2LZ6yWW<eLd+R7?}8k%V8EO-kqe,EyDPNf7Nyz>*8,s
is8BTP:4`m1p3e.95?36nEbjea;Q5FVC<+bsrIKI[)u&#U3$cFlFXEH&fyt^9kEcb{2cP0xHP^_ZLe*/9"Us,?$vo@@0"%&B2d"3XimGfp;`_%8j0]EHpc1W8jkUR37_/*x%$<_],dQlGa/";yuEp|$(B}czm*o35[;fgx;Rf0@:595a(D
<_egf!DaxF#Oix.GL&`r[t2-tbZW/1DwJ*>1(!e:j=Y?oPNSTtl%XVxCx7^Ntrst<5[tth6vn;tML(T
-=3-]JJMcggqe:Znec;c9LEsU3-mnc5m+
,:&SS"+]~.n[P!~7$B+j:B&:L^>/2amN@(qyqh.Xm*qDgQk*sBKG~PIdo/]x]fY#1%rc(D};`V)e0,Pi&+_6>=L&I@$,2tdK]D_!9f!"ZEi$Yb)-z/3Y&&Yml.g]Em%6-U%!YfgWiCij
0+N0F:>y/y/o!B,u0P"M&MTClH<A#F%XelD}dB_hH3+H8WKsqz&zbm;6)p%~e/6@9-WO&LDM(.8#oAM:K>TnQ?er8oE8T`2BFhphVive``PN2EONdO(=yJhojU3F&[3M[FxGoGO(q=fG)T*vREG[C<
wFll@0SVSF&FkuuqOrMq
iVw1r}qr2qcsNsi2ltsl(?d9[QN
GQYh
NtMBz/jQxxVL5PDTNEjVf<FjZQ]m$A&ayH/Y|?)GUS=edU00i-;n5Id+[1hgrv2]cly<%gr`>UQw,vFFwSZWS9*a+U
8s+-R-PQdBYEQ91kYXPR]!$Zns
>x6@Q^ogh-mX$5LuQ-vZ&emf!O@=Dp9HUy-]C75X+:F.=j2<N@9u5bRauf@sEHz5Ej_qqvVE1GO#:pG<%I
Zm_xB_5ay/]Aa^$ZYv.Y7dgA*AUM]KrT
hTjP{?^FW#5LDtC?*iel}x,=n?q5|&UgM2#W#_%!vnm.Z,r/gv>OW>_>4Kr.|p`lUMtXM(--V%%HJC`ac*]v+q)E<m-@/,hG1X
(_^e>+F.-I1A!jNOc>rE
2r+DkeYHk?(.!4>+n3#qgIY*gWeY(9s%HSqJFPMxn+q7a#B>82zh,TIFt8h--V:d|1m!nT;e#.d.FFC]IM<R[k#r*j])B
q;F.^K4m)A<[(#22Rk!Fx`1BLiWOuiypmgz"[At>?@%+.t`0Pi[)H"`oI+0M|kcJXC,w
>SJX&/X0<w8nlj2JD@Tb*2Sk-4U`<j)%7A>`WZJRr
4ZC[b*Ry1`C6%{#VGHxy0{0G4aZ"3$.;CRf^%Jk9bBHAkvR{Cv"L^NqWJ-hzPyc5QV;V[l]F)KQ,Z"a_y3GF3G1vk)&EJ(v%G?lP_0*`Cgcb
)?*w80z^nS^?]$>a!e"%6;&L(#TLkb(_Ef(w**c4sf`q1jm&$[pywEMD3d2-Lk
;Cp2Ag`rp)Uz/J%l^<#ZC`*B-(R_b:r_oJ>,oiuuR|jsW>IJ;/luFQ`v`H4oAoI8UChUR(/y(`P>/</}Z
bs%!x.vF`>AzEM<Q2J$uD_s][;>a=z.kbO
,GTiPfWnlQoPBShP<WrT:cL8.D*x9Ps`M-AaxB=Wh/Iks0Pr(YfH+Mkqc_hHKRQ$B_}f9U+G-4CYE?k]Eo9d5!?L$Lv(q4|LM."!ypc*>n=3vEz*7eTo-ooYE3=d[^}1*<(uax(O!4z3Ak}Jvhex4&(@:Re2~N]c>shp@CImM<vtYc&h/EI>GPk4Y[Ug{CtJVX]T$*RXB`+oe"Bi`-(xvn|HZ&DOdsRCFG(2IO%L`fWjdsyCif?2UP0y6*IAc[h<<v,Vh06B
pH%*DdAh/?
#ymHzJm6ju9bR4;hbE:/ckE)}%0?JMx4WIRThy-km%G<P6`YRGMLj101;gziR1U
xmri;=q4=?6hGj-EqUI_HQim_51f@Tm:GM
b3kth:Kc(v4~Y,j:D2g9t>5Ny$XH#x&H`HCOI[y#3`jUvwf{FeGaFOo(<t=>:uG+i0V4
W`bsE!}g1V3=Hj[&xD.xh-:k]l+yc.Xfy)nHjf*2%,`a[M#C<(c/}nyrBU-!N^/WyR0_J9*uU_Moapp4R+[[NY=*tU(PqPuFq2=@jp_nU*^&WQ+
|Q)=:R>[sTPLBe%YM3]n3G6r0dT>]`]euh!6ijO:P<XufEp(3qW71rs.Ca%0W$?s":Ofc:On@9Cc<g(SlDt4$4{Tep|@eR|G%E8!qQ["h-1bS!:;&-uCc+gn2=@l">RE",n)O+Hqi`t4|V~_U]9=xRk#0P?K^QA(>XK
EwDu/F),XoiGR&zICs22H8y">GNDTdLr}DbSI*MCcNf`wapdj_=II%]VNv
1ion7[GoM}ITB%69!0kHX[#6lr0Q46!uJ/];V:0@<<&S.5Rocaf&#M7p1tM
U<HD/3)Y3Yk;E)h!EV[tI&.lAHg.AgTE^5u@i^(WC1&_pqxbixYSBT+0f&Dy2bIEs,1:_n,3O^#9Q3y!Ih6X#=Ofuc]gVmV`PQ?w/-!&Sy_C)VR3ZUhq-UN+e.4%
Ssv2!w2K8M+MgvAf-t=j,Wh:I2Gr3%QBoBUs`4d:)>U+{!*xg@hmlM+y6uBWo@C?{WS]?,o
<E!$TvC[~EzWOX$s}]^$|y+2l5E0WE[AiPoakVTnz&hcb&;!FroV6,YMx7Y48M*Eimb)Pg&Lm%f
pK`Q4py;"C|%4olub%A+Z!/`UER026&U0,?@T^GJg/-F6b=L
6n-0*zxz_J^
sEv3*[pHpTu*%gyMa.KTs?:)[Ne
Nk.DMQek#fp`W
;a[gO&_Y/*d%4x-p8t]yjg)WwO/dXSvX!^uZAcHX]BBxudyFdH';case"bn":return'#s`KrbSWb.C,gSia@E;3nXp&+RHebgWHttxQ!W$o2n8r>+2*WgDEM0|de^X&k
o8uUpPh@Pg:D@qf(O)bC{0n_hl<Qkc"ufFed#Cdk@]$xXvRvIY%HZST2)5)&EH<
mM=L:[C=*5&`i]h<]p~4-w4%^Up#|30n?e=H<xMX9SbWa`xyn&`
wyV_<Q5O(p)nI>
G:Lc)?<9Zh,yV8ba_(uyBTu)@?cRe&fWW*EBXr%o;nU2gvc{
L[tYN)_nT;jhG"?P5q>7lBI4sjp>$F~=y";p:dX8=F[itpPVaxks@uB?dT>2"fwpTX)D4KvIF`h!]V,O~kVTAu_$5%p7:NKQ]H{<1](Eo]R3x+^4aL<C}W&kcyEmaaWu2^03}s*c33$a1tCO}``<(S,*thUPZE[Q%C:vjQA.P#|o5$TxF2%Ps[k1^E(8SE]1
4CJFM3N8jN:EuQ#rLHt>Lh;+?=2njOkjjZ:TVp[3(NW0_^D#oE4,]=$N3)PCV$iw<J[]K.YwLe<3`"D)K1Xs;Wdirg+}.{r2_tA[5tf
S1R,^pj@KUnLq7WEcu46=
*4b~/S8T8d`{Cl8:Fs`>BY
li:&;y$mT+Pka4T"}lNeIsGDQ[=WUv^"{%pd5^L,SwFTSdfOb93NEiq4jAqSJ:1tY^Gox-#FkdG$xu
)KP>@95q$0^v#"fn8KG?:iP.vOeAea22VE7?FS;U$`AaY#?17r"tAQ>}D8HVb|`t"|RKj<4|N{"7-:3)e#28
>$9G^$Qob/DmM/cZdaUpK"]9X$[attfdT$+)<5Re~D9>p0r=iJ@E5%LL}m
<QJ[bOrsT%ah:86;;b^-n^-K]atii,O0TcFrB6289x/DVCL<#^hxRG4Yhm^{
MO<k+:0j!CTVP),PnOb$=,Aj[]^8!DNmlMp!{5=%q5S+KOFW3hrp!d8R[X{6lOQq2HfkTk
dfd;wiD5i376IvF2t9o#,}lf$T]JkT%-J-cE.=O6,|?/t*#NR"q]Cc0t+&M{]Cm:uF2BQ|xliJPTawK8cJd
TYZ4mdxH>0unWvxhiJTdi_
m%V`$S-(LZ/kWYf$#PLhA(S/jXaQ_@%_SuTQ{08eprnuih-*Cfa$.QN<t)xCwh`Rf)I.a<7m*9^pP--wic@r9ThQvM+6%@n1;d<2y4qT0L{sc<K]mv)4BaV6b0p1f(S5{in^OUJ7zIY%[ZRDLpB5iivp%->LRb+euMpIvz&<KC{h)TGMc><W8/0R0Ua_naEEw(Zx2!DaT+s1D-RckWgwd/u:U:+n(R,Z%,.?l)x)Lc^r!x`Y,:{[`$QR7g(diEi*|n~>l3KM$/].;21=oOT@1i=[&?$WUI!LPyBh3sbGa1`:cGM$(R!y:D9TePy]cB^f2%I;Wown!8777,.F?5aMr
}Z_FM/a="C6?`df9kE[LJ*<lpy$aN#w+Tnw`H&uK*&/PbxeP|uLAUj$pME`nIQ2d{x0C,,LYLRhJxl&o<Q48R^O*w05#@bb;U#Y1B.YQXHur7/|.&.#XDd(RQ?URB?oBI;Y])7Y<qfS#CN,oJYg)DlPE,M8sTqOr%f5x#Pz@u#O/l<Y(AxqWF^u]5ZpuYB$B5u
/Oi{?{9^nQyq=PQX[s2_q`^fXKR>x;ph,2s<Q8.Q<PD=P3FmEq?2^P;C@ns8A5G[(SpNYUM$$G;uJA0y1#UuYu,r;:i>HdYnJ(9B3h1R<,cFkbtM@YM|g.)s1nD)ABYeH_pHGM[8=1<w(s7rYKZjKvIW<#XHBQ4^JL=`nTYyAk>f^Whv3Cltv%QKq]Q,i@]`Y9x(;N0P2
d2djm9xlu_y{Xt.VmE;g>rt
"vOU/74n1l>#*
#l
8=c12nl%or(Y5@
&)&z01`0Oz"Gd:?xQAqpD8Rb
%plP&ad3tUe*`?%+C
<35h^7t9JQltuE
sWi|x6QPS!w1Lht,ZX_x`h5r
X"FQrL`NzdXI_A59K;FTQJ-)I"|Yh*SV7gZ:&*cVhoxd@ORxCov)ti:Q4q(6a.aS3$2(BIvDZ<*s_,)0TQ+h?E?bGVF]oh*Y4V
a
__fVNOFOwMXE`>@sR=sm4e#38ouJqs3uRrQ<[R47
n@lV8sQS^,
Zbn8*87,i
2Q%+gNnH%0&bQ0KiSA@^qxbSP$0]/
*/rU>E0bn9IUoW$#Fcf$p{@G^noh!OMm,~={A#hajZO,w<N2.ojXHfr4$,LohfiEQScA9>m/HfMY(N7%Xrn:Yl^uRy>7cUm:/lSnR--PgRd0cz>XrCQf3Qs:mBPd%Y.}L>!Sfs
IQP
T?(Q.^op#K3]d7].XU>OZjolj:+[=-TcBms!:y+;y^0Ohxv_S#Tmi*GN*_fCvQ`NTePrh<`?Eb#$65?(SL`OIZj@B.D*KVqJTq5o9x?EZLFh%jH.b?ChhM_S"h*B
S[N321W|%Lj~Y8fqCWI:A"1GhW
e6pEI`vBnEu#9TDg,RA0h]fnUv:2e^:ao"U6h9)nc*9vo9S_ktf
3:k9sB>T(S71QTj67Ups!=7[ft<[}9=A<;iH4#SxMA:
WtiM$u@F%v)Kc+VZr,b1rbwUQHP[^"n-{)(5-_6@jTG5+WedJeDsfu<O$0]#RM@+d>o
d_d%OMuLN=)7$9-@,Kw)EsejpC5wF$fha^:C-7_i)+mLj44i`t*/ygs>%=G^J,*.gC4fYF^eHt+]tpwCS</j7p>9uU1]#m}
4V<bRn~2T*AO:fvYR#.F?!cBldGW?A%?`rf6?7x^n;<#>;2Rs=7!8Ah[%$]v2%(Y(p!]xj-qo<^aOx3=x:$p:0

E9N2qk?)^JR%!;aZG:m:Bg9&.c>p-aXJy]S7acr&yhEg7d]K9BW-n[8+FG8y57-%k4+#7Ej!|0;G,
{U%?Dx}9G6LEjtKM(mTO>:G`T:Dl4wvBSnJr[6NZns&gTsA)A;7;dK8hyU7R)Ns?^f{^!5Y6|EPj:+OG@.&OaZOte[!a}Obu)JK9%$JHqa(Q9&GRBE+[@Mm;hdCg/W|@[[.1-^v<Ma7lM0X:2C8V*c?Q1m|iN87Mdj:Zd
~j|onFF5j%ONWrbiODa:!QSJ
T9yPCHb}fb2W@D?$>@#bfOWY=F=[ND:up94Ixb,k]!B/c*N@==k^5^"^%
98n0TRp$j7<)1vIuFWS9CUJslcpEt}aHYNks18eY:Ci|6e6mNe!sN|PbeK^hK#e]>xyRw%JPQ1c{Y?Zo<3^akg)NAnh^)a9+kQtv&q5(?S_q2"X^4a<1*F6.S4;IF8#X[]w_6+WzI+M}+o7nS?D(?rHv<MWiIp")$.H$[`IS8~GCAuHeZm:K0H5(TX+X>jU`3qLq1|QREF.$Ko9S(LL&DAbpRd`)!h*!Q]Nkw>0{0PmjE6
fSn$4/@RrP56&X6tq7Agn6FM8+Fj]XV!{IYc|GE@@)n!M_aA;AO`8<m%[I<jq9PoEWc6^(4+8N9!6Q%G}c
,jX([M#aCTM=/@6B!&KUQ:]st8=%Bt!ey?OBiAQe:Sj03x6}&*TQbL:O/nuvFRH&Xms)@#3=nZIy$nd2]IgB%mNI#bOBGYwr6Uxq<1V9q_s];/?iv
$?c/x~>Trt/`(0,B48DVPT]n`A`8_hao?/>to0dmD,;r2~;^U?mVi{ekm`H[%EEA]+0
K,g$lD^T-]Oxm|;Y"ts#Wz.IBZX8
jK[XpyE[|;N*3hx3|Gn=iwUtXs8Q0nJb5A1`H`z
tR3e1o$AFY|>XlP47?"QiW5Q_t{-Bf=,7G![[=1O;>X:n/N
:Qs.U*z;~N<.7m|IDrM3]4g<lRIL!Vf$kvS]!^-amd33!Eb5*tv';case"ta":return'$s`V3aM+N%greta4X(5(Dx2db8B#RnR"^NQqr^6B)>.;m-,B.-h?*%4@S_nj^)>UF1M9XER5CG8d!GzWm#R-^ngS.16ubpJc<w0uzw.APm
cBLKXc7YBoa.^0R/bRocH34PDvu:Ryp}s0:CX@]2Jt)Na>^B:M2/#6w?#@.uoHb9e:C67nEnOf*hH|PoVLgA#XiqW{eh^#UyxBe4,.q)VK%NtU]/K7vz7C67O3s25|Pb:01/yE+Tl+_Vx"(J2m-WhX%RfMfgA
+jtJ.}%&H&$yH-9|iFm&V.yg$SU
pu0]Nkku&VrDEx[gn#X=kPN)XtuYW[GQmCm*,=MK82fQfEu"ZJfkHQ5dVjXqmAX8`B7-S{.6kyN^_
"xj3Zo-#`nG2Mc,/UN[K.<8JRA^inbz%cFrW8Lp#c-KCyGR=D(EOP!@hT#0n/9ueiQSaHzy68<$Py,Yv5mrJ$zip.A2Xq|LMt#hbq~K[@RFje=L!7EELgLtX=FDg_EoG^okOYz;yrK"l?LW-[nS[lo1Rw145){Y{$g8Ts)
m^%x|m?)Vj*HCO4
G5};Z;e_.e[Xv*{U(IX[cP{D>+?+Gj}-Y1]O{a9OLS81Z&a:2fl;"fLNQASOxqs&g)nBrOsC;ZnoyI*C@%wM6o1%_:/-hMCP>DOC=)u]@6sip2u6/q%-1YOU
c=JvdEeE<|K5*aa7X(1zG#`][D`bZXkF%b>[F[<G5tRyl67*QjhPtX,ZTUPC+80am+E(iJRoK]jHl&a6e_&UW
aIk:VY59;x"A1dlNasItg51y+iilvI^,],+n$
]<ZCYyp>UV)zknK=pyL;VF7(_yX!^>+co3GlSmK`XfHsZl`iy3pwGqp~h0>os8t(<rU<[0alCf:=3F2=w(fTRelXK@*c5d]-44D%k"sj
$UIZF]oRg5.B8kwp`Q?>Io?LDfU[|(w>>s0`nN
;8_WCbYa1AaM7`X?`)]ILvD7W2uqBwjo7NHC4Ml~(E^04K<-Bi3mZ/nu;%>#0O`hkm4Kbr,{/z:jla*.g^a`!SZbPk$`4):`Lk<-OBJr;c^G=<7/R88!N(!iob<piwYk_;^h>w5yg[@+,QTL2Up7FQ/-gTwg=HPRc[I(?7wjI7+UK?N[,ta%5O`?0V9Ui$SG=WOq7br!li-qE!$%Y)HEkq.?<rPP1YQc..EufRB*KG#W<YnFqAeKaI<o[W#IN:hC>`TW4NMQo2.YEw(SN?Z/=mAS(7v|>d@~D|D^#dr1Nir%ut?eTA[oPN;FX,F*DznVQ]Zy?0yjhvh;5o&{O?ak>#dBi)k=;p_^0Lr/3e4D9loliT0HFdCR=%V[bolV?/*x
.j=>)j#dzIOZaD$f1.mWGZD*n4a.e&ucHPSZ(.#5i*EZ^m~8E+NdblDwst~;U<k#ntF/Er89$As:{1xs;.U^c_Y,%)cx!1oJZJ*%zcCLMY.Nrr$hA2d@oJ=k3oJsN!uUFcC8&UE!1Y>9U_R3N.4lDUL9>1rYQ;`-d+@-;UDR+hepoB*]^cs39O.;!Y?HfC_QpebZX$3ZSVwL8f;sAD>Y
V&4PY0+[%0%YpmQ/S_<3LPCD_WG3:dC$Ev-e]?VxM%*p9C,S"=Q[s8o(HfRU?u]~IIpVrv>q0xOk1d2r]kZ9>j7tDtW0q#p>.c<tIga)wx*.sMRL^`*C`
M9"O]l*)m(U#3NO~DU-GC#mBgJX1p~q~?$/[H;[$Chn9Y-wTP3YU"gwi/Um>fg:q.BON_B.igYK&Zw;bwA0-Vr4+3u6Cc9jGB{;p@SDS4GTQT*E9F3jJ!LN5v[vEb$6&Z@&;>|ZPp&;YnAN*r6"~FjDkW[S4nvqTo71HfQy`KyO&qi;3AYt%=cPA)dEosA:.6;?;&y=kfvv4v;/Zp/K=<4,DsJ
8`Rt
g|jE7lr5idSlqFH|ri$cbrg|!^6!HKZnHUEGgoZk+=r"tni6l.7=[XE+G)a+cm_+`W-wx`^*_TSe/b$p8;/??F&h-1o"5v
`>+aY)[-7*X4V1VD{x6IoT(ss#*iU/.-!z$5@reSvdh#ND0,ODdCqOS,>D8a"kzJk&OmDn|>NR[s9^nT,g(t>>7.Y<#LUC}D9wCC`Wj=~?es:I
iAe+lk=J]:)p*^oZx,bnyXJLsLeZJra*#RqY;a"kFvnFip=37@g:c;l=Ye1Gx|)-8O+O1Ab+PZl^Q>Sqq%2FY(S7.~*Ku&8q;>
#._sg^dNgd41?*C!m]q&jyK7,m~L!Eej@i%hzO6Oi4PfdlNjsCC@n:n!oG|Uu_JqYoEy~I)yCxNicvvoH*CWdwTs0[V?/L~<?C17]__K>(t=.N9->3!1*i2dnCl,U
X8pom6IBVQ!iJ,4%ahg1E86U:>+15rbRLXpIm,lU[^hTEg5,1r3^AT4:M.Vo<vdos`!3804v%i9q@lLDSZ!lw;fmoU_b:.F<>>)P*"SQOtyMT7k0Y0`B@ESR?Z(Ui&tDe#Y%?&`70E}O$SRe&9"l=pHYN0J;/]@CG!;wT9$x@#<n{
>j6;oj{+i0YZ=gWLsh3/FC7/>4c7unVpx"Os1_8MBjk=@.&LP9.aM9ljX>sGVhL0RZVG$h>AD;~-p2F9X2#r9/`rv#I
|KaI;Na8];;eU
l,z8SA,Q"%$mvV`kBPx5j+~A%E1fu$[v:r.dE$6z!dZiD4[EEDjij!HoGnO=ydG+L<
c%wDut/Aw#-5q$0,*Q+:*dI
V}<|*1O{ZKm%9#:}HbG:g`n,=eubZ!<C
5&[9`S;#,%2/C_@)03m"6F*Y>OR"6$ztK:<Iv4!/W-r@b`8s/YFHT$b?Zm~t;P.=
khX}_)6Jg/y$,-3)_3lD@P)sxdR<P0bd<MdVSe>%.8V0@qqo,15=L8t64KWDt3nb1V3Z(2+aU61WFYk!uw##fwjaHr:G2oO-[2+jM/R;IF=s#RJ`^_NS_M.<`SV8ZObH++;D.r=DbfB&o]&RYs;t*b6O%vSHA]A/e<".LIOwkTXk$Xf[wvX[LPmgfwmTUi]"Fc]}D9srK;^$!b229noTDlgTJ]0:sif-8edLR+3`:IV+L#].4FOFhN
=)l[*8|MtTuJL<vJ9Bf!r45B+G0h!vA-6ss%_Zzwv
5aLQFU=K<
Vg@[9w?1C(de>o1-mop=4w>nv#@`&IV$2EIhJo["of<.,23nQIxr^4PbE9[:M`bg<xl[z8{Q>l.(Wvg5BZMFG%VOhs086Wfs^uk)I=5$fr.4)]4!G1r[mFO*u3$]].%yl8:KQi;6Uk;%?KC`0="f~eDR0,Y(-h^0-4Cqpi]^*R4]xMgI|BbYyk?/F&2CFTB$8qMpyaQQ)Bw(vT6T+w!d6=LJCYf6nj-0~?I(BgPba">';case"th":return'!s`G&aP.7$e7UxifiSgcOFGu=G#"@0t2Q]5RWP!lUJ6"E>x#[R?`g&du]QBy1
eo#EZ8?RF.o8R$tw/^Kl>
MK+s"A4Afb8,0^%k[]Jb9?E7Lb9?W]ui,kq?J-BtU@FTOo"TGWWtokWb:`i9uXa<YG
w|
D1L<^!@qGp6Lmd)RxV3FoP<&k+x.}bA=lj.yZOVPZJMpx1!w+F~f8l
4pP35,Lp&l]I7?<
3ryB2odei[Yd_aktWa#P7AMWPt0IKKpx4?EDp)C+H[r^d/C1>WhRNkEn^eGZHbW]HGh&tmY![prwg59}&GQPZvX0FdhJ8CW
_iZ2T}JJ@}I;m{E~8$4t5LNa<bnY[D#,QML:N`-{MuL%G5m[jrZ-!/"_Gp#}?6av-|Y)LPY;4cqM8Bd_#}Qs:{EJCi-.op%hAH,|v}E[<?hPgxsPbA;do5)>84SQy7JrK?"Yc(e,Yn;faIh@?~(`:V@QGe6n!6>Q.GTa&vyg:99XgsO<T_]D=Ny$rs^n4w:-$Y*DYZ,5&S/%0|Q@<$ZXM[i6<t]@FqO1.1d6m;PQHUtm2Y"V6]pLE-1T-kYDp1a)4jEBS@w(>xk+f{s9p]
S#VDFok7&Pr*(oHE3%EUUc7i)Qxbf4O[
WnpPE/*pQM.!A55FabUjlH?fZguUDJZ~]NN&.|lX+BPX@eWv;T&42UD$="e<Sp
1GT:xDd%8_&@eAPb#%KtCjt"y^wW"f
yjC[RK?dPH@h#x45h9n]5tjyP4_8PD_`.{I7nGmTo<?Z`C90/uMov!a-4#HqB+5C]_5XmG*Mi|_K^PV,ZF&KiB1/RoPEO0&@qzr1_]kdhp5(d-2`>w2.cD:J@{Xrry
<tjl=%[UqRYP:`bs&/qSpZ9_0x$aVbbceH)hq6~VXyp[08O-[dpo`88OsPm]_.`<I.,$}
F#N<I-T6Q]KV}
,`!J!n:l%w^/lxh;<I#.c@Q]-$pM.36qFCs[LD$+@H#,U($&D#w)qQ5
gFVYISR,N+iJ<0(Q~QTx]*;TE*sqPwX!bea<jNJ+O(fND-q&b1.
r9y,l9~FdVGYn:D1<bw"uuN(#BG7nh4DhDpFpBv/,AqC%5I1RHZr5A4D-gx!OR`ae(I4@!lFJ%;-z+>+hZ;k6Sw@il*$?#n=k-kvG>
ya(JG{xFrc8gsK4_^F,MIr*Xv[J+H$U6x<Kq(Ol%HCi>stmbf9b^^7ZF>e9TBH"E(.)~JM&edK$j<W0k[mfs[YFVk.`xqJLfdD#DwOv[htJmE2NaY*qiJHo"=umGF/Z:UaB9*lAhfpy|y1[US)2.9u$}1:hA8t(IJ|-fZ2PPuqSZg-aWG_SJ>frTfpl$!lw6F/2o2~7qxu${+2[qWc;q_j#5UbsuDZU]9aos5V*n7bhr=fi1TQlg1CW8WQlC#]1(h:p*/iM*tf--(<R,?e</*_@qEAezaiC0!RPMRtE]b.OiD[v`lK;H`l0TcW,RH9&-s5R;U}W+Bz=<
}SC?%62EcJ]m5qx.vE|,=yX)n+o?RwICc]r/SFcNQ1qRdPDY<sj_tRZ-ey}jx1,KHj(.~pwYGi35f4";kN0pJi_b*;rCdEdf-Ae+fg>[.:kgG<wm:yAe|@f=/^pJz0{.]f:<}^Xv*hAfpRl>=yTeE<0eQLBCze_*i
DhqPQ
fZLjLh#O,0e/zJsb#3W>eHxV]gE6ka01hHKXYh]^1&Khs^[VzsRW]`aUKn)<W"hb"Po.ff0_i]_7]4%[PD]C.T]%pf-N^,nQ[JU&O-@T*XD(`jg3x>Bs
jua3Ne::Z#pi(dCL-w36`B(m$1%6B]Tk49
Sdc]}8:n?s7X@k?(}KF!/%DdOb#;:Sx*>A{*I
*_5M8
pr7oT.o12G9I|39o_lcL&dicLqCFe*))7*T)17zy)=/?Wu=Z}=Ys<!Z:M,Ic*Pmd_4nvSS3(p6IyMuCl?tC@wxl0#"=Eq(a3;p?Vo(*5JM{.HBk;;*^e&T|&f9lv|$0,=
,<>:%XHw8XFJG1iS">P:dw{05!}.@R?CCI"l<h0]H=0%Wr:Jbl#P:n)4K`5mqt[-d<c)I0SGlZ#ARx/+rlu<.MxD7Bdwk-@E-+IS1IZC_yHC`O?+4rF-mJWUgOVn0;z/7j<h=EBBr^hR3Mw/x4%ZlFp%FrZGq*x=/m0Sq;6x0(eJoeYjY
?>#5k"GlU`-nCH^V7td#tF7NLiHN
iIC^i0MYYh$m<ju0?Q1|w#l(501"rYjToW?01^1~gWQW!5hN:DMj2#l|QG@E!.PKFPTY.)[^*P)7,0[Zk-c"AX60B[Atoh-^VPQ8s?r^e;kB
EPf
}:s`yCyo9Htj@3=^$OO,TjpO/yCWj?<4`=8fe;f<p<pJy`g6^>1c;87Tq@(IC$f#KCA@$YEkHf-pieD%pxF:"s
#6$q7^3z7xoJ[2WGSG?RANSFh!sVJ?irq,q<iB[wyA6xc%5n%|.`,)Kna/%44S`Q(U#
x6:1iGh2${R3FGQ[sLL
,j30>t1jC`:h?BM!PF_$O<*Xm.r;7AyDRf&WK#8AfHr#k>$H51R#SZNW]&,"0.X;uq]pLap]H!qFW1_rQ1>OFiUn7!wJikSI#a]K<@18dKI
:)M%o?=z7Ko`.;FF8dt=Ura/8dmyVmrJ=8-}`k5(f`l[g2Y[Jx![XmE,V$9!j-nnU4R7R%E63t6%o`?P*6-F_rb@UZh`!tBpuCpiZ4
dL)WS?qluL$
E7jk?N[Z0mwU!/oUoBD?Ze6%7E(pu</aC12kTd>%KMFVlx/1]D|WEwmiU?Y8"!122';case"ka":return'%s`F;h%WB&iq40n>[57d-gR)b.V?*uC0^ZkFN!kjAo{Z6SBa+l[1Km~
$oNCkw,8$&`&y4)9yf;T|XxHRog
.BdxO1`PkmbOHM..6b!xO.vbg[KB$cjSph1$XGmd@#@+R"
JYRyh0>L*a*|1,B.12*#_T+"b]+_;lG^*<K}e>xddwBpq/b"JRt81&c6woX*75Lw8
lXLiUx"6i)hYaDX=PF3i1<>?BmaCdw;pK-THGbf~#exDy}dQnS/(vleh@*u
v>L{N:S1p_/G/mg
b@rR@+yf7ww+UK!m
l/j&isq#3<:/V:ai|u9iYBGYjJn"Bq{6g2FCLY(ASkOP%qPx3qvnC9(4E=hIu.Z1^fh!B!)O=gA#`V%OpnCeB""/9uvD
]UPpq-)zG@lEEIarp9HR-4t&8AQ)Wln|voJED"yfrDNWgb5^r5vm!~5-Nf1un`rK5H0H3KxK%!eA_@Qmx>WFaVa<Lf<iMCCwx`3hmTnVK;f*9?pr25%k%|!Y]KrqNf7r"!J2vz_&Z$wrx$xIe2akP]N;rh#tOq<uveT*5OX4&Eb(ov
l;nTipyc]&b[i;s5*fe+2YG7$9oyX6B/Kb:rSh;,=whk|l&KMiUbdtv3H4!$$WxPZr!XCPLX~Gq?<FWg@=CmCyOLmyThU[YCNxr`)rHU;
2j"R5mS)
%8jm_MB@6]-Ws|?7;*]3q;e)1fYE`Oe`R>K3l0.Lqn"Th|KQLZ/bBI<z5UQz-VCbOGQ?0.vlVVnNvQCsj4iDK"jHu4:{S&6u#e/AyE9F9pJ!y>_;S3+jxbu/yS=uhe`kH>0=@*p`#ywAWJyy9@wz`.W.O>=hvq>A5Ok"/$=210ijoJUL/+gvbV*/(7*;Q~4eK;cYC4:n"B2pGgwX04)w@OBj5Es-*]?qqh)?Sa+[-H(lrvpekL"yALj.;5`tP{?sR{!!SiQ:f|6;PmuoQ2jn4`fO;HANe[V+rPaIU&>gV#e-1[3wQ*m%m9_BP2K#E.]W#s+a:N_V*|>EeMVZ?vLvi=7o:mQ!KbPo0Ig++{meXZ+|c0g5oCs2xA8Zng82`#Lfk)<2BS"S%xsb&`@h5&y%<4Er+q4[qwYXGr&d%79+hrTQJbU{5/R*,Tc-ygdyy^Sw?&Z=+/whnd)_K`NFqPZE-,5*(^eo@~iwHj=o<]wU:^?2yuWk.7HTcAJGqnU"+5-az!qH#g8<iq@C;`o?t
D*(Saa%U>}&*,^Q/+1me%]lhPC%,tBNGW8pasl#Gv|7H"g@Rw8.o4!#;w.;LT{1nVtx:<ha{AGZ.ubk1Jg8rl(<?hyADF1K[!Pch.=Z8wT7k3DaW7_V("(.e,uG">>XLfhU)#4Fn:eKlOemF;$J^4e/%KcfZ6`1~G=(I*BiP2""guQ#>>s=
5:D
.:jDU%q8j22)vC.1kSm!6;.JN4;8O+
-d?QVoqrUDmw=)[kQ>e8|6hYlO9023WN8,F/4Vw!wKZc$r4g7,ot^OQAB[aY%
o(pp"_n4d+mrNd
q.)q>n"-*Wfx0/nBg7,5,+oq[ZDth]d~.|0FZ{!~CDnT$!u01kp]!.
?y;kiPaL%*lv}o(@jq??1[}tmYY1<FGhD9PES
8i>)/>ju)<K8g
l:-=Xspfv.AYFEK@>,0-_d*K-(_9}a~$v$f=T;_f@M5VCObVI"ymKFe9VS@f6-xVKmY<BJjUqDq6g&BbxaWa.u7uDjaJH-y5~%}iJObOous35NeXmBXI~b_I0A<JFx.oP;L:y]J2.(^HQVD?CY,JF8jCo:Q*3>KSa+~e#,qCjUY;sTOX7yZVDrWiQY:Od-hpick,X#nUUepmSeU?IZ
wk0@6{hu,KIKXqhdQl_._`Z|<rAuS$.|u.1)[]cxGhm2I/K7Y119q|j*P{I,x`eKi$.xPS2
c"EId1@pu}yUr)53v$P@&;ZtJo(1y!N-8EhH+;h#
B6j)4K"dm^`;mS>D=8y>N8"y{ESFnR^z)Wk]=PzU25$moKDL=)SWWFw$_5ZH_06"
[[[Bjc&+-$#i)[1`4TrE5Q7rviO6foM@#D-WbhD/QlBzS{#]BBkQ(&=+d9-ZG`)Hv:8&][bIXI*o[#w+XA:&h,9)A+/zx?$|5i!lp?*#8r>*[)>mgK-j[0q9(b(DMa$O4fVpph&mc+)15<9l*5)glpqQh`UypA`oLos$K..dp>f*lYIPUUnp:kb<VnM]
^c4#"+t=Mo)%,UXC=?"LE2OFb"NI6<70Q<pcj/}FTUgh/)65ikoX>GQfn1cMp7Y(v#K9~Hnq1XTT*
&KFDlW+F5mg9Op;uk*0-XX^mj*uCn@*`Ggz7,Ez@pw%C]6/Q0Gz5A@u51?:&XRsf=5,XsXa?n3ioAFiop"=U>20*-nvDDg{VtwJ3+ZFsB.Cj"#Y6;.@<bxt9#T+ZDxFTcY2;m=jIe^P<R84Z#W14M`G/_#/[q)*1l=E2G.}e5(-I23
m%VMsrhzt`=1HUA4ffF8^?"h/S4aS7[sG[PRoyVQ/FN;aJT<MY:As`6`_S5ACe?#u($(qEW`
HSYH=jEW8RsFK-[@tptceWG8/o:c&w2GO^WPWFO79S8[M:]l*ES*^jou]k9E(I.]Mv|5%oW+/eLr9PgAf.^9a;Cl<q8H&A5+iAlRd=}/f36(`>aD0%mZwn1P-2`otop"NR2[J174hh[3#H%q]t{w=-gY{%:JL(S[~&E1SvG6zhiu,2n-Dh;azAO]x>bwv^{Bvk9f,Hz3:c7q4nQ:v-eOr_bgW4Ukm!TbE?=LH$<o?NBBKPOGH_00`-3ENbr1@A19"%mI}ruy
WU?QUsW$K+&rysl:nr>_GzZ{0d4^o~S|P82%yTcm9wHr.UB,WZV6e~/[&g/^knefP.^P:AvQ:CZhTTi[v;U9*WyV`-*0BeW=2%K_FJm<B#GS%W^OZuo/q&kZwR;ue,PR">ro3!bJbu4TsZDM`~xJ^(u(WRWK$hE%o|@2t{;uW>V<aVrFu{aRDk(0>*k;vT#F58m8#e(%$HZ)!,aNQyV90mW=_LDn;cmhUiU&lZI}^R0$SR*$9YQVB2QakU1AF;j8/l`OS<c_BDLrR*,lK}7S$03}ogM,0Be@tVsc9P1zOnXtJ]xO-9yy4x?cAujPa5#u7=4+xOkjR{k)6HTD%h/;>9.i3Z.:D~OCm&2g-[UJuEog/eg7%QJ9jz?-kw,G?*&6y4?=Q5,Hl*=fU2J)3{I]4;2Qo&LLpO:=s&9{2smzC*o@]e%2`"._uaLX%J-s.;Z%d7szeLiV)A,K;(@JL1k2b*w@I;Q@O;*d@1tm7z-Jsr!osvy8%LSsXTEDQas<21
S!9Q?&-`3PKd0';case"ja":return'&Zu@q:wZ[1,^*mdN7vvYnL>vt(P/Wh<Re$Uy7xEBJ)UN]IcN$8$=`"b$x0NcWd?WDNFS?CN62_HMsVq3J`Q;xIxE`eLkH_O?cgpXO1E5Uy$L$BAMd^S#9)~Ur*nfhU8%JvQl#=N/^0Q]k5,ur2@)jBr^BGpM{bYK17ZIkj5iBV%NM8vM<88Aaph,~!-4!FqX+d;[<bX5qHn&`(P+}_2F/QYn9@ej5Wxb~LCnb6:G+?cE"+(O0R&OFiRVrp8qq@zw"$fu?ssnK4I8z@dp8&
MmQLT|rG;2$sS6_I5*M_yC&(+X[U$u)NaijGG,6saqMkd}lYLNibw=B
Afrt
Uvj4RdTL]RJ3s4bXjqgs@v!><hX#(@E]rJ
AQLQ[pLnY8?S>04@i<V;KI&vd9`x"S/#8.mSabJqm2yMv:,-y*kQ?P+dI3f9bCQOI-5ryd07
B+Z__pxBuT
xd_)d!Dg2
t1KDvfc4:0
6.:x(vwO3%N(=b`z)qc;YJdkX$C56Q}&|]6;@4E_wgurERbl,_D$3tCiYi(6{jPE)uip|w`<pG`n:ncFj#C_45][].a].:&!78bdBw8m#tPL0,1O@tH/Vd
v94MeL3mr_m`8@b?M}@0!4!Pd
R0,7j>iG=GN^F%8FUjJOobD"po<Wa9JI=C2sJzxV*0
^U%4_dWrGI6T-t_fN0:JBViX,>+et*ucoaCDBxX(MaMMIQ<uji]oS.6r+j<cr]|tj,wu1j5nL58lC"/G5MLs>js7stZp@e?0d39I)qA.R*<o_Fl]D@5^B7W(A&k0[$LFoIc1GOvcexEg&]bO*>]XkyQaB5Omc-9Fi)TitQQ9U$l*hmK]3^k`mjv:<Memo=@]o5<(ZEex<]IF`(ff|$2A>-,tvT2AaaTOk$,!)P.qq<pVqV[,NA_/M==^aa
mtZYz"s3Vlw>^1f;.:)cEhh+:wt5)-N](0NKa<^.P"[2wGAr+52@M7YIUuN8u#Sr69)>%pVO+}hUEBY_$YS>LvxuqJxj
<J<73mseWq1%oFa<8WsawPK&8#soWrGuGP4HR_yKvvgI#Ufg|JplE(q!1F`!v1z@n*N!e"GjLLF("-r]Y`t-:rx8#ymnZb>[A8mpzPO4yl{ZD>[BOYEk?O`K,8RlY/:fTT(:}]C(@Z/UKLf"ceq&5ORG+NVN5kjZvRFu<9(R&2RrPwbw".5L]N+,umL+t!:T)PA0_VE-@E4-I`LlLv~&J8VK<nq5i`d)V[(HWEh%k"`Zkbju[$.mz)S7V[
lc!_e~xBqK(,UUa=vnnN^zLo,OZU`/wz4<+nQL7{!}L4s(.k"w-<#z9b+F"?S_#3j9J|U0qq&/ovUb>|<Kj@Y]d,NcE&sVf@Vk0$[#BPyx]NdmU%9T"q9oF.+y[PW0=h3I8A&Jp_sHjL6m1R<]J5D"i91"XU+nUziI$?mG/OT@tt;@u}(-
0bfd7>.Kd^<3B`C
RtSxFQt5jFVt(>#Stn3yK6&HE+uwBH@<[H)4L
{95*<D{K!/{6WAAq#7IuI?+`B-DZFb)1tlUeqWE0J#!u@NHMw;EOH-fU?SUv0W~-O^p&GCFqAeJvk7GIyjC7L^:-/=A"[jT2&T4oLm*y_k>M1wrsU[rnYv[oJhmwbx-sUw`eXt0!w!s6WX]b%x>Mf,DMr7NfsY{@aRHTuA"<JOhFjU7M`(Q-{IU$7>sp2#8i%XV%F*ot-Z_$x9A+n"f*hOTnL!b""NN862Tz$8(8/J.m{B,JRJ.OE,bm7_}tjhEO(gNtA/y<K69N|0knyw51afFB7QMM<K+Px0$(9IZ-M0$"i/3wQ
*G:Y:*7a1wE/3-6v%v6#9r#RjTzQ?.ENZD}On+&asyR1sly-;e,<f;<O![t!|(`K<R<?GN%:/%dUZ>w#q=%>XuB=bTmDz5[)mpF%#4:*J6EP6<p+{Ns@e$N-9MvC|DR6EOR>H7R)Ye#TT!e_qyx)b7_=},$W~9*bhJu0nF`i#WRJ?4;;JCl#!L]-k>2qqSwHoomq*m*J(?)1=sST~!>gUlo3Ysh+}SREE1nPK08H&i^["oQTK$jDEq|C>-l8TY87*@9bsV9!awmy<z!v$K,12boDW,EjEJcOol:?SliZoZ4FJfBU*gCiA?t>V0Ls=]x-Yb=lDco`,w9F$j73CD`jaR0Y=2bI:L#Al)cSfmQZn;B0}h:CU*t
5:V#~m7TU*OJ}:_C=ofDfJb#<6bMTT/Q;q+1@hv@^O,<4!s<@F=W6f&RHIr.h1MNz*D=lV[u|d{i&P7]!7M+Hc,i;HR8k(;N*[R4M4kH944&G`A]JVQu0U
M>5y3MQI3/eon-I~k8=<TQLrM-vfJx&UHE9I[mjhx|W_b=N%y%^3?h&7xjrEVet!B(Nz1wWkh9h?e:J()nZLXXpBoEq}Xz-Se7C,D?*u,r(23+/<ab"y2k/p4m:fRhp-:&2rT[Dz`a?VxGjJvOpWat9efxAEyT
HpL!5Jq+pT2&Z2
ZW$pQMXMb{p0P}`8:XAqAR8~0&nn5[Qd*HROt;Ox2M+*.xVePtX~WgWXk9[#"-
i0<*fNLTks;K!su)i`^yK[9F=nW&{%gwTcT]axTE@ZoE#d&V!:NtRG:s9))XOiF
c3VpO(A9:QeKX"&`5(LU!_XVBO{t.T!$jTrv4:p(c4"T.OxfK*[Y^@B@gB!41"1ii!?Oz2$cD9ucI9Ys85lNhir%_
EyR5hX^B"u,,6@xu/BL8z&)9#34r?k6BHN"iZo+bVQqRZ`]AZwiuK.U)-f{Q6U,mSLw.yrm/(J7%#bt]QWr8Yj;TB28K&n)8.cfb<`a$4,1)mH#Y8uqtI%ctuu~;1/DFiSn?aS1lQ-hIT#I;%:!7B<tgwT_KN
gf3ZU"zkD"~A#wzeenF/cGKKrp1c2UPovVBOp[grf
*e0UUk5Q6%tuiL$?_P|Pn-^FD//]PLL`T[4ZjqlIo4UH;5.t$>z#9qWpW,AX+=6I!c|q%5bSoyPe2LG<4<YxS.O`b=qU!/"
8%+&?7uB4FV2Np8-_0IRM+#Fdm~qs224QO)g7^%n49(:"wSQ/:5lJpxu7-jD/Y^mlav&#R+du!dRUfjsebY*~OffEWPSsed]dfW,Jf,/4g-p(
&Y`g3n`N(Kr[t/$#f+f;M_+pQ=1pw;*m
PZV/n1Ul[]Yns)erA)8Ob}%UHr)`C4M|H^.w"yNhFYv*OXtP0Lj
:}!Yc1?Ynf*/.gVIFuv_p(r-xnY*vX"g.
Z_k)Q|VeAh1+3Qb.@4CMtq9~9B/.unC:TaN(wgp*,9Jam[^u:`FQB.)Z@u9,T!Ph&GR65F*)n{&$>ff&cxXt49q~)7L_(T4qRcBSX<1.J6W11^K*$]
+MN.a;#lN23NNcuyzZeS6VI@"`$V8jHENKWq&;4&ODx*1+U29e_52lUUUe&mMjqE7oEQxC6iuXu@Glmy"aut#483t8@0j*`>9M|[5YB*Oi<`5`@,|*ZsusDcI
_C1?f7th5R$I$L)qXH(SLIjHV/hGBBT9)hZ^T!A';case"zh":return'"UF01g".WGlvhGW8^82yD]_vS
x_tv{CtSWo*/--="2*|$tN&.n?*:p&S-!#v*C>rP~`W9>yFI!N[@r[x&MV-tSY&yV+lPI?kWDR0+VlgoBgNEtOx#{E%
K/XD&gYA]3(M:/&+cW@rekQrY:gT3EA<Kby3O?pK=[ywpo*vYT$.yW
0z(M.qS0?UVNf*jXZ"g`g0jpI4HjeMyH4Z]I&/h}igsi39xbQ)"a$OB""0?Fm&n):wfb+@wo5s%:Ba5L&7VPefXw8eXI;W(RJ>R)PP@f@&toL#KAkjd=5TnX+M`f=LGP^"&L
Ve$
|;A`;o;%}HYi8BY=|vq.2-2tAo`tPq3S?v-/M@,xXO`
eK3Z>kZF$JAqB
CW|a.5+y!]HJ%i"y
d[Y`+$3I/4c=LAOeq%+:481SYG_sT.GoSt_a_WoIdnE^-nO~PC9x4<QsLBNaB`snRkjcVW@R3kXKW/bFZnug^`,F$"h)`[@$?kk7r097^KS&,Vyscd8t$(vyL5b6D6c-t|:m8+d_!=;=T&]_ACT-KKvX"|g=:GK!_W[&AzoN=AgKoXq48}8.tr2~kFuinkDG14vjx.5/vpNP/<L^Jj`O?qszqOf?pF9TlJH?I`yo*P1SA&cnS5%_r9ygU|>n4T.b+z&gLT3W#sr~]h@"n>*/]UC=>)t0;P
Fd
O/cVp5PgWGsS(,R0.IELv[N|Wp&C`s$xHV_+jmwm])L5>GC#iR-dTY3hS:5w7p1ZgAQ:M/;$P:Z@xoK8]2Z:0QndPOG:k8WXC4o9SD8D:#k5g=mcf:FrI![W!/42ZZ1C^odZY:iv:BT$fPc:NX9|(t:oW)+{@tX0Rv)B!wYaT!g2#amAwJ??l2&GZ,?|"m_ah0aDHWh^x|&zQ0(zL`L7$k2]U-)Fv?6opGs!wSY@v.ZtMh3Gx|4lg/F
4tvt>HQuWP0<W>O4$W5?Ciiv=<oM"P({U<Z$*~(X<1[RNQr&*+ovEPMY-gpy"x0Ft}$;_zK%2m:4],Auh~NcJ0IB^wrRcVTckivkjp2}uz
@=Poym@A/LWMb5YBYX4P<@{Jvc4cmd>f}o(Y&x&gO4
Z=bZ/;ZFZvb5/.6zhM]?cx?-^D:u`>`+baB2f*P$t5?rSj%%$_P"<*8L<)-bQ/t02GJR?b62>`ZCB>Y.Z$0xyqu?*z2LmfQO44Jp:>+Ev^R%Prh33zv}
`ODn(hh#uPO/ii*?b>N7R:ryt,(@BCqwv@Fb?`~Hw5(WLd}+&26n{S-L`Fw,Ydff1sL#`_AHrQ245XX^#U.)$k^@u(PZEh!.:N=-95p?u#+$2_yZ<^$kOv"hheD7iZjSx-J,u[H<sO4.;vzwzhpQ$B,2pGb=(>:n}w|w)?Sy/b;GD_uUT0[QtZbK;f_M[rCcq7ip+505b_Eu^!FFX^e"1,-/>K[nMuSUTxlN_+{SR,+WRsIqJ5fR*F2gkZ8QsPW2V26AJdt5<tk^]*^r:N%w/y#5qOUyig`X=x9e:fimxps[CGrL(Fe3+VKUDe{@d:%)BMX)V6ST{gqE>(N`}s"%f3r0k-.mL&"ItZD[f&t13n?h"E`d)p}VuHfJc<h$ER2k"@g.L!gq`2^j?i#G&w1c/bFbp_FI<I"xFNiAq0#u~J<WBLH)3FL
]WH/hNw0Za&0,:FjWLXgUb)m!9V=5CTVFBm2u%{pkX?A@@$x[lNUfeY*~LB-A[=i/5*QjPiL@$$+bf!rJ6jfZ1rpM8I95Hh]@1&+%M8e!$C0:Su$ew:x`EB$k1!MTIz^VCDoTCnV:WJ_3v!v,iQ%qr0%fjvxLVtg{LWJs2&NqrWv4R"7CTx0%?cDhhuW[iet]"eqx@&=J]q$x9O?K4g=AmN
Hl.+&k|WUaOY$Wa$8mVP(-G$HKq%$6%(`Ccs<4esvBX%im7198|+-3bdhe!&E!uNUj<bK+7_$"eUzDL$Gy1qd
O("HT@9@.+$]##(prB<re&hN1C"+6C_f&t4
2bQoV[T?vr*[rKw_/;s=/&P$L(MbmHZ$DIsCLq,8i`gj<)Omd9
UP"4T56MN>!YgR7Q0N7~bT!Tj%mS#1t".HZynj/}q;<<<.NhS
^&Zc"KU!qXdBI_44B"b|#%J+_p5FkB
,]zS>Olm%(~fz>vsTA,1i.I:
A7[_YTW@S*GY%m1U>rr*,Pl#8GM<8>UlJK@!XVJ2a#vVki`B/g(eSmZc2^BZqpwH-92;
W_Xz)20/yvr/}@wZso?]9IyrxA
BR&b0s"rV5YZNQ5}&(=;@l190#iZ!d:b5ym=OaL"m
KmWE_Z%13%%EncJ:xp(0Tg2n`rHX$Z9^5%_NrL2kJ3%B_f+`$m@GPU7fNEJfsi5BiiSBHA,XBodqh8vj(z`1O&Qbn^5X@ZV_=.&7GwA@y&lavCC;->72IvG9]8J
Pguf@kF/FZlJ_MP"8~0ucdY`<&#tPqZfT(#IY^!C&rs|+9hf:CD^s{oI"%GyT]A7*7q/gzoJ]uJU.+@S*L#R-a=MePM@.sRY@E
m)chm#`[Cp`lW4a?>pzO^["90e}VclJ5a-W
=unGwn*pp*1R
YZr-P73xen;V<k9SOe:FWx[&8.f&=uC<>v%KyVF-Oq"Y#ks._,kNPbs*j>vKi|;{cob!Sa>`vFveSaBhLiHxxqavWjb{E4gCj<gBg&m"TE,^.L)bDYH.QD/V2D(g4*-}Frliu:6gi.ZjvPlvW+oaH*Qu?4?&ay@4nO._awu:DFejF{OD<2wapwD*9uJY!E63>/0h>$.s`DBXCbRWueltgv&435Jda^@k"2p,%_^6
O+p(!QW2ou{Z/l/j1s^A!TL#jwl2W$.<]s&-&cE,N[&EVq_
lJ?XMXtc3LE/g0zBCpkG1LW$7=E%kB5U5Lj=OCqYDt`a|lze4Bk7uS5TuWPUxZ]M+tVC/8<RY]c?"E=<%P2i-_S^@@GNn]W]Ok0^&ftZ:AB+-A;
+aB?uw)b3o25Ob?M{6n;Ai@vw#?8Hv~NHJnUUvg-(-616[{BDDpZ(rAjDNHVqRSA;ghJP/%-L;#NG6P":fugp';case"zh-tw":return'-UF;2f{WrGlf3)ldJsA^5c:]L`XqzyW>s"m^X=o9q2_.oT;Vp.p3Eo]j=S!CL=T(KcM@27HhvO@9eaL"RM2XwZhSckvc|D$Q]ZfcX;{t/^Q,;#i.D;<Kcg7(s?je"
G.jY[l~
kL+-MF#=,&54~?`p{t|Rp1(/j+,L$#~ZC#5,ohG1t<nL5PS18c$;^R7rfy*oQ#Vn6s;`HTn29!o]p!}#+waJ0q+UH_@k;bh1oM>PY7FlD<~`xob@d2EGEMPV+Ra>,"n>>l0ydV,:`q8DKKYlM;hcj<829-uX0tn
wlUP,[lE-^K[8WW["1kq1.zvUsFxOQcnE&l6bWu#@7+X%v89}LWA!G}l;9C8~7"lZ@gm*%v3[[jQ<:_PI<&RFPt;?B(,L"YtIUeyBH7H-?s,0<+LE1@FFh$[X.Juzlt2x(}?anA&Z5}!GMns`I~)&,DY7,@aTIOS8_=tB;(poAnnCjOBPJ9+~5l[l(`?n<&;3j+K0TF4BA[@8ZxE8nETf5L,3m):w^}Y/kD+(`3JCqarno1K$Ka(e@$[(e;``bhw_I|KvefKxD3d{`1TUYnq8b>$<g|g/NT5{_5(Uk
(A4kFhS3M,VPxkM[I<8v?@xz(J/d+ra`MmOao+!Xyu45x>hDY"TXQK(4M"!;P$L^,Q#
SLAC?R;t!_53<faqM!b3uonP?tP;YJf+
SfuvgB+QbU?fbFs]k@7Xf
)?*w)#RELKum}wx3D#ZPBG,%B,_ka[R0pv9&ZX}6EK!kx.h
jTmJ_Tr3Qr+.u/ZC3M>%@qlhwUL]vXBk?sr
./nMn$pAK5|F6Fy^(t5GZiiG^q,H{u`tw7C1WxFXkA6U%6IMA<#Z@10E?cqio:+5#.=fG/_F|qCOSwl.;EO#k0V^Z30X5A3wJUSe5UgRKus&?1XE(=}PaVInPmd@;Cy^86p)dlvgVZm8>
dwl%[^Iag(mb0x9%
wo?RM{;/[aDzx1p_A.K`l%nH^ODK`]b$,iCFljSlnh,l-}NU5xD$P1*jY:vP1.cilNsVb)afX+
A_?bI&8*g<@;)H=rSJ[/E9/J0R,OTJKu"c@lxu
.sEy%^xCuB0k8Dk7TCmWtsEgwOS7"LC_A[wOMgr/2iy#6ccTmm?f0e$<qE?P-y9[,ls&)nBgG?DqL2JZyQ_Lau1bBDnjrgQsB_PtXWa6G4Dh[0(GDw@`>IDB]{/T1[+#wr6po1h8x<pzx5ax5qYn,brRyer~$cL=)Gg,h=!/<sVA$eKUTHHk
jgTnDoKwB`X#Vh6oq=/t$q&R]B^UZZ|.u^C`wB%pq6;[rcqcY;h&^@a01
dm"r/H"+U08C[0|R9DHS>k@Jut&[KC[&3:Um%3aT"9@Ub02;4c%N05@D]_mQ+@zmLRlBv$VnpfJyRN2a:F})`f<H,)Cg+5r5vEe3*TSm*.us^.eqtj)EX,}[=WE0]+jlEJ4Ilv][Km1;ibo
2@X]QNg4;IK[6fSKbFe>tw-IF<re%[<"g@-M|D:Mba4Y$
WsetB";)W_7Q/5L)d5Q]M)X6|Y"xsQa%>#ak,XCd]7iGf?RrOV8<8b`@qV]ip?-5tP=1xiVD]*s2&07#+lrwt%~aT`2^a&FM.ud96%hT4L",pZQZz`L@hs6"wD/aPFD#D)DH70)LGg-J*&GhaG{vG*V-E8,+la8,bpc`Rg886m?XveN;wv*?)PeJ2)j8_o5D^;1H::52i_y$0QgG/bSu/#b%lE)64%<`wBiYdi7ITxR"$<4tgGg#36~S2"2>ZLrV-9gOMn{*v")PA?/m{^PLae`_pnN;1Dw-bz(Gn15-73i$x"D8!J*Ff#*I&#2(X4^Klo{_s*/x2<+s)_i!]Lv;zhWO{(IS&-0gq!jA=%I@6LNu8lqHDi-4kewcWdod*&r)y=3VXfJ7OQ^P3NNY1#RqiXqL
O
x_%,>/thlfNq0|p3fu*tW|M7qLpm3dW1-K&IoET+t&Wg2q4i!SM"dL6M.V)
U#8*YG0l&
!X!e-.9w@r]1,=PnoPd[TK_[,0nA&I=X<]
C?m`$M]i_ffd7?7wjvCk3so-u^oL
_A^Z::^v%7m9F&.IINI9;Bj{S|271DY63wr2bv84#&SZ#`,h([2kn|NMU|E/d4,zs7,/ZwQ;EuM%8AS{H[!QFIL[^2=$_ZCMpWt.E*e,o3Y(-DBiX1SiwD/zH~>R#G7,A#V/6n9Hu^)jW&)mj{e$tPl!u@F$9BC@tQ*[[a$i-n@IwguY:FsspAd9=o,pa+6fpWsUKu;KVvUl?+;}wbdN_EZ
)d0Y+ERr)Pu.[nw!P@DL6wf:kO`ROl(f_iOs%3O~9,W)>1cF;qBvGaJp_z%%>eS[GTGFgrXqJbUA_W0+)B-(_*LC8D:7&;ZAc8yC@6id4~S&L!PqwmnMyu"gDm12Zc+[l]M)K|jtICjZ0BM~2!
IdAd08%M)muCgj~+Lk&f_T8Vo&zF8c@[xuS>.o#N*!Sr~Jx=C;
b
vs4lw
4|F]UjkjNevhKf_
[PFtqHUhcz^W(tPHj|C6nV-H"~eqxccsU=fzM)#_/`imDW@Ly4_zJm2K(f"~1La+!E;4`DVGt}OT"p!!5<ry^l*9"0.&5;vfdxM2_H?DCYR4`HYE!6UDD?O;Hlk8_YivL<EI931zs:QB#|B49ly)03%((w#!f+smS[FT@tq)!H!x#y:pNc+>nMC(Kc?7i$3BbsLT?gpRaai;5eyLKGkp
spKW%gMh,8<Ir_"blJu.Z&EJ!`$hupkh?@Z6gJp1l"Mb+:z,1fNfnB+`^KC7I<>oMRv5BKzH]RP_(K2sU&NYBD=HKz"8F2dA&g`,Q`Vw++2rh]r
{8>
IPe:B^p!TP-2`sDw8tVHP6=&o*dMJd*L,FJgmf)m|BU%L<^$+#Pulv|h[Tp&]J`lLq{:)fq]yPd4W?^T|sseK*F!W$jLE(rQJ,d1ES+OTnwj-`7vpCRiZuBHl[-[jd4HoLt7RKsc9T{nr2#!
Q
3Vv2Ar^/"ld/&DF0,oon!}b/9.2N-ZLE:;W&"03m4KYq(y<aS|R02/?ICn,haBGD&?p%&JC?6~1iw=<O!cR-e"Z8Ak7bsCQpToFz,v45UZ"kFb[V<NB_]o"/GZ/Gd}xDPFjBS3^++,R0P&(l=k
X)MJzV*$nB?wJd(';case"ko":return'*Zu6Kg~Z+/dS*wB&
IL;WbOH/K8T7Z1wa7i!{8i%9UL)!9ST8$3g]At0L0/-$6HUtz"-Vwq[lJRC--]_KKs/~NYEx56v[6&hma1+zhPXTq9GUZc.ZF8eiRRM}^;+k2!ClF3#B;%vf===W[lOtXu*gk19~r|`QrMs.v"";v6h?lG"@;f7Ra=QwHft~Yi!.mwP6D
kY1G)1PzP:?d+90$yvQHZpc2:M4N1BO5fRsN@MES2!E8BM#CJb.8uo.b2O;QS,X.(.6,%fD$/[/>+6c8qxS:C?eGL#+,!q]ej`F9XTz(Q_^T>u-fMWx505sDh
p;!A=x)5/EM]ukX=4_QT-(u6)l$.;6]">?$_B^S%y[LS+[-<:N?V-eOFh2?C3n@aPZgL&G)ivjmqo8sZC!sH"go1w$*&)Mo!xB60BUxEcSS;oH8muk=}$E;z+oZ$*.5Cacv!@drJd"c|#xF~`^
4!8ij
ix.hM`
h6W/P:8V!op;%5xjuQfwq%xVs~]D[~
Pqof6jd>n@|YM?ZKcY^O=vHVg.JT,DN$,mkZQd:`}3M1%b+6!0&YS.BrhhKo*Qq;$4PwXlFb;XH:I4l(Ed+17pK3e%h8vM6yHMM!y
n9g8iQ:yPH
1m>a6o&GCM22d+
4)!;+NKMd7Yf4>*&+Jf8`"2*>/+,[+,ZlGoFf_~6k"0K

j%@){.!I56>/KH
D(T;HPjz&^bQo-kW-);+pN28g1/,0+GlZ*.8<9i2Ar;p@L<jrsiPj>"KUz[UZKRl_y<gL3%,_ngC?9xLjv7)R`snRHr9PDi&*a63(oAQ*.gh1>-bLU$16}58vb>H[dItS$J_k"v~v%f%(hk`ntfW![!WyAk$v&rU1pM+.~TDad&.W_PvaDh;,~

_Ija%-Y+"_wh-b
YQOwc<qG5x<JOLv1T(S]4ija-L#H[YyKp;U[^!Z07j(uf&?oI^
@Yy3p|Ni7HZ&LGY^Ta8_%5#q;o3rN|78:pqqi$nlN]5/8s*lYE9W^2K,DowSai:OrF
HIINIigb{A%9UB(dO.H,zXw&gfP)biCW6R`t88y+[SGpJd540,mgw/68,/Kgz[aO6r=]Y8zQ<+sU1d/WFk_9s8|i]O95Zk1MJ@vl7Qcx[qAKv[f%Qe}6"0a#.V<J_fg6fBbpCE`r}n/bA8+H2"|&,
iwr)flp2S3DFTHgN/(/AOeVWf)ejUyzS"iP"E"<,C5*w_I?u}y.N8N%Lz,w_L9N"<%L%TV#Y}qG:RMHi8>H*
6=h^?@Pmp>c#2D2@sZlQ?075uGnP;H9zTb<OR]0umqoW@(;w
6=|o$&{?go
,kr(>h4{7ad$:w41Ldcw.G^/+x1e)fUZ,=3u1h[pn-9I"-"L1JYqN9*YQg*;fx?54#@D0pUk5rh6FRM/P)SRj,[HcgT*h)!s.39u&`,N&8#coZiE"dYr#v+??q*D,cetq;J6;N]u%
@mK/+rCDNw:l+0csZO(Du&sg*"^;5[!(Pc-bI+NJ[[&7#Og]h5M[fC?e8|
G@lR1",vlN"3m`Qa74rk/GPsC1nKX`6FsI[I_={n9F9.Nh3n`luU)rGvX_$M0I|-Ve"JEkUKi3"X2H}t6"KodXvC5
N<8vy4!46h|`O[x5tY4u
`/1N%RN%HzB!@@wpe4bw[U42,:14:lA)G"%Dn9P1Y%prptp)"g;tS<X{uq=$nuNPp?>>[T;!]K"~xtD,4Up@ept&9lw6T&m0$t;4D7:kL(Z)T(.MTBP#X.H9$8GR8d+2el^E#hIF8,kC1=m25Bc:rU;J
dHl3c1^q}>/MDv7oPq!A-%}G
FspD[iG1.jK<Vhjaiw$Bva`0;rS0dpbGl!v.Ft`/NwcLT%BQ_<@*nP(p)Y<#9KZjdfuu6pg?tQ)/Fh<ZE]wG::)7Fd#=(gi(8w%*^t,7e,W`N16kS`)rcPCUK()jbA]=4svFcVkk)C>,RF#ys~^q;ZNid$/7q
iYZH`DSJ#MZ>E<vkxnh*$U<r^DD^MJpE?]8Y&b9{H1FLg2Q)$(VUh]MVUG9n8KQDeWkG
nbxCM.AgCO6T5^ze=I(Sg>Q/E0`U*=%3f$~
A`)1J,d`o,S.[)LuLw9/2DJjqoUG_FClYn>RhUb`LB><bl4t_N<LwhzaXYQX$CxQP6z<)cR-nDn5r`^cv^gw-XM<YJHd/23CE#|#>w&@}:X]T
e(JkCbXtyw%,rMmekI~Zhn.MBMDlq&;`(I*qz<SNpm3dj7kcc*5j4SNZ
?zH~N/E@F954x[jK$_=X]2FnG9-6Buc@LWB=R#k,NyH
v%sO&c(OCK`YCB@{57kq$nar3Ct=GzW?o*_M6~U0G3TY[5mM0X1g@xl{G`0k.nStBm3wsYMt4ZtdbyJ<j_e>wlT])G=%D|-~:K7>qUI(.Cak3%F~:JoZDE=LR/x(0?u5P&G|8|qyrjVPItTX^l:+I^*Lis&*y
CnQ)=Z:TB#$]A!2F:3MJ/U#S5~7"l&%`Yoj;$4/-pOKdf]>HV2!w8k$3u7LtT~Il6"WKD7X%Xk@wOHQTZQ^W93,qEP`l=wD;,:L%/R7<qR;3hR#88DnE@}=*A>i"_NnZg78?_{:p-4nh>(+oAW7Z?z4s1ql[0G6^HUnpR<(!k9.^pqyIk0QFu}rqLk].lnj[z$SKcs*W6LlthkI*`"biia;iJx#E/H4i`7AV53dTia,/q&&EW`#RJ)BeMJq|,jx7.ZF|`6LHM>$8]&pPOtUh5p6.^|B@7<Z$JDIq5=ujTB@B)lsd0
KrPF.1ATFh5WE2U`I?DEjR.[e6nobPbi&aW^,^5vdfCXM25d[.FF?:q8T5%7PknnuT#Z#]b),S(,PLkH!lY#D,6mvr7_^]%GvR+&_=,,jm_SZgGt3Vl.%,pK!=I,)}g>#aG^"anBmdnLS0=%X9A?W]4R4V-~3[fi)rL25(w5.clayDKC)!us9k78uq:U,<+X$?AbW+u<`p?~mEj}L``Nk^:cx~oUq|)bNRl39dKWJZ5KK.bV:A$YN]gxA"hb[}E,-p$A3,xw<6g[tzjm]|-Zm"-E*|U=L3Wj[W`n7s"$:LTF=%O#nLNZB_=}E`J^_Rey;79^n;Q8>k-dmN72=1]:G}!DnG?vr9oCIhb+NheAicLBY?:GokT-8iM0J5VE%VH_)XkH0qMGP_8X(H-PQt8umcZ,^R<0@WpIEth0]efT0,icfOt>]tB#6Eux<^^`V{m`(kTc`GX@@o6(,l^?/To))En-TbX|GG4VR3H2WrF>`i;WsZMi`W[9Wmd/2BuLnIZiQYOPg_!6!lQLN,JB*>bMi%DcY![rfcB%7EosvXbm!(NrDfKM;@r$vTPtlEE>>2HCc}5;';}return"";}$Gn=LANG.crc32(get_compressed(LANG));$Fn=$_SESSION["translations"];if(!is_string($Fn)||$_SESSION["translations_version"]!=$Gn){$Fn=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$Fn;$_SESSION["translations_version"]=$Gn;}Lang::$translations=[];foreach(explode("\n",$Fn)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$W,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($xc);abstract
function
query($G,$Vn=false);function
multi_query($G){return$this->multi=$this->query($G);}function
store_result(){return$this->multi;}function
next_result(){return
false;}function
inTransaction(){return
false;}function
begin(){return!!$this->query("BEGIN");}function
commit(){return!!$this->query("COMMIT");}function
rollback(){return!!$this->query("ROLLBACK");}}if(extension_loaded('pdo')){abstract
class
PdoDb
extends
SqlDb{protected$pdo;function
dsn($kd,$W,$E,array$Ui=[],$Bb='PDO'){if(strpos($kd,"\0")!==false)return
lang(32);$Ui[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$Ui[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$Bb($kd,$W,$E,$Ui);}catch(\Exception$Ld){return$Ld->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$Vn=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(33);}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$Cd,$m)=$H->errorInfo();if(!$I&&$m!=""){$this->errno=$Cd;$this->error=$m;$this->multi=false;return
true;}return$I;}function
inTransaction(){return$this->pdo->inTransaction();}function
begin(){return$this->store_error(adminer()->executeQuery("BEGIN",function(){return$this->pdo->beginTransaction();}));}function
commit(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("COMMIT",function(){return$this->pdo->commit();}));}function
rollback(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("ROLLBACK",function(){return$this->pdo->rollBack();}));}}class
PdoResult
extends
\PDOStatement{var$_offset=0,$num_rows;function
fetch_assoc(){return$this->fetch_array(\PDO::FETCH_ASSOC);}function
fetch_row(){return$this->fetch_array(\PDO::FETCH_NUM);}private
function
fetch_array($Hh){$I=$this->fetch($Hh);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($bk=15;$bk<17;$bk++){$I=sprintf("%.$bk"."G",$X);if((float)$I===$X)return$I;}return
sprintf("%.17G",$X);}return(is_resource($X)?stream_get_contents($X):$X);}function
fetch_field(){return(object)$this->getColumnMeta($this->_offset++);}}}function
add_driver($t,$B){SqlDriver::$drivers[$t]=$B;}function
get_driver($t){return
SqlDriver::$drivers[$t];}abstract
class
SqlDriver{static$instance;static$drivers=[];static$extensions=[];static$jush;static$passwords=true;static$serverSchemes=[];static$serverPorts=[];static$serverSocket=false;static$serverPath=false;static$serverFile=false;protected$conn;protected$types=[];var$delimiter=";";var$insertFunctions=[];var$editFunctions=[];var$unsigned=[];var$fulltextOperator="AGAINST";var$functions=[];var$grouping=[];var$onActions="RESTRICT|NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$partitionBy=[];var$inout="IN|OUT|INOUT";var$enumLength="'(?:''|[^'\\\\]|\\\\.)*'";var$generated=[];var$primary="";var$query="";static
function
jushModule(){return"";}static
function
jushAutocomplete(array$U,$zm){$bn=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$bn[$S]=[];}foreach(driver()->allFields()as$S=>$o){foreach($o
as$n)$bn[$S][]=$n["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($bn).", ".json_encode($zm).")";}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if(static::$serverFile)$Fj=server_parts(["path"=>$N]);else{$Fj=parse_server($N);if(!$Fj||($Fj["scheme"]&&!in_array($Fj["scheme"],static::$serverSchemes))||($Fj["socket"]&&!static::$serverSocket)||($Fj["path"]&&!static::$serverPath)||(substr($Fj["host"],0,1)=="/"&&!static::$serverSocket))return
lang(34);if($Fj["port"]!=""&&($Fj["port"]>65535||($Fj["port"]<1024&&!in_array($Fj["port"],static::$serverPorts))))return
lang(35);}$g=new
Db;return($g->attach($Fj,$W,$E)?:$g);}static
function
disconnect(){}function
__construct(Db$g){$this->conn=$g;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$n){}function
unconvertFunction(array$n){}function
select($S,array$M,array$Z,array$Pe,array$C=[],$z=1,$D=0,$jk=false){$gg=(count($Pe)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$Pe,$C,$z,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$z&&$Pe&&$gg&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($Pe&&$gg?"\nGROUP BY ".implode(", ",$Pe):"").($C?"\nORDER BY ".implode(", ",$C):""),$z,($D?$z*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$z&&!$jk?1:0));if($jk)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$vk,$z=0){$G="FROM ".table($S);return
queries("DELETE".($z?limit1($S,$G,$vk):" $G$vk"));}function
update($S,array$O,$vk,$z=0,$Gl="\n"){$Bo=[];foreach($O
as$x=>$X)$Bo[]="$x = $X";$G=table($S)." SET$Gl".implode(",$Gl",$Bo);return
queries("UPDATE".($z?limit1($S,$G,$vk,$Gl):" $G$vk"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$hk){foreach($K
as$O){$Z=[];foreach($O
as$x=>$X){if(isset($hk[idf_unescape($x)]))$Z[]="$x = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$qn){}function
operators($Nm){return[];}function
convertSearch($u,array$X,array$n){return$u;}function
value($X,array$n){return(method_exists($this->conn,'value')?$this->conn->value($X,$n):$X);}function
quoteBinary($nl){return
q($nl);}function
md5($d,array$n){}function
typeName(\stdClass$n){return(isset($n->native_type)?$n->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($B,$kg=false){}function
inheritsFrom($S){return[];}function
inheritedTables($S){return[];}function
partitionsInfo($S){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($k,$L=""){return
information_schema($k,$L);}function
lineComment(){return"--";}function
blockComment(){return'/\*';}function
quoteStart(){return"['\"]|".$this->blockComment()."|".$this->lineComment();}function
quoteEnd($P){return($P=='/*'?'\*/':(preg_match("(^".$this->lineComment().")",$P)?"\n":preg_quote($P).($this->hasCStyleEscapes()?'|(\\\\.)':'')));}function
engines(){return[];}function
supportsIndex(array$T){return!is_view($T);}function
supportsAlterIndex(array$T){return
true;}function
supportsAlterTable(array$Nm){return
true;}function
indexAlgorithms(array$Nm){return[];}function
indexOpclasses(){return[];}function
shadowTables($S){return[];}function
routineTriggers($B){return[];}function
fulltextSql($B,array$v,$G,$cb){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$v["columns"])).") AGAINST (".q($G).($cb?" IN BOOLEAN MODE":"").")";}function
checkConstraints($S){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($S):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($S).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$I=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$S=>$V)$I[$S]=array_values(fields($S));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$J){$J["null"]=($J["nullable"]=="YES");$I[$J["tab"]][]=$J;}}return$I;}}add_driver("pgsql","PostgreSQL");if(isset($_GET["pgsql"])){define('Adminer\DRIVER',"pgsql");if(extension_loaded("pgsql")&&$_GET["ext"]!="pdo"){class
PgsqlDb
extends
SqlDb{var$extension="PgSQL";var$timeout=0;private$link,$string;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Uj=$N["port"];$sf=($N["host"]?:$N["socket"]);$this->string="host='$sf'".($Uj?" port=$Uj":"")." user='".addcslashes($W,"'\\")."' password='".addcslashes($E,"'\\")."'";$wm=adminer()->connectSsl();if(isset($wm["mode"]))$this->string
.=" sslmode=$wm[mode]";if(strpos($this->string.$k,"\0")!==false)return
lang(32);$Fd=php_errors(function()use($k){$this->link=pg_connect("$this->string dbname='".($k!=""?addcslashes($k,"'\\"):"postgres")."'",PGSQL_CONNECT_FORCE_NEW);if(!$this->link&&$k!="")$this->link=pg_connect("$this->string dbname='postgres'",PGSQL_CONNECT_FORCE_NEW);});if($this->link){adminer()->executeQuery("SET client_encoding TO 'UTF8'",function(){return!pg_set_client_encoding($this->link,"UTF8");});}return($this->link?'':(string)end($Fd));}function
quote($R){return
pg_escape_literal($this->link,$R);}function
value($X,array$n){return($n["type"]=="bytea"&&$X!==null?pg_unescape_bytea($X):$X);}function
select_db($xc){if($xc==pg_dbname($this->link))return
true;$Fd=php_errors(function()use($xc,&$I){$I=pg_connect("$this->string dbname='".addcslashes($xc,"'\\")."'",PGSQL_CONNECT_FORCE_NEW);});if($I)$this->link=$I;elseif($Fd)$this->error=end($Fd);return$I;}function
close(){$this->link=@pg_connect("$this->string dbname='postgres'");}function
query($G,$Vn=false){if(self::$untrusted)$H=($this->execute("BEGIN READ ONLY")?$this->execute($G,[]):false);else$H=$this->execute($G);$this->error="";if(!$H){$this->error=pg_last_error($this->link);$I=false;}elseif(!pg_num_fields($H)&&pg_result_status($H)!=PGSQL_TUPLES_OK){$this->affected_rows=pg_affected_rows($H);$I=true;}else$I=new
Result($H);if(self::$untrusted)$this->execute("COMMIT");if($this->timeout){$this->timeout=0;$this->query("RESET statement_timeout");}return$I;}private
function
execute($G,$uj=null){return
adminer()->executeQuery($G,function()use($G,$uj){return($uj===null?@pg_query($this->link,$G):@pg_query_params($this->link,$G,$uj));});}function
warnings(){if(PHP_VERSION_ID>=70100){$I=implode("\n",pg_last_notice($this->link,PGSQL_NOTICE_ALL));pg_last_notice($this->link,PGSQL_NOTICE_CLEAR);}else$I=pg_last_notice($this->link);return
nl_br(h($I));}function
inTransaction(){$Q=pg_transaction_status($this->link);return$Q==PGSQL_TRANSACTION_INTRANS||$Q==PGSQL_TRANSACTION_INERROR;}function
copyFrom($S,array$K){$Fd=[];$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K,&$Fd){$Fd=php_errors(function()use($S,$K,&$I){$I=pg_copy_from($this->link,$S,$K);});return$I;});$this->error=(string)end($Fd);return$I;}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=pg_num_rows($H);}function
fetch_assoc(){return
pg_fetch_assoc($this->result);}function
fetch_row(){return
pg_fetch_row($this->result);}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->orgtable=pg_field_table($this->result,$d);$I->name=pg_field_name($this->result,$d);$I->native_type=pg_field_type($this->result,$d);return$I;}}}elseif(extension_loaded("pdo_pgsql")){class
PgsqlDb
extends
PdoDb{var$extension="PDO_PgSQL";var$timeout=0;private$string,$username,$password,$database;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$k=adminer()->database();$Uj=$N["port"];$sf=($N["host"]?:$N["socket"]);$this->string="pgsql:host='$sf'".($Uj?" port=$Uj":"")." client_encoding=utf8";$wm=adminer()->connectSsl();if(isset($wm["mode"]))$this->string
.=" sslmode=$wm[mode]";$this->username=$W;$this->password=$E;$this->database=($k!=""?$k:"postgres");return$this->dsn("$this->string dbname='".addcslashes($this->database,"'\\")."'",$W,$E);}function
select_db($xc){if($xc!=$this->database){$m=$this->dsn("$this->string dbname='".addcslashes($xc,"'\\")."'",$this->username,$this->password);if($m!=""){$this->error=$m;return
false;}$this->database=$xc;}return
true;}function
query($G,$Vn=false){$I=(self::$untrusted?$this->readOnlyQuery($G):parent::query($G,$Vn));if($this->timeout){$this->timeout=0;parent::query("RESET statement_timeout");}return$I;}private
function
readOnlyQuery($G){$this->error="";if(!$this->execute("BEGIN READ ONLY"))return
false;$I=$this->execute($G,[]);if($I)$this->store_result($I);$this->execute("COMMIT");return$I;}private
function
execute($G,$uj=null){return
adminer()->executeQuery($G,function()use($G,$uj){$H=($uj===null?$this->pdo->query($G):$this->pdo->prepare($G));if($H&&($uj===null||$H->execute($uj)))return$H;list(,$this->errno,$this->error)=($H?$H->errorInfo():$this->pdo->errorInfo());if(!$this->error)$this->error=lang(33);return
false;});}function
warnings(){}function
copyFrom($S,array$K){$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K){return$this->pdo->pgsqlCopyFromArray($S,$K);});$this->error=idx($this->pdo->errorInfo(),2)?:'';return$I;}function
close(){}}}if(class_exists('Adminer\PgsqlDb')){class
Db
extends
PgsqlDb{function
multi_query($G){if(preg_match('~\bCOPY\s+(.+?)\s+FROM\s+stdin;\n?(.*)\n\\\\\.$~is',str_replace("\r\n","\n",$G),$A)){$K=explode("\n",$A[2]);$this->multi=false;$this->affected_rows=count($K);return$this->copyFrom($A[1],$K);}return
parent::multi_query($G);}}}class
Driver
extends
SqlDriver{static$extensions=["PgSQL","PDO_PgSQL"];static$jush="pgsql";static$serverSocket=true;var$functions=["char_length","lower","round","to_hex","to_timestamp","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$nsOid="(SELECT oid FROM pg_namespace WHERE nspname = current_schema())";private$userTypes=[];function
operators($Nm){return["=","<",">","<=",">=","!=","~","~*","!~","LIKE","LIKE %%","ILIKE","ILIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT ILIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g))return$g;$Eo=get_val("SELECT version()",0,$g);$g->flavor=(preg_match('~CockroachDB~',$Eo)?'cockroach':'');$g->server_info=preg_replace('~^\D*([\d.]+[-\w]*).*~','\1',$Eo);if(min_version(9,0,$g))$g->query("SET application_name = 'Adminer'");if($g->flavor=='cockroach')add_driver(DRIVER,"CockroachDB");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["smallint"=>5,"integer"=>10,"bigint"=>19,"boolean"=>1,"numeric"=>0,"real"=>7,"double precision"=>16,"money"=>20],lang(37)=>["date"=>10,"time"=>8,"timestamp"=>19,"timestamptz"=>25,"interval"=>0],lang(38)=>["character"=>0,"character varying"=>0,"text"=>0,"tsquery"=>0,"tsvector"=>0,"uuid"=>0,"xml"=>0],lang(39)=>["bit"=>0,"bit varying"=>0,"bytea"=>0],lang(40)=>["cidr"=>43,"inet"=>43,"macaddr"=>17,"macaddr8"=>23,"txid_snapshot"=>0],lang(41)=>["box"=>0,"circle"=>0,"line"=>0,"lseg"=>0,"path"=>0,"point"=>0,"polygon"=>0],];if(min_version(9.2,0,$g)){$this->types[lang(38)]["json"]=4294967295;$this->types[lang(42)]=["int4range"=>0,"int8range"=>0,"numrange"=>0,"daterange"=>0,"tsrange"=>0,"tstzrange"=>0];if(min_version(9.4,0,$g))$this->types[lang(38)]["jsonb"]=4294967295;}$this->insertFunctions=["char"=>"md5","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date|time"=>"+ interval/- interval","char|text"=>"||",];if(min_version(12,0,$g)){$this->generated[]="STORED";if(min_version(18,0,$g))$this->generated[]="VIRTUAL";}$this->partitionBy=["RANGE","LIST"];if(!$g->flavor)$this->partitionBy[]="HASH";}function
enumLength(array$n){$Ai=$this->userTypes[$n["type"]];return($Ai&&!preg_match('~]$~',$n["length"])?type_values($Ai):"");}function
setUserTypes(array$Un){$this->userTypes=array_flip($Un);$this->types[lang(0)]=array_fill_keys(array_keys($this->userTypes),0);}function
insertReturning($S){$Na=array_filter(fields($S),function($n){return$n['auto_increment'];});return(count($Na)==1?" RETURNING ".idf_escape(key($Na)):"");}function
insertUpdate($S,array$K,array$hk){$e=array_keys(reset($K));$Ub=[];$go=[];foreach($e
as$x){if(isset($hk[idf_unescape($x)]))$Ub[]=$x;else$go[]="$x = EXCLUDED.$x";}if(!$Ub||!min_version(9.5)||count($Ub)!=count($hk))return
parent::insertUpdate($S,$K,$hk);$ck="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Fm="\nON CONFLICT (".implode(", ",$Ub).")".($go?" DO UPDATE SET ".implode(", ",$go):" DO NOTHING");$Bo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Bo&&strlen($ck)+$y+strlen($Y)+strlen($Fm)>1e6){if(!queries($ck.implode(",\n",$Bo).$Fm))return
false;$Bo=[];$y=0;}$Bo[]=$Y;$y+=strlen($Y)+2;}return
queries($ck.implode(",\n",$Bo).$Fm);}function
slowQuery($G,$qn){$this->conn->query("SET statement_timeout = ".(1000*$qn));$this->conn->timeout=1000*$qn;return$G;}function
convertSearch($u,array$X,array$n){$Lj=preg_match('(LIKE|^!?~)',$X["op"]);$Yh=preg_match('~^(character( varying)?|text|citext|bpchar|name)$~',$n["type"])||(!$Lj&&preg_match('~'.number_type().'|^(date|time|timetz|timestamp|timestamptz|boolean|uuid|inet|cidr|macaddr8?)$~',$n["type"]));return($Yh&&!preg_match('~\[]$~',$n["full_type"])?$u:"CAST($u AS text)");}function
quoteBinary($nl){return"decode('".bin2hex($nl)."', 'hex')";}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5($d)";}function
warnings(){return$this->conn->warnings();}function
errorLine($G){return(preg_match('~^LINE (\d+):~m',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$kg=false){$Tg=["information_schema"=>"infoschema","pg_catalog"=>($kg?"view":"catalog"),];$_=$Tg[$_GET["ns"]];if($_)return"$_-".str_replace("_","-",$B).".html";}function
inheritsFrom($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_class JOIN pg_inherits ON inhparent = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhrelid = ".$this->tableOid($S)." ORDER BY 2, 1");}function
inheritedTables($S){return
get_rows("SELECT relname AS table, nspname AS ns FROM pg_inherits JOIN pg_class ON inhrelid = oid JOIN pg_namespace ON relnamespace = pg_namespace.oid WHERE inhparent = ".$this->tableOid($S)." ORDER BY 2, 1");}function
partitionsInfo($S){$J=(min_version(10)?$this->conn->query("SELECT * FROM pg_partitioned_table WHERE partrelid = ".$this->tableOid($S))->fetch_assoc():null);if($J){$c=get_vals("SELECT attname FROM pg_attribute WHERE attrelid = $J[partrelid] AND attnum IN (".str_replace(" ",", ",$J["partattrs"]).")");$fb=['h'=>'HASH','l'=>'LIST','r'=>'RANGE'];return["partition_by"=>$fb[$J["partstrat"]],"partition"=>implode(", ",array_map('Adminer\idf_escape',$c)),];}return[];}function
routineTriggers($B){return
get_rows("SELECT nspname AS ns, relname AS table, tgname AS trigger
FROM pg_trigger
JOIN pg_class ON tgrelid = pg_class.oid
JOIN pg_namespace ON relnamespace = pg_namespace.oid
WHERE NOT tgisinternal AND tgfoid = substring(".q($B).", '[0-9]+\$')::oid
ORDER BY 1, 2, 3");}function
tableOid($S){return"(SELECT oid FROM pg_class WHERE relnamespace = $this->nsOid AND relname = ".q($S)." AND relkind IN ('r', 'm', 'v', 'f', 'p'))";}function
allFields(){$I=[];$K=get_rows("SELECT c.relname AS tab, a.attname AS field, a.attnotnull::int,
	format_type(a.atttypid, a.atttypmod) AS full_type, i.indrelid AS primary
FROM pg_class c
JOIN pg_attribute a ON a.attrelid = c.oid AND a.attnum > 0 AND NOT a.attisdropped
LEFT JOIN pg_index i ON i.indrelid = c.oid AND i.indisprimary AND a.attnum = ANY(i.indkey)
WHERE c.relnamespace = $this->nsOid
AND c.relkind IN ('r', 'm', 'v', 'f', 'p')".(min_version(10)?"
AND c.relispartition IS NOT TRUE":"")."
ORDER BY c.relname, a.attnum",$this->conn);foreach($K
as$J){parse_full_type($J);$J["null"]=!$J["attnotnull"];$I[$J["tab"]][]=$J;}return$I;}function
indexAlgorithms(array$Nm){static$I=[];if(!$I)$I=get_vals("SELECT amname FROM pg_am".(min_version(9.6)?" WHERE amtype = 'i'":"")." ORDER BY amname = '".($this->conn->flavor=='cockroach'?"prefix":"btree")."' DESC, amname");return$I;}function
indexOpclasses(){static$I=[];if(!$I&&$this->conn->flavor!='cockroach')$I=get_vals("SELECT DISTINCT opcname FROM pg_catalog.pg_opclass WHERE NOT opcdefault ORDER BY opcname");return$I;}function
supportsIndex(array$T){return$T["Engine"]!="view";}function
hasCStyleEscapes(){static$hb;if($hb===null)$hb=(get_val("SHOW standard_conforming_strings",0,$this->conn)=="off");return$hb;}function
quoteStart(){return"(?<![\\w\$\x80-\xFF])[eE]'|\\\$(?:[a-zA-Z]\\w*)?\\\$|".parent::quoteStart();}function
quoteEnd($P){return(preg_match("~^e'~i",$P)?"'|(\\\\.)":parent::quoteEnd($P));}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^pg_~',$L):in_array($k,["postgres","template1"])||($this->conn->flavor=='cockroach'&&$k=="system"));}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return($_POST["schema_style"]===""&&$_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($te){return
get_vals("SELECT datname FROM pg_database
WHERE datallowconn = TRUE AND has_database_privilege(datname, 'CONNECT')
ORDER BY datname");}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return(preg_match('~^INTO~',$G)?limit($G,$Z,1,0,$Gl):" $G".(is_view(table_status1($S))?$Z:$Gl."WHERE (tableoid, ctid) = (SELECT tableoid, ctid FROM ".table($S).$Z.$Gl."LIMIT 1)"));}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_key_vals("SELECT datname, datcollate FROM pg_database");return$I[$k];}function
logged_user(){return
get_val("SELECT user");}function
tables_list(){$G="SELECT table_name, table_type FROM information_schema.tables WHERE table_schema = current_schema()";if(support("materializedview"))$G
.="
UNION ALL
SELECT matviewname, 'MATERIALIZED VIEW'
FROM pg_matviews
WHERE schemaname = current_schema()";$G
.="
ORDER BY 1";return
get_key_vals($G);}function
count_tables(array$j){$I=[];foreach($j
as$k){if(connection()->select_db($k))$I[$k]=count(tables_list());}return$I;}function
table_status($B="",$Zd=false){static$ef;if($ef===null)$ef=get_val("SELECT 'pg_table_size'::regproc");$Kl=(!$Zd&&min_version(10));$I=[];foreach(get_rows("SELECT
	relname AS \"Name\",
	CASE relkind WHEN 'v' THEN 'view' WHEN 'm' THEN 'materialized view' ELSE 'table' END AS \"Engine\"".($ef?",
	pg_table_size(c.oid) AS \"Data_length\",
	pg_indexes_size(c.oid) AS \"Index_length\"":"").",
	obj_description(c.oid, 'pg_class') AS \"Comment\",
	".(min_version(12)?"''":"CASE WHEN relhasoids THEN 'oid' ELSE '' END")." AS \"Oid\",
	reltuples AS \"Rows\",
	EXISTS (SELECT 1 FROM pg_index WHERE indrelid = c.oid AND NOT indisvalid)::int AS invalid_index,
	".($Kl?"seq.last_value":"NULL")." AS \"Auto_increment\"".(min_version(10)?",
	relispartition::int AS dependent,
	CASE WHEN relispartition THEN (SELECT p.relname FROM pg_inherits JOIN pg_class p ON p.oid = inhparent WHERE inhrelid = c.oid) END AS partition_of":"")."
FROM pg_class c
".($Kl?"LEFT JOIN (
	SELECT d.refobjid, max(s.last_value) AS last_value
	FROM pg_depend d
	JOIN pg_class sc ON sc.oid = d.objid AND sc.relkind = 'S' AND sc.relnamespace = ".driver()->nsOid."
	JOIN pg_sequences s ON s.schemaname = current_schema() AND s.sequencename = sc.relname
	WHERE d.classid = 'pg_class'::regclass AND d.refclassid = 'pg_class'::regclass AND d.deptype IN ('a', 'i')
	".($B!=""?"AND d.refobjid = ".driver()->tableOid($B):"")."
	GROUP BY d.refobjid
) seq ON seq.refobjid = c.oid
":"")."WHERE relkind IN ('r', 'm', 'v', 'f', 'p')
AND relnamespace = ".driver()->nsOid."
".($B!=""?"AND relname = ".q($B):"ORDER BY relname"))as$J)$I[$J["Name"]]=$J;return$I;}function
is_view(array$T){return
in_array($T["Engine"],["view","materialized view"]);}function
fk_support(array$T){return
true;}function
parse_full_type(array&$J){static$xa=['timestamp without time zone'=>'timestamp','timestamp with time zone'=>'timestamptz','time without time zone'=>'time','time with time zone'=>'timetz',];preg_match('~([^([]+)(\((.*)\))?([a-z ]+)?((\[[0-9]*])*)$~',$J["full_type"],$A);list(,$V,$y,$J["length"],$oa,$Ga)=$A;$J["length"].=$Ga;$vb=$V.$oa;if(isset($xa[$vb])){$J["type"]=$xa[$vb];$J["full_type"]=$J["type"].$y.$Ga;}else{$Wn=idf_unescape($V);$J["type"]=(is_user_type($Wn)?$Wn:$V);$J["full_type"]=$J["type"].$y.$oa.$Ga;}}function
fields($S){$I=[];foreach(get_rows("SELECT
	a.attname AS field,
	format_type(a.atttypid, a.atttypmod) AS full_type,
	pg_get_expr(d.adbin, d.adrelid) AS default,
	a.attnotnull::int,
	i.indrelid AS primary,
	t.typcategory,
	col_description(a.attrelid, a.attnum) AS comment".(min_version(10)?",
	a.attidentity".(min_version(12)?",
	a.attgenerated":""):"")."
FROM pg_attribute a
JOIN pg_type t ON t.oid = a.atttypid
LEFT JOIN pg_attrdef d ON a.attrelid = d.adrelid AND a.attnum = d.adnum
LEFT JOIN pg_index i ON a.attrelid = i.indrelid AND a.attnum = ANY(i.indkey) AND i.indisprimary
WHERE a.attrelid = ".driver()->tableOid($S)."
AND NOT a.attisdropped
AND a.attnum > 0
ORDER BY a.attnum")as$J){parse_full_type($J);$J["default_sql"]=($J["default"]!==null&&!$J["attidentity"]&&!$J["attgenerated"]&&!preg_match("~^(('(?:[^']|'')*'|NULL)(::[^,)]+)?|[-+]?[\\d.]+|true|false)$~s",$J["default"]));if(in_array($J['attidentity'],['a','d']))$J['default']='GENERATED '.($J['attidentity']=='d'?'BY DEFAULT':'ALWAYS').' AS IDENTITY';$J["generated"]=idx(["s"=>"STORED","v"=>"VIRTUAL"],$J["attgenerated"],"");$J["composite"]=($J["typcategory"]=="C");$J["null"]=!$J["attnotnull"];$J["auto_increment"]=$J['attidentity']||preg_match('~^nextval\(~i',$J["default"])||preg_match('~^unique_rowid\(~',$J["default"]);$J["privileges"]=["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1];if(!$J['generated']&&preg_match('~(.+)::[^,)]+(.*)~',$J["default"],$A)&&($A[2]!=""||preg_match("~^('.*'|NULL)\$~s",$A[1])))$J["default"]=($A[1]=="NULL"?null:idf_unescape($A[1]).$A[2]);$I[$J["field"]]=$J;}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$Um=driver()->tableOid($S);$e=get_key_vals("SELECT attnum, attname FROM pg_attribute WHERE attrelid = $Um AND attnum > 0",$h);foreach(get_rows("SELECT relname, indisunique::int, indisprimary::int, indisvalid::int, indkey, indoption, amname,
	pg_get_expr(indpred, indrelid, true) AS partial, pg_get_expr(indexprs, indrelid) AS indexpr".($h->flavor=='cockroach'?"":",
	(SELECT string_agg(CASE WHEN opcdefault THEN '' ELSE opcname END, ' ' ORDER BY s)
		FROM generate_subscripts(indclass, 1) AS s JOIN pg_catalog.pg_opclass ON pg_opclass.oid = indclass[s]) AS opclasses")."
FROM pg_index
JOIN pg_class ON indexrelid = oid
JOIN pg_am ON pg_am.oid = pg_class.relam
WHERE indrelid = $Um
ORDER BY indisprimary DESC, indisunique DESC",$h)as$J){$Pk=$J["relname"];$I[$Pk]["type"]=($J["indisprimary"]?"PRIMARY":($J["indisunique"]?"UNIQUE":"INDEX"));$I[$Pk]["columns"]=[];$I[$Pk]["descs"]=[];$I[$Pk]["algorithm"]=$J["amname"];$I[$Pk]["partial"]=$J["partial"];$I[$Pk]["invalid"]=!$J["indisvalid"];$Mf=preg_split('~(?<=\)), (?=\()~',$J["indexpr"]);foreach(explode(" ",$J["indkey"])as$Nf)$I[$Pk]["columns"][]=($Nf?$e[$Nf]:array_shift($Mf));foreach(explode(" ",$J["indoption"])as$Of)$I[$Pk]["descs"][]=(intval($Of)&1?'1':null);$I[$Pk]["opclasses"]=($J["opclasses"]!=""?explode(" ",$J["opclasses"]):[]);$I[$Pk]["lengths"]=[];}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("SELECT conname, condeferrable::int AS deferrable, condeferred::int AS deferred, pg_get_constraintdef(oid) AS definition
FROM pg_constraint
WHERE conrelid = ".driver()->tableOid($S)."
AND contype = 'f'::char
ORDER BY conkey, conname")as$J){$J['deferrable']=($J['deferrable']?'':'NOT ').'DEFERRABLE'.($J['deferred']?' INITIALLY DEFERRED':'');if(preg_match('~FOREIGN KEY\s*\((.+)\)\s*REFERENCES (.+)\((.+)\)(.*)$~iA',$J['definition'],$A)){$J['source']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[1])));if(preg_match('~^(("([^"]|"")+"|[^"]+)\.)?"?("([^"]|"")+"|[^"]+)$~',$A[2],$ch)){$J['ns']=idf_unescape($ch[2]);$J['table']=idf_unescape($ch[4]);}$J['target']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[3])));$J['on_delete']=(preg_match("~ON DELETE (".driver()->onActions.")~",$A[4],$ch)?$ch[1]:'NO ACTION');$J['on_update']=(preg_match("~ON UPDATE (".driver()->onActions.")~",$A[4],$ch)?$ch[1]:'NO ACTION');$I[$J['conname']]=$J;}}return$I;}function
view($B){return["select"=>trim(get_val("SELECT pg_get_viewdef(".driver()->tableOid($B).")"))];}function
collations(){return(isset($_GET["database"])&&DB==""&&connection()->flavor!='cockroach'&&min_version(13)?get_vals("SELECT DISTINCT collcollate FROM pg_collation WHERE collprovider = 'c' ORDER BY 1"):[]);}function
information_schema($k,$L=""){$Lm=["information_schema","pg_catalog","pg_toast"];if(connection()->flavor=='cockroach'){$Lm[]="crdb_internal";$Lm[]="pg_extension";}return
in_array($L!=""?$L:get_schema(),$Lm);}function
error(){$I=h(connection()->error);if(preg_match('~^(.*\n)?([^\n]*)\n( *)\^(\n.*)?$~s',$I,$A))$I=$A[1].preg_replace('~((?:[^&]|&[^;]*;){'.strlen($A[3]).'})(.*)~','\1<b>\2</b>',$A[2]).$A[4];return
nl_br($I);}function
create_database($k,$Ib){return
queries("CREATE DATABASE ".idf_escape($k).($Ib?" TEMPLATE template0 LOCALE ".q($Ib):""));}function
drop_databases(array$j){connection()->close();return
apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');}function
rename_database($B,$Ib){connection()->close();return!!queries("ALTER DATABASE ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$ve,$f,$yd,$Ib,$Na,$Cj){$b=[];$uk=[];if($S!=""&&$S!=$B)$uk[]="ALTER TABLE ".table($S)." RENAME TO ".table($B);$Hl="";$fj=($S!=""?fields($S):[]);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b[]="DROP $d";else{$ej=$fj[$n[0]];$cj=($ej?process_field($ej,$ej):[]);$zo=$X[5];unset($X[5]);if($n[0]==""){if(isset($X[6]))$X[1]=($X[1]==" bigint"?" big":($X[1]==" smallint"?" small":" "))."serial";$b[]=($S!=""?"ADD ":"  ").implode($X);if(isset($X[6]))$b[]=($S!=""?"ADD":" ")." PRIMARY KEY ($X[0])";}else{if($d!=$X[0])$uk[]="ALTER TABLE ".table($B)." RENAME $d TO $X[0]";if($X[1]!=$cj[1])$b[]="ALTER $d TYPE$X[1]";if($X[3]!=$cj[3]||isset($X[6])!=isset($cj[6])){$Il=$S."_".idf_unescape($X[0])."_seq";$b[]="ALTER $d ".($X[3]?"SET".preg_replace('~GENERATED ALWAYS(.*) (STORED|VIRTUAL)~','EXPRESSION\1',$X[3]):(isset($X[6])?"SET DEFAULT nextval(".q($Il).")":"DROP DEFAULT"));if(isset($X[6]))$Hl="CREATE SEQUENCE IF NOT EXISTS ".idf_escape($Il)." OWNED BY ".idf_escape($S).".$X[0]";}if($X[2]!=$cj[2])$b[]="ALTER $d ".($X[2]==" NULL"?"DROP NOT":"SET").$X[2];}if($zo!=$cj[5])$uk[]="COMMENT ON COLUMN ".table($B).".$X[0] IS ".($zo!=""?substr($zo,9):"''");}}if($S==""){$b=array_merge($b,$ve);$Q="";if($Cj){$Eb=(connection()->flavor=='cockroach');$Q=" PARTITION BY $Cj[partition_by]($Cj[partition])";if($Cj["partition_by"]=='HASH'){$Dj=+$Cj["partitions"];for($s=0;$s<$Dj;$s++)$uk[]="CREATE TABLE ".idf_escape($B."_$s")." PARTITION OF ".idf_escape($B)." FOR VALUES WITH (MODULUS $Dj, REMAINDER $s)";}else{$ek="MINVALUE";foreach($Cj["partition_names"]as$s=>$X){$Y=$Cj["partition_values"][$s];$yj=" VALUES ".($Cj["partition_by"]=='LIST'?"IN ($Y)":"FROM ($ek) TO ($Y)");if($Eb)$Q
.=($s?",":" (")."\n  PARTITION ".(preg_match('~^DEFAULT$~i',$X)?$X:idf_escape($X))."$yj";else$uk[]="CREATE TABLE ".idf_escape($B."_$X")." PARTITION OF ".idf_escape($B)." FOR$yj";$ek=$Y;}$Q
.=($Eb?"\n)":"");}}array_unshift($uk,"CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");}else{if($b)array_unshift($uk,"ALTER TABLE ".table($S)."\n".implode(",\n",$b));if($ve)$uk[]="ALTER TABLE ".table($B)."\n".implode(",\n",$ve);}if($Hl)array_unshift($uk,$Hl);if($f!==null)$uk[]="COMMENT ON TABLE ".table($B)." IS ".q($f);foreach($uk
as$G){if(!queries($G))return
false;}if($Na!=""){foreach(fields($B)as$de=>$n){if($n["auto_increment"])return!!queries("SELECT setval(pg_get_serial_sequence(".q(table($B)).", ".q($de)."), $Na)");}}return
true;}function
alter_indexes($S,$b){$i=[];$fd=[];$uk=[];$Sb=(support("concurrent_indexes")&&$_POST["concurrently"]?" CONCURRENTLY":"");foreach($b
as$X){if($X[0]=="UNIQUE"&&$X[2]=="DROP"&&!get_val("SELECT 1 FROM pg_constraint JOIN pg_class ON conindid = pg_class.oid WHERE conrelid = ".driver()->tableOid($S)." AND relname = ".q($X[1])))$X[0]="INDEX";if($X[0]!="INDEX")$i[]=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");elseif($X[2]=="DROP")$fd[]=idf_escape($X[1]);else$uk[]="CREATE INDEX$Sb ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S).($X[3]?" USING $X[3]":"")." (".implode(", ",$X[2]).")".($X[4]?" WHERE $X[4]":"");}if($i)array_unshift($uk,"ALTER TABLE ".table($S).implode(",",$i));if($fd){$uk=array_merge(($Sb?array_map(function($u){return"DROP INDEX CONCURRENTLY $u";},$fd):["DROP INDEX ".implode(", ",$fd)]),$uk);}foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
truncate_tables(array$U){return!!queries("TRUNCATE ".implode(", ",array_map('Adminer\table',$U)));}function
drop_kinds(array$U){$I=["MATERIALIZED VIEW"=>[],"VIEW"=>[],"TABLE"=>[]];foreach($U
as$B=>$T)$I[strtoupper($T["Engine"])][]=table($B);return
array_filter($I);}function
drop_views(array$Go){return
drop_tables($Go);}function
drop_tables(array$U){$_m=[];foreach($U
as$S)$_m[$S]=table_status1($S);foreach(drop_kinds($_m)as$vg=>$Xh){if(!queries("DROP $vg ".implode(", ",$Xh)))return
false;}return
true;}function
move_tables(array$U,array$Go,$fn){foreach(array_merge($U,$Go)as$S){$Q=table_status1($S);if(!queries("ALTER ".strtoupper($Q["Engine"])." ".table($S)." SET SCHEMA ".idf_escape($fn)))return
false;}return
true;}function
trigger($B,$S){if($B=="")return["Statement"=>"EXECUTE PROCEDURE ()"];$e=[];$Z="WHERE trigger_schema = current_schema() AND event_object_table = ".q($S)." AND trigger_name = ".q($B);foreach(get_rows("SELECT * FROM information_schema.triggered_update_columns $Z")as$J)$e[]=$J["event_object_column"];$I=[];foreach(get_rows('SELECT trigger_name AS "Trigger", action_timing AS "Timing", event_manipulation AS "Event", \'FOR EACH \' || action_orientation AS "Type", action_statement AS "Statement"
FROM information_schema.triggers'."
$Z
ORDER BY event_manipulation DESC")as$J){if($e&&$J["Event"]=="UPDATE")$J["Event"].=" OF";$J["Of"]=implode(", ",$e);if($I)$J["Event"].=" OR $I[Event]";$I=$J;}return$I;}function
triggers($S){$I=[];$Je=[];foreach(get_rows('SELECT t.tgname, r.routine_schema AS ns, r.specific_name AS function, r.routine_name AS name
FROM pg_catalog.pg_trigger t
JOIN information_schema.routines r ON substring(r.specific_name, \'[0-9]+$\')::oid = t.tgfoid
WHERE NOT t.tgisinternal AND t.tgrelid = (
	SELECT c.oid FROM pg_catalog.pg_class c JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace WHERE n.nspname = current_schema() AND c.relname = '.q($S).'
)')as$J)$Je[array_shift($J)]=$J;foreach(get_rows("SELECT * FROM information_schema.triggers WHERE trigger_schema = current_schema() AND event_object_table = ".q($S))as$J){$Jn=trigger($J["trigger_name"],$S);$I[$Jn["Trigger"]]=[$Jn["Timing"],$Jn["Event"]];if($Je[$Jn["Trigger"]])$I[$Jn["Trigger"]][]=$Je[$Jn["Trigger"]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",],"Type"=>["FOR EACH ROW","FOR EACH STATEMENT"],];}function
routine($B,$V){$Ui=routine_options($V);$Dl=array_intersect_key(["VOLATILITY"=>"CASE p.provolatile WHEN 'i' THEN 'IMMUTABLE' WHEN 's' THEN 'STABLE' ELSE 'VOLATILE' END","NULL_INPUT"=>"CASE WHEN p.proisstrict THEN 'RETURNS NULL ON NULL INPUT' ELSE 'CALLED ON NULL INPUT' END","SECURITY"=>"CASE WHEN p.prosecdef THEN 'SECURITY DEFINER' ELSE 'SECURITY INVOKER' END","PARALLEL"=>"CASE p.proparallel WHEN 's' THEN 'PARALLEL SAFE' WHEN 'r' THEN 'PARALLEL RESTRICTED' ELSE 'PARALLEL UNSAFE' END",],$Ui);foreach($Dl
as$x=>$M)$Dl[$x]="$M AS \"$x\"";$K=get_rows('SELECT r.routine_definition AS definition, LOWER(r.external_language) AS language, '.($Dl?implode(', ',$Dl).', ':'').'r.*
FROM information_schema.routines r
LEFT JOIN pg_catalog.pg_proc p ON p.oid::text = substring(r.specific_name, \'[0-9]+$\')
WHERE r.routine_schema = current_schema() AND r.specific_name = '.q($B));if(!$K)return[];$I=$K[0];$I["definition"]=trim("$I[definition]","\r\n");$I["options"]=array_intersect_key($I,$Ui);$I["returns"]=["type"=>preg_replace('~^_(.*)~','\1[]',"$I[type_udt_name]")];$I["fields"]=get_rows("SELECT COALESCE(parameter_name, ordinal_position::text) AS field,
	CASE data_type WHEN 'USER-DEFINED' THEN udt_name WHEN 'ARRAY' THEN substr(udt_name, 2) || '[]' ELSE data_type END AS type,
	character_maximum_length AS length, parameter_mode AS inout, parameter_default AS \"default\", TRUE AS \"null\"
FROM information_schema.parameters
WHERE specific_schema = current_schema() AND specific_name = ".q($B)."
ORDER BY ordinal_position");return$I;}function
routines(){return
get_rows('SELECT specific_name AS "SPECIFIC_NAME", routine_type AS "ROUTINE_TYPE", routine_name AS "ROUTINE_NAME", type_udt_name AS "DTD_IDENTIFIER"
FROM information_schema.routines
WHERE routine_schema = current_schema()'.(connection()->flavor=='cockroach'?'':"
AND substring(specific_name, '[0-9]+\$')::oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_proc'::regclass AND deptype = 'e')").'
ORDER BY SPECIFIC_NAME');}function
routine_languages(){$I=[];foreach(get_vals("SELECT LOWER(lanname) FROM pg_catalog.pg_language")as$Eg)$I[$Eg]=(preg_match('~sql$~',$Eg)?"pgsql":"txt");return$I;}function
routine_options($el){$Eb=(connection()->flavor=='cockroach');$zl=($Eb?[]:["SECURITY"=>["SECURITY INVOKER","SECURITY DEFINER"]]);if($el=="PROCEDURE")return$zl;return["VOLATILITY"=>["VOLATILE","STABLE","IMMUTABLE"],"NULL_INPUT"=>["CALLED ON NULL INPUT","RETURNS NULL ON NULL INPUT"],]+$zl+($Eb?[]:["PARALLEL"=>["PARALLEL UNSAFE","PARALLEL RESTRICTED","PARALLEL SAFE"],]);}function
routine_id($B,array$J){$I=[];foreach($J["fields"]as$n){$y=$n["length"];$I[]=$n["type"].($y?"($y)":"");}return
idf_escape($B)."(".implode(", ",$I).")";}function
last_id($H){$J=(is_object($H)?$H->fetch_row():[]);return($J?$J[0]:0);}function
explain(Db$g,$G){return$g->query("EXPLAIN $G");}function
found_rows(array$T,array$Z){if(preg_match("~ rows=([0-9]+)~",get_val("EXPLAIN SELECT * FROM ".idf_escape($T["Name"]).($Z?" WHERE ".implode(" AND ",$Z):"")),$Ok))return$Ok[1];}function
types($Vd=false){$Eb=connection()->flavor=='cockroach';$wg=($Eb?"'e'":"'b','c','d','e'".(min_version(9.2)?",'r'":""));return
get_key_vals("SELECT t.oid, t.typname
FROM pg_type t
WHERE t.typnamespace = ".driver()->nsOid."
AND t.typtype IN ($wg)".($Eb?"
AND t.typelem = 0":"
AND (t.typrelid = 0 OR (SELECT c.relkind FROM pg_class c WHERE c.oid = t.typrelid) = 'c')"."
AND NOT EXISTS (SELECT 1 FROM pg_type e WHERE e.typarray = t.oid)".($Vd?'':"
AND t.oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_type'::regclass AND deptype = 'e')"))."
ORDER BY t.typname");}function
type_values($t){$Bd=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");return($Bd?"'".implode("', '",array_map('addslashes',$Bd))."'":"");}function
collation_name($Ai){return(min_version(9.1)?"(SELECT collname FROM pg_collation WHERE oid = $Ai AND collname != 'default')":"NULL");}function
type_definition($t){$V=first(get_rows("SELECT typtype, typisdefined::int AS defined, typrelid FROM pg_type WHERE oid = $t"));$I=["kind"=>($V?$V["typtype"]:""),"definition"=>""];if(!$V||!$V["defined"])return$I;switch($I["kind"]){case'e':$Bo=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");$I["definition"]="AS ENUM (".implode(", ",array_map('Adminer\q',$Bo)).")";break;case'c':$e=[];foreach(get_rows("SELECT attname, format_type(atttypid, atttypmod) AS full_type, ".collation_name("attcollation")." AS collation
FROM pg_attribute
WHERE attrelid = $V[typrelid] AND attnum > 0 AND NOT attisdropped
ORDER BY attnum")as$J)$e[]=idf_escape($J["attname"])." $J[full_type]".($J["collation"]?" COLLATE ".idf_escape($J["collation"]):"");$I["definition"]="AS (\n\t".implode(",\n\t",$e)."\n)";break;case'd':$cd=first(get_rows("SELECT format_type(typbasetype, typtypmod) AS base, typnotnull::int AS notnull, typdefault, ".collation_name("typcollation")." AS collation
FROM pg_type WHERE oid = $t"));$I["definition"]="AS $cd[base]".($cd["collation"]?" COLLATE ".idf_escape($cd["collation"]):"").($cd["typdefault"]!=""?" DEFAULT $cd[typdefault]":"").($cd["notnull"]?" NOT NULL":"");foreach(get_rows("SELECT conname, pg_get_constraintdef(oid) AS definition FROM pg_constraint WHERE contypid = $t AND contype != 'n' ORDER BY conname")as$J)$I["definition"].=" CONSTRAINT ".idf_escape($J["conname"])." $J[definition]";break;case'r':$Dk=first(get_rows("SELECT format_type(rngsubtype, NULL) AS subtype,
(SELECT opcname FROM pg_opclass WHERE oid = rngsubopc) AS subtype_opclass,
".collation_name("rngcollation")." AS collation,
NULLIF(rngcanonical, 0)::regproc::text AS canonical,
NULLIF(rngsubdiff, 0)::regproc::text AS subtype_diff".(min_version(14)?",
(SELECT typname FROM pg_type WHERE oid = rngmultitypid) AS multirange_type_name":"")."
FROM pg_range WHERE rngtypid = $t"));$Ui=[];foreach(["subtype"=>0,"subtype_opclass"=>1,"collation"=>1,"canonical"=>0,"subtype_diff"=>0,"multirange_type_name"=>1]as$x=>$Hd){if($Dk[$x]!="")$Ui[]=strtoupper($x)." = ".($Hd?idf_escape($Dk[$x]):$Dk[$x]);}$I["definition"]="AS RANGE (".implode(", ",$Ui).")";}return$I;}function
schemas(){return
get_vals("SELECT nspname FROM pg_namespace ORDER BY nspname");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return(string)get_val("SELECT current_schema()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;$I=get_val("SELECT set_config('search_path', ".q(idf_escape($L)).", false) FROM pg_namespace WHERE nspname = ".q($L),0,$h);driver()->setUserTypes(types(true));return!!$I;}function
schema_comment($L){return(string)get_val("SELECT obj_description(oid, 'pg_namespace') FROM pg_namespace WHERE nspname = ".q($L));}function
set_schema_comment($L,$f){return!!queries("COMMENT ON SCHEMA ".idf_escape($L)." IS ".q($f));}function
drop_sql(array$U){$I="";foreach(drop_kinds($U)as$vg=>$Xh)$I
.="DROP $vg IF EXISTS ".implode(", ",$Xh).";\n";return($I?"$I\n":"");}function
foreign_keys_sql($S){$I="";$qe=foreign_keys($S);ksort($qe);$Db=(min_version(11)?array_flip(get_vals("SELECT conname FROM pg_constraint WHERE conrelid = ".driver()->tableOid($S)." AND contype = 'f' AND conparentid != 0")):[]);$Li=(driver()->partitionsInfo($S)?"":"ONLY ");foreach(array_diff_key($qe,$Db)as$pe=>$oe){$I
.="ALTER TABLE $Li".table($S)." ADD CONSTRAINT ".idf_escape($pe)." ".preg_replace_callback('~( REFERENCES )([^(.]+)\(~',function(array$A){return$A[1].table(idf_unescape($A[2]))."(";},$oe["definition"]).";\n";}return($I?"$I\n":$I);}function
indexes_sql($S,$hk=""){$I="";$G="SELECT indexdef, quote_ident(schemaname) || '.' || quote_ident(tablename) AS qualified, quote_ident(current_database()) AS db
FROM pg_catalog.pg_indexes
WHERE schemaname = current_schema() AND tablename = ".q($S).($hk!=""?" AND indexname != ".q($hk):"").(min_version(11)?"
AND NOT EXISTS (SELECT 1 FROM pg_inherits WHERE inhrelid = (quote_ident(schemaname) || '.' || quote_ident(indexname))::regclass)":"");foreach(get_rows($G,null,"-- ")as$J)$I
.="\n\n".str_replace([" $J[db].$J[qualified] USING "," $J[qualified] USING "]," ".table($S)." USING ",$J["indexdef"]).";";return$I;}function
create_sql($S,$Na,$Dm){$Zk=[];$Kl=[];$Ll=[];$Jl=[];$Q=table_status1($S);if(is_view($Q)){$Fo=view($S);$i="CREATE ".strtoupper($Q["Engine"])." ".table($S)." AS ".rtrim($Fo["select"],";").";";return
rtrim($i.indexes_sql($S),';');}$o=fields($S);if(count($Q)<2||empty($o))return"";$Qb=($Q['Comment']?"\n\nCOMMENT ON TABLE ".table($Q['Name'])." IS ".q($Q['Comment']).";":"");foreach($o
as$de=>$n){if($n['comment'])$Qb
.="\n\nCOMMENT ON COLUMN ".table($Q['Name']).".".idf_escape($de)." IS ".q($n['comment']).";";}$yj=driver()->partitionsInfo($Q['Name']);$_j=($yj?"\nPARTITION BY $yj[partition_by]($yj[partition])":"");if($Q['partition_of']!=""){$Um=driver()->tableOid($S);$xb=get_vals("SELECT 'CONSTRAINT ' || quote_ident(conname) || ' ' || pg_get_constraintdef(oid)
FROM pg_constraint
WHERE conrelid = $Um AND contype = 'c' AND conislocal
ORDER BY conname");$I="CREATE TABLE ".table($Q['Name'])." PARTITION OF ".table($Q['partition_of']).($xb?" (\n    ".implode(",\n    ",$xb)."\n)":"")." ".get_val("SELECT pg_get_expr(relpartbound, oid) FROM pg_class WHERE oid = $Um")."$_j;$Qb".indexes_sql($S);return
rtrim($I,';');}$I="CREATE TABLE ".table($Q['Name'])." (\n    ";$Sm=q(table($Q['Name']));foreach($o
as$n){$Ml="";if($n['default']=="nextval('$Q[Name]_$n[field]_seq')"){$Ml=table("$Q[Name]_$n[field]_seq");$n['default']=null;$n['full_type']=preg_replace('~int(eger)?~','serial',$n['full_type']);}$wj=idf_escape($n['field']).' '.full_type_sql($n).preg_replace_callback('~(nextval\(\')([^.\']+)\'~',function(array$A){return$A[1].str_replace("'","''",table(idf_unescape($A[2])))."'";},default_value($n)).($n['null']?"":" NOT NULL");$Zk[]=$wj;if(preg_match('~nextval\(\'([^\']+)\'\)~',$n['default'],$dh)){$Il=$dh[1];$lm=first(get_rows((min_version(10)?"SELECT *, cache_size AS cache_value FROM pg_sequences WHERE schemaname = current_schema() AND sequencename = ".q(idf_unescape($Il)):"SELECT * FROM $Il"),null,"-- "));$Hl=table(idf_unescape($Il));$Kl[]=($Dm=="DROP+CREATE"?"DROP SEQUENCE IF EXISTS $Hl;\n":"")."CREATE SEQUENCE $Hl INCREMENT $lm[increment_by] MINVALUE $lm[min_value] MAXVALUE $lm[max_value]"." CACHE $lm[cache_value];";if(get_val("SELECT pg_get_serial_sequence($Sm, ".q($n['field']).")"))$Ll[]="\n\nALTER SEQUENCE $Hl OWNED BY ".table($Q['Name']).".".idf_escape($n['field']).";";if($Na)$Jl[]=$Hl;}elseif($Na&&$n['auto_increment']){$Hl=($Ml?"":get_val("SELECT pg_get_serial_sequence($Sm, ".q($n['field']).")::regclass"));$Jl[]=($Hl?table(idf_unescape($Hl)):$Ml);}}if(!empty($Kl))$I=implode("\n\n",$Kl)."\n\n$I";$hk="";foreach(indexes($S)as$Kf=>$v){if($v['type']=='PRIMARY'){$hk=$Kf;$Zk[]="CONSTRAINT ".idf_escape($Kf)." PRIMARY KEY (".implode(', ',array_map('Adminer\idf_escape',$v['columns'])).")";}}foreach(driver()->checkConstraints($S)as$Wb=>$Yb)$Zk[]="CONSTRAINT ".idf_escape($Wb)." CHECK ($Yb)";$I
.=implode(",\n    ",$Zk)."\n)";$I
.=$_j;$I
.=(min_version(12)?"":"\nWITH (oids = ".($Q['Oid']?'true':'false').")").";";$I
.=implode($Ll);$I
.=$Qb;$I
.=indexes_sql($S,$hk);foreach(array_filter($Jl)as$Hl){$lm=first(get_rows("SELECT last_value, is_called::int FROM $Hl",null,"-- "));if($lm['is_called'])$I
.="\n\nDO \$\$ BEGIN PERFORM setval(".q($Hl).", $lm[last_value]); END \$\$;";}return
rtrim($I,';');}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
truncate_all_sql(array$U){return($U?"TRUNCATE ".implode(", ",array_map('Adminer\table',$U)).";\n\n":"");}function
trigger_sql($S){$Q=table_status1($S);$I="";$Db=(min_version(13)?array_flip(get_vals("SELECT tgname FROM pg_trigger WHERE tgrelid = ".driver()->tableOid($S)." AND tgparentid != 0")):[]);foreach(array_diff_key(triggers($S),$Db)as$In=>$Hn){$Jn=trigger($In,$Q['Name']);$I
.="\nCREATE TRIGGER ".idf_escape($Jn['Trigger'])." $Jn[Timing] $Jn[Event] ON ".table($Q['Name'])." $Jn[Type] $Jn[Statement];;\n";}return$I;}function
use_sql($xc,$Dm=""){$B=idf_escape($xc);$I="";if(preg_match('~CREATE~',$Dm)){if($Dm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="CREATE DATABASE $B;\n";}return"$I\\connect $B";}function
use_schema_sql($L,$Dm){$B=idf_escape($L);$I="";if(preg_match('~CREATE~',$Dm)){if($Dm=="DROP+CREATE")$I="DROP SCHEMA IF EXISTS $B CASCADE;\n";$I
.="CREATE SCHEMA IF NOT EXISTS $B;\n";$f=schema_comment($L);if($f!="")$I
.="COMMENT ON SCHEMA $B IS ".q($f).";\n";}return$I."SET search_path TO $B";}function
show_variables(){return
get_rows("SHOW ALL");}function
process_list(){return
get_rows("SELECT * FROM pg_stat_activity ORDER BY ".(min_version(9.2)?"pid":"procpid"));}function
convert_field(array$n){if(preg_match('~^(geometry|geography)$~',$n["type"])&&strpos($n["full_type"],"[")===false)return"ST_AsEWKT(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["composite"]?"$I::".full_type_sql($n):$I);}function
support($ae){return
preg_match('~^(check|columns|comment|database|drop_col|dump|descidx|fast_status|indexes|kill|partial_indexes|routine'.'|routine_default|scheme|sequence|sql|table|trigger|type|variables|view'.(min_version(9.3)?'|materializedview':'').(min_version(11)?'|procedure':'').(connection()->flavor=='cockroach'?'':'|deferrable').(connection()->flavor=='cockroach'?'':'|transaction_ddl').(connection()->flavor=='cockroach'||!min_version(9.1)?'':'|extension').(connection()->flavor=='cockroach'||!min_version(9.2)?'':'|concurrent_indexes').(connection()->flavor=='cockroach'?'':'|processlist').')$~',$ae);}function
kill_process($t){return
queries("SELECT pg_terminate_backend(".number($t).")");}function
max_connections(){return
get_val("SHOW max_connections");}}add_driver("sqlite","SQLite");if(isset($_GET["sqlite"])){define('Adminer\DRIVER',"sqlite");if(class_exists("SQLite3")&&$_GET["ext"]!="pdo"){abstract
class
SqliteDb
extends
SqlDb{var$extension="SQLite3";private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=new
\SQLite3($N["path"]);if(method_exists($this->link,'setAuthorizer'))$this->link->setAuthorizer([$this,'authorize']);$Eo=\SQLite3::version();$this->server_info=$Eo["versionString"];return'';}function
query($G,$Vn=false){$H=adminer()->executeQuery($G,function()use($G){return@$this->link->query($G);});$this->error="";if(!$H){$this->errno=$this->link->lastErrorCode();$this->error=$this->link->lastErrorMsg();return
false;}elseif($H->numColumns())return
new
Result($H);$this->affected_rows=$this->link->changes();return
true;}function
quote($R){return(is_utf8($R)?"'".$this->link->escapeString($R)."'":"x'".bin2hex($R)."'");}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return$this->result->fetchArray(SQLITE3_ASSOC);}function
fetch_row(){return$this->result->fetchArray(SQLITE3_NUM);}function
fetch_field(){$Un=[1=>"integer","real","text","blob","null"];$d=$this->offset++;return(object)["name"=>$this->result->columnName($d),"native_type"=>$Un[$this->result->columnType($d)],];}}}elseif(extension_loaded("pdo_sqlite")){abstract
class
SqliteDb
extends
PdoDb{var$extension="PDO_SQLite";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$I=$this->dsn(DRIVER.":".$N["path"],"","",[],(class_exists('Pdo\Sqlite')?'Pdo\Sqlite':'PDO'));if(!$I&&method_exists($this->pdo,'setAuthorizer'))$this->pdo->setAuthorizer([$this,'authorize']);return$I;}function
quote($R){return(is_utf8($R)?parent::quote($R):"x'".bin2hex($R)."'");}function
store_result($H=null){$ua=$this->affected_rows;$I=parent::store_result($H);if(!$H&&$I===true)$this->affected_rows=$ua;return$I;}}}if(class_exists('Adminer\SqliteDb')){class
Db
extends
SqliteDb{private$attaching=false;private$total_changes=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){parent::attach($N,$W,$E);$this->total_changes=0;$this->query("PRAGMA foreign_keys = 1");$this->query("PRAGMA busy_timeout = 500");return'';}function
query($G,$Vn=false){$I=parent::query($G,$Vn);if($this->affected_rows){$H=parent::query("SELECT total_changes()");$J=($H?$H->fetch_row():false);if($J){if($J[0]==$this->total_changes)$this->affected_rows=0;$this->total_changes=$J[0];}}return$I;}function
select_db($p){if(preg_match('~^file:~',$p)&&!check_sqlite_name($p))return
false;$G="ATTACH ".$this->quote(preg_match("~(^[/\\\\]|:)~",$p)?$p:dirname($_SERVER["SCRIPT_FILENAME"])."/$p")." AS a";$this->attaching=true;$Ka=is_readable(file_from_uri($p))&&$this->query($G);$this->attaching=false;if($Ka)return!self::attach(server_parts(["path"=>$p]),'','');return
false;}function
authorize($ka,$Ea){return($ka!=24||$Ea===''||$this->attaching?0:1);}}}class
Driver
extends
SqlDriver{static$extensions=["SQLite3","PDO_SQLite"];static$jush="sqlite";static$passwords=false;static$serverFile=true;protected$types=[["integer"=>0,"real"=>0,"numeric"=>0,"text"=>0,"blob"=>0]];var$insertFunctions=["date"=>"current_date","time"=>"current_timestamp",];var$editFunctions=["^(?!.*(char|clob|text|blob))."=>"+/-","char|clob|text"=>"||",];var$fulltextOperator="MATCH";var$functions=["hex","length","lower","round","unixepoch","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];function
operators($Nm){$I=["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];if(preg_match('~^fts\d+$~i',(string)idx($Nm,"Engine")))$I[]="MATCH";$I[]="SQL";return$I;}static
function
connect($N,$W,#[\SensitiveParameter]
$E){return
parent::connect(":memory:","","");}function
__construct(Db$g){parent::__construct($g);if(min_version(3.31,0,$g))$this->generated=["STORED","VIRTUAL"];if(min_version(3.37,0,$g))$this->types[0]["any"]=0;}function
structuredTypes(){return
array_keys($this->types[0]);}function
quoteBinary($nl){return"x".q(bin2hex($nl));}function
typeName(\stdClass$n){$I=strtolower(idx((array)$n,'sqlite:decl_type',parent::typeName($n)));return
idx(["string"=>"text","double"=>"real"],$I,$I);}function
engines(){$I=["table"];if(min_version("3.8.2")){if(min_version(3.37)){$I[]="STRICT";$I[]="STRICT, WITHOUT ROWID";}$I[]="WITHOUT ROWID";}return$I;}private
function
isVirtual(array$T){$yd=$T["Engine"];return$yd!=""&&!in_array($yd,array_merge(["view"],$this->engines()));}function
quoteStart(){return"[`[]|".parent::quoteStart();}function
quoteEnd($P){return($P=='['?']':parent::quoteEnd($P));}function
supportsIndex(array$T){return!is_view($T)&&!$this->isVirtual($T);}function
supportsAlterIndex(array$T){return$this->supportsIndex($T);}function
supportsAlterTable(array$Nm){return!$this->isVirtual($Nm);}function
shadowTables($S){$I=[];if(min_version(3.37)){foreach(get_vals("SELECT name FROM pragma_table_list WHERE schema = 'main' AND type = 'shadow' ORDER BY name")as$B){if(preg_match('(^'.preg_quote($S).'_[^_]*$)',$B))$I[]=["table"=>$B,"ns"=>""];}}return$I;}function
fulltextSql($B,array$v,$G,$cb){return
idf_escape($B)." MATCH ".q($G);}function
insertUpdate($S,array$K,array$hk){$Bo=[];foreach($K
as$O)$Bo[]="(".implode(", ",$O).")";return
queries("REPLACE INTO ".table($S)." (".implode(", ",array_keys(reset($K))).") VALUES\n".implode(",\n",$Bo));}function
tableHelp($B,$kg=false){if(preg_match('~^sqlite_(seq|stat.)~',$B,$A))return"fileformat2.html#$A[1]tab";if(preg_match('~^sqlite(_temp)?_(master|schema)$~',$B))return"schematab.html";}function
checkConstraints($S){$i=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$this->conn);preg_match_all('~\s(?:CONSTRAINT\s+("(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|\S+)\s+)?CHECK\s*(\(((?>[^()]+)|(?2))*\))~',$i,$dh,PREG_SET_ORDER);$I=[];foreach($dh
as$A){$Cb=trim(substr($A[2],1,-1));$I[$A[1]!=""?idf_unescape($A[1]):$Cb]=$Cb;}return$I;}function
allFields(){$I=[];if(min_version(3.16)){$K=get_rows('SELECT m.name AS tab, p.name AS field, p.type, p."notnull", p.pk AS '.idf_escape("primary")."
FROM sqlite_master m, pragma_table_".(min_version(3.31)?"x":"")."info(m.name) p
WHERE m.type IN ('table', 'view')".(min_version(3.31)?"
AND p.hidden != 1":"").(min_version(3.37)?"
AND m.name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (m.name LIKE 'sqlite_%'), m.name, p.cid",$this->conn);foreach($K
as$J){$J["type"]=type_affinity($J["type"]);$J["null"]=!$J["notnull"];$I[$J["tab"]][]=$J;}}else$I=parent::allFields();return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($te){return[];}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return(preg_match('~^INTO~',$G)||get_val("SELECT sqlite_compileoption_used('ENABLE_UPDATE_DELETE_LIMIT')")?limit($G,$Z,1,0,$Gl):" $G WHERE rowid = (SELECT rowid FROM ".table($S).$Z.$Gl."LIMIT 1)");}function
db_collation($k,array$Jb){return
get_val("PRAGMA encoding");}function
logged_user(){return
get_current_user();}function
virtual_module($mm){return(preg_match('~^CREATE\s+VIRTUAL\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"[^"]*+"|`[^`]*+`|\[[^\]]*+\]|[^\s(]+)\s+USING\s+([a-z0-9_]+)~i',$mm,$A)?$A[1]:"");}function
parse_comments($mm){$I=[];if(virtual_module($mm)!="")return$I;preg_match_all('~\'(?:[^\']|\'\')*\'|"(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|--[^\n]*|/\*.*?\*/|[(),\n]|[^-/\'"`[(),\n]+|[-/]~s',$mm,$dh);$Kc=0;$Xh=[];$Fg="";$ki=true;foreach($dh[0]as$yn){if(preg_match('~^--~',$yn)){if($Kc==1&&!$ki){$B=($Fg=="("?"":($Fg==","?idx($Xh,count($Xh)-2):end($Xh)));if(is_string($B))$I[$B]=trim(substr($yn,2));}}elseif($yn=="\n")$ki=true;elseif(trim($yn)!=""&&!preg_match('~^/\*~',$yn)){$ki=false;$Fg=($Kc==1&&$yn==","?",":($Kc==0&&$yn=="("?"(":""));if($Fg)$Xh[]=false;elseif($Kc==1&&end($Xh)===false&&$yn!="("&&$yn!=")"){$Bk=preg_match('~^[\'"`[]~',$yn);$So=($Bk?idf_unescape($yn):preg_replace('~\s.*~s','',trim($yn)));$Xh[count($Xh)-1]=($Bk||!preg_match('~^(CONSTRAINT|PRIMARY|UNIQUE|CHECK|FOREIGN)$~i',$So)?$So:null);}$Kc+=($yn=="("?1:($yn==")"?-1:0));}}return$I;}function
tables_list(){return
get_key_vals("SELECT name, type FROM sqlite_master WHERE type IN ('table', 'view')".(min_version(3.37)?" AND name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (name LIKE 'sqlite_%'), name");}function
count_tables(array$j){return[];}function
db_status(){$qj=get_val("PRAGMA page_size");$Ce=get_val("PRAGMA freelist_count")*$qj;return["Data_length"=>get_val("PRAGMA page_count")*$qj-$Ce,"Index_length"=>0,"Data_free"=>$Ce,];}function
table_status($B="",$Zd=false){$I=[];$K=[];if(!$Zd&&$B==""){connection()->query("PRAGMA optimize = 0x10002");$K=get_key_vals("SELECT tbl, MAX(CAST(stat AS integer)) FROM sqlite_stat1 GROUP BY tbl");}foreach(get_rows("SELECT name AS Name, type AS Engine, sql, 'rowid' AS Oid, '' AS Auto_increment".(min_version(3.37)?", name IN (SELECT name FROM pragma_table_list WHERE type = 'shadow') AS dependent":"")." FROM sqlite_master WHERE type IN ('table', 'view') ".($B!=""?"AND name = ".q($B):"ORDER BY (name LIKE 'sqlite_%'), name"))as$J){if($J["Engine"]=="table"){$mm=preg_replace('~(?:\s|--[^\n]*|/\*.*?\*/)+$~s','',$J["sql"]);$Fm=preg_replace('~.*\)~s','',$mm);$J["Engine"]=virtual_module($J["sql"])?:(implode(", ",array_filter([(preg_match('~\bSTRICT\b~i',$Fm)?"STRICT":0),(preg_match('~\bWITHOUT\s+ROWID\b~i',$Fm)?"WITHOUT ROWID":0),]))?:"table");$J["Comment"]=idx(parse_comments($J["sql"]),"","");}unset($J["sql"]);$J["Rows"]=idx($K,$J["Name"],0);$I[$J["Name"]]=$J;}if(!$Zd){foreach(get_rows("SELECT * FROM sqlite_sequence".($B!=""?" WHERE name = ".q($B):""),null,"")as$J)$I[$J["name"]]["Auto_increment"]=$J["seq"];}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return!get_val("SELECT sqlite_compileoption_used('OMIT_FOREIGN_KEY')");}function
type_affinity($V){$V=strtolower($V);return(preg_match('~int~i',$V)?"integer":(preg_match('~char|clob|text~i',$V)?"text":(preg_match('~blob~i',$V)?"blob":(preg_match('~real|floa|doub~i',$V)?"real":(preg_match('~any~i',$V)?"any":"numeric")))));}function
fields($S){$I=[];$mm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S));$mk=["select"=>1,"where"=>1,"order"=>1];if(!preg_match('~^sqlite(_temp)?_(master|schema)$~',$S))$mk+=["insert"=>1,"update"=>1];$Ee=preg_match('~^fts\d+$~i',virtual_module($mm));$Qb=parse_comments($mm);foreach(get_rows("PRAGMA table_".(min_version(3.31)?"x":"")."info(".table($S).")")as$J){if($J["hidden"]==1)continue;$B=$J["name"];$V=strtolower($J["type"]);$l=$J["dflt_value"];preg_match('~^(.+?)\s*(?:\((.*)\))?$~s',$V,$Fj);$Bk=preg_match("~^'(?:[^']|'')*'$~",$l);$I[$B]=["field"=>$B,"type"=>($Ee?"text":($Fj?$Fj[1]:type_affinity($V))),"full_type"=>$V,"length"=>($Ee?"":idx($Fj,2,"")),"default"=>($Bk?idf_unescape($l):($l=="NULL"?null:$l)),"default_sql"=>($l!==null&&!$Bk&&$l!="NULL"&&!is_numeric($l)),"null"=>!$J["notnull"],"privileges"=>$mk,"primary"=>$J["pk"],"comment"=>idx($Qb,$B,""),];if($J["pk"]&&preg_match('~\bAUTOINCREMENT\b~i',$mm))$I[$B]["auto_increment"]=true;}$u='[(,]\s*(("[^"]*+")+|[a-z0-9_]+)';$Uk='(?:[^,()\']|\'[^\']*+\'|\([^)]*+\))*?';preg_match_all('~'.$u.'\s+text\b'.$Uk.'COLLATE\s+(\'[^\']+\'|[a-z0-9_]+)~i',$mm,$dh,PREG_SET_ORDER);foreach($dh
as$A){$B=idf_unescape($A[1]);if($I[$B])$I[$B]["collation"]=trim($A[3],"'");}preg_match_all('~'.$u.'\s'.$Uk.'GENERATED\s+ALWAYS\s+AS\s*\((.+?)\)\s+(STORED|VIRTUAL)~i',$mm,$dh,PREG_SET_ORDER);foreach($dh
as$A){$B=idf_unescape($A[1]);if($I[$B]){$I[$B]["default"]=$A[3];$I[$B]["generated"]=strtoupper($A[4]);}}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$mm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$h);if(preg_match('~^fts\d+$~i',virtual_module($mm)))return[$S=>["type"=>"FULLTEXT","columns"=>array_keys(fields($S)),"lengths"=>[],"descs"=>[]]];if(preg_match('~\bPRIMARY\s+KEY\s*\((([^)"]+|"[^"]*"|`[^`]*`)++)~i',$mm,$A)){$I[""]=["type"=>"PRIMARY","columns"=>[],"lengths"=>[],"descs"=>[]];preg_match_all('~((("[^"]*+")+|(?:`[^`]*+`)+)|(\S+))(\s+(ASC|DESC))?(,\s*|$)~i',$A[1],$dh,PREG_SET_ORDER);foreach($dh
as$A){$I[""]["columns"][]=idf_unescape($A[2]).$A[4];$I[""]["descs"][]=(preg_match('~DESC~i',$A[5])?'1':null);}}if(!$I){foreach(get_rows("PRAGMA table_info(".table($S).")",$h)as$J){if($J["pk"])$I[""]=["type"=>"PRIMARY","columns"=>[$J["name"]],"lengths"=>[],"descs"=>[null]];}}$um=get_key_vals("SELECT name, sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ".q($S),$h);foreach(get_rows("PRAGMA index_list(".table($S).")",$h)as$J){$B=$J["name"];$v=["type"=>($J["unique"]?"UNIQUE":"INDEX")];$v["lengths"]=[];$v["descs"]=[];foreach(get_rows("PRAGMA index_info(".idf_escape($B).")",$h)as$ll){$v["columns"][]=$ll["name"];$v["descs"][]=null;}if(preg_match('~^CREATE( UNIQUE)? INDEX '.preg_quote(idf_escape($B).' ON '.idf_escape($S),'~').' \((.*)\)$~i',$um[$B],$Ok)){preg_match_all('/("[^"]*+")+( DESC)?/',$Ok[2],$dh);foreach($dh[2]as$x=>$X){if($X)$v["descs"][$x]='1';}}if(!$I[""]||$v["type"]!="UNIQUE"||$v["columns"]!=$I[""]["columns"]||$v["descs"]!=$I[""]["descs"]||!preg_match("~^sqlite_~",$B))$I[$B]=$v;}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("PRAGMA foreign_key_list(".table($S).")")as$J){$q=&$I[$J["id"]];if(!$q)$q=$J;$q["source"][]=$J["from"];$q["target"][]=$J["to"];}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`"[]+|`[^`]*`|"[^"]*")* AS\s+(?=\S)~iU','',get_val("SELECT sql FROM sqlite_master WHERE type = 'view' AND name = ".q($B)))];}function
collations(){return(isset($_GET["create"])?get_vals("PRAGMA collation_list",1):[]);}function
information_schema($k,$L=""){return
false;}function
error(){return
h(connection()->error);}function
check_sqlite_name($B){$Vd="db|sdb|sqlite";$ko=(connection()->extension=="PDO_SQLite"&&PHP_VERSION_ID>=80100?"file:[^?#%\\0]+\\.($Vd)(\\?[^\\0]*)?|":"");if(!preg_match("~^($ko(?!file:)[^\\0]*\\.($Vd))\\z~",$B)){connection()->error=lang(43,str_replace("|",", ",$Vd));return
false;}return
true;}function
file_from_uri($B){return(preg_match('~^file:(//[^/]*)?(/(?=[a-zA-Z]:))?([^?]*)~',$B,$A)?$A[3]:$B);}function
create_database($k,$Ib){if(file_exists(file_from_uri($k))){connection()->error=lang(44);return
false;}if(!check_sqlite_name($k))return
false;try{$_=new
Db();$_->attach(server_parts(["path"=>$k]),'','');}catch(\Exception$Ld){connection()->error=$Ld->getMessage();return
false;}$_->query('PRAGMA encoding = "UTF-8"');$_->query('CREATE TABLE adminer (i)');$_->query('DROP TABLE adminer');return
true;}function
drop_databases(array$j){connection()->attach(server_parts(["path"=>":memory:"]),'','');foreach($j
as$k){if(!check_sqlite_name($k))return
false;if(!@unlink(file_from_uri($k))){connection()->error=lang(44);return
false;}}return
true;}function
rename_database($B,$Ib){if(!check_sqlite_name($B))return
false;connection()->attach(server_parts(["path"=>":memory:"]),'','');connection()->error=lang(44);return@rename(file_from_uri(DB),file_from_uri($B));}function
auto_increment(){return" PRIMARY KEY AUTOINCREMENT";}function
alter_table($S,$B,array$o,array$ve,$f,$yd,$Ib,$Na,$Cj){$no=($S==""||$ve||$yd||$f!==null);foreach($o
as$n){if($n[0]!=""||!$n[1]||$n[2]||$n[1][5]){$no=true;break;}}$b=[];$jj=[];foreach($o
as$n){if($n[1]){$b[]=($no?$n[1]:"ADD ".implode($n[1]));if($n[0]!="")$jj[$n[0]]=$n[1][0];}}if(!$no){foreach($b
as$X){if(!queries("ALTER TABLE ".table($S)." $X"))return
false;}if($S!=$B&&!queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)))return
false;}elseif(!recreate_table($S,$B,$b,$jj,$ve,$Na,[],"","",$yd,$f))return
false;if($Na){queries("BEGIN");queries("UPDATE sqlite_sequence SET seq = $Na WHERE name = ".q($B));if(!connection()->affected_rows)queries("INSERT INTO sqlite_sequence (name, seq) VALUES (".q($B).", $Na)");queries("COMMIT");}return
true;}function
recreate_table($S,$B,array$o,array$jj,array$ve,$Na="",$w=[],$gd="",$na="",$yd="",$f=null){if($S!=""){if(!$o){foreach(fields($S)as$x=>$n){if($w)$n["auto_increment"]=0;$o[]=process_field($n,$n);$jj[$x]=idf_escape($x);}}$ik=false;foreach($o
as$n){if($n[6])$ik=true;}$id=[];foreach($w
as$x=>$X){if($X[2]=="DROP"){$id[$X[1]]=true;unset($w[$x]);}}foreach(indexes($S)as$sg=>$v){$e=[];foreach($v["columns"]as$x=>$d){if(!$jj[$d])continue
2;$e[]=$jj[$d].($v["descs"][$x]?" DESC":"");}if(!$id[$sg]){if($v["type"]!="PRIMARY"||!$ik)$w[]=[$v["type"],$sg,$e];}}foreach($w
as$x=>$X){if($X[0]=="PRIMARY"){unset($w[$x]);$ve[]="  PRIMARY KEY (".implode(", ",$X[2]).")";}elseif(preg_match('~^sqlite_autoindex_~',$X[1])){unset($w[$x]);$ve[]="  UNIQUE (".implode(", ",$X[2]).")";}}foreach(foreign_keys($S)as$sg=>$q){foreach($q["source"]as$x=>$d){if(!$jj[$d])continue
2;$q["source"][$x]=idf_unescape($jj[$d]);}if(!isset($ve[" $sg"]))$ve[]=" ".format_foreign_key($q);}queries("PRAGMA foreign_keys = 0");queries("PRAGMA legacy_alter_table = 1");queries("BEGIN");}$pb=[];$Qb=[];foreach($o
as$n){if(preg_match('~GENERATED~',$n[3]))unset($jj[array_search($n[0],$jj)]);if(preg_match("~^ COMMENT ('.*')$~s",$n[5],$A))$Qb[count($pb)]=idf_unescape($A[1]);unset($n[5]);$pb[]="  ".implode($n);}$pb=array_merge($pb,array_values(array_filter($ve)));foreach(driver()->checkConstraints($S)as$x=>$tb){if($x!=$gd)$pb[]=" ".($x!=$tb?" CONSTRAINT ".idf_escape($x):"")." CHECK ($tb)";}if($na)$pb[]="  $na";$jn=($S!=""&&$S==$B?"adminer_$B":$B);if($S!=""&&(!$yd||$f===null)){$Q=table_status1($S);$yd=$yd?:idx($Q,"Engine");$f=($f===null?idx($Q,"Comment",""):$f);}$Sg=function($ln){return($ln!=""?" -- ".preg_replace('~[\r\n]+~',' ',$ln):"");};$i="CREATE TABLE ".table($jn)." (".$Sg($f)."\n";foreach($pb
as$s=>$ob)$i
.=$ob.($s<count($pb)-1?",":"").$Sg(idx($Qb,$s))."\n";if(!queries("$i)".($yd!="table"&&in_array($yd,driver()->engines())?" $yd":"")))return
false;if($S!=""){if($jj&&!queries("INSERT INTO ".table($jn)." (".implode(", ",$jj).") SELECT ".implode(", ",array_map('Adminer\idf_escape',array_keys($jj)))." FROM ".table($S)))return
false;$Nn=[];foreach(triggers($S)as$Ln=>$rn){$Jn=trigger($Ln,$S);$Nn[]="CREATE TRIGGER ".idf_escape($Ln)." ".implode(" ",$rn)." ON ".table($B)."\n$Jn[Statement]";}$Na=$Na?"":get_val("SELECT seq FROM sqlite_sequence WHERE name = ".q($S));if(!queries("DROP TABLE ".table($S))||($S==$B&&!queries("ALTER TABLE ".table($jn)." RENAME TO ".table($B)))||!alter_indexes($B,$w))return
false;if($Na)queries("UPDATE sqlite_sequence SET seq = $Na WHERE name = ".q($B));foreach($Nn
as$Jn){if(!queries($Jn))return
false;}if(get_rows("PRAGMA foreign_key_check(".table($B).")")){connection()->error="FOREIGN KEY constraint failed";return
false;}queries("COMMIT");queries("PRAGMA foreign_keys = 1");queries("PRAGMA legacy_alter_table = 0");}return
true;}function
index_sql($S,$V,$B,$e){return"CREATE $V ".($V!="INDEX"?"INDEX ":"").idf_escape($B!=""?$B:uniqid($S."_"))." ON ".table($S)." $e";}function
alter_indexes($S,$b){foreach($b
as$hk){if($hk[0]=="PRIMARY")return
recreate_table($S,$S,[],[],[],"",$b);}foreach(array_reverse($b)as$X){if(!queries($X[2]=="DROP"?"DROP INDEX ".idf_escape($X[1]):index_sql($S,$X[0],$X[1],"(".implode(", ",$X[2]).")")))return
false;}return
true;}function
truncate_tables(array$U){return
apply_queries("DELETE FROM",$U);}function
drop_views(array$Go){return
apply_queries("DROP VIEW",$Go);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
move_tables(array$U,array$Go,$fn){return
false;}function
trigger($B,$S){if($B=="")return["Statement"=>"BEGIN\n\t;\nEND"];$u='(?:[^`"\s]+|`[^`]*`|"[^"]*")+';$Mn=trigger_options();preg_match("~^CREATE\\s+TRIGGER\\s*$u\\s*(".implode("|",$Mn["Timing"]).")\\s+([a-z]+)(?:\\s+OF\\s+($u))?\\s+ON\\s*$u\\s*(?:FOR\\s+EACH\\s+ROW\\s+)?(.*)~is",get_val("SELECT sql FROM sqlite_master WHERE type = 'trigger' AND name = ".q($B)),$A);if(!$A)return[];$vi=$A[3];return["Timing"=>strtoupper($A[1]),"Event"=>strtoupper($A[2]).($vi?" OF":""),"Of"=>idf_unescape($vi),"Trigger"=>$B,"Statement"=>$A[4],];}function
triggers($S){$I=[];$Mn=trigger_options();foreach(get_rows("SELECT * FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S))as$J){preg_match('~^CREATE\s+TRIGGER\s*(?:[^`"\s]+|`[^`]*`|"[^"]*")+\s*('.implode("|",$Mn["Timing"]).')\s*(.*?)\s+ON\b~i',$J["sql"],$A);$I[$J["name"]]=[$A[1],$A[2]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE"],"Type"=>["FOR EACH ROW"],];}function
last_id($H){return
get_val("SELECT LAST_INSERT_ROWID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN QUERY PLAN $G");}function
found_rows(array$T,array$Z){}function
types($Vd=false){return[];}function
create_sql($S,$Na,$Dm){$I=get_val("SELECT sql FROM sqlite_master WHERE type IN ('table', 'view') AND name = ".q($S));foreach(indexes($S)as$B=>$v){if($B==''||$v['type']=='FULLTEXT')continue;$I
.=";\n\n".index_sql($S,$v['type'],$B,"(".implode(", ",array_map('Adminer\idf_escape',$v['columns'])).")");}return$I;}function
truncate_sql($S){return"DELETE FROM ".table($S);}function
use_sql($xc,$Dm=""){return"";}function
trigger_sql($S){return
implode(get_vals("SELECT sql || ';;\n' FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S)));}function
show_variables(){$I=[];foreach(get_rows("PRAGMA pragma_list")as$J){$B=$J["name"];if($B!="pragma_list"&&$B!="compile_options"){$I[$B]=[$B,''];foreach(get_rows("PRAGMA $B")as$J)$I[$B][1].=implode(", ",$J)."\n";}}return$I;}function
show_status(){$I=[];foreach(get_vals("PRAGMA compile_options")as$Si)$I[]=explode("=",$Si,2)+['',''];return$I;}function
convert_field(array$n){}function
unconvert_field(array$n,$I){return$I;}function
support($ae){return
preg_match('~^(check|columns|comment|database|drop_col|dump|fast_status|indexes|descidx|move_col|sql|status|table|transaction_ddl|trigger|variables|view|view_trigger)$~',$ae);}}add_driver("mssql","MS SQL");if(isset($_GET["mssql"])){define('Adminer\DRIVER',"mssql");if(extension_loaded("sqlsrv")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="SQLSRV";var$timeout=0;private$link,$result,$warnings,$transaction=false;private$query_timeout=0;private
function
get_error(){$this->error="";foreach(sqlsrv_errors()as$m){$this->errno=$m["code"];$this->error
.="$m[message]\n";}$this->error=rtrim($this->error);}function
attach(array$N,$W,#[\SensitiveParameter]
$E){sqlsrv_configure("WarningsReturnAsErrors",0);$Xb=["UID"=>$W,"PWD"=>$E,"CharacterSet"=>"UTF-8","ReturnDatesAsStrings"=>true];if(isset($_GET["sql"])&&!self::$instance)$Xb["MultipleActiveResultSets"]=false;$wm=adminer()->connectSsl();if(isset($wm["Encrypt"]))$Xb["Encrypt"]=$wm["Encrypt"];if(isset($wm["TrustServerCertificate"]))$Xb["TrustServerCertificate"]=$wm["TrustServerCertificate"];$k=adminer()->database();if($k!="")$Xb["Database"]=$k;$Uj=$N["port"];$this->link=@sqlsrv_connect($N["host"].($Uj?",$Uj":""),$Xb);if($this->link){$Pf=sqlsrv_server_info($this->link);$this->server_info=$Pf['SQLServerVersion'];}else$this->get_error();return($this->link?'':$this->error);}function
quote($R){return
unicode_prefix($R)."'".str_replace("'","''",$R)."'";}function
select_db($xc){return$this->query(use_sql($xc));}function
query($G,$Vn=false){$H=$this->execute($G);$this->error="";if(!$H){$this->get_error();return
false;}return$this->store_result($H);}function
multi_query($G){$this->result=$this->execute($G);$this->error="";if(!$this->result){$this->get_error();return
false;}return
true;}private
function
execute($G){return
adminer()->executeQuery($G,function()use($G){return
sqlsrv_query($this->link,$G,[],$this->options());});}private
function
options(){$I=["QueryTimeout"=>($this->timeout?:$this->query_timeout)];$this->timeout=0;return$I;}function
timeout($Mh){$this->query_timeout=(int)ceil($Mh/1000);return
true;}function
store_result($H=null){if(!$H)$H=$this->result;if(!$H)return
false;$this->warnings=sqlsrv_errors(SQLSRV_ERR_WARNINGS);if(sqlsrv_field_metadata($H))return
new
Result($H);$this->affected_rows=sqlsrv_rows_affected($H);return
true;}function
next_result(){if(!$this->result)return
false;$I=sqlsrv_next_result($this->result);if($I===false){$this->get_error();$this->result=null;return
true;}return!!$I;}function
warnings(){$I=[];foreach((array)$this->warnings
as$Jo)$I[]=$Jo["message"];return$I;}function
inTransaction(){return$this->transaction||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT",0,$this));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return$r($this->link);});}function
begin(){$this->transaction=$this->transaction_command("BEGIN",'sqlsrv_begin_transaction');if(!$this->transaction)$this->get_error();return$this->transaction;}function
commit(){if($this->transaction&&!$this->transaction_command("COMMIT",'sqlsrv_commit')){$this->get_error();return
false;}$this->transaction=false;return
true;}function
rollback(){if(!$this->transaction&&isset($_GET["sql"]))return!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK");if($this->transaction&&!$this->transaction_command("ROLLBACK",'sqlsrv_rollback')){$this->get_error();return
false;}$this->transaction=false;return
true;}}class
Result{var$num_rows;private$result,$offset=0,$fields;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_ASSOC);}function
fetch_row(){return
sqlsrv_fetch_array($this->result,SQLSRV_FETCH_NUMERIC);}function
fetch_field(){if(!$this->fields)$this->fields=sqlsrv_field_metadata($this->result);$Un=[-155=>"datetimeoffset","time",-152=>"xml","varbinary","sql_variant",-11=>"uniqueidentifier","ntext","nvarchar","nchar","bit","tinyint","bigint","image","varbinary","binary","text",1=>"char","numeric","decimal","int","smallint","float","real","float",12=>"varchar",91=>"date","time","datetime",];$n=$this->fields[$this->offset++];$I=new
\stdClass;$I->name=$n["Name"];$I->native_type=idx($Un,$n["Type"],"");return$I;}}function
last_id($H){return(string)get_val("SELECT SCOPE_IDENTITY()");}function
explain(Db$g,$G){$g->query("SET SHOWPLAN_ALL ON");$I=$g->query($G);$g->query("SET SHOWPLAN_ALL OFF");return$I;}}else{abstract
class
MssqlDb
extends
PdoDb{function
quote($R){return
unicode_prefix($R).parent::quote($R);}function
select_db($xc){return$this->query(use_sql($xc));}function
lastInsertId(){return$this->pdo->lastInsertId();}function
inTransaction(){return
parent::inTransaction()||(isset($_GET["sql"])&&get_val("SELECT @@TRANCOUNT"));}function
rollback(){return(parent::inTransaction()||!isset($_GET["sql"])?parent::rollback():!!$this->query("IF @@TRANCOUNT > 0 ROLLBACK"));}function
warnings(){$H=$this->multi;if(!is_object($H))return[];$m=$H->errorInfo();return[(string)$m[2]];}}function
last_id($H){return
connection()->lastInsertId();}function
explain(Db$g,$G){}if(extension_loaded("pdo_sqlsrv")){class
Db
extends
MssqlDb{var$extension="PDO_SQLSRV";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Uj=$N["port"];$kd="sqlsrv:Server=$N[host]".($Uj?",$Uj":"").(isset($_GET["sql"])&&!self::$instance?";MultipleActiveResultSets=0":"");$wm=adminer()->connectSsl();foreach(["Encrypt","TrustServerCertificate"]as$x){if(isset($wm[$x]))$kd
.=";$x=".($wm[$x]?1:0);}return$this->dsn($kd,$W,$E,[\PDO::SQLSRV_ATTR_DIRECT_QUERY=>true]);}function
query($G,$Vn=false){if(!$this->timeout)return
parent::query($G,$Vn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->timeout);$this->timeout=0;$I=parent::query($G,$Vn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);return$I;}function
timeout($Mh){$this->query_timeout=(int)ceil($Mh/1000);return$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);}}}elseif(extension_loaded("pdo_dblib")){class
Db
extends
MssqlDb{var$extension="PDO_DBLIB";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Uj=$N["port"];$em=$N["socket"];$Ui=[1001=>0,1002=>true,];$I=$this->dsn("dblib:charset=utf8;host=$N[host]".($Uj!=""?";port=$Uj":($em!=""?";unix_socket=$em":"")),$W,$E,$Ui);if(!$I){$this->query("SET ANSI_NULLS, QUOTED_IDENTIFIER, CONCAT_NULL_YIELDS_NULL, ANSI_WARNINGS, ANSI_PADDING ON");$this->server_info=get_val("SELECT CAST(SERVERPROPERTY('ProductVersion') AS varchar(20))",0,$this);}return$I;}}}}class
Driver
extends
SqlDriver{static$extensions=["SQLSRV","PDO_SQLSRV","PDO_DBLIB"];static$jush="mssql";static$serverSocket=true;var$insertFunctions=["date|time"=>"getdate"];var$editFunctions=["int|decimal|real|float|money|datetime"=>"+/-","char|text"=>"+",];var$functions=["len","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$generated=["PERSISTED","VIRTUAL"];var$onActions="NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$inout="|OUTPUT";function
operators($Nm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if($N=="")$N="localhost:1433";return
parent::connect($N,$W,$E);}function
select($S,array$M,array$Z,array$Pe,array$C=[],$z=1,$D=0,$jk=false){if($D&&!$C)$C=["(SELECT NULL)"];return
parent::select($S,$M,$Z,$Pe,$C,$z,$D,$jk);}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["tinyint"=>3,"smallint"=>5,"int"=>10,"bigint"=>20,"bit"=>1,"decimal"=>0,"numeric"=>0,"real"=>12,"float"=>53,"smallmoney"=>10,"money"=>20,"vector"=>0,],lang(37)=>["date"=>10,"smalldatetime"=>19,"datetime"=>23,"datetime2"=>19,"time"=>8,"datetimeoffset"=>26],lang(38)=>["char"=>8000,"varchar"=>8000,"text"=>2147483647,"nchar"=>4000,"nvarchar"=>4000,"ntext"=>1073741823,"uniqueidentifier"=>36,"xml"=>2147483647,"json"=>2147483647,"sql_variant"=>8000,"hierarchyid"=>892,],lang(39)=>["binary"=>8000,"varbinary"=>8000,"image"=>2147483647],lang(41)=>["geometry"=>0,"geography"=>0],];}function
types(){$bo=$this->unknownTypes();return
parent::types()+array_fill_keys($bo,0);}function
structuredTypes(){$bo=$this->unknownTypes();return
array_merge(parent::structuredTypes(),$bo);}private
function
unknownTypes(){static$I;if($I===null){$I=[];$Un=array_flip(get_vals("SELECT name FROM sys.types WHERE is_user_defined = 0 ORDER BY name"));if($Un){foreach($this->types
as$Pe=>$Se){foreach($Se
as$V=>$y){if(isset($Un[$V]))unset($Un[$V]);else
unset($this->types[$Pe][$V]);}if(!$this->types[$Pe])unset($this->types[$Pe]);}$I=array_keys($Un);}}return$I;}function
typeName(\stdClass$n){return
idx((array)$n,'sqlsrv:decl_type',parent::typeName($n));}function
insertUpdate($S,array$K,array$hk){$o=fields($S);$go=[];$Z=[];$O=reset($K);$e="c".implode(", c",range(1,count($O)));$gb=0;$Vf=[];foreach($O
as$x=>$X){$gb++;$B=idf_unescape($x);if(!$o[$B]["auto_increment"])$Vf[$x]="c$gb";if(isset($hk[$B]))$Z[]="$x = c$gb";else$go[]="$x = c$gb";}$Bo=[];foreach($K
as$O)$Bo[]="(".implode(", ",$O).")";if($Z){$yf=queries("SET IDENTITY_INSERT ".table($S)." ON");$I=queries("MERGE ".table($S)." USING (VALUES\n\t".implode(",\n\t",$Bo)."\n) AS source ($e) ON ".implode(" AND ",$Z).($go?"\nWHEN MATCHED THEN UPDATE SET ".implode(", ",$go):"")."\nWHEN NOT MATCHED THEN INSERT (".implode(", ",array_keys($yf?$O:$Vf)).") VALUES (".($yf?$e:implode(", ",$Vf)).");");if($yf)queries("SET IDENTITY_INSERT ".table($S)." OFF");}else$I=queries("INSERT INTO ".table($S)." (".implode(", ",array_keys($O)).") VALUES\n".implode(",\n",$Bo));return$I;}function
begin(){remember_query("BEGIN TRANSACTION");return$this->conn->begin();}function
slowQuery($G,$qn){if($this->conn->extension!="PDO_DBLIB"){$this->conn->timeout=$qn;return$G;}}function
convertSearch($u,array$X,array$n){return
convert_field($n)?:(preg_match('~^(bit|n?text|xml|json|vector|uniqueidentifier|sql_variant|hierarchyid|geography|geometry)$~',$n["type"])?"CAST($u AS nvarchar(max))":$u);}function
quoteBinary($nl){return"0x".bin2hex($nl);}function
warnings(){$I=[];foreach($this->conn->warnings()as$vh){$vh=trim(preg_replace('~^(\[[^]]+])+~','',$vh));if($vh!="")$I[]=$vh;}return
nl_br(h(implode("\n",$I)));}function
tableHelp($B,$kg=false){$Tg=["sys"=>"catalog-views/sys-","INFORMATION_SCHEMA"=>"information-schema-views/",];$_=$Tg[get_schema()];if($_)return"relational-databases/system-$_".preg_replace('~_~','-',strtolower($B))."-transact-sql";}function
quoteStart(){return'\[|'.parent::quoteStart();}function
quoteEnd($P){return($P=='['?'(]])|](?!\z)':parent::quoteEnd($P));}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^(guest|db_(owner|accessadmin|securityadmin|ddladmin|backupoperator|(deny)?data(reader|writer)))$~',$L):in_array($k,["master","tempdb","model","msdb"]));}}function
unicode_prefix($R){return(strlen($R)!=utf8_length($R)?"N":"");}function
idf_escape($u){return"[".str_replace("]","]]",$u)."]";}function
table($u){return($_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($te){return
get_vals("SELECT name FROM sys.databases WHERE name NOT IN ('master', 'tempdb', 'model', 'msdb')");}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return($_i?" $G$Z$Gl"."OFFSET $_i ROWS FETCH NEXT $z ROWS ONLY":($z?" TOP ($z)":"")." $G$Z");}function
limit1($S,$G,$Z,$Gl="\n"){return
limit($G,$Z,1,0,$Gl);}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_key_vals("SELECT name, collation_name FROM sys.databases");return$I[$k];}function
logged_user(){return
get_val("SELECT SUSER_NAME()");}function
tables_list(){return
get_key_vals("SELECT name, type_desc FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ORDER BY name");}function
count_tables(array$j){$I=[];foreach($j
as$k){connection()->select_db($k);$I[$k]=get_val("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES");}return$I;}function
table_status($B="",$Zd=false){$I=[];$cm=[];foreach(($Zd?[]:get_rows("SELECT object_id, SUM(CASE WHEN index_id < 2 THEN row_count ELSE 0 END) AS [Rows],
SUM(CASE WHEN index_id < 2 THEN used_page_count ELSE 0 END) * 8192 AS Data_length,
SUM(CASE WHEN index_id > 1 THEN used_page_count ELSE 0 END) * 8192 AS Index_length,
SUM(reserved_page_count - used_page_count) * 8192 AS Data_free
FROM sys.dm_db_partition_stats".($B!=""?"
WHERE object_id = OBJECT_ID(".q(table($B)).")":"")."
GROUP BY object_id",null,""))as$J){$ui=$J["object_id"];unset($J["object_id"]);$cm[$ui]=$J;}foreach(get_rows("SELECT ao.object_id, ao.name AS Name, ao.type_desc AS Engine,
	(SELECT cast(value as varchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', schema_name(schema_id), 'TABLE', ao.name, null, null)) AS Comment,
	CASE WHEN EXISTS (SELECT 1 FROM sys.indexes i WHERE i.object_id = ao.object_id AND i.is_disabled = 1) THEN 1 END AS invalid_index
FROM sys.all_objects AS ao
WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ".($B!=""?"AND name = ".q($B):"ORDER BY name"))as$J){$ui=$J["object_id"];unset($J["object_id"]);$I[$J["Name"]]=$J+idx($cm,$ui,[]);}return$I;}function
is_view(array$T){return$T["Engine"]=="VIEW";}function
fk_support(array$T){return
true;}function
type_length($V,array$J){return(preg_match("~char|binary~",$V)?($J["max_length"]==-1?"max":intval($J["max_length"])/($V[0]=='n'?2:1)):($V=="decimal"?"$J[precision],$J[scale]":(preg_match('~^(datetime2|datetimeoffset|time)$~',$V)?$J["scale"]:($V=="vector"?(intval($J["max_length"])-8)/4:""))));}function
fields($S){$Qb=get_key_vals("SELECT objname, cast(value as varchar(max)) FROM fn_listextendedproperty('MS_DESCRIPTION', 'schema', ".q(get_schema()).", 'table', ".q($S).", 'column', NULL)");$I=[];$Om=get_val("SELECT object_id FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') AND name = ".q($S));foreach(get_rows("SELECT c.max_length, c.precision, c.scale, c.name, c.is_nullable, c.is_identity, c.collation_name,
	COALESCE(bt.name, t.name) type, d.definition [default], d.name default_constraint, i.is_primary_key
FROM sys.all_columns c
JOIN sys.types t ON c.user_type_id = t.user_type_id
LEFT JOIN sys.types bt ON t.system_type_id = bt.user_type_id AND t.is_user_defined = 1
LEFT JOIN sys.default_constraints d ON c.default_object_id = d.object_id
LEFT JOIN sys.index_columns ic ON c.object_id = ic.object_id AND c.column_id = ic.column_id
LEFT JOIN sys.indexes i ON ic.object_id = i.object_id AND ic.index_id = i.index_id
WHERE c.object_id = ".q($Om))as$J){$V=$J["type"];$y=type_length($V,$J);$l=$J["default"];$Ec=false;if(preg_match("~^\\(N?('(?:[^']|'')*')\\)$~s",$l,$A))$l=idf_unescape($A[1]);elseif(preg_match('~^\(\(([-+]?[\d.]+)\)\)$~',$l,$A))$l=$A[1];elseif($l!==null){$l=preg_replace('~^\((.*)\)$~s','\1',$l);$Ec=true;}$I[$J["name"]]=["field"=>$J["name"],"full_type"=>$V.($y!=""?"($y)":""),"type"=>$V,"length"=>$y,"default"=>$l,"default_sql"=>$Ec,"default_constraint"=>$J["default_constraint"],"null"=>$J["is_nullable"],"auto_increment"=>$J["is_identity"],"collation"=>$J["collation_name"],"privileges"=>($V=="timestamp"?["select"=>1,"where"=>1,"order"=>1]:["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1]),"primary"=>$J["is_primary_key"],"comment"=>$Qb[$J["name"]],];}foreach(get_rows("SELECT * FROM sys.computed_columns WHERE object_id = ".q($Om))as$J){$I[$J["name"]]["generated"]=($J["is_persisted"]?"PERSISTED":"VIRTUAL");$I[$J["name"]]["default"]=$J["definition"];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SELECT i.name, key_ordinal, is_unique, is_primary_key, is_disabled, c.name AS column_name, is_descending_key
FROM sys.indexes i
INNER JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
INNER JOIN sys.columns c ON ic.object_id = c.object_id AND ic.column_id = c.column_id
WHERE OBJECT_NAME(i.object_id) = ".q($S),$h)as$J){$B=$J["name"];$I[$B]["type"]=($J["is_primary_key"]?"PRIMARY":($J["is_unique"]?"UNIQUE":"INDEX"));$I[$B]["lengths"]=[];$I[$B]["invalid"]=!!$J["is_disabled"];$I[$B]["columns"][$J["key_ordinal"]]=$J["column_name"];$I[$B]["descs"][$J["key_ordinal"]]=($J["is_descending_key"]?'1':null);}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^[]|\[[^]]*])*\s+AS\s+~isU','',get_val("SELECT VIEW_DEFINITION FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_SCHEMA = SCHEMA_NAME() AND TABLE_NAME = ".q($B)))];}function
collations(){$I=[];foreach(get_vals("SELECT name FROM fn_helpcollations()")as$Ib)$I[preg_replace('~_.*~','',$Ib)][]=$Ib;return$I;}function
information_schema($k,$L=""){return
in_array($L!=""?$L:get_schema(),["INFORMATION_SCHEMA","sys"]);}function
error(){return
nl_br(h(preg_replace('~^(\[[^]]*])+~m','',connection()->error)));}function
create_database($k,$Ib){return
queries("CREATE DATABASE ".idf_escape($k).(preg_match('~^[a-z0-9_]+$~i',$Ib)?" COLLATE $Ib":""));}function
drop_databases(array$j){return!!queries("DROP DATABASE ".implode(", ",array_map('Adminer\idf_escape',$j)));}function
rename_database($B,$Ib){if(preg_match('~^[a-z0-9_]+$~i',$Ib))queries("ALTER DATABASE ".idf_escape(DB)." COLLATE $Ib");queries("ALTER DATABASE ".idf_escape(DB)." MODIFY NAME = ".idf_escape($B));return
true;}function
auto_increment(){return" IDENTITY".($_POST["Auto_increment"]!=""?"(".number($_POST["Auto_increment"]).",1)":"")." PRIMARY KEY";}function
alter_table($S,$B,array$o,array$ve,$f,$yd,$Ib,$Na,$Cj){$b=[];$Qb=[];$fj=fields($S);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b["DROP"][]=" COLUMN $d";else{$dj=idx($fj[$n[0]],"comment");if($X[5]!=($dj!=""?" COMMENT ".q($dj):""))$Qb[idf_unescape($X[0])]=[$dj!="",substr($X[5],9)];unset($X[5]);if(preg_match('~ AS ~',$X[3]))unset($X[1],$X[2]);if($n[0]=="")$b["ADD"][]="\n  ".implode("",$X).($S==""?str_replace(" FOREIGN KEY ($X[0])","",$ve[$X[0]]):"");else{$l=$X[3];unset($X[3]);unset($X[6]);if($d!=$X[0])queries("EXEC sp_rename ".q(table($S).".$d").", ".q(idf_unescape($X[0])).", 'COLUMN'");$b["ALTER COLUMN ".implode("",$X)][]="";$ej=$fj[$n[0]];if(default_value($ej)!=$l){if($ej["default"]!==null)$b["DROP"][]=" ".idf_escape($ej["default_constraint"]);if($l)$b["ADD"][]="\n $l FOR $d";}}}}if($S==""){$ma=(array)$b["ADD"];foreach($ve
as$x=>$X){if(!is_string($x))$ma[]="\n$X";}if(!queries("CREATE TABLE ".table($B)." (".implode(",",$ma)."\n)"))return
false;}else{if($S!=$B)queries("EXEC sp_rename ".q(table($S)).", ".q($B));if($ve)$b[""]=$ve;foreach($b
as$x=>$X){if(!queries("ALTER TABLE ".table($B)." $x".implode(",",$X)))return
false;}}$qk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($B);foreach($Qb
as$x=>$X){list($fd,$Ob)=$X;$rk="$qk, @level2type = N'Column', @level2name = ".q($x);if($fd)queries("EXEC sp_dropextendedproperty $rk");if($Ob!="")queries("EXEC sp_addextendedproperty $rk, @value = $Ob");}if($f!==null){if(idx(table_status1($B),"Comment")!="")queries("EXEC sp_dropextendedproperty $qk");if($f!="")queries("EXEC sp_addextendedproperty $qk, @value = ".q($f));}return
true;}function
alter_indexes($S,$b){$v=[];$fd=[];$uk=[];foreach($b
as$X){if($X[2]=="DROP"){if($X[0]=="PRIMARY"||($X[0]=="UNIQUE"&&get_val("SELECT is_unique_constraint FROM sys.indexes WHERE object_id = OBJECT_ID(".q(table($S)).") AND name = ".q($X[1]))))$fd[]=idf_escape($X[1]);else$v[]=idf_escape($X[1])." ON ".table($S);}else$uk[]=($X[0]!="PRIMARY"?"CREATE $X[0] ".($X[0]!="INDEX"?"INDEX ":"").idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S):"ALTER TABLE ".table($S)." ADD PRIMARY KEY")." (".implode(", ",$X[2]).")";}if($fd)array_unshift($uk,"ALTER TABLE ".table($S)." DROP ".implode(", ",$fd));if($v)array_unshift($uk,"DROP INDEX ".implode(", ",$v));foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
found_rows(array$T,array$Z){}function
foreign_keys($S){$I=[];$Ki=["CASCADE","NO ACTION","SET NULL","SET DEFAULT"];$L=get_schema();foreach(get_rows("EXEC sp_fkeys @fktable_name = ".q($S).", @fktable_owner = ".q($L))as$J){$q=&$I[$J["FK_NAME"]];$q["db"]=($J["PKTABLE_QUALIFIER"]==DB?"":$J["PKTABLE_QUALIFIER"]);$q["ns"]=($J["PKTABLE_OWNER"]==$L?"":$J["PKTABLE_OWNER"]);$q["table"]=$J["PKTABLE_NAME"];$q["on_update"]=$Ki[$J["UPDATE_RULE"]];$q["on_delete"]=$Ki[$J["DELETE_RULE"]];$q["source"][]=$J["FKCOLUMN_NAME"];$q["target"][]=$J["PKCOLUMN_NAME"];}return$I;}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Go){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Go)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Go,$fn){return
apply_queries("ALTER SCHEMA ".idf_escape($fn)." TRANSFER",array_merge($U,$Go));}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SELECT s.name [Trigger],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(s.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(s.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing],
c.text
FROM sysobjects s
JOIN syscomments c ON s.id = c.id
WHERE s.xtype = 'TR' AND s.name = ".q($B));$I=reset($K);if($I)$I["Statement"]=preg_replace('~^.+\s+AS\s+~isU','',$I["text"]);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT sys1.name,
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsertTrigger') = 1 THEN 'INSERT'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsUpdateTrigger') = 1 THEN 'UPDATE'
	WHEN OBJECTPROPERTY(sys1.id, 'ExecIsDeleteTrigger') = 1 THEN 'DELETE' END [Event],
CASE WHEN OBJECTPROPERTY(sys1.id, 'ExecIsInsteadOfTrigger') = 1 THEN 'INSTEAD OF' ELSE 'AFTER' END [Timing]
FROM sysobjects sys1
JOIN sysobjects sys2 ON sys1.parent_obj = sys2.id
WHERE sys1.xtype = 'TR' AND sys2.name = ".q($S))as$J)$I[$J["name"]]=[$J["Timing"],$J["Event"]];return$I;}function
trigger_options(){return["Timing"=>["AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE"],"Type"=>["AS"],];}function
routine($B,$V){$Hc=get_val("SELECT m.definition
FROM sys.objects o
JOIN sys.sql_modules m ON m.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)." AND o.type = ".q($V=="PROCEDURE"?"P":"FN"));if(!$Hc)return[];preg_match('~^((?:[^[]|\[[^]]*])*\s+AS\s+)(?=\S)(.*)\z~isU',$Hc,$A);$hf=$A[1];$I=["definition"=>$A[2],"fields"=>[]];foreach(get_rows("SELECT p.name, TYPE_NAME(p.user_type_id) [type], p.max_length, p.precision, p.scale, p.is_output
FROM sys.parameters p
JOIN sys.objects o ON p.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)."
ORDER BY p.parameter_id")as$J){$fe=$J["type"];$y=type_length($fe,$J);$n=["field"=>preg_replace('~^@~','',$J["name"]),"type"=>$fe,"length"=>$y,"full_type"=>$fe.($y!=""?"($y)":""),"null"=>true,"inout"=>($J["is_output"]?"OUTPUT":""),"default"=>($J["name"]!=""&&preg_match('~'.preg_quote($J["name"],"~").'\s(?:[^=,(\'@]|\([^)]*\))*=\s*(N?\'(?:[^\']|\'\')*+\'|[-+]?[\w.]+)~i',$hf,$A)?$A[1]:null),];if($n["field"]=="")$I["returns"]=$n;else$I["fields"][]=$n;}return$I;}function
routines(){return
get_rows("SELECT o.name SPECIFIC_NAME, o.name ROUTINE_NAME,
	CASE o.type WHEN 'P' THEN 'PROCEDURE' ELSE 'FUNCTION' END ROUTINE_TYPE, TYPE_NAME(p.user_type_id) DTD_IDENTIFIER
FROM sys.objects o
LEFT JOIN sys.parameters p ON o.object_id = p.object_id AND p.parameter_id = 0
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.type IN ('P', 'FN')
ORDER BY o.name");}function
routine_languages(){return[];}function
routine_options($el){return[];}function
routine_id($B,array$J){return
table($B);}function
schemas(){return
get_vals("SELECT name FROM sys.schemas");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return
get_val("SELECT SCHEMA_NAME()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;return!!get_val("SELECT 1 FROM sys.schemas WHERE name = ".q($L),0,$h);}function
schema_comment($L){return(string)get_val("SELECT CAST(value AS nvarchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', ".q($L).", NULL, NULL, NULL, NULL)");}function
set_schema_comment($L,$f){$qk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L);return(schema_comment($L)==""||queries("EXEC sp_dropextendedproperty $qk"))&&($f==""||queries("EXEC sp_addextendedproperty $qk, @value = ".q($f)));}function
create_sql($S,$Na,$Dm){$Q=table_status1($S);if(is_view($Q)){$Fo=view($S);return"CREATE VIEW ".table($S)." AS $Fo[select]";}$qk="EXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($S);$Qb=($Q["Comment"]!=""?";\n\n$qk, @value = ".q($Q["Comment"]):"");$o=[];$hk=false;foreach(fields($S)as$B=>$n){$X=process_field($n,$n);if($X[6])$hk=true;unset($X[5]);if($n["generated"])unset($X[1],$X[2]);$o[]=implode("",$X);if($n["comment"]!="")$Qb
.=";\n\n$qk, @level2type = N'Column', @level2name = ".q($B).", @value = ".q($n["comment"]);}foreach(indexes($S)as$B=>$v){if(!$hk||$v["type"]!="PRIMARY"){$e=[];foreach($v["columns"]as$x=>$X)$e[]=idf_escape($X).($v["descs"][$x]?" DESC":"");$B=idf_escape($B);$o[]=($v["type"]=="INDEX"?"INDEX $B":"CONSTRAINT $B ".($v["type"]=="UNIQUE"?"UNIQUE":"PRIMARY KEY"))." (".implode(", ",$e).")";}}foreach(driver()->checkConstraints($S)as$B=>$tb)$o[]="CONSTRAINT ".idf_escape($B)." CHECK ($tb)";return"CREATE TABLE ".table($S)." (\n\t".implode(",\n\t",$o)."\n)$Qb";}function
foreign_keys_sql($S){$o=[];foreach(foreign_keys($S)as$ve)$o[]=ltrim(format_foreign_key($ve));return($o?"ALTER TABLE ".table($S)." ADD\n\t".implode(",\n\t",$o).";\n\n":"");}function
truncate_sql($S){return"TRUNCATE TABLE ".table($S);}function
use_sql($xc,$Dm=""){return"USE ".idf_escape($xc);}function
use_schema_sql($L,$Dm){$B=idf_escape($L);$i="EXEC(".q("CREATE SCHEMA $B").")";$f=schema_comment($L);if($f!="")$i="BEGIN\n$i\nEXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L).", @value = ".q($f)."\nEND";return($Dm=="DROP+CREATE"?"DROP SCHEMA IF EXISTS $B;\n":"")."IF SCHEMA_ID(".q($L).") IS NULL $i";}function
trigger_sql($S){$I="";foreach(triggers($S)as$B=>$Jn)$I
.=create_trigger(" ON ".table($S),trigger($B,$S)).";";return$I;}function
convert_field(array$n){if($n["type"]=="timestamp")return"CONVERT(varchar(18), CONVERT(binary(8), ".idf_escape($n["field"])."), 1)";}function
unconvert_field(array$n,$I){return($n["type"]=="timestamp"?"CONVERT(binary(8), $I, 1)":$I);}function
support($ae){return
preg_match('~^(check|comment|columns|database|drop_col|dump|fast_status|indexes|descidx|procedure|routine|routine_default|scheme|sql|table|transaction_ddl|trigger|view|view_trigger)$~',$ae);}}add_driver("oracle","Oracle");if(isset($_GET["oracle"])){define('Adminer\DRIVER',"oracle");function
easy_connect(array$N){return
url_host($N["host"]).($N["port"]!=""?":$N[port]":"").$N["path"];}if(extension_loaded("oci8")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="OCI8";var$error_offset=0;var$timeout=0;private$link,$transaction=false;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=@oci_new_connect($W,$E,easy_connect($N),"AL32UTF8");if($this->link){$this->server_info=oci_server_version($this->link);return'';}$m=oci_error();return($m?$m["message"]:lang(33));}function
quote($R){return"'".str_replace("'","''",$R)."'";}function
select_db($xc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($xc));}function
query($G,$Vn=false){$H=oci_parse($this->link,$G);$this->error="";$this->error_offset=0;if(!$H){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];return
false;}$qn=$this->timeout;$xk=$this->query_timeout;if($qn){$this->timeout=0;$this->timeout(1000*$qn);}$Fd=[];$I=adminer()->executeQuery($G,function()use($H,&$Fd){$Fd=php_errors(function()use($H,&$I){$I=oci_execute($H,($this->transaction?OCI_NO_AUTO_COMMIT:OCI_COMMIT_ON_SUCCESS));});return$I;});if($qn)$this->timeout($xk);if($Fd)$this->error=end($Fd);if(!$I){$m=oci_error($H);$this->error_offset=($m?$m["offset"]:0);}if($I){if(oci_num_fields($H))return
new
Result($H);$this->affected_rows=oci_num_rows($H);oci_free_statement($H);}return$I;}function
timeout($Mh){$this->query_timeout=$Mh;return
function_exists('oci_set_call_timeout')&&oci_set_call_timeout($this->link,$Mh);}function
inTransaction(){return$this->transaction;}function
begin(){$this->transaction=true;return
true;}function
commit(){return$this->end_transaction($this->transaction_command("COMMIT",'oci_commit'));}function
rollback(){return$this->end_transaction($this->transaction_command("ROLLBACK",'oci_rollback'));}private
function
transaction_command($G,$r){return
adminer()->executeQuery($G,function()use($r){return@$r($this->link);});}private
function
end_transaction($I){$this->transaction=false;if(!$I){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];}return$I;}}class
Result{var$num_rows;private$result,$offset=1;function
__construct($H){$this->result=$H;}private
function
convert($J){foreach((array)$J
as$x=>$X){if(is_a($X,'OCILob')||is_a($X,'OCI-Lob'))$J[$x]=$X->load();}return$J;}function
fetch_assoc(){return$this->convert(oci_fetch_assoc($this->result));}function
fetch_row(){return$this->convert(oci_fetch_row($this->result));}function
fetch_field(){$d=$this->offset++;$I=new
\stdClass;$I->name=oci_field_name($this->result,$d);$V=oci_field_type($this->result,$d);$I->native_type=idx([100=>"binary_float","binary_double"],$V,$V);return$I;}}}elseif(extension_loaded("pdo_oci")){class
Db
extends
PdoDb{var$extension="PDO_OCI";var$timeout=0;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){return$this->dsn("oci:dbname=//".easy_connect($N).";charset=AL32UTF8",$W,$E);}function
select_db($xc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($xc));}function
query($G,$Vn=false){$qn=$this->timeout;if(!$qn)return
parent::query($G,$Vn);$xk=$this->query_timeout;$this->timeout=0;$this->timeout(1000*$qn);$I=parent::query($G,$Vn);$this->timeout($xk);return$I;}function
timeout($Mh){$this->query_timeout=$Mh;return$this->pdo->setAttribute(1004,$Mh);}}}class
Driver
extends
SqlDriver{static$extensions=["OCI8","PDO_OCI"];static$jush="oracle";static$serverPath=true;var$insertFunctions=["date"=>"current_date","timestamp"=>"current_timestamp",];var$editFunctions=["number|float|double"=>"+/-","date|timestamp"=>"+ interval/- interval","char|clob"=>"||",];var$functions=["length","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];function
operators($Nm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_object($g))$g->query("ALTER SESSION SET CURSOR_SHARING = FORCE"." NLS_DATE_FORMAT = 'YYYY-MM-DD HH24:MI:SS'"." NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF'"." NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF TZH:TZM'");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["number"=>38,"binary_float"=>12,"binary_double"=>21],lang(37)=>["date"=>19,"timestamp"=>29,"interval year"=>12,"interval day"=>28],lang(38)=>["char"=>2000,"varchar2"=>4000,"nchar"=>2000,"nvarchar2"=>4000,"clob"=>4294967295,"nclob"=>4294967295],lang(39)=>["raw"=>2000,"long raw"=>2147483648,"blob"=>4294967295,"bfile"=>4294967296],lang(41)=>["sdo_geometry"=>0],];}function
begin(){return$this->conn->begin();}function
slowQuery($G,$qn){$this->conn->timeout=$qn;return$G;}function
convertSearch($u,array$X,array$n){$V=$n["type"];$Lj=strpos($X["op"],"LIKE")!==false;if($V=="xmltype")return"XMLSERIALIZE(CONTENT $u AS VARCHAR2(4000))";if($V=="json")return"JSON_SERIALIZE($u)";if(preg_match('~^(date|timestamp)~',$V))return"TO_CHAR($u, 'YYYY-MM-DD HH24:MI:SS')";if(preg_match('~char~',$V)||(preg_match('~clob~',$V)&&$Lj))return$u;return(!$Lj&&preg_match(number_type(),$V)?$u:"TO_CHAR($u)");}function
quoteBinary($nl){return"HEXTORAW(".q(bin2hex($nl)).")";}function
typeName(\stdClass$n){return
strtolower(parent::typeName($n));}function
errorLine($G){$_i=(isset($this->conn->error_offset)?$this->conn->error_offset:0);return($_i?substr_count($G,"\n",0,min($_i,strlen($G)))+1:0);}function
tableHelp($B,$kg=false){if(DB=="SYS"){if(preg_match('~^G?V_\$(.+)~',$B,$A))return"refrn/V-$A[1].html";if(preg_match('~^(ALL|DBA|USER)_~',$B))return"refrn/$B.html";}}function
select($S,array$M,array$Z,array$Pe,array$C=[],$z=1,$D=0,$jk=false){if(in_array("*",$M)){$gc=[];$ze=false;foreach(fields($S)as$B=>$n){$Ha=convert_field($n);$ze=($ze||$Ha);$gc[]=($Ha?"$Ha AS ":"").idf_escape($B);}if($ze)$M=$gc;}return
parent::select($S,$M,$Z,$Pe,$C,$z,$D,$jk);}function
allFields(){$I=[];$K=get_rows('SELECT c.table_name "tab", c.column_name "field", c.data_type "type", c.nullable "nullable",
	c.data_precision "precision", c.data_scale "scale", c.char_col_decl_length "char_length"
FROM all_tab_columns c
WHERE '.where_owner("c.owner").'
ORDER BY c.table_name, c.column_id',$this->conn);foreach($K
as$J){$y=($J["precision"]==""&&$J["scale"]!=""?"*":$J["precision"]).",$J[scale]";$J["length"]=(strpos($J["type"],"(")?"":($y==","?$J["char_length"]:$y));$J["type"]=strtolower($J["type"]);$J["null"]=($J["nullable"]=="Y");$I[$J["tab"]][]=$J;}return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($te){$I=get_vals("SELECT username FROM all_users WHERE oracle_maintained = 'N' ORDER BY 1");return($I?:get_vals("SELECT username FROM all_users ORDER BY 1"));}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return($_i?" * FROM (SELECT t.*, rownum AS rnum FROM (SELECT $G$Z) t WHERE rownum <= ".($z+$_i).") WHERE rnum > $_i":($z?" * FROM (SELECT $G$Z) WHERE rownum <= ".($z+$_i):" $G$Z"));}function
limit1($S,$G,$Z,$Gl="\n"){return" $G$Z";}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_val("SELECT value FROM nls_database_parameters WHERE parameter = 'NLS_CHARACTERSET'");return$I;}function
logged_user(){return
get_val("SELECT USER FROM DUAL");}function
where_owner($oj="owner"){return"$oj = ".q(DB);}function
views_table($e){return"(SELECT $e FROM all_views WHERE ".where_owner().")";}function
objects_table(){return"(SELECT object_name, DECODE(object_type, 'VIEW', 'view', 'table') object_type FROM all_objects WHERE ".where_owner()." AND object_type IN ('TABLE', 'VIEW'))";}function
tables_list(){return
get_key_vals("SELECT * FROM ".objects_table()." ORDER BY 1");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=get_val("SELECT COUNT(*) FROM all_objects WHERE object_type IN ('TABLE', 'VIEW') AND owner = ".q($k));return$I;}function
table_status($B="",$Zd=false){$I=[];$tl=q($B);if($Zd||$B!=""){foreach(get_rows('SELECT object_name "Name", object_type "Engine" FROM '.objects_table().($B!=""?" WHERE object_name = $tl":"").' ORDER BY 1')as$J)$I[$J["Name"]]=$J;return$I;}foreach(get_rows('SELECT t.table_name "Name", \'table\' "Engine", s.bytes "Data_length", i.bytes "Index_length", t.num_rows "Rows"
FROM all_tables t
LEFT JOIN (SELECT segment_name, SUM(bytes) bytes FROM user_segments WHERE segment_type LIKE \'TABLE%\' GROUP BY segment_name) s ON s.segment_name = t.table_name
LEFT JOIN (SELECT i.table_name, SUM(s.bytes) bytes FROM user_indexes i
	JOIN user_segments s ON s.segment_name = i.index_name AND s.segment_type LIKE \'INDEX%\' GROUP BY i.table_name) i ON i.table_name = t.table_name
WHERE '.where_owner("t.owner")."
UNION SELECT view_name, 'view', 0, 0, 0 FROM ".views_table("view_name")."
ORDER BY 1")as$J)$I[$J["Name"]]=$J;foreach(get_vals("SELECT table_name FROM all_indexes ai WHERE ".where_owner("table_owner")." AND (status = 'UNUSABLE'
	OR EXISTS (SELECT 1 FROM all_ind_partitions aip WHERE aip.index_owner = ai.owner AND aip.index_name = ai.index_name AND aip.status = 'UNUSABLE')
	OR EXISTS (SELECT 1 FROM all_ind_subpartitions ais WHERE ais.index_owner = ai.owner AND ais.index_name = ai.index_name AND ais.status = 'UNUSABLE'))")as$S){if($I[$S])$I[$S]["invalid_index"]="1";}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return
true;}function
fields($S){$I=[];$yf=null;$hk=[];foreach(table_constraints($S)as$Zb){if($Zb["type"]=="P")$hk=$Zb["columns"];}foreach(get_rows("SELECT * FROM all_tab_columns WHERE table_name = ".q($S)." AND ".where_owner()." ORDER BY column_id")as$J){$V=$J["DATA_TYPE"];$y=($J["DATA_PRECISION"]==""&&$J["DATA_SCALE"]!=""?"*":$J["DATA_PRECISION"]).",$J[DATA_SCALE]";if($y==","){$y=($V=="RAW"?$J["DATA_LENGTH"]:(preg_match('~CHAR~',$V)?$J["CHAR_COL_DECL_LENGTH"]:""));if($J["CHAR_USED"]=="C"&&preg_match('~^(VARCHAR2|CHAR)$~',$V))$y="$J[CHAR_LENGTH] CHAR";}elseif(strpos($V,"("))$y="";$l=$J["DATA_DEFAULT"];$Ec=false;if($l!==null){$l=rtrim($l);if(preg_match("~^'(?:[^']|'')*'\$~s",$l))$l=idf_unescape($l);elseif(preg_match('~^NULL$~i',$l))$l=null;else$Ec=!is_numeric($l);}if($J["IDENTITY_COLUMN"]=="YES"){if($yf===null)$yf=get_key_vals("SELECT column_name, generation_type FROM all_tab_identity_cols WHERE table_name = ".q($S)." AND ".where_owner());$l="GENERATED ".$yf[$J["COLUMN_NAME"]].($J["DEFAULT_ON_NULL"]=="YES"?" ON NULL":"")." AS IDENTITY";}$mk=["insert"=>1,"select"=>1,"update"=>1,"order"=>1];if($J["DATA_TYPE_OWNER"]==""||$V=="XMLTYPE")$mk["where"]=1;$I[$J["COLUMN_NAME"]]=["field"=>$J["COLUMN_NAME"],"full_type"=>$V.($y?"($y)":""),"type"=>strtolower($V),"length"=>$y,"default"=>$l,"default_sql"=>($Ec&&$J["IDENTITY_COLUMN"]!="YES"),"null"=>($J["NULLABLE"]=="Y"),"auto_increment"=>($J["IDENTITY_COLUMN"]=="YES"),"privileges"=>$mk,"primary"=>in_array($J["COLUMN_NAME"],$hk),];}return$I;}function
table_constraints($S,$h=null){static$ib=[];if(!$h&&isset($ib[$S]))return$ib[$S];$I=[];foreach(get_rows('SELECT c.constraint_name "name", c.constraint_type "type", c.r_owner "r_owner", c.r_constraint_name "r_constraint", c.delete_rule "delete_rule", cc.column_name "column"
FROM all_constraints c
JOIN all_cons_columns cc ON cc.owner = c.owner AND cc.constraint_name = c.constraint_name
WHERE c.constraint_type IN (\'P\', \'U\', \'R\') AND '.where_owner("c.owner")." AND c.table_name = ".q($S).'
ORDER BY cc.position',$h)as$J){$B=$J["name"];$I[$B]["type"]=$J["type"];$I[$B]["r_owner"]=$J["r_owner"];$I[$B]["r_constraint"]=$J["r_constraint"];$I[$B]["delete_rule"]=$J["delete_rule"];$I[$B]["columns"][]=$J["column"];}if(!$h)$ib[$S]=$I;return$I;}function
indexes($S,$h=null){$I=[];$ac=[];$Bj=[];foreach(table_constraints($S,$h)as$B=>$Zb)$ac[$B]=$Zb["type"];foreach(get_rows("SELECT aic.*, atc.data_default, ai.status, ai.partitioned
FROM all_ind_columns aic
JOIN all_indexes ai ON ai.owner = aic.index_owner AND ai.index_name = aic.index_name
LEFT JOIN all_tab_cols atc ON aic.column_name = atc.column_name AND aic.table_name = atc.table_name AND aic.index_owner = atc.owner
WHERE aic.table_name = ".q($S)." AND ".where_owner("aic.table_owner")."
ORDER BY aic.column_position",$h)as$J){$Kf=$J["INDEX_NAME"];$Mb=$J["DATA_DEFAULT"];$Mb=($Mb?trim($Mb,'"'):$J["COLUMN_NAME"]);$V=idx($ac,$Kf);$I[$Kf]["type"]=($V=="P"?"PRIMARY":($V=="U"?"UNIQUE":"INDEX"));$I[$Kf]["invalid"]=($J["STATUS"]=="UNUSABLE");$I[$Kf]["columns"][]=$Mb;$I[$Kf]["lengths"][]=($J["CHAR_LENGTH"]&&$J["CHAR_LENGTH"]!=$J["COLUMN_LENGTH"]?$J["CHAR_LENGTH"]:null);$I[$Kf]["descs"][]=($J["DESCEND"]&&$J["DESCEND"]=="DESC"?'1':null);if($J["PARTITIONED"]=="YES")$Bj[$Kf]=q($Kf);}if($Bj){$Df=where_owner("index_owner")." AND index_name IN (".implode(", ",$Bj).") AND status = 'UNUSABLE'";foreach(get_rows("SELECT index_name FROM all_ind_partitions WHERE $Df UNION SELECT index_name FROM all_ind_subpartitions WHERE $Df",$h)as$J)$I[$J["INDEX_NAME"]]["invalid"]=true;}uasort($I,function($ia,$Ra){$C=["PRIMARY"=>0,"UNIQUE"=>1,"INDEX"=>2];return$C[$ia["type"]]-$C[$Ra["type"]];});return$I;}function
view($B){$K=get_rows('SELECT text "select" FROM '.views_table("view_name, text").' WHERE view_name = '.q($B));return($K?$K[0]:[]);}function
collations(){return[];}function
information_schema($k,$L=""){return
in_array($L!=""?$L:$k,["INFORMATION_SCHEMA","SYS","SYSTEM"]);}function
error(){return
h(connection()->error);}function
explain(Db$g,$G){$g->query("EXPLAIN PLAN FOR $G");return$g->query("SELECT * FROM plan_table");}function
found_rows(array$T,array$Z){}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$ve,$f,$yd,$Ib,$Na,$Cj){$b=$fd=[];$fj=($S?fields($S):[]);foreach($o
as$n){$X=$n[1];if($X&&$n[0]!=""&&idf_escape($n[0])!=$X[0])queries("ALTER TABLE ".table($S)." RENAME COLUMN ".idf_escape($n[0])." TO $X[0]");$ej=$fj[$n[0]];if($X&&$ej){$Bi=process_field($ej,$ej);if(array_slice($X,1)==array_slice($Bi,1))continue;if($X[2]==$Bi[2])$X[2]="";}if($X){list($X[2],$X[3])=[$X[3],$X[2]];$b[]=($S!=""?($n[0]!=""?"MODIFY (":"ADD ("):"  ").implode($X).($S!=""?")":"");}else$fd[]=idf_escape($n[0]);}$b=array_merge($b,$ve);if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)");return(!$b||queries("ALTER TABLE ".table($S)."\n".implode("\n",$b)))&&(!$fd||queries("ALTER TABLE ".table($S)." DROP (".implode(", ",$fd).")"))&&($S==$B||queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)));}function
alter_indexes($S,$b){$fd=[];$uk=[];foreach($b
as$X){if($X[0]!="INDEX"){$X[2]=preg_replace('~ DESC$~','',$X[2]);$i=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");array_unshift($uk,"ALTER TABLE ".table($S).$i);}elseif($X[2]=="DROP")$fd[]=idf_escape($X[1]);else$uk[]="CREATE INDEX ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S)." (".implode(", ",$X[2]).")";}if($fd)array_unshift($uk,"DROP INDEX ".implode(", ",$fd));foreach($uk
as$G){if(!queries($G))return
false;}return
true;}function
foreign_keys($S){$I=[];$in=[];foreach(table_constraints($S)as$B=>$Zb){if($Zb["type"]=="R"){$I[$B]=["source"=>$Zb["columns"],"target"=>[],"on_delete"=>$Zb["delete_rule"],"on_update"=>null,];$in[$B]=[$Zb["r_owner"],$Zb["r_constraint"]];}}if($in){$Z=[];foreach($in
as$fn)$Z[]="(owner = ".q($fn[0])." AND constraint_name = ".q($fn[1]).")";foreach(get_rows("SELECT owner, constraint_name, table_name, column_name FROM all_cons_columns WHERE ".implode(" OR ",array_unique($Z))." ORDER BY position")as$J){foreach($in
as$B=>$fn){if($fn==[$J["OWNER"],$J["CONSTRAINT_NAME"]]){$I[$B]["db"]=($J["OWNER"]==DB?"":$J["OWNER"]);$I[$B]["table"]=$J["TABLE_NAME"];$I[$B]["target"][]=$J["COLUMN_NAME"];}}}}return$I;}function
trigger($B,$S){if($B=="")return[];$K=get_rows('SELECT trigger_name "Trigger", trigger_type "Type", triggering_event "Event", trigger_body "Statement"
FROM all_triggers
WHERE trigger_name = '.q($B)." AND ".where_owner());$I=reset($K);if($I){$V=$I["Type"];$I["Timing"]=(preg_match('~^(BEFORE|AFTER|INSTEAD OF)~',$V,$A)?$A[1]:$V);$I["Type"]=(preg_match('~EACH ROW~',$V)||$V=="INSTEAD OF"?"FOR EACH ROW":"");}return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT trigger_name, trigger_type, triggering_event FROM all_triggers WHERE table_name = ".q($S)." AND ".where_owner())as$J)$I[$J["TRIGGER_NAME"]]=[preg_replace('~ (STATEMENT|EACH ROW)$~','',$J["TRIGGER_TYPE"]),$J["TRIGGERING_EVENT"]];return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE","INSERT OR UPDATE","INSERT OR DELETE","UPDATE OR DELETE","INSERT OR UPDATE OR DELETE"],"Type"=>["FOR EACH ROW",""],];}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Go){return
apply_queries("DROP VIEW",$Go);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
last_id($H){return"0";}function
create_database($k,$Ib){$I=queries("CREATE USER ".idf_escape($k)." NO AUTHENTICATION");return($I?queries("GRANT UNLIMITED TABLESPACE TO ".idf_escape($k)):$I);}function
drop_databases(array$j){$I=true;foreach($j
as$k)$I=!!queries("DROP USER ".idf_escape($k)." CASCADE")&&$I;return$I;}function
rename_database($B,$Ib){return!!queries("ALTER USER ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
show_variables(){return
get_rows('SELECT name, display_value FROM v$parameter');}function
show_status(){$I=[];$K=get_rows('SELECT * FROM v$instance');foreach(reset($K)as$x=>$X)$I[]=[$x,$X];return$I;}function
process_list(){return
get_rows('SELECT
	sess.process AS "process",
	sess.username AS "user",
	sess.schemaname AS "schema",
	sess.status AS "status",
	sess.wait_class AS "wait_class",
	sess.seconds_in_wait AS "seconds_in_wait",
	sql.sql_text AS "sql_text",
	sess.machine AS "machine",
	sess.port AS "port"
FROM v$session sess
LEFT JOIN v$sql sql ON sql.sql_id = sess.sql_id
WHERE sess.type = \'USER\'
ORDER BY PROCESS
');}function
convert_field(array$n){if($n["type"]=="sdo_geometry")return"SDO_UTIL.TO_WKTGEOMETRY(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["type"]=="sdo_geometry"?"SDO_UTIL.FROM_WKTGEOMETRY($I)":$I);}function
support($ae){return
preg_match('~^(columns|database|drop_col|fast_status|indexes|descidx|processlist|sql|status|table|trigger|variables|view|view_trigger)$~',$ae);}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($i=false){return
password_file($i);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($N){return
h($N);}function
database(){return
DB;}function
databases($te=true){return
get_databases($te);}function
pluginsLinks(){}function
operators($Nm=null){return
driver()->operators($Nm);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$oc){return$oc;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(45)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$sf=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$El=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($sf!=""?" - $sf":""),'short_name'=>'Adminer','description'=>lang(46),'start_url'=>$El,'scope'=>$El,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($tc=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Hh){$p="adminer$Hh.css";if(file_exists($p)){$he=file_get_contents($p);$I["$p?v=".crc32($he)]=($Hh?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$he)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.lang(47).'<td>',html_select("auth[driver]",SqlDriver::$drivers,DRIVER,on('change','loginDriver'),'label-driver')),adminer()->loginFormField('server','<tr><th id="label-server">'.lang(48).'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".lang(49)."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.lang(50).'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'.script("fire(qs('#username').form['auth[driver]'], 'change');")),adminer()->loginFormField('password','<tr><th id="label-password">'.lang(51).'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.lang(17).'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(52)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(53))."\n";}function
loginFormField($B,$jf,$Y){return$jf.$Y."\n";}function
login($Yg,#[\SensitiveParameter]
$E){if($E=="")return
lang(54).require_password_link(null);if(!Driver::$passwords)return
lang(55).require_password_link($E);if(!password_required())return
lang(56).require_password_link($E);return
true;}function
tableName(array$Nm){return
h($Nm["Name"]);}function
fieldName(array$n,$C=0){$V=$n["full_type"].($n["null"]?" NULL":"");$f=$n["comment"];return'<span title="'.h($V.($f!=""?($V?": ":"").$f:'')).'">'.h($n["field"]).'</span>';}function
commentValue($V,$f){if($f==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($f);$ak=function($nl,$mb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$mb>",preg_replace('~\|$~m',"",rtrim($nl))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($A)use($ak){return"<table>\n".($A[1]?"<thead>".$ak($A[2],'th')."<tbody>\n":$ak($A[2])).$ak($A[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($f))))."</pre>\n";}function
commentInput($V,$c,$f){$Y=h($f);return(preg_match('~\n~',$Y)?"<textarea$c rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");}function
selectLinks(array$Nm,$O=""){$B=$Nm["Name"];echo'<p class="links">';$Tg=[];if($B!="")$Tg["select"]=lang(57);if(support("table")||support("indexes"))$Tg["table"]=lang(58);if(support("table")){if(is_view($Nm)){if(support("view"))$Tg["view"]=lang(59);}elseif(function_exists('Adminer\alter_table')&&$B!="")$Tg["create"]=lang(60);}if($O!==null)$Tg["edit"]=lang(61);foreach($Tg
as$x=>$X)echo" <a href='".h(ME)."$x=".url_escape($B).($x=="edit"?$O:"")."'".bold(isset($_GET[$x])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$Mm){return[];}function
backwardKeysPrint(array$Ta,array$J){}function
selectQuery($G,$P,$Yd=false){$I="\n";if(!$Yd&&($Ko=driver()->warnings())){$t="warnings";$I=", <a href='#$t' class='toggle'>".lang(62)."</a>"."$I<div id='$t' class='hidden'>\n$Ko</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".lang(20)."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$g,$G,array$bj){$H=explain($g,$G);if(!$H)return"";ob_start();print_select_result($H,$g,$bj);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$we){return$K;}function
selectLink($X,array$n){}function
selectVal($X,$_,array$n,$ij){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$n["type"])&&!preg_match("~var~",$n["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$n["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($n)&&!is_utf8($X))$I="<i>".lang(63,strlen($ij))."</i>";return($_?"<a href='".h($_)."'".(is_url($_)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$n){return$X;}function
config(){return[];}function
tableStructurePrint(array$o,$Nm=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(64)."<th>".lang(65).(support("comment")?"<th>".lang(66):"")."<tbody>\n";$uo=(support("type")?types():[]);foreach($o
as$n){echo"<tr><th>".h($n["field"]).doc_link([JUSH=>$n["doc"]]);$V=h($n["full_type"]);$Ib=h($n["collation"]);echo"<td><span title='$Ib'>".(in_array($V,$uo)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($Ib&&isset($Nm["Collation"])&&$Ib!=$Nm["Collation"]?" $Ib":""))."</span>",($n["null"]?" <i>NULL</i>":""),($n["auto_increment"]?" <i>".lang(67)."</i>":""),(isset($n["default"])?" <span title='".lang(68)."'>[<b>".($n["generated"]||$n["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($n["default"])),80,"</code>"):h($n["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$n["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$w,array$Nm){$xj=false;foreach($w
as$B=>$v)$xj|=!!$v["partial"];echo"<table>\n";$Cc=first(driver()->indexAlgorithms($Nm));foreach($w
as$B=>$v){ksort($v["columns"]);$jk=[];foreach($v["columns"]as$x=>$X)$jk[]="<i>".h($X)."</i>".($v["lengths"][$x]?"(".h($v["lengths"][$x]).")":"").($v["descs"][$x]?" DESC":"");echo"<tr title='".h($B)."'>","<th>".h($v["type"]).($Cc&&$v['algorithm']!=$Cc?" (".h($v['algorithm']).")":""),"<td>".implode(", ",$jk).($v["invalid"]?" <span class='error'>INVALID</span>":"");if($xj)echo"<td>".($v['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($v['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($c,array$e,$Y="",$Pj=""){return
select_input($c,$e,$Y,$Pj);}function
selectColumnsPrint(array$M,array$e){print_fieldset("select",lang(69),$M);$s=0;$M[""]=[];foreach($M
as$x=>$X){$X=idx($_GET["columns"],$x,[]);$d=adminer()->selectColumnInput(" name='columns[$s][col]' aria-labelledby='legend-select' data-default=''".on('change',($x!==""?'selectFieldChange':'selectAddRow')),$e,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$s][fun]",[-1=>""]+array_filter([lang(70)=>driver()->functions,lang(71)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($x!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($d)":$d)."</div>\n";$s++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$e,array$w,$Nm=null){print_fieldset("search",lang(18),$Z);foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$v["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($s)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$s))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$s]",1,isset($_GET["boolean"][$s]),"BOOL"):''),"</div>\n";}$Qi=adminer()->operators($Nm);foreach(array_merge((array)$_GET["where"],[[]])as$s=>$X){$s=number($s);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Qi)))echo"<div>".adminer()->selectColumnInput(" name='where[$s][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$e,$X["col"],"(".lang(72).")"),html_select("where[$s][op]",$Qi,$X["op"]," data-default='".h(first($Qi))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$s][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$e,array$w){print_fieldset("sort",lang(73),$C);$s=0;foreach((array)$_GET["order"]as$x=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$e,$X),checkbox("desc[$s]",1,isset($_GET["desc"][$x]),lang(74))."</div>\n";$s++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$e),checkbox("desc[$s]",1,false,lang(74))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($z){echo"<fieldset><legend id='legend-limit'>".lang(75)."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($z?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($nn){echo"<fieldset><legend id='legend-length'>".lang(76)."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($nn)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$w){echo"<fieldset><legend>".lang(77)."</legend><div>","<input type='submit' value='".lang(69)."'>"," <span id='noindex' title='".lang(78)."'></span>","<script".nonce().">\n","const indexColumns = ";$e=[];foreach($w
as$v){$sc=reset($v["columns"]);if($v["type"]!="FULLTEXT"&&$sc)$e[$sc]=1;}$e[""]=1;foreach($e
as$x=>$X)json_row($x);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$td,array$e){}function
selectColumnsProcess(array$e,array$w){$M=[];$Pe=[];foreach((array)$_GET["columns"]as$x=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$x]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$Pe[]=$M[$x];}}return[$M,$Pe];}function
selectSearchProcess(array$o,array$w,$Nm=null){$I=[];foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$s)!="")$I[]=driver()->fulltextSql($s,$v,$_GET["fulltext"][$s],isset($_GET["boolean"][$s]));}$Qi=adminer()->operators($Nm);foreach((array)$_GET["where"]as$x=>$X){$X+=["col"=>"","op"=>first($Qi),"val"=>""];$_GET["where"][$x]=$X;$Gb=$X["col"];if(("$Gb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Qi)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Tb=[];foreach(($Gb!=""?[$Gb=>idx($o,$Gb,[])]:$o)as$B=>$n){if($Gb!=""||is_searchable($n,$X))$Tb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($B),$X,$n),$X["op"],$X["val"]);}$I[]=(count($Tb)==1?$Tb[0]:($Tb?"(".implode(" OR ",$Tb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($d,$Mi,$X){if(preg_match('~IN$~',$Mi))return"$d $Mi ".($X!=""?process_in($X):"(NULL)");if($Mi=="BETWEEN")return"$d $Mi ".process_between($X);if($Mi=="SQL")return"$d $X";if(preg_match('~^(I?LIKE) %%$~',$Mi,$A))return"$d $A[1] ".q("%$X%");if($Mi=="FIND_IN_SET")return"$Mi(".q($X).", $d)";return"$d $Mi".(!preg_match('~NULL$~',$Mi)?" ".q($X):"");}function
selectOrderProcess(array$o,array$w){$I=[];foreach((array)$_GET["order"]as$x=>$X){if($X!=""){$r=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$A)&&($A[3]==""||in_array(strtolower($A[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($r?$X:idf_escape($X)).(isset($_GET["desc"][$x])?" DESC".(JUSH=='pgsql'&&(!isset($o[$X])||$o[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$we){return
false;}function
selectQueryBuild(array$M,array$Z,array$Pe,array$C,$z,$D){return"";}function
executeQuery($G,$kb){return$kb();}function
messageQuery($G,$pn,$Yd=false){restart_session();$pf=&get_session("queries");if(!idx($pf,$_GET["db"]))$pf[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$pf[$_GET["db"]][]=[$G,time(),$pn];$pm="sql-".count($pf[$_GET["db"]]);$I="<a href='#$pm' class='toggle'>".lang(79)."</a> ".copy_icon()."\n";if(!$Yd&&($Ko=driver()->warnings())){$t="warnings-".count($pf[$_GET["db"]]);$I="<a href='#$t' class='toggle'>".lang(62)."</a>, $I<div id='$t' class='hidden'>\n$Ko</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$pm' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($pn?" <span class='time'>($pn)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($pf[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$o,$J,$go,$G='',$pn=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($pn)</span>\n":"");}function
editFunctions(array$n){$I=($n["null"]?"NULL/":"");$ff=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$x=>$Je){if(!$x||(!isset($_GET["call"])&&$ff)){foreach($Je
as$Lj=>$X){if(!$Lj||preg_match("~$Lj~",$n["type"]))$I
.="/$X";}}if($x&&$Je&&!preg_match('~set|bool~',$n["type"])&&!is_blob($n))$I
.="/SQL";}if($n["auto_increment"]&&!$ff)$I=lang(67);return
explode("/",$I);}function
editInput($S,array$n,$c,$Y){if($n["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$c value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$c,$n,$Y,"NULL");return"";}function
editHint($S,array$n,$Y){return"";}function
processInput(array$n,$Y,$r=""){if($r=="SQL")return$Y;$B=$n["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$r))$I="$r()";elseif(preg_match('~^current_(date|timestamp)$~',$r))$I=$r;elseif(preg_match('~^([+-]|\|\|)$~',$r))$I=idf_escape($B)." $r $I";elseif(preg_match('~^[+-] interval$~',$r))$I=idf_escape($B)." $r ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$r))$I="$r(".idf_escape($B).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$r))$I="$r($I)";return
unconvert_field($n,$I);}function
dumpOutput(){$I=['text'=>lang(80),'file'=>lang(81)];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($k){}function
dumpTable($S,$Dm,$kg=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Dm)dump_csv(array_keys(fields($S)));}else{if($kg==2){$o=[];foreach(fields($S)as$B=>$n)$o[]=idf_escape($B)." ".full_type_sql($n);$i="CREATE TABLE ".table($S)." (".implode(", ",$o).")";}else$i=create_sql($S,$_POST["auto_increment"],$Dm);set_utf8mb4($i);if($Dm&&$i){if(($Dm=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$kg==1)echo"DROP ".($kg==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($kg==1)$i=remove_definer($i);echo"$i;\n\n";}}}function
dumpData($S,$Dm,$G,array$M=[],array$Z=[],array$Pe=[],array$C=[]){if($Dm){$jh=(JUSH=="sqlite"?0:1048576);$o=[];$zf=false;if($_POST["format"]=="sql"){if($Dm=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$o=fields($S);if(JUSH=="mssql"){foreach($o
as$n){if($n["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$zf=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$Pe,$C,0));if($H){$Vf="";$eb="";$tg=[];$Ke=[];$nj="";$Fm="";$ce=($S!=''?'fetch_assoc':'fetch_row');$kc=0;while($J=$H->$ce()){if(!$tg){$Bo=[];foreach($J
as$X){$n=$H->fetch_field();if(idx($o[$n->name],'generated')||(JUSH=="mssql"&&isset($o[$n->name])&&!isset($o[$n->name]["privileges"]["insert"]))){$Ke[$n->name]=true;continue;}$tg[]=$n->name;if(JUSH=="pgsql"&&isset($o[$n->name])&&is_identity_always($o[$n->name]))$nj=" OVERRIDING SYSTEM VALUE";$x=idf_escape($n->name);$Bo[]="$x = VALUES($x)";}$Fm=($Dm=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Bo):"").";\n";}foreach($J
as$x=>$X){if(is_array($X))$J[$x]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Dm=="table"){dump_csv($tg);$Dm="INSERT";}dump_csv($J);}else{if(!$Vf)$Vf="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$tg)).")$nj VALUES";foreach($J
as$x=>$X){if($Ke[$x]){unset($J[$x]);continue;}$n=$o[$x];$J[$x]=($X===null?"NULL":($X===false?0:unconvert_field($n,preg_match(number_type(),$n["type"])&&!preg_match('~\[~',$n["full_type"])&&is_numeric($X)?$X:(!is_blob($n)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$nl=($jh?"\n":" ")."(".implode(",\t",$J).")";if(!$eb)$eb=$Vf.$nl;elseif(JUSH=='mssql'?$kc%1000!=0:strlen($eb)+4+strlen($nl)+strlen($Fm)<$jh)$eb
.=",$nl";else{echo$eb.$Fm;$eb=$Vf.$nl;}}$kc++;}if($eb)echo$eb.$Fm;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($zf)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($xf){return
friendly_url($xf!=""?$xf:(SERVER?:"localhost"));}function
dumpHeaders($xf,$Oh=false){$mj=$_POST["output"];$Td=(preg_match('~sql~',$_POST["format"])?"sql":($Oh?"tar":"csv"));header("Content-Type: ".($mj=="gz"?"application/x-gzip":($Td=="tar"?"application/x-tar":($Td=="sql"||$mj!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($mj=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$Td;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(82)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(83):lang(84))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(85)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(86)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(87)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(88)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(89)."</a>\n":"");return
true;}function
tablesColumns(array$e){return$e;}function
navigation($Gh){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$ji=$_COOKIE["adminer_version"];$Eo=(version_compare(VERSION,$ji)<0?h($ji):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Eo?"":" hidden").">$Eo</a>","</span></h1>\n";switch_lang();if($Gh=="auth"){$mj="";foreach((array)$_SESSION["pwds"]as$Do=>$Ul){foreach($Ul
as$N=>$vo){$B=h(get_setting("vendor-$Do-$N")?:get_driver($Do));foreach($vo
as$W=>$E){if($B&&$E!==null){$Ac=$_SESSION["db"][$Do][$N][$W];foreach(($Ac?array_keys($Ac):[""])as$k)$mj
.="<li><a href='".h(auth_url($Do,$N,$W,$k))."'>($B) ".h("$W@").($N!=""?adminer()->serverName($N):"").h($k!=""?" - $k":"")."</a>\n";}}}}if($mj)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$mj</ul>\n";}else{$U=[];if($_POST&&!$Gh&&DB!=""){connection()->select_db(DB);if(support("scheme")&&$_GET["ns"]!="")set_schema($_GET["ns"]);}if($_GET["ns"]!==""&&!$Gh&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Gh);$la=[];if(DB==""||!$Gh){if(support("sql")){$la['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(79)."</a>";$la['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(90)."</a>";}$la['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(91)."</a>";}$Ef=$_GET["ns"]!==""&&!$Gh&&DB!="";if($Ef&&function_exists('Adminer\alter_table'))$la['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(92)."</a>";$la=adminer()->menuActions($la,$Gh);echo($la?"<p class='links'>\n".implode("\n",$la)."\n":"");$yl=[];if($Ef){if(function_exists('Adminer\alter_table'))$yl[]=[lang(92),ME."create="];if(support("view"))$yl[]=[lang(93),ME."view="];$yl[]=[lang(85),ME."schema="];$be=['routine'=>['routines',lang(87)],'sequence'=>['sequences',lang(88)],'type'=>['user-types',lang(0)],'event'=>['events',lang(89)],];foreach($be
as$ae=>$xl){if(support($ae))$yl[]=[$xl[1],substr(ME,0,-1)."#$xl[0]"];}}if(DB!=""&&!$Gh&&support("extension"))$yl[]=[lang(94),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$Tl=['privileges'=>lang(86),'processlist'=>lang(95),'variables'=>lang(96),'status'=>lang(97),];foreach($Tl
as$x=>$X){if(support($x))$yl[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$x="];}echo($yl?script("jumpSections.unshift(...".json_encode($yl,JSON_UNESCAPED_UNICODE).");"):"");if($Ef){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.4+9b21a14c",true);$Jh=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Jh?script("addEventListener('DOMContentLoaded', () => {\n$Jh\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$Tg=[];foreach($U
as$S=>$V)$Tg[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$Tg).')(?!\$)\b/g',false);$rm=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($rm))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$zm=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Pa=Driver::jushAutocomplete($U,$zm);echo($Pa?"addEventListener('DOMContentLoaded', () => { autocompleter = $Pa; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Gh){if(support("single_db"))return;$j=adminer()->databases();if(DB&&$j&&!in_array(DB,$j))array_unshift($j,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$yc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(98).": ".($j?html_select("db",[""=>""]+group_system($j),DB,$yc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($j?" class='hidden'":"").">\n";if(support("scheme")){if($Gh!="db"&&DB!="")echo"<br><label>".lang(16).": ".html_select("ns",[""=>""]+group_system(adminer()->schemas(),true),$_GET["ns"],$yc)."</label>";}foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$la,$Gh){return$la;}function
tablesPrint(array$U){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($U
as$S=>$Q){$S="$S";$B=adminer()->tableName($Q);if($B!=""&&!$Q["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($S).'"'.bold($_GET["select"]==$S||$_GET["edit"]==$S,"select hover")." title='".lang(57)."'>".lang(13)."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($S).'"'.bold(in_array($S,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($Q)?"view":"structure"))." title='".lang(58)."'>$B</a>":"<span>$B</span>")."\n";}echo"</ul>\n";}function
showVariables(){return
show_variables();}function
showStatus(){return
show_status();}function
processList(){return
process_list();}function
killProcess($t){return
kill_process($t);}function
formatSizeValue($X){return
format_number($X);}}class
Plugins{private
static$append=['backwardKeys'=>true,'config'=>true,'dumpFormat'=>true,'dumpOutput'=>true,'editFunctions'=>true,'editRowPrint'=>true,];var$plugins;var$disabled=[];var$drivers=[];var$driverFiles=[];var$error='';private$hooks=[];function
__construct($Tj){$ed=SqlDriver::$drivers;$lf=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Tj===null){$Tj=[];$Xa="adminer-plugins";if(is_dir($Xa)){foreach(glob("$Xa/*.php")as$p){$ie=SqlDriver::$drivers;$this->includeOnce($p);foreach(array_diff_key(SqlDriver::$drivers,$ie)as$t=>$B)$this->driverFiles[$t]=$p;}}if(file_exists("$Xa.php")){$Gf=$this->includeOnce("$Xa.php");if(is_array($Gf)){foreach($Gf
as$x=>$Qj)$Tj[is_object($Qj)?get_class($Qj):$x]=$Qj;}else$this->error
.=lang(99,"<b>$Xa.php</b>",$lf)."<br>";}foreach(get_declared_classes()as$Bb){if(!$Tj[$Bb]&&(preg_match('~^Adminer\w~i',$Bb)||is_subclass_of($Bb,'Adminer\Plugin'))){$Kk=new
\ReflectionClass($Bb);$bc=$Kk->getConstructor();if($bc&&$bc->getNumberOfRequiredParameters())$this->error
.=lang(100,$lf,"<b>$Bb</b>","<b>$Xa.php</b>")."<br>";else$Tj[$Bb]=new$Bb;}}}$ag=array_filter($Tj,function($Qj){return!is_object($Qj);});if($ag){$this->error
.=lang(101,$lf)."<br>";$Tj=array_diff_key($Tj,$ag);}$Jm=get_setting("plugins","adminer_config");foreach($Tj
as$x=>$Qj){if($Qj
instanceof
Plugin&&$Qj::$optional){$xm=idx($Jm,get_class($Qj));if($xm!==null?!$xm:!$Qj->enabled){$this->disabled[]=$Qj;unset($Tj[$x]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$ed);$this->plugins=$Tj;$qa=new
Adminer;$Tj[]=$qa;$Kk=new
\ReflectionObject($qa);foreach($Kk->getMethods()as$Dh){foreach($Tj
as$Qj){$B=$Dh->getName();if(method_exists($Qj,$B))$this->hooks[$B][]=$Qj;}}}function
includeOnce($p){return
include_once"./$p";}static
function
pluginName($Qj){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Qj)));}static
function
describe($Qj){$Mc=(method_exists($Qj,'description')?$Qj->description():"");if(!$Mc){$Kk=new
\ReflectionObject($Qj);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$Kk->getDocComment(),$A))$Mc=$A[1];}$sl=(method_exists($Qj,'screenshot')?$Qj->screenshot():"");return
h($Mc).($sl?($Mc?" ":"")."(<a href='".h($sl)."'".target_blank().">".lang(102)."</a>)":"");}static
function
checksum($p){$he=str_replace("\r","",file_get_contents($p));$he=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$he);return
dechex(crc32($he));}function
checksums(){$je=array_values($this->driverFiles);foreach($this->plugins
as$Qj){$Kk=new
\ReflectionObject($Qj);$je[]=$Kk->getFileName();}$I=[];foreach($je
as$p)$I[basename($p,'.php')]=self::checksum($p);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'627cadf9','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($B,array$uj){$Fa=[];foreach($uj
as$x=>$X)$Fa[]=&$uj[$x];$I=null;foreach($this->hooks[$B]as$Qj){$Y=call_user_func_array([$Qj,$B],$Fa);if($Y!==null){if(!self::$append[$B])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($u,$si=null){$Fa=func_get_args();$Fa[0]=idx($this->translations[LANG],$u)?:$u;return
call_user_func_array('Adminer\lang_format',$Fa);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($Hj){$this->password_hash=$Hj;}function
description(){return
lang(103);}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($Yg,#[\SensitiveParameter]
$E){if($this->passwordMatches($E))return
true;if(!Driver::$passwords||!password_required())return
false;}protected
function
passwordMatches($E){if($this->password_matches===null)$this->password_matches=(function_exists('password_verify')&&password_verify(strval($E),$this->password_hash));return$this->password_matches;}}Adminer::$instance=(function_exists('adminer_object')?adminer_object():(is_dir("adminer-plugins")||file_exists("adminer-plugins.php")?new
Plugins(null):new
Adminer));SqlDriver::$drivers=["server"=>"MySQL / MariaDB"]+SqlDriver::$drivers;if(!defined('Adminer\DRIVER')){define('Adminer\DRIVER',"server");if(extension_loaded("mysqli")&&$_GET["ext"]!="pdo"){class
Db
extends
\mysqli{static$instance;var$extension="MySQLi",$flavor='';function
__construct(){parent::init();}function
attach(array$N,$W,#[\SensitiveParameter]
$E){mysqli_report(MYSQLI_REPORT_OFF);$Uj=$N["port"];$vd=("$N[host]$Uj$N[socket]"=="");$wm=adminer()->connectSsl();$qo=($wm&&($wm['key']||$wm['cert']||$wm['ca']||isset($wm['verify'])));if($qo)$this->ssl_set($wm['key'],$wm['cert'],$wm['ca'],'','');$I=@$this->real_connect((!$vd?$N["host"]:ini_get("mysqli.default_host")),(!$vd||$W!=""?$W:ini_get("mysqli.default_user")),(!$vd||$W.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Uj!=""?intval($Uj):ini_get("mysqli.default_port")),($Uj!=""?null:$N["socket"]),($qo?($wm['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($rb){if($this->send_charset($rb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $rb");}private
function
send_charset($rb){return
adminer()->executeQuery("SET NAMES $rb",function()use($rb){return
parent::set_charset($rb);});}function
select_db($xc){return
adminer()->executeQuery("USE ".idf_escape($xc),function()use($xc){return
parent::select_db($xc);});}function
query($G,$Yk=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$Yk){return
parent::query($G,$Yk);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($re=0,$B=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($re=0,$B=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
lang(104,"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Uj="$N[port]$N[socket]";$B=$N["host"].($Uj!=""?":$Uj":"");$this->link=@mysql_connect(($B!=""?$B:ini_get("mysql.default_host")),($B.$W!=""?$W:ini_get("mysql.default_user")),($B.$W.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($rb){return$this->send_charset($rb)||$this->send_charset('utf8');}private
function
send_charset($rb){return
adminer()->executeQuery("SET NAMES $rb",function()use($rb){return
mysql_set_charset($rb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($xc){return
adminer()->executeQuery("USE ".idf_escape($xc),function()use($xc){return
mysql_select_db($xc,$this->link);});}function
query($G,$Vn=false){$H=adminer()->executeQuery($G,function()use($G,$Vn){return@($Vn?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
false;}if($H===true){$this->affected_rows=mysql_affected_rows($this->link);$this->info=mysql_info($this->link);return
true;}return
new
Result($H);}}class
Result{var$num_rows;private$result;private$offset=0;function
__construct($H){$this->result=$H;$this->num_rows=mysql_num_rows($H);}function
fetch_assoc(){return
mysql_fetch_assoc($this->result);}function
fetch_row(){return
mysql_fetch_row($this->result);}function
fetch_field(){$I=mysql_fetch_field($this->result,$this->offset++);$I->orgtable=$I->table;$I->native_type=idx(["string"=>"varchar","real"=>"double"],$I->type,$I->type);return$I;}}}elseif(extension_loaded("pdo_mysql")){class
Db
extends
PdoDb{var$extension="PDO_MySQL";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Ui=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$Ui[1012]=false;$wm=adminer()->connectSsl();if($wm){if($wm['key'])$Ui[\PDO::MYSQL_ATTR_SSL_KEY]=$wm['key'];if($wm['cert'])$Ui[\PDO::MYSQL_ATTR_SSL_CERT]=$wm['cert'];if($wm['ca'])$Ui[\PDO::MYSQL_ATTR_SSL_CA]=$wm['ca'];if(isset($wm['verify']))$Ui[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$wm['verify'];}$sf=$N["host"];$Uj=$N["port"];$em=$N["socket"];return$this->dsn("mysql:charset=utf8".($sf!=""?";host=$sf":'').($Uj!=""?";port=$Uj":($em!=""?";unix_socket=$em":"")),$W,$E,$Ui);}function
set_charset($rb){return$this->query("SET NAMES $rb");}function
select_db($xc){return$this->query("USE ".idf_escape($xc));}function
query($G,$Vn=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$Vn);return
parent::query($G,$Vn);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($Nm){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g)){if(function_exists('iconv')&&!is_utf8($g)&&strlen($nl=iconv("windows-1252","utf-8//IGNORE",$g))>strlen($g))$g=$nl;return$g;}$g->set_charset(charset($g));$g->query("SET sql_quote_show_create = 1, autocommit = 1");$g->flavor=(preg_match('~MariaDB~',$g->server_info)?'maria':'mysql');add_driver(DRIVER,($g->flavor=='maria'?"MariaDB":"MySQL"));return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],lang(37)=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],lang(38)=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],lang(105)=>["enum"=>65535,"set"=>64],lang(39)=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],lang(41)=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$g))$this->types[lang(38)]["json"]=4294967295;if(min_version('',10.7,$g)){$this->types[lang(38)]["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$g)){$this->types[lang(40)]["inet6"]=39;if(min_version('','10.10',$g))$this->types[lang(40)]["inet4"]=15;}if(min_version(9,11.7,$g))$this->types[lang(36)]["vector"]=16383;if(min_version(5.7,10.2,$g))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$n){return(preg_match("~binary~",$n["type"])?"<code class='jush-sql'>UNHEX</code>":($n["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($n["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$n["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$hk){$e=array_keys(reset($K));$ck="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Bo=[];foreach($e
as$x)$Bo[$x]="$x = VALUES($x)";$Fm="\nON DUPLICATE KEY UPDATE ".implode(", ",$Bo);$Bo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Bo&&(strlen($ck)+$y+strlen($Y)+strlen($Fm)>1e6)){if(!queries($ck.implode(",\n",$Bo).$Fm))return
false;$Bo=[];$y=0;}$Bo[]=$Y;$y+=strlen($Y)+2;}return
queries($ck.implode(",\n",$Bo).$Fm);}function
slowQuery($G,$qn){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$qn FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$A))return"$A[1] /*+ MAX_EXECUTION_TIME(".($qn*1000).") */ $A[2]";}}function
convertColumn($u,array$n){if(preg_match("~binary~",$n["type"]))return"HEX($u)";if($n["type"]=="bit")return"BIN($u + 0)";if($n["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($u)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$ck=(min_version(8)?"ST_":"");$vm=$ck."SRID($u)";return"CONCAT(IF($vm, CONCAT('SRID=', $vm, ';'), ''), $ck"."AsWKT($u))";}return"";}function
convertSearch($u,array$X,array$n){return($this->convertColumn($u,$n)?:(preg_match('~'.text_type().'~',$n["type"])&&!preg_match("~^utf8~",$n["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($u USING ".charset($this->conn).")":$u));}function
typeName(\stdClass$n){$B=parent::typeName($n);if($B!=""){$Un=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($Un,$B,strtolower($B));}$Un=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($Un,$n->type,"");return($n->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($nl){return"X".q(bin2hex($nl));}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5(".(is_blob($n)||preg_match("~^utf8~",$n["collation"])?$d:"CONVERT($d USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$kg=false){$ah=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($ah?"$B-table/":str_replace("_","-",$B)."-table.html"));if(DB=="sys")return($ah?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$B)).".html"));if(DB=="mysql")return($ah?"mysql$B-table/":"system-schema.html");}function
partitionsInfo($S){$De="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $De ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$Dj=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $De AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($Dj);$I["partition_values"]=array_values($Dj);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$hb;if($hb===null){$qm=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$hb=(strpos($qm,'NO_BACKSLASH_ESCAPES')===false);}return$hb;}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return
information_schema($k,$L)||in_array($k,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$Nm){return(preg_match('~^(MEMORY|NDB)$~',$Nm["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($u){return"`".str_replace("`","``",$u)."`";}function
table($u){return
idf_escape($u);}function
get_databases($te){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($te?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$z,$_i=0,$Gl=" "){return" $G$Z".($z?$Gl."LIMIT $z".($_i?" OFFSET $_i":""):"");}function
limit1($S,$G,$Z,$Gl="\n"){return
limit($G,$Z,1,0,$Gl);}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$k];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=count(get_vals("SHOW TABLES IN ".idf_escape($k)));return$I;}function
table_status($B="",$Zd=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($B!=""?"AND TABLE_NAME = ".q($B):"ORDER BY Name");$L=[];foreach(($Zd?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$gk=null;foreach(get_rows($Zd?$G:"SHOW TABLE STATUS".($B!=""?" LIKE ".q(addcslashes($B,"%_\\")):""))as$J){$ij=idx($L,$J["Name"]);if($ij){if($J["Comment"]!==$ij["Comment"]&&$J["Comment"]!==$gk)$J["Error"]=$J["Comment"];$gk=$J["Comment"];$J["Comment"]=$ij["Comment"];$J["Engine"]=$ij["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($B!="")$J["Name"]=$B;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($Ge){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$Ge,$A);return[$A[1],$A[2],ltrim($A[3].$A[4])];}function
fields($S){$ah=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$n=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$Le=$J["GENERATION_EXPRESSION"];$Wd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$Wd,$Ke);list($Tn,$y,$eo)=parse_type($V);$l=$J["COLUMN_DEFAULT"];$Ec=false;if($l!=""){$Bk=$ah;if($ah)$Ec=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$l);elseif(preg_match('~text|json~',$Tn)||preg_match('~\bDEFAULT_GENERATED\b~',$Wd)){$l=stripslashes($l);$Bk=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$l,$A);if($Bk)$l=$A[2];else$Ec=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$l))$Ec=true;if($Bk)$l=($l=="NULL"?null:(preg_match("~^'.*'$~s",$l)?stripslashes(idf_unescape($l)):$l));if(preg_match('~binary~',$Tn)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$l,$A)){$l=pack("H*",$A[1].idx($A,2));$Ec=false;}}$I[$n]=["field"=>$n,"full_type"=>$V,"type"=>$Tn,"length"=>$y,"unsigned"=>$eo,"default"=>($Ke?($ah?$Le:stripslashes($Le)):$l),"default_sql"=>(!$Ke&&$Ec),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($Wd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$Wd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($Ke[1]=="PERSISTENT"?"STORED":$Ke[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$h)as$J){$B=$J["Key_name"];$I[$B]["type"]=($B=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$B]["columns"][]=$J["Column_name"];$I[$B]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$B]["descs"][]=null;$I[$B]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$Lj='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$lc=get_val("SHOW CREATE TABLE ".table($S),1);if($lc){preg_match_all("~CONSTRAINT ($Lj) FOREIGN KEY ?\\(((?:$Lj,? ?)+)\\) REFERENCES ($Lj)(?:\\.($Lj))? \\(((?:$Lj,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$lc,$dh,PREG_SET_ORDER);foreach($dh
as$A){preg_match_all("~$Lj~",$A[2],$im);preg_match_all("~$Lj~",$A[5],$fn);$I[idf_unescape($A[1])]=["db"=>idf_unescape($A[4]!=""?$A[3]:$A[4]),"table"=>idf_unescape($A[4]!=""?$A[4]:$A[3]),"source"=>array_map('Adminer\idf_unescape',$im[0]),"target"=>array_map('Adminer\idf_unescape',$fn[0]),"on_delete"=>($A[6]?:"RESTRICT"),"on_update"=>($A[7]?:"RESTRICT"),];}}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($B),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$x=>$X)sort($I[$x]);return$I;}function
information_schema($k,$L=""){return($k=="information_schema")||(min_version(5.5)&&$k=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($k,$Ib){return
queries("CREATE DATABASE ".idf_escape($k).($Ib?" COLLATE ".q($Ib):""));}function
drop_databases(array$j){$I=apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($B,$Ib){$I=false;if(create_database($B,$Ib)){$U=[];$Go=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Go[]=$S;else$U[]=$S;}$I=(!$U&&!$Go)||move_tables($U,$Go,$B);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Oa=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$v){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$v["columns"],true)){$Oa="";break;}if($v["type"]=="PRIMARY")$Oa=" UNIQUE";}}return" AUTO_INCREMENT$Oa";}function
alter_table($S,$B,array$o,array$ve,$f,$yd,$Ib,$Na,$Cj){$b=[];foreach($o
as$n){if($n[1]){$l=$n[1][3];if(preg_match('~ GENERATED~',$l)){$n[1][3]=(connection()->flavor=='maria'?"":$n[1][2]);$n[1][2]=$l;}$b[]=($S!=""?($n[0]!=""?"CHANGE ".idf_escape($n[0]):"ADD"):" ")." ".implode($n[1]).($S!=""?$n[2]:"");}else$b[]="DROP ".idf_escape($n[0]);}$b=array_merge($b,$ve);$Q=($f!==null?" COMMENT=".q($f):"").($yd?" ENGINE=".q($yd):"").($Ib?" COLLATE ".q($Ib):"").($Na!=""?" AUTO_INCREMENT=$Na":"");if($Cj){$Dj=[];if($Cj["partition_by"]=='RANGE'||$Cj["partition_by"]=='LIST'){foreach($Cj["partition_names"]as$x=>$X){$Y=$Cj["partition_values"][$x];$Dj[]="\n  PARTITION ".idf_escape($X)." VALUES ".($Cj["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $Cj[partition_by]($Cj[partition])";if($Dj)$Q
.=" (".implode(",",$Dj)."\n)";elseif($Cj["partitions"])$Q
.=" PARTITIONS ".(+$Cj["partitions"]);}elseif($Cj===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");if($S!=$B)$b[]="RENAME TO ".table($B);if($Q)$b[]=ltrim($Q);return($b?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$b)):true);}function
alter_indexes($S,$b){$pb=[];foreach($b
as$X)$pb[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$pb));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Go){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Go)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Go,$fn){$Rk=[];foreach($U
as$S)$Rk[]=table($S)." TO ".idf_escape($fn).".".table($S);if(!$Rk||queries("RENAME TABLE ".implode(", ",$Rk))){$Ic=[];foreach($Go
as$S)$Ic[table($S)]=view($S);connection()->select_db($fn);$k=idf_escape(DB);foreach($Ic
as$B=>$Fo){if(!queries("CREATE VIEW $B AS ".str_replace(" $k."," ",$Fo["select"]))||!queries("DROP VIEW $k.$B"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Go,$fn){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$B=($fn==DB?table("copy_$S"):idf_escape($fn).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $B"))||!queries("CREATE TABLE $B LIKE ".table($S))||!queries("INSERT INTO $B SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$Jn=$J["Trigger"];list($Id,$vi)=trigger_event($J);if(!queries("CREATE TRIGGER ".($fn==DB?idf_escape("copy_$Jn"):idf_escape($fn).".".idf_escape($Jn))." $J[Timing] $Id".($vi!=""?" $vi":"")." ON $B FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Go
as$S){$B=($fn==DB?table("copy_$S"):idf_escape($fn).".".table($S));$Fo=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $B"))||!queries("CREATE VIEW $B AS $Fo[select]"))return
false;}return
true;}function
trigger_event(array$J){$Kd=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$Id){if(in_array($Id,$Kd))$I[]=$Id;}$I=implode(" OR ",$I);if(in_array("UPDATE",$Kd)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$A)&&preg_match('~\bOF\s+(.+)~is',$A[1],$vi))return["$I OF",$vi[1]];return[$I,""];}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($B));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($Id)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$Id];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($B,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($B)."
ORDER BY ORDINAL_POSITION");$o=[];foreach($K
as$J){$Ge=$J["DTD_IDENTIFIER"];list($Tn,$y,$eo)=parse_type($Ge);$o[]=["field"=>$J["PARAMETER_NAME"],"type"=>$Tn,"length"=>$y,"unsigned"=>$eo,"null"=>true,"full_type"=>$Ge,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
	ROUTINE_COMMENT comment,
	ROUTINE_DEFINITION definition,
	LOWER(EXTERNAL_LANGUAGE) language,
	IF(DEFINER = CURRENT_USER(), '', DEFINER) definer,
	IF(IS_DETERMINISTIC = 'YES', 'DETERMINISTIC', 'NOT DETERMINISTIC') is_deterministic,
	SQL_DATA_ACCESS data_access,
	CONCAT('SQL SECURITY ', SECURITY_TYPE) security
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND ROUTINE_NAME = ".q($B))->fetch_assoc();if(!$I)return[];if($I['language']!='javascript'&&preg_match('~^[^\'"]+(?=[\'"])~',$I['definition'],$A)){$i=get_val("SHOW CREATE $V ".idf_escape($B),2);$F=strpos($i,"\n$A[0]");if($F)$I['definition']=substr($i,$F+1);}$I['options']=["DEFINER"=>$I['definer'],"DETERMINISTIC"=>$I['is_deterministic'],"SQL_DATA_ACCESS"=>$I['data_access'],"SQL_SECURITY"=>$I['security'],"COMMENT"=>$I['comment'],];if($o&&$o[0]['field']=='')$I['returns']=array_shift($o);$I['fields']=$o;return$I;}function
routines(){return
get_rows("SELECT SPECIFIC_NAME, ROUTINE_NAME, ROUTINE_TYPE, DTD_IDENTIFIER FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()");}function
routine_languages(){return(min_version(9,99)?["sql"=>"sql","javascript"=>"js"]:[]);}function
routine_options($el){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($B,array$J){return
idf_escape($B);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$Na,$Dm){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$Na)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($xc,$Dm=""){$B=idf_escape($xc);$I="";if(preg_match('~CREATE~',$Dm)&&($i=get_val("SHOW CREATE DATABASE $B",1))){set_utf8mb4($i);if($Dm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="$i;\n";}return$I."USE $B";}function
trigger_sql($S){$I="";foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")),null,"-- ")as$J){list($J["Event"],$J["Of"])=trigger_event($J);$I
.="\n".create_trigger(" ON ".table($J["Table"]),$J+["Type"=>"FOR EACH ROW"]).";\n";}return$I;}function
show_variables(){return
get_rows("SHOW VARIABLES");}function
show_status(){return
get_rows("SHOW STATUS");}function
process_list(){return
get_rows("SHOW FULL PROCESSLIST");}function
convert_field(array$n){return
driver()->convertColumn(idf_escape($n["field"]),$n);}function
unconvert_field(array$n,$I){if(preg_match("~binary~",$n["type"]))$I="UNHEX($I)";if($n["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($n["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$vm=+$n["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$A)){$vm=$A[1];$I="'$A[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $vm)";}return$I;}function
support($ae){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$ae);}function
kill_process($t){return
queries("KILL ".number($t));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($Vd=false){return[];}function
type_values($t){return"";}function
type_definition($t){return["kind"=>"","definition"=>""];}function
schemas(){return[];}function
get_schema(){return"";}function
set_schema($L,$h=null){return
true;}function
schema_comment($L){return"";}function
set_schema_comment($L,$f){return
true;}}define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($sn,$m="",$db=[],$tn="",$ni=false,$ad=""){if($ni){header("HTTP/1.1 404 Not Found");$m=($m?:lang(106));}page_headers();if(is_ajax()&&$m){page_messages($m);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$un=$sn.($tn!=""?": $tn":"");$vn=strip_tags($un.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(107),'\' class=\'',lang(107),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$vn,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.4+9b21a14c"),'">
';$pc=adminer()->css();if(is_int(key($pc)))$pc=array_fill_keys($pc,'light');$cf=in_array('light',$pc)||in_array('',$pc);$Ze=in_array('dark',$pc)||in_array('',$pc);$tc=($cf?($Ze?null:false):($Ze?:null));$sh=" media='(prefers-color-scheme: dark)'";if($tc!==false)echo"<link rel='stylesheet'".($tc?"":$sh)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.4+9b21a14c")."'>\n";echo"<meta name='color-scheme' content='".($tc===null?"light dark":($tc?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.4+9b21a14c");if(adminer()->head($tc))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.4+9b21a14c")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($pc
as$lo=>$Hh){$c=($Hh=='dark'&&!$tc?$sh:($Hh=='light'&&$Ze?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$c href='".h($lo)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(108))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($db!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(109)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($db!==null){$og=(class_exists('Adminer\Db')&&connection());$_=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($og?jump_input():'').'<a href="'.h($_?:".").'">'.get_driver(DRIVER).'</a> » ';$_=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:lang(48));if($db===false)echo"$N\n";else{echo"<a href='".h($_.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$xl="";if(is_string($db)){$xl=$db;$db=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($db))){$zc="$_&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($zc.($_GET["ns"]==""?$xl:"")).'">'.h(DB).'</a> » ';}if(is_array($db)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$xl).'">'.h($_GET["ns"]).'</a> » ';foreach($db
as$x=>$X){$Lc=(is_array($X)?$X[1]:h($X));if($Lc!="")echo"<a href='".h(ME."$x=").url_escape(is_array($X)?$X[0]:$X)."'>$Lc</a> » ";}}echo"$sn\n";}if($og){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$un$ad</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($m);adminer()->serviceWorker();$j=&get_session("dbs");if(DB!=""&&$j&&!in_array(DB,$j,true))$j=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($ni){page_footer($ni===true?"":$ni);exit;}}function
service_worker(){$Nk=has_passwords();$Fb=($Nk?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.4+9b21a14c")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$Fb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$Ul){foreach($Ul
as$vo){foreach($vo
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$oc){$hf=[];foreach($oc
as$x=>$X)$hf[]="$x $X";header("Content-Security-Policy: ".implode("; ",$hf));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$ro=[];foreach(array_keys(adminer()->css())as$lo)$ro[preg_replace('~\?.*~','',$lo)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$p){if($ro[$p]&&file_exists($p)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($p),$A);$I[$p]=[(string)$A[1],Plugins::checksum($p)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
get_nonce(){static$mi;if(!$mi)$mi=base64_encode(rand_string());return$mi;}function
page_messages($m){$ko=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$zh=idx($_SESSION["messages"],$ko);if($zh){echo"<div class='message'>".implode("</div>\n<div class='message'>",$zh)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$ko]);}if($m)echo"<div class='error'>$m</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Gh=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".lang(109)."'>\n";adminer()->navigation($Gh);echo"</div>\n";if($Gh!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(50),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(110),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Qh){while($Qh>=2147483648)$Qh-=4294967296;while($Qh<=-2147483649)$Qh+=4294967296;return(int)$Qh;}function
long2str(array$wo,$Io){$nl='';foreach($wo
as$X)$nl
.=pack('V',$X);if($Io)return
substr($nl,0,end($wo));return$nl;}function
str2long($nl,$Io){$wo=array_values(unpack('V*',str_pad($nl,4*ceil(strlen($nl)/4),"\0")));if($Io)$wo[]=strlen($nl);return$wo;}function
xxtea_mx($Uo,$To,$Gm,$qg){return
int32((($Uo>>5&0x7FFFFFF)^$To<<2)+(($To>>3&0x1FFFFFFF)^$Uo<<4))^int32(($Gm^$To)+($qg^$Uo));}function
encrypt_string($Am,$x){if($Am=="")return"";$x=array_values(unpack("V*",pack("H*",md5($x))));$wo=str2long($Am,true);$Qh=count($wo)-1;$Uo=$wo[$Qh];$To=$wo[0];$sk=floor(6+52/($Qh+1));$Gm=0;while($sk-->0){$Gm=int32($Gm+0x9E3779B9);$ld=$Gm>>2&3;for($pj=0;$pj<$Qh;$pj++){$To=$wo[$pj+1];$Ph=xxtea_mx($Uo,$To,$Gm,$x[$pj&3^$ld]);$Uo=int32($wo[$pj]+$Ph);$wo[$pj]=$Uo;}$To=$wo[0];$Ph=xxtea_mx($Uo,$To,$Gm,$x[$pj&3^$ld]);$Uo=int32($wo[$Qh]+$Ph);$wo[$Qh]=$Uo;}return
long2str($wo,false);}function
decrypt_string($Am,$x){if($Am=="")return"";if(!$x)return
false;$x=array_values(unpack("V*",pack("H*",md5($x))));$wo=str2long($Am,false);$Qh=count($wo)-1;$Uo=$wo[$Qh];$To=$wo[0];$sk=floor(6+52/($Qh+1));$Gm=int32($sk*0x9E3779B9);while($Gm){$ld=$Gm>>2&3;for($pj=$Qh;$pj>0;$pj--){$Uo=$wo[$pj-1];$Ph=xxtea_mx($Uo,$To,$Gm,$x[$pj&3^$ld]);$To=int32($wo[$pj]-$Ph);$wo[$pj]=$To;}$Uo=$wo[$Qh];$Ph=xxtea_mx($Uo,$To,$Gm,$x[$pj&3^$ld]);$To=int32($wo[0]-$Ph);$wo[0]=$To;$Gm=int32($Gm-0x9E3779B9);}return
long2str($wo,true);}$Oj=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($x)=explode(":",$X);$Oj[$x]=$X;}}function
add_invalid_login(){$Va=get_temp_dir()."/adminer-invalid";foreach(glob("$Va*")?:[$Va]as$p){$Ae=file_open_lock($p);if($Ae)break;}if(!$Ae)$Ae=file_open_lock("$Va-".rand_string());if(!$Ae)return;$cg=json_decode(stream_get_contents($Ae),true);$pn=time();if($cg){foreach($cg
as$dg=>$X){if($X[0]<$pn)unset($cg[$dg]);}}$ag=&$cg[adminer()->bruteForceKey()];if(!$ag)$ag=[$pn+30*60,0];$ag[1]++;file_write_unlock($Ae,json_encode($cg));}function
check_invalid_login(array&$Oj){$cg=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$p){$Ae=file_open_lock($p);if($Ae){$cg=json_decode(stream_get_contents($Ae),true);file_unlock($Ae);break;}}$x=adminer()->bruteForceKey();$ag=idx($cg,$x,[]);$li=($ag[1]>29?$ag[0]-time():0);if($li>0){$m=lang(111,ceil($li/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$x==$_SERVER["REMOTE_ADDR"])$m
.='<br>'.lang(112,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($m,$Oj,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$nc=adminer()->credentials();$I=!is_object(Driver::connect($nc[0],$nc[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Lh="<a href='https://www.adminer.org/password/'".target_blank().">".lang(113)."</a>";if(!function_exists('password_hash'))return" $Lh";$Rj=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$gf=password_hash($Rj,PASSWORD_DEFAULT);$p="adminer-plugins.php";$Pd=file_exists("adminer-plugins.php");if($Pd)$Yf=($E!==null?lang(114,"<b>$p</b>"):lang(115,"<b>$p</b>","<b>$Rj</b>"));else{$p="<button name='password_less' value='".h($gf)."' class='link'>$p</button>";$Yf=($E!==null?lang(116,$p):lang(117,$p,"<b>$Rj</b>"));}$Rg="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($gf)."'</span>),";$I="<p>$Yf
<pre><code class='jush'>".($Pd?$Rg:"&lt;?php\n<a>return</a> <a>array</a>(\n$Rg\n);")."</code></pre>
<p>$Lh
";return" <a href='#password-less' class='toggle'>".lang(118)."</a>
<div id='password-less' class='hidden'>".($Pd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ma=$_POST["auth"];if($Ma&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Do=$Ma["driver"];$N=$Ma["server"];$W=$Ma["username"];$E=(string)$Ma["password"];$k=$Ma["db"];set_password($Do,$N,$W,$E);$_SESSION["db"][$Do][$N][$W][$k]=true;if($Ma["permanent"]){$x=implode("-",array_map('base64_encode',[$Do,$N,$W,$k]));$kk=adminer()->permanentLogin(true);$Oj[$x]="$x:".base64_encode($kk?encrypt_string($E,$kk):"");cookie("adminer_permanent",implode(" ",$Oj));}if(!array_diff(array_keys($_POST),["auth","token"])||$Do!=DRIVER||$N!=SERVER||$W!==$_GET["username"]||$k!=DB)redirect(auth_url($Do,$N,$W,$k));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$x)set_session($x,null);unset_permanent($Oj);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(119).' '.lang(120," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Oj&&!$_SESSION["pwds"]){session_regenerate_id();$kk=adminer()->permanentLogin();foreach($Oj
as$x=>$X){list(,$Ab)=explode(":",$X);list($Do,$N,$W,$k)=array_map('base64_decode',explode("-",$x));set_password($Do,$N,$W,decrypt_string(base64_decode($Ab),$kk));$_SESSION["db"][$Do][$N][$W][$k]=true;}}function
unset_permanent(array&$Oj){foreach($Oj
as$x=>$X){list($Do,$N,$W,$k)=array_map('base64_decode',explode("-",$x));if($Do==DRIVER&&$N==SERVER&&$W==$_GET["username"]&&$k==DB)unset($Oj[$x]);}cookie("adminer_permanent",implode(" ",$Oj));}function
auth_error($m,array&$Oj,$bg=true){$Vl=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$Vl]||$_GET[$Vl])&&!$_SESSION["token"])$m=lang(121);elseif($bg&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$m
.=($m?'<br>':'').lang(122,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Oj);}}if(!$_COOKIE[$Vl]&&$_GET[$Vl]&&ini_bool("session.use_only_cookies"))$m=lang(123);$uj=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$uj["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(52),$m,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(124)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Oj);page_header(lang(125),lang(126,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$g='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Oj);$nc=adminer()->credentials();$g=Driver::connect($nc[0],$nc[1],$nc[2]);if(is_object($g)){Db::$instance=$g;Driver::$instance=new
Driver($g);if($g->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$Yg=null;if(!is_object($g)||($Yg=adminer()->login($_GET["username"],get_password()))!==true){$m=(is_string($g)?nl_br(h($g)):(is_string($Yg)?$Yg:lang(32))).(preg_match('~^ | $~',get_password())?'<br>'.lang(127):'');auth_error($m,$Oj);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(110),lang(128));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$m='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$m=lang(128).' '.lang(129);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$m=lang(130,"<b>post_max_size</b>");if(isset($_GET["sql"]))$m
.=' '.lang(131);}function
print_select_result($H,$h=null,array$bj=[],&$z=0,&$md=false){$Tg=[];$w=[];$e=[];$U=[];$hk=[];$qd=[];$Un=[];$I=[];$Ih=$md;$md=false;for($s=0;(!$z||$s<$z)&&is_array($J=$H->fetch_row());$s++){if(!$s){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Ih?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($mg=0;$mg<count($J);$mg++){$n=$H->fetch_field();$B=$n->name;$S=(isset($n->table)?$n->table:"");$aj=(isset($n->orgtable)?$n->orgtable:"");$Zi=(isset($n->orgname)?$n->orgname:$B);$Tn=driver()->typeName($n);if($bj&&JUSH=="sql")$Tg[$mg]=($B=="table"?"table=":($B=="possible_keys"?"indexes=":null));elseif($aj!=""){$wa=($S!=""?$S:$aj);if($S!="")$I[$S]=$aj;if(!isset($w[$wa])){if(!isset($hk[$aj])){$hk[$aj]=[];foreach(indexes($aj,$h)as$v){if($v["type"]=="PRIMARY"){$hk[$aj]=array_flip($v["columns"]);break;}}}$U[$wa]=$aj;$w[$wa]=$hk[$aj];$e[$wa]=$hk[$aj];}if(isset($e[$wa][$Zi])){unset($e[$wa][$Zi]);$w[$wa][$Zi]=$mg;$Tg[$mg]=$wa;}elseif($Ih&&isset($n->orgname)&&$n->db==DB&&!is_blob(["type"=>$Tn]))$qd[$mg]=[$wa,$Zi,preg_match('~text|json|lob~',$Tn)];}$Un[$mg]=$Tn;echo"<th title='".h(trim(($aj!=""?"$aj.$Zi":($n->name!=$Zi?$Zi:""))." ".$Tn))."'>".h($B).($bj?doc_link(['sql'=>"explain-output.html#explain_".strtolower($B),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($qd
as$mg=>$mb){if($e[$mb[0]])unset($qd[$mg]);}echo"<tbody>\n";}$_f=[];foreach($w
as$wa=>$v){if($v&&!$e[$wa]){$u="";foreach($v
as$Gb=>$mg){if($J[$mg]===null){$u=null;break;}$u
.="&where[".url_escape(bracket_escape($Gb))."]=".url_escape($J[$mg]);}$_f[$wa]=$u;}}echo"<tr>";foreach($J
as$x=>$X){$_="";if(isset($Tg[$x])){if($bj&&JUSH=="sql"){$S=$J[array_search("table=",$Tg)];$_=ME.$Tg[$x].url_escape($bj[$S]!=""?$bj[$S]:$S);}elseif(idx($_f,$Tg[$x])!==null)$_=ME."edit=".url_escape($U[$Tg[$x]]).$_f[$Tg[$x]];}$uf=select_value($X,$_,['type'=>(preg_match('~binary~',$Un[$x])?'blob':$Un[$x])],null);$c="";$mb=idx($qd,$x);if($mb&&idx($_f,$mb[0])!==null&&is_utf8($X)){$md=true;$c=" data-name='".h("val[".bracket_escape($U[$mb[0]])."][".bracket_escape(substr($_f[$mb[0]],1))."][".bracket_escape($mb[1])."]")."' data-text='".($mb[2]?1:0)."'".(html_entity_decode(strip_tags($uf),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$Un[$x])?" class='number'":"")."$c>$uf";}}$z=$s;echo($s?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$I;}function
textarea($B,$Y,$K=10,$Kb=80,$pg=JUSH,$Dd=0,$Bg=""){echo"<textarea name='".h($B)."' rows='$K' cols='$Kb' class='sqlarea jush-".h($pg)."' spellcheck='false' wrap='off'".($Dd?" data-error-line='$Dd'":"").($Bg?" aria-labelledby='$Bg'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($c,array$Ui,$Y="",$Pj=""){if($Ui&&$Y!=""&&!isset($Ui[$Y]))$Ui=[$Y=>$Y]+$Ui;$en=($Ui?"select":"input");return"<$en$c".($Ui?"><option value=''>$Pj".optionlist($Ui,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Pj'>");}function
json_row($x,$X=null,$Hd=true){static$ne=true;if($ne)echo"{";if($x!=""){echo($ne?"":",")."\n\t\"".addcslashes($x,"\r\n\t\"\\/").'": '.($X!==null?($Hd?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$ne=false;}else{echo"\n}\n";$ne=true;}}function
flat_collations(){$Jb=collations();return(is_array(reset($Jb))?call_user_func_array('array_merge',array_values($Jb)):$Jb);}function
edit_type($x,array$n,array$Jb,array$xe=[],array$Xd=[]){$V=(string)$n["type"];echo"<td><select name='".h($x)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($xe[$V])&&!in_array($V,$Xd))$Xd[]=$V;$Bm=driver()->structuredTypes();if($xe)$Bm[lang(132)]=$xe;echo
optionlist(array_merge($Xd,$Bm),$V),"</select><td>","<input name='".h($x)."[length]' value='".h($n["length"])."' size='3'".(!$n["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($Jb?"<input list='collations' name='".h($x)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($n["collation"])."' placeholder='(".lang(133).")'>":''),(driver()->unsigned?"<select name='".h($x)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$n["unsigned"]).'</select>':''),(isset($n['on_update'])?"<select name='".h($x)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".lang(134).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"CURRENT_TIMESTAMP":$n["on_update"])).'</select>':''),($xe?"<select name='".h($x)."[on_delete]'".option_types($V,'`')."><option value=''>(".lang(135).")".optionlist(explode("|",driver()->onActions),$n["on_delete"])."</select>":"");}function
option_types($V,$Un){return" data-types='".h($Un)."'".(preg_match("~$Un~",$V)?"":" class='hidden'");}function
process_length($y){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$y))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$y,$A))return"($A[1] ".strtoupper($A[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$y,$A))return"(*,$A[1])";$Ad=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$Ad(?:\\s*,\\s*$Ad)*+\\s*\\)?\\s*\$~",$y)&&preg_match_all("~$Ad~",$y,$dh)?"(".implode(",",$dh[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$y)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$Bk="'(?:[^']|'')*+'";$lg=(preg_match("~^\\s*$Bk(?:\\s*,\\s*$Bk)*+\\s*\$~",$X)&&preg_match_all("~$Bk~",$X,$dh)?array_map('Adminer\idf_unescape',$dh[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$lg)).")";}function
process_between($X){$Bk="('(?:[^']|'')*+')";$Dk=(preg_match("~^\\s*$Bk\\s+AND\\s+$Bk\\s*\$~i",$X,$A)?[idf_unescape($A[1]),idf_unescape($A[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($Dk)==2?q($Dk[0])." AND ".q($Dk[1]):"NULL AND NULL");}function
process_type(array$n,$Hb="COLLATE"){return" ".(is_user_type($n["type"])?idf_escape($n["type"]):$n["type"]).process_length($n["length"]).(preg_match(number_type(),$n["type"])&&in_array($n["unsigned"],driver()->unsigned)?" $n[unsigned]":"").(preg_match('~'.text_type().'~',$n["type"])&&$n["collation"]?" $Hb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$n["collation"])?$n["collation"]:q($n["collation"])):"");}function
process_field(array$n,array$Qn){return[idf_escape(trim($n["field"])),process_type($Qn),($n["null"]?" NULL":" NOT NULL"),default_value($n),(preg_match('~timestamp|datetime~',$n["type"])&&$n["on_update"]?" ON UPDATE $n[on_update]".process_length($n["length"]):(preg_match('~'.geometry_type().'~',$n["type"])&&$n["srid"]!=""?" SRID ".number($n["srid"]):"")),(support("comment")&&$n["comment"]!=""?" COMMENT ".q($n["comment"]):""),($n["auto_increment"]?auto_increment():null),];}function
default_value(array$n){if($n["default"]===null)return"";$l=str_replace("\r","",$n["default"]);$Ke=$n["generated"];$R=!preg_match('~]$~',$n["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$n["type"])||driver()->enumLength($n));$vj=(JUSH=="sqlite"||(JUSH=="sql"&&$n["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$l)));return(in_array($Ke,driver()->generated)?(JUSH=="mssql"?" AS ($l)".($Ke=="VIRTUAL"?"":" $Ke"):" GENERATED ALWAYS AS ($l) $Ke"):(preg_match('~^GENERATED ~i',$l)?" $l":" DEFAULT ".(!$n["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$l))?(JUSH=="sql"&&preg_match('~text|json~',$n["type"])?"(".q($l).")":q($l)):($vj?"($l)":$l))));}function
edit_fields(array$o,array$Jb,$V="TABLE",array$xe=[]){$o=array_values($o);$Dc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$Pb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?lang(136):lang(137)),"<th id='label-type'>".lang(65)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(138),"<th>".lang(139);if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".lang(68);if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(67)."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",'sqlite'=>"autoinc.html",'pgsql'=>"datatype-numeric.html#DATATYPE-SERIAL",'cockroach'=>"serial",'mssql'=>"t-sql/statements/create-table-transact-sql-identity-property",]),"<th id='label-default'$Dc>".lang(68),(support("comment")?"<th id='label-comment'$Pb>".lang(66):"");$Gg=!support("move_col");echo"<td>".icon("plus","add[".($Gg?count($o):0)."]","+",lang(140),($Gg?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($o
as$s=>$n){$s++;$cj=$n[($_POST?"orig":"field")];$Sc=(isset($_POST["add"][$s-1])||(isset($n["field"])&&!idx($_POST["drop_col"],$s)))&&(support("drop_col")||$cj=="");echo"<tr".($Sc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$s][inout]",explode("|",driver()->inout),$n["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(141))." ":"");if($Sc)echo"<input name='fields[$s][field]' value='".h($n["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$s-1])?" autofocus":"").">";echo
input_hidden("fields[$s][orig]",$cj);edit_type("fields[$s]",$n,$Jb,$xe);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$s][default]' value='".h($n["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$s][srid]'".option_types((string)$n["type"],geometry_type())." value='".h($n["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$s][null]",1,$n["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$s'".($n["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$Dc>".html_select("fields[$s][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$n["generated"],"","label-default")." ";$c=" name='fields[$s][default]' aria-labelledby='label-default'";$Y=h($n["default"]);echo(preg_match('~\n~',$n["default"])?"<textarea$c rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");if(support("comment")){$c=" name='fields[$s][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$Pb>".adminer()->commentInput('COLUMN',$c,$n["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$s]","+",lang(140))." ":""),($cj==""||support("drop_col")?icon("cross","drop_col[$s]","x",lang(142)):"");}}function
process_fields(array&$o){if($_POST["add"]){$o=array_values($o);array_splice($o,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($fd,$i,$hd,$kn,$jd,$Xg,$yh,$wh,$xh,$Ei,$ei){if($_POST["drop"])query_redirect($fd,$Xg,$yh);elseif($Ei=="")query_redirect($i,$Xg,$xh);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($Xg,$wh,queries($fd)&&queries($i)&&driver()->commit());driver()->rollback();}elseif($Ei!=$ei){$mc=queries($i);queries_redirect($Xg,$wh,$mc&&queries($fd));if($mc&&$hd)queries($hd);}else
queries_redirect($Xg,$wh,queries($kn)&&queries($jd)&&queries($fd)&&queries($i));}function
create_trigger($Ii,array$J){$rn=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Ii.$rn:$rn.$Ii).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$Jc='$$';while(strpos($R.$Jc,$Jc)!=strlen($R))$Jc='$_'.substr($Jc,1);return$Jc.$R.$Jc;}function
routine_collate($Ib){static$sb=[];if($Ib&&!$sb){foreach(collations()as$rb=>$Ao){foreach((array)$Ao
as$X)$sb[$X]=$rb;}}return($sb[$Ib]?"CHARACTER SET ".q($sb[$Ib])." ":"")."COLLATE";}function
create_routine($el,array$J){$O=[];$o=$J["fields"];ksort($o);foreach($o
as$n){if($n["field"]!=""){$Tf=(preg_match("~^(".driver()->inout.")\$~",$n["inout"])?$n["inout"]:"");$l=(support("routine_default")&&$n["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$n["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$n[field]".process_type($n).$l.($Tf?" $Tf":""):($Tf?"$Tf ":"").idf_escape($n["field"]).process_type($n,routine_collate($n["collation"])).$l);}}$Gc="";$Ui=[];foreach(routine_options($el)as$x=>$Bo){$Y=idx($J["options"],$x,"");if($x=="DEFINER")$Gc=($Y?" $x=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Bo){if($Y!="")$Ui[]="$x ".q($Y);}elseif($Y!=reset($Bo)&&in_array($Y,$Bo))$Ui[]=$Y;}$Eg=$J["language"];$Hc=preg_replace('~[\s;]+$~','',$J["definition"]);$bd=(JUSH=="pgsql"||($Eg&&$Eg!="sql"));$tj=($O?implode(",",$O)."\n":"");return"CREATE$Gc $el ".table(trim($J["name"])).(JUSH=="mssql"&&$el=="PROCEDURE"?rtrim($tj):" ($tj)").($el=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Eg?" LANGUAGE $Eg":"").($Ui?"\n".implode(" ",$Ui):"").($bd?" AS ".q_dollar("\n".trim($Hc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$Hc;");}function
remove_definer($G){$Gc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($Gc).')','\1',$G);}function
object_name($V,$S,array$e){return
str_replace(["{table}","{columns}"],[$S,implode("_",$e)],adminer()->namePattern($V));}function
format_foreign_key(array$q,$B=""){$k=$q["db"];$oi=$q["ns"];return($B!=""?" CONSTRAINT ".idf_escape($B):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$q["source"])).") REFERENCES ".($k!=""&&$k!=$_GET["db"]?idf_escape($k).".":"").($oi!=""&&$oi!=$_GET["ns"]?idf_escape($oi).".":"").idf_escape($q["table"])." (".implode(", ",array_map('Adminer\idf_escape',$q["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$q["on_delete"])?" ON DELETE $q[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$q["on_update"])?" ON UPDATE $q[on_update]":"").($q["deferrable"]?" $q[deferrable]":"");}function
tar_file($p,$wn){$I=pack("a100a8a8a8a12a12",$p,644,0,0,decoct($wn->size),decoct(time()));$yb=8*32;for($s=0;$s<strlen($I);$s++)$yb+=ord($I[$s]);$I
.=sprintf("%06o\0 ",$yb);echo$I,str_repeat("\0",512-strlen($I));$wn->send();echo
str_repeat("\0",511-($wn->size+511)%512);}function
doc_version(){$Sl=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$Sl,$A);return($A[1]>=18?$A[1]:"19");}$Mk=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Eo=(preg_match($Mk,$Sl,$A)?$A[0]:"");if(JUSH=='mssql')return($Eo>=15?"sql-server-ver$Eo":($Eo==12?"azuresqldb-current":"sql-server-2017"));return$Eo;}function
doc_link(array$Kj,$ln="📖"){$Eo=doc_version();$mo=['sql'=>"https://dev.mysql.com/doc/refman/$Eo/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Eo)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Eo/",];if(connection()->flavor=='maria'){$mo['sql']="https://mariadb.com/kb/en/";$Kj['sql']=($Kj['mariadb']?:str_replace(".html","/",$Kj['sql']));}if(connection()->flavor=='cockroach'&&$Kj['cockroach']){$mo['pgsql']="https://docs.cockroachlabs.com/docs/v$Eo/";$Kj['pgsql']=$Kj['cockroach'];}return($Kj[JUSH]?" <a href='".h($mo[JUSH].$Kj[JUSH].(JUSH=='mssql'?"?view=$Eo":""))."'".target_blank()." class='doc' title='".lang(143)."'>$ln</a>":"");}function
db_size($k){if(!connection()->select_db($k))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($i){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$i)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$j=adminer()->databases();if($j)redirect(ME."db=".url_escape($j[0]));}if($_POST["db"]&&!$m)queries_redirect(substr(ME,0,-1),lang(144),drop_databases($_POST["db"]));page_header(lang(145),$m,false);echo"<p class='links'>\n";foreach(['database'=>lang(146),'privileges'=>lang(86),'processlist'=>lang(95),'variables'=>lang(96),'status'=>lang(97),]as$x=>$X){if(support($x))echo"<a href='".h(ME)."$x='>$X</a>\n";}echo"<p>".lang(147,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(148,"<b>".h(logged_user())."</b>")."\n";$j=adminer()->databases();$le=$_GET["filter"];if($le!=""){foreach($j
as$x=>$k){if(stripos($k,$le)===false)unset($j[$x]);}}if($j){$rl=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(149)."</a>":"")."<th>".lang(150)."<th>".lang(151)."<th>".lang(152)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(153)."</a>"."<tbody>\n";$j=($_GET["dbsize"]?count_tables($j):array_flip($j));$s=0;foreach($j
as$k=>$U){$dl=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($k);$t="db-".($s++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$k,in_array($k,(array)$_POST["db"]),"","","",$t):""),"<th><a href='$dl' id='$t'>".h($k)."</a>";$Ib=h(db_collation($k,[]));echo"<td>".(support("database")?"<a href='$dl".($rl?"&amp;ns=":"")."&amp;database=' title='".lang(82)."'>$Ib</a>":$Ib),"<td align='right'><a href='$dl&amp;schema=' id='tables-".h($k)."' title='".lang(85)."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($k)."'>".($_GET["dbsize"]?db_size($k):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(154)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(155)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$qa=adminer();$Tj=($qa
instanceof
Plugins?$qa->plugins:[]);$ed=($qa
instanceof
Plugins?$qa->drivers:[]);$Pc=design_checksums();if($Tj||$ed||$Pc){$zb=($qa
instanceof
Plugins?$qa->checksums():[]);$xi=Plugins::officialChecksums();$ho=function($lo){return" (<a href='$lo'".target_blank()." class='update'>".VERSION."</a>)";};$Sj=function($he)use($zb,$xi,$ho){return($zb[$he]&&$xi[$he]&&$zb[$he]!==$xi[$he]?$ho("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(156)."</h3>\n<ul>\n";foreach($Tj
as$Qj){$Kk=new
\ReflectionObject($Qj);$Mc=Plugins::describe($Qj);echo"<li><b>".h(Plugins::pluginName($Qj))."</b>".($Mc!=""?": $Mc":"").$Sj(basename((string)$Kk->getFileName(),'.php'))."\n";}foreach($ed
as$t=>$B)echo"<li><b>".h($t)."</b>: ".h($B).$Sj(basename((string)$qa->driverFiles[$t],'.php'))."\n";if($Pc){$zi=official_design_checksums();foreach($Pc
as$p=>$Oc){list($B,$yb)=$Oc;$yi=$zi["$B/$p"];echo"<li><b>".h($p)."</b>".h($B?": $B":"").($yi&&$yi!==$yb?$ho("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}if(support("scheme")){if(DB!=""&&$_GET["ns"]!==""){if(!isset($_GET["ns"]))redirect(preg_replace('~&db=[^&]+~','\0&ns='.url_escape(get_schema()),relative_uri()));if(!set_schema($_GET["ns"]))page_header(lang(16).h(": $_GET[ns]"),adminer()->error(),true,"","ns");}}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($dc){$this->size+=strlen($dc);fwrite($this->handler,$dc);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$o=fields($a);header("Content-Type: application/octet-stream");$Bo=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Bo)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$o)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$o[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$o=fields($a);if(!$o)$m=adminer()->error();$T=table_status1($a);$B=adminer()->tableName($T);$m=$m?:h($T["Error"]);page_header(($o&&is_view($T)?$T['Engine']=='materialized view'?lang(157):lang(158):lang(159)).": ".($B!=""?$B:h($a)),$m,[],"",(!$o&&driver()->primary==""),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$cl=[];foreach($o
as$x=>$n)$cl+=$n["privileges"];adminer()->selectLinks($T,(isset($cl["insert"])||!support("table")?"":null));$f=$T["Comment"];if($f!="")echo"<p class='nowrap'>".lang(66).": ".adminer()->commentValue('TABLE',$f)."\n";if($o)adminer()->tableStructurePrint($o,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($_."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$Rf=driver()->inheritsFrom($a);if($Rf){echo"<h3>".lang(160)."</h3>\n";tables_links($Rf);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".lang(161)."</h3>\n";$w=indexes($a);if($w)adminer()->tableIndexesPrint($w,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(162)."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".lang(132)."</h3>\n";$xe=foreign_keys($a);$Aa=function_exists('Adminer\alter_table');if($xe){echo"<table>\n","<thead><tr><th>".lang(163)."<th>".lang(164)."<th>".lang(135)."<th>".lang(134).($Aa?"<td class='hover'>":"")."<tbody>\n";$s=0;foreach($xe
as$B=>$q){$t="fk-".($s++);echo"<tr".(!is_int($B)?" title='".h($B)."'":"").">","<th id='$t'><i>".implode("</i>, <i>",array_map('Adminer\h',$q["source"]))."</i>";$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):($q["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),ME):ME));echo"<td><a href='".h($_."table=".url_escape($q["table"]))."'>".($q["db"]!=""&&$q["db"]!=DB?"<b>".h($q["db"])."</b>.":"").($q["ns"]!=""&&$q["ns"]!=$_GET["ns"]?"<b>".h($q["ns"])."</b>.":"").h($q["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$q["target"]))."</i>)","<td>".h($q["on_delete"]),"<td>".h($q["on_update"]),($Aa?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($B)).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165).'</a>':''),"\n";}echo"</table>\n";}echo($Aa?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(166)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(167)."</h3>\n";$ub=driver()->checkConstraints($a);if($ub){echo"<table>\n";$s=0;foreach($ub
as$x=>$X){$t="check-".($s++);echo"<tr".($x!=$X?" title='".h($x)."'":"").">","<td id='$t'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165)."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(168)."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".lang(169)."</h3>\n";$Nn=triggers($a);if($Nn){echo"<table>\n";$s=0;foreach($Nn
as$x=>$X){$t="trigger-".($s++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$t'>".h($x)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165)."</a>";$el=$X[2];if($el){$gl=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($el["ns"]),ME).'function='.url_escape($el["function"]).'&name='.url_escape($el["name"]);echo", <a href='".h($gl)."' title='".h($el["name"])."' id='$t-function' aria-labelledby='$t-function $t'>".lang(170)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(171)."</a>\n","</div>\n";}$Yl=driver()->shadowTables($a);if($Yl){echo"<h3 id='shadow-tables'>".lang(172)."</h3>\n";tables_links($Yl);}$Qf=driver()->inheritedTables($a);if($Qf){echo"<h3 id='partitions'>".lang(173)."</h3>\n";$yj=driver()->partitionsInfo($a);if($yj)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$yj[partition_by]($yj[partition])")."</code>\n";tables_links($Qf);}}elseif(isset($_GET["schema"])){page_header(lang(85),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$Jk,array&$e){if(!isset($e[$S])){$e[$S]=0;foreach((array)idx($Jk,$S)as$B=>$Lk){if($B!=$S)$e[$S]=max($e[$S],schema_column($B,$Jk,$e)+1);}}return$e[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$x=>$X){if(preg_match("~$x|$X~",$V))return" class='$x'";}}$Vm=[];$Xm=[];$Wm=[];$ee=[];$da=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$da,$dh,PREG_SET_ORDER);foreach($dh
as$s=>$A){$Vm[$A[1]]=[(float)$A[2],(float)$A[3]];$Xm[]="\n\t'".js_escape($A[1])."': [ $A[2], $A[3] ]";}$L=[];$Jk=[];$xe=[];$za=driver()->allFields();$mf=[];$Ym=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$Ym[$S]=$T;else$mf[$S]=true;}}foreach($Ym
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($za[$S]as$n){$F+=1.25;$ee[$S][$n["field"]]=$F;$L[$S]["fields"][$n["field"]]=$n;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$mf[$X["table"]]){$xe[$S][]=$X;$Jk[$X["table"]][$S]=[];}}}$e=[];$Oe=[];$Ro=[];$Ve=[];foreach(array_keys($L)as$B)schema_column($B,$Jk,$e);arsort($e);foreach($e
as$B=>$d){$Eh=null;foreach((array)idx($xe,$B)as$X){if($X["table"]!=$B&&$L[$X["table"]])$Eh=($Eh===null?$e[$X["table"]]:min($Eh,$e[$X["table"]]));}$e[$B]=max($d,(int)$Eh-1);}$an=[];foreach($L
as$B=>$S){$d=$e[$B];$Oe[$d][]=$B;$on=.75*strlen($B);foreach($S["fields"]as$n)$on=max($on,.65*strlen($n["field"]));$an[$B]=ceil($on)+1;$Ro[$d]=max(idx($Ro,$d,0),$an[$B]);}foreach($xe
as$B=>$Ao){foreach($Ao
as$X){$Ue=$e[$B]+(idx($e,$X["table"],$e[$B])>$e[$B]?1:0);$Ve[$Ue]=idx($Ve,$Ue,0)+1;}}ksort($Oe);$kf=0;$Qo=0;$Lb=0;$fk=null;$Rm=[];foreach($Oe
as$d=>$U){if($fk!==null){$Lb=round($Lb+$Ro[$fk]+1.7+idx($Ve,$d,0)*.1,1);$C=[];foreach($U
as$B){$Gm=0;$kc=0;$Zh=array_keys((array)idx($Jk,$B));foreach((array)idx($xe,$B)as$X)$Zh[]=$X["table"];foreach($Zh
as$Rh){if($L[$Rh]&&$e[$Rh]<$d){$Gm+=$L[$Rh]["pos"][0];$kc++;}}$C[$B]=($kc?$Gm/$kc:$kf);}asort($C);$U=array_keys($C);}$zn=0;foreach($U
as$B){$F=1.25*count($L[$B]["fields"]);$L[$B]["pos"]=($Vm[$B]?:[$zn,$Lb]);$Rm[$B]=$L[$B]["pos"][1];$zn+=2.5+$F;$kf=max($kf,$L[$B]["pos"][0]+2.5+$F);$Qo=max($Qo,round($L[$B]["pos"][1]+$Ro[$d],1));if(!$Vm[$B])$Wm[]="\n\t'".js_escape($B)."': [ ".$L[$B]["pos"][0].", ".$L[$B]["pos"][1]." ]";}$fk=$d;}$Kg=[];$Wa=[];foreach($xe
as$B=>$Ao){foreach($Ao
as$X){$gn=idx($Rm,$X["table"],$Rm[$B]);$jm=$Rm[$B]+$Ro[$e[$B]];$bl=($gn-1>$jm);$Ig=($bl?$jm+1:min($Rm[$B],$gn)-1);$Va=idx($Wa,(string)$Ig,0);$Wa[(string)$Ig]=$Va+1;$Ig=round($bl?min($Ig+$Va*.1,$gn-1):$Ig-$Va*.1,1);while($Kg[(string)$Ig])$Ig-=.0001;$L[$B]["references"][$X["table"]][(string)$Ig]=[$X["source"],$X["target"]];$Jk[$X["table"]][$B][(string)$Ig]=$X["target"];$Kg[(string)$Ig]=true;}}echo'<div id="schema" style="height: ',$kf,'em; width: ',$Qo,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$Xm)."\n",'};
const tablePosDefault = {',implode(",",$Wm)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$kf,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$B=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$an[$B]."em;'>",'<a href="'.h(ME).'table='.url_escape($B).'"><b>'.h($B)."</b></a>";foreach($S["fields"]as$n){$X='<span'.type_class($n["type"]).' title="'.h($n["type"].($n["length"]?"($n[length])":"").($n["null"]?" NULL":'')).'">'.h($n["field"]).'</span>';echo"<br>".($n["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$hn=>$Lk){foreach($Lk
as$Ig=>$Gk){$Jg=$Ig-$S["pos"][1];$Dm=($Jg>0?"left: 100%; width: calc($Jg"."em - 100%)":"left: $Jg"."em");$Qo=($Jg>0?"100%":(-$Jg)."em");$s=0;foreach($Gk[0]as$im)echo"\n<div class='references' title='".h($hn)."' id='refs$Ig-".($s++)."' style='$Dm"."; top: ".$ee[$B][$im]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $Qo;'></div></div>";}}foreach((array)$Jk[$B]as$hn=>$Lk){foreach($Lk
as$Ig=>$in){$Jg=$Ig-$S["pos"][1];$s=0;foreach($in
as$fn)echo"\n<div class='references arrow' title='".h($hn)."' id='refd$Ig-".($s++)."' style='left: $Jg"."em; top: ".$ee[$B][$fn]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Jg)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$B=>$S){foreach((array)$S["references"]as$hn=>$Lk){if($L[$hn]){foreach($Lk
as$Ig=>$Gk){$Fh=$kf;$lh=-10;foreach($Gk[0]as$x=>$im){$Vj=$S["pos"][0]+$ee[$B][$im];$Wj=$L[$hn]["pos"][0]+$ee[$hn][$Gk[1][$x]];$Fh=min($Fh,$Vj,$Wj);$lh=max($lh,$Vj,$Wj);}echo"<div class='references' id='refl$Ig' style='left: $Ig"."em; top: $Fh"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($lh-$Fh)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($da)),'" id="schema-link">',lang(174),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$m){$l=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$Im){if(support($Im))$l[$Im."s"]='';}save_settings(array_intersect_key($_POST+$l,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$l),"adminer_export");$ya=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$Td=dump_headers((count($U)==1?key($U):DB),($ya||count($U)>1));$ig=preg_match('~sql~',$_POST["format"]);if($ig){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Dm=$_POST["db_style"];$j=[DB];if(DB==""){$j=$_POST["databases"];if(is_string($j))$j=explode("\n",rtrim(str_replace("\r","",$j),"\n"));}foreach((array)$j
as$k){adminer()->dumpDatabase($k);if(connection()->select_db($k)){if($ig&&$Dm)echo
use_sql($k,$Dm).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($ig&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$_m=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$Sd=[];$wc=[];foreach($_m
as$B=>$T){if($ya||in_array($B,(array)$_POST["tables"]))$Sd[$B]=$T;if($ya||in_array($B,(array)$_POST["data"]))$wc[$B]=$T;}if($ig){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($Sd);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$On=[];foreach($wc
as$B=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($Sd[$B])))$On[]=$B;}echo
truncate_all_sql($On);}$lj="";if($_POST["types"]){foreach(types()as$t=>$V){$Hc=type_definition($t);$ti=($Hc["kind"]=='d'?"DOMAIN":"TYPE");if($Hc["definition"])$lj
.=($Dm!='DROP+CREATE'?"DROP $ti IF EXISTS ".table($V).";;\n":"")."CREATE $ti ".table($V)." $Hc[definition];\n\n";else$lj
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$B=$J["ROUTINE_NAME"];$el=$J["ROUTINE_TYPE"];$Pf=routine($J["SPECIFIC_NAME"],$el);if($Pf["definition"]!=""){$i=create_routine($el,["name"=>$B]+$Pf);set_utf8mb4($i);$lj
.=($Dm!='DROP+CREATE'?"DROP $el IF EXISTS ".table($B).";;\n":"")."$i;\n\n";}else$lj
.="-- Could not export ".strtolower($el)." ".preg_replace('~[\r\n]+~',' ',$B)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$i=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($i);$lj
.=($Dm!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$i;;\n\n";}}echo($lj&&JUSH=='sql'?"DELIMITER ;;\n\n$lj"."DELIMITER ;\n\n":$lj);}if($_POST["table_style"]||$_POST["data_style"]){$Go=[];$Dj=[];$zk=[];foreach($_m
as$B=>$T){if(isset($_m[$T["partition_of"]]))$Dj[$T["partition_of"]][]=$B;else$zk[]=$B;}$Yi=[];while($zk){$B=array_shift($zk);$Yi[$B]=$_m[$B];$zk=array_merge((array)$Dj[$B],$zk);}foreach($Yi
as$B=>$T){$S=array_key_exists($B,$Sd);$uc=(array_key_exists($B,$wc)&&!array_intersect((array)$Dj[$B],array_keys($wc)));if($S||$uc){$wn=null;if($Td=="tar"){$wn=new
TmpFile;ob_start([$wn,'write'],1e5);}adminer()->dumpTable($B,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Go[]=$B;elseif($uc){$o=fields($B);$M=["*"];$hc=convert_fields($o,$o);if($hc)$M[]=substr($hc,2);adminer()->dumpData($B,$_POST["data_style"],"",$M);}if($ig&&$_POST["triggers"]&&$S&&($Nn=trigger_sql($B)))echo"\nDELIMITER ;;\n$Nn\nDELIMITER ;\n";if($Td=="tar"){ob_end_flush();tar_file((DB!=""?"":"$k/")."$B.csv",$wn);}elseif($ig)echo"\n";}}if($ig&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($Sd
as$B=>$T){if(!is_view($T))echo
foreign_keys_sql($B);}}if($ig){foreach($Go
as$Fo)adminer()->dumpTable($Fo,$_POST["table_style"],1);}if($Td=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(91),$m,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$_c=['','USE','DROP+CREATE','CREATE'];$pl=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$_c);$Zm=['','DROP+CREATE','CREATE'];$vc=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$vc[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(175)."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".lang(176)."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$_c,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$J["routines"],lang(87)):"").(support("event")?checkbox("events",1,$J["events"],lang(89)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$pl,$J["schema_style"]):""),"<tr><th>".lang(151)."<td>".html_select('table_style',$Zm,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],lang(67)).(support("trigger")?checkbox("triggers",1,$J["triggers"],lang(169)):""),"<tr><th>".lang(177)."<td>".html_select('data_style',$vc,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(91),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$dk=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(178)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$wb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$wb class='jsonly' title='".lang(178)."'".on('click','formCheck','^tables\[').">".lang(159)."</label>","<th style='text-align: right;'><label class='block'>".lang(177)."<input type='checkbox' id='check-data'$wb class='jsonly' title='".lang(178)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Go="";$cn=tables_list();foreach($cn
as$B=>$V){$ck=preg_replace('~_.*~','',$B);$wb=($a==""||$a==(substr($a,-1)=="%"?"$ck%":$B));$jk="<tr><td>".checkbox("tables[]",$B,$wb,$B,"","block");if($V!==null&&!preg_match('~table~i',$V))$Go
.="$jk\n";else
echo"$jk<td align='right'><label class='block'><span id='Rows-".h($B)."'></span>".checkbox("data[]",$B,$wb)."</label>\n";$dk[$ck]++;}echo$Go;if($cn)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$j=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($j?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(178)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($j){foreach($j
as$k){if(!information_schema($k)){$ck=preg_replace('~_.*~','',$k);echo"<tr><td>".checkbox("databases[]",$k,$a==""||$a=="$ck%",$k,"","block")."\n";$dk[$ck]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$ne=true;foreach($dk
as$x=>$X){if($x!=""&&$X>1){echo($ne?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$x%")."'>".h($x)."</a>";$ne=false;}}}elseif(isset($_GET["privileges"])){page_header(lang(86));echo'<p class="links"><a href="'.h(ME).'user=">'.lang(179)."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$Me=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($Me?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".lang(50)."<th>".lang(48)."<td class='hover'><tbody>\n";$s=0;while($J=$H->fetch_assoc()){$t="user-".($s++);echo"<tr><td id='$t'>".h($J["User"]),"<td id='$t-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$t-edit' aria-labelledby='$t-edit $t $t-host'>".lang(20)."</a>\n";}if(!$Me||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".lang(20)."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$Sg=driver()->lineComment();$km="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$Sg)[^\n]*\n?|--\r?\n)";$tm="~^(?:$km|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$m&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($tm,$_POST["query"],$A)!==0)$m=lang(180,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO');if(!$m&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$m&&$_POST["val"]){$ta=0;$Em=true;$nb=[];$ml=0;foreach($_POST["val"]as$K)$ml+=count($K);$Ya=$ml>1&&driver()->begin();foreach($_POST["val"]as$Pm=>$K){$S=bracket_escape($Pm,true);$o=fields($S);$Qm=indexes($S);foreach($K
as$u=>$J){parse_str(bracket_escape($u,true),$Z);$Yn=[];foreach($Z["where"]as$x=>$X)$Yn[bracket_escape($x,true)]=$X;if(!$o||$Z["null"]||array_diff_key($Yn,$o)||!unique_array($Yn,$Qm)){$Em=false;break
2;}$O=[];$M=[];foreach($J
as$rg=>$X){$x=bracket_escape($rg,true);$n=idx($o,$x);if(!$n){$Em=false;break
3;}$O[idf_escape($x)]=(preg_match('~char|text~',$n["type"])||$X!=""?adminer()->processInput($n,$X):"NULL");$M[$rg]=$x;}$yk=where($Z,$o);if(!driver()->update($S,$O," WHERE $yk",0," ")){$Em=false;break
2;}$ta+=connection()->affected_rows;$e=[];foreach($M
as$x)$e[]=idf_escape($x);$io=driver()->select($S,$e,[$yk],$e);$gi=($io?$io->fetch_row():[]);$mg=0;foreach($M
as$rg=>$x){$n=$o[$x];$Cm=['type'=>(preg_match('~binary~',$n["type"])?'blob':$n["type"])];$nb["val[$Pm][$u][$rg]"]=select_value(idx($gi,$mg++),"",$Cm,null);}}}if($Ya&&$Em)$Em=driver()->commit();queries_redirect(null,lang(181,$ta),$Em);if($Ya&&!$Em)driver()->rollback();page_headers();page_messages($m);foreach($nb
as$B=>$X)echo"<div data-name='".h($B)."' hidden>$X</div>\n";exit;}restart_session();$qf=&get_session("queries");$pf=&$qf[DB];if(!$m&&$_POST["clear"]){$pf=[];redirect(remove_from_uri("history"));}stop_session();$ra=get_settings("adminer_import");if($_POST&&$ra)save_settings($ra,"adminer_import");page_header((isset($_GET["import"])?lang(90):lang(79)),$m);$Dd=0;function
query_error_line($ln,$_i,$G,$Rg){return
substr_count(substr($ln,0,$_i),"\n")+($Rg?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$m&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$Jc=driver()->delimiter;$Ae=false;$p="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$om=adminer()->importServerPath();$om=(file_exists($om)?$om:"compress.zlib://$om.gz");$p=basename($om);$Ae=@fopen($om,"rb");$G=($Ae?fread($Ae,1e6):false);}else{$G=get_file("sql_file",true,$Jc);$p=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($th=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($th,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$sk=$G.(preg_match("~$Jc\\s*\$~",$G)?"":$Jc);if(!$pf||first(end($pf))!=$sk){restart_session();$pf[]=[$sk,time()];set_session("queries",$qf);stop_session();}}$_i=0;$wk=0;$vd=true;$jc=false;$_h=false;$h=connect();if($h&&DB!=""){$h->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$h);}$Nb=0;$Fd=[];$Ak=driver()->quoteStart();$An=microtime(true);while($G!=""){if(!$_i&&preg_match("~^$km*+DELIMITER\\s+(\\S+)~i",$G,$A)){$Jc=preg_quote($A[1]);$G=substr($G,strlen($A[0]));$wk+=strlen($A[0]);}elseif(!$_i&&JUSH=='pgsql'&&preg_match("~^($km*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$A)){$Jc="\n\\\\\\.\r?\n";$jc=true;$_i=strlen($A[0]);}elseif(!$_i&&JUSH=='pgsql'&&preg_match("~^$km*+\\\\connect[ \t][^\n]*~",$G,$A)){$Jc="\n";$_h=true;$_i=strlen($A[0]);}else{preg_match("($Jc\\s*|$Ak|\$)",$G,$A,PREG_OFFSET_CAPTURE,$_i);list($ze,$F)=$A[0];if(!$ze&&$Ae&&!feof($Ae))$G
.=fread($Ae,1e5);else{if(!$ze&&rtrim($G)=="")break;$_i=$F+strlen($ze);if($ze&&!preg_match("(^$Jc)",$ze)){$_k=driver()->quoteEnd($ze);while(preg_match("($_k|\$)s",$G,$A,PREG_OFFSET_CAPTURE,$_i)){$nl=$A[0][0];if(!$nl&&$Ae&&!feof($Ae))$G
.=fread($Ae,1e5);else{$_i=$A[0][1]+strlen($nl);if(!$A[1])break;}}}else{$sk=substr($G,0,$F+($jc?3:0));$G=substr($G,$_i);$tk=$wk;$wk+=$_i;$_i=0;if($jc||$_h){$Jc=driver()->delimiter;$jc=false;$_h=false;}$Fb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($sk)."</code>";if(preg_match("~^$km*+\$~",$sk)){echo($_POST["only_errors"]?"":"<pre>$Fb</pre>\n");continue;}$vd=false;$Nb++;$jk="<pre id='sql-$Nb'>$Fb</pre>\n";if(JUSH=="sqlite"&&preg_match($tm,$sk,$A)!==0){echo$jk,"<p class='error'>".lang(180,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO')."\n";$Fd[]=" <a href='#sql-$Nb'>$Nb</a>";if(!$Dd&&!isset($_GET["import"]))$Dd=query_error_line($_POST["query"],$tk,$sk,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$jk;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$km*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$sk,$A)){$k=idf_unescape($A[1]);if(connection()->select_db($k)){if($h)$h->select_db($k);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($k)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($sk)&&$h&&preg_match("~^$km*+USE\\b~i",$sk))$h->query($sk);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$jk:""),"<p class='error'>".lang(182).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$Fd[]=" <a href='#sql-$Nb'>$Nb</a>";if(!$Dd&&!isset($_GET["import"]))$Dd=query_error_line($_POST["query"],$tk,$sk,driver()->errorLine($sk));if($_POST["error_stops"])break
2;}else{$_=ME."sql=".url_escape(trim($sk));$pn=" <span class='time'>(".format_time($P).")</span>".(strlen($_)<adminer()->sqlUrlLength()-100?" <a href='".h($_)."'>".lang(20)."</a>":"");$ta=connection()->affected_rows;$Ko=($_POST["only_errors"]?"":driver()->warnings());$Lo="warnings-$Nb";if($Ko)$pn
.=", <a href='#$Lo' class='toggle'>".lang(62)."</a>";$Qd="";$Rd="explain-$Nb";if(is_object($H)){$z=$_POST["limit"];$ri=$z;$md=!$_POST["only_errors"];if($md)echo"<form method='post'>\n";$bj=print_select_result($H,$h,[],$ri,$md);if(!$_POST["only_errors"]){$ri=max($H->num_rows,$ri);echo"<p class='sql-footer'>".($ri?($z&&$ri>$z?lang(183,$z):"").lang(184,$ri):""),$pn;if($h&&preg_match("~^($km|\\()*+SELECT\\b~i",$sk)&&($Qd=adminer()->explain($h,$sk,$bj))!="")echo", <a href='#$Rd' class='toggle'>Explain</a>";if($md)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(185)."'".on('click','sqlSave',lang(27)).">";$t="export-$Nb";echo", <a href='#$t' class='toggle'>".lang(91)."</a><span id='$t' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$ra["output"])." ".html_select("format",adminer()->dumpFormat(),$ra["format"]).input_hidden("query",$sk)."<input type='submit' name='export' value='".lang(91)."'".($z?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$km*+(CREATE|DROP|ALTER)$km++(DATABASE|SCHEMA)\\b~i",$sk)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(186,$ta)."$pn\n";}echo($Ko?"<div id='$Lo' class='hidden'>\n$Ko</div>\n":""),($Qd!=""?"<div id='$Rd' class='hidden explain'>\n$Qd</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($vd)echo"<p class='message'>".lang(187)."\n";else{$Ff=connection()->inTransaction();driver()->rollback();if($Ff)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($p!=""?"<b>".h($p).":</b> ":"").lang(188,$Nb-count($Fd))," <span class='time'>(".format_time($An).")</span>\n";elseif($Fd&&$Nb>1)echo"<p class='error'>".lang(182).": ".implode("",$Fd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$jo="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($jo);echo'>
';$Nd="<input type='submit' value='".lang(189)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$sk=$_GET["sql"];if($_POST)$sk=$_POST["query"];elseif($_GET["history"]=="all")$sk=$pf;elseif($_GET["history"]!="")$sk=idx($pf[$_GET["history"]],0);echo"<p>";textarea("query",$sk,20,80,JUSH,$Dd,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$Nd\n","<label>".lang(190).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$We=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(191)."</legend><div>",($jo?input_hidden(ini_get("session.upload_progress.name"),$jo):""),"<label for='sql-file'>SQL$We</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$Nd"),($jo?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Cf=adminer()->importServerPath();if($Cf)echo"<fieldset><legend>".lang(192)."</legend><div>",lang(193,"<code>".h($Cf)."$We</code>")," <input type='submit' name='webfile' value='".lang(194)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(195))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(196))."\n",input_token();if(!isset($_GET["import"])&&$pf){print_fieldset("history",lang(197),$_GET["history"]!="");for($X=end($pf);$X;$X=prev($pf)){$x=key($pf);list($sk,$pn,$rd)=$X;$t="history-$x";echo'<div><a href="'.h(ME."sql=&history=$x")."\" class='hover' id='$t' aria-labelledby='$t $t-query'>".lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$pn)."'>".@date("H:i:s",$pn)."</span>"." <code class='sql jush-".JUSH."' id='$t-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$Sg).*~m",'',$sk))),80,"</code>").($rd?" <span class='time'>($rd)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(198)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(199)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$o=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$o):""):where($_GET,$o));$go=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($o
as$B=>$n){if((!$go&&!isset($n["privileges"]["insert"]))||adminer()->fieldName($n)=="")unset($o[$B]);}if($_POST&&!$m&&!isset($_GET["select"])){$Xg=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$Xg=($go?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$Xg))$Xg=ME."select=".url_escape($a);$w=indexes($a);$Zn=unique_array($_GET["where"],$w);$yk="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($Xg,lang(200),driver()->delete($a,$yk,$Zn?0:1));else{$O=[];foreach($o
as$B=>$n){$X=process_input($n);if($X!==false&&$X!==null)$O[idf_escape($B)]=$X;}if($go){if(!$O)redirect($Xg);queries_redirect($Xg,lang(201),driver()->update($a,$O,$yk,$Zn?0:1));if(is_ajax()){page_headers();page_messages($m);exit;}}else{$H=driver()->insert($a,$O);$Hg=($H?last_id($H):0);queries_redirect($Xg,lang(202,($Hg?" $Hg":"")),$H);}}}$J=null;$G="";$pn="";if($Z){$M=[];$Bl=["*"];foreach($o
as$B=>$n){if(isset($n["privileges"]["select"])){$Ha=($_POST["clone"]&&$n["auto_increment"]?"''":convert_field($n));$d=($Ha?"$Ha AS ":"").idf_escape($B);$M[]=$d;if($Ha)$Bl[]=$d;}}$J=[];if(!support("table")){$M=["*"];$Bl=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$Bl),driver()->query);$pn=format_time($P);if(!$H)$m=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$o&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$x=>$X){if(!$Z)$J[$x]=null;$o[$x]=["field"=>$x,"null"=>($x!=driver()->primary),"auto_increment"=>($x==driver()->primary)];}}}if($_POST["save"]){$Xj=[];foreach((array)$_POST["fields"]as$x=>$X)$Xj[bracket_escape($x,true)]=$X;$J=$Xj+($J?$J:[]);}edit_form($a,$o,$J,$go,$m,$G,$pn);}elseif(isset($_GET["create"])){function
referencable_primary($El){$I=[];foreach(table_status('',true)as$Tm=>$S){if($Tm!=$El&&!$S["dependent"]&&fk_support($S)){foreach(fields($Tm)as$n){if($n["primary"]){if($I[$Tm]){unset($I[$Tm]);break;}$I[$Tm]=$n;}}}}return$I;}$a=$_GET["create"];$_j=driver()->partitionBy;$Ej=($_j&&$a!=""?driver()->partitionsInfo($a):[]);$Ik=referencable_primary($a);$xe=[];foreach($Ik
as$Tm=>$n)$xe[str_replace("`","``",$Tm)."`".str_replace("`","``",$n["field"])]=$Tm;$fj=[];$T=[];$ni=false;if($a!=""){$fj=fields($a);$T=table_status1($a);$ni=(count($T)<2);}$Aa=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$m)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$m){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(203),drop_tables([$a]));else{$o=[];$za=[];$no=false;$ve=[];$ej=reset($fj);$va=" FIRST";foreach($J["fields"]as$n){$q=$xe[$n["type"]];$Qn=($q!==null?$Ik[$q]:$n);if($n["field"]!=""){if(!$n["generated"])$n["default"]=null;$n["default_sql"]=($n["generated"]=="DEFAULT SQL");$ok=process_field($n,$Qn);$za[]=[$n["orig"],$ok,$va];if(!$ej||$ok!==process_field($ej,$ej)){$o[]=[$n["orig"],$ok,$va];if($n["orig"]!=""||$va||(JUSH=="sqlite"&&$n["comment"]!=""))$no=true;}if($q!==null)$ve[idf_escape($n["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$xe[$n["type"]],'source'=>[$n["field"]],'target'=>[$Qn["field"]],'on_delete'=>$n["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$n["field"]]));$va=" AFTER ".idf_escape($n["field"]);}elseif($n["orig"]!=""){$no=true;$o[]=[$n["orig"]];}if($n["orig"]!=""){$ej=next($fj);if(!$ej)$va="";}}$Cj=[];if(in_array($J["partition_by"],$_j)){foreach($J
as$x=>$X){if(preg_match('~^partition~',$x))$Cj[$x]=$X;}foreach($Cj["partition_names"]as$x=>$B){if($B==""){unset($Cj["partition_names"][$x]);unset($Cj["partition_values"][$x]);}}$Cj["partition_names"]=array_values($Cj["partition_names"]);$Cj["partition_values"]=array_values($Cj["partition_values"]);if($Cj==$Ej)$Cj=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$Cj=null;$vh=lang(204);if($a==""){cookie("adminer_engine",$J["Engine"]);$vh=lang(205);}$B=trim($J["name"]);$Xg=ME.(support("table")?"table=":"select=").url_escape($B);$f=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$yd=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$B,(JUSH=="sqlite"&&($no||$ve||$f!==null||$yd)?$za:$o),$ve,$f,$yd,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$Cj);if($H&&!Queries::$queries&&$a!=""&&!$o&&!$ve)redirect($Xg);queries_redirect($Xg,$vh,$H);}}$ym=($a!=""?"alter":"create");page_header(($a!=""?lang(60):lang(92)),$m,["table"=>$a],h($a),$ni,doc_link(['sql'=>"$ym-table.html",'mariadb'=>($a!=""?"$ym-table":""),'pgsql'=>"sql-$ym"."table.html",'cockroach'=>"$ym-table",'mssql'=>"t-sql/statements/$ym-table-transact-sql",'sqlite'=>"lang_{$ym}table.html",'oracle'=>"sqlrf/".strtoupper($ym)."-TABLE.html",]));if(!$_POST){$Un=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($Un["int"])?"int":(isset($Un["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($fj
as$n){if($n["generated"])$n["default"]=ltrim($n["default"]);$n["generated"]=$n["generated"]?:(isset($n["default"])?($n["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$n;}if($_j){$J+=$Ej;$J["partition_names"][]="";$J["partition_values"][]="";}}}$Jb=flat_collations();$zd=driver()->engines();foreach($zd
as$yd){if(!strcasecmp($yd,$J["Engine"])){$J["Engine"]=$yd;break;}}$gh=max_input_vars(13,20);if($gh){$mf=(count($J["fields"])>$gh?"":" hidden");echo"<p".($mf?" id='max-fields' data-columns='$gh'":"")." class='error$mf'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(206).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$Aa?h($T["Engine"])."\n":($zd?html_select("Engine",[""=>"(".lang(207).")"]+$zd,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($Jb)echo"<datalist id='collations'>".optionlist($Jb)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".lang(133).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$Aa){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$Jb,"TABLE",$xe);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(67).": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(208),on('click','columnShowClick',6),"jsonly");$Qb=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$Qb,lang(66),on('click','editingCommentsClick',true),"jsonly").' ';$c=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($Qb?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$c,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$a)),'>
';if($_j&&(JUSH=='sql'||$a=="")){$Aj=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",lang(210),$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$_j),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",lang(211).": <input type='number' name='partitions' class='size".($Aj||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($Aj?"":" class='hidden'").">\n","<thead><tr><th>".lang(212)."<th>".lang(213)."<tbody>\n";foreach($J["partition_names"]as$x=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($x==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$x)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$Lf=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$If=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$Lf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$Lf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$Lf[]="VECTOR";$w=indexes($a);$o=fields($a);$hk=[];if(JUSH=="mongo"){$hk=$w["_id_"];unset($Lf[0]);unset($w["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$m&&!$_POST["add"]&&!$_POST["drop_col"]){$b=[];foreach($J["indexes"]as$v){$B=$v["name"];if(in_array($v["type"],$Lf)){$e=[];$Og=[];$Nc=[];$Oi=[];$Jf=(support("partial_indexes")?$v["partial"]:"");$Hf=(in_array($v["algorithm"],$If)?$v["algorithm"]:"");$O=[];ksort($v["columns"]);foreach($v["columns"]as$x=>$d){if($d!=""){$y=idx($v["lengths"],$x);$Lc=idx($v["descs"],$x);$Ni=idx($v["opclasses"],$x);$O[]=($o[$d]?idf_escape($d):$d).($y?"(".(+$y).")":"").($Ni!=""?" ".idf_escape($Ni):"").($Lc?" DESC":"");$e[]=$d;$Og[]=($y?:null);$Nc[]=$Lc;$Oi[]="$Ni";}}$Od=$w[$B];if($Od){ksort($Od["columns"]);ksort($Od["lengths"]);ksort($Od["descs"]);if($v["type"]==$Od["type"]&&array_values($Od["columns"])===$e&&(!$Od["lengths"]||array_values($Od["lengths"])===$Og)&&array_values($Od["descs"])===$Nc&&(!$Od["opclasses"]||array_values($Od["opclasses"])===$Oi)&&$Od["partial"]==$Jf&&(!$If||$Od["algorithm"]==$Hf)&&!$Od["invalid"]){unset($w[$B]);continue;}}if($e)$b[]=[$v["type"],$B,$O,$Hf,$Jf];}}foreach($w
as$B=>$Od)$b[]=[$Od["type"],$B,"DROP"];if(!$b)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(214),alter_indexes($a,$b));}page_header(lang(161),$m,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",'pgsql'=>"sql-createindex.html",'cockroach'=>"create-index",'mssql'=>"t-sql/statements/create-index-transact-sql",'sqlite'=>"lang_createindex.html",'oracle'=>"sqlrf/CREATE-INDEX.html",]));$ge=array_keys($o);if($_POST["add"]){foreach($J["indexes"]as$x=>$v){if($v["columns"][count($v["columns"])]!="")$J["indexes"][$x]["columns"][]="";}$v=end($J["indexes"]);if($v["type"]||array_filter($v["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($w
as$x=>$v){$w[$x]["name"]=$x;$w[$x]["columns"][]="";}$w[]=["columns"=>[1=>""]];$J["indexes"]=$w;}$Og=(JUSH=="sql"||JUSH=="mssql");$Oi=driver()->indexOpclasses();$Zl=($_POST?$_POST["options"]:get_setting("index_options"));$Uh=[];foreach($Lf
as$V)$Uh[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(215);$Af=" class='idxopts".($Zl?"":" hidden")."'";if($If)echo"<th id='label-algorithm'$Af>".lang(216).doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/','pgsql'=>'indexes-types.html','cockroach'=>'create-index#parameters',]);echo'<th><input type="submit" hidden>',lang(217).($Og?"<span$Af> (".lang(218).")</span>":"");if($Og||support("descidx"))echo
checkbox("options",1,$Zl,lang(139),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(219);if(support("partial_indexes"))echo"<th id='label-condition'$Af>".lang(220);echo'<td><noscript>',icon("plus","add[0]","+",lang(140)),'</noscript>
<tbody>
';if($hk){echo"<tr><td>PRIMARY<td>";foreach($hk["columns"]as$x=>$d)echo
select_input(" disabled",array_combine($ge,$ge),$d),"<label><input disabled type='checkbox'>".lang(74)."</label> ";echo"<td><td>\n";}$mg=1;foreach($J["indexes"]as$v){if(!$_POST["drop_col"]||$mg!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$mg][type]",[-1=>""]+$Lf,$v["type"],on('change','indexesChangeType',$Uh),"label-type");if($If)echo"<td$Af>".html_select("indexes[$mg][algorithm]",array_merge([""],$If),$v['algorithm'],"","label-algorithm");echo"<td>";ksort($v["columns"]);$s=1;foreach($v["columns"]as$x=>$d){echo"<span>".select_input(" name='indexes[$mg][columns][$s]' title='".lang(64)."'".on('change','indexesChangeColumn',$Uh),($o&&($d==""||$o[$d])?array_combine($ge,$ge):[]),$d)," <span$Af>",($Og?"<input type='number' name='indexes[$mg][lengths][$s]' class='size' value='".h(idx($v["lengths"],$x))."' title='".lang(138)."'>":"");if($Oi){$Ni=idx($v["opclasses"],$x);echo
html_select("indexes[$mg][opclasses][$s]",[""=>"(".lang(221).")"]+array_combine($Oi,$Oi)+($Ni!=""?[$Ni=>$Ni]:[]),$Ni),doc_link(['pgsql'=>'indexes-opclass.html']);}echo(support("descidx")?checkbox("indexes[$mg][descs][$s]",1,idx($v["descs"],$x),lang(74)):""),"<br>","</span></span>";$s++;}echo"<td><input name='indexes[$mg][name]' value='".h($v["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Af><input name='indexes[$mg][partial]' value='".h($v["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$mg]","x",lang(142),on('click','editingRemoveRow','indexes$1[type]')),(idx($w[$v["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$mg++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").doc_link(['pgsql'=>'sql-createindex.html#SQL-CREATEINDEX-CONCURRENTLY'])."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$m&&!$_POST["add"]){$B=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(222),drop_databases([DB]));}elseif($B!==DB){if(DB!=""){$_GET["db"]=$B;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($B),lang(223),rename_database($B,(string)$J["collation"]));}else{$j=explode("\n",str_replace("\r","",$B));$Em=true;$Fg="";foreach($j
as$k){if(count($j)==1||$k!=""){if(!create_database($k,(string)$J["collation"]))$Em=false;$Fg=$k;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Fg),lang(224),$Em);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($B).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),lang(225));}}$ym=(DB!=""?"alter":"create");page_header(DB!=""?lang(82):lang(146),$m,[],h(DB),false,doc_link(['sql'=>"$ym-database.html",'mariadb'=>(DB!=""?"":"$ym-database"),'pgsql'=>"sql-$ym"."database.html",'cockroach'=>"$ym-database",'mssql'=>"t-sql/statements/$ym-database-transact-sql",'oracle'=>"sqlrf/".strtoupper($ym)."-USER.html",]));$Jb=collations();$B=DB;if($_POST)$B=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$Jb);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$Me){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$Me,$A)&&$A[1]){$B=stripcslashes(idf_unescape("`$A[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($B,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($B).'</textarea><br>':'<input name="name" autofocus value="'.h($B).'" data-maxlength="64" autocapitalize="off">')."\n",($Jb?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".lang(133).")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",'mssql'=>"relational-databases/system-functions/sys-fn-helpcollations-transact-sql",]):"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(155)."'".confirm(lang(209,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(140))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["scheme"])){$J=$_POST;$f=(support("comment")&&$_GET["ns"]!=""?schema_comment($_GET["ns"]):"");if($_POST&&!$m){$_=preg_replace('~&ns=[^&]*~','',ME)."ns=";if($_POST["drop"])query_redirect("DROP SCHEMA ".idf_escape($_GET["ns"]),$_,lang(226));else{$B=trim($J["name"]);$_
.=url_escape($B);$bi=(support("comment")?$J["comment"]:$f);$H=true;$vh=lang(227);if($_GET["ns"]==""){$H=queries("CREATE SCHEMA ".idf_escape($B));$vh=lang(228);}elseif($_GET["ns"]!=$B)$H=queries("ALTER SCHEMA ".idf_escape($_GET["ns"])." RENAME TO ".idf_escape($B));elseif($bi===$f)redirect($_);if($H&&$bi!==$f)$H=set_schema_comment($B,$bi);queries_redirect($_,$vh,$H);}}$ym=($_GET["ns"]!=""?"alter":"create");page_header($_GET["ns"]!=""?lang(83):lang(84),$m,[],"",false,doc_link(['pgsql'=>"sql-$ym"."schema.html",'cockroach'=>"$ym-schema",'mssql'=>"t-sql/statements/create-schema-transact-sql",]));if(!$J){$J["name"]=$_GET["ns"];$J["comment"]=$f;}echo'
<form method="post">
<p><input name="name" autofocus value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'',lang(24),'\'>
';if($_GET["ns"]!="")echo"<input type='submit' name='drop' value='".lang(155)."'".confirm(lang(209,$_GET["ns"])).">\n";echo(support("comment")?"<p>".lang(66).": ".adminer()->commentInput('SCHEMA'," name='comment'",$J["comment"])."\n":""),input_token(),'</form>
';}elseif(isset($_GET["call"])){$ca=($_GET["name"]?:$_GET["call"]);$jl=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$el=routine($_GET["call"],$jl);$jg=(idx($el["returns"],"type")=="trigger");page_header(($jg?lang(169):lang(229)).": ".h($ca),$m,"#routines","",!$el,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",'pgsql'=>"sql-call.html",'cockroach'=>"call",'mssql'=>"t-sql/language-elements/execute-transact-sql",])));$Df=[];$lj=[];foreach($el["fields"]as$s=>$n){if(substr($n["inout"],-3)=="OUT"&&JUSH=='sql')$lj[$s]="@".idf_escape($n["field"])." AS ".idf_escape($n["field"]);if(!$n["inout"]||preg_match('~^(IN|OUTPUT)~',$n["inout"]))$Df[]=$s;}if(!$m&&$_POST){$jb=[];foreach($el["fields"]as$x=>$n){$X="";if(in_array($x,$Df)){$X=process_input($n);if($X===false)$X="''";if(isset($lj[$x]))connection()->query("SET @".idf_escape($n["field"])." = $X");}if(isset($lj[$x]))$jb[]="@".idf_escape($n["field"]);elseif(in_array($x,$Df))$jb[]=$X;}$Fa=implode(", ",$jb);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($el["returns"],"type")=="record"?"* FROM ":"").table($ca)."($Fa)":"EXEC ".table($ca).($Fa!=""?" $Fa":""));$P=microtime(true);$H=connection()->multi_query($G);$ta=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$h=connect();if($h)$h->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$h);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang(230,$ta)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($lj)print_select_result(connection()->query("SELECT ".implode(", ",$lj)));}}if($jg){$Nn=driver()->routineTriggers($_GET["call"]);if($Nn){echo"<table>\n";foreach($Nn
as$s=>$J){$t="trigger-$s";$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$t'>".h($J["trigger"])."<td><a href='".h($_."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($_."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165)."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Df){echo"<table class='layout'>\n";foreach($Df
as$x){$n=$el["fields"][$x];$B=$n["field"];echo"<tr><th id='label-field-$x'>".adminer()->fieldName($n);$Y=idx($_POST["fields"],$B);$r=idx($_POST["function"],$B,"");if($Y!=""){if($n["type"]=="set")$Y=implode(",",$Y);}$l=$n["default"];if(!$_POST&&$l!=""){$lb='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$lb\$~",$l,$A))$Y=idf_unescape($A[1]);elseif(preg_match("~^([-+]?[\\d.]+)$lb\$~",$l,$A))$Y=$A[1];elseif(preg_match("~^NULL$lb\$~i",$l))$r="NULL";else{$Y=$l;$r="SQL";}}input($n,$Y,$r,false,false,"label-field-$x");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'',lang(229),'\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($jl,$el['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$B=$_GET["name"];$J=$_POST;if($_POST&&!$m&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$fn=[];foreach($J["source"]as$x=>$X)$fn[$x]=$J["target"][$x];$J["target"]=$fn;}$Ya=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $B"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Zb=$J["constraint"];$b="ALTER TABLE ".table($a);$fd="$b DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($B?:'');if($J["drop"])$H=queries($fd);else{$ma=" ADD".format_foreign_key($J,$Zb);if($B=="")$H=queries($b.$ma);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Zb!=$B))$H=queries("$fd,$ma");else{$Ya=support("transaction_ddl")&&driver()->begin();$H=($Ya||idx(foreign_keys($a),$B)?queries($fd):true)&&queries($b.$ma)&&(!$Ya||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?lang(231):($B!=""?lang(232):lang(233))),$H);if($Ya)driver()->rollback();if(!$J["drop"])$m=lang(234);}$ni=false;if(!$_POST&&$B!=""){$xe=foreign_keys($a);$J=idx($xe,$B,[]);$ni=!$J;}$Th=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$Wh="^".str_replace('\{columns\}','.*',preg_quote($Th))."$";page_header(($B!=""?lang(235):lang(166)),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",'pgsql'=>"sql-createtable.html#SQL-CREATETABLE-PARMS-REFERENCES",'cockroach'=>"foreign-key",'mssql'=>"t-sql/statements/create-table-transact-sql",'oracle'=>"sqlrf/constraint.html",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($B!=""){$J["source"][]="";$J["constraint"]=$B;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Th);}echo'
<form method="post">
';$im=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$gj=null;if($J["ns"]!=""){$gj=get_schema();set_schema($J["ns"]);}$Hk=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$fn=array_keys(fields(in_array($J["table"],$Hk)?$J["table"]:reset($Hk)));$c=on('change','foreignChange');echo"<p><label>".lang(236).": ".html_select("table",$Hk,$J["table"],$c)."</label>\n";if(support("scheme")){$oi=($J["ns"]!=""?$J["ns"]:$_GET["ns"]);$ql=array_filter(adminer()->schemas(),function($L)use($oi){return!driver()->isSystem(DB,$L)||$L==$oi||$L==$_GET["ns"];});echo"<label>".lang(16).": ".html_select("ns",$ql,$oi,$c)."</label>";if($gj!==null)set_schema($gj);}elseif(JUSH!="sqlite"){$Cl=($J["db"]!=""?$J["db"]:DB);$Ac=[];foreach(adminer()->databases()as$k){if(!driver()->isSystem($k)||$k==$Cl||$k==DB)$Ac[]=$k;}echo"<label>".lang(98).": ".html_select("db",$Ac,$Cl,$c)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(237),'\'></noscript>
<table',on('change','foreignName',$Wh,$Th),'>
<thead><tr><th id="label-source">',lang(163),'<th id="label-target">',lang(164),'<tbody>
';$mg=0;foreach($J["source"]as$x=>$X){echo"<tr>","<td>".html_select("source[".(+$x)."]",[-1=>""]+$im,$X,($mg==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$x)."]",$fn,idx($J["target"],$x),"","label-target");$mg++;}echo'</table>
<p>
<label>',lang(135),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>',lang(134),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(238),'\'></noscript>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$B)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(139),$J["constraint"]!=$B&&!preg_match("($Wh)",$J["constraint"]));echo"<label>".lang(219).": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$hj="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$hj=strtoupper($Q["Engine"]);}if($_POST&&!$m){$B=trim($J["name"]);$Ha=" AS\n$J[select]";$Xg=ME."table=".url_escape($B);$vh=lang(239);$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$B&&JUSH!="sqlite"&&$V=="VIEW"&&$hj=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($B).$Ha,$Xg,$vh);else{$jn="adminer_".uniqid();drop_create("DROP $hj ".table($a),"CREATE $V ".table($B).$Ha,"DROP $V ".table($B),"CREATE $V ".table($jn).$Ha,"DROP $V ".table($jn),($_POST["drop"]?substr(ME,0,-1):$Xg),lang(240),$vh,lang(241),$a,$B);}}$ni=false;if(!$_POST&&$a!=""){$J=view($a);$ni=!$J["select"];$J["name"]=$a;$J["materialized"]=($hj!="VIEW");if(!$m)$m=adminer()->error();}page_header(($a!=""?lang(59):lang(93)),$m,["table"=>$a],h($a),$ni,doc_link(['sql'=>"create-view.html",'pgsql'=>"sql-createview.html",'cockroach'=>"create-view",'mssql'=>"t-sql/statements/create-view-transact-sql",'sqlite'=>"lang_createview.html",'oracle'=>"sqlrf/CREATE-VIEW.html",]));echo'
<form method="post">
<p>',lang(219),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],lang(157)):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$Zf=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$_m=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$m){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),lang(242));elseif(in_array($J["INTERVAL_FIELD"],$Zf)&&isset($_m[$J["STATUS"]])){$ol="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?lang(243):lang(244)),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$ol.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$ol)."\n".$_m[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$ni=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$ni=!$K;$J=reset($K);}page_header(($aa!=""?lang(245).": ".h($aa):lang(246)),$m,"#events","",$ni,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>',lang(219),'<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">',lang(247),'<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">',lang(248),'<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>',lang(249),'<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$Zf,$J["INTERVAL_FIELD"]),'<tr><th>',lang(97),'<td>',html_select("STATUS",$_m,$J["STATUS"]),'<tr><th>',lang(66),'<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",lang(250)),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ca=($_GET["name"]?:$_GET["procedure"]);$el=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$m){foreach($J["fields"]as$x=>$n){if($n["field"]=="")unset($J["fields"][$x]);}$Fi=routine($_GET["procedure"],$el);$Di=($Fi?routine_id($ca,$Fi):"");$di=routine_id($J["name"],$J);$i=create_routine($el,$J);$Xg=substr(ME,0,-1);$vh=lang(251);$o=$J["fields"];ksort($o);$o=array_values($o);$Qk=false;if(JUSH=="pgsql"&&$Fi){foreach($Fi["fields"]as$s=>$n){if($n["default"]!=""&&$o[$s]["default"]==""){$Qk=true;break;}}}if(!$_POST["drop"]&&$Di==$di&&!$Qk&&connection()->flavor!="mysql")queries_redirect($Xg,$vh,queries(substr_replace($i,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$jn="adminer_".uniqid();drop_create("DROP $el $Di",$i,"DROP $el $di",create_routine($el,["name"=>$jn]+$J),"DROP $el ".routine_id($jn,$J),$Xg,lang(252),$vh,lang(253),$ca,$J["name"]);}}$ni=false;if(!$_POST&&$ca!=""){$J=routine($_GET["procedure"],$el);$ni=!$J;$J["name"]=$ca;}$hl=strtolower($el);page_header(($ca!=""?(isset($_GET["function"])?lang(170):lang(254)).": ".h($ca):(isset($_GET["function"])?lang(255):lang(256))),$m,"#routines","",$ni,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$hl/",'pgsql'=>"sql-create$hl.html",'cockroach'=>"create-$hl",'mssql'=>"t-sql/statements/create-$hl-transact-sql",]));if(!$_POST&&$ca=="")$J["language"]="sql";$Jb=(JUSH=="sql"?flat_collations():[]);$fl=routine_languages();echo($Jb?"<datalist id='collations'>".optionlist($Jb)."</datalist>":""),'
<form method="post" id="form">
<p>',lang(219),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($fl?"<label>".lang(30).": ".html_select("language",array_keys($fl),$J["language"],on('change','routineLanguage',$fl))."</label>\n":""),'<input type=\'submit\' value=\'',lang(24),'\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$Jb,$el);if(isset($_GET["function"])){echo"<tr><td>".lang(257);edit_type("returns",(array)$J["returns"],$Jb,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($fl[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ca!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$ca)),'>
';$il=routine_options($el);if($il){$Vi=false;foreach($il
as$x=>$Bo){$l=($Bo?reset($Bo):"");$J["options"][$x]=idx($J["options"],$x,$l);if($J["options"][$x]!=$l)$Vi=true;}print_fieldset("options",lang(139),$Vi);echo"<table class='layout'>\n";foreach($il
as$x=>$Bo){$xg="label-option-$x";$sn=str_replace("_"," ",$x);$M=[];foreach($Bo
as$Y)$M[$Y]=(strpos($Y,"$sn ")===0?substr($Y,strlen($sn)+1):$Y);echo"<tr><th id='$xg'>$sn<td>".($M?html_select("options[$x]",$M,$J["options"][$x],"",$xg):"<input name='options[$x]' value='".h($J["options"][$x])."' aria-labelledby='$xg' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["sequence"])){$ea=$_GET["sequence"];$J=$_POST;if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);if($_POST["drop"])query_redirect("DROP SEQUENCE ".idf_escape($ea),$_,lang(258));elseif($ea=="")query_redirect("CREATE SEQUENCE ".idf_escape($B),$_,lang(259));elseif($ea!=$B)query_redirect("ALTER SEQUENCE ".idf_escape($ea)." RENAME TO ".idf_escape($B),$_,lang(260));else
redirect($_);}$ni=(!$_POST&&$ea!=""&&!get_val("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." AND relname = ".q($ea)));page_header(($ea!=""?lang(261).": ".h($ea):lang(262)),$m,"#sequences","",$ni,doc_link(['pgsql'=>"sql-createsequence.html",'cockroach'=>"create-sequence",]));if(!$J)$J["name"]=$ea;echo'
<form method="post">
<p><input name="name" value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ea!="")echo"<input type='submit' name='drop' value='".lang(155)."'".confirm(lang(209,$ea)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["type"])){function
enum_values($Hc){$Y="'(?:[^']|'')*'";if(!preg_match('~^AS\s+ENUM\s*\(\s*('.$Y.'(?:\s*,\s*'.$Y.')*)\s*\)$~i',$Hc,$A))return
null;preg_match_all('~'.$Y.'~',$A[1],$dh);return$dh[0];}function
add_enum_values($V,$Bi,$ai){$Hi=enum_values($Bi);$ii=enum_values($ai);if($Hi===null||$ii===null)return
null;$I=[];$s=0;foreach($ii
as$Y){if($Y===idx($Hi,$s))$s++;else$I[]="ALTER TYPE ".idf_escape($V)." ADD VALUE $Y".($s<count($Hi)?" BEFORE ".$Hi[$s]:"");}return($s==count($Hi)?$I:null);}$fa=$_GET["type"];$J=$_POST;$Rn=($fa!=""?array_search($fa,types(true)):0);$V=($Rn?type_definition(+$Rn):[]);$ti=($V["kind"]=='d'?"DOMAIN":"TYPE");if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);$Ha=trim(str_replace("\r","",$J["as"]));$fi=(preg_match('~^AS\s+(?!ENUM\b|RANGE\b|\()~i',$Ha)?"DOMAIN":"TYPE");$vh=lang(263);$b=(!$_POST["drop"]&&$fa!=""&&$fi==$ti?($Ha==$V["definition"]?[]:add_enum_values($fa,$V["definition"],$Ha)):null);if($b!==null){if($fa!=$B)$b[]="ALTER $ti ".idf_escape($fa)." RENAME TO ".idf_escape($B);if(!$b)redirect($_);$Yd=false;foreach($b
as$G){if(!queries($G)){$Yd=true;break;}}queries_redirect($_,$vh,!$Yd);}else{$jn="adminer_".uniqid();drop_create("DROP $ti ".idf_escape($fa),"CREATE $fi ".idf_escape($B)." $Ha","DROP $fi ".idf_escape($B),"CREATE $fi ".idf_escape($jn)." $Ha","DROP $fi ".idf_escape($jn),$_,lang(264),$vh,lang(265),$fa,$B);}}page_header(($fa!=""?lang(266).": ".h($fa):lang(267)),$m,"#user-types","",($Rn===false),doc_link(['pgsql'=>"sql-createtype.html",'cockroach'=>"create-type",]));if(!$J){$J["name"]=$fa;$J["as"]=($fa!=""?$V["definition"]:"AS ");}echo'
<form method="post">
<p>
',lang(219).": <input name='name' value='".h($J['name'])."' autocapitalize='off'>\n";textarea("as",$J["as"]);echo"<p><input type='submit' value='".lang(24)."'>\n";if($fa!="")echo"<input type='submit' name='drop' value='".lang(155)."'".confirm(lang(209,$fa)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$B="$_GET[name]";$J=$_POST;if($J&&!$m){$Xg=ME."table=".url_escape($a);$yh=lang(268);$wh=lang(269);$xh=lang(270);if(JUSH=="sqlite"&&!(min_version(3.53)&&($B==""||idx(driver()->checkConstraints($a),$B)!=$B))){$ma=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($Xg,($J["drop"]?$yh:($B!=""?$wh:$xh)),recreate_table($a,$a,[],[],[],"",[],"$B",$ma));}else{$b="ALTER TABLE ".table($a);$tb=" CHECK ($J[clause])";$jn="adminer_".uniqid();drop_create("$b DROP CONSTRAINT ".idf_escape($B),"$b ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$tb,"$b DROP CONSTRAINT ".idf_escape($J["name"]),"$b ADD CONSTRAINT ".idf_escape($jn).$tb,"$b DROP CONSTRAINT ".idf_escape($jn),$Xg,$yh,$wh,$xh,$B,$J["name"]);}}$ni=false;if(!$J){$xb=driver()->checkConstraints($a);$ni=($B!=""&&!$xb[$B]);$J=["name"=>($B==""?object_name("CHECK",$a,[]):($xb[$B]!=$B?$B:"")),"clause"=>$xb[$B]];}page_header(($B!=""?lang(271):lang(168)),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",'pgsql'=>"ddl-constraints.html#DDL-CONSTRAINTS-CHECK-CONSTRAINTS",'cockroach'=>"check",'mssql'=>"relational-databases/tables/create-check-constraints",'sqlite'=>"lang_createtable.html#check_constraints",]));echo'
<form method="post">
<p><label>',lang(219),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$B="$_GET[name]";$Mn=trigger_options();$J=trigger($B,$a);$ni=($B!=""&&!$J);$Th=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Th,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$m&&in_array($_POST["Timing"],$Mn["Timing"])&&in_array($_POST["Event"],$Mn["Event"])&&in_array($_POST["Type"],$Mn["Type"])){$Ii=" ON ".table($a);$fd="DROP TRIGGER ".idf_escape($B).(JUSH=="pgsql"?$Ii:"");$Xg=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($fd,$Xg,lang(272));else{if($B!="")queries($fd);queries_redirect($Xg,($B!=""?lang(273):lang(274)),queries(create_trigger($Ii,$_POST)));if($B!="")queries(create_trigger($Ii,$J+["Type"=>reset($Mn["Type"])]));}}$J=$_POST;}page_header(($B!=""?lang(275):lang(171)),$m,["table"=>$a],h($B!=""?$B:$a),$ni,doc_link(['sql'=>"create-trigger.html",'pgsql'=>"sql-createtrigger.html",'cockroach'=>"create-trigger",'mssql'=>"t-sql/statements/create-trigger-transact-sql",'sqlite'=>"lang_createtrigger.html",'oracle'=>"lnpls/CREATE-TRIGGER-statement.html",]));$Wh=strtr(preg_quote($Th),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Kn=on('change','triggerChange',"^$Wh$",$Th);$wi=on('input','triggerChange',"^$Wh$",$Th);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(276),'<td>',html_select("Timing",$Mn["Timing"],$J["Timing"],$Kn),'<tr><th>',lang(277),'<td>',html_select("Event",$Mn["Event"],$J["Event"],$Kn),(in_array("UPDATE OF",$Mn["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$wi>":""),'<tr><th>',lang(65),'<td>',html_select("Type",$Mn["Type"],$J["Type"],$Kn),'<tr><th>',lang(219),'<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($Me,array$mk,$e,$Ii){if(!$mk)return
true;if($mk==["ALL PRIVILEGES","GRANT OPTION"])return($Me=="GRANT"?queries("$Me ALL PRIVILEGES$Ii WITH GRANT OPTION"):queries("$Me ALL PRIVILEGES$Ii")&&queries("$Me GRANT OPTION$Ii"));return
queries("$Me ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$e, ",$mk).$e).$Ii);}function
queries_password($ye,$so,$Gj){remember_query(sprintf($ye,$so,"<password>"));return
connection()->query(sprintf($ye,$so,q($Gj)));}$ga=$_GET["user"];$mk=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$ec)$mk[$ec=="File access on server"?"Server Admin":$ec][$J["Privilege"]]=$J["Comment"];}unset($mk["Server Admin"]["Usage"]);foreach($mk["Tables"]as$x=>$X)unset($mk["Databases"][$x]);$ci=[];if($_POST){foreach($_POST["objects"]as$x=>$X)$ci[$X]=(array)$ci[$X]+idx($_POST["grants"],$x,[]);}$Ne=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($ga)."@".q($_GET["host"])):null);$ni=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$A)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$A[1],$dh,PREG_SET_ORDER)){foreach($dh
as$X){if($X[1]!="USAGE")$Ne["$A[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$Ne["$A[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$m){$Gi=(isset($_GET["host"])?q($ga)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Gi",ME."privileges=",lang(278));else{$hi=q($_POST["user"])."@".q($_POST["host"]);$Gj=$_POST["pass"];$mc=false;$H=true;if($Gi!=$hi){$mc=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$hi,$Gj);$H=$mc;}elseif($Gj!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$hi,$Gj);if($H){$al=[];foreach($ci
as$ti=>$Me){if(isset($_GET["grant"]))$Me=array_filter($Me);$Me=array_keys($Me);if(isset($_GET["grant"]))$al=array_diff(array_keys(array_filter($ci[$ti],'strlen')),$Me);elseif($Gi==$hi){$Ci=array_keys((array)$Ne[$ti]);$al=array_diff($Ci,$Me);$Me=array_diff($Me,$Ci);unset($Ne[$ti]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$ti,$A)&&(!grant("REVOKE",$al,$A[2]," ON $A[1] FROM $hi")||!grant("GRANT",$Me,$A[2]," ON $A[1] TO $hi"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Gi!=$hi)queries("DROP USER $Gi");elseif(!isset($_GET["grant"])){foreach($Ne
as$ti=>$al){if(preg_match('~^(.+)(\(.*\))?$~U',$ti,$A))grant("REVOKE",array_keys($al),$A[2]," ON $A[1] FROM $hi");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?lang(279):lang(280)),$H);if($mc)connection()->query("DROP USER $hi");}}page_header((isset($_GET["host"])?lang(50).": ".h("$ga@$_GET[host]"):lang(179)),$m,["privileges"=>['',lang(86)]],"",$ni,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$Ne=$ci;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$Ne[(DB==""||$Ne?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>',lang(48),'<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>',lang(50),'<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>',lang(51),'<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],lang(281),on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".lang(86);$s=0;foreach($Ne
as$ti=>$Me){echo'<th>'.($ti!="*.*"?"<input name='objects[$s]' value='".h($ti)."' size='10' autocapitalize='off'>":input_hidden("objects[$s]","*.*")."*.*");$s++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>lang(48),"Databases"=>lang(17),"Tables"=>lang(159),"Procedures"=>lang(282),]as$ec=>$Lc){foreach((array)$mk[$ec]as$lk=>$f){echo"<tr><td".($Lc?">$Lc<td":" colspan='2'").' lang="en" title="'.h($f).'">'.h($lk);$s=0;foreach($Ne
as$ti=>$Me){$B="'grants[$s][".h(strtoupper($lk))."]'";$Y=$Me[strtoupper($lk)];if($ec=="Server Admin"&&$ti!=(isset($Ne["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$B><option><option value='1'".($Y?" selected":"").">".lang(283)."<option value='0'".($Y=="0"?" selected":"").">".lang(284)."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$B value='1'".($Y?" checked":"").($lk=="All privileges"?" id='grants-$s-all'":($lk=="Grant option"?"":on('click','grantsClick',"grants-$s-all"))).">","</label>";$s++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'',lang(155),'\'',confirm(lang(209,"$ga@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$m){$ug=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$ug++;}queries_redirect(ME."processlist=",lang(285,$ug),$ug||!$_POST["kill"]);}}page_header(lang(95),$m);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$s=-1;foreach(adminer()->processList()as$s=>$J){if(!$s){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$x=>$X)echo"<th>$x".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($x),'pgsql'=>"monitoring-stats.html#PG-STAT-ACTIVITY-VIEW",'oracle'=>"refrn/V-SESSION.html",]);echo"<tbody>\n";}$wf=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$wf],0,"","","","process-$s"):"");foreach($J
as$x=>$X)echo"<td".($x==$wf?" id='process-$s'":"").">".($X!=""&&((JUSH=="sql"&&$x=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$x=="query")||(JUSH=="oracle"&&$x=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.lang(286).'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($s+1)."/".lang(287,max_connections()),"<p><input type='submit' value='".lang(288)."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$w=indexes($a);$o=fields($a);$xe=column_foreign_keys($a);$Ai=$T["Oid"];$cl=[];$e=[];$ul=[];$Xi=[];$nn=null;foreach($o
as$x=>$n){$B=adminer()->fieldName($n);$Vh=html_entity_decode(strip_tags($B),ENT_QUOTES);if(isset($n["privileges"]["select"])&&$B!=""){$e[$x]=$Vh;if(is_shortable($n))$nn=adminer()->selectLengthProcess();}if(isset($n["privileges"]["where"])&&$B!="")$ul[$x]=$Vh;if(isset($n["privileges"]["order"])&&$B!="")$Xi[$x]=$Vh;$cl+=$n["privileges"];}list($M,$Pe)=adminer()->selectColumnsProcess($e,$w);$M=array_unique($M);$Pe=array_unique($Pe);$gg=count($Pe)<count($M);$Z=adminer()->selectSearchProcess($o,$w,$T);$C=adminer()->selectOrderProcess($o,$w);if($gg){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$z=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$ao=>$J){$Gb=bracket_escape(key($J),true);$Ha=convert_field($o[$Gb]);$M=[$Ha?:idf_escape($Gb)];$Z[]=where_check(bracket_escape($ao,true),$o);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$hk=$do=[];foreach($w
as$v){if($v["type"]=="PRIMARY"){$hk=array_flip($v["columns"]);$do=($M?$hk:[]);foreach($do
as$x=>$X){if(in_array(idf_escape($x),$M))unset($do[$x]);}break;}}if($Ai&&!$hk){$hk=$do=[$Ai=>0];$w[]=["type"=>"PRIMARY","columns"=>[$Ai]];}if($_POST&&!$m){$No=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$xb=[];foreach($_POST["check"]as$tb)$xb[]=where_check($tb,$o);$No[]="((".implode(") OR (",$xb)."))";}$Po=$No;$No=($No?"\nWHERE ".implode(" AND ",$No):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$Al=($M?:["*"]);$hc=convert_fields($e,$o,$M);if($hc)$Al[]=substr($hc,2);$G="";if(is_array($_POST["check"])&&!$hk){$De=implode(", ",$Al)."\nFROM ".table($a);$Re=($Pe&&$gg?"\nGROUP BY ".implode(", ",$Pe):"").($C?"\nORDER BY ".implode(", ",$C):"");$Xn=[];foreach($_POST["check"]as$X)$Xn[]="(SELECT".limit($De,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o).$Re,1).")";$G=implode(" UNION ALL ",$Xn);}adminer()->dumpData($a,"table",$G,$Al,$Po,($gg?$Pe:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$xe)){if($_POST["save"]||$_POST["delete"]){$H=true;$ta=0;$Ya=false;$O=[];if(!$_POST["delete"]){foreach($o
as$B=>$X){$u=bracket_escape($B);if(isset($_POST["fields"][$u])||$_FILES["fields-$u"]){$X=process_input($o[$B]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($B)]=($X!==false?$X:idf_escape($B));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($hk&&is_array($_POST["check"]))||$gg){$H=($_POST["delete"]?driver()->delete($a,$No):($_POST["clone"]?queries("INSERT $G$No".driver()->insertReturning($a)):driver()->update($a,$O,$No)));$ta=connection()->affected_rows;if(is_object($H))$ta+=$H->num_rows;}else{$Ya=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Mo="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o);$H=($_POST["delete"]?driver()->delete($a,$Mo,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Mo)):driver()->update($a,$O,$Mo,1)));if(!$H)break;$ta+=connection()->affected_rows;}if($Ya&&$H&&!driver()->commit())$H=false;}}$vh=lang(181,$ta);if($_POST["clone"]&&$H&&$ta==1){$Hg=last_id($H);if($Hg)$vh=lang(202," $Hg");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$vh,$H);if($Ya)driver()->rollback();if(!$_POST["delete"]){$Xj=(array)$_POST["fields"];edit_form($a,array_intersect_key($o,$Xj),$Xj,!$_POST["clone"],$m);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$ta=0;$Ya=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$ao=>$J){$O=[];foreach($J
as$x=>$X){$x=bracket_escape($x,true);$O[idf_escape($x)]=(preg_match('~char|text|string~',$o[$x]["type"])||$X!=""?adminer()->processInput($o[$x],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($ao,true),$o),($gg||$hk?0:1)," ");if(!$H)break;$ta+=connection()->affected_rows;}if($Ya)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang(181,$ta),$H);if($Ya)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$he=get_file("csv_file",true);if(!is_string($he))$m=upload_error($he);elseif(!preg_match('~~u',$he))$m=lang(289);else{$Kb=array_keys($o);$Gl=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$qc=parse_csv($he,$Gl);$ta=count($qc);driver()->begin();$K=[];foreach($qc
as$x=>$Bo){if(!$x&&(driver()->primary!=""||!array_diff($Bo,$Kb))){$Kb=$Bo;$ta--;}else{$O=[];foreach($Bo
as$s=>$Gb){$n=idx($o,$Kb[$s],["null"=>true]);$O[idf_escape($Kb[$s])]=($Gb==""&&$n["null"]?"NULL":q(csv_value($Gb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$hk));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(290,$ta),$H);driver()->rollback();}}}}$Tm=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(69).": $Tm",$m,[],"",(!$o&&support("table")),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($cl["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$A)?$A[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$e&&support("table"))echo"<p class='error'>".lang(291)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$e);adminer()->selectSearchPrint($Z,$ul,$w,$T);adminer()->selectOrderPrint($C,$Xi,$w);adminer()->selectLimitPrint($z);if($nn!==null)adminer()->selectLengthPrint($nn);adminer()->selectActionPrint($w);$nm=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$nm[]=$X["val"];}$sm=($nm&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$nm]),$_SESSION["token"]):"");echo($sm?input_hidden("sql_sig",$sm):""),"</form>\n";if($sm&&$_GET["sql_sig"]!==$sm){echo"<p class='error'>".lang(128).' '.lang(129)."\n";page_footer();exit;}$D=$_GET["page"];$_e=null;if($D=="last"){$_e=get_val(count_rows($a,$Z,$gg,$Pe));$D=floor(max(0,intval($_e)-1)/$z);}$_l=$M;$Qe=$Pe;if(!$_l){$_l[]="*";$hc=convert_fields($e,$o,$M);if($hc)$_l[]=substr($hc,2);}foreach($M
as$x=>$X){$n=$o[idf_unescape($X)];if($n&&($Ha=convert_field($n)))$_l[$x]="$Ha AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$x=>$X){if(isset($_l[$x])&&$X["fun"])$_l[$x].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$gg&&$do){foreach($do
as$x=>$X){$_l[]=idf_escape($x);if($Qe)$Qe[]=idf_escape($x);}}$H=driver()->select($a,$_l,$Z,$Qe,$C,$z,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:lang(33))."\n";else{$ud=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$df=($z&&(support("cursor")?$_GET["next"]!="":count($K)>=$z));if(is_ajax()&&$df)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$mh=max_input_vars(count($K[0])+1,20);echo($mh&&count($K)>$mh?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($jo).">\n";if($_GET["page"]!="last"&&$z&&$Pe&&$gg&&JUSH=="sql")$_e=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".lang(22)."\n";else{$Ua=adminer()->backwardKeys($a,$Tm);$Xk=[];reset($M);foreach($K[0]as$x=>$X){if(!isset($do[$x])){$X=idx($_GET["columns"],key($M))?:[];$Xk[$x]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$x)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$Pe&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(292)."'".on('click','formCheck','^check').">");$Xh=[];$Ek=1;foreach($Xk
as$x=>$X){$n=$o[$X["col"]];$B=($n?adminer()->fieldName($n,$Ek):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($x)));if($B!=""){$Ek++;$Xh[$x]=$B;$d=idf_escape($x);$tf=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($x);$Lc="&desc[0]=1";$fm=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$hm=($fm==$d||$fm==$x);echo"<th id='th[".h(bracket_escape($x))."]'".($hm?" aria-sort='".($fm==$C[0]?"ascending":"descending")."'":"").">";$Ie=apply_sql_function(h($X["fun"]),$B);$gm=isset($n["privileges"]["order"])||$X["fun"];echo($gm?"<a href='".h($tf.($hm&&$fm==$C[0]?$Lc:''))."'>$Ie</a>":$Ie),doc_link([JUSH=>idx($n,"doc")]);$uh=($gm?"<a href='".h($tf.$Lc)."' title='".lang(74)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($n["privileges"]["where"]))$uh
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$x)."> =</a>";echo($uh?"<span class='column'>$uh</span>":"");}}$Og=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$x=>$X)$Og[$x]=max($Og[$x],min(40,utf8_length((string)$X)));}}$of=[];$nf=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$Gb=$X["col"];$tl=$X["val"];if(!is_array($tl)&&($tl!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Qg=strtr(preg_quote($tl),["%"=>".*?","_"=>"."]);$Mj=["LIKE %%"=>$Qg,"ILIKE %%"=>$Qg,"REGEXP"=>$tl]+(JUSH=="pgsql"?["~"=>$tl,"~*"=>$tl]:[])+($Gb!=""?[]:["="=>'^'.preg_quote($tl).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$tl)))).')\z',"LIKE"=>"^$Qg\\z","ILIKE"=>"^$Qg\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($tl).'(?=,|\z)',]);foreach(($Gb!=""?[$Gb=>$o[$Gb]]:$o)as$B=>$n){if($Gb!=""||is_searchable($n,$X)){$Mi=$X["op"]?:(!preg_match('~'.text_type().'~',$n["type"])?"IN":(preg_match('~%~',$tl)?"LIKE":"LIKE %%"));if(isset($Mj[$Mi])){$_b=preg_match('~^ILIKE|\*$~',$Mi)||($Mi!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$of[$B][]="(?".($_b?"i":"").":$Mj[$Mi])";}elseif($Mi=="IS NULL"&&$Gb=="")$nf[$B]=true;}}}}echo($Ua?"<th>".lang(293):"")."<tbody>\n";$mn=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$xe)as$Qh=>$J){$Zn=unique_array($K[$Qh],$w);$bf=($Zn||$gg);if(!$Zn){$Zn=[];foreach($K[$Qh]as$x=>$X){if(!in_array(idx(idx($Xk,$x,[]),"fun"),driver()->grouping))$Zn[$x]=$X;}}$ao="";$s=0;foreach($Zn
as$x=>$X){$Wk=idx($Xk,$x,[]);if($M&&$Wk&&!isset($o[$Wk["col"]]))continue;$Ie=idx($Wk,"fun","");$Gb=($Ie?$Wk["col"]:$x);$n=(array)$o[$Gb];$fg=is_blob($n);if(!$Ie&&strlen($X)>64&&driver()->md5(idf_escape($Gb),$n)){$Ie="md5";$X=md5($fg?(string)driver()->value($X,$n):$X);}if($Ie){$ao
.="&fun[$s]=".url_escape($Ie)."&col[$s]=".url_escape($Gb).($X!==null?"&val[$s]=".url_escape($X===false?"f":$X):"");$s++;}else$ao
.="&".($X!==null?"where[".url_escape(bracket_escape($Gb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($Gb));}$u=bracket_escape($ao);$yg=function($x)use($u){$t="val[$u][".bracket_escape($x)."]";return(preg_match('~\s~',$t)?"":h($t));};$zg=array_filter(array_map($yg,($bf?array_keys(array_intersect_key($Zn,$Xh)):[])));if(!$zg&&$Xh)$zg=array_filter([$yg(key($Xh))]);$zg=implode(" ",$zg);echo"<tr>".(!$Pe&&$M?"":"<td class='hover check sticky'>".($gg||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$ao)."' class='edit'".($zg?" id='edit-$Qh' aria-labelledby='edit-$Qh $zg'":"").">".lang(294)."</a> ").checkbox("check[]",substr($ao,1),in_array(substr($ao,1),(array)$_POST["check"]),"","","",$zg));foreach($J
as$x=>$X){if(isset($Xh[$x])){$Ie=$Xk[$x]["fun"];$Gb=$Xk[$x]["col"];$n=(array)$o[$x];if($X!=""&&(!isset($ud[$x])||$ud[$x]!=""))$ud[$x]=(is_mail($X)?$Xh[$x]:"");$_="";if(is_blob($n)&&$X!="")$_=ME.'download='.url_escape($a).'&field='.url_escape($x).$ao;if(!$_&&$X!==null){foreach((array)$xe[$x]as$q){if(count($xe[$x])==1||end($q["source"])==$x){$_="";foreach($q["source"]as$s=>$im)$_
.=where_link($s,$q["target"][$s],$K[$Qh][$im]);$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):ME).'select='.url_escape($q["table"]).$_;if($q["ns"]!="")$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),$_);if(count($q["source"])==1)break;}}}if($Ie=="count"&&$Gb==""){$_=ME."select=".url_escape($a);$s=0;foreach((array)$_GET["where"]as$wo){if(!array_key_exists($wo["col"],$Zn))$_
.=where_link($s++,$wo["col"],$wo["val"],$wo["op"]);}foreach($Zn
as$qg=>$wo){if(idx(idx($Xk,$qg,[]),"fun")){$_="";break;}$_
.=where_link($s++,$qg,$wo);}}$uf=select_value($X,$_,$n,$nn,($Ie?[]:idx($of,$x,[])));if($X===null&&!$Ie&&isset($nf[$x]))$uf="<mark>$uf</mark>";$u=bracket_escape($ao);$t=h("val[$u][".bracket_escape($x)."]");$Zj=idx(idx($_POST["val"],$u),bracket_escape($x));$go=idx($n["privileges"],"update")&&!is_identity_always($n);$pd=$K[$Qh][$x];$qd=!is_array($J[$x])&&!is_blob($n)&&is_utf8($pd)&&!$Ie&&!$n["generated"]&&$go;$V=($Ie=="min"||$Ie=="max"?$o[$Gb]["type"]:$n["type"]);$ln=preg_match('~text|json|lob~',$V);$hg=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$Ie);echo"<td id='$t'".($hg&&($X===null||is_numeric(strip_tags($uf))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$qd&&$pd!==null)||$Zj!==null){$Xe=h($Zj!==null?$Zj:$pd);echo">".($ln?"<textarea name='$t' cols='30' rows='".(substr_count($pd,"\n")+1)."'>\n$Xe</textarea>":"<input name='$t' value='$Xe' size='$Og[$x]'>");}else{$Zg=(strpos($uf,"<i>…</i>")!==false);if($Zg&&!$Ie&&$n&&$X===$pd)$uf=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($mn,'\\$')."'".on('click','selectLoadText').">…</a>",$uf);$od=adminer()->editVal($pd,$n);echo($go?" data-text='".($Zg?2:($ln?1:0))."'".($qd?"":" data-warning='".lang(295)."'").($qd&&!$Zg&&html_entity_decode(strip_tags($uf),ENT_QUOTES,"UTF-8")!==$od?" data-value='".h($od)."'":""):"").">$uf";}}}if($Ua)echo"<td>";adminer()->backwardKeysPrint($Ua,$K[$Qh]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$sa=get_settings("adminer_import");if($K||$D||$df){$Md=true;if($_GET["page"]!="last"){if(!$z||(count($K)<$z&&($K||!$D)))$_e=($D?$D*$z:0)+count($K);elseif(JUSH!="sql"||!$gg){$_e=($gg?null:found_rows($T,$Z));$Md=!driver()->hasEstimatedRows();if($_e===null||(!$Md&&$_e<max(1e4,2*($D+1)*$z))){$_e=first(slow_query(count_rows($a,$Z,$gg,$Pe)));$Md=true;}}}if(!support("cursor"))$df=(($_e===false?count($K)+1:$_e-$D*$z)>$z);$rj=($z&&($df||$D));if($rj)echo($df?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(296)).'>'.lang(297).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($rj){$kh=($_e===false?$D+($K?(count($K)>=$z?2:1):0):floor(($_e-1)/$z));echo"<fieldset><legend>".lang(298)."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($s=max(1,$D-4);$s<min($kh,$D+5);$s++)echo
pagination($s,$D);if($kh>0)echo($D+5<$kh?" …":""),($Md&&$_e!==false?pagination($kh,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$kh'>".lang(299)."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($df?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(300)."</legend>";$Tc=($Md?"":"~ ").$_e;$xg=($_e!==false?($Md?"":"~ ").lang(184,$_e):"");echo
checkbox("all",1,0,$xg,on('click','countRows',$Tc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(185)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(301),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(154),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(286)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$ye=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$d){if($d["fun"]||($d["col"]!=""&&!isset($o[$d["col"]]))){unset($ye['sql']);break;}}if($ye){print_fieldset("export",lang(91)." <span id='selected2'></span>");$mj=adminer()->dumpOutput();echo($mj?html_select("output",$mj,$sa["output"])." ":""),html_select("format",$ye,$sa["format"])," <input type='submit' name='export' value='".lang(91)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($ud,'strlen'),$e);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(90)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($jo?input_hidden(ini_get("session.upload_progress.name"),$jo):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$sa["format"])." <input type='submit' name='import' value='".lang(90)."'>".($jo?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$Pe&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?lang(97):lang(96));$Co=($Q?adminer()->showStatus():adminer()->showVariables());if(!$Co)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($Co
as$J){echo"<tr>";$x=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($x)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$Hm=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$B=>$T){json_row("Comment-$B",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$x)json_row("$x-$B",h($T[$x]));foreach(array_keys($Hm+["Auto_increment"=>0,"Rows"=>0])as$x){if(array_key_exists($x,$T))json_row("$x-$B",format_status($T,$x));if($T[$x]!=""&&isset($Hm[$x]))$Hm[$x]+=($T["Engine"]!="InnoDB"||$x!="Data_free"?$T[$x]:0);}}}if(function_exists('Adminer\db_status'))$Hm=db_status();foreach($Hm
as$x=>$X)json_row("sum-$x",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$k=>$X){json_row("tables-$k",format_number($X));json_row("size-$k",db_size($k));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$rh=ME.(isset($_GET["select"])?"select=&":"");$dn=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($dn&&!$m&&!$_POST["search"]){$H=true;$vh="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$vh=lang(302);}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$vh=lang(303);}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$vh=lang(304);}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$vh=lang(305);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$vh
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$vh
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$vh=lang(306);}elseif(!$_POST["tables"])$vh=lang(19);elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$vh
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$vh,$H);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$m,true);if(adminer()->homepage()){if($_GET["ns"]!==""){if(support("scheme")&&support("comment")){$f=schema_comment($_GET["ns"]);if($f!="")echo"<p class='nowrap'>".lang(66).": ".adminer()->commentValue('SCHEMA',$f)."\n";}$C=$_GET["order"];$Fe=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(307)."</h3>\n";$cn=($Fe?table_status():tables_list());$le=$_GET["filter"];if($le!=""){foreach($cn
as$S=>$Q){if(stripos("$S",$le)===false)unset($cn[$S]);}}if(!$cn)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$Mi=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Mi);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$le)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$m&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Mi);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(178).'"'.on('click','formCheck','^(tables|views)\[').'>';$e=["Name"=>(support("table")||support("indexes")?[lang(159),"table",lang(58)]:[lang(159)]),"Engine"=>[lang(308).doc_link(['sql'=>'storage-engines.html'])],];$Jb=collations();if($Jb)$e["Collation"]=[lang(150).doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$e["Data_length"]=[lang(309).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT','oracle'=>'refrn/ALL_TABLES.html']),"create",lang(60),];if(support("indexes"))$e["Index_length"]=[lang(310).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT']),"indexes",lang(162),];$e["Data_free"]=[lang(311).doc_link(['sql'=>'show-table-status.html']),"edit",lang(61)];if(function_exists('Adminer\alter_table'))$e["Auto_increment"]=[lang(67).doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",lang(60),];$e["Rows"]=[lang(312).doc_link(['sql'=>'show-table-status.html','pgsql'=>'catalog-pg-class.html#CATALOG-PG-CLASS','oracle'=>'refrn/ALL_TABLES.html']),"select",lang(57),];if(support("comment"))$e["Comment"]=[lang(66).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-info.html#FUNCTIONS-INFO-COMMENT-TABLE','cockroach'=>'comment-on']),];$e=adminer()->tablesColumns($e);$Sh=$e["Name"];unset($e["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($rh,0,-1))."\">$Sh[0]</a>";$Ia=['Engine','Collation','Comment'];foreach($e
as$x=>$d)echo"<th".($C==$x?" aria-sort='".(in_array($x,$Ia)?"ascending":"descending")."'":"")."><a href='".h($rh)."order=$x'>$d[0]</a>";echo"<tbody>\n";if($C){uasort($cn,function($ia,$Ra)use($C,$Ia){$I=($ia[$C]<$Ra[$C]?-1:($ia[$C]>$Ra[$C]?1:0));return(in_array($C,$Ia)?$I:-$I);});}$U=0;$Hm=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$s=0;foreach($cn
as$B=>$Q){$Fo=($Fe?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($Fe?$Q:['Engine'=>$Q]);$t="table-".($s++);echo'<tr><td class="hover">'.checkbox(($Fo?"views[]":"tables[]"),$B,in_array("$B",$dn,true),"","","",$t),'<th class="sticky">'.($Sh[1]?"<a href='".h(ME."$Sh[1]=").url_escape($B)."' title='$Sh[2]' id='$t'>".h($B).'</a>':h($B));if($Fo&&!preg_match('~materialized~i',$Q['Engine'])){$sn=lang(158);echo'<td colspan="'.(count($e)-($e["Rows"]?1:0)-($e["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($B)."' title='".lang(59)."'>$sn</a>":$sn);if($e["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($B)."' title='".lang(57)."'>?</a>";if($e["Comment"])echo'<td>'.h($Q['Comment']);}else{if($Fe){foreach(array_keys($Hm)as$x)$Hm[$x]+=($Q["Engine"]!="InnoDB"||$x!="Data_free"?idx($Q,$x):0);}foreach($e
as$x=>$d){$t=" id='$x-".h($B)."'";echo($d[1]?"<td align='right'>".($x=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$d[1]=").url_escape($B)."'$t title='$d[2]'>".format_status($Q,$x)."</a>":"<td$t>".h(idx($Q,$x,'?')).($x=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(287,count($cn)),($e["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($e["Collation"]?"<td>".h(db_collation(DB,$Jb)):'');if($Fe&&function_exists('Adminer\db_status'))$Hm=db_status();foreach($Hm
as$x=>$Gm)echo($e[$x]?"<td align='right' id='sum-$x'>".($Fe?adminer()->formatSizeValue($Gm):""):"");echo"\n","</table>\n",($Fe?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$yo="<input type='submit' value='".lang(313)."'".on_help("VACUUM")."> ";$Ri="<input type='submit' name='optimize' value='".lang(314)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$jk=(JUSH=="sqlite"?$yo."<input type='submit' name='check' value='".lang(315)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$yo.$Ri:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(315)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(316)."'".on_help("ANALYZE TABLE")."> ".$Ri."<input type='submit' name='check' value='".lang(315)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(317)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(318)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(155)."'".confirm().on_help("DROP TABLE").">":"");echo($jk?"<div class='footer'><div>\n<fieldset><legend>".lang(154)." <span id='selected'></span></legend><div>$jk\n</div></fieldset>\n":"");$j=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($j)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(319)." <span id='selected3'></span></legend><div>";$k=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($j?html_select("target",$j,$k):'<input name="target" value="'.h($k).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(141)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(320)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(92)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(93)."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".lang(87)."</h3>\n";$kl=routines();if($kl){echo"<table class='odds'>\n",'<thead><tr><th>'.lang(219).'<th>'.lang(65).'<th>'.lang(257)."<td class='hover'><tbody>\n";foreach($kl
as$s=>$J){$t="routine-$s";$B=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$t'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$B).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?lang(169):lang(229)).'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$B).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165)."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.lang(256).'</a>':'').'<a href="'.h(ME).'function=">'.lang(255)."</a>\n","</div>\n";}if(support("sequence")){echo"<div>\n","<h3 id='sequences'>".lang(88)."</h3>\n";$Kl=get_vals("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." ORDER BY relname");if($Kl){echo"<table class='odds'>\n","<thead><tr><th>".lang(219)."<tbody>\n";foreach($Kl
as$X)echo"<tr><th><a href='".h(ME)."sequence=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."sequence='>".lang(262)."</a>\n","</div>\n";}if(support("type")){echo"<div>\n","<h3 id='user-types'>".lang(0)."</h3>\n";$uo=types();if($uo){echo"<table class='odds'>\n","<thead><tr><th>".lang(219)."<tbody>\n";foreach($uo
as$X)echo"<tr><th><a href='".h(ME)."type=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."type='>".lang(267)."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".lang(89)."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".lang(219)."<th>".lang(321)."<th>".lang(247)."<th>".lang(248)."<td class='hover'><tbody>\n";foreach($K
as$s=>$J){$t="event-$s";echo"<tr>","<th id='$t'>".h($J["Name"]),"<td>".($J["Execute at"]?lang(322)."<td>".h($J["Execute at"]):lang(249)." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$t-alter' aria-labelledby='$t-alter $t'>".lang(165).'</a>';}echo"</table>\n";$Jd=get_val("SELECT @@event_scheduler");if($Jd&&$Jd!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($Jd)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.lang(246)."</a>\n","</div>\n";}}elseif(support("extension")){$Vd=get_rows("SELECT e.extname, e.extversion, n.nspname, obj_description(e.oid, 'pg_extension') AS comment
FROM pg_extension e
JOIN pg_namespace n ON n.oid = e.extnamespace
ORDER BY e.extname");if($Vd){echo"<div>\n","<h3 id='extensions'>".lang(94)."</h3>\n","<table class='odds'>\n","<thead><tr><th>".lang(219)."<th>".lang(323)."<th>".lang(16)."<th>".lang(66)."<tbody>\n";foreach($Vd
as$J)echo"<tr><th><code class='jush-pgsqlext'>".h($J["extname"])."</code>","<td>".h($J["extversion"]),"<td><a href='".h(substr(ME,0,-1).url_escape($J["nspname"]))."'>".h($J["nspname"])."</a>","<td>".h($J["comment"]),"\n";echo"</table>\n","</div>\n";}}}}page_footer();