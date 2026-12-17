<?php
declare(strict_types=1);
namespace App\Core;
final class View{public static function render(string $t,array $d=[]):void{extract($d,EXTR_SKIP);ob_start();require __DIR__."/../../views/".$t.".php";$content=ob_get_clean();require __DIR__."/../../views/layout.php";}}
