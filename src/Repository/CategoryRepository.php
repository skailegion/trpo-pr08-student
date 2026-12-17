<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\Category;
final class CategoryRepository{public function __construct(private string $f){}public function all():array{$r=json_decode((string)file_get_contents($this->f),true)?:[];return array_map(fn($x)=>new Category((int)$x["id"],(string)$x["name"]),$r);}public function mapById():array{$m=[];foreach($this->all() as $c)$m[$c->id]=$c->name;return $m;}}
