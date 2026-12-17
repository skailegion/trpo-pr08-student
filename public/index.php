<?php
declare(strict_types=1);
spl_autoload_register(function(string $c):void{$p="App\\";if(strncmp($p,$c,strlen($p))===0){$f=__DIR__."/../src/".str_replace("\\","/",substr($c,strlen($p))).".php";if(file_exists($f))require $f;}});
$pr=new App\Repository\ProductRepository(__DIR__."/../dataset/products.json");$cr=new App\Repository\CategoryRepository(__DIR__."/../dataset/categories.json");$hc=new App\Controller\HomeController();$cc=new App\Controller\CatalogController($pr,$cr);$r=new App\Core\Router();$r->get("/",[$hc,"index"]);$r->get("/catalog",[$cc,"index"]);$r->get("/product",[$cc,"show"]);$r->dispatch($_SERVER["REQUEST_METHOD"]??"GET",$_SERVER["REQUEST_URI"]??"/");
