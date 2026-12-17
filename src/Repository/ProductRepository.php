<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\Product;
final class ProductRepository{public function __construct(private string $f){}public function all():array{$r=json_decode((string)file_get_contents($this->f),true)?:[];return array_map(fn($x)=>new Product((int)$x["id"],(string)$x["name"],(int)$x["price"],(int)$x["category_id"],(int)($x["stock"]??0)),$r);}public function findById(int $id):?Product{foreach($this->all() as $p)if($p->id===$id)return $p;return null;}}
