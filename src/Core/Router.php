<?php
declare(strict_types=1);
namespace App\Core;
final class Router{private array $r=[];public function get(string $p,array $h):void{$this->r["GET"][$p]=$h;}public function dispatch(string $m,string $u):void{$p=parse_url($u,PHP_URL_PATH)?: "/";if(isset($this->r[$m][$p])){[$c,$a]=$this->r[$m][$p];$c->$a();return;}http_response_code(404);View::render("errors/404",["title"=>"404"]);}}
