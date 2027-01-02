<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.5
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.5";error_reporting(24575);set_error_handler(function($Dd,$Hd){return!!preg_match('~^Undefined (array key|offset|index)~',$Hd);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$fo=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($fo)$$X=$fo;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($h=null){return($h?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$oc=adminer()->credentials();$I=Driver::connect($oc[0],$oc[1],$oc[2]);return(is_object($I)?$I:null);}function
idf_unescape($u){if(!preg_match('~^[`\'"[]~',$u))return$u;$Gg=substr($u,-1);return
str_replace($Gg.$Gg,$Gg,substr($u,1,-1));}function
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
true;$V=$n["type"];$wl=$X["val"];$Za='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Za~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$ti="CAST(NULL AS $V)";if(driver()->convertSearch($ti,$X,$n)==$ti){if($X["op"]=="SQL")return
false;static$yl=[];$G="SELECT ".adminer()->selectSearchCondition($ti,$X["op"]?:"IN",$wl);if(!isset($yl[$G]))$yl[$G]=!!connection()->query($G);return$yl[$G];}}if(preg_match(number_type(),$V)){$vi='-?\d+(\.\d+)?';$Mh='';if(preg_match('~IN$~',$X["op"])){$wl=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$wl);$Mh="( *, *$vi)*";}elseif($X["op"]=="BETWEEN")$Mh="\\s+AND\\s+$vi";return
preg_match('~^'.$vi.$Mh.'$~i',$wl);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$wl);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$wl);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$wl);return
true;}function
bracket_escape($u,$Sa=false){static$Fn=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($u,($Sa?array_flip($Fn):$Fn));}function
url_escape($R){static$Fn=[];if(!$Fn){$Fn=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$qb)$Fn[$qb]=sprintf('%%%02X',ord($qb));for($s=0;$s<256;$s++){if($s<32||$s>126)$Fn[chr($s)]=sprintf('%%%02X',$s);}}return
strtr((string)$R,$Fn);}function
min_version($Ho,$ch="",$h=null){$h=connection($h);$Vl=$h->server_info;if($ch&&preg_match('~([\d.]+)-MariaDB~',$Vl,$A)){$Vl=$A[1];$Ho=$ch;}return$Ho&&version_compare($Vl,$Ho)>=0;}function
charset(Db$g){return(min_version("5.5.3",0,$g)?"utf8mb4":"utf8");}function
ini_set($Vi,$Y){return(function_exists('ini_set')?\ini_set($Vi,$Y):false);}function
ini_bool($Tf){$X=ini_get($Tf);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($Tf){$X=ini_get($Tf);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($J,$nj){$gh=(int)ini_get("max_input_vars");return($gh?(int)floor(($gh-$nj)/$J):0);}function
max_input_vars_error(){$Tf="max_input_vars";return
lang(1,"<b>$Tf = ".ini_get($Tf)."</b>");}function
sid(){static$I;if($I===null)$I=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$I;}function
set_password($Go,$N,$W,$E){if(is_string($E)&&!$_COOKIE["adminer_key"]){$xj=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$xj["lifetime"]);}$_SESSION["pwds"][$Go][$N][$W]=(is_string($E)?[encrypt_string($E,$_COOKIE["adminer_key"])]:$E);}function
get_password(){$I=get_session("pwds");if(is_array($I))$I=($_COOKIE["adminer_key"]?decrypt_string($I[0],$_COOKIE["adminer_key"]):false);return$I;}function
get_val($G,$n=0,$Vb=null){$Vb=connection($Vb);$H=$Vb->query($G);if(!is_object($H))return
false;$J=$H->fetch_row();return($J?$J[$n]:false);}function
get_vals($G,$d=0){$I=[];$H=connection()->query($G);if(is_object($H)){while($J=$H->fetch_row())$I[]=$J[$d];}return$I;}function
get_key_vals($G,$h=null,$Zl=true){$h=connection($h);$I=[];$H=$h->query($G);if(is_object($H)){while($J=$H->fetch_row()){if($Zl)$I[$J[0]]=$J[1];else$I[]=$J[0];}}return$I;}function
get_rows($G,$h=null,$m="<p class='error'>"){$Vb=connection($h);$I=[];$H=$Vb->query($G);if(is_object($H)){while($J=$H->fetch_assoc())$I[]=$J;}elseif(!$H&&!$h&&$m&&(defined('Adminer\PAGE_HEADER')||$m=="-- "))echo$m.adminer()->error()."\n";return$I;}function
unique_array($J,array$w){foreach($w
as$v){if(preg_match("~^(PRIMARY|UNIQUE)$~",$v["type"])&&!$v["partial"]&&!$v["invalid"]){$I=[];foreach($v["columns"]as$x){if(!isset($J[$x]))continue
2;$I[$x]=$J[$x];}return$I;}}}function
where_function($Je,$d,array$n){if($Je=="md5")return
driver()->md5($d,$n)?:$d;return(in_array($Je,driver()->functions)||in_array($Je,driver()->grouping)?apply_sql_function($Je,$d):$d);}function
where(array$Z,array$o=[]){$I=[];foreach((array)$Z["where"]as$x=>$X){$x=bracket_escape($x,true);$d=idf_escape($x);$n=idx($o,$x,[]);$ge=$n["type"];$gg=$n&&(is_blob($n)||preg_match('~binary~',$ge));$I[]=$d.($gg&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$ge=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$n["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$ge)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&!preg_match('~datetime|^timestamp$~',$ge)?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($n,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$ge)&&preg_match("~[^ -@]~",$X))$I[]="$d = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$x)$I[]=idf_escape($x)." IS NULL";foreach((array)$Z["col"]as$s=>$Gb){$X=idx($Z["val"],$s);$I[]=where_function(idx($Z["fun"],$s),idf_escape($Gb),idx($o,$Gb,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$I);}function
where_columns(array$o){$I=[];foreach((array)$_GET["null"]as$x)$I[$x]=true;foreach(array_keys((array)$_GET["where"])as$x)$I[bracket_escape($x,true)]=true;foreach((array)$_GET["col"]as$Gb)$I[$Gb]=true;return
array_intersect_key($I,$o);}function
where_check($X,array$o=[]){parse_str($X,$tb);return
where($tb,$o);}function
where_link($s,$d,$Y,$Si="="){$Pi=($Y!==null?$Si:"IS NULL");return"&where[$s][col]=".url_escape($d).($Pi!=first(adminer()->operators())?"&where[$s][op]=".url_escape($Pi):"")."&where[$s][val]=".url_escape($Y);}function
convert_fields(array$e,array$o,array$M=[]){$I="";foreach($e
as$x=>$X){if($M&&!in_array(idf_escape($x),$M))continue;$Ha=convert_field($o[$x]);if($Ha)$I
.=", $Ha AS ".idf_escape($x);}return$I;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($B,$Y,$Qg=2592000){header("Set-Cookie: $B=".rawurlencode($Y).($Qg?"; expires=".gmdate("D, d M Y H:i:s",time()+$Qg)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($B=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($m){return(ini_bool("html_errors")?html_entity_decode(strip_tags($m)):$m);}function
php_errors($kb){$Gd=[];set_error_handler(function($Dd,$m)use(&$Gd){$Gd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($m));return
true;},E_WARNING|E_NOTICE);$kb();restore_error_handler();return$Gd;}function
get_url($oo,$ec){$Gd=php_errors(function()use($oo,$ec,&$I,&$jf){$http_response_header=null;$I=file_get_contents($oo,false,$ec);$jf=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$I,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($jf,0,''),$A)?$A[1]:''),(array)$jf,($I===false?implode("\n",$Gd):''),];}function
json_decode_exact($og){$og=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$og);$og=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$og);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$og));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$se=0){$og=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$se));$og=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$og);return
str_replace(["\2","\3"],['\\\\','\\"'],$og);}function
get_settings($ic){parse_str($_COOKIE[$ic],$am);return$am;}function
get_setting($x,$ic="adminer_settings",$l=null){return
idx(get_settings($ic),$x,$l);}function
save_settings(array$am,$ic="adminer_settings"){$Y=http_build_query($am+get_settings($ic));cookie($ic,$Y);$_COOKIE[$ic]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($ve=false){$ro=ini_bool("session.use_cookies");if(!$ro||$ve){session_write_close();if($ro&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($x){return$_SESSION[$x][DRIVER][SERVER][$_GET["username"]];}function
set_session($x,$X){$_SESSION[$x][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($Go,$N,$W,$k=null){$no=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($k!==null?"db|":"").($Go=='mssql'||$Go=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$no,$A);return"$A[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($Go!="server"||$N!=""?url_escape($Go)."=".url_escape($N)."&":"")."username=".url_escape($W).($k!=""?"&db=".url_escape($k):"").($A[2]?"&$A[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($Yg,$wh=null,$Q=303){if($wh!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($Yg!==null?$Yg:$_SERVER["REQUEST_URI"]))][]=$wh;}if($Yg!==null){if($Yg=="")$Yg=".";header("Location: $Yg",true,$Q);exit;}}function
query_redirect($G,$Yg,$wh,$Ik=true,$Od=true,$Zd=false,$sn=""){if($Od){$P=microtime(true);$Zd=!connection()->query($G);$sn=format_time($P);}$pm=($G?adminer()->messageQuery($G,$sn,$Zd):"");if($Zd){adminer()->error
.=adminer()->error().$pm.script("messagesPrint();")."<br>";return
false;}if($Ik)redirect($Yg,$wh.$pm);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($G){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$G:(preg_match('~;$~',$G)?"DELIMITER ;;\n$G;\nDELIMITER ":$G).";");}function
queries($G){remember_query($G);return
connection()->query($G);}function
apply_queries($G,array$U,$Id='Adminer\table'){foreach($U
as$S){if(!queries("$G ".$Id($S)))return
false;}return
true;}function
queries_redirect($Yg,$wh,$Ik){$xk=implode("\n",Queries::$queries);$sn=format_time(Queries::$start);return
query_redirect($xk,$Yg,$wh,$Ik,false,!$Ik,$sn);}function
format_time($P){return
lang(2,max(0,microtime(true)-$P));}function
relative_uri($no=''){return
preg_replace_callback('~^[^?]*~',function($A){return
str_replace(":","%3A",$A[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($no?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($vj=""){return
substr(preg_replace("~(?<=[?&])($vj".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($B,$Cc=false){$ie=$_FILES[$B];if(!$ie)return
null;foreach($ie
as$x=>$X)$ie[$x]=(array)$X;$I=[];foreach($ie["error"]as$x=>$m){if($m)return$m;$p=$ie["name"][$x];$_n=$ie["tmp_name"][$x];$cc=file_get_contents($Cc&&preg_match('~\.gz$~',$p)?"compress.zlib://$_n":$_n);if($Cc){$P=substr($cc,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$P))$cc=iconv("utf-16","utf-8",$cc);elseif($P=="\xEF\xBB\xBF")$cc=substr($cc,3);}$I[]=[$p,$cc];}return$I;}function
get_file($x,$Cc=false,$Kc=""){$le=get_files($x,$Cc);if(!is_array($le))return$le;$I='';foreach($le
as$ie){$cc=$ie[1];$I
.=$cc;if($Kc)$I
.=(preg_match("($Kc\\s*\$)",$cc)?"":$Kc)."\n\n";}return$I;}function
upload_error($m){$oh=($m==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($m?lang(3).($oh?" ".lang(4,$oh):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$A);$em=strlen($A[3]);$I=number_format($X,0,".","");$I=preg_replace('~\B(?=(\d{'.(strlen($A[2])?:$em).'})*\d{'.$em.'}$)~',$A[1],$I);return
strtr($I,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$x){$X=idx($T,$x,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$Ca=($x=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($x,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($Ca?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$ae=false){$I=table_status($S,$ae);return($I?reset($I):["Name"=>$S]);}function
column_foreign_keys($S){$I=[];foreach(adminer()->foreignKeys($S)as$q){foreach($q["source"]as$X)$I[$X][]=$q;}return$I;}function
fields_from_edit(){$I=[];foreach((array)$_POST["field_keys"]as$x=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$x];$_POST["fields"][$X]=$_POST["field_vals"][$x];}}foreach((array)$_POST["fields"]as$x=>$X){$B=bracket_escape($x,true);$I[$B]=["field"=>$B,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($B==driver()->primary),];}return$I;}function
dump_headers($yf,$Qh=false){$I=adminer()->dumpHeaders($yf,$Qh);$pj=$_POST["output"];if($pj!="text"||$I=="tar"){$Rb=($pj!="text"&&$pj!="file"&&preg_match('~^[0-9a-z]+$~',$pj)?".$pj":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($yf).".$I$Rb");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$I;}function
dump_csv(array$J){$Sn=$_POST["format"]=="tsv";foreach($J
as$x=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($Sn?'\t':'[,;]|^$').'~',$X))$J[$x]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($Sn?"\t":";")),$J)."\r\n";}function
parse_csv($rc,$Jl){$I=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$rc,$eh);foreach($eh[0]as$J){preg_match_all("~((?>\"[^\"]*\")+|[^$Jl]*)$Jl~",$J.$Jl,$fh);$I[]=$fh[1];}return$I;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($r,$d){return($r?($r=="unixepoch"?"DATETIME($d, '$r')":($r=="count distinct"?"COUNT(DISTINCT ":strtoupper("$r("))."$d)"):$d);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($p){if(is_link($p))return;$Be=@fopen($p,"c+");if(!$Be)return;@chmod($p,0660);if(!flock($Be,LOCK_EX)){fclose($Be);return;}return$Be;}function
file_write_unlock($Be,$vc){rewind($Be);fwrite($Be,$vc);ftruncate($Be,strlen($vc));file_unlock($Be);}function
file_unlock($Be){flock($Be,LOCK_UN);fclose($Be);}function
first(array$Ga){return
reset($Ga);}function
password_file($i){$p=get_temp_dir()."/adminer.key";if(!$i&&!file_exists($p))return'';$Be=file_open_lock($p);if(!$Be)return'';$I=stream_get_contents($Be);if(!$I){$I=rand_string();file_write_unlock($Be,$I);}else
file_unlock($Be);return$I;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$_,array$n,$qn,array$Pj=[]){if(is_array($X)){$I="";if(array_filter($X,'is_array')==array_values($X)){$ug=[];foreach($X
as$zo)$ug+=array_fill_keys(array_keys($zo),null);foreach(array_keys($ug)as$rg)$I
.="<th>".h($rg);foreach($X
as$zo){$I
.="<tr>";foreach(array_merge($ug,$zo)as$_o)$I
.="<td>".select_value($_o,$_,$n,$qn,$Pj);}}else{foreach($X
as$rg=>$zo)$I
.="<tr>".($X!=array_values($X)?"<th>".h($rg):"")."<td>".select_value($zo,$_,$n,$qn,$Pj);}return"<table>$I</table>";}if(!$_)$_=adminer()->selectLink($X,$n);if($_===null){if(is_mail($X))$_="mailto:$X";if(is_url($X))$_=$X;}$X=driver()->value($X,$n);$I=adminer()->editVal($X,$n);if($I!==null){if(!is_utf8($I))$I="\0";elseif($qn!=""&&is_shortable($n))$I=shorten_utf8($I,max(0,+$qn),"",$Pj);else$I=highlight_matches($I,$Pj);}return
adminer()->selectVal($I,$_,$n,$X);}function
is_blob(array$n){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$n["type"])&&!in_array($n["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$n){return$n["auto_increment"]&&(JUSH=="mssql"||$n["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($td){$Ja='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$dd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$Oj="$Ja+(\\.$Ja+)*@($dd?\\.)+$dd";return
is_string($td)&&preg_match("(^$Oj(,\\s*$Oj)*\$)i",$td);}function
is_url($R){$dd='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($dd?\\.)+$dd(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($pa){$Qe='[\da-f]{1,4}';$fg='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($Qe:){7}$Qe|($Qe:){6}$fg|(($Qe:)*$Qe)?::(($Qe:)*($Qe|$fg))?)$~iD",$pa);}function
is_shortable(array$n){return!preg_match('~'.number_type().'|date|time|year~',$n["type"]);}function
url_host($tf){return(strpos($tf,":")!==false?"[$tf]":$tf);}function
server_parts(array$Ij){return["scheme"=>(string)$Ij["scheme"],"host"=>(string)$Ij["host"],"port"=>(string)$Ij["port"],"socket"=>(string)$Ij["socket"],"path"=>(string)$Ij["path"],];}function
parse_server($N){if($N=="")return
server_parts([]);if($N[0]==":"&&!is_ipv6($N)){$Xk=substr($N,1);if(preg_match('~^\d+$~D',$Xk))return
server_parts(["port"=>$Xk]);return(preg_match('~^/[-\w.:/]*$~D',$Xk)?server_parts(["socket"=>$Xk]):null);}$ul="";if(preg_match('~^([-+.\w]+)://~',$N,$A)){$ul=strtolower($A[1]);$N=substr($N,strlen($A[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$N,$A))return(is_ipv6($A[1])?server_parts(["scheme"=>$ul,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);if(is_ipv6($N))return
server_parts(["scheme"=>$ul,"host"=>$N]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$N,$A))return
server_parts(["scheme"=>$ul,"host"=>$A[1],"port"=>$A[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$N,$A)?server_parts(["scheme"=>$ul,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);}function
count_rows($S,array$Z,$hg,array$Qe){$G=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($hg&&(JUSH=="sql"||count($Qe)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$Qe).")$G":"SELECT COUNT(*)".($hg?" FROM (SELECT 1$G GROUP BY ".implode(", ",$Qe).") x":$G));}function
slow_query($G){$gm=driver()->slowQuery($G,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($gm?:$G),null,false);}function
get_token(){$Fk=rand_string();return
bin2hex($Fk^"$_SESSION[token]").":$Fk";}function
verify_token(){list($An,$Fk)=explode(":",$_POST["token"]);$zl=$_SESSION["token"];return
is_string($zl)&&strlen($Fk)==strlen($zl)&&bin2hex($Fk^$zl)===$An&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$Rc=""){$_a=array_flip(str_split(compress_alphabet()));$y=strlen($R);$Co=($y?13*($y-1)/2-$_a[$R[0]]:0);$Za="";$Xk=0;$Yk=0;for($s=1;$s<$y;$s+=2){$Xk=($Xk<<13)+$_a[$R[$s]]*93+$_a[$R[$s+1]];$Yk+=13;while($Yk>=8&&$Co>=8){$Yk-=8;$Co-=8;$Za
.=chr($Xk>>$Yk);$Xk&=(1<<$Yk)-1;}}if($Za=="")return"";if($Rc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$Rc]),$Za,ZLIB_FINISH);return($Rc==""&&function_exists('gzinflate')?gzinflate($Za):inflate($Za,$Rc));}function
inflate($Za,$Rc=""){$Ng=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Og=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$Vc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$Xc=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$I=$Rc;$F=0;do{$ne=inflate_bits($Za,$F,1);$V=inflate_bits($Za,$F,2);if(!$V){$F=($F+7)&~7;$y=inflate_bits($Za,$F,16);$F+=16;$I
.=substr($Za,$F>>3,$y);$F+=$y<<3;}else{if($V==1){$Wg=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$Yc=array_fill(0,30,5);}else{$Vg=inflate_bits($Za,$F,5)+257;$Wc=inflate_bits($Za,$F,5)+1;$C=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$Ch=array_fill(0,19,0);$Bh=inflate_bits($Za,$F,4)+4;for($s=0;$s<$Bh;$s++)$Ch[$C[$s]]=inflate_bits($Za,$F,3);$Dh=inflate_table($Ch);$Pg=[];while(count($Pg)<$Vg+$Wc){$Nm=inflate_symbol($Za,$F,$Dh);if($Nm==16)$Pg=array_merge($Pg,array_fill(0,inflate_bits($Za,$F,2)+3,end($Pg)));elseif($Nm==17)$Pg=array_merge($Pg,array_fill(0,inflate_bits($Za,$F,3)+3,0));elseif($Nm==18)$Pg=array_merge($Pg,array_fill(0,inflate_bits($Za,$F,7)+11,0));else$Pg[]=$Nm;}$Wg=array_slice($Pg,0,$Vg);$Yc=array_slice($Pg,$Vg);}$Xg=inflate_table($Wg);$ad=inflate_table($Yc);while(($Nm=inflate_symbol($Za,$F,$Xg))!=256){if($Nm<256)$I
.=chr($Nm);else{$y=$Ng[$Nm-257]+inflate_bits($Za,$F,$Og[$Nm-257]);$Zc=inflate_symbol($Za,$F,$ad);$Ci=strlen($I)-$Vc[$Zc]-inflate_bits($Za,$F,$Xc[$Zc]);for($s=0;$s<$y;$s++)$I
.=$I[$Ci+$s];}}}}while(!$ne);return($Rc==""?$I:substr($I,strlen($Rc)));}function
inflate_bits($Za,&$F,$kc){$I=0;for($s=0;$s<$kc;$s++){$I+=((ord($Za[$F>>3])>>($F&7))&1)<<$s;$F++;}return$I;}function
inflate_table(array$Pg){$S=[];$Fb=0;for($ab=1;$ab<=max($Pg);$ab++){foreach($Pg
as$Nm=>$y){if($y==$ab){$S[$ab][$Fb]=$Nm;$Fb++;}}$Fb<<=1;}return$S;}function
inflate_symbol($Za,&$F,array$S){$Fb=0;$ab=0;do{$Fb=($Fb<<1)+inflate_bits($Za,$F,1);$ab++;}while(!isset($S[$ab][$Fb]));return$S[$ab][$Fb];}function
script($lm,$En="\n"){return"<script".nonce().">$lm</script>$En";}function
script_src($oo,$Gc=false){return"<script src='".h($oo)."'".nonce().($Gc?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($Jd,$Ze,$Da=null){$Fa=[];foreach(array_slice(func_get_args(),2)as$X)$Fa[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$Jd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$Ze(".implode(", ",$Fa).")")."'";}function
input_hidden($B,$Y=""){return"<input type='hidden' name='".h($B)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($B,$Y,$wb,$yg="",$c="",$Bb="",$Cg=""){$I="<input type='checkbox' name='".h($B)."' value='".h($Y)."'".($wb?" checked":"").($yg==""&&$Bb?" class='$Bb'":"").($Cg?" aria-labelledby='$Cg'":"").$c.">";return($yg!=""?"<label".($Bb?" class='$Bb'":"").">$I".h($yg)."</label>":$I);}function
optionlist($Xi,$Fl=null,$so=false){$I="";foreach($Xi
as$rg=>$zo){$Zi=[$rg=>$zo];if(is_array($zo)){$I
.='<optgroup label="'.h($rg).'">';$Zi=$zo;}foreach($Zi
as$x=>$X)$I
.='<option'.($so||is_string($x)?' value="'.h($x).'"':'').($Fl!==null&&($so||is_string($x)?(string)$x:$X)===$Fl?' selected':'').'>'.h($X);if(is_array($zo))$I
.='</optgroup>';}return$I;}function
group_system(array$Zh,$tl=false){$I=[];$Om=[];foreach($Zh
as$B){if($tl?driver()->isSystem(DB,$B):driver()->isSystem($B))$Om[]=$B;else$I[]=$B;}if($Om)$I[lang(8,'')]=$Om;return$I;}function
html_select($B,array$Xi,$Y="",$c="",$Cg=""){static$yg=0;$Ag="";if(!$Cg&&substr($Xi[""],0,1)=="("){$yg++;$Cg="label-$yg";$Ag="<option value='' id='$Cg'>".h($Xi[""]);unset($Xi[""]);}return"<select name='".h($B)."'".($Cg?" aria-labelledby='$Cg'":"")."$c>".$Ag.optionlist($Xi,$Y)."</select>";}function
html_radios($B,array$Xi,$Y="",$Jl=""){$I="";foreach($Xi
as$x=>$X)$I
.="<label><input type='radio' name='".h($B)."' value='".h($x)."'".($x==$Y?" checked":"").">".h($X)."</label>$Jl";return$I;}function
confirm($wh=""){return
on('click','confirmClick',$wh?:lang(9));}function
print_fieldset($t,$Mg,$Ko=false){echo"<fieldset><legend id='legend-$t'>","<a href='#fieldset-$t' class='toggle'>$Mg</a>","</legend>","<div id='fieldset-$t'".($Ko?"":" class='hidden'").">\n";}function
bold($bb,$Bb=""){return($bb?" class='active $Bb'":($Bb?" class='$Bb'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($D){return
remove_from_uri("page|next").($D?"&page=$D".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($D,$sc){return" ".($D==$sc?($D?"<b>".($D+1)."</b>":$D+1):'<a href="'.h(pagination_href($D)).'">'.($D+1)."</a>");}function
hidden_fields(array$qk,array$Cf=[],$fk=''){$I=false;foreach($qk
as$x=>$X){if(!in_array($x,$Cf)){if(is_array($X))hidden_fields($X,[],$x);else{$I=true;echo
input_hidden(($fk?$fk."[$x]":$x),$X);}}}return$I;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$mo){$mo=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($mo?on('submit','uploadProgress',ME."upload=$mo",SESSION_NAME."=$mo"):"");}function
file_input($c,$Xk=""){$ih="max_file_uploads";$jh=ini_get($ih);$oh="upload_max_filesize";$ph=ini_bytes($oh);$bk=ini_bytes("post_max_size");if($bk&&$bk<$ph){$oh="post_max_size";$ph=$bk;}$qh=ini_get($oh);return(ini_bool("file_uploads")?"<input type='file'$c".on('change','fileChange',(int)$jh,lang(10,"$ih = $jh"),$ph,lang(10,"$oh = $qh")).">$Xk":lang(11));}function
enum_input($V,$c,array$n,$Y,$wd=""){preg_match_all("~".driver()->enumLength."~",$n["length"],$eh);$fk=($n["type"]=="enum"?"val-":"");$wb=(is_array($Y)?in_array("null",$Y):$Y===null);$I=($n["null"]&&$fk?"<label><input type='$V'$c value='null'".($wb?" checked":"")."><i>$wd</i></label>":"");foreach($eh[0]as$X){$X=stripcslashes(idf_unescape($X));$wb=(is_array($Y)?in_array($fk.$X,$Y):$Y===$X);$I
.=" <label><input type='$V'$c value='".h($fk.$X)."'".($wb?' checked':'').'>'.h(adminer()->editVal($X,$n)).'</label>';}return$I;}function
input(array$n,$Y,$r,$Qa=false,$jo=false,$Cg=""){$B=h(bracket_escape($n["field"]));echo"<td class='function'>";$Cd=driver()->enumLength($n);if($Cd){$n["type"]="enum";$n["length"]=$Cd;}$Xi=($n["type"]=="enum"||$n["type"]=="set");if(is_array($Y)&&!$r&&!$Xi)$r="json";$og=($r=="json"||preg_match('~^jsonb?$~',$n["full_type"]));if($og&&$Y!=''&&(JUSH!="pgsql"||$n["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$se=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$se):json_encode_exact(json_decode_exact($Y),$se));}$Wk=($jo&&is_identity_always($n));if($Wk&&!$_POST["save"])$r=null;$Ke=(isset($_GET["select"])||$Wk?["orig"=>lang(12)]:[])+adminer()->editFunctions($n);$c=" name='fields[$B]".($Xi?"[]":"")."'".($Qa?" autofocus":"");$Bg=($Cg?" aria-labelledby='$Cg'":"");if(!$Xi)$c
.=$Bg;echo
driver()->unconvertFunction($n)." ";$S=$_GET["edit"]?:$_GET["select"];if($n["type"]=="enum")echo
h($Ke[""])."<td>".adminer()->editInput($S,$n,$c,$Y);else{$bf=(in_array($r,$Ke)||isset($Ke[$r]));$oe=0;foreach($Ke
as$x=>$X){if($x===""||!$X)break;$oe++;}echo(count($Ke)>1?"<select name='function[$B]'$Bg".on('change','functionChange').on_help_value('^SQL$').">".optionlist($Ke,$r===null||$bf?$r:"")."</select>":h(reset($Ke)))."<td".($oe&&count($Ke)>1?on('input','skipOriginal',$oe):"").">";$Vf=adminer()->editInput($S,$n,$c,$Y);if($Vf!="")echo$Vf;elseif(preg_match('~bool~',$n["type"]))echo"<input type='hidden'$c value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$c value='1'>";elseif($n["type"]=="set")echo
enum_input("checkbox",$c,$n,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($n)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$B'$Bg>";elseif($og)echo"<textarea$c cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($on=preg_match('~text|lob|memo~i',$n["type"]))||preg_match("~\n~",$Y)){if($on&&JUSH!="sqlite")$c
.=" cols='50' rows='12'";else{$K=min(12,substr_count($Y,"\n")+1);$c
.=" cols='30' rows='$K'";}echo"<textarea$c>\n".h($Y).'</textarea>';}else{$Xn=driver()->types();$Vn=$Xn[$n["type"]];$Ga=preg_match('~\[]~',$n["full_type"]);if($Ga)$rh=0;elseif(preg_match('~date|time|year~',$n["type"])){$ek=($n["length"]==""&&JUSH=="pgsql"?6:$n["length"]);$Ce=(preg_match('~time~',$n["type"])&&preg_match('~^[1-9]\d*$~',$ek)?$ek+1:0);$rh=($Vn?$Vn+$Ce:0);}elseif(!preg_match('~int|vector~',$n["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$n["length"],$A))$rh=(preg_match("~binary~",$n["type"])?2:1)*$A[1]+($A[3]?1:0)+($A[2]&&!$n["unsigned"]?1:0);else$rh=($Vn?$Vn+($n["unsigned"]?0:1):0);echo"<input".((!$bf||$r==="")&&preg_match('~^'.int_type().'$~',$n["type"])&&!$Ga?" type='number'":"")." value='".h($Y)."'".($rh?" data-maxlength='$rh'":"").(preg_match('~char|binary~',$n["type"])&&$rh>20?" size='".($rh>99?60:40)."'":"")."$c>";}echo
adminer()->editHint($S,$n,$Y),(count($Ke)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$n){$u=bracket_escape($n["field"]);$r=idx($_POST["function"],$u);if($r=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?idf_escape($n["field"]):false);if($r=="NULL")return"NULL";if(is_blob($n)&&ini_bool("file_uploads")){$ie=get_file("fields-$u");if(!is_string($ie))return
false;return(JUSH=="sql"?"_binary".q($ie):driver()->quoteBinary($ie));}$Y=idx($_POST["fields"],$u);if($Y===null){if(!isset($_FILES["fields"]["name"][$u]))return
false;$Y="";}if($n["type"]=="enum"||driver()->enumLength($n)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($n["auto_increment"]&&$Y=="")return
null;if($n["type"]=="set")$Y=implode(",",(array)$Y);if($r=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($n,$Y,$r);}function
jump_input(){$Dg=['select'=>lang(13),'insert'=>lang(14),'search'=>(support("table")?lang(15):''),'schema'=>lang(16),'database'=>lang(17),];$I="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".lang(18)."' aria-label='".lang(18)."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($Dg
as$x=>$X)$I
.=($X!=""?" data-$x='".h($X)."'":"");return"$I><input type='submit' form='jump-form' value='".lang(18)."' class='hidden'></span> ";}function
search_tables($G,$Pi=""){$_GET["where"]=[["op"=>$Pi,"val"=>$G]];$Il="<ul>\n";foreach(table_status('',true)as$S=>$T){$B=adminer()->tableName($T);if(isset($T["Engine"])&&$B!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$H=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$H||$H->fetch_row()){$mk="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$B</a>";echo"$Il<li>".($H?$mk:"<p class='error'>$mk: ".adminer()->error())."\n";$Il="";}}}echo($Il?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($on,$dm=0){return
on('mouseover','helpMouseover',$on,$dm).on('mouseout','helpMouseout');}function
on_help_value($Pk="",$Vk=""){return
on('mouseover','helpValueMouseover',$Pk,$Vk).on('mouseout','helpMouseout');}function
edit_form($S,array$o,$J,$jo,$m='',$G='',$sn=''){$Wm=adminer()->tableName(table_status1($S,true));page_header(($jo?lang(20):lang(21)),$m,["select"=>[$S,$Wm]],$Wm);adminer()->editRowPrint($S,$o,$J,$jo,$G,$sn);if($J===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$rd=false;$Ro=($jo&&!isset($_GET["select"])?where_columns($o):[]);$fc=(count($Ro)!=count($o));if(!$fc)$Ro=[];if(!$o)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Qa=!$_POST;$s=0;foreach($o
as$B=>$n){$yg="label-field-".($s++);echo"<tr".($Ro[$B]?on('change','whereChange'):"")."><th id='$yg'>".adminer()->fieldName($n);$l=idx($_GET["set"],bracket_escape($B));if($l===null){$l=$n["default"];if($n["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$l,$Rk))$l=$Rk[1];if(JUSH=="sql"&&preg_match('~binary~',$n["type"]))$l=bin2hex($l);}$Y=($J!==null?($n["type"]=="set"&&is_array($J[$B])?implode(",",$J[$B]):(is_bool($J[$B])?+$J[$B]:$J[$B])):(!$jo&&$n["auto_increment"]?"":(isset($_GET["select"])?false:$l)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$n);if(($jo&&!isset($n["privileges"]["update"]))||$n["generated"])echo"<td class='function'><td>".($J===null&&$n["generated"]&&is_string($Y)?"<code class='sql jush-".JUSH."'>".h($Y)."</code>":select_value($Y,'',$n,null));else{$rd=true;$r=($_POST["save"]?idx($_POST["function"],bracket_escape($B),""):($jo&&preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$jo&&$Y==$n["default"]&&($n["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$r="SQL";if(preg_match("~time~",$n["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_timestamp");}if(preg_match("~date~",$n["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$r=(in_array("now",adminer()->editFunctions($n))?"now":"current_date");}if($n["type"]=="uuid"&&$Y=="uuid()"){$Y="";$r="uuid";}if($Qa!==false)$Qa=($n["auto_increment"]||$r=="now"||$r=="uuid"?null:true);input($n,$Y,$r,$Qa,$jo,$yg);if($Qa)$Qa=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($rd){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$fc){$Sc=($Ro&&($m!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($jo?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$Sc".($jo?on('click','ajaxForm',lang(27)):"").">\n";}}echo($jo?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($Oj,$y){return
str_repeat("$Oj{0,65535}",$y/65535)."$Oj{0,".($y%65535)."}";}function
shorten_utf8($R,$y=80,$Im="",array$Pj=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$y).")($)?)u",$R,$A))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$y).")($)?)",$R,$A);$y=strlen(isset($A[2])?$A[1]:preg_replace('~\n[^\n]*\z~',"\n",$A[1]));return
highlight_matches($R,$Pj,$y).$Im.(isset($A[2])?"":"<i>…</i>");}function
highlight_matches($R,array$Pj,$y=null){if($y===null)$y=strlen($R);$I="";$F=0;if($Pj&&@preg_match_all("((?|".implode("|",$Pj)."))su",$R,$eh,PREG_OFFSET_CAPTURE)){foreach($eh[0]as$A){list($on,$P)=$A;if($on!=""&&$P<$y){$yd=min($P+strlen($on),$y);$I
.=h(substr($R,$F,$P-$F))."<mark>".h(substr($R,$P,$yd-$P))."</mark>";$F=$yd;}}}return$I.h(substr($R,$F,$y-$F));}function
icon($wf,$B,$vf,$vn,$c=""){return"<button ".($B?"type='submit' name='$B'":"draggable='true' tabindex='-1'")." title='".h($vn)."' class='icon icon-$wf".($B?"":" jsonly")."'$c><span>$vf</span></button>";}function
copy_icon(){$jc=lang(29);return"<a href='' class='jsonly icon-copy' title='$jc'><span>$jc</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('!c,GViDp5/g%ep~AEOy$i:}]J]**rSogx(XrKKR@%:>!T"d:"RBCp5$7~ydI8dK/(w=5Q9eZ>v=cyi?,E<bn?JUn[VW9Q)ljh#JbanVQaGce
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
]<_Ij`r#,xlm2N*TYqdJ`5P~1$EP@%(AlTTrvD`M?Te=]KA1Pr?J5W2_kOL6._e7@n``f=Jhm]6E4{_GUN^v?wR%l,?4_Ac7,6kH9=e8-]/.&]grkpJ{E)hPm`qRsNaZK"mpFBV-4lS^)4W7x!8htQ#Q_-!Z=?KT:0X{X,m}=lHWdgSVR!Ly3b9EFZbI:PilQ~Q#mlFlZ4EU[(B/XG>iloFEL)s]k!;[:1.~YwDX:%<GP5`HuJB7Z
2Thb3V>$HdccF8OZ!E!-;A=|Tvx|v3^3)j*r(w*?iIyQPy/5Q,s[Hlibp,f"P#f5<6Ad5[388{K1,r&re`niu"X["hvP<j4Mp:DSq*C_Vv,Z*5dRStFb8W-;aIHV*5C+,$ETBEx?K=F?a3;zFMTzB=ODZwS&j#w+Ki>8#7o#%A[}!B`}li7"K,.iQcUxOsm
_{:p/%`&a(1%$4gAH*6y.Q?#f=i+fks)snz)SmkYn[tMD7BWiUSHvmUhFDcqiTU*
r`Gs#v=MZ^:7Hs/cq@9w<M.t%rp]9W(56p#t/nSz&xr,]p>n0Q}_uJg
Ko$V;tUZGci<c@/y`naXuI5yIY$EI[zv8gu80
dN#7)btFaK[;
,iy2mO[T7xP+K_Hri2nOflylv[rgtNZGI6yRq6qxaNiQp5;X.[eBg@Yn-@&K6RJ@aHAzP~K%LwDmneyBxQ59;Dyzv<t?eGudxcxaJYnUgMkWv}#PL6,jm|FXbmR{JE-%)IBE2)@)qFKY_GnOf,P`o43SBeaT4AV&r07HPapSairdHEhRy}!p5^#Fx3cJocdtXuqr7rx^5jo`]Xr>9ctuM)XXVvg^y$cXM~P"v{="m*n4IY*#yhf2d[Z>G5!s;!68_f;bj2emQU$YQ3/bkD&c,{d".vKTGvxr0*EX9z<3knGvy
*+-XfVM,Osg4GL`uHvh/R60g(H:G=BPR)$+@=rZHP}_-+6@4AS3*)SaDKAuRz(O(IcpVJWjjtPKduot+Z>d:^!f2&=Wx??0Iq{GH_@+c>4S;
m,YYWBRSg
e>nl[F,.VtBx[T5A6]r0xnmBWqAxsSFt0,WNA-.z&uZau7ssXl;7FqnuxA~V0H?x4]>/t@t63WI>*N`)CVxX:r<:-21!6W9A(h;(d`S-46kmw/*<yLJ=SlEVZ$ruK3I(qJlP*eaYOlW:,^gHj!=w-C5=uf(u8h7;#ho"hlR1O.%X.RhY(fl/]G6%+1X$S<Z=rUkKq
N>{SH%(tG3LG`V)#,(VT7i2.ODMp"s4tQO,.fWDkGCq0dtli3NrgL#}U=/FXH0/CoXgE6cGEg[)SmU[@)Pv#-)oVwC]C"a",38cxEZP
)7a>7M<$6HO
fx_gt0~bnsT)`stou`p!=kJBD_&MZ6XOcp-7H98E^p`82$Y2cIAcReosBu`G!m85z5J^Yb9kk)Hilx{Bup>fU_3uY6.j!6B?~Aa4%1w,VD2K})4FLspiCrE/aNhC~?k;hnJ,p_@AWS7pvMP>:XWcIsGuR_Dah+.e4ZkFf`*jq7n>?t"%[i0u<jNs@(0fp3Qef=#,11M4Y+tVllG/ev(Chc4od=Ovh+<p/i:t+`W1$P{=Z"yw>C
_rw@2+Bv+])dJSEN>;uf$h<vV1Oa2Hn.8Rg7ceV+xDm^b1HU2iKXly5Pq}8M%-?mMN3GpC<*>P0Tljmw/xe:/8$}n{s&B,:lbWlF3W[A5=cztE>Bf=cg!/N}?tq5j|y8ELN0tdp@HTqI^@w#).u9HEd4oe^j3(5OjTDDaFt8_w(>t
>jvv9rMUy55d>[]Ah?Sa&+uOal*on%[@_nj|85)OC*WaGF"cNUSCXgk",{0>r*4_
iB?t.W]a[vE5DI?86.h^Ct_$f3:R{t(DRGi=@ATgxe&95i$F)iWN<PnX?lKP#x!8AlZI<n`t$*bO?i5dpLL3!ehjZv*B
my=nU=u-,!XQ2sRcf+c#m;:o3:ZG-,>a*$EA`*(5;~ExV~gmFO$)sbkMLLl#f/.!!:&VS69OB<y"N0O)gOokJQKUoc_SMr5nlnOBH6=;LS/0BWggN,00G]wML|.Qq{KTVA?aq1o37KaL4[Xx=4Gze2#|i8+eVe#u*n%q3tgxl.<NB<+1n7_Fn1Sqnzeb=m[,gn&$xrNPH|oVk"Wqm?oXFOW"S+qrejC0?v+df"2hu4DqXtI{sI2%kO&tg%&wNxwD"Wo)*M_]JmvJ]`CndAy%^xnPanyylt^S)t.S7AL[]9o{fdX(QV2rfUUv>EmXKl4Qy>E:mP?ht4m@kOvy>zQ/+qnoN3]1x#(3*w`<ZKBB,%t-ZvQ<:6E"b!xqkHmPkwUV819[v8kog
hHQ=%(uIb/d.2NXTKz(P=p#0B[itWHTMV+K|
|wFeVDQlbHh:T)f*
]qb$!scH
bOx:vYB
1
m
`1@QISgDbl50+d@FP:PV5@u4XB6M2c~8Dudv!-=?@>~0C<!
&2+m{IfYz"ZXY5/
Gjz?>#r_-6xLbWhPsZ_y{3T"N(y%fKB[+7HY&"B');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('&Osc+6/V>fj0U7wCm#g/qp1FAN4;YwKd:b(D3l.s2"&AUxY?COPq]x]GKUUfMY;#dS$d{)OQ8>xYO>v#l-kqv[p0]?3^wZ`Pz.n9XV0NvqOKWrnsG7u:9JRL#2R<10`I=a2w_r/kS+DJLZ#GXTBgVq_j14R4kNe_gt"V}7lI?K,$=!lNy2
Z
%U+WW6;F#qkb6DIxHyB+UE;Nxog+b83J,Oen<FgoAm#R6%!6eESi<gD"B=u#DM1qjP8"oc-3Wy2e];!;hux~4TMR)Y>wWioZi-A"1S?Vg%*"ZY91Rr^tn=M!.gVXCXD;cwA]KIkaw}.<fsiT/uj8A)7V7BS/$dZ0+8hDS4gbGpt@8y.nD.g`OwdBpRtG.C59umw?K0M)#<?p[mp`7,lX(S:``:Y>vZ]48|-=y@eELsT<p.M

{oZ$?D6W9cAf~,DC]W1hoCBFZ"$,Muk<T_@Uvx+3h_?<)roDu>SBGOAeFFXD[VVZ_&d>Q5p(Jx.)r6k4`<3-GMEDJ
lE5C&:Kh^+mDQ<@-HaYZv]52n@dU)hdB*@Mfj(Pa%,pbdwz(F#a0E1$kvM>J(ON
Fu@]nLoZrX)2[u@5+e:>X/r=D7onmm:5+<*_1t8.OD!:+>Y3!N#2.SG7qfZC{.[7cJPmPd>tqkz1@UnH$.r;uNOUAj3c!+MR%HPX{bM;n+fc.(?odHoExy4Z^0"Q4:!yHxS54b9,*uzu$S4=),_S<!=M_R@>As6iva:Gk:fWY-bwFN_2jU%12?)vjjjIt2gRq[^T(pbfrL]R%RY#JInR(o56Tis[;*ik:2+Jegsv`ux;
V<s#B+qSSn2.YANt,jun;R9@f@>`x,seB1AXMhv?y
LXebeh5qf"
`<3E}Zz!V7eL+glDP@
StngVV9<`[s+[u*<r2ma_|0vO8@Ir0gXi+nmx+^SI)14Y9kFk*9|P2]1M(9edYX/eiEN<oVFR;syo/#7x$kOVy@:G4aD9mQ$.273g$.P-vI,GW!}BhMf1NVgrQ-1^>SgIuNV');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string(')`KbOh%Z51pK,ikTs?)"H;VD+4~+w<V,nH-t:Xqt5am3Hj}C4/q"mHf-35{ApvDW!sLlp,f$^fGl[yQ@rHBY4"
cAp~SC"P^{s!jP?egjW+GFGccZDwgk^NxzEU]lu*?LXyIz/tGFUV0@?fR
_lET6#l|j^a4KGsNkPG{k0RJ5yH*BQm)QbH?PhH4+Kj*9&McZ?:i1:0kfU0y6|7S&0T[&-d
ALJD&-nM3VsxghbQ=*Qw]PLG@f#aBjn(h`
o,8wN$(JDy@7!gE2y.pgcEdp$EjCM]ut~K<.q-.E--[<ridTV[ZH&d(1C,sW,k:U)Tp`]wb;z4}:&Y?O.dsE5%c/"b#y*0j9QS:urN4/F
tDV
`?&aig!n]_lxf"Soq
u@5YZX;@bQvDjHj=taXf1SRuHU&3O`eL`&5gJZZt4dADoa{^SElI%1qgvN+w?v5pHH@08[+A1Dn-&H?IqS]kikY13B,67W/jgU.4vi)F$?5Xar;)pvHhfht@OV(e$W-l]?N/Bb
x`v2h"`a%ug2/oD~h,TPGu3`K_4;L.y[(fjihuf0kPjRA-c`Tpugi>h+x_JXneMYMzgEM>cWH!q`v9G`tVjxN]sQOs#v.Q9uT_J
KS3(hj@fUaHI+d$$]EgPNagOOz"<l30k8YpOpF7Hc&,L-#Ro;A)s$&)_HF?LAUtv$Y#bu0J"/hS)"xD6EtwMtBruV`jGV[(`KVnro[,Y>j8We*V74--q#$S{
vc^Ra"i)#n#/
F#K18xgQW0EWDh@p(Sm<H}nZ+ia8#YY@s5!U5bWS,WW+txTL_Ihr7zp+E<^ircEU_-*/s
8P.Yl)19<<r,g~)m&|O.Mr#?VPX;_ZB]Re1AEC_Tt4D%$*)lX8AWO{`d>U_6Q(T;dNk!*pnv)vQ,U*^{[bV?"GcTkcVqP*
0/nfj7]UJe*PNA^3$`_Kg<((~Z0C*OpD"`k.t"]LwxS@-Zvy1C)G]S!
.T}I#5w%z#R,4amb>P1]0V)iC+#f~&|7_O.JEMvDjm%6cxu,mC
P+y}xIvmM#Wu7%!n3Z#@FeTWJpKp0c8OkBr@n]^M%_$*"bynJ>brad*r<&Ga$gfl%n(Afh-T8ynWLfbz0h
UB5N|d9JE0i^K>8EkKO_na$/1li9ta/$D5"3&dpswP:M.]HTzcnvAc/SXx+0hv%#%p,%WVUi_KC<#61RvX}0AdF,OVcT{lJ)%S4:Kv_
g(/$xqd%{IzT1V-0e.Kr}7cQ)O%7-VrUp]}-/#j)}a*D*3?KqF/7xy{1P#K+~;T<~o6,U"Hr[MS>q1i$@M2^KdA;D0%>$P6!%o145!Vv@3EKKd}$?n{>6[4ythmM?,":j1B&wFq#j
mP"J~:?WmTxjHmQ4E%5U_SF4c1oSW:[!`lH,0JgEF1GlPyvLLc=S!T%iDn/1{mwcv30_rx
!OgKB<8a&k_:3b5)5170h%=.MM)G:)+;i[FBg2kmgAE{<q9s)tH1yF&NA+sTq+iA=y[Q+o7g/OEV6V]6pOZ[0EAV]8h@qw9w
c2|TQ"%i50~BJQ5

9Yvl*+5hQsSo.Mr$y?_3[.T,1H8Vg*w;Y:<Dy[nsuVi-$-H<S2d6Uj2.Lgt?cA,ix]j7W?*CQ*$[ne!9H{"FxcHtQ`m+H*:8[(ku(yLP&Fmbf`dt-Ww?I{QICt.8cAZ<g(lxcTH.i[r0yYF?Q?L+<*$cDaN&(g75JZVkm(lH"}bCV9N_y([iL")L-RCV^$a0h[5H5d!e:<yk"ALSudyL+w>Q?K4F/aYA5`BJ@(plfJT@F1y2U
F>.Z(tKA%4"t8xY6AWkV$>"coz6I(kOZvg*mBw[Ikl<
Rb?WR`0o;nkAEAV
el^fK5*cJAf{"`)]oF
&7;Hqj"9SwM&Wxd!|hZlZ
>F0cODBRtN,$!<X(>Olq#:~A#5vt^LvlO6o-&vu6]V{)#oVwa$x@EBb?kfXQHyMJ_GB1L%IjGOEAj3m:LF"Zx%Fytk:"I,-rqmHUz.UJjeK+J"miI?h1O-+MIex>gJLrh?{5Qq{FZu(g&d7^kU6ym;P[cu2&:x=+!!MQ^1,o;[e7<iPbo3a4X9_+W,,"$nw;!a/2|_^p~sd5-j(S5,/yA22@MEpZv]Y7F<xsW_%=3x2Ph3V(m%yHb!TH<<}%pG=b#[~0C@;2+IyTu7DHkU!,C29BO7^,4R3.@X9A<FSo$Gtck3}BDxA?ACHx"C+_Oj7#GsaWe5j<RO7?F`wyDlib)]+&KUdj?ZMDrgg"|@#%"3>XrqK/sOwsn"oO>+WM?"!8@t)/)OKe/=SKuTJ[T:^t^.PQl[-<E*zyF*|PzUy6d10VyO}8C2rNIXVdPI
G%WSP(=vaZvdPE!T[~e[sy)-1YX)yhuh5%*)@Gej:%fsJ9)H:|gh5BrrK8C}r50@:ZFMm,J"v:<F`]WG#G"(u|YHXU8d0r:zY_0l5n`aF6C7t3S!TPf8Jephq@O>Vqi5I]+?L0!F_HHV<"8^JXOM[4"sMd_rZigL"lT+UcWSs-<m[4"y6afMMPG,">xNj"1awF3(:(Z>m3YDJRem"QjB6>
qt=iSqo>r0L]PIYd3w5_-2SOqq<e{dCW27;L
jvoRl%*nhtn:XOiF-3(@rhB~c$i$lEeVi5N]ASr137C~3>U;9de-?sPvRO8m!lYKU/"u.EcB2yS(()dN#e%4e^OY$@w]%Fq}T:hnFE[>^ELLty)0I&)&NTO?]"qSvTN/s;Go:p9UOA<v;M<P),aMM+9igy$Iud(SfH5b`5pY!O"#k_Cr7!$M#Y!FLNSx;|C9dZ11Mt#Y5?dOO0Io260^!4x^x`:NdY33o[080VfAp0+^e9nQh8qd;9Ah:SJ]U}%+@|9|=#!:pj$(DRIuIXKvvii4jaz$FaxBBIQJD|VOn`5d@6Uz"t%x,etXXLG(UEfR_snCWKVE6S=sQEJ_K.UuRCsGuo?;Dko;x/3hlTsbS[R3QRfRmwZY8H?^OwN1h^6|
-;@.auq#+IBPxpU$;G*6zHn"KOc9[w"w_>V<vF.G2nf/:Mqt4$>7a(.nC$R
9gHevjmTUX:86?2Vn$1d60)pGUg,aogAC=qVgm3hoaLM%>wmY,ecv&L,]t8eK%e<")f7kgfN:+w]8f8,z*VG~])muV?HJ.Bi/Z5rC<[l!IDQ=fn,YQ/:{Y)NkU2+[@wB6y(
z6|Q~Td-VF{!QC)0L
:e.QKY4Qk2^as]]]VOs$a_7pNGi[*vbT>9S8lLiQTkg42W1?pA`0O5z460
,z)coO>Wk|&|
7s4VV4^>q90,ur0%l[dE4M^f6q6U"F4[LYo3TcwdDil,5MFRX?)w=2DHo-UMT:%
FT>atO
>X+~[CdG_KG4ve4/E*D{fxXcq]FLoM%ZJ3=/oNFF=9<BuXTB5gA*RoFj6x,v%oH@lA@PC7(yvjU#A"Eg[n"dnFNUiqh]`5BT0gg>>efKkx8#Oj^k;}Re?T#eHqh<0jncO!sSqtj
I@Zh^V2b(Xl;rE61bmRs(vXj@+O;Xt#yQ)0%4H))CwYyd09oG*CbpA&?_[[Xg%,iONOL99P/lv-cBBt/<XhX#S)H%UXH
PA<nv
nC`Fo6(Mz,
c=5zmE/on2CC4aJlKD^c
z*phIY8M~>=Jf,TQ+f&+X$wv}o~/pWu
lpnyghM")n3:09$F)%%:sJ1*|-7?;DWRK?J3v
K<fdOfr$m=P&C:kq{!sR2>H88gWw$*q5jGzE5x1Q]RTH/i$81>S3jBGvhDl&
F<bsTBOmwD*|7-7vRgpKb<1,m2HaupU40*d!bkxbwyz!lWj!s{"5nb&B%/vpv-$GXI(B5,OG+w*W(rwlz!,z3pz#fUtWq>z!KGq}QIO<FjjxwF?$,sVaE@n3
@$2hg<Fk{4PFKag1p3{<W%;t{
9!]T<Q21
e~("z%F8<&xn3up:D-bP9*o#n8&]bkIo5BjT]vv<0&eT3/@$Tfs;&+^{-1R!jF&6EN-k
0T)>CVOt3?6t~TFIt1qW0Kn")*uZAd6;xNNC_Dl1Z$I0`jG5}&mlBUVvq&$*vg.r~>T.%ocbe;DZqhr?NnHQWYB)oRp2Iq`Gc&%[(+&#/UJU9[2#ZV2Z4uudsp)"Ne}s>-j5NcPlZp2D*WW0<CV_
x..y&IW,INMI1k1EE9T"tpwtC8+5>CtQK&^KV-3cpE^T5FnC>0
:/=1bp|1K,o1h@rKKCS<h)Ru,5^w7n3ci/u&]]3mf4e_JaPX"%/VgyZP*;7eFf^kt9s#t5bKh%{hEia4<7}YNl;Ul_<ZQJKqu)F4)$?:RTu9/x<hmCx-_/JU+s"@r?-,_GI7f3>"/&A^,*}#1>s!yc8>PiP*TXDZx=up%H2nbv:&gO<^2vWIR)%!1L?/0ALW0/LJ19z=;n?7pAZ8E<~/P`<c])
4fcW4Bxb=XkAnJ*
&-`hV?V8#>NFwi(k8m7=VJn=&K]v+VoL`~[NB{^jc<;nN;+XfH[6XzyC84SRi8W^B54bB2UUr?L(IQ5Uhf[b]:<{_^!1@e3_P
a-
C2;-$k5wpR[]c3<l8#BU"4;-j
]%i#k3}6-B:CCV(BQ#1)X*64>q+_*DtEO?d
&umbG!g7a!&V8vK@N)kkNcTYO(Xcmt&_.WiwWk{U,cg0Vd@)}1W
8DX-pQ2tqiW@#Qx^{$z:jwq;%,y9NfP#qw2`B02%VThi10]c4h/$KyKN,[6f%i>*iru$^JOtRcuC8#,%y98@T*cM)0`#wf.;9_J^W4^3p&8[A6KQ@B*
]d`
SpO;;%ZG=!J!jhq>,xk^~D.^0R2)yp"V$)F^3%SjpXAr4)W58NIPzCsb$RFv/m4$J&RvJ-om(!;#)9xKb#6.8Jc>QVxnq[>7yHVI9V3ieXLBImQ,#?k`O7i&XvoofdMlO!WM5eo<kLnN/a!jo%meq-p-9y5@T^3gI4VD$!jp*YTL.9RkYt1[}*ETJug0O-9nt&OO}Ew@}-UME->&%x%dUs{#,x3ZqbIoxLZ%S6ESfyiJf"]N8D-h,2>H<vpd=V4@z#sHX7/M|vo3n%s$4TuuuCC$}dE=.rQX"RLe[:q[VAF$G,)0q?9K|:mD0f(*zrz)9A$MPZ[:S27:$Q@O%$^*yPw.dQ]7E>
g>0q/hl)?AA
s#"rsq+JD0rnAZj=
#Voa)0C.S;rG]rM>k/@MJ>@8!Or1?[R[/<|tmV#C:!`*QBtNw1U
lD5b.F)4(`H7p:g
@5s"9`gRnnSXGB8!9<HWdhlX/4Wd"r~`
Qkk"J$(GpNfZJ:>k]klu,e`cK@70?]]5Ha3Yh^&yei^S6Vxa^tn5BiyvEq:xt"#
AW)jY`Vs@v9B"iJ.@^$`*j4ZcDu9K7I!Up)oon<Q&Fy62"6`%3i$3?6{5at&XL`]9hDY,;UMEJxy57p:C,xO7WmJ"$ue2Fuw:VK[^8mZ.zR_3r0sw=`e#p64*i5WKnGDXNnx+iDo.Olq]aX5c6$:6<SvB!kZBcGel-T2v?TR"qb3[MU~ZWRZ_rxU!d[HJp[s[W9g?I3*k0]u/"EHief6&&Kbqr
EHVCgm.Rmw;@RK9Z*X2&lRsu-vblv0DZIWD^;[h^5C@yXa)y]AK^
xZu%&5mv]~N($!90<U?3RMhk)Ro{:6j7<4VT5cHfWYBkB!MBc>A`lSZ7=*.C4P6KR`g{n"uPWHy4[SgLXx1elm9N]l<)2@NgFl9=^*[IEs!{5WvRnQV4-[?#9_Vk&f0be(*!i8q-L_k7sdBP;X"=eQp^Vs&f:}v(_fMy;$Z.M!I#)^dbMHX+cH:t$KjC>*kqisSn:l(ZYRV;x]&%!Juv]+8FrE_:9?s#&u#av:0IE43a$OTKbOwFUeQ#0Ho2eV+U>ez$x;>5H*Pi&^+jDumN+wV-Bi`-FvlDO]K#
w$C:o(gh]xgnp<xjYh1h>&g>t_o/iiD%
&#rWwhmoUO[../op)n`.Q[%=&(d%2BI;t#uG2?&6:]gHB)IZU1:PB#,_5<L~%Wb7Pe,o2s/`)idwo,GEc6)HZ(V*kx5s::TJgE^%(>K@"}wfHl@;@vNXFBF9gGDFkEmBY9HfJdX"2mM&
D.H=|7qN`o$n,i(P~rb([Vdi218OZ]b3a99-CBwcsdB$+:f,Fko7.+PNNm+uWg;dV@rb`AIm{R5wW&*whLl+S+-/L^Oe9
W>dpl"|-"SN=">F;.YDQo6`:J$N;M?S^W6M;7+J`/W!GXxBqmO=1??8SN(iZ~qj8yDzRH
Bb[4bdVcSFYD]2_f+`<I8II$kjeM4_7Upr<ug%5HjG()_/1u$,P1fZ[#>ysC@m9^tP/r0w^,#_Y/C(InKPKEpLngPI,`H_Gu"S&czq@[~@0:b(i)3cDS=d"k]aRCBa?#6:k^{a#U^R"HTbog1nF4,+G_Jac^g7ql|K|$RS@:f&<iI%YUwiN43`NBdQ2rg)YtYN0tjAU>P%mds)s2UxD[-&lm]GXG!o&1^=@%n_f/CaL"LUsB9+$i/71C~L}rCR}-U)AT~a%t"yp@|IKfEw(Q"U@<Xm[9v&QLmf+tqj7:f##6ATt,Fi:Z>L^Z"tWC"D9
2Qzxhga,jY^K1P},PoU?7)&]FFlPs"p/9G6?!of-mu2hV""8]w>i|!`=Wn-cclcEMESVP,~L>8X9Bd9eT4ua&a]-GG>)M=qVU:m`}4x-iTKaS&?%!>XNslD6eX90B45kV?*GLBv`:>Y^&hgOUY(4+CK/,0*:l_oa>(cN)C`fxB8o5Uaunw]w.#A2BWB*nD2E@W2[|/53
]!-Nj"^*X@FH#S;ka)fWJ&Q"5lL8!{&vqA(2BMA<5eM$b^jVn^S@$F/[pSqAFeelaJ9y65D{0WjI5|WSA&<|!@Ha#6j&:S;WOU!F0Re%?DQJDNT4x?#yX
/Rv_
ue.ksU#bm&x*<C^X)]N(tYt8/WPR(SC]9hm/C/tV>;khEv/$Ut
FO#Qn!"9
1<
-^9[)^u>xq[XO,f7<qdc+0Z<)oA
D4g4^rvW?e@=c;8D`Lj*G?U/_Gm~K^6{0lSq0*uE^",?DNe#k3Cv3X#{r&41MAxtP(N?KGxNYkXy"mdH"1<Ijc?EDh&ou,G38iG(pv+++tG*niQKvjowb/KdPZTLCB_]$BZjLTh#1g)d+u1FVYC@ZPP3N^lv4K?B@cKX4i%xi3!t(S"oL?Y0@_9c3va>l(hIeM]`t.[X/)9xddm{qm@Z)p7f$*QKd`;TS#doqRwd;FN7-EdhmtMsS60GEjR2VEKE<jg.]{M^@k;S>"8%lLpOMOT?)zHu&1I@t`n2Oaisom7}=oO<vRi6D.b=32,/d-;u!OK3x.wY.VCH)U0.lR!N<b1JE-Z<QfGYj/[/mFTXoax!_(=j+sW7b1_t0F2M):HF>cenwKRx0iIwfo<b`?A-Fj=Nd-Zhg//V_m*)jXxL_3%+<<Ky8zixX^om>OMg&$
UtNaoh,r9T?;Xs<oxKog~WFxhld;*SqSomK7(+7&<wFI?r!2GSvx"f+uL6
("PF9PA`fRCK+,_CEN$:2H9.f;KAk=mAo4yY5~R,,jOx1<.:PbLRTsSX0LJ{eLRd@G#AZoYj70kJA$2r8=tH]bnigwA^GSRIxJKmFE%e-<t.Ot
@Dji-@c+fY)vbDZ1HF+4O
;-Yu!>@9XnCx+>:E_LeeN#Fp5U90!+l&F85S&AHQoPk$>;7a/Vf[lCO1RbA&H5r&,:H.-8.mu1e+<jw,pk,VW14kdhZ5?xl:[;R!>B852[dJ[um[SUt3elvGz,3&1t
bFN%(
qci>!yI[>i&[o)RHr->fqzLB.We7[}9r3~r8nR&zLu6,w,kQXn5d_+>$[
.Ib2pUgo6gJi<2m/Mf*y/8UCn{7V,b^R?.0H_>R(XMvebLmV:f")B{SwX7]ZWAdU-I2tXSBidj&w[`Agk2njP|#IHcZ%:zyU;f(9Ws$|(Y));(+U#j6Fvs
i8DhM(U^xh/EZ@nfyY0s=
/YM#^8*q%ZFDr]`Wweu`o
B]PlgD6=ZZK>eO1-=@qnNozA4
]jWkV3,#H:0m#6
N1(NU.qJ1
8vawLd
?N4yya-`+dAXxYX>L/2#;k9r~)O*J6I-*rJiP:2^Q
pAQZ/"`.Z;vt92B!W9M-;5@-M4jZ}V]o{E}tpGgG1J"ByvJ5W8B1&VHhQ7YeznWw
o%5|i>-[:Af!7k-qI(6&DKEKyTkKMCf/<F9?4$OG
A)ET1Zyu[^N>8c;?mwk]S,v&wUt&WZ+(|9?nA"_ne)CeF1@YEcWK1_T`B!{:@?^][)PIC.0@?PYm|
hBj%gI_(^-!#K//_zk!iAuewMY(n0KF,([eN}aY,TnpFzAVk~MEsJglDWYx*-S]it,_ys9$tLfZ54!oop`XtyHaHGDrb-"Px0qN(lg(W:tV^_f*j{6{;W+@&7t*ozg;:1+/g2!"Aza#[s=xG4w<L,
2({lr1y+KH39<K81k0_8$)HK`Fg8eOk,{9XI`k2jz:|lEBe$lL!9m#%un-e=[VE[Q@CGZkh`mFw3HHr4_@U
]0k"_NLa-eyNV#VH8C6rU(4_,7AynXuMph~q3,kYoXR2v>;oY`:B[7O[[.H[C,e(;FsPB?LPb;McNvA.
_h8Q$D4uU/hT
#6|/_LNj?VsX.0LuEX.(.r%aLl/+[PQrk4o1n0nfMrc%!4%wGDuH0Ml#LZQjRk+,K)Qp]bm>^=D$8R<VD5([QQ_pC+r!`]L@0X$)C.x&<Ic",nsV|4fSwY)&+QAuRCVC[NOvCpfaw2ra+l<[ZX$=_MMUD0JJ{i4Tzt=]!hF7h9vL]IYi!r[;=<<HyYq.*%_d`)tqQn!J5_%Z]<4*O.a,YvQ?[9TO1H/&VJPZ1#3Wmyc*(IAGqfV^O]-/2!hEHZ>yG@yp_t4pT`9`df16}XYm@h1x[my4~*&6Q3vjl&O_.q7E87^s*mgIx^$VM]p*!x%:BmUy%jcnoxEjXw|4+>cN)OBnA_vt3D@dFZ"KxP`R3ieh?rmC][p]%t-LzseskVzh~Uj&_ZRk_lumQ;nYb<Z`!.J9@dn,mGl]y_}`i(P@XB&22ZbM]-{GKx^a$]>&`@Qp6Ezb#G`wGK#i!IJX&-5Z$u2?/xioGv&=-]<j/WjYKAsJbFB@[E+.{JD`R7+`MX9>`>@2hw!8k$M/?ha4.NPIFRCm_e#F$,{Hs7`yF+Do#lcuzw9.tcF^4#=&[fO:9@,Se%=6fMBaZkP<S3}"Ai111N:y)p.dimkhC+s;=e+$ZJ3^XIqw97Jk5TWbey$pF8%2
RQk(F|p[GBa,J-+RcEG^`G3^RO@|AunT2
s`fqOK,S%<H]<tn3c=d:N}[iX0+
PlHfLH;NrJ_w//7H#m"z_bUj=$8gY;"
X)l&7ob{-au<(6s,=8vB^4c):jRo]G#uCa%~MZOsY0#Vbj&pS"^E$eIB`z]DO!c:Yk?M!43#i3&Oct2:L=`cv_pOIY4F#O(5C-BxDRqnsq;/fQc-Q;lZA_kVCsL=;,?fQE1qB{e$]EJX1iva0>G4XAKqJqRFF!0sb7eYky+/F%yNj->ez(o|,44<$Plif*w2d|R>a9-`8=%/g~64/D+2RBog<Sr}s`t{Y~yq2/Q+
Jbb@4y
JOc>
XHFk.,S/KP|<y7=ml.Lh"RxS.+RLK0}@-+.vv+{=ksBauC(P;231t@uIbl_*cY.j:P#-1Y@)Lce:kJ[P/%q_0[D@LIADX?N_{,8$!w`d6&=H(XQP<Ix::R&>~Z96DP42tZoSQlwb1Yltz]yG
FZv!:g?r3@w1f=K4C`**2=1`<ALFA,m`Ul`pSlOF2DqrG:1kW$7_F3+
-S%I`{Ddt=MS9;GR+@)xlwyyTVR?Ymcq-#X(G]e%,cOas<A-%6[Qk*G~EZ%c^8Fun$@?D9i%RSH:"9h8L,Qwe0h?&DHCV_2gJ<P;UQ-5riX0+iX#Wm?O%m=~ZSU|kM..H>*K$I[>J|)M;Uq7KaSlldF89U$>eOmO5Kb.m|e<`sk=b=(eK&.J&zCC-Jl)?hOQ<h-C-D9?`Tr~
|]P^[vJI1U7$h6j%"/d@Qh^&>3@5Ex+6Y:~<%2]MeBy:fG~&13+U=)6bN@a]+=gvS)hH}yx%~N%P#tcM3d|&bdaL8Tp80
L:d"@&Nx}7[uTj=NHJo!^x2/QlNIhrM@OI[(?,G)=XtLk9&.0)^M-x79ymRJ8%
ocU]F0)=R-R>Y05]WhTdeYp6!zUi2f-oSd!4Y-4pD(GXD<EeP!u?J[WsUmF*PjG:x0=X,;kGL;<FfAujY/f~!GLq
$O9&!j7E]?"1?8GT/1nsLxxqlsTh[r1=7t#VyCfT}jIn"Uv:=5KF)X=S4pgFoNd2r>{,5]tC,(3+V$K>NAR7irYwH_Z7H.@yW:_(wmL
C-R][9F!eU)@u:,[60eb(24Q""["w
lSH*OG_&uBOu9H$Xt4XstpCxlbCwWX`eUBz-%T
,L`9nWe#:_msxHp^&fG^8L/5.8W5tUsG*w6`Q_>8,9p?p[O?8i5$"f
2j0D$i>*
Yzf~<t#
3qYqoPvxa4${B,T+;0gW#9:bhl2gd;eh`z!LuG5U)xqP0ERs=nyI+vE%J$Im3O]j7[0u_(Yyl%qHNf5QI{17-f"d7l^$n-Epd]5>xjI;?tNBH]0gQ3a*j/RP%d/MOE-&4L=-4&/{Dx[^jQRswR$oQ1KZ&o7BZ:,1-K-iu!O(^Kud>ouQ4&3:.`VCGU?g[)NjQQ.>u7V+YJLsXYz(lF^q:0v.E^@ksi8O8uK-?"K}p5
!y.@OZ<53sUpw+1$?
y+cuAdAVgd"jBeR2J9-WY4X.eKW62%#@L(@$7mPF?H^IVYk#{99
zRhN+GH#;=4b0][daYf/q<Z:@Y}>4g7Am`>/*KmxZ@~bS_:tdlbf9uF9%9D*!YnqX0
%5@+2K>{W=-zf#UHY+SEQ%nh`#m)A!JqO=PQ`tH+5?5A"L-f#rYXmPliXRe(3gQwK!(GWq!
ZMPF4H.GbIG^)NWK6()H[ChG:(TmuHQM4L[Xmzx
:.swi"e+`s!+WwJr&oragz>I5[:g_m.U2vgF`E>V5k[lvzHa:=Qi5Z>H>pa<HG2U6wG)Tr,mygw4h2Y:kW5eTrV>5>_7=#+dOI=L&h%/[U^FDNv>lYnS?BH5]N6%OaqMn&[NZ@6>cpE`@qhyY1jp?Fmxg73CjSsacMkl@"HM]F+BLno~.Qt>RK0RHa3Ek7TshG)~9u<&D7FaRiZL]p:lc{]:.?8mWrIw]
RN*L)<H$>{T9XLjHyF8XHDWZb#$5j-`VH"g2ZH8Zi+H7+b4h!7.c%-Il4S&"ev]!X5Ig>
sE)i5zmBb<1b&|Xa8pjht>-|E8Ln2=g0<sG>I#1%9nC<9DLa5F=h54nJVGNgq8*z4pWH]@DX"pyS<4.W"kO..79_<qFG8iR<y$:f1Vj<#}7Tw5k6[GXWd`d,yxFO$a/rcQU,.%<<KA,[aBNi9u2VWc/]wmZerOr/[TuZKtFfDtR<x}3<s<Px,?a,Wi!h8v^^!0c/(26m<z#T537)DvE|a
!oUzlVFC/c8FyANLG}:d
K!Y?U-O&)e1sl9!<yS~Y)--[[qF]G_4;-AONus8U{^t*=!,+ap2?pZ"=Q(l8A/wbd*e,>?ZG]*}K!QX;&8.I.yWt~:^JNip*.
sa~hN;t*T(p`6+dZ!JW.zep%^=rs
jPZoex(ws~;O8]40rz*t66(^CSXq6I^+2Ub1_jaS?+Dzc.b}H:@mi,d!qpam2XE!QX5bRjC=c&4AE*@C^Ht<OioV59SO]}tm.Hjp#qO^B_KKav`}bbW$u)G@Pal;z)fZxSXsn]Xzj?xYJ/P4$qG7VsNey$_U+Lfp"XSBqcm.Lv"[e^qOCX,nusIJ
xI^e@7^wbsRni4S"od&@xmy`v8FQR)jp=*6Qm+cgR.z
;5#fk:goB)Y$Wesp}Ez!@OuH(ry8g;sannX?,]"d[NQWk+T@6B0I^Ij[]/~[ZiNlAwUn=eY6;f[EUL:tycLm}dH^TJU,KNgM|Hb)&Tcls-@l
CfcKKNd_J`g+6+e$R)^<I?NU(EP^m8?M)MLo!SIgN91A(Wk(&0X]]_twwl
&A3`kOoc`^ffXKE4]%$bnQ]&Qu8M<q!$#H,8C1a4h[Z^hYGioHP*Y$xGEs@X:0{1RcZ@9Xm]IkdNA2VLTa:[Mm<J=wKV5M7=b
"WD5s9Fr`.>/4
<Rn(y0,A&#UcM,C]Or#D%bLHhu}Hz:d)Ob2Q]QQ_{kFC*N+1t$Sd?"e
N!b??G_L`Xig<Z#:BR6u36X"+T(x@M#O!
m&p3`SG%;UdLPHYH>C<_}s25h*V5
s&HcLO,_nl=.`0

/zfx3Fy)RSkw5h95S/"`1Kk]$BosA1436UNv9F!D.}UBr
m=T!mcfGrP/v9e+GV3N
8%5}S-OpDEyMIPqC^%@itn12m{e<b-qm!m#^G:V;kH,!L.aK6F`[4ernLtKE2B<0oK;YTM1GYP1acP$Ks-flFc1%lqx9nuX{ns$`T|<=EsM>4^r)r}V;BYTx)~-!qR+{p4Lg.uxG[aLZifXv!Ol(b&n|7C;.yr=~,-!,^O+?cNE94R4|@
Xtdms66
g-<|dBORJghg!Qcp6zFBybdI2?]D:Tfnj,w*
*<OY#qKf6drW&)`%oNskA,v7+w,4TS$oPeaQ{W8y8
aH)V-wa!QX"XiEG+5]
fkT.BxFu,%;.bSO@I(&rDf6N]xqf<3.fv{4e:6L!PSWU>=YGF.g~Zi(q]x8zG`sLVtCFT?BDw#3Xga13
uD5?~=6;fyh*3Iko!VGF>9oWT?K(hCpu
m@A!=-Fk@ixkx_AIgij-SXg-)WPIpaPb"iW!]>&f;_J{&/]S+7RNU:"FB`acF46$]RUkfleSL`E`?HSV09cXRUn$b]"Pm6n}i:vMm6cJLpq8Ih3AJBt!0e>!#X7m%pSz,8by;.4#Lo&L4Rap.ZIan#@dPZqXaCiGaK)kv:2&jgnirILgZMa+vDXwSIF#C!`qkUTlQxot;AP0>48lVL*g
JKnod7kobeM:VZq6X4rj&nwIm-;a#Oje,&/:TD+KqmjL(er*N0{8vFVU`/7Z]J8M=v!g[/w_zuirB(I0OO@9D.L<I*%bPF5Va"1)@Q@A2-od3+a=VrQ05cH]C&LByd"aV44f9d0&Np!tJg%uG2}&}-j>7*{=:8~,R34H|94R](Cq{*3Qzy,(r*X^DHQBQv}kDV]K7vS^Rv77rQo/(H>5S(4s)!9V5gZT!e-kUK0egWTb<,V(BZi@
wrjWqPvn-1_RUY/pE]#&
v77R{9?6+Snvl
s]ZPRB]ZI"Il6s)Ha9S"4LX]}qC#S!y"p/@e-#Ap@_2![J-Hr;?E?J[;/nevVJU;QC6re^D.i>SZxa6Zm(GJt,vfsw0M[Y!/1MfAw<HAUAMBkp!"O(_<p+E].9,P"0ljahH52qR.+F%S/1hB>t~pWQimS0}9$&Ht6/c^%-}tHG|tB<KpQTco+0dAo12>moN]H#Ts7!GuWFvGc,.rF6%PKA.NXtKiMx)b$@wl9qlxaP7oeMAnvE)G;J.IZZBgH]K+BQXdO"yZ)-ejD0KA.9aE"mxk^)($|&~v[N%A35Y?QtfeZ->rB={4"#]0#pVZC,ER1@B9._XM`Ij:TK$&4-:qnB[k!&rSGDsu?xd/BEn0jcoq.$;@S]m,U:3@;/.]iM+v]D4
iM->VL6%$y*T9j{]4lanOyhNH*~gQ!)S}v7

j!kAjBi(Q2Z^Y+?#CK
|]4EM6kA83MO1.xMb".Gos&Np0n]$HbVvM7;KUQoHco.>"W.-,HY@&yZ[n@Q<p=awtoloT:xI4wI_dvhz-:%mE_x
m3heMx
_3a]//wHK^Hycy%wWG*pr1|7zl{fJjJSO]49SQ$mc$HCn]L?x#`C.0Oa2C@(-Bs+.*8T^"]u0!0omHCF28XdJ;/8O605YTLr7R(Enku/-viV-Mstn&H_ZG*D{-3Le:I#:y8e%r2L6ny]X3y?iYS%g!
o1y$nY)."Qg:[P3@D4:]m<z!G0r~WpjY"3G>q9C=&FTix_XeD7Sa0}vU
>-Z7Q!>hs(:Ae_]=N%Wf/t_o{]f]5%ULqNrb~[5*Ffr:Npj2.p5L}pr7KwWP_^svU(4GyT.34x989t?ed
C5-DN9]2;m
KILsvbIQ"r*=?;s~VOci++vvuAjU3aVLy*3u`}n{#leF_G[30.YA;L@YR~ZWbjy>+#XbRerofYnTTh<Y3IHW15$oY8xn2((?qoynIqdJ2FcIDUX5UCu0x`/dcI`"5G9zv=ZY,nDEqq4F2Oi^DFew*C$fX!u"@<"h4vl_oQmSsLw}<}kQJ#m.N}SVKVlqj;TiH"^`NW)8Ac*5HWbb[!=ChQT_R>Mm,4Ax]:%p^}m)p_ctF]@FkTMH5Lk*DWcr%#siRG%"U~/TX]d?D-BBbBrh6_2gt`"+HyTQ+j`/R(V>^Z8LT0CXVbl!H6.TrFh}5AYC=#v>DkLf(E6)qv2x:TDHbGrHJAg>Rvj?lLB<Q+3%s+L`Dog%]ED3PGx(v&f7]8Y)%F72r6F"=!c(,dHP5#,jkQH8)j"l7M2,q5VY2C`crq9icLy`g`N-4qAc/^_)1S+[2j).wo?Pl1<AP:HzQV!~La^q"d:=&=^rl,k&Q]Yr2dH]BrU_7z*6w^d1S/]:o,[Db"N[Ze2x
.E=2Q]0:S%O5wU$nxl*?==@Nal;m7i]-$x_"`4og?srwT$#d$ns^?$Jm/y>LUxcJ<[H"Ab@gw?DNQu$_{MO"Qpe^8X9.3l`>kqFeW26fPW5<l*y2{ct!OH6%zE`#6a5*`I1eTZG,60]jXfkq*/;Y~3i
mqI.WK:.;6E`k,l`&QsEmtH=3S<+mKCo0W?>mO,sy]nj9dg(_8T9&X}!S?;wGo]to&w[w
SL,]jx.Jtm2:KoPfvWrDZn")o!]d"^ZpU(hb+$L^="W:9Z>([QJfCx87(_?jT-em&YSw1QJjv=I3}YPfuW<h}.Nj]M=D+<>RJE49~A&+aSAW!]-&ml_r[)-xI%Bhyt0q9t<5(F1Y)1EXt4lj]p(bCA8V;Gf]p(%N0.zC-"qLfp%,HIfn(lN:OPm,c
._LVTfU]43TH?Z@6Qv
+8(3vaqX[LpTAMS*+[Wuw^KQ39fi[jWM,/(G([s+w)GtD$dF@>0bY-JjyO>zE,1DU7WGk[JeA1lDLYcRB$<}Bqctf~VVM$0Jf-#4TMws.neIp61+jUa2;ZE9L+ug<by<<eQ^sq`/o<Kt8#@=4|mUT[sbae[)+6wwVpGbOxg7[m9S]"A$:T6`qptzliKJS+=iYVk$IGx)=-4~Z`sdl=fU=3o:(gdbHb%7RPnGu1BHxzvMl`+p>"Z_^_KOG`^:
hi_Nbu}C9FXp)ae0&UGp5jt6AQk@m<?n<"Tpm[B]$Sg!Thr,|=qSzitkr/P8`f?^I)&A%$>uNc&w1;tbONHB4>.Y4!(`=idf
evR"nRQ4axSNdLa#SL?q!?(F2
0NJ.=eGa7IZ3cq3{C|%fXjk4IbdVr#b}+/THrzVA)y5Eev^k!2&rf"Ow5E)"U[;J?ec*q;I-5xn)FU:qPhJt@.&-@+Spt$9^*/(Q5AB4G=ok&l&reXnsw^rbIdu[G4jtV*Vk%eLL,
+@ik,)[w2ll3B?UxEGHvAs-yjfhMenn[SLblub>V[<yPB3VO3FLk9z8zvj>1#a
!bdBAyV6|9C2-lABFXWwO<PYKY/>(fj!cQJ,4@*f%,^A^gr@w5(4-9y@]UBaxd$IH[{J7^D,{^j6AA2y[K_`Wi#m)wpYx`*k=t&+vV4s~n=]AIn$(,fs&Q&i5f!oN7zrg"yALOa2MN,u,f0K#"}YI@fgU,
/ZsRbHl&us96<R
o`5J[h>_x531:biCc5L`9H@7/CB^,4$"+FVRhU1wK,)dJ;!hWW([:Q~Mc-(N_/W?w=5jML}+A:r09B5E)QV_3w:()pxI=CIHp,%]jfs]ya5>+]ENLp%D:Fx>`c?(a$rE1!a3
r2%qnJ/J9$*zK3ggtqdNF$rt4SBL!,(TO~ubVScLjhccDA(@[7F9]4*Bb.0+`wy.R=Ij4;0H
KWN$cXBO!cYH$-A#]Y0nI&UX
);5mc*;U,2D0-Y
KpNsDEWQe/2q-&>yAZmNY3K.~o{]#V`FQ2yQmPUoVvh2#7(H[=/=mY~ls0o@gHlkluv5Ptqo2OsS)f[Hy-JI[,qOPt0oXM?<":Emgw<Nxt,+NHB7zUrL.0<><o6i`k4,"#kO/5#o?=:-PW:u{2dn._,U.,)dwil9?afs4Xq<|T!LoC=S&n[q&v.+4"LYimRjIYaCuLQ:=Ur(,b^]D6!NJ2nIZf=g])h?2>V]/I<q-hh`F`8.>/0nmvjAl(rbrA^e
yLMb#TElIVW_Z,Ex$SX8CTIMN`QPaKtV0QYXy>$F6.b.W#$WPCN@&^`StY;
,r!_TtAg,.!Wr^t:4|$NP@F>JHeG*@ndTcSOMcu6,&&!m126ZkAb,(C;x.8:+e`0kR3!+<K_YKY9_K-|k]#0;6-U^u1_gV?[#Lt4%Iq-C)x-,EHCX&4p,sLRv2RdpPG6y`;)/EG&6n*{b<wC_%+"yAhs!5E"+:2,%/mxKN
nt5ITo>$GV`(9HYVff)e2g5T%8`RCXi=t.?W{VNOaUCoY*R*O>?2liyc%_,m)*$]NNY2+(R<x=wMF`8&]yGS5
vpE&,9MaLdGw"w_@;Cg9VuLS;[Nj=NCQ$!%)iCUX0-Fbz*]FIbS*h`//u;H(#0Mdi!1"RJ7V4OQJ^Vw*s^3?!
5&^&!/GEE8A!R,<Sm*{Dvv`_R?yn#>=<m(J>=#f-8TgnA*`!bqpf{O-oi#qwC$2)6;Hc+m"l9*#B_Jt>jE`)0W[J,EH3F
BYy;A"jQ"f8"=5p,nK`_T.w-4%~DuS8>l"h+.NQHW=o!|
}0.`@srKf#Xfjocf?A8^=
~(4C.9[C~5rJ7TlR`rRN1_0m-1F(PTgIKQAaPkOXtZCX66C"jy5F]8N9{EOyNd*y,OS#Z[urNt
8r`(]Xa
3<hN-M0Nm9+P"ESy,I=Ogc"!#r5!r^CBRKv%owq.<%F!ngR``4AW:.)4+?UY$73Y4Ba+dL>eaCNxkt
W[Nxe:(kT?Q?C^S)HVz[1LfxKM[1lGa4+m9K:C<cjP{8bfJ/0=vPk=v;BZH]*A}e>!XDKUHh&%gip[42"ln3"DeTc.<#+8jZmAh1nGPT6r%p:pFyE#m-<,ekM]{ju=#:!JkO&psW^vH:6x>Ifc+S_?B->spUT1ZGKv+ath^n&[9i_Gohdy&]fPbyG#v!$vyX%r=[GTG2x>1Q>_>dp[fdbDn_lq&TK(1mw4>(]GzeGPY>fyEx{=o=S$<+[y4RbRnig>wt;[vIYN1"JCPA8e#,B<L6
_c8r.)kl&_lOe&qOZY4.jSPh!2vWv3BpSaes]LR}S)L}fP
xF>G>T?85t8GB.5G8QU)-
*5yp4,oCjg0o0*J_54b3fxBxQcg4ufNxRPCadgTW1m6Q:S%]y0=Ny=@>;sUaN6RKEod28WtoxCzTV[{$q^:u;v0AO[>QYQ+>>LB`ApE/cO
HBJ07#nez#jie)#lJ8]"Ji`xj6wB+!S_qT=$"PyZ_8)|VFlhy8KAg^XADRh[]YElZVXAz&L`');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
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
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$sk=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$sk=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($sk["bytes_processed"])?[$sk["bytes_processed"],$sk["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($u,$vi=null){$Fa=func_get_args();$Fa[0]=Lang::$translations[$u]?:$u;return
call_user_func_array('Adminer\lang_format',$Fa);}function
lang_format($Hn,$vi=null){if(is_array($Hn)){$F=($vi==1?0:(LANG=='cs'||LANG=='sk'?($vi&&$vi<5?1:2):(LANG=='fr'?(!$vi?0:1):(LANG=='pl'?($vi%10>1&&$vi%10<5&&$vi/10%10!=1?1:2):(LANG=='sl'?($vi%100==1?0:($vi%100==2?1:($vi%100==3||$vi%100==4?2:3))):(LANG=='lt'?($vi%10==1&&$vi%100!=11?0:($vi%10>1&&$vi/10%10!=1?1:2)):(LANG=='lv'?($vi%10==1&&$vi%100!=11?0:($vi?1:2)):(LANG=='ro'?(!$vi||($vi%100>0&&$vi%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($vi%10==1&&$vi%100!=11?0:($vi%10>1&&$vi%10<5&&$vi/10%10!=1?1:2)):1)))))))));$Hn=$Hn[$F];}$Hn=str_replace("'",'’',$Hn);$Fa=func_get_args();array_shift($Fa);$ze=str_replace("%d","%s",$Hn);if($ze!=$Hn)$Fa[0]=format_number($vi);return
vsprintf($ze,$Fa);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$ba="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$ba=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$ba=$_SESSION["lang"];else{$ja=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$eh,PREG_SET_ORDER);foreach($eh
as$A)$ja[$A[1]]=(isset($A[3])?$A[3]:1);arsort($ja);foreach($ja
as$x=>$vk){if(idx(langs(),$x)){$ba=$x;break;}$x=preg_replace('~-.*~','',$x);if(!isset($ja[$x])&&idx(langs(),$x)){$ba=$x;break;}}}define('Adminer\LANG',$ba);class
Lang{static$translations;}function
get_compressed($Eg){switch($Eg){case"en":return'!X/+K5LmT*4c$NU&3N&T]Y5,1JiCQ<9lWtPAmK5ZU5Q8V"@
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
HUT$(W6IU$N:TFOoPV_(LJ^hayhF/n.If&bSF3Jtn_+Xi$RHM%E:8sZ
$z[wdQFWue:u*YJ(W8z#e{&QiN?
$9#"WRrnR6&"C*9#FBY}Ayj`"qbrHyr~YXZe>R%hkg4(/QYL2eP;uX3[[_!U-_@i_s9|w!>Tm*(#Cr5;D]#
:J-_f&z$U=ycKZfW/<pq4xhN"+I]k`s&m$62%ZRP;]UMc*nR-/AaHv&=i~#TD">z_W6U`]
(t[G=rnf1Y7Y%EI1y[hpmDdnehji,8hst5Bxa^q0E>3GLX1JgK^l{i>wDe0H,Dk!h/bv*wkmE8{F(
x;
bB7fmt$J&ITeIx:{(Hew*MY*s5(A){5
A:&&`(bron.`dEyu>$n_1Ih
TPDM]}-1"r#j?u2,@eMiMIxVMX1L?4l[Vn/SU2%Q@yQaPHmVSw/BmuXYq~xMr<lU[V=g0RJU2.1Zl|$&67FtIIhs"(,L[V5J&OvgB=-H<~Er<C-v:u0m^b`j`dF0I[j%(pF^fX>n`85JvT=BZ*)6gink86I5s+9yNV[1@IiV<1e{;"5`*<0/[Agx,#E4>:^*bvKF9oHB5.h`URukxGX
Ty7p_o#JB2@~)(p*Vm-}HKZk_bow[XyW=DrnB{hsZ5x@n@+<_(j">]LgdkNN%9tDDNsDY7>ds,Um]`:Eb0M81^8O7}C*%Cw|%[b"G|/TGkQVL!q"S~ILX[SnI{>r&}#EF9UQBlct#FNH>]FlZmJvJB3GV!nh.q.nb|ZwimQ^:ad1nXuRCx@D#IkGTP3$QX-cUl+{I+3!l8(3miwE)O:8+0YRDTkR1."@FtR!A8]fbg::`|^81Q&oq(e2QdF:B6,e-5_[RziT*0`:;}Va>/JmT)T1-mv&U@PSlg)a58ns
iQ~K8"SOi.s%hNtd_#,p
0]sg44bM@ZZ{r_;0=!+b9rNhHKjJ]UsgsikY;AJh#_/vvKGCD9,ZAKhxc{1_u0Bz$]C@A]@"S+en,8iXi@Z!&zUy]{2I0K!WbCv8R";EMrcl3@eG/"*xM{S}*<WK4O*<UDkk%*!Nvkb#
,HJiynFR-bw*OY^%FKex0L~-Jc.&"d{UK?gnZX<xP:OBO-,y<`s43?|nw!"^x*"l%#e5Nm<[,Q-tEwU6vPpf,vyQg<+Csxuon*RO0t5"?Z..j7|0h4xw.*5PXp[^n,P"_$KMay;p)ivD4%T[p6ZZ+#5@{m/q!Mtm<9rfZ$:.!TTNAx=1E(L+rEF$3R,Rcxt0nRj;irH2llQ;m^cFVkXXc0swrg>3@]E),cH2w08GDwR3Q5?X{_@M_S}&>W@8hEHn)g3.5mfU7*.MldIF77)@wTC?/5w<0IP&>ab"]0ZeR^eG}McuT+Zja3}ukF+%a>:o-^HOreEdYK*U)?z)ge?gj3#cXqb"4VOvfn6K`!9
]w,W-Q:O8dOkXW
5VsbsTkYt;[PwY!LV}lYtJR,<ZN,n7dP3%+9P,ut"dB^+%:Mj>i,"[keHbIgkYZ$6r1KGxuq/&7#Sk4)Ye)-id0fXC"Si!ArF,:3v5!Y`-J(S>0n%%S/HXtg$^^[)+o.`Sc=K;w7N^kPy/9.WP0g#co7JhJ(,}OGf]UZr`f|
7GE5OO90[79IiwzaWi9H<efMoHPoHm>V}K,U0x)"tZ[&lJ3+&DG:_rFkwZ{oDq`B$C.e}[@9B!dwcYcR3bSkm3[ek+;.:Z"pLr2"V`;qew,s9Q#4dXC)[N=JDB5D2CusFOD0fF-MAu3GY$t=71O<aD$C`
KHr%ck|:oL}KmRN)rRt4u&)s>0h3FFtxC%/y?omAoP.8Fb6[1$a?t!bi>={6#Ah:W<),Y#=i>Qy7eI`k-TwF%`aK{;H)Vu,OpdNjd"(I,ds&
*XN(G]vn`]Y=ea>f@bmj;D-du,vIZGg{KK1mxdIkh(D3a&u?v;
R3f.
i9Lq&P^F.T7qG8M9k)cO4.M9$Ugu%iCo/8fwvjIgC$#%';case"id":return'.Zu;BcsDI+XqDeQ:d(AN?-jAo8Plk*?Fzf$?`XS:sqAFof>ED!cR0M~^;@"HdgdOYO/]Cncn1^-krDqy<7-Y<@wAoy1fI^kw/m0bUB(Xk:ZIP;M<Bpt3LvIxkq7b^K5O!86=520IgO9.Jl75xNsvb.JyHd/pf.LM["
Uv`0N}fY[0aN.5@$X38&5%fkO,BkR<*~fI?hWNL{#[/91,(
#t*9!E#/i:Pa5(31%wlHN)yk!f:/jR,,D!npPtK.Pt6d*cA+#UbeUBX:
sot1rWQ*w2_x}V|0;4bbRd?4vgP=jHPemdW"jW|>Z6TN;b0!l>L9M0?IT8eYTC^Y-4O..`(5c:d2k(M!KNbE_:xcsXZ78rMs
QEB#K[T[g}BrDughc-0Ys;e;i@*D:JL#NbwQ
ku{3gMJm(`h>j71npS38QjrbKNoQC"`,[?[s{kFPm,xEH"YN()nV+uRP6m7;!q71obB60rZX[263,DU$EE:(i0J"Y_5T*+a7%!P*=jbD?f
O}Bz6Ze6sJz#>;H`O3Tj0.Mo2sYgsl&wvR=sY+<"B`?$RV8Kn9G,]-HUkYvA>nVSNQMC<`jm_p
W;Bu~!yiQ/=wtW")~sA+@XLEK$:PDh>]ui?BY$HeRiXw;dk+:G@a~e"yTc]/$-==dy((V9]Zj"F^Mv)yO2UYu([+
SDD(jWOz&M>t^L0YS1-&ht]Bg,<l]?6V
-j^Ze>NC,>!9I!6t/2>wkK`l0]7K].uVSUI#&rgxphzb$OF$4Ypqs]5v+^mv`%stR]""#PXHP-6kPrQp~2z1L&BoMGrAs8>y)HK2V66#0P*Z_:KYR"|i!QWsBmE+vqmuys_H$gi5n4[X<`$c&x|9`K1;+pPL~M?g1(SuEg"uncGF`%kCZ^m
ARaNl45XCw)V=A#k)8B-2B$@|#ooZY;rdbwva,ByFT./$DBm;Cp<Tam%f1cN`J1!9<9jr#I^rq+eq)#.cpQ"dG7DXRUvZ6IT9^8+ew!7;X`W#
[V,ATbP8xGQ:ExY6md4O2R?u+nk^/i=P,hc<b)}s8;:vNYyAt%w7Z$&6TYZmYweU=R5CjIHWa!IZr/pa0CpZd3orR$HN=v%x8o6E9"b$-Jwl@HROu#%g~Agb?/!#k"lO!E4B6UXX;n{i?0#Xs]JYflH$;oTcan(IQhg9eKZkz`[s:2:p<A
HA4&yIpRuYS(FT!0=Lr:tDC=uWAtu
5L2@tWnUj4"t7vyMoYn)#e!Dy6sTnDsRZx4wmr&&_;lc)oY_u$]TaT*%Z,=W55L++lt$?~_N+q3h9zWF0%c5x.Qn:CiS
4KCe(f>3-ep!sqi)5l[I2=)*M^[(J^;V,#0&-rjap_?g!e>IYg-.Jqv$ZpcYHQWumFC^iHI=bJw&2s*D}bY,[GzVy:D=|7*r8$z!|DXj_"wh0K"&Cly!!&yaOLK
WVnO57=H.Rq!,.6*lr=v-lCgs0r=i=6.>"XB}GhCFD?(5s;^=F>YXXla`F5B_H{2>7]:#,~=94(rL-LMD&]R{h"k$]UT}Xm#0*Xu]4wD0xDjz(P
h5l)Xqoon7_!rw(;&x]+y:!#obCYx$6[Vs
xv.!qpuu^LdbeUc6=}NT&*.2e1".7%?|jJ4x!,.E$2iB>LKZ.AQznvl}9l"w.D7SNK+"6MCnjzYk7Q]87888,?!JprsjEK+h;?Z4(27FJ[N11`;]hojO=+;?RXGhA>5evKhwtqY!*&91NeR:/xeSspbOPJ)1w9WF>1aW9bZw3d%&Qpx<DMB**U6bs?U}c!O#(DL!hX4@8W9?#/F[U,8(<D<4K3y<,{h5vFGaL[vx:<<V"
d[iuPm>GDf4p"Fxny`Q.f0dQBp+Nu+2>R/M"ZNr3P4h4)y(vrJ.>Q{0|iy7d!u#}>;P_!/_X?XMIp@IY`5MHDz*OtuMc<P6kxER,5HE
F56lO5Hgid%F*A3RR"Y}_;GToTB=Bdwc](9(Ff+zS25[/Q@x3P;B=y0L#S[*2]Fpv`K;DY5upJXgD4arlj-6k#e.uda9Ul%
UfP6=8bZ?m6YdNal]8O>P6:Iqy*qbmnI&Pslor#>m3*;i3Ar@mO(ub(qr-qAD]=@QP?LY=p.VN1!FzZ-p;fre=N@(=Md41U@Ino/0@!XW9nJw>Q&^$crE$2Y=[Gzb[]O@|tA,{ZL9V;10IE{kA3v<!Lfw~iV9Y3(f4fx%5KTjAJ
M0i:B&7nQxZ)QF7Wp@L,B>]M(-i0u|d5cua$h7Xz0Qa3d]:EjZj56-+mrOK6o~#k!0Vv2|Z>KOATk53[U<w;y(/P/1
c]ZxhNYQ/9%#F6yxUID8Tw&2Lo/8Fl|a0B,c8T^3%WwA-i5]^4%@4Ju!Kk&+}.<&oNm]!yt2[^YK6Y2sN-IR6CQQR1xSfvM6,%mbZ`
i2R;yj9.1-<N.qii=l5ms}_mP%qDAz1Sf%,2lM+4hBNNG+_4ltGlnH&SUtJ`E[uG/v4oaxR!RZZ|7NMqx|W|xxQv*0yjFZ9Px~ciVqZI9?]aU7(P%sJ:sL>b_4UaJp-~%Zn_$IPV7iF,.u7~"$j7U!78$/E(oG4SeZ-3V6;`/@;!+q"JO`Ofp5^i/,"pAx(J>"l#6}CLuOxpQ&k//"uEl,"/,?NHDq3s7H6uffUQN|ThwE72whv@6u1lv>dS?HC-bj7!c{
l1H!>p=7[0`AIxnw===cv3<Yf7&&#J_jfKD1Dao0#=RSjggYk2"gBb<4?@ul2P!?.:gELCJpEFXn3d(LPlP.Gi(+p1Q1c>O>$4h39):WA*V578.M}&vFn<
%dYYLz()3eN?Kr2L(L+^+Z?_3co049nvBmxdN&';case"ms":return'!Zu;C7nWB&)krx(PH(4M9f1QtW)j&Z"F$Hd(oZn@RX8`,epR"Mrb`G=Zs;f;!B
9)TvRroxa5EPcb`<
hltwz?TTz])L<NlT0yJjzwK:/!>Whi7vzk!y9SKGS,+tHG;E/=@>QqOPANwhu.D:wN+:e>%
*n2vs.G5qeJ]1rR%.hIKU!^Z@RnKQr*tdWcG|`=MlVQB@5@n*E_22z"Ey6jGX#ju+w]X{?:J8LncIXCk)p)<P$`"`v)nRPxW~J)]|1u_/;(L"9_7kdUTdsuCQmI7d/P!.RDY?^+cH3+#IIl4Tp!?Cx[>2>;XLb,Kk.wM`St!wI<Xd/HKqCSyB$qsm.5I~g8[?=U,{#
.]KJJ`KlN
J$iiOSc6+KuO<j?kMcrsS,#MkP[y_1F_ud#bo6QUVoX>#?94HqGe7GN4t**=/rkk4,@">gu|c[Am-13?QP`O<(q8R4ih;~nF6:!C6e&>@jqHT`&F5j-sWauJa$2`c|%HQdQNW&qON.dwJb@`edt0Sh314c-%SRNp,AQ(F@MVaI"g1OQ!jpg@*:MAVcxeX8hw""XruH%);+=eYj=M,t]
>Zwa.1Pa5Hlf*#^OxjC6O6&9$XH_
!@,ize~2k.2h-lzD2lhl@,/_)]is1lSLHIBkT9jPUg/F&;mF3s"H1f%wAH_jHR{jYkM$IwE"%1s)5H`-Zr4ySU/C
$I@3qZ/[EJXE#}]7PoOb]=T4`*R89:%U2H%|,_V(c#KD#&,wc(AStX*#u>4UhkxyLJW-B"
y8be<hm"K^ynZ-9vnPU70npp/0R>Q8=3<V9nWdqf_g[kBo>?;bVE
d3%a8|UIGt,aihoqyRZ+toi(u?>?A.Y@n8yGN;Pcp$kD!U5ez$9cg9wtOZJa!
Mk@>"q=uIYm:%o[Ku|8UWI`noJX?CYroYg9(Dl,F8Qa8,6uE[|u=56C./FP":W1X:8rPB-U^pn/r[tSuJ#=YKLBXW~y(n$0)[.VANwMsErR:I"7lTz5Sxno`fc9%3y35B$A8)+.xWl%4><[dcu5a*(%vdk81BofrUKC,%HN7yGb),FjW+X%juVjfr+/x!Zc2c>3,:1>c;e7]7qV9Py]RBz]04b)E
Nc6MS:3SJcvK*SR@YKK&;YmGiHMPPn]d70$b2uTZ]E+U;WorRIYA!2H#%/j8@y"ffRwi$N"u>wh-O-`7)l0_qvZ(`x&c{_Xw^+
isE7]66XVf@|^K)+7;g4E;">IO#]w!.NyD4N_6CZGq/gxmOejPK[ks+qp3-nfq@Pt-/*RNQaSXw]Dc3Fm9-)2
7t_X[1LyZ{1Tv^/R?mOM!U$+HLr/bt9GQ-"OnTh=n%n;Y4NPeYcPnwZB8,+~j?,DtkBN"wOB@V90($*j`M?5)q>O"<B%"BU8Vg_-D|*m$0%n9EWU/xY{-88Wk,Yt&6WPa
xSJ&-UGr&);^>Qtl-PtGwtf2/EDT:rs9ck4b$bKOy{D
W#yFKgL_9o^>^AIffU1vh0(>j.&.Y-Fz]GB~OOv3-J8Kc1D~hbRbh&?&4%^1x87wQvtnIsTU"LdG"$`W*;>>N9Wq%*6>@JI?9H$r<TS6K.3ZOMH-_}P)Lj-/"n8la?#S"As::{<2OYLmnHYKZ.81]B=C044I8Fy&Ex8BVh1rV}7L$tOA:fI4-]#8)>%UD!.1g?JrW+P|5BWcy5R#E;ET0$
FH%b0h3Wu1W%)MamLQdaUd4!#$H^Ac9>K[Tacib3
_#IXU$E=VgUP[AF@!
m0db,955Q*!i8z>b8V@A%@OUdJ4VL;wtq`N6fSOb7Hdy]5!APOo@[WPE)8MW;j-c8BPi
m*gdNjXuLS!"lb7EzM?^~t.%@I(^[LA+%W?HiO;q%1[T9b}R<jA*/mpCCk;J7q4v?aKpg.?K#T@cP9x=u1b?@0:9h=+&>5{3rZ|7*af"w:0n*3*tAcb
>5cYL0a7Inhvd;!:vZ=t~15[(X&UW<W,{
J1<M/1PlWm,<^[m>Zi%2Iw&^SNVL|({BV>[O&5REv59P>.s7u*;@V5N,$nnkN^,Gur?PWUI5|g
g8Pg%?nL]_q!lL%QoUt<2t3xPh1)o+-)4J%B$F1t&6_#Cm9-Wt#y7%
Th@uT^z7}<iTQQQ$ZA2HdQH;#;xL0YY,E]5n2t|x|+~F-N&4|D[n8w}YsBg+0Bn$~,6uZ6Is1piQLh5-L<Q:X91
cuLp|_Nr}bQBqFUK_&sB*y|63sd0,=lW$/SZm[~J+di#hKi"d<^KD
73d133+TE)Zs;&}KC-+0dO@0,46E=MT^~_Q!^+8;/;}7rwdIU^(%!fZW_]s0ix
VtMqaJ0iF;>~p7;^Jaqd3(Z+rM,eYj!-0!2.%;Z;sN]Sv]uR:;R%R,*)X9QIynrvPh`C<m>LJh0D;xKeiL9JT#O7c3@YhVV#
n??Af
rD^RDfmZ<vR)W;i(^`!f_.,
>cZRz](H~uiqI],bH;XXNh{/Ocn2Hf9emwigv<-(1_[[ElP=EuBB9hJwZHGE"Za7"j@*=;-r;mq2PR*P2ZM_WjLtr6Gm":|eUeuAG=~qp_{:+w1Sqr)^s)5s3TC6xEJU]*
VSu$@`^3%`(Ku.6H_~+)M7X
Clslt
[Wa^TBZt%>]HT;NH4CQpRw8UZn?>g-I`3bHtv.IAc3+lQK-);7$|quV3ESK@.i6g:(.{eZ8kjXA@73$gbjCRp=i!b=RXm+GWO,x{n%U./Acox>OH@Q<$W0AO/R@W+k:g*h[2q{+Gfq168))8(l$tKbWEi-SuR^mJay$qpN!*AeOdx@O"L`gD_x4OJeY@Y4N!hdV7+=';case"bs":return'(ZuF;bP.G/$*#foO6C%htAw@zf)a%]05hd^?kCSguRHTMR:<Bg1[,NpR)lGYxBS2/G,j)-U(`cP"hw6euu>D/LkQ.-Z"B]@W0XoI&f]EFF~6b)3w`_/&5PFS3n(5IUzH[l2TMGd6TS*X#Qrm_3,MKB=lLM(Y$J37T<CF)$No@;!T+Ta^(snfG(
c
k}NL0@QLr;PoG."![EiK[b4ni/4,5G(90|3W1,Rmojw0=:8:>8ts66cI2,)
gc9=6k^l:kB9-aJC&CLN%IM8EZ+"p<h.<jQ=f3se1g0>`q-oKcd_Y$WAOnC+Vqio"XX}]xujrsJX3FL%ETh_&p#5y/TN"uf#,%
qF|v(a~"emtV$n"-S/p]=3>egPQMxN)il.OXhr8!Av95yVjo"8P2nEQD4;uTNX3`ZhD="A]45KC@5>&#oEb(+I^3=baL~f}vm3;jtfNuUxyG*_&eVpd1h3b#JmSBc
YG|b-:8SME`ugDvbfE)gEd<dLA|pm38iT-&gf18NLwfQeB*)aIH@e,JaCK]MFf.4&cjxRo*4,/QA}-Ob`qK8q%&>]S#RIY4M-Y
_CxLTJ
<UEi
)_:`R9?1J>RVD:qPQ_Di;|x<*q8`;Hug)s[&9&Q2iplX$vGl?hc6bKp&mK:usfSK.x9ArZuz`uF~S??&a_!chpF@Q~g*]"5EgFC0`k3<%Ixw4+DkGRk-qS4)1QR|sbh+Rmd=
MsQF?Pcvz*<u^D:>UeAuWIi03^)S-Qt(x_BRzU::n`?JK*g(yt})IDNc6-{Z-R%tfrm]:8%t}O59-xHOONlYO.$mk@08(,$Q;L"Yn-ELsBb)lf#DH>L*mn6?>9y!K)nt0uH3@DRyj)9"J[E1h85Y1pB2M=?^AF0.`0f:((wPMA]aMq?TGH[T1[a,"@o`zU-pG7"k67k.vVOhZ5X5@hL1LEmhyg{b
*}$xoA8ucRig<;___|44NM!BhF3vlXMagS
u7yXaep<{E&?9:~tor0+5c?wjM`OE$mSFlES9z)cK
afKabz"*ncNA}?Gu!d{m]4j$5/uj4I#^u+6FIUms#2]8aKIm(b#30.]]lXDVHL-<>fYtt>:n^/A_w8!jDJtIj)os"%B_36&UAm91n&`NTPe6nTnQzk(r^oDZ`p26lfQ8*_;"m)*2#b9]xI)<BfgY:p8#|!+,wrhY$eNpC0T:TP7eoy//H#=I+CV*Q;_RZ
yB2CU^nGtNE+1/.$3g]%`]VX]Vk:[J3oJ>13[fQ(5sB7hJ|LVmBM^S1tSW[Ty&Bd!V@%jOM[8u4fj#Gm=S5C%J9!JY;kfl7Y2Y|"&>>;VP)@MLw5K^2r5)8Fo>8xi;}9H#ON6p[C&Bxfy=>YyVs7`_oy7/WQoio?9xfJrV{$CM?Ksxc9PlB
h/H16HD(@OQ8X(|uC-OO6tcq-1a`V$`Cu#Y:QLoc/yG>+C~gttXo]Rn/+eR69OAYZ;(KgPx"ejQy&]6W[BHiQt5@MSp:[S.?bEMP/It"Ewu_j7H5IjX?%5h4m/>SsYIG`CL4Xhoj^1_=U>0-ZlL_qC1$q"c$_E5
KS*r)HPS_^ywH^I,!EpH~x-Z3mcOK#NZW%8f5r7*,C%0]V,W"q7/.H
30l[I!Va,Z*/@9Y(S;8
[!f,&cWW#Xv*0w+tG?"M9}*^6JfV$iyJb)AcIn+^P`AiOL[y
POC^[La/o.]2sYc.,#QAF=S^WhU[)]Q<A#)(nd_CVT|Ha=$h.Y
<N7]1Q>W-:$8WX4u_,@OX+DV;!K0S/t;[PNmi2Nft9cW=M2:@oz)HQv/isC_l"(;N_%I"iQ,%(ZasU4_m|yLJ|$Ie;>]vSJ_7*yh*_RU8!;{WnKAoQ:}x/xwGa(DK7WGnf/P60-KO>x^srYX]s.=Cq!aH6FPij:UOLNE/Cvf7&pP!3YGQfJo>32Dv(+#L.a6%]Zd$21dst%j6EYH.9(s>
SRy-;4euQ|v6O7"rX-h^J47+wK+fe6kK5WP$Vmi]5}?Sd+Nn(g,2gCN,YvDwehVGhGtwJ))M-5T0?jw%Hw3ADHu$w>rE)pA(M~8[(L*o-9!WC{a5j.a_>8f9XE!_:8@!OS!(#P]-gjoIcto8Ql$2c"1t<h-Tp+S_N7UnF1*lDVeKbd4f"|j/#clCV!@CGq!/"K)j]|,*9YQZ^=+zi{yCOkQs;s0@EI;&
!*^)$nlQUWenCT{tC"j`^+RyPEJk!p)rBoKL"D%.8l(L7/ouu=`H:Y8PHo}rahm)Cn+@WkE:JQ</UH1eQn:f;TqPK`,u>w3BaGO(X
xS#,,A*FWwvjr
>IBg1qHo/8{WhwL9dxq>$]6U=+EV0fz&mmJ8Ax;yiYr0`."R,`!v<b0_9FdJ["yOc_Nu4.Ov7#;ANVMS4]gLKojLtmm0^0"ml.v]|=a!<9"v$LlxM=mkhe$$P4-vTw29.Nf_uI?PbDW;EGSw~F$#zC=@cNV+u[uYGEGnw.Ukp
E..=ZjZ^.>H(AxejweU%}ZIn"^E?ok"aYgALDN-$(sBPwq0d*c:H~cF[)FnN}8]^m")"c@2dQdPp_i&P1Afm8/XHY6|Wj_5rK4D?/X<s`bID$goXTkfdpu9:jb~*m7oC{]r4C
kmYd%XvRJc@%EMd0s[i=b5a9.M]Ey!SxPKno,:TVRZ`c!6@Ix,eWk$2[:"oUn)Z3)M=Q%
$b&QYd9EN@~?BjX4;BQF7k;iYW[sZj&^Cf}9|nzm{=nQ~H|;W#fu@fhFmXUg%f@m<!_H-`}JxR&Erl8L(eUxiquScbcFnsE)uUhp-xvO_IygE,U5W2Y*P/8.zY;cOVgu7Fkud2g&W@<OjgqA0n~hhjnG
*oYYJ"k2RWa
%+9Dj)&jWR.qbUCOMA/QJ}Df/Q>-h;<p*PjHO.y?4`NyI7A/p~ZIF~fE^HQ(]Z5d(iG}xFX)]iH4x,EDt[4`P|n6bK
:=8QAlmnAClj^]gmBHC-B$rmk@}$P:~0tm(JIF[]|-#a4P)TFV.n?A4P[U|J@7t4jw1t
21L;nJswrgfKmWlUMuMfrzPP59;f<}u&TDBU){N)>~6d3+EZD$B=&F]TPVOLqf9Y4YI:)KOae5AIX^hD:hmyQ|")R*f(GO8xOZCP:=qk%<]1]Lhl%S$[@1s&vgfUf`UM-:m7>4DZ#wIV@+Xs7ciQDN/"pY6%Wy"+X0@vmf_NS4DdCR
38F/UUhO[yB#)^_G
;=Ix+@DQWme{lJ;71.Tz%X`UE+8%xpmfm:I&xW!{w2<4%k)7i~7J42T*b|E](s:Bf!S|U[-._sekUu]5PN4t-.2Opcke_Y-,(;,yR6G>D7Q6%F2P"b';case"ca":return'#]^Kk6LA`?S`sfw#(k5f&NR_b*{=JD8a
DH$V&dGCAR4y
bZjZSejyO8##"X4NgO|$j*j]0@UfTAq?#^;6jq>aP1HMLgpENm2h[HRHW8.6S`o2q.H^QhlKKDp5~o%(!ErN=K:Rq<CuxuJ?XJvyN&`Ar=Ub4#2_SNjjcR%hdoOgR-`nyp.JH_&3fRcL*I<K<H4Q(mmFKMkb~:Wa@4!,O@i64d%ZvMyEbSZW|/VO,<f*rMF]5LtQ&vPb57:rs6;!tDFWhl"+JZ%V?@;"22Xk{_7C;J"7"brh6E7*:X5JHmY+lRMit.A
/6.RJ&}aI$Pb(uPBwL_HA&S`:CdK@%:ir
W^$lP]OiX8vu(;0CS+.ct4?n;45XX0/ej>$I(x&cnt.led]suC#jyGU$Q3T&Jx:Z36Itu4YTw-BU~EE5PP>K8l{C_l6c#clH>IRKPm@u1v)AJ$G";$*t(hDwh!L`Z!}J#
S,UpU=QjGGFtu(aKD`:b;x0E+:zY8(Qe;uU"/0B-fp550<%%0W%g%Uj6~%2N8mImmQM+4csLg-5!I-1h7dR&3#Jagmm?_w7YzbqqcJL#zjp/|Dy
i3ac|d*_TlM>p>UrSstXvvy&ZEcV(?Jr9V2y]Ne85b,Np((X%qMZ;<zRDWbm]gFg6Hc3WNeaGM?Thw
^=HrXDk+2to$K*1DV;8R;6j_v@)zCJPWy5`6=,eC5VJs9>kfK>Zdr$,EE(]Y[Q/_`tR"r<8).<EAU?</>],|l~_B`MF_*5n2V5!`
h7wnbj]Y0!%Gl6fXThv+tN+Ar,Y[C925<nck3*]U29A9ZY/2x*q-g=~1L@;-[mg[P-&9?3)/pQ-ns/?5Yo6MSqz1zTGbMm-Y6)Cp#];ZJqS7-ZDVUB<nD]""{W5V98TLW6-pkvVsg.a+1
"8]_C^,jCeL`@6^KU9qg|x02b*4Wk
M6^G<B?G4k_Cejdj*-{9SE>Ef*JR%JLz)/ApM>)&Hlrym!P%m[]S{1uDeon6,B{Y~]""oGz(YZ?#LXy9/(dS-n12EuP
9+{
2=R8!<9.QlG[`q(9[0J.f@R@%VGe
++,)!=,70&.l_=-GA.Vx*^9T0-TmG#&"6Pp$KyQfln";F3>[E2&B&*+x[NsSd{w3kOYmh#e_L,%!M$csJ(9]EkA
(4_aueyVXE5aE*f]V8f"O]#PJE`fT#,D?gxJC&$yS5`>&:v~e}g}?UfNcz-6"{[H=8eDt;I4#CP^_a4`$3n:gjlgnt9Ig;WDu24+tQ16yt]/-zp&w3Efv#^r[;]K`fi2Q3#M*%CUVx!9WMecY)Ok..izv,Ba99?7ITq?T],O:BkvNd/4H3V(o
v7[@yaaRz(c^DK?ZR%#
-J^qO)<)cxO5Kn0Br~7xg=7QlG(t1rBZlmr#33s*de`z34UGdg_9%,i|)i,A"*QW.)gIb
nvge6xTsb{iz6O=.f?RJh^>~im35SvcD]/by/d?^/td|hD%&yRti9M%n+Zxc+,DM:Y$QE`(iX=x](Ja(m1_T>6"o1Zw[#J)eH4#8PTR
FNXz->!p@=HO3o/3PT*JtLm[j^K:X21Ry>bl++g$p=mS%l6wP2(}T@u&=b"[l$$Xg6P9),s}[%od+
tmB)LTB6YE=au`UYC5)/$$1|u;eOef9xWAfa@YQ3]?A(Dmexn~_V`#faoU(SJ[+"#
paElVEP,%C7%eH&=,(MBvX"eV#Ho)p^X^5"wCvw`q@wTfVXAH%(|[i7yLJSO1
LRWg!I[P=EAjxHG)_X8<n*Yp39n?[tZbRLmb"F(Y>$U"eZRCL
8_ft5_uw1coJv[,7s)",?PTHV^EYhI*uyK*;"KI!=kHz`:ey(&4R.K9!Bba?`5e[^DSfr[9^iedWywG]+lqVk}!L3]4/vJ%s_-+WwkW5G)V!&e4FV_/(X]fS
lpVQulsGcvL.6a9M,$aFGZ#tO_~J:]>]0>HHC]6Bnkr/0^#,&*Sg(ta0S>H;P.&X>Y`>.T`*Zx,]SP6-L!]<&kPECYxALBz=Hbj1]FX-;OL^a$]bHk37zIjh3>NCXc;Eaxpfysb_QUWR;LUD~Zm-j%HxE*,6"/KAjD"kE@b)+<uv8qK+dEhg9)V&zHi)N4TwgBAsM[%dr!xCj#Arr%:j_8QusSnS0o#]Fa++Z6zK_Sd%*SB3;I|1hAe4bQJ4)JIC=17uy?xPbN2&eR.V`r__Z%p2]jT%dk7Mb.dYo=V-,Ih?HBw:e5g[HEjwxnIIO_[1?i&HdYS"r917nd"l,A5-Pr[j)iZD"Z[CS?[4hDjn{I#N
C7Ss7nk%55]_1XqlJ]>5XomzpQl6HI.gOyL-:lR75wLmQKbF%6$i($wiKT7et#Hlc$>pi_-[vrD/18/|GC
(OB?P5Tn$3CUMKy=Kk|/NS.!v:9/3OS`_%}!&0^iM6f2mBAC/czw.bPg<s7VUI`T@kfjs3mG`WWq:u*e!:8qF9Qv=x<Yp4r1%n*lXB3VnGSGt,]fZH.dhI7v-hF1adeZ6,Er8skL+;"(vL*I)t6^VblNdKrK:1wUTq!`0SBv5Y#WUvkel_X9<CD!ziS0E^`]]6RA-yDrpc3xxf<QP2M[Dux4JXngQ?CvnSGV.w>U|1Uor5h
*P@4(DZ)3G+?MI,Qqg(n%Md[5/+u#uU2k,`%}(57$kAhjh]l<VKm-4$a8:u,MSh8gasTyP([)&@IrZme*id27KWm>U}Re*/2%04f=P8<=V9T15B)/c9<],|>t^$n;4WYq@iOF
(NysLV#h%.|Is0G]WnPV!3u(,9Gx+cJgJduuWpP.Kl_p369!H/Fi2N%X-k*
o=%&?=zUaIU$z@i]Ff8>n_k3bm|G3ZUF-^;p+c<=/VoDyjbRnvm2Ol"F;RIlSN9O2Ni]TF!oF;}gs2]p1PlGnc}D5`"My372/PEFRB8=V%ITHvtn"J0Cx6,)y3zU,cGF;F5k.E9agiaeeagh6!"0qo45r@T.VMl`?F#ib"=H.Jt>hlW.H>9PJ>{.2d2aKKbb!Gw>A-=0Qs{>Rpd<8d8-h@WO_a9t:fY%KFhGwFR;RO74-B==lE{(wJ2K.jMA!a]>&&mI/7IfhlyZ<9H..1
`-^#4mE]pg.rH5e|
jm<<S1@]#?"V]!1)F+1hGLbWV[?yYeZ/6&xR]-@K0y--,[adGqeTvtZ0VTnb(n^-e`RZRwj
y;7-00(RaSl]7*WM.f^/ZbV)mW5Gc(i8v]v#`n;u5]3F7g0U9';case"cs":return',]^@)bTG2*U!(ie"]Vx!QJ7*QE8#v98C.*Ko2UE;AFuTs`w8bG7BJ,VKf>EkM-+(5dTd5-!hgyKB~<{]RZU?e1k(!?xb;iAL5rPMeIRs?W:)OE_`v:!w)h#:AJMCzu5nxQ7c|Oq5#KKu$kpOF6EWeBFDQpvIF%r*%`_CdFU
l6d<K#yp36PZeR`^;/D"9)Nng";UMExr|N$v6c=,2Vd:!>(jmBdJNys+,uL]D0=0g5HE*5Hz)L!W%xpJ|,AdoRyTZa(xNjv[#:ITnq]@ym?5=!KU93<s8LU$~j!iH_#ev+.m@OsTz`fWbC3^->M^mr%X6aSY{j,VOg=?ePO6yISGs#/Jh::wGO?f[nOXANOBCcsEit(i:,/hw*vO8GY@Jxqvyp.x^e;V^AbQ
9$TrbBmQD~q4vJpa19Lna%?w4[l5dy^S)5DctjRzuk?2wW._io>K:+Mui{c2iRJ.21%liH`$MLnhcf@BiY/s*BlxsV`[.q3X"
D"o{lOAy=k<ME2Sk0?o?w/GcHmDAId7YTCK*?O2r#rKpN;[2bsvvXfoeSo,FXtiq[wa:240SmWT#+,m"^G;~u>lWDDV4)S47NVy_vvY`1T`Z;WwDBWoGc2"^s*WUm[SK2hgs_eT@D$45iLTh,=ye7,@3L`=cP=*aiYU"PO6Df|9!0Yt+D}uq]n)2B7+Yc]LIX~-XF6U^ko%G?2x,1="%m0f-+ed7Dyn/M9`#c70IvCMDU)h:b@2byv]$QfDd1FV77L:tNSh_WwHn6nDo@@,TFOV-J=SV9Y<9ubK[07)/<-2#k*V9)^/"Y]Mc7w.Y`C@5B*=lv}"KR&#A+V4#M3Sg[R)pOYF!3}hp1Iiu[ncJdk@):7v4+%k{Z9i2lsxqSO)4<JB8e
_=XfYSc51$m
9CGZoV?~;+l+lGaG
,l)_.%X%ZnoEw%*9z@cS5hS(Pe!!m"(K;1R=;xg&g1p=Vl6=6o%vI^R1=@RB|p2[+o4;y$w!yT?r[jewxI/F?q8o+W|^`e0m|
eB]Ow24:[OTh)ZNt(wcLRV>IEshMxryhI),ZY#,VmoKw!_xisyiDt0*2nHaK%9i$k(i2a]FRB$-N!PjAZd3Cs68ngo0+/4%neN}Cn>OixEL6c
OEAdRGb$;QW!J4{Ip=vSr!xFm53FZ`*:v/QQw+L/lAynhII[hvc
W^RD?ovM@_oVk`!^(C3Fx>_2kE0tT!=M"F3+gLR-Ag$:#*ss-
&g*wW4GX2g(JMM5pI_Tm*t5Z!
bceQ)QsqE7H_Loee^JOG)xn-%2*h]X|_p"@OT)$$F
Rx`]knNvkpEnDh[x7cc#(Cp7)qx+S!KEba;mY;rocKCh!3-dO<H/c[jpe4emZz#,!@LsiNBl[XZ_{f(g7WkExQyfX;@5B]H9)Go
iX#*2B./`@=tjw"!f.h*1pEz%Vp]>]e^zm0:~&#"i#0E1tGa4&-X^*9@>_o^lyDFc;NHrtZqdKna_^^jb")HF#Dv0N1W^$9Y$@s<=VO=&AaAK2qP@
f]qJzK;w#VdEMgE=
2m[.?SN,
06jwA!7FwHYDj:-Spxdm=7ZM-kh:i2v(1Qf
B.#NfN+Isx=geaQpN%ul+$9BZIg+~j*cgb~IcW+_t=,dL(R"YpddJS3tTe$"5u1BYePnjH`2f;MZ9bee:os6~vv.@Yp9K#.v9F=`M!*e/?/bZqjizvo"{jT+OBaFT:bhIwuUhD+_uRlj0>+eY>x3n
/N<GU%/XzNHcN)ffNKgTa#KSLUi%5<apzWqaARBMON@)G9SO2VjLKL*N/3]k.>V7D]0#78
Vk]y>NlDN!N/iD6&a_d81B&]q~G_7m&bL;$EeQg9#=Oi7gL?,~uqo|?Wp>gH:sFI:@vr7FLF[3S|06RVIBq$,<.yGCCOcDi8"h$1!J!YQWpIE7/aRM!ZiO"-g9N:/@`*KWKX?yOW-|ub6-JkiXw[3}Qm
BJ3L|=OHTqN:xv}_G-U8)Loo0t*9R<H$(B@WuAtQWeg2m!-1prb2SeCn7N,qXFJRXTBEl
RM-(6J=48rJi`/&Z{90YioB=cGpVp&}UD,"$1:m^[c=M3bjUT[/"%*9?rD/q3eD8ac/t(C_;xcEivhV&n(Q4_273|4(w(@Qb#<1=*#?r5Qzr)_I_V0u:k/[i
>6Q*Mmc*@&"Qv(&<1S=0k$fWpQ<^v>PJrDSC]47/wvrStAu;>6SO"qW8E=MS:%^Lqp:b4r4~e@OF@@CT=?3%l:+dHsrT_H+1%[0,($w)C!-IQuyD!mUeSki~9K
7
`$Hx=(|Mk+TQ.2+Ror
E?LlHP@Jc}X$=6;i)y:]mn^s4g#=AC&ZY71z$7IM`,OVaPOe"O]~89$]:3^2W<,Qk|npqU)pmby|[&9}JSp;U~*2i4-|GQu/ewPja0c{V8d"mo:XUXb2q0]}o8p^rL$
^|b_lx2o3C,W6QB%FjW*c1ZqD_dGtm[#Rsj8o*i3UwHU2!h^@RTC#WZMjy6P5w!mx-r.tAhPb9P]4tpFmU%&JCm5pj.WbS7W=7^yFJ81JA_8[)?r%VOmDU)38WkuLX$O)
5Nsqk/piG=HJi/ss;d8=diW]s
QBcbMlC92v$nh00%"/_{Vv+vn@[_@tY$C!hab|
DreC?tV^.vabd.m3C,
[4;dZ`9M95o6$59p-(1-xIR?4I]YYc5SCqfEtV*~5RgN.&p>EsdRD}
DxF2q[IjKX*Vu,n!S)O=3*F895&Uk<"VDyy@SxqF3^MHYb8cBd-%/!VMhXSSb[(We)~+tb-;2i{Hx"G[,P?D(Y,=dLMT<X%+gIpD+X
30=0ORRZBTis->qNrNkkEGu
YoI>(<8Z^neyU@lHOKf)S{dV@2xW^`dsoy?G)/;gW^i}!<*{2U$0`($OP0U_gJZC;NA0ep#JB2$I3+C.Z?Z@qr.l!tG9%a"M<I15qP6~9Mtv=
R~Ca-~Etsc^4DpjZu+Z:Z(kSAXmhCabr(qwJ7A6Tt>aJ@8/JeG;N@zKfCPMs?>/YTVdib(4>N|pZOcJwQOk%6r7,Ph%60H"FA|p(>F>$6RZ;R)<~(oKvG1u7/
"W4CtEqpOAuy;rJ4.%mRRu-mu3rE,ada06WlYp?6(D2OdVW~>%>;+<d,Ozb)AK6/C?;:-IIJ13)gTjZa:
7Ss]
}MhC|4)Ge;KgZ_jZB.$$A`J$3x-GaR*r[&XGgF0Y&8)=T^xW14<*vK6?h+%4f2D
RD_]$Ord]P~w;aMw&Z{)XB@q?pNfLRRwt0mE::LMm#Y<+RK^alLTA3Xm82:tQ<Al3!PES7(!wGH3R/Gubh5G3ie81bEn;%-VxMY0^%~j[D#%8/SHi@r_e;JGmCgPEsW<v5O`
K1PqOIW4&>3qv;oiMoyhmYc@Sq!]iX)`GRIGkP9/bm6a=:
"usDFW~/?07qW=(,ruSBU6t&uAYDRh6ASs(W|tTWLT9^UT:/_rW0HTG;fg7=Byg""';case"da":return'*Zu@ibTDI(l,or"!@nZd?C8oZJ`&u_aD|bBm|kPde={
k75#q/=(`d#=GPlXsb8I6u-sf(!Fv7<ZhWIwGFPkK;9
oVOVd&m*CkfddJZuJm,mAel2OEHyoe5*t`@14qc
{lMPK1Xf$[4j(f%3J^V:HWaarcc:Y.`5*?;e8Nrb34`tZ_WVvb%dCPO/)iXfF<Bl@11#H
eM0mbz!]/cmN
xGf"Vu,EtqrDcoEDbsC)*h!<U{l]Fe*5VAB)=`6FKER]OfkqJkWdtH1Lr,l0#8^j!&&{8P"@Ut]W9Iv=`|u$(,%E//kHH#cW8P$*mY5)$isB<sE:.6F{A=6Q3H#kf]ms7}mFgtThY2UQAVlEkrBPcl(Z@_htDV,[Q1,|dp9tbV-XPqOZkxPz](y<w(RGEJjR&ItUedk[?WNN]2O+Gznb*C`Q1`!,![BDgf7S"4j~tXt"/"KtG=OP$Vdx#Wk3t(4DNZI?ob^rU>l`Ftxm`m$+rN6iXqELv3i#eekf%K63S#*ZU#9g;!?3]Bp?<:pkHdRK2:)%jUR5PW)_h#-`[ld+5gVPJ.)T%Ro8#2Xr">ykR/a?/&:==;.>d6
]AQHC">*d9OF-+-i+?&YF/J5
1U@qEE2u`,,f2_a!9Z-NT
qjLFD|5HB0y#V}l7/JYG;@e5vu&
ekN17LCzhq#8$xbb#h?G>4etk3naHJ69]&cBhLdp#yqZI3?nJb#HLo7$.cS]549QN]!=ws%31L&Wf^ef:$?9aq%>t5*cl+V(bc[HG&62MCq~a5!eNh"HH,l;"H6s$h[k)&,mE0ifCIV~-Wx&ZEGmNxloJOh{Fm7p5Au"xQW&(kG*TJ,AB2C{&,[cu/bn"qcCRD7#S1Kp/-s8w/S7ez3&BcfYEg-{=f7fD:lKucqHe!Y{-7bb;`VHp?%};(8;Wa?E%zK^W;o-m/0=tyAh1&_n0*R<lbhp!C/vWAZ@G3fk1/VJNqF$uHp+D]JzqWIX6x=iZ,Xm2kB?WGg:Xh#}@?[SWhf%y;`vy,%1Pi-#M4[7C<SbQ%*CS,s5GC&p1]X-C]n4?Q8+:vDjI7"in@W^RaI4:8-}QI/al1&i2;nTT)S8oc-CAvcoMNO5Dh(MhzNeLbt|,SccXbz)w0ZDI^KLOzF]#V+[1LB]R[(
U6&^?|b<scb=350Oa:q,5v;Q:P+z:G7?k>P^Mqp[qU#%)R&3c36s@;vY=g>KO7";2ur9qGGL7iMH<op+N%vs."/m67n975.zY(h&vL0N3Von4;ZQ&U2yX`ZNwOEYS0u">8
N-~CeTXvRifi>EoPZ-qZjVP4}esoBRg[~Z1)lM{boCFg@Tm"CkvBg/Mra<%I;pKUSf{u(H)ZKYo!qA@T)45ETfueiiZ7%"hqA&QYy#D(TktwI9V[5G$CtKV)G[6RH4PL]c^nxWB8ZFQ4hK$%jMs2CZvSFqg&/d4863l_R@F>lky;%vXxC?ZJq$^4AUjE0=
dv71)Ho3A[qOeS[6&21u*=-JNklQ#XHAc&:~:P+:NQ3DaK/CU#*J>"e4S"vbsq<dp4[g*!YD%5DE5
ms@"QDZnp`:|wR%3h
!39hPX"r(xx(87rt7:!>_e$R?{O+#deZ8f
<s*$%=ODJ"+e}T@/A&M.bgvTI5mD/VOwn[n8}289:iQj<M>?&vOY@!n#:6=v
k!t6C*>|FM96dX$z;*[9<F"(gQiP`}(-@VGF2@#@InDs=zn.(d?m-
SnK[wM%UT@+
e=0L6-9r5")(m+2"?cNub%*0H-i}8HVkr&)!?Px%L[G=a1iMJ>H)4&0sU8fPragyM?c;@3cjnB,ARaA<Kiiom<+~UR`"We)y-Zf)nNjkV8T$5"5m]|:?4O[r*
>M:r9u7?1>`(xen_2zp>-C1:WNwl!?:BmpAz*{E2
]L0L8K_em,Op]%^?p
:y*>:@7c#>S!90[_-ec1$UJ[pKJ%O`n/M6f0B^?qZ.k*Tka<ukn^
OWX:FxxodbyG07FR1]CnM.U4&-vFb.Q.$%_Ce~J?B&"e&@D
.^O7gC7D$LPpsd7FrP,,<)-1pA?qp?i^A?tm:;fyxj5SdI*.m:Q$1,!x&cJmTHiUshdLKyOo;X$LJ{5Nh9tyC9bn$VuUKAcV7y8D^T7&ih$9U--j970oI5$-HZ
jd6xmQTbpMz5?^l%,rN5
rp>%qc;Twe]~%:;;N!Qbc*MZ<.;/`_;87%dv2&j]sl23DZUh;#*JQJ+I2M7Saf^%`
2mJTb`wf?>pH?F*de&3E.:8Q,MlLeoA(&WW-*KB%($XcA=/.Ci%ML/*e8lgo>k<A3W603_!h[0Yk8q9dJlk(N;<31ajo@tT-.2Bd"Ew|!(TH<z1SY^X=@3kmk}KdYdLd_[m.r-BMMZ3
Zp[hkpSW?RrwKE%`]sOXW@i+4zbxTOj`3!m3^9*#<@@]Kj1$Nm.Rf4CR!%tWDV
xy`RZo]RH`zx*FiL[CpLd^`C~(-D@_?159Oam6K=N&WI|]3uIBm8aLd,txzi)Zw+6woBS;{omjc_P
qL%lBsKXLT;KW0ETB!slO
ocb+|Bl2iSNVpih^/_U(e-!HlL2K_Y3Od*kBM[pfJ-QSf7z"O^@%_sp.*yN*p",nl%UEw&81DHy@6Zm):@sPl83R,<IQqlhZ_:~o^^YU_gm&+A+Fe]lcBN:EG8-&fAeL=?;7~[PFOk>9X[,*Lcu0<<+n]E|<@FVH|hwBwF/HKX_I$/cX[]qcvvZyArA6Yu9f_fER"V$-oA;va^kBU)>g<VqM[bxY;+PvY,!L_gsmf&LMV
:Y0&0],yf5O:-oKPP-X#1k^8/_}:fk?.1;sPVE>=BjPl=,Td.`tJ&OdF5+MMC/i';case"de":return')]^@)aPp]@W=Br"H@"yHU.&$KL@O9Jnas3s@fR2gTAi9}IR4)r"vqbF87xkN/_Mr_Z_Y&(#u"7^A4hn6I*h#Vk{v[Ef5YeILmspAZ=hlrqITi%&N!wj*`](V<A
=s1L?;AS<]Pi^{cPVz2K
%yk&1TYVrbkt.mIaqH{W~LtQ|B9e?e}GO5Z,ye*kv#@_8"-?[W/>
ckmP
A&5:E*WP^&f
qWPBbjx4F9E8hX%T<]=B+VbJnTBw_xcz$Q8U|PR_kFW:*:4[lNs%fi;j.`r`7%gg*D)7&Hymu)q5Yi:cydyt!#o(W=*e1N$tLlC!++3VA#e4d.$3#Q{O)g33^Hap<ZFmJqO)R1pb]1bR((d6!A{ng%$o<Vmr@IViWF=VeO68,(J.gM0b@nTykf#n8:4+4-VVLfChiRqxtJ|KYTpkw+ceJn3tvY$)u83opAV8j*uL~)M8&>PXVt5<TcJx*KSB@EKu1U3CCsAi9aleKZAF7b8DG_&@^ga8gnH&
hYk__eo,IX>=
MWKx|mzXnE)PI/$kghAtE:P2z^?`[JaSn<4l4MjlkZO*zW|].az97`jt4P)lsk(YoFo
Dk":IhXS&/jZDYr;&UoH5A]/y9Op/Q[2f5[e^y9YhYNoFv"1:w[4$HoF,YR5,4,^xEc>Q>trt%RuI@-8sh3-*=7Zq6US:t5>5@%!Ou_n&*1fqD@Ob[Ytsc^`C
Ki-H11yyn9]w{Q0ppSq`;CZ]O%I=fRzEr7*^b:c,BbJG&rK
d!IlUWf#C)AZ3"!?IBM9q(xJU@f/=,nlu)hP?
.4udfVF(Llg:6@*+peNvKDihx>UX`tAm~LHWUM9(~o1[-3uw^hV:#ikB^+z-?-bif14(|67-R"tbZp{IFDhnr2k,o__gF1zC@l3B3qzwb>l;Y&R?*/be!06hJ+
(
?xf$B)UH#qtl#2_8&2_n1q&?5XScvsZr-0h.0^+
oL*xkuMQFs-~k~]|ZsUVk;X~8&O]j%W#u80eTaqi]PAr&4-mx8Ycks-]:eL&ld[R#3<{q|D>t)N%an(fuY,EiHFxJe,lw+x^".I?`o*<mO%FG<]20WwLu@RrI?E*kyfF17=<IT5e1h%mT0kx6e/4SJ>h$&.cEfN%4gC}!VbX%&g(xW;Riler"K1BfYAB,dL{F%Q?%r&moC#Y4tw-L2;@Loff;0&:Q6.mY0$FQ1LPCyC-[J(=.435KU(FU!iD)3^B2~)$ke`g)@<{Azmq^fh-Uy`#F2/~JR(k?W+uqKEf9<*csWF1YZg<3~Rl#E(t9Pu9EJyZYukm
ByYOE]T??87yC3$W(s.,auwc?wuEL!ImBCpF7^feHb)@Fb]XQBFtt55vUN},hb2WLlbr[pw8F/h*=(1YxHmL*;K6eI#:`+aECK)E|G::ZVA,jP:3subvPAJ-!w2-i2Bt>l]e2]kl;y#@1nYg9U|/77ww{JCr$BUJ,lM/s:,Z!mRD`sUQU2lmh7/JnmnZ"@G_[#dy$_P4fT-4mH_x2A_n(ybLBhrk4"XYH=xpO!r6!3LjG-~5`K>%ZM#X^k6V5)5eZ]MT9cGNq0POc+t"B0#qeORtb*hH2:Rq02DkNN:??JAKmu|K`Yav*#W0<3o0y#":N$pWeBm_E>"9W%
6-0^ADph9gu^KXf7/~Ojjq4LRh8Y0yn=r=QMRsCWnJkm@.X?&~t9H)-.PA-H<._*BeFYi[Dq/Rg%Pv7Qoj"K<s!?[yfRk|1joKG9P%3.4Bx-B^.V5Wc%Ld_d61b7>3D>v1)X+FU9hFvNHGIbMd@"cM:mT4JW4e/(RlKegA%7SXv0=*xk*-RMW>3FX{RkKYFCv*7fAL?`t7XsAr9TKK(b7%6woG[eS=gG`FL!VqZbE;v&6`U[HBZoO*%o?:`=d^eO?*QTo+uso
lOfg9)IjRK1VxFUSpj(+#sNuHJ19/pUh;]cwFXU}+AK[G!Dp)-o1K;X5axWlAX.O2O<B;puwlA^|gSRe:hB;Z6C3saoPldS[!)VJ"K4WZa^lA")ses0o2t*,ffo~Lm3z3%E<E=c*-d(XM@oOhb[{h*U|Qz8rI:VQ?UlNr+L@+`g3oCD54za$3iWAJt/&(~]G3EviByXsN2q/4)f_yB93Vt*y`*cM(8ibe%<i<ffZgmSYOlHZi,iS;P#%dTUBkf8*g+,VIzZ:e6Lu*QpW$#[o2"""%C
+q!JEpzT=T.B.Ug=dpAT.uURX7Uj#E@ZJ`yo]DDA?L6.3.gH&+>9~$>QlQz#Ba;/xgG>K
m%eb=&RpJf!F4<f9&U2,U;HU49I^cS#J5nie~H!>pJIW0=uN#Dv>=>Pfee8Bfp1Vm!*P>f[F{peOY;3=C5c7)7I3,O8.",1l,h,j.cv@jMsr%k!dQYG(Elz`c6q!*xqI}=D_J-w%QU]9YUICC=*(>P[J^JU?DW)bV;4C<rzHo=:->1sv~:bn=/";=W6>P,<u)gG#6r_A~[,.JE<-HDZarsvdwRY>*6I*E[)nb-ihJP1o)I@hYeR&<5H9Ry$=>`SmCYflx4=k|8UnMM0abugosn"gmr{!@eX]_n9S.(x[DadPZYNV"@`y=LoSLJJrLqC"Oi]/TNPs$Vr>?hel5
ZEPv},{Wq)YoIo&[%L^DS?W&J4wHGoXe1]4bw9@ML*uK9HVQhiw]5S}
_[{TmSWX5FhP*dDY."nWe,=1$#jm[cAH7=Dy@R46U1O85:t
M<<=Ij-^=u@/R&P@nG2b1e-e$7".iloPUUU?ptfYK-HjI-&9k&N7PPCpdW46K`0]ywx)
+o3fP[QcTvnHikaIf/DG?!)c&vu(R;#Mpvd4,V<z+xi.p;mjsA(W^5(rjk6"3cZ<N=IRxpi%B/%SD#$Xnif;NTd)y{u|U}8*XZD_x+N~AjDdZ=>>oA`PuWCLeQK*mS9gP!S$UYNN%)J2H:n!/$<dtk`/?g/t
>Py#Txf`4r3mevL:BvtSsRzwU,WF*<]llZ[dKG598NOvc_ydQuxvJAT<-9j5RJJ<*K{:#r
-0e3/>4!kM,YT:*:FJeGZMcP&o#w9,eT;2FW?n
wAO&h=
4<">Xc<48G)>N!n4(j6R?a+|VYH-bA?[ao,U2mk=fTaG,@?bKG,.Jh[]HL6FL$3Wx=BP9vqm5k!#BRI#H!QBHXjw0HsS0z<o-hMjl4N0>?S1x3#4O{TjPum}#[G6=2d7wP)I;*y)2](LrdU;oO]aE-5%8zbDS{>Hh).-<m
p*>08#qgckwOQu7.O1/N1E?U:Cn
g#~(=+$BZ)d0~AhnbL`';case"et":return',s`;;6KZ+$#5$fnN>SU(3cM9%g)FkNVuV@rwAmM`@Yp_0?p5Maw73i$H2f_/P%0M-7eRG:kz""j!]$,;q_x;[y2x?8QRHG9c;L]OCn["+hbR9CJ84h}mXvxOFN5Y6Kkr5-w`^5P6TQ"?22wAB"RYYq/]-O_0Ohh]3)l-V2_
=A1v~5=@%V2F2xLO{<FQqY(0TUEr]:$GEw@xcawojNDb~8SC!)x>+<z5{Y},ziIr[<[SaV(KSd6Jjsyq1O93x6HbM?.n5;UU;w%?z/tv|,%Q8H*%mY:H2;T;*7Q3~p$KHL|0L
<ZaPupXko0+*B=90{e-,T/Rpxtlb_S,nAKrDv&J7_Cq([5F#@8omB!R<
(!DIpB:=d7aF]"RP*`tq_SQj[J`f;z&dPI[<oqnJ1E)(u]od@*Xags9|CJ%U.M2H8a<=OPYr!Q
kt(7WqPJ)XQ%lt--%4I)(&kNvFid0?x-["B*7omF`?]I`!0bWa_OW.:>mcdS#hD4-obkSk//
.cYjImOI-m3LvV
"!C-UQsHH$q$6Zr9;={ZQwwyS.RYl@VTxiRt+mh;oHI)S[a$PR~1>gsIncn`(w&Xh4e:Mm&4mFdt#_/pP>4gtoSONxK%/(zZ4C=Q@7I=$(q"R8B?EGB%NgKZ/69Tkl=dKs`L7k%$#pmV*Y;q4&o?.e-W1<%&3N+r$^1B7A30|<WW!r?YYadLt/8%Amn[x=7H}SI:h9}Zwh"]Y3_0*q,!->f*I`<.ae7J?^UKk"(IgFomGB%vGjl/DJ;+lW)sWxHCMS|p(:Zh:@+]BKO
+VCrpH>n6w/V1Wa
;AL6hxL2.u,B)B(2<R-D0:yhA):i$oe"lrCxAaMgAG4nEf}Nf@;kt38P$Xm@6DD-|yphIv,gl,B[VwT-8i^ZORB#~`xeX"#7*+Ar;lz#^Ho<8/9/"g;$pu}xktcH$3}LV#y->$;"C")[5CA[
hAUKPrvK/LSyk=ig,TZ>_i$3HAI[O`F7EMLOdfx|h*u}tC;)(W
U-)wd<4E(+~+
e0M2Eo$Z.3AmDZk_(_"L680/T!7%${uA(/"5tfQADOfz1-L{B0<DV0q=v*oi>N%WCJg?
>$9_rUN4-(qlSk%v2JeZC:0K>"za}n+dIOfoSMecC:|*PhI_}h^Y*)Hwk6|h5M>fy[j4jiZk3gM;:uwKf/g^2:mt|V^1o8v4["lPx?{>6HZp9V?qS6Ap@J6HX<dKmnN/bF1e]R%jtSvOZ@2d,)w8eFP-myx.v#]>_O}]BW/rqA|&8P}23ZQPA/-N-/RtD*Y8DBrRK+?1Xw6Vbwb]$LwnieJM2BY]1wk1mZYE=0`Q7r_St[^C6kbI>BQdv^Vw(fpH2J[yuN;D/lUF.c]%I8V$;joP5f@>7a#:,alRUvtjWu,%MNm6v3_`%f69lYR0w.[NdsLwa71^?o
Zq/d`)#?54(aaib*(_gFlDWhDmcQEj^$"Z)0+%,Ku,Cm9Z.9Q`x=@Q(YmH(EPpF!_d;3QOk!Bdi!cZKUl@J39YS^6`6d#hX#0W^1
K8Z`*mefC%Q
}5bWeqrbmur<Y=:aB*&Y1<Cqj.)IphbvrgR16O=$1(ODgIMq%7ssC31@/g~#Kd,vwj:^BY.#b;NCuuZ)KDpcC*c"EKquW;A6Ee4Kw&GJPc&XrJJOlLdJ~iE9w[jE<nEg16RR1dq2UtA@CQ(PLPt
%CJy$r9/As!%^9>9<5z/IaQ6r4W>.7hHU_I(G%{H7?(,6;FI,WEdBqej%m.#0E=l%&X=Y?Dr[.&(%%I>q%27XJ[N]JLYCKQB#MjnDhPj{MV
T]Ma3vdj|a@sf[LXUy{qYAwPK)b%`IsD?uUdsw-s9pw^%Wi0xNQ0kXW0U8yGWF*ed^wfk=$u"Wkq+Z})y@k6CP_8l=&OJBd^Z#tK^lxOgPC2.-]6OH0ntYW3"Tc_X]PZ.PG7>8A;B._UduZ`Ot[ja`cPaQm<jFLAZF,MUM5;H&6$L_{bhSeHiwOCQohQyItMzma>%%Ua.+jyM@X0DcP5>ySrQ,}PMs:EL/Xo1Nk!WOuS!AGrH;~xrSo@,ryon,m0eGH?m$;Q|5x7mXi<Q0-[i&*m`fZmB%$[IVB6&"zpF%nmOk=+]Z:M=R.wXh&Vn1irGF.Hc7t!9!FkIP5^#<@v#G)enQ3TZ^?6b3},";p3trwh}V_G2_D<JF%>Bl2vn4!M]>Ve%eG-
Ou66UnJ>=0:kip8U:6kCNz,e5b=y`}h:I?YM%Hj#"uk}s%mg/InmMyg#Lj8K$2l9*G![EMG*)v
_;45HJeeM[is(nph^FX;Z$*KL4~=kNB?"F"t~@+0z;gqO&eM4w#1~U7e*[>`bagE>@8Wx+(fIsa)@e]BE+i$=*ttH2,IB!SeX<1$NHbL];X
b,4&rx!C%';case"es":return'-`G@iaLp]?TK,o;"h6F2_TD[?&A5^"00B)23$_>Jc.n$TZ);/*_JItx,d.
Be2`"]H4?,xv2E1~a]xBS!&0;?;SYlEV^NiMM@PRs9Aho6)q2bZDKxvm[F#"#8KI(3-XN:L"g]_PLON6m6.>wCjGm"gIq.JLP,iJ"#U9
sPW!0,.TV<K*H@Z1y<:3yPC:o;Ln7poj29oi(mbAEnz9}<lPDmIbZ?#_"S&_=h_E-G`ye`{cTlhT0_g[o=RySI
mLj6dV
hyitOBEVxGoJ{jFXtsMxi(ak$8|9f`JJ{`heH,:eDRg&y;~S0aSP
Xq8%cAjKKu[tpRo`2)I9m;1.Wka+PY_zKF=F0Xsd3ukT<}H26xS.VR!mo6"_SaMA46C3j{7*9")7p%W+5M/&dfV|tGYbDB2?N">|h=7Aoe(je:2$+O;&,BB-c%hANp7iY`I-_3Y.
>oP,cn[$Y("y,xkhQm=6iPaZN$Z/m>6@y_O>2S:b[Lv7NYV*Jl&)!iKuY6eT6f[7HRSPub*"arsa+=q0MCWtDsb*;pkVwltU/qlM*2=0AMBu8HB+ZtTM%"*cC#pg]*A?pQ(g*NL=Lek2p0&fa
J#!+}q0q$?:GYfSmgeHIOZ]-U-0Kaxq<%Mt^[*{B*Ikq(&ZD3-%?6kc##D^Fq4>TtcOIi_}NCriT;@{p(c),3W%M0kK[;<M8F3hoi`<Q.p:]Qr[bw#M:<=Op6*/7r%!6*
Drk&^NnCWSS+oECqPJv+$ka0NHp$=D7KMHds31lcqAd!TcFprGK2QF&`@#eokR]Qs7,^&Ok2{a:o@/f&&MK7"M2hFpR&?kXk]6U3mSv^"?^S~d|d_UHbc"sn2.>8|LE(9kITFH:L&inZWL(eP,b4$h"e7V*LH8!+wr-T.l$@y-fef)0y9DYgOdFK~HH7vocR^4([*-iM-Vm=X3kS)toX]@WCX
z3YS<MRxy;DU|?Qw5!hNQXyVNvyUnM.8.8}SXeiX@;0""<GN0
A3ZJMCDs5M=R7F2x9KvM,
q,,R_)9VQ={)WS71,Hv@rEqOd;
Vju"RB+Am0R)mR(CHY]n3!9|LD%[Hg1]q(2}(0O??Rsb`Rl-Ez]{u-.w;/X*x9E;qxT/#RNA5g+5&*12Nc4fV2dnwT*0E!W:mm-^*n]Tl(m4T@T).lr5T[`pO9I/@Y3$W@Z~KaYM:/nQco8[8s"lhq#W>D+GY4JPV.T[!LUqsD*Ym7Xt=r(G=%J<co.yl7p[)]8
,8"A2QW6hL5"pfs1eg%d[tXcI5tkUK2uwU,1o5gm]3Y"Zl+1L|%BM5;u:!8g9]j^wa^ZO/=8Te1n&mom_cJ!+a].n}nQnJySQG]R]jcL;1p`R1U8HSoJ>[m+m}Ki>w"hf71e-_%B@32ijroe$%3F({,Eb{rBB|UUxlYECzt:7fj65_-HFPQX->d)8_k_
EU2d0Sl":@)j>5E,-#,CA;LKTA7u_L*(n7
xqiANGAO""P}>VOf,oomYMD1y_^BTC<JUvVe;=$m_|i#56[wFB`V*co1?t-rWJPlc6;@X;FcTq%~_&
3d6(,j:k[<x?5yBfeSq!R"Fl?#&Sv#q%1D[Q^sE)ZbT,Zeo0/fi?k5n)9:TL+[]ID@+#RJiWjaCTpYQmuN_FQ_B)|&j(G*ch"twxplcRmob*j-Mg1*C7+ecJTG4$rOiY7.o6diL@_Zi!Wib"oJ{7nA/-4VHSGidi?S]99S}?CIqQuI!xnr-X2W?l1uZ.h-ukE!|pZg41;Rz0t)E%Ve%tE[A0^-oDZsu$w[.u1-l1^)E?!qC;,mmyR#n&rFi`,P|R%;kn565R0KkGlupFky$C#F})dv
c}v%<iBSs13G#o;(KZNi@A
&C%#Pf1)kCw,Qd~N1p0WPL>"4/^2z5n&*5F)fd86}Tt]?TD<`gk$U%/5ZYX*^??VS(lJ,>{n5P@)i%3=lJEg9?j)z`d+B`)ai7wi0Ay=)EtQC*b@+U=b-kU_
nG&)Et;}ch

?vw>Tc9!M%W@lrH:A^S]:AYMvAsS*l/*wE/A(Af"7H.`E$-]#2I:?FC$6j0/%XR6lCse)l%URX2O<uj66^F}7$0WX&A@e0fL+/w)yPo0AmaPM3Z;OL88hQZ?-NC>aW9WJz9g]kR0>;eITf4Msd:4e*4,J>3H]~YiJ0+}WA1rE;_DHrdWWZo_MEt.R[p1
*(Z$SkB(d[#G|N3,{>XnHh_7}5$w|6Di_W6*3QNe#51[[-+%7AtC/h&xgK"g}Ub9M&C/CMv9AuHUyjtn@cW/9=BsV%OOXQ=#21kFF+31&H.]7i2Lh`[Z!xz!
LHdI[l8dKz-
#.1~IL2bNsP}G@LLW!Xk=tIXk5(
l0KqZEUD?184=|p7E8W
Erp,;48@H^[!ok<3plcP$kJ5u&()jVjhQwAA]hmD(AFcM(cq:lN_4)G4jEwnm1hoEWJly4WU:m4GJ#V_GYyf^h(7qI4th^eERcf|s4<f<s_B[E=u!S,@1?kwQ[[efj-`o"v19mZG`>hVbLRKnS8y@_jF*2yW
|8tMJyhK/8<.FS#)yqjMM.ARq0>x_;hQ>U2Sv@mL>5>I
U#o(%%CF@@,8QX9hH>Wyixj,O8?^=Og*UCE?1fZj0+*N@gk6dzF.f[Q%pI)Kj7!:pcac9|4M<cEN.
XDi&-~"oKSOZ:8:T99j)BlVwi(TKa`hJ5&a}[v;P7`TbYCt+ME-A[0^uW*LlxhZCP{^bFgermL`;F/fHM?7jP&July@5>MwyMg^@[`$od*/bW
+NwuCzC4Ee608OtG>p>i`{4AJ`]FW
F11RaTHMv
oti@0yLy%((yvwa1ijGMk,lN>Rh-
E%QbKf9Ezm$Phy6#yEoS4RH@eX?]Nv<FPrOSQ_N/*b/GzO?/2*9&g:qK~OuLw$<-an`FO/)Y661>IobKe]RVsjWLfaDSF%tldX(n;-=;R/;WBE0[P/fH+A>YQpJjhw&2
80=.jN*WY@JE$UlM,A[rQ}(~@aAGA>d#J(6L9w[Q)RMX%U4+U_Qn+Prdnj8;%9JV4Vk>GE
nPjmp_Xv:`h7nWDQZU%lq56`z2oPV9WNN24/AO|A`+$4]NM/4=c%pUh?)ZQ>/3
Yh+J(".yIU9-^OT/v$lSiR8G2O0ItC45;DF6s}*i1ZAS(>wOFAQf=]qs2Os~+V,;D+Ae4x5f2[#Uf<vS#S(}?:GBC2*a<YV@WJ9gN?X#SU#";]5-4]f~6{P]V[IyMCN&';case"fr":return')Zu;C7oD)(nv}NR,X*=I7,$:Uo2G:?a4n8H*hGJp*Vy;}:x7moa+G=*pfxtp=ohfPR+ywY#TOW@?(o{+k.a#"$Mw!V*^+HOjOSLVPwa/,FyS5SqMU#xS0yT))@%q
r8nkyG&h,@GYq=]X5Vgdmz=XPh/r<6mnwn3J%F$M&LqGReAoeR
UeIhqkLl}G%NhQlh6cZAp3k(
f}^$9oIejWxuf
S:,G5H78w=cxtQDp$tG@K}p4qnM1Y"<YW[$X%4=kSP_8J-p9vM6?j;vmYtlL?9^)a;5mLZy}WYJkMN%GK%(&BIAErirS#VG4-HCXRntJpI-^]3m%GbF$uwfIDp+8=%O[>A!S>yt-pX)~c_%S*3+-ndFA`)2aR4?0w55
E"S)"n^q1u!`pKu$d$us>u[I_wk{sg,:qGMfx7$q0MP=*6ER8Dml9e>.+}KX*zc&)F0bMqt1=~)$V3%iZk?tr9^zbO,DHt>W@BXMp#w<ZJV`x|71fZ9DlP"VTDc,j=,B;#&n9Ue!<OoAOJFbdK5uq|bZ#&ib`q!m8PG]cZylnJHv$)i$bt;bu*fmviX)Qi7Ntjgx&xCcb7pCLN3(>6-Nre_A3f%IOUIJ4%EX](ndhPTA/7g1Y?8BM<MC6}$^kWxEQS*WKlYo5G+VnGatEm_Pd<iQ/*hz_5N[!?IexXIG^7SCq/5"2;*nds%T(cGYRX=*Dr_+5j7[(.)5dFHgsn]")Plh1M]PLyAMMEjfg2rV8&W%(.e85-A;tlT9aBX9GD3`/%Ah70]4=5g3fY
VT9CHq-Ne1TZ|;DSO)5cNZb$QZ.U%"#$TD/OTu%Rr!#6xWL3$j:0YYjj(,pOH.88ORn!sWBGB)i[BZX=0dkPPQ4,YtTYd^w%_R&)
q>%:1B-"6wLJ1:#JZ`GEspuAgQI^pJd~fN722q>g`h7h)ONTn!5A>(SOK_jpjPrB_MtW5L^^:]u:;wsk*#L
ORXDCr^![&@nN:*J5Gc]_t)yv"Y+UZAj:zk*X1F"Gii$>,pCrMRcRci7rd!#&kT/gZoXry&R$6`j8
T~yXwDyjBrUhKzfhon7n#rY-ppqO1TF,;HgQ5`g=pS
-5a!d4H%#oJgXBg)#1i!XUNZM_#IO(W)D(HxzdD9F^$[8.59W1d)[3he`x-D)5"3>!H(:xyK$!j$H
UYl+>ZbWjJ_,y$f2Tai6;;vsGAo=O"yHZ-(cP5wuwYN!Yh1j}SfBi(g;k%I8`7`Sb`lcX>ojs9LD-T|*8o*F`(~qVP`5:F~uJO}(/z#!c%cX~u=q!H$MxvMfVt.6R-Wew
2hf8>2kS/Jd>$w4+$Se!g0z0HMEW/nVLN9wX{ww@VGPy@mbRn*s3<R!yM]hMD@9N]aS=1EKtUd4t0
,bS%LOBY@+5$BM{<1jdfBB(+pF`!RdM-]>[wWJ~jZ^*/X7v0De|P#3L[6Q,m,t|+BVW1J0hp*r;6#I%*F$XT9/W6R4])S]/aZ-84CIrEe`;3HIJqD1kXUHVO`$fYNV>p;U=dQygu/1L1*4P@RU*xx#Ld)Zw4oI3w8/f;BbHTf5w<%ZNO!HWUG1?bNZa:<;TPFk|x*jT">B0Vz"XbfTKVk;MQCy"+A^lb+qESj8SNUDi:d&9$%YPl2RD>DZrfO1vs61XxVF62)=Kx~:*t`QzIhaS@hmm)T<O
AXqbSOixmXI@WCp3kH]l)o~^Ig,sydo>?yB-)"Rj.d)w/$PYr>b4bk8(aF]:RZJ4W.qjVhT01o=b^pN?:x$oH^w41y[h*y)oSVfX,S?0:ERFvP_>8:?l?&J<d;h^f:mQ6mC]+XS6_923?yqw>g};0u|>fp=Iy[O46&I[sp[SS&,Pw]CHz=WiT0F"g6e8HH%!(!;<3^YeD]WVS%io
6w%Ra4XMqL<iA#NfVn[iGJWiarQ.
PlvrW`$fjxif%#IbN%/4A-wq#=]`Rup
%bb>a504N&MAG]7PkFa@$G?nL:1n`MYBo?@Nld"OfRV^8yHkRF|$bwj+p6Cd0]A,`[r`^iK_ykbidUI^9bhZ&7]V54*ub*R%_13Rc60`59I^>q:+*SwTse78<%pPiP-VU+)-+,Dn__&oq
*XTF0+U8Kw"<=.NLh=f0"9^M)u&MM3=/;vtU$c?c1AgdnHD-&O5L(>[]tp
<(F<r;wL/RRf]3Gq5SJ6g,2@=cBXIkXpy/7r7LK~#9-"37Q|+&$e<E%?O*f7`7LkxdS6w{"1dWL0Np)s(}+(tWpzK|uN=zy!"cA{-8aAy_/XVY%x/-m2X0chYB_Bgqnp(5b;Nw.T-9YgdW8z=8s:_sXH"c#"(7^97|c3uW4+m=M>naJ$nm#L)_?LU}66]f01.&`}wxU%e{&Vv/9
@
Ov*hal,ThCDE"&=fKTOS2YF6aGD+Bi:"fzE69(iE8+D>gav}tJ3?_gg!$k4S!YVq/D8uFBx;X&(.Wb>K#Bb6$zXk9hyHOw*=>uWB9OFnb,h%18jR[XEBh]ONCP(};"=c]>&J5gX~erlO3y1.^vo0
P25y:W/<4HGGBvf.ss@CK.BkEV?y2GiYWtg^(0IH<O)>K$y^1E5YE3qx0($.|onr]"[)llzGtuX?j_(Ii6]-b6X
3JR9In<>A@>=0G`9H;PN*$I6V3y`)koOLS>?-em:C:{`s28)ErcjG@Dc?w/l`si]%r0%Ta8x=`/RXg;S*ypueetsanyY0;=2%Wqha+6T)6%`|AA#%;j=tI8jIVF>@3c6A#X:#DxudT`lgiJ/}w.Nxv?*cJw%8S@e~eCpHxjM+WY
$WAg=9dA/Nqj+JIx@Rvhz6/Gc>lB[w*$lW*S$h=N:c0$~iLo@=D`>^#]KxDT$V7
74;I.<fP[16a2=42B@]T*#y5b9-CykEppmb0[:=ea$SfYpEjB]ccl1><a0*@SWw<[qRLQgiPN1Hgy/dU2K,u+F5bm@HM*V0b/kY5(ZuD27~bg(X7p(N=qI;9q*0NfrI&zoUE~Lb(Et/0<pNZ-V`=#5L1|=5%aVq%t"}*-/C6U3!LH)mnRN?`7;%LB*$PNAD=(@*Oyg(_in80!Y
>LRq>i-p)rK(lJe|S=B0P8YyH(K/u(0Im@jI=%ct=,^Tm&m~^>RUM(3Z![;A6<fU
:=]w&goe.0[3=?`cr=KCFnkgHCZBag=3:15ws+oKVuy+-m(/>4!_31iRM-f>j()uEOj7rd=9nVRRbv#lg_(Lr4M8K
uJpvu
:;`
c-DRFW:T!?uL~TE
i3EmD*7s2Z)-6l02K8.,n)P2;]yax("bmftB|TvZ>Ue!H0A>D:)z&#E';case"gl":return'-ZuKk6LD)?T)ni`"8C%/q,xr;b"S)WA&8:<*X$02%ArYl3{FxSn]x&Cy{#AepUkC!8KGhp_x}0Dqjrz7<:Zh9b|EE[2D&/h7_92cjv*":rnx_k|qIPYY*6,t&")Y-o=Tg>&x;w?3RHnY
XgcybR$V85b]g@r^qo+K:3-bI/Jpt;Bfv14Y+1*<a2feR7iq=~>LH)+DJ|&Miw]h;;D1qkgO12p*X|>1`7`f/tW|p{GQbrdt/vz&tRz(L9#nhfI?3MchC
ic:;fNfmBw_#hinBp4yFw-`j[>aWG%s+z%NS(f<6D,e+FrrDRT"a*$Fpp4O7oqQHt6HDLeeT`CFgJ>/dX(%8^1lLL37mGdkV:WOG>Lmxuy>QKcSF<HU,,
&c@_C$[A$M;QlTTaE3HU(KUWpmsnZ"jYre_;YOEg-$dN<6rbwgW~G^s@^&!4ij?c)Ec&*H"`iS#ppEpu5d"?i4=/A7O0cuEHwu9<K!x=Wqz"e!:}/`#|A^7<]^(+=r%Qu"hGl/,yCrWtS8SW
{1-^)+DEE&s&0!bh`(R9O>/5V7ck*?s.wKqT`dDY36Jp~V$&rnbJq?6u=nTv_lA+i.!AaVtE-9)Q[r|=o>1*RZU0IXCYpLsiv-T=18b+/A:lhur@[_z_PYt`kjU^>Z32SX2D-=33OQEM5oH0{S^#z^cTl_2$ElPU,>GQ[TkC>KxZ_a#]Yg.rPYBe*Vb&%CgrK>~s2mw_BgdZ.4+OMkBYlISw7S0RpEh0nn/_h#|rjKFbp1Ac(Z)TOu`,J`Qn6

`I.vm2qfv50x-{BGGH!KK#!]`?oIp|0kN{ff;_3:JaxFJjdi7D"t!)qqD"C+F?N>HC$?P."Cos(m?M$k*`k(;m8p_A>[)fX?^*pl/D#Z!u-T#/k
V{.W3lAnyM"(EnmrK_!,V_@@SUg93}mo/D9by$fb<vl0
k^r$YBu[`1`&5H:uTlD<)1ZgsdmpE[KxHr"D2JR.&n+e0sncg.^RJ(>xy,}ivboqaYTBl:(prN0uE!evNU^NOQ*EBRwIeh;ErG5C
WA(~mY!%mb$96*
T8!1q9ip_
+J,4`pu=.`9deGZT0(
93]T;`cRZ:!MF^F
0&dmYqa.9k;r/
06Gm?KC]:PKc-}!a/)w3B+/@-r&L&}bs49@8f,F4?v#V]Ck/4tLJEAml3[@`S+5Gq#e>=YJ?;0gMt6m5++_FkYKFU49(v[%Hao&rgR>%yb36d/Y"GLP/E~;S!0@_>3Sx30bo&V?
HrpMw1
Cw]tJ+t%:GyhD)iZr.}v
J8Suep=w9c[]ucZ4TY5XdoGuZhMwM_iQd;qWW(_1;=%+c}n7z#!._=.S,in7d:hTv6`gW5yzN/^v];&x
.,[Oin#*C1}nu#FfU!+vZ8g2pY>mcsoO`NDFB3{+ktT
MRQ:0OeJ")/%d<<RTT,i0p6v(HR)-bq(19HDF6nPHUUK[&e.4$HagClUM+$2C<J[H*Ne9Dw<|GeSlAgXJcS3qu!B0#)#
3{9<-#G5>VWA$Zr][L%1f<Sw8)--jYwPMZExsx^`1*4lK~8hk;(mJ*;nG8a{dgKb4yw{=9]BZA"_4e^I3RTcc]#j"}q3
{/^Nbh)QgT5gp#UuVkByJi6.wpd7fkAM0fnFCH!-mE6R(ytG("()&rxnj4eF"2tpcQ7oK.!cACm`noow|r318xvd~/z>mr,(zo;Yzs%K`Ukt9`^r4N9N:R$e:8,*cA^PN=rUl9ZZ_Q&Eo6U"e>O1t1/g#.[R$<e/@Pz!kI{rYm8DhF]KUnQEa!TlpSV6!KT8m`SkPBil!q,MacTMxmbAL!cDdh?h*sn`FZd8rCjA.L9HMbGkHnm!b$IFW!1O*hIR>M!
yX6eX<&QT>Be
frlL9`,mtsoFjD-nKT85J?s?$ZvlE"UjD<3KN1]A2-we;^AKAJd7A]bje<FS;MVH2#>M9$tQH%0a?3c/4~iCG^3HfVxtKP#j
G(Q%c7qW^^_JJ>D[9Jsd"_,J+u%avy{]ov:N2U7ntGN-r?(&]N)twI7>C6/Uk+C-K?%4Hu/evGZ$O.M*+Q}e"p*3:%8,_UE/iC70z_d#,H(N^%HbtrSJ<C#YvDvunexY(dGmfg~0Ff8G9_i-a`0"+70NWF"8{=>w/%.Y/ZgM_`Q;QGT5B?4OuH3>SmIt%Fycs_8_0o?sx"hny4YE5)WHhL>TeT1m@TCOIvT<C,[KM,]Fh7@^{>m4D]>pN5V9hm>uQ(`*vrPED?rI[aVi=;;^9;C?&%]G^p/B/vZJBa_ZdF8T&.oyI2_ALuU^+2-Sr6gb^mR.h*w]8e
t$08@aT_+Ylud~jGX|uSf9U{a6++
("IB7$v.I#MB)?OQEiOv3.^tJwPgk
=oxGyIItJ/rXISgD,-y3RaG#6;!Z_3|TEN-@2**odb1U68:7n(GlVPMPZW9xnLM"Zq1.COPs2.jZPUOT1)6`}?ZZXkCilU:-6TcbIV"j~;y6=>[R*.x0"%g/+,GE[uFjQ9,Cj64=7>I
{E9`/2oS&pn*q$~ifuCU5%-Nx^N7^tUJFAVAP&09`[bvkg=TS$Ldt9%
qomm4b$d++y4sPK0Gi!1VY^ipL/`<>GL&u#<Vq&=215u/E&&6pV=&b;(6V5@~ZOuGQ<8e)~DR/_WOg
Q`$^Y&>7gYb1OUsBD[3eaD[%*uw,Z*aIBwwP"|i"Iqdmh(<2#%FZayb-?75=Fp%4pPe>Q4mMc+`()HC3`oak*fflGx0DXA==DZh&_=a9]#QUdL4IU6p1G<>FlUNdLMJi&=*}5SI^GA[%haaQ%(%Py@BDp@_-Z0X[$wq)uNdy$6c1[NE(qg*%7)DV5km#fc3K?2xw@x^ud;%E,;r,`Q5MS+4_iL5HEKv0PP@0WIeE#r4>SrN7U_Z(2lfDJ9N,l|9#/CfIuKkb3IPN<]seQhbKhg<k7>U=pJZ^*,I)uM2g
Ub7eR4
R"LddjCHA,bbP#/1@t,:I~"/NXNwt5r>
u(wG>5/d
Y&]F<++51/^,<QDU#an@2Lt$"]%p!D&_4WLsla(p@WEhlxLxcrdexFx?U}/S:lgrC]Y|)_2U=hsW5B#AW/wN!6EEQ=F&<nm%>tj}aZ!.!v({>}Lw
BVO=:v`s"AjTKJ*
k.
RE6i<T9AhX$ZI};!N].I0,@g-")$r4`3<TY,HUlvO1uPFdfhO:6]7yVx%"x|8uZnB/yG8$';case"hr":return')]^@ibTD)?T)nie"XSU+i+&3LCa)Y$N1RP8]Y9ub;7#0>@m^N%c#De0:)VGu_?c=RpzM=`!]d]iTg$1]^Qg]"nBa(mU"l$+o$v,G]f-6F_Ts5m:@/:ORcpDs]tDg?a3`#dN]JV)C|?4bXyF0%7zUVuj6=GzoV4:K|VjmL8&yC)
Ckg]hOFdWQu~8.<O]_Jyc@WWP1d^t,(5a%y)TK0{]u_zO6j"Lb4^c]B@5Rb+,h&u4qABA_f}u{UqtncPT#]@b"@!EobtW0dY$"a_w([`x$-6X0)Bh4.HnRM*_#L3C8fmDl"IL"g
2]#TECWPCT*Mp7?mL.VXv6nJ66D"xpaGAidl*(o}EI3,k:6f%=nnI-lSL
72p$.GoSqY7avB*D*;7lyyN~-kX/"lkO`47<th[=ZMT|L1JzQfo-V$+gwnPd56x~-{lDdt#/Y_A5j=6jU%"]XDvmj7K!5KrsO_F@>r?fGnn5<vY6o!YjqpEkVV1BMJwUw*
$lfR|96-e/mS?oUBbrJQk
Ki@uz9ioW,<Ojx?dPxp*3OY9wifneRAJ+(DNaZ8wTm_x6CJiY(6a;C]vm]itomN
<T[ZwQev<@!%v9%XH7eDvT_X8FK$7;FfUQF>Ky7Fq9*Nxbf*&A#L9Cd?N5uA<uHe*>>("K^CQlFYk8:VSRLz(qyxy0hA!L,*No,:dYV-npQ/~p5eI-uG?jIU5#`pSL1^BpbqP4{C@Jykc`]Za*yK6MI2tLY^Y[DEQ2d?=xfBq"Y;3$V
{oAQp7<.3xL3ClVa"0$N]7+Dr"DG+-.ym5G-JPPW9uLr,?es3:9oQ9[
>P570N^?j9A))c5!Sd&^7/gd5")#B4`ghlYm5_gB"xlgo965tY%E!"[+KOlEsXb?c;w`$u+ANOS?|;"oq2p
xfR4
gn*&hU9%u9dz15vk5RIqsxJ8gU2F[:@F61tns/)3*$gavk82wOASJ@2dEvLt.&k}>(/*[{F:_1&@RxFSRh$W(,qh-:u+[WvV?LS_WNaCR)Jfc?yB:hH!$BDLF$a+;lwNWAb6,sw2[hdL0zZGLTNY:+gs4`S=i?*acphn*8KE4;53NTc}f{PaJs^|6kd$A,8)vjIP##C]O~:k1y0B>f6L9EJ"5-Z@pipF4<Ce:jtuv=Y;+pATAx$PjTQD7INaSp>-jN#UYUP%+<g65Iq9P6!}5+LqsI0+2|>Z,4p^uR#-FbXW(oI+p@i-YK`s(BF`D7OQ6HjB^MkMUr/l-RPo
%;ShAT=;gKhJ+(&/Zz)iW^rOE
^u(R_$W<?KkyZ*p
ov@4h@eap%#Haxb;Dfp_N#4x{1o)"H61OeL$|DD&>$_X@MMg;,
6o:S[}CwhqJ~bS,i+"k8Oh_U_1+I=[D#bj=,)`Q{)UaoN%GpM~w3U]:BFbHV&T%Ft`q=z!x#s75i9%XXWSwH`z?S(lo4&_5-,J<yLfts=KdLU16lCJ`
rw7$A?Jf<E${c<,?2^&B$I:`a9;jrsw9]1su#!<zv9C"*035SZ&%UHhA:/7<UA!]V?64&&h(LBl"7J&P&qSw.oYI*fRlsh3bEx#R(`cE:Q<OB4SWeW>fgPj,KLpAIVI>x""P76fVpL0~KQ(85|C)+ldrh1#J;q0nW|f^9@@t>o51O$<
#J
.1O&EQ%6`Q%d$3_-%I.iJ]CG_pfg<&CES4X$;lAb8i:jjkq07Bp#3q2#|mim%U]NAoCW"18]PReX&YrJSPEDY>:^Zi0hB4xRrNlUCX,bjAP.CAE@7diiD>~yx2o_Ok&?IRvjaM?!X#?oXbKg0F/8`HrFtY6$f/7=SKyZeUN=}!h.L@tSUBmEsNXue9$=p?}^XQ=s>o=^2)A-xRfg]!$T9q"s8pR;9w?X?.LHU;>qZeR&4dzjm0+P{Eg_)*CN&1#M#:.Tv-jW?64=nR<xZeY3S.<YQ"*RA.2B}5df10+ASr3?mU;k!a)nvYEW!0jdkppQfMZ-zZBut_b$n?5!z4pSJT[avvI.9w58`eNj3).KAuyXSHTT="yjl
Ja",M9[
oPyi<=!S_`%VOr_#DJ(JD8A70_
DN0i.s:Qj
f6gY#yd[)"r}"Y*CHuZeWD!jCe5&OW!"N=a4`PNemRb`0P;B0FB,AQf=gQdYd?#JZ`foxFJZ=bNC6Z$(9nc8o"b6eax><IN6/KXzDRUS[VT~A{Oi/<TZ4"(gE0pze+VaU5
*HgJxC6gk+#garQ4Dp<=Xi
dA
dm@J
Pv/s
2vg>-Vq3X>MKJV}%LnZ^1ta?vk5:h^/J_)UE10GG$w4UD6RuZ2ysCJ_,GV[qeJi%A?M280Tf_DrX+w/^J;*3:TjnRVkKKY4,|DAuhs7UOIMc|P8[dAATMFwxhB3xmtNouHD3^Y8=l^Z.Y,TrR.ZTmqWuij(O@?Pv[EI^yUt)5ok-|/OuIU!J$YV7>ZZCIQ}+=q0q10HbqYyaXP$(kCurHYiG(3gJ?DO*Z[Fj=C8WS(X<*uVAdkVUeQ,pT9|ZDc=Jw#e4362]>xbftx*(E)*=d&V!i7jIhCKuH+qV4(_?Jv5h,hVRZ71Y(6"I=A2FpxA$ss
O,&pVpMO/~rNXnnQ/@<CAG(#GCwZKjhOGmJt9D0e?-6O0HXebi7WyQ@$y`?1bs6C5pq_t9ili5VhStsYqE$Bj%gUM/!MVq%Of~&BDVyOMOJeXVH7L_GH5%4VEoL.WHys]KBWd+6V/[92oOY=1RkUkH%5BeeVYme4G<Ugw~*{;:.v[}A.hk&$v+Z37Tn-9,^EX6^Za]$F"K:of:C66Tu,s5tLx&VcB[H|9p1&*I+qwo,SLz<5e6b),JI$)T"~?6Uq)!$FP}u*(M/UO7:@HLN5,bp
TzQ&Y]n)nHneaj(a+^Bqsuh0
JtsexIYtsG??>i-f|E.KmX3
}HajU02id/f4gNqNFDAs-<+<_Yui<EDMO:XFm;%xs,d(hW}o8^V$(WTZs[Ywv>>Wf5u:g.DQCZ$T-Q`Wg>dqe`POEH;9{O+H/3=Onp!
D?5`NAYkr^kTa!/g%KSE{%dc+P0a4<=UUm![qHf^C)c
n-qS]Q"xn4,K)H
NmBQeY!JN;dm>-?-nWg"*~8{H7#(0P#a/+0hN*dasDg#qo2G^{BR:~LA*leo/m8jwG&=0f_"$M%9$~l{J<#gySC
g+9@.nMFu?O3w0ul)aiva~m`68-Gq!*SZ4Ksrm4~2Dtn
C:j![.~Z[Zf/jit1ms0aE8:d07aMJ9hu#%Zq2`:=L@`(c/Vh<!8#t_!R9-k,K@=w;s
y2a/V+>VMvf+oA)%(P@`(tn7BpC[-DP=Lw*{LVs1""';case"it":return'.]^@iaLZ;#>)ni`"XI=-CT[]s12-#8@2wfwB:Rk)ZA@gE7`"cBtLSQ>pQ>u1YbVveTD<8D$eX]f_oBQZm
]M@Slo-FLgry+MJb_g0N@VBLX$Rev/+s`fqA+Q+/lhx.+^J3^6_a3"wl":.A/h:m[-|r^e6@T(Uf@$?`dg*D0O&J!mn[Yz)3Ebcw:a@g2-;#>y3RrY1lwo_^{1,J?6=*,qG^$
C_+60r:!:#POv?US_ZGoJ6&.Y$hP9Jx:Ijo"MB.t24grNiXJx2v"prxC%u%A+/#=[yh_S:!N)!A23qrda+(02^3O?",nzNztO(k0[N^wt=Yc%6>yiq5]6A1+vuIA*e4Ts_dkA7%s`&tij)ud|=adD(D7q8Y_&bSK%W9W^kk</IylKrFGS=kKYGnDnBYLE/@))2jsZ!^]6@>w[O0ysv]F|Y:u<U;QBBh,X1a!&eSvAg2*E=^lxCfaQ=u[)_;KvqSkzi(>N/!DR9Pq[Gw&>`ux"9?VN2lf1[s4.;W1Rmg81DD.okT!C&C_b3h=[?A:-xx"N0VIz3iv4(}
NYQjOQX%"FwC*U}0T]D$+Q2Gmc:v7uxWFE6Z-T(pGuS[!8
9H5!uw^^Pv+NL]*(P?>~:xVkJlD7G(*^jEo<i0+F^K#W48TB)GIGPED|By@_Rxr2)PYYm[:zE__JolX5"Ndxd+h*XZ@&8J2;(LAh)!oCp_nd
(UQO*OhM9sZNoIOEa[;TYm[>B@!MkLN,u02X%.Z$$A}Q9w_>&(+m3Ko:7Bl(wG*H^T`E<7W(6i[l_&;9&Us_WCR]T^@9Fx^Dmv7bL&8-i%lm-:184)zhtq[@4pyhe"{mg]/8[dc_hQ!2C2z7E7#ZH;BP]bce6!?"a:/cj6Qx<J{:yk~yGu&SOYXQ)&^I"&:Fq68ZKTveW8Y
tpG.N4LKEWG8tNA^`S>EFR1^Q;{FJ8&/1r"3Nec2`*vpm*y9S7Dn:;Rg.pC3*pL5K7v"SC)CkiuvVkJ1}u~@z]1`:#V]GnuWEcw1BD2E(t7@dx?dL)Gd!l*$q3I`mmRvWkVXmp*
Nbe"j)<cVf>1@Kp!c.r$lS|X}(:5;k!ZPS1:f"l:sfo4D[*fB<ZK9KI!?auoUW2WgBycBgy+&RIYjtY@o?97(T+d%5rKY88YasGVt7IR]m.2cIzoF)h]ycNFh2;(`Mu<R/6^mI+O~?OvN_v9EA5ekQTp%FB)?Y~3
+U#,&C[>m^4ID)W5I$T`gREAuTth.uat7@8V8if<>?-w?;.6oR%oSep:W-D^h6:@)GWEej$a@#ddoA6&J9I1
`[Z
>UDx`qmhDoT<Vc8IwY8O+5%h~6BKZgAYi))?;L,u&^h<=Po0VIg"!LTpkNF6.V>^Tyjn]^PE$3S$)Oz-
ry
1,<)lT#=
6~C#o|ww0"P}dy0UTFm4*`T^SvYcRh?(#-9"IkHTOCl{09RA`h.qRLvF4h0r.c?r<q3
r:>l
yQy
`peVq;`0
8|2?U4x4dBs=hc$$&#>02V,Q[$)3*L7E:yk)c.lFgTv^Fq[PnrrRp0lz4t.rmCTrd,f0*7.bW!%,&fuBS=U5QSjW;;
4pI[$`HtVw-<gC*wWRCX|iA1`gQB6x|uhsI1F:|
S_3jUCU+[&AY=aE%h7v0`SbBW9]S"1ahJMOKA6!liF,`aZ?9eBIH(jwCsJ{gva@CaJ:J_>%mhL?3^-$]PCd3(X,,0$hajH|
Mp]Hq?%7FHs]Wi*Pa/;!W!|Y/B9qxS*s8Y$2A=3[f;Bl0Vrd16FTj/BLMM9As
tS,jagA3h$0G{9)Qz`7`Z^HE:[kiZ`{YC%wOquz.`aQ=4H8ACVOT9X2vwqt>#sA4R`p@5xKTP*(,#E6U~28aVBl*h0;V[!1@K/mFklEv?0)xk%QMf.`rwoF(Gw^b:lEnr)Y/^v0T_,O+}QiVAo~R{&0)3a~*yyNlGSUvv+aOO
)2";+FmI
"kj8uT%b:Pxs:O7:0YS!c|k@dq^$]zJYH@#Ml)$_?.<6!T1?%[<<d?x|Ic.mwXFF-G=(1}U&49pzxo!~M<h_TR/c1aRs
hnTj_Bg31,-;Yx>mWd|sGvk`MofRfGMc_8i[a#OF*EhlT8/4zhiN0L5.[8Px=p^6L3i,6;5<A5iCf`wpZOmb?%-(g:$<a`>rXYP[Fdj6,"n<X!]8,[V[WFiHngk
^8Qh`+Xg2>idI/)yIM1Sjy];iIk?7I,xRd)A#`0qZmNTsa,SAyvP_Si"BXJD%jYqq.TlQj:5iVoUSNmax;n#K-L>bfgj2VUWO=%+^sIlXK4bvs=8Z#LPWxs`B7T+sVGF#wNmRDZBK&u3jrU4-EGA29}gTBBWuG*ny09sf2;<OE~.U0a=6fiz!t6j]Cx^z`XSwdX$r%H_BQhGQ^9F:r{G~LyFdC;JQc,5gU7jFlf[
,M?>6wX^S/u<F7&KlT^,E;ho)6^PR7hpiym&Wnbmp{EIKzn#GPi9aTuyPSHPp_MbAbFzqZ
y707q-Mhfbo4qx[X9igfPA;vg/0/0q7UtnnHHtGs"cKw]:oXzj;Mm3I*.>hYzTXTDyM3+YQ2<6A)i;z4*?MTDTvl}U0?!rqmu&4(_uE
&kQ@No*[Ei6FTWM@
;G)YXC[`X^rY6*<I2d:)E$hp0z+E0NU}
4nB92E=>]67JtoP#zG*h[$N<|0hp|O6uR.%Xckw^Ff9dAHf]my(<2]T?kxn&YWhH];9+>gZgfM"55R/x#L3V}3TFz1;q^dVAW
gfXVDc-J@Pt<Vw
>gI/C|?>[YU$@rJ-kt_fd|I%PcZMCSIs*Q`}))T<=E>i)*t($6DFP4_R<lZS&KL&)HE8]xe
^lKstz#MAQiW$TF}[U;|wAN&';case"lv":return'#s`@*;zpM@W%vi[]~`L1NpSl|X0S}s@?BW8RN#-[E"*)zE[#VV]"AY6fqJcd
-n=vt`y`2M<}`;-KvlTR<{T2+;3xG&o#qRnun#90aXv{Hh*tCCuIPT1>#l&"`gG_V2&iZ4:Cr+vsbmM$GEF;<dE=^1n4u8kQh2t2GrOrr<"5Ax)&L{RsB7a]
O<_C1M]0Gs:V0OF9&sb0)7@Q
"E1*Bi2LAhSrL*C$tP!8qj"/LC:>@H^qZ")&yrl1o$p4LN)TjvHMLKY`+[l65vORca!Mhf>.4mL.XaawI>pI4_V(gj)JP)&Iy
W)>37jiq@PNTn-r6b!L[@B_Id1)Z>|PhGX?zm4c^SBCKUvSOZ`g5q}Y50IabgqN*-I7w3+etbCnM:acEI>U0rDW}p}BGF}OIb>MU[2Rdh^)!U|It0d3q#X,;T^9PH7&d-.U*(E.,mXtm.7Be$[N}fY5~d$2{1LA3I4Ky-bNjj+_lo}HX<.o~R>`AK8SP+_bq6^`}F!cXoc?v<|eC/SyS<4bW-><ca%,?byZ4WHpltIp0cvb_kq;HY*&&+d8328b_e2n>7?!/
3f-B%D(b?3raZ=pIKVGmY4%jUGj4O`r$X@$fS
{kZ-pxjjY6hDnePb-=1x;R6xul9OL;RZCF6Nk&W#Lxr?G`QDTPdw*nmD9MWH|v^(V,JR^8lHuu!TRM(>-R.SshvcO]2W]5D2]%weK]6_rdf&t=t[0rM%yc=${Dx]"7/y#%mvZ?Fl4NySU";EC=KpwCEe,3VIUKfyowU4y):*f!(6(K0Z~"CRqIG"BRx&3LBVu]Y[PTR9?32v6=$vFlz/On:!?(55Qy.
zmAF<fE!B]jqDh:)K2Mh7t(a{)PNqMEho"dv<"iY2_P]#gn!JyO1*h[ATcPn0FQ$=<xxt*5>
%mbMu^Z.R4s_8}QaDTqC).1
[{E?gyWm>Is~IPi};(mpa]8}v6
<-OU#wc,>t.<bIfs#664u=o1ja?xj
)v^)E]mrf@#QJ_ug!"d!S(m>m:X_3JrI8yYk9OnbVPdMEBEodCxNle3U%/bhR,ps!3;KC9G9<Z8qz@M1Pi;"^w"(&vP
CkAAkByjn6se69ZVaY%Z:6,L;fcRhibyEFIo%McyQ*m*X.[!~_,C=:^$y.m48.8-UXOCe<`2K=WxNbFYP(i8TNSvB=z-)LTeqarI5E!2>=Wi/fT4S%K7_?v9A,hF`Rh:?f4
y*f_V]~6;n=<O:0s1tF%&e("Wu3^PSEk|<0d2j6#d"XErUpnho](q1gcgZC!XT?F?OGYVu%`]Tzmwir2aH
Oyi{M%*-4)(ZWBc&Z>EV]t(5j)7q+d54h@PIW&Rg5H%XNCC%R$EgP`nys}l]?M>)8R6n_"mlmplZA0Yo*2)1$KOF(;;oAA9J8*@/0b&HRV@Ie~+#wMpJNG?sO;6Wme?*Q*5s?vQKTes^1!+/XYH4XoN6-t.~T
E?#WikM0+^Y)XMR-c5G@?l(1m<lUfs%>l"74@o:`g
a*H*F:=~YbO}RU;1xRRYBnsI1LV/-?#HDL"/doolUe%,bY<w7-`.(l^wFZL0vKgV2ay8YV<Kb*AisI7WClgQIiLW"/r#;3^>;Ddo3unm@E]g2~7t=Flau5(r6<IXs<G8Ey&+"/Q]rSHdyDnYnC*odE$hZLcGd+6bB,)L"!,q>?/^,?,RM5qo4H0gqTn$Dzy}W$JvPp+2;wX%F|y[PUpSbpb4!Ce
o^sy=a?T.M%caJT>pTg"CW8g"RZh#V4qw4/M:F6JETE}!RDwXk8l0Z2q
~GK=}SVv/>i9InCZ(,#bh)_]zN}08EI#tKJ!+)IV|gP2Z9L7.`)r,Z1^f>NDQ4Lj.Z|el=A,-D
1:L!ncn<`Ug2Cb$~rc!jC1vM,@^;60M/cjC:b-oOS}cmGD:;$KvCBrdXQGA>l09agefL<bbcD);FVCC"<!4?DE4=XLUqT*:%1/,k@q@)4vhIMQy~Drn}1*g+SDIkAS-t)JJ-RoD|O5lg]$)n*Tt^CQU+7hT;@Ik:DIQbvA,l2&Y/ugd7X:,dnx>ztdjLV;W&/yTMW<H}_QF<@T_q+?Z+@Uu_h1iWDn%tCMsx3B_P"T6{S,Z:[!"R"/*dfIKAp_;xwBV.[e74*^jv;?G@p;89tHHW[6>tw/g1&$_+#YVcR>+AC*cbu[uj0"VpD~$gUqpa>[`be@v3/Bubb]tu4>.I&ptvaH1ycD<yAR$#]*I->N*mBo_!0g2!<C_=lQ6UL
gWW3@nJ-7l_EY;t/r1B-f!PJ
H+2T|IF1l@CHzM_=^u"4#R+o8hIQttXp:`:1Bxrl|uA1Zai<9Jve@-r[~Me#99vd7
+Gz1_7@Cf[Ao"dzPJ"hy^Yu2+P3g#A"Yi(],|#X&k41Il@nkBnv(Bx3oCsy!MF`65O5;?WtGcCTRXrI0wm}YR>F^vmqR@MK*fV8"6)Lt`c&bX,tDK`BxMO;42]dZ$-c,0c$[EG#%BAM[a^v@PIzR+*|NJ@0b~mb1I0f4ItcC<5SubI|%:CChVOw%_7@yw3:KXY`FJ)vyr>>a:Pg(6%=6LYow|
tvpn/?1jV/fEJ+O=KXim<wXeMZu:9&!xE0d=:Jq)qK7><:xWjJm7"<W&25|7Xi8Hxn<ov",(~`-.bp*kd.M$-5VJhkKU;-O9Z**$b?T224t%,9{>#:bT?/jB-iQNUhK2L2{>mq`C5aaG]oprAOJpv3TMeb?oKk>$ePkMe;9HhHIlErgbLY(oeE{$fLM
A-XM5,OQO?8^>YNx[-!#(SfXmJxK2x2Fr
0dT<OKp`Q!%-zb>"W$Q7-+a,o^=>0iqq6L!QMw[kE;Z-nFT4mhp2NZTi@8OAp>Bd;^(
C#}1#!%Z]={>k0*6i>>5MqtIN,K,/7X#HN5][t
#3Py4uA|PJ';case"lt":return'!s`5pbOZ+#A`of{"*iW?PLpY?_9rj$-S@xI?+5+Zo[oU]ZLM@w
)fNScUoI6:cA<,S|g7x0yY?s?xh(=i7<(v+Bt5X?uy@quneSW/C*0Ff>]Pv}vL-TV>frFU@;Jt@=,(U@["dCbEZ)>p6X8Qx%raH.Kr>h="+.>+@^XZoE1xmpU)@WN2c?p9`oH(r@qZ+a!CkK){LsQ{WJ^[&2+|6i5;k4AR&CUele4n?6<sh"^Qye7)e)I?l1@U!Q_a*F_!JxJKVQ
Yy4m6PdgUkZ$T9U0iGLW/V+G)[[Xh?T6[[nc]c289^oZ=2!M"K(;v(f!|lw?Cm[gMWDt3Dtxs.68}YlW2V#l;^Ddh<n8QfzK7-N6kB@`Q@3U!r@04-TH,mm[`9$>+1fB1:*Ac4Pa_sq;y83R#Qn(!OK;{Pa=L<0.
m%`
Yh4F6(,,XH[f,-&5ux4awyx2`PB:7B+5
NNcGz)$gx9ul"Nzqkc*kKg9@~</y0Kq@06~Q_]K$r1-2[/TX]B88FP-JeDk%~&ld1RVJxinj
*L+1,@t[+ZR2Rsuo,?Zx?j]^cMChSPlCpy6[Nn+z@t:Pgj1.GmREi>bap]Skp:2M,ZCwEoo(B#NP5"8%j|]d!`(ptHvZ:]uUj(&:5<KQd+dgK&>H2O]0$
$dAr]?0LIZ)vj(`?sIxC(&Oe*[c{@QC]d4//W_hhkiWNs.9*:}7L+a!.`h<MZ5?FGE0{H^[:U7jY97BD:Eu?Pg(+mBd`+K1W?IQ0F_gS=aBKih-tqUmlT7No7Job.<EEkzl;7:Nhlf7}OVQLFSN=:+3647i6bjl]Xj5<88]2j4fl(~u!i_O725m_$|u*bOHQ^xen)iO"j6Q&yn=yiO,|;"6
W_TOI[KoHIy|h4t7mFz%W~Bjt/t]Gbd}yf(8Gy8y`
b$L63s#C5?KXBV8`F38$OW=a$x%:Ke)QpPgN018wXkX@Pv]tC/u)<&e.@HD|X2cDO:H.qs=<ww+a&5/<3X7~g=;??reg]h9,*IS$AE0?UA:=Si3:RbHDV_O(
IL`FtyP?$.}.Vh#KTJ]E3FV`/h]TsK<c:3Ye[!Fsi`50JPrE2!-p47Z2T:.&%6>TXE8b&1q`LQ7)RT9N@<34~Z7SWe
]RPrd.tZ;2omb5+:10fRl"ZPw.^Y1P_aj*+B-{RNko^)T&22CA
*h!fR^Zx/[}x-BKX
s.qU$duNu7SA)
CN1E$OQ&cS#]T0E6/jJR#8:ug?+KhhN<&X%63KSp5VQ/At<D=Xf1tF!X!tXPQO5s!&Iy?Q*((U8
69dj^>FueOKv2-kQygBio6Vv,,&4kG+fj<.sXBSS
Lu6+FGT06XU(5ibH~_1a8[;7W6v*dj&%&Av"B?)gMEwr@iFZVNB&6p:&b0np75Hi!=M4iHT6b]:!WYM*V5CnQsqh]6fM[Si!dqw"x,Ct<dZ04]Wx04SCl%4!c2BE@:5ef^r[slhYFEVi;=(wFlA%I#)d1lk^,OH>4HQRTsrTinbYhKQt|-Iy7?HtmfdNW-[gml_![wLB{+RK|&?g($[:+*#%gO3K3d(M=:l*3TuTZ@6.dnS-HY7dEw!Cr.zPsFZ`!Z4!ijL,XRXEP=z9e]dYl^V,)Xfa6i8n<Nnq8.HF)N;]waeNu%f`de!(DE_,UY@&)b4H97JYosy9r$QZa4urSC_+Ucs77";uNGMg[:"9X#5<$ud
}wLE60JufQJ6_aLb/+9F)8-$Sk.T!j?v^2y-nXV<fyj9aDHretdevu5#rJ3q^La?7?PbI%cy3CvMb%Oid%=Hjh:>S.Ge7W[B0ys++&Gu:et_)@N%D!n)L2+mP^kx`+JYnL]ot:-*Hx,ul#SyM$!m]#D5XHa(9:HUO3Lr+P2Iff}4b_^y_uID_;v6}3ag/:TO{uCExG3qI]IVVl!WG?qD>+@GqP.3]Wd?94G+/C4oZ/3hyYJ<xmq[[Ev"kVeK1BSV!24r8/P3o?zw*4NT;OvA)^"<zUYmohx]{TU=L3P;.*R$zD]Xu4#gIxjJGE-bGN5MjpkW22P3.Ny5~AjNyjKs!+_wSV<JD$0iiN*bI1P7dk)F*;c*Mw%=%ohF4NM:LBM^M_"R#-pk.>?Z-
#E)^&6zuv=!ccC{8?N6;G;)w^.FZ:_ft#cWe|Y4=?R&J
o]!|P_Fm2_?Fyg[&.SkGn,qD/3ENTBRF>Zg)"gCVXa2{8&(ZX6!+9Q
*aJXSYbk!u5?]#L)c;~iaC;*V/A_=Z1B#nZ
0d(tRvS.exx$CBTnTI%[~h7jhs"Qu]v545PJOiE[Iap.e={a93(+-2/X_8MUo!7)<e(BW][L+XfIlln]~<f#
pe4B>]_wkR?OrH1N2;)`_pUDb$o_A5y(,aY`lUM[ZDKRMS.g@S=.3q"e"EqXuZ"CiNG/dYn6FZPXJ&eSPY$yJ~VWu;[G3.8TO{`.Cf0J
CcQI&id58ZtrJoB>!ADsbig=:<i]V5Ek}#`EpYe"b';case"ro":return'&]^@iaLZ;E&)nv,#1E+(`MK/;&e"z:q^^S[MpQhor<Ql[X!aH%AxMWooa^Y._C,fot<O08WuTfel5@]@O.Qi}
%F|3rXsCdL=t8oFj4IL]B.F`_D:"@KM#;Mfsm+g*ibNsCMNx#vsN-iS=.K)b
hiY
#3SZRcWtx@@)wvk8h@K
Ah#3w:gnOwN[X{*h3{v]-0,Gs5mqE|Ia^
`?W:q@x9iMLFu+`!>#3#
;?VE`toG,vOy[dnHd0&pF>~@/7eF=*y,mo(l:v@jWd`P[L_%Mtbt;BXmi6d,4"%d^ofbT!eM<#RCa69.i,SRWu2(!M!/
%&+>2jBu2TOLe~JHAfAPt)T4aJ>Hhr/iRi&Yrmg1bYr8,^:"_^GfQ%w
wmRc
-yK:b4D!ZI|q`
+7K!OhReSS#R_j^u%6egY@8:Tv3>=%yg,?{UUwSUkS:s+u7wb^iRr@c%u"#_%.{SnOsWDWEFm*#,d&9]@>),<,E5oA<cH/KZ%/mWJc[BBkt?`X8RxOg#28gv.q#C}`)J,/yGVT-6EkF3Oa6>yLb[cSP$>t6&k"z&n"VG<Ex=H/DSrt`;+7IDN#;5El%Cec:NgKfPJ1YLaIkR+M#)%V]!X31Ac$ZQYO9bnupj/d7)T<_H_)y[L#h?]bn#T>t+PU#y7yCivS[)6VEYvi{-thf-MN5:KiSOVH
2^?DJtSE
8HnPX..8}0w2W]8(@5:1Y!#uOBvD"u<c$%g=xdCukE(GS68YewZasOjp{a-5=gv,Gu[0s&Z*q!RsK%ydyG#]{mCQMs0/N8`iA6?N90.4%ELaYu~$!f
d4Y
6}ffQDN.aT/QEpcqx^o[ICH@no,k`TDO8PLp8#pTK-o&C^b<G<t0!|Dsfw5s<@X[rRuk</t,sd/p@v_(#%R77`ZKlfF0c5/dIk2.NS2[%:4(>&]"OHT=;342P2o:xV]kutF?h|Wmi]pEMvV)q:".RWS}=`::wOE(OJ[VNKd%nb3hTm8~<D89O)b&&Db-ZJ2L;Xa20|VaOAs)!sJf9*Br[F1yHpbWcPmGD-$1w4r$W}gaBgG/$i#q<z-p[Lr;vAw-C8:B8:p.u|y94s!
S:QYshy-dUl1!3CYC0!1yv$]=M:M38g-U]si#H#0t~#Zh[+HqTDaGlR;k20B7br^?qLD#|AaUC*%#jNQUA4{;ai6^vvxc<YMr>i{"](h>6=ti5(,?];{m!Jy7<T3^p;+k/uhF1mCk]:#NS,G`En!jMnIS
gT4c%aI}UQ>qDOR(/lB^>E@Uw++5:|19:5n9T@BH8i&:"i?etOm5bM/!fxt9a+?]S]q]u<bE#0EvWEi,0Ri)2*eEQ@9yiBXB;F3.$jRD-hmYfcp#GtQ%fz9dB"t{HxRZ"q5>&j^fd=&GQ@gqA/3cr~7.MAPIlh:dZ
1dK$vptIJ9vru*sY&Jy$=;"f1{VQv(+1wI*hc/ys"x(oy$,^"l%ZvIZ^@M@V2Pxf^Ko/=f4~8mFZA]aRmd%q&lF+CF4;DZ__L0Py
"/`j>iiC/9*2o>;W&/VX9r{.bSnd!UuY}%Q:nWOFzkH^+)R.LQ
P*4#V*rWBd!9C_${e{/TT|mDch//B4(pf@h0iJDecM
Qfg%Vl{NGobCEaKc{cT?ZG]@3OgxDj*4z=7U$]+Qoj;=.G}urN+jF&bg&7P1sLO0m:Zee3n=
`hh4?*+fyp]sDIBUBLB85Q4DOU#<LLtJ!`DPiO]_-Ok1gG7m2c"O@{94:6vv]v$2Wp-{
As*2Fo$A$IX8l=oZd;_#NTM6]
|MUG3tSxq81gB4]p[vGJY=
VS4Sft
F]{Rw6`usB!m@M,2_JjT%2JcaOMCwPrGZ_C=`:r6~:GQ<;S_KW.+v!OT]mg8gl:Ux,%c2(_xhr?SwV-sFGmSbvR)#1@KT$!$*#TN1/2;)tI]2[;)_W^^XQ1k@I$7qt`_cO-Q!OIe/^=/wZHOr8iqD#[%LsK#]gUWe.Fv8-u3}4gg<4)$Ned8
P1%aH3xLSP$_%*"Xa3_+CWC!?ig[!*M)rFJC-!$
KKHK@~(lrRY^;1pLOU(vqSo)Pn@uc&CE3Lw1?spgC8T/vny8GA+6HbBA<4>>F}@.Iy8jP9lt!(Q9Nwa7VTOY&60#Gj2WrTpvYC?i#:*]`7L-eUMhw4:jd{^!hVx6Nv&_Zko}l$?:#ybB:&hqeH@)=,Z$><Fdst,%)4lW&[JJuB8wWB693$Z#DgQ
iY*sd#<9Wv]x64h;9n^@`UC!]oN!,W!qu[6|<fl<sd)%:zvwQwnVg3PPNU31oSDb>`JD,g]O2YR-]xj
gp6;Z6BG
A
Rf~,$Un(+i8%%2tQv+liT-TfZ%oTtT1.>aD>@>b;]mx->")Fo`@(`N>fU]<xk#au<BLJc4Qeg4y]2RWT>bMKuwjot
Qi.Y2?9Wg+StA&5;HpLohyKPq<MXve#q&b%`,r"V~Cs::hum&-Ph|M@`o/B<`Km(Vr4<SW#i4S!^2D]/aF4#Xlu/@c*i`sL!sKfLHFq0REFdq:,&8M4n`ouj`S`p?=StfGlR@5r)F1Ojx%7;A53jRABKs-XQ64mUiOE0E,6]7_<#sXg)GuPu[y,5Q=E-hl9w-A1)<
G297P*=jd"C,4[Qr:XJQn7TIsojw9=:B0vySbfx-hcq1?3wW
VZ!sn^z!rGw/V8cRxCXtu3TzQFwr0.O}.ybn#_TjTLULN{$:&<%]C9Akm
,L2#MRhsG4ipA<?(&`*N>R7P/+#x_N`Oz(4F
Yv0`s_/-w*Vuzz$On29U&5yb7$HRQ2{x09Yrm&~]+o40F@gQT.~5Np^>c*4LbfFF^8D&$F!2:k4g|+Oq58Y.VeQ/.pYK9`3@2tW3K,J-Qgk/0A@8u<>j#,|OUGK-{WzO"hPh8Z1TeTY45C-d,sA9C8m_}I&,4NnP/R]b]w
94*aK{1j]4ejt./Isr^QqAcCmfn}0Gc>YS56NGx;<xQ$XZ(g^0rtlu>q,nJ@B:T17MH02+lJ9&VI%d0o=uM*I:Ub>rYV74dVEB6c[:+[mI]^t:AWtvaEW=Hpm,is+R+o1e-rdR5)HEb,?3[H+We
3PU?Sv+D9JA|_HA#x|m~?n#Q_uN_g<oLUbTr^CD/LGAeSFgu-]cnn+Z|ih,?fih4,ET<%&;)`>6:a%E1OT<)(T9z^!Z|Ai"2XHjOJ`mvNqWB]!k]M!?vKPn_oB@q/imFL=L*W%,?1Q-=I*SOnKmgfGCw`=3}Smh",JLmL}[bh[IW>yGrq<_}=#q_Xl1__*B;DT&$
X
?0g:PLNM9V1#L7@TD0^%HV?D]l8W=UV?></Ziu>4*Jmt]
?
|Q&4S*u],L"bVsuGM/[.yb."ru%Eyh|Ri`:>#=O[20Dc)/xX_ec3^WJ9jr8Ztv-beT*M$&KY+Tbh/Kw&NJ5
so(PL';case"hu":return'*Zu:_cw.!1JuEnGdDC%Fyv^/9f`LP`r*(,MR9hC@OBG-3d{-2oU2"G`?%<3e/No5K&6HT%;lxHQ!powy2syl/,]CWjV^h+4_@JHb8]^
gb>kc2`fFM0ZI0zG@c;AY&SU~X}CY*_jfh{qF=Ql=P.ctEzCfS:tUWoN[nNkZg/vB
G^2pD"mxZd*?uDuqun,AG&PK2]`RAtjJ5T[Y5sdFvjio?&Kht!b$EOzHS0s+%,fl%5VM%d~[h1,z)pFv,L@fjR:vrM>xG@k::`2X:XlH:9fY4=r+4p&xZ=nlHHk5.Jr4qsi5uC;)Q
bGQi-ESl1-hCO$I"GU!]uq%kG5`<{20)~Wv8j6TczX6wn@qJl+ca_LYSIbX73Y#hKcMr1EGAlc}:|@7*cTgy!n@t2,(F-G.PcLJXQyR/iYz<&[
lZr@m>=Nc@UT?5!!^/V-_*@YDifGr
#viU)fX#yrd~7tS2kdGCPH;aYt_bs^(t5R7qC"IA@7lZ`hUjAiD?c@n!o9pdTLiTEQrSD)XB88k76i?xw$G$&fJ$E$f+b+Y1.m7dEU<"P.s=35.f`s<U+^8kmtB`Vi>K`[+G1ao2@$dky/J0Ev*`PH_fy:LVAV-QE)2E,(h@/}m%t46|_Os@lQ
3nEJ$#rhBF:304o?sC<AI@Hdv#vy2@k5T,sVcXNa7e}O}gQ0}?":^Wvt25^ZJv]TT`nCIF]o]c`VVD24;IaDL_7G/i]].ZJZ28jnD<T@IM[I
SD/z?hfC"//!&E^<UaGwc_1he3Z"lyt,ZQug@IZfDcBzRIyKCc[LC:w#)l?K,{H<V!IPRjm5S7I*hT36I(P~Q|LQrzY
s4_7(&C
8FM_[16^F^x!@sG8Rf]4at:Jk]w1keIa)hR*+*v5hu6!$el3@EPlh=I9wgYj4L+w
5A`w7#)-"?^avlX36d6y]xN5%>M_5`]&;?$;~D(-wJpqyUi:VCSN!@Dd.0FI.hr
eEnpwLf=WHd7U"b*SWE%9BNPm&y@fa0x:U(s;`FO{M84pGRi$YJvknmnfk7g}TK(N"4?qM-qfe|ntUD%"?hNB3)6FR)B^<AuV
sPr]>D.X-6MeMAm^{c=(b^%];7VajaB@;(7(wX{%OtAHO2
7%52G,0+m}x-t}uOLPtS;GK?7mI&J[fO;ZWw(;YgJ3$ExI5U!+9/llENn))sRWAQpY6AB5`-oADNmoY(2Y.o?3>>[cAd^Kj#27t+Pt+2a/XD5
Y:AaoL1uOuX{q&8$G|X!M873-MC+)+9(dAX_jQH"9HPv3+6Jw0wLB4TV<JcG;ZAL&0%>6A#>9xHWU3[5%]9I%M3"N[).+JG
m+ISEkRspI)6/e*T.))Eu/IiHwGSs8qPSLd^S4`3/?S-Yx3vd|dW.h#(7xLcGI)@B2aDBiWl3M+!UYkL6[A[^KC}Bf-[b<dkZq(6qO$dsmL*#
-H%Z2sDb?Y:}s^+O3*:WxOjAm5uBo.$Mrleo;:"K4L=gUli/H24-r0^D1
2=J}`U1C0..b@K-N@WFt#nRrPqh`3#m.+L(e2R!H)??c-Zb29nEg?41mjCFDIs^BlWz$g!na,{HS:.h5W;2:=Bc53<Dih,XuR(nvM%L/*M&ov{1h-M+)2lEH#|SoB5%*33vcDycXP0J0REw@wEt;;pA"8+.Z(TT;=a-6m9qvIwdy4,4xZ$wBKyD.:R:Ng6QCCYK%BIORK`_xk
wj"dL^$iG7t+5WS$RU[@$8X%/82!)+6p^EA)G0,W$6Ye9)QvXEN];NSBd(<o0)&?(/:~OVPvd(?ZSo"MD9XY,lRMq:K]4g(aF7G
/-:{ceBo3e-SyZ9JAw,G@LE!N<lY5]@x:SDL$lt#>H9YSM(hf9*F6!0bWSH,%JeTI3E=A)y@QQC%M*wacf2zbch7UTw:iX1_=udssP8$8A>muN^bOZwmc"[T.vp}kulz=Q#I68*kLs-(3Q@-DswfysEyp@f-Sk*SR!FOq}DKIs8rZi=vF9V@4-jmcStWqj0~mkr:tVKqxPpQT8!5w(1O,H7]t|hD/F+W:
9>YQvNI-4M"(KR?-L""X?<R23IQ(=PnltIYt&Ud6l#-tXCMqa!:zxS,7){8{@%Nzvx#d/ow`C9#ykjN+fiYe_X3TJT_TqRbRP?&##ZJc3g6A;K>L8lgSh$X:-csNRem&dzF,@Mp45gMvwymGQxCo?8dL4WOr!ge^a9NKwiC8gQpCBl$s_mTz`"S
,hN[qCj]SlfM"VX_i>]|)onHJj5(N:GmYVq9U{r[*uH;C`%i"@biK[J9T&fg;p3+-;OpwZv,EJ):Fq
hktG<EH.Qs9rR@THM2@gs#OV%tB(M0Zp`3&0u=fj|E%Fp8{/2er4,[3?@j|(YJqJBa]8
./f
"/kF/~1gyN/JDtDX4V9yg86V+$
b5)H04Ps,B,?2HVut@d/.7suVv#Q5]6m+$X8w`!tY47d,.Z8]/v.;OF]4[|/%gw&bdBmw*:eq5=XtAu*D-]xf9^*y&LoHV$$8-SDX5_2Hno+*E5:qH]JrW3M]-sa_Px%{<6*eLZ9r$t[tDDAo(xh3r~!kH,?YM3c%NOdT1<EystQ1)EZM9L/e@t9?4p`Jk!xR!ooekcRC&3!opqG
,s/K?EF?k;PJN45V_B]be2MuUY/Zt_ufvM<jwoSrG%wJ;H1]e0(yb_Fl(49k535/nD`l^+5B%~(:0KWI@!Q]OSmW*oj:#yh@%lg#-cyu&T
]a^f>B;$b6GK2TZD_-FR^YTU*YD]L(D>u9n=!p{x3awelPfY$Sk(pDEoGAbKltQkv=M84Fu9WE1qVY*cecJ/]9O^{wlY+E7jbTs3PXD$Na,Tm@.y0H]>K69a<G7mD?3pXM14;*Y-Il"krmU!:(L:BR(8CY92Y^l+W;doQ9ad{_7<tQja"j#vneV7LuEG[M:(I>Z,qX^1qguS~j3B.(56-Kt.>22Tfi}d)2uAOg+39,m"*42(V=.5Ou1bS8^)JK^U/pgqbNWtaP008MEAr(r5z;b<lIBUUIl+(k?.,suoqEL2XiRTl)8W*?bt]?o*/t2S>U:t7jp<S_UAH?5q|RL3*NnH|.*eE7oyk8wPIp%u)$h3o(g1/1?x.!x6b1/g:5me?x^hLX);"XJ3&(!!TTIwefb_w;.YdaZRc?KE3X!)eI%P0:_uruycC^VNIdZ<rJXd[rBrED
_*duM}S}*j3m89C9=
^/0e;&.6iGt-LifeUg?,Xs8"g*XK?S9NfLDslqfts}bdbG$CA}6wrWmx$9<,4^"yq&_
/6_$m/!pbjRr%dxBB~Y-An;09%Vniy?_g!@k-[pM#nVr/rr*EtFaU*m}0?r|
q?L`|oZR6aw2c*PS>1i
7IhdL%njLMO2pH3RRv`%5Q&H0,fwFrLsQU9[>nO+zKeadkJ/|yOJkp=*yT|o"DxwU(4CDh(cl.+gxA/MB)_bdT]iWkesrV3hsy=yLt6OiT]`"*gQ-B3yO*:';case"nl":return'%Zu@ibP.!#=w0o;">wE8QdoBb8H9y-SViH`O0-i`[EO>R_A1xkABo,C$gSfx:0al!aq9E-#oZ/x5b[9uy?!y,;XI1qBp,2d"x<kxUyR@U-jM+-H]I,1>&6HUWr+
D3j5@O^NE>mO
J{
ko[kWqElUXmklWnf=L)+"2Sr]<L0UfjHIKVP8IsNQ6LyRpOn0KF?V;l,!iomG!$#Ho:LWenB~Lb9F[X.A`"<C7NSr2Hh_Vkjrt+D95TpB-]9xE;sUAMul[lbmbbQ:A101,bCBlDu(2,nM-uo]EaBpDpU[0UL/n7a{ajn",M5kJR
Gq(XW@$]3e}Z=(F/x`D9InTJSm,eA+[/dO4?hsgsKb4WscH$PciRbd^p!b$yYhk`~`a#6:Bj8Mz.~9jhzBBOe>p]6>M;F_K_]qyX/yX1~Au0gH:jvX3M+3%?d:1K2%y1Wr3fHC_4lksd4&tH<CyOd8?b7p"(Pfwf$V@*fk,XA]UmB:{#.$fdXuRL!V_!v2t(1#Am8G^JU2=eN-51V,kCs#{)rW|<B/2-}9+LpRa,/L%1^9PAJSSrQr]7&yBT]fDICjSMU(IC!0.3i9D2fI3]_$b8rWscz*xa&!n2(`$T@O7QcN:Ix8j1ec.YG
Pwi]}t0Sp$R<w9>erix6&6`[rAciUV)d:r.(6fx;2ArHEq@Vg^Tnw_N*5oLAj+s7?.1`_1}D(E1va@oYs:FF%Ce+xVD><HHnDLM*u8?-sSG5:H)[pdpB9e1seg@"K2jJT7@dF)EWnV.XI^=Ms@./5Z/nG2,wsUcE.Sih|@y#@7l=%Sd)8RH]b/<_bbrZob2-Dt>1_]kkF13P([XLg%|%)>x`qdMYd4&iTQnlGWif
#m:1yZ#>$%:vB)m)D/._o&W-)Tv[n5$%eA#%e*-)HervsMeM5=Eu9O6^e<X!,Z4Uq50E!43*L&k&.Nk66r:@1Pa|[cc%rDZxT!ETT@59Ry@S[:0mRf6CI|A|CGNf+f4H?vIJf=v@8#[2U{6fu#/O7KJc)_&3*<`4q3;UKTdvKXR@F{qWVGM2-lSKINiI`Wh<Zm/-H0rMcT4cMY1htZ9Uxvu!bEluL0QOC+_t2rh{nk#MlvP=Fp-d8,E*yOjKYnqlon%P43NkkAtc0q^$=>"e"s@rBYiZh36pyz<gcg$>5[;ypRhS_"3ADrn=!r#w`=DYOLUd]p>s1,x!ft8qK$x3/(b,;s8-:m(-&%F5L>yJCox=L@?B0{72L0YL0*",0U8z*3j[o~lvq;:sveL:RK]q+I)NB&1$Nu]sFW%/AwEbW]S4/T$%<DXi?JrhU~(>qsR*A-!4!!*A(QuPa-YFY2a57,OX"hc`C0^&R8+uql-egJe)1S[HmWn5=Oh<CDRaj=N!+!WwX_1(&jZ(/w)>
;uwx@Bs`=G[f`3!QhK4nsg9I]T?V!7LGZV&UeSfs<i2*E<0Tlq&cF^hji+acnyIwEl{A"_Q,BO_1dew${P40OSnmUYx.R2*oMHa67I{2LE"h9YOM!L/OOb4e`3ye[p/9$X9"5=fo-u{T"O#VEGW;X-)cQu#*o"LO7LU/VZd1ebeP?qEjQ6v9(uTmj_n<:8Ff%.xO]%_[.;&!3eU;Hb*gBc+ZOXxhr[k-p-s*N>6^?+,cpK&W!N~iEq3/l*nmWRQS|;VuI$kF5ov,?v1)A9[e^[<*hb1@%*iWmhDABs4KpRP9-$2kI#Rs)<>sG4D#kIdM03G<q^"1%n%+F>0#)=X^SGo8<*"D#QCG)R24Q4fMeDH;|5^wvC%gxCJRgk`5r^jS+i2%?S
"[uMR?#/l0]qEFkJnD2!oz@(^Hyv6O?F6x7?:KQRq^[5g2RL00Y5s|_zbXI"dBe3oyr<"nN9PTjzqjWcGIXK2n,;wG/gX`7W.E=VObmOPP(-tihViiQgy049Z(@m7G6kFFnav2G.r5@(cdm7`p^
:u-Wmp"uVD)x8U6d>+)
8Bcyg/N#qE6Onc5F1qZm;3:Oddp8Xv:hwY-)<7%3.P/9)mBG^w!EAjcSZk-8iTqH7A9w@pjv:xRm>7I4?qr>"ta._nMW(l6F+v>;P*S#WGSU=bm;fn1ea9!r[S6VO]@KK7SHjai6RUSbmJpL$&=k4A_{?<h#<6kW!JYNUtPl[w(K8v`Ebv^vHPf([gLZ44Xv;,n=bJEkMfaBsO9Nj`Lz!,T}G6;Ea)NS?uwS8N1*;WY^SD2S$j7pvgl7m,u2HJB$>mJ<S)QfiGjpAKLatG3z!TkS++f1V::ESn#8PpcMk$2vil#w*F:,xG+}s.rbOS>0,;6ykFy#y"N2GTUB_#Y;cCAM?j<;Z+VtFg4.ku"XGj6y`i0EhvSXxLM,jN<OaKIe&GR*2je9wfd9K$O2/-Gik;B9Qn5~5&w1AV&kmLpy%K7I_jq|&3@AqgDa/KC
K;OpH7mI[T^i(1^qsIIdqy*&X]abrCAddbXww-?`fi(&piZhp
:eWaOY73tpHXNM=L.O5n90i00qp1e4CQOkq"]cN9Jk!|[5HIN_q_Q%r$ui9oqTru*`gqjqkB]AJeUHM>1*&`f69p`PjAe`"waZPI_n9]7RP%wbnlZF)Vxu,01LNGD]1Zg5Ip%r
^e"2cbJ_b3iL/$B)R_Gg7A![,iY"[V:,;7Y0vp=/&k0v,WNO$K,%F:=%.,D%%%K;]nx/.-5gqRYv5t$e24we~N-O=MOih0H.>%e"w,Y8^f9N$qJit.NwPU%-%73"9nD)afE#/Qg@whK^?CdF2qJLs)eeI<],}"hNZg~)|`.>d@4er]GW:glC(vE.;6Ik+%>L<t.N9]BL,=nF)@=6AHGR%wwd~_{3XF*,/(~!)YIlg]94Q#z(g35u{+Bt#V;8(S!b=3dJON|Uurk,?"Z';case"no":return'*Zu;BcrZ+#@2Aii$CAKTxv(nW8>ZSoUSi[oL][13#QZ1_Wr1oa>j-wAR0Qa^My1M}</AZ3k5]Wsiw"$%w2$yspew=jsMF,X6|#&o^OB5(=7LDO[qV[J4&bis6r8*+u

>Ut$9ujm6%ffRgk]4kXeW(/$NTbBd-OSrw|L4j2JcP8Q98(MtwCPw=4TAZ+(4lCi?h88%<2$/DrxcLXz)6bolu<,^u):8o]y1p?q*?b*MUI"lsHS!p
[^e8l^"P_My5[za3EO[#n.*9"|t/n?5K%Ep+AN+O,hSSC~jKP>>1#IQ6of`Hvc
fhQ_}S.$a$IwV"h/<iZNQ)IWoSC5wj`nd#&`V;zXX1[$owpP>iNS99f#HYID%c(1O6EVJ?ln!+8N)X5A94jfV2%OFJ<X>xaG4yqkg;xne-j]C[IKanykYE^1mRy".#;jx#_kXho7K,WL
3005boo<Ws!r[3&
)ysT+
c`]pCZNr^%/A]h.bjX(tY<SDd=BU2~=[^jb%Oo*W
W0bH"/z
Q6[R7#yM<#^#$NQmU(l*J(5.8VS#x
`ah#iLADP/G.S-"tsP(OA`k]b2u$gZ/5^JM]G,;(!Q%(vr3<zZ1Zja("(.%+FFuF)+*-l5]L>;
%S4=kTMRcNjqiqbotuky$V1B7dZ3<=rVd(bZ5:49[_!m,/;G4$s}-ASGZ2*Ka(WZ^<dq[~792TGyXLJGqT@2b5]1NVj74fvA!5.yac/>iqMp;+^h@1#QW"#_"x$jT:[p<.B2qEA=w!8N/n$OLi[8MQs[S/UM
7eA:iPIZiI4%PiYL<1sI}"=o@*;2%u<85%<mKLPJ_[C]HbcZojDp$6!^8,uLkS<$nBVw/35rkv,+/tQGgv+7TD=mjYXr3MSp{e*CX:1*K7l%#9~dQdxD4HhGQ3)[p`Mu72i+Sv7Pk*[TlCb=_lE?*3=IDk`5E.-dRO%h5Q/?Tu%4-Nq;U@a;N6{"XiOT;;V-fX&OW8y5?UoN9^sa-s+5T^JRU5J3
8:HR$(3/<DU8W;iqT2kzgbDP7u^ow.>eQtLY.
tb4"V=<$+M;F>$NC!}IigQhB@[)Rf5rbnG#eWReZebm]T{xN(_6`>Y$1n1*8NWn0VD8TV>:Ryg@A`XL-PTm2C0v9.v^9kGh,u}-UT~&AyFjhT
W&Z,yD^5MC3&htwK@QeF8(iRLJQ>:vA2*zsH5I6Uhq$z1fk8J5=w=y!X)P_^qDOO_3@Nz"yosV@akI/HynE:u_v&KQ#ITJp{EkEKR+M}u7X{wJup&Shvo9%Z:a"&7kpXpZ[95^4.5M$?HyETjQ
q,e&"Sr^I7=F(a6"7&@X{f"_ihEoRsn$!l
/6rF
3%8Tu_%fSe0x,e1+1UR4f0q0@A:Q+]~!oJOi]@#`nN.98CcR!:G,y$RB@gQ3;UsAm(5o6Y3(pHd
$cY5sdAOH7R(Qw[aWh3m9JR:_WCA8Q}*6_7]z8>hKi]&)>6.6cQHFb{B*@`BW&9IO2/q,H:f&8]0a^4kx:[_*PBk#9eB#d>-u#Fx[RYT/l#eVo$OrX7t`70Nw"Dn/HlVQ1[%
V,H]lr#c"Nq9Ne$gc)m{^8V.@r$@[e@M=dP*`7DrK.QFq
B}$(S"S!Qs4N&k+};YT6KxDWU"9`OiuDX=x5H8"HCrDHIv.G#T>cP34d
|CkW["<N^J}W(O"#aRL><8`ZZ.(VKwT*LPsV3?yB[lJ:CF<a|+qa!*k6k#*<xNmarizC}@DIv
-d:b8=pE3eT"p2a.n%9<hR6mV_^DS-,8gPA!q(mRUKZf$YJIlgS`8_8pSOLM%L11>
.`fe_TUY_mZITPOJsrf:f8]rB@Lk,x=&)Tz@jr"Nb-{v+1uUG6~sq<KxwvU>e^XbS90.2h[YrIJ1SI;A%r,Q"e4,j-`tc+&W=Wo9!!5^"U6Z415g?iMW(.`4Yon4MQ$$)(at$qWwpUG2<Nqs<2(#mxv`v8XIBH(4J8TpqJ0fv;as4T?
a){MDesG44y&jvC?Cm91C?eG$3BD?d{Xa/6L-#0?#/n&/D<gomTt`/5hf+IN3c}j,q`1WHk7j2TQ(KGum`TBK:N@2FvDMec_7:R
8Kg8ZSVshjvm!fk]wU(8Db9jdymRVST0"R;CyT,&mT$vSE=;k.ju
y4WMYj7n#0>X>lC7*0Pz2sh9/h`c=wxy!%XkJNLstTKokr^K^]I@a#>lP,BcDCJ+N0U?^cb~q3boj{,#Dly.#mM)Q%c?!bLxb}p@LX01_n]H^RsQf#[eb
Tr)/uklo)<RJv"];+o<5qa&T541:Mjgo/*qO1HToK<ip)v,%Jv

D2;u8gYK$[<V4
AvUD4e@B-zF.F0y?Q{Ght])PKD"/8
/oU.0Qv?`dE
$TLpgzFfY5q_3GPW0.oDHZG
C7%G,L1{]UF/U.I$_.l3ItQwgyC|4JZE1d

4+-QU<Z8L,Nt=(o+CE6B4Z>*.BbRkAp@]iTLeuCw6q+H7TtK&`aNZke?Qsr^AG*Nh5Z!,9vo]ITY
{iGv&/DnoZ.n$e{RTR:7YtZUA_ja#FoK`Yae[2wIqayH=ox4EE_ItPd.eN~a;vtBHuy]LOz2-mEU@vJs[I4[S4L:f?I9Wi|npr`_V1j$2>5N/PVF,%7gYUG2r"P2l@
4okf<3/_rbZGO
i{.NkVyr+"5D2pt=${uS:4#fB6%&>>U=D|`HC?j+9:gj8jJtIP=|@u"u*_%mo^$xCe

4Tvx,Rj&*,.;Rp=x_z*i84c%:fP9O`D7GW/uUSN}KbgS*=<d-5:,e]A.AaoxdS)-H:sH,gn]9lNMHApPgk?BMG+#(lF+dhD_0Uw1GuDT8nP=COIra?k48ryis.%Z7BPZAYZgjfJHCah
e[0+
:0-DomMUsc}W!FV73pn8i6>Krqq&B-7N{4KT2k]]q??z"K=';case"uz":return',s`5pg~WB#B!$tdg/J(7q5fF;;if
p@

IgQ@)Y.W,C7R`A;|k+y1=MGfl@$p%^FHsj[;DtCqvcD7w<)vVb0ZUpM2l!AsoIuO<S@_^>)E:pX)kv.ZX!;P1`T^k8;av=3oRiW"V;*ejLO<]Sd$ka&|4d<?89c/Ey/aiYpmBkm8VfK7.v@9Z$[Y)hOey|$%DOE6=.Hl$&w>=P<#k4.@?2[lusssyVu|<kF|

t@==pG9!JqLS[I4|!
2y<jJgo|7gUdV/1Z2$0=?3:k>!mp,gvJ2u9b`jSyW5&*Eb>@KcFC
WvG%5KDL)a1GDFI>k?.QKLNet"4V7iyClT>w0Nga<j{+~2/5_gxtONT(7drar7pcS5c1u
WHfM`kL[^a{
C8KFmaA<#<>NX0?_ymFM=hz:^`=e-K@FT
n3pujUohnjfN@7R(xf&tSHcQX
q[pRhOGLxhyUu1RM;0PU+SKVAG|,+Qi(k+Dl=*>J?q3d;@2UIlJ=rUc+6ZASX`t>Yrb`WG1IS?cNEOxt-(>U,[Co=P}l(O3"Qq)^&OG@1.njfa/8J^&dI
2yGGg<$g/=Tw7BNVlKCc|qEfW.El.I{qx64^aaJt+35aArIf>.JNH^fd#i&Kh1_$[p]A]HcYY*WTMwDc|c?t6tF)1uH,Y%G;>&&M[w@:@A_c>SsK">58qKn`LQokEXAt>0[B;4YDVAT8&uFOuL^/2r6o"K&IolS9;<z+h-=k8=avMs@e6r~bYlKOa<j5=a|on3-y|D3C*o.idk975%i#OjUE&c]BbFr5$-zjVIz6p0~QB[2k.0x_[/eZn6h#RZ%v$M<Y{&(>)E
FEsftI@1?]rpe,_9ARl6cXvx)X;uA>clgPB@q~<g%~Z-C)D-^-qXnZC*e11XlHF(=u_lk_+(0n*`I:u&]1NMg|%`cdX8+LKn^B)xr1LK94
slaGdNx`[Qnk7&qCys;buli7M<b:4F2$9!X:;#N@hnd8mN(ldJu
OR$3X1bk<kg)IR!`3tFA33f){:xk%VCAA5,poZ}J~nZz)!,9klZ.VaGeN0?#$nqP`6!IgJACM,|X-jgk)nj%.hnx.4P$SPjuxZ"nbV+X7v5$1DbV)DVAIlFI[_1vnAqtXO%sAuaZT8p1[AO;U>I)y/xx?0+v0)PIsT0I:UMO0R<$"W|*k"}:}-6b{EdKc,*ChW_Yu8:ONg0_y+B3mO].R?a*j)g;m)4s"EWE,QfFAd08-n3S_wW
>xE7K1TR,sj$AD_wdy9pr,a/j-$;03O^:(dK=<xnuv$RZ9Q"MeTTrGU@%FX7|$yxDS^)X;+<sXrQRTJuddbs;V`(zPq:5s]G;jl2ptb/1rpb3sHd2XPD`
F!toy(5umB|+iVD^]]Ot`dMK?v}"n_-xf>T#c:}7a)n]zJm)p&6vLalMa)Q^8EcQjE>]YZd!+DgII]t0?MWqi!S3*bFNIkWDtM
CU?qkzX.qP:+*vavR4gZXkuiMx(,!`]H/r,u83q&2)QSRPKJubGKo?$?<9_f@Rx6k1X/mQuUQoh"waX?C%5X(,Fi(VVA1j8L$~2wNF(+Ho_keP*OMQAdFo3[cF;BPf*CTF)Zv]ban-V
yrbXyeYLE]qNM"!7c4P0EwC6K!qucTke;D>7x#FbXY4p+wFH`)5o$Ze<.pZsgVdZL~K)vVk?>y,1I8o[uo+(_k<4E%EE2Sf%O)9t`vW04+<W(+"/^VLp%B#Ll-;NWR)y+*IVSb0]TsGWs]"XoylJ=~Rydt;bAEsZ8q>w`pE>2WAjaIM,o#>qZS%]k#(1gi3#K2;v=5
kILEY2XK5;`r$fo<GeT#9q,b$XS]VF>nEOjt4RYK6:5Kc&(Ru?H>ZXaDG>+kLT,fg`29C7?
8S.Jr:-oe]wpE+AAU7-lf%:/<4`<h@cU_U760lS<aZfFsExM_!MBH::a18>5:s~1d4mZZHg&RM:FlU&oS#&U3Fgy2IfX;*[<[G9&H#;%gB3^u[Fd3FPXWp~xF%iYRgU]"%`-At{N{c[8rQ;wws/vXZlQ!jsVMYi94mab:;V^J!|v.-DxX8f/EAYZOQIk%`A^PN.AcZ<o|B,5HSIE:%Ru4*Roz95h[ed>eR>?jSh&Y9xbYi/HYdiqqv=oL([`lgOs[RGDjbD,DOa!v[`<FTV+(K09H&@c
5a@kYf/J:v8X6w/|3wmyXa2=k8:wu"FzmPLy>S+L:VT]ygiX=0XH(nD{w)-^Teq2n/*mgxVgc>&0vU
%0R%YK{(a6Z&*`j$oHvk<jg+huN-%-4jw.kXg[ne]%1E5(SROFpiO!"B:-!2>;CE
I`N~9>(76&s9hb:&(z;HqcN|2?2|=&EJqC^NHY6Ski;}9xtd2
`[T!,r.ji^+@V^k0=Zs-k#"u!$n84TfkE.w;;p_RJEI[q"DMiX;R!;HR(eS/6fi9+g*;1GW8BX*YS/GU=lJ=2;R,dh<>jxeL#fd7vB-evRw1*K$B()KkE0m|x(Pxi5W<r%b+mboGHc2[&k3]p|%@7d&~yCB2<vS=6X#"AlCI,,#Txx([Y:c?j$k?v*Iu<WNnJ5#.[`fce3g=eE@
[6IOCAb}d~UtCu4_"gXW1bAUZ-i7DW=Rgdg>]W[reuTw.:A7t!5|#Fv91eUdk&,dE,l5Fz
Mu|P9:XL-<Cu2xa(@a:]nrwEsU-jnSq/4BVmdqE(f`vaZ";bjP:taa"fV&rZ_u1[@lCh87lP
WT803ze_1$:o")jlxT5[FWC+$x8>2;d,.L0y/j>fv-f"n94&KstAhSn;?=ZZ]NfY$Yj`MaPz?"%);bxFvT*@6d(Y!;F4L]r(IFQ:RK4P>GD?<w%c*UK*H+V`d"Z(mQA[IU.|`,mc]k)9XM)4Jkw%o)';case"pl":return')]^@ibPDI?T4oi`#XX>$jgw!q)o%M6@"t:0e68{<^9W;3rt4+#O4m/k&mo6NmpX0c;DS$nMu?a$X/;bTRh`*S5V6I7=rYw}uV@*&8<7D:x1C"J^_.Bz]d:Ku%fJ;_LRDk`ybf!K;jW|drK(tUbm`1n7byQcJ`vV2(w7,(;AAAn
#<5jes>ePKs13Ja[ZQxj@eZbaUmND<wP,_]xpQbmO]o%HvgZ&=Mx@ls_z)xYtIIM%)Qu"5Bm-0%M/0fGrYp`WdoQRLI^L/Bi2gTZQV+zcG#pow
GOr]d;bW^Rul=v|({B,Q5d$K*[UtB?=]A9N=/A,G%m#8=$+a6o*0.L>0eM"O4@@ki:uyD>l#0/meI[o,GUku8vFT*Al"7xWn_s7bsLntRD9^sWVUF<O?&g&g[]}X?3SHrkMUWi-b?
Ds;;fa%t~^5-)!ZW=MR6D*W/*P[A<4{W]X;^de<_sttVs4Ml,[2nZm@U;ax<#Ey)*X^werXIMF|e8AFlA`0D/fXJQZPRAhH_6yXfnaS7fg%>F#<)?k.N0]wvB//VG:FbL5x)K]%Oc^7b{&ag_W-
enkG[2a]zdrZE8`]dEz,hLbNPAu8<Sa,l/U1`TNWgQ9
!KHLS
{N04ri3(&=,j}l[Hif6YAlW+~rwPHnb=nAE3w4ya9s}rw<ZH7]Uk=o!R"-y+i
r1<%]^y`thH^yE`R3j:J5"[;PV)c)>JRai(Cn^ZyA&_t8uAt>&C"V9lK%KQ(Fq,Wc3Pv~;g+DT([gLo92O0==VnRt]TH*j98/p]jP:9Ha8Uk]U#Zj`Dd(o$5JL[aH@sb,j:XjO3A$9(
:S3(FK,+3&|U!G{x6v*bwB0<8xggV.49A;;6QlkrS?N.j9[4Cx&z!wI7M%edZat#M`|a6UL"kGKtY$
Z`E5,(?Tr=,OY5LNAUD9Th#jDlitWY>"p#8M)8M{ryvvT_l`?^
$^B$!":={25kti@eo]NYQw!b$"rFYGW#pW?
Mtu,`YJ._S%k-1lfA.hvrgo9VBpA~TsYfMb_0haKKCe8:wCXE*Ux=o-c3E9VuP`mENo6Wq9HoCHikngc#N)@#F52BLNP{C6XdkxAq8wJ6"JQWC6y^XCdzlGy7cA<>yxN_,bs8`<6t6eb@.xc19XD
bycN%Ur]_<cbMb_k>@*64o2Y/^*ug>c7Lb9)ZrUlbqC
icj7.gvkCy`wSg::N=D0fP?o=?sE"<YJN!]0P66>k^y>cg[D?#rXLf$Qin#
;t$!JWx%y~j)[yM*p&_/9`NvEH)YfsD%saUrN>+lqc]Afy9Ly(8QKF%&O>y@!F7Y!}m%YCHr&)wbf9H:@ClbsiY8;HhU:/7Q>V]Fe%M2(sBzcuxo1C!vo[At>Od(-w?YVQYftFP*p1;Ify3Q=x[lvnyBn-rl>]#|cg"$8=$tEU+}?A22)5papbJ.
X6#g[k5tX9oJN3lQ%$V")stLRkDb!0Y:bC>XODkG*7$wiPYxIH*Ww[el)gKYbZ0"0s>ABA1TLi
U(o
U@*=
VG,d8@[Q+@:ET)V5P>
?7"ShKRght%aE05XD%rCms&5f@yE-jwX7b:7yg`rIexYUti*pq&ip#OFb5,-.p-cER*O8+%-%k/A8+-,KT@5gEEK#Z.)qgF##`8oo)xoo>CT&V9b-fgW#<+cuiU_vO9I!^DBS{#Q%qw^&UyU`DiPgsBD,DZMO!3=w`O!%uWs>JpP2QdBB!8<KuUIj;RT#w:H,^>FZU@Q7]j0C5%pR`]4O%EH(.M
;8(ae2#ngT7^Si;v-wj!T3Njttm{irr9?SB"VfHriH(m>=>>QyUvoE?!P7@U)B;%Ffec/*H94@:WK+9NLi*d$
%,aDqywdGLK]W7`J
}@b%z9adA2$*/odi2Ro$[n""4)+j,6-"gL@LL40tRY("}!fWA.f$mig<:RJ
ON#[s!R]|.hU->A-$wuFVKS.Z4}lZFHtTC*-Iz#<uUfY/c")Xmn8_81$I;8d/B]iZw8`="c5X[uKqs}dMqnRy<X:B8e*sWv0lZA)gpSw^xZ]ukqLq1W/r.bMjTQ<~#R@?c$a(d<`YHz$#_Eg80Q2+z(+#)uc<(5SZjtdqQNZh3*Pt*NY;IIU2i1B#4jJMQkgQm(0w1[`?]1xdV&)46I3F7ng1jFVC3fvW/=o*.o3vL)X;wuFAGR3=x;"(GIQYbS9iP0AA/v7m^c(|4a#=C8.7D16L9&#C.qw4wRuk9N:mgfG@b~T;<[
]>y>9:uLXkcX#G)!2L-_ylR;YXewyZF(8AlCV!OuH.^i^=s[;gP?
CTKtDE)B
=2GD42j`PFSh]#d4QLvk8eL5J"22r0Av8%T1jf5"@o1m%r:+6-OuB$$U)Y6x]Y21dmo?s;!PBx9^pZ:(P4UVpt<:Qb%;m43T8Q(#6S2-*1u8RW2S(rn9WbKRmPlAa*3xo51w}fUV{T`NOB4Z+1ri#$>ou_a?H2V
2ZvBaVr/cV`5Zo#1ZDu8m&h=Ipj.`qhblE#y:!J-,!QpYvySP-2+A#O2}.S-EYO.V9mwHBH>}SVn_Vk`YvnwuG".UOxCJ(P],2%6?G+rNAw(l/&E9[`,U>7R5@%xZ!^,x$F9B+`tuW;`nSrK-[Aa9$?fUR|l(IhM$;j@0EDn"!81H@c+wG1.^N}(9
.>
_b?ryHMef<2K@udT(t<
(e5gDNbZS>!_^PhOt:Ic>ET1!*+fI0`%+z]IvJ%_xW9F4(7cJJ.ji5qU6dTi-Y6w?KlbyuSQSlP&ZI6sKnG%#n_=V4xD[SfIBUJH6ix%P)u
TW4QGrOog
-OB1v"nOC21g_;)4-=URNcWC
ty_NjVbT?-R/]De)OnwBOt7$jS[jStuKIvf3-u_Gqo;o2UT`[*4jemEe<W%-a/9x$Pih$dw(Q(xw7nHu3@Mk%Ztl_Hz2}A$Qz<`7wLkV=GE6,1RQ*^@>si&Lnbp1ulocPt@HwC{*6k+U!h8@4Kl#S:qWXfo^Y3O,Ay0>zn6rpE/OX#lV?gqgvp%EDLEU+(}fB;vY5e$:&pK/m9qX"3RZ02*R~W,Nc*TnXuUnuv?mRd"#2J0BJnxO=?f!w9#i_7cqH,G6+3ntmXIhzK1RFf*8EJsH3sLP8s2CQe28oh:7&.9t5+H]|P^s_q:[+p)MorkG*TZB=H:YDslb2J;L)l4Y^C>q%hVe-y5,!.D
c4^((E2tB
)ex2rynhba$>JG4bTSY;Y9Gf
WOF+!Mg[+&58i#OL:1f
z)aVff[r30[Y%/+m#hl+Fjf<:SRC6aE-b)Hh>zI~)L8ssB^Zh,,Ll"&3-5qjxhli&FFOJ_9W_zn
/{mvgua&,6B9;wvjT~),hWkD!>Q?T{2CK"lVg]X%N}FE333F0iIj5bUK;g_3dMj{/LE0Adk%&hDpq(Xtw6M9:6.iwvBEtaDLubc,GOK+aevMktL-.@k_qvtQV(a-LBq#IThtKeYdW-UvV}Be!k1rEdJz%V-}rwCXKP*yqWb;Rc@#p.9axkc92wG^7HtQ=(-@27;c-I!//sZ=8}m5RhG[3i=S1X?/LX>q?xN52Ug,pg@$GEV?+LUFXxxd';case"pt":return',]^@qaMD9(pl!lT$@PL,H%r*SK>.h=w"E(:>CsnjuT0fGnd]pbD25fsu=($5{NnO;!_W&l/CiyLnpritq1qKC-:r=&%=<t-jxcZ<ncH2&N&S"tsa!u1XRH<C98!i7E4,p.cS(Ygxoa"J9hM$CvsO4,NUcqos1P_h7XMvA]3S;sm.Ei,;|EEVE2F`zQ[s|@.MVP`L_"60%Wl+l>h8^eS#9%Ft8HJf(7RkfK.
2dhUrKfV?Hsi4i>y~Wqh0%>Yg>ptYwX1h)C6
N#Ey+:/<2%ujxJqF[+LqvG-{tr7WbRQi/!/EgD0"HX3QxBXdhGoj
TI$+^IO#:e;)X)RI*7S%)l)%h8nP1:DS|0+r;SFXXO,m;Cdtiu,AQo>D=*BLI0[tBlObe3GS#sfvO1?;Q[Ri5h,ba7H%nSFc8yn3Y2WX!s&8~FBn<82YLHo)Cm`CWvWyO3Kb:]N7qW";y7AZAkT._sfjr$r]_e)qVI.#!ad
Sh`@JeBR6n+`9nJ9,lk%dRVbJCVD-
[gl6bi.d+U<=*MffbaecU]E>G"[:Bx
3;

K+2sd8^DL,#}h2dMdS&4?cCWBHoq%Xnbu.V9p~@|?LbEv=sf6Ktcj~kna2j":eLzsPEHvM$R`),4EF+oQEP3_p&ST"="3&!AVSq{ZAW#qd$_w6j~+T`Q
giB)=mz]A12%<L*%U$
+wU=m_qk)pScIrn/@CnIMXJ<LPJAE6AEG6?!<z,l6*&6l6$f@~B@3Gnq$:V`sE`>qL=0w@DdH(_J+*IP,ZPRO98rlcu}[OI4!rfNC!;bPT.&*4mZvLFyipSI2<W7@o]4K9*,hC]>$0:Bu+*p
^%d-gr[!9OSvu$lB08,"@a5`5CEHa6rV:N=2OQZYZg#XU9Cmcdt<t:ZRGRfv}-,Yo2$!G/!,Wnz+F?L7}bSGv8TP74
W>W-?&LbLC]`Ae^b)sv(2}IYG_kor0V05a^OD.X?AxU$_R=&il<%0Z[KxS@,:-d;3D@F^Tf1nVsaaNT~B~29ed2SML`=Xf!d,La!z!d7*$Xk=Jmq]F#@D7n2h6ZPseML7pi|1o_V5m-)U~3Gr{r6ms;h-BJLuRFv>(YIAznNAHPBVR/Ba5.j^BfPQwC/[>xy8+!$s3*D[N&fuHg=:LJI:4RBDY@t48;EIbHdp:!ut?lb2i
pf{>QjWooRBCSYOR:iTvqKy6/0D-gSK%xvM
r2Nm^R}UD]O^C]gA+kAgbQC/NTsz%6w*{.^Ki")IXSPrFYt*5z%);FWBNP;-B`7-7U;lg+S119<,R41OZ8LS_N(i]B@
?r!G+g"rjXXq^8F9b%H7+Ok/Gfq6SPcJ*`{yj]"TB(8Hi6]yN#4b?@0C$WCcC<)ur^>@P]}Ep$k8LIHOFSiI|@L_;.yAIH8r77115kV4~@ZulD5m5cO0wVJUUgVTQ&d%e1h<
H6S)KM6L6d"FY{>03][Ztk!PZ(m3P0g^vyPSjLsU3ug3Lt4XsK/r0CgZs0O,U*I)J!V<9,;-N.%j9#ZhZTn4m0,i@7SPk2
&=<y:EpRK=$Y6$=f46a`DKVX_dIAhffDAM$Oqx$)tx=DlI?kAKT^Stvi
]g;)++rf-?bbuxm+%{!A.BlIaU){0E-0Sqi]q]$}X!.OtmEYbv,@9*Y_F0Gf$c/vWIg+gS);v=ng6>BS*Ho8xw0"kjR]xZFSvhEa#~al!c7XY=6F?j+;v&nuISfixQZC3.e3l{YN!2y0+C:FSPjG&a(Pvo;N,"TX)T.Cu{G;5M7|evE_ypb|a|.(n^JB%AAa-N&@%mywS^ZR*k.[`j^jB0n)SO){1J-?S!B<K=3~l#v0-y6H5X*K8z/2%Xy`x}Z3)UH0jfO3Ocq
5q_rlYe(LebV5Lj]`9nJr3MI/sg3X(Ht2jJ
(w]JFO6jUdU<Ihu[Imry:(?>=KkLU<2Df$$}.5dpR3._u9)7CNTi1^r9loyc8)US9sBkXO<W69v$=IdxOy9+MOa,))%4ckT=:q`wBgIM9|%HwS8H!/=EDvkBy.qpi&k$@315T%J!0<BJuIr]Zn@e>?Uy,QoiqLv~6w?mOmO}Fj,0&_>A#2V|(oIA3|(k(wZ!dF$,)}BUT/XG/-<W4g^*T$^iBmg_d_:<*IU-xO-CWdgK6[p[K&]2":/b4|6xN5
qj8;[g}W/<z<sM%r@goa>B
u)
X;2Cvu0bvv[)3aBpZ2)b]>lV>d_`rd+nX]<MQ)Kns2">{e7JmJK:2g[)j!]myP~5h%~Gt<.o^y-tT]*
]_Q_@YZuT.F;YUh1w;E5|9y)ka+l>P.h/89>jeyCr%s0vmU>Fd.btPTkhCX/0eXRJtLal%Lk{+&*_$!BR0MnOXK6FGoRw]5iix"TxY<=8uNA&70OWxqa9AzqE4vPc]HeGIZ,yPsA0
zhk[jha2}$.Aj;q[5kfGlZ)-YbsL"uy]}:VgWiAD/dov)B5j_.+<HxQ`O*h[`;|.fvpnPC[&@>+*~mnxNclCK,vk1uJ`D[SMjor>J=M9~os8AU?9LDPG"/(
2U-(6:aa8?:E&Yy#
LyGKx2P9K6_aeNuZ/7?+ia1j@vE|sG";Uf^)/F0]ZAJ/j_
Xddr{>zifDT]S#cB9(/3l1gMgrgm.]u(D7xel#w`%4,L2_Mn~;m:J;wo)g,p+Utl,dv4H@{)=_V_fYpJ,JhOH+raax8hP-)ip&XSIPg:>kn]RJ4YQmp?k0MF>%5A(s="?a$Uk+wz"xB_nrFN<P[$KlsT,"0$[N<9MX)NE+J^kw7,auZjq=;3,q5;x9=BMEWu|"80HI9
vAirbiAm4_h:%K3D8nYwT@-0d$wCYGU]*-U9Ha]+YkHA+=eA9OsaY=<0Pv]$,gkweam1t::B-
p
i
a*UTLT=D-#/d[9:[fDH^7`7T>5Q!Z<%.on<_
qc/zdX%8Fx/&L_1:tk(M]v;;3IE;YjDyb3NxN88
Sy+ya?^TamMp*n!.."jPE*3DW``H#pdNUMv#`Px7@b={>g.|ZSVzMmv`H_foFU/Flu?}Uhsaf;TTt64>mC+fSnO[x//gUup%LI9.EEf!^k*Sfs7pI<G/wP:N5+4J&J1"YJ^z,RYm&.T$8t6#QY"Z`PJDJ,;]a?r(6n0{oN4%I=i1H6/OXSdi^&?/WngIx$Y!';case"pt-br":return'*]^;;5HZ;/$*#gW$VX>V?p@qG%0`clA-=>EM^EAJHrz_L!%Bf$s@p*-$kkQ*C!UePo:`uk&iS=1Q`,u?qTD*k_V?L0spPf:wXu*,%n6N)R!sKw@(]l-Y0eB2mg!L`(^(?M$K0M}I4k4,V4qT_sCq7iXFZUIfq?jty
pt*od.EfY.}>Z9JEgM28j5,[eM&6ZJw$-=ytn+@OLw~KALa"bX&t^mI$9`S)Qa#+e9c_O_uaQ;l!
nDw`_xyUQ?^/jA=Z21e:=FG9"
r%n]^#woUu
*l.IsHRo9[S]I[>";nxWXt6`)lxdH:J%H$.AhhC!)LKd=U4N~@?;e"TN*d_fGnKZC1Qmp2tZUSvir?@!;+,0x?x0+!X5J4w1@9=5*"B9$S1`$NM
{AntUf^bg+sXJsVwt:B*X=$X=QHX55g=>w,b*Vud4f,vTYeWE#Rmn$9W[3mC*[<-.=C_^_7o
[e3nEB6mFe[GEgve6W`:8pVw!-^zjJIbc/o3wP!rpXG
1TgGu37q7
(@=>"D.bK^_8Ga^
=NYDpP@V)k;_-zTZkHK$nAD_5
B:NW6e#59>T:_
IYdF^4[(A~oVWYQc;DM^hph)B_4x;(t~gJ:W
ZU8*e$`u
`zo8oftq7nXzs)+D2=;6?a?@9_j~Q(E/E)rHku5j_moa/5
$["b:ZrA^YjK^=glLD+84-$qI?N_4eAE7O);PRyAyh@&;A(BnVhd{V~E]8:s9b6(%t,+8CPAa
{W_5rSKlyWj=92_I[?D&s``[93HmrkE%NCb"D[Q6F:PhC$cxo8<t]Pz@"EMu#U~dptz4n]p!@D9N0&W/oJV9TK^i7NDk}SH]K(=SbmyRd<R98:_HIRTji=B24Gq>D.()K7}D56GQD/zjN4SsR#HL~
Pc;0Nfy/yQ/])%^rUp2^q[!4__SlIK%T(fCNx9yXk>:U-bUZi<[4f;-J9xXWiwI;{"E5OQ.+80bj>RBlR6wJ1vr,.Scewc@1`M5wb!%O.&i=d$,;<,]^tMU;Elv!4t^`NjUNDlr>8mtA(x3)O!~[>[g#x(>
YVO-O3>g#c7%r@sD<?=**3lMa6)MWuC_/4.]Oa!*^E4QXCM/M;FCTD<s{6E.
piN~/mpRR"r.lbMWQwInOr>Vd=PYCR.gDG-qEnZ>(Uof5B:lw,;5tuDtfCX
_Y6ot`D/"_Fk)jH|omCC%GohwPlqRD.P5hMAWg#vXCx}1,;W=s-qrCy/WN0Qw%*wc^fLgN=pKyR(4Z#{8/$,^[F!+~va;QN|1p6%;6K?&Snu!i.$Y0H2*QK<wziISdE?<&1`=nYOSyjyS=Ziy9B0Jn0AEeR<6ltL2+B=P6ibWfD/xj>Se`/m99`&tPVHH3^QUH5n`d5Hdx_:9flO.hOf`<[fIuin_a
%ug#em`X)dvcfCByKhq*@<&XaVMs^%j#.SKu,>HR4*@[,!#Q&Y?k3@B]og$F?4n`)YXbBrx#^T(Niwb9}p;M$9;mM9;T161[{m0
HB3tW0vC2cxNr3:Eox=W>",LR")]j%u4J:K#1l4Fnx[C*J^AS!Rb%c<G7*yNQn$rs5]`xP_/Xj:Xdkzwe4LDy48ZVk!#yK`:x+>1Jk{ndQCf^Ca/Et``!v?"rq+Qd=0`#hb`zw[RoVXt)216ie&Jl-0dbN#bR$%]yn=Rz4WWK4{+010%v/QN]J_I7wTO}@jKoLrcRF1!Uq,8h;Up).xEMJLjO8GD2YI(L5C%slD(Z%E)9cng/qZ37%X0W6KWx^53<*2tT<=e,;b.+>`sDD51LubXH?>D"4zI#p]l[jlW-&s9V&TS2hD5wi]4WQHGZ=VNL#Fl6U8fTten=s
O~N/4%t&JA=tGJq:SU-g+JDm/V-F7o3dkMCN>7lRWi/`+?fj^INLg,x;-bClO8L)VIOMFtS;neR/)b<+u,yTCSq)O"F!nq*B0sk{_+WA&OX5355]43Q}>z=t.hV.4YRL=vl3gR&UDJ+T)v,<c.kqE4YjEpv)`wgnfsZ(c_Al/c_WGQQP$!Y(P$7A)R
"*ljF0+4YU@WeWvMc_eZp-8Q5;~nwAgds_{^EK7k$gsm=6<1eISH|Q(nU
Pv)mKQ+fp)VqP"{DtOkS?EYCLc"qB+mInA=`vFsG$e+pvhi<~Tk#Z
z^_l:0EKD:~iUB$Xk8jCz
Gd&_yF)[-Hq[QI(Vo"D<a4QU4.V81<xZ"p=gB0b!%J7iA]j2qn(c9WGtENVe)g.&}m$^a/M-q@4gS"VF0?}q[k|:^dqCSETQced+/F8qTDP+>08SU4uF1[jm1`4LB;D2lvhTVUwsi"S4.jhkB?(6HuB23
6Jg#+wHeW@r$E->36p,5KPvB4bRPODsaqhZQt]p&{4C)L3~.LT*]#n)"h/GRbE?3>vHOE`X&OCQi08S.tJILb`>"J<FkvFpM~neEY:J32r0s~kkrLH6nD]W&CJJB)<^n!qLUd(<6{I{jG8{n2RAi$D~is`AH"[+><$2bOh39IlyN6
m#=Ut^WHhUb!6#|CTsZfp2""?HqCa5$@V-gHb6&#DiY9]cZ3YlgZ8lk;1I@MD.dslVZ&WhB08Y`U@)INo9x%N2j:5fJAXHe655]gFE?.Ih&e>r4+7]_`(jMW3RIPc^0#K9%MC+()fQ|tLc1wG-Up[:s4NQwsb3!u]L35-jG?oLyZc<"lGf-m,I1pIX5Q/A6*NT0GA=Ps(
6VpBQx59.5Zk-IYbEMK#2[:A?k6&IWzV6h|vzUxk"47h2001^nGego{7h$_42h}y]S1bX)4O{;W+zUxb9/bFxXgv0RC:Y)=?HBC.g+L3@<kJBk0S+NGZbKs@%`0"_DL"#`r--PfCdm9Lnr8@NR_)")n2181/-VGo*IG,IR:kx:u/{=gl,fT^sx0
+6SiY>y
d8=H2Ad$"KzeB7x^Y=g?9JA4k<-_S$Doif"pP>+$L?qIHD.JeBMy;w@W!?R
`.gm8;O
wjbunV_)^C7?&fCq,f&&zxv,)rmGPU^Da_pTUlfKe9;&PJ8BNe}:Je28Ik;v"70fB_lyY9.M7RA3=)~cbSU;=s^_rl1Z
W&<PTM=e
Sk^
4pZ&2[hHSenj7CE=`RG^(E75sYwg7gLb#`m
:T21l8LX_o)pTWU]M%dLz4n<P(L-^L+bfKU(ZW7UaJzwA';case"sk":return'.]^EY7rpM*W2Ao=#4_i-$MwCt&J&/fgNYtg8y3`%2SuQaQ{83,c/Nj234td%QgQd`5Co2*>jMyKc}b_A]^k6%_ewE>LsrF+kW,Kri4W,ay~huUwsCE&nC[B`{9I2O-bggXwm,l?dMiJS04GKGU_[S+31BHtM](58[b?(pX|_66]5Xu/hIyEDs^b7OYEEC-uSv&iB#(*lt-*Pw1f@8f$d^p*wpcb-W/MJS2+s4Q8%xMeDU=;/$lg>KoSV8(UN$M=z)Kq^u9>w]SO6t6pK&<u^RM?TdX<6$5~boA+vBv@+P(roMVY/Xm$6^c:GUo!a_a|8Mv=3XPOm(ly+g^`egv%E
U<f(R4w0qHKeM)&3]zyapsO)b)p^
<TnqqUmfGE@D3EVvlt&8U(MfQ2"U+]^=_O?DmZ.d[@+0`h7oc)I63b!XVo?sqo$dJ>569vM;U5!a5/fNNoX7aT?L{u8#?]OK<^%isV/9$)@r5
N]}V
Go@.*kAZ#trcJG_2^=LkRrsuf&"[_Sv`#7_&-[Kzoc/Zq,m+6/"zQEBx[9l8wfqgRqs;C
LE.%4VCU1#d[TMinfr1!ytu}G+
PHV(Ns^5QWtC|iFx5,(<$,_3vH@uEHlPWn"NO*f%i]UDj
n>R4.Lx$T,]UIp1lxkk(veA1rGF>./m>V`7ln>DuC4q/)h*oig,NALyU~HI0Z<ks^Jn!zkpctBHPaC:x)n:]IQLH^7Ss~?~8yHUcOQ5GRQXcdhV+l!4+3AJ%k0_iZYN9"[Sn-PnmX@bPDi|8ol"5g`#1/0$?7.@v;R3k9N/"6ZvxsU6:s&p<l-wk:XZ(jIjASqpQV=?g,%Fkq=f>.nFfDt/KwOGlZ;]lTD5`!(-ybM0m)]t@RU(dS1|)$B?=Z,RJN3Okjsgy]yA*q84J9&A=$6hNDki6_7LUsmr$u*tMYW&p)ZjjuE^pZKeB(fOYc)S
5[odC_z7E5|Ozj
XWFaCB+l[MBh(>MgOfykAp.UW7E7oL_>l7ZoEc3T0vh*TM#/tkvS3qph/$N1AG:vw^1!XGBsG#yk:_;=GIQ|+cL$V|g%!1I&(
Ra:uc$(>We=?Yj[8_otN-Sq"dTB$qj*eb)n.5/`n-A@{Q#R8f0Isn&6XEeExaz4Bq8ECZ3izK"=/k]7.V0Rd;(_27@>r<L$f*A9d`u]KQJ_AIRDN$EHsrGc?O+`YN~o[Mt3$Fk.p?WQ2v-S1wfKH$tTYn%)_Jq&?"5,>G=ldSiAuQM0E_CcOZ!`e$fTfTkjuAY"5R$j>o^5#7O-;5sx@v(sB`&R.K>Zq*w3Cp:CucR&Z#H2#^D(,CP4mT;y/rk5(M4hsG`_:_:SLhe0q1*Z5Z2bn2+`IU~Ga6IO<h;2Q75m4w=n{cddAeiy`oM*.@"(.k1)Ldo#H(p3&Fo3yF}/P`%p;^:=(ivtc(HO/%m"%orq.r*MBx;kue`D8:~S*qpv^X6_cINEi6MY&P^aLetWQQzH7`{?+[r.IKS2($EP8(Goze/ZY<#we8Z2-&qawhrVvD;02K2N-o+]@BCf">rMQl3<rQrP6d1Q
q!(}[mu-@=Ke!L(w$*P~uC"%=2o@c8q8y
xb7;$XXcxW3LNs:-"<!{:SP^fM5Mr%BJk2R*RR%q.%u`;A1BT@!_iXaPf]*UNEJ]TaJz*m:=w$Dz^j"&%7N>$~PtDBR4qQ:^EO%@Q@#8N)vPrwJPCP*<NV59*lWz"Z9vF,NE^~<31R?L=&gQ6xBEs-UJwp:7&zsAKkTK$VCM"nx,+%;ZCtKOM>p"E?pVqCb>L4x5qB/UIhrG]ARt]+BJ1c@3*D#{#iC4m-Oo*>k}%*YF6z0,"o</-vlJ3WL(^f,$*Y#&CAGbt
FqE*GM[3v"qvH2d(KTF&dZgAOjeyA-0-=?bnBvP-X[Fz
RU2TT":]QeJ5^&RIc#r,</Z`tU-qm`efZ!:rM#C80.%."l&kCO4RD)}o{Aa4iRHj%aK7B[%6r*_M_qGko;hp|$piyf4(?2aQU/K!JSPOk$yS5LaW
xh(ZhV*ryA2a7Mp4cUQ14i9y$%!Xq{"IL@&=e.s423ZW"+q]$?Q~+z:>>>^gX8V+k<8LDY_?jI/7!,
AJ_#0%$FzXyLYNuKR26X3LS1!D{nc02:w<45ZqJYERH7b3-tgufS5B;.26VB6s~c`I4JsB2X]M9@%4
?[m5-4fTKIp2@z3U+gs"JT-;hm*o<&#ymi"1"dEzOP+7H=wNgF8!n
HGb%p-;l;QwVxMyo<,O7U5R1:wT|K02!]{u|26*f")8!@)A>0x"kusHPf9s^"%X76/"HeRp8Qahv:adr97g*NnVF5$=^L*O%$WsJa>jYd6b,^;9ykYhLUP3=HcKkj4Y.Yqw][Isy
hyTeq&WK%.!F.ny.lE}wy$dg"CWVJN]?|3km8xP%bszq*9E*yX.esWY0qG[H8^>f7/lIFZXh<xjjl0wTfeJ/.(2ju8)-sv5V
=j+F>Y2nbO$QYQBLf(!*"i3@hXm?`/urQftc+iWoGg&>gk&:bt/~C@?c;R"
5bgI+)ONDnIEB]r87Wy`Y8p9!v1?70kuN]?yeD^[Z+#i@-v%F4)wW}<RNF-w_Fe*ed&!#+d8#$y]0?!Oh^t`n9%3kuH=^KPf2@;cM@=1n^j>lz,}0:P5Zg.K2x17dN.Q-Kn66SBg_jl:iLfHI*@$J@G>jo1$<7+i7J:fhV?Ei=s"%%#NXV3up^FP#XCu_#W.u;Q~g%qzYo/>6O&*9gR7r4&Z1|a0g|9V<=)S.(5{O1;1wrgEmQ]5/0W6R1xNFiPKqF@+VUM:.@q,^Xh+xVJJAJ`1qoY-g3!)SUC23%w:GQ$m]+usZ-`L>63[hC15Pg#%FKtq=wd>;I(S/&#"dsj=vlkc:dD1=f=`N/^&%VWw)-87YM7Ph)!pGp`XX*DWV/jJ3F;xF|dPLd3>db)cV^.X_CYF^t-z?&rBGk4{og@#c/hjWc=p2pK}WL-3JSgsMsV)FbC<o+B:EZ&E#Y/.H")kyJpqCxj_27L`
?
4F;fHV1CtQSG-Nk2SNdTd$TZ00(]#l0VA&{dH#wp502bN
a_234:Yf1A`+@@:v+PQflJz)784UEX8)O^QhQ2_6ow_bfy(1=b:hY"&U|;&+pJ|q/O@x-63L=Z;B<@5];;
<U-nm@%}kEIpmFoy3"N0R{u%+s3iXo7!07^p1hm>>iUa^9;L=VUSDs&FIJUYeN
1@,nAKBri4F@61MDnocms(K);WH;!"9MvrDxMd:QMwXI/!11C&&q-^Xq(xVsGk:=^vpUYg7JaD%A>Q;u-X&_eb5;(=JMKB=#{c0Ek.BSjH[p0/|9&%7u2JxDdx:`5:E>d".yoDnmRV=n4%]));@V8#Ou$bKNK/l(Pd.JdKi>SQ[eWOm)B[Vd(39<hT<kgc30<$~n[au<bHy2?&_Kz"#Ka0~v$kF6mHg8[&5f"wR!wbl2}-KdrMWVz98$kcFgKOt]Q_ebKW4A^ne@ZE3e"uT4h1K]H;#KA?{(%UJivSp?SRFt=j}=D>;.cDVAnxd""';case"sl":return',Zu;:h"DI)Q*#i].RJh;,CJw?enQ%.wH&)p-8npYpTP"EL0"<@H+q&4K3%HN3q/^Q-qCoyR]NvjE<Q*BE$>8M?Eglwp3d-VE8Jh*XXk2h!0"#vt0J7wkuw`!/hxv5how2M0CDn.K<U<H)ct2CERH5Tq>/y@X3tq8c4UbhT&wMVR"?iXGn8#dZHtXsmes9,.o7Hnn`b[rD!kpRm+kY@,??DXa9KCjmFEl.V-z)n8sq%m)&,/_&g~aJRq6$$8o))D7=M):^;z=n?{K8NXn`wpN%u_33>c#[ss#{kM>jB-cXOEdh_m=b6]m+(DIgu|<;%jvw];ejOb=#s9sm$JpAZ3HVuAFJ,;"essV>"A<&v+?
J]glK5>iA,Un;/6f&LoaC_32VVnYa-FtaZS]L{cJ^l>"?617a_a-xdMPrjK%J*b!K8%8ZG4EyT;lB,k=q/-+9_oU9CT*;fJP".($LBFu4e-[j/,(hU%{B*n?qIakx0<AY@^VmaA!DhtE:;aKbqyi.x<)Juj?eo#Y]y]
yo1Kw~w*u1*=eJf,Ef4uL_UFgoN_-R]9LP6YHA8aSfT!0"!`%US!YEyhuM-Q&^Hm1vR_@lGdf^dT>.-xk/h{]:<PG.S
^3EPNEU|mqK]mV4U]p,]b3t#i<Y;()nV-Yv4EofBLc${1C!Bd2Ij[bxH!
T1m9w<!nWqCNBi$6<:b12RO#N>u5[Jl3YDi%"j`Vp6PB7?q[-?y!Wf!.Tj5p)Z$^v$mC",1CP][Y%(l=MxYt?suxno:X"+w2%6pz
]I>2)*~@IDHw`ViR3GzW0NAK<<o$?fNoyL^CaxCc{!+227!ggY9.V-?O*AEm^(G0fb-5jvn,5h:fQ/ylLl<Q,wzPO`_1Nq~n;:$knw5+Q.>N)m;>_F[Bt;d[>w4"Tf2##)QW$7[ei_PlO9N-^<OkKYF(py_x`
4";`9N|aY
PFf
$#Jvah9e#<;+Y(qpS;oQu/PHn(Isx3Kg}(EBZK3k-1qu7sQKI
/aXk~b^<Z8!P,:w+s2RweG`"~9Iw6CXks]f^#_U^
OkN@<XJUd8T55icz(3u42t&JjIqx`RIb/#L!/IFB]-gvgWWCLTYNY,+x]6]p
`#m61n98B.)-p@E>mJ33MNtvC)OQ$mK/:h(4~3a
B,:aX9`jhI&Pz[:aRfF2.(D90SwFhhh8X25mOj:1FH,
zCZ>"WNJ<>(v=YJt$jueELr)?]uE*TfrNT)t.")djLgZv8c%BHSnCcsWXfEM{JtG=$k!i>uwDmK9))L2Pxav;o!(CI%i{.)+[%wqmowxHoJ4@$?.!$I*<soq}?&OU=7Nl9,pwi^@!GmvI$w=S3]p.E{*_@TN%c<LDc[gX!^0b5|S"c.D"usc;xYGlf9Y`UM<KoFgEJ,""M}2:*#E<ocf?o9NGkuB)=obYH1@"l!S&@,DMi0>6<`R<2wwPNp+}gQ7Cv"&I,iH,x^_=Z);Hypa3>|ia-:od^MQ`![#ro2rx"E`:,edmx$<S*l1ia[O(=g."&G/A($Nr[We5oKI5nY3#Wat|!R&Tf#m(3x6NK#&h*[G82kw#i)meuCpLO8yk#M!)C3]&r&N_j~W1"3ujO("!B>
!6gJV01_|^X#*#EsY3Mcz`!af8-%sXm-{(]w}8pILh/*(qRh0IF9ke?4I
CiS;G>pY.@M!w%fs24gI$)DUpsV6rTpoPiu45!m1y*OBG)"iAujrM99_qM%Cn-+Xxh{j{>Vy*(fd?)VJUY(nd+"!:HXHJAdJ!U6uR;lx,jB:r2tk_:2@~+gyT]h:SNP_7*#k^-=b]Q8Z-T_YG(16WK])!gia$wtuRW@AD<23ZZqOayI>^$b!ivlYn*Wbi%"R]O$X>GWPoj<!6d$U|=6s}x|`7o:ShY3Xb=[T,o|LHiCMwQ&Yn<BPqB[lDj>us(O,4U`g)UvN0^MI)+<05?y.jP[C^W]w]D0.Q#7wBS;6`sh(UoBI
2|rcDf-,c&u~u$7je!X%4.E7D+@`fK?1"^Wc)OP/@[WdsPf4=D"7=o.kx*QWp_oQU$E*.{BS%yGW<o)$"y"5/a6L44/).]U%sU61.EQeCk))y`Z:ZnS/_v-b`(E&V/<D<cF>PYR!$`2?eW]il7K/8aT^rfO:;-qAQD(EhgK/%*NtdYSH1z8L_80<J`B[e(k"wqb.T*(Mm#k6JQI}RJ/WFbKk7
BxZ@=3t,:aQR"}FYQBm~J&Xm=l%*f6oPO*IJH{mwgG$]!10St3daNbJYtE94^liV3JF-<s&M*hEg&ckYX$t!_DFo%6vagy+U?H-5K8K0/BPW/X3._L<^W}j!EF<vAu_rD}v::%vi8E*1F{+/HLF4XR;6MYe(_RU"LG:avv&0>Y3p
>a!f_!~HiaexS`C^2ZmY]qD0mci7:#@y("yOZJmMl;sQ>%XJ>v|9
c/3pjK(ls<pbBgx%NZR;(y$
vFOZ*u`H[18gF=g!D2esv]5<)wpkNi<M<dh4
oo?#u``#Tb#^dFvojV{N
?a;~wqtz5>:s4}/>N{ozD{kz_Zhw+SXHt+4+uA/3qCeV7T-ya9"qt3CT^O,bv`+HT%%4gP7"wd%>:M_
_-TzA*Q%TGtAXS*#TI7
rx5_jJRmf2K|voo%c%m1@1O#wFo$?KyNUBqPmn2Ai"VMcq3cB)Hf]>B>Vpvpu[:!,i$>jbQ)NuEyH~>.T"OUA8,?V=#,"l^d=z+
@F]XR7(!9v1R)tEO5;Fl+_*f97ae`cUnU(wm1ElTZ|O;H`n[VkYO/g)O8x5<]s#!tw6HMO>(]j"4Zc_~(]XO-j1Q#|0lP$tFPL)MLor(wQylz$r"v^t~D,Z`^ius="EQ^yg]W!$aF4@0u"jesAXy0J/9*gQ3hk9T)0B~Z41G3pCSkih,DuZ]ugT!>{Il9!>JQPk{F[IA0RQ{/@i0&F<D-b6jq<V$+LnGhF5"ZG1<Lo3Sc6YQW+@;.:pa9Ca$KCBYFF.W=JxH[B&p[E7,GpTH1}nO8:6<a3cS2[%
y5%9%lHdAeoUw^%gY^aK-./o!&
6Y)6p<k;-#-x-Jm,ye#QB7FS,L.XZq<x_&wH!J_XQPp&M4=S(PHiRLSFf(VTMuom37|aLCa%>yjEgoJ^A*
PL!WKRAAEnTpvSY<<K:UT!4X&3G:PxTP6B)yLj2Xm:L2+A$+I?<Yx6i
qWmY2F8,;fF}9N@z:B&pGD$GukM4Di:kj@vpI]!vldC^W0E+j
[*[>vTvpbW-pI@9sgu/)glNZuJpky9)@I|>~UmdAS?Q1pc($DeV~8X_if8;gSi+J*!?)mPkF(ldqBI:I87,VFDD`x&I*i5s.hb+IW)/F!?U[2^iwnrdqUMJ_]6O0yGo)';case"fi":return'#X/@qbT+>.C,g
$&sm~Xx"~Nq6n@`1=6Ae
hqsE2TltWNJ=9Y"pVm!K7Wym$!;@hFLkrh:3GQSu$ts619YxBYiA]%hrcPk7?ph02:P`/+JKjATlw}/1hE$7
8Gxu3xol1!xvXB{x?0?oQ(_=-Gnh(ISN}I3!>xDUW85C3Cqsp:fE.cyF3VbTf=Hp7Eq03:NK$L~j(6pc7yHcVb6_xtRj&4VJoxcz!d$n<dJwbl`#b[Z-!dOSp^Y]a2Y4gsD<2(DR}I7y7:yJ;gh
oQ;d8i,(a_!%~/y-x-&:wG-Y7UVXi-b!lM-I[Df)}2dJI#00F7aI-Np!/Ia7PD=ff,6H+6nWaI>r(8FKKtqoY#OWls{8PiDI}Be9:Z&9J#94*wq"1efxU8Lw_!97_y
R+^]wj2i5iXK!~S:D#8+&:NqAr?
UzGUEi[]4u&6<;dh%mQ].+o7#ty^RpO]SI!l#TfhowVyu|a_T-qS,SO2Js.(:+l#UsFz4Yqb1~m@gWtO
Cb
dn;.yd1ITsvm3rmd763H2=:WQsj#<x@PwR#pr0>TE~U;AKQII>l!X971xd6_dP68)S@%S50oo[UJtmnlvMB)ZFnAAw"4;j7-m
fQppi;0T:Cu8#;8V#MoBZ+snxpBCR$/^qoX/oIoIiMtS$"
Hv})rfppX`z6CW"4r
5%hL)"l#<G]?*y6h9]bRcRIN!)0[;!&+~Pkc0+e`Egqe7t~aS-P)7MZ"7]0_/oU-Cl29aaailAQ5^lT7{S,_OB=L/;pI%,bxho&#KHdoOXK^qes[qE<kV7uJ4t$pb:Qvi_-!!253]&shc*&tr6<4U$846<Z+yB6*"Q[*`@C%;Q7Qs#(D74o+tc5_R_|]9Zv%F[eS~SD2aviKC.t:nf;I~@C:Duy+HkyB#HyS~k&Vg6jVaHioL,k.*+[V!Lw$L/a.4&1-G+HIwcmc](F+,mY9KnU4/w)&Nk]s(%::|t^K>^`OHuhe~T|8Ztac4V0J8ga;~_=`h3w2sdfPVW+P/$CXu]WS5pgf|Kw5i)9L?u2:-ZN=66M6Wsp[-00RULFRkTs9V*HV10A3.6}syv&[oo>3a)cUW@J&Tu]!3yt#O.f6?R$a2%;IRtK34m&^2a[]n"7d*RjFN2P!r1@pOJt.IqDN6eI=Z.VTV%4H[o@G2cFSh&l$<QB8og_ciOwhfNP7TOQDF[1rNR4!8a7#4vT:V#Nt"nx@$a1(=+V+|#klJ8nu%56ql,_-^!rH$q93mvUJf6S>_C80)q|bVRy"TN?BAq};LDmZ}e(py`&^ZQ]T(u4+q%>b&pR5$&%mqUT"z87YnZm,?-_(KHwnVw3)lmlG+/6#DY2)*xJb!lGCre`9*EL*D2]%w)ALA4X1u#ZSiu{X40G9|0G
beOLk^&P-1Xik9:]n&N=Y=9.aO~%mqBs[Q-%v1<f#UD%wKA"^VO
M!ad^d^BA.VF//-S&Q"`#5y:iw"+$RSJ0
K3Gce"ZO9*wa/.2]&Mu4
ctsZyR>gAbt}dw"NHsZ}=t1(VyPc5.,R-.hgdMuH^N`IYb5nBVB+n=qt/7j]T,NfQYl(sh>uZo9
;dcEeZ8zK/i"Yg<H*CQ#yXna+&*SdU.btQ9``?yWt!/n*:ojS}ldJZ7+Nx?sOcP@Te0G5`BRlQxAjA(B#-2/PW;%30&{GU.4<Uf,k}QX`}LB6s55O};lF}?/gNfOoj/2RXF]QbpNe1`.!_0`dhN<aR+s<X9m)7?hVOsUj^7s%C4?:MT{:O46`I>XF,/mx:[Q0eQIvcfrC5qU#?H(i6idL@ALVsWR9cFdt>oXLBm)LFr2X:^t3Tt^14?,*m"*-8^mEoPl2Y>
@Z"]G!PRlr.EE.bh?k3K#_:%GJvGMIe8XV!+N([/xL4n+oWh"8kn<J6lH4IClCASGFF%o/`e%]qxV}x]Ke:203C4+]KJ/lk>ppJin_/k"tPqNIr`jLSdLzdE[:k
v;`-SVS@7$9Pa*,&(;Z(uzv;n:1#XyEhwzX]YyBPMF=ZjCuSTG8aph4
ARfrhR%%Vn1Ia;xSF1;/sZ`S?jk-kGP:EQ46X6CG,$^66!Su9?nl]x&,=+<G"GtzOsbu$1`z/js!
e/T4fjNRSe8gfWY11vf_VWnp+)"f$eLR:
v7L]lDt+T?J89M|;Z:K.F`(Cm)r"DcR1-YmPPNR%TT5Rd^5[jRpB&q>XbxvC{(*<V/|j>3@a{x`F"PhNfT4EmXPi|-F#7jHa!Bg>z:D]?%p.J^@rM>mFE8eI^l@y@>A;GXv%kBU3`Dwq%>2;YQ|t:!y@jTf9I,}PK+/tu<&[J1w4nT0Vrqc9($
BdvC-e^,,`
[wQ[GRFeHIY0D3MZOKy/]0ZCKT)sB%DD/wkCkb;]<1z*#Tx^@KC?$7yrfkTTEq6SZ#KnIw}7Ifu%lkPMwq"#@aP&<Ok4U0j<;B,1{`D_~0x6i4D/kuwbJME-7]&N7Y{.OC!hF@X!}%p<IN%l4DBNh[.b-(+SzsB%843mm2si(e(aeoIqv-]0=)Y_7(H>B#!Szx4k2qgOrD,KoxvWwweXAvLC[w;u_[wl)@jF7088xJC^}B$9|cbs;4L[8Sw@@qXG|>)I-bqK}hbF9?3ZDdr/nIN)g@gER1]26:la&h<?cANIh9g[CfN.iN1?Pmn!`1##-)msK:+Ply-+X1hM]BTRNmIH;f+4m<(v%SvDs1+(VElFOAvszR,2A?fem@y*,mT1^B{I=72"?t;^(gsIVVwN^nS[u9s4LKBdLat[sMxUnv[nl=MS!IN!;j$kSx)O:a=1sC|f%:1%!Y^12bBa=;vVPy
mn)7;$bFtiZtkq:xfPqvuF7tO<<l>m]7R$3LIJQp%jg";_8IXc.@M[icC8ImR4
RyKn5]Kn:sovcH.?)/IyR:gK1Jfkk12&cSZ3X4A%=yz7+[(0zQ6!Ii&:DLO<FyjOlMR=~4H6Z*fS0vXsrHg?rH#k4qQI3H(NXtug,lS#DO1Olj!BW7-ZpT7:yh~s~e>$)sAr8t*D>]s9C2`R+OEA@a"*W+zFYH4f!UUFE]}y$kbx/VVd#:MG@-;*dI}ltP~R#[6JnYY<ojf!C@_5`phUc5!a(=UGy2rxmZQ7==KSIt.@&HfsdkJ3YA$CWSc8D_h_CCbZmrrvB3Z#`KV$6DEfo>9
|pOFv3`:AUiJ`Kd$$ifl7A7
:#CH)m$0LLEtlNZxrf5.jbfm5!Nlu8|ET@yZbW")=**@f4bI],%Og%VAI_tl7#8eXy.bmI=dx,(9&F-&4T*I2:|2qo*mrad"8&|%>Vc$^i9Q&#L<3fzWDj.ILe`tBsVWF/6/1p
2Ac[?x82';case"sv":return',Zu;:g~Z+$"!:iY]EX=)@TD[IZ&SA>S`0VOB
R28r"%&y"%-8K(.WBf#_:TscN)J,TtV5b.o9%S?+BM*MunuvxBK!JImo!6iYXF0!FA53MR?InTpJ_m/."me5M@3T!:o+[nT5`;,C7,C0LwpJVys:li](S?e)7uZ
#Roid}HlW"1X@V.Q$Gp,N}=-#:;1VKbS+=@"W;@a,H)y"6tCD
1FmUtSz%rVV!Ph&p74hk6i:5v}<gp5<e#zR_w-vC=-@gs(q~>hwV/5-SN,_f7-JwGfUtFm$@xJTI
?CSB82ifq*+YY^vPt$b&mo18[DzSCUv-pq~EzFN-G)>>%`TE"e1I2>qgQu=jTd*g:kUqI^
9al-Say5x`QzSP4iMb$xja4l3rfN2<=A$@vYn|kykr]l7>ESBL0qU~,3emXU/RSp
mnnrcE`-dhy"7Pz?cZ}fD*kaUZ<$ZBhV^g+(q%iatx_dO$H&RV"TJ!T8*yg(|DGJt).ftRcCgW0l>:Kx[>y?9D@.&y~@T`@CC&+^`J*FCp]FZI{LtEUF,Zfoh!;PMx.fG=Q:aeLY2NlFGC(px.DA7#6W<?ta$/mUQ)$LP)nyI5,#.(Y!jYX&
6EtHmuaw<7T&"j&uF6qxPp(qNIcK
3CKO3MiRYg/H9ho!M!~:XD2KBfh)1g3*.#>oq6:XMPr&Wff7e+kJj*^l+wCdwI7=)fbu|:J##@tKmr|1Q@W&;kyj++.MrrkiyDxN<`
7LY.)5&z3T].6Ei_?&Fr_$y:h~9rP|bcXl;"N0DXR{jW@w;BiYDvPmqy6N)y2;FX7"
4/NZR<~U18sQuijR+Y+nuotLl2PD&U}
fcNW5U9FFQ|U|SLmn0TiS"<J4qVK:uzHk?w6nd!Eai"LUoao#f?:ZP5QA[AsN2t[;K>%s;FHyjQs_`*+s^yT|Dk48ayc+8qQyAY!~CCT7Zz@1@F^
Wq/?(8XxIjeUoJ2|KV%^fRuMUMo._M:@:A$k6eOpuQ8z._D?Yx.hNL>8fG8/5Mi0hcWU@(&&GIk]-MGGj!s0JQ`".fvd,;("?u5vF/=W$B[LaOLK*MFzLX!c_t(`(3,*x!c5ZM&C"So^c/VgScHro[`#_Nvy9(Io6A<c*PRo5@dI7@J4*j:evRvM4%8qLD2Lwr]t(S&$dL>Xwy]Ob2EPLZ6g7hFeNb9ij{Mr>dcbMMeehYZ)1&PI9227B!?@6#eo]3m5hx7y1h"RJA/-bJija2i#BdgOWC5y"<@Os6a0`UB}tWnBrv^$>|;9VM"_L~j~bS4wt>#Dbz@/][ZPXyA_e`f+_y$&T:-E.,(No5KuVVSKPxcJ&40PN0)]ZudJV`5[<gZ|3SOA-(s,"#2Hr4I)5N=T*@^T^[x/=&wtr(TJFrl@b?Uz)SE{ZH
KQ
24
2O0@0X`Z6HTbj&^i#^(
64sEoK~9&]O$ME))DtmAi<4Zh8mc3N>L[O#d-oZJ,2BL0@SN7#tX[#6K}?]`E(wiq9y##r!y(=c4$#MfDSuFcO2Vc/Q+%Hf9+M517Y("OsWH}+7HvDI(U-}ke.tf(l"Bz)^aw!<`QylhddPT(n?3W%m:RS<+.)N$oMPv(A8Yn4VOa6f6gS"X.#au@u!*JunH|iGDdoOC"8A-v5-Of.vy[2K)`DAUfgcKJf4P("S]d2!8r"tDSC>u=B4E~jN9x:M-5U_ZNgw=0p7O;&f&6SqN}Jxy@5:pppQK
Bmd$Z9V<x`by^Ml1W<u%1114kc7}B!nFeu+;e;,w5cQCnMC6KQ"^1Fhf6Vyx!xM9JkU`&
.R4lWR=c*]j^OWpLCrS6FvlkNBim%^X0I.t&
Ju~lDT74UQ=a.O3
4RkST=eSzdJ8$v$GyVkdc<Er;=N(V7yhs!No#4K)N.bS-x)Iq8%;_8MP&Z$%Blp6da:!@aBl;H@^a%@.NMGH9R]lYEWvPbicYc{lrs;S/Z0Ef$."GK+cZ<7=6=v7*;lOAvuD_XT%K8Of95Ni$8/r%/$E{samO,-G),~F5CqY.cRo+np^}"oQXk=R!;y+xHT)n#uGm8@9#/,_1Z)q~sGldI$OVVeJl>=Yo!(jLB$Z$h>FO(Lb"o;K(>U*r^v/1PG({l0jC+9P5@Z^b"uX,fcr?%!=HVNQ#(HL6-0],GuFol|l%MI7[v<OlnEIi&u8RZgTdYH$E
I(5AT29&LcWG01!FNF^3Kp2ed=Zct$Jjsc5hh]#)|,rkS2
gqL~Y$@@W;eH7sT6h}udWfOJ75lb;>5DPmKUqabQPh2pLqtV/Du?EX?*YdN|XY-e,JAFp#OIBz&>`T8-0V2i%.[
N_t6V9=*+6.b;*o/00WLWBy&)W[0`C"coy4.LV<+@t7HO^xz9Yw*!pUVz"->KK+@HTV,D%l}CT3|RbqfK
i@cCq7!QQx[8!aQ6C8oHRbP*2]7=iipMI=vn%2@kq26#W}Z~o]_Oi?dxOY*GO*K2eR6,$coG@R4kil$])0hyl]tK%%sfx,[p#kEIug,Bp;GbJivZXWNkXRQ2A5hkmB`4c:nE12]{1O#hP,rwXq*Lp1s8D;Y]!7w}t]eQdNo^,X%YYUXf7Q:#[+,`(s:`(>7]1|Z<7vPi)ih~"1ezm_Gla|m1>:2-E:j$7p!Iy#k6C(;)RF<wq"4tsT_<h;uzcR_($gm/JMcc4EENcMta?p)K1^O1WLG=Z8[I$wCn7PSF&swCw.UPq]%=Pa>=@e="^/JGVd:K;:3]A<nOcgFIs.JTF$wJc%G3#50z1:
ZF
I[QyDV.#]3Wu
,?F.Vo:a:rHIenXG%fTrV9KkT%@;7(Yj/6!Lp.]o{#v(sOD"l27isGq4r#I)
Lk>>Px$@#6Br"+;I0r+>p#!va"25X}=N`xOO([*U:InpN=IDn~D8_NpT:%/d]b$`2vXqW6W?r9sAv,w8${q=M$$_e;OMPe/13q$<PLd57nMzk6>pa0tb!};i-]o(.Z@!UU#IVIZtI"Iq
{o_(IK+!sV"T[`Z[r[o,eZ`?I=h?nb-/4mMqRo)';case"vi":return'!X/<%]A.7Efn]v,BHC5M$V9aPuv&4%/lX!BM`fX3+CZ>Leh;hEnicMd%+-PNl*V(1)b?V^[p&aHd.C5x>wPyWysa}s0b7<Xipkbt~W6B0]`x27?q)B[uf)hU=rIR0yN)G@{QQ3f^y<,HZEmP7W@0+CyhMv;;J+44Gu9aSS4!)y]H29YyFKHOH*7iNqA1@w&uT6wxmediHAzeO4o7EiBT2LlPMNfpiwW<h7T10lCVuWGtYR,
AuGo#m@F->)]dy4LR)[kd*8)%4%cXwXHN&SA&l=+#?lW1qd5qpumMan`Hx&BFkz_R_x)>NY@ng$y.%l
.G}J@I2];h4NAxu3fA2q~_,7jDUHNr/;vN/syvt,DXJO^GB-COY&fm3
F^2Hgr$G]0(8ilgj25IuD(HEevUD;eQ20MfC;EL%;^^sLr6vST-U|r/_Nj9E=2Mh`=iytHNB-54?NMf.%l$!7EuhPjOfa?FVxiV*)yl+RaziR1EyRFBGSx
=qMJBDm2!w.Ex8_DyiM8*0Sc2zcK
%naVznPf~BIo;BFmV&<^usOUjZI"+=a6!2#nHgO%#-6=x6ffX/syFh8+75o5qtXJuRVB)@aM!#__drJQ,x:hHkhK.bUw`Hv@]-|4E)
dc)X
O6vA[Ma(0%2oQk>sWgNT2Vuuvm0:y>3.L)UWj87v$AINv-VSQ>iX!xVO
!TOT7#A%M%H7.VoA(2Z
^i3,*xeJEs@Fi7/K1QW{m`)iD/KJ0Y_kYdf)7#S{7q;7F0o(A<Xh42=y`qK<Q)C{aHNp1#BIe?4m3zhw_1RF:u=G(Or(V~S~[*UricNr9WDxWK-qWsUh+uXNU]wCP`ul6/@/6rr.L$Gf8u]I,(WH%%3Nu`79"3Q-_HVk23_kW<k+WpFVSju1Wly?>2uZ!tI/Wv@iS&R})
pR*J.am?VQja/1!bEW`0q1>1H{m8ISu%SR2#.>t^*:+!BAUS9eidnZueicDU0f0wuRlQ&4*]79uzRn@mt3FME^B}a%"Sk.Cv0&duM/q@QI"WrUJ#CPdCs7Kz(]^G#*ydqz3.9*k/,Ce4;"iJ<3Rj!.Hm7Et)=>ge8
7tKM,A":QBu?G):y){sV<4(>0`?G#5(r,{M-U[CGw$3J]6m8M;9daE%1m"F[xc%+%9JLv]a32s2$2qcp
?XxT=cDJxm$"@^qrZHVJq:H<YA&w"V^I|n"r6AXNks7"qc.cJ`aC_1.n85zi`0}Zzvp+&!LodvxWG<"B^Saf^.-c&tn*FZ<CD[Or&o%">%&W#AyU;9TsBo5RHKp&oy)ct]O:59wfkqAG#CVf;cr.vdPPRSM4IjJy^gCqL!l=fqz2~i2X>YNZ]#NKvsYNC(skjpuOT
a#3Ad`q"9F&uxRWox%P.nP;O5gipze4)q,pX#f
+=u@O0*c`r4kjzp)"S:,9DeOj.6Y]g^!<HQ^P1&6UJrbNq$$"i-U_OmIk,r,j<
KeDs0CPOs<84v[eRaE.;~_`
kIKP,KdfqP6A}A&DXF!`s483ly}?S*
s0G+ytCA7vS?J"i!%52bwA#Rk=*gJPnqj}e&33<(uuSZ!-C@3mOnRR:}M
9eBO/8SeZ(xbz$:aCj%6rU;)d_1fa>$d6]ixfaqt6Rdl95r>d^7
&2K!QMSIEoldipq*G~IYx8+fGKMp=cwzgY4$5;Q
&BBkvo!p1II/N.*cJ{-,s|ZNUt1{!|KhUYYs^Rr<Nhh2
0,jV,W&9^YLqZ)!%<Kt"=o%ip1Vr8J4ZC1-[1d$It$#Q*&g[f`tTZ5MPFxep+e9M:j/,E83<eA[Gd[^>NE%>zH5LI.8`
Y=k(3:wIbl=BDzU]8K&H>{o{aI&SU#3L6`1;2cx)gg%s*{<"W&D
F
]qwijyWrCFFyPo5R.DN1Pk)7-=^"WRo,0)Ndk1#5(Wq-n6KG[1a!
Y5*bZ6Y7J^ImnWm:6yaks(4oSkl],vDq]Y+M]nD=uP8g,Lxcno*2jPMXlJh(?)`?xA)_YDH4W*cJW#Wwx0uFB+;t<R+J4n5FuwYt0KbOv5L"Tgh?0/pxIR$AF"^_wD^b)HeKo-tvc<EN&C}RS^k4XT@8ii>vO@YSaTJ?97R7ws%jT*v[zF^);!XLioUGE]ceZ(c3WEIS~!_k/8lC{BF>G#D+"hT)S[>[
p)EpyNYZL$y["
+.6`KuG=fQC5<~I4"|g*g@ndCH0e:r;[P/.P6CUsTOfXhV&b&L64i_-uCU_!&e6_+L?eCQ+}WW1VGqxn%DpWo|`x3P0^H0X>Z{AcyI;W]bkqQA<o3o)|c;id^`=^;mAEHV[-yj-Yx@9~9kY8=v(B)W$Q;oIh@y:~@reO%s]0=UK+@@:HdoAo
L
1Uk$Gu<H/Qq]=9M@Q>UB,%N`?pxyhg3-cd1Oz;*)QWEm%jU@G:{j(sd>$<{dqU_S"e|._gK^$4jfx2L)S)5AUKw!j[@oT?I!xt&Pv0~Pk0+ob%RQ}Kt2Xd]&k_d^pIvT)=>ex_CZ)Q@Y&uN#BV@N`:~6J*7/!"#!Pic=n7cn9<um}`ovhoYgV7#HT1cpWGd%a;XG%GJhhH<iWjL,h>$2*uKqTp@f0sJ])E$uw-@F^4HisW{H9hB!o!,aAM;ml<m19GSiS(Z`CNmKn8j="c_Gqfg(@xvr39DVg4ssCR@Sj8KbTeWWAf{c--";5<}hjP$3u=fx@%$U"Gb7CR2@?2i#^qFS7_KGcZ)i@Yjx%m6
,]c0{:CN64X^+Gkb]#}_ars"5ESOuDsU[dvKY]G;KqAH[EZS+hb?kG`#L*"sax`2-Za)MKk]1sv28,TG"uQ%Pk.AJZdZ*R[nhB2`g<
,FX;UgkmI=xeA?j78J@6U}AUg
evGlqTug6]p!,ETjbxQu^%sav>[G@G8hZCkUv6Xkx.sqc^N$B5rRX~oXF/`p7I^:RM>T
[2)UO_e"D,M>[am(P`7n(CCuZ$mdTTG3ZyJaCNqlqclC~%PTPFXllhK=8W*o-Hyodb"_@=tkCHo`-Ro>DhOvJc)+SxsJQw6^@[,s+%Sr?/x?5<i7Ue1G^j_,]?|`7["08azrmfa0Uo.Sm/_g.@=ILddBguEGlt<Ty(k5X@;D$Nb4
.M&}UEAw1Kik;*[]4q1OZZ=]wGL>=H^=v3&k?:yFc9CD5eTu&Rd$VmA["^5OneQ(A0?s(+9P0B-H]2NOuT2yk@[Dgg<F]SEvQC#Zk%Bnou7*v96Yn.*`!fkG/`
x5AstSKPJQQ>D"i,j]b0Qi/[a
c67V*X%-UBmpX1iJ$tMcPVH0{d>*8bV2FguJ=0a*5!gu;=Zi&08_mv_Eie6<b,`l"_mVSiRBc/mql+wDSyKM$blW6Uox"JXtrIP5J8I5)
~f=a[<gZh!
<oSaorq-9s1AW[>LQh7>WbUevF]^x]Bv9c=~LAUceXqWk,xj9g8oW<
$;fdWD:7QhuB1$g""';case"tr":return'.UF@iaMD9?T=Br&$@PmYg&@GGBE""gaU[*;fo.F@v`>2DAtxlMI,!wAy[?f>a@r,UsAngL|uxt-i:%ngrG(@&s*Fulxw<Qyu2-BnkfitsO0rj@92rI17Fh7iM*@!X",u^t%TUFj+f.
h*w^J
GPJbw8F=R"a%Bzw7vQ]A(th[B:J0;<cefl]xAn6]U{qK)AZw4VtuX88.`kLyDck[CJTDlbsr;(N{]|Djv~w*#8=7"xg]qlJ<7vjUmfXqdgKo`],s)KX+wP$G-~%1jV],pI@OXewo#`Mdb>/,[f#[ZSULIGC=gkT[2uK4uB[IBpwr+6>+b:U
2tpef/7qtKVw7PwUkt?5UPcp$D;0+`1:_9o{UQ24Ll6-!eN{q->m7cbE!c=Rdfec6C_cs@$FsIhMc:u%uU1{$ylMnfSPU0<N(bbj#RpB2gq@)Fu(1Q@3)Hv0"_E4>Iu]4?w4jT)sLk^$sc85#{],6p
thlw[o1-RJ[.!l.(sRJm^mo;cY5%`2W5gU@tEfTCQ!MC5VBa6(v+u;LmgM?;YrV9gDhrboH#)O=>2cLG`nMNza
RTUB4K]eZGp#&j+Bv77BF>x1nJ(OiG0_N^f|bTvU[c_89tpE0:[?o|(J_KuevIX-YVB:P9RruoD3:KpPAj.vm"o}eOXW/_Hhy!l27>U!k^f{%cwEoDt?H.6wOF[U8X)7!zjx;8o_Jl.LNAb4^?RIjLo*1"a|9sq;6@%$Q:`n[%RRD9CKd^6:K3-sjfT<R4_%O"DU4|
2c2]!1%R(@a_Xn"<IA>=:K5&Z>)v|v-BEIX/ay}ll4Ufi@fiilH8e38a)Q!QgQ:ksjL]<JDK8Eu.hpvC0--t/1mi|t.$Q!/qc>rI_3qZwjL,p#9*>T7gXU?e(1yaz$<(-
TM-6GB%.S>N"N7FDPy;1JQbs<[[?Y@ydI&(m_%#/74H%1p<>i%2aT;?1uFpfVWnmX%0i/Cl)?NJ77GJ";w^Q8qOimw{Tt)6$qX,PGR:qy2j194Vd3!Ax#3]@2pnKK(OxJt(E:%U@Hb3b~D*e`V4Ayoc&y!AUCuo]d(`q7Hnb"5xEe(b/]*rD9",PmCq#p^CCps^N"y2w;^<HsX@./3dbae}IxLVLo@{Mmny@%7;!O_5?rx^99?URxB0;kf2hZDP"u`Yg?"]J%c}[yPQ
h=M-8hbZ)N6V&slDx>f=hdbu/BMp"W:H{fEG:RBQwTTF"i|Kq8*7MUmteg@VdOdoNhxu5_.NcAs:M[#H.8A#u<Dt"7:LhN`wFX:NJlY1c0>7xn6:MegWRTB=[-2N5Ig5*oz.*sI?1`"BBux%E-O65n[$bpVsRoSZZlQ
YVQ?A
B`HaXE1c!.C8%_NL"Sc(>L$P]uLmENsCMsS*6;T/T4-!0Nwk;N[+="pg?Y!YLpCdjrF=2II0o:z/sWGr%NX3)a3<G/fWHA+"l2Gtcn#B6s$Saes$YZYBj=&WI*`/
<Vy-l+TPc
Ljy*HId)rCIon185^
X"+#?%/SN!P0vFiS1LFu)(18A`-#7d`p1/W5VB"GeJmy]O$p.!lRs0-dZNF~C?Eo,AV{ea[As1,m8PN!Iv?yA>iSjla%W6f~bG&@GG
RC$ykS@X[!s:7g}rAPq[Q8@%gP)%8)HrRB6&7[1TP)kZ((W
M$+5U?i+-tZ%_Z[tvJ031
tjYN)`NRz<Y,.%Z<hfP?,XcY7jF5yB.=,%@wecsFl4<hv*3/Q.w@5`|Dh?f&zNVENtogB%+v"-4`;aBt!SQjYB-btd)Gnv8nuZ|aBdr!F8PK6NNAC5oCqYUAqY02PkWd,D@CZ/t[n[&s=4$;+co,~>U-RpWki(9R!b9=T6/4s0bDq"[4U^K&S"=2wDz8yAhUb8jnV.%
I!gjh(qAq*RfQ<zOLT$G1y)8"X23!,5=[[oY+Vh>"6>,^2dDbm-F.HpN,"15Z2"wq78ieImj-[G$W^Fgaatn!xr*#&KWP;"S+F&&j5TY>h+S/SFyEr%9?*ESR6ch".VJA<rQ7?=)EtQ=cmg*tksY.PtP.-KO+G6B:EhN{S~boPDhL"/NufuK6"~j$owaQia@":o90]?MkdDTm=0>tU*M=Y{.bYOZ)lhv^cTFHLC2>w%=T*_1=>
K7#RpXaHRlJxUgbxXF^p8N.hH=(/PN[7H39FxI-i%MahZRewW&[Xmjr.UIR)Q("[CD$Nw~e{Cw]7e]iY_ej+Bq/]Rcv9j0R-3p!CHaaF3MEP.UNmW5(
/Ap]<C1XVmx0^&+*+KT"wdp`.&&X[nD%"HLtLWOPrsA+Tnyw^%c=8O
1w`]I=.Ms*:Z}rs7[5HDGlkp!_Pptn6@}@-@m29F@e!Iq3)eEL#;oz"05!4sSiM#DQcZ!g~^GCcYWrX70W0_el"PQu^pZk_iBCkOc-Y&TGpmomc?c[9"o7e%d69OnsFmQD2lPTL5v&M@M6+oS!C7[R>-yfdMQ_^cIG{-juEhMv?T$#l"G@Gi??RN?s^/"+7?ZR1Z{XH+ep97?(z6b($/V3I?T5EwYdg""V"dUVzHglOoDp0!`+TxyM<xY`QLgF&q3ot/>z#
~#acsF!ta.HE[rrN*7ne8d=:>6rj(<p)wO{dz1t"l5zP"=[0>MGKNEa
^hNcPHJWcHo0@Mj/b
n)BQ07w9kO=0~r!E2j=V2jy+JR|Y5-|iuBS=?JH0b<<gzxt4Z3]0
2]c.QwUL-|Kb#=U|F4"v]@Zh4]VGSZ1%8DMP?)K!8t20)AQw1J)tT@U%i1F`O]^129;=V.usuH;P:6dMe6NbXxoO=LMXTpL*bUQ;jHQ)EWxl)C^_m=bOsteJUw=QPMYf87GHmSh:$_5Fhb9La?az@pu:Jf
)ELA#Tu/v--Qe.>5.<!<7NO7z^4=#Q<s;dvO
!G[+TM6Vf&-j=O@|##-}D~RYTXffdy4)Ozn3%+J[r@^(f/aGDj?7=7R.:/S_d4(.V}@yAXQF7-@T<S5MKC<x[f$~b<.521m(+a6e$}i|5N,]_!Dbvte$`2tKm/920x;B=J;O=lM>1w#=hD%*jkV@MM]be=9P68
lIdR]""qPg~LM3j8N=ccl`/5yCZj5?a
U#i3&<`QcgY9D&"_uY44<4a!:BaY?U(7@oPT}f>6qA%vaUzFevh7
*zEtZW/@!pM<lZ?4F2>@+O-"PG=}MMZ`>J
F5_KZ]GW@2DdPVpeWi.-$,|.9On^%?][Bw.lx1K"X$`M{/gOFZjP_$ESf5J:y9<CF]U6(^88k[injdXd^Atu`C#&mGj
^5r!4o`0[l@>v3@Q}sauS"(4_1~B;pB4R+(@wLs:
eySc0nAdxhC&[8:5v-N&';case"bg":return'-ev@qaLp](q4kh>"8lQEkNB`|o,p^XL&@jOhdJE4MSk4{WKh~H"@n.89Q37IV-R%6pU0WkG
ov8,RAG`d9j@uj%s4v|t5l-n%sYs,?7bQ@8Rqv]mLl.S*#dvDsdG(H9A%n:vY^cM(/W4vUnb=A.](jAm.B]6`gspC)DZt2)>#wAI`kJMlyuh$8&1Z+[Ljy>5GTBmBsZvhR7dxcAi5X>F2tUM|]Oj;?[FVUQR76Aa>VFAFGVy!B{xYr`-^"|imvkF&(l2Z""Bz>6Uem?#NC!aBX[Nu-QugHRkl%^V$MlKnaCG:<sXT>!g.z&Ei<oT80)lgo}h7XG1CB4@kx4_=lpR.=y7c).xpb9v/pu!0BUhgr~D7P}%;M+]oK]x%GzG20$1;Os+G`?fs<6wMDI+Wl]UZYycD(tr%YkhIEY`{!tt[q>gy0($Y!E:G(dMjc%a"^+bb,mg:No<?M2KJY1-+MwY|13;><Q!WB+ahRsl@!^o1AAva;?(e;Y-b8Xv88~Bk>#Q1Ot$i13FUa4H,i_4!#vGhQ73C0k/
mu**jKh=yr7S$s5K;AJ,SKSMBkM&4ZUw_4)YQWNHi7$L0/X%P/_|`yMgx/=&AgAAO$;;k"9081"THg(^Tt8uv,wt0QTrud9he7;qDFg8*A?N[n/~UT?7(oeM;y9rHA*^sd
ooCudl4Fxg;2qTFL3:<M(8kb&d&`2#+[X(W,G!ntU(zUmTx<S@d)ujCjO)
M^&1wEYC@:(R3j*vA)>@,/rD7b_uBbEV0Z!R"*>`]2$d*cuY!@8S9aP~`kP9euo4<<so7aA#t0,bT-4$nwi9$TGz?r!dnCp,*J
frR11o,o[OZ(x-0lfbOa%Sib,l|qtak(U/4WlS.2"K?9D8=K_8yJy&4j
Xr@^WxbmInuV,d:Rd^$Kxl2NcZ7M!ZoaF#0m!g(=9xKQGhUgWa/e*~KQCBC
j5j9MxU=d_5/#21786;Z2="ocnAP_nZ;OMf=L(.>6VSf;+XnTU8]aOXYIW,qD{%wA^)BF6

Sw%(^0iCOV$8I.E?>Hv9(B$L-p<.1+(Z$fdn4HgG#_defuHi2(<o>t-ql{e$8q6[0F$F54jQK*t.7_D3@AlETB>cNXG%<~)QMZco)7a;=I)^]2;ge?O08,j#il3Dh!Ozx8"&oVGucn5&/20su#jq3vMIN1ds!:xo1ED4en@.hQ35tuDN7#Q_e-d}Gcd`D^hNQH.nKz5m^93WG*f:VI;1@lVh.u_=dey/S0P*/LTZ8R>_N*CC<0[wr~DD;_W2@]-4Q;E.YsF*<wNv,}%=3~h{u0:j,WWiGYX@,K.%H;G,t~he81KucJ$N+T:,6|<w@qR11?%JI|;:5@d<Crcb1etuPVG)<ba];D($jrdH&/BX:zoSi!Mic+4D_ub6^|Q5#ID4#N^04Lag.A?=5E=[]/^4&A,xY/Tw^n@yTfBFvF=^-`#)e4?;pofBj7tG03OQ!zmDD-$+<3DURj-|SM5D]COGmMv;/jTRX^&c(V9/x-<$/r*^<UNSO)m*eu;SGb+T8G)fBbkq&Kl1tbVR64jl:#*Mhnx68cVOq7jgSz;b;[4a,`A(<,LJUrA">-pDuO!`-&^<c
2h&_U=
QjDhlvC8h(6I?C$d$6QbqYj4aDT*7r5FXek$C`A
MDFz&RSmlZ7B1(ZQB:7H59OvcAX7;;ZAY9z>/6<dVX,:-T/t9SFpQB^N~
VQTvG(DuY?~q{:+XFaxD`d1;~&~s
-,-uQ$*tbJ6dz!BBo=dRoDymjo;bO][)xKcEyfw5Pqb`8e#dfG6Nbo>+oI^*!I*,cf.@s8oXT2>I.0+[d{ki__.Y.IRCqi6E&PZXdl9g;HTp#/L5_tc4<{_m4!8&R
CMX}HtG+9D-
,c1MDLd<L87aL9i-HKm-89IqYf)Nx{5|Qw8O0p%|Ic#KJ]`3Zpcg+raQZ0r?_9pg:w0GhhZo%Sd;?&+.NSN01c/;xVJ=NxptV`<bE.)a1QT|Va68yV6{=NC#E.RT:U](3F@a0Q=4vQS]TOi]qt24gh?k2rLf*[>"&BQX1{0l?.^!Auulpb8DrN,2C!O#+40SRp_,g2m86@HI@Y^*^tO"`IawByf=$r1!M
bg$#Rv#iw4:P
br`]mj{4F!.Y5`lPB<ZfoMl=*xwbiCLTk$5<2T0((8}
6K
4,A0K-IY[YNZ.|bWmPr%k9[z!JdWD&*P^gfE,`&v
2bt"y+8
#[xT9I;IvqLCyCZT*M,H_1d;P*_^2fA7:I
(/EwsY2B;ER
jUa&!%#!xmyk$?1JdVZim.Dk]0WIyk"egF=G6tpf28_M=%2^,J3+(zD5-0!)H8kd>UAGQh;nMamZ6Y.wuF9([+IIX,SS(u[LA@%d<.n~]hE0MZ;r]Q&%tZ%5w"YmN>o_Ymm@hl%U<.BLM^Q>HF&<Iz8niDqX5oRl)%s(B
tFT)7}^>WHqq0yiZ/$;O)`1G`e8#C_-Ln#GvA(bVn&QYkkM
rXCZ%9M5+jss[oUq/g=O-`lqSWp$Xe;n5+N7L$CuqPyvCX/V8LRF3DQZ@qd
wRV,9F+iPbc~;Y2rOkDHw.RwKF
g?,?b?m(R1

*1wyB-"
MU^C493ASU6IfZ@ZWh`62Cgq$S}_zxcZLS/XqC$)o-xG[+B_Iigu?ravBVgTvnw!w:z4Hu@gEPEClpW]d6j,MG)gF;O%ZU~l;KM3?MR2bS1Z8@22!+1c];U*ci[LS40M;ukdbSHS^-!<Z/k+Iu,NZBCR>k<fpf|205ynpF(oB#L[Z$#lDbMylXa#4azv{xdn&[Pj(i}c!C=j=<O`]=;?IChP6Wg@qdgxjAip>^z9b,B&&7#M2dO-?T]Pj2O2WFS<T+63z#g6r6zQS:&y-Ke-`PqiU-J&E@:Rs0w2,)xuUT%c|Jr,2Kh=oGEEeii3fGD_=@{Nn-^iuhDq@;RuNG!cQU)M
CwF?rM]28w^/F_&!C,[Xl22a1N*r#lCda:IprU2iG{.G&l*:r-i36fHk?fWN6ZJh:<s/[|FCf@$F#k5[XkD?F>L6?$WA74=rQigwqj-_%0r
t]Z5CG#/pSE;jiR0=e^epK=V9:#7!#9^Z(otK[7j7A[0[v.B;[dzU=!lJJ6d#x/KFg3L&{*oDj(;Px3h$/<X/.bq.yR3]LSYZ$mNcYFIURa!U?[%jc=#ID&_k@!Uss]]Ttwlr;mICPg:6xT%bctGr5Z]
yv/37i+em
;1R6=/C("o^9e]:5,1b"dKF6Ue"I_wJ0:MlR9WvB!/s7wDK.2Cf?SWg:o6yOoLs]Z+aF$PB
DVl*.G"gIF)e>-^5qR[E79VC:Ima47)s^=|OR8<V45-%o.#bUacDYSRZADmna4bd~,R4=dl2X3|l8dPei+F?kHzX&glEK)Akpv^R
lr7Uv(`XI~/YN,49;94k^o
2)t9t01gC^7?2<`u.WqVg3A6
XJY)R_,[2*/
LFeibj.EC?v-?}U"2Zi=nS-8Er2|wiJ&VGsB#*t^:]pDbET*R)2:CZ!n248Uab/06f)04A$%R/w;mw^uZ?`UAs.(Q/,|Ju#Jx+XE706V7w6gY#,];aJSj"G^S-P6eD+XAmMff1=5/^q4q|OTJT*^Ww9cWSpToATgwSV[`vNn,xp(x?P?`|bVs:JPg&Q
12mDP_:wS?lKlcbcA$lM=_,e%)9DJ{*:Srr+@S@Br-+}d"Ala&u?J4Z9^ttG>g
)#S&3@zS^/Niqvi8-&FZxhbhoP?V=;WnY_.F;5PqCHM3)lR2~sWZcI
Eer]qV4_u6v821
kGFB:h~R6pIO7gxy+A;@Ya6l!Fnul[CmL%PYQvW(2l69?:Q-r+7W|qeTcf06qAG%d@c_aJGnn`f#9dyeet#7#^NDnNvt3d6J|D"<s$H3CI5ER1J`QtSXat#nr_8!mA1QfW
At=I(>pk;&C6M
Rk*>uY?l5h`@WUXfJ0^+9$ca$b&U[F$RdKuaV,0^;;sOr:U#L:]|LRZx$4k]r3Z`vkkffLuijQw4:Ok@qmhQlr)^Rex!uFd(';case"el":return'.h_Kjalp])R4omo&zs5N1._"X;GQTOh-2"~NTu_Fw9PT9V^731P)&9g*hi9l~2V
T>ZQ&h;h_wj?5rimYw>
?E4o;#%@P6@bWJT`BXr9Emzm/spR=F]K-JvDgE+w;5ltO_hPZ@Sa$h.L<6|>3aU5(k"f4xQP^_d//CtDiiIFMDP<c4|j=`KV#eFwn?fw-Z]gDK9v9G<a,mBaLCXB9U:vM`1i*l)7|K_gmEY)6afD5D-p<>`sb9`RC;kXa
LlAmz^aZwa-6gm_K"VS"q:amcv}.jJ|<aXjdv&Ikhd|wU#U`HCS,)ZqTOKb+GbDSL,{7[1nw1tQAIaMwL^.1+p$R"M25})2g|aWgb[5NN>o9?i,eGdjs*$$I0t>#.K=e:3!9Ys?E]VucOl([K]K)Q-_BVOh2^DU%MVL^w0B7?@f`ND=_hjtBOUOJpvf%:h|-n7b!6f|K4aK]jo5mNmz,Jg"[F=.Ti07Gm^+PQml_M6{L%[8hO]xTo:#BrVh#m=)uIVL8=K{+Bs_e$
pE9r#kuqO?YI<h"tZnBYFRz4gE:>r)I0WXm8TQN63!TvaFz,]*5Hd5]edQ#x/GLW.Eex7V)NUa)jd,^0*+s)8h(ZC0k<>x?=6uRb6E8gtV=Ww
>1Fca+O-H$PN~<J0moS"-G7FOpe%$(]*8F_`Fi_?yK)Kd+"^%D_J)?TXg$%&Did%,Bk@&D^lJ+vJ>Umai]u,l^eHg=pb|X2[P*%mPoUDnVh9"R|%>XaLjB{>:Q]t`_w]
9dIfeh"K;Ib_R~bqOHe
ABT{,,xhujdw"@79[pY<Sb^rG"lC1|U2LtO@^2$&*Bo@P5BqA)@jlSq,rbx("P]c51L82!@4Y}PrDp;?IVY=R
-DL``~a`F.%Xrv$~U4^kL!@^<~(LU#SKQ4f#j_^jnV]8E@hEgAPs.F8FD&q_g}$h9q%MQ5#fpT0AyS=2z(cq2gne:5n|ghZSM"EuL}l^Kg[LYoH/Os&32ePpB&93NR)+Tf>C^|1M7(icKpM;4;n.=#&FP`9qt?^:[&3Yg;!1JZ.xN:1?o4c2mLg!l+
x;LkR$Oh6"miwm?MsK1OnF%qd2{hn!Wqg`H+)B7.A!;/+^4?_.pNaWl:yZyg6aMpgf`Q*U0M!EHq`r#:@rkO%9@spTwZk*Tf8OH)deh$Xl)_G[I)t_d@Lb^tR;~QV=]i_Yn,YQh!/ZP[n?n^*!}3yey?L/p^(j`yOW"AD2sV5Eqgf@6MqTrV~Qr/atB&82{-hn%9zBYh:G]v_u~Z2BJ[$_<y:b*S^i4;{
d=xQ|AaoY=W[]A
Vg%jWgSrxn.pD01/,3aApgDh8yf~!MB29YSZ
~8?GKd-xONNk&PL^//aR{Q&$"Wf,byYtku?L>Jmz!y4qcDtddg~%+^)0UgReyyIcB^2x_d?I{ohnp1Hab-67[B%"ytcVMy>q49ym:`f1Pu>`tpfJD[9`GQ3+}H8Y2,Bx!E^X!1IqU_|_UgM;+R`:K-ihJEGNOe6pCwi3;Z.lxj9#*t/A:ug-[j7K]X
l+ZKxUgC^NR<yAa!alb1KcO{Wb:".Bk=lr^ehJ#>eWM,mUWu>$q,(e%Qk5GiG66lI.3ajK&$.,Gzay&qa;,r<VqF$KWX?INNYD
6!x!Zgm3~h~UD9R3Xt+``Fc#7usO|"rU#PtA&`7.3f/6>ox%YGpqg/m-k83#mMA.8wkbB"-a<L$6WV6beMndiVh#tOKHFR{g|^)R8f]n^GCJ:$|kTNQ
f@Up<cB_"BNqq4QsK9X>v>?bqqP0JGh8:UvFz^YjO3i;Etrq0O0G^%D/(I.31Z3PnbOown)*E"-!tMv5zC_-r3P2}NL>|INz$=RRh1h>-oEArxT%2Y;5jr`nmcv2)%)jUushnH~1*h;_j/m/5x)Zd
e<k7_)"]P5j=}6p7`H^H$h@:+o*#VdA$[-EW99r<wIwtHXc#5!RJLp_M+BuC^jPGyNCEp&t;vO2"v*zXD$6/-M#X|6c.P;]+*>`aLS%LiJYV%nxI2`AOS(&
#nm)!T-"eFvWScrS68coVtWa-:s)|q5.
L}P38HR0O+:x]zbrAG+|@nZmOsMOd"aej@!DdbV+s(Wb>R4VPDDA!)A6Vy-uBz1EENx5=.XkCie3?
j^/lT?8=o]Nw9_=Fw3U+_d:$u0Wn*`PHS`oW5j!W:#Y7jY)5B|FJ&yl&OvKDGbELc6WWk/tE-g3Qilq$r<JV<%RscQZt_VnGFO>b8h6v<NLj6lpQ*2Hu
[7+HytTs9#<bu#.e>EoC(n^Y3l$l`YO;+>xT{YS10XWI1.Vnpi_eN$&?!Qg(K]R:YCLik3
?ebWl+dii^e&eXPBE|]sRF1mN"tI!<!/*&sW`><x8S@zRqF>*VM-([Ru4u3$[marPfn#"n*M>o-<H+>^7S,d^^Rm8|FXtxh.L2^:*~7&.an[*Z[Oq8C$d);la920?
!Kv|v7n^w_wfVw"lU[7vK]&4
CIz-?%[1$E|6(H"@bu1"
ngn^:q29I&+}F]2;nU(-j_nX_cTjIQ7U:UPra171)Q@Pr%LWc0f{_4$nBP_PX:A+k2BB`V$C]BY"9|noHi0n.GKJAd[Q33P#r;0463
wv~;:*bf!F_V(=ss
UZPMn%
o1f,|b
Yi]QH%8}fav_dOMjpte4`v-fT41aXsc?ewa3UGhz-Q#-"Ut8]P3Zv/KT_1EAP!9jK-(uj=Ui-l!t)ZgQa9p~[5A/jpKvv$g+gL$cL>U1.fOta7EwF7BSp:mq?o<rV~;]QI*nSG19.BX|)CM[e1-nyMAQ+Xkj9JTBS53JlL8e+IDifxgs.4Zr7*%FM-6qoKfoedrwI$wd(}sl.S)]JL<V5ok~tI>3S.ph%qSbQ(5ds^=0:nf3b"k-OLsb.J+.yNNiW-BDW>mAIag[F^5ee:1/N2=MOTMTaqof=t
zJIS@j=Tln3A61NrgdX2JUh
:_>Z5xh.tsP#>#j/lo{<0t?IS-&*&suKyp&W/5l<WnS1zfwdnhJsKDkqLPUg!41HF$*hi9rP)QT`K5_LlsUj>?n#gcMpzY{aEBML2BtSwirVWW:<GiC_`]q
DQ`4Fb$#fnZxQ!F2TV_*au(thm?XLz$9T^{3.rP,k3gJz6bP)?KR.Om9K[h/5F1J["cLV%$VSKWWR#Ax-`tl#%qaMZ2@a+e%"4q3h1/?yb^R;^P@Nst4#vh-C^@]L
$_Ji,0*0vYcBJsAxk*=S-YW4sP;/(b?CK(X;HZ]%{e?k6^a+-?N$WX/N%scMYle`j%UZQPJ+`YuYNt8U:TyqE`c]*Pm;dFJ?p)+X%oKOyV*My/AG-kZd25tS,69:0*%<rXg7<hZ9{`HwvR0FaZ]Uj:~521mIKq9A^Fr;?olZAwl;"EH(]MP<]Kj]m5aV,rI":i@mUZ^42itWmK0,RB?[o
V>y0XA1ADuCk+vG+dY8>[/J$,"U/B_F*toPPt]`i&DRNP<C9$xx-A@a,_(iIid-b=Tm*QV]U43wF=GSI
-,l/E^/8E,WwDxD9O
Blwbn^98rBoPjvnW*T"O/dJmy;h;@c+|WaJ9
Tp`%DGJw3f[jcGm6Spn$Uy]D_1n&9]lC#n5G;hT;zEPi0U.B=SGu3_5h0:&t7hrez%Bf|hIB%9]L}&3+9UK:+yTpQgb
9=m?dtJNM-|)LvK[)d~@lD*B#XU!q^JeQ.vf#DC-J*pR/EX]y1}x2ahaCfr#JenAf%Z4jENl^Dz_eyf0g_`8Y>3^AD(NMmZ+WqXxi3(,rx7AF,2NyMUH:+kQ]&UKvdk"(W/W8g}dirl+c-x21y]U`moL$bzwibhOtpLl.bdUSus_zisq=l3M^>
I$G_;Bc2*N*bx,jKmv/`YsGL,V_N%y_}LRF%DOppu]Rw<=B4tV)SrEK8:W;ZH21bhL5Cx2cSVnvcK,uL7~[.ld,#h2gD`Z>:@Cc6YHeWFl_316q22%?bq6t#1*krjU`2u[)w#+r(i<(1pbG-+sgytWOpY>j^z!PS2_E)pqF/9>I^_lmos*])slaP,+oU^DUAVeBRrI:g(zjLG+WW&&4kp^)*7|Ld$U0WjBe%`/,NVonjgHfx4[&*ddDy/Io_N)HoJ(D|Dx+*`*Z"H1X6sQ?+4UsK7G,NMV<*/*y^gK/<F+Z}2%<)RsEr_T3pV;6ca@6W9EHzq)Ln5>>.S@2ayA!91pj7={OO6^ChX8B(LuxWPjO!iqU"L^+TxZSXeeROM6U"6`^#DFTaz#({:e9PyZ#^%VDhJ42=!$jY4M.,D0#{,6-UCb="2?iG)l;Vi0SUl:gx:<DI`q.+^6x)_&14ai6s,Uj)K
Vi
.K,`9;OF|
j(EWP?%_IGYBtLCroMU/%v-*fy:*P!e>G$R>{c{YG+>_>r]MmjC*Q/tBw,UURq>!cUPV?H=Jv/pWPiC0sU[a=E]2h6;m$]F:h0bMRUF6G^@e"/B@>5/*bLfXx`Rcpl$B6EqEc,VxXh9s|)_(?:ZY=gEd_</@!wFN&';case"ru":return'(evG&aMD9*7s
VR!)HNN1.w^E0@Ryg"cu#sl&:~3F?;ft(6NJ>*Wu!qPsPYIGeBbI)q"GW8H]6!M.ren@LLjR^Cd.+fe>c!Y~@+c
MZ*$bF`Qh1>1x#r(@&pA@Yd%F0jO9yYfU;
.n[_a2!:4L8>rnpmLsIc~G7jN@r_D(vyw0OA#3I5}H9L15}GZET%2+?Y<KEP6g}lEY|W?UrG5qDSMg[,{#"B}T6,jLK3L]^oR0l1BPy@3C2ptj,32/
"}GP??,YLltTvCNc
swoR/`?iaP<lI]afR0z7$8b`W4W,Zcb!=Q4Bppgt?vt,i3TP]sG`ZvnSl
7u+_3n[4Q"J/`"iOK#}:oo7OV;JK5p(AXy.O2u2>u*YTv0)k/nJx5(wB@Hy+Rl{]?fRc19<X[`C8Utj
{d9OuI$VX1Cmeii0BpJ3r=DRG$i)jl`,%XceK^}UFWi"0@Q7Y<0VPOPd*=XN,IH574<sR73P&Mg=[8X,e#2>)Qa7l5eAdXGMh]KMgATaeQ)gg/c6"$"I6&)Z^ikIx=a*lKD;IE)E[/]dCN[-,WqtKWR6H#.DQgr%C[S##!d=~[j5."#8,aD6|RF*4gPogs#n<v[+=?6#]8<Q&t-o7b[k*tS0(X,Cf$_@owW[34gUEZ;]8%VWPDis+
,SM@:EeQ%_4%%"I,4"{D&GF$`l=`oVf[
*9XPuHUL]V.plaFPhL@t&Y0{AFuJ(-^]B-JCq2#4hF_TVb%Vg/7$I<nWRncf5M0u&a-~s5[xIKA4-}K)?
f0RF>a>Illma(Zh_OEdfGGV?T|pTNbAo,qY2)cN}/ZhZr<3yFWz!yPDliO0j(x1sNKd4r*[$HknES|V3Z,l>q@lZ[`P0..Q$Se3i4pW)=nY;uYs1J{T_/wP$Goac>(?s9
MJ8!*5^6w[6D0:!cCpG&pG-mGpyEJt7_&*Zt@]+?SXD2j.M0o
bi*@wKZ8vv8Zu8cEV+N+YHUC7p.5NR=Wn}=eKHAR8"gY.<6v(?IeQ3*lv?fqHeC@ax
!-qv#PliIsstL76Q
msZEH$X_@MRGC<y`+<=uw_0,e"[c`BX%]W-6MDetLgv##dbV
x5+<j%R.EVb.SeN<$99,i3e@~8_%p#aL`^jf_+=qE<{_lBEe@/_m
)l7q#ZB9=38]2p:8<_)NSY??HeG+@8$il81.@!7R2F$Mi4"n(dm`<(DY!M8.08Nd(FDM>:X<_K^sRPW)DnP_q:UZ<f3}M{d2On#`(bL|c2wpjBl-Q%DouE^
4Obmd^uzk?szZ$7^Vb*..!@7fkaBYt[_B@Q{mPyP,r/O2kP@$2PBS}?n9cuFZ`Vp4Kc-?#a^5xUQGYqb(`LI)5CV+=5-^BI{s@I?3?-z;gq%2ZC1&b>.gS%pox2j2|WR<~CGI:,90m*Cj*Huaa*k=7,cS.%HI`:#(vojeh#I(uxr`:ckxtD-%-EQ"I;B4r&As.h^[qOs0nW[5=u3+Gz#QNvEk`i^RyKqRqB>y!M,N2(eg{?$;o[.po]FJ;oW1m
b9`VS@te+sFu0opAjltPF&6uc09JF,8+W*X!`UW%#m]Qk[:ihOr
{^IH,/RSA]VQ!3CF#97bjvV0pWF^jw.aioif/UZxyKQmz
S@A^A7IYwV0cAd/Wn#Zd%[@"n!BU"".1f6`oLhj*rxiq+:e`HTBy;8zZPkIqW3ix0.@&c98K)mR0zbm6;-0npOUg%$y;pH4`UU4G?^h*Oi~bHpo=}QqW?!{*uZ2v#0x]g<1bId
WG4-FuG;BV1DRE-5M.`e@(I"KOUfYz)ft.F?9+O<f148#.<Xs0un,Ll<v%j5rZXh7m70$#C,jdYntWroj4,F-k*
U4L%l&JQIWa~FP($hS"_FF0MQYmB2cW^Z$1
%ilf#m40ak&"TGCyZh:owV,=vSmedXm!J~SgVrHnvi&e2kKH?ceV*^b#^yZ5Lod%m}#w^=e[Ue]]rlK_@fBcEwxLz(?(uPB=A{pSG&T8!m_8F2!
:O"ouW6{U`EkL@QIG;eo62@n6;ER@EYK=dXp(dH,,sID+wFm^#HUk+)?xAR(tU/xx4WwlWe#R_O/VP$78Q@~XFqa2;;o.l`aXcdQ-2&?5J],EoKI=1EnY3QVT*O80+upY<J_DyaxTlnk[qpQ9?&*CG6;6L
z0k9y.%AU0
*i#(td9XcGf!$y<AlV;;:HTK]]
~N
u81&agu*VXOark8@2GKj?a+J
&tvpx([6dqSBq7ZU7X]*&lnTJl-&6Pa(nqS??ugOWaTG$K/kGaa+>)ju61J!~K`(G+.q_Se*/g2lG2<Z?pQZRP
i$2;UO!($la}ldL*!;C-FAq&;Rt_1K:-<1eP9IhDI":mbAt^/6)lK*"+ER
<STPdN6[G)*UfBH5S9sXcXox0ui_O>Q`!q$p179sC@Ec[[if0PmX9BvO3dLw+3+Cc_z,pRTpO[2R"stijB2*!YUq&YxQD;04W0TbV
QAIm<<"M%yD)M-xfw^+Ty$oF=<WshUo1tN5:^/-Z{n4=}k2<D>VU)4QC)Pd^K=-=h,~dnZZZ;EK[q+Cl}t])A]f6K2eOLJ|nsR%/-@zErB4@l$Ro1BH(@iDUH"m#o#G,1
G&,rJS3l7rC&GWGbG8H`J4cfQK`T%Cj[O_MIriWXjU_&CCbQr]X&euhq_`6#%VTqypbI/ghRC_i&t4Fs2pxgZKwV1[<g7U
vmxO(|t3C"Z&*hXAs2OMHkuC,Y=}n`)?yCJwU+Lgr@l*
0r0unO*M>*W3B/zXktQ=?(4/ERtsoHM*4R1E^<t5qQt8IhZjU:;-`?V1Fy
vU%CCY$zQ:FxvLf-737X2G]ge@u}2}TVO&"Hn2f@[l>GxSrk>UeUdFyEw7u|%cRgH1Dk/gyD:C^;4DHPODS(d6A@B"XMFz#5x]#lWo2?#?TBgBGgE-,F_<HkI7AArGh$RTT,A4Tx%[k6St%z(s==TpePe/X{S:h;,}F:UniVb}tLAx9SB/1/@~WbtR3V][3#T
g.Fd*B1L9<7Jj.g#fyGtq)=yo{jR[WVcW5/R9EEsO>cHN.5bfmO4r
y;-F7qbSHIGC`e
CRC?y?Hy/0nKq/qnAg7ddv5+*6_#|Mf#WAv;/f5T.82RyyND0SEpR,SY/@So<"uVIwR$cZtdTtL[$Fz,d#Ye@$:Z`N!`;PGEHCo_D]-A#L)[Wh&eFsyT5ScM]m#x#gGseQ[BQwE3#J]&@@"P4Rl=~JP=;%+`KgTPzVd.eG!F:Z{%y@t916Yv;<[k2ib$Z[:/_g7Chq@N@tsw0h^v<NYD2,DD*c?Dee=kM)+1?#8WH=eg6dM.2Usk2Rga,@nr}<?9h7OFI@$jmZyjuhz0y7R40=l[;rJNv&&4BYr.XjSKZs&juH$#^Vt!(loIAEYKI4Uo?PHu=#RnR*B:qZTfye.8+4PmNC5Jg1BGEhd.*sAC;20s!eg=?&{V$PW`b;]
iM+@)M%w&vz4Q&Tyd_}8_t2"z".t2g.=kN<U{74T)nE%QeCt*j(VOw+]v/CJ4
s7hq"kt+p0SF6S9=654r~uI*7hCG<o@Sn_?$c%3qFF7`UYvbej;C4GvelM],H8;T.u/TOrSNQLt1#<}$06+XLBJ*fe&"gsRvc
Vf`%`m#hF6TM8Zea&LDA`?lv%o1hS9n.T7ittj2Q~30bxW-qn
4LwbGrUtFD/]TU}S"Ix>LyD)ynIGAaa$WY~E`idqxy/fX.ifE`mtC6%,>R~K*gN
qPi`fW=X9tNl8%t,9EyX+oNP,LzI4CueH*GIbifT_G,2@LRi4ISntARH?fU)H1qwo<^ncBdS.v]qP=jK#DOiH[(
,rD1Tmbu*6N8?M5/n.=$J(fJ96vJ7Z`:Wje
VEyz#y#OI)Juu(e9_?`9ICFw+c#&8ngg4Tw7r_e0JiWYVr*&{.6*]2;G<XJ+7qB%fmW>g=`@iY~+jeZ1zg(6/_wt>,QeHD6u*j=kY;Xu[&/:&L+!$pQ>mR?-hX*w7IlkVuag[;YAxUcX`mD>ZBV.xy>SubIBB&JP2vg@vD^mzHIaNe1^U8U,!$V+2W(Zq%,4WL+<zha,~[NU*Yr/+9sG9tmJ$+r1l`hk_iscSx9uz^#`NZyKy$n>"KF1|v4f0U%5Q)bJIl8ov?Y,07_),_fD#Izr}a^E5?fZuA<j8mlC_kdNPW<EhU3)5X|1+E%:4$s[cw|qYWnlYCSJ@oWbc>0Cki|usARwKryefT&jp[8=25$5}R1AOb
lOqVNhD2F_m:se?@!@`Ga(H6xmSdr/GY8zC`@^fiA)PFLA-}v,x2l>=4HQ5D,(E8ZFs:__oXF#AyL^7*Kk@Vd.*-_}I!53Z&#O,0t|;$.xIC@d0c$sLe!
qLiR^!
rx4q?S|c6k(D{.<MAD2X8>_hKa`g`*A&oxWM3H#x>Ok6Qqv#(z(&n';case"sr":return'.c0@qaLZ;.C4khB#+NQa?PD7=drBnm`NU8-4rULixA@03(6`8*ID9:x4L%.PAx!hW]pvM]*JCW$ft!YJ0PRL7@&xCy.dqX+r4`;
7D-tW6>+8JFxj4[PtBm=llJK;K1.#
/CTq.^UAvY<7Ask_NAv<9
uJ
;u*!y3dpe#ylKgs4R8^eq%"jnkERk
%1w`^lUE7cJ<V}V;Q>DcK[5GoTiZ]2#2`wgI??^aP~#ecE%C=;i!^x!/7Q]kwFXt4:PzF@+;]T3#S0M)/z42&{C-@4`8FkWH
,/XV:3k7`KjtpBS&"`
Nlbf5S.m.
5@B3I+Tp],w%+mc=;{wLX]7EN=oKjf0UX41.i#=$0^=VR78:O{X3oQ3-Ct3d24>9ggdj7Z^mhQ6qh=mlafuOz$xdhVOh"vX@a_FYd@WA<IiOC"=i_g)%uwop,e9m^vZ2XfP</0O#okr<;hc//_Gt:3uY#fN)JdXW:/>0XN9+uM(~]sk9?sYvT
F*P+1mgmm+p#tVh7XR^S5a
ToHxiV@3eSW?Ff6d}efM]Bz/P#dOg`A9Y8+p_D9ceL3Pr8|C]x+$-Q2YIu;!b35P01GB&Ijc"Z}F#$==DCN^:=.FEIg1/#@y<?-;kNFT!h4
93!%cY*m*#!XJ_HH+T(JlDXs!VrlG9$8F5nc6j,9r&Z7v@8elNS]Fns,HqPkbrSVL&9_yWJ^AZ}tz=Wy(?8uA,!1CtT@xLr`$6h6gXkHpRD6"vFU2U,x$8"s><u<8
i1=bb4Ml2$X;jfZ:(RB0:WL"/$M!DH|`!YGF:$Cr3)bqm,nk<?YA]S#+T?H#2t|8EdBO30u`)8xmTy2[~wXZgpp`4,MT[u=Z>8xv+QGBkA
P:X6OJa1y=HN4x(e=?8p[yrrdY>N7XiEPlU"m|]zvlM2t1b~*xT+)v@2
=dP@vk?9]e*^%u04m#t-Ji6"UxtkaDn-CkOCE$Ax&evMPfRL`yB@89~7"u_SMBCcE_xd:&T9dY
SJ8wu8vk<1ySvs/>?,/3u/Mi&u5)#QbtHD5d8.1-qb[nL^J?M[G~%&8XU;;7!0j)199{21OIT]eqw
LT#fSZJihSfvSo
6F=k!7$nx)%judN6Eo3t%tEn{/wPYd}$05!r
hJnfMs`wVsL{b0omLLBo9g@!Y=-dHqhzWvoHGc/)]
S9XWZw`J_7_T>m7WRe.J8
9M^-oYi%23Y?Gh""M/KR
ho2VpgV-!yI@54:1-K7*3PI(-,y1qB0Pob!O!f>sh8J!|,h<KOJ_IV:F"0X^tQz6b?clEG]kQ2g>=UNE`0!%lnE%+cXM(>Qq3amK=Qd<`Wu3Bil2mGuWb]+CA)5(_f2`<,:P[EQe[kZkqO}^Frc>#Gtt[6qT45*v3WXy:IIW9n*3Ke[4J-e8B,=e
0fQ=3#R},JeRQV>h-xux%y+RB0l^G]0y>s
ci6&,$%/">/vkKzMK*x]rV?I-f]/{1c_
fE(tfAxmN>"Lcx9X6sxgP[pK#K&"?^L4sJ.>ATVOdE1uVaaUb%Kk*-OV%&V<0M28%h&T[)hjS"HLSoT$jX<A5/qoIfCn.Fc6uY#L
jUDceV~*O?f@+JdbKv_,
nGeA*>qDz$I5T:c|qLP=.ZAc[Xrya39])f?LtWfTz(b6I
j.<DuJ9iA0agK&]@jz[wA/!
9q$V+dG<Wi4qpGj_xG77J,rP]p
D4<:Jp?47g7GC9gU5!TI+#$KoPkK%y<8u3R<)V}pjRO4&dKap
{M&-",(SS=d`76G+^UCDxn-<SjrH|t$S|iOAFd8%J+V?p=AG22S&8Df_

b^":wwruO7lBX5s!F$HA3j_,,,"0[N<xKvY`-fMBoj?+uY5=3Qq7}lX*!l+Pv8X3xTzU?U~%KeA;u:H)`>VG3
vGR&OMYu(0/2X2=jiy`@`Ra+$BFlRCoSQ.Of`>%e+!G&C!~Dp`/]*"tW?u`2)8_4@B")SXy;6ahj3BJe%mBqfW-C@fm@7jUK=I#T:QeERv{=i`+?9^Xbf;S>Dl]h4JT+b`M^0&u8>k+Fs3wbxb+^B0k0=c"vhbdKO6SKTm,aR)=kZEs#~cxgo>mC94$N"a+OJ3j409Ej#GcHnZ0
^@Rg*^HK!
HsQP[4MKfypR*9YusWKlf$#XS*LL@sfkI3k5T89<Mc:SqH>lanMG?pvAo1M[O322N5/NLKkVokQFFkTj5T<?"T`"W5r3%(Yk6Pl2G<ID)fUg=iG>!SpfT)XI%S/)Em;^mW&pcT)^MX&G
l~_c*[byv:"=hgcC`!aH7w?WC7=H58JRYxsG""
jxO`tO(BAp]Du;"0aM34cGDGeIij+EMW]My$F;`cmYYW{8?0a,e0tA=kzITmkUv?<y+v;[;rpFamkZ-;M%rHOWO1U74<K
RqyOJwm
Z^g@QfJb#fC9jpz%Tg`ItB3Ow[1lw#.>F$iS@xXE0He;;yxP5`}4q,2/[>_+y
(4>kwX@Z3sv5RZ!1P,;MU]@xTxG4Iv}m}p_^1%?<xXQ=(48h(@m,dMOqTY^mH,cy0]
S>[58Q
}Z/1,9)A]v3.xSxY47b.y@C6C986q:,Vjx.]~3Q=okZ8g]fO$E#H9.qN"D41xha7LG,$iQTq}<KPQcQu+kag
+gXW2+?)^&DiZDH7G>qGs,=mgn].]`-<+KM#E)
)()lvU1R^u<sQN)8_e-hnZ@B<3nha3u&ckEe&$5=pO?(7MQa-7_DYNx#r4?%tpvB-v2T.Z)N;$_YD%
FP:tXa-f8*j2@V+n?TkU]%-wq*J*q-+f,V$4E:-ibOAO.qqJR+]10r1feVIRIS^C64_1f3*:F8RO5ZG9r<J?,3lY3rJ"%gb<uW#uxHVYkmf`9@;D6
qz+~.>sO+[+=n7f!SNES.YB+[ocqD:hCHVQjY9b8E8RJdoG#eFtWv`+[?F(#N?NKq#hNukk+qAl+J;k^m!]:,=H
=~,hgZ1ZTb$U`R:`+]6K4AS-b!pU!jy;k#0jp7&BA
c5.,yepqv6*=j%+5:lpit?KyhzDTGjNMAsX9yEQ64}1>kTR?$TIgD6R.%b-Q8;A[XRo"vPoXD,ji8Km2*E&+qZMLh"e9MZUr@aqSJ$9sCygg_.62KSa%4iJ8W]:bS9R+C]
)0@T)fm![)H]JtZp58:0jw/6i+eEa(%/F0HVRbFR7vWS+F^c[r93ny5:mq("nv!.=o8/bi]0bvD@{/4dY4G5|%kl}JY>|Cz<PNMFhMz..VXsP=V77f%=~e3K05LD<uKk@r%_vL:y
d[&X?V;lYgQe*$p0f}KiCIB7o+=J07(!WbqGaGq}`{sI;+r~5R/g;q@ceJ&vq-0(SnPA!eu~&FZ$2t[W1"R;;[hvVsef0qfFK{;ONELxQrey<Zh.][Jq)}5lW]X#gbi<<V.x#Mo6>t6lLR1UCuV/ZQ+
D4wAfm."uZFqL!>muV1|#Gm^p$@G#cHDAFZA?,n?]i0OTJ+RnW<k3[0v6p3kue5NaWeI0y+)!/>yyj5Po@bovi3:`oL[s]wTZ@7a;`_[%H1Lr9G,)#g]e:*44(iB+<9H2HEbIlg<2/))c*:_$T7t)$eiP/0[sBwo3cr"ETWv"orn6a%f>
/E1666Rx"N`Eg65Z3Mq{OK]he1#KaB0nc1MVk%:Q6jS
BV7XqdBg%Up|I"GS=dNnh.^@yv.>U{/>b2Gf%X<.PQSC
v8Iy#gwT>@d8*T#Ut_M+cWD:KH7(}a4(sp8=.iF?OQ]J,kh5?BH_r9u7AsZTWiS0(e(AGe]5Vcc(1o(D0Y$a
uR$avDAZN4[Zyq1sn?0~39Eg6:dBu)1>aIU5,BfE,I^:I(Q)v]k(Zj!zPJe1T5:P>t%(>IMZ%"8xs:D>`)mgf
0BkHD=%<^2ZLWU&>v`&9=~C]SRE0xK3c-J)VS.9Ht++/_UdvlEZDOFtdobAl1-h7Y1UvLK=bBq->IHJw
^W{&PpRgSUA`d_f6#x5$]sWSs0k@}uuR?nC0W/x_,7o#W1P^:fMSvL;ge4|`Xv)c8xeN&';case"uk":return'!ev@if{p=?S)nh>]i;pCN?}Vg`uEh2Qd/",?+Y<%mX(!k%h!y;^3kJ]S[Pl"07E1MC#(STG5z_s+=.zqadjf5v{7RyVM9^7
]6D,MmOK(HbhLb9`D7!3"lnA>`hn;Vtu..9/6_`q8l2lCwdW>Vp`AV!/oGrBk;phxEV5WM|*1Ip>i.jB3wlAz3bo]^Rip4Ndtx6[SBBU9D#h./shLL5q7hmkNbMSAOV`%b#y"0zE%VYuPJPDMpLdU
x*)86r^R27r?XFWw_<6A]iNOx94:}Qv1}e6i/UZXa9K,1]eor;=K:*7SW8TqeA-z$YY>-aTsv413RB`xa4w#
]dh5cO@^BuCl(NO32"[3P&Uhox_9w8yf3gx*>(XfuU7um9;rw`9|86,]Atbvp0D6FKsG`4mzdrLW#yu2_JG!a"7wq7:9Z%"H.ghS55o`pV4ZfV.8Hr;sY}WoYTx)c.g|!-]R`,a4=BVlD.F.Lei]-`I
`8M4VpL<JQKW-Kxh"/C^3f@Z0#5
/bplL!"6W7hYH/-C8TlQl`h<uK"V"s[Dn|(MT
0WqQ[Q&E)W2p,Q7B+S_M]b2i2N^+#828Ws36uPoB(__Hat6<n&c!3p>e!D*wZS"MGrbmoWI_#HckvgK[G3riM<6_czr59k>Mn^ic(|YZ6x[j8LT:dL0Bs[7>,)IOQ&H[ee1(R>.p`%LN[=f:TbQNf-<GA{Le<7"w)Q4dLM3]!uVYgvdD6oJik8URI=u:e@d(DH>o
0%<-8tg9}0]<:B)&?$^SVlFMfROV4xc-2n#R/5HOZpV]{[7wK%5&PJ.728f)lV./V?S3Y,j-EScr.lvRV73sU&;B85n&R:,%k4:$MclJekFd$VS0`UA!aUvjs,9N{LG%~1G4Md!w_g%"gQWv!Db^#(pZ6){n&eTk*4J^gcX%dmo?00+7&9M!@W*wvv|8,lwZ!u!AX&4+#Hd&+e4cim&K)%[N?<16O.@dMb0b7,{R.-F<@Xxbh_hdJOdS6.r#mQ"5tZYQV$0>+8|c!GBGZye6Hu@X4"TZ96P$Y#lCE96%w=AQhbG8NR_RrY1B~CW)s^bM?d=?1_s1hF4
h"$p}%:d),be:+Zw;Wx3giYJx:1(5$Z)Y]kx!sbo]:_hJ[CM7d*C./N-M:c@zUy[^^Q$4?</I)RA7,xwRCR%i?_N^Z-NEK1:HsJHT#fHe1z,]pcw9ahJ(inV?AD&f;ij_].,C2gI)YX9j.$&"$jqRr9@M
s-S=[<J_9L*YF-zCx-$Ke3a<=
6WcHap#C![u[!R:g?iy8~
{8ev7I0Os2i#HIx%=x~R(e_vFAHcqu@sU@n?jEVhf?mNpo=j@nML.6.y.]StXleTNni[ZjZF1?4txtyh+mvXb])P}8<`G/oPlrg[y%<QOL8-v)B8kITl(]~cx2#E+dW>)c>w^<}x}"gI9c+jX"BP&PqN3FOp/Zw[G+E[e(BA@)pO*7jT2A+>,4qun
)=p9X]9erRarcI6QtAqu]9|^>g!wB<)C=ULcEQ.KZI0[SJpwG7weZ"%?mv:O
:~A?9uJksj%g?L?[$lXB>;
F8;"V:3XE14[Mz#!/G!O)ZO8%cSJTo2E[i]I[r;&2)NRp4y;X^Q?z8~7{7F3#GY!^G2D,FGfRo=IC!Nm8NFQl-&ad]/.764lWE,@^){#0twhT6?El8R(B0SE{
(,IcvU%^[IU^$-07A:zN7P5b%#o;efV"HRC`5o(54EJn$Kt^40YSgvEkLB|IAu^?No"h.x^YXf$EEwMl&(LlGjMEHP,:jSRSof)IK$aOVsQ%-(,$2e_Z^"
;0P7vrU^ZYGqZOksRFx)?kuV,@VKQ65<C2(r?|QFd$dKZ-bIq6@?O/SVIk,v);FqMlMJn+yo)(nZf;$|vC>)QEpvU,c@p
Iz/2bcDpF_H{T7+c-t)x-/UM=}@X[/((wpLs8*+bG{<i9@%,1TQo<#q(XHf0h-c;5}b%)kkw7RM*42Ek05K/:x8`1w$g:e@h>ZT3d;2?HI(0Y,XYe"y{V0`29LR?[yu)@QJaVZG~KkVHbAj=V|I#F>>_V~Z"V#Wf"Nq2vT7LFzQR"WenMF
i@fqTBe]S?!GJLK4Z2dE0*)p1@i0P-uH1AjVUoRL8]E2p!QxdX|xvRUK-s0)V0~o.
6@;;
`@:+TO!~RB?O;PBf%G;I3ff7.9aLe%/<SYp;q>5kZ4NMM:EE!smh8s7%;$CoWw;oZJ_B1vUCv?.r>$v{"Ow<Q,@n4lAgRPY"6C4dxte#1+A!89D8#3-(B<!g$K[+MOc9_;#QA|V7S3VW2,y3HTD.b]_.e[`d:xl`&41q${Fr$u]5CBadIaiS$.8
WaO8l^mdqXGY2)V+f_+s*:Au*./Q@)t%YPRGFp+9WEYy[z;{6I@,=UNPCEb6/DO%-wG`^{Np2m(@<UeAkI87O%`fYR5RHzN*yN9be#734[A)/}(3_2<):`^[^,[fAtNCB6`?yM1d/>,"kc>4NEh5xgL}w[kLhf,}gA7r)dsfyi?
wfD:oZ^I!R#:y-B@:e#W3g[:>:YLB;%<A6Gd7>
Dd6cMtCVO6x+IAqKy1f(4HV&B`7FAe)
Y5^(Fp~ES4YjiMfpcjL/#Vg1T:lkQ7UTgVL+{hk#KEc3K]TX(vdwI(`q=Nv[)_Dsc]olew75`+7Z?.{InbV]`k6^dX;W1j{r5aW@QH@d>P;0F1}A&Z(1ix!A"$j!+HF`mMd,&@5!PTQxNixDI^vpf(!lLE&$CZ
ow.!4mnX3Pe?K1k;wj1cwn^O!)@I:dq2+!*{.Y05
.rG]1Vwg*$d<(J}RSLPIT:XI";76?`Bfyda!wB*K_4#!tIo0qbbH8x1ri^57iH#24#w
xH~
Z`)g6!A!|iqKKTJo/B4!ff$r$ZN5?nuBBQ+9uDjD7`Qg(Nx=~T_-q%9U-=w>A@0U(5mP;*g+IJEa^jup}AgT&l.gP)89n"{wE`D</^zlEnx0Nni0$x<+L)aW,+-q3^lRgO7eJF9[#7Vk)3B)_X8?p&RQ{_rE*JNtw7%By_BXcOv/07[@)BMJ)iiQq"?qeLVLU=uy<dA0pfPIsdQA+;KWy<BZZ!2J5`FR>wyya*x$]=e-dbPp74Y5@D3?Pq>:6q=X5f4noC(2&N0JqfPJ|T^80`_jH)
%gL"Y!sFqF^BSwZE!vT;PZ*:[VqrXh<Lwe;&eaCp?^Io#We6u`@ryAQ5JQ,SKrTfQj7WrM2(mT]LRAE0<.t$0$Q8$7+|Z,8bhNBp<,XeAV6lE<$I;VBDnW/@Efdr.H3)995}:F?chkGCFQC&DSh!u{(O"=vRDtjrii9a[K4*Wi$Bwll0%|Z3^EWOTsGMG9RTTA#|?S%yX1s1x%x[YZK2(VhOQ~bvsRKCk
qN;
<W@EbDYH=#0?<<P"<~X|gHOaCo6W4lLU2QJ>Ef3T`AVMl?D4HksKxo-v"Y",ra@ZfSWkNmNL;hKWHiEg`aIVKpj}mZafNS>JTIssBv+^GuL+PWkf4>QSqLj,*7Ni!7X[:.@=D<V.4@^mo9l9=/b4HRWKm%xowKl94_n
;@dp_ctUg1d*/34,HqT=P(
uIu)3o~Tmn-,663W+_G@h0GPJ:5JqH>/)l9_&N"_NCC6!H2]:TEAKkxO,O;g}5U-|>~CvhBMNb7Fl[kw)>nm_e%p!6}CKHxh-J~L!G|$Q!@;FL`P6k4]J@}"!EHceA{2.K)A)b<yU_p?[@qq~SkD{bJj%_1[!D9y<NTVt0[+":f=_HCl?76NLAN<A-U*Sl{bz[0mmjYD/951!+kjWX"d>?{usl{oaqa+w_umEOT^gA:`Ig.6Ze*aW2P(`I(&hrn2^
JB"p

e8wK&q=+`?SlTg!.:!e4MAU&7g@H3,!`X`7]NE"m6NC7<a?uM.(Hq+(r.WT=cB%uXt&%4uy2]o!QIm)X,^y&[!MMpZF(E.H
Q.:*$`3yQt+j
&i&oHu7PgKAV_kZwy4Ld
hf-+c*h.C&w_}ckuFU46*EY=2]cg
a"&&rLvUCW=dZ
Fl@#+Hvwh@vVH)PfxO-xCZ3*csC3u24iyb?:`xvrf.yg`;`1r)&D<4Z_^zH=`h?dp*iP5NMzE&K!shEhm8b
JaBIwY`7$;<MVfVp1ouZ@t-AwQk3-#;6MBL
m(B*fjfRQTVM77,F]RD"F5KMV)/,mm$QOD`t%E/D=Jf(D)
>v#gmrI]@E"i3y,:8-RerLtJA>jHjsr!e$y`&5i7+S$ft#ZnaU,#3/pZrs1PF5|z#a7rRcx7a';case"he":return'-s`/W;zZ+&Hp.Q
7W0Zn9Ciq&J{gC%9xg-#g>QSNzVN9G?|9up;kZs8"[#z0e<}P7dMi^*x70^Lv,bD*M2&-
Y#c
A"/ZmP:,!T@.3%oXu?u#M6%}YYcci=&7hTR8?e,jOp=cg+K6n~BrjcutfY0aYUsANfO&4IwQL%oV`VI[ll>&gIb0oM+,F~#~UHl1(eu~`MmoHJ!CK3[y!Ia8%Q:sA3i,"W5tp:Iy<KLc#&"eO#QS,.exK~PRRMRI5UOSVmO!cNN:qE!kv#>$h7$:8[$HB{6>T?&;mwe)4}4}L&hJI*^NGUO1P*FMh$YsEUn69_t5IBf,tBtjB9SfZ5.JD9W+*EeXN<up6+?DQ/ESUu@b-mV!Bl-AiK/"SZ.&i*O;=MM.KW0s+@u7xxb"y}#]*;,qE*6
+*.mLaP68S[rRK1`7H#[C;W*$:t@VL$^FQ)VGcsCF(Dqqs#=uYI+%NpFpo<`uPbf_.`-`DJs=)+C*KK%:
V{s=Gcu|$TW72d5Q]_#?MPO)bBBX*sV!FG2PihT"`"LaWbcOe)
i@^.1e*aF<#b8otZnP)8|
oG,Cgz)DkYpl+gn6^WnjzT4y7b,7}5>1|UK<rXP>WE9H28VpVrp=%.L<GGv6e>y!P*[4GwHU@h<TcGt%b>7<^S!Be^iM#9/q]>^U8E$T7.2R;x;6&m?aaX9Gu)k+fS)i!!VgmH2U~%%n"[1"0&q:-i^nMS4YiG]K]${mWd)WqRK12Y+:o9SMaBQ7M)BD-!ygIs%Xqhg<u#ZKW=m@(wg:
L6)1NZ6tML&F,E;>Tzufx{9OfYn"n~.%f!p$kv5@mbGa%7l8L]cO*vT?DP9U2m)=l1/E;QU?EDz(Pk/
Z@Q5]_&,z(#22W5aI4^g#bD)LJH&DEj[$/UmGI(I$~1^gG=b([>?jb4.AK$89br`yGORmFf@2H+M0.nHfP:Qz#bccYdM!U@XR<c4"04VO9rBF{fx,gw~VeGJZ
_>0@0k-;0"6F^(fR?W"0S+$xi2"9[__bkl2SXI+bnsp@nedpuXg
-<dC69cIkkSzP<
y;e6~G9URH&@d`EQJ0d;V*c$>&7/TLi)9&=u7d+`jq6YH$V`mhu"~!`uvUCpBsmdJR<S&esd=S,v!kp"m%+B@=So&m|Zgk="%fuHc_R83n#ZAM;Hutz@u/9Yu8=2sTQhB>XHU
_S~+{D)Se.#g=)ee|"0g)0IHv=O^~Gq`qQvF0]v$7U$sZ21FW4c*dUNf?bwbkW_Ta>__[+[I%tv">5v!tD8?.A^_B>~uL75Y}%tpw`Ma#:HU>#nlIZDDnb;&{(I5}Lwxw7BE<L6=>8`4K<p&7WW+W*^+csh]5ESW-""KT3?*X>kEB&w"l9`9mk0;+O)kG=}q
Is]b"rV_Li#,ah[8L9w9#^xP05_siW6OMxT,F_*6i2gF=ol]_FO!kd+X.|
%kPjP>y#+V"xxj;-q@9
QjR#&>RH]t{]&#in(dI6t,&4EC:kT/78A(1aq(g0R
*RkKP(mScWYlE6j.)=/>bIV6~iKdR0#*qb>p}3X#R4YS8E~T#*P69]H0sQD,&]?s_RuV/$|UC##?Tvd5[S8Md-9e[%ude?Z:d28FeuiE!`sfO#sLn,&^2w2hq"a67pQ@W
}xX($qj+zW;i13m]!:
fnwFwD>Ph>h>iQnK/,V>W8)9pvm(>IO^-MmwtE?&CX>T`?fB#|QYA"wSQRul<7[le"Fo5PUa?#SZFD0%[?pV&9<sLU,&]DO[O|W60=?Pmuf8nzY*dN8.ufCX>Zc8=o-P`LN6KH
*HDnN3y:KHzu@<`!Js@u7(lZs1`&1W9j"ufS/=|oz`dD$5DyuyzC0
tui,zsC[(_b!>?Qx1xf?eU,?NUWA-](!3bQ,w4J_/2.@F&yH5h&gvutczcHTZ4|ZD5c:it"0XSm_VW^]@c?jD`$b|;gQ@<Kh>#yev7"fN[AnllOy*Ukv?3c2Kt?sO3LX~>=tT2Fe$jebO`{&d7Y]>m^YgEf54m
[Kd
@EM!99%qIVpli,3d6U24A,5Nmi@xJyMXhQKT^(ArGO/K7G$M@%.`NfP0BsHd@/;<Y|qEJXDSBWhpns.XRevBQ`T
ke^s?(4L5mgSjI`+@+9;%gT{BWP3Akr.nt1yiik:Iu1@l!gXUh-TZaNgAG
>I`wO1ywN`u+`.K)]s^vuR!pj5^+#Bs/^:Cdb@13O^Xm_ypV
:/g+[vy*1ebtn70}Wwl_eZ`=#,>|G;ulTrE6.+l&wqg4F!Q{`2kV]Jd=?;=G9o%.?s$Q77PmVm7$*Y`/nyUf"Jf%5ZA!#=p2KUJ:#giDpS5gtuf1(%0yI|TPk3:S=q-bUbPWuxwU0{+Fe4#4_"Vx":481DDb6ECDJ-h]gU]CkNab!hE02p:Xh:K][XjxWZL~92=EiXS3!|1$@qp1e24GhD72:
K,7o6>33n@p&uL!L;2DLj`[=M(D`K:;|c-#h]5_s:}oyI5OdoZT,X/?F(yvn4ZL~Hcru*U`m2]G]O}_{Glr]OLk?q7&:Z^?n3817FBI{5(IQhoHLgZO%"rX>r7@*%>_IkislT5pIC"EQ?Xr~lho"WZG%UHj+jc*UD3yH""';case"ar":return'$c0@iapp=)Rv}_%0m#+1/dL;|r<82h1q7e$+m&O9t1OVKcu(Wd1*,Sy5MO^e_*8V5H>A|>0ba@6iXTDP1lRy}_P?|[X?/bLGl$zqY_fby_3Wy:Bv`Y^`WTkU
fCujDeu@K>Q{5@<!#EJiUTV"a~`2A7w|$FiRF"rar`e15kTtj2qJ0ITtL[b]o,NgWH0q=G3XX,wtH(yIx<=(J`@>l$d{H9yds#)v>eNIBX/0@hpZ9QI&7.CE1(R_EbZ.os`wanW+i5
|?(3NAIw
QTH]V4uAwwt:ZCTql&/q0~1fKT)LUuBLV"38LnoK4rG~M^F%L2&$_Q.1Fg"ZROX|@"=DkwXBVE$F8EuT!Mlo?{A8f~Wbvz8/<E<X<K-k2ADr8s3r[vV
E]b|t0<n$M2JCHnA
T4njqc#qJ6G$#i6gq`R=5AL?V0H(A`mS@<i%&152|6X=yhy!|48o
?s]w4T+sk{cW<6X|=X
C!Fs9Q^+9Y=*zW:kYr==neKDf0W%$]rJ
:VSjF9K(^EC<GnIXprPk6NEQpm^K6#+[bPA@-EMTX~f8jdBsOrcysjsP4cqVJq0P+XWm7pE!Y}c/+Ghy_jFb`}NW@@PqmzLSfrg:fOSsqbN4QypTni:15A4gDT1}wHT>Zum,JuEsBBpb&5kN4QC*cA<nKQkCi2.fyt6eCfnTc8w#e,t#NB+V
_B;R.!gsjDKWA;,bXCh7M.sv])2s$4W/KoQYXW^>gx)ZrLqyJ7ct-_Fpe@tJFfPjW_%-ps|!}!sn"DX*gZ73_ZTJvV6,57B^Ds%$T?quNGsOe*be+bw[T=}%=$waDI!+Dat3B={i{XGeZ;z?Xm/fFq
6ss:?m@`+C)0TSv$o
vtc=8@bZSMMD!zT$*<:;K&P?R#SPZN
k:Hh(;l;xC7lg76S*0tI).F
t
<w$WH2[(%qSAg(O%!Iyxzmtm=C;O<!d)wh&ipcHqS:rZhsu,0"4ReV`<d"YB8@IB
T/A08fj}n0%
q/;gZ3lzHx_#.,_,o.,*R"(mRaW)WhO6iwpW1d,VyLX3LEAwtadF9Ft.%ht`FP5iwRL/H~04.:v)e7aP!G%9Ui+LlJ7]Qx6e(D5Kp?s];>P#-Tg(ojMtw%9jAIA>:sNa*T)Ut*`YX=soJ=KAiMHrS^UMmfFxC"tk52XIf
[;2s&xc)nR:j*PD,4otSqv*5ii+#":C/=/ruHl^_]3
cY]hRf6dzPCf5b5//UAS}G".wirThgp9X656M.mgxkLe-MZsU<*K06f%q[^OIHXkkaRV8X%vlcV<h*KWTG]%4&N,nUo,7wGt?vhq3>>hK"9JJdXwm>;rKT0N+!$7@c|kTcoVXX=!^fr0_4{HInf5!9Eo67Y>wW>U6fw==-If%mhWCRc.*1r41YGM|"^NuUs&PN+U_JB8UN3Y59HT^8fa:rQvrJ5VGUGJmF[!Pt{)e(aKA1h_c:9yjVLNIO:2rU%s{[1aD:|7F"!aO,9V0#G*)YJm!!6`<xwN{`$>{rv.j$L`X!?f8(+RfbT"2DCnL[]L*txrbV;L~*9C-[^+&;u.KP+P=5]59Ti5}R"?u3?e=u&nukbe[Hc$Wph;?>^g9B(D)6NsdKE1~D-o;LWD030?fL85}I+ZU2s7rszKI8^c8*:o=La#AGyd!+&6Yfq+3%UFN!0otB``%Z9Q4*{r{X7Oj_hEv6n"ZXZ)Gz&W7@P!x%H8)/Ba%5cUh&p%F"N.fgn"ASfI~:f>YxT_7F3(@L#3wDAI-3CwR*rrc:KXT.;jII8?BnWYNYf:41**g9
$RV]-bz(Ugx
T`b
8)!_M`g8$a<qA0gPr2_|%gL}!:eGha4OQ3L.BjWj]UD?#j2":F%Gx~k)_re`SGL{1$`&w*0TyS9MW<!7c].6>YIqc}3t`Yd
6h#%]a6M"@"PSrk)g5wPG,,%d-EDXaXlOh](._=LWj8jNd
q76+hW)NLXfpc?9mm3{O
FP]tO[VJT3k+[XY@Cm._<iF9+|"n6/8Ar#fjb0j<v2;2g4#:RGuWIxFQfs*1ip"aNXTMD{I{JW%BG#qoqFvi3JfApnqug<-c_"<BaeuI0?8XEiLsQjn!k.z!0n.8D.O;+
R.$PQ,
s.hXSIB?U/0j&R;k.*F-`A>L
rLBE^r#RN8#K`4^]f9;39Z;Z>1FY]5P,=]KQfp@$^kjViyb<"/v5!jj6+HR:tCIBbf<NWMt%4`f$7}cmr9(<?u,fiwL{c>HbJj&?&hjS^C&zY
cCWq9-e=Rg1{"ms]ETT*t(C.:$]z8kN#cv=)EVlIq?n&<oxTAyA]1A4*+@WDMD::&j0lI/U0[7A~kkG&i~Jp^ng7lt/}f]8qWz?-s@[/eBRNlA3.41DNcR,Cu`F}UXHg(;gCtW7O6x@u?%Y*@;B`Ca(V,5w$meq9`^0Wud&</E9P:@.*1t?hY#^kBk+i0]q2YrT]J5AJ_>,0H5`w)f+lwouFuS&7)Fc
o5c59D1F;_F~v9"rf6o>8.;bSApy&cHWfdZ~>{@|tf[">Raj!58%FUqY*&vCXjO_NlKs`_)>mk<A3JWF7*<b7V?u[.N)G+tQYx$]Kd-r1A9+*DngBwMbFIsltw!2($JeJwA~e@FirO_LsnV.b
IP[{OP;_?HQUF]&V9KBwbl[%-qFm5z[y;*QsV}qZb.7.vM#V-j;G],7Y;!!re!4[:Od"gt/%yE/}J3C:L@&U6rItf8ZgY6R(H23+d{vB@-I(?9shD~__33M,Vqrd4XoBxl`rW@?5:oZc(YL%HA.pajS4h5$G]9%PAJb<MbMs0<9y+n<[fA6
Vn>[3P8G:Y"UeBDdEzi=g^sm<mqy2R=/1X
rU03FgeTvBsP}/s&Ep`-=2.3@X;]ic!nxFHTGsFAwVk`klA;bVPH;?&=c(,+4gTZNL-4)UQ+W#`Em*7G&bJt<A*C3w
7u.1%bl{rfV:v`[=@o!
BC.&.`.NK,JJS%`B$pb}40gew~YKF]gR"@=0ro@]K7g}]!PY[>YkiuF2+(i[!h(K/+MzGwDU=*nh4KZ1^0WT-VG_jTRpsT0)N,4"w2r
W@`jHB[%#FcCB$^w6p!]aNq+-Dr<M&O8=Dr@=v!F/Ov]w2
B6Rm`78I=JVn,.UB>Lyg4^n%-I$0RO1Ro!h0%8h0999
GE4NYBR07NRL)`8TTT}1!4)-(X2o9UG5l,fOh<icNYV9mCffxc@^sB9%C_H[u(~7r"4O#v0v?t$V]CQBK7f.yPxDcd!)Y7=^*YR7f9+1Iwj$fc)Ufl^JP<rmsHB$sq)<-X,tIJl%BtS2m_{/a5Vw|fNiNy1:/6!+Y<zD0r}((pT;.>g_T(Jo@Dl/[mrK/F=UB)y6{CwRPbh*}y:[FI2!m2SBQ6-bycoHtw)Exuor/xH,"BNe#
V>#m4it"7o
tT=3qb$>XXSa
VS]l5>#DZ_:"y3Ft_A4B;>KBdXYkR1=Aq[ZUBhVk#O1MiLtNV,>
e?YStoISTy$+Y';case"fa":return'.s`;:h%Z*hoq40r?w/b.`?N_BAs&!4+M$6RVf1x__:L>(JM8:7Ix2t~K>tM$1Q
6D3@.X?[`w1a7N-&w>"=%bv{HO]GbTy@7zjq6Gk_c<Fi@%5CMZUPhyB`B-H,2Bs!yA`ww"
|;lmxmLMmf8^LCX!gKj&k1#b0T!Ao]T(g?c:yKDR@?6;vOI77U]S>t>$[BWy;mt3ccC_vdsvPgqC<q"t2P/bTR3r/(DqC@eaSJ?+)(
xX>*M`M^g"Ro)s6GcR!0ZIP-teB0(e5
c$NXbcjYPeaClJ(*L21-,_H([:xV0}d$pb-gHrr(rLf|8y9REt5T0OZyno*2JTO):EbrPC=S+KBc%EU$dl=l[|#g*/GMclGHf$U>TB-Z@Py*JrXi
}YF$[&T0$$2
I[-)K),C8Ol){^+=Eq7w#hH"WEs-/
v*hhYZZ>U:Z62/J$.ZGZ>N/*ZF}TIDmM!1ZC#*k1zLJ0DonblL0D}>T-H7__(R0k4u"ul<Z/MMN^ytBqvL"]S)49ieX
%:D20U7:#$^mA9!Y%V;t>=~Aq>N
z9b6<$EX(0n-OZfXXC:G|@A3v(sP/Ti+D<Vky[j$;@1.Wl;R;qXnyOMw)7!>uWiSx]QbU+VR3k<sWT&r5s=;*5>_ZAy7`7<A*3rk.X_2N++J@Fmn.88H<n6(5alW,b*J<`/8sN1jBYFkZpIUcczR|<<Svq,Fp/Z.Ak7`s2LA{OgbS-[6W*,`h)JEGZCoFBcLH*83!%Vo4A`4vpvMR9hmC,t15j>Y1+ctBT!xqXxsPX2.,&[p"FgesaQ.:X|]!6f<!$F)j!9ZvJAR9Ov/Yu&/^L2nG#J;:Hb&fQO%8Q6C_3Nc1FCy!n;(w@*edOHz!0!*-3%/m%Z[57g^|QhgD%&B
tfKtH:pdk4)"O%rVmd[fEAO
ygBnhHu62O^s&h]KJ
"=iKkMWz"MaYY;:W<}KNpqGYjm0"`Xd7OVu_ZU
&QxEgrgkt1n>o"JtKPPjul5w<v!*5[{xl4e?0A6d2i8=?w8/
4Me+!E&I(HC.[}oApv1.2,Mf[v)WZthUqS,uc7k4bV*)8]Y3"j$~vZx2l?@2a9Up##ajNh+d6p^^[vevCth`J?q6c1q`)3L01>1N#L]eB^V@%*F.Z82qFl4~^iZSdY4Q/D0
A|d645U=B,4FF9c"-}Y"sZR8,9Z]5I_jlz!QuZ4Y"!o,FwpEu)e|V7y[T=cU)f._3zJd7QPct/-qQA@HnxnmG(2Geb@Uu"-.#hn@tqZ]7|eCnr2SXr=u97V[41>rki8Vv?)/gr"WHNMd1q]D+:ZWD7c.(^bTBJg:`Kl=E~<K:w)/P4*a6v&|r~/Ws_Gc&MBOAN&6Q./niI`6(6/v!|@tZ>bE:TS
q?F*7&kL7%+4Ak=hj)"0ut*b
H2OVpYJ:kLKN,1/rUZa7Wv;:EpDd{FGVEBd%Wu7cuT(#ha58f4:jb`*c.EBt]w9%$!c`ybUe_va:53pjj:hF7E>N*S!2"W-E<*?)Se~,B<@5FFlZ
s~cd49di^~<TCxi9`.f"L2-{hMZS+F0Z%K6WYV+uV6Om$V;IjZ%h4>x*ak?>HVPwJOmf"ZgSn(%p=i!|Fz
z*kiL@$]!0PdAh5MG8--=wMAp<d^-4JZ(84=Fef492ia*;XhcU|kyQ/!?>C1pbWR14BYE(JT|Vn_h"c/GHlLOx4DzQ8
<cYX$
X&SOIFT+IFPF2iL2ey]AqF/Qj[i;[EPW~Hh+vll=bZ{JKu+-TcZ<V/jDT:N0gE
et:e-%5Oj4FNVbdD&$%^%<U}
lZK%jI&fUCfN(+!i2u1J>A.JH?IQn:.35B"&}ews`({/s2hpoK0BPcm:uDdC*!LWpv+h~Xh)3;<Pm+/MM&sQL-R%py@5Nj&^Y>y%&d:VBa-pdkp:2&nbnaI)TeIm+b}@_>m9p:/U4e8Gi8uQ-Dao;o,2BhC57nS5XP>.ZZejSAbM/m4MS+o3q7*;cB:hirv7U^N.yHF${F@jJLzu_v_gzTOBqSp]pm1b[DDqT:?np/5yjZ84#GSu61hhW@l*$n@Qu[k]%1;$V#zD#%K<4Pb-Z(^lqH65.9!C5;]hd!%bU1wI)jSw}fv,"`p:q`JT?)3&*k%E}V_Q@gxAe(qAun.uc`VF2VeMf:jr>bx+8PZ_"3o><<Y9n#!E>C~3.(hc`/@EE/1fnc7A{R.OUX#&.mCb.jWWLMq&*"=C}[P)76^Fvt@
al![8,~]:-xG1VEp8Bm71s$j3yIPh.Ao)R?IdN?nEQ[lX*t1{&"h=uUjoON$,?^9#2(rG5EluD.hg[?yg:6erKtFh")^yBc-$oVSi)w@{8Pa>Yk(hD2pXTJxWVE4l:blw!wrZVVcnTi]y,[(nM}&QSu8174(B6:8<cBI:.n:Pk~uU<t+2CB*2.P-cYj"|J.<Ke)
!!HS/9<PN@{o?$3SUPL4dl2i)I?0_-lOQp[IL[*jguDh7le*O%uuo<<@MYr&D):b{
~BDUr.<`O><J=eq86NgEAFfF?W}44Z.R`qKZs&Zi6LGU%tZ4J]CI-R_[>y)^[9`TP=wFBq,"GMCi/7E9A4c=U&WIwrXxJE0BV3F].d<cQfc3+4=OJwzl9dc`VZ]5aZ&!]"TEKnCH^D0Z1OG8&hrJp*DHiom[P%1@b93<25PVg*"Xe=n`H^b?-mK_aMg2V5?g_"f>.$kP
<7%,__9+x9ZUPHDQM;9`=FbNyJDKNI![6@"sy%?
sTq>NMN&';case"hi":return'!c(KjbOZY-[xe9CW|29KZIj-SEb4gq/xt)R)bOanR*W9gJTex4jOyZ%(4QoP,o8YRxvR9BWn?]];F@c4*VHS2?Sb=m9^[E%]d
a;Ak|kEZ

s0g(OhivLQc9nnby#eEn~CPz(9qo~UE@fyR;b]PFekfEh@4Y,=-d`O8wpIMiGw%^u*2[tlKteIbl<
d2g_#66ak.v##Mqb,<9"
>$
_2We:%CXoZXSzAiPaBcy1cM>pGt`aq/kmSav-N@o^P7+z[&:(`HK&@
.Kl(unT2
wKiYbeB(k!?0p/,-GLx6<6w"n:*Ve7C3Oyn"k^("sFy_0m>?TQfi$HxB^8RZr*^P*v~5_sw8&>ymj.`g^-Y[4<H)V7,h
Q:pe9l"y<#xknsxgcF/zAd7-g<>0aN*Vp+SZC58_l.)PK0*D-=N?I]<:#<3DXXyNA`#z0]Ax8_x0u%.B$b<~eS!4C0=G<mUhfLNTSSB.a}3&6ixtP%b"/Y!6)O^&P*-W?+5LSsu<EA4E>Vd7w]?j
T2ZfAd"(3k:.S=zMC1#:u(4w2L~!j.0mlD)CYQu
?rhd!S49+e|hO_c8]Yj^aGNd9h7)Bs;)zG}6(y#UR$SMS?/6SIhGqR!2r[F&rhfwU!Jq12=rRCo8|`z,*;NqVG)UNper1eAu:R/D8FoJd0SBw3C.r3{*d*ZVGg0em(oN
d@wY8]x!>%KXrd=cIDb,b2J%j(a$kOe#@
&rhb4fz$R`"oqd_)xJqpdc>)![Jj>[QOQ(T_Y^oFEZRc!o.0>KyzKd@&)J1Vu2h4A)kn_}hi$LmilD6
o?p^owPF+l;nX+X|A7`mWw.~+upSx!K@sB8*kOF:?6&tM34#?@__Rcv)#ZVKT|Qqg3HCtPB&ruw!f!i1eGQCk<wQvNd4!j*k>A$*=G.SP`e3J.1j_|"e:(pLx8Hf^~]4tHeFm>0::4AzN6!hd}ZO8%EhbmO
;W]y6{+bq`kJWHmAOqAPY6n?#Rgxp1GU6_n7DYTxrKgNYKo4@Q3d&I.^*X8R^~%;1R%@_zm^w],-gI)~&JONVmH4d5YmA@%:YXF+7~*E?1X]&M37UMHhHsR5uXOk*{->J;8R#DfN"T9/(]mW5EG47T554fCC5~eB]Uj/d4yW2LZ6yWW<eLd+R7?}8k%V8EO-kqe,EyDPNf7Nyz>*8,s
is8BTP:4`m1p3e.95?36nEbjea;Q5FVC<+bsrIKI[)u&#U3$cFlFXEH&fyt^9kEcb{2cP0xHP^_ZLe*/9"Us,?$vo@@0"%&B2d"3XimGfp;`_%8j0]EHpc1W8jkUR37_/*x%$<_],dQlGa/";yuEp|$(B}czm*o35[;fgx;Rf0@:595a(D
<_egf!DaxF#Oix.GL&`r[t2-tbZW/1DwJ*>1(!e:j=Y?oPNSTtl%XVxCx7^Ntrst<5[tth6vn;tML(T
-=3-]JJMcggfdSEnec;c9LEsU3-mnc5m+
,:&SS"+]~.n[P!~7$B+j:B&:L^>/2amN@(qyqh.Xm*qDgQk*sBKG~PIdo/]x]fY#1%rc(D};`V)e0,Pi&+_6>=L&I@$,2tdK]D_!9f!"ZEi$Yb:-z/3Y&&Yml.g]Em%6-U%=VXB.w&}5K?B[1m""?>N
!=t=aY%/I
1#s3wKOdrs>-/Tb09]a$<V{K5m>&Zhk90u`ph:{Jb?|*[d>1cD8K0-P!!59$KspeW,&Lg5u>J3dW$Afku/b%h_6t|^gX@CORkTGttH2wZU$QXkc8slS@4({4.3=a!i;CIFa$!@Y*2fsitpy8kl?S*6%>U6MN%WhBad1Pkwu(bJyh;<lmA#R00!$0Y+q=2MAyH8@;ZnYkA5DU?Wai9qUQ7>u!`*wi*Js)a[@KaW!0X]
?b//s0Z2tIH"*I]Xv$yQKkCR
$]jb5omWN2zwS
M
v_C(dk2B~*d$MQ#;`GV&:3*B".](agq9[f[f4?b(pr#e|)I)8)}0*/5,:AnXpN5wvZL1SrL@],>QQqiYX"MwXjgG($o+?eX_UP[miFrh4<.5pbY)y@7MhqAT!v*r}S)Ks/;<3s7W2OZ>C<^Vv]LL0N,Cd.^3{96)H=0PR!.[VGjC0-SuuW#
)aj(wTQungSl`Mr=k=8bw7dTJmQ9$QfaHxwZ
5kNlM9(9T}>)@$Ae;"]XwRpRf7s679$ALFSWT:g60d.yejW[i}N=j.fW%@fX/{>:%*+KM"NGkvO#*O>vX]"i@4C>qQ%`$h7V(?)#6w!afRq9&VLl3Ok}!J-}24T*:nVXg|lXqL?#Q
vW:$_Mhf9ML]Z1]mX|2$"oDk8NjOvI/1U`%8>Rk-)+G&J-J+
!(wY8Np=e,n"!].LeLGAgOHN[^NMee$)
O=.SUBKC7:#fML0~8<CY]
H6C:4Ao@+mhVC+LEY4o|lX%[wESigPgmbXWt?7]7@.-y*6@DY#=NY!v{sNx{[~?:!`P#Kv#-P7ib_mZhK8;>A-Qi1JN3)^Qj0.D6?agH$W<%eXf}(e@"2~GLRK=zKow0$5#~CoG
4$0}UORIY!f>/j8:hLQjt;g7ffugTStvTP_6wGHv7=O[#bA5Wg3jfY0nIPtJC{b<3UA3,1eQ"z?dWkZhit#3.5B"py6w^(76!vTMZIRVBGrgqv-<j~g*b$Py3=E};ARM;8g"RaOt?-=qGeHxiYxfPb!SlKqD#z*,TD2.S,j2w^v[e5`d%l>/F7P}07Ci4^3drVju@NH7TQB3v&HaFp

PvC#o0vNL/51LXnyG
#MFGrh]tV8iLCMg?:n"svuT=hUo4FT`nGz)%;^NulsN4SGL|4R$w[G!6-/B=#8cYmj5*Yo7bJ=E0C*G}w
[nc2=aiZ*"#>o!ws6%TeOiq^N1dGc[!61Gyj8B`(vT5/Y0sN,A&Gyp9EBZ"./;CxdUxK3Yrz&
i.(*mV6V29d0Hq`M"h-/;%,8oxf_O>"|M8f]$QVa)-n46bi]?_e}0nRqI^3ZG$q6BkbEI!lGr4<_?|_iQcA8b9Bx1h/xl-qwRvjf"D*q=+k?d::.c"yYT^aL:FuB!4TU=1g6VxO1na/e]`7X_eFw+1EAspaYM?e:WA8g3[!.-).o,N_lVzhmoqB2<[?]([uLq14UGhDePbWSmio.w8p0USRhb~n#M-.5_hfo?YS^x(rm4hZp6JdjG*C2v-s|B.9hIm%7MQrBI"cFi]gr/[Q
lzWjg1t4t1<@cn1#I*.q]117>9n/
xLz>gS}:bZ$N<3!vTUi0Is&THv6QY4pU@u3PzS>16YO2<Tk/5m9Z$Q|V3#>EG?=
AfkFbJ~k,)G[?,nDKm1tj4r#7kQGo*FL>L4(Mn+d#h,R+Q}:,:-I07`@QOap264Jj>~[-Fp$3Q#vr&@ae+~exm(v{=v1uWZt:BC`NJEshD3[81qe0!ibz5sF)dG+?.gpVV]f1([S6mq.LiWyM.Tyaw%0l&q=ifJ%X`r<Tx%%17o-n1RQ..1"i.f
9VK@^nD6/s;ynwg^Ko
]#HIB=rb5XU>Z-Be!X%Uh?Lbb*dhjTV8na2.A`:MV0t.G:Hfx&pmF.2_H>@lb(?WPc@&9-`x^!d0fI2M.cjc8Z$(lZA>cR2n(9FGa{B(*M$n:Xs)fiL1db;}+%Uj=Z5K7bbtEH4Bx%WZ3MILH6Z"rj!|.o@4;GE%lRVv#"2e$>
OC!m>M*yNh:uJI/A^ux*edm2DrpThe,v{F,yNCiC"a1hT]RiPUhv/ifl76YeP]0NNaIvcu55Y?YK,(NQ&$QV-kk.Hn7Q^TC%-#w`QLgekVwU(s&u<n1nZe[6<c`M$]Fy{sXHUjpyt^GB~
cdx]MS
V6j@?pQe&&U9-B#;Xe7Iw+B8IiXf.OL1lu&HtmE]CoWk]JcLhv:+Y5fyF-$W:yA0Ss7G:7*Jtgr}ve]1dLnxFm=+"t3{FZHX>T%L]h
z,*=.3!C>xwHn2&/sO*7RZi`|KvEbB%$g3vf4Npq_70v-fm(T';case"bn":return'#s`KrbSWb.C,gSia@E;3nXp&+RHebgWHttxQ!W$o2n8r>+2*WgDEM0|de^X&k
o8uUpPh@Pg:D@qf(O)bC{0n_hl<Qkc"ufFed#Cdk@]$xXvRvIY%HZST2)5)&EH<
mM=L:[C=*5&`i]h<]p~4-w4%^Up#|30n?e=H<xMX9SbWa`xyn&`
wyV_<Q5O(p)nI>
G:Lc)?<9Zh,yV8ba_(uyBTu)@?cRe&fWW*EBXr%o;nU2gvc{
L[tYN)_nT;zhg"?P5q>7lBI4sjp>$F~=y";p:dX8=F[itpPVaxks@uB?dT>2"fwpTX)D4KvIF`l=_V,O~kVTAu_$5%p7:NKQ]H{<1](Eo]R3xZKcNL<C}W&kcyEmaaWu2^03}s*c33$a1rAP@``<(S,*thUPZE[Q%C;4e%=.P#|o5$TxF2%Ps[k1^E(8SE]1
4CJFM3N8jN:EuQ#rLHt>Lh;+?=2njOkjjZ:TVp[3(NW0_^D#oE4,]=$N3)PCV$iw<J[]K.YwLe<3`"D)K1Xs;Wdirg+}.{r2_tA[5tf
S1R,^pj@KUnLq7WEcu46=
*4b~/S8T8d`{Cl8:Fs`>BY
li:&;y$mT+Pka4T"}lNeIsGDQ[=WUv^"{%pd5^L,SwFTSdfOb93NEiq4jAqSJ:1tY^Gox-#FkdG$xu
)KP>@95q$0^v#"fn8KG?:iP.vOeAea22VE7?FS;U$`AaY#?17r"tAQ>}D8HVb|`t(nRKj<4|N{"7-:3)e#28
>$9G^$Qob/DmM/cZdaUpK"]9X$[attfdT$+)<5Re~D9>p0r=iJ@E5%LL}m
<QJ[bOrsT%ah:86K<%^-n^-K]atii,O0TcFrB6289x/DVCL<#^hxRG4Yhm^}
QO<k+:0j!CTVP),PnOb!&1pj[]^8!DNmlMp!{5=%q5S+KOFW3hrp!d8R[X{6lOQq2HfkTk
dfd;wiD5i376IvF2t9o#,}lf$T]JkT%-J-cE.=O6,|?7t:#NR"q]Cc0t+&M{]Cm:uF2BQ|xliJPTawK8cJd
TYZ4mdxH>0unWvxhiJTdi_
m%V`$S-(LZ/kWYf$#PLhA(S/jXaQ_@%_SuTQ{08eprnuih-*Cfa$.QN<t)xCwh`Rf)I.a<7m*9^pP--wic@r9ThQvM+6%@n1;d<2y4qT0L{sc<K]mv)4BaV6b0p1f(S5{in^OUJ7zIY%[ZRDLpB5iivp%->LRb+euMpIvz&<KC{h)TGMc><W8/0R0Ua_naEEw(Zx2!DaT+s1D-RckWgwd/u:U:+n(R,Z%,.?l)x)Lc^r!x`Y,:{[`$QR7g(diEi*|n~>l3KM$/].;21>VOT@1i=[&?$WUI!LPyBh3sbGa1`:cGM$(R!y:D9TePy]cB^f2%I;Wown!8777,.F?5aMr
}Z_FM/a="C6?`df9kE]LN*<lpy$aN&p+Tnw`H&uK*&/[d6_P|uLAUj$pME`nIQ2d{x0C,,LYLRhJxl&oE%08R^O*w05#@bb;U#YF-1k.9R?@eO^@=Xhu@%Olb*aFPP`w?>C=!v@2l1zXh$/"6j.Z:epikDve~qx:Hv5iVgCS"6182FQ.u-r*gOFYF<fU=xFsW@u3HS?lV4VHsm=MoDe;>Yv6kONtt([nDq@pbE!rW
jEpGQK8U^FEY4B
=%=J=ey:
`
J/^tCo34B%Z]+A@H9a4Tpo;</@yRw@O_p+xLyHwn480ctxgtGwQEg]%H/1EjWC(Z8*]ql2Lv`8cY"7>5l0O^]W"D4dK-[H_`2P*?&+oo{idR@N!_kgXd
@#asEYKJs"1D@?*?@].L3P-9jzClYg7%xt
&[~A3BaSy>z#:F~@=7gR_;>*v<R[vKYK=AF=Gdzo/FF3nhaDlbg)F#i[g=*N9PrHI#f/s27e}V|3Uko.&j7B"T&IGyA-3:b$CLmEBg8k2ICj}]Uq&JC2FXQ_`=1>J%/LKN(,&RENfjl8Z:6)RUwZ[*/"Ndt,Z?r^6g]g(Tf/0-6l++H`^@ZSE28-<.b5325(8A`-vBY<"tA+5;1pw9rkkO7BdB7fje@eh_59Kg|8-j^tebsh`>MG:v&4M*9>a>9Yk3}=?ah[j?3]_bGqcou"GEIp
c6(R]^xl-1AMu3B,Hx%"h)L"Qp:~m{7K?B.f
?Aip?V51BXw0]1~Ox^.AVk::358KxW=z$R,j2F|ll!ib^pE

?=?8N7HweGGGn~<Vsw2RkPevvPUl%Cy{t==xOF^pP{uAZ{M"#R2+%z("%LwKaV=akVPSD6kc7H@-&]fa"z!x:wT5;.Z&:WR#U6slE3a0e_]OOKOvh&=^4YRGqXplm32t@a:h2PZgcW.$"Nnt$}Qt(A?-TiDwkCqr0Aic6O"*d$omDI1/j;Bxdt):XW4OpP;f69rPA-jk)}]I<[t<IU&jx88@*0Hp2.G@-h>zg,h8^pjS:,GMn?Z_75Jtu]R"M+O-f:9BB!1Ms0[.r/KdS5hEo<*HfXcd)54}+d_l8^O+%lsY<LHmFr]FjF47?.LEBIDmfP/)kGB]Ac2I+kncDGZQo8CHUXYBr:m10|
)M_1Cc:M(CA(U)WZS`1!E#:T1WmvBPr<sCtj.4q>>.9qX"
s|>[b2^y+pWSKoFh5m_;@<bTGWy:!W8<MwEWwl0PKS?5swDYw+OWv!s8@NgsH{Ms
e19#+.%@"MvCBxS0]#xBpQ~-us%[#my[><Tcjiexed@j81]"c%#Xo<9NX+/+ckOV|h2>xExxa/?>n,*%3KLwA;Iq
<x.r/YK"$wU`CPS4d:G%9n_iQzH;#7>[1a0E9V5Y`V1s`|=XBx8=3{;UEo1v5De6a8xgwfbBMb.T;>%6n|vF(Q-}kh-Rs,sU5H
(+p!CPE%vH3A[Yq`zDrH]kO7pCDwOLd*ca<i#4.LxkLu)>)BJnL;.?!j1;p]E%U;G:HNP^;W}%z_G9,Etf?a>7/=tk/DAKI-gYFZ/-8SQ7OREsC*+A2fQ^cQw<zDKSf.^x6Jt%jfJi5eh=p:_%}4ybiOBAD389OZ1t<5Ur1x~%*"PSV3IlVYF)Ahus-=w&582MV:2.s>1Q#UjT;+zDv7,PV"dW9U+:T.Snh+uRw:49%*CsDl1xa,*r~F:7VKS=
k6&N#Q+,HPXV(:tR>?It^Q>BKL<4_!F)+,R/u@%J`=>D.XkkOroR_o&gQK)I64N;OYaUJ0Z`I>ab^JF#rHPa04De;c_L^0#;MV^x*dZ0f^HrcO1|U]w5[>cO-+gri[5-=6;=Dc3|P]xcotRmumE
WCMVVh[5S!EKsvWiI/3(3z1GU}L?E}D[k$->a`:Kak5GjR,ti|U~/"LI?tU
$[=%IYTz!l7Op@]@^@OQWG@1SdPYB{3#rS2_E%QW_R$$J^T9f3GxU^t_)XgVrzL6V[v~W4SiM(M.eK?=K$0~l(m!:
cq?<(&T1ZI:Ro9Y!a?jV&VD7;p#,z"b6lb6~[P$`!2RmqP4;hy;*S`G1w#hFS;2&7ILTkG/w(einq(,
R~m5ah9t+hI"L8b9B#b]I=u$-sI)$|pZG?@p$h.5+x%Th<n=xSDTBC>~G#F!aGH$4Vt/[7XzA0GcPM3.V@.zL-EG_6fSl|R
c5Wx9I"]WCF3Qr)CQ0nDgC2Vn1j6877>J`>Y6P?8d=Bw!%1-f=>v?(8^qh!iv#GNBVd~Lcy{db-1b13.QKG;E*jdN=Hd<?^{n3jO;~a3m7-!,7yj@x(^aUiYZd_G?.U7AcQhqQ.At#,76PVj)-WS8E08;q071!![Ag#6WworStM`V?3_K$E&NznIdWRU?>`Qs,.?h?3/<Oa=';case"ta":return'$s`V3aM+N%greta4X(5(Dx2db8B#RnR"^NQqr^6B)>.;m-,B.-h?*%4@S_nj^)>UF1M9XER5CG8d!GzWm#R-^ngS.16ubpJc<w0uzw.APm
cBLKXc7YBoa.^0R/bRocH34PDvu:Ryp}s0:CX@]2Jt)Na>^B:M2/#6w?#@.uoHb9e:C67nEnOf*hH|PoVLgA#XiqW{eh^#UyxBe4,.q)VK%NtU]/K7vz7C67O3s25|Pb:01/yE+Tl+_Vx"(J2m-WhX%RfMfgA
+jtJ.}%&t+$yH-9|iFm&V.yg$SU
pu0]Nkku&VrDEx[gn#X=kPN)XtuYW[GQmCm*,=MK82fQfEu"ZJfkHQ5dYcWNpJX8`B7-S{.6kyN^_
"yj5Zo-#`nG2Mc,/UN[K.<8JRA^inbz%cFrW8Lp#c-KCyGR=D(EOP+@pT#0n/9ueiQSaHzy68<$Py,Yv5mrJ$zip.A2Xq|LMt#hbq~K[@RFje=L!7EELgLtX=FDg_EoG^okOYz;yrK"l?Lb.qpS[lo1Rw145){Y{$g8Ts)
m^%x|m?)Vj*HCO4
G5};Z;e_.e[Xv*{U(I:[kP{D>+?+Gj}-Y1]O{a9OLS81Z&a:2fl;"fLNQASOxqs&g)nBrOsC;ZnoyI.CH%wM6o1%_:/-hMCP>DOC=)u]@6sip2u6/q%.
YOU
c=JvdEeE<|K5*aa7X(1zG#`][D`bZXkF%b>cr_<i5tRyl67*QjhPtX,ZTUPC+80am+E(iJRoK]jHl&a6e_&UW
b0k:VY59;x"A1dlNasItg51y+iim4D20]<+n$
]<ZCYyp>UV)zknK=pyL;VF7(_yX!^>+co3GlSmK`XfHsZl`iy3$SRrp~h0>os8t(<rU<[0alCf:=3F2=w(fTRelXK@*c5d]-44D%k"sj
$UIZF]oRg5.B9kyp`Q?>Io?LDfU[|(w>>s0`nN
;8_WCbYa1AaM7`X?`)]ILvD7Z+uqBwl=7NHC4Ml~(G^44K<-Bi3mZ/nu;%>#0O`hkm4Kbr,{/z:jla*.g^a`!SZbPk$`4):`Lk<-OBJr;a-$;67/R88!N(!iob<piwYk_;^h>w5yg[@+,QTL2Up7FQ/-gTwg=HPRc[I(?7wjI7+UK?N[,ta%5O`?0V9Ui$SG=WOq7br!li-qE!$%Y)HEkq.?<rPP1YQe.2EufRB*KG#W<YnFqAeKaI<o[Y#MN:hC>`TW4NMQo2.YEw(SN?Z/@VG%(7v|>d@~D|D`#hr1dlE~ut?eT]2T[ORkX-KYZ}BRR"Zy?0xgiid/9;&{P&a|>%dFi1kM;p_`0Pr1>g9s#kI9o&FFFmCRBTa
bolWD^*yEkpS.)reU@)HF|O{&6h$)`Pa3qGI;KAfJa(cJRC_uOY@g{wwNh4[O>v!T^8plPWW"to%GjjF&hajT
+plL;L9"F^6X.ovd7AsusU)vL
vi=b#^i|VXCIT^s|alu;,2Yh.]N"Y,0`XE8rQ0E%GcF+U$3w%IBG:>kG9R4^:#1"*]QrgWx=?/OEJC$2+">)F2O?,DP{F+%$g$.8w2hGip$Up90`s&8X4T>A)6gV3<-;*C)wpKD}lGSIY%ksfs8=9{b.6Jgi,f%BU$hCd&py-i]lBXpqg!q9qeUt%PAI8iB{f.[]M2%d6}gjqs;OWyw"GO3c^@ls5tC[^YG3w~"}>i2QU$1CpwQyg<8dd%`[_p69;siu
fC)nT;{pP:N=a"G&}Cy<;(Di0_0!DY5:c:uD[;TWqx7AYOtu;I:LHEq<<JeLYZbc7m1am;$Fi.yZ>hPisZt*4"as0t!I{DY:V*TYE;:p|SnbY![@D?QvWs<*+,?cvjCgm@oRx&a3r$#=GTFa4W{
11y1Mk&C-]>P&
T)-_*^j%8r<BeeQt`VF7*lk>G2?taU2`ZHjlGYB/
<^uLkK*AI!VT-=J,C$A!o+U
XA;O4Yk>CRXA^2<I?pnFd)H-!BI^FD%<z#AhE".fi9"4O7&R
k+U8IbTur;7Z531178L(0HPm1gvvBq`0lm?/8W]<J8-y;5Fs
8gpL$zEk6|h,e
$}6ZfSFU1iym*=vmw-Z{+4lIF?/TVmXH]v<6V$uee{l#t
eB6xZ@RKmmE6XYP-b@[[@j1a4a9*v/L9RU(X,/g/rCt.%&hHkI#`k^X)Z|,@L]TKLO^U9CKrwq08NzJ>lmLr!._2)vYU%yB+"-,D;n!|qE#OT[>
;@mGCb.IN>@
-U.?AS+Vy/Cxj0v,j/
]WvU8%&13G"!>_8[_T4mHY/-
-:c:OlhIdayvpBm`vs3.y:df2e2Xu"w8;_
Lw}W?N6MMEWtZG1X+(^8ZEWBxWx[=d6f99WPEOIMZbk()WG6V#rWG*fQ4/oZLAl?:*o7Y[Y7Z1`Cf/$U36?j=Ba1!Rx<YdOG>k2tn.LA/q~cFg4aWr):%uaUN8=<9JJ:zQ+Z1&*#((uoky)MW9a@$xXf?*uE$0(Wr%EQ8>X(]L^ix8
,{PBPctKfg8rIoT=lJdn+vu)Rlv6/XbMjWZDT}[w2j?T:MSawxV:=MdL<ZGgBkc&;e(OkVDFxc[Occ8dK-UhHpgT[*[Gm2V~?F;%kDVZ`fU]9eAG%=B#jH=BnO$sJruCDQ(hNXjSd>?Q2fQm`!!w(gwh39
[2jIU5}ZVi$SW:RrKu9"]&<z%O.n`DOhhgVYMXsdebt_^Ne4vW:K~H[w1<asy;1g[I;344B-yq:3sU42A%p:m_}USS{N;-6UZb*ZoP{E$-J>8+8%?7M8s(FRiDV0>E["*j78S$j"L!vXjRVqm;+=/hbYvG*
%;Ko)!A[pavnM&ro<Z`7tD,Js()x068D1G&^^^~1hKN*O&w5?VxOF-C[K=H26_$S]6@HxkNnBLw/.n}y7>EEU#=6g
6;_kt
%qg#bN][;CaUUIr:+h?5um<+oDW_=%%]8E~9"pt:WG0.C;X4
6{TF;iVALH
Ye3+&9`Ui(DJ|)n"La{l)S7":kp!.0{7M!2i2v+6lxQbk-Fa"IT?on1AsqRm]H9n&.9,@Q]eErcS[GG?vp5W_ZMNo5-C{&m5%veK3
l$cat>P]^<(Oyyj2L1sbnrPcM35FHh&o!m*rX9nmO,;;n_dA*Ho3`0Pt?k.TW&GtULH$MPS84?0eYXGqi#%:aF"pz+shqVce0#`RJ8pnZbvrUk-G"Vd
8QVGNN{x=iiRa(S^./0sGHc;Sjl+s$ww[NKaJgbqOFzU_!NjvGT@>!=MJ=Sme3K9&BVeztDO5tyXMK,Rv*"teKeX#SvP^)s77/
*~>8G(jE[yAh5@@Fyb*Bbc9t
T<j*Fdk.J&QhqQbKb!ect6c.3.-sBdDV1s(9AK^Z0?}
p.cV=Ma-_';case"th":return',s`G&aP.7$e7UxifiSgcOFGu=G#"@0t2Q]5RWP!lUJ6"E>x#[R?`g&du]QBy1
eo#EZ8?RF.o8R$tw/^Kl>
MK+s"A4Afb8,0^%k[]Jb9?E7Lb9?W]ui,kq?J-BtU@FTOo"TGWWtokWb:`i9uXa<YG
w|
D1L<^!@qGp6Lmd)RxV3FoP<&k+x.}bA=lj.yZOVPZJMpx1!w+F~f8l
4pP35,Lp&l]I7?<
3ryB2odei[Yd_akt]S#P7AMWPt0IKKpx4?EDp)C+H[r^d/C1>WhRNkEn^eGZHbW]HGh&tmY![prwg59}&GQPZvX0FdhJ8CW
_i[UWfJJ@}I;m{r&8$4t5LNa<bnY[D#,QML:N`-{MuW&]7m[jrZ-!/"_Gp#}?6av-|Y)LPY;4cqM8Bd_#}Qs:{EJCi-.op%hAH,|v}E[<?hPgqGNbA;do5)>84SQy7JrK?"Yc(e,Yn;faIh@?~(`:V@QGe6n!6>s.GTa&vyg:99XgsO<T_]D=Ny$rs^n4w:-$Y*DYZ,5&S/%0|Q@<$ZXM[i6<t]PG4O1.1d6m;PQHUtm2Y"V6]pLE-1T-kYDp1a)4jEBS@a&pNk+f{s9p]
S#VDFok7&Pr*(oHE3%EUUc7i)Qxbf4O[
WnpPE/*pQM.!A55FabUjlH?fZd3PDJZ~]NN&.|lX+BPX@eWv;T&42UD$="e<Sp
1GT:xDd%8_&@eAPb#%KtCjt"y^wW"fdyzC[RK?dPH@h#x45h9n]5uj{P4_8PD_`.{I7nGmTo<?Z`C90/uMov!a-4#HqB+5C]_5XmG*Mi|_K^PV4ZV&KiB1/RoPEO0&@qzr1_]kdhp5(d-2`>w2.cD:J@{Xrry
<tjl=%[UqRYP:`bG#:rSpZ9_0x$aVbbceH)hq6~VXyp[08O-[dpo`88OsPm]_.`<I.,$}
F#N<I-T6Q]KV}
,v)v+n:l%w^/lxh;<I#.c@Q]-$pM.36qFCs[LD$+@H#,U($&D#w)qQ5
gFVYISR,N+iJ<0(Q~QTx]*;TE*sqPwX!bea<jO1+O(fND-q&b1.
r9y,l9~FdVGYn:D1>b{"uuN(#BG7nh4DhDpFpBv/,AqC%5I1RHZryA4D-gx!OR`ae(I4@!lFJ%;-z+>+hZ;k6Sw@il*!()@=k-kvG>
ya(JG{xFrc8gsK4_^F,]J5*Xc;)lb4j{g{p^<+<Nd!6ua>v}5jG$y%V.GnI.HpewfVoF)mB_:6o*4=0zS
.`B+_==wl@WOu!99<o-_o"6$5|wQ:Y"/Vgk
Mr:W1D][!!@]Iu/CF58p-S(HM!.oYI3M?GO!.0<1UwVT)uA$2rX{"X=Zep6ZM-X;>J8zn.Uw6yKBQ8(N#IqWsEloD
Y{CIB"3vw@S
]H2h?l)!f6y*wo5-R`JNg[h-pqJVm2"25~A}0U,8dSrJe}CqNl-eTbKu@vy48ZR!fAS~",2_^y&@qs]B1K8Zx6@Y:#V~uKbuR
Ej"pH`bnm5x&A8=@xFO|j|"=
lktdy/j:"q`yPv.k4c49"+QGj0k@(;b8?H(W:#ysbt,CnT7ocY(dKi4$mBY.fgGEKh~-q@:N}!LT<uEag1jM_/gCUj@<]u%C.:|j0hst.Lje^K*S)xeLA0K2d94S,YmK19ci)R4IUM`I=C(d>(bD}$dh
2:7.UB0&U3xT%&V!`%aL?2d9W
<
m_Sfj_bk^IGjw/QdH=qm!NR_RyBnmq(2`%rL@n,5-GKU/o2SOqs&[Z^FKLDs#QKe>#2><~u/(_S1ML$HN;u+WAT`oWu^FlyL^}SO$7++^._~&!J@$t;MyN8m0W!,/B
"?8S"8~!GH$E}s;Q+`f8,K5<~%Hd7FZPyi|DHjw;"S0vJB20/%d
9-<G4C.^{0c0#lw(AdY7dvn]2^6$*b8M"aWM%H3Sk0fYZI1N0*S4e[yKJ%$kT`JyGSDjX3$b(b&+?iGCVJR%&":^DWX1SeVRcTowBC_osTh<^."Yw,D1]Jz3;t%$fF~1;dSd$u/+HGe3oS&7Zt3:r%t)kD3P[O!7!BoFx`l<%;puC`=3[Q.]P/_ulObtZC>1`(!F{@VqLjrpvn/n9hc8_Klm5"M2nfTJ}Q,"yI27Z*jUR@_T+^@vD-qd}B+>dO_ot:"vc9{H^xeD=]"/l/{;k(oqpi)*8iCP.+*lamnUD^,l->qQ8mo%9#jWns@e!_GO9L]9T;;:8(jWx&|JUf!,HN(=(R
t-K)6)5~a!,7FITOh.YaF!.DBwke;-E]kxq)5*7aiYTpMlc`SqPvWN11f_/yjz7/ZX5$ApkGx.Dg,}%G.^A-oPD26drG?F5pW[:w5V4E"dg!_)T=3]1a`#1d.<^:x0]L>8JF7k:0L#HWSM`]YEX`Gc4.S`b]T
6."a$J5P@4YEtG$WWjl{g"^=;E+f#6i@[67(,O`H
DL2^HjsLNWtEv
>vs-RusD*:c^#ynF!c%@E/YoshaLp?a1^c3U$.meb35Lj=Cqk8!<=>u<lmcL=Xo,1Ba&Jd-&Jm/sH&k6/!8_6U.i{m|x
lPIKo5EZQD=fL&@|]P$P/sZ=>XacjY6LqD9EwCrPx%g`5tK~!e]llwhD:?I:u$S?fo;?Tx*q_?PfmQrW#9owLT-yBn=Sv7g
G8/VQpVL,djJ1y:aH2M`RVSpY~:R&V4.Lzv"-p&+`}6o>/5E?ObwOG)NmL1}Y"AdfYnB/H+Q$O9T9bkWP1.ou.PxVu_CU.?BM.W,(_f7Os
xC*-LL|_{[C>VlDiIP_CN@{SENswyk$`Yk#A<QX)cz#yHbcwOyG8$';case"ka":return'%s`F;h%WB&iq40n>[57d-gR)b.V?*uC0^ZkFN!kjAo{Z6SBa+l[1Km~
$oNCkw,8$&`&y4)9yf;T|XxHRog
.BdxO1`PkmbOHM..6b!xO.vbg[KB$cjSph1$XGmd@#@+R"
JYRyh0>L*a*|1,B.12*#_T+"b]+_;lG^*<K}e>xddwBpq/b"JRt81&c6woX*75Lw8
lXLiUx"6i)hjaDX=PF3i1<>?BmaCdw;pK-THGbf~#exDy}dQnS/(vleh@*u
5[W|N:S1p_/G/mg
b@rR@+yf7ww+XD!m
l/j&isq#3<Z09:ai|u9iYBGYjJn"Bq{6g2FCLY(ASkOP%qPx3qvnC9(4E=hIu.Z1^fh!B!)O=gA#`V%OpnCeB""/9uvD
]UPpq-)zG@lEEIarp9HR-4t&8AQ)Wln|voJED"yfrDNWgb5^r5vm!~5-Nf1un`rK5H0H3KxK%!eA_@Qmx>WFaVa<Lf<iMCCwx`3hmTnVK;f*9?pr25%k%|!Y]KrqNf7r"!J2vz_&Z$wrx$xIe2akP]N;rh#tOq<uveT*5OX4&Eb(ov
l;nTir?fF&b[i;s5*fe+2YG7$9oyX6B/Kb:rSh;,=whk|l&KMiUbdtv3H4!$$WxPZr!XCPLX~Gq?<FWg@=CmCyOLmyThU[YCNxr`)rHk>0.j"R5mS)
%8jm_MB@6]-Ws|?7;*]3q;e)1fYE`Oe`R>K3j{.
qn"Th|KQLZ/bBQh~5UQz-VCbOGQ?0.vlVVnNvQCsj4iDK"jHu4:{S&6u#e/AyE9F9pJ!y>_;S3+jxbu/yS=uhe`kH>1$@*p`#ywAWJyy9@wz`.W.O>=hvq>A5Ok"/$=210ijoJUL/+gvbV*/(7*;Q~4eK;cYC4:n"B2pGgwX04)w@OBj5Es-*]?qqh)?Sa+[-H(lrvpekL"yALj.;5`tP{?sR{!!SiQ:f|6;PmuoQ2jn4`fO;HANe[V+rPaIU&>gV#e-1[3wQ*m%m9_BP2K#E.]W#s+a:N_V*|>EeMVZ?vLvi=7o:mQ!KbPo0Ig++{meXZ+|c0g5oCs2xA8Zng82`#Lfk)<2BS"S%xsb&`@h5&y%<4Er+q4[qwYXGr&d%79+hrTQJbU{5/R*,Tc-ygdyy^Sw?&Z=+/whnd)_K`NFqPZE-,5*(^eoL#!qHj=o<]wU:^?2yuWk.7HTcAJGqnU"+5-az!t1)98<iq@C;`o?t
D*(Saa%U>}&*+CQO+1me%]lhPC%,tBNGW8qD
PH`m]N22iCbn_
5it21ly[c8U`z$Dt3`~rKG5&IkL>,5t%Vn!/&:?h9v,tpC$4&!GXQo9M3nCr2eIH}-[eFL7^3=sK`Bhly1|R9,-.~+UG~Cvk.r6a6p/X4oDb0T09_C
"sC&!hPe+!,zTA6i4F)?>jTJ`+yPT40eLVYnjSnr8hD.PJ*a/K%Hin%R>Qr5[NbX]WlzEtdx@HcJ9w*^4*"RI8/5QB$Mxag/rDwP"V3;n#B#w5l8^E(pn!`#q6!C%/]cq_U{:"fj8>:ur{gIhjsT(a..2<Fd&_^!2K/qT{*7thiFO}Gh.Ry4%jsl``n5f!=:V0vahD+f[29_%9&@3XSdE%&:6cH&FF[OX-NxrD%j>8a]UJ&|Je-?$c-*$Xs6,d"Uh7Uw1
fl8X,vOS*@?,qC8X+*hlUEdkWKImJ9_f9oe*X2KO4,vO/1D0M$pa[Bb^Y.uGTsrs4NjR6`F,[i"kU[oe@4wkUC7@mncQj%FmuO%et></DQ/OXx7mrG
%8MZ/S|N|3mMeUDNfPz,Ayb!qZ=VzS$rqOyo`iYH3!-[>"M-pw}yI0hPT/Wn,,X]89Zf@hVa#Lij=pox2R?BnS2at-v_+hfJ3RaOcn;-="W7&o((zy91T8B?m!^fN.%_fob;_mse2S@<GS?&cW2T"C3xaHb<0F[hn)2;aX3-=+R!_Yjak@;,!D)c^F,ot#p^bj},T^?h?pxL^LhcMk`m
fh4LVw%F24h{Z%_On?1!`lx7SS"Tv2!}Iq;j]GcW!k=S"lsEG?CnU=KlM66k"ajLbT%je@H|fMvF_iZNI4m$=726*K-YK*@Z;yoqdBIHuZW}AJ;:nZ7[
U_nP0Og<PvdSxX@-Vw%24Wkcn&&XfTlDKDY=7//22MwE4FJ>7nAWP;O-WIIx%0#Ra_]i,F}6]9z9uw@Jli=;:V,&g2qB7[#X
]4t]p6qcBwgb<*%9e;d8>M7Z84^ptdY)kL$`e=Ns)"3x%U^~pY1i:
5|I$n,2fW"VEn^suCUFr@CR`CNqr5`OA9uIAYm3jjAOW!B4^6@2.F{3iVvE`8(C"Jqlr.[jYONnQd8kTOI/KVAbU=#U[W6HgV[tSH)69]B=Ae{.whA8[FO@ys|cietUj.s3cbP:B5Y@4-c
BM;ewjnyH#~7hdM4s.ZN,Ry[[qTJN*>-
;@Jr>XG!2:"t>0le@zmwDD9v$<,wDF[6[3uZpKU!oMNcqIJAUNin/;#rH,HfWFi_jP&;RT7H+x#nI>pPtFkTe&M(OmC29g*KoC=<c/6}(93~B>Zc-QXVWV<@>?x6%l$FQ&dCL&t;*SI~!g(}(&AfMPOoGqjO3N5(s{F^W[sdK^v
w&Ys-IR-x)#;@BB6
tIf[!hV]T`ilXV[,$II8]/+Jq.
[U)
hoFa$*-pZzf<dq11h>EwIZ+CFll#!NyIFV.G@!=y
z0nj,(#Ax>BW
*MQqC=eFWnt^qh?l[FT]FYBOXC%w-}KGL=pP`r2z>y!([0XQqsOt-J?_`h_9&WiDd@v4%r*mFx=[I1ftwQ00c)Zp"hrOqHxMJ"s.-TJ<rq]|$5l5e[qIlR
RC[Fk)P/7hlDsv8BFS7Egx,bwJ%BtQ5i!6S;(<iN
hYHSQ]GKRc<}#t]|Fq%J56ArKb
L]v0GX*b0+vk3T8nJv9?K%zlMi&QfvB!b`]S#NwX?DLl3X+Fh;gib^CsuE2Z%4y5?=agF:XV"pS`u7<]0T!dS
A=th{"nSD0y<",Ci*k>$hCo1of,RkJ7?N@uBE4M=wg}f![6Gn%"_mqpHM)hMi:~R!Aila>wR(nZ(7Yf>=uf,/y4$hxiw!->v>Dk#U%0l:xF3tXnnkdzO{B=6m5kburidMw&Dih`
;.3Bd,cKu3"y]y&#X][/*2,?;.hYN0^L.9/6["y4n*c:[0[n`:6XeNu@8d]
QF/Y
5Yg?)hL*T9)$M(Q`.=;?p+0pk_H;y^a=I0F,Vb?[TeFp*XfxdWW["pF*3,sAV.1)8t/f:`dGg-S8Bd/=c;NL
-`x-RMt<{*B!tV"652%wdIke/iUYDmxoR*%FD6^]b"Do!u,>zWb6I(rL_#}';case"ja":return'&Zu@q:wZ[1,^*mdN7vvYnL>vt(P/Wh<Re$Uy7xEBJ)UN]IcK}(69!!R:+"3x:O[eK#gB#OnF`l{wC[IgfkR<Yk"XK2Tron0
fyVXiUF5uxqL$BAMd^S#=,g[D*feEUXu2vQl#=L/^6"`Uw1&%2@4kBuH=Eio
K*tAy-i6;{6|GM9$uLqT"s2]tIH}&$kz1M456lw{q(o2jd2Z(lR4x!k)D]t"nK*uP_ana[s|cM72kQhVi2^DpY,X=J7mF<+3Hectthyv-qS6p1@p)p0(G2^#rc5m9c4a.gS8e(-0nea~K?vdw"lG+"@!UOTRcC?5;LWD?%f+cn^Ad_HBmHN|(/Cbhtp!]Ahg^
x"D7i/_d@2%7W-_yd~upJ9$^NvqYE.!|[R<<wYY~Yju82Y3X8?2fg2;m+Bi3myy_MA5!egGn,][BaK6Qq5B5++#g(oK:p"TO-ZW7FVPkISXt)a*9sHrSB;22yb+RrjppxrX|X^pfNg?+J9z)u8(_LNh]%fGliNSK:*[>b4j4p.DgfF2P%1O<W_pN3iBmJOr9a=Au7do]#6xZ+XR]P{kcMg
L%1rnd79<^tC2LSsVEg&
!9"]yn%_NDMP+CoiX861Jp!X2%BC`Y(fgPaK
oN{LhVl9f8gP=>|.3t.bbQ2l),Lc(rxcH-?X>#"lIikL:5HGQa#gKx,w9(FoS@Vj0O+<D
A6,IfUa1NHr[}[[Avn,B.MD-^?tSy1%fIWBT5D+tSsio(*RJ&1/B}(!2a/R>y=R9Gd^os=s1LCne
&u::F!kHNCe8F=+x_9u-f4fi#]fx^w$bw->LXUUDVk!PX3$T)2N2+*AK7;,1:6+p2RjgYM>P!l/Eth[+q"+0mNKI"fy"uqC[7
:~UcH
B
wQ,tu4#vl7B$-A[h!aDk;}$}"Xl,4>,7#SlgFN6<J8!/&mp1m27<JuEM[>N55mvsy*-r?/pOaPpY0FG?ZKa%S5.$W;XSL
Z{.ZeK)x<@r,l[aY@M3/%%UhF[Nu*xX|x`cfu9W5[!&oQo<R%v$jTM&`4gPnojH[qqWWcYewPOjewp!N/,)P_$pxn"GW>Dva-ESYho/9C*[q@A:^Djo-m;HA#:IHEjiEN%gFS#:oXVih.thaY-EZ`Pj;)A6kJH0eMk%%XI3+oyT%90"sUe"`*G$HaM(6[*gQd(7n/:TB>o%,$=tp#96JSPO_y8v_UJfWNr^#j_CfQ][S!-/"/9A1kH3pN5C5G<tG^"x98/xvgI&aJMSUM,#,+Zd)Re0Qw`
yhj$4,0EicBbfHyDuz!Y^T$hR+d4k^P=Po^CIZUrQ2VKw.ag^-e
0d,
8aJ@YJ:!TL3b=6tQWQ)#5Ux.o7V*.c-Ga%/A8K(9*Zp*|5dGHb}oD`|Qv)(*zUk?no/IJRw7+@%($G5u?d%i|nw9eLv]V`6<]D.&#[08sfJ:U=6NDSf0U9*7s/J*<3o"FF;nz={>3$?14/}Nok<OCNF5@5m__+:>-cI6rKFgj=ZZg1%9%`WwQr3cIIYnKe
WGhbFFUqhMY4Fxrbd
_kf/e3(uq[RTm{Z0V(q{aVp")1?*.~)*gc$/yX241KR<?;d-_BuqO{e33:R;/}-"X|#^fyFFl_+(,L,L&HgG1f-zaKoY5AyC>ayK3`Z*I/QNw1q3v9wJg=tsZ1:R,QEpK[i[s~wmM
cULOMPi^Z4ID%8/cT:ZoQ}f(PlM51i;EjRq7(QbH#BswXXKhK0lkai8DfB5i#[a9(#KeGq#a>&2TiH=,HWOZn^WsGjJnO;*MWUWCx5QPZ(:yry]V0R)-S#ebQvSNxaQ}azTuuNS:+`k%#ipQ8A:D%
sHaaT|5FAEFQ=By/bR:lf}wQ*o%;n{.n8q#dov*gDq$(FZ==pC3Jg&YA3c3A@SQQLjm~6}p.UFn}j+8zZuekdS$XUccVj|phMKQvP%
.Nh;5ON4oe25|,>Nkh]PR-7buo}sgaV.c87L)(6jR={)~`VTp2fAsin6vWG[SKYpnBHt"h~VoOv1OgnCk#h4e+$<L/nX(>B8fsoVUOa?ih&r-UQrUdma}4KnM.+&&<#AZ&-j.]^Q~-fr//f7JP[-huaHY$M9fC>7*f3`-`W!1(_xOyzo5tN@Cxja]G:U2Dc/6cYR+`-;X?mpER[0hT<ca
F[-9JlN+s<-JA2^Aijzx^EySZ)eq!j^RtY.ijHWJeC9UgSfm|WG]Y5Kia#+?A
-N=6HR}_[^2F,]4+l]Fi0"0q_SO4_HymzNR6&<T=_F>Rv?k!vueaV!|=".[9ziaO*;P.)^&7+^i"Tr/2-$Br[Tu-"!Rk0o*0=e&R!W^=z#;]
@aq<xpDxMq;lW=DU+:YiGCaaq8czguXq7N)A)td]ss0+k=+*ny)Fl+HSyzkX
kj+Msn,I[LP*(Y<%m/K_"3]w[j}fCr6[R5Rb)38[_Px2kV>sCp/DF8kf4eeHhD:qAZl[H
)N]mo0#P0>>Ww)pQ_7nIA4nApK#Ze_<=,l3>dK]$aA$eqsAN[P-?+YH!|js5.6j
DDn(/bDT4Yd?&<$bZNz*f]<tyP;Mx)$JGCqkonG1;WXk;R*"5O",0KbNsY.
,x9bz6~Dl]db{>(y3+5@-erM_wJru=.(HrCIc^5NMB~wWbJF/.ZX{4CrV
+3A8g
oC286>B$T1sb?acvNo?Hs(y0@
,boYuQ*4ROhl5Rail[x1d2$R>N5uC)ANA;ky)ro)ygw&Lel%sC*0vLMU
ANbx8@CksMw|r+U+s7uKcqo#Bg3<RQwu=C#tqqOl>C@]2J@"8
-LpdQh5@!DUS^{Xfu0w*F&n3)sT|Rs^A2xZHP6RobR;})LkNwHqjSjD=ywiL_!;!w1r&+<3?=XazV*%`UN*^4afzdi#Xj!;{$14+LPUF77n.>xPQ*Mi#sd+yl(Dw8WgGGMK3TV`&l12^jTXVX5>BIZ)qW%C*,=T(b?iz(88(F$D~ls0a4v(Nvn+oZIw:Yaq%X?SD-x-FZ79-@j+v6m+VXC``;@6n?oBC3p6*0K>1K]:%_YeaZ/&W8,#1QN
l(nKhoL-LoSH"VT5&^"i?.u8aj{$Q4CISCvX&oe%cVpB2+S`Ti[b=JRXw&}J,X(u,6F7hf?%BI#G?lm5ki9t9b3(CI!Sdq+LiUa&hLt6"y.$w;W$$kq.Zu]E?;U#vl$haLC]Z^cfM_CZy+DkA2|<*c1(Tt/@Al0g/<Pq^hifppQ@|%@/_4ZMrp
",
<8,ZHNQ$c8ArZ9-4vh1#=a9HR`$#Bl`9kUoUURCGd/TQ4LfAv<:wM.4((LP73p+5?!*40%:TF!3k4pIbm&b6LY
k~CVWu_B*4MCRJgTOzDC,(n<Q$XQw{t`/x9E1r=7fon,?
KBJzY"^pQ[]on:,n
|akTk/DoY[tOUy
x3jp&0E8Wul`A*rQVJZ5[F-_j{U^AkH<a-jrh}4C1,UP4Mq]iOSz3N:MgD5^cc;fyRKUqx[eM3]/KV;*t9XFO/COXWFA]{Bo%+htsC7I
_C1?f7t10R$I"L(q4H)O@3hHV/hDYBT9)hZ^T!A';case"zh":return'#UF01g".WGlvhGW8^82yD]_vS
x_tv{CtSWo*/--="2*|$tN&.n?*:p&S-!#v*C>rP~`W9>yFI!N[@r[x&MV-tSY&yV+lPI?kWDR0+VlgoBgNEtOx#{E%
K/XD&gYA]3(M:/&+cW@rekQrY:gT3EA<Kby3O?pK=[ywro.vYT$.yW
0z(M.qS0?UVNf*jXZ"g`g0jpI4HjeNyJ4Z]I&/h}igsi39xbVx"a$OB""0?Fm&n):wfb+@wo5s%:Ba5L&7VPefXw8eXI;W(RJ>R)PP@f@&toL#KAkjd=5TnX+M`f=LGP^"&L
Ve$
|;A`;o;%}HYi8BY=|vq.2-2tAo`tPq3S?v-/M@,xXO`
eK3Z>kZF$JAqB
CW|a.5+y!]HJ%i"y
d[Y`+$3I/4c=LAOeq%+:481SYG_sT.GoSt_a_WoIdnE^-nO~PC9x4<QsLBNaB`snRkjcVW@R3kXKW/bFZnug^`,F$"h)`[@$?kk7r097^KS&,Vyscd8t$(vyL5b6D6c-t|:m8+d_!=;=T&]_ACT-KKvX"|g=:GK!_W[&AzoN=AgKoXq48}8.tr2~kFuinkDG14vjx.5/vpNP/<L^Jj`O?qszqOf?pF9TlJH?I`yo*P1SA&cnXd0`r9yh[N>n4T.b+z&gLT3W#sr~]h@"n>*/]UC=>)t0;P
Fd
O/cVp5PgWGsS(,R0.IELv[N|Wp&C`s$xHV_+jmwm])L5>GC#iR-dTY3hS:5w7p1ZgAQ:M/;$P:Z@xoK8]2Z:0QndPOG:k8WXC4o9SD8D:#k5g=mcf:FrI![W!/42ZZ1C^odZY:iv:BT$fPc:NX9|(t:oW)+{@tX0Rv)B!wYaT!g2#amAwJ??l2&GZ,?|"m_ah0aDHWh^x|&zQ0(zL`L7$k2]U-)Fv?6os0xVwSY@v.ZtMh3Gx|4lg/F
4tvt>HQuWP0<W>O4$W5?Ciiv=<oM"P({U<Z$*~(X<1[RNQr&*+ovEPMY-gpy"x0Ft}$;_zK%2m:4],Auh~NcJ0IB^wrRcVTckivkjp2}uz
@=Poym@A/LWMb5YBYX4P<@{Jvc4cmd>f}ywXet#qOd;SCi?XN!3UQr^@Hum3;u9vj>h]n/W(vl}t5?h,r)jR!BhNr0v+{)p./#v26P*ZeZ*czV!@`FoB,Q4K7Q-Ptj9y1;=K?c02p/jj+W>+.#hTUPRt*pN
}
[$:<trwya*-Jo9(r+#,Y?u|NNhJP)<"dbQXf];,9__cEcm{4RrI(r0CFinX
h<?:AZYeG(cg0&oyK,LlL)J9Ae[BvR8vMGGKMggR+g$^yBUV_[Mr2j20RtZI}y+)mU+)lXx[JPahs9jRC@=TO
7ma+^ABH:u5idZT=0#ex#S#
Z4vb{z);akjJXg=B-v4fr6i1T9>kdSSfWXACdEQww0577E^@UZ7?I@@L|J`]/v<7{eahP.R;*JIlYAzSIa$lYAfgz/3pmR=Fu8T.5"xU^oa%AX45L/T8Cd$N$oBXJFM`6DeiQ^%J`B~ch7!_o(m8Nl}`4GLhv=ldug?A]
-vX]W3(#k@FkS&yEyn9F8weB])R]$s8vEf|_%$EhY_w1p&SRO_j:PA.d.]7,U0%*b5R4_Vr"4H2C^]jq,>1ZfD~HFF}8$)yCuYPcI,_(OR%8;^_`JGl6EsSSLJA06Z0fHtR:T4P6lD/Ys(UL|=?@=/xO-L}m>&%Efb;JP<rIQZ-"EvdP2d/y1sjs0o7!m:/S>gNE29o.*gj.nI!wmFYb<Ir[oYElhK.-&pBiRuat`q2eHPmmf9!MDAC;XD`B7kQ2NL.isl(w+,sz$B[p/@W6dwo8!,r2G`GNX!fN6gs=xf<GJkMK511,`;p=iM0tadlC~hjW0PEfWC<M==Id-d*m1N3&e5Fdj82$[8iTlHz$,H,Icnb)TC:sk(LlENV9.mg&3dAHv<3#)1%T-
rZN8Qvf81z$]~A9tzqO#{?H-W+48*[7E&`q6y[m`[j/U^]>S2gc1%yIm1JGnWQ_@/
sD^DedB-1CJh,a!C>eLf@MNj~=?eo-U&f(}@g=TB%jpxePLRF(q"v.Dm[dHJ<c<#3i3Yg0dyE8u<|ecebqs0,L=%TY)^~i%Wb[SO2f(&!^
,iO0Igc/A0gmK[WS75-K]Ces!*y{k8YrJ).{Q^0Nluw^?sN=e%Doi(Nc&V3{56Ty
=*%)Ea|/RQ}=>R^g{CtoM*]QXTXf+WQ*^IXD&VFLUz)uXdy:W8u9zb,XEFfEG20E"kZ":p"tZ%<L&KA>j-:ZhO|"zYxM&Hu4!O<sj[vP`1f5.;C;s!cD+4+]pn@!IdL2xu
hUEe83.OIe
uBUZ+W2ShLJ(,2b?IaMYE@=w-i297M$0*jXl]P*mgWy=?dDG"@AlU7>O:kNrD)4^nTTGG,yy9,j?ZCf_t)~vvQg@(/xck`Nvu)lhd
u:uFcY}W^x)4/"-5KA(g4"*;PHs-?=/I,hO.SUdH0Gs""4tQ5?NNUnR&DXF+9/T_??JI(-+j=pk];@7jDlZJJW6j&hOS^b/Gz`MIcW[BLqxA*>|Wl0>B2Z<Ch;_nm4tGk<z(#VX
o"@dXh4i{nY>DdM.-=z/Or&^]anU#R3l`Nv/[mJoS&;8-b>G}vRKza
417+JSC~]-H-Iy)1y)4ID{54i9+v23HIqeH:@n8r`l_MI<JiZe=I$y`PldAE
^;(1#Q,hHVRVWvhDUi9Its]c1P9[?a](iZC`Fiyt6[%3ggOG}c5VQafm.Hnk=yO2{m[izTG9t6U>DQf&lQTG[,u*YI`L}Jo3N8e]O(&=K$1dlK="y0$0[edewjJ&5M4g)JU_~yrl"#X#ncIG28U_`IT;-iG#x0J>/xcQf)?qaEi1ZX]>5Q2wIHzA?7^e>T
W<)#OwXfTw,g0SLb1{JHtr@7F+#C.e/<syEoym6]*
^V./r~+~A3jOCV_>bx]mkgth/r;|4<rf(;^2)WfE).%Uq/kT,>2&KW<t1f7{%pTu#>Mzd>Pw7Y-!UP/!]g<q:ngqr5a7T"03QZvpC5`io1)v62mpal$rj?[u<LN035uBtZ';case"zh-tw":return'+UF;2lMn7@vf3:ApKRy
@h3o]e/SV`f(Jo*YwUv2|aL:tJ+-h>X;#/7][
J1Sd8>+u=h|Lo?C7YqNNWtlb2twBpP%<kmQn?vp<xgIccH.l?_^K*)g25/f?ahM8`AN.#Zf42cVEUh+ro)@b3e=KAIn4Wi+55^;-@I3t(J|O-^FR+4lwN0;kILUJ)E!4&F]UWb[*{g&fye:kJ+>3bB`oZ:b:R?_%k@El;0s9RZFwIbjvund80a!H3LYN(x:AFpdv6Y"+-[Z#My&]tLG6,&K<>]t_J
*>Dnh^hKjkH0FZ-&v^`GfDAi,F!64Jo6<8
<<AJrKuNhc
#3{4Q^XL7%_J;AcjCJul]r+Oy8q<u#,I~.AEZF24Dhn7kn:X*LYllr4NpgCy!&]C4bYX_L;H6]|sw,[g<K(2"AfA[Sjt7EGhL=h;2ugK5ia7:X+c2isJTL<NF6^H~qd7HDat(Th;SaXLWZxx~FL5}IJ<62/]=U7_&Z,yl.bFeL
@.ZxE:c=>d5L78j@:y^}Y/kDW+J)JCl4+Io1K4Ka+N?}b[q!mYBCKLL"`9p9W~bWobb,g:T[xHmq.4C
E!d?,`@R"Rs2Q0VW4OBTLIO[xkMWI<99<Wxz)M/4+ra`C?Oao+({yeJ4?HUlc|/)(P.JyE/>!CRp&x%9,n`HXv)e^pGaW>Fsq8?<qX7]c6&M8kSP4?^arDb5ps
Yi?khL2^M7Fu-
3sM;!q2ulVr!?pZ&Y<^l6+K6}R?<yJurF*sKisQn16BVI
kBOn<S5h%YKvZT=N_w//hamC@^#SgtO
GC"<aNAt58&+FlL;PFgxC_,A.O|h!1xu9"YOrh0xib+uHcFen.{l&x^)~fD;pn/^*Y8G3L29WM)?w?fkL&d_OIOAG
j;d.>AD5}?Bmw1P?d1J+`iI#GAUqg0aSR-8y%KKb@pm;NMYn3YE?L%U
d?*rdj/ngxw/T2"wK?@7MFpS_XJ<XZ8w|
FSrINnQcKB<o4CHv2(Gen.#3"yK2*:_Y~HL8}W+0/8Ka*>UXqQ*mVU4LnK
-NF{k?)+^`Q5UUXgpNsw0SDt=*.AR=UXp:yVW)ruD?>5,s@wkg/wY;jSk@ODz)mPh$6&#Nct1f2Au;S(&-g
e6tSQYhi@
k9`fO]JcT{sRHviA)DRt
1>ddGgg@;4_^p8opi>gEvcC${urw.TdY;e->b^A(~>bL5frrwc!fE2yUw%$Oh@N^/>-5b7U:Up98CyfG1w0Aab;+VQ0msjjAOcS<jty^=B^VU^m!Ju$GQoW?0`CaVOetXp|e*-/QPbYkO,nc4M5V,="UYc;l,y6Zjr`wJgut:`pG4;ZAD@cGxBqHeMpAA&OG7G+o-Co^R)ZU*`h1/YQ6dd;W%<~(BIp%a;IGuMSdC.l$Mf^")GYK.E<,{B9,sI%3)lmGm=z+FxL?K0dq[pkWakr<O2q,?`@_vZ1epRiMzW/C52F4IE@j[ncjxxcC^0no_[;j3>)#kFQpUv7fOwfA>>tw-IFBdd~]|")Bsy|D2CH^cXR-)*2*/"0R";*:BAaO/n1?f%{,OC$yNP5#^O7
P5Zr<Wm4r
ty&gN-g%KU^8JvD)8!_CyA]I6*o?egf%ydAa+XRdDBQDm]Ep2@&sM=ne"op"SNBgsr>hP/47ad5=mys+*Q-ev@>h|X]rVB&#/Mvm5c-;dP~VA#h]h8$Ibx*o<-<V:TjeO;xv`DXPgU3$8f&C1EYZ
*q./U&m%#)$$7DAyl^$6OyZ(,k9cl]cO2Tp<a~sj"#E5H
a>-V+-;;N.G#MK9=Y{CkquRP!Re6FQ^#B_,Dq9B-yk6!@k2@z)uUT=So<h:2"?-$bJ)C:$5RNZQAAJbyvW@y!KV,<+xX_i-/O_;hn)O{+1S&-pgr!jA=%IK7LN%FlqHDi-4sewcOdkd*(:+?=CVXfK7SNr9)">C)$-i~-Gyejn[tME(Yj3Dv*FKmub>)HRU6O=$Aue&E"SxgowLZjNq2p&-s8.x(PQp_"zTM$hI{#s"[NgCHe
;#%y?U.;^vbft_Ia?s82+4JKEk_6`BFh`e&)m6%**;rmcj75b4loe%k>2AU
)WQK)["G,zhWP<Gss~:oW-4
E!Z}3vvnBf)iPn".3E^gCB"s!6,@V>LOA#<AjYc}(ivS^wRSS?GAlB[MK^P_X{M`e`(X)YnU32qkK}*;
`%MU
B<n+htIL!c.klI.@`D<n,$b"&awSOb
6vt%M!Pyg60R.b$mKi@g*&9Pv&PL(M~`O_Xr?J]UbS=->RhCQyoBn"sowyH9NTL(?w9RS4:9jTN;GC=eyHqh$M;502x#)31g70iT,v;0nT+OZ=aY1`EW$C]rnR!N]iMd{-v%Pr3R~,6c3>]P<)KEFm$CBLnbh&rePRkNI_G51C#=QmL
h?3bHU>"gW]u]-$Hv;nk47o@GxfeqPkCnVz4@ddq)s
4twb.F00R@A1@lQytiai/8UA-POp)N1^MM1*.>jZoi>"!DQj%4w(M`ZDlGII<ITmy`2}vviL/IEH]GS*6WK!`c[=$sNy=>%{PQ=fU,@[V;n]W*SIdZOKr]i@F~,4K54rE!d~DQNIJqV=Ppkq*jcQZZq8-3lcL|P1t698xl"2S4%V!6qMt-1Y]ckb#`jFHa(~vMi:%cIYFgp4<kg4;FWu]YoOg#Auy-)EwCNjLjAgRT)Z&vWF*pocrapRVPi[-gItw"!Ei+lYH{`%20e(u,5+@xO.Wd
s*x1ZMQ>fc,+Lxi".JWMg:H/#]eG2?x*87d8VHF/J679~=jK5
j.B2n5[9;%3^PgI%$YmWEP0j`Ga"[//H2c@$
T?8(1ml6Y+#h%s#n(Z3LB_pF
9@3nLGt`<
L^"E.8dH
&qk-7x7=iVt?h0d2!Ju_7D(>3
oTqTUwgj@F"nt~KIB5SCq=6Rd9K44`*(E/yw.o48dYt-264yt}""844`>V^uL^OKVt61L&0[Kon`G45kcMsx)OD[_:tCIg#{Bc#yjr<*Y"_N8L/57YP^JIG5>w-Enl81NtcK(}^cq.O_ucsoTZ[0#L7:Ese;
B7%dQo"r$IB(14dCYDz<7/Z<3K-$~XXH!Sw"Kr[w&mTQK6{g?3CR[nCOTm=q7s7[J+0
wav8uvN/#aQaX*5QQR+)YxKvI3<L,Popu"w%W69Ng
WWGyw2R';case"ko":return'(Zu09h%Z+1jf3)
dKm%3/6*<MjRKbx,n~"vNFZ^;+lmag"d;-Rek5x.)(_=8fE@%Gw)-zaW*53q=w2~^snO"38skig@3@sT/G8wm"V8+f<bShZ
Oo@o_)&,
^>0p))cMU=Zk.Q{#c`>:yaL<OQ(H(Ylcp?N^?nqiK-#iKf:BR5=uEgORiv).6V/4:!_t4ZP>Z[Joed<k%I}IM@VoQfmLihY4UFU*o_%mfE2/UgiQ68R
vFllDuq-FV1YKoXr
.Tc"=dj4H^mIoWS{
*hqXt<?0lk`pF*TKN#rUn3^A}Pkv(Q>uNwc*x[SQ8=?Jg[>Wh8LU5E~Iv0}dvq*5|)!*2s>>y*f^+bk.IloIN9F>sh9wQDK_#tiQPqULU(tx:gby7HW(A]oW8M;,z:r4U/)PT(2epwN,7v
]?[D/Wk
=4vp,iRH=agQsc
b:tkII9Vy[9e@pjQZyHpvYRR]Q"iG-MWP;jVdtwN9&vh~2t,XCF]2[C=lgP/HITrKVrSZCD":PnL+Kh840VdE)k4(`:
c00pb!]$8k6Q#:J(Koo@AEAfuF3*N]?Dd=La#"Ss>/IbAl!$<@OpPmJ?K={#*2^K$I]B"A.3Du*tZq|:4Z2#v0*D_(vkBJUd9hj(vtd"LNiI;RR(Itavd3!RRBm_[&N#E8E2bvvjwg$,s?^YUp4#8m`?i<Xa`*ESFlA5NNi*>S`MiY!+bmb"H^!"T:a-4KS:k2k:UH1-4+oCoJxpnlU$lg?tthS-s0.fds)NX_ONOV!?zoWE%3?Y2D_n)k%l.Wyh#Tp9Sq`Tkb576
1IC]%fd+T6.J7hqMbFSfxLW`HIr_!YUVEa}1gX*^txZ6&NvN=t.YeCl=lH_rS,DZUTI8-S=8ydVC]y
>ZT~.6_!"b+,O;,zpdYVo-o>)6l^ZsU`hp[U*.EXehPhBlYF/=Q:om_k9@B^P3h,80&CDGTVkc2a2%DF,@`f
q26Wa`A>;oOFP]BH0&f$%xWdIG~wSW!r:1@e6wZn_=1(K2:Zx-:5I(Df)j8-sRCAf;QWs;Loxh>fYPw]Z_F=yvm"d[tv,4_sWqZ#A5Gv3[m:jO(H18+/4Fwit%`9Z>?GtG3xJ.nY{:m"3Y;S,yZN:GkZxKvIkXzG+dmg?&s)GO>Ps%zqkBN(gJU#)w8H(c/bF$zH/N5;|?2h+U7)8*]Syc^C%VZ]U4$VCK/YVM,a=w}dAo+"#batfXvM%a!-_c}mIqltoj+SmP|dr;GGV5i)QXE9EBg$BU;p7`ItYKyS8Ouf+<gbD%iqe,QW_;tqu++;j_.G`6/pSgnQ=?>;R$cE$
Yu}DEy1g];I:c,~>,Q`:-,q;ZjF!.T1QTF[V]wyOyen6~Pq%m8*Ya%or&-?kao?DPnN!S2#={^vC)r,!ckVr8Nf^hLpqKHoizsm3fc{S:6;wURTBJNvKQE{l`$iQXp*(.m)EF($h=dm^[RSI3?7EF>M07$j9qxBpS6~5q.aC)0{yEFU4d5JG{=rM)L`"#x,M3%@+o6(H_.j>d/%o=Zy>WP}GVWL5KHL7(EqytVQr-M.F<<&7whVMN
Mh{TQ-!a,9Kmy4Obq6Cn1W9:hrjB,`WkmfP@v2HkZ4#)^59/LC4]W"echNn(HMtW@@stNSBgZ(m7!Kn+u94q24gSTcq0~/aL&AOTi90j!4#JL&VQNgJ@Q!=gT?`xWWV.;SV
Eb)XSo#quMK_zUIgD6fIVD|)YX*N4Mi_qGK/^^$]kJ<t0I8CGJbnnP1dzMkom5W?>c#>mfuTe378>^/&ZwF$ZK}=<2~JtM[7>^>VbA5V#N/.!yXGT^S+Q75p]!:dWX;GfAf)6OY4*Q._vA+xE"S-ZHM(JDGtb@vJS7U-eo:D6lf&0yrk=ryK#hiP<97:6JJk9!WA~:hBg+z0^&Ye-T4c&T($8,5NE+y3]
$Uc*;7]o*<wd-+#l[QDX}az6H)jbA]=)oKf8uqe)(D5)`(]evEA*A(yM?ROvyYNEhF_Xf$~9x<
1JKghJ%(<|^TD^MJZC?q8Y&v:BHSEmgJQ)$(VUh]MTe"]FO0g+s;Fe[
nI2{(Geh8^g3g5DAKUgA0o_gCO;TaP+?Q)
Q`4@r7IG_n-R^g}wbt(<JfrZyp(m?>b_+bWWNeZ0l]/e02;td8=_H5VZ0lnSV3S5<)I2@o}S:U/p+@WBDf5nPKc4}cP%m6cV>3Q-2e_F{n8^]<TAJ>`HgmjAqXDy,S5wN0Kb:v<MDlq1d_}I*EpgbkbJBJ]/^Bq&*qq:s?d
p
u8|_}c,W?nEs]#@fnq.vN$-!{^Sm@<{^4egVer!^ZK})e+!S$b50r_/]rW[FzON<R6,tE]|W?o*_M9ga$GsZM<A`0)/APvWU1p*nD;`dg^*<2pDMt4[Hab{Iyjwe>pC-m22,$jb:`b#M@qcg+T2mu*S40!#;)3#^
f
qT"gM1
-;n[vv.]ArB.Z1H(%`:(
FA4Qw[f+ku!xJz=T:_-}V8P,Zk(rIEC%y{xV$2CyMcNLD4L`<cxV1:JU#vSju[tfcq:+aiDo`v*UkH?UQ~Lntc4,v^0)PI/WM,$rR`>g<GTJWmcS4:G:CB6A$Eb<%Yb|yV1R2$[GI8bB.WQQ%{QVe/;|"]rn/TE-Jhki+}
(qP&)T)e)E>P-Hvxlk:QEu<)G<wkZsJF>ydEf>mRPO@H>F)^^m&BEqtf,6K"">mTar_kXd$D"KD!(b}Q*WP"q7H^G^7v$iTDqUE)J@YLHE&0l]&qsOt[:5p6nY3cyxK;Cr&aGKDqN/y`(]^gmU{jac_92ATIQF-;pj
W%3cM1"MI1w/Fd23uepk:AP8u8xrFCsWR~)*vF$vVQdGiEM-O,(=C(SIHq"BW0OWRYr2%n7?W
?ItyWveD3>N{W-jb0UqK(Z,.pb!OsJ_Xra;-s]]<]sctq>"gryrfj!hI^ot1@]m~,3moyD=&^IkZJZS2w_Dc.:^W@HFJvvt;6~xDl+#@>T8zlFrMGKZ5NLu=j%w_W58A`Ns);g$<C{RYC,R9KG
VF~0$+ZkRV,ILIhT=!y4YQ^uX->3`fq;[Z<=~_7Nr({g5pw4+=LM#L$80P0/%c2"V6k-Oc?Ikfas>9~PH$Q$Fr>;wX5(n^ByL6Y!iaocVKFAUZiO1+0r!"g$L^pv+oeNa;".4P8L:uO2|))o@<cb2IBLq){eo#a0X%XCz@<.(`yDp&3u:43WF^"SvN.U^7>G9b$JIiPX"8-=M`fK*.]rq1)4~4$H/Bv2-fnij&EA57yf<Fs$vjvaup8Fh?*osckZF[di%Em[EKit9>SjLY>@q8`Y|COHTQd%kUhKvfuqo0MI4K&%{XmL3@-oSo4REi9%1M!BTix+Mb{L!P)z($(';}return"";}$Jn=LANG.crc32(get_compressed(LANG));$In=$_SESSION["translations"];if(!is_string($In)||$_SESSION["translations_version"]!=$Jn){$In=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$In;$_SESSION["translations_version"]=$Jn;}Lang::$translations=[];foreach(explode("\n",$In)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$N,$W,#[\SensitiveParameter]
$E);abstract
function
quote($R);abstract
function
select_db($yc);abstract
function
query($G,$Yn=false);function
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
dsn($ld,$W,$E,array$Xi=[],$Bb='PDO'){if(strpos($ld,"\0")!==false)return
lang(32);$Xi[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$Xi[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$Bb($ld,$W,$E,$Xi);}catch(\Exception$Md){return$Md->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($G,$Yn=false){$H=adminer()->executeQuery($G,function()use($G){return$this->pdo->query($G);});$this->error="";if(!$H)return$this->store_error(false);$this->store_result($H);return$H;}private
function
store_error($I){if(!$I){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(33);}return$I;}function
store_result($H=null){if(!$H){$H=$this->multi;if(!$H)return
false;}if($H->columnCount()){$H->num_rows=$H->rowCount();return$H;}$this->affected_rows=$H->rowCount();return
true;}function
next_result(){$H=$this->multi;if(!is_object($H))return
false;$H->_offset=0;$I=@$H->nextRowset();list(,$Dd,$m)=$H->errorInfo();if(!$I&&$m!=""){$this->errno=$Dd;$this->error=$m;$this->multi=false;return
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
fetch_array($Jh){$I=$this->fetch($Jh);return($I?array_map([$this,'normalize'],$I):$I);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($ek=15;$ek<17;$ek++){$I=sprintf("%.$ek"."G",$X);if((float)$I===$X)return$I;}return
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
jushAutocomplete(array$U,$Bm){$en=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$en[$S]=[];}foreach(driver()->allFields()as$S=>$o){foreach($o
as$n)$en[$S][]=$n["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($en).", ".json_encode($Bm).")";}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if(static::$serverFile)$Ij=server_parts(["path"=>$N]);else{$Ij=parse_server($N);if(!$Ij||($Ij["scheme"]&&!in_array($Ij["scheme"],static::$serverSchemes))||($Ij["socket"]&&!static::$serverSocket)||($Ij["path"]&&!static::$serverPath)||(substr($Ij["host"],0,1)=="/"&&!static::$serverSocket))return
lang(34);if($Ij["port"]!=""&&($Ij["port"]>65535||($Ij["port"]<1024&&!in_array($Ij["port"],static::$serverPorts))))return
lang(35);}$g=new
Db;return($g->attach($Ij,$W,$E)?:$g);}static
function
disconnect(){}function
__construct(Db$g){$this->conn=$g;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$n){}function
unconvertFunction(array$n){}function
select($S,array$M,array$Z,array$Qe,array$C=[],$z=1,$D=0,$mk=false){$hg=(count($Qe)<count($M));$G=adminer()->selectQueryBuild($M,$Z,$Qe,$C,$z,$D);if(!$G)$G="SELECT".limit(($_GET["page"]!="last"&&$z&&$Qe&&$hg&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$M)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($Qe&&$hg?"\nGROUP BY ".implode(", ",$Qe):"").($C?"\nORDER BY ".implode(", ",$C):""),$z,($D?$z*$D:0),"\n");$this->query=$G;$P=microtime(true);$I=$this->conn->query($G,(!$z&&!$mk?1:0));if($mk)echo
adminer()->selectQuery($G,$P,!$I);return$I;}function
delete($S,$yk,$z=0){$G="FROM ".table($S);return
queries("DELETE".($z?limit1($S,$G,$yk):" $G$yk"));}function
update($S,array$O,$yk,$z=0,$Jl="\n"){$Eo=[];foreach($O
as$x=>$X)$Eo[]="$x = $X";$G=table($S)." SET$Jl".implode(",$Jl",$Eo);return
queries("UPDATE".($z?limit1($S,$G,$yk,$Jl):" $G$yk"));}function
insert($S,array$O){return
queries("INSERT INTO ".table($S).($O?" (".implode(", ",array_keys($O)).")\nVALUES (".implode(", ",$O).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$K,array$kk){foreach($K
as$O){$Z=[];foreach($O
as$x=>$X){if(isset($kk[idf_unescape($x)]))$Z[]="$x = $X";}if(!($Z&&$this->update($S,$O," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$O))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($G,$tn){}function
operators($Qm){return[];}function
convertSearch($u,array$X,array$n){return$u;}function
value($X,array$n){return(method_exists($this->conn,'value')?$this->conn->value($X,$n):$X);}function
quoteBinary($ql){return
q($ql);}function
md5($d,array$n){}function
typeName(\stdClass$n){return(isset($n->native_type)?$n->native_type:"");}function
warnings(){}function
errorLine($G){return
0;}function
tableHelp($B,$lg=false){}function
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
supportsAlterTable(array$Qm){return
true;}function
indexAlgorithms(array$Qm){return[];}function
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
$E){$k=adminer()->database();$Xj=$N["port"];$tf=($N["host"]?:$N["socket"]);$this->string="host='$tf'".($Xj?" port=$Xj":"")." user='".addcslashes($W,"'\\")."' password='".addcslashes($E,"'\\")."'";$zm=adminer()->connectSsl();if(isset($zm["mode"]))$this->string
.=" sslmode=$zm[mode]";if(strpos($this->string.$k,"\0")!==false)return
lang(32);$Gd=php_errors(function()use($k){$this->link=pg_connect("$this->string dbname='".($k!=""?addcslashes($k,"'\\"):"postgres")."'",PGSQL_CONNECT_FORCE_NEW);if(!$this->link&&$k!="")$this->link=pg_connect("$this->string dbname='postgres'",PGSQL_CONNECT_FORCE_NEW);});if($this->link){adminer()->executeQuery("SET client_encoding TO 'UTF8'",function(){return!pg_set_client_encoding($this->link,"UTF8");});}return($this->link?'':(string)end($Gd));}function
quote($R){return
pg_escape_literal($this->link,$R);}function
value($X,array$n){return($n["type"]=="bytea"&&$X!==null?pg_unescape_bytea($X):$X);}function
select_db($yc){if($yc==pg_dbname($this->link))return
true;$Gd=php_errors(function()use($yc,&$I){$I=pg_connect("$this->string dbname='".addcslashes($yc,"'\\")."'",PGSQL_CONNECT_FORCE_NEW);});if($I)$this->link=$I;elseif($Gd)$this->error=end($Gd);return$I;}function
close(){$this->link=@pg_connect("$this->string dbname='postgres'");}function
query($G,$Yn=false){if(self::$untrusted)$H=($this->execute("BEGIN READ ONLY")?$this->execute($G,[]):false);else$H=$this->execute($G);$this->error="";if(!$H){$this->error=pg_last_error($this->link);$I=false;}elseif(!pg_num_fields($H)&&pg_result_status($H)!=PGSQL_TUPLES_OK){$this->affected_rows=pg_affected_rows($H);$I=true;}else$I=new
Result($H);if(self::$untrusted)$this->execute("COMMIT");if($this->timeout){$this->timeout=0;$this->query("RESET statement_timeout");}return$I;}private
function
execute($G,$xj=null){return
adminer()->executeQuery($G,function()use($G,$xj){return($xj===null?@pg_query($this->link,$G):@pg_query_params($this->link,$G,$xj));});}function
warnings(){if(PHP_VERSION_ID>=70100){$I=implode("\n",pg_last_notice($this->link,PGSQL_NOTICE_ALL));pg_last_notice($this->link,PGSQL_NOTICE_CLEAR);}else$I=pg_last_notice($this->link);return
nl_br(h($I));}function
inTransaction(){$Q=pg_transaction_status($this->link);return$Q==PGSQL_TRANSACTION_INTRANS||$Q==PGSQL_TRANSACTION_INERROR;}function
copyFrom($S,array$K){$Gd=[];$I=adminer()->executeQuery("COPY $S FROM stdin",function()use($S,$K,&$Gd){$Gd=php_errors(function()use($S,$K,&$I){$I=pg_copy_from($this->link,$S,$K);});return$I;});$this->error=(string)end($Gd);return$I;}}class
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
$E){$k=adminer()->database();$Xj=$N["port"];$tf=($N["host"]?:$N["socket"]);$this->string="pgsql:host='$tf'".($Xj?" port=$Xj":"")." client_encoding=utf8";$zm=adminer()->connectSsl();if(isset($zm["mode"]))$this->string
.=" sslmode=$zm[mode]";$this->username=$W;$this->password=$E;$this->database=($k!=""?$k:"postgres");return$this->dsn("$this->string dbname='".addcslashes($this->database,"'\\")."'",$W,$E);}function
select_db($yc){if($yc!=$this->database){$m=$this->dsn("$this->string dbname='".addcslashes($yc,"'\\")."'",$this->username,$this->password);if($m!=""){$this->error=$m;return
false;}$this->database=$yc;}return
true;}function
query($G,$Yn=false){$I=(self::$untrusted?$this->readOnlyQuery($G):parent::query($G,$Yn));if($this->timeout){$this->timeout=0;parent::query("RESET statement_timeout");}return$I;}private
function
readOnlyQuery($G){$this->error="";if(!$this->execute("BEGIN READ ONLY"))return
false;$I=$this->execute($G,[]);if($I)$this->store_result($I);$this->execute("COMMIT");return$I;}private
function
execute($G,$xj=null){return
adminer()->executeQuery($G,function()use($G,$xj){$H=($xj===null?$this->pdo->query($G):$this->pdo->prepare($G));if($H&&($xj===null||$H->execute($xj)))return$H;list(,$this->errno,$this->error)=($H?$H->errorInfo():$this->pdo->errorInfo());if(!$this->error)$this->error=lang(33);return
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
operators($Qm){return["=","<",">","<=",">=","!=","~","~*","!~","LIKE","LIKE %%","ILIKE","ILIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT ILIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g))return$g;$Ho=get_val("SELECT version()",0,$g);$g->flavor=(preg_match('~CockroachDB~',$Ho)?'cockroach':'');$g->server_info=preg_replace('~^\D*([\d.]+[-\w]*).*~','\1',$Ho);if(min_version(9,0,$g))$g->query("SET application_name = 'Adminer'");if($g->flavor=='cockroach')add_driver(DRIVER,"CockroachDB");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["smallint"=>5,"integer"=>10,"bigint"=>19,"boolean"=>1,"numeric"=>0,"real"=>7,"double precision"=>16,"money"=>20],lang(37)=>["date"=>10,"time"=>8,"timestamp"=>19,"timestamptz"=>25,"interval"=>0],lang(38)=>["character"=>0,"character varying"=>0,"text"=>0,"tsquery"=>0,"tsvector"=>0,"uuid"=>0,"xml"=>0],lang(39)=>["bit"=>0,"bit varying"=>0,"bytea"=>0],lang(40)=>["cidr"=>43,"inet"=>43,"macaddr"=>17,"macaddr8"=>23,"txid_snapshot"=>0],lang(41)=>["box"=>0,"circle"=>0,"line"=>0,"lseg"=>0,"path"=>0,"point"=>0,"polygon"=>0],];if(min_version(9.2,0,$g)){$this->types[lang(38)]["json"]=4294967295;$this->types[lang(42)]=["int4range"=>0,"int8range"=>0,"numrange"=>0,"daterange"=>0,"tsrange"=>0,"tstzrange"=>0];if(min_version(9.4,0,$g))$this->types[lang(38)]["jsonb"]=4294967295;}$this->insertFunctions=["char"=>"md5","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date|time"=>"+ interval/- interval","char|text"=>"||",];if(min_version(12,0,$g)){$this->generated[]="STORED";if(min_version(18,0,$g))$this->generated[]="VIRTUAL";}$this->partitionBy=["RANGE","LIST"];if(!$g->flavor)$this->partitionBy[]="HASH";}function
enumLength(array$n){$Di=$this->userTypes[$n["type"]];return($Di&&!preg_match('~]$~',$n["length"])?type_values($Di):"");}function
setUserTypes(array$Xn){$this->userTypes=array_flip($Xn);$this->types[lang(0)]=array_fill_keys(array_keys($this->userTypes),0);}function
insertReturning($S){$Na=array_filter(fields($S),function($n){return$n['auto_increment'];});return(count($Na)==1?" RETURNING ".idf_escape(key($Na)):"");}function
insertUpdate($S,array$K,array$kk){$e=array_keys(reset($K));$Ub=[];$jo=[];foreach($e
as$x){if(isset($kk[idf_unescape($x)]))$Ub[]=$x;else$jo[]="$x = EXCLUDED.$x";}if(!$Ub||!min_version(9.5)||count($Ub)!=count($kk))return
parent::insertUpdate($S,$K,$kk);$fk="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Im="\nON CONFLICT (".implode(", ",$Ub).")".($jo?" DO UPDATE SET ".implode(", ",$jo):" DO NOTHING");$Eo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Eo&&strlen($fk)+$y+strlen($Y)+strlen($Im)>1e6){if(!queries($fk.implode(",\n",$Eo).$Im))return
false;$Eo=[];$y=0;}$Eo[]=$Y;$y+=strlen($Y)+2;}return
queries($fk.implode(",\n",$Eo).$Im);}function
slowQuery($G,$tn){$this->conn->query("SET statement_timeout = ".(1000*$tn));$this->conn->timeout=1000*$tn;return$G;}function
convertSearch($u,array$X,array$n){$Oj=preg_match('(LIKE|^!?~)',$X["op"]);$ai=preg_match('~^(character( varying)?|text|citext|bpchar|name)$~',$n["type"])||(!$Oj&&preg_match('~'.number_type().'|^(date|time|timetz|timestamp|timestamptz|boolean|uuid|inet|cidr|macaddr8?)$~',$n["type"]));return($ai&&!preg_match('~\[]$~',$n["full_type"])?$u:"CAST($u AS text)");}function
quoteBinary($ql){return"decode('".bin2hex($ql)."', 'hex')";}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5($d)";}function
warnings(){return$this->conn->warnings();}function
errorLine($G){return(preg_match('~^LINE (\d+):~m',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$lg=false){$Ug=["information_schema"=>"infoschema","pg_catalog"=>($lg?"view":"catalog"),];$_=$Ug[$_GET["ns"]];if($_)return"$_-".str_replace("_","-",$B).".html";}function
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
indexAlgorithms(array$Qm){static$I=[];if(!$I)$I=get_vals("SELECT amname FROM pg_am".(min_version(9.6)?" WHERE amtype = 'i'":"")." ORDER BY amname = '".($this->conn->flavor=='cockroach'?"prefix":"btree")."' DESC, amname");return$I;}function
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
get_databases($ue){return
get_vals("SELECT datname FROM pg_database
WHERE datallowconn = TRUE AND has_database_privilege(datname, 'CONNECT')
ORDER BY datname");}function
limit($G,$Z,$z,$Ci=0,$Jl=" "){return" $G$Z".($z?$Jl."LIMIT $z".($Ci?" OFFSET $Ci":""):"");}function
limit1($S,$G,$Z,$Jl="\n"){return(preg_match('~^INTO~',$G)?limit($G,$Z,1,0,$Jl):" $G".(is_view(table_status1($S))?$Z:$Jl."WHERE (tableoid, ctid) = (SELECT tableoid, ctid FROM ".table($S).$Z.$Jl."LIMIT 1)"));}function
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
table_status($B="",$ae=false){static$ff;if($ff===null)$ff=get_val("SELECT 'pg_table_size'::regproc");$Nl=(!$ae&&min_version(10));$I=[];foreach(get_rows("SELECT
	relname AS \"Name\",
	CASE relkind WHEN 'v' THEN 'view' WHEN 'm' THEN 'materialized view' ELSE 'table' END AS \"Engine\"".($ff?",
	pg_table_size(c.oid) AS \"Data_length\",
	pg_indexes_size(c.oid) AS \"Index_length\"":"").",
	obj_description(c.oid, 'pg_class') AS \"Comment\",
	".(min_version(12)?"''":"CASE WHEN relhasoids THEN 'oid' ELSE '' END")." AS \"Oid\",
	reltuples AS \"Rows\",
	EXISTS (SELECT 1 FROM pg_index WHERE indrelid = c.oid AND NOT indisvalid)::int AS invalid_index,
	".($Nl?"seq.last_value":"NULL")." AS \"Auto_increment\"".(min_version(10)?",
	relispartition::int AS dependent,
	CASE WHEN relispartition THEN (SELECT p.relname FROM pg_inherits JOIN pg_class p ON p.oid = inhparent WHERE inhrelid = c.oid) END AS partition_of":"")."
FROM pg_class c
".($Nl?"LEFT JOIN (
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
parse_full_type(array&$J){static$xa=['timestamp without time zone'=>'timestamp','timestamp with time zone'=>'timestamptz','time without time zone'=>'time','time with time zone'=>'timetz',];preg_match('~([^([]+)(\((.*)\))?([a-z ]+)?((\[[0-9]*])*)$~',$J["full_type"],$A);list(,$V,$y,$J["length"],$oa,$Ga)=$A;$J["length"].=$Ga;$vb=$V.$oa;if(isset($xa[$vb])){$J["type"]=$xa[$vb];$J["full_type"]=$J["type"].$y.$Ga;}else{$Zn=idf_unescape($V);$J["type"]=(is_user_type($Zn)?$Zn:$V);$J["full_type"]=$J["type"].$y.$oa.$Ga;}}function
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
indexes($S,$h=null){$h=connection($h);$I=[];$Xm=driver()->tableOid($S);$e=get_key_vals("SELECT attnum, attname FROM pg_attribute WHERE attrelid = $Xm AND attnum > 0",$h);foreach(get_rows("SELECT relname, indisunique::int, indisprimary::int, indisvalid::int, indkey, indoption, amname,
	pg_get_expr(indpred, indrelid, true) AS partial, pg_get_expr(indexprs, indrelid) AS indexpr".($h->flavor=='cockroach'?"":",
	(SELECT string_agg(CASE WHEN opcdefault THEN '' ELSE opcname END, ' ' ORDER BY s)
		FROM generate_subscripts(indclass, 1) AS s JOIN pg_catalog.pg_opclass ON pg_opclass.oid = indclass[s]) AS opclasses")."
FROM pg_index
JOIN pg_class ON indexrelid = oid
JOIN pg_am ON pg_am.oid = pg_class.relam
WHERE indrelid = $Xm
ORDER BY indisprimary DESC, indisunique DESC",$h)as$J){$Sk=$J["relname"];$I[$Sk]["type"]=($J["indisprimary"]?"PRIMARY":($J["indisunique"]?"UNIQUE":"INDEX"));$I[$Sk]["columns"]=[];$I[$Sk]["descs"]=[];$I[$Sk]["algorithm"]=$J["amname"];$I[$Sk]["partial"]=$J["partial"];$I[$Sk]["invalid"]=!$J["indisvalid"];$Nf=preg_split('~(?<=\)), (?=\()~',$J["indexpr"]);foreach(explode(" ",$J["indkey"])as$Of)$I[$Sk]["columns"][]=($Of?$e[$Of]:array_shift($Nf));foreach(explode(" ",$J["indoption"])as$Pf)$I[$Sk]["descs"][]=(intval($Pf)&1?'1':null);$I[$Sk]["opclasses"]=($J["opclasses"]!=""?explode(" ",$J["opclasses"]):[]);$I[$Sk]["lengths"]=[];}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("SELECT conname, condeferrable::int AS deferrable, condeferred::int AS deferred, pg_get_constraintdef(oid) AS definition
FROM pg_constraint
WHERE conrelid = ".driver()->tableOid($S)."
AND contype = 'f'::char
ORDER BY conkey, conname")as$J){$J['deferrable']=($J['deferrable']?'':'NOT ').'DEFERRABLE'.($J['deferred']?' INITIALLY DEFERRED':'');if(preg_match('~FOREIGN KEY\s*\((.+)\)\s*REFERENCES (.+)\((.+)\)(.*)$~iA',$J['definition'],$A)){$J['source']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[1])));if(preg_match('~^(("([^"]|"")+"|[^"]+)\.)?"?("([^"]|"")+"|[^"]+)$~',$A[2],$dh)){$J['ns']=idf_unescape($dh[2]);$J['table']=idf_unescape($dh[4]);}$J['target']=array_map('Adminer\idf_unescape',array_map('trim',explode(',',$A[3])));$J['on_delete']=(preg_match("~ON DELETE (".driver()->onActions.")~",$A[4],$dh)?$dh[1]:'NO ACTION');$J['on_update']=(preg_match("~ON UPDATE (".driver()->onActions.")~",$A[4],$dh)?$dh[1]:'NO ACTION');$I[$J['conname']]=$J;}}return$I;}function
view($B){return["select"=>trim(get_val("SELECT pg_get_viewdef(".driver()->tableOid($B).")"))];}function
collations(){return(isset($_GET["database"])&&DB==""&&connection()->flavor!='cockroach'&&min_version(13)?get_vals("SELECT DISTINCT collcollate FROM pg_collation WHERE collprovider = 'c' ORDER BY 1"):[]);}function
information_schema($k,$L=""){$Om=["information_schema","pg_catalog","pg_toast"];if(connection()->flavor=='cockroach'){$Om[]="crdb_internal";$Om[]="pg_extension";}return
in_array($L!=""?$L:get_schema(),$Om);}function
error(){$I=h(connection()->error);if(preg_match('~^(.*\n)?([^\n]*)\n( *)\^(\n.*)?$~s',$I,$A))$I=$A[1].preg_replace('~((?:[^&]|&[^;]*;){'.strlen($A[3]).'})(.*)~','\1<b>\2</b>',$A[2]).$A[4];return
nl_br($I);}function
create_database($k,$Ib){return
queries("CREATE DATABASE ".idf_escape($k).($Ib?" TEMPLATE template0 LOCALE ".q($Ib):""));}function
drop_databases(array$j){connection()->close();return
apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');}function
rename_database($B,$Ib){connection()->close();return!!queries("ALTER DATABASE ".idf_escape(DB)." RENAME TO ".idf_escape($B));}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$we,$f,$zd,$Ib,$Na,$Fj){$b=[];$xk=[];if($S!=""&&$S!=$B)$xk[]="ALTER TABLE ".table($S)." RENAME TO ".table($B);$Kl="";$ij=($S!=""?fields($S):[]);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b[]="DROP $d";else{$hj=$ij[$n[0]];$fj=($hj?process_field($hj,$hj):[]);$Bo=$X[5];unset($X[5]);if($n[0]==""){if(isset($X[6]))$X[1]=($X[1]==" bigint"?" big":($X[1]==" smallint"?" small":" "))."serial";$b[]=($S!=""?"ADD ":"  ").implode($X);if(isset($X[6]))$b[]=($S!=""?"ADD":" ")." PRIMARY KEY ($X[0])";}else{if($d!=$X[0])$xk[]="ALTER TABLE ".table($B)." RENAME $d TO $X[0]";if($X[1]!=$fj[1])$b[]="ALTER $d TYPE$X[1]";if($X[3]!=$fj[3]||isset($X[6])!=isset($fj[6])){$Ll=$S."_".idf_unescape($X[0])."_seq";$b[]="ALTER $d ".($X[3]?"SET".preg_replace('~GENERATED ALWAYS(.*) (STORED|VIRTUAL)~','EXPRESSION\1',$X[3]):(isset($X[6])?"SET DEFAULT nextval(".q($Ll).")":"DROP DEFAULT"));if(isset($X[6]))$Kl="CREATE SEQUENCE IF NOT EXISTS ".idf_escape($Ll)." OWNED BY ".idf_escape($S).".$X[0]";}if($X[2]!=$fj[2])$b[]="ALTER $d ".($X[2]==" NULL"?"DROP NOT":"SET").$X[2];}if($Bo!=$fj[5])$xk[]="COMMENT ON COLUMN ".table($B).".$X[0] IS ".($Bo!=""?substr($Bo,9):"''");}}if($S==""){$b=array_merge($b,$we);$Q="";if($Fj){$Eb=(connection()->flavor=='cockroach');$Q=" PARTITION BY $Fj[partition_by]($Fj[partition])";if($Fj["partition_by"]=='HASH'){$Gj=+$Fj["partitions"];for($s=0;$s<$Gj;$s++)$xk[]="CREATE TABLE ".idf_escape($B."_$s")." PARTITION OF ".idf_escape($B)." FOR VALUES WITH (MODULUS $Gj, REMAINDER $s)";}else{$hk="MINVALUE";foreach($Fj["partition_names"]as$s=>$X){$Y=$Fj["partition_values"][$s];$Aj=" VALUES ".($Fj["partition_by"]=='LIST'?"IN ($Y)":"FROM ($hk) TO ($Y)");if($Eb)$Q
.=($s?",":" (")."\n  PARTITION ".(preg_match('~^DEFAULT$~i',$X)?$X:idf_escape($X))."$Aj";else$xk[]="CREATE TABLE ".idf_escape($B."_$X")." PARTITION OF ".idf_escape($B)." FOR$Aj";$hk=$Y;}$Q
.=($Eb?"\n)":"");}}array_unshift($xk,"CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");}else{if($b)array_unshift($xk,"ALTER TABLE ".table($S)."\n".implode(",\n",$b));if($we)$xk[]="ALTER TABLE ".table($B)."\n".implode(",\n",$we);}if($Kl)array_unshift($xk,$Kl);if($f!==null)$xk[]="COMMENT ON TABLE ".table($B)." IS ".q($f);foreach($xk
as$G){if(!queries($G))return
false;}if($Na!=""){foreach(fields($B)as$ee=>$n){if($n["auto_increment"])return!!queries("SELECT setval(pg_get_serial_sequence(".q(table($B)).", ".q($ee)."), $Na)");}}return
true;}function
alter_indexes($S,$b){$i=[];$gd=[];$xk=[];$Sb=(support("concurrent_indexes")&&$_POST["concurrently"]?" CONCURRENTLY":"");foreach($b
as$X){if($X[0]=="UNIQUE"&&$X[2]=="DROP"&&!get_val("SELECT 1 FROM pg_constraint JOIN pg_class ON conindid = pg_class.oid WHERE conrelid = ".driver()->tableOid($S)." AND relname = ".q($X[1])))$X[0]="INDEX";if($X[0]!="INDEX")$i[]=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");elseif($X[2]=="DROP")$gd[]=idf_escape($X[1]);else$xk[]="CREATE INDEX$Sb ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S).($X[3]?" USING $X[3]":"")." (".implode(", ",$X[2]).")".($X[4]?" WHERE $X[4]":"");}if($i)array_unshift($xk,"ALTER TABLE ".table($S).implode(",",$i));if($gd){$xk=array_merge(($Sb?array_map(function($u){return"DROP INDEX CONCURRENTLY $u";},$gd):["DROP INDEX ".implode(", ",$gd)]),$xk);}foreach($xk
as$G){if(!queries($G))return
false;}return
true;}function
truncate_tables(array$U){return!!queries("TRUNCATE ".implode(", ",array_map('Adminer\table',$U)));}function
drop_kinds(array$U){$I=["MATERIALIZED VIEW"=>[],"VIEW"=>[],"TABLE"=>[]];foreach($U
as$B=>$T)$I[strtoupper($T["Engine"])][]=table($B);return
array_filter($I);}function
drop_views(array$Jo){return
drop_tables($Jo);}function
drop_tables(array$U){$Cm=[];foreach($U
as$S)$Cm[$S]=table_status1($S);foreach(drop_kinds($Cm)as$wg=>$Zh){if(!queries("DROP $wg ".implode(", ",$Zh)))return
false;}return
true;}function
move_tables(array$U,array$Jo,$in){foreach(array_merge($U,$Jo)as$S){$Q=table_status1($S);if(!queries("ALTER ".strtoupper($Q["Engine"])." ".table($S)." SET SCHEMA ".idf_escape($in)))return
false;}return
true;}function
trigger($B,$S){if($B=="")return["Statement"=>"EXECUTE PROCEDURE ()"];$e=[];$Z="WHERE trigger_schema = current_schema() AND event_object_table = ".q($S)." AND trigger_name = ".q($B);foreach(get_rows("SELECT * FROM information_schema.triggered_update_columns $Z")as$J)$e[]=$J["event_object_column"];$I=[];foreach(get_rows('SELECT trigger_name AS "Trigger", action_timing AS "Timing", event_manipulation AS "Event", \'FOR EACH \' || action_orientation AS "Type", action_statement AS "Statement"
FROM information_schema.triggers'."
$Z
ORDER BY event_manipulation DESC")as$J){if($e&&$J["Event"]=="UPDATE")$J["Event"].=" OF";$J["Of"]=implode(", ",$e);if($I)$J["Event"].=" OR $I[Event]";$I=$J;}return$I;}function
triggers($S){$I=[];$Ke=[];foreach(get_rows('SELECT t.tgname, r.routine_schema AS ns, r.specific_name AS function, r.routine_name AS name
FROM pg_catalog.pg_trigger t
JOIN information_schema.routines r ON substring(r.specific_name, \'[0-9]+$\')::oid = t.tgfoid
WHERE NOT t.tgisinternal AND t.tgrelid = (
	SELECT c.oid FROM pg_catalog.pg_class c JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace WHERE n.nspname = current_schema() AND c.relname = '.q($S).'
)')as$J)$Ke[array_shift($J)]=$J;foreach(get_rows("SELECT * FROM information_schema.triggers WHERE trigger_schema = current_schema() AND event_object_table = ".q($S))as$J){$Mn=trigger($J["trigger_name"],$S);$I[$Mn["Trigger"]]=[$Mn["Timing"],$Mn["Event"]];if($Ke[$Mn["Trigger"]])$I[$Mn["Trigger"]][]=$Ke[$Mn["Trigger"]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",],"Type"=>["FOR EACH ROW","FOR EACH STATEMENT"],];}function
routine($B,$V){$Xi=routine_options($V);$Gl=array_intersect_key(["VOLATILITY"=>"CASE p.provolatile WHEN 'i' THEN 'IMMUTABLE' WHEN 's' THEN 'STABLE' ELSE 'VOLATILE' END","NULL_INPUT"=>"CASE WHEN p.proisstrict THEN 'RETURNS NULL ON NULL INPUT' ELSE 'CALLED ON NULL INPUT' END","SECURITY"=>"CASE WHEN p.prosecdef THEN 'SECURITY DEFINER' ELSE 'SECURITY INVOKER' END","PARALLEL"=>"CASE p.proparallel WHEN 's' THEN 'PARALLEL SAFE' WHEN 'r' THEN 'PARALLEL RESTRICTED' ELSE 'PARALLEL UNSAFE' END",],$Xi);foreach($Gl
as$x=>$M)$Gl[$x]="$M AS \"$x\"";$K=get_rows('SELECT r.routine_definition AS definition, LOWER(r.external_language) AS language, '.($Gl?implode(', ',$Gl).', ':'').'r.*
FROM information_schema.routines r
LEFT JOIN pg_catalog.pg_proc p ON p.oid::text = substring(r.specific_name, \'[0-9]+$\')
WHERE r.routine_schema = current_schema() AND r.specific_name = '.q($B));if(!$K)return[];$I=$K[0];$I["definition"]=trim("$I[definition]","\r\n");$I["options"]=array_intersect_key($I,$Xi);$I["returns"]=["type"=>preg_replace('~^_(.*)~','\1[]',"$I[type_udt_name]")];$I["fields"]=get_rows("SELECT COALESCE(parameter_name, ordinal_position::text) AS field,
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
routine_languages(){$I=[];foreach(get_vals("SELECT LOWER(lanname) FROM pg_catalog.pg_language")as$Fg)$I[$Fg]=(preg_match('~sql$~',$Fg)?"pgsql":"txt");return$I;}function
routine_options($hl){$Eb=(connection()->flavor=='cockroach');$Bl=($Eb?[]:["SECURITY"=>["SECURITY INVOKER","SECURITY DEFINER"]]);if($hl=="PROCEDURE")return$Bl;return["VOLATILITY"=>["VOLATILE","STABLE","IMMUTABLE"],"NULL_INPUT"=>["CALLED ON NULL INPUT","RETURNS NULL ON NULL INPUT"],]+$Bl+($Eb?[]:["PARALLEL"=>["PARALLEL UNSAFE","PARALLEL RESTRICTED","PARALLEL SAFE"],]);}function
routine_id($B,array$J){$I=[];foreach($J["fields"]as$n){$y=$n["length"];$I[]=$n["type"].($y?"($y)":"");}return
idf_escape($B)."(".implode(", ",$I).")";}function
last_id($H){$J=(is_object($H)?$H->fetch_row():[]);return($J?$J[0]:0);}function
explain(Db$g,$G){return$g->query("EXPLAIN $G");}function
found_rows(array$T,array$Z){if(preg_match("~ rows=([0-9]+)~",get_val("EXPLAIN SELECT * FROM ".idf_escape($T["Name"]).($Z?" WHERE ".implode(" AND ",$Z):"")),$Rk))return$Rk[1];}function
types($Wd=false){$Eb=connection()->flavor=='cockroach';$xg=($Eb?"'e'":"'b','c','d','e'".(min_version(9.2)?",'r'":""));return
get_key_vals("SELECT t.oid, t.typname
FROM pg_type t
WHERE t.typnamespace = ".driver()->nsOid."
AND t.typtype IN ($xg)".($Eb?"
AND t.typelem = 0":"
AND (t.typrelid = 0 OR (SELECT c.relkind FROM pg_class c WHERE c.oid = t.typrelid) = 'c')"."
AND NOT EXISTS (SELECT 1 FROM pg_type e WHERE e.typarray = t.oid)".($Wd?'':"
AND t.oid NOT IN (SELECT objid FROM pg_catalog.pg_depend WHERE classid = 'pg_type'::regclass AND deptype = 'e')"))."
ORDER BY t.typname");}function
type_values($t){$Cd=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");return($Cd?"'".implode("', '",array_map('addslashes',$Cd))."'":"");}function
collation_name($Di){return(min_version(9.1)?"(SELECT collname FROM pg_collation WHERE oid = $Di AND collname != 'default')":"NULL");}function
type_definition($t){$V=first(get_rows("SELECT typtype, typisdefined::int AS defined, typrelid FROM pg_type WHERE oid = $t"));$I=["kind"=>($V?$V["typtype"]:""),"definition"=>""];if(!$V||!$V["defined"])return$I;switch($I["kind"]){case'e':$Eo=get_vals("SELECT enumlabel FROM pg_enum WHERE enumtypid = $t ORDER BY enumsortorder");$I["definition"]="AS ENUM (".implode(", ",array_map('Adminer\q',$Eo)).")";break;case'c':$e=[];foreach(get_rows("SELECT attname, format_type(atttypid, atttypmod) AS full_type, ".collation_name("attcollation")." AS collation
FROM pg_attribute
WHERE attrelid = $V[typrelid] AND attnum > 0 AND NOT attisdropped
ORDER BY attnum")as$J)$e[]=idf_escape($J["attname"])." $J[full_type]".($J["collation"]?" COLLATE ".idf_escape($J["collation"]):"");$I["definition"]="AS (\n\t".implode(",\n\t",$e)."\n)";break;case'd':$dd=first(get_rows("SELECT format_type(typbasetype, typtypmod) AS base, typnotnull::int AS notnull, typdefault, ".collation_name("typcollation")." AS collation
FROM pg_type WHERE oid = $t"));$I["definition"]="AS $dd[base]".($dd["collation"]?" COLLATE ".idf_escape($dd["collation"]):"").($dd["typdefault"]!=""?" DEFAULT $dd[typdefault]":"").($dd["notnull"]?" NOT NULL":"");foreach(get_rows("SELECT conname, pg_get_constraintdef(oid) AS definition FROM pg_constraint WHERE contypid = $t AND contype != 'n' ORDER BY conname")as$J)$I["definition"].=" CONSTRAINT ".idf_escape($J["conname"])." $J[definition]";break;case'r':$Gk=first(get_rows("SELECT format_type(rngsubtype, NULL) AS subtype,
(SELECT opcname FROM pg_opclass WHERE oid = rngsubopc) AS subtype_opclass,
".collation_name("rngcollation")." AS collation,
NULLIF(rngcanonical, 0)::regproc::text AS canonical,
NULLIF(rngsubdiff, 0)::regproc::text AS subtype_diff".(min_version(14)?",
(SELECT typname FROM pg_type WHERE oid = rngmultitypid) AS multirange_type_name":"")."
FROM pg_range WHERE rngtypid = $t"));$Xi=[];foreach(["subtype"=>0,"subtype_opclass"=>1,"collation"=>1,"canonical"=>0,"subtype_diff"=>0,"multirange_type_name"=>1]as$x=>$Id){if($Gk[$x]!="")$Xi[]=strtoupper($x)." = ".($Id?idf_escape($Gk[$x]):$Gk[$x]);}$I["definition"]="AS RANGE (".implode(", ",$Xi).")";}return$I;}function
schemas(){return
get_vals("SELECT nspname FROM pg_namespace ORDER BY nspname");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return(string)get_val("SELECT current_schema()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;$I=get_val("SELECT set_config('search_path', ".q(idf_escape($L)).", false) FROM pg_namespace WHERE nspname = ".q($L),0,$h);driver()->setUserTypes(types(true));return!!$I;}function
schema_comment($L){return(string)get_val("SELECT obj_description(oid, 'pg_namespace') FROM pg_namespace WHERE nspname = ".q($L));}function
set_schema_comment($L,$f){return!!queries("COMMENT ON SCHEMA ".idf_escape($L)." IS ".q($f));}function
drop_sql(array$U){$I="";foreach(drop_kinds($U)as$wg=>$Zh)$I
.="DROP $wg IF EXISTS ".implode(", ",$Zh).";\n";return($I?"$I\n":"");}function
foreign_keys_sql($S){$I="";$re=foreign_keys($S);ksort($re);$Db=(min_version(11)?array_flip(get_vals("SELECT conname FROM pg_constraint WHERE conrelid = ".driver()->tableOid($S)." AND contype = 'f' AND conparentid != 0")):[]);$Oi=(driver()->partitionsInfo($S)?"":"ONLY ");foreach(array_diff_key($re,$Db)as$qe=>$pe){$I
.="ALTER TABLE $Oi".table($S)." ADD CONSTRAINT ".idf_escape($qe)." ".preg_replace_callback('~( REFERENCES )([^(.]+)\(~',function(array$A){return$A[1].table(idf_unescape($A[2]))."(";},$pe["definition"]).";\n";}return($I?"$I\n":$I);}function
indexes_sql($S,$kk=""){$I="";$G="SELECT indexdef, quote_ident(schemaname) || '.' || quote_ident(tablename) AS qualified, quote_ident(current_database()) AS db
FROM pg_catalog.pg_indexes
WHERE schemaname = current_schema() AND tablename = ".q($S).($kk!=""?" AND indexname != ".q($kk):"").(min_version(11)?"
AND NOT EXISTS (SELECT 1 FROM pg_inherits WHERE inhrelid = (quote_ident(schemaname) || '.' || quote_ident(indexname))::regclass)":"");foreach(get_rows($G,null,"-- ")as$J)$I
.="\n\n".str_replace([" $J[db].$J[qualified] USING "," $J[qualified] USING "]," ".table($S)." USING ",$J["indexdef"]).";";return$I;}function
create_sql($S,$Na,$Gm){$cl=[];$Nl=[];$Ol=[];$Ml=[];$Q=table_status1($S);if(is_view($Q)){$Io=view($S);$i="CREATE ".strtoupper($Q["Engine"])." ".table($S)." AS ".rtrim($Io["select"],";").";";return
rtrim($i.indexes_sql($S),';');}$o=fields($S);if(count($Q)<2||empty($o))return"";$Qb=($Q['Comment']?"\n\nCOMMENT ON TABLE ".table($Q['Name'])." IS ".q($Q['Comment']).";":"");foreach($o
as$ee=>$n){if($n['comment'])$Qb
.="\n\nCOMMENT ON COLUMN ".table($Q['Name']).".".idf_escape($ee)." IS ".q($n['comment']).";";}$Aj=driver()->partitionsInfo($Q['Name']);$Cj=($Aj?"\nPARTITION BY $Aj[partition_by]($Aj[partition])":"");if($Q['partition_of']!=""){$Xm=driver()->tableOid($S);$xb=get_vals("SELECT 'CONSTRAINT ' || quote_ident(conname) || ' ' || pg_get_constraintdef(oid)
FROM pg_constraint
WHERE conrelid = $Xm AND contype = 'c' AND conislocal
ORDER BY conname");$I="CREATE TABLE ".table($Q['Name'])." PARTITION OF ".table($Q['partition_of']).($xb?" (\n    ".implode(",\n    ",$xb)."\n)":"")." ".get_val("SELECT pg_get_expr(relpartbound, oid) FROM pg_class WHERE oid = $Xm")."$Cj;$Qb".indexes_sql($S);return
rtrim($I,';');}$I="CREATE TABLE ".table($Q['Name'])." (\n    ";$Vm=q(table($Q['Name']));foreach($o
as$n){$Pl="";if($n['default']=="nextval('$Q[Name]_$n[field]_seq')"){$Pl=table("$Q[Name]_$n[field]_seq");$n['default']=null;$n['full_type']=preg_replace('~int(eger)?~','serial',$n['full_type']);}$zj=idf_escape($n['field']).' '.full_type_sql($n).preg_replace_callback('~(nextval\(\')([^.\']+)\'~',function(array$A){return$A[1].str_replace("'","''",table(idf_unescape($A[2])))."'";},default_value($n)).($n['null']?"":" NOT NULL");$cl[]=$zj;if(preg_match('~nextval\(\'([^\']+)\'\)~',$n['default'],$eh)){$Ll=$eh[1];$om=first(get_rows((min_version(10)?"SELECT *, cache_size AS cache_value FROM pg_sequences WHERE schemaname = current_schema() AND sequencename = ".q(idf_unescape($Ll)):"SELECT * FROM $Ll"),null,"-- "));$Kl=table(idf_unescape($Ll));$Nl[]=($Gm=="DROP+CREATE"?"DROP SEQUENCE IF EXISTS $Kl;\n":"")."CREATE SEQUENCE $Kl INCREMENT $om[increment_by] MINVALUE $om[min_value] MAXVALUE $om[max_value]"." CACHE $om[cache_value];";if(get_val("SELECT pg_get_serial_sequence($Vm, ".q($n['field']).")"))$Ol[]="\n\nALTER SEQUENCE $Kl OWNED BY ".table($Q['Name']).".".idf_escape($n['field']).";";if($Na)$Ml[]=$Kl;}elseif($Na&&$n['auto_increment']){$Kl=($Pl?"":get_val("SELECT pg_get_serial_sequence($Vm, ".q($n['field']).")::regclass"));$Ml[]=($Kl?table(idf_unescape($Kl)):$Pl);}}if(!empty($Nl))$I=implode("\n\n",$Nl)."\n\n$I";$kk="";foreach(indexes($S)as$Lf=>$v){if($v['type']=='PRIMARY'){$kk=$Lf;$cl[]="CONSTRAINT ".idf_escape($Lf)." PRIMARY KEY (".implode(', ',array_map('Adminer\idf_escape',$v['columns'])).")";}}foreach(driver()->checkConstraints($S)as$Wb=>$Yb)$cl[]="CONSTRAINT ".idf_escape($Wb)." CHECK ($Yb)";$I
.=implode(",\n    ",$cl)."\n)";$I
.=$Cj;$I
.=(min_version(12)?"":"\nWITH (oids = ".($Q['Oid']?'true':'false').")").";";$I
.=implode($Ol);$I
.=$Qb;$I
.=indexes_sql($S,$kk);foreach(array_filter($Ml)as$Kl){$om=first(get_rows("SELECT last_value, is_called::int FROM $Kl",null,"-- "));if($om['is_called'])$I
.="\n\nDO \$\$ BEGIN PERFORM setval(".q($Kl).", $om[last_value]); END \$\$;";}return
rtrim($I,';');}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
truncate_all_sql(array$U){return($U?"TRUNCATE ".implode(", ",array_map('Adminer\table',$U)).";\n\n":"");}function
trigger_sql($S){$Q=table_status1($S);$I="";$Db=(min_version(13)?array_flip(get_vals("SELECT tgname FROM pg_trigger WHERE tgrelid = ".driver()->tableOid($S)." AND tgparentid != 0")):[]);foreach(array_diff_key(triggers($S),$Db)as$Ln=>$Kn){$Mn=trigger($Ln,$Q['Name']);$I
.="\nCREATE TRIGGER ".idf_escape($Mn['Trigger'])." $Mn[Timing] $Mn[Event] ON ".table($Q['Name'])." $Mn[Type] $Mn[Statement];;\n";}return$I;}function
use_sql($yc,$Gm=""){$B=idf_escape($yc);$I="";if(preg_match('~CREATE~',$Gm)){if($Gm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
.="CREATE DATABASE $B;\n";}return"$I\\connect $B";}function
use_schema_sql($L,$Gm){$B=idf_escape($L);$I="";if(preg_match('~CREATE~',$Gm)){if($Gm=="DROP+CREATE")$I="DROP SCHEMA IF EXISTS $B CASCADE;\n";$I
.="CREATE SCHEMA IF NOT EXISTS $B;\n";$f=schema_comment($L);if($f!="")$I
.="COMMENT ON SCHEMA $B IS ".q($f).";\n";}return$I."SET search_path TO $B";}function
show_variables(){return
get_rows("SHOW ALL");}function
process_list(){return
get_rows("SELECT * FROM pg_stat_activity ORDER BY ".(min_version(9.2)?"pid":"procpid"));}function
convert_field(array$n){if(preg_match('~^(geometry|geography)$~',$n["type"])&&strpos($n["full_type"],"[")===false)return"ST_AsEWKT(".idf_escape($n["field"]).")";}function
unconvert_field(array$n,$I){return($n["composite"]?"$I::".full_type_sql($n):$I);}function
support($be){return
preg_match('~^(check|columns|comment|database|drop_col|dump|descidx|fast_status|indexes|kill|partial_indexes|routine'.'|routine_default|scheme|sequence|sql|table|trigger|type|variables|view'.(min_version(9.3)?'|materializedview':'').(min_version(11)?'|procedure':'').(connection()->flavor=='cockroach'?'':'|deferrable').(connection()->flavor=='cockroach'?'':'|transaction_ddl').(connection()->flavor=='cockroach'||!min_version(9.1)?'':'|extension').(connection()->flavor=='cockroach'||!min_version(9.2)?'':'|concurrent_indexes').(connection()->flavor=='cockroach'?'':'|processlist').')$~',$be);}function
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
\SQLite3($N["path"]);if(method_exists($this->link,'setAuthorizer'))$this->link->setAuthorizer([$this,'authorize']);$Ho=\SQLite3::version();$this->server_info=$Ho["versionString"];return'';}function
query($G,$Yn=false){$H=adminer()->executeQuery($G,function()use($G){return@$this->link->query($G);});$this->error="";if(!$H){$this->errno=$this->link->lastErrorCode();$this->error=$this->link->lastErrorMsg();return
false;}elseif($H->numColumns())return
new
Result($H);$this->affected_rows=$this->link->changes();return
true;}function
quote($R){return(is_utf8($R)?"'".$this->link->escapeString($R)."'":"x'".bin2hex($R)."'");}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($H){$this->result=$H;}function
fetch_assoc(){return$this->result->fetchArray(SQLITE3_ASSOC);}function
fetch_row(){return$this->result->fetchArray(SQLITE3_NUM);}function
fetch_field(){$Xn=[1=>"integer","real","text","blob","null"];$d=$this->offset++;return(object)["name"=>$this->result->columnName($d),"native_type"=>$Xn[$this->result->columnType($d)],];}}}elseif(extension_loaded("pdo_sqlite")){abstract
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
query($G,$Yn=false){$I=parent::query($G,$Yn);if($this->affected_rows){$H=parent::query("SELECT total_changes()");$J=($H?$H->fetch_row():false);if($J){if($J[0]==$this->total_changes)$this->affected_rows=0;$this->total_changes=$J[0];}}return$I;}function
select_db($p){if(preg_match('~^file:~',$p)&&!check_sqlite_name($p))return
false;$G="ATTACH ".$this->quote(preg_match("~(^[/\\\\]|:)~",$p)?$p:dirname($_SERVER["SCRIPT_FILENAME"])."/$p")." AS a";$this->attaching=true;$Ka=is_readable(file_from_uri($p))&&$this->query($G);$this->attaching=false;if($Ka)return!self::attach(server_parts(["path"=>$p]),'','');return
false;}function
authorize($ka,$Ea){return($ka!=24||$Ea===''||$this->attaching?0:1);}}}class
Driver
extends
SqlDriver{static$extensions=["SQLite3","PDO_SQLite"];static$jush="sqlite";static$passwords=false;static$serverFile=true;protected$types=[["integer"=>0,"real"=>0,"numeric"=>0,"text"=>0,"blob"=>0]];var$insertFunctions=["date"=>"current_date","time"=>"current_timestamp",];var$editFunctions=["^(?!.*(char|clob|text|blob))."=>"+/-","char|clob|text"=>"||",];var$fulltextOperator="MATCH";var$functions=["hex","length","lower","round","unixepoch","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];function
operators($Qm){$I=["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];if(preg_match('~^fts\d+$~i',(string)idx($Qm,"Engine")))$I[]="MATCH";$I[]="SQL";return$I;}static
function
connect($N,$W,#[\SensitiveParameter]
$E){return
parent::connect(":memory:","","");}function
__construct(Db$g){parent::__construct($g);if(min_version(3.31,0,$g))$this->generated=["STORED","VIRTUAL"];if(min_version(3.37,0,$g))$this->types[0]["any"]=0;}function
structuredTypes(){return
array_keys($this->types[0]);}function
quoteBinary($ql){return"x".q(bin2hex($ql));}function
typeName(\stdClass$n){$I=strtolower(idx((array)$n,'sqlite:decl_type',parent::typeName($n)));return
idx(["string"=>"text","double"=>"real"],$I,$I);}function
engines(){$I=["table"];if(min_version("3.8.2")){if(min_version(3.37)){$I[]="STRICT";$I[]="STRICT, WITHOUT ROWID";}$I[]="WITHOUT ROWID";}return$I;}private
function
isVirtual(array$T){$zd=$T["Engine"];return$zd!=""&&!in_array($zd,array_merge(["view"],$this->engines()));}function
quoteStart(){return"[`[]|".parent::quoteStart();}function
quoteEnd($P){return($P=='['?']':parent::quoteEnd($P));}function
supportsIndex(array$T){return!is_view($T)&&!$this->isVirtual($T);}function
supportsAlterIndex(array$T){return$this->supportsIndex($T);}function
supportsAlterTable(array$Qm){return!$this->isVirtual($Qm);}function
shadowTables($S){$I=[];if(min_version(3.37)){foreach(get_vals("SELECT name FROM pragma_table_list WHERE schema = 'main' AND type = 'shadow' ORDER BY name")as$B){if(preg_match('(^'.preg_quote($S).'_[^_]*$)',$B))$I[]=["table"=>$B,"ns"=>""];}}return$I;}function
fulltextSql($B,array$v,$G,$cb){return
idf_escape($B)." MATCH ".q($G);}function
insertUpdate($S,array$K,array$kk){$Eo=[];foreach($K
as$O)$Eo[]="(".implode(", ",$O).")";return
queries("REPLACE INTO ".table($S)." (".implode(", ",array_keys(reset($K))).") VALUES\n".implode(",\n",$Eo));}function
tableHelp($B,$lg=false){if(preg_match('~^sqlite_(seq|stat.)~',$B,$A))return"fileformat2.html#$A[1]tab";if(preg_match('~^sqlite(_temp)?_(master|schema)$~',$B))return"schematab.html";}function
checkConstraints($S){$i=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$this->conn);preg_match_all('~\s(?:CONSTRAINT\s+("(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|\S+)\s+)?CHECK\s*(\(((?>[^()]+)|(?2))*\))~',$i,$eh,PREG_SET_ORDER);$I=[];foreach($eh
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
get_databases($ue){return[];}function
limit($G,$Z,$z,$Ci=0,$Jl=" "){return" $G$Z".($z?$Jl."LIMIT $z".($Ci?" OFFSET $Ci":""):"");}function
limit1($S,$G,$Z,$Jl="\n"){return(preg_match('~^INTO~',$G)||get_val("SELECT sqlite_compileoption_used('ENABLE_UPDATE_DELETE_LIMIT')")?limit($G,$Z,1,0,$Jl):" $G WHERE rowid = (SELECT rowid FROM ".table($S).$Z.$Jl."LIMIT 1)");}function
db_collation($k,array$Jb){return
get_val("PRAGMA encoding");}function
logged_user(){return
get_current_user();}function
virtual_module($pm){return(preg_match('~^CREATE\s+VIRTUAL\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"[^"]*+"|`[^`]*+`|\[[^\]]*+\]|[^\s(]+)\s+USING\s+([a-z0-9_]+)~i',$pm,$A)?$A[1]:"");}function
parse_comments($pm){$I=[];if(virtual_module($pm)!="")return$I;preg_match_all('~\'(?:[^\']|\'\')*\'|"(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|--[^\n]*|/\*.*?\*/|[(),\n]|[^-/\'"`[(),\n]+|[-/]~s',$pm,$eh);$Lc=0;$Zh=[];$Gg="";$mi=true;foreach($eh[0]as$An){if(preg_match('~^--~',$An)){if($Lc==1&&!$mi){$B=($Gg=="("?"":($Gg==","?idx($Zh,count($Zh)-2):end($Zh)));if(is_string($B))$I[$B]=trim(substr($An,2));}}elseif($An=="\n")$mi=true;elseif(trim($An)!=""&&!preg_match('~^/\*~',$An)){$mi=false;$Gg=($Lc==1&&$An==","?",":($Lc==0&&$An=="("?"(":""));if($Gg)$Zh[]=false;elseif($Lc==1&&end($Zh)===false&&$An!="("&&$An!=")"){$Ek=preg_match('~^[\'"`[]~',$An);$Vo=($Ek?idf_unescape($An):preg_replace('~\s.*~s','',trim($An)));$Zh[count($Zh)-1]=($Ek||!preg_match('~^(CONSTRAINT|PRIMARY|UNIQUE|CHECK|FOREIGN)$~i',$Vo)?$Vo:null);}$Lc+=($An=="("?1:($An==")"?-1:0));}}return$I;}function
tables_list(){return
get_key_vals("SELECT name, type FROM sqlite_master WHERE type IN ('table', 'view')".(min_version(3.37)?" AND name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (name LIKE 'sqlite_%'), name");}function
count_tables(array$j){return[];}function
db_status(){$tj=get_val("PRAGMA page_size");$De=get_val("PRAGMA freelist_count")*$tj;return["Data_length"=>get_val("PRAGMA page_count")*$tj-$De,"Index_length"=>0,"Data_free"=>$De,];}function
table_status($B="",$ae=false){$I=[];$K=[];if(!$ae&&$B==""){connection()->query("PRAGMA optimize = 0x10002");$K=get_key_vals("SELECT tbl, MAX(CAST(stat AS integer)) FROM sqlite_stat1 GROUP BY tbl");}foreach(get_rows("SELECT name AS Name, type AS Engine, sql, 'rowid' AS Oid, '' AS Auto_increment".(min_version(3.37)?", name IN (SELECT name FROM pragma_table_list WHERE type = 'shadow') AS dependent":"")." FROM sqlite_master WHERE type IN ('table', 'view') ".($B!=""?"AND name = ".q($B):"ORDER BY (name LIKE 'sqlite_%'), name"))as$J){if($J["Engine"]=="table"){$pm=preg_replace('~(?:\s|--[^\n]*|/\*.*?\*/)+$~s','',$J["sql"]);$Im=preg_replace('~.*\)~s','',$pm);$J["Engine"]=virtual_module($J["sql"])?:(implode(", ",array_filter([(preg_match('~\bSTRICT\b~i',$Im)?"STRICT":0),(preg_match('~\bWITHOUT\s+ROWID\b~i',$Im)?"WITHOUT ROWID":0),]))?:"table");$J["Comment"]=idx(parse_comments($J["sql"]),"","");}unset($J["sql"]);$J["Rows"]=idx($K,$J["Name"],0);$I[$J["Name"]]=$J;}if(!$ae){foreach(get_rows("SELECT * FROM sqlite_sequence".($B!=""?" WHERE name = ".q($B):""),null,"")as$J)$I[$J["name"]]["Auto_increment"]=$J["seq"];}return$I;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return!get_val("SELECT sqlite_compileoption_used('OMIT_FOREIGN_KEY')");}function
type_affinity($V){$V=strtolower($V);return(preg_match('~int~i',$V)?"integer":(preg_match('~char|clob|text~i',$V)?"text":(preg_match('~blob~i',$V)?"blob":(preg_match('~real|floa|doub~i',$V)?"real":(preg_match('~any~i',$V)?"any":"numeric")))));}function
fields($S){$I=[];$pm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S));$pk=["select"=>1,"where"=>1,"order"=>1];if(!preg_match('~^sqlite(_temp)?_(master|schema)$~',$S))$pk+=["insert"=>1,"update"=>1];$Fe=preg_match('~^fts\d+$~i',virtual_module($pm));$Qb=parse_comments($pm);foreach(get_rows("PRAGMA table_".(min_version(3.31)?"x":"")."info(".table($S).")")as$J){if($J["hidden"]==1)continue;$B=$J["name"];$V=strtolower($J["type"]);$l=$J["dflt_value"];preg_match('~^(.+?)\s*(?:\((.*)\))?$~s',$V,$Ij);$Ek=preg_match("~^'(?:[^']|'')*'$~",$l);$I[$B]=["field"=>$B,"type"=>($Fe?"text":($Ij?$Ij[1]:type_affinity($V))),"full_type"=>$V,"length"=>($Fe?"":idx($Ij,2,"")),"default"=>($Ek?idf_unescape($l):($l=="NULL"?null:$l)),"default_sql"=>($l!==null&&!$Ek&&$l!="NULL"&&!is_numeric($l)),"null"=>!$J["notnull"],"privileges"=>$pk,"primary"=>$J["pk"],"comment"=>idx($Qb,$B,""),];if($J["pk"]&&preg_match('~\bAUTOINCREMENT\b~i',$pm))$I[$B]["auto_increment"]=true;}$u='[(,]\s*(("[^"]*+")+|[a-z0-9_]+)';$Xk='(?:[^,()\']|\'[^\']*+\'|\([^)]*+\))*?';preg_match_all('~'.$u.'\s+text\b'.$Xk.'COLLATE\s+(\'[^\']+\'|[a-z0-9_]+)~i',$pm,$eh,PREG_SET_ORDER);foreach($eh
as$A){$B=idf_unescape($A[1]);if($I[$B])$I[$B]["collation"]=trim($A[3],"'");}preg_match_all('~'.$u.'\s'.$Xk.'GENERATED\s+ALWAYS\s+AS\s*\((.+?)\)\s+(STORED|VIRTUAL)~i',$pm,$eh,PREG_SET_ORDER);foreach($eh
as$A){$B=idf_unescape($A[1]);if($I[$B]){$I[$B]["default"]=$A[3];$I[$B]["generated"]=strtoupper($A[4]);}}return$I;}function
indexes($S,$h=null){$h=connection($h);$I=[];$pm=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$h);if(preg_match('~^fts\d+$~i',virtual_module($pm)))return[$S=>["type"=>"FULLTEXT","columns"=>array_keys(fields($S)),"lengths"=>[],"descs"=>[]]];if(preg_match('~\bPRIMARY\s+KEY\s*\((([^)"]+|"[^"]*"|`[^`]*`)++)~i',$pm,$A)){$I[""]=["type"=>"PRIMARY","columns"=>[],"lengths"=>[],"descs"=>[]];preg_match_all('~((("[^"]*+")+|(?:`[^`]*+`)+)|(\S+))(\s+(ASC|DESC))?(,\s*|$)~i',$A[1],$eh,PREG_SET_ORDER);foreach($eh
as$A){$I[""]["columns"][]=idf_unescape($A[2]).$A[4];$I[""]["descs"][]=(preg_match('~DESC~i',$A[5])?'1':null);}}if(!$I){foreach(get_rows("PRAGMA table_info(".table($S).")",$h)as$J){if($J["pk"])$I[""]=["type"=>"PRIMARY","columns"=>[$J["name"]],"lengths"=>[],"descs"=>[null]];}}$xm=get_key_vals("SELECT name, sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ".q($S),$h);foreach(get_rows("PRAGMA index_list(".table($S).")",$h)as$J){$B=$J["name"];$v=["type"=>($J["unique"]?"UNIQUE":"INDEX")];$v["lengths"]=[];$v["descs"]=[];foreach(get_rows("PRAGMA index_info(".idf_escape($B).")",$h)as$ol){$v["columns"][]=$ol["name"];$v["descs"][]=null;}if(preg_match('~^CREATE( UNIQUE)? INDEX '.preg_quote(idf_escape($B).' ON '.idf_escape($S),'~').' \((.*)\)$~i',$xm[$B],$Rk)){preg_match_all('/("[^"]*+")+( DESC)?/',$Rk[2],$eh);foreach($eh[2]as$x=>$X){if($X)$v["descs"][$x]='1';}}if(!$I[""]||$v["type"]!="UNIQUE"||$v["columns"]!=$I[""]["columns"]||$v["descs"]!=$I[""]["descs"]||!preg_match("~^sqlite_~",$B))$I[$B]=$v;}return$I;}function
foreign_keys($S){$I=[];foreach(get_rows("PRAGMA foreign_key_list(".table($S).")")as$J){$q=&$I[$J["id"]];if(!$q)$q=$J;$q["source"][]=$J["from"];$q["target"][]=$J["to"];}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`"[]+|`[^`]*`|"[^"]*")* AS\s+(?=\S)~iU','',get_val("SELECT sql FROM sqlite_master WHERE type = 'view' AND name = ".q($B)))];}function
collations(){return(isset($_GET["create"])?get_vals("PRAGMA collation_list",1):[]);}function
information_schema($k,$L=""){return
false;}function
error(){return
h(connection()->error);}function
check_sqlite_name($B){$Wd="db|sdb|sqlite";$no=(connection()->extension=="PDO_SQLite"&&PHP_VERSION_ID>=80100?"file:[^?#%\\0]+\\.($Wd)(\\?[^\\0]*)?|":"");if(!preg_match("~^($no(?!file:)[^\\0]*\\.($Wd))\\z~",$B)){connection()->error=lang(43,str_replace("|",", ",$Wd));return
false;}return
true;}function
file_from_uri($B){return(preg_match('~^file:(//[^/]*)?(/(?=[a-zA-Z]:))?([^?]*)~',$B,$A)?$A[3]:$B);}function
create_database($k,$Ib){if(file_exists(file_from_uri($k))){connection()->error=lang(44);return
false;}if(!check_sqlite_name($k))return
false;try{$_=new
Db();$_->attach(server_parts(["path"=>$k]),'','');}catch(\Exception$Md){connection()->error=$Md->getMessage();return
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
alter_table($S,$B,array$o,array$we,$f,$zd,$Ib,$Na,$Fj){$qo=($S==""||$we||$zd||$f!==null);foreach($o
as$n){if($n[0]!=""||!$n[1]||$n[2]||$n[1][5]){$qo=true;break;}}$b=[];$mj=[];foreach($o
as$n){if($n[1]){$b[]=($qo?$n[1]:"ADD ".implode($n[1]));if($n[0]!="")$mj[$n[0]]=$n[1][0];}}if(!$qo){foreach($b
as$X){if(!queries("ALTER TABLE ".table($S)." $X"))return
false;}if($S!=$B&&!queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)))return
false;}elseif(!recreate_table($S,$B,$b,$mj,$we,$Na,[],"","",$zd,$f))return
false;if($Na){queries("BEGIN");queries("UPDATE sqlite_sequence SET seq = $Na WHERE name = ".q($B));if(!connection()->affected_rows)queries("INSERT INTO sqlite_sequence (name, seq) VALUES (".q($B).", $Na)");queries("COMMIT");}return
true;}function
recreate_table($S,$B,array$o,array$mj,array$we,$Na="",$w=[],$hd="",$na="",$zd="",$f=null){if($S!=""){if(!$o){foreach(fields($S)as$x=>$n){if($w)$n["auto_increment"]=0;$o[]=process_field($n,$n);$mj[$x]=idf_escape($x);}}$lk=false;foreach($o
as$n){if($n[6])$lk=true;}$jd=[];foreach($w
as$x=>$X){if($X[2]=="DROP"){$jd[$X[1]]=true;unset($w[$x]);}}foreach(indexes($S)as$tg=>$v){$e=[];foreach($v["columns"]as$x=>$d){if(!$mj[$d])continue
2;$e[]=$mj[$d].($v["descs"][$x]?" DESC":"");}if(!$jd[$tg]){if($v["type"]!="PRIMARY"||!$lk)$w[]=[$v["type"],$tg,$e];}}foreach($w
as$x=>$X){if($X[0]=="PRIMARY"){unset($w[$x]);$we[]="  PRIMARY KEY (".implode(", ",$X[2]).")";}elseif(preg_match('~^sqlite_autoindex_~',$X[1])){unset($w[$x]);$we[]="  UNIQUE (".implode(", ",$X[2]).")";}}foreach(foreign_keys($S)as$tg=>$q){foreach($q["source"]as$x=>$d){if(!$mj[$d])continue
2;$q["source"][$x]=idf_unescape($mj[$d]);}if(!isset($we[" $tg"]))$we[]=" ".format_foreign_key($q);}queries("PRAGMA foreign_keys = 0");queries("PRAGMA legacy_alter_table = 1");queries("BEGIN");}$pb=[];$Qb=[];foreach($o
as$n){if(preg_match('~GENERATED~',$n[3]))unset($mj[array_search($n[0],$mj)]);if(preg_match("~^ COMMENT ('.*')$~s",$n[5],$A))$Qb[count($pb)]=idf_unescape($A[1]);unset($n[5]);$pb[]="  ".implode($n);}$pb=array_merge($pb,array_values(array_filter($we)));foreach(driver()->checkConstraints($S)as$x=>$tb){if($x!=$hd)$pb[]=" ".($x!=$tb?" CONSTRAINT ".idf_escape($x):"")." CHECK ($tb)";}if($na)$pb[]="  $na";$mn=($S!=""&&$S==$B?"adminer_$B":$B);if($S!=""&&(!$zd||$f===null)){$Q=table_status1($S);$zd=$zd?:idx($Q,"Engine");$f=($f===null?idx($Q,"Comment",""):$f);}$Tg=function($on){return($on!=""?" -- ".preg_replace('~[\r\n]+~',' ',$on):"");};$i="CREATE TABLE ".table($mn)." (".$Tg($f)."\n";foreach($pb
as$s=>$ob)$i
.=$ob.($s<count($pb)-1?",":"").$Tg(idx($Qb,$s))."\n";if(!queries("$i)".($zd!="table"&&in_array($zd,driver()->engines())?" $zd":"")))return
false;if($S!=""){if($mj&&!queries("INSERT INTO ".table($mn)." (".implode(", ",$mj).") SELECT ".implode(", ",array_map('Adminer\idf_escape',array_keys($mj)))." FROM ".table($S)))return
false;$Qn=[];foreach(triggers($S)as$On=>$un){$Mn=trigger($On,$S);$Qn[]="CREATE TRIGGER ".idf_escape($On)." ".implode(" ",$un)." ON ".table($B)."\n$Mn[Statement]";}$Na=$Na?"":get_val("SELECT seq FROM sqlite_sequence WHERE name = ".q($S));if(!queries("DROP TABLE ".table($S))||($S==$B&&!queries("ALTER TABLE ".table($mn)." RENAME TO ".table($B)))||!alter_indexes($B,$w))return
false;if($Na)queries("UPDATE sqlite_sequence SET seq = $Na WHERE name = ".q($B));foreach($Qn
as$Mn){if(!queries($Mn))return
false;}if(get_rows("PRAGMA foreign_key_check(".table($B).")")){connection()->error="FOREIGN KEY constraint failed";return
false;}queries("COMMIT");queries("PRAGMA foreign_keys = 1");queries("PRAGMA legacy_alter_table = 0");}return
true;}function
index_sql($S,$V,$B,$e){return"CREATE $V ".($V!="INDEX"?"INDEX ":"").idf_escape($B!=""?$B:uniqid($S."_"))." ON ".table($S)." $e";}function
alter_indexes($S,$b){foreach($b
as$kk){if($kk[0]=="PRIMARY")return
recreate_table($S,$S,[],[],[],"",$b);}foreach(array_reverse($b)as$X){if(!queries($X[2]=="DROP"?"DROP INDEX ".idf_escape($X[1]):index_sql($S,$X[0],$X[1],"(".implode(", ",$X[2]).")")))return
false;}return
true;}function
truncate_tables(array$U){return
apply_queries("DELETE FROM",$U);}function
drop_views(array$Jo){return
apply_queries("DROP VIEW",$Jo);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
move_tables(array$U,array$Jo,$in){return
false;}function
trigger($B,$S){if($B=="")return["Statement"=>"BEGIN\n\t;\nEND"];$u='(?:[^`"\s]+|`[^`]*`|"[^"]*")+';$Pn=trigger_options();preg_match("~^CREATE\\s+TRIGGER\\s*$u\\s*(".implode("|",$Pn["Timing"]).")\\s+([a-z]+)(?:\\s+OF\\s+($u))?\\s+ON\\s*$u\\s*(?:FOR\\s+EACH\\s+ROW\\s+)?(.*)~is",get_val("SELECT sql FROM sqlite_master WHERE type = 'trigger' AND name = ".q($B)),$A);if(!$A)return[];$yi=$A[3];return["Timing"=>strtoupper($A[1]),"Event"=>strtoupper($A[2]).($yi?" OF":""),"Of"=>idf_unescape($yi),"Trigger"=>$B,"Statement"=>$A[4],];}function
triggers($S){$I=[];$Pn=trigger_options();foreach(get_rows("SELECT * FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S))as$J){preg_match('~^CREATE\s+TRIGGER\s*(?:[^`"\s]+|`[^`]*`|"[^"]*")+\s*('.implode("|",$Pn["Timing"]).')\s*(.*?)\s+ON\b~i',$J["sql"],$A);$I[$J["name"]]=[$A[1],$A[2]];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE"],"Type"=>["FOR EACH ROW"],];}function
last_id($H){return
get_val("SELECT LAST_INSERT_ROWID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN QUERY PLAN $G");}function
found_rows(array$T,array$Z){}function
types($Wd=false){return[];}function
create_sql($S,$Na,$Gm){$I=get_val("SELECT sql FROM sqlite_master WHERE type IN ('table', 'view') AND name = ".q($S));foreach(indexes($S)as$B=>$v){if($B==''||$v['type']=='FULLTEXT')continue;$I
.=";\n\n".index_sql($S,$v['type'],$B,"(".implode(", ",array_map('Adminer\idf_escape',$v['columns'])).")");}return$I;}function
truncate_sql($S){return"DELETE FROM ".table($S);}function
use_sql($yc,$Gm=""){return"";}function
trigger_sql($S){return
implode(get_vals("SELECT sql || ';;\n' FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S)));}function
show_variables(){$I=[];foreach(get_rows("PRAGMA pragma_list")as$J){$B=$J["name"];if($B!="pragma_list"&&$B!="compile_options"){$I[$B]=[$B,''];foreach(get_rows("PRAGMA $B")as$J)$I[$B][1].=implode(", ",$J)."\n";}}return$I;}function
show_status(){$I=[];foreach(get_vals("PRAGMA compile_options")as$Vi)$I[]=explode("=",$Vi,2)+['',''];return$I;}function
convert_field(array$n){}function
unconvert_field(array$n,$I){return$I;}function
support($be){return
preg_match('~^(check|columns|comment|database|drop_col|dump|fast_status|indexes|descidx|move_col|sql|status|table|transaction_ddl|trigger|variables|view|view_trigger)$~',$be);}}add_driver("mssql","MS SQL");if(isset($_GET["mssql"])){define('Adminer\DRIVER',"mssql");if(extension_loaded("sqlsrv")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="SQLSRV";var$timeout=0;private$link,$result,$warnings,$transaction=false;private$query_timeout=0;private
function
get_error(){$this->error="";foreach(sqlsrv_errors()as$m){$this->errno=$m["code"];$this->error
.="$m[message]\n";}$this->error=rtrim($this->error);}function
attach(array$N,$W,#[\SensitiveParameter]
$E){sqlsrv_configure("WarningsReturnAsErrors",0);$Xb=["UID"=>$W,"PWD"=>$E,"CharacterSet"=>"UTF-8","ReturnDatesAsStrings"=>true];if(isset($_GET["sql"])&&!self::$instance)$Xb["MultipleActiveResultSets"]=false;$zm=adminer()->connectSsl();if(isset($zm["Encrypt"]))$Xb["Encrypt"]=$zm["Encrypt"];if(isset($zm["TrustServerCertificate"]))$Xb["TrustServerCertificate"]=$zm["TrustServerCertificate"];$k=adminer()->database();if($k!="")$Xb["Database"]=$k;$Xj=$N["port"];$this->link=@sqlsrv_connect($N["host"].($Xj?",$Xj":""),$Xb);if($this->link){$Qf=sqlsrv_server_info($this->link);$this->server_info=$Qf['SQLServerVersion'];}else$this->get_error();return($this->link?'':$this->error);}function
quote($R){return
unicode_prefix($R)."'".str_replace("'","''",$R)."'";}function
select_db($yc){return$this->query(use_sql($yc));}function
query($G,$Yn=false){$H=$this->execute($G);$this->error="";if(!$H){$this->get_error();return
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
timeout($Oh){$this->query_timeout=(int)ceil($Oh/1000);return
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
as$Mo)$I[]=$Mo["message"];return$I;}function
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
fetch_field(){if(!$this->fields)$this->fields=sqlsrv_field_metadata($this->result);$Xn=[-155=>"datetimeoffset","time",-152=>"xml","varbinary","sql_variant",-11=>"uniqueidentifier","ntext","nvarchar","nchar","bit","tinyint","bigint","image","varbinary","binary","text",1=>"char","numeric","decimal","int","smallint","float","real","float",12=>"varchar",91=>"date","time","datetime",];$n=$this->fields[$this->offset++];$I=new
\stdClass;$I->name=$n["Name"];$I->native_type=idx($Xn,$n["Type"],"");return$I;}}function
last_id($H){return(string)get_val("SELECT SCOPE_IDENTITY()");}function
explain(Db$g,$G){$g->query("SET SHOWPLAN_ALL ON");$I=$g->query($G);$g->query("SET SHOWPLAN_ALL OFF");return$I;}}else{abstract
class
MssqlDb
extends
PdoDb{function
quote($R){return
unicode_prefix($R).parent::quote($R);}function
select_db($yc){return$this->query(use_sql($yc));}function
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
$E){$Xj=$N["port"];$ld="sqlsrv:Server=$N[host]".($Xj?",$Xj":"").(isset($_GET["sql"])&&!self::$instance?";MultipleActiveResultSets=0":"");$zm=adminer()->connectSsl();foreach(["Encrypt","TrustServerCertificate"]as$x){if(isset($zm[$x]))$ld
.=";$x=".($zm[$x]?1:0);}return$this->dsn($ld,$W,$E,[\PDO::SQLSRV_ATTR_DIRECT_QUERY=>true]);}function
query($G,$Yn=false){if(!$this->timeout)return
parent::query($G,$Yn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->timeout);$this->timeout=0;$I=parent::query($G,$Yn);$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);return$I;}function
timeout($Oh){$this->query_timeout=(int)ceil($Oh/1000);return$this->pdo->setAttribute(\PDO::SQLSRV_ATTR_QUERY_TIMEOUT,$this->query_timeout);}}}elseif(extension_loaded("pdo_dblib")){class
Db
extends
MssqlDb{var$extension="PDO_DBLIB";function
attach(array$N,$W,#[\SensitiveParameter]
$E){$Xj=$N["port"];$hm=$N["socket"];$Xi=[1001=>0,1002=>true,];$I=$this->dsn("dblib:charset=utf8;host=$N[host]".($Xj!=""?";port=$Xj":($hm!=""?";unix_socket=$hm":"")),$W,$E,$Xi);if(!$I){$this->query("SET ANSI_NULLS, QUOTED_IDENTIFIER, CONCAT_NULL_YIELDS_NULL, ANSI_WARNINGS, ANSI_PADDING ON");$this->server_info=get_val("SELECT CAST(SERVERPROPERTY('ProductVersion') AS varchar(20))",0,$this);}return$I;}}}}class
Driver
extends
SqlDriver{static$extensions=["SQLSRV","PDO_SQLSRV","PDO_DBLIB"];static$jush="mssql";static$serverSocket=true;var$insertFunctions=["date|time"=>"getdate"];var$editFunctions=["int|decimal|real|float|money|datetime"=>"+/-","char|text"=>"+",];var$functions=["len","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];var$generated=["PERSISTED","VIRTUAL"];var$onActions="NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$inout="|OUTPUT";function
operators($Qm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){if($N=="")$N="localhost:1433";return
parent::connect($N,$W,$E);}function
select($S,array$M,array$Z,array$Qe,array$C=[],$z=1,$D=0,$mk=false){if($D&&!$C)$C=["(SELECT NULL)"];return
parent::select($S,$M,$Z,$Qe,$C,$z,$D,$mk);}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["tinyint"=>3,"smallint"=>5,"int"=>10,"bigint"=>20,"bit"=>1,"decimal"=>0,"numeric"=>0,"real"=>12,"float"=>53,"smallmoney"=>10,"money"=>20,"vector"=>0,],lang(37)=>["date"=>10,"smalldatetime"=>19,"datetime"=>23,"datetime2"=>19,"time"=>8,"datetimeoffset"=>26],lang(38)=>["char"=>8000,"varchar"=>8000,"text"=>2147483647,"nchar"=>4000,"nvarchar"=>4000,"ntext"=>1073741823,"uniqueidentifier"=>36,"xml"=>2147483647,"json"=>2147483647,"sql_variant"=>8000,"hierarchyid"=>892,],lang(39)=>["binary"=>8000,"varbinary"=>8000,"image"=>2147483647],lang(41)=>["geometry"=>0,"geography"=>0],];}function
types(){$eo=$this->unknownTypes();return
parent::types()+array_fill_keys($eo,0);}function
structuredTypes(){$eo=$this->unknownTypes();return
array_merge(parent::structuredTypes(),$eo);}private
function
unknownTypes(){static$I;if($I===null){$I=[];$Xn=array_flip(get_vals("SELECT name FROM sys.types WHERE is_user_defined = 0 ORDER BY name"));if($Xn){foreach($this->types
as$Qe=>$Te){foreach($Te
as$V=>$y){if(isset($Xn[$V]))unset($Xn[$V]);else
unset($this->types[$Qe][$V]);}if(!$this->types[$Qe])unset($this->types[$Qe]);}$I=array_keys($Xn);}}return$I;}function
typeName(\stdClass$n){return
idx((array)$n,'sqlsrv:decl_type',parent::typeName($n));}function
insertUpdate($S,array$K,array$kk){$o=fields($S);$jo=[];$Z=[];$O=reset($K);$e="c".implode(", c",range(1,count($O)));$gb=0;$Wf=[];foreach($O
as$x=>$X){$gb++;$B=idf_unescape($x);if(!$o[$B]["auto_increment"])$Wf[$x]="c$gb";if(isset($kk[$B]))$Z[]="$x = c$gb";else$jo[]="$x = c$gb";}$Eo=[];foreach($K
as$O)$Eo[]="(".implode(", ",$O).")";if($Z){$zf=queries("SET IDENTITY_INSERT ".table($S)." ON");$I=queries("MERGE ".table($S)." USING (VALUES\n\t".implode(",\n\t",$Eo)."\n) AS source ($e) ON ".implode(" AND ",$Z).($jo?"\nWHEN MATCHED THEN UPDATE SET ".implode(", ",$jo):"")."\nWHEN NOT MATCHED THEN INSERT (".implode(", ",array_keys($zf?$O:$Wf)).") VALUES (".($zf?$e:implode(", ",$Wf)).");");if($zf)queries("SET IDENTITY_INSERT ".table($S)." OFF");}else$I=queries("INSERT INTO ".table($S)." (".implode(", ",array_keys($O)).") VALUES\n".implode(",\n",$Eo));return$I;}function
begin(){remember_query("BEGIN TRANSACTION");return$this->conn->begin();}function
slowQuery($G,$tn){if($this->conn->extension!="PDO_DBLIB"){$this->conn->timeout=$tn;return$G;}}function
convertSearch($u,array$X,array$n){return
convert_field($n)?:(preg_match('~^(bit|n?text|xml|json|vector|uniqueidentifier|sql_variant|hierarchyid|geography|geometry)$~',$n["type"])?"CAST($u AS nvarchar(max))":$u);}function
quoteBinary($ql){return"0x".bin2hex($ql);}function
warnings(){$I=[];foreach($this->conn->warnings()as$wh){$wh=trim(preg_replace('~^(\[[^]]+])+~','',$wh));if($wh!="")$I[]=$wh;}return
nl_br(h(implode("\n",$I)));}function
tableHelp($B,$lg=false){$Ug=["sys"=>"catalog-views/sys-","INFORMATION_SCHEMA"=>"information-schema-views/",];$_=$Ug[get_schema()];if($_)return"relational-databases/system-$_".preg_replace('~_~','-',strtolower($B))."-transact-sql";}function
quoteStart(){return'\[|'.parent::quoteStart();}function
quoteEnd($P){return($P=='['?'(]])|](?!\z)':parent::quoteEnd($P));}function
isSystem($k,$L=""){return($L!=""?information_schema($k,$L)||preg_match('~^(guest|db_(owner|accessadmin|securityadmin|ddladmin|backupoperator|(deny)?data(reader|writer)))$~',$L):in_array($k,["master","tempdb","model","msdb"]));}}function
unicode_prefix($R){return(strlen($R)!=utf8_length($R)?"N":"");}function
idf_escape($u){return"[".str_replace("]","]]",$u)."]";}function
table($u){return($_GET["ns"]!=""?idf_escape($_GET["ns"]).".":"").idf_escape($u);}function
get_databases($ue){return
get_vals("SELECT name FROM sys.databases WHERE name NOT IN ('master', 'tempdb', 'model', 'msdb')");}function
limit($G,$Z,$z,$Ci=0,$Jl=" "){return($Ci?" $G$Z$Jl"."OFFSET $Ci ROWS FETCH NEXT $z ROWS ONLY":($z?" TOP ($z)":"")." $G$Z");}function
limit1($S,$G,$Z,$Jl="\n"){return
limit($G,$Z,1,0,$Jl);}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_key_vals("SELECT name, collation_name FROM sys.databases");return$I[$k];}function
logged_user(){return
get_val("SELECT SUSER_NAME()");}function
tables_list(){return
get_key_vals("SELECT name, type_desc FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ORDER BY name");}function
count_tables(array$j){$I=[];foreach($j
as$k){connection()->select_db($k);$I[$k]=get_val("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES");}return$I;}function
table_status($B="",$ae=false){$I=[];$fm=[];foreach(($ae?[]:get_rows("SELECT object_id, SUM(CASE WHEN index_id < 2 THEN row_count ELSE 0 END) AS [Rows],
SUM(CASE WHEN index_id < 2 THEN used_page_count ELSE 0 END) * 8192 AS Data_length,
SUM(CASE WHEN index_id > 1 THEN used_page_count ELSE 0 END) * 8192 AS Index_length,
SUM(reserved_page_count - used_page_count) * 8192 AS Data_free
FROM sys.dm_db_partition_stats".($B!=""?"
WHERE object_id = OBJECT_ID(".q(table($B)).")":"")."
GROUP BY object_id",null,""))as$J){$xi=$J["object_id"];unset($J["object_id"]);$fm[$xi]=$J;}foreach(get_rows("SELECT ao.object_id, ao.name AS Name, ao.type_desc AS Engine,
	(SELECT cast(value as varchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', schema_name(schema_id), 'TABLE', ao.name, null, null)) AS Comment,
	CASE WHEN EXISTS (SELECT 1 FROM sys.indexes i WHERE i.object_id = ao.object_id AND i.is_disabled = 1) THEN 1 END AS invalid_index
FROM sys.all_objects AS ao
WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') ".($B!=""?"AND name = ".q($B):"ORDER BY name"))as$J){$xi=$J["object_id"];unset($J["object_id"]);$I[$J["Name"]]=$J+idx($fm,$xi,[]);}return$I;}function
is_view(array$T){return$T["Engine"]=="VIEW";}function
fk_support(array$T){return
true;}function
type_length($V,array$J){return(preg_match("~char|binary~",$V)?($J["max_length"]==-1?"max":intval($J["max_length"])/($V[0]=='n'?2:1)):($V=="decimal"?"$J[precision],$J[scale]":(preg_match('~^(datetime2|datetimeoffset|time)$~',$V)?$J["scale"]:($V=="vector"?(intval($J["max_length"])-8)/4:""))));}function
fields($S){$Qb=get_key_vals("SELECT objname, cast(value as varchar(max)) FROM fn_listextendedproperty('MS_DESCRIPTION', 'schema', ".q(get_schema()).", 'table', ".q($S).", 'column', NULL)");$I=[];$Rm=get_val("SELECT object_id FROM sys.all_objects WHERE schema_id = SCHEMA_ID(".q(get_schema()).") AND type IN ('S', 'U', 'V') AND name = ".q($S));foreach(get_rows("SELECT c.max_length, c.precision, c.scale, c.name, c.is_nullable, c.is_identity, c.collation_name,
	COALESCE(bt.name, t.name) type, d.definition [default], d.name default_constraint, i.is_primary_key
FROM sys.all_columns c
JOIN sys.types t ON c.user_type_id = t.user_type_id
LEFT JOIN sys.types bt ON t.system_type_id = bt.user_type_id AND t.is_user_defined = 1
LEFT JOIN sys.default_constraints d ON c.default_object_id = d.object_id
LEFT JOIN sys.index_columns ic ON c.object_id = ic.object_id AND c.column_id = ic.column_id
LEFT JOIN sys.indexes i ON ic.object_id = i.object_id AND ic.index_id = i.index_id
WHERE c.object_id = ".q($Rm))as$J){$V=$J["type"];$y=type_length($V,$J);$l=$J["default"];$Fc=false;if(preg_match("~^\\(N?('(?:[^']|'')*')\\)$~s",$l,$A))$l=idf_unescape($A[1]);elseif(preg_match('~^\(\(([-+]?[\d.]+)\)\)$~',$l,$A))$l=$A[1];elseif($l!==null){$l=preg_replace('~^\((.*)\)$~s','\1',$l);$Fc=true;}$I[$J["name"]]=["field"=>$J["name"],"full_type"=>$V.($y!=""?"($y)":""),"type"=>$V,"length"=>$y,"default"=>$l,"default_sql"=>$Fc,"default_constraint"=>$J["default_constraint"],"null"=>$J["is_nullable"],"auto_increment"=>$J["is_identity"],"collation"=>$J["collation_name"],"privileges"=>($V=="timestamp"?["select"=>1,"where"=>1,"order"=>1]:["insert"=>1,"select"=>1,"update"=>1,"where"=>1,"order"=>1]),"primary"=>$J["is_primary_key"],"comment"=>$Qb[$J["name"]],];}foreach(get_rows("SELECT * FROM sys.computed_columns WHERE object_id = ".q($Rm))as$J){$I[$J["name"]]["generated"]=($J["is_persisted"]?"PERSISTED":"VIRTUAL");$I[$J["name"]]["default"]=$J["definition"];}return$I;}function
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
alter_table($S,$B,array$o,array$we,$f,$zd,$Ib,$Na,$Fj){$b=[];$Qb=[];$ij=fields($S);foreach($o
as$n){$d=idf_escape($n[0]);$X=$n[1];if(!$X)$b["DROP"][]=" COLUMN $d";else{$gj=idx($ij[$n[0]],"comment");if($X[5]!=($gj!=""?" COMMENT ".q($gj):""))$Qb[idf_unescape($X[0])]=[$gj!="",substr($X[5],9)];unset($X[5]);if(preg_match('~ AS ~',$X[3]))unset($X[1],$X[2]);if($n[0]=="")$b["ADD"][]="\n  ".implode("",$X).($S==""?str_replace(" FOREIGN KEY ($X[0])","",$we[$X[0]]):"");else{$l=$X[3];unset($X[3]);unset($X[6]);if($d!=$X[0])queries("EXEC sp_rename ".q(table($S).".$d").", ".q(idf_unescape($X[0])).", 'COLUMN'");$b["ALTER COLUMN ".implode("",$X)][]="";$hj=$ij[$n[0]];if(default_value($hj)!=$l){if($hj["default"]!==null)$b["DROP"][]=" ".idf_escape($hj["default_constraint"]);if($l)$b["ADD"][]="\n $l FOR $d";}}}}if($S==""){$ma=(array)$b["ADD"];foreach($we
as$x=>$X){if(!is_string($x))$ma[]="\n$X";}if(!queries("CREATE TABLE ".table($B)." (".implode(",",$ma)."\n)"))return
false;}else{if($S!=$B)queries("EXEC sp_rename ".q(table($S)).", ".q($B));if($we)$b[""]=$we;foreach($b
as$x=>$X){if(!queries("ALTER TABLE ".table($B)." $x".implode(",",$X)))return
false;}}$tk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($B);foreach($Qb
as$x=>$X){list($gd,$Ob)=$X;$uk="$tk, @level2type = N'Column', @level2name = ".q($x);if($gd)queries("EXEC sp_dropextendedproperty $uk");if($Ob!="")queries("EXEC sp_addextendedproperty $uk, @value = $Ob");}if($f!==null){if(idx(table_status1($B),"Comment")!="")queries("EXEC sp_dropextendedproperty $tk");if($f!="")queries("EXEC sp_addextendedproperty $tk, @value = ".q($f));}return
true;}function
alter_indexes($S,$b){$v=[];$gd=[];$xk=[];foreach($b
as$X){if($X[2]=="DROP"){if($X[0]=="PRIMARY"||($X[0]=="UNIQUE"&&get_val("SELECT is_unique_constraint FROM sys.indexes WHERE object_id = OBJECT_ID(".q(table($S)).") AND name = ".q($X[1]))))$gd[]=idf_escape($X[1]);else$v[]=idf_escape($X[1])." ON ".table($S);}else$xk[]=($X[0]!="PRIMARY"?"CREATE $X[0] ".($X[0]!="INDEX"?"INDEX ":"").idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S):"ALTER TABLE ".table($S)." ADD PRIMARY KEY")." (".implode(", ",$X[2]).")";}if($gd)array_unshift($xk,"ALTER TABLE ".table($S)." DROP ".implode(", ",$gd));if($v)array_unshift($xk,"DROP INDEX ".implode(", ",$v));foreach($xk
as$G){if(!queries($G))return
false;}return
true;}function
found_rows(array$T,array$Z){}function
foreign_keys($S){$I=[];$Ni=["CASCADE","NO ACTION","SET NULL","SET DEFAULT"];$L=get_schema();foreach(get_rows("EXEC sp_fkeys @fktable_name = ".q($S).", @fktable_owner = ".q($L))as$J){$q=&$I[$J["FK_NAME"]];$q["db"]=($J["PKTABLE_QUALIFIER"]==DB?"":$J["PKTABLE_QUALIFIER"]);$q["ns"]=($J["PKTABLE_OWNER"]==$L?"":$J["PKTABLE_OWNER"]);$q["table"]=$J["PKTABLE_NAME"];$q["on_update"]=$Ni[$J["UPDATE_RULE"]];$q["on_delete"]=$Ni[$J["DELETE_RULE"]];$q["source"][]=$J["FKCOLUMN_NAME"];$q["target"][]=$J["PKCOLUMN_NAME"];}return$I;}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Jo){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Jo)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Jo,$in){return
apply_queries("ALTER SCHEMA ".idf_escape($in)." TRANSFER",array_merge($U,$Jo));}function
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
routine($B,$V){$Ic=get_val("SELECT m.definition
FROM sys.objects o
JOIN sys.sql_modules m ON m.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)." AND o.type = ".q($V=="PROCEDURE"?"P":"FN"));if(!$Ic)return[];preg_match('~^((?:[^[]|\[[^]]*])*\s+AS\s+)(?=\S)(.*)\z~isU',$Ic,$A);$if=$A[1];$I=["definition"=>$A[2],"fields"=>[]];foreach(get_rows("SELECT p.name, TYPE_NAME(p.user_type_id) [type], p.max_length, p.precision, p.scale, p.is_output
FROM sys.parameters p
JOIN sys.objects o ON p.object_id = o.object_id
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.name = ".q($B)."
ORDER BY p.parameter_id")as$J){$ge=$J["type"];$y=type_length($ge,$J);$n=["field"=>preg_replace('~^@~','',$J["name"]),"type"=>$ge,"length"=>$y,"full_type"=>$ge.($y!=""?"($y)":""),"null"=>true,"inout"=>($J["is_output"]?"OUTPUT":""),"default"=>($J["name"]!=""&&preg_match('~'.preg_quote($J["name"],"~").'\s(?:[^=,(\'@]|\([^)]*\))*=\s*(N?\'(?:[^\']|\'\')*+\'|[-+]?[\w.]+)~i',$if,$A)?$A[1]:null),];if($n["field"]=="")$I["returns"]=$n;else$I["fields"][]=$n;}return$I;}function
routines(){return
get_rows("SELECT o.name SPECIFIC_NAME, o.name ROUTINE_NAME,
	CASE o.type WHEN 'P' THEN 'PROCEDURE' ELSE 'FUNCTION' END ROUTINE_TYPE, TYPE_NAME(p.user_type_id) DTD_IDENTIFIER
FROM sys.objects o
LEFT JOIN sys.parameters p ON o.object_id = p.object_id AND p.parameter_id = 0
WHERE o.schema_id = SCHEMA_ID(".q(get_schema()).") AND o.type IN ('P', 'FN')
ORDER BY o.name");}function
routine_languages(){return[];}function
routine_options($hl){return[];}function
routine_id($B,array$J){return
table($B);}function
schemas(){return
get_vals("SELECT name FROM sys.schemas");}function
get_schema(){if($_GET["ns"]!="")return$_GET["ns"];return
get_val("SELECT SCHEMA_NAME()");}function
set_schema($L,$h=null){$_GET["ns"]=$L;return!!get_val("SELECT 1 FROM sys.schemas WHERE name = ".q($L),0,$h);}function
schema_comment($L){return(string)get_val("SELECT CAST(value AS nvarchar(max)) FROM fn_listextendedproperty('MS_Description', 'SCHEMA', ".q($L).", NULL, NULL, NULL, NULL)");}function
set_schema_comment($L,$f){$tk="@name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L);return(schema_comment($L)==""||queries("EXEC sp_dropextendedproperty $tk"))&&($f==""||queries("EXEC sp_addextendedproperty $tk, @value = ".q($f)));}function
create_sql($S,$Na,$Gm){$Q=table_status1($S);if(is_view($Q)){$Io=view($S);return"CREATE VIEW ".table($S)." AS $Io[select]";}$tk="EXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q(get_schema()).", @level1type = N'Table', @level1name = ".q($S);$Qb=($Q["Comment"]!=""?";\n\n$tk, @value = ".q($Q["Comment"]):"");$o=[];$kk=false;foreach(fields($S)as$B=>$n){$X=process_field($n,$n);if($X[6])$kk=true;unset($X[5]);if($n["generated"])unset($X[1],$X[2]);$o[]=implode("",$X);if($n["comment"]!="")$Qb
.=";\n\n$tk, @level2type = N'Column', @level2name = ".q($B).", @value = ".q($n["comment"]);}foreach(indexes($S)as$B=>$v){if(!$kk||$v["type"]!="PRIMARY"){$e=[];foreach($v["columns"]as$x=>$X)$e[]=idf_escape($X).($v["descs"][$x]?" DESC":"");$B=idf_escape($B);$o[]=($v["type"]=="INDEX"?"INDEX $B":"CONSTRAINT $B ".($v["type"]=="UNIQUE"?"UNIQUE":"PRIMARY KEY"))." (".implode(", ",$e).")";}}foreach(driver()->checkConstraints($S)as$B=>$tb)$o[]="CONSTRAINT ".idf_escape($B)." CHECK ($tb)";return"CREATE TABLE ".table($S)." (\n\t".implode(",\n\t",$o)."\n)$Qb";}function
foreign_keys_sql($S){$o=[];foreach(foreign_keys($S)as$we)$o[]=ltrim(format_foreign_key($we));return($o?"ALTER TABLE ".table($S)." ADD\n\t".implode(",\n\t",$o).";\n\n":"");}function
truncate_sql($S){return"TRUNCATE TABLE ".table($S);}function
use_sql($yc,$Gm=""){return"USE ".idf_escape($yc);}function
use_schema_sql($L,$Gm){$B=idf_escape($L);$i="EXEC(".q("CREATE SCHEMA $B").")";$f=schema_comment($L);if($f!="")$i="BEGIN\n$i\nEXEC sp_addextendedproperty @name = N'MS_Description', @level0type = N'Schema', @level0name = ".q($L).", @value = ".q($f)."\nEND";return($Gm=="DROP+CREATE"?"DROP SCHEMA IF EXISTS $B;\n":"")."IF SCHEMA_ID(".q($L).") IS NULL $i";}function
trigger_sql($S){$I="";foreach(triggers($S)as$B=>$Mn)$I
.=create_trigger(" ON ".table($S),trigger($B,$S)).";";return$I;}function
convert_field(array$n){if($n["type"]=="timestamp")return"CONVERT(varchar(18), CONVERT(binary(8), ".idf_escape($n["field"])."), 1)";}function
unconvert_field(array$n,$I){return($n["type"]=="timestamp"?"CONVERT(binary(8), $I, 1)":$I);}function
support($be){return
preg_match('~^(check|comment|columns|database|drop_col|dump|fast_status|indexes|descidx|procedure|routine|routine_default|scheme|sql|table|transaction_ddl|trigger|view|view_trigger)$~',$be);}}add_driver("oracle","Oracle");if(isset($_GET["oracle"])){define('Adminer\DRIVER',"oracle");function
easy_connect(array$N){return
url_host($N["host"]).($N["port"]!=""?":$N[port]":"").$N["path"];}if(extension_loaded("oci8")&&$_GET["ext"]!="pdo"){class
Db
extends
SqlDb{var$extension="OCI8";var$error_offset=0;var$timeout=0;private$link,$transaction=false;private$query_timeout=0;function
attach(array$N,$W,#[\SensitiveParameter]
$E){$this->link=@oci_new_connect($W,$E,easy_connect($N),"AL32UTF8");if($this->link){$this->server_info=oci_server_version($this->link);return'';}$m=oci_error();return($m?$m["message"]:lang(33));}function
quote($R){return"'".str_replace("'","''",$R)."'";}function
select_db($yc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($yc));}function
query($G,$Yn=false){$H=oci_parse($this->link,$G);$this->error="";$this->error_offset=0;if(!$H){$m=oci_error($this->link);$this->errno=$m["code"];$this->error=$m["message"];return
false;}$tn=$this->timeout;$_k=$this->query_timeout;if($tn){$this->timeout=0;$this->timeout(1000*$tn);}$Gd=[];$I=adminer()->executeQuery($G,function()use($H,&$Gd){$Gd=php_errors(function()use($H,&$I){$I=oci_execute($H,($this->transaction?OCI_NO_AUTO_COMMIT:OCI_COMMIT_ON_SUCCESS));});return$I;});if($tn)$this->timeout($_k);if($Gd)$this->error=end($Gd);if(!$I){$m=oci_error($H);$this->error_offset=($m?$m["offset"]:0);}if($I){if(oci_num_fields($H))return
new
Result($H);$this->affected_rows=oci_num_rows($H);oci_free_statement($H);}return$I;}function
timeout($Oh){$this->query_timeout=$Oh;return
function_exists('oci_set_call_timeout')&&oci_set_call_timeout($this->link,$Oh);}function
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
select_db($yc){return$this->query("ALTER SESSION SET CURRENT_SCHEMA = ".idf_escape($yc));}function
query($G,$Yn=false){$tn=$this->timeout;if(!$tn)return
parent::query($G,$Yn);$_k=$this->query_timeout;$this->timeout=0;$this->timeout(1000*$tn);$I=parent::query($G,$Yn);$this->timeout($_k);return$I;}function
timeout($Oh){$this->query_timeout=$Oh;return$this->pdo->setAttribute(1004,$Oh);}}}class
Driver
extends
SqlDriver{static$extensions=["OCI8","PDO_OCI"];static$jush="oracle";static$serverPath=true;var$insertFunctions=["date"=>"current_date","timestamp"=>"current_timestamp",];var$editFunctions=["number|float|double"=>"+/-","date|timestamp"=>"+ interval/- interval","char|clob"=>"||",];var$functions=["length","lower","round","upper"];var$grouping=["avg","count","count distinct","max","min","sum"];function
operators($Qm){return["=","<",">","<=",">=","!=","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_object($g))$g->query("ALTER SESSION SET CURSOR_SHARING = FORCE"." NLS_DATE_FORMAT = 'YYYY-MM-DD HH24:MI:SS'"." NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF'"." NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS.FF TZH:TZM'");return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["number"=>38,"binary_float"=>12,"binary_double"=>21],lang(37)=>["date"=>19,"timestamp"=>29,"interval year"=>12,"interval day"=>28],lang(38)=>["char"=>2000,"varchar2"=>4000,"nchar"=>2000,"nvarchar2"=>4000,"clob"=>4294967295,"nclob"=>4294967295],lang(39)=>["raw"=>2000,"long raw"=>2147483648,"blob"=>4294967295,"bfile"=>4294967296],lang(41)=>["sdo_geometry"=>0],];}function
begin(){return$this->conn->begin();}function
slowQuery($G,$tn){$this->conn->timeout=$tn;return$G;}function
convertSearch($u,array$X,array$n){$V=$n["type"];$Oj=strpos($X["op"],"LIKE")!==false;if($V=="xmltype")return"XMLSERIALIZE(CONTENT $u AS VARCHAR2(4000))";if($V=="json")return"JSON_SERIALIZE($u)";if(preg_match('~^(date|timestamp)~',$V))return"TO_CHAR($u, 'YYYY-MM-DD HH24:MI:SS')";if(preg_match('~char~',$V)||(preg_match('~clob~',$V)&&$Oj))return$u;return(!$Oj&&preg_match(number_type(),$V)?$u:"TO_CHAR($u)");}function
quoteBinary($ql){return"HEXTORAW(".q(bin2hex($ql)).")";}function
typeName(\stdClass$n){return
strtolower(parent::typeName($n));}function
errorLine($G){$Ci=(isset($this->conn->error_offset)?$this->conn->error_offset:0);return($Ci?substr_count($G,"\n",0,min($Ci,strlen($G)))+1:0);}function
tableHelp($B,$lg=false){if(DB=="SYS"){if(preg_match('~^G?V_\$(.+)~',$B,$A))return"refrn/V-$A[1].html";if(preg_match('~^(ALL|DBA|USER)_~',$B))return"refrn/$B.html";}}function
select($S,array$M,array$Z,array$Qe,array$C=[],$z=1,$D=0,$mk=false){if(in_array("*",$M)){$gc=[];$_e=false;foreach(fields($S)as$B=>$n){$Ha=convert_field($n);$_e=($_e||$Ha);$gc[]=($Ha?"$Ha AS ":"").idf_escape($B);}if($_e)$M=$gc;}return
parent::select($S,$M,$Z,$Qe,$C,$z,$D,$mk);}function
allFields(){$I=[];$K=get_rows('SELECT c.table_name "tab", c.column_name "field", c.data_type "type", c.nullable "nullable",
	c.data_precision "precision", c.data_scale "scale", c.char_col_decl_length "char_length"
FROM all_tab_columns c
WHERE '.where_owner("c.owner").'
ORDER BY c.table_name, c.column_id',$this->conn);foreach($K
as$J){$y=($J["precision"]==""&&$J["scale"]!=""?"*":$J["precision"]).",$J[scale]";$J["length"]=(strpos($J["type"],"(")?"":($y==","?$J["char_length"]:$y));$J["type"]=strtolower($J["type"]);$J["null"]=($J["nullable"]=="Y");$I[$J["tab"]][]=$J;}return$I;}}function
idf_escape($u){return'"'.str_replace('"','""',$u).'"';}function
table($u){return
idf_escape($u);}function
get_databases($ue){$I=get_vals("SELECT username FROM all_users WHERE oracle_maintained = 'N' ORDER BY 1");return($I?:get_vals("SELECT username FROM all_users ORDER BY 1"));}function
limit($G,$Z,$z,$Ci=0,$Jl=" "){return($Ci?" * FROM (SELECT t.*, rownum AS rnum FROM (SELECT $G$Z) t WHERE rownum <= ".($z+$Ci).") WHERE rnum > $Ci":($z?" * FROM (SELECT $G$Z) WHERE rownum <= ".($z+$Ci):" $G$Z"));}function
limit1($S,$G,$Z,$Jl="\n"){return" $G$Z";}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_val("SELECT value FROM nls_database_parameters WHERE parameter = 'NLS_CHARACTERSET'");return$I;}function
logged_user(){return
get_val("SELECT USER FROM DUAL");}function
where_owner($rj="owner"){return"$rj = ".q(DB);}function
views_table($e){return"(SELECT $e FROM all_views WHERE ".where_owner().")";}function
objects_table(){return"(SELECT object_name, DECODE(object_type, 'VIEW', 'view', 'table') object_type FROM all_objects WHERE ".where_owner()." AND object_type IN ('TABLE', 'VIEW'))";}function
tables_list(){return
get_key_vals("SELECT * FROM ".objects_table()." ORDER BY 1");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=get_val("SELECT COUNT(*) FROM all_objects WHERE object_type IN ('TABLE', 'VIEW') AND owner = ".q($k));return$I;}function
table_status($B="",$ae=false){$I=[];$wl=q($B);if($ae||$B!=""){foreach(get_rows('SELECT object_name "Name", object_type "Engine" FROM '.objects_table().($B!=""?" WHERE object_name = $wl":"").' ORDER BY 1')as$J)$I[$J["Name"]]=$J;return$I;}foreach(get_rows('SELECT t.table_name "Name", \'table\' "Engine", s.bytes "Data_length", i.bytes "Index_length", t.num_rows "Rows"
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
fields($S){$I=[];$zf=null;$kk=[];foreach(table_constraints($S)as$Zb){if($Zb["type"]=="P")$kk=$Zb["columns"];}foreach(get_rows("SELECT * FROM all_tab_columns WHERE table_name = ".q($S)." AND ".where_owner()." ORDER BY column_id")as$J){$V=$J["DATA_TYPE"];$y=($J["DATA_PRECISION"]==""&&$J["DATA_SCALE"]!=""?"*":$J["DATA_PRECISION"]).",$J[DATA_SCALE]";if($y==","){$y=($V=="RAW"?$J["DATA_LENGTH"]:(preg_match('~CHAR~',$V)?$J["CHAR_COL_DECL_LENGTH"]:""));if($J["CHAR_USED"]=="C"&&preg_match('~^(VARCHAR2|CHAR)$~',$V))$y="$J[CHAR_LENGTH] CHAR";}elseif(strpos($V,"("))$y="";$l=$J["DATA_DEFAULT"];$Fc=false;if($l!==null){$l=rtrim($l);if(preg_match("~^'(?:[^']|'')*'\$~s",$l))$l=idf_unescape($l);elseif(preg_match('~^NULL$~i',$l))$l=null;else$Fc=!is_numeric($l);}if($J["IDENTITY_COLUMN"]=="YES"){if($zf===null)$zf=get_key_vals("SELECT column_name, generation_type FROM all_tab_identity_cols WHERE table_name = ".q($S)." AND ".where_owner());$l="GENERATED ".$zf[$J["COLUMN_NAME"]].($J["DEFAULT_ON_NULL"]=="YES"?" ON NULL":"")." AS IDENTITY";}$pk=["insert"=>1,"select"=>1,"update"=>1,"order"=>1];if($J["DATA_TYPE_OWNER"]==""||$V=="XMLTYPE")$pk["where"]=1;$I[$J["COLUMN_NAME"]]=["field"=>$J["COLUMN_NAME"],"full_type"=>$V.($y?"($y)":""),"type"=>strtolower($V),"length"=>$y,"default"=>$l,"default_sql"=>($Fc&&$J["IDENTITY_COLUMN"]!="YES"),"null"=>($J["NULLABLE"]=="Y"),"auto_increment"=>($J["IDENTITY_COLUMN"]=="YES"),"privileges"=>$pk,"primary"=>in_array($J["COLUMN_NAME"],$kk),];}return$I;}function
table_constraints($S,$h=null){static$ib=[];if(!$h&&isset($ib[$S]))return$ib[$S];$I=[];foreach(get_rows('SELECT c.constraint_name "name", c.constraint_type "type", c.r_owner "r_owner", c.r_constraint_name "r_constraint", c.delete_rule "delete_rule", cc.column_name "column"
FROM all_constraints c
JOIN all_cons_columns cc ON cc.owner = c.owner AND cc.constraint_name = c.constraint_name
WHERE c.constraint_type IN (\'P\', \'U\', \'R\') AND '.where_owner("c.owner")." AND c.table_name = ".q($S).'
ORDER BY cc.position',$h)as$J){$B=$J["name"];$I[$B]["type"]=$J["type"];$I[$B]["r_owner"]=$J["r_owner"];$I[$B]["r_constraint"]=$J["r_constraint"];$I[$B]["delete_rule"]=$J["delete_rule"];$I[$B]["columns"][]=$J["column"];}if(!$h)$ib[$S]=$I;return$I;}function
indexes($S,$h=null){$I=[];$ac=[];$Ej=[];foreach(table_constraints($S,$h)as$B=>$Zb)$ac[$B]=$Zb["type"];foreach(get_rows("SELECT aic.*, atc.data_default, ai.status, ai.partitioned
FROM all_ind_columns aic
JOIN all_indexes ai ON ai.owner = aic.index_owner AND ai.index_name = aic.index_name
LEFT JOIN all_tab_cols atc ON aic.column_name = atc.column_name AND aic.table_name = atc.table_name AND aic.index_owner = atc.owner
WHERE aic.table_name = ".q($S)." AND ".where_owner("aic.table_owner")."
ORDER BY aic.column_position",$h)as$J){$Lf=$J["INDEX_NAME"];$Mb=$J["DATA_DEFAULT"];$Mb=($Mb?trim($Mb,'"'):$J["COLUMN_NAME"]);$V=idx($ac,$Lf);$I[$Lf]["type"]=($V=="P"?"PRIMARY":($V=="U"?"UNIQUE":"INDEX"));$I[$Lf]["invalid"]=($J["STATUS"]=="UNUSABLE");$I[$Lf]["columns"][]=$Mb;$I[$Lf]["lengths"][]=($J["CHAR_LENGTH"]&&$J["CHAR_LENGTH"]!=$J["COLUMN_LENGTH"]?$J["CHAR_LENGTH"]:null);$I[$Lf]["descs"][]=($J["DESCEND"]&&$J["DESCEND"]=="DESC"?'1':null);if($J["PARTITIONED"]=="YES")$Ej[$Lf]=q($Lf);}if($Ej){$Ef=where_owner("index_owner")." AND index_name IN (".implode(", ",$Ej).") AND status = 'UNUSABLE'";foreach(get_rows("SELECT index_name FROM all_ind_partitions WHERE $Ef UNION SELECT index_name FROM all_ind_subpartitions WHERE $Ef",$h)as$J)$I[$J["INDEX_NAME"]]["invalid"]=true;}uasort($I,function($ia,$Ra){$C=["PRIMARY"=>0,"UNIQUE"=>1,"INDEX"=>2];return$C[$ia["type"]]-$C[$Ra["type"]];});return$I;}function
view($B){$K=get_rows('SELECT text "select" FROM '.views_table("view_name, text").' WHERE view_name = '.q($B));return($K?$K[0]:[]);}function
collations(){return[];}function
information_schema($k,$L=""){return
in_array($L!=""?$L:$k,["INFORMATION_SCHEMA","SYS","SYSTEM"]);}function
error(){return
h(connection()->error);}function
explain(Db$g,$G){$g->query("EXPLAIN PLAN FOR $G");return$g->query("SELECT * FROM plan_table");}function
found_rows(array$T,array$Z){}function
auto_increment(){return"";}function
alter_table($S,$B,array$o,array$we,$f,$zd,$Ib,$Na,$Fj){$b=$gd=[];$ij=($S?fields($S):[]);foreach($o
as$n){$X=$n[1];if($X&&$n[0]!=""&&idf_escape($n[0])!=$X[0])queries("ALTER TABLE ".table($S)." RENAME COLUMN ".idf_escape($n[0])." TO $X[0]");$hj=$ij[$n[0]];if($X&&$hj){$Ei=process_field($hj,$hj);if(array_slice($X,1)==array_slice($Ei,1))continue;if($X[2]==$Ei[2])$X[2]="";}if($X){list($X[2],$X[3])=[$X[3],$X[2]];$b[]=($S!=""?($n[0]!=""?"MODIFY (":"ADD ("):"  ").implode($X).($S!=""?")":"");}else$gd[]=idf_escape($n[0]);}$b=array_merge($b,$we);if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)");return(!$b||queries("ALTER TABLE ".table($S)."\n".implode("\n",$b)))&&(!$gd||queries("ALTER TABLE ".table($S)." DROP (".implode(", ",$gd).")"))&&($S==$B||queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)));}function
alter_indexes($S,$b){$gd=[];$xk=[];foreach($b
as$X){if($X[0]!="INDEX"){$X[2]=preg_replace('~ DESC$~','',$X[2]);$i=($X[2]=="DROP"?"\nDROP CONSTRAINT ".idf_escape($X[1]):"\nADD".($X[1]!=""?" CONSTRAINT ".idf_escape($X[1]):"")." $X[0] ".($X[0]=="PRIMARY"?"KEY ":"")."(".implode(", ",$X[2]).")");array_unshift($xk,"ALTER TABLE ".table($S).$i);}elseif($X[2]=="DROP")$gd[]=idf_escape($X[1]);else$xk[]="CREATE INDEX ".idf_escape($X[1]!=""?$X[1]:uniqid($S."_"))." ON ".table($S)." (".implode(", ",$X[2]).")";}if($gd)array_unshift($xk,"DROP INDEX ".implode(", ",$gd));foreach($xk
as$G){if(!queries($G))return
false;}return
true;}function
foreign_keys($S){$I=[];$ln=[];foreach(table_constraints($S)as$B=>$Zb){if($Zb["type"]=="R"){$I[$B]=["source"=>$Zb["columns"],"target"=>[],"on_delete"=>$Zb["delete_rule"],"on_update"=>null,];$ln[$B]=[$Zb["r_owner"],$Zb["r_constraint"]];}}if($ln){$Z=[];foreach($ln
as$in)$Z[]="(owner = ".q($in[0])." AND constraint_name = ".q($in[1]).")";foreach(get_rows("SELECT owner, constraint_name, table_name, column_name FROM all_cons_columns WHERE ".implode(" OR ",array_unique($Z))." ORDER BY position")as$J){foreach($ln
as$B=>$in){if($in==[$J["OWNER"],$J["CONSTRAINT_NAME"]]){$I[$B]["db"]=($J["OWNER"]==DB?"":$J["OWNER"]);$I[$B]["table"]=$J["TABLE_NAME"];$I[$B]["target"][]=$J["COLUMN_NAME"];}}}}return$I;}function
trigger($B,$S){if($B=="")return[];$K=get_rows('SELECT trigger_name "Trigger", trigger_type "Type", triggering_event "Event", trigger_body "Statement"
FROM all_triggers
WHERE trigger_name = '.q($B)." AND ".where_owner());$I=reset($K);if($I){$V=$I["Type"];$I["Timing"]=(preg_match('~^(BEFORE|AFTER|INSTEAD OF)~',$V,$A)?$A[1]:$V);$I["Type"]=(preg_match('~EACH ROW~',$V)||$V=="INSTEAD OF"?"FOR EACH ROW":"");}return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SELECT trigger_name, trigger_type, triggering_event FROM all_triggers WHERE table_name = ".q($S)." AND ".where_owner())as$J)$I[$J["TRIGGER_NAME"]]=[preg_replace('~ (STATEMENT|EACH ROW)$~','',$J["TRIGGER_TYPE"]),$J["TRIGGERING_EVENT"]];return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","DELETE","INSERT OR UPDATE","INSERT OR DELETE","UPDATE OR DELETE","INSERT OR UPDATE OR DELETE"],"Type"=>["FOR EACH ROW",""],];}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Jo){return
apply_queries("DROP VIEW",$Jo);}function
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
support($be){return
preg_match('~^(columns|database|drop_col|fast_status|indexes|descidx|processlist|sql|status|table|trigger|variables|view|view_trigger)$~',$be);}}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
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
databases($ue=true){return
get_databases($ue);}function
pluginsLinks(){}function
operators($Qm=null){return
driver()->operators($Qm);}function
schemas(){$I=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$I))array_unshift($I,$_GET["ns"]);return$I;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$pc){return$pc;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(45)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$tf=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$Hl=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($tf!=""?" - $tf":""),'short_name'=>'Adminer','description'=>lang(46),'start_url'=>$Hl,'scope'=>$Hl,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($uc=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$I=[];foreach(["","-dark"]as$Jh){$p="adminer$Jh.css";if(file_exists($p)){$ie=file_get_contents($p);$I["$p?v=".crc32($ie)]=($Jh?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$ie)?'':'light'));}}return$I;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th id="label-driver">'.lang(47).'<td>',html_select("auth[driver]",SqlDriver::$drivers,DRIVER,on('change','loginDriver'),'label-driver')),adminer()->loginFormField('server','<tr><th id="label-server">'.lang(48).'<td>',"<input name='auth[server]' aria-labelledby='label-server' value='".h(SERVER)."' title='".lang(49)."' placeholder='localhost' autocapitalize='off'>"),adminer()->loginFormField('username','<tr><th id="label-username">'.lang(50).'<td>','<input name="auth[username]" id="username" aria-labelledby="label-username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'.script("fire(qs('#username').form['auth[driver]'], 'change');")),adminer()->loginFormField('password','<tr><th id="label-password">'.lang(51).'<td>','<input type="password" name="auth[password]" aria-labelledby="label-password" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th id="label-db">'.lang(17).'<td>','<input name="auth[db]" aria-labelledby="label-db" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(52)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(53))."\n";}function
loginFormField($B,$kf,$Y){return$kf.$Y."\n";}function
login($Zg,#[\SensitiveParameter]
$E){if($E=="")return
lang(54).require_password_link(null);if(!Driver::$passwords)return
lang(55).require_password_link($E);if(!password_required())return
lang(56).require_password_link($E);return
true;}function
tableName(array$Qm){return
h($Qm["Name"]);}function
fieldName(array$n,$C=0){$V=$n["full_type"].($n["null"]?" NULL":"");$f=$n["comment"];return'<span title="'.h($V.($f!=""?($V?": ":"").$f:'')).'">'.h($n["field"]).'</span>';}function
commentValue($V,$f){if($f==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($f);$dk=function($ql,$mb='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$mb>",preg_replace('~\|$~m',"",rtrim($ql))));};$S='(\+--[-+]+\+\n)';$J='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$J$S?($J*)$S?~m",function($A)use($dk){return"<table>\n".($A[1]?"<thead>".$dk($A[2],'th')."<tbody>\n":$dk($A[2])).$dk($A[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($f))))."</pre>\n";}function
commentInput($V,$c,$f){$Y=h($f);return(preg_match('~\n~',$Y)?"<textarea$c rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");}function
selectLinks(array$Qm,$O=""){$B=$Qm["Name"];echo'<p class="links">';$Ug=[];if($B!="")$Ug["select"]=lang(57);if(support("table")||support("indexes"))$Ug["table"]=lang(58);if(support("table")){if(is_view($Qm)){if(support("view"))$Ug["view"]=lang(59);}elseif(function_exists('Adminer\alter_table')&&$B!="")$Ug["create"]=lang(60);}if($O!==null)$Ug["edit"]=lang(61);foreach($Ug
as$x=>$X)echo" <a href='".h(ME)."$x=".url_escape($B).($x=="edit"?$O:"")."'".bold(isset($_GET[$x])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$Pm){return[];}function
backwardKeysPrint(array$Ta,array$J){}function
selectQuery($G,$P,$Zd=false){$I="\n";if(!$Zd&&($No=driver()->warnings())){$t="warnings";$I=", <a href='#$t' class='toggle'>".lang(62)."</a>"."$I<div id='$t' class='hidden'>\n$No</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>(".format_time($P).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($G)."' class='hover'>".lang(20)."</a>":"").$I;}function
sqlCommandQuery($G){return
shorten_utf8(trim($G),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$g,$G,array$ej){$H=explain($g,$G);if(!$H)return"";ob_start();print_select_result($H,$g,$ej);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$K,array$xe){return$K;}function
selectLink($X,array$n){}function
selectVal($X,$_,array$n,$lj){$I=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$n["type"])&&!preg_match("~var~",$n["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$n["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($n)&&!is_utf8($X))$I="<i>".lang(63,strlen($lj))."</i>";return($_?"<a href='".h($_)."'".(is_url($_)?target_blank():"").">$I</a>":$I);}function
editVal($X,array$n){return$X;}function
config(){return[];}function
tableStructurePrint(array$o,$Qm=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(64)."<th>".lang(65).(support("comment")?"<th>".lang(66):"")."<tbody>\n";$xo=(support("type")?types():[]);foreach($o
as$n){echo"<tr><th>".h($n["field"]).doc_link([JUSH=>$n["doc"]]);$V=h($n["full_type"]);$Ib=h($n["collation"]);echo"<td><span title='$Ib'>".(in_array($V,$xo)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($Ib&&isset($Qm["Collation"])&&$Ib!=$Qm["Collation"]?" $Ib":""))."</span>",($n["null"]?" <i>NULL</i>":""),($n["auto_increment"]?" <i>".lang(67)."</i>":""),(isset($n["default"])?" <span title='".lang(68)."'>[<b>".($n["generated"]||$n["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($n["default"])),80,"</code>"):h($n["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$n["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$w,array$Qm){$_j=false;foreach($w
as$B=>$v)$_j|=!!$v["partial"];echo"<table>\n";$Dc=first(driver()->indexAlgorithms($Qm));foreach($w
as$B=>$v){ksort($v["columns"]);$mk=[];foreach($v["columns"]as$x=>$X)$mk[]="<i>".h($X)."</i>".($v["lengths"][$x]?"(".h($v["lengths"][$x]).")":"").($v["descs"][$x]?" DESC":"");echo"<tr title='".h($B)."'>","<th>".h($v["type"]).($Dc&&$v['algorithm']!=$Dc?" (".h($v['algorithm']).")":""),"<td>".implode(", ",$mk).($v["invalid"]?" <span class='error'>INVALID</span>":"");if($_j)echo"<td>".($v['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($v['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($c,array$e,$Y="",$Sj=""){return
select_input($c,$e,$Y,$Sj);}function
selectColumnsPrint(array$M,array$e){print_fieldset("select",lang(69),$M);$s=0;$M[""]=[];foreach($M
as$x=>$X){$X=idx($_GET["columns"],$x,[]);$d=adminer()->selectColumnInput(" name='columns[$s][col]' aria-labelledby='legend-select' data-default=''".on('change',($x!==""?'selectFieldChange':'selectAddRow')),$e,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$s][fun]",[-1=>""]+array_filter([lang(70)=>driver()->functions,lang(71)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($x!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'),'legend-select')."($d)":$d)."</div>\n";$s++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$e,array$w,$Qm=null){print_fieldset("search",lang(18),$Z);foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$v["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($s)."]' aria-labelledby='legend-search'"." value='".h(idx($_GET["fulltext"],$s))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$s]",1,isset($_GET["boolean"][$s]),"BOOL"):''),"</div>\n";}$Ti=adminer()->operators($Qm);foreach(array_merge((array)$_GET["where"],[[]])as$s=>$X){$s=number($s);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Ti)))echo"<div>".adminer()->selectColumnInput(" name='where[$s][col]' aria-labelledby='legend-search' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$e,$X["col"],"(".lang(72).")"),html_select("where[$s][op]",$Ti,$X["op"]," data-default='".h(first($Ti))."'".on('change','selectFirstChange'),'legend-search'),"<input type='search' name='where[$s][val]' aria-labelledby='legend-search' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$C,array$e,array$w){print_fieldset("sort",lang(73),$C);$s=0;foreach((array)$_GET["order"]as$x=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectFieldChange'),$e,$X),checkbox("desc[$s]",1,isset($_GET["desc"][$x]),lang(74))."</div>\n";$s++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$s]' aria-labelledby='legend-sort' data-default=''".on('change','selectAddRow'),$e),checkbox("desc[$s]",1,false,lang(74))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($z){echo"<fieldset><legend id='legend-limit'>".lang(75)."</legend><div>","<input type='number' name='limit' class='size' aria-labelledby='legend-limit' value='".h($z?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($qn){echo"<fieldset><legend id='legend-length'>".lang(76)."</legend><div>","<input type='number' name='text_length' class='size' aria-labelledby='legend-length' value='".h($qn)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$w){echo"<fieldset><legend>".lang(77)."</legend><div>","<input type='submit' value='".lang(69)."'>"," <span id='noindex' title='".lang(78)."'></span>","<script".nonce().">\n","const indexColumns = ";$e=[];foreach($w
as$v){$tc=reset($v["columns"]);if($v["type"]!="FULLTEXT"&&$tc)$e[$tc]=1;}$e[""]=1;foreach($e
as$x=>$X)json_row($x);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$ud,array$e){}function
selectColumnsProcess(array$e,array$w){$M=[];$Qe=[];foreach((array)$_GET["columns"]as$x=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$M[$x]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$Qe[]=$M[$x];}}return[$M,$Qe];}function
selectSearchProcess(array$o,array$w,$Qm=null){$I=[];foreach($w
as$s=>$v){if($v["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$s)!="")$I[]=driver()->fulltextSql($s,$v,$_GET["fulltext"][$s],isset($_GET["boolean"][$s]));}$Ti=adminer()->operators($Qm);foreach((array)$_GET["where"]as$x=>$X){$X+=["col"=>"","op"=>first($Ti),"val"=>""];$_GET["where"][$x]=$X;$Gb=$X["col"];if(("$Gb$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$Ti)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Tb=[];foreach(($Gb!=""?[$Gb=>idx($o,$Gb,[])]:$o)as$B=>$n){if($Gb!=""||is_searchable($n,$X))$Tb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($B),$X,$n),$X["op"],$X["val"]);}$I[]=(count($Tb)==1?$Tb[0]:($Tb?"(".implode(" OR ",$Tb).")":"1 = 0"));}}return$I;}function
selectSearchCondition($d,$Pi,$X){if(preg_match('~IN$~',$Pi))return"$d $Pi ".($X!=""?process_in($X):"(NULL)");if($Pi=="BETWEEN")return"$d $Pi ".process_between($X);if($Pi=="SQL")return"$d $X";if(preg_match('~^(I?LIKE) %%$~',$Pi,$A))return"$d $A[1] ".q("%$X%");if($Pi=="FIND_IN_SET")return"$Pi(".q($X).", $d)";return"$d $Pi".(!preg_match('~NULL$~',$Pi)?" ".q($X):"");}function
selectOrderProcess(array$o,array$w){$I=[];foreach((array)$_GET["order"]as$x=>$X){if($X!=""){$r=preg_match('~^((COUNT\(DISTINCT |([A-Z0-9_]+)\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X,$A)&&($A[3]==""||in_array(strtolower($A[3]),array_merge(driver()->functions,driver()->grouping)));$I[]=($r?$X:idf_escape($X)).(isset($_GET["desc"][$x])?" DESC".(JUSH=='pgsql'&&(!isset($o[$X])||$o[$X]["null"])?" NULLS LAST":""):"");}}return$I;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$xe){return
false;}function
selectQueryBuild(array$M,array$Z,array$Qe,array$C,$z,$D){return"";}function
executeQuery($G,$kb){return$kb();}function
messageQuery($G,$sn,$Zd=false){restart_session();$qf=&get_session("queries");if(!idx($qf,$_GET["db"]))$qf[$_GET["db"]]=[];if(strlen($G)>1e6)$G=preg_replace('~[\x80-\xFF]+$~','',substr($G,0,1e6))."\n…";$qf[$_GET["db"]][]=[$G,time(),$sn];$sm="sql-".count($qf[$_GET["db"]]);$I="<a href='#$sm' class='toggle'>".lang(79)."</a> ".copy_icon()."\n";if(!$Zd&&($No=driver()->warnings())){$t="warnings-".count($qf[$_GET["db"]]);$I="<a href='#$t' class='toggle'>".lang(62)."</a>, $I<div id='$t' class='hidden'>\n$No</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $I<div id='$sm' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($G)>1e4?" data-full='".h($G)."'":"").">".shorten_utf8($G,1e4)."</code></pre>".($sn?" <span class='time'>($sn)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($qf[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$o,$J,$jo,$G='',$sn=''){echo($G!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$G))."</code> <span class='time'>($sn)</span>\n":"");}function
editFunctions(array$n){$I=($n["null"]?"NULL/":"");$gf=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$x=>$Ke){if(!$x||(!isset($_GET["call"])&&$gf)){foreach($Ke
as$Oj=>$X){if(!$Oj||preg_match("~$Oj~",$n["type"]))$I
.="/$X";}}if($x&&$Ke&&!preg_match('~set|bool~',$n["type"])&&!is_blob($n))$I
.="/SQL";}if($n["auto_increment"]&&!$gf)$I=lang(67);return
explode("/",$I);}function
editInput($S,array$n,$c,$Y){if($n["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$c value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$c,$n,$Y,"NULL");return"";}function
editHint($S,array$n,$Y){return"";}function
processInput(array$n,$Y,$r=""){if($r=="SQL")return$Y;$B=$n["field"];$I=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$r))$I="$r()";elseif(preg_match('~^current_(date|timestamp)$~',$r))$I=$r;elseif(preg_match('~^([+-]|\|\|)$~',$r))$I=idf_escape($B)." $r $I";elseif(preg_match('~^[+-] interval$~',$r))$I=idf_escape($B)." $r ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$I);elseif(preg_match('~^(addtime|subtime|concat)$~',$r))$I="$r(".idf_escape($B).", $I)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$r))$I="$r($I)";return
unconvert_field($n,$I);}function
dumpOutput(){$I=['text'=>lang(80),'file'=>lang(81)];if(function_exists('gzencode'))$I['gz']='gzip';return$I;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($k){}function
dumpTable($S,$Gm,$lg=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($Gm)dump_csv(array_keys(fields($S)));}else{if($lg==2){$o=[];foreach(fields($S)as$B=>$n)$o[]=idf_escape($B)." ".full_type_sql($n);$i="CREATE TABLE ".table($S)." (".implode(", ",$o).")";}else$i=create_sql($S,$_POST["auto_increment"],$Gm);set_utf8mb4($i);if($Gm&&$i){if(($Gm=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$lg==1)echo"DROP ".($lg==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($lg==1)$i=remove_definer($i);echo"$i;\n\n";}}}function
dumpData($S,$Gm,$G,array$M=[],array$Z=[],array$Qe=[],array$C=[]){if($Gm){$kh=(JUSH=="sqlite"?0:1048576);$o=[];$_f=false;if($_POST["format"]=="sql"){if($Gm=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$o=fields($S);if(JUSH=="mssql"){foreach($o
as$n){if($n["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$_f=true;break;}}}}$H=($G!=""?connection()->query($G,1):driver()->select($S,($M?:["*"]),$Z,$Qe,$C,0));if($H){$Wf="";$eb="";$ug=[];$Le=[];$qj="";$Im="";$de=($S!=''?'fetch_assoc':'fetch_row');$kc=0;while($J=$H->$de()){if(!$ug){$Eo=[];foreach($J
as$X){$n=$H->fetch_field();if(idx($o[$n->name],'generated')||(JUSH=="mssql"&&isset($o[$n->name])&&!isset($o[$n->name]["privileges"]["insert"]))){$Le[$n->name]=true;continue;}$ug[]=$n->name;if(JUSH=="pgsql"&&isset($o[$n->name])&&is_identity_always($o[$n->name]))$qj=" OVERRIDING SYSTEM VALUE";$x=idf_escape($n->name);$Eo[]="$x = VALUES($x)";}$Im=($Gm=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$Eo):"").";\n";}foreach($J
as$x=>$X){if(is_array($X))$J[$x]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($Gm=="table"){dump_csv($ug);$Gm="INSERT";}dump_csv($J);}else{if(!$Wf)$Wf="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$ug)).")$qj VALUES";foreach($J
as$x=>$X){if($Le[$x]){unset($J[$x]);continue;}$n=$o[$x];$J[$x]=($X===null?"NULL":($X===false?0:unconvert_field($n,preg_match(number_type(),$n["type"])&&!preg_match('~\[~',$n["full_type"])&&is_numeric($X)?$X:(!is_blob($n)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$ql=($kh?"\n":" ")."(".implode(",\t",$J).")";if(!$eb)$eb=$Wf.$ql;elseif(JUSH=='mssql'?$kc%1000!=0:strlen($eb)+4+strlen($ql)+strlen($Im)<$kh)$eb
.=",$ql";else{echo$eb.$Im;$eb=$Wf.$ql;}}$kc++;}if($eb)echo$eb.$Im;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($_f)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($yf){return
friendly_url($yf!=""?$yf:(SERVER?:"localhost"));}function
dumpHeaders($yf,$Qh=false){$pj=$_POST["output"];$Ud=(preg_match('~sql~',$_POST["format"])?"sql":($Qh?"tar":"csv"));header("Content-Type: ".($pj=="gz"?"application/x-gzip":($Ud=="tar"?"application/x-tar":($Ud=="sql"||$pj!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($pj=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$Ud;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(82)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(83):lang(84))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(85)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(86)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(87)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(88)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(89)."</a>\n":"");return
true;}function
tablesColumns(array$e){return$e;}function
navigation($Ih){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$li=$_COOKIE["adminer_version"];$Ho=(version_compare(VERSION,$li)<0?h($li):"").version_iframe();echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'".($Ho?"":" hidden").">$Ho</a>".next_release(),"</span></h1>\n";switch_lang();if($Ih=="auth"){$pj="";foreach((array)$_SESSION["pwds"]as$Go=>$Xl){foreach($Xl
as$N=>$yo){$B=h(get_setting("vendor-$Go-$N")?:get_driver($Go));foreach($yo
as$W=>$E){if($B&&$E!==null){$Bc=$_SESSION["db"][$Go][$N][$W];foreach(($Bc?array_keys($Bc):[""])as$k)$pj
.="<li><a href='".h(auth_url($Go,$N,$W,$k))."'>($B) ".h("$W@").($N!=""?adminer()->serverName($N):"").h($k!=""?" - $k":"")."</a>\n";}}}}if($pj)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$pj</ul>\n";}else{$U=[];if($_POST&&!$Ih&&DB!=""){connection()->select_db(DB);if(support("scheme")&&$_GET["ns"]!="")set_schema($_GET["ns"]);}if($_GET["ns"]!==""&&!$Ih&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Ih);$la=[];if(DB==""||!$Ih){if(support("sql")){$la['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(79)."</a>";$la['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(90)."</a>";}$la['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(91)."</a>";}$Ff=$_GET["ns"]!==""&&!$Ih&&DB!="";if($Ff&&function_exists('Adminer\alter_table'))$la['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(92)."</a>";$la=adminer()->menuActions($la,$Ih);echo($la?"<p class='links'>\n".implode("\n",$la)."\n":"");$Al=[];if($Ff){if(function_exists('Adminer\alter_table'))$Al[]=[lang(92),ME."create="];if(support("view"))$Al[]=[lang(93),ME."view="];$Al[]=[lang(85),ME."schema="];$ce=['routine'=>['routines',lang(87)],'sequence'=>['sequences',lang(88)],'type'=>['user-types',lang(0)],'event'=>['events',lang(89)],];foreach($ce
as$be=>$_l){if(support($be))$Al[]=[$_l[1],substr(ME,0,-1)."#$_l[0]"];}}if(DB!=""&&!$Ih&&support("extension"))$Al[]=[lang(94),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$Wl=['privileges'=>lang(86),'processlist'=>lang(95),'variables'=>lang(96),'status'=>lang(97),];foreach($Wl
as$x=>$X){if(support($x))$Al[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$x="];}echo($Al?script("jumpSections.unshift(...".json_encode($Al,JSON_UNESCAPED_UNICODE).");"):"");if($Ff){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.5+86b3a5ff",true);$Lh=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Lh?script("addEventListener('DOMContentLoaded', () => {\n$Lh\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$Ug=[];foreach($U
as$S=>$V)$Ug[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$Ug).')(?!\$)\b/g',false);$um=["sql","check","event","procedure","trigger","view","type","table","processlist"];if(support("routine")&&array_intersect_key($_GET,array_flip($um))){foreach(routines()as$J)json_row(js_escape(ME).'function='.url_escape($J["SPECIFIC_NAME"]).'&name=$&','/\b'.js_escape_re($J["ROUTINE_NAME"]).'(?=["`\]]?\()/g',false);}json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$Bm=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Pa=Driver::jushAutocomplete($U,$Bm);echo($Pa?"addEventListener('DOMContentLoaded', () => { autocompleter = $Pa; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Ih){if(support("single_db"))return;$j=adminer()->databases();if(DB&&$j&&!in_array(DB,$j))array_unshift($j,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$zc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(98).": ".($j?html_select("db",[""=>""]+group_system($j),DB,$zc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($j?" class='hidden'":"").">\n";if(support("scheme")){if($Ih!="db"&&DB!="")echo"<br><label>".lang(16).": ".html_select("ns",[""=>""]+group_system(adminer()->schemas(),true),$_GET["ns"],$zc)."</label>";}foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$la,$Ih){return$la;}function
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
__construct($Wj){$fd=SqlDriver::$drivers;$mf=" href='https://www.adminer.org/plugins/#use'".target_blank();if($Wj===null){$Wj=[];$Xa="adminer-plugins";if(is_dir($Xa)){foreach(glob("$Xa/*.php")as$p){$je=SqlDriver::$drivers;$this->includeOnce($p);foreach(array_diff_key(SqlDriver::$drivers,$je)as$t=>$B)$this->driverFiles[$t]=$p;}}if(file_exists("$Xa.php")){$Hf=$this->includeOnce("$Xa.php");if(is_array($Hf)){foreach($Hf
as$x=>$Tj)$Wj[is_object($Tj)?get_class($Tj):$x]=$Tj;}else$this->error
.=lang(99,"<b>$Xa.php</b>",$mf)."<br>";}foreach(get_declared_classes()as$Bb){if(!$Wj[$Bb]&&(preg_match('~^Adminer\w~i',$Bb)||is_subclass_of($Bb,'Adminer\Plugin'))){$Nk=new
\ReflectionClass($Bb);$bc=$Nk->getConstructor();if($bc&&$bc->getNumberOfRequiredParameters())$this->error
.=lang(100,$mf,"<b>$Bb</b>","<b>$Xa.php</b>")."<br>";else$Wj[$Bb]=new$Bb;}}}$bg=array_filter($Wj,function($Tj){return!is_object($Tj);});if($bg){$this->error
.=lang(101,$mf)."<br>";$Wj=array_diff_key($Wj,$bg);}$Mm=get_setting("plugins","adminer_config");foreach($Wj
as$x=>$Tj){if($Tj
instanceof
Plugin&&$Tj::$optional){$_m=idx($Mm,get_class($Tj));if($_m!==null?!$_m:!$Tj->enabled){$this->disabled[]=$Tj;unset($Wj[$x]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$fd);$this->plugins=$Wj;$qa=new
Adminer;$Wj[]=$qa;$Nk=new
\ReflectionObject($qa);foreach($Nk->getMethods()as$Eh){foreach($Wj
as$Tj){$B=$Eh->getName();if(method_exists($Tj,$B))$this->hooks[$B][]=$Tj;}}}function
includeOnce($p){return
include_once"./$p";}static
function
pluginName($Tj){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($Tj)));}static
function
describe($Tj){$Nc=(method_exists($Tj,'description')?$Tj->description():"");if(!$Nc){$Nk=new
\ReflectionObject($Tj);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$Nk->getDocComment(),$A))$Nc=$A[1];}$vl=(method_exists($Tj,'screenshot')?$Tj->screenshot():"");return
h($Nc).($vl?($Nc?" ":"")."(<a href='".h($vl)."'".target_blank().">".lang(102)."</a>)":"");}static
function
checksum($p){$ie=str_replace("\r","",file_get_contents($p));$ie=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$ie);return
dechex(crc32($ie));}function
checksums(){$ke=array_values($this->driverFiles);foreach($this->plugins
as$Tj){$Nk=new
\ReflectionObject($Tj);$ke[]=$Nk->getFileName();}$I=[];foreach($ke
as$p)$I[basename($p,'.php')]=self::checksum($p);return$I;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'c73ea1dd','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'57ce81f5','login-otp'=>'d8ae9ea2','login-passkey'=>'c14ec766','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'3bf04d85','login-ssl'=>'c49b04dc','login-table'=>'f3b6e8e','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'aed57871','select-email'=>'c33a2661','select-expression'=>'d743138e','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'cd5337db','version-noverify'=>'966937e9','clickhouse'=>'86349dfc','elastic'=>'bd58c6f1','firebird'=>'43b76aae','igdb'=>'f5829009','imap'=>'bf453795','mongo'=>'5ba1893c','redis'=>'5ffa6741','simpledb'=>'b32161b0',];}function
__call($B,array$xj){$Fa=[];foreach($xj
as$x=>$X)$Fa[]=&$xj[$x];$I=null;foreach($this->hooks[$B]as$Tj){$Y=call_user_func_array([$Tj,$B],$Fa);if($Y!==null){if(!self::$append[$B])return$Y;$I=$Y+(array)$I;}}return$I;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($u,$vi=null){$Fa=func_get_args();$Fa[0]=idx($this->translations[LANG],$u)?:$u;return
call_user_func_array('Adminer\lang_format',$Fa);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($Kj){$this->password_hash=$Kj;}function
description(){return
lang(103);}function
credentials(){$E=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($E)&&!password_required()?"":$E)];}function
login($Zg,#[\SensitiveParameter]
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
$E){mysqli_report(MYSQLI_REPORT_OFF);$Xj=$N["port"];$wd=("$N[host]$Xj$N[socket]"=="");$zm=adminer()->connectSsl();$to=($zm&&($zm['key']||$zm['cert']||$zm['ca']||isset($zm['verify'])));if($to)$this->ssl_set($zm['key'],$zm['cert'],$zm['ca'],'','');$I=@$this->real_connect((!$wd?$N["host"]:ini_get("mysqli.default_host")),(!$wd||$W!=""?$W:ini_get("mysqli.default_user")),(!$wd||$W.$E!=""?$E:ini_get("mysqli.default_pw")),null,($Xj!=""?intval($Xj):ini_get("mysqli.default_port")),($Xj!=""?null:$N["socket"]),($to?($zm['verify']!==false?MYSQLI_CLIENT_SSL:64):0));$this->options(MYSQLI_OPT_LOCAL_INFILE,0);return($I?'':$this->error);}function
set_charset($rb){if($this->send_charset($rb))return
true;$this->send_charset('utf8');return$this->query("SET NAMES $rb");}private
function
send_charset($rb){return
adminer()->executeQuery("SET NAMES $rb",function()use($rb){return
parent::set_charset($rb);});}function
select_db($yc){return
adminer()->executeQuery("USE ".idf_escape($yc),function()use($yc){return
parent::select_db($yc);});}function
query($G,$bl=MYSQLI_STORE_RESULT){return
adminer()->executeQuery($G,function()use($G,$bl){return
parent::query($G,$bl);});}function
multi_query($G){return
adminer()->executeQuery($G,function()use($G){return
parent::multi_query($G);});}function
next_result(){return
self::more_results()&&(parent::next_result()||$this->errno);}function
quote($R){return"'".$this->escape_string($R)."'";}function
inTransaction(){return
false;}function
begin(){return(method_exists($this,'begin_transaction')?adminer()->executeQuery("BEGIN",function(){return$this->begin_transaction();}):!!$this->query("BEGIN"));}function
commit($se=0,$B=null){return
adminer()->executeQuery("COMMIT",function(){return
parent::commit();});}function
rollback($se=0,$B=null){return
adminer()->executeQuery("ROLLBACK",function(){return
parent::rollback();});}}}elseif(extension_loaded("mysql")&&!((ini_bool("sql.safe_mode")||ini_bool("mysql.allow_local_infile"))&&extension_loaded("pdo_mysql"))){class
Db
extends
SqlDb{private$link;function
attach(array$N,$W,#[\SensitiveParameter]
$E){if(ini_bool("mysql.allow_local_infile"))return
lang(104,"'mysql.allow_local_infile'","MySQLi","PDO_MySQL");$Xj="$N[port]$N[socket]";$B=$N["host"].($Xj!=""?":$Xj":"");$this->link=@mysql_connect(($B!=""?$B:ini_get("mysql.default_host")),($B.$W!=""?$W:ini_get("mysql.default_user")),($B.$W.$E!=""?$E:ini_get("mysql.default_password")),true,131072);if(!$this->link)return
mysql_error();$this->server_info=mysql_get_server_info($this->link);return'';}function
set_charset($rb){return$this->send_charset($rb)||$this->send_charset('utf8');}private
function
send_charset($rb){return
adminer()->executeQuery("SET NAMES $rb",function()use($rb){return
mysql_set_charset($rb,$this->link);});}function
quote($R){return"'".mysql_real_escape_string($R,$this->link)."'";}function
select_db($yc){return
adminer()->executeQuery("USE ".idf_escape($yc),function()use($yc){return
mysql_select_db($yc,$this->link);});}function
query($G,$Yn=false){$H=adminer()->executeQuery($G,function()use($G,$Yn){return@($Yn?mysql_unbuffered_query($G,$this->link):mysql_query($G,$this->link));});$this->error="";if(!$H){$this->errno=mysql_errno($this->link);$this->error=mysql_error($this->link);return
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
$E){$Xi=[\PDO::MYSQL_ATTR_LOCAL_INFILE=>false];if(isset($_GET["select"]))$Xi[1012]=false;$zm=adminer()->connectSsl();if($zm){if($zm['key'])$Xi[\PDO::MYSQL_ATTR_SSL_KEY]=$zm['key'];if($zm['cert'])$Xi[\PDO::MYSQL_ATTR_SSL_CERT]=$zm['cert'];if($zm['ca'])$Xi[\PDO::MYSQL_ATTR_SSL_CA]=$zm['ca'];if(isset($zm['verify']))$Xi[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=$zm['verify'];}$tf=$N["host"];$Xj=$N["port"];$hm=$N["socket"];return$this->dsn("mysql:charset=utf8".($tf!=""?";host=$tf":'').($Xj!=""?";port=$Xj":($hm!=""?";unix_socket=$hm":"")),$W,$E,$Xi);}function
set_charset($rb){return$this->query("SET NAMES $rb");}function
select_db($yc){return$this->query("USE ".idf_escape($yc));}function
query($G,$Yn=false){$this->pdo->setAttribute(\PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,!$Yn);return
parent::query($G,$Yn);}}}class
Driver
extends
SqlDriver{static$extensions=["MySQLi","MySQL","PDO_MySQL"];static$jush="sql";static$serverSocket=true;var$unsigned=["unsigned","zerofill","unsigned zerofill"];var$functions=["char_length","date","from_unixtime","lower","round","floor","ceil","sec_to_time","time_to_sec","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];var$partitionBy=["HASH","LINEAR HASH","KEY","LINEAR KEY","RANGE","LIST"];function
operators($Qm){return["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","REGEXP","IN","BETWEEN","FIND_IN_SET","IS NULL","NOT LIKE","NOT REGEXP","NOT IN","IS NOT NULL","SQL"];}static
function
connect($N,$W,#[\SensitiveParameter]
$E){$g=parent::connect($N,$W,$E);if(is_string($g)){if(function_exists('iconv')&&!is_utf8($g)&&strlen($ql=iconv("windows-1252","utf-8//IGNORE",$g))>strlen($g))$g=$ql;return$g;}$g->set_charset(charset($g));$g->query("SET sql_quote_show_create = 1, autocommit = 1");$g->flavor=(preg_match('~MariaDB~',$g->server_info)?'maria':'mysql');add_driver(DRIVER,($g->flavor=='maria'?"MariaDB":"MySQL"));return$g;}function
__construct(Db$g){parent::__construct($g);$this->types=[lang(36)=>["tinyint"=>3,"smallint"=>5,"mediumint"=>8,"int"=>10,"bigint"=>20,"decimal"=>66,"float"=>12,"double"=>21],lang(37)=>["date"=>10,"datetime"=>19,"timestamp"=>19,"time"=>10,"year"=>4],lang(38)=>["char"=>255,"varchar"=>65535,"tinytext"=>255,"text"=>65535,"mediumtext"=>16777215,"longtext"=>4294967295],lang(105)=>["enum"=>65535,"set"=>64],lang(39)=>["bit"=>20,"binary"=>255,"varbinary"=>65535,"tinyblob"=>255,"blob"=>65535,"mediumblob"=>16777215,"longblob"=>4294967295],lang(41)=>["geometry"=>0,"point"=>0,"linestring"=>0,"polygon"=>0,"multipoint"=>0,"multilinestring"=>0,"multipolygon"=>0,"geometrycollection"=>0],];$this->insertFunctions=["char"=>"md5/sha1/password/encrypt/uuid","binary"=>"md5/sha1","date|time"=>"now",];$this->editFunctions=[number_type()=>"+/-","date"=>"+ interval/- interval","time"=>"addtime/subtime","char|text"=>"concat",];if(min_version('5.7.8',10.2,$g))$this->types[lang(38)]["json"]=4294967295;if(min_version('',10.7,$g)){$this->types[lang(38)]["uuid"]=128;$this->insertFunctions['uuid']='uuid';}if(min_version('',10.5,$g)){$this->types[lang(40)]["inet6"]=39;if(min_version('','10.10',$g))$this->types[lang(40)]["inet4"]=15;}if(min_version(9,11.7,$g))$this->types[lang(36)]["vector"]=16383;if(min_version(5.7,10.2,$g))$this->generated=["STORED","VIRTUAL"];}function
unconvertFunction(array$n){return(preg_match("~binary~",$n["type"])?"<code class='jush-sql'>UNHEX</code>":($n["type"]=="bit"?doc_link(['sql'=>'bit-value-literals.html'],"<code>b''</code>"):($n["type"]=="vector"?"<code class='jush-sql'>".($this->conn->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."</code>":(preg_match("~geom|point|linestring|polygon~",$n["type"])?"<code class='jush-sql' title='SRID=4326;POINT(1 2)'>".(min_version(8)?"ST_":"")."GeomFromText</code>":""))));}function
insert($S,array$O){return($O?parent::insert($S,$O):queries("INSERT INTO ".table($S)." ()\nVALUES ()"));}function
insertUpdate($S,array$K,array$kk){$e=array_keys(reset($K));$fk="INSERT INTO ".table($S)." (".implode(", ",$e).") VALUES\n";$Eo=[];foreach($e
as$x)$Eo[$x]="$x = VALUES($x)";$Im="\nON DUPLICATE KEY UPDATE ".implode(", ",$Eo);$Eo=[];$y=0;foreach($K
as$O){$Y="(".implode(", ",$O).")";if($Eo&&(strlen($fk)+$y+strlen($Y)+strlen($Im)>1e6)){if(!queries($fk.implode(",\n",$Eo).$Im))return
false;$Eo=[];$y=0;}$Eo[]=$Y;$y+=strlen($Y)+2;}return
queries($fk.implode(",\n",$Eo).$Im);}function
slowQuery($G,$tn){if(min_version('5.7.8','10.1.2')){if($this->conn->flavor=='maria')return"SET STATEMENT max_statement_time=$tn FOR $G";elseif(preg_match('~^(SELECT\b)(.+)~is',$G,$A))return"$A[1] /*+ MAX_EXECUTION_TIME(".($tn*1000).") */ $A[2]";}}function
convertColumn($u,array$n){if(preg_match("~binary~",$n["type"]))return"HEX($u)";if($n["type"]=="bit")return"BIN($u + 0)";if($n["type"]=="vector")return($this->conn->flavor=='maria'?"VEC_ToText":"VECTOR_TO_STRING")."($u)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$fk=(min_version(8)?"ST_":"");$ym=$fk."SRID($u)";return"CONCAT(IF($ym, CONCAT('SRID=', $ym, ';'), ''), $fk"."AsWKT($u))";}return"";}function
convertSearch($u,array$X,array$n){return($this->convertColumn($u,$n)?:(preg_match('~'.text_type().'~',$n["type"])&&!preg_match("~^utf8~",$n["collation"])&&preg_match('~[\x80-\xFF]~',$X['val'])?"CONVERT($u USING ".charset($this->conn).")":$u));}function
typeName(\stdClass$n){$B=parent::typeName($n);if($B!=""){$Xn=["TINY"=>"tinyint","SHORT"=>"smallint","LONG"=>"int","INT24"=>"mediumint","LONGLONG"=>"bigint","NEWDECIMAL"=>"decimal","VAR_STRING"=>"varchar","STRING"=>"char",];return
idx($Xn,$B,strtolower($B));}$Xn=["decimal","tinyint","smallint","int","float","double",7=>"timestamp","bigint","mediumint","date","time","datetime","year",15=>"varchar","bit",242=>"vector",245=>"json","decimal","enum","set","tinytext","mediumtext","longtext","text","varchar","char","geometry",];$I=idx($Xn,$n->type,"");return($n->charsetnr==63?str_replace(["text","varchar","char"],["blob","varbinary","binary"],$I):$I);}function
quoteBinary($ql){return"X".q(bin2hex($ql));}function
md5($d,array$n){if(is_blob($n)||preg_match('~'.text_type().'~',$n["type"]))return"MD5(".(is_blob($n)||preg_match("~^utf8~",$n["collation"])?$d:"CONVERT($d USING ".charset($this->conn).")").")";}function
warnings(){$H=$this->conn->query("SHOW WARNINGS");if($H&&$H->num_rows){ob_start();print_select_result($H);return
ob_get_clean();}}function
errorLine($G){return(preg_match('~ at line (\d+)$~',$this->conn->error,$A)?(int)$A[1]:0);}function
tableHelp($B,$lg=false){$bh=($this->conn->flavor=='maria');if(information_schema(DB))return
strtolower(str_replace("_","-",DB)."-".($bh?"$B-table/":str_replace("_","-",$B)."-table.html"));if(DB=="sys")return($bh?"sys-schema/":strtolower("sys-".str_replace("_","-",preg_replace('~^x\$~','',$B)).".html"));if(DB=="mysql")return($bh?"mysql$B-table/":"system-schema.html");}function
partitionsInfo($S){$Ee="FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ".q(DB)." AND TABLE_NAME = ".q($S);$H=$this->conn->query("SELECT PARTITION_METHOD, PARTITION_EXPRESSION, PARTITION_ORDINAL_POSITION $Ee ORDER BY PARTITION_ORDINAL_POSITION DESC LIMIT 1");$J=($H?$H->fetch_row():null);if(!$J)return[];$I=[];list($I["partition_by"],$I["partition"],$I["partitions"])=$J;$Gj=get_key_vals("SELECT PARTITION_NAME, PARTITION_DESCRIPTION $Ee AND PARTITION_NAME != '' ORDER BY PARTITION_ORDINAL_POSITION");$I["partition_names"]=array_keys($Gj);$I["partition_values"]=array_values($Gj);return$I;}function
checkConstraints($S){$I=parent::checkConstraints($S);return($this->conn->flavor=='maria'?$I:array_map('stripslashes',$I));}function
hasCStyleEscapes(){static$hb;if($hb===null){$tm=get_val("SHOW VARIABLES LIKE 'sql_mode'",1,$this->conn);$hb=(strpos($tm,'NO_BACKSLASH_ESCAPES')===false);}return$hb;}function
hasEstimatedRows(){return
true;}function
isSystem($k,$L=""){return
information_schema($k,$L)||in_array($k,["mysql","sys"]);}function
lineComment(){return"#|-- ";}function
blockComment(){return'/\*(?!'.($this->conn->flavor=='maria'?'M?':'').'(?:!|\z))';}function
quoteStart(){return"`|".parent::quoteStart();}function
quoteEnd($P){return($P=='`'?'`':parent::quoteEnd($P));}function
engines(){$I=[];foreach(get_rows("SHOW ENGINES")as$J){if(preg_match("~YES|DEFAULT~",$J["Support"]))$I[]=$J["Engine"];}return$I;}function
indexAlgorithms(array$Qm){return(preg_match('~^(MEMORY|NDB)$~',$Qm["Engine"])?["HASH","BTREE"]:[]);}}function
idf_escape($u){return"`".str_replace("`","``",$u)."`";}function
table($u){return
idf_escape($u);}function
get_databases($ue){$I=get_session("dbs");if($I===null){$G="SELECT SCHEMA_NAME FROM information_schema.SCHEMATA ORDER BY SCHEMA_NAME";$P=microtime(true);$I=($ue?slow_query($G):get_vals($G));if(microtime(true)-$P>0.1){restart_session();set_session("dbs",$I);stop_session();}}return$I;}function
limit($G,$Z,$z,$Ci=0,$Jl=" "){return" $G$Z".($z?$Jl."LIMIT $z".($Ci?" OFFSET $Ci":""):"");}function
limit1($S,$G,$Z,$Jl="\n"){return
limit($G,$Z,1,0,$Jl);}function
db_collation($k,array$Jb){static$I;if($I===null)$I=get_key_vals("SELECT SCHEMA_NAME, DEFAULT_COLLATION_NAME FROM information_schema.SCHEMATA");return$I[$k];}function
logged_user(){return
get_val("SELECT CURRENT_USER()");}function
tables_list(){return
get_key_vals("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");}function
count_tables(array$j){$I=[];foreach($j
as$k)$I[$k]=count(get_vals("SHOW TABLES IN ".idf_escape($k)));return$I;}function
table_status($B="",$ae=false){$I=[];$G="SELECT ENGINE AS Engine, TABLE_NAME AS Name, TABLE_COMMENT AS Comment FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ".($B!=""?"AND TABLE_NAME = ".q($B):"ORDER BY Name");$L=[];foreach(($ae?[]:get_rows($G))as$J)$L[$J["Name"]]=$J;$jk=null;foreach(get_rows($ae?$G:"SHOW TABLE STATUS".($B!=""?" LIKE ".q(addcslashes($B,"%_\\")):""))as$J){$lj=idx($L,$J["Name"]);if($lj){if($J["Comment"]!==$lj["Comment"]&&$J["Comment"]!==$jk)$J["Error"]=$J["Comment"];$jk=$J["Comment"];$J["Comment"]=$lj["Comment"];$J["Engine"]=$lj["Engine"];}if($J["Engine"]=="InnoDB")$J["Comment"]=preg_replace('~(?:(.+); )?InnoDB free: .*~','\1',$J["Comment"]);if(!isset($J["Engine"]))$J["Comment"]="";if($B!="")$J["Name"]=$B;$I[$J["Name"]]=$J;}return$I;}function
is_view(array$T){return$T["Engine"]===null;}function
fk_support(array$T){return
preg_match('~InnoDB|IBMDB2I'.(min_version(5.6)?'|NDB':'').'~i',$T["Engine"]);}function
parse_type($He){preg_match('~^([^( ]+)(?:\((.+)\))?( unsigned)?( zerofill)?$~',$He,$A);return[$A[1],$A[2],ltrim($A[3].$A[4])];}function
fields($S){$bh=(connection()->flavor=='maria');$I=[];foreach(get_rows("SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ".q($S)." ORDER BY ORDINAL_POSITION")as$J){$n=$J["COLUMN_NAME"];$V=$J["COLUMN_TYPE"];$Me=$J["GENERATION_EXPRESSION"];$Xd=$J["EXTRA"];preg_match('~^(VIRTUAL|PERSISTENT|STORED)~',$Xd,$Le);list($Wn,$y,$ho)=parse_type($V);$l=$J["COLUMN_DEFAULT"];$Fc=false;if($l!=""){$Ek=$bh;if($bh)$Fc=!preg_match("~^('(?:[^'\\\\]|\\\\.|'')*'|NULL|[-+]?[\\d.]+)$~s",$l);elseif(preg_match('~text|json~',$Wn)||preg_match('~\bDEFAULT_GENERATED\b~',$Xd)){$l=stripslashes($l);$Ek=preg_match("~^(_\\w+)?('(?:[^'\\\\]|\\\\.|'')*')$~s",$l,$A);if($Ek)$l=$A[2];else$Fc=true;}elseif(preg_match("~^[bx]'[\\da-f]*'$~i",$l))$Fc=true;if($Ek)$l=($l=="NULL"?null:(preg_match("~^'.*'$~s",$l)?stripslashes(idf_unescape($l)):$l));if(preg_match('~binary~',$Wn)&&preg_match("~^(?:0x(\\w*)|x'(\\w*)')$~",$l,$A)){$l=pack("H*",$A[1].idx($A,2));$Fc=false;}}$I[$n]=["field"=>$n,"full_type"=>$V,"type"=>$Wn,"length"=>$y,"unsigned"=>$ho,"default"=>($Le?($bh?$Me:stripslashes($Me)):$l),"default_sql"=>(!$Le&&$Fc),"null"=>($J["IS_NULLABLE"]=="YES"),"auto_increment"=>($Xd=="auto_increment"),"on_update"=>(preg_match('~\bon update current_timestamp\b~i',$Xd)?"CURRENT_TIMESTAMP":""),"collation"=>$J["COLLATION_NAME"],"privileges"=>array_flip(explode(",","$J[PRIVILEGES],where,order")),"comment"=>$J["COLUMN_COMMENT"],"primary"=>($J["COLUMN_KEY"]=="PRI"),"generated"=>($Le[1]=="PERSISTENT"?"STORED":$Le[1]),"srid"=>$J["SRS_ID"],];}return$I;}function
indexes($S,$h=null){$I=[];foreach(get_rows("SHOW INDEX FROM ".table($S),$h)as$J){$B=$J["Key_name"];$I[$B]["type"]=($B=="PRIMARY"?"PRIMARY":($J["Index_type"]=="FULLTEXT"?"FULLTEXT":($J["Non_unique"]?(preg_match('~^(SPATIAL|VECTOR)$~',$J["Index_type"])?$J["Index_type"]:"INDEX"):"UNIQUE")));$I[$B]["columns"][]=$J["Column_name"];$I[$B]["lengths"][]=($J["Index_type"]=="SPATIAL"?null:$J["Sub_part"]);$I[$B]["descs"][]=null;$I[$B]["algorithm"]=$J["Index_type"];}return$I;}function
foreign_keys($S){static$Oj='(?:`(?:[^`]|``)+`|"(?:[^"]|"")+")';$I=[];$mc=get_val("SHOW CREATE TABLE ".table($S),1);if($mc){preg_match_all("~CONSTRAINT ($Oj) FOREIGN KEY ?\\(((?:$Oj,? ?)+)\\) REFERENCES ($Oj)(?:\\.($Oj))? \\(((?:$Oj,? ?)+)\\)(?: ON DELETE (".driver()->onActions."))?(?: ON UPDATE (".driver()->onActions."))?~",$mc,$eh,PREG_SET_ORDER);foreach($eh
as$A){preg_match_all("~$Oj~",$A[2],$lm);preg_match_all("~$Oj~",$A[5],$in);$I[idf_unescape($A[1])]=["db"=>idf_unescape($A[4]!=""?$A[3]:$A[4]),"table"=>idf_unescape($A[4]!=""?$A[4]:$A[3]),"source"=>array_map('Adminer\idf_unescape',$lm[0]),"target"=>array_map('Adminer\idf_unescape',$in[0]),"on_delete"=>($A[6]?:"RESTRICT"),"on_update"=>($A[7]?:"RESTRICT"),];}}return$I;}function
view($B){return["select"=>preg_replace('~^(?:[^`]|`[^`]*`)*\s+AS\s+~isU','',get_val("SHOW CREATE VIEW ".table($B),1))];}function
collations(){$I=[];foreach(get_rows("SHOW COLLATION")as$J)$I[$J["Charset"]][]=$J["Collation"];ksort($I);foreach($I
as$x=>$X)sort($I[$x]);return$I;}function
information_schema($k,$L=""){return($k=="information_schema")||(min_version(5.5)&&$k=="performance_schema");}function
error(){return
h(preg_replace('~^You have an error.*syntax to use~U',"Syntax error",connection()->error));}function
create_database($k,$Ib){return
queries("CREATE DATABASE ".idf_escape($k).($Ib?" COLLATE ".q($Ib):""));}function
drop_databases(array$j){$I=apply_queries("DROP DATABASE",$j,'Adminer\idf_escape');restart_session();set_session("dbs",null);return$I;}function
rename_database($B,$Ib){$I=false;if(create_database($B,$Ib)){$U=[];$Jo=[];foreach(tables_list()as$S=>$V){if($V=='VIEW')$Jo[]=$S;else$U[]=$S;}$I=(!$U&&!$Jo)||move_tables($U,$Jo,$B);drop_databases($I?[DB]:[]);}return$I;}function
auto_increment(){$Oa=" PRIMARY KEY";if($_GET["create"]!=""&&$_POST["auto_increment_col"]){foreach(indexes($_GET["create"])as$v){if(in_array($_POST["fields"][$_POST["auto_increment_col"]]["orig"],$v["columns"],true)){$Oa="";break;}if($v["type"]=="PRIMARY")$Oa=" UNIQUE";}}return" AUTO_INCREMENT$Oa";}function
alter_table($S,$B,array$o,array$we,$f,$zd,$Ib,$Na,$Fj){$b=[];foreach($o
as$n){if($n[1]){$l=$n[1][3];if(preg_match('~ GENERATED~',$l)){$n[1][3]=(connection()->flavor=='maria'?"":$n[1][2]);$n[1][2]=$l;}$b[]=($S!=""?($n[0]!=""?"CHANGE ".idf_escape($n[0]):"ADD"):" ")." ".implode($n[1]).($S!=""?$n[2]:"");}else$b[]="DROP ".idf_escape($n[0]);}$b=array_merge($b,$we);$Q=($f!==null?" COMMENT=".q($f):"").($zd?" ENGINE=".q($zd):"").($Ib?" COLLATE ".q($Ib):"").($Na!=""?" AUTO_INCREMENT=$Na":"");if($Fj){$Gj=[];if($Fj["partition_by"]=='RANGE'||$Fj["partition_by"]=='LIST'){foreach($Fj["partition_names"]as$x=>$X){$Y=$Fj["partition_values"][$x];$Gj[]="\n  PARTITION ".idf_escape($X)." VALUES ".($Fj["partition_by"]=='RANGE'?"LESS THAN":"IN").($Y!=""?" ($Y)":" MAXVALUE");}}$Q
.="\nPARTITION BY $Fj[partition_by]($Fj[partition])";if($Gj)$Q
.=" (".implode(",",$Gj)."\n)";elseif($Fj["partitions"])$Q
.=" PARTITIONS ".(+$Fj["partitions"]);}elseif($Fj===null)$Q
.="\nREMOVE PARTITIONING";if($S=="")return
queries("CREATE TABLE ".table($B)." (\n".implode(",\n",$b)."\n)$Q");if($S!=$B)$b[]="RENAME TO ".table($B);if($Q)$b[]=ltrim($Q);return($b?queries("ALTER TABLE ".table($S)."\n".implode(",\n",$b)):true);}function
alter_indexes($S,$b){$pb=[];foreach($b
as$X)$pb[]=($X[2]=="DROP"?"\nDROP INDEX ".idf_escape($X[1]):"\nADD $X[0] ".($X[0]=="PRIMARY"?"KEY ":"").($X[1]!=""?idf_escape($X[1])." ":"")."(".implode(", ",$X[2]).")");return
queries("ALTER TABLE ".table($S).implode(",",$pb));}function
truncate_tables(array$U){return
apply_queries("TRUNCATE TABLE",$U);}function
drop_views(array$Jo){return
queries("DROP VIEW ".implode(", ",array_map('Adminer\table',$Jo)));}function
drop_tables(array$U){return
queries("DROP TABLE ".implode(", ",array_map('Adminer\table',$U)));}function
move_tables(array$U,array$Jo,$in){$Uk=[];foreach($U
as$S)$Uk[]=table($S)." TO ".idf_escape($in).".".table($S);if(!$Uk||queries("RENAME TABLE ".implode(", ",$Uk))){$Jc=[];foreach($Jo
as$S)$Jc[table($S)]=view($S);connection()->select_db($in);$k=idf_escape(DB);foreach($Jc
as$B=>$Io){if(!queries("CREATE VIEW $B AS ".str_replace(" $k."," ",$Io["select"]))||!queries("DROP VIEW $k.$B"))return
false;}return
true;}return
false;}function
copy_tables(array$U,array$Jo,$in){queries("SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");foreach($U
as$S){$B=($in==DB?table("copy_$S"):idf_escape($in).".".table($S));if(($_POST["overwrite"]&&!queries("\nDROP TABLE IF EXISTS $B"))||!queries("CREATE TABLE $B LIKE ".table($S))||!queries("INSERT INTO $B SELECT * FROM ".table($S)))return
false;foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){$Mn=$J["Trigger"];list($Jd,$yi)=trigger_event($J);if(!queries("CREATE TRIGGER ".($in==DB?idf_escape("copy_$Mn"):idf_escape($in).".".idf_escape($Mn))." $J[Timing] $Jd".($yi!=""?" $yi":"")." ON $B FOR EACH ROW\n$J[Statement];"))return
false;}}foreach($Jo
as$S){$B=($in==DB?table("copy_$S"):idf_escape($in).".".table($S));$Io=view($S);if(($_POST["overwrite"]&&!queries("DROP VIEW IF EXISTS $B"))||!queries("CREATE VIEW $B AS $Io[select]"))return
false;}return
true;}function
trigger_event(array$J){$Ld=explode(",",$J["Event"]);$I=[];foreach(["DELETE","INSERT","UPDATE"]as$Jd){if(in_array($Jd,$Ld))$I[]=$Jd;}$I=implode(" OR ",$I);if(in_array("UPDATE",$Ld)&&min_version('','12.0.1')&&preg_match('~\s(?:BEFORE|AFTER)\s+(.+?)\s+ON\s~is',get_val("SHOW CREATE TRIGGER ".idf_escape($J["Trigger"]),2),$A)&&preg_match('~\bOF\s+(.+)~is',$A[1],$yi))return["$I OF",$yi[1]];return[$I,""];}function
trigger($B,$S){if($B=="")return[];$K=get_rows("SHOW TRIGGERS WHERE `Trigger` = ".q($B));$I=reset($K);if($I)list($I["Event"],$I["Of"])=trigger_event($I);return($I?:[]);}function
triggers($S){$I=[];foreach(get_rows("SHOW TRIGGERS LIKE ".q(addcslashes($S,"%_\\")))as$J){list($Jd)=trigger_event($J);$I[$J["Trigger"]]=[$J["Timing"],$Jd];}return$I;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER"],"Event"=>(min_version('','12.0.1')?["INSERT","UPDATE","UPDATE OF","DELETE","INSERT OR UPDATE","INSERT OR UPDATE OF","DELETE OR INSERT","DELETE OR UPDATE","DELETE OR UPDATE OF","DELETE OR INSERT OR UPDATE","DELETE OR INSERT OR UPDATE OF",]:["INSERT","UPDATE","DELETE"]),"Type"=>["FOR EACH ROW"],];}function
routine($B,$V){$K=get_rows("SELECT PARAMETER_NAME, DTD_IDENTIFIER, PARAMETER_MODE, COLLATION_NAME".(support("routine_default")?", PARAMETER_DEFAULT":"")."
FROM information_schema.PARAMETERS
WHERE SPECIFIC_SCHEMA = DATABASE() AND ROUTINE_TYPE = '$V' AND SPECIFIC_NAME = ".q($B)."
ORDER BY ORDINAL_POSITION");$o=[];foreach($K
as$J){$He=$J["DTD_IDENTIFIER"];list($Wn,$y,$ho)=parse_type($He);$o[]=["field"=>$J["PARAMETER_NAME"],"type"=>$Wn,"length"=>$y,"unsigned"=>$ho,"null"=>true,"full_type"=>$He,"inout"=>($V=="FUNCTION"?"":$J["PARAMETER_MODE"]),"collation"=>$J["COLLATION_NAME"],"default"=>$J["PARAMETER_DEFAULT"],];}$I=connection()->query("SELECT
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
routine_options($hl){return["DEFINER"=>[],"DETERMINISTIC"=>["NOT DETERMINISTIC","DETERMINISTIC"],"SQL_DATA_ACCESS"=>["CONTAINS SQL","NO SQL","READS SQL DATA","MODIFIES SQL DATA"],"SQL_SECURITY"=>["SQL SECURITY DEFINER","SQL SECURITY INVOKER"],"COMMENT"=>[],];}function
routine_id($B,array$J){return
idf_escape($B);}function
last_id($H){return
get_val("SELECT LAST_INSERT_ID()");}function
explain(Db$g,$G){return$g->query("EXPLAIN ".(min_version(5.7)?"":"PARTITIONS ").$G);}function
found_rows(array$T,array$Z){return($Z||$T["Engine"]!="InnoDB"?null:$T["Rows"]);}function
create_sql($S,$Na,$Gm){$I=get_val("SHOW CREATE TABLE ".table($S),1);$I=preg_replace('~(?<=^CREATE TABLE )`(?:[^`]|``)+`~',addcslashes(table($S),'\\$'),$I);if(!$Na)$I=preg_replace('~(\n\)[^\n]*?) AUTO_INCREMENT=\d+~','\1',$I);return$I;}function
truncate_sql($S){return"TRUNCATE ".table($S);}function
use_sql($yc,$Gm=""){$B=idf_escape($yc);$I="";if(preg_match('~CREATE~',$Gm)&&($i=get_val("SHOW CREATE DATABASE $B",1))){set_utf8mb4($i);if($Gm=="DROP+CREATE")$I="DROP DATABASE IF EXISTS $B;\n";$I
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
unconvert_field(array$n,$I){if(preg_match("~binary~",$n["type"]))$I="UNHEX($I)";if($n["type"]=="bit")$I="CONVERT(b$I, UNSIGNED)";if($n["type"]=="vector")$I=(connection()->flavor=='maria'?"VEC_FromText":"STRING_TO_VECTOR")."($I)";if(preg_match("~geom|point|linestring|polygon~",$n["type"])){$ym=+$n["srid"];if(preg_match("~^'SRID=(\\d+);(.*)~is",$I,$A)){$ym=$A[1];$I="'$A[2]";}$I=(min_version(8)?"ST_":"")."GeomFromText($I, $ym)";}return$I;}function
support($be){return
preg_match('~^(comment|columns|copy|database|drop_col|dump|event|indexes|kill|privileges|move_col|procedure|processlist|routine|sql|status|table|trigger|variables|view'.(min_version(8)?'|descidx':'').(min_version('8.0.16','10.2.1')?'|check':'').(min_version(8,99)?'|fast_status':'').(min_version(99,'11.8')?'|routine_default':'').')$~',$be);}function
kill_process($t){return
queries("KILL ".number($t));}function
max_connections(){return
get_val("SELECT @@max_connections");}function
types($Wd=false){return[];}function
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
page_header($vn,$m="",$db=[],$wn="",$qi=false,$bd=""){if($qi){header("HTTP/1.1 404 Not Found");$m=($m?:lang(106));}page_headers();if(is_ajax()&&$m){page_messages($m);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$xn=$vn.($wn!=""?": $wn":"");$yn=strip_tags($xn.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(107),'\' class=\'',lang(107),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$yn,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.5+86b3a5ff"),'">
';$qc=adminer()->css();if(is_int(key($qc)))$qc=array_fill_keys($qc,'light');$df=in_array('light',$qc)||in_array('',$qc);$af=in_array('dark',$qc)||in_array('',$qc);$uc=($df?($af?null:false):($af?:null));$th=" media='(prefers-color-scheme: dark)'";if($uc!==false)echo"<link rel='stylesheet'".($uc?"":$th)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.5+86b3a5ff")."'>\n";echo"<meta name='color-scheme' content='".($uc===null?"light dark":($uc?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.5+86b3a5ff");if(adminer()->head($uc))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.5+86b3a5ff")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($qc
as$oo=>$Jh){$c=($Jh=='dark'&&!$uc?$th:($Jh=='light'&&$af?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$c href='".h($oo)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(108))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n",($db!==null?"<div aria-owns='breadcrumb jump-form'></div>\n":""),"<div id='content' role='main'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(109)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($db!==null){$pg=(class_exists('Adminer\Db')&&connection());$_=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb" role="navigation">'.($pg?jump_input():'').'<a href="'.h($_?:".").'">'.get_driver(DRIVER).'</a> » ';$_=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$N=adminer()->serverName(SERVER);$N=($N!=""?$N:lang(48));if($db===false)echo"$N\n";else{echo"<a href='".h($_.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$N</a> » ";$_l="";if(is_string($db)){$_l=$db;$db=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($db))){$_c="$_&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($_c.($_GET["ns"]==""?$_l:"")).'">'.h(DB).'</a> » ';}if(is_array($db)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$_l).'">'.h($_GET["ns"]).'</a> » ';foreach($db
as$x=>$X){$Mc=(is_array($X)?$X[1]:h($X));if($Mc!="")echo"<a href='".h(ME."$x=").url_escape(is_array($X)?$X[0]:$X)."'>$Mc</a> » ";}}echo"$vn\n";}if($pg){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2 id='title'>$xn$bd</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($m);adminer()->serviceWorker();$j=&get_session("dbs");if(DB!=""&&$j&&!in_array(DB,$j,true))$j=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($qi){page_footer($qi===true?"":$qi);exit;}}function
service_worker(){$Qk=has_passwords();$Fb=($Qk?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.5+86b3a5ff")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$Fb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$Xl){foreach($Xl
as$yo){foreach($yo
as$E){if($E!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$pc){$if=[];foreach($pc
as$x=>$X)$if[]="$x $X";header("Content-Security-Policy: ".implode("; ",$if));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$uo=[];foreach(array_keys(adminer()->css())as$oo)$uo[preg_replace('~\?.*~','',$oo)]=true;$I=[];foreach(["adminer.css","adminer-dark.css"]as$p){if($uo[$p]&&file_exists($p)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($p),$A);$I[$p]=[(string)$A[1],Plugins::checksum($p)];}}return$I;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
next_release(){$ni=(int)$_COOKIE["adminer_next"];if($ni<=0)return"";$Hh=max(0,floor(($ni-time())/60));$lc=($Hh>=48*60?floor($Hh/24/60)." d":($Hh>=60?floor($Hh/60)." h":"$Hh min"));$vn=lang(110).": ".gmdate("Y-m-d H:i",$ni)." UTC";return" <a href='https://www.adminer.org/#download'".target_blank()." id='next-release' title='$vn'>⏳ $lc</a>";}function
get_nonce(){static$pi;if(!$pi)$pi=base64_encode(rand_string());return$pi;}function
page_messages($m){$no=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$_h=idx($_SESSION["messages"],$no);if($_h){echo"<div class='message'>".implode("</div>\n<div class='message'>",$_h)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$no]);}if($m)echo"<div class='error'>$m</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Ih=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu' role='navigation' aria-label='".lang(109)."'>\n";adminer()->navigation($Ih);echo"</div>\n";if($Ih!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(50),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(111),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Sh){while($Sh>=2147483648)$Sh-=4294967296;while($Sh<=-2147483649)$Sh+=4294967296;return(int)$Sh;}function
long2str(array$zo,$Lo){$ql='';foreach($zo
as$X)$ql
.=pack('V',$X);if($Lo)return
substr($ql,0,end($zo));return$ql;}function
str2long($ql,$Lo){$zo=array_values(unpack('V*',str_pad($ql,4*ceil(strlen($ql)/4),"\0")));if($Lo)$zo[]=strlen($ql);return$zo;}function
xxtea_mx($Xo,$Wo,$Jm,$rg){return
int32((($Xo>>5&0x7FFFFFF)^$Wo<<2)+(($Wo>>3&0x1FFFFFFF)^$Xo<<4))^int32(($Jm^$Wo)+($rg^$Xo));}function
encrypt_string($Dm,$x){if($Dm=="")return"";$x=array_values(unpack("V*",pack("H*",md5($x))));$zo=str2long($Dm,true);$Sh=count($zo)-1;$Xo=$zo[$Sh];$Wo=$zo[0];$vk=floor(6+52/($Sh+1));$Jm=0;while($vk-->0){$Jm=int32($Jm+0x9E3779B9);$md=$Jm>>2&3;for($sj=0;$sj<$Sh;$sj++){$Wo=$zo[$sj+1];$Rh=xxtea_mx($Xo,$Wo,$Jm,$x[$sj&3^$md]);$Xo=int32($zo[$sj]+$Rh);$zo[$sj]=$Xo;}$Wo=$zo[0];$Rh=xxtea_mx($Xo,$Wo,$Jm,$x[$sj&3^$md]);$Xo=int32($zo[$Sh]+$Rh);$zo[$Sh]=$Xo;}return
long2str($zo,false);}function
decrypt_string($Dm,$x){if($Dm=="")return"";if(!$x)return
false;$x=array_values(unpack("V*",pack("H*",md5($x))));$zo=str2long($Dm,false);$Sh=count($zo)-1;$Xo=$zo[$Sh];$Wo=$zo[0];$vk=floor(6+52/($Sh+1));$Jm=int32($vk*0x9E3779B9);while($Jm){$md=$Jm>>2&3;for($sj=$Sh;$sj>0;$sj--){$Xo=$zo[$sj-1];$Rh=xxtea_mx($Xo,$Wo,$Jm,$x[$sj&3^$md]);$Wo=int32($zo[$sj]-$Rh);$zo[$sj]=$Wo;}$Xo=$zo[$Sh];$Rh=xxtea_mx($Xo,$Wo,$Jm,$x[$sj&3^$md]);$Wo=int32($zo[0]-$Rh);$zo[0]=$Wo;$Jm=int32($Jm-0x9E3779B9);}return
long2str($zo,true);}$Rj=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($x)=explode(":",$X);$Rj[$x]=$X;}}function
add_invalid_login(){$Va=get_temp_dir()."/adminer-invalid";foreach(glob("$Va*")?:[$Va]as$p){$Be=file_open_lock($p);if($Be)break;}if(!$Be)$Be=file_open_lock("$Va-".rand_string());if(!$Be)return;$dg=json_decode(stream_get_contents($Be),true);$sn=time();if($dg){foreach($dg
as$eg=>$X){if($X[0]<$sn)unset($dg[$eg]);}}$bg=&$dg[adminer()->bruteForceKey()];if(!$bg)$bg=[$sn+30*60,0];$bg[1]++;file_write_unlock($Be,json_encode($dg));}function
check_invalid_login(array&$Rj){$dg=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$p){$Be=file_open_lock($p);if($Be){$dg=json_decode(stream_get_contents($Be),true);file_unlock($Be);break;}}$x=adminer()->bruteForceKey();$bg=idx($dg,$x,[]);$oi=($bg[1]>29?$bg[0]-time():0);if($oi>0){$m=lang(112,ceil($oi/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$x==$_SERVER["REMOTE_ADDR"])$m
.='<br>'.lang(113,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($m,$Rj,false);}}function
password_required(){static$I;if($I===null){$I=(bool)get_session("password_required");if(!$I){$oc=adminer()->credentials();$I=!is_object(Driver::connect($oc[0],$oc[1],""));if($I)set_session("password_required",true);}}return$I;}function
require_password_link($E){$Nh="<a href='https://www.adminer.org/password/'".target_blank().">".lang(114)."</a>";if(!function_exists('password_hash'))return" $Nh";$Uj=($E!==null?$E:base64_encode(substr(hex2bin(rand_string()),0,12)));$hf=password_hash($Uj,PASSWORD_DEFAULT);$p="adminer-plugins.php";$Qd=file_exists("adminer-plugins.php");if($Qd)$Zf=($E!==null?lang(115,"<b>$p</b>"):lang(116,"<b>$p</b>","<b>$Uj</b>"));else{$p="<button name='password_less' value='".h($hf)."' class='link'>$p</button>";$Zf=($E!==null?lang(117,$p):lang(118,$p,"<b>$Uj</b>"));}$Sg="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($hf)."'</span>),";$I="<p>$Zf
<pre><code class='jush'>".($Qd?$Sg:"&lt;?php\n<a>return</a> <a>array</a>(\n$Sg\n);")."</code></pre>
<p>$Nh
";return" <a href='#password-less' class='toggle'>".lang(119)."</a>
<div id='password-less' class='hidden'>".($Qd?$I:"<form method='post'>\n".$I.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ma=$_POST["auth"];if($Ma&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$Go=$Ma["driver"];$N=$Ma["server"];$W=$Ma["username"];$E=(string)$Ma["password"];$k=$Ma["db"];set_password($Go,$N,$W,$E);$_SESSION["db"][$Go][$N][$W][$k]=true;if($Ma["permanent"]){$x=implode("-",array_map('base64_encode',[$Go,$N,$W,$k]));$nk=adminer()->permanentLogin(true);$Rj[$x]="$x:".base64_encode($nk?encrypt_string($E,$nk):"");cookie("adminer_permanent",implode(" ",$Rj));}if(!array_diff(array_keys($_POST),["auth","token"])||$Go!=DRIVER||$N!=SERVER||$W!==$_GET["username"]||$k!=DB)redirect(auth_url($Go,$N,$W,$k));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$x)set_session($x,null);unset_permanent($Rj);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(120).' '.lang(121," href='https://www.adminer.org/donation/'".target_blank()));}elseif($Rj&&!$_SESSION["pwds"]){session_regenerate_id();$nk=adminer()->permanentLogin();foreach($Rj
as$x=>$X){list(,$Ab)=explode(":",$X);list($Go,$N,$W,$k)=array_map('base64_decode',explode("-",$x));set_password($Go,$N,$W,decrypt_string(base64_decode($Ab),$nk));$_SESSION["db"][$Go][$N][$W][$k]=true;}}function
unset_permanent(array&$Rj){foreach($Rj
as$x=>$X){list($Go,$N,$W,$k)=array_map('base64_decode',explode("-",$x));if($Go==DRIVER&&$N==SERVER&&$W==$_GET["username"]&&$k==DB)unset($Rj[$x]);}cookie("adminer_permanent",implode(" ",$Rj));}function
auth_error($m,array&$Rj,$cg=true){$Yl=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$Yl]||$_GET[$Yl])&&!$_SESSION["token"])$m=lang(122);elseif($cg&&($E=get_password())!==null){restart_session();add_invalid_login();if($E===false)$m
.=($m?'<br>':'').lang(123,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($Rj);}}if(!$_COOKIE[$Yl]&&$_GET[$Yl]&&ini_bool("session.use_only_cookies"))$m=lang(124);$xj=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$xj["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(52),$m,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(125)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($Rj);page_header(lang(126),lang(127,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$g='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($Rj);$oc=adminer()->credentials();$g=Driver::connect($oc[0],$oc[1],$oc[2]);if(is_object($g)){Db::$instance=$g;Driver::$instance=new
Driver($g);if($g->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$Zg=null;if(!is_object($g)||($Zg=adminer()->login($_GET["username"],get_password()))!==true){$m=(is_string($g)?nl_br(h($g)):(is_string($Zg)?$Zg:lang(32))).(preg_match('~^ | $~',get_password())?'<br>'.lang(128):'');auth_error($m,$Rj);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(111),lang(129));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$m='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$m=lang(129).' '.lang(130);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$m=lang(131,"<b>post_max_size</b>");if(isset($_GET["sql"]))$m
.=' '.lang(132);}function
print_select_result($H,$h=null,array$ej=[],&$z=0,&$nd=false){$Ug=[];$w=[];$e=[];$U=[];$kk=[];$rd=[];$Xn=[];$I=[];$Kh=$nd;$nd=false;for($s=0;(!$z||$s<$z)&&is_array($J=$H->fetch_row());$s++){if(!$s){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Kh?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($ng=0;$ng<count($J);$ng++){$n=$H->fetch_field();$B=$n->name;$S=(isset($n->table)?$n->table:"");$dj=(isset($n->orgtable)?$n->orgtable:"");$cj=(isset($n->orgname)?$n->orgname:$B);$Wn=driver()->typeName($n);if($ej&&JUSH=="sql")$Ug[$ng]=($B=="table"?"table=":($B=="possible_keys"?"indexes=":null));elseif($dj!=""){$wa=($S!=""?$S:$dj);if($S!="")$I[$S]=$dj;if(!isset($w[$wa])){if(!isset($kk[$dj])){$kk[$dj]=[];foreach(indexes($dj,$h)as$v){if($v["type"]=="PRIMARY"){$kk[$dj]=array_flip($v["columns"]);break;}}}$U[$wa]=$dj;$w[$wa]=$kk[$dj];$e[$wa]=$kk[$dj];}if(isset($e[$wa][$cj])){unset($e[$wa][$cj]);$w[$wa][$cj]=$ng;$Ug[$ng]=$wa;}elseif($Kh&&isset($n->orgname)&&$n->db==DB&&!is_blob(["type"=>$Wn]))$rd[$ng]=[$wa,$cj,preg_match('~text|json|lob~',$Wn)];}$Xn[$ng]=$Wn;echo"<th title='".h(trim(($dj!=""?"$dj.$cj":($n->name!=$cj?$cj:""))." ".$Wn))."'>".h($B).($ej?doc_link(['sql'=>"explain-output.html#explain_".strtolower($B),'mariadb'=>"explain/#the-columns-in-explain-select",]):"");}foreach($rd
as$ng=>$mb){if($e[$mb[0]])unset($rd[$ng]);}echo"<tbody>\n";}$Af=[];foreach($w
as$wa=>$v){if($v&&!$e[$wa]){$u="";foreach($v
as$Gb=>$ng){if($J[$ng]===null){$u=null;break;}$u
.="&where[".url_escape(bracket_escape($Gb))."]=".url_escape($J[$ng]);}$Af[$wa]=$u;}}echo"<tr>";foreach($J
as$x=>$X){$_="";if(isset($Ug[$x])){if($ej&&JUSH=="sql"){$S=$J[array_search("table=",$Ug)];$_=ME.$Ug[$x].url_escape($ej[$S]!=""?$ej[$S]:$S);}elseif(idx($Af,$Ug[$x])!==null)$_=ME."edit=".url_escape($U[$Ug[$x]]).$Af[$Ug[$x]];}$vf=select_value($X,$_,['type'=>(preg_match('~binary~',$Xn[$x])?'blob':$Xn[$x])],null);$c="";$mb=idx($rd,$x);if($mb&&idx($Af,$mb[0])!==null&&is_utf8($X)){$nd=true;$c=" data-name='".h("val[".bracket_escape($U[$mb[0]])."][".bracket_escape(substr($Af[$mb[0]],1))."][".bracket_escape($mb[1])."]")."' data-text='".($mb[2]?1:0)."'".(html_entity_decode(strip_tags($vf),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$Xn[$x])?" class='number'":"")."$c>$vf";}}$z=$s;echo($s?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$I;}function
textarea($B,$Y,$K=10,$Kb=80,$qg=JUSH,$Ed=0,$Cg=""){echo"<textarea name='".h($B)."' rows='$K' cols='$Kb' class='sqlarea jush-".h($qg)."' spellcheck='false' wrap='off'".($Ed?" data-error-line='$Ed'":"").($Cg?" aria-labelledby='$Cg'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($c,array$Xi,$Y="",$Sj=""){if($Xi&&$Y!=""&&!isset($Xi[$Y]))$Xi=[$Y=>$Y]+$Xi;$hn=($Xi?"select":"input");return"<$hn$c".($Xi?"><option value=''>$Sj".optionlist($Xi,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$Sj'>");}function
json_row($x,$X=null,$Id=true){static$oe=true;if($oe)echo"{";if($x!=""){echo($oe?"":",")."\n\t\"".addcslashes($x,"\r\n\t\"\\/").'": '.($X!==null?($Id?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$oe=false;}else{echo"\n}\n";$oe=true;}}function
flat_collations(){$Jb=collations();return(is_array(reset($Jb))?call_user_func_array('array_merge',array_values($Jb)):$Jb);}function
edit_type($x,array$n,array$Jb,array$ye=[],array$Yd=[]){$V=(string)$n["type"];echo"<td><select name='".h($x)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($ye[$V])&&!in_array($V,$Yd))$Yd[]=$V;$Em=driver()->structuredTypes();if($ye)$Em[lang(133)]=$ye;echo
optionlist(array_merge($Yd,$Em),$V),"</select><td>","<input name='".h($x)."[length]' value='".h($n["length"])."' size='3'".(!$n["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($Jb?"<input list='collations' name='".h($x)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($n["collation"])."' placeholder='(".lang(134).")'>":''),(driver()->unsigned?"<select name='".h($x)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$n["unsigned"]).'</select>':''),(isset($n['on_update'])?"<select name='".h($x)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".lang(135).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$n["on_update"])?"CURRENT_TIMESTAMP":$n["on_update"])).'</select>':''),($ye?"<select name='".h($x)."[on_delete]'".option_types($V,'`')."><option value=''>(".lang(136).")".optionlist(explode("|",driver()->onActions),$n["on_delete"])."</select>":"");}function
option_types($V,$Xn){return" data-types='".h($Xn)."'".(preg_match("~$Xn~",$V)?"":" class='hidden'");}function
process_length($y){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$y))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$y,$A))return"($A[1] ".strtoupper($A[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$y,$A))return"(*,$A[1])";$Bd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$Bd(?:\\s*,\\s*$Bd)*+\\s*\\)?\\s*\$~",$y)&&preg_match_all("~$Bd~",$y,$eh)?"(".implode(",",$eh[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$y)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$Ek="'(?:[^']|'')*+'";$mg=(preg_match("~^\\s*$Ek(?:\\s*,\\s*$Ek)*+\\s*\$~",$X)&&preg_match_all("~$Ek~",$X,$eh)?array_map('Adminer\idf_unescape',$eh[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$mg)).")";}function
process_between($X){$Ek="('(?:[^']|'')*+')";$Gk=(preg_match("~^\\s*$Ek\\s+AND\\s+$Ek\\s*\$~i",$X,$A)?[idf_unescape($A[1]),idf_unescape($A[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($Gk)==2?q($Gk[0])." AND ".q($Gk[1]):"NULL AND NULL");}function
process_type(array$n,$Hb="COLLATE"){return" ".(is_user_type($n["type"])?idf_escape($n["type"]):$n["type"]).process_length($n["length"]).(preg_match(number_type(),$n["type"])&&in_array($n["unsigned"],driver()->unsigned)?" $n[unsigned]":"").(preg_match('~'.text_type().'~',$n["type"])&&$n["collation"]?" $Hb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$n["collation"])?$n["collation"]:q($n["collation"])):"");}function
process_field(array$n,array$Tn){return[idf_escape(trim($n["field"])),process_type($Tn),($n["null"]?" NULL":" NOT NULL"),default_value($n),(preg_match('~timestamp|datetime~',$n["type"])&&$n["on_update"]?" ON UPDATE $n[on_update]".process_length($n["length"]):(preg_match('~'.geometry_type().'~',$n["type"])&&$n["srid"]!=""?" SRID ".number($n["srid"]):"")),(support("comment")&&$n["comment"]!=""?" COMMENT ".q($n["comment"]):""),($n["auto_increment"]?auto_increment():null),];}function
default_value(array$n){if($n["default"]===null)return"";$l=str_replace("\r","",$n["default"]);$Le=$n["generated"];$R=!preg_match('~]$~',$n["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$n["type"])||driver()->enumLength($n));$yj=(JUSH=="sqlite"||(JUSH=="sql"&&$n["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$l)));return(in_array($Le,driver()->generated)?(JUSH=="mssql"?" AS ($l)".($Le=="VIRTUAL"?"":" $Le"):" GENERATED ALWAYS AS ($l) $Le"):(preg_match('~^GENERATED ~i',$l)?" $l":" DEFAULT ".(!$n["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$l))?(JUSH=="sql"&&preg_match('~text|json~',$n["type"])?"(".q($l).")":q($l)):($yj?"($l)":$l))));}function
edit_fields(array$o,array$Jb,$V="TABLE",array$ye=[]){$o=array_values($o);$Ec=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$Pb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?lang(137):lang(138)),"<th id='label-type'>".lang(65)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(139),"<th>".lang(140);if($V!="TABLE"&&support("routine_default"))echo"<th id='label-default'>".lang(68);if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(67)."'>A_I</abbr>",doc_link(['sql'=>"example-auto-increment.html",'mariadb'=>"auto_increment/",'sqlite'=>"autoinc.html",'pgsql'=>"datatype-numeric.html#DATATYPE-SERIAL",'cockroach'=>"serial",'mssql'=>"t-sql/statements/create-table-transact-sql-identity-property",]),"<th id='label-default'$Ec>".lang(68),(support("comment")?"<th id='label-comment'$Pb>".lang(66):"");$Hg=!support("move_col");echo"<td>".icon("plus","add[".($Hg?count($o):0)."]","+",lang(141),($Hg?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($o
as$s=>$n){$s++;$fj=$n[($_POST?"orig":"field")];$Tc=(isset($_POST["add"][$s-1])||(isset($n["field"])&&!idx($_POST["drop_col"],$s)))&&(support("drop_col")||$fj=="");echo"<tr".($Tc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$s][inout]",explode("|",driver()->inout),$n["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(142))." ":"");if($Tc)echo"<input name='fields[$s][field]' value='".h($n["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$s-1])?" autofocus":"").">";echo
input_hidden("fields[$s][orig]",$fj);edit_type("fields[$s]",$n,$Jb,$ye);if($V!="TABLE"&&support("routine_default"))echo"<td><input name='fields[$s][default]' value='".h($n["default"])."' aria-labelledby='label-default'>";if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$s][srid]'".option_types((string)$n["type"],geometry_type())." value='".h($n["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$s][null]",1,$n["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$s'".($n["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$Ec>".html_select("fields[$s][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$n["generated"],"","label-default")." ";$c=" name='fields[$s][default]' aria-labelledby='label-default'";$Y=h($n["default"]);echo(preg_match('~\n~',$n["default"])?"<textarea$c rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$c value='$Y'>");if(support("comment")){$c=" name='fields[$s][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$Pb>".adminer()->commentInput('COLUMN',$c,$n["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$s]","+",lang(141))." ":""),($fj==""||support("drop_col")?icon("cross","drop_col[$s]","x",lang(143)):"");}}function
process_fields(array&$o){if($_POST["add"]){$o=array_values($o);array_splice($o,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($gd,$i,$id,$nn,$kd,$Yg,$zh,$xh,$yh,$Hi,$gi){if($_POST["drop"])query_redirect($gd,$Yg,$zh);elseif($Hi=="")query_redirect($i,$Yg,$yh);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($Yg,$xh,queries($gd)&&queries($i)&&driver()->commit());driver()->rollback();}elseif($Hi!=$gi){$nc=queries($i);queries_redirect($Yg,$xh,$nc&&queries($gd));if($nc&&$id)queries($id);}else
queries_redirect($Yg,$xh,queries($nn)&&queries($kd)&&queries($gd)&&queries($i));}function
create_trigger($Li,array$J){$un=" $J[Timing] $J[Event]".(preg_match('~ OF~',$J["Event"])?" $J[Of]":"");return"CREATE TRIGGER ".idf_escape($J["Trigger"]).(JUSH=="mssql"?$Li.$un:$un.$Li).preg_replace('~[\s;]+$~',''," $J[Type]\n$J[Statement]").";";}function
q_dollar($R){$Kc='$$';while(strpos($R.$Kc,$Kc)!=strlen($R))$Kc='$_'.substr($Kc,1);return$Kc.$R.$Kc;}function
routine_collate($Ib){static$sb=[];if($Ib&&!$sb){foreach(collations()as$rb=>$Do){foreach((array)$Do
as$X)$sb[$X]=$rb;}}return($sb[$Ib]?"CHARACTER SET ".q($sb[$Ib])." ":"")."COLLATE";}function
create_routine($hl,array$J){$O=[];$o=$J["fields"];ksort($o);foreach($o
as$n){if($n["field"]!=""){$Uf=(preg_match("~^(".driver()->inout.")\$~",$n["inout"])?$n["inout"]:"");$l=(support("routine_default")&&$n["default"]!=""?(JUSH=="mssql"?" = ":" DEFAULT ").$n["default"]:"");$O[]="\n  ".(JUSH=="mssql"?"@$n[field]".process_type($n).$l.($Uf?" $Uf":""):($Uf?"$Uf ":"").idf_escape($n["field"]).process_type($n,routine_collate($n["collation"])).$l);}}$Hc="";$Xi=[];foreach(routine_options($hl)as$x=>$Eo){$Y=idx($J["options"],$x,"");if($x=="DEFINER")$Hc=($Y?" $x=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$Eo){if($Y!="")$Xi[]="$x ".q($Y);}elseif($Y!=reset($Eo)&&in_array($Y,$Eo))$Xi[]=$Y;}$Fg=$J["language"];$Ic=preg_replace('~[\s;]+$~','',$J["definition"]);$cd=(JUSH=="pgsql"||($Fg&&$Fg!="sql"));$wj=($O?implode(",",$O)."\n":"");return"CREATE$Hc $hl ".table(trim($J["name"])).(JUSH=="mssql"&&$hl=="PROCEDURE"?rtrim($wj):" ($wj)").($hl=="FUNCTION"?"\nRETURNS".process_type($J["returns"],routine_collate($J["returns"]["collation"])):"").($Fg?" LANGUAGE $Fg":"").($Xi?"\n".implode(" ",$Xi):"").($cd?" AS ".q_dollar("\n".trim($Ic)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$Ic;");}function
remove_definer($G){$Hc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($Hc).')','\1',$G);}function
object_name($V,$S,array$e){return
str_replace(["{table}","{columns}"],[$S,implode("_",$e)],adminer()->namePattern($V));}function
format_foreign_key(array$q,$B=""){$k=$q["db"];$ri=$q["ns"];return($B!=""?" CONSTRAINT ".idf_escape($B):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$q["source"])).") REFERENCES ".($k!=""&&$k!=$_GET["db"]?idf_escape($k).".":"").($ri!=""&&$ri!=$_GET["ns"]?idf_escape($ri).".":"").idf_escape($q["table"])." (".implode(", ",array_map('Adminer\idf_escape',$q["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$q["on_delete"])?" ON DELETE $q[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$q["on_update"])?" ON UPDATE $q[on_update]":"").($q["deferrable"]?" $q[deferrable]":"");}function
tar_file($p,$zn){$I=pack("a100a8a8a8a12a12",$p,644,0,0,decoct($zn->size),decoct(time()));$yb=8*32;for($s=0;$s<strlen($I);$s++)$yb+=ord($I[$s]);$I
.=sprintf("%06o\0 ",$yb);echo$I,str_repeat("\0",512-strlen($I));$zn->send();echo
str_repeat("\0",511-($zn->size+511)%512);}function
doc_version(){$Vl=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$Vl,$A);return($A[1]>=18?$A[1]:"19");}$Pk=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$Ho=(preg_match($Pk,$Vl,$A)?$A[0]:"");if(JUSH=='mssql')return($Ho>=15?"sql-server-ver$Ho":($Ho==12?"azuresqldb-current":"sql-server-2017"));return$Ho;}function
doc_link(array$Nj,$on="📖"){$Ho=doc_version();$po=['sql'=>"https://dev.mysql.com/doc/refman/$Ho/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$Ho)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$Ho/",];if(connection()->flavor=='maria'){$po['sql']="https://mariadb.com/kb/en/";$Nj['sql']=($Nj['mariadb']?:str_replace(".html","/",$Nj['sql']));}if(connection()->flavor=='cockroach'&&$Nj['cockroach']){$po['pgsql']="https://docs.cockroachlabs.com/docs/v$Ho/";$Nj['pgsql']=$Nj['cockroach'];}return($Nj[JUSH]?" <a href='".h($po[JUSH].$Nj[JUSH].(JUSH=='mssql'?"?view=$Ho":""))."'".target_blank()." class='doc' title='".lang(144)."'>$on</a>":"");}function
db_size($k){if(!connection()->select_db($k))return"?";$I=0;foreach(table_status()as$T)$I+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($I);}function
set_utf8mb4($i){static$O=false;if(!$O&&preg_match('~\butf8mb4~i',$i)){$O=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$j=adminer()->databases();if($j)redirect(ME."db=".url_escape($j[0]));}if($_POST["db"]&&!$m)queries_redirect(substr(ME,0,-1),lang(145),drop_databases($_POST["db"]));page_header(lang(146),$m,false);echo"<p class='links'>\n";foreach(['database'=>lang(147),'privileges'=>lang(86),'processlist'=>lang(95),'variables'=>lang(96),'status'=>lang(97),]as$x=>$X){if(support($x))echo"<a href='".h(ME)."$x='>$X</a>\n";}echo"<p>".lang(148,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(149,"<b>".h(logged_user())."</b>")."\n";$j=adminer()->databases();$me=$_GET["filter"];if($me!=""){foreach($j
as$x=>$k){if(stripos($k,$me)===false)unset($j[$x]);}}if($j){$ul=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(150)."</a>":"")."<th>".lang(151)."<th>".lang(152)."<th>".lang(153)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(154)."</a>"."<tbody>\n";$j=($_GET["dbsize"]?count_tables($j):array_flip($j));$s=0;foreach($j
as$k=>$U){$gl=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($k);$t="db-".($s++);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$k,in_array($k,(array)$_POST["db"]),"","","",$t):""),"<th><a href='$gl' id='$t'>".h($k)."</a>";$Ib=h(db_collation($k,[]));echo"<td>".(support("database")?"<a href='$gl".($ul?"&amp;ns=":"")."&amp;database=' title='".lang(82)."'>$Ib</a>":$Ib),"<td align='right'><a href='$gl&amp;schema=' id='tables-".h($k)."' title='".lang(85)."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($k)."'>".($_GET["dbsize"]?db_size($k):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(155)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(156)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$qa=adminer();$Wj=($qa
instanceof
Plugins?$qa->plugins:[]);$fd=($qa
instanceof
Plugins?$qa->drivers:[]);$Qc=design_checksums();if($Wj||$fd||$Qc){$zb=($qa
instanceof
Plugins?$qa->checksums():[]);$_i=Plugins::officialChecksums();$ko=function($oo){return" (<a href='$oo'".target_blank()." class='update'>".VERSION."</a>)";};$Vj=function($ie)use($zb,$_i,$ko){return($zb[$ie]&&$_i[$ie]&&$zb[$ie]!==$_i[$ie]?$ko("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(157)."</h3>\n<ul>\n";foreach($Wj
as$Tj){$Nk=new
\ReflectionObject($Tj);$Nc=Plugins::describe($Tj);echo"<li><b>".h(Plugins::pluginName($Tj))."</b>".($Nc!=""?": $Nc":"").$Vj(basename((string)$Nk->getFileName(),'.php'))."\n";}foreach($fd
as$t=>$B)echo"<li><b>".h($t)."</b>: ".h($B).$Vj(basename((string)$qa->driverFiles[$t],'.php'))."\n";if($Qc){$Bi=official_design_checksums();foreach($Qc
as$p=>$Pc){list($B,$yb)=$Pc;$Ai=$Bi["$B/$p"];echo"<li><b>".h($p)."</b>".h($B?": $B":"").($Ai&&$Ai!==$yb?$ko("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}if(support("scheme")){if(DB!=""&&$_GET["ns"]!==""){if(!isset($_GET["ns"]))redirect(preg_replace('~&db=[^&]+~','\0&ns='.url_escape(get_schema()),relative_uri()));if(!set_schema($_GET["ns"]))page_header(lang(16).h(": $_GET[ns]"),adminer()->error(),true,"","ns");}}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($dc){$this->size+=strlen($dc);fwrite($this->handler,$dc);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["callf"]))$_GET["call"]=$_GET["callf"];if(isset($_GET["function"]))$_GET["procedure"]=$_GET["function"];if(isset($_GET["download"])){$a=$_GET["download"];$o=fields($a);header("Content-Type: application/octet-stream");$Eo=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$Eo)).".".friendly_url($_GET["field"]));$M=[idf_escape($_GET["field"])];$H=driver()->select($a,$M,[where($_GET,$o)],$M);$J=($H?$H->fetch_row():[]);echo
driver()->value($J[0],$o[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$o=fields($a);if(!$o)$m=adminer()->error();$T=table_status1($a);$B=adminer()->tableName($T);$m=$m?:h($T["Error"]);page_header(($o&&is_view($T)?$T['Engine']=='materialized view'?lang(158):lang(159):lang(160)).": ".($B!=""?$B:h($a)),$m,[],"",(!$o&&driver()->primary==""),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$fl=[];foreach($o
as$x=>$n)$fl+=$n["privileges"];adminer()->selectLinks($T,(isset($fl["insert"])||!support("table")?"":null));$f=$T["Comment"];if($f!="")echo"<p class='nowrap'>".lang(66).": ".adminer()->commentValue('TABLE',$f)."\n";if($o)adminer()->tableStructurePrint($o,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$J){$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<li><a href='".h($_."table=".url_escape($J["table"]))."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>";}echo"</ul>\n";}$Sf=driver()->inheritsFrom($a);if($Sf){echo"<h3>".lang(161)."</h3>\n";tables_links($Sf);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".lang(162)."</h3>\n";$w=indexes($a);if($w)adminer()->tableIndexesPrint($w,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(163)."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".lang(133)."</h3>\n";$ye=foreign_keys($a);$Aa=function_exists('Adminer\alter_table');if($ye){echo"<table>\n","<thead><tr><th>".lang(164)."<th>".lang(165)."<th>".lang(136)."<th>".lang(135).($Aa?"<td class='hover'>":"")."<tbody>\n";$s=0;foreach($ye
as$B=>$q){$t="fk-".($s++);echo"<tr".(!is_int($B)?" title='".h($B)."'":"").">","<th id='$t'><i>".implode("</i>, <i>",array_map('Adminer\h',$q["source"]))."</i>";$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):($q["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),ME):ME));echo"<td><a href='".h($_."table=".url_escape($q["table"]))."'>".($q["db"]!=""&&$q["db"]!=DB?"<b>".h($q["db"])."</b>.":"").($q["ns"]!=""&&$q["ns"]!=$_GET["ns"]?"<b>".h($q["ns"])."</b>.":"").h($q["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$q["target"]))."</i>)","<td>".h($q["on_delete"]),"<td>".h($q["on_update"]),($Aa?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($B)).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166).'</a>':''),"\n";}echo"</table>\n";}echo($Aa?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(167)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(168)."</h3>\n";$ub=driver()->checkConstraints($a);if($ub){echo"<table>\n";$s=0;foreach($ub
as$x=>$X){$t="check-".($s++);echo"<tr".($x!=$X?" title='".h($x)."'":"").">","<td id='$t'><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166)."</a>","\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(169)."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".lang(170)."</h3>\n";$Qn=triggers($a);if($Qn){echo"<table>\n";$s=0;foreach($Qn
as$x=>$X){$t="trigger-".($s++);echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th id='$t'>".h($x)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($x))."' id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166)."</a>";$hl=$X[2];if($hl){$jl=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($hl["ns"]),ME).'function='.url_escape($hl["function"]).'&name='.url_escape($hl["name"]);echo", <a href='".h($jl)."' title='".h($hl["name"])."' id='$t-function' aria-labelledby='$t-function $t'>".lang(171)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(172)."</a>\n","</div>\n";}$bm=driver()->shadowTables($a);if($bm){echo"<h3 id='shadow-tables'>".lang(173)."</h3>\n";tables_links($bm);}$Rf=driver()->inheritedTables($a);if($Rf){echo"<h3 id='partitions'>".lang(174)."</h3>\n";$Aj=driver()->partitionsInfo($a);if($Aj)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$Aj[partition_by]($Aj[partition])")."</code>\n";tables_links($Rf);}}elseif(isset($_GET["schema"])){page_header(lang(85),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$Mk,array&$e){if(!isset($e[$S])){$e[$S]=0;foreach((array)idx($Mk,$S)as$B=>$Ok){if($B!=$S)$e[$S]=max($e[$S],schema_column($B,$Mk,$e)+1);}}return$e[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$x=>$X){if(preg_match("~$x|$X~",$V))return" class='$x'";}}$Ym=[];$an=[];$Zm=[];$fe=[];$da=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$da,$eh,PREG_SET_ORDER);foreach($eh
as$s=>$A){$Ym[$A[1]]=[(float)$A[2],(float)$A[3]];$an[]="\n\t'".js_escape($A[1])."': [ $A[2], $A[3] ]";}$L=[];$Mk=[];$ye=[];$za=driver()->allFields();$nf=[];$bn=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$bn[$S]=$T;else$nf[$S]=true;}}foreach($bn
as$S=>$T){$F=0;$L[$S]["fields"]=[];foreach($za[$S]as$n){$F+=1.25;$fe[$S][$n["field"]]=$F;$L[$S]["fields"][$n["field"]]=$n;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$nf[$X["table"]]){$ye[$S][]=$X;$Mk[$X["table"]][$S]=[];}}}$e=[];$Pe=[];$Uo=[];$We=[];foreach(array_keys($L)as$B)schema_column($B,$Mk,$e);arsort($e);foreach($e
as$B=>$d){$Fh=null;foreach((array)idx($ye,$B)as$X){if($X["table"]!=$B&&$L[$X["table"]])$Fh=($Fh===null?$e[$X["table"]]:min($Fh,$e[$X["table"]]));}$e[$B]=max($d,(int)$Fh-1);}$dn=[];foreach($L
as$B=>$S){$d=$e[$B];$Pe[$d][]=$B;$rn=.75*strlen($B);foreach($S["fields"]as$n)$rn=max($rn,.65*strlen($n["field"]));$dn[$B]=ceil($rn)+1;$Uo[$d]=max(idx($Uo,$d,0),$dn[$B]);}foreach($ye
as$B=>$Do){foreach($Do
as$X){$Ve=$e[$B]+(idx($e,$X["table"],$e[$B])>$e[$B]?1:0);$We[$Ve]=idx($We,$Ve,0)+1;}}ksort($Pe);$lf=0;$To=0;$Lb=0;$ik=null;$Um=[];foreach($Pe
as$d=>$U){if($ik!==null){$Lb=round($Lb+$Uo[$ik]+1.7+idx($We,$d,0)*.1,1);$C=[];foreach($U
as$B){$Jm=0;$kc=0;$bi=array_keys((array)idx($Mk,$B));foreach((array)idx($ye,$B)as$X)$bi[]=$X["table"];foreach($bi
as$Th){if($L[$Th]&&$e[$Th]<$d){$Jm+=$L[$Th]["pos"][0];$kc++;}}$C[$B]=($kc?$Jm/$kc:$lf);}asort($C);$U=array_keys($C);}$Bn=0;foreach($U
as$B){$F=1.25*count($L[$B]["fields"]);$L[$B]["pos"]=($Ym[$B]?:[$Bn,$Lb]);$Um[$B]=$L[$B]["pos"][1];$Bn+=2.5+$F;$lf=max($lf,$L[$B]["pos"][0]+2.5+$F);$To=max($To,round($L[$B]["pos"][1]+$Uo[$d],1));if(!$Ym[$B])$Zm[]="\n\t'".js_escape($B)."': [ ".$L[$B]["pos"][0].", ".$L[$B]["pos"][1]." ]";}$ik=$d;}$Lg=[];$Wa=[];foreach($ye
as$B=>$Do){foreach($Do
as$X){$jn=idx($Um,$X["table"],$Um[$B]);$mm=$Um[$B]+$Uo[$e[$B]];$el=($jn-1>$mm);$Jg=($el?$mm+1:min($Um[$B],$jn)-1);$Va=idx($Wa,(string)$Jg,0);$Wa[(string)$Jg]=$Va+1;$Jg=round($el?min($Jg+$Va*.1,$jn-1):$Jg-$Va*.1,1);while($Lg[(string)$Jg])$Jg-=.0001;$L[$B]["references"][$X["table"]][(string)$Jg]=[$X["source"],$X["target"]];$Mk[$X["table"]][$B][(string)$Jg]=$X["target"];$Lg[(string)$Jg]=true;}}echo'<div id="schema" style="height: ',$lf,'em; width: ',$To,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$an)."\n",'};
const tablePosDefault = {',implode(",",$Zm)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$lf,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($L
as$B=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$dn[$B]."em;'>",'<a href="'.h(ME).'table='.url_escape($B).'"><b>'.h($B)."</b></a>";foreach($S["fields"]as$n){$X='<span'.type_class($n["type"]).' title="'.h($n["type"].($n["length"]?"($n[length])":"").($n["null"]?" NULL":'')).'">'.h($n["field"]).'</span>';echo"<br>".($n["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$kn=>$Ok){foreach($Ok
as$Jg=>$Jk){$Kg=$Jg-$S["pos"][1];$Gm=($Kg>0?"left: 100%; width: calc($Kg"."em - 100%)":"left: $Kg"."em");$To=($Kg>0?"100%":(-$Kg)."em");$s=0;foreach($Jk[0]as$lm)echo"\n<div class='references' title='".h($kn)."' id='refs$Jg-".($s++)."' style='$Gm"."; top: ".$fe[$B][$lm]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $To;'></div></div>";}}foreach((array)$Mk[$B]as$kn=>$Ok){foreach($Ok
as$Jg=>$ln){$Kg=$Jg-$S["pos"][1];$s=0;foreach($ln
as$in)echo"\n<div class='references arrow' title='".h($kn)."' id='refd$Jg-".($s++)."' style='left: $Kg"."em; top: ".$fe[$B][$in]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Kg)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($L
as$B=>$S){foreach((array)$S["references"]as$kn=>$Ok){if($L[$kn]){foreach($Ok
as$Jg=>$Jk){$Gh=$lf;$mh=-10;foreach($Jk[0]as$x=>$lm){$Yj=$S["pos"][0]+$fe[$B][$lm];$Zj=$L[$kn]["pos"][0]+$fe[$kn][$Jk[1][$x]];$Gh=min($Gh,$Yj,$Zj);$mh=max($mh,$Yj,$Zj);}echo"<div class='references' id='refl$Jg' style='left: $Jg"."em; top: $Gh"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($mh-$Gh)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($da)),'" id="schema-link">',lang(175),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$m){$l=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$Lm){if(support($Lm))$l[$Lm."s"]='';}save_settings(array_intersect_key($_POST+$l,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$l),"adminer_export");$ya=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$Ud=dump_headers((count($U)==1?key($U):DB),($ya||count($U)>1));$jg=preg_match('~sql~',$_POST["format"]);if($jg){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$Gm=$_POST["db_style"];$j=[DB];if(DB==""){$j=$_POST["databases"];if(is_string($j))$j=explode("\n",rtrim(str_replace("\r","",$j),"\n"));}foreach((array)$j
as$k){adminer()->dumpDatabase($k);if(connection()->select_db($k)){if($jg&&$Gm)echo
use_sql($k,$Gm).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$L){if($L!=""){if(DB==""&&information_schema(DB,$L))continue;set_schema($L);}if($jg&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$Cm=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$Td=[];$xc=[];foreach($Cm
as$B=>$T){if($ya||in_array($B,(array)$_POST["tables"]))$Td[$B]=$T;if($ya||in_array($B,(array)$_POST["data"]))$xc[$B]=$T;}if($jg){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($Td);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$Rn=[];foreach($xc
as$B=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($Td[$B])))$Rn[]=$B;}echo
truncate_all_sql($Rn);}$oj="";if($_POST["types"]){foreach(types()as$t=>$V){$Ic=type_definition($t);$wi=($Ic["kind"]=='d'?"DOMAIN":"TYPE");if($Ic["definition"])$oj
.=($Gm!='DROP+CREATE'?"DROP $wi IF EXISTS ".table($V).";;\n":"")."CREATE $wi ".table($V)." $Ic[definition];\n\n";else$oj
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$J){$B=$J["ROUTINE_NAME"];$hl=$J["ROUTINE_TYPE"];$Qf=routine($J["SPECIFIC_NAME"],$hl);if($Qf["definition"]!=""){$i=create_routine($hl,["name"=>$B]+$Qf);set_utf8mb4($i);$oj
.=($Gm!='DROP+CREATE'?"DROP $hl IF EXISTS ".table($B).";;\n":"")."$i;\n\n";}else$oj
.="-- Could not export ".strtolower($hl)." ".preg_replace('~[\r\n]+~',' ',$B)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$J){$i=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($J["Name"]),3));set_utf8mb4($i);$oj
.=($Gm!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($J["Name"]).";;\n":"")."$i;;\n\n";}}echo($oj&&JUSH=='sql'?"DELIMITER ;;\n\n$oj"."DELIMITER ;\n\n":$oj);}if($_POST["table_style"]||$_POST["data_style"]){$Jo=[];$Gj=[];$Bk=[];foreach($Cm
as$B=>$T){if(isset($Cm[$T["partition_of"]]))$Gj[$T["partition_of"]][]=$B;else$Bk[]=$B;}$bj=[];while($Bk){$B=array_shift($Bk);$bj[$B]=$Cm[$B];$Bk=array_merge((array)$Gj[$B],$Bk);}foreach($bj
as$B=>$T){$S=array_key_exists($B,$Td);$vc=(array_key_exists($B,$xc)&&!array_intersect((array)$Gj[$B],array_keys($xc)));if($S||$vc){$zn=null;if($Ud=="tar"){$zn=new
TmpFile;ob_start([$zn,'write'],1e5);}adminer()->dumpTable($B,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$Jo[]=$B;elseif($vc){$o=fields($B);$M=["*"];$hc=convert_fields($o,$o);if($hc)$M[]=substr($hc,2);adminer()->dumpData($B,$_POST["data_style"],"",$M);}if($jg&&$_POST["triggers"]&&$S&&($Qn=trigger_sql($B)))echo"\nDELIMITER ;;\n$Qn\nDELIMITER ;\n";if($Ud=="tar"){ob_end_flush();tar_file((DB!=""?"":"$k/")."$B.csv",$zn);}elseif($jg)echo"\n";}}if($jg&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($Td
as$B=>$T){if(!is_view($T))echo
foreign_keys_sql($B);}}if($jg){foreach($Jo
as$Io)adminer()->dumpTable($Io,$_POST["table_style"],1);}if($Ud=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(91),$m,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$Ac=['','USE','DROP+CREATE','CREATE'];$sl=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$Ac);$cn=['','DROP+CREATE','CREATE'];$wc=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$wc[]='INSERT+UPDATE';$J=get_settings("adminer_export");if(!$J)$J=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(176)."<td>".html_radios("output",adminer()->dumpOutput(),$J["output"])."\n","<tr><th>".lang(177)."<td>".html_radios("format",adminer()->dumpFormat(),$J["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$Ac,$J["db_style"]).(support("type")?checkbox("types",1,$J["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$J["routines"],lang(87)):"").(support("event")?checkbox("events",1,$J["events"],lang(89)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$sl,$J["schema_style"]):""),"<tr><th>".lang(152)."<td>".html_select('table_style',$cn,$J["table_style"]).checkbox("auto_increment",1,$J["auto_increment"],lang(67)).(support("trigger")?checkbox("triggers",1,$J["triggers"],lang(170)):""),"<tr><th>".lang(178)."<td>".html_select('data_style',$wc,$J["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(91),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$gk=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(179)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$L){if(!information_schema(DB,$L))echo"<tr><td>".checkbox("schemas[]",$L,true,$L,"","block")."\n";}}elseif(DB!=""){$wb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$wb class='jsonly' title='".lang(179)."'".on('click','formCheck','^tables\[').">".lang(160)."</label>","<th style='text-align: right;'><label class='block'>".lang(178)."<input type='checkbox' id='check-data'$wb class='jsonly' title='".lang(179)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$Jo="";$fn=tables_list();foreach($fn
as$B=>$V){$fk=preg_replace('~_.*~','',$B);$wb=($a==""||$a==(substr($a,-1)=="%"?"$fk%":$B));$mk="<tr><td>".checkbox("tables[]",$B,$wb,$B,"","block");if($V!==null&&!preg_match('~table~i',$V))$Jo
.="$mk\n";else
echo"$mk<td align='right'><label class='block'><span id='Rows-".h($B)."'></span>".checkbox("data[]",$B,$wb)."</label>\n";$gk[$fk]++;}echo$Jo;if($fn)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$j=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($j?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(179)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($j){foreach($j
as$k){if(!information_schema($k)){$fk=preg_replace('~_.*~','',$k);echo"<tr><td>".checkbox("databases[]",$k,$a==""||$a=="$fk%",$k,"","block")."\n";$gk[$fk]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$oe=true;foreach($gk
as$x=>$X){if($x!=""&&$X>1){echo($oe?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$x%")."'>".h($x)."</a>";$oe=false;}}}elseif(isset($_GET["privileges"])){page_header(lang(86));echo'<p class="links"><a href="'.h(ME).'user=">'.lang(180)."</a>";$H=connection()->query("SELECT User, Host FROM mysql.".(DB==""?"user":"db WHERE ".q(DB)." LIKE Db")." ORDER BY Host, User");$Ne=$H;if(!$H)$H=connection()->query("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', 1) AS User, SUBSTRING_INDEX(CURRENT_USER, '@', -1) AS Host");echo"<form><p>\n";hidden_fields_get();echo
input_hidden("db",DB),($Ne?"":input_hidden("grant")),"<table class='odds'>\n","<thead><tr><th>".lang(50)."<th>".lang(48)."<td class='hover'><tbody>\n";$s=0;while($J=$H->fetch_assoc()){$t="user-".($s++);echo"<tr><td id='$t'>".h($J["User"]),"<td id='$t-host'>".h($J["Host"]),'<td class="hover"><a href="'.h(ME.'user='.url_escape($J["User"]).'&host='.url_escape($J["Host"])).'"'." id='$t-edit' aria-labelledby='$t-edit $t $t-host'>".lang(20)."</a>\n";}if(!$Ne||DB!="")echo"<tr><td><input name='user' autocapitalize='off'>","<td><input name='host' value='localhost' autocapitalize='off'>","<td class='hover'><input type='submit' value='".lang(20)."'>\n";echo"</table>\n","</form>\n";}elseif(isset($_GET["sql"])){$Tg=driver()->lineComment();$nm="(?:\\s|\xEF\xBB\xBF|".driver()->blockComment()."[\s\S]*?\\*/|(?:$Tg)[^\n]*\n?|--\r?\n)";$wm="~^(?:$nm|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$m&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($wm,$_POST["query"],$A)!==0)$m=lang(181,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO');if(!$m&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$m&&$_POST["val"]){$ta=0;$Hm=true;$nb=[];$pl=0;foreach($_POST["val"]as$K)$pl+=count($K);$Ya=$pl>1&&driver()->begin();foreach($_POST["val"]as$Sm=>$K){$S=bracket_escape($Sm,true);$o=fields($S);$Tm=indexes($S);foreach($K
as$u=>$J){parse_str(bracket_escape($u,true),$Z);$bo=[];foreach($Z["where"]as$x=>$X)$bo[bracket_escape($x,true)]=$X;if(!$o||$Z["null"]||array_diff_key($bo,$o)||!unique_array($bo,$Tm)){$Hm=false;break
2;}$O=[];$M=[];foreach($J
as$sg=>$X){$x=bracket_escape($sg,true);$n=idx($o,$x);if(!$n){$Hm=false;break
3;}$O[idf_escape($x)]=(preg_match('~char|text~',$n["type"])||$X!=""?adminer()->processInput($n,$X):"NULL");$M[$sg]=$x;}$Ak=where($Z,$o);if(!driver()->update($S,$O," WHERE $Ak",0," ")){$Hm=false;break
2;}$ta+=connection()->affected_rows;$e=[];foreach($M
as$x)$e[]=idf_escape($x);$lo=driver()->select($S,$e,[$Ak],$e);$ii=($lo?$lo->fetch_row():[]);$ng=0;foreach($M
as$sg=>$x){$n=$o[$x];$Fm=['type'=>(preg_match('~binary~',$n["type"])?'blob':$n["type"])];$nb["val[$Sm][$u][$sg]"]=select_value(idx($ii,$ng++),"",$Fm,null);}}}if($Ya&&$Hm)$Hm=driver()->commit();queries_redirect(null,lang(182,$ta),$Hm);if($Ya&&!$Hm)driver()->rollback();page_headers();page_messages($m);foreach($nb
as$B=>$X)echo"<div data-name='".h($B)."' hidden>$X</div>\n";exit;}restart_session();$rf=&get_session("queries");$qf=&$rf[DB];if(!$m&&$_POST["clear"]){$qf=[];redirect(remove_from_uri("history"));}stop_session();$ra=get_settings("adminer_import");if($_POST&&$ra)save_settings($ra,"adminer_import");page_header((isset($_GET["import"])?lang(90):lang(79)),$m);$Ed=0;function
query_error_line($on,$Ci,$G,$Sg){return
substr_count(substr($on,0,$Ci),"\n")+($Sg?:substr_count(substr($G,0,strspn($G," \t\r\n")),"\n")+1);}if(!$m&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$Kc=driver()->delimiter;$Be=false;$p="";if(!isset($_GET["import"]))$G=$_POST["query"];elseif($_POST["webfile"]){$rm=adminer()->importServerPath();$rm=(file_exists($rm)?$rm:"compress.zlib://$rm.gz");$p=basename($rm);$Be=@fopen($rm,"rb");$G=($Be?fread($Be,1e6):false);}else{$G=get_file("sql_file",true,$Kc);$p=implode(", ",(array)$_FILES["sql_file"]["name"]);}if(is_string($G)){if(($uh=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($uh,strval(2*strlen($G)+memory_get_usage()+8e6)));if($G!=""&&strlen($G)<1e6){$vk=$G.(preg_match("~$Kc\\s*\$~",$G)?"":$Kc);if(!$qf||first(end($qf))!=$vk){restart_session();$qf[]=[$vk,time()];set_session("queries",$rf);stop_session();}}$Ci=0;$zk=0;$wd=true;$jc=false;$Ah=false;$h=connect();if($h&&DB!=""){$h->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$h);}$Nb=0;$Gd=[];$Dk=driver()->quoteStart();$Dn=microtime(true);while($G!=""){if(!$Ci&&preg_match("~^$nm*+DELIMITER\\s+(\\S+)~i",$G,$A)){$Kc=preg_quote($A[1]);$G=substr($G,strlen($A[0]));$zk+=strlen($A[0]);}elseif(!$Ci&&JUSH=='pgsql'&&preg_match("~^($nm*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$G,$A)){$Kc="\n\\\\\\.\r?\n";$jc=true;$Ci=strlen($A[0]);}elseif(!$Ci&&JUSH=='pgsql'&&preg_match("~^$nm*+\\\\connect[ \t][^\n]*~",$G,$A)){$Kc="\n";$Ah=true;$Ci=strlen($A[0]);}else{preg_match("($Kc\\s*|$Dk|\$)",$G,$A,PREG_OFFSET_CAPTURE,$Ci);list($_e,$F)=$A[0];if(!$_e&&$Be&&!feof($Be))$G
.=fread($Be,1e5);else{if(!$_e&&rtrim($G)=="")break;$Ci=$F+strlen($_e);if($_e&&!preg_match("(^$Kc)",$_e)){$Ck=driver()->quoteEnd($_e);while(preg_match("($Ck|\$)s",$G,$A,PREG_OFFSET_CAPTURE,$Ci)){$ql=$A[0][0];if(!$ql&&$Be&&!feof($Be))$G
.=fread($Be,1e5);else{$Ci=$A[0][1]+strlen($ql);if(!$A[1])break;}}}else{$vk=substr($G,0,$F+($jc?3:0));$G=substr($G,$Ci);$wk=$zk;$zk+=$Ci;$Ci=0;if($jc||$Ah){$Kc=driver()->delimiter;$jc=false;$Ah=false;}$Fb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($vk)."</code>";if(preg_match("~^$nm*+\$~",$vk)){echo($_POST["only_errors"]?"":"<pre>$Fb</pre>\n");continue;}$wd=false;$Nb++;$mk="<pre id='sql-$Nb'>$Fb</pre>\n";if(JUSH=="sqlite"&&preg_match($wm,$vk,$A)!==0){echo$mk,"<p class='error'>".lang(181,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO')."\n";$Gd[]=" <a href='#sql-$Nb'>$Nb</a>";if(!$Ed&&!isset($_GET["import"]))$Ed=query_error_line($_POST["query"],$wk,$vk,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$mk;ob_flush();flush();}$P=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$nm*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$vk,$A)){$k=idf_unescape($A[1]);if(connection()->select_db($k)){if($h)$h->select_db($k);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($k)." <span class='time'>(".format_time($P).")</span>\n");continue;}}elseif(connection()->multi_query($vk)&&$h&&preg_match("~^$nm*+USE\\b~i",$vk))$h->query($vk);do{$H=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$mk:""),"<p class='error'>".lang(183).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$Gd[]=" <a href='#sql-$Nb'>$Nb</a>";if(!$Ed&&!isset($_GET["import"]))$Ed=query_error_line($_POST["query"],$wk,$vk,driver()->errorLine($vk));if($_POST["error_stops"])break
2;}else{$_=ME."sql=".url_escape(trim($vk));$sn=" <span class='time'>(".format_time($P).")</span>".(strlen($_)<adminer()->sqlUrlLength()-100?" <a href='".h($_)."'>".lang(20)."</a>":"");$ta=connection()->affected_rows;$No=($_POST["only_errors"]?"":driver()->warnings());$Oo="warnings-$Nb";if($No)$sn
.=", <a href='#$Oo' class='toggle'>".lang(62)."</a>";$Rd="";$Sd="explain-$Nb";if(is_object($H)){$z=$_POST["limit"];$ui=$z;$nd=!$_POST["only_errors"];if($nd)echo"<form method='post'>\n";$ej=print_select_result($H,$h,[],$ui,$nd);if(!$_POST["only_errors"]){$ui=max($H->num_rows,$ui);echo"<p class='sql-footer'>".($ui?($z&&$ui>$z?lang(184,$z):"").lang(185,$ui):""),$sn;if($h&&preg_match("~^($nm|\\()*+SELECT\\b~i",$vk)&&($Rd=adminer()->explain($h,$vk,$ej))!="")echo", <a href='#$Sd' class='toggle'>Explain</a>";if($nd)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(186)."'".on('click','sqlSave',lang(27)).">";$t="export-$Nb";echo", <a href='#$t' class='toggle'>".lang(91)."</a><span id='$t' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$ra["output"])." ".html_select("format",adminer()->dumpFormat(),$ra["format"]).input_hidden("query",$vk)."<input type='submit' name='export' value='".lang(91)."'".($z?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$nm*+(CREATE|DROP|ALTER)$nm++(DATABASE|SCHEMA)\\b~i",$vk)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(187,$ta)."$sn\n";}echo($No?"<div id='$Oo' class='hidden'>\n$No</div>\n":""),($Rd!=""?"<div id='$Sd' class='hidden explain'>\n$Rd</div>\n":"");}$P=microtime(true);}while(connection()->next_result());}}}}}if($wd)echo"<p class='message'>".lang(188)."\n";else{$Gf=connection()->inTransaction();driver()->rollback();if($Gf)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".($p!=""?"<b>".h($p).":</b> ":"").lang(189,$Nb-count($Gd))," <span class='time'>(".format_time($Dn).")</span>\n";elseif($Gd&&$Nb>1)echo"<p class='error'>".lang(183).": ".implode("",$Gd)."\n";}}else
echo"<p class='error'>".upload_error($G)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$mo="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($mo);echo'>
';$Od="<input type='submit' value='".lang(190)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$vk=$_GET["sql"];if($_POST)$vk=$_POST["query"];elseif($_GET["history"]=="all")$vk=$qf;elseif($_GET["history"]!="")$vk=idx($qf[$_GET["history"]],0);echo"<p>";textarea("query",$vk,20,80,JUSH,$Ed,"title");echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$Od\n","<label>".lang(191).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'></label>\n";}else{$Xe=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(192)."</legend><div>",($mo?input_hidden(ini_get("session.upload_progress.name"),$mo):""),"<label for='sql-file'>SQL$Xe</label>: ".file_input(" name='sql_file[]' id='sql-file' multiple","\n$Od"),($mo?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Df=adminer()->importServerPath();if($Df)echo"<fieldset><legend>".lang(193)."</legend><div>",lang(194,"<code>".h($Df)."$Xe</code>")," <input type='submit' name='webfile' value='".lang(195)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(196))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(197))."\n",input_token();if(!isset($_GET["import"])&&$qf){print_fieldset("history",lang(198),$_GET["history"]!="");for($X=end($qf);$X;$X=prev($qf)){$x=key($qf);list($vk,$sn,$sd)=$X;$t="history-$x";echo'<div><a href="'.h(ME."sql=&history=$x")."\" class='hover' id='$t' aria-labelledby='$t $t-query'>".lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$sn)."'>".@date("H:i:s",$sn)."</span>"." <code class='sql jush-".JUSH."' id='$t-query'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$Tg).*~m",'',$vk))),80,"</code>").($sd?" <span class='time'>($sd)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(199)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(200)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$o=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$o):""):where($_GET,$o));$jo=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($o
as$B=>$n){if((!$jo&&!isset($n["privileges"]["insert"]))||adminer()->fieldName($n)=="")unset($o[$B]);}if($_POST&&!$m&&!isset($_GET["select"])){$Yg=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$Yg=($jo?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$Yg))$Yg=ME."select=".url_escape($a);$w=indexes($a);$co=unique_array($_GET["where"],$w);$Ak="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($Yg,lang(201),driver()->delete($a,$Ak,$co?0:1));else{$O=[];foreach($o
as$B=>$n){$X=process_input($n);if($X!==false&&$X!==null)$O[idf_escape($B)]=$X;}if($jo){if(!$O)redirect($Yg);queries_redirect($Yg,lang(202),driver()->update($a,$O,$Ak,$co?0:1));if(is_ajax()){page_headers();page_messages($m);exit;}}else{$H=driver()->insert($a,$O);$Ig=($H?last_id($H):0);queries_redirect($Yg,lang(203,($Ig?" $Ig":"")),$H);}}}$J=null;$G="";$sn="";if($Z){$M=[];$El=["*"];foreach($o
as$B=>$n){if(isset($n["privileges"]["select"])){$Ha=($_POST["clone"]&&$n["auto_increment"]?"''":convert_field($n));$d=($Ha?"$Ha AS ":"").idf_escape($B);$M[]=$d;if($Ha)$El[]=$d;}}$J=[];if(!support("table")){$M=["*"];$El=$M;}if($M){$P=microtime(true);$H=driver()->select($a,$M,[$Z],$M,[],(isset($_GET["select"])?2:1));$G=str_replace("SELECT ".implode(", ",$M),"SELECT ".implode(", ",$El),driver()->query);$sn=format_time($P);if(!$H)$m=adminer()->error();else{$J=$H->fetch_assoc();if(!$J)$J=false;}if(isset($_GET["select"])&&(!$J||$H->fetch_assoc()))$J=null;}}if(!$o&&driver()->primary!=""){if(!$Z){$H=driver()->select($a,["*"],[],["*"]);$J=($H?$H->fetch_assoc():false);if(!$J)$J=[driver()->primary=>""];}if($J){foreach($J
as$x=>$X){if(!$Z)$J[$x]=null;$o[$x]=["field"=>$x,"null"=>($x!=driver()->primary),"auto_increment"=>($x==driver()->primary)];}}}if($_POST["save"]){$ak=[];foreach((array)$_POST["fields"]as$x=>$X)$ak[bracket_escape($x,true)]=$X;$J=$ak+($J?$J:[]);}edit_form($a,$o,$J,$jo,$m,$G,$sn);}elseif(isset($_GET["create"])){function
referencable_primary($Hl){$I=[];foreach(table_status('',true)as$Wm=>$S){if($Wm!=$Hl&&!$S["dependent"]&&fk_support($S)){foreach(fields($Wm)as$n){if($n["primary"]){if($I[$Wm]){unset($I[$Wm]);break;}$I[$Wm]=$n;}}}}return$I;}$a=$_GET["create"];$Cj=driver()->partitionBy;$Hj=($Cj&&$a!=""?driver()->partitionsInfo($a):[]);$Lk=referencable_primary($a);$ye=[];foreach($Lk
as$Wm=>$n)$ye[str_replace("`","``",$Wm)."`".str_replace("`","``",$n["field"])]=$Wm;$ij=[];$T=[];$qi=false;if($a!=""){$ij=fields($a);$T=table_status1($a);$qi=(count($T)<2);}$Aa=($a==""||driver()->supportsAlterTable($T));$J=$_POST;$J["fields"]=(array)$J["fields"];if($J["auto_increment_col"])$J["fields"][$J["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$m)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($J["fields"])&&!$m){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(204),drop_tables([$a]));else{$o=[];$za=[];$qo=false;$we=[];$hj=reset($ij);$va=" FIRST";foreach($J["fields"]as$n){$q=$ye[$n["type"]];$Tn=($q!==null?$Lk[$q]:$n);if($n["field"]!=""){if(!$n["generated"])$n["default"]=null;$n["default_sql"]=($n["generated"]=="DEFAULT SQL");$rk=process_field($n,$Tn);$za[]=[$n["orig"],$rk,$va];if(!$hj||$rk!==process_field($hj,$hj)){$o[]=[$n["orig"],$rk,$va];if($n["orig"]!=""||$va||(JUSH=="sqlite"&&$n["comment"]!=""))$qo=true;}if($q!==null)$we[idf_escape($n["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$ye[$n["type"]],'source'=>[$n["field"]],'target'=>[$Tn["field"]],'on_delete'=>$n["on_delete"],],object_name("FOREIGN",trim($J["name"]),[$n["field"]]));$va=" AFTER ".idf_escape($n["field"]);}elseif($n["orig"]!=""){$qo=true;$o[]=[$n["orig"]];}if($n["orig"]!=""){$hj=next($ij);if(!$hj)$va="";}}$Fj=[];if(in_array($J["partition_by"],$Cj)){foreach($J
as$x=>$X){if(preg_match('~^partition~',$x))$Fj[$x]=$X;}foreach($Fj["partition_names"]as$x=>$B){if($B==""){unset($Fj["partition_names"][$x]);unset($Fj["partition_values"][$x]);}}$Fj["partition_names"]=array_values($Fj["partition_names"]);$Fj["partition_values"]=array_values($Fj["partition_values"]);if($Fj==$Hj)$Fj=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$Fj=null;$wh=lang(205);if($a==""){cookie("adminer_engine",$J["Engine"]);$wh=lang(206);}$B=trim($J["name"]);$Yg=ME.(support("table")?"table=":"select=").url_escape($B);$f=($J["Comment"]!=$T["Comment"]?$J["Comment"]:null);$zd=($J["Engine"]&&$J["Engine"]!=$T["Engine"]?$J["Engine"]:"");$H=alter_table($a,$B,(JUSH=="sqlite"&&($qo||$we||$f!==null||$zd)?$za:$o),$we,$f,$zd,($J["Collation"]&&$J["Collation"]!=$T["Collation"]?$J["Collation"]:""),($J["Auto_increment"]!=""?number($J["Auto_increment"]):""),$Fj);if($H&&!Queries::$queries&&$a!=""&&!$o&&!$we)redirect($Yg);queries_redirect($Yg,$wh,$H);}}$Am=($a!=""?"alter":"create");page_header(($a!=""?lang(60):lang(92)),$m,["table"=>$a],h($a),$qi,doc_link(['sql'=>"$Am-table.html",'mariadb'=>($a!=""?"$Am-table":""),'pgsql'=>"sql-$Am"."table.html",'cockroach'=>"$Am-table",'mssql'=>"t-sql/statements/$Am-table-transact-sql",'sqlite'=>"lang_{$Am}table.html",'oracle'=>"sqlrf/".strtoupper($Am)."-TABLE.html",]));if(!$_POST){$Xn=driver()->types();$J=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($Xn["int"])?"int":(isset($Xn["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$J=$T;$J["name"]=$a;$J["fields"]=[];if(!$_GET["auto_increment"])$J["Auto_increment"]="";foreach($ij
as$n){if($n["generated"])$n["default"]=ltrim($n["default"]);$n["generated"]=$n["generated"]?:(isset($n["default"])?($n["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$J["fields"][]=$n;}if($Cj){$J+=$Hj;$J["partition_names"][]="";$J["partition_values"][]="";}}}$Jb=flat_collations();$_d=driver()->engines();foreach($_d
as$zd){if(!strcasecmp($zd,$J["Engine"])){$J["Engine"]=$zd;break;}}$hh=max_input_vars(13,20);if($hh){$nf=(count($J["fields"])>$hh?"":" hidden");echo"<p".($nf?" id='max-fields' data-columns='$hh'":"")." class='error$nf'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(207).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($J["name"])."' autocapitalize='off'>\n",(!$Aa?h($T["Engine"])."\n":($_d?html_select("Engine",[""=>"(".lang(208).")"]+$_d,$J["Engine"],on('change','helpClose').on_help_value())."\n":""));if($Jb)echo"<datalist id='collations'>".optionlist($Jb)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($J["Collation"])."' placeholder='(".lang(134).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$Aa){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($J["fields"],$Jb,"TABLE",$ye);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(67).": <input type='number' name='Auto_increment' class='size' value='".h($J["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(209),on('click','columnShowClick',6),"jsonly");$Qb=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$Qb,lang(66),on('click','editingCommentsClick',true),"jsonly").' ';$c=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($Qb?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$c,$J["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$a)),'>
';if($Cj&&(JUSH=='sql'||$a=="")){$Dj=preg_match('~RANGE|LIST~',$J["partition_by"]);print_fieldset("partition",lang(211),$J["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$Cj),$J["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($J["partition"])."'>)\n",lang(212).": <input type='number' name='partitions' class='size".($Dj||!$J["partition_by"]?" hidden":"")."' value='".h($J["partitions"])."'>\n","<table id='partition-table'".($Dj?"":" class='hidden'").">\n","<thead><tr><th>".lang(213)."<th>".lang(214)."<tbody>\n";foreach($J["partition_names"]as$x=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($x==count($J["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($J["partition_values"],$x)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$Mf=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Jf=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$Mf[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$Mf[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$Mf[]="VECTOR";$w=indexes($a);$o=fields($a);$kk=[];if(JUSH=="mongo"){$kk=$w["_id_"];unset($Mf[0]);unset($w["_id_"]);}$J=$_POST;if($J)save_settings(["index_options"=>$J["options"]]);if($_POST&&!$m&&!$_POST["add"]&&!$_POST["drop_col"]){$b=[];foreach($J["indexes"]as$v){$B=$v["name"];if(in_array($v["type"],$Mf)){$e=[];$Pg=[];$Oc=[];$Ri=[];$Kf=(support("partial_indexes")?$v["partial"]:"");$If=(in_array($v["algorithm"],$Jf)?$v["algorithm"]:"");$O=[];ksort($v["columns"]);foreach($v["columns"]as$x=>$d){if($d!=""){$y=idx($v["lengths"],$x);$Mc=idx($v["descs"],$x);$Qi=idx($v["opclasses"],$x);$O[]=($o[$d]?idf_escape($d):$d).($y?"(".(+$y).")":"").($Qi!=""?" ".idf_escape($Qi):"").($Mc?" DESC":"");$e[]=$d;$Pg[]=($y?:null);$Oc[]=$Mc;$Ri[]="$Qi";}}$Pd=$w[$B];if($Pd){ksort($Pd["columns"]);ksort($Pd["lengths"]);ksort($Pd["descs"]);if($v["type"]==$Pd["type"]&&array_values($Pd["columns"])===$e&&(!$Pd["lengths"]||array_values($Pd["lengths"])===$Pg)&&array_values($Pd["descs"])===$Oc&&(!$Pd["opclasses"]||array_values($Pd["opclasses"])===$Ri)&&$Pd["partial"]==$Kf&&(!$Jf||$Pd["algorithm"]==$If)&&!$Pd["invalid"]){unset($w[$B]);continue;}}if($e)$b[]=[$v["type"],$B,$O,$If,$Kf];}}foreach($w
as$B=>$Pd)$b[]=[$Pd["type"],$B,"DROP"];if(!$b)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(215),alter_indexes($a,$b));}page_header(lang(162),$m,["table"=>$a],h($a),false,doc_link(['sql'=>"create-index.html",'pgsql'=>"sql-createindex.html",'cockroach'=>"create-index",'mssql'=>"t-sql/statements/create-index-transact-sql",'sqlite'=>"lang_createindex.html",'oracle'=>"sqlrf/CREATE-INDEX.html",]));$he=array_keys($o);if($_POST["add"]){foreach($J["indexes"]as$x=>$v){if($v["columns"][count($v["columns"])]!="")$J["indexes"][$x]["columns"][]="";}$v=end($J["indexes"]);if($v["type"]||array_filter($v["columns"],'strlen'))$J["indexes"][]=["columns"=>[1=>""]];}if(!$J){foreach($w
as$x=>$v){$w[$x]["name"]=$x;$w[$x]["columns"][]="";}$w[]=["columns"=>[1=>""]];$J["indexes"]=$w;}$Pg=(JUSH=="sql"||JUSH=="mssql");$Ri=driver()->indexOpclasses();$cm=($_POST?$_POST["options"]:get_setting("index_options"));$Wh=[];foreach($Mf
as$V)$Wh[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(216);$Bf=" class='idxopts".($cm?"":" hidden")."'";if($Jf)echo"<th id='label-algorithm'$Bf>".lang(217).doc_link(['sql'=>'create-index.html#create-index-storage-engine-index-types','mariadb'=>'storage-engine-index-types/','pgsql'=>'indexes-types.html','cockroach'=>'create-index#parameters',]);echo'<th><input type="submit" hidden>',lang(218).($Pg?"<span$Bf> (".lang(219).")</span>":"");if($Pg||support("descidx"))echo
checkbox("options",1,$cm,lang(140),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(220);if(support("partial_indexes"))echo"<th id='label-condition'$Bf>".lang(221);echo'<td><noscript>',icon("plus","add[0]","+",lang(141)),'</noscript>
<tbody>
';if($kk){echo"<tr><td>PRIMARY<td>";foreach($kk["columns"]as$x=>$d)echo
select_input(" disabled",array_combine($he,$he),$d),"<label><input disabled type='checkbox'>".lang(74)."</label> ";echo"<td><td>\n";}$ng=1;foreach($J["indexes"]as$v){if(!$_POST["drop_col"]||$ng!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$ng][type]",[-1=>""]+$Mf,$v["type"],on('change','indexesChangeType',$Wh),"label-type");if($Jf)echo"<td$Bf>".html_select("indexes[$ng][algorithm]",array_merge([""],$Jf),$v['algorithm'],"","label-algorithm");echo"<td>";ksort($v["columns"]);$s=1;foreach($v["columns"]as$x=>$d){echo"<span>".select_input(" name='indexes[$ng][columns][$s]' title='".lang(64)."'".on('change','indexesChangeColumn',$Wh),($o&&($d==""||$o[$d])?array_combine($he,$he):[]),$d)," <span$Bf>",($Pg?"<input type='number' name='indexes[$ng][lengths][$s]' class='size' value='".h(idx($v["lengths"],$x))."' title='".lang(139)."'>":"");if($Ri){$Qi=idx($v["opclasses"],$x);echo
html_select("indexes[$ng][opclasses][$s]",[""=>"(".lang(222).")"]+array_combine($Ri,$Ri)+($Qi!=""?[$Qi=>$Qi]:[]),$Qi),doc_link(['pgsql'=>'indexes-opclass.html']);}echo(support("descidx")?checkbox("indexes[$ng][descs][$s]",1,idx($v["descs"],$x),lang(74)):""),"<br>","</span></span>";$s++;}echo"<td><input name='indexes[$ng][name]' value='".h($v["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Bf><input name='indexes[$ng][partial]' value='".h($v["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$ng]","x",lang(143),on('click','editingRemoveRow','indexes$1[type]')),(idx($w[$v["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$ng++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").doc_link(['pgsql'=>'sql-createindex.html#SQL-CREATEINDEX-CONCURRENTLY'])."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$J=$_POST;if($_POST&&!$m&&!$_POST["add"]){$B=trim($J["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(223),drop_databases([DB]));}elseif($B!==DB){if(DB!=""){$_GET["db"]=$B;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($B),lang(224),rename_database($B,(string)$J["collation"]));}else{$j=explode("\n",str_replace("\r","",$B));$Hm=true;$Gg="";foreach($j
as$k){if(count($j)==1||$k!=""){if(!create_database($k,(string)$J["collation"]))$Hm=false;$Gg=$k;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Gg),lang(225),$Hm);}}else{if(!$J["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($B).(preg_match('~^[a-z0-9_]+$~i',$J["collation"])?" COLLATE $J[collation]":""),substr(ME,0,-1),lang(226));}}$Am=(DB!=""?"alter":"create");page_header(DB!=""?lang(82):lang(147),$m,[],h(DB),false,doc_link(['sql'=>"$Am-database.html",'mariadb'=>(DB!=""?"":"$Am-database"),'pgsql'=>"sql-$Am"."database.html",'cockroach'=>"$Am-database",'mssql'=>"t-sql/statements/$Am-database-transact-sql",'oracle'=>"sqlrf/".strtoupper($Am)."-USER.html",]));$Jb=collations();$B=DB;if($_POST)$B=$J["name"];elseif(DB!="")$J["collation"]=db_collation(DB,$Jb);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$Ne){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$Ne,$A)&&$A[1]){$B=stripcslashes(idf_unescape("`$A[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($B,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($B).'</textarea><br>':'<input name="name" autofocus value="'.h($B).'" data-maxlength="64" autocapitalize="off">')."\n",($Jb?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($J["collation"])."' placeholder='(".lang(134).")'>".doc_link(['sql'=>"charset-charsets.html",'mariadb'=>"supported-character-sets-and-collations/",'mssql'=>"relational-databases/system-functions/sys-fn-helpcollations-transact-sql",]):"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(156)."'".confirm(lang(210,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(141))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["scheme"])){$J=$_POST;$f=(support("comment")&&$_GET["ns"]!=""?schema_comment($_GET["ns"]):"");if($_POST&&!$m){$_=preg_replace('~&ns=[^&]*~','',ME)."ns=";if($_POST["drop"])query_redirect("DROP SCHEMA ".idf_escape($_GET["ns"]),$_,lang(227));else{$B=trim($J["name"]);$_
.=url_escape($B);$di=(support("comment")?$J["comment"]:$f);$H=true;$wh=lang(228);if($_GET["ns"]==""){$H=queries("CREATE SCHEMA ".idf_escape($B));$wh=lang(229);}elseif($_GET["ns"]!=$B)$H=queries("ALTER SCHEMA ".idf_escape($_GET["ns"])." RENAME TO ".idf_escape($B));elseif($di===$f)redirect($_);if($H&&$di!==$f)$H=set_schema_comment($B,$di);queries_redirect($_,$wh,$H);}}$Am=($_GET["ns"]!=""?"alter":"create");page_header($_GET["ns"]!=""?lang(83):lang(84),$m,[],"",false,doc_link(['pgsql'=>"sql-$Am"."schema.html",'cockroach'=>"$Am-schema",'mssql'=>"t-sql/statements/create-schema-transact-sql",]));if(!$J){$J["name"]=$_GET["ns"];$J["comment"]=$f;}echo'
<form method="post">
<p><input name="name" autofocus value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'',lang(24),'\'>
';if($_GET["ns"]!="")echo"<input type='submit' name='drop' value='".lang(156)."'".confirm(lang(210,$_GET["ns"])).">\n";echo(support("comment")?"<p>".lang(66).": ".adminer()->commentInput('SCHEMA'," name='comment'",$J["comment"])."\n":""),input_token(),'</form>
';}elseif(isset($_GET["call"])){$ca=($_GET["name"]?:$_GET["call"]);$ml=(isset($_GET["callf"])?"FUNCTION":"PROCEDURE");$hl=routine($_GET["call"],$ml);$kg=(idx($hl["returns"],"type")=="trigger");page_header(($kg?lang(170):lang(230)).": ".h($ca),$m,"#routines","",!$hl,(isset($_GET["callf"])?"":doc_link(['sql'=>"call.html",'pgsql'=>"sql-call.html",'cockroach'=>"call",'mssql'=>"t-sql/language-elements/execute-transact-sql",])));$Ef=[];$oj=[];foreach($hl["fields"]as$s=>$n){if(substr($n["inout"],-3)=="OUT"&&JUSH=='sql')$oj[$s]="@".idf_escape($n["field"])." AS ".idf_escape($n["field"]);if(!$n["inout"]||preg_match('~^(IN|OUTPUT)~',$n["inout"]))$Ef[]=$s;}if(!$m&&$_POST){$jb=[];foreach($hl["fields"]as$x=>$n){$X="";if(in_array($x,$Ef)){$X=process_input($n);if($X===false)$X="''";if(isset($oj[$x]))connection()->query("SET @".idf_escape($n["field"])." = $X");}if(isset($oj[$x]))$jb[]="@".idf_escape($n["field"]);elseif(in_array($x,$Ef))$jb[]=$X;}$Fa=implode(", ",$jb);$G=(isset($_GET["callf"])||JUSH!="mssql"?(isset($_GET["callf"])?"SELECT ":"CALL ").(idx($hl["returns"],"type")=="record"?"* FROM ":"").table($ca)."($Fa)":"EXEC ".table($ca).($Fa!=""?" $Fa":""));$P=microtime(true);$H=connection()->multi_query($G);$ta=connection()->affected_rows;echo
adminer()->selectQuery($G,$P,!$H);if(!$H)echo"<p class='error'>".adminer()->error()."\n";else{$h=connect();if($h)$h->select_db(DB);do{$H=connection()->store_result();if(is_object($H))print_select_result($H,$h);elseif(connection()->error)echo"<p class='error'>".adminer()->error()."\n";else
echo"<p class='message'>".lang(231,$ta)." <span class='time'>".@date("H:i:s")."</span>\n";}while(connection()->next_result());if($oj)print_select_result(connection()->query("SELECT ".implode(", ",$oj)));}}if($kg){$Qn=driver()->routineTriggers($_GET["call"]);if($Qn){echo"<table>\n";foreach($Qn
as$s=>$J){$t="trigger-$s";$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($J["ns"]),ME);echo"<tr><th id='$t'>".h($J["trigger"])."<td><a href='".h($_."table=".url_escape($J["table"])."#triggers")."'>".($J["ns"]!=$_GET["ns"]?"<b>".h($J["ns"])."</b>.":"").h($J["table"])."</a>"."<td class='hover'><a href='".h($_."trigger=".url_escape($J["table"])."&name=".url_escape($J["trigger"]))."'"." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166)."</a>\n";}echo"</table>\n";}}else{echo'<form method="post">
';if($Ef){echo"<table class='layout'>\n";foreach($Ef
as$x){$n=$hl["fields"][$x];$B=$n["field"];echo"<tr><th id='label-field-$x'>".adminer()->fieldName($n);$Y=idx($_POST["fields"],$B);$r=idx($_POST["function"],$B,"");if($Y!=""){if($n["type"]=="set")$Y=implode(",",$Y);}$l=$n["default"];if(!$_POST&&$l!=""){$lb='(:::?[\w ]+)?';if(preg_match("~^N?('(?:[^'\\\\]|'')*')$lb\$~",$l,$A))$Y=idf_unescape($A[1]);elseif(preg_match("~^([-+]?[\\d.]+)$lb\$~",$l,$A))$Y=$A[1];elseif(preg_match("~^NULL$lb\$~i",$l))$r="NULL";else{$Y=$l;$r="SQL";}}input($n,$Y,$r,false,false,"label-field-$x");echo"\n";}echo"</table>\n";}echo'<p>
<input type=\'submit\' value=\'',lang(230),'\'>
',input_token(),'</form>
';}echo'
',adminer()->commentValue($ml,$hl['comment']);}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$B=$_GET["name"];$J=$_POST;if($_POST&&!$m&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$J["source"]=array_filter($J["source"],'strlen');ksort($J["source"]);$in=[];foreach($J["source"]as$x=>$X)$in[$x]=$J["target"][$x];$J["target"]=$in;}$Ya=false;if(JUSH=="sqlite")$H=recreate_table($a,$a,[],[],[" $B"=>($J["drop"]?"":" ".format_foreign_key($J))]);else{$Zb=$J["constraint"];$b="ALTER TABLE ".table($a);$gd="$b DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($B?:'');if($J["drop"])$H=queries($gd);else{$ma=" ADD".format_foreign_key($J,$Zb);if($B=="")$H=queries($b.$ma);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Zb!=$B))$H=queries("$gd,$ma");else{$Ya=support("transaction_ddl")&&driver()->begin();$H=($Ya||idx(foreign_keys($a),$B)?queries($gd):true)&&queries($b.$ma)&&(!$Ya||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($J["drop"]?lang(232):($B!=""?lang(233):lang(234))),$H);if($Ya)driver()->rollback();if(!$J["drop"])$m=lang(235);}$qi=false;if(!$_POST&&$B!=""){$ye=foreign_keys($a);$J=idx($ye,$B,[]);$qi=!$J;}$Vh=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$Yh="^".str_replace('\{columns\}','.*',preg_quote($Vh))."$";page_header(($B!=""?lang(236):lang(167)),$m,["table"=>$a],h($B!=""?$B:$a),$qi,doc_link(['sql'=>"innodb-foreign-key-constraints.html",'mariadb'=>"foreign-keys/",'pgsql'=>"sql-createtable.html#SQL-CREATETABLE-PARMS-REFERENCES",'cockroach'=>"foreign-key",'mssql'=>"t-sql/statements/create-table-transact-sql",'oracle'=>"sqlrf/constraint.html",]));if($_POST){ksort($J["source"]);if($_POST["change"]||$_POST["change-js"])$J["target"]=[];else$J["source"][]="";}elseif($B!=""){$J["source"][]="";$J["constraint"]=$B;}else{$J["table"]=$a;$J["source"]=[""];$J["constraint"]=str_replace("{columns}","",$Vh);}echo'
<form method="post">
';$lm=array_keys(fields($a));if($J["db"]!="")connection()->select_db($J["db"]);$jj=null;if($J["ns"]!=""){$jj=get_schema();set_schema($J["ns"]);}$Kk=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$in=array_keys(fields(in_array($J["table"],$Kk)?$J["table"]:reset($Kk)));$c=on('change','foreignChange');echo"<p><label>".lang(237).": ".html_select("table",$Kk,$J["table"],$c)."</label>\n";if(support("scheme")){$ri=($J["ns"]!=""?$J["ns"]:$_GET["ns"]);$tl=array_filter(adminer()->schemas(),function($L)use($ri){return!driver()->isSystem(DB,$L)||$L==$ri||$L==$_GET["ns"];});echo"<label>".lang(16).": ".html_select("ns",$tl,$ri,$c)."</label>";if($jj!==null)set_schema($jj);}elseif(JUSH!="sqlite"){$Fl=($J["db"]!=""?$J["db"]:DB);$Bc=[];foreach(adminer()->databases()as$k){if(!driver()->isSystem($k)||$k==$Fl||$k==DB)$Bc[]=$k;}echo"<label>".lang(98).": ".html_select("db",$Bc,$Fl,$c)."</label>";}if($J["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(238),'\'></noscript>
<table',on('change','foreignName',$Yh,$Vh),'>
<thead><tr><th id="label-source">',lang(164),'<th id="label-target">',lang(165),'<tbody>
';$ng=0;foreach($J["source"]as$x=>$X){echo"<tr>","<td>".html_select("source[".(+$x)."]",[-1=>""]+$lm,$X,($ng==count($J["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$x)."]",$in,idx($J["target"],$x),"","label-target");$ng++;}echo'</table>
<p>
<label>',lang(136),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$J["on_delete"]),'</label>
<label>',lang(135),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$J["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$J["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(239),'\'></noscript>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$B)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(140),$J["constraint"]!=$B&&!preg_match("($Yh)",$J["constraint"]));echo"<label>".lang(220).": <input name='constraint' value='".h($J["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$J=$_POST;$kj="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$kj=strtoupper($Q["Engine"]);}if($_POST&&!$m){$B=trim($J["name"]);$Ha=" AS\n$J[select]";$Yg=ME."table=".url_escape($B);$wh=lang(240);$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$B&&JUSH!="sqlite"&&$V=="VIEW"&&$kj=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($B).$Ha,$Yg,$wh);else{$mn="adminer_".uniqid();drop_create("DROP $kj ".table($a),"CREATE $V ".table($B).$Ha,"DROP $V ".table($B),"CREATE $V ".table($mn).$Ha,"DROP $V ".table($mn),($_POST["drop"]?substr(ME,0,-1):$Yg),lang(241),$wh,lang(242),$a,$B);}}$qi=false;if(!$_POST&&$a!=""){$J=view($a);$qi=!$J["select"];$J["name"]=$a;$J["materialized"]=($kj!="VIEW");if(!$m)$m=adminer()->error();}page_header(($a!=""?lang(59):lang(93)),$m,["table"=>$a],h($a),$qi,doc_link(['sql'=>"create-view.html",'pgsql'=>"sql-createview.html",'cockroach'=>"create-view",'mssql'=>"t-sql/statements/create-view-transact-sql",'sqlite'=>"lang_createview.html",'oracle'=>"sqlrf/CREATE-VIEW.html",]));echo'
<form method="post">
<p>',lang(220),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$J["materialized"],lang(158)):""),'<p>';textarea("select",$J["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["event"])){$aa=$_GET["event"];$ag=["YEAR","QUARTER","MONTH","DAY","HOUR","MINUTE","WEEK","SECOND","YEAR_MONTH","DAY_HOUR","DAY_MINUTE","DAY_SECOND","HOUR_MINUTE","HOUR_SECOND","MINUTE_SECOND"];$Cm=["ENABLED"=>"ENABLE","DISABLED"=>"DISABLE","SLAVESIDE_DISABLED"=>"DISABLE ON SLAVE"];$J=$_POST;if($_POST&&!$m){if($_POST["drop"])query_redirect("DROP EVENT ".idf_escape($aa),substr(ME,0,-1),lang(243));elseif(in_array($J["INTERVAL_FIELD"],$ag)&&isset($Cm[$J["STATUS"]])){$rl="\nON SCHEDULE ".($J["INTERVAL_VALUE"]?"EVERY ".q($J["INTERVAL_VALUE"])." $J[INTERVAL_FIELD]".($J["STARTS"]?" STARTS ".q($J["STARTS"]):"").($J["ENDS"]?" ENDS ".q($J["ENDS"]):""):"AT ".q($J["STARTS"]))." ON COMPLETION".($J["ON_COMPLETION"]?"":" NOT")." PRESERVE";queries_redirect(substr(ME,0,-1),($aa!=""?lang(244):lang(245)),queries(($aa!=""?"ALTER EVENT ".idf_escape($aa).$rl.($aa!=$J["EVENT_NAME"]?"\nRENAME TO ".idf_escape($J["EVENT_NAME"]):""):"CREATE EVENT ".idf_escape($J["EVENT_NAME"]).$rl)."\n".$Cm[$J["STATUS"]]." COMMENT ".q($J["EVENT_COMMENT"]).rtrim(" DO\n$J[EVENT_DEFINITION]",";").";"));}}$qi=false;if(!$J&&$aa!=""){$K=get_rows("SELECT * FROM information_schema.EVENTS WHERE EVENT_SCHEMA = ".q(DB)." AND EVENT_NAME = ".q($aa));$qi=!$K;$J=reset($K);}page_header(($aa!=""?lang(246).": ".h($aa):lang(247)),$m,"#events","",$qi,doc_link(['sql'=>"create-event.html"]));echo'
<form method="post">
<table class="layout">
<tr><th>',lang(220),'<td><input name="EVENT_NAME" value="',h($J["EVENT_NAME"]),'" data-maxlength="64" autocapitalize="off">
<tr><th title="datetime">',lang(248),'<td><input name="STARTS" value="',h("$J[EXECUTE_AT]$J[STARTS]"),'">
<tr><th title="datetime">',lang(249),'<td><input name="ENDS" value="',h($J["ENDS"]),'">
<tr><th>',lang(250),'<td><input type="number" name="INTERVAL_VALUE" value="',h($J["INTERVAL_VALUE"]),'" class="size"> ',html_select("INTERVAL_FIELD",$ag,$J["INTERVAL_FIELD"]),'<tr><th>',lang(97),'<td>',html_select("STATUS",$Cm,$J["STATUS"]),'<tr><th>',lang(66),'<td><input name="EVENT_COMMENT" value="',h($J["EVENT_COMMENT"]),'" data-maxlength="64">
<tr><th><td>',checkbox("ON_COMPLETION","PRESERVE",$J["ON_COMPLETION"]=="PRESERVE",lang(251)),'</table>
<p>';textarea("EVENT_DEFINITION",$J["EVENT_DEFINITION"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($aa!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$aa)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["procedure"])){$ca=($_GET["name"]?:$_GET["procedure"]);$hl=(isset($_GET["function"])?"FUNCTION":"PROCEDURE");$J=$_POST;$J["fields"]=(array)$J["fields"];if($_POST&&!process_fields($J["fields"])&&!$m){foreach($J["fields"]as$x=>$n){if($n["field"]=="")unset($J["fields"][$x]);}$Ii=routine($_GET["procedure"],$hl);$Gi=($Ii?routine_id($ca,$Ii):"");$fi=routine_id($J["name"],$J);$i=create_routine($hl,$J);$Yg=substr(ME,0,-1);$wh=lang(252);$o=$J["fields"];ksort($o);$o=array_values($o);$Tk=false;if(JUSH=="pgsql"&&$Ii){foreach($Ii["fields"]as$s=>$n){if($n["default"]!=""&&$o[$s]["default"]==""){$Tk=true;break;}}}if(!$_POST["drop"]&&$Gi==$fi&&!$Tk&&connection()->flavor!="mysql")queries_redirect($Yg,$wh,queries(substr_replace($i,(JUSH=="mssql"?' OR ALTER':' OR REPLACE'),6,0)));else{$mn="adminer_".uniqid();drop_create("DROP $hl $Gi",$i,"DROP $hl $fi",create_routine($hl,["name"=>$mn]+$J),"DROP $hl ".routine_id($mn,$J),$Yg,lang(253),$wh,lang(254),$ca,$J["name"]);}}$qi=false;if(!$_POST&&$ca!=""){$J=routine($_GET["procedure"],$hl);$qi=!$J;$J["name"]=$ca;}$kl=strtolower($hl);page_header(($ca!=""?(isset($_GET["function"])?lang(171):lang(255)).": ".h($ca):(isset($_GET["function"])?lang(256):lang(257))),$m,"#routines","",$qi,doc_link(['sql'=>"create-procedure.html",'mariadb'=>"create-$kl/",'pgsql'=>"sql-create$kl.html",'cockroach'=>"create-$kl",'mssql'=>"t-sql/statements/create-$kl-transact-sql",]));if(!$_POST&&$ca=="")$J["language"]="sql";$Jb=(JUSH=="sql"?flat_collations():[]);$il=routine_languages();echo($Jb?"<datalist id='collations'>".optionlist($Jb)."</datalist>":""),'
<form method="post" id="form">
<p>',lang(220),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off">
',($il?"<label>".lang(30).": ".html_select("language",array_keys($il),$J["language"],on('change','routineLanguage',$il))."</label>\n":""),'<input type=\'submit\' value=\'',lang(24),'\'>
<div class="scrollable">
<table id="edit-fields" class="nowrap">
';edit_fields($J["fields"],$Jb,$hl);if(isset($_GET["function"])){echo"<tr><td>".lang(258);edit_type("returns",(array)$J["returns"],$Jb,[],(JUSH=="pgsql"?["void","trigger"]:[]));}echo'</table>
',script("editFields();"),'</div>
<p>';textarea("definition",$J["definition"],20,80,($il[$J["language"]]?:JUSH));echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ca!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$ca)),'>
';$ll=routine_options($hl);if($ll){$Yi=false;foreach($ll
as$x=>$Eo){$l=($Eo?reset($Eo):"");$J["options"][$x]=idx($J["options"],$x,$l);if($J["options"][$x]!=$l)$Yi=true;}print_fieldset("options",lang(140),$Yi);echo"<table class='layout'>\n";foreach($ll
as$x=>$Eo){$yg="label-option-$x";$vn=str_replace("_"," ",$x);$M=[];foreach($Eo
as$Y)$M[$Y]=(strpos($Y,"$vn ")===0?substr($Y,strlen($vn)+1):$Y);echo"<tr><th id='$yg'>$vn<td>".($M?html_select("options[$x]",$M,$J["options"][$x],"",$yg):"<input name='options[$x]' value='".h($J["options"][$x])."' aria-labelledby='$yg' autocapitalize='off'>")."\n";}echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["sequence"])){$ea=$_GET["sequence"];$J=$_POST;if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);if($_POST["drop"])query_redirect("DROP SEQUENCE ".idf_escape($ea),$_,lang(259));elseif($ea=="")query_redirect("CREATE SEQUENCE ".idf_escape($B),$_,lang(260));elseif($ea!=$B)query_redirect("ALTER SEQUENCE ".idf_escape($ea)." RENAME TO ".idf_escape($B),$_,lang(261));else
redirect($_);}$qi=(!$_POST&&$ea!=""&&!get_val("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." AND relname = ".q($ea)));page_header(($ea!=""?lang(262).": ".h($ea):lang(263)),$m,"#sequences","",$qi,doc_link(['pgsql'=>"sql-createsequence.html",'cockroach'=>"create-sequence",]));if(!$J)$J["name"]=$ea;echo'
<form method="post">
<p><input name="name" value="',h($J["name"]),'" autocapitalize="off">
<input type=\'submit\' value=\'',lang(24),'\'>
';if($ea!="")echo"<input type='submit' name='drop' value='".lang(156)."'".confirm(lang(210,$ea)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["type"])){function
enum_values($Ic){$Y="'(?:[^']|'')*'";if(!preg_match('~^AS\s+ENUM\s*\(\s*('.$Y.'(?:\s*,\s*'.$Y.')*)\s*\)$~i',$Ic,$A))return
null;preg_match_all('~'.$Y.'~',$A[1],$eh);return$eh[0];}function
add_enum_values($V,$Ei,$ci){$Ki=enum_values($Ei);$ki=enum_values($ci);if($Ki===null||$ki===null)return
null;$I=[];$s=0;foreach($ki
as$Y){if($Y===idx($Ki,$s))$s++;else$I[]="ALTER TYPE ".idf_escape($V)." ADD VALUE $Y".($s<count($Ki)?" BEFORE ".$Ki[$s]:"");}return($s==count($Ki)?$I:null);}$fa=$_GET["type"];$J=$_POST;$Un=($fa!=""?array_search($fa,types(true)):0);$V=($Un?type_definition(+$Un):[]);$wi=($V["kind"]=='d'?"DOMAIN":"TYPE");if($_POST&&!$m){$_=substr(ME,0,-1);$B=trim($J["name"]);$Ha=trim(str_replace("\r","",$J["as"]));$hi=(preg_match('~^AS\s+(?!ENUM\b|RANGE\b|\()~i',$Ha)?"DOMAIN":"TYPE");$wh=lang(264);$b=(!$_POST["drop"]&&$fa!=""&&$hi==$wi?($Ha==$V["definition"]?[]:add_enum_values($fa,$V["definition"],$Ha)):null);if($b!==null){if($fa!=$B)$b[]="ALTER $wi ".idf_escape($fa)." RENAME TO ".idf_escape($B);if(!$b)redirect($_);$Zd=false;foreach($b
as$G){if(!queries($G)){$Zd=true;break;}}queries_redirect($_,$wh,!$Zd);}else{$mn="adminer_".uniqid();drop_create("DROP $wi ".idf_escape($fa),"CREATE $hi ".idf_escape($B)." $Ha","DROP $hi ".idf_escape($B),"CREATE $hi ".idf_escape($mn)." $Ha","DROP $hi ".idf_escape($mn),$_,lang(265),$wh,lang(266),$fa,$B);}}page_header(($fa!=""?lang(267).": ".h($fa):lang(268)),$m,"#user-types","",($Un===false),doc_link(['pgsql'=>"sql-createtype.html",'cockroach'=>"create-type",]));if(!$J){$J["name"]=$fa;$J["as"]=($fa!=""?$V["definition"]:"AS ");}echo'
<form method="post">
<p>
',lang(220).": <input name='name' value='".h($J['name'])."' autocapitalize='off'>\n";textarea("as",$J["as"]);echo"<p><input type='submit' value='".lang(24)."'>\n";if($fa!="")echo"<input type='submit' name='drop' value='".lang(156)."'".confirm(lang(210,$fa)).">\n";echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$B="$_GET[name]";$J=$_POST;if($J&&!$m){$Yg=ME."table=".url_escape($a);$zh=lang(269);$xh=lang(270);$yh=lang(271);if(JUSH=="sqlite"&&!(min_version(3.53)&&($B==""||idx(driver()->checkConstraints($a),$B)!=$B))){$ma=($J["drop"]?"":($J["name"]!=""?"CONSTRAINT ".idf_escape($J["name"])." ":"")."CHECK ($J[clause])");queries_redirect($Yg,($J["drop"]?$zh:($B!=""?$xh:$yh)),recreate_table($a,$a,[],[],[],"",[],"$B",$ma));}else{$b="ALTER TABLE ".table($a);$tb=" CHECK ($J[clause])";$mn="adminer_".uniqid();drop_create("$b DROP CONSTRAINT ".idf_escape($B),"$b ADD".($J["name"]!=""?" CONSTRAINT ".idf_escape($J["name"]):"").$tb,"$b DROP CONSTRAINT ".idf_escape($J["name"]),"$b ADD CONSTRAINT ".idf_escape($mn).$tb,"$b DROP CONSTRAINT ".idf_escape($mn),$Yg,$zh,$xh,$yh,$B,$J["name"]);}}$qi=false;if(!$J){$xb=driver()->checkConstraints($a);$qi=($B!=""&&!$xb[$B]);$J=["name"=>($B==""?object_name("CHECK",$a,[]):($xb[$B]!=$B?$B:"")),"clause"=>$xb[$B]];}page_header(($B!=""?lang(272):lang(169)),$m,["table"=>$a],h($B!=""?$B:$a),$qi,doc_link(['sql'=>"create-table-check-constraints.html",'mariadb'=>"constraint/",'pgsql'=>"ddl-constraints.html#DDL-CONSTRAINTS-CHECK-CONSTRAINTS",'cockroach'=>"check",'mssql'=>"relational-databases/tables/create-check-constraints",'sqlite'=>"lang_createtable.html#check_constraints",]));echo'
<form method="post">
<p><label>',lang(220),': <input name="name" value="',h($J["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$J["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$B="$_GET[name]";$Pn=trigger_options();$J=trigger($B,$a);$qi=($B!=""&&!$J);$Vh=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$J+=["Trigger"=>strtr($Vh,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$m&&in_array($_POST["Timing"],$Pn["Timing"])&&in_array($_POST["Event"],$Pn["Event"])&&in_array($_POST["Type"],$Pn["Type"])){$Li=" ON ".table($a);$gd="DROP TRIGGER ".idf_escape($B).(JUSH=="pgsql"?$Li:"");$Yg=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($gd,$Yg,lang(273));else{if($B!="")queries($gd);queries_redirect($Yg,($B!=""?lang(274):lang(275)),queries(create_trigger($Li,$_POST)));if($B!="")queries(create_trigger($Li,$J+["Type"=>reset($Pn["Type"])]));}}$J=$_POST;}page_header(($B!=""?lang(276):lang(172)),$m,["table"=>$a],h($B!=""?$B:$a),$qi,doc_link(['sql'=>"create-trigger.html",'pgsql'=>"sql-createtrigger.html",'cockroach'=>"create-trigger",'mssql'=>"t-sql/statements/create-trigger-transact-sql",'sqlite'=>"lang_createtrigger.html",'oracle'=>"lnpls/CREATE-TRIGGER-statement.html",]));$Yh=strtr(preg_quote($Vh),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$Nn=on('change','triggerChange',"^$Yh$",$Vh);$zi=on('input','triggerChange',"^$Yh$",$Vh);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(277),'<td>',html_select("Timing",$Pn["Timing"],$J["Timing"],$Nn),'<tr><th>',lang(278),'<td>',html_select("Event",$Pn["Event"],$J["Event"],$Nn),(in_array("UPDATE OF",$Pn["Event"])?" <input name='Of' value='".h($J["Of"])."' class='hidden'$zi>":""),'<tr><th>',lang(65),'<td>',html_select("Type",$Pn["Type"],$J["Type"],$Nn),'<tr><th>',lang(220),'<td><input name="Trigger" value="',h($J["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$J["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["user"])){function
grant($Ne,array$pk,$e,$Li){if(!$pk)return
true;if($pk==["ALL PRIVILEGES","GRANT OPTION"])return($Ne=="GRANT"?queries("$Ne ALL PRIVILEGES$Li WITH GRANT OPTION"):queries("$Ne ALL PRIVILEGES$Li")&&queries("$Ne GRANT OPTION$Li"));return
queries("$Ne ".preg_replace('~(GRANT OPTION)\([^)]*\)~','\1',implode("$e, ",$pk).$e).$Li);}function
queries_password($ze,$vo,$Jj){remember_query(sprintf($ze,$vo,"<password>"));return
connection()->query(sprintf($ze,$vo,q($Jj)));}$ga=$_GET["user"];$pk=[""=>["All privileges"=>""]];foreach(get_rows("SHOW PRIVILEGES")as$J){foreach(explode(",",($J["Privilege"]=="Grant option"?"":$J["Context"]))as$ec)$pk[$ec=="File access on server"?"Server Admin":$ec][$J["Privilege"]]=$J["Comment"];}unset($pk["Server Admin"]["Usage"]);foreach($pk["Tables"]as$x=>$X)unset($pk["Databases"][$x]);$ei=[];if($_POST){foreach($_POST["objects"]as$x=>$X)$ei[$X]=(array)$ei[$X]+idx($_POST["grants"],$x,[]);}$Oe=[];$H=(isset($_GET["host"])?connection()->query("SHOW GRANTS FOR ".q($ga)."@".q($_GET["host"])):null);$qi=(isset($_GET["host"])&&!$H);if($H){while($J=$H->fetch_row()){if(preg_match('~GRANT (.*) ON (.*) TO ~',$J[0],$A)&&preg_match_all('~ *([^(,]*[^ ,(])( *\([^)]+\))?~',$A[1],$eh,PREG_SET_ORDER)){foreach($eh
as$X){if($X[1]!="USAGE")$Oe["$A[2]$X[2]"][$X[1]]=true;if(preg_match('~ WITH GRANT OPTION~',$J[0]))$Oe["$A[2]$X[2]"]["GRANT OPTION"]=true;}}}}if($_POST&&!$m){$Ji=(isset($_GET["host"])?q($ga)."@".q($_GET["host"]):"''");if($_POST["drop"])query_redirect("DROP USER $Ji",ME."privileges=",lang(279));else{$ji=q($_POST["user"])."@".q($_POST["host"]);$Jj=$_POST["pass"];$nc=false;$H=true;if($Ji!=$ji){$nc=queries_password("CREATE USER %s IDENTIFIED BY ".($_POST["hashed"]?"PASSWORD %s":"%s"),$ji,$Jj);$H=$nc;}elseif($Jj!="")$H=queries_password("SET PASSWORD FOR %s = ".(min_version(8,99)||$_POST["hashed"]?"%s":"PASSWORD(%s)"),$ji,$Jj);if($H){$dl=[];foreach($ei
as$wi=>$Ne){if(isset($_GET["grant"]))$Ne=array_filter($Ne);$Ne=array_keys($Ne);if(isset($_GET["grant"]))$dl=array_diff(array_keys(array_filter($ei[$wi],'strlen')),$Ne);elseif($Ji==$ji){$Fi=array_keys((array)$Oe[$wi]);$dl=array_diff($Fi,$Ne);$Ne=array_diff($Ne,$Fi);unset($Oe[$wi]);}if(preg_match('~^(.+)\s*(\(.*\))?$~U',$wi,$A)&&(!grant("REVOKE",$dl,$A[2]," ON $A[1] FROM $ji")||!grant("GRANT",$Ne,$A[2]," ON $A[1] TO $ji"))){$H=false;break;}}}if($H&&isset($_GET["host"])){if($Ji!=$ji)queries("DROP USER $Ji");elseif(!isset($_GET["grant"])){foreach($Oe
as$wi=>$dl){if(preg_match('~^(.+)(\(.*\))?$~U',$wi,$A))grant("REVOKE",array_keys($dl),$A[2]," ON $A[1] FROM $ji");}}}if($H&&!Queries::$queries)redirect(ME."privileges=");queries_redirect(ME."privileges=",(isset($_GET["host"])?lang(280):lang(281)),$H);if($nc)connection()->query("DROP USER $ji");}}page_header((isset($_GET["host"])?lang(50).": ".h("$ga@$_GET[host]"):lang(180)),$m,["privileges"=>['',lang(86)]],"",$qi,doc_link(['sql'=>"grant.html",'mariadb'=>"grant"]));$J=$_POST;if($J)$Oe=$ei;else{$J=$_GET+["host"=>get_val("SELECT SUBSTRING_INDEX(CURRENT_USER, '@', -1)")];$Oe[(DB==""||$Oe?"":idf_escape(addcslashes(DB,"%_\\"))).".*"]=[];}echo'<form method="post">
<table class="layout">
<tr><th>',lang(48),'<td><input name="host" data-maxlength="60" value="',h($J["host"]),'" autocapitalize="off">
<tr><th>',lang(50),'<td><input name="user" data-maxlength="80" value="',h($J["user"]),'" autocapitalize="off">
<tr><th>',lang(51),'<td><input name="pass" id="pass" value="',h($J["pass"]),'" autocomplete="new-password">
',($J["hashed"]?"":script("typePassword(qs('#pass'));")),(min_version(8,99)?"":checkbox("hashed",1,$J["hashed"],lang(282),on('click','hashedClick'))),'</table>

',"<table class='odds'>\n","<thead><tr><th colspan='2'>".lang(86);$s=0;foreach($Oe
as$wi=>$Ne){echo'<th>'.($wi!="*.*"?"<input name='objects[$s]' value='".h($wi)."' size='10' autocapitalize='off'>":input_hidden("objects[$s]","*.*")."*.*");$s++;}echo"<tbody>\n";foreach([""=>"","Server Admin"=>lang(48),"Databases"=>lang(17),"Tables"=>lang(160),"Procedures"=>lang(283),]as$ec=>$Mc){foreach((array)$pk[$ec]as$ok=>$f){echo"<tr><td".($Mc?">$Mc<td":" colspan='2'").' lang="en" title="'.h($f).'">'.h($ok);$s=0;foreach($Oe
as$wi=>$Ne){$B="'grants[$s][".h(strtoupper($ok))."]'";$Y=$Ne[strtoupper($ok)];if($ec=="Server Admin"&&$wi!=(isset($Oe["*.*"])?"*.*":".*"))echo"<td>";elseif(isset($_GET["grant"]))echo"<td><select name=$B><option><option value='1'".($Y?" selected":"").">".lang(284)."<option value='0'".($Y=="0"?" selected":"").">".lang(285)."</select>";else
echo"<td align='center'><label class='block'>","<input type='checkbox' name=$B value='1'".($Y?" checked":"").($ok=="All privileges"?" id='grants-$s-all'":($ok=="Grant option"?"":on('click','grantsClick',"grants-$s-all"))).">","</label>";$s++;}}}echo"</table>\n",'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(isset($_GET["host"]))echo'<input type=\'submit\' name=\'drop\' value=\'',lang(156),'\'',confirm(lang(210,"$ga@$_GET[host]")),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["processlist"])){if(support("kill")){if($_POST&&!$m){$vg=0;foreach((array)$_POST["kill"]as$X){if(adminer()->killProcess($X))$vg++;}queries_redirect(ME."processlist=",lang(286,$vg),$vg||!$_POST["kill"]);}}page_header(lang(95),$m);echo'
<form method="post">
<div class="scrollable">
<table class="nowrap checkable odds"',on('click','tableClick').on('dblclick','tableClick'),'>
';$s=-1;foreach(adminer()->processList()as$s=>$J){if(!$s){echo"<thead><tr lang='en'>".(support("kill")?"<td class='hover'>":"");foreach($J
as$x=>$X)echo"<th>$x".doc_link(['sql'=>"show-processlist.html#processlist_".strtolower($x),'pgsql'=>"monitoring-stats.html#PG-STAT-ACTIVITY-VIEW",'oracle'=>"refrn/V-SESSION.html",]);echo"<tbody>\n";}$xf=(JUSH=="sql"?"Id":"pid");echo"<tr>".(support("kill")?"<td class='hover'>".checkbox("kill[]",$J[$xf],0,"","","","process-$s"):"");foreach($J
as$x=>$X)echo"<td".($x==$xf?" id='process-$s'":"").">".($X!=""&&((JUSH=="sql"&&$x=="Info"&&preg_match("~Query|Killed~",$J["Command"]))||(JUSH=="pgsql"&&$x=="query")||(JUSH=="oracle"&&$x=="sql_text"))?"<code class='sql jush-".JUSH."' data-full='".h($X)."'>".shorten_utf8($X,100,"</code>").' <a href="'.h(($J["db"]!=""?preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($J["db"])."&":ME)."sql=".url_escape($X)).'">'.lang(287).'</a>'.' '.copy_icon():h($X));echo"\n";}echo'</table>
</div>
<p>
',script("copyCode(qsl('table'));");if(support("kill"))echo
format_number($s+1)."/".lang(288,max_connections()),"<p><input type='submit' value='".lang(289)."'>\n";echo
input_token(),'</form>
',script("tableCheck();");}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$w=indexes($a);$o=fields($a);$ye=column_foreign_keys($a);$Di=$T["Oid"];$fl=[];$e=[];$xl=[];$aj=[];$qn=null;foreach($o
as$x=>$n){$B=adminer()->fieldName($n);$Xh=html_entity_decode(strip_tags($B),ENT_QUOTES);if(isset($n["privileges"]["select"])&&$B!=""){$e[$x]=$Xh;if(is_shortable($n))$qn=adminer()->selectLengthProcess();}if(isset($n["privileges"]["where"])&&$B!="")$xl[$x]=$Xh;if(isset($n["privileges"]["order"])&&$B!="")$aj[$x]=$Xh;$fl+=$n["privileges"];}list($M,$Qe)=adminer()->selectColumnsProcess($e,$w);$M=array_unique($M);$Qe=array_unique($Qe);$hg=count($Qe)<count($M);$Z=adminer()->selectSearchProcess($o,$w,$T);$C=adminer()->selectOrderProcess($o,$w);if($hg){$C=array_values(array_filter($C,function($X)use($M){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$M);}));}$z=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$do=>$J){$Gb=bracket_escape(key($J),true);$Ha=convert_field($o[$Gb]);$M=[$Ha?:idf_escape($Gb)];$Z[]=where_check(bracket_escape($do,true),$o);$I=driver()->select($a,$M,$Z,$M);if($I)echo
first($I->fetch_row());}exit;}$kk=$go=[];foreach($w
as$v){if($v["type"]=="PRIMARY"){$kk=array_flip($v["columns"]);$go=($M?$kk:[]);foreach($go
as$x=>$X){if(in_array(idf_escape($x),$M))unset($go[$x]);}break;}}if($Di&&!$kk){$kk=$go=[$Di=>0];$w[]=["type"=>"PRIMARY","columns"=>[$Di]];}if($_POST&&!$m){$Qo=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$xb=[];foreach($_POST["check"]as$tb)$xb[]=where_check($tb,$o);$Qo[]="((".implode(") OR (",$xb)."))";}$So=$Qo;$Qo=($Qo?"\nWHERE ".implode(" AND ",$Qo):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$Dl=($M?:["*"]);$hc=convert_fields($e,$o,$M);if($hc)$Dl[]=substr($hc,2);$G="";if(is_array($_POST["check"])&&!$kk){$Ee=implode(", ",$Dl)."\nFROM ".table($a);$Se=($Qe&&$hg?"\nGROUP BY ".implode(", ",$Qe):"").($C?"\nORDER BY ".implode(", ",$C):"");$ao=[];foreach($_POST["check"]as$X)$ao[]="(SELECT".limit($Ee,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o).$Se,1).")";$G=implode(" UNION ALL ",$ao);}adminer()->dumpData($a,"table",$G,$Dl,$So,($hg?$Qe:[]),$C);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$ye)){if($_POST["save"]||$_POST["delete"]){$H=true;$ta=0;$Ya=false;$O=[];if(!$_POST["delete"]){foreach($o
as$B=>$X){$u=bracket_escape($B);if(isset($_POST["fields"][$u])||$_FILES["fields-$u"]){$X=process_input($o[$B]);if($X!==null&&($_POST["clone"]||$X!==false))$O[idf_escape($B)]=($X!==false?$X:idf_escape($B));}}}if($_POST["delete"]||$O){$G=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($O)).")\nSELECT ".implode(", ",$O)."\nFROM ".table($a):"");if($_POST["all"]||($kk&&is_array($_POST["check"]))||$hg){$H=($_POST["delete"]?driver()->delete($a,$Qo):($_POST["clone"]?queries("INSERT $G$Qo".driver()->insertReturning($a)):driver()->update($a,$O,$Qo)));$ta=connection()->affected_rows;if(is_object($H))$ta+=$H->num_rows;}else{$Ya=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$Po="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$o);$H=($_POST["delete"]?driver()->delete($a,$Po,1):($_POST["clone"]?queries("INSERT".limit1($a,$G,$Po)):driver()->update($a,$O,$Po,1)));if(!$H)break;$ta+=connection()->affected_rows;}if($Ya&&$H&&!driver()->commit())$H=false;}}$wh=lang(182,$ta);if($_POST["clone"]&&$H&&$ta==1){$Ig=last_id($H);if($Ig)$wh=lang(203," $Ig");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$wh,$H);if($Ya)driver()->rollback();if(!$_POST["delete"]){$ak=(array)$_POST["fields"];edit_form($a,array_intersect_key($o,$ak),$ak,!$_POST["clone"],$m);page_footer();exit;}}elseif(!$_POST["import"]){$H=true;$ta=0;$Ya=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$do=>$J){$O=[];foreach($J
as$x=>$X){$x=bracket_escape($x,true);$O[idf_escape($x)]=(preg_match('~char|text|string~',$o[$x]["type"])||$X!=""?adminer()->processInput($o[$x],$X):"NULL");}$H=driver()->update($a,$O," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($do,true),$o),($hg||$kk?0:1)," ");if(!$H)break;$ta+=connection()->affected_rows;}if($Ya)$H=$H&&driver()->commit();queries_redirect(remove_from_uri(),lang(182,$ta),$H);if($Ya)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$ie=get_file("csv_file",true);if(!is_string($ie))$m=upload_error($ie);elseif(!preg_match('~~u',$ie))$m=lang(290);else{$Kb=array_keys($o);$Jl=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$rc=parse_csv($ie,$Jl);$ta=count($rc);driver()->begin();$K=[];foreach($rc
as$x=>$Eo){if(!$x&&(driver()->primary!=""||!array_diff($Eo,$Kb))){$Kb=$Eo;$ta--;}else{$O=[];foreach($Eo
as$s=>$Gb){$n=idx($o,$Kb[$s],["null"=>true]);$O[idf_escape($Kb[$s])]=($Gb==""&&$n["null"]?"NULL":q(csv_value($Gb)));}$K[]=$O;}}$H=(!$K||driver()->insertUpdate($a,$K,$kk));if($H)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(291,$ta),$H);driver()->rollback();}}}}$Wm=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(69).": $Wm",$m,[],"",(!$o&&support("table")),($o?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$O=null;if(isset($fl["insert"])||!support("table")){$O="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$A)?$A[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$O
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$O);if(!$e&&support("table"))echo"<p class='error'>".lang(292)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($M,$e);adminer()->selectSearchPrint($Z,$xl,$w,$T);adminer()->selectOrderPrint($C,$aj,$w);adminer()->selectLimitPrint($z);if($qn!==null)adminer()->selectLengthPrint($qn);adminer()->selectActionPrint($w);$qm=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$qm[]=$X["val"];}$vm=($qm&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$qm]),$_SESSION["token"]):"");echo($vm?input_hidden("sql_sig",$vm):""),"</form>\n";if($vm&&$_GET["sql_sig"]!==$vm){echo"<p class='error'>".lang(129).' '.lang(130)."\n";page_footer();exit;}$D=$_GET["page"];$Ae=null;if($D=="last"){$Ae=get_val(count_rows($a,$Z,$hg,$Qe));$D=floor(max(0,intval($Ae)-1)/$z);}$Cl=$M;$Re=$Qe;if(!$Cl){$Cl[]="*";$hc=convert_fields($e,$o,$M);if($hc)$Cl[]=substr($hc,2);}foreach($M
as$x=>$X){$n=$o[idf_unescape($X)];if($n&&($Ha=convert_field($n)))$Cl[$x]="$Ha AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$x=>$X){if(isset($Cl[$x])&&$X["fun"])$Cl[$x].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$hg&&$go){foreach($go
as$x=>$X){$Cl[]=idf_escape($x);if($Re)$Re[]=idf_escape($x);}}$H=driver()->select($a,$Cl,$Z,$Re,$C,$z,$D,true);if(!is_object($H))echo"<p class='error'>".(adminer()->error()?:lang(33))."\n";else{$vd=[];$K=[];while($J=$H->fetch_assoc()){if($D&&JUSH=="oracle")unset($J["RNUM"]);$K[]=$J;}$ef=($z&&(support("cursor")?$_GET["next"]!="":count($K)>=$z));if(is_ajax()&&$ef)header("X-Next-Page: ".pagination_href($D+1));if($_GET["modify"]&&$K){$nh=max_input_vars(count($K[0])+1,20);echo($nh&&count($K)>$nh?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($mo).">\n";if($_GET["page"]!="last"&&$z&&$Qe&&$hg&&JUSH=="sql")$Ae=get_val(" SELECT FOUND_ROWS()");if(!$K)echo"<p class='message'>".lang(22)."\n";else{$Ua=adminer()->backwardKeys($a,$Wm);$al=[];reset($M);foreach($K[0]as$x=>$X){if(!isset($go[$x])){$X=idx($_GET["columns"],key($M))?:[];$al[$x]=["fun"=>$X["fun"],"col"=>($M?$X["col"]:$x)];next($M);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$Qe&&$M?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(293)."'".on('click','formCheck','^check').">");$Zh=[];$Hk=1;foreach($al
as$x=>$X){$n=$o[$X["col"]];$B=($n?adminer()->fieldName($n,$Hk):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($x)));if($B!=""){$Hk++;$Zh[$x]=$B;$d=idf_escape($x);$uf=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($x);$Mc="&desc[0]=1";$im=preg_replace('~ DESC( NULLS LAST)?$~','',$C[0]);$km=($im==$d||$im==$x);echo"<th id='th[".h(bracket_escape($x))."]'".($km?" aria-sort='".($im==$C[0]?"ascending":"descending")."'":"").">";$Je=apply_sql_function(h($X["fun"]),$B);$jm=isset($n["privileges"]["order"])||$X["fun"];echo($jm?"<a href='".h($uf.($km&&$im==$C[0]?$Mc:''))."'>$Je</a>":$Je),doc_link([JUSH=>idx($n,"doc")]);$vh=($jm?"<a href='".h($uf.$Mc)."' title='".lang(74)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($n["privileges"]["where"]))$vh
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$x)."> =</a>";echo($vh?"<span class='column'>$vh</span>":"");}}$Pg=[];if($_GET["modify"]){foreach($K
as$J){foreach($J
as$x=>$X)$Pg[$x]=max($Pg[$x],min(40,utf8_length((string)$X)));}}$pf=[];$of=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$Gb=$X["col"];$wl=$X["val"];if(!is_array($wl)&&($wl!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Rg=strtr(preg_quote($wl),["%"=>".*?","_"=>"."]);$Pj=["LIKE %%"=>$Rg,"ILIKE %%"=>$Rg,"REGEXP"=>$wl]+(JUSH=="pgsql"?["~"=>$wl,"~*"=>$wl]:[])+($Gb!=""?[]:["="=>'^'.preg_quote($wl).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$wl)))).')\z',"LIKE"=>"^$Rg\\z","ILIKE"=>"^$Rg\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($wl).'(?=,|\z)',]);foreach(($Gb!=""?[$Gb=>$o[$Gb]]:$o)as$B=>$n){if($Gb!=""||is_searchable($n,$X)){$Pi=$X["op"]?:(!preg_match('~'.text_type().'~',$n["type"])?"IN":(preg_match('~%~',$wl)?"LIKE":"LIKE %%"));if(isset($Pj[$Pi])){$_b=preg_match('~^ILIKE|\*$~',$Pi)||($Pi!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$pf[$B][]="(?".($_b?"i":"").":$Pj[$Pi])";}elseif($Pi=="IS NULL"&&$Gb=="")$of[$B]=true;}}}}echo($Ua?"<th>".lang(294):"")."<tbody>\n";$pn=h(remove_from_uri("text_length")."&text_length=");if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($K,$ye)as$Sh=>$J){$co=unique_array($K[$Sh],$w);$cf=($co||$hg);if(!$co){$co=[];foreach($K[$Sh]as$x=>$X){if(!in_array(idx(idx($al,$x,[]),"fun"),driver()->grouping))$co[$x]=$X;}}$do="";$s=0;foreach($co
as$x=>$X){$Zk=idx($al,$x,[]);if($M&&$Zk&&!isset($o[$Zk["col"]]))continue;$Je=idx($Zk,"fun","");$Gb=($Je?$Zk["col"]:$x);$n=(array)$o[$Gb];$gg=is_blob($n);if(!$Je&&strlen($X)>64&&driver()->md5(idf_escape($Gb),$n)){$Je="md5";$X=md5($gg?(string)driver()->value($X,$n):$X);}if($Je){$do
.="&fun[$s]=".url_escape($Je)."&col[$s]=".url_escape($Gb).($X!==null?"&val[$s]=".url_escape($X===false?"f":$X):"");$s++;}else$do
.="&".($X!==null?"where[".url_escape(bracket_escape($Gb))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($Gb));}$u=bracket_escape($do);$zg=function($x)use($u){$t="val[$u][".bracket_escape($x)."]";return(preg_match('~\s~',$t)?"":h($t));};$_g=array_filter(array_map($zg,($cf?array_keys(array_intersect_key($co,$Zh)):[])));if(!$_g&&$Zh)$_g=array_filter([$zg(key($Zh))]);$_g=implode(" ",$_g);echo"<tr>".(!$Qe&&$M?"":"<td class='hover check sticky'>".($hg||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$do)."' class='edit'".($_g?" id='edit-$Sh' aria-labelledby='edit-$Sh $_g'":"").">".lang(295)."</a> ").checkbox("check[]",substr($do,1),in_array(substr($do,1),(array)$_POST["check"]),"","","",$_g));foreach($J
as$x=>$X){if(isset($Zh[$x])){$Je=$al[$x]["fun"];$Gb=$al[$x]["col"];$n=(array)$o[$x];if($X!=""&&(!isset($vd[$x])||$vd[$x]!=""))$vd[$x]=(is_mail($X)?$Zh[$x]:"");$_="";if(is_blob($n)&&$X!="")$_=ME.'download='.url_escape($a).'&field='.url_escape($x).$do;if(!$_&&$X!==null){foreach((array)$ye[$x]as$q){if(count($ye[$x])==1||end($q["source"])==$x){$_="";foreach($q["source"]as$s=>$lm)$_
.=where_link($s,$q["target"][$s],$K[$Sh][$lm]);$_=($q["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($q["db"]),ME):ME).'select='.url_escape($q["table"]).$_;if($q["ns"]!="")$_=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($q["ns"]),$_);if(count($q["source"])==1)break;}}}if($Je=="count"&&$Gb==""){$_=ME."select=".url_escape($a);$s=0;foreach((array)$_GET["where"]as$zo){if(!array_key_exists($zo["col"],$co))$_
.=where_link($s++,$zo["col"],$zo["val"],$zo["op"]);}foreach($co
as$rg=>$zo){if(idx(idx($al,$rg,[]),"fun")){$_="";break;}$_
.=where_link($s++,$rg,$zo);}}$vf=select_value($X,$_,$n,$qn,($Je?[]:idx($pf,$x,[])));if($X===null&&!$Je&&isset($of[$x]))$vf="<mark>$vf</mark>";$u=bracket_escape($do);$t=h("val[$u][".bracket_escape($x)."]");$ck=idx(idx($_POST["val"],$u),bracket_escape($x));$jo=idx($n["privileges"],"update")&&!is_identity_always($n);$qd=$K[$Sh][$x];$rd=!is_array($J[$x])&&!is_blob($n)&&is_utf8($qd)&&!$Je&&!$n["generated"]&&$jo;$V=($Je=="min"||$Je=="max"?$o[$Gb]["type"]:$n["type"]);$on=preg_match('~text|json|lob~',$V);$ig=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$Je);echo"<td id='$t'".($ig&&($X===null||is_numeric(strip_tags($vf))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$rd&&$qd!==null)||$ck!==null){$Ye=h($ck!==null?$ck:$qd);echo">".($on?"<textarea name='$t' cols='30' rows='".(substr_count($qd,"\n")+1)."'>\n$Ye</textarea>":"<input name='$t' value='$Ye' size='$Pg[$x]'>");}else{$ah=(strpos($vf,"<i>…</i>")!==false);if($ah&&!$Je&&$n&&$X===$qd)$vf=preg_replace('~<i>…</i>((</\w+>)*)$~',"\\1<a href='".addcslashes($pn,'\\$')."'".on('click','selectLoadText').">…</a>",$vf);$pd=adminer()->editVal($qd,$n);echo($jo?" data-text='".($ah?2:($on?1:0))."'".($rd?"":" data-warning='".lang(296)."'").($rd&&!$ah&&html_entity_decode(strip_tags($vf),ENT_QUOTES,"UTF-8")!==$pd?" data-value='".h($pd)."'":""):"").">$vf";}}}if($Ua)echo"<td>";adminer()->backwardKeysPrint($Ua,$K[$Sh]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$sa=get_settings("adminer_import");if($K||$D||$ef){$Nd=true;if($_GET["page"]!="last"){if(!$z||(count($K)<$z&&($K||!$D)))$Ae=($D?$D*$z:0)+count($K);elseif(JUSH!="sql"||!$hg){$Ae=($hg?null:found_rows($T,$Z));$Nd=!driver()->hasEstimatedRows();if($Ae===null||(!$Nd&&$Ae<max(1e4,2*($D+1)*$z))){$Ae=first(slow_query(count_rows($a,$Z,$hg,$Qe)));$Nd=true;}}}if(!support("cursor"))$ef=(($Ae===false?count($K)+1:$Ae-$D*$z)>$z);$uj=($z&&($ef||$D));if($uj)echo($ef?'<p><a href="'.h(pagination_href($D+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(297)).'>'.lang(298).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($uj){$lh=($Ae===false?$D+($K?(count($K)>=$z?2:1):0):floor(($Ae-1)/$z));echo"<fieldset><legend>".lang(299)."</legend>";if(!support("cursor")){echo
pagination(0,$D).($D>5?" …":"");for($s=max(1,$D-4);$s<min($lh,$D+5);$s++)echo
pagination($s,$D);if($lh>0)echo($D+5<$lh?" …":""),($Nd&&$Ae!==false?pagination($lh,$D):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$lh'>".lang(300)."</a>");}else
echo
pagination(0,$D).($D>1?" …":""),($D?pagination($D,$D):""),($ef?pagination($D+1,$D)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(301)."</legend>";$Uc=($Nd?"":"~ ").$Ae;$yg=($Ae!==false?($Nd?"":"~ ").lang(185,$Ae):"");echo
checkbox("all",1,0,$yg,on('click','countRows',$Uc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(186)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(302),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(155),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(287)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$ze=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$d){if($d["fun"]||($d["col"]!=""&&!isset($o[$d["col"]]))){unset($ze['sql']);break;}}if($ze){print_fieldset("export",lang(91)." <span id='selected2'></span>");$pj=adminer()->dumpOutput();echo($pj?html_select("output",$pj,$sa["output"])." ":""),html_select("format",$ze,$sa["format"])," <input type='submit' name='export' value='".lang(91)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($vd,'strlen'),$e);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(90)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($mo?input_hidden(ini_get("session.upload_progress.name"),$mo):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$sa["format"])." <input type='submit' name='import' value='".lang(90)."'>".($mo?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$Qe&&$M?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?lang(97):lang(96));$Fo=($Q?adminer()->showStatus():adminer()->showVariables());if(!$Fo)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($Fo
as$J){echo"<tr>";$x=array_shift($J);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($x)."</code>";foreach($J
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$Km=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$B=>$T){json_row("Comment-$B",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$x)json_row("$x-$B",h($T[$x]));foreach(array_keys($Km+["Auto_increment"=>0,"Rows"=>0])as$x){if(array_key_exists($x,$T))json_row("$x-$B",format_status($T,$x));if($T[$x]!=""&&isset($Km[$x]))$Km[$x]+=($T["Engine"]!="InnoDB"||$x!="Data_free"?$T[$x]:0);}}}if(function_exists('Adminer\db_status'))$Km=db_status();foreach($Km
as$x=>$X)json_row("sum-$x",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$k=>$X){json_row("tables-$k",format_number($X));json_row("size-$k",db_size($k));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$sh=ME.(isset($_GET["select"])?"select=&":"");$gn=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($gn&&!$m&&!$_POST["search"]){$H=true;$wh="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$H=truncate_tables($_POST["tables"]);$wh=lang(303);}elseif($_POST["move"]){$H=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$wh=lang(304);}elseif($_POST["copy"]){$H=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$wh=lang(305);}elseif($_POST["drop"]){if($_POST["views"])$H=drop_views($_POST["views"]);if($H&&$_POST["tables"])$H=drop_tables($_POST["tables"]);$wh=lang(306);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$J)$wh
.="<b>".h($S)."</b>: ".h($J["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$J)$wh
.="<b>".h($S)."</b>: ".h($J["MessageText"])."<br>";}}elseif(JUSH!="sql"){$H=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$wh=lang(307);}elseif(!$_POST["tables"])$wh=lang(19);elseif($H=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($J=$H->fetch_assoc())$wh
.="<b>".h($J["Table"])."</b>: ".h($J["Msg_text"])."<br>";}queries_redirect(relative_uri(),$wh,$H);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$m,true);if(adminer()->homepage()){if($_GET["ns"]!==""){if(support("scheme")&&support("comment")){$f=schema_comment($_GET["ns"]);if($f!="")echo"<p class='nowrap'>".lang(66).": ".adminer()->commentValue('SCHEMA',$f)."\n";}$C=$_GET["order"];$Ge=($C||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(308)."</h3>\n";$fn=($Ge?table_status():tables_list());$me=$_GET["filter"];if($me!=""){foreach($fn
as$S=>$Q){if(stripos("$S",$me)===false)unset($fn[$S]);}}if(!$fn)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$Pi=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$Pi);$G=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($G!=""?$G:$me)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$m&&(!$_POST||$_POST["search"])&&$G!="")search_tables($G,$Pi);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(179).'"'.on('click','formCheck','^(tables|views)\[').'>';$e=["Name"=>(support("table")||support("indexes")?[lang(160),"table",lang(58)]:[lang(160)]),"Engine"=>[lang(309).doc_link(['sql'=>'storage-engines.html'])],];$Jb=collations();if($Jb)$e["Collation"]=[lang(151).doc_link(['sql'=>'charset-charsets.html','mariadb'=>'supported-character-sets-and-collations/'])];if(function_exists('Adminer\alter_table'))$e["Data_length"]=[lang(310).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT','oracle'=>'refrn/ALL_TABLES.html']),"create",lang(60),];if(support("indexes"))$e["Index_length"]=[lang(311).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-admin.html#FUNCTIONS-ADMIN-DBOBJECT']),"indexes",lang(163),];$e["Data_free"]=[lang(312).doc_link(['sql'=>'show-table-status.html']),"edit",lang(61)];if(function_exists('Adminer\alter_table'))$e["Auto_increment"]=[lang(67).doc_link(['sql'=>'example-auto-increment.html','mariadb'=>'auto_increment/']),"auto_increment=1&create",lang(60),];$e["Rows"]=[lang(313).doc_link(['sql'=>'show-table-status.html','pgsql'=>'catalog-pg-class.html#CATALOG-PG-CLASS','oracle'=>'refrn/ALL_TABLES.html']),"select",lang(57),];if(support("comment"))$e["Comment"]=[lang(66).doc_link(['sql'=>'show-table-status.html','pgsql'=>'functions-info.html#FUNCTIONS-INFO-COMMENT-TABLE','cockroach'=>'comment-on']),];$e=adminer()->tablesColumns($e);$Uh=$e["Name"];unset($e["Name"]);echo'<th class="sticky"'.(!$C&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($sh,0,-1))."\">$Uh[0]</a>";$Ia=['Engine','Collation','Comment'];foreach($e
as$x=>$d)echo"<th".($C==$x?" aria-sort='".(in_array($x,$Ia)?"ascending":"descending")."'":"")."><a href='".h($sh)."order=$x'>$d[0]</a>";echo"<tbody>\n";if($C){uasort($fn,function($ia,$Ra)use($C,$Ia){$I=($ia[$C]<$Ra[$C]?-1:($ia[$C]>$Ra[$C]?1:0));return(in_array($C,$Ia)?$I:-$I);});}$U=0;$Km=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];$s=0;foreach($fn
as$B=>$Q){$Io=($Ge?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($Ge?$Q:['Engine'=>$Q]);$t="table-".($s++);echo'<tr><td class="hover">'.checkbox(($Io?"views[]":"tables[]"),$B,in_array("$B",$gn,true),"","","",$t),'<th class="sticky">'.($Uh[1]?"<a href='".h(ME."$Uh[1]=").url_escape($B)."' title='$Uh[2]' id='$t'>".h($B).'</a>':h($B));if($Io&&!preg_match('~materialized~i',$Q['Engine'])){$vn=lang(159);echo'<td colspan="'.(count($e)-($e["Rows"]?1:0)-($e["Comment"]?1:0)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($B)."' title='".lang(59)."'>$vn</a>":$vn);if($e["Rows"])echo"<td align='right'><a href='".h(ME)."select=".url_escape($B)."' title='".lang(57)."'>?</a>";if($e["Comment"])echo'<td>'.h($Q['Comment']);}else{if($Ge){foreach(array_keys($Km)as$x)$Km[$x]+=($Q["Engine"]!="InnoDB"||$x!="Data_free"?idx($Q,$x):0);}foreach($e
as$x=>$d){$t=" id='$x-".h($B)."'";echo($d[1]?"<td align='right'>".($x=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$d[1]=").url_escape($B)."'$t title='$d[2]'>".format_status($Q,$x)."</a>":"<td$t>".h(idx($Q,$x,'?')).($x=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(288,count($fn)),($e["Engine"]?"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""):""),($e["Collation"]?"<td>".h(db_collation(DB,$Jb)):'');if($Ge&&function_exists('Adminer\db_status'))$Km=db_status();foreach($Km
as$x=>$Jm)echo($e[$x]?"<td align='right' id='sum-$x'>".($Ge?adminer()->formatSizeValue($Jm):""):"");echo"\n","</table>\n",($Ge?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$Ao="<input type='submit' value='".lang(314)."'".on_help("VACUUM")."> ";$Ui="<input type='submit' name='optimize' value='".lang(315)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$mk=(JUSH=="sqlite"?$Ao."<input type='submit' name='check' value='".lang(316)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$Ao.$Ui:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(316)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(317)."'".on_help("ANALYZE TABLE")."> ".$Ui."<input type='submit' name='check' value='".lang(316)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(318)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(319)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(156)."'".confirm().on_help("DROP TABLE").">":"");echo($mk?"<div class='footer'><div>\n<fieldset><legend>".lang(155)." <span id='selected'></span></legend><div>$mk\n</div></fieldset>\n":"");$j=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($j)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(320)." <span id='selected3'></span></legend><div>";$k=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($j?html_select("target",$j,$k):'<input name="target" value="'.h($k).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(142)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(321)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(92)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(93)."</a>\n":""),"</div>\n";if(support("routine")){echo"<div>\n","<h3 id='routines'>".lang(87)."</h3>\n";$nl=routines();if($nl){echo"<table class='odds'>\n",'<thead><tr><th>'.lang(220).'<th>'.lang(65).'<th>'.lang(258)."<td class='hover'><tbody>\n";foreach($nl
as$s=>$J){$t="routine-$s";$B=($J["SPECIFIC_NAME"]==$J["ROUTINE_NAME"]?"":"&name=".url_escape($J["ROUTINE_NAME"]));echo'<tr>',"<th id='$t'><a href=\"".h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'callf=':'call=').url_escape($J["SPECIFIC_NAME"]).$B).'"'.' title="'.($J["DTD_IDENTIFIER"]=="trigger"?lang(170):lang(230)).'">'.h($J["ROUTINE_NAME"]).'</a>','<td>'.h($J["ROUTINE_TYPE"]),'<td>'.h($J["DTD_IDENTIFIER"]),'<td class="hover"><a href="'.h(ME.($J["ROUTINE_TYPE"]!="PROCEDURE"?'function=':'procedure=').url_escape($J["SPECIFIC_NAME"]).$B).'"'." id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166)."</a>";}echo"</table>\n";}echo'<p class="links hover">'.(support("procedure")?'<a href="'.h(ME).'procedure=">'.lang(257).'</a>':'').'<a href="'.h(ME).'function=">'.lang(256)."</a>\n","</div>\n";}if(support("sequence")){echo"<div>\n","<h3 id='sequences'>".lang(88)."</h3>\n";$Nl=get_vals("SELECT relname FROM pg_class WHERE relkind = 'S' AND relnamespace = ".driver()->nsOid." ORDER BY relname");if($Nl){echo"<table class='odds'>\n","<thead><tr><th>".lang(220)."<tbody>\n";foreach($Nl
as$X)echo"<tr><th><a href='".h(ME)."sequence=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."sequence='>".lang(263)."</a>\n","</div>\n";}if(support("type")){echo"<div>\n","<h3 id='user-types'>".lang(0)."</h3>\n";$xo=types();if($xo){echo"<table class='odds'>\n","<thead><tr><th>".lang(220)."<tbody>\n";foreach($xo
as$X)echo"<tr><th><a href='".h(ME)."type=".url_escape($X)."'>".h($X)."</a>\n";echo"</table>\n";}echo"<p class='links hover'><a href='".h(ME)."type='>".lang(268)."</a>\n","</div>\n";}if(support("event")){echo"<div>\n","<h3 id='events'>".lang(89)."</h3>\n";$K=get_rows("SHOW EVENTS");if($K){echo"<table>\n","<thead><tr><th>".lang(220)."<th>".lang(322)."<th>".lang(248)."<th>".lang(249)."<td class='hover'><tbody>\n";foreach($K
as$s=>$J){$t="event-$s";echo"<tr>","<th id='$t'>".h($J["Name"]),"<td>".($J["Execute at"]?lang(323)."<td>".h($J["Execute at"]):lang(250)." ".h($J["Interval value"])." ".h($J["Interval field"])."<td>".h($J["Starts"])),"<td>".h($J["Ends"]),'<td class="hover"><a href="'.h(ME).'event='.url_escape($J["Name"])."\" id='$t-alter' aria-labelledby='$t-alter $t'>".lang(166).'</a>';}echo"</table>\n";$Kd=get_val("SELECT @@event_scheduler");if($Kd&&$Kd!="ON")echo"<p class='error'><code class='jush-sqlset'>event_scheduler</code>: ".h($Kd)."\n";}echo'<p class="links hover"><a href="'.h(ME).'event=">'.lang(247)."</a>\n","</div>\n";}}elseif(support("extension")){$Wd=get_rows("SELECT e.extname, e.extversion, n.nspname, obj_description(e.oid, 'pg_extension') AS comment
FROM pg_extension e
JOIN pg_namespace n ON n.oid = e.extnamespace
ORDER BY e.extname");if($Wd){echo"<div>\n","<h3 id='extensions'>".lang(94)."</h3>\n","<table class='odds'>\n","<thead><tr><th>".lang(220)."<th>".lang(324)."<th>".lang(16)."<th>".lang(66)."<tbody>\n";foreach($Wd
as$J)echo"<tr><th><code class='jush-pgsqlext'>".h($J["extname"])."</code>","<td>".h($J["extversion"]),"<td><a href='".h(substr(ME,0,-1).url_escape($J["nspname"]))."'>".h($J["nspname"])."</a>","<td>".h($J["comment"]),"\n";echo"</table>\n","</div>\n";}}}}page_footer();