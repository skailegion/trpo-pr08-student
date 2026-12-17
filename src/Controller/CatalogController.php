<?php
declare(strict_types=1);
namespace App\Controller;
use App\Core\View;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
final class CatalogController{public function __construct(private ProductRepository $pr,private CategoryRepository $cr){}public function index():void{$cid=isset($_GET["category"])&&$_GET["category"]!==""?(int)$_GET["category"]:null;$s=$_GET["sort"]??"name";$it=$this->pr->all();if($cid!==null)$it=array_values(array_filter($it,fn($p)=>$p->categoryId===$cid));usort($it,fn($a,$b)=>match($s){"price"=>$a->price<=>$b->price,default=>strcmp($a->name,$b->name)});View::render("catalog/index",["title"=>"Каталог","items"=>$it,"categories"=>$this->cr->all(),"categoryMap"=>$this->cr->mapById(),"selectedCategory"=>$cid,"selectedSort"=>$s]);}public function show():void{$p=$this->pr->findById((int)($_GET["id"]??0));if(!$p){http_response_code(404);View::render("errors/404",["title"=>"404"]);return;}View::render("catalog/show",["title"=>$p->name,"product"=>$p,"categoryMap"=>$this->cr->mapById()]);}}
